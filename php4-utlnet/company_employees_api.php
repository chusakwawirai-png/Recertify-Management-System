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

function ce_load_recertify_en_map() {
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
        if ($en !== '') {
            $map[$en] = true;
        }
    }
    return $map;
}

/* Authenticate logged-in Certification System 2.0 user */
ce_require_auth();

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
        $doh_raw = ($row['doh'] && $row['doh'] !== '0000-00-00') ? trim(ce_tis620_to_utf8($row['doh'])) : '';
        $pic_url = ($en_clean !== '') ? (CE_PHOTO_BASE . urlencode($en_clean) . '.jpg') : '';
        ce_send_json(array(
            'found' => true,
            'employee' => array(
                'en' => $en_clean,
                'name' => ce_tis620_to_utf8($row['firstname']),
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
                'picture' => $pic_url
            )
        ), 200, 'OK');
    }
    ce_send_json(array('found' => false, 'employee' => null), 200, 'OK');
}

$raw_txten = isset($_GET['txten']) ? (string)$_GET['txten'] : (isset($_POST['txten']) ? (string)$_POST['txten'] : '');
$raw_sup = isset($_GET['sup_code']) ? (string)$_GET['sup_code'] : (isset($_POST['sup_code']) ? (string)$_POST['sup_code'] : '');
$raw_dept = isset($_GET['Dept']) ? (string)$_GET['Dept'] : (isset($_POST['Dept']) ? (string)$_POST['Dept'] : '');

if (get_magic_quotes_gpc()) {
    $raw_txten = stripslashes($raw_txten);
    $raw_sup = stripslashes($raw_sup);
    $raw_dept = stripslashes($raw_dept);
}

$txten_utf8 = trim($raw_txten);
$sup_utf8 = trim($raw_sup);
$dept_utf8 = trim($raw_dept);

$txten_db = ce_escape_sql(ce_utf8_to_tis620($txten_utf8));
$sup_db = ce_escape_sql(ce_utf8_to_tis620($sup_utf8));
$dept_db = ce_escape_sql(ce_utf8_to_tis620($dept_utf8));

$per_page = 75;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

/* Shared WHERE clause (matches legacy index.php) */
$where = array("level = 'YES'");
if ($txten_utf8 !== '') {
    $where[] = "(en LIKE '%$txten_db%' OR firstname LIKE '%$txten_db%' OR firstname2 LIKE '%$txten_db%' OR thai_name LIKE '%$txten_db%')";
    $orderBy = 'ORDER BY doh ASC, en ASC';
} else {
    if ($dept_utf8 !== '') {
        $where[] = "Dept = '$dept_db'";
    }
    if ($sup_utf8 !== '') {
        $where[] = "Supervisor LIKE '%$sup_db%'";
    }
    $orderBy = 'ORDER BY Dept ASC, Supervisor ASC, doh ASC, en ASC';
}
$whereSql = implode(' AND ', $where);

/* Full filtered CSV export (UTF-8 with BOM so Excel displays Thai properly) */
if ($action === 'export_csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="current_employee_list.csv"');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    echo "\xEF\xBB\xBF";
    $headers = array('No.', 'E/N', 'Eng name', 'Thai name', 'Group', 'Position', 'Supervisor', 'Employ Date', 'Working (Years)', 'Dept');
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
            $cells = array(
                ce_safe_csv_cell($n),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['en'])),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['firstname'])),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['thai_name'])),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['Groups'])),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['position'])),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['Supervisor'])),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['doh'])),
                ce_safe_csv_cell($aY !== null ? $aY : ''),
                ce_safe_csv_cell(ce_tis620_to_utf8($row['Dept']))
            );
            echo implode(',', $cells) . "\r\n";
        }
    }
    exit;
}

/* Supervisor options (scoped to Dept when selected) */
$supervisors = array();
if ($dept_utf8 !== '') {
    $sup_sql = "SELECT Supervisor FROM employee WHERE Dept = '$dept_db' AND level = 'YES' AND Supervisor IS NOT NULL AND Supervisor <> '' GROUP BY Supervisor ORDER BY Supervisor ASC";
} else {
    $sup_sql = "SELECT Supervisor FROM employee WHERE level = 'YES' AND Supervisor IS NOT NULL AND Supervisor <> '' GROUP BY Supervisor ORDER BY Supervisor ASC";
}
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

$total_pages = $total_rows > 0 ? (int)ceil($total_rows / $per_page) : 1;
if ($page > $total_pages) {
    $page = $total_pages;
}
$offset = ($page - 1) * $per_page;

$recertify_map = ce_load_recertify_en_map();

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
        $pic_url = ($en_clean !== '') ? (CE_PHOTO_BASE . urlencode($en_clean) . '.jpg') : '';
        $employees[] = array(
            'en' => $en_clean,
            'name' => ce_tis620_to_utf8($row['firstname']),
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
            'inRecertify' => ($en_clean !== '' && isset($recertify_map[$en_clean]))
        );
    }
}

ce_send_json(array(
    'updatedAt' => date('m-d-Y H:i:s'),
    'totalRows' => $total_rows,
    'totalSups' => $total_sups,
    'avgTenure' => $avg_tenure,
    'page' => $page,
    'perPage' => $per_page,
    'totalPages' => $total_pages,
    'selectedDept' => $dept_utf8,
    'departments' => $departments,
    'supervisors' => $supervisors,
    'employees' => $employees
), 200, 'OK');
?>
