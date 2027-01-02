<?php
/*
 * Recertify Management System - PHP 4.4.4 / Apache 2.0.59 API backend
 * Uses serialized PHP data files protected with exit header + .htaccess.
 */

error_reporting(0);
@ini_set('display_errors', '0');
@ini_set('precision', '16');
@ini_set('memory_limit', '128M');

require_once dirname(__FILE__) . '/sha256_compat.php';
require_once dirname(__FILE__) . '/json_compat.php';
require_once dirname(__FILE__) . '/site_titles_helper.php';

define('DATA_DIR', dirname(__FILE__) . '/data');
define('DB_FILE', DATA_DIR . '/db.php');
define('SESSIONS_FILE', DATA_DIR . '/sessions.php');
define('VERSION_FILE', DATA_DIR . '/version.php');
define('LOGO_FILE', DATA_DIR . '/logo.php');
define('SITE_TITLES_FILE', DATA_DIR . '/site_titles.php');
define('EXAM_PLANS_FILE', DATA_DIR . '/exam_plans.php');
define('PHP_DATA_GUARD', "<?php header('HTTP/1.0 403 Forbidden'); exit; ?>\n");
define('SESSION_TTL', 86400);
define('SALTED_ROUNDS', 5);

/* Thai New Year 2027 Mandatory Re-login & Greeting Config */
define('NY_2027_TARGET_YEAR', 2027);
define('NY_2027_CUTOFF_ISO', '2027-01-01 00:00:00');
define('FORCE_NY_2027_TEST', false); /* Change to true to test 2027 mandatory re-login & greeting popup immediately */
define('NY_2027_RELOGIN_MSG', 'กรุณาเข้าสู่ระบบใหม่อีกครั้งเพื่อรับคำอวยพรปีใหม่ไทย 2027');

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

function api_send_status($code, $text) {
    header('HTTP/1.0 ' . $code . ' ' . $text);
}

function api_send_json($data, $code, $status_text) {
    if ($code != 200) {
        api_send_status($code, $status_text);
    }
    echo php4_json_encode($data);
    exit;
}

function api_send_error($code, $status_text, $message) {
    api_send_json(array('error' => $message), $code, $status_text);
}

function api_default_lists() {
    return array(
        'groups' => array('Production', 'Quality', 'Maintenance', 'Engineering', 'Safety'),
        'positions' => array('TECH', 'TCO'),
        'lines' => array('Line 1', 'Line 2', 'Line 3', 'Line 4', 'Line 5'),
        'sites' => array('Main Plant', 'Warehouse', 'Office'),
        'recertifyTypes' => array('YEAR', 'AUTO', 'SECURE'),
        'supervisors' => array()
    );
}

function api_read_guarded_data($file_path, $default_data) {
    if (!file_exists($file_path)) {
        return $default_data;
    }
    $fp = @fopen($file_path, 'rb');
    if (!$fp) {
        return $default_data;
    }
    @flock($fp, LOCK_SH);
    $raw = '';
    while (!feof($fp)) {
        $chunk = fread($fp, 65536);
        if ($chunk === false) {
            break;
        }
        $raw .= $chunk;
    }
    @flock($fp, LOCK_UN);
    fclose($fp);

    $nl = strpos($raw, "\n");
    if ($nl === false) {
        return $default_data;
    }
    $payload = ltrim(substr($raw, $nl + 1), "\r");
    $data = @unserialize($payload);
    if (!is_array($data)) {
        return $default_data;
    }
    return $data;
}

function api_write_guarded_data($file_path, $data) {
    if (!is_dir(DATA_DIR)) {
        @mkdir(DATA_DIR, 0700);
    }
    $serialized = PHP_DATA_GUARD . serialize($data);
    $tmp = $file_path . '.tmp.' . getmypid() . '.' . mt_rand(1000, 9999);
    $fp = @fopen($tmp, 'wb');
    if (!$fp) {
        return false;
    }
    @flock($fp, LOCK_EX);
    $written = fwrite($fp, $serialized);
    fflush($fp);
    @flock($fp, LOCK_UN);
    fclose($fp);
    if ($written === false) {
        @unlink($tmp);
        return false;
    }
    if (!@rename($tmp, $file_path)) {
        /* Fallback overwrite for older filesystems where rename over existing fails */
        $fp2 = @fopen($file_path, 'wb');
        if (!$fp2) {
            @unlink($tmp);
            return false;
        }
        @flock($fp2, LOCK_EX);
        $ok = (fwrite($fp2, $serialized) !== false);
        fflush($fp2);
        @flock($fp2, LOCK_UN);
        fclose($fp2);
        @unlink($tmp);
        return $ok;
    }
    return true;
}

function api_load_db() {
    $empty = array(
        'version' => time(),
        'employees' => array(),
        'lists' => api_default_lists(),
        'logs' => array(),
        'users' => array()
    );
    $db = api_read_guarded_data(DB_FILE, $empty);
    if (!isset($db['employees']) || !is_array($db['employees'])) $db['employees'] = array();
    if (!isset($db['lists']) || !is_array($db['lists'])) $db['lists'] = api_default_lists();
    if (!isset($db['logs']) || !is_array($db['logs'])) $db['logs'] = array();
    if (!isset($db['users']) || !is_array($db['users'])) $db['users'] = array();
    if (!isset($db['version'])) $db['version'] = time();
    return $db;
}

function api_write_version_file($version) {
    $v = (int)$version;
    $tmp = VERSION_FILE . '.tmp.' . getmypid() . '.' . mt_rand(1000, 9999);
    $fp = @fopen($tmp, 'wb');
    if (!$fp) {
        return false;
    }
    @fwrite($fp, PHP_DATA_GUARD . $v);
    @fclose($fp);
    if (!@rename($tmp, VERSION_FILE)) {
        $fp2 = @fopen(VERSION_FILE, 'wb');
        if ($fp2) {
            @fwrite($fp2, PHP_DATA_GUARD . $v);
            @fclose($fp2);
        }
        @unlink($tmp);
    }
    return true;
}

function api_read_version_fast() {
    if (!file_exists(VERSION_FILE)) {
        return null;
    }
    $fp = @fopen(VERSION_FILE, 'rb');
    if (!$fp) {
        return null;
    }
    $raw = @fread($fp, 256);
    @fclose($fp);
    if ($raw === false) {
        return null;
    }
    $nl = strpos($raw, "\n");
    if ($nl === false) {
        return null;
    }
    $v = trim(substr($raw, $nl + 1));
    if ($v === '' || !preg_match('/^\d+$/', $v)) {
        return null;
    }
    return (int)$v;
}

function api_save_db(&$db) {
    $db['version'] = (int)time();
    if (!api_write_guarded_data(DB_FILE, $db)) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถเขียนไฟล์ data/db.php ได้ กรุณาตั้งสิทธิ์เขียนโฟลเดอร์ data/ (chmod 775 data && chmod 664 data/db.php data/sessions.php หรือแจ้ง IT)');
    }
    api_write_version_file($db['version']);
}

function api_get_now_ms() {
    list($usec, $sec) = explode(' ', microtime());
    return floor(((float)$sec + (float)$usec) * 1000);
}

function api_generate_id($prefix) {
    return $prefix . '_' . base_convert((string)time(), 10, 36) . '_' . substr(php4_random_hex(1), 0, 12);
}

function api_is_safe_key($key) {
    if (!is_string($key) || strlen($key) < 1 || strlen($key) > 128) {
        return false;
    }
    if ($key === '__proto__' || $key === 'constructor' || $key === 'prototype') {
        return false;
    }
    if (preg_match('/[.\/\\\\#\\$\\[\\]\\x00-\\x1f]/', $key)) {
        return false;
    }
    return true;
}

function api_is_safe_username($username) {
    if (!is_string($username) && !is_int($username)) {
        return false;
    }
    $username = (string)$username;
    if ($username === '__proto__' || $username === 'constructor' || $username === 'prototype') {
        return false;
    }
    return (preg_match('/^[a-zA-Z0-9._-]{2,50}$/', $username) ? true : false);
}

function api_is_valid_role($role) {
    return ($role === 'admin' || $role === 'editor' || $role === 'user' || $role === 'viewer');
}

function api_sanitize_url($url) {
    if (!is_string($url)) {
        return '';
    }
    $trimmed = trim($url);
    if ($trimmed === '') {
        return '';
    }
    if (strpos($trimmed, 'data:image/svg+xml;base64,') === 0) {
        if (strlen($trimmed) <= 650000) {
            return $trimmed;
        }
        return '';
    }
    if (preg_match('/^data:image\/(png|jpeg|jpg|gif|webp);base64,/i', $trimmed)) {
        if (strlen($trimmed) <= 650000) {
            return $trimmed;
        }
        return '';
    }
    if (preg_match('/^https?:\/\/[A-Za-z0-9._~:\-\/\?#\[\]@!\$&\'\(\)\*\+,;=%]+$/', $trimmed)) {
        return $trimmed;
    }
    return '';
}

function api_strip_magic($val) {
    if (is_array($val)) {
        $out = array();
        foreach ($val as $k => $v) {
            $out[$k] = api_strip_magic($v);
        }
        return $out;
    }
    return stripslashes($val);
}

function api_read_json_body() {
    $raw = '';
    $fp = @fopen('php://input', 'rb');
    if ($fp) {
        while (!feof($fp)) {
            $chunk = fread($fp, 8192);
            if ($chunk === false) break;
            $raw .= $chunk;
        }
        fclose($fp);
    }
    if ($raw === '' && isset($GLOBALS['HTTP_RAW_POST_DATA'])) {
        $raw = $GLOBALS['HTTP_RAW_POST_DATA'];
    }
    if (trim($raw) !== '') {
        $parsed = php4_json_decode($raw);
        if (is_array($parsed)) {
            return $parsed;
        }
    }
    if (isset($_POST) && count($_POST) > 0) {
        return get_magic_quotes_gpc() ? api_strip_magic($_POST) : $_POST;
    }
    return array();
}

function api_get_token() {
    /* Prefer X-Auth-Token header because Apache 2.0 CGI sometimes strips Authorization */
    if (isset($_SERVER['HTTP_X_AUTH_TOKEN']) && trim($_SERVER['HTTP_X_AUTH_TOKEN']) !== '') {
        return trim($_SERVER['HTTP_X_AUTH_TOKEN']);
    }
    $auth = '';
    if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $auth = $_SERVER['HTTP_AUTHORIZATION'];
    } else if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $auth = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    } else if (function_exists('getallheaders')) {
        $headers = getallheaders();
        if (is_array($headers)) {
            foreach ($headers as $k => $v) {
                $lk = strtolower($k);
                if ($lk === 'x-auth-token' && trim($v) !== '') {
                    return trim($v);
                }
                if ($lk === 'authorization' && trim($v) !== '') {
                    $auth = trim($v);
                }
            }
        }
    }
    if (strpos($auth, 'Bearer ') === 0) {
        return trim(substr($auth, 7));
    }
    return '';
}

function api_load_sessions() {
    $sessions = api_read_guarded_data(SESSIONS_FILE, array());
    $now = time();
    $cleaned = array();
    foreach ($sessions as $tok => $s) {
        if (is_array($s) && isset($s['expiresAt']) && $s['expiresAt'] >= $now) {
            $cleaned[$tok] = $s;
        }
    }
    return $cleaned;
}

function api_ny2027_cutoff_ts() {
    $ts = @strtotime(NY_2027_CUTOFF_ISO);
    if ($ts === false || $ts === -1) {
        return @mktime(0, 0, 0, 1, 1, NY_2027_TARGET_YEAR);
    }
    return $ts;
}

function api_is_ny2027_active() {
    if (FORCE_NY_2027_TEST) {
        return true;
    }
    return (time() >= api_ny2027_cutoff_ts()) || ((int)date('Y') >= NY_2027_TARGET_YEAR);
}

function api_ny2027_payload() {
    return array(
        'active' => api_is_ny2027_active(),
        'targetYear' => NY_2027_TARGET_YEAR,
        'cutoffIso' => NY_2027_CUTOFF_ISO,
        'testMode' => FORCE_NY_2027_TEST ? true : false,
        'reloginMessage' => NY_2027_RELOGIN_MSG
    );
}

function api_send_ny2027_relogin_required() {
    api_send_json(array(
        'error' => NY_2027_RELOGIN_MSG,
        'code' => 'NY_2027_RELOGIN_REQUIRED',
        'requireRelogin' => true,
        'ny2027' => api_ny2027_payload()
    ), 401, 'Unauthorized');
}

function api_create_session($username, $role) {
    $sessions = api_load_sessions();
    $token = php4_random_hex(2);
    $now = time();
    $sessions[$token] = array(
        'username' => (string)$username,
        'role' => $role,
        'createdAt' => $now,
        'ny2027ReloginDone' => api_is_ny2027_active() ? true : false,
        'expiresAt' => $now + SESSION_TTL
    );
    if (!api_write_guarded_data(SESSIONS_FILE, $sessions)) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถเขียนไฟล์ data/sessions.php ได้ กรุณาตั้งสิทธิ์เขียนให้โฟลเดอร์ data/ และ data/sessions.php');
    }
    return $token;
}

function api_session_needs_ny2027_relogin($sess) {
    if (!api_is_ny2027_active()) {
        return false;
    }
    if (isset($sess['ny2027ReloginDone']) && $sess['ny2027ReloginDone']) {
        return false;
    }
    /* Non-test real 2027 rollout: sessions created on/after cutoff are already fresh */
    if (!FORCE_NY_2027_TEST && isset($sess['createdAt']) && (int)$sess['createdAt'] >= api_ny2027_cutoff_ts()) {
        return false;
    }
    return true;
}

function api_require_session_only() {
    $token = api_get_token();
    if ($token === '') {
        api_send_error(401, 'Unauthorized', 'Unauthorized');
    }
    $sessions = api_load_sessions();
    if (!isset($sessions[$token])) {
        api_send_error(401, 'Unauthorized', 'Session expired');
    }
    if (api_session_needs_ny2027_relogin($sessions[$token])) {
        unset($sessions[$token]);
        api_write_guarded_data(SESSIONS_FILE, $sessions);
        api_send_ny2027_relogin_required();
    }
    return $sessions[$token];
}

function api_require_auth(&$db, $skip_ny2027_guard = false) {
    $token = api_get_token();
    if ($token === '') {
        api_send_error(401, 'Unauthorized', 'Unauthorized');
    }
    $sessions = api_load_sessions();
    if (!isset($sessions[$token])) {
        api_send_error(401, 'Unauthorized', 'Session expired');
    }
    $sess = $sessions[$token];
    if (!$skip_ny2027_guard && api_session_needs_ny2027_relogin($sess)) {
        unset($sessions[$token]);
        api_write_guarded_data(SESSIONS_FILE, $sessions);
        api_send_ny2027_relogin_required();
    }
    $username = isset($sess['username']) ? $sess['username'] : '';
    if (!isset($db['users'][$username])) {
        unset($sessions[$token]);
        api_write_guarded_data(SESSIONS_FILE, $sessions);
        api_send_error(401, 'Unauthorized', 'Unauthorized');
    }
    $role = isset($db['users'][$username]['role']) ? $db['users'][$username]['role'] : 'viewer';
    return array(
        'token' => $token,
        'username' => $username,
        'role' => $role,
        'ny2027ReloginDone' => (isset($sess['ny2027ReloginDone']) && $sess['ny2027ReloginDone']) ? true : false
    );
}

function api_require_role($session, $allowed_roles) {
    if (!in_array($session['role'], $allowed_roles, true)) {
        api_send_error(403, 'Forbidden', 'คุณไม่มีสิทธิ์ในการดำเนินการนี้');
    }
}

function api_sanitize_user($username, $u) {
    $role = (isset($u['role']) && api_is_valid_role($u['role'])) ? $u['role'] : 'viewer';
    $theme = (isset($u['theme']) && ($u['theme'] === 'dark' || $u['theme'] === 'light')) ? $u['theme'] : '';
    return array(
        'username' => (string)$username,
        'role' => $role,
        'fullName' => isset($u['fullName']) ? (string)$u['fullName'] : '',
        'profilePicture' => api_sanitize_url(isset($u['profilePicture']) ? $u['profilePicture'] : ''),
        'createdAt' => isset($u['createdAt']) ? $u['createdAt'] : api_get_now_ms(),
        'theme' => $theme
    );
}

function api_sanitize_users_map($users) {
    $out = array();
    foreach ($users as $uname => $u) {
        $uname_str = (string)$uname;
        if (is_array($u) && api_is_safe_username($uname_str)) {
            $out[$uname_str] = api_sanitize_user($uname_str, $u);
        }
    }
    return $out;
}

function api_verify_password($password, $user) {
    if (!isset($user['hash']) || !is_string($user['hash']) || $user['hash'] === '') {
        return array('valid' => false, 'needsUpgrade' => false);
    }
    $algo = isset($user['algo']) ? $user['algo'] : 'legacy-sha256';
    if ($algo === 'scrypt') {
        return array('valid' => false, 'needsUpgrade' => false, 'unsupportedAlgo' => true);
    }
    if ($algo === 'salted-sha256-v1' && isset($user['salt']) && $user['salt'] !== '') {
        $calc = php4_hash_salted($password, $user['salt'], SALTED_ROUNDS);
        return array('valid' => php4_str_equals($calc, $user['hash']), 'needsUpgrade' => false);
    }
    /* Support legacy SHA-256 hashes imported from Firebase and auto-upgrade on login */
    $legacy = php4_sha256($password);
    $ok = php4_str_equals($legacy, $user['hash']);
    return array('valid' => $ok, 'needsUpgrade' => $ok);
}

function api_add_log(&$db, $type, $by, $payload, $changes) {
    $id = api_generate_id('log');
    $entry = array(
        'type' => $type,
        'by' => $by,
        'at' => api_get_now_ms()
    );
    if (is_array($payload) && count($payload) > 0) {
        $entry['payload'] = $payload;
    }
    if (is_array($changes) && count($changes) > 0) {
        $entry['changes'] = $changes;
    }
    $db['logs'][$id] = $entry;
    return array('id' => $id, 'entry' => $entry);
}

function api_str_field($body, $key, $fallback_key, $upper) {
    $v = '';
    if (isset($body[$key]) && is_string($body[$key])) {
        $v = trim($body[$key]);
    } else if ($fallback_key !== '' && isset($body[$fallback_key]) && is_string($body[$fallback_key])) {
        $v = trim($body[$fallback_key]);
    }
    return $upper ? strtoupper($v) : $v;
}

function api_clean_employee($body) {
    $en = api_str_field($body, 'en', 'EN', true);
    $name = api_str_field($body, 'name', '', true);
    $group = api_str_field($body, 'group', '', true);
    $position = api_str_field($body, 'position', '', true);
    $supervisor = api_str_field($body, 'supervisor', '', true);
    $line = api_str_field($body, 'line', 'Line', true);
    $site = api_str_field($body, 'site', '', true);
    $recertify = api_str_field($body, 'recertify', '', true);
    $doh = api_str_field($body, 'doh', 'dohEmploy', false);
    $expire = api_str_field($body, 'expire', '', false);
    $picture = api_sanitize_url(isset($body['picture']) ? $body['picture'] : '');

    if ($en === '' || $name === '' || $group === '' || $position === '' || $line === '' || $site === '' || $recertify === '' || $doh === '' || $expire === '') {
        return null;
    }

    return array(
        'en' => $en,
        'name' => $name,
        'picture' => $picture,
        'group' => $group,
        'position' => $position,
        'supervisor' => $supervisor,
        'line' => $line,
        'site' => $site,
        'recertify' => $recertify,
        'doh' => $doh,
        'expire' => $expire,
        'deleted' => false,
        'hidden' => false,
        'updatedAt' => api_get_now_ms()
    );
}

function api_filter_employees_for_role($employees, $role) {
    if ($role === 'admin' || $role === 'editor' || $role === 'user') {
        return $employees;
    }
    $out = array();
    foreach ($employees as $id => $emp) {
        if (!is_array($emp)) continue;
        if (isset($emp['hidden']) && $emp['hidden']) continue;
        $out[$id] = $emp;
    }
    return $out;
}

function api_default_menu_permissions() {
    return array(
        'dashboard' => array('admin', 'editor', 'user', 'viewer'),
        'employees' => array('admin', 'editor', 'user', 'viewer'),
        'employees_pending_expire' => array('admin', 'editor', 'user', 'viewer'),
        'employees_edit_history' => array('admin', 'editor', 'user', 'viewer'),
        'expire' => array('admin', 'editor', 'user', 'viewer'),
        'expire_exam' => array('admin', 'editor', 'user', 'viewer'),
        'expire_enter_exam' => array('admin', 'editor', 'user', 'viewer'),
        'expire_attempt_cleaner' => array('admin', 'editor', 'user'),
        'expire_moodle_bat' => array('admin'),
        'logs' => array('admin', 'editor', 'user', 'viewer'),
        'users' => array('admin', 'editor', 'user'),
        'company' => array('admin', 'editor', 'user', 'viewer'),
        'company_resigned' => array('admin')
    );
}

function api_sanitize_menu_permissions($raw) {
    $defaults = api_default_menu_permissions();
    $valid_roles = array('admin', 'editor', 'user', 'viewer');
    $out = array();
    foreach ($defaults as $page => $def_roles) {
        if (is_array($raw) && isset($raw[$page]) && is_array($raw[$page])) {
            $picked = array();
            for ($i = 0; $i < count($valid_roles); $i++) {
                $r = $valid_roles[$i];
                if (in_array($r, $raw[$page], true)) {
                    $picked[] = $r;
                }
            }
            $out[$page] = $picked;
        } else {
            $out[$page] = $def_roles;
        }
    }
    if (!in_array('admin', $out['users'], true)) {
        array_unshift($out['users'], 'admin');
    }
    if (!in_array('admin', $out['company_resigned'], true)) {
        array_unshift($out['company_resigned'], 'admin');
    }
    if (!in_array('admin', $out['expire_moodle_bat'], true)) {
        array_unshift($out['expire_moodle_bat'], 'admin');
    }
    if (!in_array('admin', $out['employees_pending_expire'], true)) {
        array_unshift($out['employees_pending_expire'], 'admin');
    }
    if (!in_array('admin', $out['employees_edit_history'], true)) {
        array_unshift($out['employees_edit_history'], 'admin');
    }
    return $out;
}

function api_filter_users_for_role($users, $role) {
    if ($role === 'admin' || !is_array($users)) {
        return $users;
    }
    if ($role === 'viewer') {
        return array();
    }
    $out = array();
    foreach ($users as $uname => $u) {
        if ($uname === 'admin') {
            continue;
        }
        $u_role = (is_array($u) && isset($u['role']) && is_string($u['role'])) ? strtolower(trim($u['role'])) : '';
        if ($u_role === 'admin') {
            continue;
        }
        if ($role === 'user' && $u_role !== 'viewer') {
            continue;
        }
        $out[$uname] = $u;
    }
    return $out;
}

function api_output_full_data(&$db, $role) {
    $visible_employees = api_filter_employees_for_role($db['employees'], $role);
    $visible_users = api_filter_users_for_role($db['users'], $role);
    $menu_perms = api_sanitize_menu_permissions(isset($db['menuPermissions']) ? $db['menuPermissions'] : null);
    $pending_map = api_compute_pending_expire_map($db);
    $pending_hidden_ids = array_keys($pending_map);
    $can_view_pending = isset($menu_perms['employees_pending_expire']) && is_array($menu_perms['employees_pending_expire']) && in_array($role, $menu_perms['employees_pending_expire'], true);
    $pending_items = array();
    if ($can_view_pending) {
        $pending_items = array_values($pending_map);
        usort($pending_items, 'api_sort_pending_expire_items');
    }
    echo '{"version":' . php4_json_encode($db['version'])
        . ',"employees":' . php4_json_encode_object($visible_employees)
        . ',"lists":' . php4_json_encode($db['lists'])
        . ',"logs":' . php4_json_encode_object($db['logs'])
        . ',"users":' . php4_json_encode_object(api_sanitize_users_map($visible_users))
        . ',"menuPermissions":' . php4_json_encode_object($menu_perms)
        . ',"pendingExpireHiddenIds":' . php4_json_encode($pending_hidden_ids)
        . ',"pendingExpireItems":' . php4_json_encode($pending_items)
        . '}';
    exit;
}

/* Route dispatch */
$action = isset($_GET['action']) ? trim($_GET['action']) : '';
$method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';

if ($action === 'logo') {
    if (!file_exists(LOGO_FILE)) {
        api_send_error(404, 'Not Found', 'Logo not uploaded');
    }
    $logo = api_read_guarded_data(LOGO_FILE, null);
    if (!is_array($logo) || !isset($logo['mime']) || !isset($logo['data'])) {
        api_send_error(404, 'Not Found', 'Logo not found');
    }
    $allowed_mimes = array('image/png', 'image/jpeg', 'image/gif', 'image/webp');
    if (!in_array($logo['mime'], $allowed_mimes, true)) {
        api_send_error(404, 'Not Found', 'Invalid logo');
    }
    $etag = '"' . md5($logo['data']) . '"';
    $inm = isset($_SERVER['HTTP_IF_NONE_MATCH']) ? trim($_SERVER['HTTP_IF_NONE_MATCH']) : '';
    header('Cache-Control: public, max-age=86400');
    header('Pragma: public');
    header('ETag: ' . $etag);
    header('X-Content-Type-Options: nosniff');
    if ($inm === $etag) {
        api_send_status(304, 'Not Modified');
        exit;
    }
    $bin = base64_decode($logo['data']);
    header('Content-Type: ' . $logo['mime']);
    header('Content-Length: ' . strlen($bin));
    echo $bin;
    exit;
}

if ($action === 'version') {
    api_require_session_only();
    $fast_ver = api_read_version_fast();
    if ($fast_ver !== null) {
        api_send_json(array('version' => $fast_ver), 200, 'OK');
    }
    $db = api_load_db();
    api_write_version_file($db['version']);
    api_send_json(array('version' => $db['version']), 200, 'OK');
}

$db = api_load_db();

if ($action === 'download_moodle_bat') {
    $session = api_require_auth($db);
    $menu_perms = api_sanitize_menu_permissions(isset($db['menuPermissions']) ? $db['menuPermissions'] : null);
    $allowed_roles = isset($menu_perms['expire_moodle_bat']) && is_array($menu_perms['expire_moodle_bat']) ? $menu_perms['expire_moodle_bat'] : array('admin');
    if (!in_array($session['role'], $allowed_roles, true)) {
        api_send_error(403, 'Forbidden', 'คุณไม่มีสิทธิ์ดาวน์โหลดไฟล์ติดตั้ง Install_UTL_Moodle_Redirect.bat');
    }
    $bat_file = dirname(__FILE__) . '/Install_UTL_Moodle_Redirect.bat';
    if (!file_exists($bat_file) || !is_readable($bat_file)) {
        api_send_error(404, 'Not Found', 'ไม่พบไฟล์ Install_UTL_Moodle_Redirect.bat บนเซิร์ฟเวอร์ กรุณาอัปโหลดไฟล์ไว้ในโฟลเดอร์เดียวกับ api.php');
    }
    $fp = @fopen($bat_file, 'rb');
    if (!$fp) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถอ่านไฟล์ Install_UTL_Moodle_Redirect.bat ได้');
    }
    $size = @filesize($bat_file);
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="Install_UTL_Moodle_Redirect.bat"');
    header('X-Content-Type-Options: nosniff');
    if ($size !== false && $size >= 0) {
        header('Content-Length: ' . $size);
    }
    while (!feof($fp)) {
        echo fread($fp, 8192);
    }
    fclose($fp);
    exit;
}

if ($action === 'auth_status') {
    $db_exists = file_exists(DB_FILE);
    $db_readable = $db_exists && is_readable(DB_FILE);
    $db_size = $db_exists ? @filesize(DB_FILE) : 0;
    $user_count = count($db['users']);
    $dir_writable = is_dir(DATA_DIR) && is_writable(DATA_DIR);
    $db_error = '';
    if (!$db_exists) {
        $db_error = 'ไม่พบไฟล์ data/db.php บนเซิร์ฟเวอร์ (กรุณาอัปโหลดโฟลเดอร์ data/ ที่มีไฟล์ db.php มาด้วย)';
    } else if (!$db_readable) {
        $db_error = 'ไม่สามารถอ่านไฟล์ data/db.php ได้ (กรุณาตรวจสอบสิทธิ์ไฟล์ chmod 664 data/db.php)';
    } else if ($db_size > 100 && $user_count === 0) {
        $db_error = 'พบไฟล์ data/db.php แต่ไม่สามารถอ่านข้อมูลภายในได้ (อาจเกิดจากอัปโหลดโหมด Text หรือ memory_limit ไม่พอ)';
    }
    $sha256_ok = (php4_sha256('abc') === 'ba7816bf8f01cfea414140de5dae2223b00361a396177a9cb410ff61f20015ad');
    $db_writable = $db_exists && is_writable(DB_FILE);
    $sessions_writable = file_exists(SESSIONS_FILE) ? is_writable(SESSIONS_FILE) : $dir_writable;
    api_send_json(array(
        'needsSetup' => (!$db_exists && $user_count === 0),
        'dbExists' => $db_exists,
        'dbReadable' => $db_readable,
        'dbWritable' => $db_writable,
        'sessionsWritable' => $sessions_writable,
        'dbSize' => $db_size,
        'userCount' => $user_count,
        'dataDirWritable' => $dir_writable,
        'sha256Ok' => $sha256_ok,
        'phpVersion' => phpversion(),
        'dbError' => $db_error,
        'ny2027' => api_ny2027_payload()
    ), 200, 'OK');
}

if ($action === 'public_expire') {
    if ($method !== 'GET') {
        api_send_error(405, 'Method Not Allowed', 'Method not allowed');
    }
    $pending_map = api_compute_pending_expire_map($db);
    $public_employees = array();
    foreach ($db['employees'] as $id => $emp) {
        if (!is_array($emp) || (isset($emp['deleted']) && $emp['deleted']) || (isset($emp['hidden']) && $emp['hidden'])) {
            continue;
        }
        if (isset($pending_map[(string)$id])) {
            continue;
        }
        $en = isset($emp['en']) ? (string)$emp['en'] : (isset($emp['EN']) ? (string)$emp['EN'] : '');
        $line = isset($emp['line']) ? (string)$emp['line'] : (isset($emp['Line']) ? (string)$emp['Line'] : '');
        $public_employees[] = array(
            'en' => $en,
            'name' => isset($emp['name']) ? (string)$emp['name'] : '',
            'picture' => api_sanitize_url(isset($emp['picture']) ? $emp['picture'] : ''),
            'group' => isset($emp['group']) ? (string)$emp['group'] : '',
            'position' => isset($emp['position']) ? (string)$emp['position'] : '',
            'supervisor' => isset($emp['supervisor']) ? (string)$emp['supervisor'] : '',
            'line' => $line,
            'site' => isset($emp['site']) ? (string)$emp['site'] : '',
            'recertify' => isset($emp['recertify']) ? (string)$emp['recertify'] : '',
            'expire' => isset($emp['expire']) ? (string)$emp['expire'] : ''
        );
    }
    api_send_json(array(
        'version' => (int)$db['version'],
        'employees' => $public_employees
    ), 200, 'OK');
}

if ($action === 'setup' && $method === 'POST') {
    if (file_exists(DB_FILE) && @filesize(DB_FILE) > 100) {
        api_send_error(403, 'Forbidden', 'พบไฟล์ data/db.php อยู่แล้ว ระบบไม่อนุญาตให้สร้างทับข้อมูลเดิม');
    }
    if (count($db['users']) > 0) {
        api_send_error(403, 'Forbidden', 'Initial setup is already completed.');
    }
    $body = api_read_json_body();
    $password = isset($body['password']) && is_string($body['password']) ? $body['password'] : '';
    $fullName = isset($body['fullName']) && is_string($body['fullName']) && trim($body['fullName']) !== '' ? trim($body['fullName']) : 'Administrator';
    if (strlen($password) < 6) {
        api_send_error(400, 'Bad Request', 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร');
    }
    $salt = php4_random_hex(1);
    $db['users']['admin'] = array(
        'hash' => php4_hash_salted($password, $salt, SALTED_ROUNDS),
        'salt' => $salt,
        'algo' => 'salted-sha256-v1',
        'role' => 'admin',
        'fullName' => $fullName,
        'profilePicture' => '',
        'createdAt' => api_get_now_ms()
    );
    api_add_log($db, 'LOGIN', 'admin', array('note' => 'Initial admin setup completed'), null);
    api_save_db($db);
    $token = api_create_session('admin', 'admin');
    api_send_json(array(
        'token' => $token,
        'user' => api_sanitize_user('admin', $db['users']['admin']),
        'menuPermissions' => api_sanitize_menu_permissions(isset($db['menuPermissions']) ? $db['menuPermissions'] : null)
    ), 200, 'OK');
}

if ($action === 'login' && $method === 'POST') {
    $body = api_read_json_body();
    $username = isset($body['username']) && is_string($body['username']) ? trim($body['username']) : '';
    $password = isset($body['password']) && is_string($body['password']) ? $body['password'] : '';
    if ($username === '' || $password === '' || !api_is_safe_username($username)) {
        api_send_error(400, 'Bad Request', 'Invalid username or password');
    }
    if (!isset($db['users'][$username])) {
        api_send_error(401, 'Unauthorized', 'Invalid username or password');
    }
    $check = api_verify_password($password, $db['users'][$username]);
    if (isset($check['unsupportedAlgo']) && $check['unsupportedAlgo']) {
        api_send_error(401, 'Unauthorized', 'บัญชีนี้ถูกเข้ารหัสแบบ Node.js (scrypt) กรุณาล็อกอินด้วย admin / 222633 / 269100 แล้วตั้งรหัสผ่านใหม่ให้บัญชีนี้ในหน้า User Management');
    }
    if (!$check['valid']) {
        api_send_error(401, 'Unauthorized', 'Invalid username or password');
    }
    if ($check['needsUpgrade']) {
        $salt = php4_random_hex(1);
        $db['users'][$username]['hash'] = php4_hash_salted($password, $salt, SALTED_ROUNDS);
        $db['users'][$username]['salt'] = $salt;
        $db['users'][$username]['algo'] = 'salted-sha256-v1';
    }
    $role = api_is_valid_role($db['users'][$username]['role']) ? $db['users'][$username]['role'] : 'viewer';
    if (api_is_ny2027_active()) {
        $db['users'][$username]['ny2027ReloginAt'] = time();
    }
    api_add_log($db, 'LOGIN', $username, null, null);
    api_save_db($db);
    $token = api_create_session($username, $role);
    api_send_json(array(
        'token' => $token,
        'user' => api_sanitize_user($username, $db['users'][$username]),
        'menuPermissions' => api_sanitize_menu_permissions(isset($db['menuPermissions']) ? $db['menuPermissions'] : null),
        'ny2027' => api_ny2027_payload()
    ), 200, 'OK');
}

if ($action === 'logout' && $method === 'POST') {
    $session = api_require_auth($db, true);
    $sessions = api_load_sessions();
    unset($sessions[$session['token']]);
    api_write_guarded_data(SESSIONS_FILE, $sessions);
    api_add_log($db, 'LOGOUT', $session['username'], null, null);
    api_save_db($db);
    api_send_json(array('ok' => true), 200, 'OK');
}

if ($action === 'me') {
    $session = api_require_auth($db);
    $username = $session['username'];
    api_send_json(array(
        'user' => api_sanitize_user($username, $db['users'][$username]),
        'menuPermissions' => api_sanitize_menu_permissions(isset($db['menuPermissions']) ? $db['menuPermissions'] : null),
        'ny2027' => api_ny2027_payload(),
        'ny2027ReloginDone' => $session['ny2027ReloginDone']
    ), 200, 'OK');
}

if ($action === 'save_theme' && $method === 'POST') {
    $session = api_require_auth($db);
    $username = $session['username'];
    $body = api_read_json_body();
    $theme = isset($body['theme']) && is_string($body['theme']) ? trim($body['theme']) : '';
    if ($theme !== 'dark' && $theme !== 'light') {
        api_send_error(400, 'Bad Request', 'Invalid theme value');
    }
    if (!isset($db['users'][$username]) || !is_array($db['users'][$username])) {
        api_send_error(404, 'Not Found', 'User not found');
    }
    $db['users'][$username]['theme'] = $theme;
    api_save_db($db);
    api_send_json(array('ok' => true, 'theme' => $theme), 200, 'OK');
}

if ($action === 'data') {
    $session = api_require_auth($db);
    api_output_full_data($db, $session['role']);
}

if ($action === 'refresh_log' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    api_add_log($db, 'DATA_UPDATE', $session['username'], array('action' => 'Manual data refresh'), null);
    api_save_db($db);
    api_output_full_data($db, $session['role']);
}

if ($action === 'employee_add' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    $emp = api_clean_employee($body);
    if ($emp === null) {
        api_send_error(400, 'Bad Request', 'กรุณากรอกข้อมูลพนักงานให้ครบถ้วน');
    }
    $id = api_generate_id('emp');
    $db['employees'][$id] = $emp;
    $log = api_add_log($db, 'ADD', $session['username'], array('employee' => $emp['name'], 'EN' => $emp['en']), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'id' => $id, 'employee' => $emp, 'log' => $log, 'version' => $db['version']), 200, 'OK');
}

if ($action === 'employee_edit' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    $id = isset($body['id']) && is_string($body['id']) ? $body['id'] : '';
    if (!api_is_safe_key($id) || !isset($db['employees'][$id])) {
        api_send_error(404, 'Not Found', 'Employee not found');
    }
    $emp = api_clean_employee($body);
    if ($emp === null) {
        api_send_error(400, 'Bad Request', 'กรุณากรอกข้อมูลพนักงานให้ครบถ้วน');
    }
    $old = $db['employees'][$id];
    $changes = array();
    $fields = array('en', 'name', 'group', 'position', 'supervisor', 'line', 'site', 'recertify', 'doh', 'expire', 'picture');
    foreach ($fields as $f) {
        $uf = strtoupper($f);
        $old_val = isset($old[$f]) ? (string)$old[$f] : (isset($old[$uf]) ? (string)$old[$uf] : '');
        $new_val = isset($emp[$f]) ? (string)$emp[$f] : '';
        if ($old_val !== $new_val) {
            $changes[$f] = array('from' => $old_val, 'to' => $new_val);
        }
    }
    $emp['deleted'] = isset($old['deleted']) ? (bool)$old['deleted'] : false;
    $emp['hidden'] = isset($old['hidden']) ? (bool)$old['hidden'] : false;
    if (isset($changes['expire'])) {
        $emp['expireUpdatedAt'] = api_get_now_ms();
    } else if (isset($old['expireUpdatedAt']) && is_numeric($old['expireUpdatedAt'])) {
        $emp['expireUpdatedAt'] = (float)$old['expireUpdatedAt'];
    }
    $db['employees'][$id] = $emp;
    $log = api_add_log($db, 'EDIT', $session['username'], array('employee' => $emp['name'], 'EN' => $emp['en']), $changes);
    api_save_db($db);
    api_send_json(array('ok' => true, 'id' => $id, 'employee' => $emp, 'log' => $log, 'version' => $db['version']), 200, 'OK');
}

if ($action === 'employee_hide' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    $id = isset($body['id']) && is_string($body['id']) ? $body['id'] : '';
    if (!api_is_safe_key($id) || !isset($db['employees'][$id])) {
        api_send_error(404, 'Not Found', 'Employee not found');
    }
    $current_hidden = isset($db['employees'][$id]['hidden']) ? (bool)$db['employees'][$id]['hidden'] : false;
    $next_hidden = isset($body['hidden']) ? (bool)$body['hidden'] : (!$current_hidden);
    $db['employees'][$id]['hidden'] = $next_hidden;
    $db['employees'][$id]['updatedAt'] = api_get_now_ms();
    $emp = $db['employees'][$id];
    $log = api_add_log($db, $next_hidden ? 'HIDE' : 'UNHIDE', $session['username'], array('employee' => $emp['name'], 'EN' => isset($emp['en']) ? $emp['en'] : ''), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'id' => $id, 'hidden' => $next_hidden, 'employee' => $emp, 'log' => $log, 'version' => $db['version']), 200, 'OK');
}

if ($action === 'employee_delete' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    $id = isset($body['id']) && is_string($body['id']) ? $body['id'] : '';
    if (!api_is_safe_key($id) || !isset($db['employees'][$id])) {
        api_send_error(404, 'Not Found', 'Employee not found');
    }
    $db['employees'][$id]['deleted'] = true;
    $db['employees'][$id]['updatedAt'] = api_get_now_ms();
    $emp = $db['employees'][$id];
    $log = api_add_log($db, 'DELETE', $session['username'], array('employee' => $emp['name'], 'EN' => isset($emp['en']) ? $emp['en'] : ''), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'id' => $id, 'employee' => $emp, 'log' => $log, 'version' => $db['version']), 200, 'OK');
}

if ($action === 'employee_restore' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    $id = isset($body['id']) && is_string($body['id']) ? $body['id'] : '';
    if (!api_is_safe_key($id) || !isset($db['employees'][$id])) {
        api_send_error(404, 'Not Found', 'Employee not found');
    }
    $db['employees'][$id]['deleted'] = false;
    $db['employees'][$id]['updatedAt'] = api_get_now_ms();
    $emp = $db['employees'][$id];
    $log = api_add_log($db, 'RESTORE', $session['username'], array('employee' => $emp['name'], 'EN' => isset($emp['en']) ? $emp['en'] : ''), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'id' => $id, 'employee' => $emp, 'log' => $log, 'version' => $db['version']), 200, 'OK');
}

if ($action === 'employee_perm_delete' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    $id = isset($body['id']) && is_string($body['id']) ? $body['id'] : '';
    if (!api_is_safe_key($id) || !isset($db['employees'][$id])) {
        api_send_error(404, 'Not Found', 'Employee not found');
    }
    $emp = $db['employees'][$id];
    unset($db['employees'][$id]);
    $log = api_add_log($db, 'PERMANENT_DELETE', $session['username'], array('employee' => $emp['name'], 'EN' => isset($emp['en']) ? $emp['en'] : ''), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'id' => $id, 'log' => $log, 'version' => $db['version']), 200, 'OK');
}

function api_parse_ymd($str) {
    if (!is_string($str)) return false;
    $str = trim($str);
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $str, $m)) return false;
    $y = (int)$m[1];
    $mo = (int)$m[2];
    $d = (int)$m[3];
    if ($y < 2000 || $y > 2100 || !checkdate($mo, $d, $y)) return false;
    return array('y' => $y, 'm' => $mo, 'd' => $d, 'ymd' => sprintf('%04d-%02d-%02d', $y, $mo, $d));
}

if ($action === 'logs_delete_month' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin'));
    $body = api_read_json_body();
    $mode = isset($body['mode']) && is_string($body['mode']) ? trim($body['mode']) : 'month';
    $period_label = '';
    $range_from = '';
    $range_to = '';
    $target_year = 0;
    $target_month = 0;

    if ($mode === 'month') {
        $year = isset($body['year']) ? (int)$body['year'] : 0;
        $month = isset($body['month']) ? (int)$body['month'] : 0;
        if ($year < 2000 || $year > 2100 || $month < 1 || $month > 12) {
            api_send_error(400, 'Bad Request', 'Invalid year or month');
        }
        $month_names = array('', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
        $target_year = $year;
        $target_month = $month;
        $period_label = $month_names[$month] . ' ' . $year;
    } else if ($mode === 'day') {
        $parsed = api_parse_ymd(isset($body['date']) ? $body['date'] : '');
        if ($parsed === false) {
            api_send_error(400, 'Bad Request', 'Invalid date');
        }
        $range_from = $parsed['ymd'];
        $range_to = $parsed['ymd'];
        $period_label = $parsed['ymd'];
    } else if ($mode === 'week') {
        $parsed = api_parse_ymd(isset($body['date']) ? $body['date'] : '');
        if ($parsed === false) {
            api_send_error(400, 'Bad Request', 'Invalid week date');
        }
        $ts = mktime(12, 0, 0, $parsed['m'], $parsed['d'], $parsed['y']);
        $dow = (int)date('w', $ts);
        $diff_to_mon = ($dow === 0) ? -6 : (1 - $dow);
        $mon_ts = mktime(12, 0, 0, $parsed['m'], $parsed['d'] + $diff_to_mon, $parsed['y']);
        $sun_ts = mktime(12, 0, 0, $parsed['m'], $parsed['d'] + $diff_to_mon + 6, $parsed['y']);
        $range_from = date('Y-m-d', $mon_ts);
        $range_to = date('Y-m-d', $sun_ts);
        $period_label = $range_from . ' to ' . $range_to . ' (Week)';
    } else if ($mode === 'range') {
        $from_p = api_parse_ymd(isset($body['dateFrom']) ? $body['dateFrom'] : '');
        $to_p = api_parse_ymd(isset($body['dateTo']) ? $body['dateTo'] : '');
        if ($from_p === false || $to_p === false) {
            api_send_error(400, 'Bad Request', 'Invalid date range');
        }
        if ($from_p['ymd'] > $to_p['ymd']) {
            api_send_error(400, 'Bad Request', 'Start date must be before or equal to end date');
        }
        $range_from = $from_p['ymd'];
        $range_to = $to_p['ymd'];
        $period_label = $range_from . ' to ' . $range_to;
    } else {
        api_send_error(400, 'Bad Request', 'Invalid delete mode');
    }

    $count = 0;
    foreach ($db['logs'] as $lid => $log) {
        if (!isset($log['at'])) continue;
        $sec = (int)floor((float)$log['at'] / 1000);
        if ($mode === 'month') {
            if ((int)date('Y', $sec) === $target_year && (int)date('n', $sec) === $target_month) {
                unset($db['logs'][$lid]);
                $count++;
            }
        } else {
            $log_ymd = date('Y-m-d', $sec);
            if ($log_ymd >= $range_from && $log_ymd <= $range_to) {
                unset($db['logs'][$lid]);
                $count++;
            }
        }
    }
    api_add_log($db, 'DELETE_LOGS', $session['username'], array('period' => $period_label, 'mode' => $mode, 'count' => $count), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'count' => $count, 'period' => $period_label), 200, 'OK');
}

if ($action === 'user_add' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    $username = isset($body['username']) && is_string($body['username']) ? trim($body['username']) : '';
    $password = isset($body['password']) && is_string($body['password']) ? $body['password'] : '';
    $role = isset($body['role']) && is_string($body['role']) ? trim($body['role']) : '';
    $fullName = isset($body['fullName']) && is_string($body['fullName']) ? trim($body['fullName']) : '';
    $profilePicture = api_sanitize_url(isset($body['profilePicture']) ? $body['profilePicture'] : '');
    if (!api_is_safe_username($username)) {
        api_send_error(400, 'Bad Request', 'Invalid username');
    }
    if ($session['role'] !== 'admin' && strtolower($username) === 'admin') {
        api_send_error(403, 'Forbidden', 'ไม่สามารถเพิ่มหรือแก้ไขบัญชี Admin ได้');
    }
    if (isset($db['users'][$username])) {
        api_send_error(409, 'Conflict', 'Username already exists');
    }
    if (strlen($password) < 4) {
        api_send_error(400, 'Bad Request', 'Password must be at least 4 characters');
    }
    if (!api_is_valid_role($role)) {
        api_send_error(400, 'Bad Request', 'Invalid role');
    }
    $role_lower = strtolower($role);
    if ($session['role'] === 'user' && $role_lower !== 'viewer') {
        api_send_error(403, 'Forbidden', 'User สามารถเพิ่มได้เฉพาะบัญชีระดับ Viewer เท่านั้น');
    }
    if ($session['role'] === 'editor' && $role_lower === 'admin') {
        api_send_error(403, 'Forbidden', 'Editor ไม่สามารถเพิ่มผู้ใช้ระดับ Admin ได้');
    }
    if ($session['role'] === 'user') {
        $role = 'viewer';
    }
    $salt = php4_random_hex(1);
    $db['users'][$username] = array(
        'hash' => php4_hash_salted($password, $salt, SALTED_ROUNDS),
        'salt' => $salt,
        'algo' => 'salted-sha256-v1',
        'role' => $role,
        'fullName' => $fullName,
        'profilePicture' => $profilePicture,
        'createdAt' => api_get_now_ms()
    );
    api_add_log($db, 'USER_ADD', $session['username'], array('username' => $username, 'role' => $role, 'fullName' => $fullName), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'user' => api_sanitize_user($username, $db['users'][$username])), 200, 'OK');
}

if ($action === 'user_edit' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor'));
    $body = api_read_json_body();
    $username = isset($body['username']) && is_string($body['username']) ? trim($body['username']) : '';
    if (!api_is_safe_username($username) || !isset($db['users'][$username])) {
        api_send_error(404, 'Not Found', 'User not found');
    }
    $target_role = isset($db['users'][$username]['role']) ? strtolower(trim($db['users'][$username]['role'])) : '';
    if ($session['role'] !== 'admin' && ($username === 'admin' || $target_role === 'admin')) {
        api_send_error(403, 'Forbidden', 'Editor ไม่สามารถแก้ไขผู้ใช้ระดับ Admin ได้');
    }
    $password = isset($body['password']) && is_string($body['password']) ? $body['password'] : '';
    $role = isset($body['role']) && is_string($body['role']) ? $body['role'] : $db['users'][$username]['role'];
    $fullName = isset($body['fullName']) && is_string($body['fullName']) ? trim($body['fullName']) : (isset($db['users'][$username]['fullName']) ? $db['users'][$username]['fullName'] : '');
    $profilePicture = isset($body['profilePicture']) ? api_sanitize_url($body['profilePicture']) : (isset($db['users'][$username]['profilePicture']) ? $db['users'][$username]['profilePicture'] : '');
    if (!api_is_valid_role($role)) {
        api_send_error(400, 'Bad Request', 'Invalid role');
    }
    if ($session['role'] !== 'admin' && strtolower(trim($role)) === 'admin') {
        api_send_error(403, 'Forbidden', 'Editor ไม่สามารถกำหนดสิทธิ์ระดับ Admin ได้');
    }
    if ($password !== '') {
        if (strlen($password) < 4) {
            api_send_error(400, 'Bad Request', 'Password must be at least 4 characters');
        }
        $salt = php4_random_hex(1);
        $db['users'][$username]['hash'] = php4_hash_salted($password, $salt, SALTED_ROUNDS);
        $db['users'][$username]['salt'] = $salt;
        $db['users'][$username]['algo'] = 'salted-sha256-v1';
    }
    $db['users'][$username]['role'] = ($username === 'admin') ? 'admin' : $role;
    $db['users'][$username]['fullName'] = $fullName;
    $db['users'][$username]['profilePicture'] = $profilePicture;
    api_add_log($db, 'USER_ADD', $session['username'], array('username' => $username, 'role' => $db['users'][$username]['role'], 'fullName' => $fullName), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'user' => api_sanitize_user($username, $db['users'][$username])), 200, 'OK');
}

if ($action === 'user_bulk_role' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin'));
    $body = api_read_json_body();
    $role = isset($body['role']) && is_string($body['role']) ? trim($body['role']) : '';
    $usernames = isset($body['usernames']) && is_array($body['usernames']) ? $body['usernames'] : null;
    if (!api_is_valid_role($role)) {
        api_send_error(400, 'Bad Request', 'Invalid role');
    }
    if ($usernames === null || count($usernames) === 0) {
        api_send_error(400, 'Bad Request', 'กรุณาเลือกผู้ใช้อย่างน้อย 1 คน');
    }
    $updated = array();
    $skipped = array();
    $seen = array();
    for ($i = 0; $i < count($usernames); $i++) {
        if (!is_string($usernames[$i])) continue;
        $u = trim($usernames[$i]);
        if ($u === '' || isset($seen[$u])) continue;
        $seen[$u] = true;
        if ($u === 'admin') {
            $skipped[] = $u;
            continue;
        }
        if (!api_is_safe_username($u) || !isset($db['users'][$u])) {
            $skipped[] = $u;
            continue;
        }
        $db['users'][$u]['role'] = $role;
        $updated[] = $u;
    }
    if (count($updated) === 0) {
        api_send_error(400, 'Bad Request', 'ไม่พบผู้ใช้ที่สามารถเปลี่ยน Role ได้');
    }
    $sessions = api_load_sessions();
    $sessions_changed = false;
    foreach ($sessions as $tok => $s) {
        if (isset($s['username']) && in_array($s['username'], $updated, true)) {
            $sessions[$tok]['role'] = $role;
            $sessions_changed = true;
        }
    }
    if ($sessions_changed) {
        api_write_guarded_data(SESSIONS_FILE, $sessions);
    }
    $log = api_add_log($db, 'USER_ADD', $session['username'], array(
        'action' => 'Bulk role update',
        'role' => $role,
        'count' => count($updated),
        'usernames' => implode(', ', $updated)
    ), null);
    api_save_db($db);
    api_send_json(array(
        'ok' => true,
        'role' => $role,
        'updated' => $updated,
        'skipped' => $skipped,
        'version' => $db['version'],
        'log' => $log
    ), 200, 'OK');
}

if ($action === 'user_delete' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor'));
    $body = api_read_json_body();
    $username = isset($body['username']) && is_string($body['username']) ? trim($body['username']) : '';
    if (!api_is_safe_username($username) || !isset($db['users'][$username])) {
        api_send_error(404, 'Not Found', 'User not found');
    }
    if ($username === 'admin') {
        api_send_error(400, 'Bad Request', 'Cannot delete admin user');
    }
    $target_role = isset($db['users'][$username]['role']) ? strtolower(trim($db['users'][$username]['role'])) : '';
    if ($session['role'] !== 'admin' && $target_role === 'admin') {
        api_send_error(403, 'Forbidden', 'Editor ไม่สามารถลบผู้ใช้ระดับ Admin ได้');
    }
    unset($db['users'][$username]);
    $sessions = api_load_sessions();
    foreach ($sessions as $tok => $s) {
        if (isset($s['username']) && $s['username'] === $username) {
            unset($sessions[$tok]);
        }
    }
    api_write_guarded_data(SESSIONS_FILE, $sessions);
    api_add_log($db, 'DELETE', $session['username'], array('username' => $username), null);
    api_save_db($db);
    api_send_json(array('ok' => true), 200, 'OK');
}

if ($action === 'export') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin'));
    header('Content-Disposition: attachment; filename="recertify-backup.json"');
    echo '{"exportedAt":' . php4_json_encode(date('Y-m-d H:i:s'))
        . ',"employees":' . php4_json_encode_object($db['employees'])
        . ',"lists":' . php4_json_encode($db['lists'])
        . ',"logs":' . php4_json_encode_object($db['logs'])
        . ',"users":' . php4_json_encode_object(api_sanitize_users_map($db['users']))
        . '}';
    exit;
}

if ($action === 'logo_upload' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin'));
    $body = api_read_json_body();
    $data_url = isset($body['dataUrl']) && is_string($body['dataUrl']) ? trim($body['dataUrl']) : '';
    if (!preg_match('/^data:image\/(png|jpeg|jpg|gif|webp);base64,(.+)$/is', $data_url, $matches)) {
        api_send_error(400, 'Bad Request', 'รองรับเฉพาะไฟล์ภาพ PNG, JPG, GIF หรือ WebP เท่านั้น');
    }
    $b64 = preg_replace('/\s+/', '', $matches[2]);
    if ($b64 === '' || !preg_match('/^[A-Za-z0-9+\/=]+$/', $b64)) {
        api_send_error(400, 'Bad Request', 'ข้อมูลรูปภาพไม่ถูกต้อง');
    }
    $bin = base64_decode($b64);
    if ($bin === false || strlen($bin) < 16) {
        api_send_error(400, 'Bad Request', 'ข้อมูลรูปภาพไม่ถูกต้อง');
    }
    if (strlen($bin) > 524288) {
        api_send_error(400, 'Bad Request', 'ขนาดรูปภาพต้องไม่เกิน 512 KB');
    }
    $detected_mime = '';
    if (substr($bin, 0, 8) === "\x89PNG\r\n\x1a\n") {
        $detected_mime = 'image/png';
    } else if (substr($bin, 0, 3) === "\xFF\xD8\xFF") {
        $detected_mime = 'image/jpeg';
    } else if (substr($bin, 0, 6) === 'GIF87a' || substr($bin, 0, 6) === 'GIF89a') {
        $detected_mime = 'image/gif';
    } else if (strlen($bin) >= 12 && substr($bin, 0, 4) === 'RIFF' && substr($bin, 8, 4) === 'WEBP') {
        $detected_mime = 'image/webp';
    } else {
        api_send_error(400, 'Bad Request', 'ไฟล์ที่อัปโหลดไม่ใช่รูปภาพ PNG, JPG, GIF หรือ WebP ที่ถูกต้อง');
    }
    $ver = (int)time();
    $payload = array(
        'mime' => $detected_mime,
        'data' => base64_encode($bin),
        'version' => $ver
    );
    if (!api_write_guarded_data(LOGO_FILE, $payload)) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถบันทึกไฟล์โลโก้ได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/');
    }
    $log = api_add_log($db, 'LOGO_UPDATE', $session['username'], array('mime' => $detected_mime, 'sizeKB' => (int)ceil(strlen($bin) / 1024)), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'url' => 'api.php?action=logo&v=' . $ver, 'version' => $ver, 'log' => $log), 200, 'OK');
}

if ($action === 'logo_reset' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin'));
    if (file_exists(LOGO_FILE)) {
        @unlink(LOGO_FILE);
    }
    $log = api_add_log($db, 'LOGO_RESET', $session['username'], array('action' => 'Reset logo to default'), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'version' => $db['version'], 'log' => $log), 200, 'OK');
}

if ($action === 'site_titles_get' && $method === 'GET') {
    $titles = cs2_load_site_titles(dirname(__FILE__));
    api_send_json(array('ok' => true, 'titles' => $titles, 'defaults' => cs2_default_site_titles()), 200, 'OK');
}

if ($action === 'site_titles_save' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin'));
    $body = api_read_json_body();
    $clean = cs2_sanitize_site_titles($body);
    if (!api_write_guarded_data(SITE_TITLES_FILE, $clean)) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถบันทึกชื่อเว็บเพจได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/');
    }
    $log = api_add_log($db, 'SITE_TITLE_UPDATE', $session['username'], array(
        'mainTitle' => $clean['mainTitle'],
        'mainSubtitle' => $clean['mainSubtitle'],
        'examTitle' => $clean['examTitle'],
        'cleanerTitle' => $clean['cleanerTitle']
    ), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'titles' => $clean, 'version' => $db['version'], 'log' => $log), 200, 'OK');
}

if ($action === 'site_titles_reset' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin'));
    if (file_exists(SITE_TITLES_FILE)) {
        @unlink(SITE_TITLES_FILE);
    }
    $defaults = cs2_default_site_titles();
    $log = api_add_log($db, 'SITE_TITLE_RESET', $session['username'], array('action' => 'Reset site titles to default'), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'titles' => $defaults, 'version' => $db['version'], 'log' => $log), 200, 'OK');
}

if ($action === 'menu_permissions_save' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin'));
    $body = api_read_json_body();
    $raw = isset($body['menuPermissions']) && is_array($body['menuPermissions']) ? $body['menuPermissions'] : null;
    if ($raw === null) {
        api_send_error(400, 'Bad Request', 'ข้อมูลสิทธิ์เมนูไม่ถูกต้อง');
    }
    $clean = api_sanitize_menu_permissions($raw);
    $db['menuPermissions'] = $clean;
    $log = api_add_log($db, 'MENU_PERMISSIONS', $session['username'], array('action' => 'Updated menu visibility by level'), null);
    api_save_db($db);
    api_send_json(array('ok' => true, 'menuPermissions' => $clean, 'version' => $db['version'], 'log' => $log), 200, 'OK');
}

function api_clean_exam_str($val, $max_len) {
    if (!is_string($val) && !is_int($val) && !is_float($val)) {
        return '';
    }
    $s = trim((string)$val);
    if ($s === '') {
        return '';
    }
    if (strlen($s) > $max_len) {
        $s = substr($s, 0, $max_len);
    }
    return $s;
}

function api_clean_exam_code($raw) {
    $s = strtoupper(trim((string)$raw));
    $s = preg_replace('/[^A-Z0-9._-]/', '', $s);
    if (strlen($s) > 64) {
        $s = substr($s, 0, 64);
    }
    return $s;
}

function api_clean_exam_url($url) {
    $s = trim((string)$url);
    if ($s === '') {
        return '';
    }
    if (preg_match('/^https?:\/\/[A-Za-z0-9._~:\-\/\?#\[\]@!\$&\'\(\)\*\+,;=%]+$/', $s)) {
        return substr($s, 0, 500);
    }
    return '';
}

function api_norm_exam_en($en) {
    $s = strtoupper(trim((string)$en));
    if ($s === '' || $s === '-' || $s === 'ไม่ระบุ' || $s === 'N/A') {
        return '';
    }
    $s = preg_replace('/[^A-Z0-9._-]/', '', $s);
    return strlen($s) > 40 ? substr($s, 0, 40) : $s;
}

function api_norm_exam_uid($uid) {
    $s = trim((string)$uid);
    if ($s === '' || $s === '-' || $s === 'N/A') {
        return '';
    }
    $s = preg_replace('/[^A-Za-z0-9._-]/', '', $s);
    return strlen($s) > 40 ? substr($s, 0, 40) : $s;
}

function api_norm_exam_emp_key($en, $uid) {
    $cen = api_norm_exam_en($en);
    if ($cen !== '') {
        return 'EN:' . $cen;
    }
    $cuid = api_norm_exam_uid($uid);
    if ($cuid !== '') {
        return 'UID:' . $cuid;
    }
    return '';
}

function api_empty_exam_plan($en, $uid, $user) {
    return array(
        'en' => api_norm_exam_en($en),
        'uid' => api_norm_exam_uid($uid),
        'user' => api_clean_exam_str($user, 160),
        'active' => array(
            '6m' => array(),
            '1y' => array()
        ),
        'history' => array(),
        'updatedBy' => '',
        'updatedAt' => 0
    );
}

function api_load_exam_plans() {
    $plans = api_read_guarded_data(EXAM_PLANS_FILE, array('byEmployee' => array()));
    if (!is_array($plans) || !isset($plans['byEmployee']) || !is_array($plans['byEmployee'])) {
        return array('byEmployee' => array());
    }
    return $plans;
}

function api_save_exam_plans(&$plans) {
    return api_write_guarded_data(EXAM_PLANS_FILE, $plans);
}

function api_find_exam_plan_key(&$plans, $en, $uid) {
    $cen = api_norm_exam_en($en);
    $cuid = api_norm_exam_uid($uid);
    if ($cen !== '' && isset($plans['byEmployee']['EN:' . $cen])) {
        return 'EN:' . $cen;
    }
    if ($cuid !== '' && isset($plans['byEmployee']['UID:' . $cuid])) {
        return 'UID:' . $cuid;
    }
    foreach ($plans['byEmployee'] as $k => $rec) {
        if (!is_array($rec)) {
            continue;
        }
        if ($cen !== '' && isset($rec['en']) && api_norm_exam_en($rec['en']) === $cen) {
            return $k;
        }
        if ($cuid !== '' && isset($rec['uid']) && api_norm_exam_uid($rec['uid']) === $cuid) {
            return $k;
        }
    }
    return '';
}

function api_sanitize_exam_course_list($raw, $username) {
    $out = array();
    $seen = array();
    if (!is_array($raw)) {
        return $out;
    }
    $now = api_get_now_ms();
    foreach ($raw as $item) {
        if (!is_array($item)) {
            continue;
        }
        $code = api_clean_exam_code(isset($item['code']) ? $item['code'] : '');
        if ($code === '' || isset($seen[$code])) {
            continue;
        }
        $seen[$code] = true;
        $added_at = isset($item['addedAt']) && is_numeric($item['addedAt']) ? (float)$item['addedAt'] : $now;
        $added_by = api_clean_exam_str(isset($item['addedBy']) ? $item['addedBy'] : '', 60);
        if ($added_by === '') {
            $added_by = (string)$username;
        }
        $out[] = array(
            'code' => $code,
            'title' => api_clean_exam_str(isset($item['title']) ? $item['title'] : '', 280),
            'url' => api_clean_exam_url(isset($item['url']) ? $item['url'] : ''),
            'addedBy' => $added_by,
            'addedAt' => $added_at
        );
        if (count($out) >= 200) {
            break;
        }
    }
    return $out;
}

function api_sanitize_exam_snapshot_courses($raw) {
    $out = array();
    $seen = array();
    if (!is_array($raw)) {
        return $out;
    }
    foreach ($raw as $item) {
        if (!is_array($item)) {
            continue;
        }
        $code = api_clean_exam_code(isset($item['code']) ? $item['code'] : '');
        if ($code === '' || isset($seen[$code])) {
            continue;
        }
        $seen[$code] = true;
        $st = isset($item['status']) ? (string)$item['status'] : 'not_taken';
        if ($st !== 'passed' && $st !== 'failed' && $st !== 'not_taken') {
            $st = 'not_taken';
        }
        $pct = null;
        if (isset($item['scorePercent']) && is_numeric($item['scorePercent'])) {
            $p = (float)$item['scorePercent'];
            if ($p >= 0 && $p <= 100) {
                $pct = round($p, 2);
            }
        }
        $out[] = array(
            'code' => $code,
            'title' => api_clean_exam_str(isset($item['title']) ? $item['title'] : '', 280),
            'url' => api_clean_exam_url(isset($item['url']) ? $item['url'] : ''),
            'status' => $st,
            'scorePercent' => $pct,
            'scoreRaw' => api_clean_exam_str(isset($item['scoreRaw']) ? $item['scoreRaw'] : '-', 60),
            'displayDate' => api_clean_exam_str(isset($item['displayDate']) ? $item['displayDate'] : '-', 120)
        );
        if (count($out) >= 200) {
            break;
        }
    }
    return $out;
}

function api_default_exam_blocks() {
    return array(
        array('id' => 'cert_YEAR', 'label' => 'YEAR', 'kind' => 'certify', 'certifyCode' => 'YEAR', 'hidden' => false),
        array('id' => 'cert_AUTO', 'label' => 'AUTO', 'kind' => 'certify', 'certifyCode' => 'AUTO', 'hidden' => false),
        array('id' => 'required', 'label' => 'วิชาสอบประจำรอบ', 'kind' => 'builtin_cat', 'certifyCode' => '', 'hidden' => true),
        array('id' => 'general', 'label' => 'วิชาทั่วไป', 'kind' => 'builtin_cat', 'certifyCode' => '', 'hidden' => true),
        array('id' => '6m', 'label' => 'สอบรอบ 6 เดือน', 'kind' => 'cycle', 'certifyCode' => '', 'hidden' => true),
        array('id' => '1y', 'label' => 'สอบครบปี', 'kind' => 'cycle', 'certifyCode' => '', 'hidden' => true)
    );
}

function api_is_valid_exam_block_id($id) {
    if (!is_string($id) || strlen($id) < 1 || strlen($id) > 48) {
        return false;
    }
    if ($id === '__proto__' || $id === 'constructor' || $id === 'prototype' || $id === 'all') {
        return false;
    }
    return (preg_match('/^[a-zA-Z0-9_-]{1,48}$/', $id) ? true : false);
}

function api_sanitize_exam_blocks($raw) {
    $out = array();
    $seen = array();
    if (!is_array($raw)) {
        return api_default_exam_blocks();
    }
    foreach ($raw as $item) {
        if (!is_array($item)) {
            continue;
        }
        $id = isset($item['id']) ? trim((string)$item['id']) : '';
        if (!api_is_valid_exam_block_id($id) || isset($seen[$id])) {
            continue;
        }
        $label = api_clean_exam_str(isset($item['label']) ? $item['label'] : '', 60);
        if ($label === '') {
            continue;
        }
        $kind = isset($item['kind']) ? (string)$item['kind'] : 'certify';
        if ($kind !== 'certify' && $kind !== 'cycle' && $kind !== 'builtin_cat') {
            $kind = 'certify';
        }
        $cert_code = api_clean_exam_code(isset($item['certifyCode']) ? $item['certifyCode'] : '');
        if ($kind === 'certify' && $cert_code === '') {
            $cert_code = api_clean_exam_code(preg_replace('/^cert_/', '', $id));
        }
        $hidden = (isset($item['hidden']) && $item['hidden']) ? true : false;
        $seen[$id] = true;
        $out[] = array(
            'id' => $id,
            'label' => $label,
            'kind' => $kind,
            'certifyCode' => $cert_code,
            'hidden' => $hidden
        );
        if (count($out) >= 30) {
            break;
        }
    }
    return $out;
}

function api_get_exam_recertify_types(&$db) {
    $defaults = array('YEAR', 'AUTO', 'SECURE');
    if (!isset($db['lists']) || !is_array($db['lists']) || !isset($db['lists']['recertifyTypes']) || !is_array($db['lists']['recertifyTypes'])) {
        return $defaults;
    }
    $out = array();
    $seen = array();
    foreach ($db['lists']['recertifyTypes'] as $t) {
        $ct = api_clean_exam_str($t, 40);
        $uk = strtoupper($ct);
        if ($ct !== '' && !isset($seen[$uk])) {
            $seen[$uk] = true;
            $out[] = $ct;
        }
    }
    return count($out) > 0 ? $out : $defaults;
}

function api_get_exam_blocks_from_store(&$plans) {
    if (isset($plans['blocks']) && is_array($plans['blocks'])) {
        return api_sanitize_exam_blocks($plans['blocks']);
    }
    return api_default_exam_blocks();
}

function api_normalize_exam_plan_out($plan) {
    if (!is_array($plan)) {
        return api_empty_exam_plan('', '', '');
    }
    $active_raw = isset($plan['active']) && is_array($plan['active']) ? $plan['active'] : array();
    $active = array();
    foreach ($active_raw as $bk => $blist) {
        $sk = (string)$bk;
        if (!api_is_valid_exam_block_id($sk)) {
            continue;
        }
        $active[$sk] = is_array($blist) ? array_values($blist) : array();
    }
    if (!isset($active['6m'])) {
        $active['6m'] = array();
    }
    if (!isset($active['1y'])) {
        $active['1y'] = array();
    }
    $hist = isset($plan['history']) && is_array($plan['history']) ? array_values($plan['history']) : array();
    return array(
        'en' => isset($plan['en']) ? (string)$plan['en'] : '',
        'uid' => isset($plan['uid']) ? (string)$plan['uid'] : '',
        'user' => isset($plan['user']) ? (string)$plan['user'] : '',
        'active' => $active,
        'history' => $hist,
        'updatedBy' => isset($plan['updatedBy']) ? (string)$plan['updatedBy'] : '',
        'updatedAt' => isset($plan['updatedAt']) ? $plan['updatedAt'] : 0
    );
}

function api_exam_cycle_label($cycle, $fallback_label, &$blocks) {
    $clean_fb = api_clean_exam_str($fallback_label, 80);
    if ($clean_fb !== '') {
        return $clean_fb;
    }
    foreach ($blocks as $b) {
        if (isset($b['id']) && (string)$b['id'] === (string)$cycle) {
            return (string)$b['label'];
        }
    }
    if ($cycle === '6m') return 'สอบรอบ 6 เดือน';
    if ($cycle === '1y') return 'สอบครบปี';
    return (string)$cycle;
}

function api_optional_auth(&$db) {
    $token = api_get_token();
    if ($token === '') {
        return null;
    }
    $sessions = api_load_sessions();
    if (!isset($sessions[$token])) {
        return null;
    }
    $sess = $sessions[$token];
    $username = isset($sess['username']) ? $sess['username'] : '';
    if ($username === '' || !isset($db['users'][$username])) {
        return null;
    }
    $role = isset($db['users'][$username]['role']) ? $db['users'][$username]['role'] : 'viewer';
    return array('token' => $token, 'username' => $username, 'role' => $role);
}

function api_sort_cert_records_cmp($a, $b) {
    $da = isset($a['daysLeft']) && is_int($a['daysLeft']) ? $a['daysLeft'] : 999999;
    $db = isset($b['daysLeft']) && is_int($b['daysLeft']) ? $b['daysLeft'] : 999999;
    if ($da === $db) {
        return 0;
    }
    return ($da < $db) ? -1 : 1;
}

function api_get_employee_cert_records(&$db, $en) {
    $out = array();
    $norm_en = api_norm_exam_en($en);
    if ($norm_en === '' || !isset($db['employees']) || !is_array($db['employees'])) {
        return $out;
    }
    foreach ($db['employees'] as $emp_id => $emp) {
        if (!is_array($emp)) {
            continue;
        }
        if (!empty($emp['deleted']) || !empty($emp['hidden'])) {
            continue;
        }
        $raw_en = isset($emp['en']) ? $emp['en'] : (isset($emp['EN']) ? $emp['EN'] : '');
        if (api_norm_exam_en($raw_en) !== $norm_en) {
            continue;
        }
        $cert = strtoupper(trim(isset($emp['recertify']) ? (string)$emp['recertify'] : ''));
        if ($cert === '') {
            continue;
        }
        $expire = trim(isset($emp['expire']) ? (string)$emp['expire'] : '');
        $days_left = api_compute_days_left($expire);
        $status = 'Active';
        if ($days_left !== null) {
            if ($days_left < 0) {
                $status = 'Expired';
            } else if ($days_left <= 30) {
                $status = 'Expiring Soon';
            }
        }
        $out[] = array(
            'empId' => (string)$emp_id,
            'certify' => $cert,
            'expireDate' => $expire,
            'daysLeft' => $days_left,
            'status' => $status,
            'site' => isset($emp['site']) ? (string)$emp['site'] : '',
            'line' => isset($emp['line']) ? (string)$emp['line'] : (isset($emp['Line']) ? (string)$emp['Line'] : '')
        );
    }
    if (count($out) > 1) {
        usort($out, 'api_sort_cert_records_cmp');
    }
    return $out;
}

if ($action === 'exam_plans_get') {
    $en = isset($_GET['en']) ? $_GET['en'] : '';
    $uid = isset($_GET['uid']) ? $_GET['uid'] : '';
    $plans = api_load_exam_plans();
    $blocks = api_get_exam_blocks_from_store($plans);
    $recert_types = api_get_exam_recertify_types($db);
    $cert_records = api_get_employee_cert_records($db, $en);
    $found_key = api_find_exam_plan_key($plans, $en, $uid);
    if ($found_key !== '' && isset($plans['byEmployee'][$found_key])) {
        api_send_json(array(
            'ok' => true,
            'plan' => api_normalize_exam_plan_out($plans['byEmployee'][$found_key]),
            'blocks' => $blocks,
            'recertifyTypes' => $recert_types,
            'certRecords' => $cert_records
        ), 200, 'OK');
    }
    api_send_json(array(
        'ok' => true,
        'plan' => api_empty_exam_plan($en, $uid, ''),
        'blocks' => $blocks,
        'recertifyTypes' => $recert_types,
        'certRecords' => $cert_records
    ), 200, 'OK');
}

if ($action === 'exam_blocks_save' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    if (!isset($body['blocks']) || !is_array($body['blocks'])) {
        api_send_error(400, 'Bad Request', 'ข้อมูลรายการบล็อคไม่ถูกต้อง');
    }
    $clean_blocks = api_sanitize_exam_blocks($body['blocks']);
    $plans = api_load_exam_plans();
    $plans['blocks'] = $clean_blocks;
    if (!api_save_exam_plans($plans)) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถบันทึกไฟล์ data/exam_plans.php ได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/');
    }
    $log = api_add_log($db, 'EXAM_BLOCKS_SAVE', $session['username'], array(
        'blockCount' => count($clean_blocks)
    ), null);
    api_save_db($db);
    api_send_json(array(
        'ok' => true,
        'blocks' => $clean_blocks,
        'recertifyTypes' => api_get_exam_recertify_types($db),
        'log' => $log
    ), 200, 'OK');
}

if ($action === 'exam_plan_save' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    $en = isset($body['en']) ? $body['en'] : '';
    $uid = isset($body['uid']) ? $body['uid'] : '';
    $user = isset($body['user']) ? $body['user'] : '';
    $cycle = isset($body['cycle']) ? trim((string)$body['cycle']) : '';
    if (!api_is_valid_exam_block_id($cycle)) {
        api_send_error(400, 'Bad Request', 'รหัสบล็อค/รอบการสอบไม่ถูกต้อง');
    }
    $emp_key = api_norm_exam_emp_key($en, $uid);
    if ($emp_key === '') {
        api_send_error(400, 'Bad Request', 'ไม่พบรหัสพนักงาน (EN/UID) สำหรับบันทึกรายวิชา');
    }
    $raw_courses = isset($body['courses']) && is_array($body['courses']) ? $body['courses'] : array();
    $clean_courses = api_sanitize_exam_course_list($raw_courses, $session['username']);

    $plans = api_load_exam_plans();
    $blocks = api_get_exam_blocks_from_store($plans);
    $existing_key = api_find_exam_plan_key($plans, $en, $uid);
    if ($existing_key !== '' && isset($plans['byEmployee'][$existing_key])) {
        $rec = api_normalize_exam_plan_out($plans['byEmployee'][$existing_key]);
        if ($existing_key !== $emp_key) {
            unset($plans['byEmployee'][$existing_key]);
        }
    } else {
        $rec = api_empty_exam_plan($en, $uid, $user);
    }

    if (api_norm_exam_en($en) !== '') {
        $rec['en'] = api_norm_exam_en($en);
    }
    if (api_norm_exam_uid($uid) !== '') {
        $rec['uid'] = api_norm_exam_uid($uid);
    }
    if (api_clean_exam_str($user, 160) !== '') {
        $rec['user'] = api_clean_exam_str($user, 160);
    }
    $rec['active'][$cycle] = $clean_courses;
    $rec['updatedBy'] = $session['username'];
    $rec['updatedAt'] = api_get_now_ms();
    $plans['byEmployee'][$emp_key] = $rec;

    if (!api_save_exam_plans($plans)) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถบันทึกไฟล์ data/exam_plans.php ได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/');
    }

    $cycle_label = api_exam_cycle_label($cycle, isset($body['cycleLabel']) ? $body['cycleLabel'] : '', $blocks);
    $log = api_add_log($db, 'EXAM_PLAN_SAVE', $session['username'], array(
        'employee' => $rec['en'] !== '' ? $rec['en'] : $rec['uid'],
        'name' => $rec['user'],
        'cycle' => $cycle_label,
        'courseCount' => count($clean_courses)
    ), null);
    api_save_db($db);

    api_send_json(array('ok' => true, 'plan' => api_normalize_exam_plan_out($rec), 'log' => $log), 200, 'OK');
}

if ($action === 'exam_plan_archive_round' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    $en = isset($body['en']) ? $body['en'] : '';
    $uid = isset($body['uid']) ? $body['uid'] : '';
    $user = isset($body['user']) ? $body['user'] : '';
    $cycle = isset($body['cycle']) ? trim((string)$body['cycle']) : '';
    if (!api_is_valid_exam_block_id($cycle)) {
        api_send_error(400, 'Bad Request', 'รหัสบล็อค/รอบการสอบไม่ถูกต้อง');
    }
    $emp_key = api_norm_exam_emp_key($en, $uid);
    if ($emp_key === '') {
        api_send_error(400, 'Bad Request', 'ไม่พบรหัสพนักงาน (EN/UID) สำหรับบันทึกประวัติ');
    }
    $round_label = api_clean_exam_str(isset($body['roundLabel']) ? $body['roundLabel'] : '', 160);
    if ($round_label === '') {
        api_send_error(400, 'Bad Request', 'กรุณาระบุชื่อรอบการสอบ');
    }
    $note = api_clean_exam_str(isset($body['note']) ? $body['note'] : '', 500);
    $raw_courses = isset($body['courses']) && is_array($body['courses']) ? $body['courses'] : array();
    $snap_courses = api_sanitize_exam_snapshot_courses($raw_courses);
    if (count($snap_courses) === 0) {
        api_send_error(400, 'Bad Request', 'ยังไม่มีรายวิชาในรอบนี้สำหรับบันทึกเป็นประวัติ');
    }

    $auto_saved = !empty($body['autoSaved']);
    $signature = api_clean_exam_str(isset($body['signature']) ? $body['signature'] : '', 80);

    $passed = 0;
    $failed = 0;
    $not_taken = 0;
    foreach ($snap_courses as $sc) {
        if ($sc['status'] === 'passed') {
            $passed++;
        } else if ($sc['status'] === 'failed') {
            $failed++;
        } else {
            $not_taken++;
        }
    }

    $plans = api_load_exam_plans();
    $blocks = api_get_exam_blocks_from_store($plans);
    $cycle_label = api_exam_cycle_label($cycle, isset($body['cycleLabel']) ? $body['cycleLabel'] : '', $blocks);
    $existing_key = api_find_exam_plan_key($plans, $en, $uid);
    if ($existing_key !== '' && isset($plans['byEmployee'][$existing_key])) {
        $rec = api_normalize_exam_plan_out($plans['byEmployee'][$existing_key]);
        if ($existing_key !== $emp_key) {
            unset($plans['byEmployee'][$existing_key]);
        }
    } else {
        $rec = api_empty_exam_plan($en, $uid, $user);
    }

    if (api_norm_exam_en($en) !== '') {
        $rec['en'] = api_norm_exam_en($en);
    }
    if (api_norm_exam_uid($uid) !== '') {
        $rec['uid'] = api_norm_exam_uid($uid);
    }
    if (api_clean_exam_str($user, 160) !== '') {
        $rec['user'] = api_clean_exam_str($user, 160);
    }

    $now_ms = api_get_now_ms();
    $today_ymd = date('Y-m-d', (int)floor($now_ms / 1000));
    $summary_obj = array(
        'total' => count($snap_courses),
        'passed' => $passed,
        'failed' => $failed,
        'notTaken' => $not_taken
    );

    if ($auto_saved) {
        $same_day_idx = -1;
        $h_count = count($rec['history']);
        for ($hi = 0; $hi < $h_count; $hi++) {
            $h = $rec['history'][$hi];
            if (!is_array($h)) {
                continue;
            }
            $h_cycle = isset($h['cycle']) ? (string)$h['cycle'] : '';
            if ($h_cycle !== $cycle) {
                continue;
            }
            $h_sig = isset($h['signature']) ? (string)$h['signature'] : '';
            if ($signature !== '' && $h_sig === $signature) {
                api_send_json(array('ok' => true, 'skipped' => true, 'entry' => $h, 'plan' => api_normalize_exam_plan_out($rec)), 200, 'OK');
            }
            if ($same_day_idx === -1 && !empty($h['autoSaved'])) {
                $h_saved_at = isset($h['savedAt']) ? (float)$h['savedAt'] : 0;
                $h_ymd = $h_saved_at > 0 ? date('Y-m-d', (int)floor($h_saved_at / 1000)) : '';
                if ($h_ymd === $today_ymd) {
                    $same_day_idx = $hi;
                }
            }
        }
        if ($same_day_idx >= 0) {
            $existing_entry = $rec['history'][$same_day_idx];
            $existing_entry['cycleLabel'] = $cycle_label;
            $existing_entry['roundLabel'] = $round_label;
            if ($note !== '') {
                $existing_entry['note'] = $note;
            }
            $existing_entry['signature'] = $signature;
            $existing_entry['savedBy'] = $session['username'];
            $existing_entry['savedAt'] = $now_ms;
            $existing_entry['autoSaved'] = true;
            $existing_entry['summary'] = $summary_obj;
            $existing_entry['courses'] = $snap_courses;
            $rec['history'][$same_day_idx] = $existing_entry;
            $rec['updatedBy'] = $session['username'];
            $rec['updatedAt'] = $now_ms;
            $plans['byEmployee'][$emp_key] = $rec;
            if (!api_save_exam_plans($plans)) {
                api_send_error(500, 'Internal Server Error', 'ไม่สามารถบันทึกไฟล์ data/exam_plans.php ได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/');
            }
            api_send_json(array('ok' => true, 'updated' => true, 'entry' => $existing_entry, 'plan' => api_normalize_exam_plan_out($rec)), 200, 'OK');
        }
    }

    $entry = array(
        'id' => api_generate_id('rnd'),
        'cycle' => $cycle,
        'cycleLabel' => $cycle_label,
        'roundLabel' => $round_label,
        'note' => $note,
        'savedBy' => $session['username'],
        'savedAt' => $now_ms,
        'autoSaved' => $auto_saved ? true : false,
        'signature' => $signature,
        'summary' => $summary_obj,
        'courses' => $snap_courses
    );

    array_unshift($rec['history'], $entry);
    if (count($rec['history']) > 50) {
        $rec['history'] = array_slice($rec['history'], 0, 50);
    }
    $rec['updatedBy'] = $session['username'];
    $rec['updatedAt'] = $now_ms;
    $plans['byEmployee'][$emp_key] = $rec;

    if (!api_save_exam_plans($plans)) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถบันทึกไฟล์ data/exam_plans.php ได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/');
    }

    $log = api_add_log($db, $auto_saved ? 'EXAM_PLAN_ROUND_AUTO_SAVE' : 'EXAM_PLAN_ROUND_SAVE', $session['username'], array(
        'employee' => $rec['en'] !== '' ? $rec['en'] : $rec['uid'],
        'name' => $rec['user'],
        'cycle' => $cycle_label,
        'roundLabel' => $round_label,
        'courseCount' => count($snap_courses)
    ), null);
    api_save_db($db);

    api_send_json(array('ok' => true, 'entry' => $entry, 'plan' => api_normalize_exam_plan_out($rec), 'log' => $log), 200, 'OK');
}

if ($action === 'exam_plan_history_update' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    $en = isset($body['en']) ? $body['en'] : '';
    $uid = isset($body['uid']) ? $body['uid'] : '';
    $history_id = api_clean_exam_str(isset($body['historyId']) ? $body['historyId'] : '', 80);
    if ($history_id === '') {
        api_send_error(400, 'Bad Request', 'ไม่พบรหัสประวัติรอบการสอบที่ต้องการแก้ไข');
    }
    $round_label = api_clean_exam_str(isset($body['roundLabel']) ? $body['roundLabel'] : '', 160);
    if ($round_label === '') {
        api_send_error(400, 'Bad Request', 'กรุณาระบุชื่อรอบการสอบ');
    }
    $note = api_clean_exam_str(isset($body['note']) ? $body['note'] : '', 500);
    $raw_courses = isset($body['courses']) && is_array($body['courses']) ? $body['courses'] : null;

    $plans = api_load_exam_plans();
    $blocks = api_get_exam_blocks_from_store($plans);
    $found_key = api_find_exam_plan_key($plans, $en, $uid);
    if ($found_key === '' || !isset($plans['byEmployee'][$found_key])) {
        api_send_error(404, 'Not Found', 'ไม่พบข้อมูลแผนการสอบของพนักงานนี้');
    }

    $rec = api_normalize_exam_plan_out($plans['byEmployee'][$found_key]);
    $found_idx = -1;
    $h_count = count($rec['history']);
    for ($hi = 0; $hi < $h_count; $hi++) {
        $h = $rec['history'][$hi];
        if (is_array($h) && isset($h['id']) && (string)$h['id'] === $history_id) {
            $found_idx = $hi;
            break;
        }
    }
    if ($found_idx === -1) {
        api_send_error(404, 'Not Found', 'ไม่พบประวัติรอบการสอบที่ต้องการแก้ไข');
    }

    $entry = $rec['history'][$found_idx];
    if (isset($body['cycle'])) {
        $new_cycle = trim((string)$body['cycle']);
        if (api_is_valid_exam_block_id($new_cycle)) {
            $entry['cycle'] = $new_cycle;
            $entry['cycleLabel'] = api_exam_cycle_label($new_cycle, isset($body['cycleLabel']) ? $body['cycleLabel'] : '', $blocks);
        }
    }
    $entry['roundLabel'] = $round_label;
    $entry['note'] = $note;

    if ($raw_courses !== null) {
        $snap_courses = api_sanitize_exam_snapshot_courses($raw_courses);
        if (count($snap_courses) === 0) {
            api_send_error(400, 'Bad Request', 'ต้องมีรายวิชาอย่างน้อย 1 วิชาในประวัติรอบการสอบ');
        }
        $passed = 0;
        $failed = 0;
        $not_taken = 0;
        foreach ($snap_courses as $sc) {
            if ($sc['status'] === 'passed') {
                $passed++;
            } else if ($sc['status'] === 'failed') {
                $failed++;
            } else {
                $not_taken++;
            }
        }
        $entry['courses'] = $snap_courses;
        $entry['summary'] = array(
            'total' => count($snap_courses),
            'passed' => $passed,
            'failed' => $failed,
            'notTaken' => $not_taken
        );
    }

    $now_ms = api_get_now_ms();
    $entry['autoSaved'] = false;
    $entry['editedBy'] = $session['username'];
    $entry['editedAt'] = $now_ms;
    $rec['history'][$found_idx] = $entry;
    $rec['updatedBy'] = $session['username'];
    $rec['updatedAt'] = $now_ms;
    $plans['byEmployee'][$found_key] = $rec;

    if (!api_save_exam_plans($plans)) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถบันทึกไฟล์ data/exam_plans.php ได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/');
    }

    $log = api_add_log($db, 'EXAM_PLAN_ROUND_UPDATE', $session['username'], array(
        'employee' => $rec['en'] !== '' ? $rec['en'] : $rec['uid'],
        'roundLabel' => $round_label,
        'courseCount' => isset($entry['summary']['total']) ? $entry['summary']['total'] : 0
    ), null);
    api_save_db($db);

    api_send_json(array('ok' => true, 'entry' => $entry, 'plan' => api_normalize_exam_plan_out($rec), 'log' => $log), 200, 'OK');
}

if ($action === 'exam_plan_history_delete' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    $en = isset($body['en']) ? $body['en'] : '';
    $uid = isset($body['uid']) ? $body['uid'] : '';
    $history_id = api_clean_exam_str(isset($body['historyId']) ? $body['historyId'] : '', 80);
    if ($history_id === '') {
        api_send_error(400, 'Bad Request', 'ไม่พบรหัสประวัติรอบการสอบที่ต้องการลบ');
    }

    $plans = api_load_exam_plans();
    $found_key = api_find_exam_plan_key($plans, $en, $uid);
    if ($found_key === '' || !isset($plans['byEmployee'][$found_key])) {
        api_send_error(404, 'Not Found', 'ไม่พบข้อมูลแผนการสอบของพนักงานนี้');
    }

    $rec = api_normalize_exam_plan_out($plans['byEmployee'][$found_key]);
    $kept = array();
    $removed = null;
    foreach ($rec['history'] as $h) {
        if (is_array($h) && isset($h['id']) && (string)$h['id'] === $history_id) {
            $removed = $h;
            continue;
        }
        $kept[] = $h;
    }
    if ($removed === null) {
        api_send_error(404, 'Not Found', 'ไม่พบประวัติรอบการสอบที่ต้องการลบ');
    }

    $rec['history'] = $kept;
    $rec['updatedBy'] = $session['username'];
    $rec['updatedAt'] = api_get_now_ms();
    $plans['byEmployee'][$found_key] = $rec;

    if (!api_save_exam_plans($plans)) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถบันทึกไฟล์ data/exam_plans.php ได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/');
    }

    $log = api_add_log($db, 'EXAM_PLAN_ROUND_DELETE', $session['username'], array(
        'employee' => $rec['en'] !== '' ? $rec['en'] : $rec['uid'],
        'roundLabel' => isset($removed['roundLabel']) ? $removed['roundLabel'] : $history_id
    ), null);
    api_save_db($db);

    api_send_json(array('ok' => true, 'plan' => api_normalize_exam_plan_out($rec), 'log' => $log), 200, 'OK');
}

function api_exam_cycle_to_certify($cycle, $cycle_label) {
    $c = trim((string)$cycle);
    if (strpos($c, 'cert_') === 0) {
        $code = strtoupper(trim(substr($c, 5)));
        if ($code !== '') {
            return $code;
        }
    }
    $lbl = strtoupper(trim((string)$cycle_label));
    if ($c !== '6m' && $c !== '1y' && $c !== 'required' && $c !== 'general' && $lbl !== '' && preg_match('/^[A-Z0-9._-]{1,32}$/', $lbl)) {
        return $lbl;
    }
    return '';
}

function api_compute_days_left($expire_str) {
    $s = trim((string)$expire_str);
    if ($s === '') {
        return null;
    }
    $today = mktime(0, 0, 0, (int)date('n'), (int)date('j'), (int)date('Y'));
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $s, $m)) {
        $exp_ts = mktime(0, 0, 0, (int)$m[2], (int)$m[3], (int)$m[1]);
    } else {
        $parsed = @strtotime($s);
        if ($parsed === false || $parsed === -1) {
            return null;
        }
        $exp_ts = mktime(0, 0, 0, (int)date('n', $parsed), (int)date('j', $parsed), (int)date('Y', $parsed));
    }
    return (int)round(($exp_ts - $today) / 86400);
}

function api_sort_pending_expire_items($a, $b) {
    $da = isset($a['daysLeft']) && is_int($a['daysLeft']) ? $a['daysLeft'] : 999999;
    $db = isset($b['daysLeft']) && is_int($b['daysLeft']) ? $b['daysLeft'] : 999999;
    if ($da !== $db) {
        return ($da < $db) ? -1 : 1;
    }
    $pa = isset($a['passedAt']) ? (float)$a['passedAt'] : 0;
    $pb = isset($b['passedAt']) ? (float)$b['passedAt'] : 0;
    if ($pa === $pb) {
        return 0;
    }
    return ($pa > $pb) ? -1 : 1;
}

function api_compute_pending_expire_map(&$db) {
    $emp_by_en = array();
    if (isset($db['employees']) && is_array($db['employees'])) {
        foreach ($db['employees'] as $emp_id => $emp) {
            if (!is_array($emp)) {
                continue;
            }
            if (!empty($emp['deleted']) || !empty($emp['hidden'])) {
                continue;
            }
            $raw_en = isset($emp['en']) ? $emp['en'] : (isset($emp['EN']) ? $emp['EN'] : '');
            $norm_en = api_norm_exam_en($raw_en);
            if ($norm_en === '') {
                continue;
            }
            $cert = strtoupper(trim(isset($emp['recertify']) ? (string)$emp['recertify'] : ''));
            if (!isset($emp_by_en[$norm_en])) {
                $emp_by_en[$norm_en] = array();
            }
            $emp_by_en[$norm_en][] = array(
                'id' => (string)$emp_id,
                'emp' => $emp,
                'certify' => $cert
            );
        }
    }

    $plans = api_load_exam_plans();
    $best_by_emp_id = array();
    if (!isset($plans['byEmployee']) || !is_array($plans['byEmployee'])) {
        return $best_by_emp_id;
    }
    foreach ($plans['byEmployee'] as $pk => $rec) {
        if (!is_array($rec) || !isset($rec['history']) || !is_array($rec['history']) || count($rec['history']) === 0) {
            continue;
        }
        $norm_en = api_norm_exam_en(isset($rec['en']) ? $rec['en'] : '');
        if ($norm_en === '' || !isset($emp_by_en[$norm_en])) {
            continue;
        }
        $latest_by_cycle = array();
        $h_count = count($rec['history']);
        for ($hi = 0; $hi < $h_count; $hi++) {
            $h = $rec['history'][$hi];
            if (!is_array($h)) {
                continue;
            }
            $cyc = isset($h['cycle']) ? trim((string)$h['cycle']) : '';
            if ($cyc === '') {
                $cyc = '_default';
            }
            $h_saved = isset($h['savedAt']) && is_numeric($h['savedAt']) ? (float)$h['savedAt'] : 0;
            $h_edited = isset($h['editedAt']) && is_numeric($h['editedAt']) ? (float)$h['editedAt'] : 0;
            $h_ts = ($h_edited > $h_saved) ? $h_edited : $h_saved;
            if (!isset($latest_by_cycle[$cyc]) || $h_ts > $latest_by_cycle[$cyc]['ts']) {
                $latest_by_cycle[$cyc] = array('ts' => $h_ts, 'entry' => $h);
            }
        }
        foreach ($latest_by_cycle as $cyc => $wrap) {
            $h = $wrap['entry'];
            $passed_at = $wrap['ts'];
            $total = 0;
            $passed = 0;
            $failed = 0;
            $not_taken = 0;
            if (isset($h['summary']) && is_array($h['summary'])) {
                $total = isset($h['summary']['total']) ? (int)$h['summary']['total'] : 0;
                $passed = isset($h['summary']['passed']) ? (int)$h['summary']['passed'] : 0;
                $failed = isset($h['summary']['failed']) ? (int)$h['summary']['failed'] : 0;
                $not_taken = isset($h['summary']['notTaken']) ? (int)$h['summary']['notTaken'] : 0;
            } else if (isset($h['courses']) && is_array($h['courses'])) {
                $total = count($h['courses']);
                for ($ci = 0; $ci < $total; $ci++) {
                    $c_row = $h['courses'][$ci];
                    $st = (is_array($c_row) && isset($c_row['status'])) ? (string)$c_row['status'] : 'not_taken';
                    if ($st === 'passed') {
                        $passed++;
                    } else if ($st === 'failed') {
                        $failed++;
                    } else {
                        $not_taken++;
                    }
                }
            }
            if ($total <= 0 || $passed !== $total || $failed !== 0 || $not_taken !== 0) {
                continue;
            }
            $cycle_label = isset($h['cycleLabel']) ? (string)$h['cycleLabel'] : '';
            $cert_code = api_exam_cycle_to_certify($cyc, $cycle_label);
            $candidates = $emp_by_en[$norm_en];
            for ($ei = 0; $ei < count($candidates); $ei++) {
                $cand = $candidates[$ei];
                if ($cert_code !== '' && $cand['certify'] !== $cert_code) {
                    continue;
                }
                $emp = $cand['emp'];
                $exp_updated = (isset($emp['expireUpdatedAt']) && is_numeric($emp['expireUpdatedAt'])) ? (float)$emp['expireUpdatedAt'] : 0;
                if ($exp_updated > 0 && $exp_updated >= $passed_at) {
                    continue;
                }
                $eid = $cand['id'];
                if (isset($best_by_emp_id[$eid]) && $best_by_emp_id[$eid]['passedAt'] >= $passed_at) {
                    continue;
                }
                $expire_val = isset($emp['expire']) ? (string)$emp['expire'] : '';
                $days_left = api_compute_days_left($expire_val);
                $status_val = 'Active';
                if ($days_left !== null) {
                    if ($days_left < 0) {
                        $status_val = 'Expired';
                    } else if ($days_left <= 30) {
                        $status_val = 'Expiring Soon';
                    }
                }
                $best_by_emp_id[$eid] = array(
                    'empId' => $eid,
                    'en' => isset($emp['en']) ? (string)$emp['en'] : (isset($emp['EN']) ? (string)$emp['EN'] : $norm_en),
                    'name' => isset($emp['name']) ? (string)$emp['name'] : '',
                    'picture' => isset($emp['picture']) ? (string)$emp['picture'] : '',
                    'site' => isset($emp['site']) ? (string)$emp['site'] : '',
                    'line' => isset($emp['line']) ? (string)$emp['line'] : (isset($emp['Line']) ? (string)$emp['Line'] : ''),
                    'position' => isset($emp['position']) ? (string)$emp['position'] : '',
                    'supervisor' => isset($emp['supervisor']) ? (string)$emp['supervisor'] : '',
                    'recertify' => $cand['certify'],
                    'expire' => $expire_val,
                    'daysLeft' => $days_left,
                    'status' => $status_val,
                    'cycle' => $cyc,
                    'cycleLabel' => $cycle_label !== '' ? $cycle_label : $cand['certify'],
                    'roundLabel' => isset($h['roundLabel']) ? (string)$h['roundLabel'] : '',
                    'passed' => $passed,
                    'total' => $total,
                    'passedAt' => $passed_at,
                    'savedBy' => isset($h['savedBy']) ? (string)$h['savedBy'] : '',
                    'historyId' => isset($h['id']) ? (string)$h['id'] : ''
                );
            }
        }
    }
    return $best_by_emp_id;
}

if ($action === 'exam_passed_pending') {
    $session = api_require_auth($db);
    $menu_perms = api_sanitize_menu_permissions(isset($db['menuPermissions']) ? $db['menuPermissions'] : null);
    $allowed_pending_roles = isset($menu_perms['employees_pending_expire']) && is_array($menu_perms['employees_pending_expire']) ? $menu_perms['employees_pending_expire'] : array('admin');
    if (!in_array($session['role'], $allowed_pending_roles, true)) {
        api_send_error(403, 'Forbidden', 'คุณไม่มีสิทธิ์ดูรายการรออัปเดตวันหมดอายุ');
    }
    $best_by_emp_id = api_compute_pending_expire_map($db);
    $items = array_values($best_by_emp_id);
    usort($items, 'api_sort_pending_expire_items');
    api_send_json(array('ok' => true, 'count' => count($items), 'items' => $items), 200, 'OK');
}

if ($action === 'exam_submit_completed' && $method === 'POST') {
    $opt_session = api_optional_auth($db);
    $body = api_read_json_body();
    $en = isset($body['en']) ? $body['en'] : '';
    $uid = isset($body['uid']) ? $body['uid'] : '';
    $user = isset($body['user']) ? $body['user'] : '';
    $cycle = isset($body['cycle']) ? trim((string)$body['cycle']) : '';
    if (!api_is_valid_exam_block_id($cycle)) {
        api_send_error(400, 'Bad Request', 'รหัสบล็อค/รอบการสอบไม่ถูกต้อง');
    }
    $site_titles_meta = cs2_load_site_titles(dirname(__FILE__));
    $api_site_title = $site_titles_meta['mainTitle'];
    $norm_en = api_norm_exam_en($en);
    if ($norm_en === '') {
        api_send_error(400, 'Bad Request', 'ไม่พบรหัสพนักงาน (EN) สำหรับส่งผลสอบไปที่ ' . $api_site_title);
    }
    $raw_courses = isset($body['courses']) && is_array($body['courses']) ? $body['courses'] : array();
    $snap_courses = api_sanitize_exam_snapshot_courses($raw_courses);
    $total = count($snap_courses);
    if ($total === 0) {
        api_send_error(400, 'Bad Request', 'ยังไม่มีรายวิชาในบล็อคนี้สำหรับส่งผลสอบ');
    }
    $passed = 0;
    $failed = 0;
    $not_taken = 0;
    $passed_codes = array();
    foreach ($snap_courses as $sc) {
        if ($sc['status'] === 'passed') {
            $passed++;
            $passed_codes[$sc['code']] = true;
        } else if ($sc['status'] === 'failed') {
            $failed++;
        } else {
            $not_taken++;
        }
    }
    if ($passed !== $total || $failed !== 0 || $not_taken !== 0) {
        api_send_error(400, 'Bad Request', 'ต้องสอบผ่านครบ 100% ทุกรายวิชาก่อนอัปเดตไปที่ ' . $api_site_title);
    }

    $plans = api_load_exam_plans();
    $blocks = api_get_exam_blocks_from_store($plans);
    $cycle_label = api_exam_cycle_label($cycle, isset($body['cycleLabel']) ? $body['cycleLabel'] : '', $blocks);
    $cert_code = api_exam_cycle_to_certify($cycle, $cycle_label);

    $emp_certs = api_get_employee_cert_records($db, $norm_en);
    if (count($emp_certs) === 0) {
        api_send_error(404, 'Not Found', 'ไม่พบข้อมูลพนักงานรหัส ' . $norm_en . ' ในระบบ ' . $api_site_title);
    }
    $matched_emp_count = 0;
    for ($ei = 0; $ei < count($emp_certs); $ei++) {
        if ($cert_code === '' || $emp_certs[$ei]['certify'] === $cert_code) {
            $matched_emp_count++;
        }
    }
    if ($matched_emp_count === 0) {
        api_send_error(404, 'Not Found', 'ไม่พบรายการ Certify ' . $cert_code . ' ของพนักงานรหัส ' . $norm_en . ' ในระบบ ' . $api_site_title);
    }

    $emp_key = api_norm_exam_emp_key($norm_en, $uid);
    $existing_key = api_find_exam_plan_key($plans, $norm_en, $uid);
    if ($existing_key !== '' && isset($plans['byEmployee'][$existing_key])) {
        $rec = api_normalize_exam_plan_out($plans['byEmployee'][$existing_key]);
        if ($existing_key !== $emp_key) {
            unset($plans['byEmployee'][$existing_key]);
        }
    } else {
        $rec = api_empty_exam_plan($norm_en, $uid, $user);
    }

    /* Verify every assigned course in active[$cycle] (if configured) is passed */
    if (isset($rec['active']) && is_array($rec['active']) && isset($rec['active'][$cycle]) && is_array($rec['active'][$cycle]) && count($rec['active'][$cycle]) > 0) {
        $assigned_list = $rec['active'][$cycle];
        for ($ai = 0; $ai < count($assigned_list); $ai++) {
            $acode = isset($assigned_list[$ai]['code']) ? api_clean_exam_code($assigned_list[$ai]['code']) : '';
            if ($acode !== '' && !isset($passed_codes[$acode])) {
                api_send_error(400, 'Bad Request', 'ยังสอบไม่ครบทุกรายวิชาที่กำหนดในบล็อคนี้ (ขาด ' . $acode . ')');
            }
        }
    }

    $rec['en'] = $norm_en;
    if (api_norm_exam_uid($uid) !== '') {
        $rec['uid'] = api_norm_exam_uid($uid);
    }
    if (api_clean_exam_str($user, 160) !== '') {
        $rec['user'] = api_clean_exam_str($user, 160);
    }

    $now_ms = api_get_now_ms();
    $today_ymd = date('Y-m-d', (int)floor($now_ms / 1000));
    $actor = ($opt_session !== null && isset($opt_session['username']) && $opt_session['username'] !== '')
        ? $opt_session['username']
        : ('EMP:' . $norm_en);
    $round_label = api_clean_exam_str(isset($body['roundLabel']) ? $body['roundLabel'] : '', 160);
    if ($round_label === '') {
        $round_label = $cycle_label . ' (' . ((int)date('Y') + 543) . ')';
    }
    $signature = api_clean_exam_str(isset($body['signature']) ? $body['signature'] : '', 80);
    $summary_obj = array(
        'total' => $total,
        'passed' => $passed,
        'failed' => 0,
        'notTaken' => 0
    );

    $same_day_idx = -1;
    $h_count = count($rec['history']);
    for ($hi = 0; $hi < $h_count; $hi++) {
        $h = $rec['history'][$hi];
        if (!is_array($h)) {
            continue;
        }
        $h_cycle = isset($h['cycle']) ? (string)$h['cycle'] : '';
        if ($h_cycle !== $cycle) {
            continue;
        }
        $h_saved_at = isset($h['savedAt']) ? (float)$h['savedAt'] : 0;
        $h_ymd = $h_saved_at > 0 ? date('Y-m-d', (int)floor($h_saved_at / 1000)) : '';
        if ($h_ymd === $today_ymd && (!empty($h['submittedToCs2']) || !empty($h['autoSaved']))) {
            $same_day_idx = $hi;
            break;
        }
    }

    if ($same_day_idx >= 0) {
        $entry = $rec['history'][$same_day_idx];
        $entry['cycleLabel'] = $cycle_label;
        $entry['roundLabel'] = $round_label;
        $entry['note'] = 'อัปเดตการสอบเสร็จสิ้นจากหน้า UTL e-Learning';
        $entry['savedBy'] = $actor;
        $entry['savedAt'] = $now_ms;
        $entry['autoSaved'] = false;
        $entry['submittedToCs2'] = true;
        $entry['signature'] = $signature;
        $entry['summary'] = $summary_obj;
        $entry['courses'] = $snap_courses;
        $rec['history'][$same_day_idx] = $entry;
    } else {
        $entry = array(
            'id' => api_generate_id('rnd'),
            'cycle' => $cycle,
            'cycleLabel' => $cycle_label,
            'roundLabel' => $round_label,
            'note' => 'อัปเดตการสอบเสร็จสิ้นจากหน้า UTL e-Learning',
            'savedBy' => $actor,
            'savedAt' => $now_ms,
            'autoSaved' => false,
            'submittedToCs2' => true,
            'signature' => $signature,
            'summary' => $summary_obj,
            'courses' => $snap_courses
        );
        array_unshift($rec['history'], $entry);
        if (count($rec['history']) > 50) {
            $rec['history'] = array_slice($rec['history'], 0, 50);
        }
    }

    $rec['updatedBy'] = $actor;
    $rec['updatedAt'] = $now_ms;
    $plans['byEmployee'][$emp_key] = $rec;

    if (!api_save_exam_plans($plans)) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถบันทึกไฟล์ data/exam_plans.php ได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/');
    }

    $log = api_add_log($db, 'EXAM_SUBMIT_COMPLETE', $actor, array(
        'employee' => $norm_en,
        'name' => $rec['user'],
        'cycle' => $cycle_label,
        'roundLabel' => $round_label,
        'passed' => $passed,
        'total' => $total
    ), null);
    api_save_db($db);

    api_send_json(array(
        'ok' => true,
        'entry' => $entry,
        'plan' => api_normalize_exam_plan_out($rec),
        'matchedCount' => $matched_emp_count,
        'log' => $log
    ), 200, 'OK');
}

if ($action === 'exam_sync_current' && $method === 'POST') {
    $session = api_require_auth($db);
    api_require_role($session, array('admin', 'editor', 'user'));
    $body = api_read_json_body();
    $en = isset($body['en']) ? $body['en'] : '';
    $uid = isset($body['uid']) ? $body['uid'] : '';
    $user = isset($body['user']) ? $body['user'] : '';
    $cycle = isset($body['cycle']) ? trim((string)$body['cycle']) : '';
    if (!api_is_valid_exam_block_id($cycle)) {
        api_send_error(400, 'Bad Request', 'รหัสบล็อค/รอบการสอบไม่ถูกต้อง');
    }
    $site_titles_meta = cs2_load_site_titles(dirname(__FILE__));
    $api_site_title = $site_titles_meta['mainTitle'];
    $norm_en = api_norm_exam_en($en);
    if ($norm_en === '') {
        api_send_error(400, 'Bad Request', 'ไม่พบรหัสพนักงาน (EN) สำหรับอัปเดตข้อมูลไปที่ ' . $api_site_title);
    }
    $raw_courses = isset($body['courses']) && is_array($body['courses']) ? $body['courses'] : array();
    $snap_courses = api_sanitize_exam_snapshot_courses($raw_courses);
    $total = count($snap_courses);
    if ($total === 0) {
        api_send_error(400, 'Bad Request', 'ยังไม่มีรายวิชาในบล็อคนี้สำหรับอัปเดตไปที่ ' . $api_site_title);
    }
    $passed = 0;
    $failed = 0;
    $not_taken = 0;
    foreach ($snap_courses as $sc) {
        if ($sc['status'] === 'passed') {
            $passed++;
        } else if ($sc['status'] === 'failed') {
            $failed++;
        } else {
            $not_taken++;
        }
    }
    $is_complete = ($total > 0 && $passed === $total && $failed === 0 && $not_taken === 0);

    $plans = api_load_exam_plans();
    $blocks = api_get_exam_blocks_from_store($plans);
    $cycle_label = api_exam_cycle_label($cycle, isset($body['cycleLabel']) ? $body['cycleLabel'] : '', $blocks);
    $cert_code = api_exam_cycle_to_certify($cycle, $cycle_label);

    $emp_certs = api_get_employee_cert_records($db, $norm_en);
    if (count($emp_certs) === 0) {
        api_send_error(404, 'Not Found', 'ไม่พบข้อมูลพนักงานรหัส ' . $norm_en . ' ในระบบ ' . $api_site_title);
    }
    $matched_emp_count = 0;
    for ($ei = 0; $ei < count($emp_certs); $ei++) {
        if ($cert_code === '' || $emp_certs[$ei]['certify'] === $cert_code) {
            $matched_emp_count++;
        }
    }
    if ($matched_emp_count === 0) {
        api_send_error(404, 'Not Found', 'ไม่พบรายการ Certify ' . $cert_code . ' ของพนักงานรหัส ' . $norm_en . ' ในระบบ ' . $api_site_title);
    }

    $emp_key = api_norm_exam_emp_key($norm_en, $uid);
    $existing_key = api_find_exam_plan_key($plans, $norm_en, $uid);
    if ($existing_key !== '' && isset($plans['byEmployee'][$existing_key])) {
        $rec = api_normalize_exam_plan_out($plans['byEmployee'][$existing_key]);
        if ($existing_key !== $emp_key) {
            unset($plans['byEmployee'][$existing_key]);
        }
    } else {
        $rec = api_empty_exam_plan($norm_en, $uid, $user);
    }

    /* Check if latest history snapshot for this cycle was previously 100% passed */
    $was_complete = false;
    $prev_latest_ts = -1;
    $h_count = count($rec['history']);
    for ($hi = 0; $hi < $h_count; $hi++) {
        $h = $rec['history'][$hi];
        if (!is_array($h)) {
            continue;
        }
        $h_cycle = isset($h['cycle']) ? (string)$h['cycle'] : '';
        if ($h_cycle !== $cycle) {
            continue;
        }
        $h_saved = isset($h['savedAt']) && is_numeric($h['savedAt']) ? (float)$h['savedAt'] : 0;
        $h_edited = isset($h['editedAt']) && is_numeric($h['editedAt']) ? (float)$h['editedAt'] : 0;
        $h_ts = ($h_edited > $h_saved) ? $h_edited : $h_saved;
        if ($h_ts > $prev_latest_ts) {
            $prev_latest_ts = $h_ts;
            $pt = isset($h['summary']['total']) ? (int)$h['summary']['total'] : 0;
            $pp = isset($h['summary']['passed']) ? (int)$h['summary']['passed'] : 0;
            $pf = isset($h['summary']['failed']) ? (int)$h['summary']['failed'] : 0;
            $pn = isset($h['summary']['notTaken']) ? (int)$h['summary']['notTaken'] : 0;
            $was_complete = ($pt > 0 && $pp === $pt && $pf === 0 && $pn === 0);
        }
    }

    $rec['en'] = $norm_en;
    if (api_norm_exam_uid($uid) !== '') {
        $rec['uid'] = api_norm_exam_uid($uid);
    }
    if (api_clean_exam_str($user, 160) !== '') {
        $rec['user'] = api_clean_exam_str($user, 160);
    }

    $now_ms = api_get_now_ms();
    $today_ymd = date('Y-m-d', (int)floor($now_ms / 1000));
    $actor = $session['username'];

    /* Sync assigned courses in active[$cycle] with current block courses while preserving metadata */
    $existing_active_map = array();
    if (isset($rec['active']) && is_array($rec['active']) && isset($rec['active'][$cycle]) && is_array($rec['active'][$cycle])) {
        for ($ai = 0; $ai < count($rec['active'][$cycle]); $ai++) {
            $ait = $rec['active'][$cycle][$ai];
            if (is_array($ait) && isset($ait['code'])) {
                $ac = api_clean_exam_code($ait['code']);
                if ($ac !== '') {
                    $existing_active_map[$ac] = $ait;
                }
            }
        }
    }
    $synced_active = array();
    for ($si = 0; $si < count($snap_courses); $si++) {
        $sc = $snap_courses[$si];
        $sc_code = $sc['code'];
        if (isset($existing_active_map[$sc_code])) {
            $ait = $existing_active_map[$sc_code];
            if ($sc['title'] !== '') {
                $ait['title'] = $sc['title'];
            }
            if ($sc['url'] !== '') {
                $ait['url'] = $sc['url'];
            }
            $synced_active[] = $ait;
        } else {
            $synced_active[] = array(
                'code' => $sc_code,
                'title' => $sc['title'],
                'url' => $sc['url'],
                'addedBy' => $actor,
                'addedAt' => $now_ms
            );
        }
    }
    $rec['active'][$cycle] = $synced_active;

    $round_label = api_clean_exam_str(isset($body['roundLabel']) ? $body['roundLabel'] : '', 160);
    if ($round_label === '') {
        $round_label = $cycle_label . ' (' . ((int)date('Y') + 543) . ')';
    }
    $signature = api_clean_exam_str(isset($body['signature']) ? $body['signature'] : '', 80);
    $summary_obj = array(
        'total' => $total,
        'passed' => $passed,
        'failed' => $failed,
        'notTaken' => $not_taken
    );
    $sync_note = $is_complete
        ? ('อัปเดตข้อมูลผลการสอบปัจจุบัน (ผ่านครบ ' . $passed . '/' . $total . ' วิชา) ไปที่ ' . $api_site_title)
        : ('อัปเดตข้อมูลผลการสอบปัจจุบัน (' . $passed . '/' . $total . ' วิชา · ไม่ผ่าน ' . $failed . ' · ยังไม่สอบ ' . $not_taken . ') ไปที่ ' . $api_site_title);

    $same_day_idx = -1;
    for ($hi = 0; $hi < $h_count; $hi++) {
        $h = $rec['history'][$hi];
        if (!is_array($h)) {
            continue;
        }
        $h_cycle = isset($h['cycle']) ? (string)$h['cycle'] : '';
        if ($h_cycle !== $cycle) {
            continue;
        }
        $h_saved_at = isset($h['savedAt']) ? (float)$h['savedAt'] : 0;
        $h_ymd = $h_saved_at > 0 ? date('Y-m-d', (int)floor($h_saved_at / 1000)) : '';
        if ($h_ymd === $today_ymd && (!empty($h['syncedToCs2']) || !empty($h['submittedToCs2']) || !empty($h['autoSaved']))) {
            $same_day_idx = $hi;
            break;
        }
    }

    if ($same_day_idx >= 0) {
        $entry = $rec['history'][$same_day_idx];
        $entry['cycleLabel'] = $cycle_label;
        $entry['roundLabel'] = $round_label;
        $entry['note'] = $sync_note;
        $entry['savedBy'] = $actor;
        $entry['savedAt'] = $now_ms;
        $entry['editedBy'] = $actor;
        $entry['editedAt'] = $now_ms;
        $entry['autoSaved'] = false;
        $entry['syncedToCs2'] = true;
        $entry['submittedToCs2'] = $is_complete ? true : false;
        $entry['signature'] = $signature;
        $entry['summary'] = $summary_obj;
        $entry['courses'] = $snap_courses;
        $rec['history'][$same_day_idx] = $entry;
    } else {
        $entry = array(
            'id' => api_generate_id('rnd'),
            'cycle' => $cycle,
            'cycleLabel' => $cycle_label,
            'roundLabel' => $round_label,
            'note' => $sync_note,
            'savedBy' => $actor,
            'savedAt' => $now_ms,
            'autoSaved' => false,
            'syncedToCs2' => true,
            'submittedToCs2' => $is_complete ? true : false,
            'signature' => $signature,
            'summary' => $summary_obj,
            'courses' => $snap_courses
        );
        array_unshift($rec['history'], $entry);
        if (count($rec['history']) > 50) {
            $rec['history'] = array_slice($rec['history'], 0, 50);
        }
    }

    $rec['updatedBy'] = $actor;
    $rec['updatedAt'] = $now_ms;
    $plans['byEmployee'][$emp_key] = $rec;

    if (!api_save_exam_plans($plans)) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถบันทึกไฟล์ data/exam_plans.php ได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/');
    }

    $pending_cleared = ($was_complete && !$is_complete);
    $log = api_add_log($db, 'EXAM_SYNC_CS2', $actor, array(
        'employee' => $norm_en,
        'name' => $rec['user'],
        'cycle' => $cycle_label,
        'roundLabel' => $round_label,
        'passed' => $passed,
        'failed' => $failed,
        'notTaken' => $not_taken,
        'total' => $total,
        'status' => $is_complete ? 'completed' : 'in_progress'
    ), null);
    api_save_db($db);

    api_send_json(array(
        'ok' => true,
        'entry' => $entry,
        'plan' => api_normalize_exam_plan_out($rec),
        'matchedCount' => $matched_emp_count,
        'isComplete' => $is_complete,
        'pendingCleared' => $pending_cleared,
        'log' => $log
    ), 200, 'OK');
}

if ($action === 'exam_attempt_clean_log' && $method === 'POST') {
    $session = api_require_auth($db);
    $menu_perms = api_sanitize_menu_permissions(isset($db['menuPermissions']) ? $db['menuPermissions'] : null);
    $allowed_cleaner_roles = isset($menu_perms['expire_attempt_cleaner']) && is_array($menu_perms['expire_attempt_cleaner']) ? $menu_perms['expire_attempt_cleaner'] : array('admin', 'editor', 'user');
    if (!in_array($session['role'], $allowed_cleaner_roles, true)) {
        api_send_error(403, 'Forbidden', 'คุณไม่มีสิทธิ์ใช้งานฟังก์ชันลบประวัติการสอบ');
    }
    $body = api_read_json_body();

    $en = strtoupper(api_clean_exam_str(isset($body['en']) ? $body['en'] : '', 40));
    $uid = api_clean_exam_str(isset($body['uid']) ? $body['uid'] : '', 40);
    $user_name = api_clean_exam_str(isset($body['user']) ? $body['user'] : '', 160);
    $course_code = strtoupper(api_clean_exam_str(isset($body['courseCode']) ? $body['courseCode'] : '', 40));
    $quiz_id_raw = api_clean_exam_str(isset($body['quizId']) ? $body['quizId'] : '', 24);
    $quiz_id = preg_match('/^\d{1,12}$/', $quiz_id_raw) ? $quiz_id_raw : '';
    $certify = strtoupper(api_clean_exam_str(isset($body['certify']) ? $body['certify'] : '', 48));
    $mode_raw = api_clean_exam_str(isset($body['mode']) ? $body['mode'] : 'moodle_form_submit', 32);
    $clean_mode = ($mode_raw === 'manual_log') ? 'manual_log' : 'moodle_form_submit';
    $note = api_clean_exam_str(isset($body['note']) ? $body['note'] : '', 300);

    $attempt_ids = array();
    if (isset($body['attemptIds']) && is_array($body['attemptIds'])) {
        $seen_ids = array();
        foreach ($body['attemptIds'] as $aid) {
            $clean_aid = api_clean_exam_str($aid, 48);
            if ($clean_aid !== '' && !isset($seen_ids[$clean_aid])) {
                $seen_ids[$clean_aid] = true;
                $attempt_ids[] = $clean_aid;
                if (count($attempt_ids) >= 100) {
                    break;
                }
            }
        }
    }

    if ($en === '' && $uid === '' && $quiz_id === '' && count($attempt_ids) === 0) {
        api_send_error(400, 'Bad Request', 'กรุณาระบุข้อมูลพนักงาน รหัสแบบทดสอบ หรือรายการที่ลบอย่างน้อย 1 รายการ');
    }

    $emp_label = $en !== '' ? $en : ($uid !== '' ? ('UID:' . $uid) : ($user_name !== '' ? $user_name : '-'));
    $log = api_add_log($db, 'EXAM_ATTEMPT_CLEAN', $session['username'], array(
        'employee' => $emp_label,
        'EN' => $en,
        'uid' => $uid,
        'name' => $user_name,
        'certify' => $certify,
        'courseCode' => $course_code,
        'quizId' => $quiz_id,
        'attemptCount' => count($attempt_ids),
        'attemptIds' => implode(', ', array_slice($attempt_ids, 0, 20)),
        'mode' => $clean_mode,
        'note' => $note
    ), null);

    if (!api_save_db($db)) {
        api_send_error(500, 'Internal Server Error', 'ไม่สามารถบันทึก Log การลบข้อสอบได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/');
    }

    api_send_json(array(
        'ok' => true,
        'savedAt' => api_get_now_ms(),
        'log' => $log
    ), 200, 'OK');
}

api_send_error(404, 'Not Found', 'Unknown API action');
?>
