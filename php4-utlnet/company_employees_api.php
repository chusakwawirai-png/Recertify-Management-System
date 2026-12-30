<?php
/*
 * Company Employee Directory API (PHP 4.4.4 / Apache 2.0.59 / mysql_* compatible)
 * Connects to the company MySQL `organization` database via `dbconnect.php`
 * (copied into this folder by IT/admin — no credentials are hardcoded here).
 * Converts TIS-620 (SET NAMES TIS620) <-> UTF-8 safely without requiring iconv.
 */

error_reporting(0);
@ini_set('display_errors', '0');
@ini_set('memory_limit', '128M');

require_once dirname(__FILE__) . '/json_compat.php';

define('CE_DATA_DIR', dirname(__FILE__) . '/data');
define('CE_DB_FILE', CE_DATA_DIR . '/db.php');
define('CE_SESSIONS_FILE', CE_DATA_DIR . '/sessions.php');
define('CE_RESIGNED_FILE', CE_DATA_DIR . '/company_resigned.php');
define('CE_RESIGNED_META_FILE', CE_DATA_DIR . '/company_resigned_meta.php');
define('CE_DBCONNECT_FILE', dirname(__FILE__) . '/dbconnect.php');
define('CE_PHOTO_BASE', 'https://th1srhrweb01.th.utacgroup.com/hrci/personpicture/');

function ce_send_status($code, $text) {
    header('HTTP/1.0 ' . $code . ' ' . $text);
}

function ce_send_json($data, $code, $status_text) {
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('X-Content-Type-Options: nosniff');
    if ($code != 200) {
        ce_send_status($code, $status_text);
    }
    echo php4_json_encode($data);
    exit;
}

function ce_send_error($code, $status_text, $message, $setup_required) {
    $payload = array('error' => $message);
    if ($setup_required) {
        $payload['setupRequired'] = true;
    }
    ce_send_json($payload, $code, $status_text);
}

function ce_read_guarded_data($file_path, $default_data) {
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

function ce_write_guarded_data($file_path, $data) {
    $dir = dirname($file_path);
    if (!is_dir($dir)) {
        @mkdir($dir, 0775);
    }
    $fp = @fopen($file_path, 'wb');
    if (!$fp) {
        return false;
    }
    @flock($fp, LOCK_EX);
    $payload = "<?php exit; ?>\n" . serialize($data);
    $ok = (@fwrite($fp, $payload) !== false);
    @fflush($fp);
    @flock($fp, LOCK_UN);
    fclose($fp);
    return $ok;
}

function ce_read_json_body() {
    $raw = '';
    if (isset($GLOBALS['HTTP_RAW_POST_DATA'])) {
        $raw = $GLOBALS['HTTP_RAW_POST_DATA'];
    } else {
        $raw = @file_get_contents('php://input');
    }
    if (!is_string($raw) || trim($raw) === '') {
        return array();
    }
    $decoded = php4_json_decode($raw);
    return is_array($decoded) ? $decoded : array();
}

function ce_can_access_resigned($sess) {
    if (!is_array($sess)) {
        return false;
    }
    $role = isset($sess['role']) ? strtolower(trim((string)$sess['role'])) : '';
    if ($role === 'admin') {
        return true;
    }
    if ($role === '') {
        return false;
    }
    $db = ce_read_guarded_data(CE_DB_FILE, array());
    if (!isset($db['menuPermissions']) || !is_array($db['menuPermissions'])) {
        return false;
    }
    if (!isset($db['menuPermissions']['company_resigned']) || !is_array($db['menuPermissions']['company_resigned'])) {
        return false;
    }
    return in_array($role, $db['menuPermissions']['company_resigned'], true);
}

function ce_count_active_left(&$history) {
    $cnt = 0;
    if (!is_array($history)) {
        return 0;
    }
    foreach ($history as $h) {
        if (is_array($h) && empty($h['rejoined'])) {
            $cnt++;
        }
    }
    return $cnt;
}

function ce_read_resigned_meta() {
    $def = array(
        'initialized' => false,
        'lastCheckedAt' => '',
        'lastCheckedSec' => 0,
        'snapshotCount' => 0,
        'historyCount' => 0,
        'activeLeftCount' => 0
    );
    $meta = ce_read_guarded_data(CE_RESIGNED_META_FILE, null);
    if (!is_array($meta)) {
        return $def;
    }
    return array(
        'initialized' => !empty($meta['initialized']),
        'lastCheckedAt' => isset($meta['lastCheckedAt']) ? (string)$meta['lastCheckedAt'] : '',
        'lastCheckedSec' => isset($meta['lastCheckedSec']) ? (int)$meta['lastCheckedSec'] : 0,
        'snapshotCount' => isset($meta['snapshotCount']) ? (int)$meta['snapshotCount'] : 0,
        'historyCount' => isset($meta['historyCount']) ? (int)$meta['historyCount'] : 0,
        'activeLeftCount' => isset($meta['activeLeftCount']) ? (int)$meta['activeLeftCount'] : 0
    );
}

function ce_save_resigned_store(&$store) {
    if (!is_array($store)) {
        return false;
    }
    if (!isset($store['history']) || !is_array($store['history'])) {
        $store['history'] = array();
    }
    $ok1 = ce_write_guarded_data(CE_RESIGNED_FILE, $store);
    $meta = array(
        'initialized' => !empty($store['initialized']),
        'lastCheckedAt' => isset($store['lastCheckedAt']) ? (string)$store['lastCheckedAt'] : '',
        'lastCheckedSec' => isset($store['lastCheckedSec']) ? (int)$store['lastCheckedSec'] : 0,
        'snapshotCount' => isset($store['snapshotCount']) ? (int)$store['snapshotCount'] : 0,
        'historyCount' => count($store['history']),
        'activeLeftCount' => ce_count_active_left($store['history'])
    );
    $ok2 = ce_write_guarded_data(CE_RESIGNED_META_FILE, $meta);
    return ($ok1 && $ok2);
}

function ce_resigned_sync(&$recertify_map, $force) {
    $store = ce_read_guarded_data(CE_RESIGNED_FILE, null);
    if (!is_array($store)) {
        $store = array(
            'initialized' => false,
            'lastCheckedAt' => '',
            'lastCheckedSec' => 0,
            'snapshotCount' => 0,
            'snapshot' => array(),
            'history' => array()
        );
    }
    if (!isset($store['snapshot']) || !is_array($store['snapshot'])) {
        $store['snapshot'] = array();
    }
    if (!isset($store['history']) || !is_array($store['history'])) {
        $store['history'] = array();
    }

    $now_sec = (int)time();
    $now_str = date('Y-m-d H:i:s');
    $now_ms = (float)$now_sec * 1000;
    $last_sec = isset($store['lastCheckedSec']) ? (int)$store['lastCheckedSec'] : 0;

    $need_scan = ($force || empty($store['initialized']) || ($now_sec - $last_sec) >= 21600);
    if (!$need_scan) {
        return array(
            'store' => $store,
            'initializedNow' => false,
            'newlyDetectedCount' => 0,
            'warning' => ''
        );
    }

    $scan_sql = "SELECT en, firstname, thai_name, Groups, position, Supervisor, doh, Dept FROM employee WHERE level = 'YES'";
    $scan_res = @mysql_query($scan_sql);
    if (!$scan_res) {
        return array(
            'store' => $store,
            'initializedNow' => false,
            'newlyDetectedCount' => 0,
            'warning' => 'ไม่สามารถอ่านรายชื่อพนักงานล่าสุดจากฐานข้อมูลได้'
        );
    }

    $current_map = array();
    while ($row = mysql_fetch_array($scan_res)) {
        $en_clean = trim(ce_tis620_to_utf8($row['en']));
        if ($en_clean === '') {
            continue;
        }
        $en_key = strtoupper($en_clean);
        $doh_raw = ($row['doh'] && $row['doh'] !== '0000-00-00') ? trim(ce_tis620_to_utf8($row['doh'])) : '';
        $current_map[$en_key] = array(
            'en' => $en_clean,
            'name' => trim(ce_tis620_to_utf8($row['firstname'])),
            'thaiName' => trim(ce_tis620_to_utf8($row['thai_name'])),
            'dept' => trim(ce_tis620_to_utf8($row['Dept'])),
            'group' => trim(ce_tis620_to_utf8($row['Groups'])),
            'position' => trim(ce_tis620_to_utf8($row['position'])),
            'supervisor' => trim(ce_tis620_to_utf8($row['Supervisor'])),
            'doh' => $doh_raw
        );
    }

    $curr_count = count($current_map);
    $prev_count = count($store['snapshot']);

    /* Safety guard: avoid wiping snapshot or falsely marking everyone resigned on DB hiccup */
    if ($curr_count === 0) {
        return array(
            'store' => $store,
            'initializedNow' => false,
            'newlyDetectedCount' => 0,
            'warning' => 'ไม่พบข้อมูลพนักงานในฐานข้อมูล ระบบจึงยังไม่ปรับปรุงรายการพนักงานออก'
        );
    }
    if (!empty($store['initialized']) && $prev_count > 100 && $curr_count < ($prev_count * 0.5)) {
        return array(
            'store' => $store,
            'initializedNow' => false,
            'newlyDetectedCount' => 0,
            'warning' => 'จำนวนพนักงานลดลงผิดปกติ (' . $prev_count . ' -> ' . $curr_count . ') ระบบหยุดการบันทึกอัตโนมัติเพื่อความปลอดภัย'
        );
    }

    if (empty($store['initialized'])) {
        $store['initialized'] = true;
        $store['snapshot'] = $current_map;
        $store['snapshotCount'] = $curr_count;
        $store['lastCheckedAt'] = $now_str;
        $store['lastCheckedSec'] = $now_sec;
        $store['lastCheckedMs'] = $now_ms;
        $saved = ce_save_resigned_store($store);
        return array(
            'store' => $store,
            'initializedNow' => true,
            'newlyDetectedCount' => 0,
            'warning' => $saved ? '' : 'ไม่สามารถบันทึกไฟล์ data/company_resigned.php ได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/'
        );
    }

    /* Detect rejoined employees already in history */
    $active_left_keys = array();
    for ($hi = 0; $hi < count($store['history']); $hi++) {
        if (!is_array($store['history'][$hi])) {
            continue;
        }
        $h_en = isset($store['history'][$hi]['en']) ? strtoupper(trim((string)$store['history'][$hi]['en'])) : '';
        if ($h_en === '') {
            continue;
        }
        if (empty($store['history'][$hi]['rejoined'])) {
            if (isset($current_map[$h_en])) {
                $store['history'][$hi]['rejoined'] = true;
                $store['history'][$hi]['rejoinedAt'] = $now_str;
            } else {
                $active_left_keys[$h_en] = true;
            }
        }
    }

    /* Detect employees present in previous snapshot but missing now */
    $new_entries = array();
    $idx = 0;
    foreach ($store['snapshot'] as $prev_key => $prev_emp) {
        if (isset($current_map[$prev_key])) {
            continue;
        }
        if (isset($active_left_keys[$prev_key])) {
            continue;
        }
        $idx++;
        $en_val = isset($prev_emp['en']) ? (string)$prev_emp['en'] : $prev_key;
        $cert_info = (is_array($recertify_map) && isset($recertify_map[$prev_key])) ? $recertify_map[$prev_key] : null;
        $new_entries[] = array(
            'id' => 'res_' . $now_sec . '_' . $idx . '_' . substr(md5($prev_key . $now_sec), 0, 6),
            'en' => $en_val,
            'name' => isset($prev_emp['name']) ? (string)$prev_emp['name'] : '',
            'thaiName' => isset($prev_emp['thaiName']) ? (string)$prev_emp['thaiName'] : '',
            'dept' => isset($prev_emp['dept']) ? (string)$prev_emp['dept'] : '',
            'group' => isset($prev_emp['group']) ? (string)$prev_emp['group'] : '',
            'position' => isset($prev_emp['position']) ? (string)$prev_emp['position'] : '',
            'supervisor' => isset($prev_emp['supervisor']) ? (string)$prev_emp['supervisor'] : '',
            'doh' => isset($prev_emp['doh']) ? (string)$prev_emp['doh'] : '',
            'leftDetectedAt' => $now_str,
            'leftDetectedMs' => $now_ms,
            'inRecertify' => ($cert_info !== null),
            'certify' => ($cert_info !== null) ? $cert_info['certify'] : '',
            'expireDate' => ($cert_info !== null) ? $cert_info['expireDate'] : '',
            'certStatus' => ($cert_info !== null) ? $cert_info['status'] : '',
            'rejoined' => false,
            'rejoinedAt' => ''
        );
    }

    if (count($new_entries) > 0) {
        $store['history'] = array_merge($new_entries, $store['history']);
    }

    $store['snapshot'] = $current_map;
    $store['snapshotCount'] = $curr_count;
    $store['lastCheckedAt'] = $now_str;
    $store['lastCheckedSec'] = $now_sec;
    $store['lastCheckedMs'] = $now_ms;
    $saved = ce_save_resigned_store($store);

    return array(
        'store' => $store,
        'initializedNow' => false,
        'newlyDetectedCount' => count($new_entries),
        'warning' => $saved ? '' : 'ไม่สามารถบันทึกไฟล์ data/company_resigned.php ได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/'
    );
}

function ce_get_token() {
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

function ce_require_auth() {
    $token = ce_get_token();
    if ($token === '') {
        ce_send_error(401, 'Unauthorized', 'Unauthorized', false);
    }
    $sessions = ce_read_guarded_data(CE_SESSIONS_FILE, array());
    $now = time();
    if (!isset($sessions[$token]) || !is_array($sessions[$token])) {
        ce_send_error(401, 'Unauthorized', 'Session expired', false);
    }
    $sess = $sessions[$token];
    if (isset($sess['expiresAt']) && $sess['expiresAt'] < $now) {
        ce_send_error(401, 'Unauthorized', 'Session expired', false);
    }
    return $sess;
}

function ce_tis620_to_utf8($str) {
    $str = (string)$str;
    if ($str === '') {
        return '';
    }
    if (function_exists('iconv')) {
        $conv = @iconv('TIS-620', 'UTF-8//IGNORE', $str);
        if ($conv !== false) {
            return $conv;
        }
    }
    /* Pure PHP 4 byte-by-byte conversion (TIS-620 0xA1..0xFB -> U+0E01..U+0E5B) */
    $out = '';
    $len = strlen($str);
    for ($i = 0; $i < $len; $i++) {
        $b = ord($str{$i});
        if ($b < 0x80) {
            $out .= chr($b);
        } else if ($b >= 0xA1 && $b <= 0xFB) {
            $cp = 0x0E00 + ($b - 0xA0);
            $out .= chr(0xE0 | ($cp >> 12));
            $out .= chr(0x80 | (($cp >> 6) & 0x3F));
            $out .= chr(0x80 | ($cp & 0x3F));
        } else if ($b == 0xA0) {
            $out .= ' ';
        }
    }
    return $out;
}

function ce_utf8_to_tis620($str) {
    $str = (string)$str;
    if ($str === '') {
        return '';
    }
    if (function_exists('iconv')) {
        $conv = @iconv('UTF-8', 'TIS-620//IGNORE', $str);
        if ($conv !== false) {
            return $conv;
        }
    }
    /* Pure PHP 4 UTF-8 Thai (U+0E01..U+0E5B) -> TIS-620 fallback */
    $out = '';
    $len = strlen($str);
    $i = 0;
    while ($i < $len) {
        $b0 = ord($str{$i});
        if ($b0 < 0x80) {
            $out .= chr($b0);
            $i++;
        } else if (($b0 & 0xF0) == 0xE0 && ($i + 2) < $len) {
            $b1 = ord($str{$i + 1});
            $b2 = ord($str{$i + 2});
            $cp = (($b0 & 0x0F) << 12) | (($b1 & 0x3F) << 6) | ($b2 & 0x3F);
            if ($cp >= 0x0E01 && $cp <= 0x0E5B) {
                $out .= chr(0xA0 + ($cp - 0x0E00));
            } else {
                $out .= '?';
            }
            $i += 3;
        } else if (($b0 & 0xE0) == 0xC0 && ($i + 1) < $len) {
            $out .= '?';
            $i += 2;
        } else if (($b0 & 0xF8) == 0xF0 && ($i + 3) < $len) {
            $out .= '?';
            $i += 4;
        } else {
            $i++;
        }
    }
    return $out;
}

function ce_escape_sql($val) {
    if (function_exists('mysql_real_escape_string')) {
        return mysql_real_escape_string($val);
    }
    if (function_exists('mysql_escape_string')) {
        return mysql_escape_string($val);
    }
    return addslashes($val);
}

function ce_cal_age($pbday) {
    $pbday = trim((string)$pbday);
    if ($pbday === '' || $pbday === '0000-00-00') {
        return array(null, null, null);
    }
    $parts = explode('-', $pbday);
    if (count($parts) !== 3) {
        return array(null, null, null);
    }
    $y = (int)$parts[0];
    $m = (int)$parts[1];
    $d = (int)$parts[2];
    if ($y < 1950 || !checkdate($m, $d, $y)) {
        return array(null, null, null);
    }

    $todayY = (int)date('Y');
    $todayM = (int)date('n');
    $todayD = (int)date('j');

    if ($y > $todayY || ($y === $todayY && $m > $todayM) || ($y === $todayY && $m === $todayM && $d > $todayD)) {
        return array(0, 0, 0);
    }

    $years = $todayY - $y;
    $months = $todayM - $m;
    $days = $todayD - $d;

    if ($days < 0) {
        $months -= 1;
        $prevM = $todayM - 1;
        $prevY = $todayY;
        if ($prevM < 1) {
            $prevM = 12;
            $prevY -= 1;
        }
        $isLeap = (($prevY % 4 === 0 && $prevY % 100 !== 0) || ($prevY % 400 === 0));
        $daysInMonth = array(1 => 31, 2 => ($isLeap ? 29 : 28), 3 => 31, 4 => 30, 5 => 31, 6 => 30, 7 => 31, 8 => 31, 9 => 30, 10 => 31, 11 => 30, 12 => 31);
        $days += $daysInMonth[$prevM];
    }

    if ($months < 0) {
        $years -= 1;
        $months += 12;
    }

    return array($years, $months, $days);
}

function ce_detect_birth_column() {
    $candidates = array(
        'dob', 'birthday', 'bday', 'birthdate', 'birth_date', 'birth_day', 'brithday',
        'date_of_birth', 'dateofbirth', 'b_date', 'd_birth', 'p_bday', 'pbday',
        'emp_bday', 'emp_birth', 'birth', 'birthdate_th', 'dob_th'
    );
    $res = @mysql_query('SHOW COLUMNS FROM employee');
    if (!$res) {
        return '';
    }
    $found = array();
    while ($col = mysql_fetch_array($res)) {
        if (isset($col[0]) && $col[0] !== '') {
            $name = (string)$col[0];
            $found[strtolower($name)] = $name;
        }
    }
    foreach ($candidates as $cand) {
        if (isset($found[$cand])) {
            return $found[$cand];
        }
    }
    return '';
}

function ce_cal_person_age($raw_dob) {
    $s = trim((string)$raw_dob);
    if ($s === '' || $s === '0000-00-00' || strpos($s, '0000-00-00') === 0) {
        return array(null, null, null);
    }
    /* Strip time part if datetime */
    $space = strpos($s, ' ');
    if ($space !== false) {
        $s = substr($s, 0, $space);
    }
    $y = 0; $m = 0; $d = 0;
    if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $s, $mm)) {
        $y = (int)$mm[1]; $m = (int)$mm[2]; $d = (int)$mm[3];
    } else if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $s, $mm)) {
        $d = (int)$mm[1]; $m = (int)$mm[2]; $y = (int)$mm[3];
    } else {
        return array(null, null, null);
    }
    /* Handle Thai Buddhist Era years */
    if ($y > 2400) {
        $y -= 543;
    }
    if ($y < 1920 || !checkdate($m, $d, $y)) {
        return array(null, null, null);
    }
    $todayY = (int)date('Y');
    $todayM = (int)date('n');
    $todayD = (int)date('j');
    if ($y > $todayY || ($y === $todayY && $m > $todayM) || ($y === $todayY && $m === $todayM && $d > $todayD)) {
        return array(null, null, null);
    }
    $years = $todayY - $y;
    $months = $todayM - $m;
    $days = $todayD - $d;
    if ($days < 0) {
        $months -= 1;
        $prevM = $todayM - 1;
        $prevY = $todayY;
        if ($prevM < 1) {
            $prevM = 12;
            $prevY -= 1;
        }
        $isLeap = (($prevY % 4 === 0 && $prevY % 100 !== 0) || ($prevY % 400 === 0));
        $daysInMonth = array(1 => 31, 2 => ($isLeap ? 29 : 28), 3 => 31, 4 => 30, 5 => 31, 6 => 30, 7 => 31, 8 => 31, 9 => 30, 10 => 31, 11 => 30, 12 => 31);
        $days += $daysInMonth[$prevM];
    }
    if ($months < 0) {
        $years -= 1;
        $months += 12;
    }
    if ($years < 0 || $years > 110) {
        return array(null, null, null);
    }
    return array($years, $months, $days);
}

function ce_safe_csv_cell($val) {
    $s = (string)$val;
    if ($s !== '') {
        $first = $s{0};
        if ($first === '=' || $first === '+' || $first === '-' || $first === '@') {
            $s = "'" . $s;
        }
    }
    return '"' . str_replace('"', '""', $s) . '"';
}

function ce_calc_days_left($raw_expire) {
    $s = trim((string)$raw_expire);
    if ($s === '' || $s === '0000-00-00' || strpos($s, '0000-00-00') === 0) {
        return null;
    }
    $space = strpos($s, ' ');
    if ($space !== false) {
        $s = substr($s, 0, $space);
    }
    $y = 0; $m = 0; $d = 0;
    if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $s, $mm)) {
        $y = (int)$mm[1]; $m = (int)$mm[2]; $d = (int)$mm[3];
    } else if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $s, $mm)) {
        $d = (int)$mm[1]; $m = (int)$mm[2]; $y = (int)$mm[3];
    } else {
        $ts = @strtotime($s);
        if ($ts === false || $ts === -1) {
            return null;
        }
        $y = (int)date('Y', $ts);
        $m = (int)date('n', $ts);
        $d = (int)date('j', $ts);
    }
    if ($y > 2400) {
        $y -= 543;
    }
    if ($y < 1970 || $y > 2037 || !checkdate($m, $d, $y)) {
        return null;
    }
    $today_ts = mktime(0, 0, 0, (int)date('n'), (int)date('j'), (int)date('Y'));
    $exp_ts = mktime(0, 0, 0, $m, $d, $y);
    if ($today_ts === false || $exp_ts === false) {
        return null;
    }
    return (int)round(($exp_ts - $today_ts) / 86400);
}

function ce_cert_status($days_left) {
    if ($days_left === null) {
        return '';
    }
    if ($days_left < 0) {
        return 'Expired';
    }
    if ($days_left <= 30) {
        return 'Expiring Soon';
    }
    return 'Active';
}

function ce_sort_cert_cmp($a, $b) {
    $da = isset($a['daysLeft']) ? $a['daysLeft'] : null;
    $db = isset($b['daysLeft']) ? $b['daysLeft'] : null;
    if ($da === null && $db === null) {
        return 0;
    }
    if ($da === null) {
        return 1;
    }
    if ($db === null) {
        return -1;
    }
    if ($da == $db) {
        return 0;
    }
    return ($da < $db) ? -1 : 1;
}

function ce_load_recertify_map() {
    $map = array();
    $db = ce_read_guarded_data(CE_DB_FILE, array());
    if (!isset($db['employees']) || !is_array($db['employees'])) {
        return $map;
    }
    foreach ($db['employees'] as $emp) {
        if (!is_array($emp)) {
            continue;
        }
        if (!empty($emp['deleted']) || !empty($emp['hidden'])) {
            continue;
        }
        $en = '';
        if (isset($emp['en']) && trim((string)$emp['en']) !== '') {
            $en = trim((string)$emp['en']);
        } else if (isset($emp['EN']) && trim((string)$emp['EN']) !== '') {
            $en = trim((string)$emp['EN']);
        }
        if ($en === '') {
            continue;
        }
        $key = strtoupper($en);
        $certify = isset($emp['recertify']) ? trim((string)$emp['recertify']) : '';
        $expire = isset($emp['expire']) ? trim((string)$emp['expire']) : '';
        $line = isset($emp['line']) ? trim((string)$emp['line']) : (isset($emp['Line']) ? trim((string)$emp['Line']) : '');
        $site = isset($emp['site']) ? trim((string)$emp['site']) : '';
        $days_left = ce_calc_days_left($expire);
        $status = ce_cert_status($days_left);

        $rec = array(
            'certify' => $certify,
            'expireDate' => $expire,
            'daysLeft' => $days_left,
            'status' => $status,
            'site' => $site,
            'line' => $line
        );

        if (!isset($map[$key])) {
            $map[$key] = array(
                'en' => $en,
                'certify' => $certify,
                'expireDate' => $expire,
                'daysLeft' => $days_left,
                'status' => $status,
                'certRecords' => array($rec)
            );
        } else {
            $map[$key]['certRecords'][] = $rec;
        }
    }

    foreach ($map as $key => $entry) {
        if (count($entry['certRecords']) > 1) {
            usort($entry['certRecords'], 'ce_sort_cert_cmp');
            $primary = $entry['certRecords'][0];
            $map[$key]['certify'] = $primary['certify'];
            $map[$key]['expireDate'] = $primary['expireDate'];
            $map[$key]['daysLeft'] = $primary['daysLeft'];
            $map[$key]['status'] = $primary['status'];
            $map[$key]['certRecords'] = $entry['certRecords'];
        }
    }
    return $map;
}

function ce_load_certify_types($recertify_map) {
    $seen = array();
    $types = array();
    $db = ce_read_guarded_data(CE_DB_FILE, array());
    if (isset($db['lists']) && is_array($db['lists']) && isset($db['lists']['recertifyTypes']) && is_array($db['lists']['recertifyTypes'])) {
        foreach ($db['lists']['recertifyTypes'] as $t) {
            $tv = trim((string)$t);
            if ($tv !== '') {
                $tk = strtoupper($tv);
                if (!isset($seen[$tk])) {
                    $seen[$tk] = true;
                    $types[] = $tv;
                }
            }
        }
    }
    if (is_array($recertify_map)) {
        foreach ($recertify_map as $entry) {
            if (!isset($entry['certRecords']) || !is_array($entry['certRecords'])) {
                continue;
            }
            foreach ($entry['certRecords'] as $rec) {
                $tv = isset($rec['certify']) ? trim((string)$rec['certify']) : '';
                if ($tv !== '') {
                    $tk = strtoupper($tv);
                    if (!isset($seen[$tk])) {
                        $seen[$tk] = true;
                        $types[] = $tv;
                    }
                }
            }
        }
    }
    sort($types);
    return $types;
}

function ce_read_param_list($key) {
    $raw = null;
    if (isset($_GET[$key])) {
        $raw = $_GET[$key];
    } else if (isset($_POST[$key])) {
        $raw = $_POST[$key];
    }
    if ($raw === null) {
        return array();
    }
    $items = is_array($raw) ? $raw : array($raw);
    $magic = get_magic_quotes_gpc();
    $out = array();
    $seen = array();
    foreach ($items as $item) {
        if (is_array($item)) {
            continue;
        }
        $s = (string)$item;
        if ($magic) {
            $s = stripslashes($s);
        }
        $s = trim($s);
        if ($s === '') {
            continue;
        }
        $k = strtoupper($s);
        if (!isset($seen[$k])) {
            $seen[$k] = true;
            $out[] = $s;
        }
    }
    return $out;
}

function ce_build_recert_sql_clause($recertify_map, $certify_filters) {
    if (!is_array($certify_filters)) {
        $cf = trim((string)$certify_filters);
        $certify_filters = ($cf === '') ? array() : array($cf);
    }
    $want_none = false;
    $wanted_types = array();
    foreach ($certify_filters as $raw_f) {
        $fn = strtoupper(trim((string)$raw_f));
        if ($fn === '') {
            continue;
        }
        if ($fn === '__NONE__') {
            $want_none = true;
        } else {
            $wanted_types[$fn] = true;
        }
    }

    $all_en_parts = array();
    $all_en_seen = array();
    $match_en_parts = array();
    $match_en_seen = array();
    $filter_specific = (count($wanted_types) > 0);

    if (is_array($recertify_map) && count($recertify_map) > 0) {
        foreach ($recertify_map as $entry) {
            $orig_en = isset($entry['en']) ? trim((string)$entry['en']) : '';
            if ($orig_en === '') {
                continue;
            }
            $esc = ce_escape_sql(ce_utf8_to_tis620($orig_en));
            if (!isset($all_en_seen[$esc])) {
                $all_en_seen[$esc] = true;
                $all_en_parts[] = "'" . $esc . "'";
            }
            if ($filter_specific) {
                $matched = false;
                if (isset($entry['certRecords']) && is_array($entry['certRecords'])) {
                    foreach ($entry['certRecords'] as $rec) {
                        $rc = isset($rec['certify']) ? strtoupper(trim((string)$rec['certify'])) : '';
                        if ($rc !== '' && isset($wanted_types[$rc])) {
                            $matched = true;
                            break;
                        }
                    }
                }
                if ($matched && !isset($match_en_seen[$esc])) {
                    $match_en_seen[$esc] = true;
                    $match_en_parts[] = "'" . $esc . "'";
                }
            }
        }
    }

    $all_clause = (count($all_en_parts) > 0) ? ('en IN (' . implode(',', $all_en_parts) . ')') : '1 = 0';
    if (!$filter_specific && !$want_none) {
        return $all_clause;
    }

    $or_clauses = array();
    if ($filter_specific) {
        $or_clauses[] = (count($match_en_parts) > 0) ? ('en IN (' . implode(',', $match_en_parts) . ')') : '1 = 0';
    }
    if ($want_none) {
        $or_clauses[] = ($all_clause === '1 = 0') ? '1 = 1' : ('NOT (' . $all_clause . ')');
    }

    if (count($or_clauses) === 1) {
        return $or_clauses[0];
    }
    return '(' . implode(' OR ', $or_clauses) . ')';
}

function ce_normalize_spaces($str) {
    $s = trim((string)$str);
    if ($s === '') {
        return '';
    }
    return trim(preg_replace('/\s+/', ' ', $s));
}

function ce_strip_name_prefix($name_upper) {
    $prefixes = array('MR. ', 'MRS. ', 'MS. ', 'MISS ', 'MR ', 'MRS ', 'MS ');
    foreach ($prefixes as $pf) {
        $plen = strlen($pf);
        if (substr($name_upper, 0, $plen) === $pf) {
            return trim(substr($name_upper, $plen));
        }
    }
    return $name_upper;
}

function ce_parse_name_key($name) {
    $clean = ce_normalize_spaces($name);
    if ($clean === '') {
        return '';
    }
    $upper = ce_strip_name_prefix(strtoupper($clean));
    $parts = explode(' ', $upper);
    if (count($parts) < 2) {
        return '';
    }
    $last = trim(str_replace('.', '', $parts[count($parts) - 1]));
    if ($last === '') {
        return '';
    }
    $first_parts = array_slice($parts, 0, count($parts) - 1);
    $first = trim(implode(' ', $first_parts));
    if ($first === '') {
        return '';
    }
    return $first . '|' . substr($last, 0, 1);
}

function ce_parse_sup_label_key($sup_label) {
    $s = trim((string)$sup_label);
    if ($s === '') {
        return '';
    }
    $slash = strpos($s, '/');
    $left = ($slash !== false) ? substr($s, 0, $slash) : $s;
    $left = ce_normalize_spaces(str_replace('.', ' ', $left));
    if ($left === '') {
        return '';
    }
    return ce_parse_name_key($left);
}

function ce_sup_position_rank($position) {
    $p = strtoupper(trim((string)$position));
    if ($p === '') {
        return 0;
    }
    $score = 0;
    if (strpos($p, 'DIRECTOR') !== false || strpos($p, 'MANAGER') !== false || strpos($p, 'MGR') !== false) {
        $score = 50;
    } else if (strpos($p, 'SUPERVISOR') !== false || strpos($p, 'HEAD') !== false || strpos($p, 'CHIEF') !== false || preg_match('/\bSUP\b/', $p)) {
        $score = 40;
    } else if (strpos($p, 'FOREMAN') !== false || strpos($p, 'LEAD') !== false || strpos($p, 'ENGINEER') !== false) {
        $score = 25;
    } else if (strpos($p, 'OFFICER') !== false || strpos($p, 'ADMIN') !== false || strpos($p, 'COORD') !== false) {
        $score = 10;
    }
    if (strpos($p, 'SR ') !== false || strpos($p, 'SR.') !== false || strpos($p, 'SENIOR') !== false) {
        $score += 5;
    }
    return $score;
}

function ce_sup_doh_sort_val($doh) {
    $s = trim((string)$doh);
    if ($s === '' || $s === '0000-00-00' || strpos($s, '0000-00-00') === 0) {
        return '9999-99-99';
    }
    $space = strpos($s, ' ');
    if ($space !== false) {
        $s = substr($s, 0, $space);
    }
    return $s;
}

function ce_build_subordinate_index($recertify_map, $recert_all_clause) {
    $by_key = array();
    $by_en = array();
    $label_to_key = array();

    $cnt_sql = "SELECT Supervisor, COUNT(*) AS sub_cnt
                FROM employee
                WHERE level = 'YES' AND Supervisor IS NOT NULL AND Supervisor <> ''
                GROUP BY Supervisor";
    $cnt_res = @mysql_query($cnt_sql);
    if ($cnt_res) {
        while ($row = mysql_fetch_array($cnt_res)) {
            $label = trim(ce_tis620_to_utf8($row['Supervisor']));
            if ($label === '') {
                continue;
            }
            $cnt = (int)$row['sub_cnt'];
            if ($cnt <= 0) {
                continue;
            }
            $key = ce_parse_sup_label_key($label);
            if ($key === '') {
                continue;
            }
            $label_to_key[$label] = $key;
            if (!isset($by_key[$key])) {
                $by_key[$key] = array(
                    'count' => 0,
                    'certCount' => 0,
                    'supLabels' => array(),
                    'ownerEn' => ''
                );
            }
            $by_key[$key]['count'] += $cnt;
            $by_key[$key]['supLabels'][] = $label;
        }
    }

    if (count($by_key) === 0) {
        return array('byKey' => array(), 'byEn' => array());
    }

    if (is_array($recertify_map) && count($recertify_map) > 0 && $recert_all_clause !== '' && $recert_all_clause !== '1 = 0') {
        $cert_sql = "SELECT Supervisor, COUNT(*) AS cert_cnt
                     FROM employee
                     WHERE level = 'YES' AND Supervisor IS NOT NULL AND Supervisor <> '' AND $recert_all_clause
                     GROUP BY Supervisor";
        $cert_res = @mysql_query($cert_sql);
        if ($cert_res) {
            while ($row = mysql_fetch_array($cert_res)) {
                $label = trim(ce_tis620_to_utf8($row['Supervisor']));
                if ($label === '' || !isset($label_to_key[$label])) {
                    continue;
                }
                $key = $label_to_key[$label];
                if (isset($by_key[$key])) {
                    $by_key[$key]['certCount'] += (int)$row['cert_cnt'];
                }
            }
        }
    }

    /* Resolve unique owner EN per FIRST|L key to avoid false positives on shared initials */
    $best_by_key = array();
    $cand_sql = "SELECT en, firstname, position, doh FROM employee WHERE level = 'YES'";
    $cand_res = @mysql_query($cand_sql);
    if ($cand_res) {
        while ($crow = mysql_fetch_array($cand_res)) {
            $cname = trim(ce_tis620_to_utf8($crow['firstname']));
            $ckey = ce_parse_name_key($cname);
            if ($ckey === '' || !isset($by_key[$ckey])) {
                continue;
            }
            $cen = strtoupper(trim(ce_tis620_to_utf8($crow['en'])));
            if ($cen === '') {
                continue;
            }
            $crank = ce_sup_position_rank(ce_tis620_to_utf8($crow['position']));
            $cdoh = ce_sup_doh_sort_val(ce_tis620_to_utf8($crow['doh']));
            if (!isset($best_by_key[$ckey])) {
                $best_by_key[$ckey] = array('en' => $cen, 'rank' => $crank, 'doh' => $cdoh);
            } else {
                $prev = $best_by_key[$ckey];
                $is_better = false;
                if ($crank > $prev['rank']) {
                    $is_better = true;
                } else if ($crank === $prev['rank']) {
                    if ($cdoh < $prev['doh']) {
                        $is_better = true;
                    } else if ($cdoh === $prev['doh'] && $cen < $prev['en']) {
                        $is_better = true;
                    }
                }
                if ($is_better) {
                    $best_by_key[$ckey] = array('en' => $cen, 'rank' => $crank, 'doh' => $cdoh);
                }
            }
        }
    }

    foreach ($best_by_key as $key => $winner) {
        if (isset($by_key[$key])) {
            $by_key[$key]['ownerEn'] = $winner['en'];
            $by_en[$winner['en']] = $by_key[$key];
        }
    }

    return array('byKey' => $by_key, 'byEn' => $by_en);
}

function ce_match_subordinates($sub_index, $en_clean, $eng_name) {
    $empty = array('count' => 0, 'certCount' => 0, 'supLabels' => array());
    if (!is_array($sub_index)) {
        return $empty;
    }
    $en_key = strtoupper(trim((string)$en_clean));
    if ($en_key !== '' && isset($sub_index['byEn'][$en_key])) {
        $hit = $sub_index['byEn'][$en_key];
        return array(
            'count' => (int)$hit['count'],
            'certCount' => (int)$hit['certCount'],
            'supLabels' => $hit['supLabels']
        );
    }
    $name_key = ce_parse_name_key($eng_name);
    if ($name_key !== '' && isset($sub_index['byKey'][$name_key])) {
        $hit = $sub_index['byKey'][$name_key];
        if (!isset($hit['ownerEn']) || $hit['ownerEn'] === '' || $hit['ownerEn'] === $en_key) {
            return array(
                'count' => (int)$hit['count'],
                'certCount' => (int)$hit['certCount'],
                'supLabels' => $hit['supLabels']
            );
        }
    }
    return $empty;
}

/* Authenticate logged-in Certification System 2.0 user */
$ce_session = ce_require_auth();

if (!function_exists('mysql_query')) {
    ce_send_error(503, 'Service Unavailable', 'เซิร์ฟเวอร์นี้ไม่รองรับฟังก์ชัน mysql_* (ต้องรันบน PHP 4.4 / 5.x บน utlnet)', true);
}

if (!file_exists(CE_DBCONNECT_FILE)) {
    ce_send_error(503, 'Service Unavailable', 'ยังไม่พบไฟล์ php4-utlnet/dbconnect.php กรุณาคัดลอกไฟล์ dbconnect.php เดิมของบริษัทมาวางไว้ในโฟลเดอร์ php4-utlnet/ แล้วลองใหม่อีกครั้ง', true);
}

/* Load MySQL connection from dbconnect.php without letting die() print raw HTML */
ob_start();
include CE_DBCONNECT_FILE;
$dbconnect_out = ob_get_contents();
ob_end_clean();

if (!@mysql_query('SELECT 1')) {
    ce_send_error(503, 'Service Unavailable', 'ไม่สามารถเชื่อมต่อฐานข้อมูลพนักงานบริษัทได้ กรุณาตรวจสอบค่าในไฟล์ php4-utlnet/dbconnect.php', true);
}

$action = isset($_GET['action']) ? trim((string)$_GET['action']) : 'list';
$birth_col = ce_detect_birth_column();
$birth_select = ($birth_col !== '') ? (', `' . str_replace('`', '', $birth_col) . '` AS ce_dob') : '';
$recertify_map = ce_load_recertify_map();
$ce_can_resigned = ce_can_access_resigned($ce_session);

/* Resigned / left-company employees history (restricted by menuPermissions['company_resigned']) */
if ($action === 'resigned_list') {
    if (!$ce_can_resigned) {
        ce_send_error(403, 'Forbidden', 'คุณไม่มีสิทธิ์ดูประวัติพนักงานที่ออกจากบริษัท', false);
    }
    $force = (isset($_GET['refresh']) && ($_GET['refresh'] === '1' || strtolower((string)$_GET['refresh']) === 'true'));
    $sync = ce_resigned_sync($recertify_map, $force);
    $st = $sync['store'];
    $hist_out = array();
    if (isset($st['history']) && is_array($st['history'])) {
        foreach ($st['history'] as $h) {
            if (!is_array($h)) {
                continue;
            }
            $h_en = isset($h['en']) ? trim((string)$h['en']) : '';
            $h_key = strtoupper($h_en);
            $cert_info = ($h_key !== '' && isset($recertify_map[$h_key])) ? $recertify_map[$h_key] : null;
            $h['picture'] = ($h_en !== '') ? (CE_PHOTO_BASE . urlencode($h_en) . '.jpg') : '';
            if ($cert_info !== null) {
                $h['inRecertify'] = true;
                $h['certify'] = $cert_info['certify'];
                $h['expireDate'] = $cert_info['expireDate'];
                $h['certStatus'] = $cert_info['status'];
            }
            $hist_out[] = $h;
        }
    }
    ce_send_json(array(
        'ok' => true,
        'initialized' => !empty($st['initialized']),
        'initializedNow' => !empty($sync['initializedNow']),
        'warning' => isset($sync['warning']) ? $sync['warning'] : '',
        'lastCheckedAt' => isset($st['lastCheckedAt']) ? (string)$st['lastCheckedAt'] : '',
        'snapshotCount' => isset($st['snapshotCount']) ? (int)$st['snapshotCount'] : 0,
        'newlyDetectedCount' => (int)$sync['newlyDetectedCount'],
        'historyCount' => count($hist_out),
        'activeLeftCount' => ce_count_active_left($hist_out),
        'history' => $hist_out
    ), 200, 'OK');
}

if ($action === 'resigned_delete') {
    if (!$ce_can_resigned) {
        ce_send_error(403, 'Forbidden', 'คุณไม่มีสิทธิ์ลบประวัติพนักงานที่ออกจากบริษัท', false);
    }
    $method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';
    if ($method !== 'POST') {
        ce_send_error(405, 'Method Not Allowed', 'Method not allowed', false);
    }
    $body = ce_read_json_body();
    $store = ce_read_guarded_data(CE_RESIGNED_FILE, null);
    if (!is_array($store) || !isset($store['history']) || !is_array($store['history'])) {
        ce_send_json(array('ok' => true, 'deletedCount' => 0, 'historyCount' => 0, 'activeLeftCount' => 0), 200, 'OK');
    }
    $mode = isset($body['mode']) ? strtolower(trim((string)$body['mode'])) : '';
    $deleted_count = 0;
    if ($mode === 'all') {
        $deleted_count = count($store['history']);
        $store['history'] = array();
    } else {
        $remove_ids = array();
        if (isset($body['ids']) && is_array($body['ids'])) {
            foreach ($body['ids'] as $rid) {
                $s = trim((string)$rid);
                if ($s !== '') {
                    $remove_ids[$s] = true;
                }
            }
        } else if (isset($body['id']) && is_string($body['id']) && trim($body['id']) !== '') {
            $remove_ids[trim($body['id'])] = true;
        }
        if (count($remove_ids) === 0) {
            ce_send_error(400, 'Bad Request', 'กรุณาเลือกรายการประวัติที่ต้องการลบ', false);
        }
        $kept = array();
        foreach ($store['history'] as $h) {
            $hid = (is_array($h) && isset($h['id'])) ? (string)$h['id'] : '';
            if ($hid !== '' && isset($remove_ids[$hid])) {
                $deleted_count++;
                continue;
            }
            $kept[] = $h;
        }
        $store['history'] = $kept;
    }
    if (!ce_save_resigned_store($store)) {
        ce_send_error(500, 'Internal Server Error', 'ไม่สามารถบันทึกไฟล์ data/company_resigned.php ได้ กรุณาตรวจสอบสิทธิ์เขียนโฟลเดอร์ data/', false);
    }
    ce_send_json(array(
        'ok' => true,
        'deletedCount' => $deleted_count,
        'historyCount' => count($store['history']),
        'activeLeftCount' => ce_count_active_left($store['history'])
    ), 200, 'OK');
}

/* Batch live profile lookup (EN, Name, Group, Position, Supervisor) for syncing Employees, Expire & Dashboard */
if ($action === 'positions') {
    $raw_ens = null;
    if (isset($_POST['ens'])) {
        $raw_ens = $_POST['ens'];
    } else if (isset($_GET['ens'])) {
        $raw_ens = $_GET['ens'];
    }
    $en_items = array();
    $magic = get_magic_quotes_gpc();
    if (is_array($raw_ens)) {
        foreach ($raw_ens as $item) {
            if (is_array($item)) {
                continue;
            }
            $s = (string)$item;
            if ($magic) {
                $s = stripslashes($s);
            }
            $s = trim($s);
            if ($s !== '') {
                $en_items[] = $s;
            }
        }
    } else if ($raw_ens !== null) {
        $s = (string)$raw_ens;
        if ($magic) {
            $s = stripslashes($s);
        }
        $parts = explode(',', $s);
        foreach ($parts as $p) {
            $pv = trim($p);
            if ($pv !== '') {
                $en_items[] = $pv;
            }
        }
    }

    $seen = array();
    $unique_ens = array();
    foreach ($en_items as $ev) {
        $ek = strtoupper($ev);
        if (!isset($seen[$ek])) {
            $seen[$ek] = true;
            $unique_ens[] = $ev;
        }
    }

    $positions_map = array();
    $profiles_map = array();
    $chunk_size = 250;
    $total_ens = count($unique_ens);
    for ($i = 0; $i < $total_ens; $i += $chunk_size) {
        $slice = array_slice($unique_ens, $i, $chunk_size);
        $in_parts = array();
        foreach ($slice as $sv) {
            $esc = ce_escape_sql(ce_utf8_to_tis620($sv));
            $in_parts[] = "'" . $esc . "'";
        }
        if (count($in_parts) === 0) {
            continue;
        }
        $pos_batch_sql = "SELECT en, firstname, Groups, position, Supervisor FROM employee WHERE level = 'YES' AND en IN (" . implode(',', $in_parts) . ")";
        $pos_batch_res = @mysql_query($pos_batch_sql);
        if ($pos_batch_res) {
            while ($prow = mysql_fetch_array($pos_batch_res)) {
                $pen_raw = trim(ce_tis620_to_utf8($prow['en']));
                $pen = strtoupper($pen_raw);
                if ($pen === '') {
                    continue;
                }
                $pname = trim(ce_tis620_to_utf8($prow['firstname']));
                $pgroup = trim(ce_tis620_to_utf8($prow['Groups']));
                $pval = trim(ce_tis620_to_utf8($prow['position']));
                $psup = trim(ce_tis620_to_utf8($prow['Supervisor']));
                if ($pval !== '') {
                    $positions_map[$pen] = $pval;
                }
                $profiles_map[$pen] = array(
                    'en' => $pen_raw,
                    'name' => $pname,
                    'group' => $pgroup,
                    'position' => $pval,
                    'supervisor' => $psup
                );
            }
        }
    }

    ce_send_json(array(
        'positions' => $positions_map,
        'profiles' => $profiles_map,
        'count' => count($profiles_map),
        'updatedAt' => date('m-d-Y H:i:s')
    ), 200, 'OK');
}

/* Exact EN lookup for Add Employee auto-fill (public directory columns only) */
if ($action === 'lookup') {
    $raw_en = isset($_GET['en']) ? (string)$_GET['en'] : (isset($_POST['en']) ? (string)$_POST['en'] : '');
    if (get_magic_quotes_gpc()) {
        $raw_en = stripslashes($raw_en);
    }
    $en_utf8 = trim($raw_en);
    if ($en_utf8 === '') {
        ce_send_json(array('found' => false, 'employee' => null), 200, 'OK');
    }
    $en_db = ce_escape_sql(ce_utf8_to_tis620($en_utf8));
    $lookup_sql = "SELECT en, firstname, thai_name, Groups, position, Supervisor, doh, Dept$birth_select
                   FROM employee
                   WHERE en = '$en_db' AND level = 'YES'
                   LIMIT 1";
    $lookup_res = @mysql_query($lookup_sql);
    if ($lookup_res && ($row = mysql_fetch_array($lookup_res))) {
        list($aY, $aM, $aD) = ce_cal_age($row['doh']);
        $doh_valid = ($aY !== null);
        list($pY, $pM, $pD) = ($birth_col !== '' && isset($row['ce_dob'])) ? ce_cal_person_age($row['ce_dob']) : array(null, null, null);
        $age_valid = ($pY !== null);
        $en_clean = trim(ce_tis620_to_utf8($row['en']));
        $en_key = strtoupper($en_clean);
        $cert_info = ($en_key !== '' && isset($recertify_map[$en_key])) ? $recertify_map[$en_key] : null;
        $doh_raw = ($row['doh'] && $row['doh'] !== '0000-00-00') ? trim(ce_tis620_to_utf8($row['doh'])) : '';
        $pic_url = ($en_clean !== '') ? (CE_PHOTO_BASE . urlencode($en_clean) . '.jpg') : '';
        $eng_name_utf8 = ce_tis620_to_utf8($row['firstname']);
        $recert_all_lookup = ce_build_recert_sql_clause($recertify_map, array());
        $sub_index_lookup = ce_build_subordinate_index($recertify_map, $recert_all_lookup);
        $sub_info = ce_match_subordinates($sub_index_lookup, $en_clean, $eng_name_utf8);
        ce_send_json(array(
            'found' => true,
            'employee' => array(
                'en' => $en_clean,
                'name' => $eng_name_utf8,
                'thaiName' => ce_tis620_to_utf8($row['thai_name']),
                'group' => ce_tis620_to_utf8($row['Groups']),
                'position' => ce_tis620_to_utf8($row['position']),
                'supervisor' => ce_tis620_to_utf8($row['Supervisor']),
                'doh' => $doh_raw,
                'dept' => ce_tis620_to_utf8($row['Dept']),
                'workingYears' => $doh_valid ? $aY : null,
                'workingText' => $doh_valid ? ($aY . ' yrs') : '-',
                'workingDetail' => $doh_valid ? ($aY . ' yrs ' . $aM . ' mos ' . $aD . ' days') : '',
                'ageYears' => $age_valid ? $pY : null,
                'ageText' => $age_valid ? ($pY . ' yrs') : '',
                'ageDetail' => $age_valid ? ($pY . ' ปี ' . $pM . ' เดือน ' . $pD . ' วัน') : '',
                'picture' => $pic_url,
                'inRecertify' => ($cert_info !== null),
                'certify' => ($cert_info !== null) ? $cert_info['certify'] : '',
                'expireDate' => ($cert_info !== null) ? $cert_info['expireDate'] : '',
                'daysLeft' => ($cert_info !== null) ? $cert_info['daysLeft'] : null,
                'certStatus' => ($cert_info !== null) ? $cert_info['status'] : '',
                'certCount' => ($cert_info !== null) ? count($cert_info['certRecords']) : 0,
                'certRecords' => ($cert_info !== null) ? $cert_info['certRecords'] : array(),
                'subordinateCount' => (int)$sub_info['count'],
                'subordinateCertCount' => (int)$sub_info['certCount'],
                'subordinateSupLabels' => $sub_info['supLabels']
            )
        ), 200, 'OK');
    }
    ce_send_json(array('found' => false, 'employee' => null), 200, 'OK');
}

/* Subordinates list for a specific supervisor (by exact Supervisor label(s)) */
if ($action === 'subordinates') {
    $sup_labels = ce_read_param_list('sup_label');
    if (count($sup_labels) === 0) {
        ce_send_json(array(
            'supLabels' => array(),
            'totalRows' => 0,
            'certCount' => 0,
            'alertCount' => 0,
            'employees' => array()
        ), 200, 'OK');
    }
    $in_parts = array();
    foreach ($sup_labels as $sl) {
        $in_parts[] = "'" . ce_escape_sql(ce_utf8_to_tis620($sl)) . "'";
    }
    $sub_sql = "SELECT en, firstname, thai_name, Groups, position, Supervisor, doh, Dept$birth_select
                FROM employee
                WHERE level = 'YES' AND Supervisor IN (" . implode(',', $in_parts) . ")
                ORDER BY Supervisor ASC, doh ASC, en ASC";
    $sub_res = @mysql_query($sub_sql);
    $recert_all_sub = ce_build_recert_sql_clause($recertify_map, array());
    $sub_index_nested = ce_build_subordinate_index($recertify_map, $recert_all_sub);
    $sub_employees = array();
    $sub_cert_count = 0;
    $sub_alert_count = 0;
    if ($sub_res) {
        while ($row = mysql_fetch_array($sub_res)) {
            list($aY, $aM, $aD) = ce_cal_age($row['doh']);
            $doh_valid = ($aY !== null);
            list($pY, $pM, $pD) = ($birth_col !== '' && isset($row['ce_dob'])) ? ce_cal_person_age($row['ce_dob']) : array(null, null, null);
            $age_valid = ($pY !== null);
            $en_clean = trim(ce_tis620_to_utf8($row['en']));
            $en_key = strtoupper($en_clean);
            $cert_info = ($en_key !== '' && isset($recertify_map[$en_key])) ? $recertify_map[$en_key] : null;
            if ($cert_info !== null) {
                $sub_cert_count++;
                if ($cert_info['status'] === 'Expired' || $cert_info['status'] === 'Expiring Soon') {
                    $sub_alert_count++;
                }
            }
            $pic_url = ($en_clean !== '') ? (CE_PHOTO_BASE . urlencode($en_clean) . '.jpg') : '';
            $eng_name_utf8 = ce_tis620_to_utf8($row['firstname']);
            $child_sub = ce_match_subordinates($sub_index_nested, $en_clean, $eng_name_utf8);
            $sub_employees[] = array(
                'en' => $en_clean,
                'name' => $eng_name_utf8,
                'thaiName' => ce_tis620_to_utf8($row['thai_name']),
                'group' => ce_tis620_to_utf8($row['Groups']),
                'position' => ce_tis620_to_utf8($row['position']),
                'supervisor' => ce_tis620_to_utf8($row['Supervisor']),
                'doh' => ($row['doh'] && $row['doh'] !== '0000-00-00') ? ce_tis620_to_utf8($row['doh']) : '',
                'dept' => ce_tis620_to_utf8($row['Dept']),
                'workingYears' => $doh_valid ? $aY : null,
                'workingText' => $doh_valid ? ($aY . ' yrs') : '-',
                'workingDetail' => $doh_valid ? ($aY . ' yrs ' . $aM . ' mos ' . $aD . ' days') : 'Missing or invalid hire date',
                'ageYears' => $age_valid ? $pY : null,
                'ageText' => $age_valid ? ($pY . ' yrs') : '',
                'ageDetail' => $age_valid ? ($pY . ' ปี ' . $pM . ' เดือน ' . $pD . ' วัน') : '',
                'picture' => $pic_url,
                'inRecertify' => ($cert_info !== null),
                'certify' => ($cert_info !== null) ? $cert_info['certify'] : '',
                'expireDate' => ($cert_info !== null) ? $cert_info['expireDate'] : '',
                'daysLeft' => ($cert_info !== null) ? $cert_info['daysLeft'] : null,
                'certStatus' => ($cert_info !== null) ? $cert_info['status'] : '',
                'certCount' => ($cert_info !== null) ? count($cert_info['certRecords']) : 0,
                'certRecords' => ($cert_info !== null) ? $cert_info['certRecords'] : array(),
                'subordinateCount' => (int)$child_sub['count'],
                'subordinateCertCount' => (int)$child_sub['certCount'],
                'subordinateSupLabels' => $child_sub['supLabels']
            );
        }
    }
    ce_send_json(array(
        'supLabels' => $sup_labels,
        'totalRows' => count($sub_employees),
        'certCount' => $sub_cert_count,
        'alertCount' => $sub_alert_count,
        'employees' => $sub_employees
    ), 200, 'OK');
}

$raw_txten = isset($_GET['txten']) ? (string)$_GET['txten'] : (isset($_POST['txten']) ? (string)$_POST['txten'] : '');
if (get_magic_quotes_gpc()) {
    $raw_txten = stripslashes($raw_txten);
}

$sup_is_array = (isset($_GET['sup_code']) && is_array($_GET['sup_code'])) || (isset($_POST['sup_code']) && is_array($_POST['sup_code']));

$txten_utf8 = trim($raw_txten);
$sup_list = ce_read_param_list('sup_code');
$dept_list = ce_read_param_list('Dept');
$pos_list = ce_read_param_list('position');
$cert_list = ce_read_param_list('certify');

$txten_db = ce_escape_sql(ce_utf8_to_tis620($txten_utf8));

$dept_clause = '';
if (count($dept_list) === 1) {
    $dept_db_one = ce_escape_sql(ce_utf8_to_tis620($dept_list[0]));
    $dept_clause = "Dept = '$dept_db_one'";
} else if (count($dept_list) > 1) {
    $dept_in = array();
    foreach ($dept_list as $dv_item) {
        $dept_in[] = "'" . ce_escape_sql(ce_utf8_to_tis620($dv_item)) . "'";
    }
    $dept_clause = 'Dept IN (' . implode(',', $dept_in) . ')';
}

$sup_clause = '';
if (count($sup_list) === 1) {
    $sup_db_one = ce_escape_sql(ce_utf8_to_tis620($sup_list[0]));
    $sup_clause = $sup_is_array ? "Supervisor = '$sup_db_one'" : "Supervisor LIKE '%$sup_db_one%'";
} else if (count($sup_list) > 1) {
    $sup_in = array();
    foreach ($sup_list as $sv_item) {
        $sup_in[] = "'" . ce_escape_sql(ce_utf8_to_tis620($sv_item)) . "'";
    }
    $sup_clause = 'Supervisor IN (' . implode(',', $sup_in) . ')';
}

$per_page = 75;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

$only_recert_raw = isset($_GET['only_recertify']) ? trim((string)$_GET['only_recertify']) : (isset($_POST['only_recertify']) ? trim((string)$_POST['only_recertify']) : '');
$only_recertify = ($only_recert_raw === '1' || strtolower($only_recert_raw) === 'true' || $only_recert_raw === 'on');

$cert_has_none = false;
$cert_has_specific = false;
foreach ($cert_list as $cv_item) {
    if (strtoupper($cv_item) === '__NONE__') {
        $cert_has_none = true;
    } else {
        $cert_has_specific = true;
    }
}

/* Shared base WHERE clause (matches legacy index.php) */
$base_where = array("level = 'YES'");
if ($txten_utf8 !== '') {
    $base_where[] = "(en LIKE '%$txten_db%' OR firstname LIKE '%$txten_db%' OR firstname2 LIKE '%$txten_db%' OR thai_name LIKE '%$txten_db%')";
    $orderBy = 'ORDER BY doh ASC, en ASC';
} else {
    if ($dept_clause !== '') {
        $base_where[] = $dept_clause;
    }
    if ($sup_clause !== '') {
        $base_where[] = $sup_clause;
    }
    $orderBy = 'ORDER BY Dept ASC, Supervisor ASC, doh ASC, en ASC';
}
if (count($pos_list) === 1) {
    $pos_db = ce_escape_sql(ce_utf8_to_tis620($pos_list[0]));
    $base_where[] = "position = '$pos_db'";
} else if (count($pos_list) > 1) {
    $pos_in = array();
    foreach ($pos_list as $pv_item) {
        $pos_in[] = "'" . ce_escape_sql(ce_utf8_to_tis620($pv_item)) . "'";
    }
    $base_where[] = 'position IN (' . implode(',', $pos_in) . ')';
}
$baseWhereSql = implode(' AND ', $base_where);
$recert_all_clause = ce_build_recert_sql_clause($recertify_map, array());
$cert_filter_clause = (count($cert_list) > 0) ? ce_build_recert_sql_clause($recertify_map, $cert_list) : '';

$where = $base_where;
if (count($cert_list) > 0) {
    $where[] = $cert_filter_clause;
}
if ($only_recertify) {
    $where[] = $recert_all_clause;
}
$whereSql = implode(' AND ', $where);

/* Full filtered CSV export (UTF-8 with BOM so Excel displays Thai properly) */
if ($action === 'export_csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="current_employee_list.csv"');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    echo "\xEF\xBB\xBF";
    $headers = array('No.', 'E/N', 'Eng name', 'Thai name', 'Group', 'Position', 'Supervisor', 'Employ Date', 'Working (Years)', 'Dept', 'Certify', 'Expire Date', 'Days Left', 'Cert Status');
    $hcells = array();
    foreach ($headers as $hv) {
        $hcells[] = ce_safe_csv_cell($hv);
    }
    echo implode(',', $hcells) . "\r\n";

    $exp_sql = "SELECT en, firstname, thai_name, Groups, position, Supervisor, doh, Dept FROM employee WHERE $whereSql $orderBy";
    $exp_res = @mysql_query($exp_sql);
    $n = 0;
    if ($exp_res) {
        while ($row = mysql_fetch_array($exp_res)) {
            $n++;
            list($aY, $aM, $aD) = ce_cal_age($row['doh']);
            $en_clean = trim(ce_tis620_to_utf8($row['en']));
            $en_key = strtoupper($en_clean);
            $cert_info = ($en_key !== '' && isset($recertify_map[$en_key])) ? $recertify_map[$en_key] : null;
            $cells = array(
                ce_safe_csv_cell($n),
                ce_safe_csv_cell($en_clean),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['firstname'])),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['thai_name'])),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['Groups'])),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['position'])),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['Supervisor'])),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['doh'])),
                ce_safe_csv_cell($aY !== null ? $aY : ''),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['Dept'])),
                ce_safe_csv_cell($cert_info !== null ? $cert_info['certify'] : ''),
                ce_safe_csv_cell($cert_info !== null ? $cert_info['expireDate'] : ''),
                ce_safe_csv_cell(($cert_info !== null && $cert_info['daysLeft'] !== null) ? $cert_info['daysLeft'] : ''),
                ce_safe_csv_cell($cert_info !== null ? $cert_info['status'] : '')
            );
            echo implode(',', $cells) . "\r\n";
        }
    }
    exit;
}

/* Supervisor options (scoped to Dept when selected) */
$supervisors = array();
$sup_where = array("level = 'YES'", "Supervisor IS NOT NULL", "Supervisor <> ''");
if ($dept_clause !== '') {
    $sup_where[] = $dept_clause;
}
$sup_sql = 'SELECT Supervisor FROM employee WHERE ' . implode(' AND ', $sup_where) . ' GROUP BY Supervisor ORDER BY Supervisor ASC';
$sup_res = @mysql_query($sup_sql);
if ($sup_res) {
    while ($r = mysql_fetch_array($sup_res)) {
        $supervisors[] = ce_tis620_to_utf8($r['Supervisor']);
    }
}

/* Department options */
$departments = array();
$dept_sql = "SELECT Dept FROM employee WHERE level = 'YES' AND Dept IS NOT NULL AND Dept <> '' GROUP BY Dept ORDER BY Dept ASC";
$dept_res = @mysql_query($dept_sql);
if ($dept_res) {
    while ($r = mysql_fetch_array($dept_res)) {
        $departments[] = ce_tis620_to_utf8($r['Dept']);
    }
}

/* Position options (scoped to Dept and Supervisor when selected) */
$pos_where = array("level = 'YES'", "position IS NOT NULL", "position <> ''");
if ($dept_clause !== '') {
    $pos_where[] = $dept_clause;
}
if ($sup_clause !== '') {
    $pos_where[] = $sup_clause;
}
$positions = array();
$pos_sql = 'SELECT position FROM employee WHERE ' . implode(' AND ', $pos_where) . ' GROUP BY position ORDER BY position ASC';
$pos_res = @mysql_query($pos_sql);
if ($pos_res) {
    while ($r = mysql_fetch_array($pos_res)) {
        $positions[] = ce_tis620_to_utf8($r['position']);
    }
}

/* Certify type options from Certification System 2.0 */
$certify_types = ce_load_certify_types($recertify_map);

/* Summary stats across all matching employees */
$total_rows = 0;
$total_sups = 0;
$avg_tenure = '-';
$stats_sql = "SELECT COUNT(*) AS total_rows,
                     COUNT(DISTINCT CASE WHEN Supervisor IS NOT NULL AND Supervisor <> '' THEN Supervisor END) AS total_sups,
                     AVG(CASE WHEN doh IS NOT NULL AND doh <> '0000-00-00' AND doh >= '1950-01-01' AND doh <= CURDATE() THEN (TO_DAYS(CURDATE()) - TO_DAYS(doh)) / 365.25 ELSE NULL END) AS avg_tenure
              FROM employee
              WHERE $whereSql";
$stats_res = @mysql_query($stats_sql);
if ($stats_res && ($sr = mysql_fetch_array($stats_res))) {
    $total_rows = (int)$sr['total_rows'];
    $total_sups = (int)$sr['total_sups'];
    if ($sr['avg_tenure'] !== null && $sr['avg_tenure'] !== '') {
        $avg_tenure = number_format((float)$sr['avg_tenure'], 1);
    }
}

/* Count matching certified employees under current search/dept/sup/position/certify filter (for toggle badge) */
$recertify_count = 0;
if ($only_recertify) {
    $recertify_count = $total_rows;
} else if ($cert_has_none && !$cert_has_specific) {
    $recertify_count = 0;
} else if ($cert_has_specific && !$cert_has_none) {
    $recertify_count = $total_rows;
} else if ($cert_has_specific && $cert_has_none && count($recertify_map) > 0) {
    $cert_only_types = array();
    foreach ($cert_list as $cv_item) {
        if (strtoupper($cv_item) !== '__NONE__') {
            $cert_only_types[] = $cv_item;
        }
    }
    $cert_only_clause = ce_build_recert_sql_clause($recertify_map, $cert_only_types);
    $rc_sql = "SELECT COUNT(*) AS rc_total FROM employee WHERE $baseWhereSql AND $cert_only_clause";
    $rc_res = @mysql_query($rc_sql);
    if ($rc_res && ($rc_row = mysql_fetch_array($rc_res))) {
        $recertify_count = (int)$rc_row['rc_total'];
    }
} else if (count($recertify_map) > 0) {
    $rc_sql = "SELECT COUNT(*) AS rc_total FROM employee WHERE $baseWhereSql AND $recert_all_clause";
    $rc_res = @mysql_query($rc_sql);
    if ($rc_res && ($rc_row = mysql_fetch_array($rc_res))) {
        $recertify_count = (int)$rc_row['rc_total'];
    }
}

$total_pages = $total_rows > 0 ? (int)ceil($total_rows / $per_page) : 1;
if ($page > $total_pages) {
    $page = $total_pages;
}
$offset = ($page - 1) * $per_page;

$sub_index = ce_build_subordinate_index($recertify_map, $recert_all_clause);

$employees = array();
$sql = "SELECT en, firstname, thai_name, Groups, position, Supervisor, doh, Dept$birth_select
        FROM employee
        WHERE $whereSql
        $orderBy
        LIMIT $offset, $per_page";
$res = @mysql_query($sql);
if ($res) {
    while ($row = mysql_fetch_array($res)) {
        list($aY, $aM, $aD) = ce_cal_age($row['doh']);
        $doh_valid = ($aY !== null);
        list($pY, $pM, $pD) = ($birth_col !== '' && isset($row['ce_dob'])) ? ce_cal_person_age($row['ce_dob']) : array(null, null, null);
        $age_valid = ($pY !== null);
        $en_clean = trim(ce_tis620_to_utf8($row['en']));
        $en_key = strtoupper($en_clean);
        $cert_info = ($en_key !== '' && isset($recertify_map[$en_key])) ? $recertify_map[$en_key] : null;
        $pic_url = ($en_clean !== '') ? (CE_PHOTO_BASE . urlencode($en_clean) . '.jpg') : '';
        $eng_name_utf8 = ce_tis620_to_utf8($row['firstname']);
        $sub_info = ce_match_subordinates($sub_index, $en_clean, $eng_name_utf8);
        $employees[] = array(
            'en' => $en_clean,
            'name' => $eng_name_utf8,
            'thaiName' => ce_tis620_to_utf8($row['thai_name']),
            'group' => ce_tis620_to_utf8($row['Groups']),
            'position' => ce_tis620_to_utf8($row['position']),
            'supervisor' => ce_tis620_to_utf8($row['Supervisor']),
            'doh' => ($row['doh'] && $row['doh'] !== '0000-00-00') ? ce_tis620_to_utf8($row['doh']) : '',
            'dept' => ce_tis620_to_utf8($row['Dept']),
            'workingYears' => $doh_valid ? $aY : null,
            'workingText' => $doh_valid ? ($aY . ' yrs') : '-',
            'workingDetail' => $doh_valid ? ($aY . ' yrs ' . $aM . ' mos ' . $aD . ' days') : 'Missing or invalid hire date',
            'ageYears' => $age_valid ? $pY : null,
            'ageText' => $age_valid ? ($pY . ' yrs') : '',
            'ageDetail' => $age_valid ? ($pY . ' ปี ' . $pM . ' เดือน ' . $pD . ' วัน') : '',
            'picture' => $pic_url,
            'inRecertify' => ($cert_info !== null),
            'certify' => ($cert_info !== null) ? $cert_info['certify'] : '',
            'expireDate' => ($cert_info !== null) ? $cert_info['expireDate'] : '',
            'daysLeft' => ($cert_info !== null) ? $cert_info['daysLeft'] : null,
            'certStatus' => ($cert_info !== null) ? $cert_info['status'] : '',
            'certCount' => ($cert_info !== null) ? count($cert_info['certRecords']) : 0,
            'certRecords' => ($cert_info !== null) ? $cert_info['certRecords'] : array(),
            'subordinateCount' => (int)$sub_info['count'],
            'subordinateCertCount' => (int)$sub_info['certCount'],
            'subordinateSupLabels' => $sub_info['supLabels']
        );
    }
}

$resigned_meta = null;
if ($ce_can_resigned) {
    $resigned_meta = ce_read_resigned_meta();
    $now_sec_list = (int)time();
    if (!$resigned_meta['initialized'] || ($now_sec_list - $resigned_meta['lastCheckedSec']) >= 21600) {
        $sync_auto = ce_resigned_sync($recertify_map, false);
        $resigned_meta = ce_read_resigned_meta();
    }
}

ce_send_json(array(
    'updatedAt' => date('m-d-Y H:i:s'),
    'totalRows' => $total_rows,
    'totalSups' => $total_sups,
    'avgTenure' => $avg_tenure,
    'recertifyCount' => $recertify_count,
    'onlyRecertify' => $only_recertify,
    'page' => $page,
    'perPage' => $per_page,
    'totalPages' => $total_pages,
    'selectedDept' => (count($dept_list) > 0) ? $dept_list[0] : '',
    'selectedDepts' => $dept_list,
    'selectedSup' => (count($sup_list) > 0) ? $sup_list[0] : '',
    'selectedSups' => $sup_list,
    'selectedPosition' => (count($pos_list) > 0) ? $pos_list[0] : '',
    'selectedPositions' => $pos_list,
    'selectedCertify' => (count($cert_list) > 0) ? $cert_list[0] : '',
    'selectedCertifies' => $cert_list,
    'departments' => $departments,
    'positions' => $positions,
    'certifyTypes' => $certify_types,
    'supervisors' => $supervisors,
    'employees' => $employees,
    'resignedAccess' => $ce_can_resigned,
    'resignedCount' => ($ce_can_resigned && is_array($resigned_meta)) ? (int)$resigned_meta['activeLeftCount'] : 0,
    'resignedHistoryCount' => ($ce_can_resigned && is_array($resigned_meta)) ? (int)$resigned_meta['historyCount'] : 0,
    'resignedLastChecked' => ($ce_can_resigned && is_array($resigned_meta)) ? $resigned_meta['lastCheckedAt'] : ''
), 200, 'OK');
?>
