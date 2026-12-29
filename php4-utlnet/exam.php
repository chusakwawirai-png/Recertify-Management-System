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
.moodle-modal {
  width: min(1180px, 96vw); max-width: min(1180px, 96vw); height: min(820px, 90vh);
  padding: 0; overflow: hidden; display: flex; flex-direction: column;
}
.moodle-modal-head {
  display: flex; align-items: center; justify-content: space-between; gap: 10px;
  padding: 10px 14px; background: var(--header-bg); color: #fff; flex-wrap: wrap;
}
.moodle-modal-hint {
  display: flex; align-items: center; justify-content: space-between; gap: 8px;
  padding: 6px 14px; background: var(--amber-soft); border-bottom: 1px solid var(--amber-border);
  color: var(--amber-text); font-size: 12px; flex-wrap: wrap;
}
.moodle-frame { flex: 1; width: 100%; border: 0; background: #fff; }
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
      <button id="openMoodleBtn" class="icon-btn" type="button" title="เปิดหน้าเข้าสู่ระบบ Moodle ในป๊อปอัป">🔐 เข้าสู่ระบบ Moodle</button>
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
      </div>
      <div class="toolbar-group">
        <button id="resetCatBtn" class="btn" type="button" style="display:none;">รีเซ็ตหมวดหมู่</button>
      </div>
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
<div id="moodleBg" class="modal-bg" role="dialog" aria-modal="true">
  <div class="modal moodle-modal">
    <div class="moodle-modal-head">
      <div>
        <div class="modal-title">Moodle Login · UTL e-Learning</div>
        <div style="font-size:11px;color:#94a3b8;">เข้าสู่ระบบและทำข้อสอบในหน้านี้ได้เลย (ไม่เปิดแท็บใหม่เพิ่ม)</div>
      </div>
      <div style="display:flex;gap:6px;align-items:center;">
        <button id="moodleReloadBtn" class="icon-btn" type="button">↻ รีโหลด</button>
        <a class="icon-btn" href="http://th1srelearning/moodle/login/index.php" target="utl_moodle_window" style="text-decoration:none;">↗ เปิดแท็บเดิม</a>
        <button id="moodleCloseBtn" class="icon-btn" type="button" style="background:rgba(239,68,68,0.22);border-color:rgba(248,113,113,0.4);">✕ ปิด</button>
      </div>
    </div>
    <div class="moodle-modal-hint">
      <span>หากหน้าจอว่างหรือขึ้นปฏิเสธการเชื่อมต่อ (Moodle บล็อกการฝังหน้า) ให้กด <b>"เปิดแท็บเดิม"</b> ด้านบนเพื่อใช้แท็บเดิมซ้ำ</span>
      <a class="btn btn-primary" href="http://th1srelearning/moodle/login/index.php" target="utl_moodle_window" style="padding:3px 10px;font-size:11px;">เปิด Moodle แท็บเดิม ↗</a>
    </div>
    <iframe id="moodleFrame" class="moodle-frame" title="Moodle Login" src="about:blank"></iframe>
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
    const mergedExams = Array.from(mergedMap.values());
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

  let state = {
    payload: hydrate(parseParams()) || { en:'ไม่ระบุ', user:'ยังไม่มีข้อมูลจาก Moodle', uid:'-', codes:[], titles:{}, urls:{}, exams:[], syncedAt:new Date().toISOString(), source:'empty' },
    dark: localStorage.getItem(K_THEME) === 'dark',
    cats: loadJson(K_CAT, {}),
    catFilter: 'all',
    statusFilter: 'all',
    search: '',
    bannerOpen: true,
    rows: []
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

    const codes = Array.from(new Set([...payload.codes, ...Object.keys(byCode)]));
    return codes.map((code) => {
      const meta = CATALOG[code];
      const attempts = (byCode[code] || []).sort((a, b) => {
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
      const title = payload.titles[code] || (meta && meta.t) || (latest && latest.quiz ? stripCodePrefix(latest.quiz, code) : '') || ('รายวิชา ' + code);
      const courseUrl = payload.urls[code] || (meta && meta.id ? MOODLE_BASE + '/course/view.php?id=' + meta.id : '') || (MOODLE_BASE + '/course/search.php?search=' + encodeURIComponent(code));
      return {
        code, title, category, status,
        scorePercent,
        scoreRaw: latest ? latest.grade : '-',
        displayDate: latest ? latest.date : '-',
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

    document.getElementById('tabAll').textContent = total;
    document.getElementById('tabReq').textContent = reqRows.length;
    document.getElementById('tabGen').textContent = genRows.length;
    document.querySelectorAll('.tab').forEach((b) => b.classList.toggle('active', b.dataset.cat === state.catFilter));
    document.getElementById('resetCatBtn').style.display = Object.keys(state.cats).length ? '' : 'none';

    const byCat = state.catFilter === 'all' ? rows : rows.filter((r) => r.category === state.catFilter);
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
      tbody.innerHTML = '<tr><td colspan="7" class="empty">ไม่พบข้อมูลรายวิชา (เปิดผ่าน Tampermonkey จากหน้า Moodle เพื่อโหลดข้อมูลพนักงาน)</td></tr>';
      return;
    }

    const rowHtml = (r) => {
      const catLabel = r.category === 'required' ? 'ประจำรอบ ⇄' : 'ทั่วไป ⇄';
      const stLabel = r.status === 'passed' ? 'สอบผ่านแล้ว' : (r.status === 'failed' ? 'ไม่ผ่าน / รอสอบซ่อม' : 'ยังไม่สอบ');
      const scoreHtml = r.scorePercent == null
        ? '-'
        : '<b class="mono" style="color:' + (r.status === 'passed' ? 'var(--emerald-text)' : 'var(--rose-text)') + '">' + fmtPct(r.scorePercent) + '</b> <span class="c-muted mono">(' + esc(r.scoreRaw) + ')</span>';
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
      return '<tr>' +
        '<td class="mono" style="font-weight:700;">' + esc(r.code) + '</td>' +
        '<td><a class="course-link" href="' + esc(r.courseUrl) + '">' + esc(r.title) + '</a></td>' +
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
    } else {
      tbody.innerHTML = filtered.map(rowHtml).join('');
    }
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
  document.getElementById('tbody').onclick = (e) => {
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

  document.getElementById('csvBtn').onclick = () => {
    const head = ['รหัสวิชา','ชื่อวิชา','หมวดหมู่','วันที่สอบล่าสุด','คะแนนล่าสุด (%)','คะแนนดิบ','จำนวนครั้ง','สถานะ (เกณฑ์ 100%)'];
    const lines = [head, ...state.rows.map((r) => [
      r.code, r.title, r.category === 'required' ? 'วิชาสอบประจำรอบ' : 'วิชาทั่วไป',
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
    const txt = JSON.stringify({ employee: { en: state.payload.en, user: state.payload.user, uid: state.payload.uid }, passingScore: PASSING_SCORE, rule: 'latest_attempt_only', courses: state.rows }, null, 2);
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
      showToast('อัปเดตข้อมูลจาก Moodle แล้ว (' + next.exams.length + ' รายการผลสอบ)');
    }
  });

  const MOODLE_LOGIN_URL = MOODLE_BASE + '/login/index.php';
  const moodleBg = document.getElementById('moodleBg');
  const moodleFrame = document.getElementById('moodleFrame');
  const openMoodleModal = () => {
    moodleFrame.src = MOODLE_LOGIN_URL;
    moodleBg.classList.add('open');
  };
  const closeMoodleModal = () => {
    moodleBg.classList.remove('open');
    moodleFrame.src = 'about:blank';
  };
  document.getElementById('openMoodleBtn').onclick = openMoodleModal;
  document.getElementById('moodleCloseBtn').onclick = closeMoodleModal;
  document.getElementById('moodleReloadBtn').onclick = () => { moodleFrame.src = MOODLE_LOGIN_URL; };
  moodleBg.onclick = (e) => { if (e.target.id === 'moodleBg') closeMoodleModal(); };
  window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && moodleBg.classList.contains('open')) closeMoodleModal();
  });

  render();
})();
</script>
</body>
</html>