<?php
header('Content-Type: text/html; charset=utf-8');
$default_logo_url = 'https://i.pinimg.com/1200x/aa/0f/2b/aa0f2bd873a441d87e92e4c408031307.jpg';
$logo_file_path = dirname(dirname(__FILE__)) . '/data/logo.php';
$logo_url = file_exists($logo_file_path) ? ('../api.php?action=logo&v=' . @filemtime($logo_file_path)) : $default_logo_url;
$cleaner_js_ver = @filemtime(dirname(__FILE__) . '/cleaner.js');
if (!$cleaner_js_ver) { $cleaner_js_ver = 1; }
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>UTL e-Learning · ลบประวัติการสอบใน Moodle (Attempt Cleaner)</title>
<link id="appFavicon" rel="icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>">
<link id="appShortcutIcon" rel="shortcut icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600;700&family=IBM+Plex+Sans+Thai:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
  --bg: #f3f6fb;
  --bg-glow-1: rgba(79, 70, 229, 0.08);
  --bg-glow-2: rgba(225, 29, 72, 0.07);
  --surface: #ffffff;
  --surface-2: #f8fafd;
  --surface-3: #eef2f8;
  --border: #e2e8f2;
  --border-strong: #cbd5e1;
  --text: #0f172a;
  --text-2: #334155;
  --muted: #64748b;
  --header-bg: rgba(11, 17, 32, 0.94);
  --indigo: #4f46e5;
  --indigo-hover: #4338ca;
  --indigo-soft: #eef2ff;
  --indigo-border: #c7d2fe;
  --indigo-text: #4338ca;
  --emerald: #059669;
  --emerald-soft: #ecfdf5;
  --emerald-border: #a7f3d0;
  --emerald-text: #047857;
  --rose: #e11d48;
  --rose-hover: #be123c;
  --rose-soft: #fff1f2;
  --rose-border: #fecdd3;
  --rose-text: #be123c;
  --amber: #d97706;
  --amber-soft: #fffbeb;
  --amber-border: #fde68a;
  --amber-text: #b45309;
  --shadow-card: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px -16px rgba(15, 23, 42, 0.14);
  --shadow-modal: 0 24px 60px -12px rgba(15, 23, 42, 0.35);
  --radius-lg: 16px;
  --radius-md: 11px;
  --radius-sm: 8px;
  --ease: cubic-bezier(0.16, 1, 0.3, 1);
}
html.dark {
  --bg: #070c17;
  --bg-glow-1: rgba(99, 102, 241, 0.16);
  --bg-glow-2: rgba(244, 63, 94, 0.12);
  --surface: #0f172a;
  --surface-2: #131e36;
  --surface-3: #1b2844;
  --border: #1e2d48;
  --border-strong: #2d4063;
  --text: #f1f5f9;
  --text-2: #cbd5e1;
  --muted: #94a3b8;
  --header-bg: rgba(5, 9, 18, 0.92);
  --indigo: #6366f1;
  --indigo-hover: #4f46e5;
  --indigo-soft: rgba(99, 102, 241, 0.16);
  --indigo-border: rgba(129, 140, 248, 0.36);
  --indigo-text: #a5b4fc;
  --emerald: #10b981;
  --emerald-soft: rgba(16, 185, 129, 0.14);
  --emerald-border: rgba(52, 211, 153, 0.34);
  --emerald-text: #6ee7b7;
  --rose: #f43f5e;
  --rose-hover: #e11d48;
  --rose-soft: rgba(244, 63, 94, 0.15);
  --rose-border: rgba(251, 113, 133, 0.36);
  --rose-text: #fda4af;
  --amber: #f59e0b;
  --amber-soft: rgba(245, 158, 11, 0.14);
  --amber-border: rgba(251, 191, 36, 0.34);
  --amber-text: #fcd34d;
  --shadow-card: 0 1px 2px rgba(0, 0, 0, 0.3), 0 14px 34px -20px rgba(0, 0, 0, 0.65);
  --shadow-modal: 0 28px 70px -12px rgba(0, 0, 0, 0.72);
}

* { box-sizing: border-box; }
html, body { margin: 0; padding: 0; }
body {
  font-family: "Plus Jakarta Sans", "IBM Plex Sans Thai", "Leelawadee UI", "Segoe UI", sans-serif;
  background:
    radial-gradient(900px 420px at 8% -6%, var(--bg-glow-1), transparent 62%),
    radial-gradient(760px 380px at 94% 0%, var(--bg-glow-2), transparent 60%),
    var(--bg);
  color: var(--text);
  font-size: 13px;
  line-height: 1.48;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  -webkit-font-smoothing: antialiased;
}
.mono { font-family: "IBM Plex Mono", ui-monospace, SFMono-Regular, Consolas, monospace; font-variant-numeric: tabular-nums; }
body.is-viewer .viewer-hidden { display: none !important; }

header {
  position: sticky; top: 0; z-index: 30;
  background: var(--header-bg);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  color: #f8fafc;
  padding: 10px 20px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
header::after {
  content: "";
  position: absolute; left: 0; right: 0; bottom: 0; height: 2px;
  background: linear-gradient(90deg, #e11d48 0%, #4f46e5 55%, #0ea5e9 100%);
  opacity: 0.78;
}
.header-inner {
  max-width: 1520px; margin: 0 auto;
  display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
}
.brand { display: flex; align-items: center; gap: 11px; min-width: 0; }
.brand-mark {
  width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0; overflow: hidden;
  background: linear-gradient(135deg, #e11d48 0%, #4f46e5 100%);
  border: 1px solid rgba(255, 255, 255, 0.22);
  display: grid; place-items: center; color: #fff; font-weight: 800; font-size: 15px;
  text-decoration: none;
}
.brand-mark img { width: 100%; height: 100%; object-fit: cover; display: block; background: #fff; }
.brand-title { font-weight: 700; font-size: 14.5px; letter-spacing: -0.01em; }
.brand-sub { font-size: 11.5px; color: #94a3b8; }
.header-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.hdr-btn {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 6px 12px; border-radius: var(--radius-sm);
  border: 1px solid rgba(255, 255, 255, 0.14);
  background: rgba(255, 255, 255, 0.06);
  color: #f1f5f9; font-family: inherit; font-size: 12px; font-weight: 600;
  cursor: pointer; text-decoration: none; white-space: nowrap;
  transition: background 0.16s var(--ease), border-color 0.16s var(--ease), transform 0.16s var(--ease);
}
.hdr-btn:hover { background: rgba(255, 255, 255, 0.14); border-color: rgba(255, 255, 255, 0.26); transform: translateY(-1px); }
.hdr-btn.primary { background: #4f46e5; border-color: #6366f1; color: #fff; }
.hdr-btn.primary:hover { background: #4338ca; }
.hdr-btn.auth-in { border-color: rgba(99, 102, 241, 0.55); background: rgba(79, 70, 229, 0.28); color: #e0e7ff; }
.hdr-btn.auth-out { border-color: rgba(244, 63, 94, 0.5); background: rgba(225, 29, 72, 0.22); color: #ffe4e6; }
.hdr-btn svg { width: 14px; height: 14px; flex-shrink: 0; }

main {
  max-width: 1520px; width: 100%; margin: 0 auto;
  padding: 16px 20px 32px;
  display: flex; flex-direction: column; gap: 14px;
}

.toast-bar {
  position: fixed; top: 68px; right: 20px; z-index: 80;
  max-width: min(460px, calc(100vw - 32px));
  display: flex; align-items: center; justify-content: space-between; gap: 12px;
  padding: 11px 15px; border-radius: var(--radius-md);
  background: var(--amber-soft); border: 1px solid var(--amber-border); color: var(--amber-text);
  font-size: 12.5px; font-weight: 600;
  box-shadow: 0 12px 30px -8px rgba(15, 23, 42, 0.28);
  opacity: 0; transform: translateY(-10px); pointer-events: none;
  transition: opacity 0.24s var(--ease), transform 0.24s var(--ease);
}
.toast-bar.show { opacity: 1; transform: translateY(0); pointer-events: auto; }
.toast-bar.is-ok { background: var(--emerald-soft); border-color: var(--emerald-border); color: var(--emerald-text); }
.toast-bar.is-err { background: var(--rose-soft); border-color: var(--rose-border); color: var(--rose-text); }
.toast-bar.is-info { background: var(--indigo-soft); border-color: var(--indigo-border); color: var(--indigo-text); }

.notice-bar {
  display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;
  padding: 10px 14px; border-radius: var(--radius-md);
  background: var(--amber-soft); border: 1px solid var(--amber-border); color: var(--amber-text);
  font-size: 12.5px;
}
.notice-close {
  border: none; background: transparent; color: inherit; font-size: 17px; line-height: 1;
  cursor: pointer; padding: 0 4px; opacity: 0.75; flex-shrink: 0;
}
.notice-close:hover { opacity: 1; }

.panel {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-card);
  padding: 16px 18px;
}
.panel-head {
  display: flex; align-items: center; justify-content: space-between; gap: 12px;
  flex-wrap: wrap; margin-bottom: 12px;
}
.panel-title { font-size: 14px; font-weight: 700; color: var(--text); margin: 0; display: flex; align-items: center; gap: 8px; }
.panel-sub { font-size: 12px; color: var(--muted); margin: 2px 0 0; }

.emp-strip {
  display: grid; grid-template-columns: auto 1fr auto; gap: 14px; align-items: center;
}
.emp-avatar {
  position: relative;
  width: 50px; height: 58px; border-radius: 12px; overflow: hidden;
  background: var(--indigo-soft); border: 1.5px solid var(--indigo-border);
  color: var(--indigo-text); font-weight: 800; font-size: 18px;
  display: grid; place-items: center; flex-shrink: 0;
  box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.18);
}
.emp-avatar img {
  position: absolute; inset: 0; width: 100%; height: 100%;
  object-fit: cover; object-position: top center; display: block;
}
.emp-name { font-size: 16px; font-weight: 800; color: var(--text); }
.emp-meta { display: flex; flex-wrap: wrap; gap: 8px 14px; font-size: 12px; color: var(--text-2); margin-top: 3px; }
.badge {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 3px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 700;
  border: 1px solid var(--border); background: var(--surface-2); color: var(--text-2);
}
.badge.cert { background: var(--indigo-soft); border-color: var(--indigo-border); color: var(--indigo-text); }
.badge.ok { background: var(--emerald-soft); border-color: var(--emerald-border); color: var(--emerald-text); }
.badge.fail { background: var(--rose-soft); border-color: var(--rose-border); color: var(--rose-text); }
.badge.warn { background: var(--amber-soft); border-color: var(--amber-border); color: var(--amber-text); }

.codes-row {
  display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px; padding-top: 10px;
  border-top: 1px dashed var(--border);
}
.code-chip {
  padding: 4px 10px; border-radius: 8px; border: 1px solid var(--border);
  background: var(--surface-2); color: var(--text-2); font-size: 11.5px; font-weight: 600;
  cursor: pointer; transition: all 0.14s var(--ease);
}
.code-chip:hover { border-color: var(--indigo-border); color: var(--indigo-text); background: var(--indigo-soft); }
.code-chip.active { background: var(--indigo); border-color: var(--indigo); color: #fff; }

.form-grid {
  display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px;
}
.field { display: flex; flex-direction: column; gap: 5px; }
.field label { font-size: 11.5px; font-weight: 700; color: var(--text-2); display: flex; align-items: center; justify-content: space-between; gap: 6px; }
.field input, .field select, .field textarea {
  width: 100%; padding: 8px 10px; border-radius: var(--radius-sm);
  border: 1px solid var(--border-strong); background: var(--surface-2); color: var(--text);
  font-family: inherit; font-size: 12.5px; outline: none;
  transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.field input:focus, .field select:focus, .field textarea:focus {
  border-color: var(--indigo); box-shadow: 0 0 0 3px var(--indigo-soft);
}
.field-hint { font-size: 11px; color: var(--muted); }

.btn-row { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
.btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 6px;
  padding: 8px 14px; border-radius: var(--radius-sm);
  border: 1px solid var(--border-strong); background: var(--surface-2); color: var(--text);
  font-family: inherit; font-size: 12.5px; font-weight: 700; cursor: pointer;
  text-decoration: none; white-space: nowrap;
  transition: all 0.15s var(--ease);
}
.btn:hover:not(:disabled) { border-color: var(--indigo-border); background: var(--indigo-soft); color: var(--indigo-text); transform: translateY(-1px); }
.btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
.btn.primary { background: var(--indigo); border-color: var(--indigo); color: #fff; }
.btn.primary:hover:not(:disabled) { background: var(--indigo-hover); color: #fff; }
.btn.danger { background: var(--rose); border-color: var(--rose); color: #fff; }
.btn.danger:hover:not(:disabled) { background: var(--rose-hover); color: #fff; }
.btn.success { background: var(--emerald); border-color: var(--emerald); color: #fff; }
.btn.success:hover:not(:disabled) { filter: brightness(1.06); color: #fff; }
.btn.sm { padding: 5px 10px; font-size: 11.5px; }

.helper-box {
  margin-top: 12px; padding: 12px; border-radius: var(--radius-md);
  background: var(--surface-2); border: 1px dashed var(--border-strong);
}
.helper-box summary { cursor: pointer; font-weight: 700; font-size: 12.5px; color: var(--indigo-text); }

.table-wrap { overflow-x: auto; border: 1px solid var(--border); border-radius: var(--radius-md); }
table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
thead th {
  background: var(--surface-3); color: var(--text-2); font-weight: 700; font-size: 11.5px;
  text-align: left; padding: 9px 10px; border-bottom: 1px solid var(--border); white-space: nowrap;
}
tbody td {
  padding: 9px 10px; border-bottom: 1px solid var(--border); vertical-align: middle;
}
tbody tr:last-child td { border-bottom: none; }
tbody tr:hover { background: var(--surface-2); }
tbody tr.is-selected { background: var(--rose-soft); }
.attempt-id-input {
  width: 118px; padding: 5px 8px; border-radius: 6px;
  border: 1px solid var(--border-strong); background: var(--surface); color: var(--text);
  font-family: "IBM Plex Mono", monospace; font-size: 12px;
}
.attempt-id-input:focus { border-color: var(--rose); outline: none; }
.empty-cell { text-align: center; padding: 26px 14px; color: var(--muted); }

.log-list { display: flex; flex-direction: column; gap: 6px; margin-top: 8px; }
.log-item {
  padding: 8px 11px; border-radius: var(--radius-sm);
  background: var(--surface-2); border: 1px solid var(--border);
  font-size: 12px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
}

.modal-backdrop {
  position: fixed; inset: 0; z-index: 60;
  background: rgba(2, 6, 23, 0.62); backdrop-filter: blur(4px);
  display: none; align-items: center; justify-content: center; padding: 16px;
}
.modal-backdrop.open { display: flex; }
.modal-card {
  width: min(560px, 96vw); background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--radius-lg); box-shadow: var(--shadow-modal); overflow: hidden;
}
.modal-head {
  padding: 14px 18px; border-bottom: 1px solid var(--border);
  display: flex; align-items: center; justify-content: space-between; gap: 10px;
}
.modal-head h3 { margin: 0; font-size: 15px; font-weight: 800; }
.modal-body { padding: 16px 18px; display: flex; flex-direction: column; gap: 12px; font-size: 13px; }
.modal-foot {
  padding: 12px 18px; border-top: 1px solid var(--border); background: var(--surface-2);
  display: flex; align-items: center; justify-content: flex-end; gap: 8px;
}
.summary-box {
  padding: 10px 12px; border-radius: var(--radius-sm);
  background: var(--rose-soft); border: 1px solid var(--rose-border); color: var(--rose-text);
  font-size: 12.5px;
}

@media (max-width: 760px) {
  .emp-strip { grid-template-columns: 1fr; }
}
</style>
</head>
<body class="is-viewer">
<header>
  <div class="header-inner">
    <div class="brand">
      <a class="brand-mark" id="backLogoLink" href="../exam.php" title="กลับไปหน้าตรวจสอบผลสอบ">
        <img src="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" alt="UTL" onerror="this.style.display='none';this.parentNode.textContent='U';">
      </a>
      <div>
        <div class="brand-title">UTL e-Learning · ลบประวัติการสอบ (Attempt Cleaner)</div>
        <div class="brand-sub">กรอกรหัสวิชาและ EN พนักงาน เพื่อพาไปหน้าลบข้อสอบใน Moodle อัตโนมัติ (ตรวจจับรายชื่อทุกหน้าพร้อมกัน)</div>
      </div>
    </div>
    <div id="header-actions" class="header-actions">
      <a id="backExamBtn" class="hdr-btn" href="../exam.php">← กลับไปหน้า exam.php</a>
      <a id="openMoodleLoginBtn" class="hdr-btn primary" href="http://th1srelearning/moodle/login/index.php" target="utl_moodle_window" rel="noopener">เปิด Moodle Login ↗</a>
      <button id="themeBtn" class="hdr-btn" type="button">โหมดมืด</button>
      <button id="authBtn" class="hdr-btn auth-in" type="button">เข้าสู่ระบบ CS2</button>
    </div>
  </div>
</header>

<div id="statusBanner" class="toast-bar is-info" role="status" aria-live="polite">
  <div id="statusBannerText"></div>
  <button type="button" id="statusBannerClose" class="notice-close" aria-label="ปิด">&times;</button>
</div>

<main>
  <div id="viewerNotice" class="notice-bar" style="display:none;">
    <div>
      <strong>โหมดดูอย่างเดียว:</strong> กรุณาเข้าสู่ระบบ <b>Certification System 2.0</b> (ปุ่มมุมขวาบน) ด้วยบัญชีที่มีสิทธิ์แก้ไข (User / Editor / Admin) เพื่อค้นหาข้อมูลพนักงานจากฐานข้อมูลและใช้งานเต็มรูปแบบ
    </div>
  </div>

  <div id="mixedContentNotice" class="notice-bar" style="display:none;">
    <div>
      <strong>ข้อควรระวัง Mixed Content:</strong> หน้านี้เปิดผ่าน <code>HTTPS</code> แต่ Moodle ทำงานบน <code>HTTP (http://th1srelearning/moodle)</code> แนะนำให้เปิดหน้านี้ผ่าน <code>http://utlnet/...</code> ในเครือข่ายภายใน
    </div>
  </div>

  <!-- Employee & Block Context -->
  <section class="panel" aria-label="ข้อมูลพนักงานและบล็อคที่เลือก">
    <div class="emp-strip">
      <div class="emp-avatar" id="empAvatar">
        <span id="empAvatarInitial">U</span>
        <img id="empAvatarImg" alt="รูปพนักงาน" referrerpolicy="no-referrer" style="display:none;">
      </div>
      <div>
        <div class="emp-name" id="empDisplayName">ยังไม่ได้ระบุพนักงาน</div>
        <div class="emp-meta">
          <span>EN: <b class="mono" id="empEnLabel">-</b></span>
          <span>UID: <b class="mono" id="empUidLabel">-</b></span>
          <span id="empDeptLabel" style="display:none;"></span>
        </div>
      </div>
      <div class="btn-row">
        <span id="certifyBadge" class="badge cert" style="display:none;"></span>
        <span id="roleBadge" class="badge">ดูอย่างเดียว</span>
      </div>
    </div>
    <div id="codesToolbarRow" hidden style="display:none;">
      <input type="checkbox" id="autoJumpOnChipCheck" checked>
    </div>
    <div id="codesChipRow" class="codes-row" hidden style="display:none;"></div>
  </section>

  <!-- Target Quiz & Employee Parameters (3-Field Streamlined Flow) -->
  <section class="panel" aria-label="กรอกข้อมูลเพื่อไปหน้าลบข้อสอบใน Moodle">
    <div class="panel-head">
      <div>
        <h2 class="panel-title">กรอกรหัสวิชาและรหัสพนักงาน เพื่อไปหน้าลบข้อสอบใน Moodle</h2>
        <p class="panel-sub">ใส่ <b>① รหัสวิชา</b> → <b>② รหัสพนักงาน (EN)</b> → ระบบดึง <b>③ ชื่อตัวแรก / นามสกุลตัวแรก</b> ให้อัตโนมัติ แล้วกดไปหน้าลบของวิชานั้นได้เลย (หากมีหลายหน้าระบบจะสแกนหาทุกหน้าพร้อมกันทีเดียว)</p>
      </div>
      <div class="btn-row">
        <a id="openCourseBtn" class="btn sm" href="#" target="utl_moodle_window" rel="noopener" style="display:none;">เปิดหน้าวิชา ↗</a>
        <button type="button" id="resetFieldsBtn" class="btn" title="ล้างข้อมูลช่องกรอกทั้งหมด">↺ รีเซ็ต</button>
        <a id="autoGoMoodleDeleteBtn" class="btn danger" href="http://th1srelearning/moodle/login/index.php" target="utl_moodle_window" rel="noopener">🗑️ ไปหน้าลบข้อสอบใน Moodle ↗</a>
      </div>
    </div>

    <div class="form-grid" style="grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));">
      <div class="field">
        <label for="courseCodeInput">① รหัสวิชา (Course Code)</label>
        <input type="text" id="courseCodeInput" list="courseCodeList" class="mono" placeholder="เช่น AZCL1010, AZ5S1010, HB3OS020">
        <datalist id="courseCodeList"></datalist>
        <span class="field-hint" id="courseTitleHint">เลือกหรือพิมพ์รหัสวิชาที่ต้องการเข้าไปลบข้อสอบ</span>
      </div>

      <div class="field">
        <label for="empEnInput">② รหัสพนักงาน (EN พนักงาน)</label>
        <input type="text" id="empEnInput" class="mono" placeholder="พิมพ์ EN เช่น 435866, 346230">
        <span class="field-hint" id="empLookupHint">พิมพ์ EN ระบบจะค้นหาชื่อและดึงตัวอักษรชื่อ/นามสกุลให้อัตโนมัติ</span>
      </div>

      <div class="field">
        <label for="tiFirstInput">
          <span>③ ตัวอักษรชื่อตัวแรก / นามสกุลตัวแรก</span>
          <button type="button" id="clearInitialsBtn" class="btn sm" style="padding:2px 7px;font-size:10.5px;">ทั้งหมด</button>
        </label>
        <div style="display:flex;gap:8px;align-items:center;">
          <input type="text" id="tiFirstInput" class="mono" maxlength="1" placeholder="ชื่อ" style="text-align:center;font-weight:700;text-transform:uppercase;" title="ตัวอักษรขึ้นต้นชื่อ (tifirst)">
          <span style="color:var(--muted);font-weight:700;">/</span>
          <input type="text" id="tiLastInput" class="mono" maxlength="1" placeholder="สกุล" style="text-align:center;font-weight:700;text-transform:uppercase;" title="ตัวอักษรขึ้นต้นนามสกุล (tilast)">
        </div>
        <span class="field-hint">อัปเดตอัตโนมัติตาม EN (ส่ง <code>tifirst</code> &amp; <code>tilast</code> เข้าหน้า Report ทันที)</span>
      </div>
    </div>

    <div style="margin-top:12px;padding-top:10px;border-top:1px dashed var(--border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
      <label style="display:inline-flex;align-items:center;gap:8px;font-size:12.5px;font-weight:700;color:var(--text-2);cursor:pointer;">
        <input type="checkbox" id="onlyNotFullCheck" checked style="width:15px;height:15px;accent-color:var(--rose);cursor:pointer;">
        <span>เลือกเฉพาะข้อสอบที่ได้คะแนนไม่เต็ม (ข้ามรายการที่ได้คะแนนเต็มอัตโนมัติ)</span>
      </label>
    </div>

    <details class="helper-box viewer-hidden" hidden style="display:none;">
      <summary>⚙️ ตั้งค่าขั้นสูง: กำหนด Quiz Module ID (cmid) ด้วยตนเอง</summary>
      <input type="hidden" id="quizIdInput" value="">
      <a id="openQuizReportBtn" href="http://th1srelearning/moodle/mod/quiz/report.php" style="display:none;"></a>
    </details>
  </section>
</main>

<!-- CS2 Auth Modal (Strictly Certification System 2.0 ONLY, never Moodle) -->
<div id="authModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="authModalTitle">
  <div class="modal-card">
    <div class="modal-head">
      <h3 id="authModalTitle">เข้าสู่ระบบ Certification System 2.0</h3>
      <button type="button" id="authCloseBtn" class="notice-close" aria-label="ปิด">&times;</button>
    </div>
    <form id="authForm">
      <div class="modal-body">
        <p style="margin:0;font-size:12px;color:var(--muted);">ใช้บัญชี <b>Certification System 2.0</b> สำหรับยืนยันสิทธิ์แก้ไขและบันทึก Log (ห้ามกรอกรหัสผ่าน Moodle ในหน้านี้)</p>
        <div class="field">
          <label for="authUserInput">ชื่อผู้ใช้ (Username)</label>
          <input type="text" id="authUserInput" autocomplete="username" required>
        </div>
        <div class="field">
          <label for="authPassInput">รหัสผ่าน</label>
          <input type="password" id="authPassInput" autocomplete="current-password" required>
        </div>
        <div id="authErrText" class="field-hint" style="color:var(--rose-text);display:none;"></div>
      </div>
      <div class="modal-foot">
        <button type="button" id="authCancelBtn" class="btn">ยกเลิก</button>
        <button type="submit" id="authSubmitBtn" class="btn primary">เข้าสู่ระบบ</button>
      </div>
    </form>
  </div>
</div>

<script src="cleaner.js?v=<?php echo $cleaner_js_ver; ?>"></script>
</body>
</html>
