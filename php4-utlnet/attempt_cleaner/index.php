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

.notice-bar {
  display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;
  padding: 10px 14px; border-radius: var(--radius-md);
  background: var(--amber-soft); border: 1px solid var(--amber-border); color: var(--amber-text);
  font-size: 12.5px;
}
.notice-bar.is-ok { background: var(--emerald-soft); border-color: var(--emerald-border); color: var(--emerald-text); }
.notice-bar.is-err { background: var(--rose-soft); border-color: var(--rose-border); color: var(--rose-text); }
.notice-bar.is-info { background: var(--indigo-soft); border-color: var(--indigo-border); color: var(--indigo-text); }
.notice-close {
  border: none; background: transparent; color: inherit; font-size: 17px; line-height: 1;
  cursor: pointer; padding: 0 4px; opacity: 0.75;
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
  width: 52px; height: 52px; border-radius: 14px; overflow: hidden;
  background: var(--indigo-soft); border: 1px solid var(--indigo-border);
  color: var(--indigo-text); font-weight: 800; font-size: 18px;
  display: grid; place-items: center; flex-shrink: 0;
}
.emp-avatar img { width: 100%; height: 100%; object-fit: cover; display: block; }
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
        <div class="brand-sub">ส่งคำสั่งลบผ่านแท็บ Moodle ที่ล็อกอินไว้แล้ว และบันทึก Log กลับ Certification System 2.0</div>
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

<main>
  <div id="statusBanner" class="notice-bar is-info" style="display:none;">
    <div id="statusBannerText"></div>
    <button type="button" id="statusBannerClose" class="notice-close" aria-label="ปิด">&times;</button>
  </div>

  <div id="viewerNotice" class="notice-bar" style="display:none;">
    <div>
      <strong>โหมดดูอย่างเดียว:</strong> กรุณาเข้าสู่ระบบ <b>Certification System 2.0</b> (ปุ่มมุมขวาบน) ด้วยบัญชีที่มีสิทธิ์แก้ไข (User / Editor / Admin) เพื่อเปิดใช้งานการลบข้อสอบและบันทึก Log
    </div>
  </div>

  <div id="mixedContentNotice" class="notice-bar" style="display:none;">
    <div>
      <strong>ข้อควรระวัง Mixed Content:</strong> หน้านี้เปิดผ่าน <code>HTTPS</code> แต่ Moodle ทำงานบน <code>HTTP (http://th1srelearning/moodle)</code> เบราว์เซอร์อาจแจ้งเตือนเมื่อส่งฟอร์มข้ามโปรโตคอล แนะนำให้เปิดหน้านี้ผ่าน <code>http://utlnet/...</code> ในเครือข่ายภายใน
    </div>
  </div>

  <!-- Employee & Block Context -->
  <section class="panel" aria-label="ข้อมูลพนักงานและบล็อคที่เลือก">
    <div class="emp-strip">
      <div class="emp-avatar" id="empAvatar">U</div>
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
    <div id="codesToolbarRow" style="display:none;margin-top:12px;padding-top:10px;border-top:1px dashed var(--border);align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
      <label style="display:inline-flex;align-items:center;gap:7px;font-size:12px;font-weight:700;color:var(--indigo-text);cursor:pointer;">
        <input type="checkbox" id="autoJumpOnChipCheck" checked>
        <span>⚡ คลิกชื่อวิชาด้านล่างแล้วพาไปหน้าลบใน Moodle ทันที (กรองชื่อ/สกุล + ติ๊กข้อสอบให้เลย)</span>
      </label>
      <span class="field-hint">อัปเดต UTL Moodle Extension เป็น v2.9.0 (รัน .bat แล้วกด Reload ↻)</span>
    </div>
    <div id="codesChipRow" class="codes-row" style="display:none;margin-top:8px;padding-top:0;border-top:none;"></div>
  </section>

  <!-- Target Quiz & Moodle Session Parameters (3-Step Streamlined Flow) -->
  <section class="panel" aria-label="กรอกข้อมูลเพื่อไปหน้าลบข้อสอบใน Moodle">
    <div class="panel-head">
      <div>
        <h2 class="panel-title">1. กรอกรหัสวิชาและรหัสพนักงาน เพื่อไปหน้าลบข้อสอบใน Moodle</h2>
        <p class="panel-sub">ใส่ <b>① รหัสวิชา</b> → <b>② รหัสพนักงาน (EN)</b> → ระบบดึง <b>③ ชื่อตัวแรก / นามสกุลตัวแรก</b> ให้อัตโนมัติ แล้วกดไปหน้าลบของวิชานั้นได้เลย</p>
      </div>
      <div class="btn-row">
        <a id="openCourseBtn" class="btn sm" href="#" target="utl_moodle_window" rel="noopener" style="display:none;">เปิดหน้าวิชา ↗</a>
        <a id="autoGoMoodleDeleteBtn" class="btn danger" href="http://th1srelearning/moodle/login/index.php" target="utl_moodle_window" rel="noopener">🗑️ ไปหน้าลบข้อสอบใน Moodle ↗</a>
      </div>
    </div>

    <div class="form-grid" style="grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));">
      <div class="field">
        <label for="courseCodeInput">① รหัสวิชา (Course Code)</label>
        <input type="text" id="courseCodeInput" list="courseCodeList" class="mono" placeholder="เช่น AZCL1010, HBLBS080 หรือคลิกชิปด้านบน">
        <datalist id="courseCodeList"></datalist>
        <span class="field-hint" id="courseTitleHint">เลือกหรือพิมพ์รหัสวิชาที่ต้องการเข้าไปลบข้อสอบ</span>
      </div>

      <div class="field">
        <label for="empEnInput">② รหัสพนักงาน (EN พนักงาน)</label>
        <input type="text" id="empEnInput" class="mono" placeholder="พิมพ์ EN เช่น 435866, 372642">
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

    <details class="helper-box viewer-hidden">
      <summary>⚙️ ตั้งค่าขั้นสูง: กำหนด Quiz Module ID (cmid) / Moodle sesskey / วาง HTML จาก Report</summary>
      <div class="form-grid" style="margin-top:10px;">
        <div class="field">
          <label for="quizIdInput">Quiz Module ID (cmid บน report.php?id=...)</label>
          <input type="text" id="quizIdInput" class="mono" placeholder="เช่น 77429 หรือวางลิงก์ report.php">
          <span class="field-hint">หากว่างไว้ ส่วนขยายจะดึงเลข Quiz ID จากหน้าวิชานั้นให้อัตโนมัติ</span>
        </div>
        <div class="field">
          <label for="sesskeyInput">Moodle sesskey (ใช้เฉพาะกรณีส่งฟอร์มลบจากหน้านี้โดยตรง)</label>
          <input type="text" id="sesskeyInput" class="mono" autocomplete="off" placeholder="เช่น aBcDeFgHiJ">
          <div class="btn-row" style="margin-top:4px;">
            <a id="openQuizReportBtn" class="btn primary sm" href="http://th1srelearning/moodle/mod/quiz/report.php" target="utl_moodle_window" rel="noopener">เปิด Quiz Report ด้วย Quiz ID ↗</a>
          </div>
        </div>
      </div>
      <div class="form-grid" style="margin-top:10px;">
        <div class="field">
          <label for="manualAttemptInput">เพิ่ม Attempt ID แบบกำหนดเอง (คั่นด้วยจุลภาคหรือขึ้นบรรทัดใหม่)</label>
          <textarea id="manualAttemptInput" rows="2" class="mono" placeholder="เช่น 45120, 45121"></textarea>
          <div class="btn-row" style="margin-top:4px;">
            <button type="button" id="addManualAttemptsBtn" class="btn sm">+ เพิ่มลงตาราง</button>
          </div>
        </div>
        <div class="field">
          <label for="pasteReportHtmlInput">วาง HTML จากหน้า Moodle report.php (ดึง sesskey + attemptid[] อัตโนมัติ)</label>
          <textarea id="pasteReportHtmlInput" rows="2" placeholder="คัดลอก HTML จากหน้า Moodle Report แล้ววางที่นี่"></textarea>
          <div class="btn-row" style="margin-top:4px;">
            <button type="button" id="parseReportHtmlBtn" class="btn sm">ดึงค่า sesskey &amp; Attempt IDs</button>
          </div>
        </div>
      </div>
    </details>
  </section>

  <!-- Attempt History Table -->
  <section class="panel" aria-label="ตารางประวัติการสอบที่เลือกได้">
    <div class="panel-head">
      <div>
        <h2 class="panel-title">2. รายการประวัติการสอบ <span id="tableCountBadge" class="badge">0 รายการ</span></h2>
        <p class="panel-sub">ดึงจากแคช <code>utl_cached_exams_v1</code> และรายการที่เพิ่มเอง · ติ๊กเลือกแถวและระบุเลข Moodle Attempt ID ก่อนส่งลบ</p>
      </div>
      <div class="btn-row">
        <input type="text" id="tableSearchInput" placeholder="ค้นหารหัสวิชา / ชื่อแบบทดสอบ / Attempt ID..." style="padding:6px 10px;border-radius:8px;border:1px solid var(--border-strong);background:var(--surface-2);color:var(--text);font-size:12px;min-width:220px;">
        <button type="button" id="selectAllFilteredBtn" class="btn sm viewer-hidden">เลือกทั้งหมดที่แสดง</button>
        <button type="button" id="clearSelectionBtn" class="btn sm viewer-hidden">ล้างการเลือก</button>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th style="width:36px;"><input type="checkbox" id="masterCheckbox" aria-label="เลือกทั้งหมด"></th>
            <th>รหัสวิชา / ชื่อวิชา</th>
            <th>แบบทดสอบ</th>
            <th style="width:140px;">Moodle Attempt ID</th>
            <th>วันที่สอบ</th>
            <th>คะแนน</th>
            <th>สถานะ</th>
            <th style="width:120px;">ไปหน้าลบ</th>
          </tr>
        </thead>
        <tbody id="attemptsTbody">
          <tr><td colspan="8" class="empty-cell">กำลังโหลดข้อมูลจากแคช...</td></tr>
        </tbody>
      </table>
    </div>

    <div class="panel-head" style="margin-top:14px;margin-bottom:0;">
      <div class="field" style="flex:1;min-width:240px;">
        <label for="deleteNoteInput">หมายเหตุ / เหตุผลการลบ (บันทึกลง Log ของระบบ)</label>
        <input type="text" id="deleteNoteInput" placeholder="เช่น รีเซ็ตสิทธิ์สอบใหม่ให้พนักงานตามคำขอ Supervisor">
      </div>
      <div class="btn-row viewer-hidden" style="align-self:flex-end;">
        <button type="button" id="saveLogOnlyBtn" class="btn success">📝 บันทึก Log การลบกลับระบบ</button>
        <button type="button" id="openDeleteConfirmBtn" class="btn danger">🗑️ ลบข้อสอบที่เลือกบน Moodle (<span id="selectedCountLabel">0</span>)</button>
      </div>
    </div>
  </section>

  <!-- Recent Audit Logs in Session -->
  <section class="panel" aria-label="บันทึกการลบในเซสชันนี้">
    <div class="panel-head" style="margin-bottom:6px;">
      <div>
        <h2 class="panel-title">3. ประวัติการบันทึก Log ในเซสชันนี้</h2>
        <p class="panel-sub">Log ที่บันทึกสำเร็จจะไปปรากฏในหน้า <b>Log View</b> ของ Certification System 2.0 ด้วยประเภท <code>EXAM_ATTEMPT_CLEAN</code></p>
      </div>
    </div>
    <div id="sessionLogList" class="log-list">
      <div class="field-hint">ยังไม่มีการบันทึก Log ในเซสชันนี้</div>
    </div>
  </section>
</main>

<!-- Confirm Delete Modal -->
<div id="confirmModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle">
  <div class="modal-card">
    <div class="modal-head">
      <h3 id="confirmModalTitle">⚠️ ยืนยันการส่งคำสั่งลบข้อสอบไปที่ Moodle</h3>
      <button type="button" id="confirmCloseBtn" class="notice-close" aria-label="ปิด">&times;</button>
    </div>
    <div class="modal-body">
      <div class="summary-box" id="confirmSummaryBox"></div>
      <p style="margin:0;color:var(--text-2);font-size:12.5px;">
        ระบบจะส่ง POST Form ไปที่ <code>http://th1srelearning/moodle/mod/quiz/report.php</code> ในแท็บใหม่ โดยอาศัยสิทธิ์และคุกกี้เซสชันจากแท็บ Moodle ที่คุณล็อกอินค้างไว้
      </p>
      <label style="display:flex;align-items:center;gap:8px;font-size:12.5px;cursor:pointer;">
        <input type="checkbox" id="autoSaveLogCheck" checked>
        <span>บันทึก Log การลบกลับไปที่ Certification System 2.0 (<code>api.php</code>) ทันทีหลังส่งฟอร์ม</span>
      </label>
    </div>
    <div class="modal-foot">
      <button type="button" id="confirmCancelBtn" class="btn">ยกเลิก</button>
      <button type="button" id="confirmExecuteBtn" class="btn danger">ยืนยันส่งลบไปที่ Moodle ↗</button>
    </div>
  </div>
</div>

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
