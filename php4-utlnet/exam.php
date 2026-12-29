<?php header('Content-Type: text/html; charset=utf-8'); ?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>UTL e-Learning - ระบบตรวจสอบสถานะการสอบพนักงาน</title>
<style>
:root {
  --bg: #f1f5f9;
  --surface: #ffffff;
  --surface-2: #f8fafc;
  --border: #e2e8f0;
  --text: #0f172a;
  --muted: #64748b;
  --indigo: #4f46e5;
  --indigo-hover: #4338ca;
  --indigo-soft: #eef2ff;
  --indigo-text: #4338ca;
  --emerald: #059669;
  --emerald-soft: #ecfdf5;
  --emerald-border: #a7f3d0;
  --emerald-text: #047857;
  --rose: #e11d48;
  --rose-soft: #fff1f2;
  --rose-border: #fecdd3;
  --rose-text: #be123c;
  --amber: #d97706;
  --amber-soft: #fffbeb;
  --amber-border: #fde68a;
  --amber-text: #b45309;
  --header-bg: #0f172a;
  --shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
}
html.dark {
  --bg: #0b1120;
  --surface: #111827;
  --surface-2: #0f172a;
  --border: #1e293b;
  --text: #f1f5f9;
  --muted: #94a3b8;
  --indigo: #6366f1;
  --indigo-hover: #4f46e5;
  --indigo-soft: rgba(99, 102, 241, 0.16);
  --indigo-text: #a5b4fc;
  --emerald-soft: rgba(16, 185, 129, 0.14);
  --emerald-border: rgba(16, 185, 129, 0.35);
  --emerald-text: #6ee7b7;
  --rose-soft: rgba(244, 63, 94, 0.14);
  --rose-border: rgba(244, 63, 94, 0.35);
  --rose-text: #fda4af;
  --amber-soft: rgba(245, 158, 11, 0.14);
  --amber-border: rgba(245, 158, 11, 0.35);
  --amber-text: #fcd34d;
  --header-bg: #020617;
  --shadow: 0 1px 3px rgba(0, 0, 0, 0.35);
}
* { box-sizing: border-box; }
body {
  margin: 0;
  font-family: "IBM Plex Sans Thai", "Sarabun", "Leelawadee UI", "Segoe UI", Tahoma, sans-serif;
  background: var(--bg);
  color: var(--text);
  font-size: 13px;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
.mono { font-family: "IBM Plex Mono", ui-monospace, SFMono-Regular, Consolas, monospace; font-variant-numeric: tabular-nums; }
@media (min-width: 1024px) {
  body { height: 100vh; overflow: hidden; }
}
header {
  background: var(--header-bg);
  color: #fff;
  padding: 8px 16px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
  flex-shrink: 0;
}
.header-inner {
  max-width: 1600px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  flex-wrap: wrap;
}
.brand { display: flex; align-items: center; gap: 10px; }
.brand-icon {
  width: 34px; height: 34px; border-radius: 9px;
  background: linear-gradient(135deg, #4f46e5, #6366f1);
  display: grid; place-items: center; font-weight: 700; font-size: 15px;
}
.brand-title { font-weight: 700; font-size: 14px; line-height: 1.2; }
.brand-sub { font-size: 11px; color: #94a3b8; }
.header-actions { display: flex; align-items: center; gap: 8px; }
.live-pill {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600;
  background: rgba(16,185,129,0.16); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.3);
}
.dot { width: 7px; height: 7px; border-radius: 999px; background: #10b981; animation: pulse 1.8s infinite; }
@keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:.35;} }
.pass-box {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 5px 10px; border-radius: 8px; font-size: 12px;
  background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);
}
.pass-val {
  padding: 1px 7px; border-radius: 5px; border: 1px solid rgba(255,255,255,0.2);
  background: rgba(15,23,42,0.85); color: #fff; font-weight: 700;
}
.icon-btn {
  padding: 6px 10px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.14);
  background: rgba(255,255,255,0.08); color: #fff; cursor: pointer; font-size: 12px;
}
main {
  max-width: 1600px;
  width: 100%;
  margin: 0 auto;
  padding: 12px 16px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  flex: 1;
  min-height: 0;
}
.banner {
  display: flex; align-items: center; justify-content: space-between; gap: 10px;
  padding: 8px 12px; border-radius: 10px; font-size: 12px;
  background: var(--emerald-soft); border: 1px solid var(--emerald-border); color: var(--emerald-text);
  flex-shrink: 0; flex-wrap: wrap;
}
.banner-left { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.banner-hint {
  color: var(--amber-text); background: var(--amber-soft); border: 1px solid var(--amber-border);
  padding: 2px 8px; border-radius: 6px; font-size: 11px;
}
.banner button { background: none; border: none; color: inherit; cursor: pointer; font-size: 15px; }
.top-grid {
  display: grid; gap: 10px; grid-template-columns: 1fr; flex-shrink: 0;
}
@media (min-width: 1024px) {
  .top-grid { grid-template-columns: 5fr 7fr; }
}
.card {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: 12px; padding: 12px 14px; box-shadow: var(--shadow);
}
.profile { display: flex; align-items: center; gap: 12px; height: 100%; }
.avatar {
  width: 46px; height: 46px; border-radius: 12px; flex-shrink: 0;
  background: linear-gradient(135deg, #1e293b, #4f46e5); color: #fff;
  display: grid; place-items: center; font-weight: 700; font-size: 16px; position: relative;
}
.avatar::after {
  content: ""; width: 10px; height: 10px; border-radius: 999px; background: #10b981;
  border: 2px solid var(--surface); position: absolute; right: -2px; bottom: -2px;
}
.profile-main { min-width: 0; flex: 1; }
.profile-top { display: flex; justify-content: space-between; gap: 8px; align-items: center; }
.profile-name { font-size: 15px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.profile-meta { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 4px; font-size: 12px; color: var(--muted); }
.profile-meta b { color: var(--text); font-weight: 600; }
.summary { display: flex; align-items: center; gap: 14px; height: 100%; flex-wrap: wrap; }
.donut-wrap { position: relative; width: 74px; height: 74px; flex-shrink: 0; }
.donut-center {
  position: absolute; inset: 0; display: flex; flex-direction: column;
  align-items: center; justify-content: center; line-height: 1.1;
}
.donut-pct { font-size: 15px; font-weight: 700; }
.donut-sub { font-size: 10px; color: var(--muted); }
.summary-right { flex: 1; min-width: 220px; display: flex; flex-direction: column; gap: 8px; }
.bars { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.bar-label { display: flex; justify-content: space-between; font-size: 11px; margin-bottom: 4px; font-weight: 600; }
.bar-track { height: 7px; border-radius: 999px; background: var(--bg); overflow: hidden; }
.bar-fill { height: 100%; border-radius: 999px; transition: width 0.35s ease; }
.stat-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; font-size: 12px; font-weight: 600; }
.stat-items { display: flex; gap: 12px; flex-wrap: wrap; }
.c-ok { color: var(--emerald-text); }
.c-fail { color: var(--rose-text); }
.c-wait { color: var(--amber-text); }
.c-muted { color: var(--muted); font-weight: 500; font-size: 11px; }

.table-card {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: 12px; box-shadow: var(--shadow);
  display: flex; flex-direction: column; min-height: 0; flex: 1; overflow: hidden;
}
.tabs-row {
  display: flex; align-items: center; justify-content: space-between; gap: 8px;
  padding: 8px 12px; border-bottom: 1px solid var(--border); flex-wrap: wrap; flex-shrink: 0;
}
.tabs { display: flex; gap: 6px; flex-wrap: wrap; }
.tab {
  padding: 6px 11px; border-radius: 8px; border: 1px solid var(--border);
  background: var(--surface-2); color: var(--text); font-weight: 600; font-size: 12px;
  cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
}
.tab.active {
  background: var(--indigo-soft); color: var(--indigo-text); border-color: rgba(99,102,241,0.4);
}
.badge {
  font-size: 11px; padding: 1px 6px; border-radius: 999px;
  background: var(--bg); color: var(--muted); font-weight: 600;
}
.tab.active .badge { background: var(--indigo); color: #fff; }
.toolbar {
  display: flex; align-items: center; justify-content: space-between; gap: 8px;
  padding: 8px 12px; border-bottom: 1px solid var(--border); flex-wrap: wrap; flex-shrink: 0;
}
.toolbar-group { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.search {
  padding: 6px 10px; border-radius: 8px; border: 1px solid var(--border);
  background: var(--surface-2); color: var(--text); width: 220px; font-size: 12px;
}
.btn {
  padding: 5px 10px; border-radius: 7px; border: 1px solid var(--border);
  background: var(--surface); color: var(--text); font-size: 12px; font-weight: 600;
  cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;
}
.btn:hover { background: var(--surface-2); }
.btn.active { background: #0f172a; color: #fff; border-color: #0f172a; }
html.dark .btn.active { background: #6366f1; border-color: #6366f1; }
.btn-primary { background: var(--indigo); color: #fff; border-color: var(--indigo); }
.btn-primary:hover { background: var(--indigo-hover); }
.btn-danger { background: var(--rose); color: #fff; border-color: var(--rose); }
.btn-danger:hover { opacity: 0.92; }

.table-wrap { flex: 1; min-height: 220px; overflow: auto; }
.table-wrap::-webkit-scrollbar { width: 6px; height: 6px; }
.table-wrap::-webkit-scrollbar-thumb { background: rgba(148,163,184,0.45); border-radius: 999px; }
table { width: 100%; border-collapse: collapse; min-width: 820px; }
thead th {
  position: sticky; top: 0; z-index: 2;
  background: var(--surface-2); color: var(--muted);
  font-size: 11px; font-weight: 700; text-align: left;
  padding: 9px 12px; border-bottom: 1px solid var(--border);
}
tbody td {
  padding: 8px 12px; border-bottom: 1px solid var(--border); vertical-align: middle;
}
tbody tr:hover { background: var(--surface-2); }
.group-row td {
  background: var(--surface-2); color: var(--indigo-text);
  font-size: 11px; font-weight: 700; padding: 6px 12px;
}
.course-link { color: var(--text); text-decoration: none; font-weight: 600; }
.course-link:hover { color: var(--indigo); text-decoration: underline; }
.cat-btn {
  padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; cursor: pointer;
  border: 1px solid var(--border); background: var(--surface-2); color: var(--muted);
}
.cat-btn.required { background: var(--indigo-soft); color: var(--indigo-text); border-color: rgba(99,102,241,0.3); }
.status {
  display: inline-flex; align-items: center; gap: 4px;
  padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; border: 1px solid;
}
.status.passed { background: var(--emerald-soft); color: var(--emerald-text); border-color: var(--emerald-border); }
.status.failed { background: var(--rose-soft); color: var(--rose-text); border-color: var(--rose-border); }
.status.not_taken { background: var(--amber-soft); color: var(--amber-text); border-color: var(--amber-border); }
.actions { display: flex; justify-content: flex-end; gap: 6px; }
.empty { text-align: center; padding: 36px 16px; color: var(--muted); }

.modal-bg {
  position: fixed; inset: 0; background: rgba(15,23,42,0.58);
  display: none; align-items: center; justify-content: center; padding: 16px; z-index: 50;
}
.modal-bg.open { display: flex; }
.modal {
  width: 100%; max-width: 680px; max-height: 85vh; overflow: auto;
  background: var(--surface); border: 1px solid var(--border);
  border-radius: 14px; padding: 16px; box-shadow: 0 20px 45px rgba(0,0,0,0.35);
}
.modal-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; margin-bottom: 12px; }
.modal-title { font-size: 15px; font-weight: 700; }
.attempt-item {
  border: 1px solid var(--border); border-radius: 10px; padding: 10px 12px; margin-bottom: 8px;
  display: flex; justify-content: space-between; align-items: center; gap: 10px; background: var(--surface-2);
}
.attempt-item.latest-pass { border-color: var(--emerald-border); background: var(--emerald-soft); }
.attempt-item.latest-fail { border-color: var(--rose-border); background: var(--rose-soft); }
.toast {
  position: fixed; bottom: 18px; left: 50%; transform: translateX(-50%);
  background: #0f172a; color: #fff; padding: 8px 14px; border-radius: 10px;
  font-size: 12px; font-weight: 600; box-shadow: 0 8px 24px rgba(0,0,0,0.25);
  display: none; z-index: 60;
}
.toast.show { display: block; }

.tab.cycle-6m.active {
  background: var(--emerald-soft); color: var(--emerald-text); border-color: var(--emerald-border);
}
.tab.cycle-6m.active .badge { background: var(--emerald); color: #fff; }
.tab.cycle-1y.active {
  background: rgba(124, 58, 237, 0.12); color: #6d28d9; border-color: rgba(124, 58, 237, 0.35);
}
html.dark .tab.cycle-1y.active {
  background: rgba(139, 92, 246, 0.18); color: #c4b5fd; border-color: rgba(139, 92, 246, 0.4);
}
.tab.cycle-1y.active .badge { background: #7c3aed; color: #fff; }
.tab-divider { width: 1px; height: 22px; background: var(--border); align-self: center; margin: 0 2px; }

.role-chip {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 4px 9px; border-radius: 7px; font-size: 11px; font-weight: 700;
  border: 1px solid var(--border); background: var(--surface-2); color: var(--muted); white-space: nowrap;
}
.role-chip.editor {
  background: var(--emerald-soft); color: var(--emerald-text); border-color: var(--emerald-border);
}
.btn-teal { background: var(--emerald); color: #fff; border-color: var(--emerald); }
.btn-teal:hover { opacity: 0.92; }
.btn-violet { background: #7c3aed; color: #fff; border-color: #7c3aed; }
.btn-violet:hover { opacity: 0.92; }
.btn-ghost-danger { color: var(--rose-text); border-color: var(--rose-border); background: var(--rose-soft); }
.btn-ghost-danger:hover { opacity: 0.9; }
.btn-sm { padding: 3px 8px; font-size: 11px; }
.btn:disabled { opacity: 0.55; cursor: not-allowed; }

.cycle-bar {
  display: none; align-items: center; justify-content: space-between; gap: 10px;
  padding: 9px 12px; border-bottom: 1px solid var(--border); flex-wrap: wrap; flex-shrink: 0;
}
.cycle-bar.open { display: flex; }
.cycle-bar.c-6m { background: var(--emerald-soft); border-bottom-color: var(--emerald-border); }
.cycle-bar.c-1y { background: rgba(124, 58, 237, 0.08); border-bottom-color: rgba(124, 58, 237, 0.28); }
html.dark .cycle-bar.c-1y { background: rgba(139, 92, 246, 0.14); border-bottom-color: rgba(139, 92, 246, 0.35); }
.cycle-bar-title { font-size: 13px; font-weight: 700; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.cycle-bar.c-6m .cycle-bar-title { color: var(--emerald-text); }
.cycle-bar.c-1y .cycle-bar-title { color: #6d28d9; }
html.dark .cycle-bar.c-1y .cycle-bar-title { color: #c4b5fd; }
.cycle-bar-meta { font-size: 11px; color: var(--muted); font-weight: 500; margin-top: 2px; }

.cycle-tags { display: inline-flex; gap: 4px; margin-left: 6px; vertical-align: middle; flex-wrap: wrap; }
.cycle-tag {
  font-size: 10px; font-weight: 700; padding: 1px 6px; border-radius: 5px; border: 1px solid;
}
.cycle-tag.t-6m { background: var(--emerald-soft); color: var(--emerald-text); border-color: var(--emerald-border); }
.cycle-tag.t-1y { background: rgba(124, 58, 237, 0.12); color: #6d28d9; border-color: rgba(124, 58, 237, 0.3); }
html.dark .cycle-tag.t-1y { background: rgba(139, 92, 246, 0.2); color: #c4b5fd; border-color: rgba(139, 92, 246, 0.4); }

.modal.modal-lg { max-width: 820px; }
.modal-foot {
  display: flex; align-items: center; justify-content: space-between; gap: 8px;
  margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--border); flex-wrap: wrap;
}
.picker-switch { display: flex; gap: 6px; margin-bottom: 10px; flex-wrap: wrap; }
.picker-tools { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; flex-wrap: wrap; }
.picker-tools .search { flex: 1; min-width: 180px; width: auto; }
.picker-list {
  max-height: 46vh; overflow: auto; border: 1px solid var(--border); border-radius: 10px;
  background: var(--surface-2);
}
.picker-item {
  display: flex; align-items: center; gap: 10px; padding: 9px 12px;
  border-bottom: 1px solid var(--border); cursor: pointer;
}
.picker-item:last-child { border-bottom: none; }
.picker-item:hover { background: var(--surface); }
.picker-item input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--indigo); flex-shrink: 0; cursor: pointer; }
.picker-main { min-width: 0; flex: 1; }
.picker-title { font-weight: 600; font-size: 12px; color: var(--text); }
.picker-meta { font-size: 11px; color: var(--muted); display: flex; gap: 8px; flex-wrap: wrap; margin-top: 2px; }

.form-field { margin-bottom: 12px; }
.form-label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 5px; color: var(--text); }
.form-input, .form-textarea {
  width: 100%; padding: 8px 10px; border-radius: 8px; border: 1px solid var(--border);
  background: var(--surface-2); color: var(--text); font-family: inherit; font-size: 12px;
}
.form-textarea { min-height: 70px; resize: vertical; }
.snap-summary {
  display: flex; gap: 12px; flex-wrap: wrap; padding: 9px 12px; border-radius: 9px;
  border: 1px solid var(--border); background: var(--surface-2); font-size: 12px; font-weight: 600;
}

.round-card {
  border: 1px solid var(--border); border-radius: 10px; background: var(--surface-2);
  margin-bottom: 10px; overflow: hidden;
}
.round-head {
  display: flex; align-items: flex-start; justify-content: space-between; gap: 10px;
  padding: 10px 12px; flex-wrap: wrap;
}
.round-title { font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
.round-meta { font-size: 11px; color: var(--muted); margin-top: 3px; }
.round-note { font-size: 11px; color: var(--text); margin-top: 5px; padding: 5px 8px; border-radius: 6px; background: var(--surface); border: 1px solid var(--border); }
.round-actions { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.round-body { border-top: 1px solid var(--border); background: var(--surface); padding: 8px 10px; overflow-x: auto; }
.round-mini-table { width: 100%; border-collapse: collapse; min-width: 560px; font-size: 12px; }
.round-mini-table th { position: static; background: var(--surface-2); padding: 6px 8px; font-size: 11px; }
.round-mini-table td { padding: 6px 8px; border-bottom: 1px solid var(--border); }
.round-mini-table tr:last-child td { border-bottom: none; }
</style>
</head>
<body>
<header>
  <div class="header-inner">
    <div class="brand">
      <div class="brand-icon">U</div>
      <div>
        <div class="brand-title">UTL e-Learning · ระบบตรวจสอบสถานะการสอบพนักงาน</div>
        <div class="brand-sub">ตัดสินจากผลสอบครั้งล่าสุด · เกณฑ์ผ่าน 100% เท่านั้น</div>
      </div>
    </div>
    <div class="header-actions">
      <span class="live-pill"><span class="dot"></span><span id="connLabel">พร้อมรับข้อมูล Moodle</span></span>
      <span class="pass-box" title="ล็อกเกณฑ์ผ่าน 100% เท่านั้น">เกณฑ์ผ่าน <span class="pass-val mono">100%</span></span>
      <a class="icon-btn" href="http://th1srelearning/moodle/login/index.php#utl_exam_flow=1" target="utl_moodle_window" style="text-decoration:none;" title="เปิดหน้าเข้าสู่ระบบ Moodle (ใช้แท็บเดิมซ้ำ)">ไปที่ Moodle ↗</a>
      <button id="themeBtn" class="icon-btn" type="button" title="สลับโหมดสี">โหมดมืด</button>
    </div>
  </div>
</header>

<main>
  <div id="banner" class="banner" style="display:none;">
    <div class="banner-left" id="bannerText"></div>
    <button id="bannerClose" type="button" aria-label="ปิด">&times;</button>
  </div>

  <div class="top-grid">
    <div class="card">
      <div class="profile">
        <div class="avatar" id="avatar">U</div>
        <div class="profile-main">
          <div class="profile-top">
            <div class="profile-name" id="empName">-</div>
            <span class="c-muted" id="syncTime">-</span>
          </div>
          <div class="profile-meta">
            <span>EN: <b class="mono" id="empEn">ไม่ระบุ</b></span>
            <span>UID: <b class="mono" id="empUid">-</b></span>
            <span id="empCount">รวม 0 วิชา</span>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="summary">
        <div class="donut-wrap">
          <svg width="74" height="74" viewBox="0 0 74 74" style="transform:rotate(-90deg)">
            <circle cx="37" cy="37" r="30" fill="none" stroke="var(--bg)" stroke-width="8"></circle>
            <circle id="donutArc" cx="37" cy="37" r="30" fill="none" stroke="#10b981" stroke-width="8" stroke-linecap="round" stroke-dasharray="188.5" stroke-dashoffset="188.5"></circle>
          </svg>
          <div class="donut-center">
            <div class="donut-pct mono" id="donutPct">0%</div>
            <div class="donut-sub mono" id="donutSub">0/0</div>
          </div>
        </div>
        <div class="summary-right">
          <div class="bars">
            <div>
              <div class="bar-label"><span>วิชาสอบประจำรอบ</span><span class="mono" id="reqText">0/0 (0%)</span></div>
              <div class="bar-track"><div class="bar-fill" id="reqBar" style="width:0%;background:var(--indigo);"></div></div>
            </div>
            <div>
              <div class="bar-label"><span>วิชาทั่วไป / เสริมความรู้</span><span class="mono" id="genText">0/0 (0%)</span></div>
              <div class="bar-track"><div class="bar-fill" id="genBar" style="width:0%;background:#0ea5e9;"></div></div>
            </div>
          </div>
          <div class="stat-row">
            <div class="stat-items">
              <span class="c-ok" id="cntPass">สอบผ่าน 0</span>
              <span class="c-fail" id="cntFail">ไม่ผ่าน 0</span>
              <span class="c-wait" id="cntWait">ยังไม่สอบ 0</span>
            </div>
            <span class="c-muted">ใช้ผลสอบครั้งล่าสุด · เกณฑ์ผ่าน 100%</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="table-card">
    <div class="tabs-row">
      <div class="tabs">
        <button class="tab active" data-cat="all" type="button">ทั้งหมด <span class="badge mono" id="tabAll">0</span></button>
        <button class="tab" data-cat="required" type="button">วิชาสอบประจำรอบ <span class="badge mono" id="tabReq">0</span></button>
        <button class="tab" data-cat="general" type="button">วิชาทั่วไป <span class="badge mono" id="tabGen">0</span></button>
        <span class="tab-divider" aria-hidden="true"></span>
        <button class="tab cycle-6m" data-cat="cycle_6m" type="button">สอบรอบ 6 เดือน <span class="badge mono" id="tab6m">0</span></button>
        <button class="tab cycle-1y" data-cat="cycle_1y" type="button">สอบครบปี <span class="badge mono" id="tab1y">0</span></button>
      </div>
      <div class="toolbar-group">
        <span id="roleChip" class="role-chip" title="สิทธิ์การจัดการรายวิชาสอบรอบ 6 เดือน / ครบปี">ดูอย่างเดียว</span>
        <button id="openPickerBtn" class="btn btn-primary" type="button" style="display:none;">+ จัดรายวิชา 6 ด./ครบปี</button>
        <button id="openHistoryBtn" class="btn" type="button">ประวัติรอบสอบ <span class="badge mono" id="histCount">0</span></button>
        <button id="resetCatBtn" class="btn" type="button" style="display:none;">รีเซ็ตหมวดหมู่</button>
      </div>
    </div>

    <div id="cycleBar" class="cycle-bar">
      <div>
        <div class="cycle-bar-title" id="cycleBarTitle"></div>
        <div class="cycle-bar-meta" id="cycleBarMeta"></div>
      </div>
      <div class="toolbar-group" id="cycleBarActions"></div>
    </div>

    <div class="toolbar">
      <div class="toolbar-group">
        <input id="searchInput" class="search" type="search" placeholder="ค้นหารหัสวิชา / ชื่อวิชา...">
        <button class="btn active" data-status="all" type="button" id="stAll">ทั้งหมด (0)</button>
        <button class="btn" data-status="passed" type="button" id="stPass">สอบผ่านแล้ว (0)</button>
        <button class="btn" data-status="failed" type="button" id="stFail">ไม่ผ่าน (0)</button>
        <button class="btn" data-status="not_taken" type="button" id="stWait">ยังไม่สอบ (0)</button>
      </div>
      <div class="toolbar-group">
        <button id="csvBtn" class="btn" type="button">Export CSV</button>
        <button id="jsonBtn" class="btn" type="button">คัดลอก JSON</button>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th style="width:110px;">รหัสวิชา</th>
            <th>ชื่อวิชา / แบบทดสอบ</th>
            <th style="width:120px;">หมวดหมู่</th>
            <th style="width:205px;">วันที่สอบล่าสุด</th>
            <th style="width:150px;text-align:right;">คะแนนล่าสุด</th>
            <th style="width:150px;">สถานะ</th>
            <th style="width:200px;text-align:right;">จัดการ</th>
          </tr>
        </thead>
        <tbody id="tbody"></tbody>
      </table>
    </div>
  </div>
</main>

<div id="modalBg" class="modal-bg" role="dialog" aria-modal="true">
  <div class="modal">
    <div class="modal-head">
      <div>
        <div class="modal-title" id="modalTitle">ประวัติการสอบ</div>
        <div class="c-muted" id="modalSub"></div>
      </div>
      <button id="modalClose" class="btn" type="button">ปิด</button>
    </div>
    <div id="modalBody"></div>
  </div>
</div>

<div id="pickerBg" class="modal-bg" role="dialog" aria-modal="true">
  <div class="modal modal-lg">
    <div class="modal-head">
      <div>
        <div class="modal-title">จัดรายวิชาสำหรับรอบสอบ (เลือกจากวิชาที่มีอยู่ของพนักงาน)</div>
        <div class="c-muted" id="pickerSub">สิทธิ์เฉพาะระดับ Editor</div>
      </div>
      <button id="pickerClose" class="btn" type="button">ปิด</button>
    </div>
    <div class="picker-switch">
      <button id="pickTab6m" class="btn btn-teal" type="button">สอบรอบ 6 เดือน (0)</button>
      <button id="pickTab1y" class="btn" type="button">สอบครบปี (0)</button>
    </div>
    <div class="picker-tools">
      <input id="pickerSearch" class="search" type="search" placeholder="ค้นหารหัสวิชา หรือชื่อวิชาที่มีอยู่...">
      <button id="pickerSelectAll" class="btn" type="button">เลือกทั้งหมดที่แสดง</button>
      <button id="pickerClear" class="btn" type="button">ล้างที่เลือก</button>
    </div>
    <div id="pickerList" class="picker-list"></div>
    <div class="modal-foot">
      <span class="c-muted" id="pickerCount">เลือกแล้ว 0 วิชา</span>
      <div class="toolbar-group">
        <button id="pickerCancel" class="btn" type="button">ยกเลิก</button>
        <button id="pickerSave" class="btn btn-primary" type="button">บันทึกรายวิชา</button>
      </div>
    </div>
  </div>
</div>

<div id="archiveBg" class="modal-bg" role="dialog" aria-modal="true">
  <div class="modal">
    <div class="modal-head">
      <div>
        <div class="modal-title">บันทึกชุดรายวิชาเป็นประวัติสำหรับสอบรอบถัดไป</div>
        <div class="c-muted" id="archiveSub">ระบบจะเก็บรายชื่อวิชาและคะแนน ณ วันนี้ไว้ในประวัติ</div>
      </div>
      <button id="archiveClose" class="btn" type="button">ปิด</button>
    </div>
    <div class="form-field">
      <label class="form-label" for="archiveLabel">ชื่อรอบการสอบ</label>
      <input id="archiveLabel" class="form-input" type="text" maxlength="160" placeholder="เช่น รอบ 6 เดือน ครึ่งปีหลัง 2569">
    </div>
    <div class="form-field">
      <label class="form-label" for="archiveNote">หมายเหตุ (ไม่บังคับ)</label>
      <textarea id="archiveNote" class="form-textarea" maxlength="500" placeholder="เช่น รายวิชาประจำรอบสำหรับใช้สอบซ้ำรอบถัดไป"></textarea>
    </div>
    <div id="archivePreview" class="snap-summary"></div>
    <div class="modal-foot">
      <span class="c-muted">สามารถกดดึงกลับมาใช้ในรอบถัดไปได้จากหน้าประวัติรอบสอบ</span>
      <div class="toolbar-group">
        <button id="archiveCancel" class="btn" type="button">ยกเลิก</button>
        <button id="archiveSave" class="btn btn-teal" type="button">บันทึกประวัติรอบนี้</button>
      </div>
    </div>
  </div>
</div>

<div id="roundHistBg" class="modal-bg" role="dialog" aria-modal="true">
  <div class="modal modal-lg">
    <div class="modal-head">
      <div>
        <div class="modal-title">ประวัติรอบการสอบ (6 เดือน / ครบปี)</div>
        <div class="c-muted" id="roundHistSub">ดูผลสอบย้อนหลังและดึงชุดรายวิชากลับมาใช้สอบรอบถัดไป</div>
      </div>
      <button id="roundHistClose" class="btn" type="button">ปิด</button>
    </div>
    <div class="picker-switch">
      <button class="btn active" data-hfilter="all" type="button">ทั้งหมด</button>
      <button class="btn" data-hfilter="6m" type="button">รอบ 6 เดือน</button>
      <button class="btn" data-hfilter="1y" type="button">สอบครบปี</button>
    </div>
    <div id="roundHistList"></div>
  </div>
</div>
<div id="toast" class="toast"></div>

<script>
(function () {
  'use strict';
  window.name = 'utl_exam_dashboard';

  const MOODLE_BASE = 'http://th1srelearning/moodle';
  const PASSING_SCORE = 100;
  const SERVER_GET = {};

  const K_CAT = 'utl_course_categories_v1';
  const K_THEME = 'utl_theme_v1';
  const K_TITLES = 'utl_course_titles_v1';
  const K_URLS = 'utl_course_urls_v1';
  const K_EXAMS = 'utl_cached_exams_v1';
  const K_PROFILES = 'utl_cached_profiles_v1';

  const CATALOG = {
    AZ8W1010: { t: '8 Waste (ความสูญเปล่า 8 ประการ)', c: 'required', id: '8413' },
    AZCL1010: { t: 'War On Chlorine (WOC)', c: 'required', id: '8408' },
    AZSR1010: { t: 'Knowledge of Suggestions & Recognitions', c: 'general', id: '7476' },
    AZCC1010: { t: 'UTAC Code of Conduct จรรยาบรรณธุรกิจของบริษัทยูแทค', c: 'required', id: '5160' },
    AZSO1010: { t: 'ความรู้เกี่ยวกับ ISO45001&ISO14001&RoHS', c: 'required', id: '5293' },
    AZED1010: { t: 'ESD AWARENESS AND PREVENTION (LEVEL 2)', c: 'required', id: '5292' },
    AZCR1010: { t: 'Basic Knowledge of Clean room', c: 'required', id: '3933' },
    AZAU1010: { t: 'Automotive Requirement & Product safety & Functional Safety', c: 'required', id: '3932' },
    AZ5S1010: { t: '5S Standard', c: 'required', id: '8286' },
    HBPCS030: { t: 'แบบทดสอบ MS : MODEL UTC-2000_STRIP-TRANSFER', c: 'required', id: '5242' },
    HBPCM030: { t: 'แบบทดสอบเชิงปฏิบัติในการเดินเครื่องจักร/การบำรุงรักษาเครื่องจักร : MODEL UTC-2000_STRIP-TRANSFER', c: 'required', id: '5243' },
    HBLBS030: { t: 'แบบทดสอบ MS : MODEL ESEC WB3100/PLUS/OPTIMA', c: 'required', id: '2009' },
    HBLBS070: { t: 'แบบทดสอบ MS : MODEL KNS ICONN/ ICONN PLUS', c: 'required', id: '3925' },
    HBLBS040: { t: 'แบบทดสอบ MS : MODEL SHINKAWA UTC-3000', c: 'required', id: '7819' },
    HBLBS060: { t: 'แบบทดสอบ MS : MODEL SHINKAWA UTC-5000NEO CU', c: 'required', id: '2012' },
    HBLBS080: { t: 'แบบทดสอบ MS : MODEL ASM AERO IHAWK', c: 'required', id: '5033' },
    HBLBM030: { t: 'แบบทดสอบเชิงปฏิบัติในการเดินเครื่องจักร/การบำรุงรักษาเครื่องจักร : MODEL ESEC WB3100/PLUS/OPTIMA', c: 'required', id: '2017' },
    HBLBM070: { t: 'แบบทดสอบเชิงปฏิบัติในการเดินเครื่องจักร/การบำรุงรักษาเครื่องจักร : MODEL KNS ICONN/ ICONN PLUS', c: 'required', id: '3926' },
    HBLBM040: { t: 'แบบทดสอบเชิงปฏิบัติในการเดินเครื่องจักร/การบำรุงรักษาเครื่องจักร : MODEL SHINKAWA UTC-3000', c: 'required', id: '2018' },
    HBLBM060: { t: 'แบบทดสอบเชิงปฏิบัติในการเดินเครื่องจักร/การบำรุงรักษาเครื่องจักร : MODEL SHINKAWA UTC-5000NEO CU', c: 'required', id: '2021' },
    HBLBM080: { t: 'แบบทดสอบเชิงปฏิบัติในการเดินเครื่องจักร/การบำรุงรักษาเครื่องจักร : MODEL ASM AERO IHAWK', c: 'required', id: '5034' },
    OPLT0001: { t: 'OPL OVER VIEW', c: 'general', id: '5993' },
    LAPCT040: { t: 'แบบทดสอบ AS : UTC-2000_STRIP-TRANSFER', c: 'required', id: '5240' },
    LAPDT030: { t: 'แบบทดสอบ AS LEAD BOND CU/PD WIRE', c: 'required', id: '3943' },
    LALBT010: { t: 'แบบทดสอบ AS:LEAD BOND', c: 'required', id: '1616' },
    LALBQ010: { t: 'แบบทดสอบ QS : LEAD BOND', c: 'required', id: '1633' },
    LALBP010: { t: 'แบบทดสอบระบุของเสีย Defect Identification Test : LEAD BOND', c: 'required', id: '1639' },
    LALBG010: { t: 'แบบทดสอบ Inspection Capability Study (ICS) : LEAD BOND', c: 'required', id: '4500' },
    LALBW010: { t: 'Work Instruction/General Work Instruction Assessment : LEAD BOND', c: 'required', id: '3929' },
    LZST1010: { t: 'SPECIAL REQUIREMENT FOR STM CUSTOMER_Refer SR-STM-001', c: 'required', id: '5346' },
    LZON1010: { t: 'ความรู้เรื่อง SPECIAL REQUIREMENT FOR ONS CUSTOMER_Refer: SR-ONS-001', c: 'required', id: '5305' },
    LZMC1010: { t: 'ความรู้เรื่อง SPECIAL REQUIREMENT FOR MCUBE CUSTOMER_Refer: SR-MCU-001', c: 'required', id: '4796' },
    LZCU1010: { t: 'ความรู้เรื่อง SPECIAL REQUIREMENT FOR CU-CLIP PACKAGE_Refer: QS-CA-001', c: 'required', id: '4997' },
    LZPA1010: { t: 'ความรู้เรื่อง SPECIAL REQUIREMENT FOR PA3 CUSTOMER_Refer: SR-PA3-001', c: 'required', id: '5089' },
    LZLA1010: { t: 'มาตราการทางวินัยสำหรับพื้นที่การผลิต และงานที่เกี่ยวข้องกับผลผลิต_Refer POLICY 40.15B', c: 'required', id: '8134' },
    LZBG1010: { t: 'ความรู้เรื่อง BGA FM SPECIAL CONTROL_Refer: SP-MANU-021', c: 'required', id: '8171' },
    LZOL1010: { t: 'OPEN ON-LINE SPEC', c: 'required', id: '1415' },
    LZQMT010: { t: 'Do Stop Call Wait กฎ 4 ข้อต่อสู้ของเสีย', c: 'required', id: '5473' },
    LZAU2010: { t: 'Customer Special Requirements CSRs ข้อกำหนดพิเศษของลูกค้าเรื่องผลิตภัณฑ์สำหรับยานยนต์', c: 'required', id: '32' },
    LUSY0001: { t: 'UTL BWIP System (Business Strategic Manufacturing Work In Process)', c: 'general', id: '8873' },
    'COURSE-1737': { t: 'แบบทดสอบ Re-Certify', c: 'required', id: '1737' }
  };

  const TH_MONTHS = { 'ม.ค.':0,'มกราคม':0,'ก.พ.':1,'กุมภาพันธ์':1,'มี.ค.':2,'มีนาคม':2,'เม.ย.':3,'เมษายน':3,'พ.ค.':4,'พฤษภาคม':4,'มิ.ย.':5,'มิถุนายน':5,'ก.ค.':6,'กรกฎาคม':6,'ส.ค.':7,'สิงหาคม':7,'ก.ย.':8,'กันยายน':8,'ต.ค.':9,'ตุลาคม':9,'พ.ย.':10,'พฤศจิกายน':10,'ธ.ค.':11,'ธันวาคม':11 };
  const EN_MONTHS = { jan:0,january:0,feb:1,february:1,mar:2,march:2,apr:3,april:3,may:4,jun:5,june:5,jul:6,july:6,aug:7,august:7,sep:8,sept:8,september:8,oct:9,october:9,nov:10,november:10,dec:11,december:11 };

  const loadJson = (k, fb) => { try { const v = JSON.parse(localStorage.getItem(k) || ''); return v && typeof v === 'object' ? v : fb; } catch { return fb; } };
  const saveJson = (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch {} };
  const esc = (s) => String(s == null ? '' : s).replace(/[&<>"']/g, (c) => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[c]));
  const normCode = (c) => String(c || '').trim().toUpperCase();
  const fmtPct = (v) => v == null || !isFinite(v) ? '-' : (Number.isInteger(v) ? v + '%' : v.toFixed(1) + '%');
  const fmtTime = (iso) => {
    try { return new Intl.DateTimeFormat('th-TH', { day:'numeric', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit' }).format(new Date(iso)); }
    catch { return '-'; }
  };
  const looksLikeCourse = (s) => {
    const t = String(s || '').trim();
    return !t || /^\([A-Z0-9_-]{3,}\)\s*/i.test(t) || /^(รายวิชา|แบบทดสอบ|course[-_\s]?\d+)/i.test(t);
  };
  const stripCodePrefix = (title, code) => {
    const clean = String(title || '').replace(/\s+/g, ' ').trim();
    if (!clean) return '';
    const escC = code.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    return clean.replace(new RegExp('^\\(\\s*' + escC + '\\s*\\)\\s*', 'i'), '').replace(/^\([^)]+\)\s*/, '').trim() || clean;
  };
  const toCourseUrl = (raw) => {
    const s = String(raw || '').trim();
    if (!s) return '';
    if (/^\d+$/.test(s)) return MOODLE_BASE + '/course/view.php?id=' + s;
    if (/^https?:\/\//i.test(s)) return s;
    if (s.startsWith('/')) { try { return new URL(s, MOODLE_BASE).toString(); } catch { return ''; } }
    return '';
  };

  function parseGrade(raw) {
    if (raw == null) return null;
    const s = String(raw).replace(/,/g, '').replace(/[.\s]+$/, '').trim();
    if (!s || s === '-') return null;
    let m = s.match(/(-?\d+(?:\.\d+)?)\s*(?:\/|out\s+of|จาก(?:คะแนนเต็ม)?|เต็ม)\s*(\d+(?:\.\d+)?)/i);
    if (m) {
      const n = parseFloat(m[1]), d = parseFloat(m[2]);
      return isFinite(n) && isFinite(d) && d > 0 ? Math.round(Math.max(0, Math.min(100, (n / d) * 100)) * 100) / 100 : null;
    }
    m = s.match(/(-?\d+(?:\.\d+)?)\s*%/);
    if (m) {
      const p = parseFloat(m[1]);
      return isFinite(p) ? Math.round(Math.max(0, Math.min(100, p)) * 100) / 100 : null;
    }
    m = s.match(/^(-?\d+(?:\.\d+)?)$/);
    if (m) {
      const v = parseFloat(m[1]);
      return isFinite(v) && v >= 0 && v <= 100 ? Math.round(v * 100) / 100 : null;
    }
    return null;
  }

  function parseDateTs(str) {
    if (!str) return 0;
    const s = String(str).trim();
    const direct = Date.parse(s);
    if (!isNaN(direct)) {
      const d = new Date(direct);
      if (d.getFullYear() >= 2500) d.setFullYear(d.getFullYear() - 543);
      return d.getTime();
    }
    const tm = s.match(/(\d{1,2}):(\d{2})\s*(am|pm)?/i);
    let h = tm ? parseInt(tm[1], 10) : 0;
    const min = tm ? parseInt(tm[2], 10) : 0;
    const ap = tm && tm[3] ? tm[3].toLowerCase() : '';
    if (ap === 'pm' && h < 12) h += 12;
    if (ap === 'am' && h === 12) h = 0;
    for (const [label, idx] of Object.entries(TH_MONTHS)) {
      if (s.includes(label)) {
        const m = s.match(new RegExp('(\\d{1,2})\\s*' + label.replace('.', '\\.') + '\\s*(\\d{4})'));
        if (m) {
          let y = parseInt(m[2], 10); if (y >= 2500) y -= 543;
          return new Date(y, idx, parseInt(m[1], 10), h, min).getTime();
        }
      }
    }
    const low = s.toLowerCase();
    for (const [label, idx] of Object.entries(EN_MONTHS)) {
      const m = low.match(new RegExp('(\\d{1,2})\\s+' + label + '[a-z]*\\s+(\\d{4})'));
      if (m) {
        let y = parseInt(m[2], 10); if (y >= 2500) y -= 543;
        return new Date(y, idx, parseInt(m[1], 10), h, min).getTime();
      }
    }
    return 0;
  }

  function parseParams() {
    const p = new URLSearchParams();
    Object.entries(SERVER_GET || {}).forEach(([k, v]) => p.set(k, v));
    const apply = (chunk) => {
      const c = String(chunk || '').replace(/^[?#]/, '');
      if (!c) return;
      new URLSearchParams(c).forEach((v, k) => p.set(k, v));
    };
    apply(location.search);
    apply(location.hash);

    const hasAny = p.has('en') || p.has('user') || p.has('uid') || p.has('codes') || p.has('exams') || p.has('courses');
    if (!hasAny) return null;

    const titles = {}, urls = {};
    const codes = [];
    const pushCode = (c) => { const nc = normCode(c); if (nc && !codes.includes(nc)) codes.push(nc); };

    (p.get('codes') || '').split(',').forEach(pushCode);

    const tryJson = (raw) => { try { return JSON.parse(raw); } catch { return null; } };
    const tObj = tryJson(p.get('titles') || '');
    if (tObj && typeof tObj === 'object' && !Array.isArray(tObj)) {
      Object.entries(tObj).forEach(([k, v]) => { const c = normCode(k); if (c && v) titles[c] = stripCodePrefix(v, c); });
    }
    const uObj = tryJson(p.get('urls') || '');
    if (uObj && typeof uObj === 'object' && !Array.isArray(uObj)) {
      Object.entries(uObj).forEach(([k, v]) => { const c = normCode(k); const u = toCourseUrl(v); if (c && u) urls[c] = u; });
    }
    const cArr = tryJson(p.get('courses') || '');
    if (Array.isArray(cArr)) {
      cArr.forEach((it) => {
        if (Array.isArray(it)) {
          const c = normCode(it[0]); if (!c) return; pushCode(c);
          if (it[1]) titles[c] = stripCodePrefix(it[1], c);
          const u = toCourseUrl(it[2]); if (u) urls[c] = u;
        } else if (it && typeof it === 'object') {
          const c = normCode(it.code || it.c); if (!c) return; pushCode(c);
          if (it.title || it.t) titles[c] = stripCodePrefix(it.title || it.t, c);
          const u = toCourseUrl(it.url || it.u || it.id); if (u) urls[c] = u;
        }
      });
    }

    let exams = [];
    const eArr = tryJson(p.get('exams') || '');
    if (Array.isArray(eArr)) {
      exams = eArr.filter((x) => x && typeof x === 'object' && x.code).map((x) => {
        const c = normCode(x.code); pushCode(c);
        return { code: c, quiz: String(x.quiz || ''), date: String(x.date || ''), year: String(x.year || ''), grade: String(x.grade == null ? '' : x.grade) };
      });
    }

    return {
      en: (p.get('en') || '').trim().toUpperCase() || 'ไม่ระบุ',
      user: (p.get('user') || '').trim() || 'พนักงาน UTL',
      uid: (p.get('uid') || '').trim() || '-',
      codes, titles, urls, exams,
      syncedAt: new Date().toISOString(),
      source: 'moodle_url'
    };
  }

  function hydrate(incoming) {
    if (!incoming) return null;
    const realUid = incoming.uid && incoming.uid !== '-';
    const uidKey = realUid ? incoming.uid : incoming.user;
    const examsCache = loadJson(K_EXAMS, {});
    const mergedMap = new Map();
    const keyOf = (ex) => `${normCode(ex.code)}|${(ex.quiz || '').trim()}|${(ex.date || '').trim()}|${(ex.grade || '').trim()}`;
    (examsCache[uidKey] || []).forEach((x) => mergedMap.set(keyOf(x), x));
    incoming.exams.forEach((x) => mergedMap.set(keyOf(x), x));
    const mergedExamsRaw = Array.from(mergedMap.values());
    // ลบรายการเก่าที่วันที่ว่างหากมีรายการที่มีวันที่จริงแล้วสำหรับรหัสวิชาและคะแนนเดียวกัน
    const datedCodeGrade = new Set(
      mergedExamsRaw
        .filter((x) => String(x.date || '').trim() !== '')
        .map((x) => `${normCode(x.code)}|${String(x.grade || '').trim()}`)
    );
    const mergedExams = mergedExamsRaw.filter((x) => {
      if (String(x.date || '').trim() !== '') return true;
      return !datedCodeGrade.has(`${normCode(x.code)}|${String(x.grade || '').trim()}`);
    });
    if (mergedExams.length) { examsCache[uidKey] = mergedExams; saveJson(K_EXAMS, examsCache); }

    let mergedCodes = incoming.codes.slice();
    let user = incoming.user;
    let en = incoming.en;
    if (realUid) {
      const profCache = loadJson(K_PROFILES, {});
      const prev = profCache[incoming.uid] || { codes: [] };
      const set = new Set([...(prev.codes || []), ...incoming.codes].map(normCode).filter(Boolean));
      mergedCodes = Array.from(set);
      if (looksLikeCourse(user) && prev.user && !looksLikeCourse(prev.user)) user = prev.user;
      const hasEn = en && en !== 'ไม่ระบุ' && en !== '-';
      if (!hasEn && prev.en && prev.en !== 'ไม่ระบุ' && prev.en !== '-') en = prev.en;
      profCache[incoming.uid] = {
        codes: mergedCodes,
        user: !looksLikeCourse(user) ? user : prev.user,
        en: hasEn ? en : prev.en
      };
      saveJson(K_PROFILES, profCache);
    }

    const titles = { ...loadJson(K_TITLES, {}), ...incoming.titles };
    const urls = { ...loadJson(K_URLS, {}), ...incoming.urls };
    saveJson(K_TITLES, titles);
    saveJson(K_URLS, urls);

    return { ...incoming, user, en, codes: mergedCodes, exams: mergedExams, titles, urls };
  }

  const K_AUTH = 'cs2_auth_token';
  const emptyPlan = () => ({ en: '', uid: '', user: '', active: { '6m': [], '1y': [] }, history: [], updatedBy: '', updatedAt: 0 });
  let apiMode = location.port === '3000' ? 'node' : 'php';

  function getAuthToken() {
    try { return localStorage.getItem(K_AUTH) || sessionStorage.getItem(K_AUTH) || ''; } catch { return ''; }
  }
  function apiUrlFor(name, query) {
    if (apiMode === 'node') {
      const map = {
        me: '/api/auth/me',
        exam_plans_get: '/api/exam-plans' + (query ? '?' + query : ''),
        exam_plan_save: '/api/exam-plans/save',
        exam_plan_archive_round: '/api/exam-plans/archive',
        exam_plan_history_delete: '/api/exam-plans/history/delete'
      };
      return map[name] || '/api/' + name;
    }
    return 'api.php?action=' + encodeURIComponent(name) + (query ? '&' + query : '');
  }
  async function apiCall(name, opts) {
    opts = opts || {};
    const token = getAuthToken();
    const headers = Object.assign({}, opts.body ? { 'Content-Type': 'application/json' } : {});
    if (token) {
      headers['Authorization'] = 'Bearer ' + token;
      headers['X-Auth-Token'] = token;
    }
    const fetchOpts = { method: opts.method || 'GET', headers };
    if (opts.body) fetchOpts.body = JSON.stringify(opts.body);
    let res = await fetch(apiUrlFor(name, opts.query), fetchOpts);
    const ct = (res.headers.get('content-type') || '').toLowerCase();
    if (apiMode === 'php' && (res.status === 404 || ct.indexOf('application/json') === -1)) {
      apiMode = 'node';
      res = await fetch(apiUrlFor(name, opts.query), fetchOpts);
    }
    let data = null;
    try { data = await res.json(); } catch { data = null; }
    if (!res.ok) {
      const err = new Error((data && data.error) ? data.error : ('HTTP ' + res.status));
      err.status = res.status;
      throw err;
    }
    return data;
  }

  let state = {
    payload: hydrate(parseParams()) || { en:'ไม่ระบุ', user:'ยังไม่มีข้อมูลจาก Moodle', uid:'-', codes:[], titles:{}, urls:{}, exams:[], syncedAt:new Date().toISOString(), source:'empty' },
    dark: localStorage.getItem(K_THEME) === 'dark',
    cats: loadJson(K_CAT, {}),
    catFilter: 'all',
    statusFilter: 'all',
    search: '',
    bannerOpen: true,
    rows: [],
    currentUser: null,
    isEditor: false,
    plan: emptyPlan(),
    planLoading: false,
    planKeyLoaded: '',
    pickerCycle: '6m',
    pickerSelected: new Set(),
    pickerSearch: '',
    archiveCycle: '6m',
    histFilter: 'all',
    expandedHist: new Set(),
    confirmDeleteId: ''
  };

  function defaultCat(code) {
    if (CATALOG[code]) return CATALOG[code].c;
    if (/^(SEC|PDPA|NET|OPS|SAFE|BCP|COMP|ISO|CLOUD|AZ[A-Z0-9]{2}|HB|LA|LZ)/i.test(code)) return 'required';
    return 'general';
  }

  function buildRows() {
    const { payload, cats } = state;
    const byCode = {};
    payload.exams.forEach((ex, idx) => {
      const c = normCode(ex.code);
      if (!byCode[c]) byCode[c] = [];
      byCode[c].push({ ...ex, idx, percent: parseGrade(ex.grade), ts: parseDateTs(ex.date), isLatest: false });
    });

    const plan6 = (state.plan && state.plan.active && Array.isArray(state.plan.active['6m'])) ? state.plan.active['6m'] : [];
    const plan1 = (state.plan && state.plan.active && Array.isArray(state.plan.active['1y'])) ? state.plan.active['1y'] : [];
    const planMetaByCode = {};
    plan6.concat(plan1).forEach((it) => {
      const c = normCode(it && it.code);
      if (c && !planMetaByCode[c]) planMetaByCode[c] = it;
    });
    const codes = Array.from(new Set([...payload.codes, ...Object.keys(byCode), ...Object.keys(planMetaByCode)]));
    return codes.map((code) => {
      const meta = CATALOG[code];
      const savedMeta = planMetaByCode[code] || null;
      const attempts = (byCode[code] || []).sort((a, b) => {
        if (a.ts && !b.ts) return -1;
        if (!a.ts && b.ts) return 1;
        if (a.ts && b.ts && a.ts !== b.ts) return b.ts - a.ts;
        return b.idx - a.idx;
      });
      const latest = attempts[0] || null;
      if (latest) latest.isLatest = true;

      // ตัดสินจากผลสอบครั้งล่าสุดเท่านั้น และเกณฑ์ผ่าน 100% เท่านั้น
      const scorePercent = latest ? latest.percent : null;
      const status = attempts.length === 0
        ? 'not_taken'
        : (scorePercent != null && scorePercent >= PASSING_SCORE ? 'passed' : 'failed');

      const category = (cats[code] === 'required' || cats[code] === 'general') ? cats[code] : defaultCat(code);
      const title = payload.titles[code] || (meta && meta.t) || (savedMeta && savedMeta.title) || (latest && latest.quiz ? stripCodePrefix(latest.quiz, code) : '') || ('รายวิชา ' + code);
      const courseUrl = payload.urls[code] || (savedMeta && savedMeta.url) || (meta && meta.id ? MOODLE_BASE + '/course/view.php?id=' + meta.id : '') || (MOODLE_BASE + '/course/search.php?search=' + encodeURIComponent(code));
      return {
        code, title, category, status,
        scorePercent,
        scoreRaw: latest ? latest.grade : '-',
        displayDate: latest && String(latest.date || '').trim() ? latest.date : '-',
        attempts, courseUrl
      };
    }).sort((a, b) => (a.category === b.category ? a.code.localeCompare(b.code) : (a.category === 'required' ? -1 : 1)));
  }

  let toastTimer = null;
  function showToast(msg) {
    const el = document.getElementById('toast');
    el.textContent = msg;
    el.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.classList.remove('show'), 2400);
  }

  function render() {
    document.documentElement.classList.toggle('dark', state.dark);
    document.getElementById('themeBtn').textContent = state.dark ? 'โหมดสว่าง' : 'โหมดมืด';

    const rows = buildRows();
    state.rows = rows;

    const total = rows.length;
    const reqRows = rows.filter((r) => r.category === 'required');
    const genRows = rows.filter((r) => r.category === 'general');
    const passCnt = rows.filter((r) => r.status === 'passed').length;
    const failCnt = rows.filter((r) => r.status === 'failed').length;
    const waitCnt = rows.filter((r) => r.status === 'not_taken').length;
    const reqPass = reqRows.filter((r) => r.status === 'passed').length;
    const genPass = genRows.filter((r) => r.status === 'passed').length;
    const pct = total ? Math.round((passCnt / total) * 100) : 0;
    const reqPct = reqRows.length ? Math.round((reqPass / reqRows.length) * 100) : 0;
    const genPct = genRows.length ? Math.round((genPass / genRows.length) * 100) : 0;

    const p = state.payload;
    const initials = (p.user || 'U').replace(/[^\p{L}\p{N}\s]/gu, '').trim().split(/\s+/).map((w) => w[0]).join('').slice(0, 2).toUpperCase() || 'U';
    document.getElementById('avatar').textContent = initials;
    document.getElementById('empName').textContent = p.user;
    document.getElementById('empEn').textContent = p.en;
    document.getElementById('empUid').textContent = p.uid;
    document.getElementById('empCount').textContent = 'รวม ' + total + ' วิชา (ประจำรอบ ' + reqRows.length + ' · ทั่วไป ' + genRows.length + ')';
    document.getElementById('syncTime').textContent = fmtTime(p.syncedAt);
    document.getElementById('connLabel').textContent = p.source === 'moodle_url' ? 'เชื่อมต่อ Moodle แล้ว' : 'รอข้อมูลจาก Moodle';

    const banner = document.getElementById('banner');
    if (state.bannerOpen && p.source === 'moodle_url') {
      banner.style.display = 'flex';
      const hint = p.exams.length === 0 ? '<span class="banner-hint">ยังไม่พบผลสอบ — กดปุ่มเช็คผลสอบใน Moodle เพื่ออัปเดตคะแนน</span>' : '';
      document.getElementById('bannerText').innerHTML =
        '<strong>เชื่อมต่อข้อมูลจาก Moodle สำเร็จ!</strong> | UID: <span class="mono">' + esc(p.uid) +
        '</span> · EN: <span class="mono">' + esc(p.en) + '</span> · พบ <b>' + total +
        '</b> วิชา · ผ่าน ' + passCnt + ' · ไม่ผ่าน ' + failCnt + ' · ยังไม่สอบ ' + waitCnt + ' ' + hint;
    } else {
      banner.style.display = 'none';
    }

    const circ = 2 * Math.PI * 30;
    const arc = document.getElementById('donutArc');
    arc.style.strokeDasharray = String(circ);
    arc.style.strokeDashoffset = String(circ - (pct / 100) * circ);
    arc.setAttribute('stroke', failCnt > 0 && passCnt === 0 ? '#f43f5e' : '#10b981');
    document.getElementById('donutPct').textContent = pct + '%';
    document.getElementById('donutSub').textContent = passCnt + '/' + total;
    document.getElementById('reqText').textContent = reqPass + '/' + reqRows.length + ' (' + reqPct + '%)';
    document.getElementById('genText').textContent = genPass + '/' + genRows.length + ' (' + genPct + '%)';
    document.getElementById('reqBar').style.width = reqPct + '%';
    document.getElementById('genBar').style.width = genPct + '%';
    document.getElementById('cntPass').textContent = 'สอบผ่าน ' + passCnt;
    document.getElementById('cntFail').textContent = 'ไม่ผ่าน ' + failCnt;
    document.getElementById('cntWait').textContent = 'ยังไม่สอบ ' + waitCnt;

    const plan6 = (state.plan && state.plan.active && Array.isArray(state.plan.active['6m'])) ? state.plan.active['6m'] : [];
    const plan1 = (state.plan && state.plan.active && Array.isArray(state.plan.active['1y'])) ? state.plan.active['1y'] : [];
    const set6 = new Set(plan6.map((x) => normCode(x && x.code)).filter(Boolean));
    const set1 = new Set(plan1.map((x) => normCode(x && x.code)).filter(Boolean));
    const histList = (state.plan && Array.isArray(state.plan.history)) ? state.plan.history : [];

    document.getElementById('tabAll').textContent = total;
    document.getElementById('tabReq').textContent = reqRows.length;
    document.getElementById('tabGen').textContent = genRows.length;
    document.getElementById('tab6m').textContent = set6.size;
    document.getElementById('tab1y').textContent = set1.size;
    document.getElementById('histCount').textContent = histList.length;
    document.querySelectorAll('.tab').forEach((b) => b.classList.toggle('active', b.dataset.cat === state.catFilter));
    document.getElementById('resetCatBtn').style.display = Object.keys(state.cats).length ? '' : 'none';

    const roleChip = document.getElementById('roleChip');
    if (state.isEditor && state.currentUser) {
      roleChip.className = 'role-chip editor';
      roleChip.textContent = 'Editor: ' + (state.currentUser.username || '') + ' (แก้ไขได้)';
    } else if (state.currentUser) {
      roleChip.className = 'role-chip';
      roleChip.textContent = (state.currentUser.role || 'viewer') + ': ดูอย่างเดียว';
    } else {
      roleChip.className = 'role-chip';
      roleChip.textContent = 'ดูอย่างเดียว (เฉพาะ Editor)';
    }
    document.getElementById('openPickerBtn').style.display = state.isEditor ? '' : 'none';

    const isCycleTab = state.catFilter === 'cycle_6m' || state.catFilter === 'cycle_1y';
    const activeCycle = state.catFilter === 'cycle_1y' ? '1y' : '6m';
    const byCat = state.catFilter === 'all'
      ? rows
      : (state.catFilter === 'cycle_6m'
        ? rows.filter((r) => set6.has(r.code))
        : (state.catFilter === 'cycle_1y'
          ? rows.filter((r) => set1.has(r.code))
          : rows.filter((r) => r.category === state.catFilter)));

    const cycleBar = document.getElementById('cycleBar');
    if (isCycleTab) {
      const cLabel = activeCycle === '6m' ? 'สอบรอบ 6 เดือน' : 'สอบครบปี (1 ปี)';
      const cPass = byCat.filter((r) => r.status === 'passed').length;
      const cFail = byCat.filter((r) => r.status === 'failed').length;
      const cWait = byCat.filter((r) => r.status === 'not_taken').length;
      const upd = (state.plan && state.plan.updatedAt) ? (' · อัปเดตล่าสุด ' + fmtTime(state.plan.updatedAt) + (state.plan.updatedBy ? ' โดย ' + state.plan.updatedBy : '')) : '';
      cycleBar.className = 'cycle-bar open ' + (activeCycle === '6m' ? 'c-6m' : 'c-1y');
      document.getElementById('cycleBarTitle').textContent = cLabel + ' (' + byCat.length + ' วิชา)';
      document.getElementById('cycleBarMeta').textContent = 'ผ่าน ' + cPass + ' · ไม่ผ่าน ' + cFail + ' · ยังไม่สอบ ' + cWait + upd;
      const actEl = document.getElementById('cycleBarActions');
      if (state.isEditor) {
        actEl.innerHTML =
          '<button id="cycleAddBtn" class="btn ' + (activeCycle === '6m' ? 'btn-teal' : 'btn-violet') + '" type="button">+ เพิ่ม / จัดรายวิชา</button>' +
          '<button id="cycleArchiveBtn" class="btn btn-primary" type="button"' + (byCat.length === 0 ? ' disabled' : '') + '>บันทึกเป็นประวัติรอบนี้</button>';
        document.getElementById('cycleAddBtn').onclick = () => openPicker(activeCycle);
        document.getElementById('cycleArchiveBtn').onclick = () => openArchive(activeCycle);
      } else {
        actEl.innerHTML = '<span class="c-muted">เพิ่ม/แก้ไขและบันทึกประวัติได้เฉพาะผู้ใช้ระดับ Editor ใน User Management</span>';
      }
    } else {
      cycleBar.className = 'cycle-bar';
    }

    document.getElementById('stAll').textContent = 'ทั้งหมด (' + byCat.length + ')';
    document.getElementById('stPass').textContent = 'สอบผ่านแล้ว (' + byCat.filter((r) => r.status === 'passed').length + ')';
    document.getElementById('stFail').textContent = 'ไม่ผ่าน (' + byCat.filter((r) => r.status === 'failed').length + ')';
    document.getElementById('stWait').textContent = 'ยังไม่สอบ (' + byCat.filter((r) => r.status === 'not_taken').length + ')';
    document.querySelectorAll('[data-status]').forEach((b) => b.classList.toggle('active', b.dataset.status === state.statusFilter));

    const q = state.search.trim().toLowerCase();
    const filtered = byCat.filter((r) => {
      if (state.statusFilter !== 'all' && r.status !== state.statusFilter) return false;
      if (q && !(r.code + ' ' + r.title).toLowerCase().includes(q)) return false;
      return true;
    });

    const tbody = document.getElementById('tbody');
    if (filtered.length === 0) {
      let msg = 'ไม่พบข้อมูลรายวิชา (เปิดผ่าน Tampermonkey จากหน้า Moodle เพื่อโหลดข้อมูลพนักงาน)';
      if (isCycleTab && byCat.length === 0) {
        msg = state.isEditor
          ? 'ยังไม่มีรายวิชาใน' + (activeCycle === '6m' ? 'รอบ 6 เดือน' : 'รอบครบปี') + ' — กดปุ่ม "+ เพิ่ม / จัดรายวิชา" ด้านบนเพื่อเลือกวิชาที่มีอยู่ของพนักงาน'
          : 'ยังไม่มีรายวิชาใน' + (activeCycle === '6m' ? 'รอบ 6 เดือน' : 'รอบครบปี') + ' (เฉพาะระดับ Editor เท่านั้นที่เพิ่มรายวิชาได้)';
      } else if (byCat.length > 0) {
        msg = 'ไม่พบรายวิชาที่ตรงกับเงื่อนไขการค้นหา';
      }
      tbody.innerHTML = '<tr><td colspan="7" class="empty">' + esc(msg) + '</td></tr>';
      return;
    }

    const rowHtml = (r) => {
      const catLabel = r.category === 'required' ? 'ประจำรอบ ⇄' : 'ทั่วไป ⇄';
      const stLabel = r.status === 'passed' ? 'สอบผ่านแล้ว' : (r.status === 'failed' ? 'ไม่ผ่าน / รอสอบซ่อม' : 'ยังไม่สอบ');
      const scoreHtml = r.scorePercent == null
        ? '-'
        : '<b class="mono" style="color:' + (r.status === 'passed' ? 'var(--emerald-text)' : 'var(--rose-text)') + '">' + fmtPct(r.scorePercent) + '</b> <span class="c-muted mono">(' + esc(r.scoreRaw) + ')</span>';
      let tagsHtml = '';
      if (set6.has(r.code) || set1.has(r.code)) {
        tagsHtml = '<span class="cycle-tags">' +
          (set6.has(r.code) ? '<span class="cycle-tag t-6m">6 เดือน</span>' : '') +
          (set1.has(r.code) ? '<span class="cycle-tag t-1y">ครบปี</span>' : '') +
          '</span>';
      }
      let act = '';
      if (r.status === 'not_taken') {
        act = '<a class="btn btn-primary" href="' + esc(r.courseUrl) + '">เข้าสู่ห้องสอบ</a>';
      } else if (r.status === 'failed') {
        act = '<button class="btn" data-hist="' + esc(r.code) + '" type="button">ประวัติ (' + r.attempts.length + ')</button>' +
              '<a class="btn btn-danger" href="' + esc(r.courseUrl) + '">เข้าสอบซ่อม</a>';
      } else {
        act = '<button class="btn" data-hist="' + esc(r.code) + '" type="button">ดูผลสอบ (' + r.attempts.length + ')</button>' +
              '<a class="btn" href="' + esc(r.courseUrl) + '" title="เปิดวิชาใน Moodle">↗</a>';
      }
      if (isCycleTab && state.isEditor) {
        act += '<button class="btn btn-ghost-danger btn-sm" data-cycle-rm="' + esc(r.code) + '" data-cycle="' + activeCycle + '" type="button" title="เอาออกจากรอบนี้">✕</button>';
      }
      return '<tr>' +
        '<td class="mono" style="font-weight:700;">' + esc(r.code) + '</td>' +
        '<td><a class="course-link" href="' + esc(r.courseUrl) + '">' + esc(r.title) + '</a>' + tagsHtml + '</td>' +
        '<td><button class="cat-btn ' + (r.category === 'required' ? 'required' : '') + '" data-toggle="' + esc(r.code) + '" type="button">' + catLabel + '</button></td>' +
        '<td style="font-size:12px;color:var(--muted);">' + esc(r.displayDate) + '</td>' +
        '<td style="text-align:right;">' + scoreHtml + '</td>' +
        '<td><span class="status ' + r.status + '">' + stLabel + '</span></td>' +
        '<td><div class="actions">' + act + '</div></td>' +
      '</tr>';
    };

    if (state.catFilter === 'all') {
      const req = filtered.filter((r) => r.category === 'required');
      const gen = filtered.filter((r) => r.category === 'general');
      let html = '';
      if (req.length) html += '<tr class="group-row"><td colspan="7">วิชาสอบประจำรอบ (Required Cycle Exams) — ' + req.length + ' วิชา</td></tr>' + req.map(rowHtml).join('');
      if (gen.length) html += '<tr class="group-row"><td colspan="7">วิชาทั่วไป / เสริมความรู้ (General / Elective) — ' + gen.length + ' วิชา</td></tr>' + gen.map(rowHtml).join('');
      tbody.innerHTML = html;
    } else if (isCycleTab) {
      const title = activeCycle === '6m' ? 'สอบรอบ 6 เดือน (6-Month Cycle)' : 'สอบครบปี (Annual Cycle)';
      tbody.innerHTML = '<tr class="group-row"><td colspan="7">' + esc(title) + ' — ' + filtered.length + ' วิชา</td></tr>' + filtered.map(rowHtml).join('');
    } else {
      tbody.innerHTML = filtered.map(rowHtml).join('');
    }
  }

  function empIdentity() {
    const p = state.payload || {};
    const enRaw = String(p.en || '').trim().toUpperCase();
    const en = (enRaw && enRaw !== '-' && enRaw !== 'ไม่ระบุ') ? enRaw : '';
    const uidRaw = String(p.uid || '').trim();
    const uid = (uidRaw && uidRaw !== '-') ? uidRaw : '';
    return { en, uid, user: String(p.user || '').trim() };
  }

  async function loadCurrentUser() {
    const token = getAuthToken();
    if (!token) { state.currentUser = null; state.isEditor = false; render(); return; }
    try {
      const data = await apiCall('me');
      const u = data && data.user ? data.user : null;
      state.currentUser = u;
      state.isEditor = !!(u && u.role === 'editor');
    } catch {
      state.currentUser = null;
      state.isEditor = false;
    }
    render();
  }

  async function loadExamPlan(force) {
    const id = empIdentity();
    if (!id.en && !id.uid) { state.plan = emptyPlan(); state.planKeyLoaded = ''; render(); return; }
    const key = id.en + '|' + id.uid;
    if (!force && state.planKeyLoaded === key) return;
    state.planKeyLoaded = key;
    state.planLoading = true;
    try {
      const qs = new URLSearchParams();
      if (id.en) qs.set('en', id.en);
      if (id.uid) qs.set('uid', id.uid);
      const data = await apiCall('exam_plans_get', { query: qs.toString() });
      if (data && data.plan) state.plan = data.plan;
    } catch {
      // keep empty plan silently when offline
    } finally {
      state.planLoading = false;
      render();
    }
  }

  function defaultRoundLabel(cycle) {
    const d = new Date();
    const yThai = d.getFullYear() + 543;
    if (cycle === '6m') {
      const half = d.getMonth() < 6 ? 'ครึ่งปีแรก' : 'ครึ่งปีหลัง';
      return 'สอบรอบ 6 เดือน (' + half + ' ' + yThai + ')';
    }
    return 'สอบครบปี ' + yThai;
  }

  function syncPickerSelectionFromPlan(cycle) {
    const list = (state.plan && state.plan.active && Array.isArray(state.plan.active[cycle])) ? state.plan.active[cycle] : [];
    state.pickerCycle = cycle;
    state.pickerSelected = new Set(list.map((x) => normCode(x && x.code)).filter(Boolean));
  }

  function renderPicker() {
    const list6 = (state.plan && state.plan.active && Array.isArray(state.plan.active['6m'])) ? state.plan.active['6m'] : [];
    const list1 = (state.plan && state.plan.active && Array.isArray(state.plan.active['1y'])) ? state.plan.active['1y'] : [];
    const b6 = document.getElementById('pickTab6m');
    const b1 = document.getElementById('pickTab1y');
    b6.className = 'btn ' + (state.pickerCycle === '6m' ? 'btn-teal' : '');
    b1.className = 'btn ' + (state.pickerCycle === '1y' ? 'btn-violet' : '');
    b6.textContent = 'สอบรอบ 6 เดือน (' + (state.pickerCycle === '6m' ? state.pickerSelected.size : list6.length) + ')';
    b1.textContent = 'สอบครบปี (' + (state.pickerCycle === '1y' ? state.pickerSelected.size : list1.length) + ')';

    const q = state.pickerSearch.trim().toLowerCase();
    const items = state.rows.filter((r) => !q || (r.code + ' ' + r.title).toLowerCase().includes(q));
    const el = document.getElementById('pickerList');
    if (items.length === 0) {
      el.innerHTML = '<div class="empty" style="padding:24px;">ไม่พบรายวิชาของพนักงาน (ต้องโหลดข้อมูลจาก Moodle ก่อน หรือค้นหาคำอื่น)</div>';
    } else {
      el.innerHTML = items.map((r) => {
        const checked = state.pickerSelected.has(r.code) ? ' checked' : '';
        const stTxt = r.status === 'passed' ? 'ผ่าน' : (r.status === 'failed' ? 'ไม่ผ่าน' : 'ยังไม่สอบ');
        const stCls = r.status === 'passed' ? 'c-ok' : (r.status === 'failed' ? 'c-fail' : 'c-wait');
        return '<label class="picker-item">' +
          '<input type="checkbox" data-pick-code="' + esc(r.code) + '"' + checked + '>' +
          '<div class="picker-main">' +
            '<div class="picker-title"><span class="mono" style="margin-right:6px;">' + esc(r.code) + '</span>' + esc(r.title) + '</div>' +
            '<div class="picker-meta">' +
              '<span>' + (r.category === 'required' ? 'ประจำรอบ' : 'ทั่วไป') + '</span>' +
              '<span class="' + stCls + '">' + stTxt + (r.scorePercent != null ? ' ' + fmtPct(r.scorePercent) : '') + '</span>' +
              '<span>' + esc(r.displayDate) + '</span>' +
            '</div>' +
          '</div>' +
        '</label>';
      }).join('');
    }
    const label = state.pickerCycle === '6m' ? 'สอบรอบ 6 เดือน' : 'สอบครบปี';
    document.getElementById('pickerCount').textContent = label + ' · เลือกแล้ว ' + state.pickerSelected.size + ' วิชา';
  }

  function openPicker(cycle) {
    if (!state.isEditor) { showToast('เฉพาะผู้ใช้ระดับ Editor เท่านั้นที่เพิ่มรายวิชาได้'); return; }
    const id = empIdentity();
    if (!id.en && !id.uid) { showToast('กรุณาเปิดข้อมูลพนักงานจาก Moodle ก่อน'); return; }
    state.pickerSearch = '';
    document.getElementById('pickerSearch').value = '';
    document.getElementById('pickerSub').textContent = 'พนักงาน: ' + (id.user || '-') + ' (EN: ' + (id.en || '-') + ' · UID: ' + (id.uid || '-') + ')';
    syncPickerSelectionFromPlan(cycle || '6m');
    renderPicker();
    document.getElementById('pickerBg').classList.add('open');
  }

  async function saveCycleCourses(cycle, codesArr, successMsg) {
    const id = empIdentity();
    if (!id.en && !id.uid) { showToast('ไม่พบรหัสพนักงาน (EN/UID)'); return; }
    const byCode = {};
    state.rows.forEach((r) => { byCode[r.code] = r; });
    const saved = ((state.plan && state.plan.active && state.plan.active[cycle]) || []).reduce((acc, it) => {
      if (it && it.code) acc[normCode(it.code)] = it;
      return acc;
    }, {});
    const courses = Array.from(new Set(codesArr.map(normCode).filter(Boolean))).map((code) => {
      const r = byCode[code];
      const prev = saved[code];
      return {
        code,
        title: (r && r.title) || (prev && prev.title) || ('รายวิชา ' + code),
        url: (r && r.courseUrl) || (prev && prev.url) || ''
      };
    });
    const data = await apiCall('exam_plan_save', {
      method: 'POST',
      body: { en: id.en, uid: id.uid, user: id.user, cycle, courses }
    });
    if (data && data.plan) state.plan = data.plan;
    render();
    showToast(successMsg || ('บันทึก' + (cycle === '6m' ? 'สอบรอบ 6 เดือน' : 'สอบครบปี') + 'แล้ว (' + courses.length + ' วิชา)'));
  }

  function openArchive(cycle) {
    if (!state.isEditor) { showToast('เฉพาะผู้ใช้ระดับ Editor เท่านั้นที่บันทึกประวัติได้'); return; }
    const list = (state.plan && state.plan.active && Array.isArray(state.plan.active[cycle])) ? state.plan.active[cycle] : [];
    const set = new Set(list.map((x) => normCode(x && x.code)).filter(Boolean));
    const snapRows = state.rows.filter((r) => set.has(r.code));
    if (!snapRows.length) { showToast('ยังไม่มีรายวิชาในรอบนี้'); return; }
    state.archiveCycle = cycle;
    document.getElementById('archiveSub').textContent = (cycle === '6m' ? 'สอบรอบ 6 เดือน' : 'สอบครบปี (1 ปี)') + ' · ' + (state.payload.user || '-') + ' (EN: ' + (state.payload.en || '-') + ')';
    document.getElementById('archiveLabel').value = defaultRoundLabel(cycle);
    document.getElementById('archiveNote').value = '';
    const pCnt = snapRows.filter((r) => r.status === 'passed').length;
    const fCnt = snapRows.filter((r) => r.status === 'failed').length;
    const wCnt = snapRows.filter((r) => r.status === 'not_taken').length;
    document.getElementById('archivePreview').innerHTML =
      '<span>รวม ' + snapRows.length + ' วิชา</span>' +
      '<span class="c-ok">ผ่าน ' + pCnt + '</span>' +
      '<span class="c-fail">ไม่ผ่าน ' + fCnt + '</span>' +
      '<span class="c-wait">ยังไม่สอบ ' + wCnt + '</span>';
    document.getElementById('archiveBg').classList.add('open');
  }

  function renderRoundHistory() {
    const id = empIdentity();
    document.getElementById('roundHistSub').textContent = 'พนักงาน: ' + (id.user || '-') + ' (EN: ' + (id.en || '-') + ' · UID: ' + (id.uid || '-') + ')';
    document.querySelectorAll('[data-hfilter]').forEach((b) => b.classList.toggle('active', b.dataset.hfilter === state.histFilter));
    const all = (state.plan && Array.isArray(state.plan.history)) ? state.plan.history : [];
    const items = all.filter((h) => state.histFilter === 'all' || h.cycle === state.histFilter);
    const el = document.getElementById('roundHistList');
    if (items.length === 0) {
      el.innerHTML = '<div class="empty" style="padding:28px;">ยังไม่มีประวัติรอบการสอบที่บันทึกไว้</div>';
      return;
    }
    el.innerHTML = items.map((h) => {
      const cBadge = h.cycle === '6m'
        ? '<span class="cycle-tag t-6m">รอบ 6 เดือน</span>'
        : '<span class="cycle-tag t-1y">สอบครบปี</span>';
      const sum = h.summary || { total: (h.courses || []).length, passed: 0, failed: 0, notTaken: 0 };
      const expanded = state.expandedHist.has(h.id);
      let editorBtns = '';
      if (state.isEditor) {
        if (state.confirmDeleteId === h.id) {
          editorBtns =
            '<button class="btn btn-danger btn-sm" data-hdel-ok="' + esc(h.id) + '" type="button">ยืนยันลบ</button>' +
            '<button class="btn btn-sm" data-hdel-cancel="1" type="button">ยกเลิก</button>';
        } else {
          editorBtns =
            '<button class="btn btn-teal btn-sm" data-huse="' + esc(h.id) + '" type="button">↻ นำมาใช้รอบนี้</button>' +
            '<button class="btn btn-ghost-danger btn-sm" data-hdel="' + esc(h.id) + '" type="button">ลบ</button>';
        }
      }
      let detailHtml = '';
      if (expanded) {
        const rowsHtml = (h.courses || []).map((c) => {
          const stLabel = c.status === 'passed' ? 'ผ่าน' : (c.status === 'failed' ? 'ไม่ผ่าน' : 'ยังไม่สอบ');
          const sc = c.scorePercent == null ? '-' : (fmtPct(c.scorePercent) + ' (' + esc(c.scoreRaw || '-') + ')');
          return '<tr>' +
            '<td class="mono" style="font-weight:700;">' + esc(c.code) + '</td>' +
            '<td>' + esc(c.title || c.code) + '</td>' +
            '<td class="mono" style="text-align:right;">' + sc + '</td>' +
            '<td><span class="status ' + esc(c.status || 'not_taken') + '">' + stLabel + '</span></td>' +
            '<td style="color:var(--muted);font-size:11px;">' + esc(c.displayDate || '-') + '</td>' +
          '</tr>';
        }).join('');
        detailHtml = '<div class="round-body"><table class="round-mini-table"><thead><tr><th>รหัสวิชา</th><th>ชื่อวิชา</th><th style="text-align:right;">คะแนนตอนบันทึก</th><th>สถานะ</th><th>วันที่สอบ</th></tr></thead><tbody>' + rowsHtml + '</tbody></table></div>';
      }
      return '<div class="round-card">' +
        '<div class="round-head">' +
          '<div style="min-width:0;flex:1;">' +
            '<div class="round-title">' + cBadge + '<span>' + esc(h.roundLabel) + '</span></div>' +
            '<div class="round-meta">บันทึกเมื่อ ' + esc(fmtTime(h.savedAt)) + ' โดย <b>' + esc(h.savedBy || '-') + '</b> · รวม ' + sum.total + ' วิชา (<span class="c-ok">ผ่าน ' + sum.passed + '</span> · <span class="c-fail">ไม่ผ่าน ' + sum.failed + '</span> · <span class="c-wait">ยังไม่สอบ ' + sum.notTaken + '</span>)</div>' +
            (h.note ? '<div class="round-note">' + esc(h.note) + '</div>' : '') +
          '</div>' +
          '<div class="round-actions">' +
            '<button class="btn btn-sm" data-htoggle="' + esc(h.id) + '" type="button">' + (expanded ? 'ซ่อนวิชา' : 'ดูรายวิชา (' + (h.courses || []).length + ')') + '</button>' +
            editorBtns +
          '</div>' +
        '</div>' +
        detailHtml +
      '</div>';
    }).join('');
  }

  function openRoundHistory() {
    state.confirmDeleteId = '';
    renderRoundHistory();
    document.getElementById('roundHistBg').classList.add('open');
  }

  function openHistory(code) {
    const r = state.rows.find((x) => x.code === code);
    if (!r) return;
    document.getElementById('modalTitle').textContent = r.code + ' — ' + r.title;
    document.getElementById('modalSub').textContent = 'จำนวนการสอบทั้งหมด ' + r.attempts.length + ' ครั้ง · ตัดสินจากผลสอบครั้งล่าสุด · เกณฑ์ผ่าน 100% เท่านั้น';
    const body = r.attempts.map((a, i) => {
      const passed = a.percent != null && a.percent >= PASSING_SCORE;
      const cls = a.isLatest ? (passed ? 'latest-pass' : 'latest-fail') : '';
      return '<div class="attempt-item ' + cls + '">' +
        '<div>' +
          '<div style="font-weight:600;">ครั้งที่ ' + (r.attempts.length - i) + (a.isLatest ? ' · ครั้งล่าสุด (ใช้ตัดสิน)' : '') + '</div>' +
          '<div class="c-muted">' + esc(a.date) + '</div>' +
        '</div>' +
        '<div style="text-align:right;">' +
          '<div class="mono" style="font-weight:700;font-size:15px;">' + fmtPct(a.percent) + '</div>' +
          '<div class="c-muted mono">' + esc(a.grade) + '</div>' +
        '</div>' +
      '</div>';
    }).join('') + '<div style="text-align:right;margin-top:10px;"><a class="btn btn-primary" href="' + esc(r.courseUrl) + '">เปิดห้องสอบใน Moodle ↗</a></div>';
    document.getElementById('modalBody').innerHTML = body;
    document.getElementById('modalBg').classList.add('open');
  }

  document.getElementById('themeBtn').onclick = () => {
    state.dark = !state.dark;
    localStorage.setItem(K_THEME, state.dark ? 'dark' : 'light');
    render();
  };
  document.getElementById('bannerClose').onclick = () => { state.bannerOpen = false; render(); };
  document.querySelectorAll('.tab').forEach((b) => b.onclick = () => { state.catFilter = b.dataset.cat; render(); });
  document.querySelectorAll('[data-status]').forEach((b) => b.onclick = () => { state.statusFilter = b.dataset.status; render(); });
  document.getElementById('searchInput').oninput = (e) => { state.search = e.target.value; render(); };
  document.getElementById('resetCatBtn').onclick = () => {
    state.cats = {}; saveJson(K_CAT, {}); render(); showToast('รีเซ็ตหมวดหมู่เรียบร้อยแล้ว');
  };
  document.getElementById('tbody').onclick = async (e) => {
    const rmBtn = e.target.closest('[data-cycle-rm]');
    if (rmBtn) {
      if (!state.isEditor) { showToast('เฉพาะผู้ใช้ระดับ Editor เท่านั้น'); return; }
      const code = rmBtn.dataset.cycleRm;
      const cycle = rmBtn.dataset.cycle;
      const cur = ((state.plan && state.plan.active && state.plan.active[cycle]) || []).map((x) => normCode(x && x.code)).filter((c) => c && c !== normCode(code));
      try {
        await saveCycleCourses(cycle, cur, 'นำวิชา ' + code + ' ออกจากรอบสอบแล้ว');
      } catch (err) {
        showToast('ไม่สามารถบันทึกได้: ' + (err && err.message ? err.message : 'Error'));
      }
      return;
    }
    const tBtn = e.target.closest('[data-toggle]');
    if (tBtn) {
      const code = tBtn.dataset.toggle;
      const cur = state.rows.find((x) => x.code === code);
      state.cats[code] = (cur && cur.category === 'required') ? 'general' : 'required';
      saveJson(K_CAT, state.cats); render(); showToast('อัปเดตหมวดหมู่ ' + code + ' แล้ว');
      return;
    }
    const hBtn = e.target.closest('[data-hist]');
    if (hBtn) openHistory(hBtn.dataset.hist);
  };
  document.getElementById('modalClose').onclick = () => document.getElementById('modalBg').classList.remove('open');
  document.getElementById('modalBg').onclick = (e) => { if (e.target.id === 'modalBg') e.target.classList.remove('open'); };

  document.getElementById('openPickerBtn').onclick = () => openPicker(state.catFilter === 'cycle_1y' ? '1y' : '6m');
  document.getElementById('openHistoryBtn').onclick = () => openRoundHistory();

  document.getElementById('pickerClose').onclick = () => document.getElementById('pickerBg').classList.remove('open');
  document.getElementById('pickerCancel').onclick = () => document.getElementById('pickerBg').classList.remove('open');
  document.getElementById('pickerBg').onclick = (e) => { if (e.target.id === 'pickerBg') e.target.classList.remove('open'); };
  document.getElementById('pickTab6m').onclick = () => { syncPickerSelectionFromPlan('6m'); renderPicker(); };
  document.getElementById('pickTab1y').onclick = () => { syncPickerSelectionFromPlan('1y'); renderPicker(); };
  document.getElementById('pickerSearch').oninput = (e) => { state.pickerSearch = e.target.value; renderPicker(); };
  document.getElementById('pickerSelectAll').onclick = () => {
    const q = state.pickerSearch.trim().toLowerCase();
    state.rows.filter((r) => !q || (r.code + ' ' + r.title).toLowerCase().includes(q)).forEach((r) => state.pickerSelected.add(r.code));
    renderPicker();
  };
  document.getElementById('pickerClear').onclick = () => { state.pickerSelected.clear(); renderPicker(); };
  document.getElementById('pickerList').onchange = (e) => {
    const cb = e.target.closest('[data-pick-code]');
    if (!cb) return;
    const c = normCode(cb.dataset.pickCode);
    if (cb.checked) state.pickerSelected.add(c); else state.pickerSelected.delete(c);
    renderPicker();
  };
  document.getElementById('pickerSave').onclick = async () => {
    const btn = document.getElementById('pickerSave');
    btn.disabled = true;
    try {
      const targetCycle = state.pickerCycle;
      await saveCycleCourses(targetCycle, Array.from(state.pickerSelected));
      document.getElementById('pickerBg').classList.remove('open');
      state.catFilter = targetCycle === '1y' ? 'cycle_1y' : 'cycle_6m';
      render();
    } catch (err) {
      showToast('บันทึกไม่สำเร็จ: ' + (err && err.message ? err.message : 'Error'));
    } finally {
      btn.disabled = false;
    }
  };

  document.getElementById('archiveClose').onclick = () => document.getElementById('archiveBg').classList.remove('open');
  document.getElementById('archiveCancel').onclick = () => document.getElementById('archiveBg').classList.remove('open');
  document.getElementById('archiveBg').onclick = (e) => { if (e.target.id === 'archiveBg') e.target.classList.remove('open'); };
  document.getElementById('archiveSave').onclick = async () => {
    const label = document.getElementById('archiveLabel').value.trim();
    const note = document.getElementById('archiveNote').value.trim();
    if (!label) { showToast('กรุณาระบุชื่อรอบการสอบ'); return; }
    const id = empIdentity();
    const cycle = state.archiveCycle;
    const list = (state.plan && state.plan.active && Array.isArray(state.plan.active[cycle])) ? state.plan.active[cycle] : [];
    const set = new Set(list.map((x) => normCode(x && x.code)).filter(Boolean));
    const courses = state.rows.filter((r) => set.has(r.code)).map((r) => ({
      code: r.code, title: r.title, url: r.courseUrl,
      status: r.status, scorePercent: r.scorePercent, scoreRaw: r.scoreRaw, displayDate: r.displayDate
    }));
    const btn = document.getElementById('archiveSave');
    btn.disabled = true;
    try {
      const data = await apiCall('exam_plan_archive_round', {
        method: 'POST',
        body: { en: id.en, uid: id.uid, user: id.user, cycle, roundLabel: label, note, courses }
      });
      if (data && data.plan) state.plan = data.plan;
      document.getElementById('archiveBg').classList.remove('open');
      render();
      showToast('บันทึกประวัติ "' + label + '" เรียบร้อยแล้ว');
    } catch (err) {
      showToast('บันทึกประวัติไม่สำเร็จ: ' + (err && err.message ? err.message : 'Error'));
    } finally {
      btn.disabled = false;
    }
  };

  document.getElementById('roundHistClose').onclick = () => document.getElementById('roundHistBg').classList.remove('open');
  document.getElementById('roundHistBg').onclick = (e) => { if (e.target.id === 'roundHistBg') e.target.classList.remove('open'); };
  document.querySelectorAll('[data-hfilter]').forEach((b) => {
    b.onclick = () => { state.histFilter = b.dataset.hfilter; renderRoundHistory(); };
  });
  document.getElementById('roundHistList').onclick = async (e) => {
    const tgl = e.target.closest('[data-htoggle]');
    if (tgl) {
      const hid = tgl.dataset.htoggle;
      if (state.expandedHist.has(hid)) state.expandedHist.delete(hid); else state.expandedHist.add(hid);
      renderRoundHistory();
      return;
    }
    const useBtn = e.target.closest('[data-huse]');
    if (useBtn) {
      if (!state.isEditor) return;
      const hid = useBtn.dataset.huse;
      const entry = ((state.plan && state.plan.history) || []).find((x) => x.id === hid);
      if (!entry) return;
      try {
        await saveCycleCourses(entry.cycle, (entry.courses || []).map((c) => c.code), 'นำรายวิชาจาก "' + entry.roundLabel + '" มาใช้เรียบร้อยแล้ว');
        document.getElementById('roundHistBg').classList.remove('open');
        state.catFilter = entry.cycle === '1y' ? 'cycle_1y' : 'cycle_6m';
        render();
      } catch (err) {
        showToast('ไม่สามารถนำรายวิชามาใช้ได้: ' + (err && err.message ? err.message : 'Error'));
      }
      return;
    }
    const delBtn = e.target.closest('[data-hdel]');
    if (delBtn) { state.confirmDeleteId = delBtn.dataset.hdel; renderRoundHistory(); return; }
    if (e.target.closest('[data-hdel-cancel]')) { state.confirmDeleteId = ''; renderRoundHistory(); return; }
    const delOk = e.target.closest('[data-hdel-ok]');
    if (delOk) {
      const hid = delOk.dataset.hdelOk;
      const id = empIdentity();
      try {
        const data = await apiCall('exam_plan_history_delete', {
          method: 'POST',
          body: { en: id.en, uid: id.uid, historyId: hid }
        });
        if (data && data.plan) state.plan = data.plan;
        state.confirmDeleteId = '';
        renderRoundHistory();
        render();
        showToast('ลบประวัติรอบการสอบแล้ว');
      } catch (err) {
        showToast('ลบไม่สำเร็จ: ' + (err && err.message ? err.message : 'Error'));
      }
    }
  };

  document.getElementById('csvBtn').onclick = () => {
    const plan6 = (state.plan && state.plan.active && Array.isArray(state.plan.active['6m'])) ? state.plan.active['6m'] : [];
    const plan1 = (state.plan && state.plan.active && Array.isArray(state.plan.active['1y'])) ? state.plan.active['1y'] : [];
    const set6 = new Set(plan6.map((x) => normCode(x && x.code)).filter(Boolean));
    const set1 = new Set(plan1.map((x) => normCode(x && x.code)).filter(Boolean));
    const head = ['รหัสวิชา','ชื่อวิชา','หมวดหมู่','รอบสอบที่กำหนด','วันที่สอบล่าสุด','คะแนนล่าสุด (%)','คะแนนดิบ','จำนวนครั้ง','สถานะ (เกณฑ์ 100%)'];
    const lines = [head, ...state.rows.map((r) => [
      r.code, r.title, r.category === 'required' ? 'วิชาสอบประจำรอบ' : 'วิชาทั่วไป',
      [set6.has(r.code) ? '6 เดือน' : '', set1.has(r.code) ? 'ครบปี' : ''].filter(Boolean).join(' / ') || '-',
      r.displayDate, r.scorePercent == null ? '-' : r.scorePercent, r.scoreRaw,
      r.attempts.length, r.status === 'passed' ? 'สอบผ่านแล้ว' : (r.status === 'failed' ? 'ไม่ผ่าน' : 'ยังไม่สอบ')
    ])].map((row) => row.map((v) => '"' + String(v == null ? '' : v).replace(/"/g, '""') + '"').join(','));
    const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'utl-exam-' + (state.payload.uid || 'report') + '.csv';
    a.click();
    showToast('ส่งออกไฟล์ CSV เรียบร้อยแล้ว');
  };

  document.getElementById('jsonBtn').onclick = async () => {
    const txt = JSON.stringify({ employee: { en: state.payload.en, user: state.payload.user, uid: state.payload.uid }, passingScore: PASSING_SCORE, rule: 'latest_attempt_only', cyclePlans: state.plan.active, roundHistoryCount: (state.plan.history || []).length, courses: state.rows }, null, 2);
    try { await navigator.clipboard.writeText(txt); } catch {
      const ta = document.createElement('textarea'); ta.value = txt; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); ta.remove();
    }
    showToast('คัดลอก JSON เรียบร้อยแล้ว');
  };

  window.addEventListener('hashchange', () => {
    const next = hydrate(parseParams());
    if (next) {
      state.payload = next;
      state.bannerOpen = true;
      render();
      loadExamPlan(true);
      showToast('อัปเดตข้อมูลจาก Moodle แล้ว (' + next.exams.length + ' รายการผลสอบ)');
    }
  });

  render();
  loadCurrentUser();
  loadExamPlan(true);
})();
</script>
</body>
</html>