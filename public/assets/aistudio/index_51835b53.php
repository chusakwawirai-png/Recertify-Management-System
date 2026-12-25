<?php
// Redesigned Current Employee List (Legacy PHP 4.3 / 5.0-5.6 / mysql_* compatible)
// Matched with dbconnect.php (SET NAMES TIS620) - no DateTime::diff() or short array syntax
// Includes server-side pagination (75 rows/page) and full filtered CSV export
// Preserves original form field names: txten, sup_code, Dept, Submit
ob_start();
session_start();
include('dbconnect.php');

// Safe tenure calculation (compatible with PHP 4.3 / 5.0-5.6 / 7.x / 8.x)
// Fixes legacy '0000-00-00' showing 2026 years without using DateTime::diff()
function CalAge($pbday) {
    $pbday = trim($pbday);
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

    $years  = $todayY - $y;
    $months = $todayM - $m;
    $days   = $todayD - $d;

    if ($days < 0) {
        $months -= 1;
        $prevM = $todayM - 1;
        $prevY = $todayY;
        if ($prevM < 1) {
            $prevM = 12;
            $prevY -= 1;
        }
        $isLeap = (($prevY % 4 === 0 && $prevY % 100 !== 0) || ($prevY % 400 === 0));
        $daysInMonth = array(1=>31, 2=>($isLeap ? 29 : 28), 3=>31, 4=>30, 5=>31, 6=>30, 7=>31, 8=>31, 9=>30, 10=>31, 11=>30, 12=>31);
        $days += $daysInMonth[$prevM];
    }

    if ($months < 0) {
        $years -= 1;
        $months += 12;
    }

    return array($years, $months, $days);
}

// Keep existing S_Get_time check
$S_Get_time = isset($_GET['S_Get_time']) ? $_GET['S_Get_time'] : '';
if ($S_Get_time !== '' && strtotime(date('Y-m-d H:i:s')) > (int)$S_Get_time) {
    echo "<script>window.open('','_parent','');window.close();</script>";
    exit();
}

function e($value) {
    // dbconnect.php uses SET NAMES TIS620, so escape with ISO-8859-1 to preserve all Thai bytes
    return htmlspecialchars((string)$value, ENT_QUOTES, 'ISO-8859-1');
}

function build_page_url($target_page, $txten, $sup_code, $Dept, $extra_export = '') {
    $params = array();
    if ($extra_export !== '') {
        $params[] = 'export=' . urlencode($extra_export);
    } else {
        $params[] = 'page=' . (int)$target_page;
    }
    if ($txten !== '') {
        $params[] = 'txten=' . urlencode($txten);
    }
    if ($sup_code !== '') {
        $params[] = 'sup_code=' . urlencode($sup_code);
    }
    if ($Dept !== '') {
        $params[] = 'Dept=' . urlencode($Dept);
    }
    $params[] = 'S_Get_time=' . (strtotime(date('Y-m-d H:i:00')) + (15 * 60));
    return 'index.php?' . implode('&', $params);
}

// Input handling (compatible with register_globals off or on)
$txten    = isset($_POST['txten']) ? trim($_POST['txten']) : (isset($_GET['txten']) ? trim($_GET['txten']) : '');
$sup_code = isset($_POST['sup_code']) ? trim($_POST['sup_code']) : (isset($_GET['sup_code']) ? trim($_GET['sup_code']) : (isset($_GET['Supervisor']) ? trim($_GET['Supervisor']) : ''));
$Dept     = isset($_POST['Dept']) ? trim($_POST['Dept']) : (isset($_GET['Dept']) ? trim($_GET['Dept']) : '');

$per_page = 75;
$is_post  = (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST');
$page     = (!$is_post && isset($_GET['page'])) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

$esc_txten    = mysql_real_escape_string($txten);
$esc_sup_code = mysql_real_escape_string($sup_code);
$esc_dept     = mysql_real_escape_string($Dept);

// Build shared WHERE clause
$where = array("level = 'YES'");
if ($txten !== '') {
    $where[] = "(en LIKE '%$esc_txten%' OR firstname LIKE '%$esc_txten%' OR firstname2 LIKE '%$esc_txten%' OR thai_name LIKE '%$esc_txten%')";
    $orderBy = "ORDER BY doh ASC, en ASC";
} else {
    if ($Dept !== '') {
        $where[] = "Dept = '$esc_dept'";
    }
    if ($sup_code !== '') {
        $where[] = "Supervisor LIKE '%$esc_sup_code%'";
    }
    $orderBy = "ORDER BY Dept ASC, Supervisor ASC, doh ASC, en ASC";
}
$whereSql = implode(' AND ', $where);

// Full CSV Export (exports all matching rows, not just the current 75)
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    if (ob_get_length()) {
        ob_end_clean();
    }
    header('Content-Type: text/csv; charset=windows-874');
    header('Content-Disposition: attachment; filename="current_employee_list.csv"');
    function csv_line($fields) {
        $escaped = array();
        foreach ($fields as $v) {
            $escaped[] = '"' . str_replace('"', '""', (string)$v) . '"';
        }
        return implode(',', $escaped) . "\r\n";
    }
    echo csv_line(array('No.', 'E/N', 'Eng name', 'Thai name', 'Group', 'Position', 'Supervisor', 'Employ', 'Working (Years)', 'Dept'));
    $exp_sql = "SELECT en, firstname, thai_name, Groups, position, Supervisor, doh, Dept FROM employee WHERE $whereSql $orderBy";
    $exp_res = mysql_query($exp_sql);
    $n = 0;
    if ($exp_res) {
        while ($row = mysql_fetch_array($exp_res)) {
            $n++;
            list($aY, $aM, $aD) = CalAge($row['doh']);
            echo csv_line(array(
                $n,
                $row['en'],
                $row['firstname'],
                $row['thai_name'],
                $row['Groups'],
                $row['position'],
                $row['Supervisor'],
                $row['doh'],
                ($aY !== null) ? $aY : '',
                $row['Dept']
            ));
        }
    }
    exit();
}

// Supervisor dropdown options (scoped to Dept when selected, otherwise all)
$supervisors = array();
if ($Dept !== '') {
    $sup_sql = "SELECT Supervisor
                FROM employee
                WHERE Dept = '$esc_dept' AND level = 'YES' AND Supervisor IS NOT NULL AND Supervisor <> ''
                GROUP BY Supervisor
                ORDER BY Supervisor ASC";
} else {
    $sup_sql = "SELECT Supervisor
                FROM employee
                WHERE level = 'YES' AND Supervisor IS NOT NULL AND Supervisor <> ''
                GROUP BY Supervisor
                ORDER BY Supervisor ASC";
}
$sup_results = mysql_query($sup_sql);
if ($sup_results) {
    while ($r = mysql_fetch_array($sup_results)) {
        $supervisors[] = $r['Supervisor'];
    }
}

// Department dropdown options: all active departments
$departments = array();
$dept_sql = "SELECT Dept
             FROM employee
             WHERE level = 'YES' AND Dept IS NOT NULL AND Dept <> ''
             GROUP BY Dept
             ORDER BY Dept ASC";
$dept_results = mysql_query($dept_sql);
if ($dept_results) {
    while ($r = mysql_fetch_array($dept_results)) {
        $departments[] = $r['Dept'];
    }
}

// Summary stats across ALL matching employees
$total_rows = 0;
$total_sups = 0;
$avg_tenure = '-';
$stats_sql = "SELECT COUNT(*) AS total_rows,
                     COUNT(DISTINCT CASE WHEN Supervisor IS NOT NULL AND Supervisor <> '' THEN Supervisor END) AS total_sups,
                     AVG(CASE WHEN doh IS NOT NULL AND doh <> '0000-00-00' AND doh >= '1950-01-01' AND doh <= CURDATE() THEN DATEDIFF(CURDATE(), doh) / 365.25 ELSE NULL END) AS avg_tenure
              FROM employee
              WHERE $whereSql";
$stats_res = mysql_query($stats_sql);
if ($stats_res && ($sr = mysql_fetch_array($stats_res))) {
    $total_rows = (int)$sr['total_rows'];
    $total_sups = (int)$sr['total_sups'];
    if ($sr['avg_tenure'] !== null) {
        $avg_tenure = number_format((float)$sr['avg_tenure'], 1);
    }
}

$total_pages = $total_rows > 0 ? (int)ceil($total_rows / $per_page) : 1;
if ($page > $total_pages) {
    $page = $total_pages;
}
$offset = ($page - 1) * $per_page;

// Paginated employee query (75 records per page)
$employees = array();
$sql = "SELECT en, firstname, thai_name, Groups, position, Supervisor, doh, Dept
        FROM employee
        WHERE $whereSql
        $orderBy
        LIMIT $offset, $per_page";
$result = mysql_query($sql);
if ($result) {
    while ($row = mysql_fetch_array($result)) {
        $employees[] = $row;
    }
}

$show_from = $total_rows > 0 ? ($offset + 1) : 0;
$show_to   = $total_rows > 0 ? min($offset + count($employees), $total_rows) : 0;
$form_action = 'index.php?Supervisor=' . urlencode($sup_code) . '&S_Get_time=' . (strtotime(date('Y-m-d H:i:00')) + (15 * 60));
$export_url  = build_page_url(1, $txten, $sup_code, $Dept, 'csv');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=windows-874" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Current Employee List - </title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: Tahoma, "Segoe UI", Arial, sans-serif;
      font-size: 13px;
      background: #f6f7f9;
      color: #0f172a;
      line-height: 1.5;
    }
    .container { max-width: 1280px; margin: 0 auto; padding: 24px 20px 48px; }
    .page-header {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: flex-end;
      gap: 12px;
      margin-bottom: 20px;
    }
    .page-title { margin: 0; font-size: 22px; font-weight: 700; letter-spacing: -0.02em; }
    .page-meta { font-size: 12px; color: #64748b; font-variant-numeric: tabular-nums; margin-top: 4px; }
    .filter-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 16px;
      margin-bottom: 16px;
    }
    .filter-grid {
      display: grid;
      grid-template-columns: minmax(220px, 1.3fr) minmax(200px, 1.1fr) minmax(240px, 1.4fr) auto;
      gap: 12px;
      align-items: end;
    }
    @media (max-width: 860px) {
      .filter-grid { grid-template-columns: 1fr; }
    }
    .field label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      color: #334155;
      margin-bottom: 6px;
    }
    .field input, .field select {
      width: 100%;
      height: 40px;
      padding: 0 12px;
      border: 1px solid #cbd5e1;
      border-radius: 7px;
      background: #fff;
      font-size: 13px;
      color: #0f172a;
      outline: none;
    }
    .field input:focus, .field select:focus {
      border-color: #4338ca;
      box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.12);
    }
    .combo-wrap { position: relative; }
    .combo-input { padding-right: 34px !important; }
    .combo-clear {
      position: absolute;
      right: 8px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background: transparent;
      color: #64748b;
      font-size: 16px;
      line-height: 1;
      cursor: pointer;
      padding: 2px 6px;
      display: none;
    }
    .combo-clear:hover { color: #0f172a; }
    .combo-menu {
      position: absolute;
      left: 0;
      right: 0;
      top: calc(100% + 4px);
      max-height: 260px;
      overflow-y: auto;
      background: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
      z-index: 40;
      display: none;
    }
    .combo-menu.open { display: block; }
    .combo-item {
      padding: 8px 12px;
      font-size: 13px;
      color: #0f172a;
      cursor: pointer;
      border-bottom: 1px solid #f1f5f9;
    }
    .combo-item:last-child { border-bottom: none; }
    .combo-item:hover, .combo-item.active {
      background: #eef2ff;
      color: #3730a3;
      font-weight: 600;
    }
    .combo-empty {
      padding: 10px 12px;
      font-size: 12px;
      color: #64748b;
      text-align: center;
    }
    .actions { display: flex; gap: 8px; }
    .btn {
      height: 40px;
      padding: 0 18px;
      border-radius: 7px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      white-space: nowrap;
      border: 1px solid transparent;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .btn-primary { background: #4338ca; color: #fff; }
    .btn-primary:hover { background: #3730a3; }
    .btn-ghost { background: #fff; color: #334155; border-color: #cbd5e1; }
    .btn-ghost:hover { background: #f8fafc; }
    .stats-row {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      margin-bottom: 16px;
      overflow: hidden;
    }
    @media (max-width: 720px) {
      .stats-row { grid-template-columns: repeat(2, 1fr); }
    }
    .stat {
      padding: 14px 18px;
      border-right: 1px solid #e2e8f0;
      text-align: center;
    }
    .stat:last-child { border-right: none; }
    .stat-label { font-size: 12px; color: #64748b; }
    .stat-value { font-size: 20px; font-weight: 700; font-variant-numeric: tabular-nums; margin-top: 2px; }
    .table-card {
      background: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 10px;
      overflow: hidden;
    }
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; min-width: 1100px; }
    thead th {
      background: #1e293b;
      border-bottom: 1px solid #0f172a;
      border-right: 1px solid #334155;
      padding: 12px 14px;
      text-align: center;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.02em;
      color: #f8fafc;
      cursor: pointer;
      user-select: none;
      white-space: nowrap;
    }
    thead th:last-child { border-right: none; }
    thead th:hover { color: #ffffff; background: #312e81; }
    thead th.num, tbody td.num { text-align: center; }
    tbody td {
      padding: 9px 14px;
      border-bottom: 1px solid #cbd5e1;
      border-right: 1px solid #e2e8f0;
      font-size: 13px;
      text-align: center;
      vertical-align: middle;
    }
    tbody td.nowrap { white-space: nowrap; }
    tbody td:last-child { border-right: none; }
    tbody tr:nth-child(even) { background: #fafbfc; }
    tbody tr:hover { background: #f1f5f9; }
    tbody tr:last-child td { border-bottom: none; }
    .emp-pic-btn {
      border: none;
      background: transparent;
      padding: 0;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .emp-pic-btn:hover {
      transform: scale(1.08);
      box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.22);
    }
    .emp-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      object-position: center top;
      border: 1px solid #cbd5e1;
      background: #e2e8f0;
      display: inline-block;
      vertical-align: middle;
    }
    .emp-avatar-fallback {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      border: 1px solid #cbd5e1;
      background: #f1f5f9;
      color: #64748b;
      font-size: 11px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      vertical-align: middle;
    }
    /* Employee Detail Popup Modal */
    .emp-modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.58);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 16px;
      z-index: 999;
    }
    .emp-modal-backdrop.open { display: flex; }
    .emp-modal {
      width: 100%;
      max-width: 740px;
      background: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 14px;
      box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
      overflow: hidden;
      animation: modalFadeIn 0.16s ease-out;
    }
    @keyframes modalFadeIn {
      from { opacity: 0; transform: translateY(8px) scale(0.98); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .emp-modal-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 18px;
      background: #1e293b;
      border-bottom: 1px solid #0f172a;
    }
    .emp-modal-title {
      margin: 0;
      font-size: 16px;
      font-weight: 700;
      color: #f8fafc;
    }
    .emp-modal-close {
      width: 32px;
      height: 32px;
      border: 1px solid #475569;
      border-radius: 8px;
      background: #334155;
      color: #f8fafc;
      font-size: 18px;
      line-height: 1;
      cursor: pointer;
    }
    .emp-modal-close:hover { background: #4338ca; border-color: #4338ca; color: #ffffff; }
    .emp-modal-body {
      padding: 20px;
      display: grid;
      grid-template-columns: 240px minmax(0, 1fr);
      gap: 20px;
      align-items: stretch;
    }
    @media (max-width: 620px) {
      .emp-modal-body { grid-template-columns: 1fr; justify-items: center; align-items: start; }
    }
    .emp-modal-photo-box {
      width: 100%;
      height: 100%;
      min-height: 320px;
      border-radius: 12px;
      border: 1px solid #cbd5e1;
      background: #f1f5f9;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    @media (max-width: 620px) {
      .emp-modal-photo-box { width: 220px; height: 270px; min-height: 0; }
    }
    .emp-modal-photo-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center top;
      display: block;
    }
    .emp-modal-no-photo {
      color: #64748b;
      font-size: 12px;
      font-weight: 600;
      text-align: center;
      padding: 8px;
    }
    .emp-detail-table {
      width: 100%;
      height: 100%;
      min-width: 0;
      border-collapse: collapse;
      border: 1px solid #cbd5e1;
      font-size: 13px;
    }
    .emp-detail-table th,
    .emp-detail-table td {
      border: 1px solid #cbd5e1;
      padding: 8px 12px;
      text-align: left;
      vertical-align: middle;
      cursor: default;
      white-space: normal;
      word-break: break-word;
    }
    .emp-detail-table th {
      width: 128px;
      background: #1e293b;
      color: #f8fafc;
      font-weight: 600;
    }
    .emp-detail-table td {
      background: #ffffff;
      color: #0f172a;
      font-weight: 500;
    }
    .emp-detail-table tr:nth-child(even) td {
      background: #fafbfc;
    }
    .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-variant-numeric: tabular-nums; }
    .muted { color: #64748b; }
    .empty { padding: 48px 20px; text-align: center; color: #64748b; }
    .table-footer {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      padding: 12px 16px;
      border-top: 1px solid #cbd5e1;
      background: #f8fafc;
      font-size: 12px;
      color: #64748b;
    }
    .pagination {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 4px;
    }
    .page-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 32px;
      height: 30px;
      padding: 0 9px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      background: #ffffff;
      color: #334155;
      text-decoration: none;
      font-size: 12px;
      font-weight: 600;
      font-variant-numeric: tabular-nums;
      white-space: nowrap;
    }
    .page-link:hover { background: #f1f5f9; color: #0f172a; }
    .page-link.active {
      background: #4338ca;
      border-color: #4338ca;
      color: #ffffff;
    }
    .page-link.disabled {
      opacity: 0.45;
      pointer-events: none;
    }
    .page-ellipsis {
      padding: 0 4px;
      color: #94a3b8;
    }
    .page-jump {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-left: 8px;
    }
    .page-jump input {
      width: 56px;
      height: 30px;
      padding: 0 6px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      font-size: 12px;
      text-align: center;
      font-variant-numeric: tabular-nums;
    }
    .page-jump button {
      height: 30px;
      padding: 0 10px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      background: #ffffff;
      color: #334155;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
    }
    .page-jump button:hover { background: #f1f5f9; }
    @media print {
      .filter-card, .btn-ghost, .pagination, .page-jump, .emp-modal-backdrop { display: none !important; }
      body { background: #fff; }
      .table-card, .stats-row { border-color: #cbd5e1; }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="page-header">
      <div>
        <h1 class="page-title">Current Employee List</h1>
        <div class="page-meta">
          Updated <?php echo date('m-d-Y H:i:s'); ?> | <?php echo number_format($total_rows); ?> records | 75 per page
        </div>
      </div>
      <div class="actions">
        <a href="<?php echo e($export_url); ?>" class="btn btn-ghost">Export CSV</a>
        <button type="button" class="btn btn-ghost" onclick="window.print()">Print</button>
      </div>
    </div>

    <!-- Filter Form: preserves original field names (txten, sup_code, Dept, Submit) -->
    <form name="form1" id="form1" method="post" action="<?php echo e($form_action); ?>" class="filter-card">
      <div class="filter-grid">
        <div class="field">
          <label for="txten">Search (E/N or Name)</label>
          <input name="txten" type="text" id="txten" value="<?php echo e($txten); ?>" placeholder="Enter E/N or name..." autocomplete="off" />
        </div>
        <div class="field">
          <label for="sup_search">Sup Code</label>
          <div class="combo-wrap" id="supCombo">
            <input type="text" id="sup_search" class="combo-input" value="<?php echo e($sup_code); ?>" placeholder="Type or select Supervisor..." autocomplete="off" />
            <button type="button" id="sup_clear" class="combo-clear" title="Clear Supervisor" aria-label="Clear Supervisor">&times;</button>
            <div id="sup_menu" class="combo-menu" role="listbox"></div>
            <select name="sup_code" id="sup_code" style="display:none;">
              <option value="">All Supervisors</option>
              <?php foreach ($supervisors as $sup): ?>
                <option value="<?php echo e($sup); ?>" <?php echo ($sup === $sup_code) ? 'selected' : ''; ?>>
                  <?php echo e($sup); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="field">
          <label for="Dept">Dept</label>
          <select name="Dept" id="Dept" onchange="this.form.submit()">
            <option value="">All Departments</option>
            <?php foreach ($departments as $d): ?>
              <option value="<?php echo e($d); ?>" <?php echo ($d === $Dept) ? 'selected' : ''; ?>>
                <?php echo e($d); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="actions">
          <input type="submit" name="Submit" value="Submit" class="btn btn-primary" />
          <a href="index.php" class="btn btn-ghost">Reset</a>
        </div>
      </div>
    </form>

    <div class="stats-row">
      <div class="stat">
        <div class="stat-label">Employees Shown</div>
        <div class="stat-value"><?php echo number_format($total_rows); ?></div>
      </div>
      <div class="stat">
        <div class="stat-label">Selected Dept</div>
        <div class="stat-value" style="font-size:15px;"><?php echo $Dept !== '' ? e($Dept) : 'All'; ?></div>
      </div>
      <div class="stat">
        <div class="stat-label">Supervisors</div>
        <div class="stat-value"><?php echo number_format($total_sups); ?></div>
      </div>
      <div class="stat">
        <div class="stat-label">Avg. Tenure (Years)</div>
        <div class="stat-value"><?php echo e($avg_tenure); ?></div>
      </div>
    </div>

    <div class="table-card">
      <div class="table-wrap">
        <table id="employeeTable">
          <thead>
            <tr>
              <th class="num" onclick="sortTable(0, true)">No.</th>
              <th onclick="sortTable(1, false)">Picture</th>
              <th onclick="sortTable(2, false)">E/N</th>
              <th onclick="sortTable(3, false)">Eng name</th>
              <th onclick="sortTable(4, false)">Group</th>
              <th onclick="sortTable(5, false)">Position</th>
              <th onclick="sortTable(6, false)">Supervisor</th>
              <th onclick="sortTable(7, false)">Employ</th>
              <th class="num" onclick="sortTable(8, true)">Working</th>
              <th onclick="sortTable(9, false)">Dept</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($employees) === 0): ?>
              <tr>
                <td colspan="10" class="empty">
                  No employees found matching the current Search, Sup Code, or Dept filter.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($employees as $idx => $row):
                list($aY1, $aM1, $aD1) = CalAge($row['doh']);
                $dohValid = ($aY1 !== null);
                $rowNo = $offset + $idx + 1;
                $enClean = trim((string)$row['en']);
                $picUrl = ($enClean !== '') ? ('https://th1srhrweb01.th.utacgroup.com/hrci/personpicture/' . urlencode($enClean) . '.jpg') : '';
                $workingText = $dohValid ? ($aY1 . ' yrs') : '-';
                $workingDetail = $dohValid ? ($aY1 . ' yrs ' . $aM1 . ' mos ' . $aD1 . ' days') : 'Missing or invalid hire date';
              ?>
                <tr>
                  <td class="num mono muted nowrap"><?php echo $rowNo; ?></td>
                  <td class="nowrap">
                    <button
                      type="button"
                      class="emp-pic-btn"
                      title="View employee details"
                      data-en="<?php echo e($enClean); ?>"
                      data-pic="<?php echo e($picUrl); ?>"
                      data-name="<?php echo e($row['firstname']); ?>"
                      data-thai="<?php echo e($row['thai_name']); ?>"
                      data-group="<?php echo e($row['Groups']); ?>"
                      data-position="<?php echo e($row['position']); ?>"
                      data-supervisor="<?php echo e($row['Supervisor']); ?>"
                      data-doh="<?php echo e($row['doh']); ?>"
                      data-working="<?php echo e($workingDetail); ?>"
                      data-dept="<?php echo e($row['Dept']); ?>"
                      onclick="openEmployeeModal(this)"
                    >
                      <?php if ($picUrl !== ''): ?>
                        <img
                          src="<?php echo e($picUrl); ?>"
                          alt="<?php echo e($enClean); ?>"
                          class="emp-avatar"
                          loading="lazy"
                          onerror="this.style.display='none'; if (this.nextElementSibling) this.nextElementSibling.style.display='inline-flex';"
                        />
                        <span class="emp-avatar-fallback" style="display:none;">-</span>
                      <?php else: ?>
                        <span class="emp-avatar-fallback">-</span>
                      <?php endif; ?>
                    </button>
                  </td>
                  <td class="mono nowrap" style="font-weight:600;"><?php echo e($row['en']); ?></td>
                  <td style="font-weight:500;">
                    <?php echo e($row['firstname']); ?>
                  </td>
                  <td class="nowrap"><?php echo (isset($row['Groups']) && $row['Groups'] !== '') ? e($row['Groups']) : '<span class="muted">-</span>'; ?></td>
                  <td><?php echo (isset($row['position']) && $row['position'] !== '') ? e($row['position']) : '<span class="muted">N/A</span>'; ?></td>
                  <td class="mono nowrap"><?php echo (isset($row['Supervisor']) && $row['Supervisor'] !== '') ? e($row['Supervisor']) : '<span class="muted">-</span>'; ?></td>
                  <td class="mono muted nowrap"><?php echo e($row['doh']); ?></td>
                  <td class="num mono nowrap" title="<?php echo e($workingDetail); ?>">
                    <?php echo $dohValid ? e($workingText) : '<span class="muted">-</span>'; ?>
                  </td>
                  <td class="nowrap"><?php echo (isset($row['Dept']) && $row['Dept'] !== '') ? e($row['Dept']) : '<span class="muted">-</span>'; ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="table-footer">
        <span class="mono">
          Showing <?php echo number_format($show_from); ?>-<?php echo number_format($show_to); ?> of <?php echo number_format($total_rows); ?> (Page <?php echo $page; ?> / <?php echo $total_pages; ?>)
        </span>

        <?php if ($total_pages > 1): ?>
          <div class="pagination">
            <a class="page-link <?php echo ($page <= 1) ? 'disabled' : ''; ?>" href="<?php echo e(build_page_url(1, $txten, $sup_code, $Dept)); ?>">&laquo; First</a>
            <a class="page-link <?php echo ($page <= 1) ? 'disabled' : ''; ?>" href="<?php echo e(build_page_url($page - 1, $txten, $sup_code, $Dept)); ?>">&lsaquo; Prev</a>

            <?php
              $start_p = max(1, $page - 2);
              $end_p   = min($total_pages, $page + 2);

              if ($start_p > 1) {
                  echo '<a class="page-link" href="' . e(build_page_url(1, $txten, $sup_code, $Dept)) . '">1</a>';
                  if ($start_p > 2) {
                      echo '<span class="page-ellipsis">...</span>';
                  }
              }

              for ($p = $start_p; $p <= $end_p; $p++) {
                  $cls = ($p === $page) ? 'page-link active' : 'page-link';
                  echo '<a class="' . $cls . '" href="' . e(build_page_url($p, $txten, $sup_code, $Dept)) . '">' . $p . '</a>';
              }

              if ($end_p < $total_pages) {
                  if ($end_p < $total_pages - 1) {
                      echo '<span class="page-ellipsis">...</span>';
                  }
                  echo '<a class="page-link" href="' . e(build_page_url($total_pages, $txten, $sup_code, $Dept)) . '">' . $total_pages . '</a>';
              }
            ?>

            <a class="page-link <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>" href="<?php echo e(build_page_url($page + 1, $txten, $sup_code, $Dept)); ?>">Next &rsaquo;</a>
            <a class="page-link <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>" href="<?php echo e(build_page_url($total_pages, $txten, $sup_code, $Dept)); ?>">Last &raquo;</a>

            <form method="get" action="index.php" class="page-jump">
              <?php if ($txten !== ''): ?><input type="hidden" name="txten" value="<?php echo e($txten); ?>" /><?php endif; ?>
              <?php if ($sup_code !== ''): ?><input type="hidden" name="sup_code" value="<?php echo e($sup_code); ?>" /><?php endif; ?>
              <?php if ($Dept !== ''): ?><input type="hidden" name="Dept" value="<?php echo e($Dept); ?>" /><?php endif; ?>
              <input type="hidden" name="S_Get_time" value="<?php echo strtotime(date('Y-m-d H:i:00')) + (15 * 60); ?>" />
              <input type="number" name="page" min="1" max="<?php echo $total_pages; ?>" value="<?php echo $page; ?>" aria-label="Go to page" />
              <button type="submit">Go</button>
            </form>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Employee Detail Popup Modal -->
  <div id="empModalBackdrop" class="emp-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="empModalTitle" onclick="handleBackdropClick(event)">
    <div class="emp-modal">
      <div class="emp-modal-header">
        <h2 id="empModalTitle" class="emp-modal-title">Employee Details</h2>
        <button type="button" class="emp-modal-close" aria-label="Close popup" onclick="closeEmployeeModal()">&times;</button>
      </div>
      <div class="emp-modal-body">
        <div class="emp-modal-photo-box">
          <img id="modalPhoto" src="" alt="" style="display:none;" />
          <div id="modalNoPhoto" class="emp-modal-no-photo">No Picture</div>
        </div>
        <table class="emp-detail-table" aria-label="Employee details table">
          <tbody>
            <tr>
              <th>E/N</th>
              <td id="modalEn" class="mono">-</td>
            </tr>
            <tr>
              <th>Eng Name</th>
              <td id="modalName">-</td>
            </tr>
            <tr>
              <th>Thai Name</th>
              <td id="modalThai">-</td>
            </tr>
            <tr>
              <th>Group</th>
              <td id="modalGroup">-</td>
            </tr>
            <tr>
              <th>Position</th>
              <td id="modalPosition">-</td>
            </tr>
            <tr>
              <th>Supervisor</th>
              <td id="modalSupervisor" class="mono">-</td>
            </tr>
            <tr>
              <th>Employ Date</th>
              <td id="modalDoh" class="mono">-</td>
            </tr>
            <tr>
              <th>Working</th>
              <td id="modalWorking" class="mono">-</td>
            </tr>
            <tr>
              <th>Dept</th>
              <td id="modalDept">-</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script>
    function openEmployeeModal(btn) {
      if (!btn) return;
      var backdrop = document.getElementById('empModalBackdrop');
      var img = document.getElementById('modalPhoto');
      var noPhoto = document.getElementById('modalNoPhoto');
      var picUrl = btn.getAttribute('data-pic') || '';
      var enVal = btn.getAttribute('data-en') || '-';

      document.getElementById('empModalTitle').textContent = 'Employee Details - ' + enVal;
      document.getElementById('modalEn').textContent = enVal;
      document.getElementById('modalName').textContent = btn.getAttribute('data-name') || '-';
      document.getElementById('modalThai').textContent = btn.getAttribute('data-thai') || '-';
      document.getElementById('modalGroup').textContent = btn.getAttribute('data-group') || '-';
      document.getElementById('modalPosition').textContent = btn.getAttribute('data-position') || 'N/A';
      document.getElementById('modalSupervisor').textContent = btn.getAttribute('data-supervisor') || '-';
      document.getElementById('modalDoh').textContent = btn.getAttribute('data-doh') || '-';
      document.getElementById('modalWorking').textContent = btn.getAttribute('data-working') || '-';
      document.getElementById('modalDept').textContent = btn.getAttribute('data-dept') || '-';

      if (picUrl !== '') {
        img.onload = function () {
          img.style.display = 'block';
          noPhoto.style.display = 'none';
        };
        img.onerror = function () {
          img.style.display = 'none';
          noPhoto.style.display = 'block';
        };
        img.alt = enVal;
        img.src = picUrl;
      } else {
        img.removeAttribute('src');
        img.style.display = 'none';
        noPhoto.style.display = 'block';
      }

      backdrop.className = 'emp-modal-backdrop open';
    }

    function closeEmployeeModal() {
      var backdrop = document.getElementById('empModalBackdrop');
      if (backdrop) backdrop.className = 'emp-modal-backdrop';
    }

    function handleBackdropClick(ev) {
      if (ev.target && ev.target.id === 'empModalBackdrop') {
        closeEmployeeModal();
      }
    }

    document.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape' || ev.keyCode === 27) {
        closeEmployeeModal();
      }
    });

    var sortDirections = {};
    function sortTable(colIndex, isNumeric) {
      var table = document.getElementById('employeeTable');
      var tbody = table.tBodies[0];
      var rows = Array.prototype.slice.call(tbody.rows);
      if (rows.length <= 1 && rows[0].cells.length === 1) return;

      var asc = !sortDirections[colIndex];
      sortDirections[colIndex] = asc;

      rows.sort(function (a, b) {
        var valA = (a.cells[colIndex].innerText || a.cells[colIndex].textContent || '').replace(/^\s+|\s+$/g, '');
        var valB = (b.cells[colIndex].innerText || b.cells[colIndex].textContent || '').replace(/^\s+|\s+$/g, '');
        if (isNumeric) {
          var numA = parseFloat(valA);
          var numB = parseFloat(valB);
          if (isNaN(numA)) numA = -1;
          if (isNaN(numB)) numB = -1;
          return asc ? numA - numB : numB - numA;
        }
        return asc ? valA.localeCompare(valB) : valB.localeCompare(valA);
      });

      for (var k = 0; k < rows.length; k++) {
        tbody.appendChild(rows[k]);
      }
    }

    // Searchable Supervisor Combobox (syncs with hidden #sup_code select)
    (function () {
      var comboWrap = document.getElementById('supCombo');
      var supInput  = document.getElementById('sup_search');
      var supMenu   = document.getElementById('sup_menu');
      var supSelect = document.getElementById('sup_code');
      var supClear  = document.getElementById('sup_clear');
      var form      = document.getElementById('form1');
      if (!supInput || !supMenu || !supSelect || !form) return;

      var options = [];
      for (var i = 0; i < supSelect.options.length; i++) {
        var v = supSelect.options[i].value;
        if (v !== '') options.push(v);
      }

      var activeIndex = -1;

      function updateClearButton() {
        if (!supClear) return;
        supClear.style.display = supInput.value.replace(/^\s+|\s+$/g, '') !== '' ? 'block' : 'none';
      }

      function renderMenu(filterText) {
        var q = (filterText || '').replace(/^\s+|\s+$/g, '').toLowerCase();
        var filtered = [];
        for (var i = 0; i < options.length; i++) {
          if (q === '' || options[i].toLowerCase().indexOf(q) !== -1) {
            filtered.push(options[i]);
          }
        }

        supMenu.innerHTML = '';
        activeIndex = -1;

        var allItem = document.createElement('div');
        allItem.className = 'combo-item';
        allItem.setAttribute('data-value', '');
        allItem.textContent = 'All Supervisors';
        allItem.onclick = function () { selectSupervisor('', true); };
        supMenu.appendChild(allItem);

        if (filtered.length === 0) {
          var empty = document.createElement('div');
          empty.className = 'combo-empty';
          empty.textContent = 'No matching Supervisor';
          supMenu.appendChild(empty);
          return;
        }

        for (var j = 0; j < filtered.length; j++) {
          (function (val) {
            var item = document.createElement('div');
            item.className = 'combo-item' + (val === supInput.value ? ' active' : '');
            item.setAttribute('data-value', val);
            item.textContent = val;
            item.onclick = function () { selectSupervisor(val, true); };
            supMenu.appendChild(item);
          })(filtered[j]);
        }
      }

      function selectSupervisor(val, shouldSubmit) {
        supInput.value = val;
        supSelect.value = val;
        updateClearButton();
        closeMenu();
        if (shouldSubmit) {
          if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
          } else {
            form.submit();
          }
        }
      }

      function openMenu() {
        renderMenu(supInput.value);
        supMenu.className = 'combo-menu open';
      }

      function closeMenu() {
        supMenu.className = 'combo-menu';
        activeIndex = -1;
      }

      supInput.addEventListener('focus', openMenu);
      supInput.addEventListener('input', function () {
        supSelect.value = supInput.value;
        updateClearButton();
        openMenu();
      });

      supInput.addEventListener('keydown', function (ev) {
        var items = supMenu.getElementsByClassName('combo-item');
        if (ev.key === 'ArrowDown' || ev.keyCode === 40) {
          ev.preventDefault();
          if (supMenu.className.indexOf('open') === -1) openMenu();
          if (items.length > 0) {
            activeIndex = (activeIndex + 1) % items.length;
            highlightItem(items);
          }
        } else if (ev.key === 'ArrowUp' || ev.keyCode === 38) {
          ev.preventDefault();
          if (items.length > 0) {
            activeIndex = (activeIndex - 1 + items.length) % items.length;
            highlightItem(items);
          }
        } else if (ev.key === 'Enter' || ev.keyCode === 13) {
          if (supMenu.className.indexOf('open') !== -1 && activeIndex >= 0 && items[activeIndex]) {
            ev.preventDefault();
            selectSupervisor(items[activeIndex].getAttribute('data-value') || '', true);
          } else {
            supSelect.value = supInput.value;
            closeMenu();
          }
        } else if (ev.key === 'Escape' || ev.keyCode === 27) {
          closeMenu();
        }
      });

      function highlightItem(items) {
        for (var i = 0; i < items.length; i++) {
          items[i].className = items[i].className.replace(/\s*active/g, '');
        }
        if (items[activeIndex]) {
          items[activeIndex].className += ' active';
          if (items[activeIndex].scrollIntoView) {
            items[activeIndex].scrollIntoView({ block: 'nearest' });
          }
        }
      }

      if (supClear) {
        supClear.addEventListener('click', function () {
          selectSupervisor('', true);
        });
      }

      document.addEventListener('click', function (ev) {
        if (comboWrap && !comboWrap.contains(ev.target)) {
          closeMenu();
        }
      });

      form.addEventListener('submit', function () {
        supSelect.value = supInput.value;
      });

      updateClearButton();
    })();

    // Auto Search on input with debounce (waits 450ms after typing stops)
    (function () {
      var input = document.getElementById('txten');
      var form  = document.getElementById('form1');
      if (!input || !form) return;

      var searchTimer = null;
      var lastSubmitted = input.value;
      var storageKey = 'emp_search_should_focus';

      try {
        if (window.sessionStorage && sessionStorage.getItem(storageKey) === '1') {
          sessionStorage.removeItem(storageKey);
          input.focus();
          var len = input.value.length;
          if (input.setSelectionRange) {
            input.setSelectionRange(len, len);
          }
        }
      } catch (e) {}

      function triggerAutoSearch() {
        var currentVal = input.value;
        var trimmed = currentVal.replace(/^\s+|\s+$/g, '');
        if (currentVal === lastSubmitted) return;
        if (trimmed.length === 0 || trimmed.length >= 1) {
          lastSubmitted = currentVal;
          try {
            if (window.sessionStorage) {
              sessionStorage.setItem(storageKey, '1');
            }
          } catch (e) {}
          if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
          } else {
            form.submit();
          }
        }
      }

      input.addEventListener('input', function () {
        if (searchTimer) clearTimeout(searchTimer);
        searchTimer = setTimeout(triggerAutoSearch, 450);
      });

      input.addEventListener('keydown', function (ev) {
        if (ev.keyCode === 13 || ev.key === 'Enter') {
          if (searchTimer) clearTimeout(searchTimer);
          lastSubmitted = input.value;
          try {
            if (window.sessionStorage) {
              sessionStorage.setItem(storageKey, '1');
            }
          } catch (e) {}
        }
      });
    })();
  </script>
</body>
</html>