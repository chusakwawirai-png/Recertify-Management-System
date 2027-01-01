<?php
header('Content-Type: text/html; charset=utf-8');
require_once dirname(dirname(__FILE__)) . '/site_titles_helper.php';
$site_titles = cs2_load_site_titles(dirname(dirname(__FILE__)));
$main_site_title = $site_titles['mainTitle'];
$cleaner_site_title = $site_titles['cleanerTitle'];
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
<title><?php echo htmlspecialchars($cleaner_site_title, ENT_QUOTES); ?></title>
<link id="appFavicon" rel="icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>">
<link id="appShortcutIcon" rel="shortcut icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600;700&family=IBM+Plex+Sans+Thai:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
  --bg: #eef2f8;
  --bg-dot: rgba(15, 23, 42, 0.055);
  --bg-glow-1: rgba(79, 70, 229, 0.11);
  --bg-glow-2: rgba(225, 29, 72, 0.09);
  --bg-glow-3: rgba(14, 165, 233, 0.07);
  --surface: #ffffff;
  --surface-2: #f7f9fc;
  --surface-3: #edf2f8;
  --spotlight: rgba(79, 70, 229, 0.055);
  --border: #e2e8f2;
  --border-strong: #cbd5e1;
  --hairline: rgba(15, 23, 42, 0.07);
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
  --shadow-shell: 0 2px 6px rgba(15, 23, 42, 0.04), 0 24px 56px -22px rgba(15, 23, 42, 0.18);
  --shadow-modal: 0 24px 60px -12px rgba(15, 23, 42, 0.35);
  --radius-xl: 20px;
  --radius-lg: 14px;
  --radius-md: 11px;
  --radius-sm: 8px;
  --ease: cubic-bezier(0.16, 1, 0.3, 1);
}

* { box-sizing: border-box; }
html, body { margin: 0; padding: 0; }
body {
  font-family: "Plus Jakarta Sans", "IBM Plex Sans Thai", "Leelawadee UI", "Segoe UI", sans-serif;
  background-color: var(--bg);
  background-image:
    radial-gradient(640px 420px at 14% 8%, var(--bg-glow-1), transparent 64%),
    radial-gradient(600px 400px at 88% 12%, var(--bg-glow-2), transparent 62%),
    radial-gradient(540px 360px at 50% 96%, var(--bg-glow-3), transparent 66%),
    radial-gradient(var(--bg-dot) 1px, transparent 1px);
  background-size: 100% 100%, 100% 100%, 100% 100%, 24px 24px;
  color: var(--text);
  font-size: 13.5px;
  line-height: 1.5;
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
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  color: #f8fafc;
  padding: 8px 18px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
header::after {
  content: "";
  position: absolute; left: 0; right: 0; bottom: 0; height: 2px;
  background: linear-gradient(90deg, #e11d48 0%, #4f46e5 55%, #0ea5e9 100%);
  opacity: 0.82;
}
.header-inner {
  max-width: 600px; margin: 0 auto;
  display: flex; align-items: center; justify-content: center; gap: 12px;
}
.brand { display: flex; align-items: center; justify-content: center; gap: 10px; min-width: 0; }
.brand-mark {
  width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0; overflow: hidden;
  background: transparent;
  border: none;
  display: grid; place-items: center; color: #fff; font-weight: 800; font-size: 14px;
  text-decoration: none;
  transition: transform 0.18s var(--ease);
}
.brand-mark:hover { transform: scale(1.06); }
.brand-mark img {
  width: 100%; height: 100%; object-fit: contain; display: block;
  background: transparent;
  border-radius: 50%;
  filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.35));
}
.brand-title { font-weight: 700; font-size: 14.5px; letter-spacing: -0.01em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

/* Portrait-first Centered Vertical Canvas (Fits Single Viewport Without Scroll) */
main {
  flex: 1;
  width: 100%;
  max-width: 600px;
  margin: 0 auto;
  padding: 12px 16px 16px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 10px;
}

.toast-bar {
  position: fixed; top: 68px; right: 20px; z-index: 80;
  max-width: min(440px, calc(100vw - 32px));
  display: flex; align-items: center; justify-content: space-between; gap: 12px;
  padding: 11px 15px; border-radius: var(--radius-md);
  background: var(--amber-soft); border: 1px solid var(--amber-border); color: var(--amber-text);
  font-size: 12.5px; font-weight: 600;
  box-shadow: 0 14px 32px -10px rgba(15, 23, 42, 0.3);
  opacity: 0; transform: translateY(-10px); pointer-events: none;
  transition: opacity 0.2s var(--ease), transform 0.2s var(--ease);
}
.toast-bar.show { opacity: 1; transform: translateY(0); pointer-events: auto; }
.toast-bar.is-ok { background: var(--emerald-soft); border-color: var(--emerald-border); color: var(--emerald-text); }
.toast-bar.is-err { background: var(--rose-soft); border-color: var(--rose-border); color: var(--rose-text); }
.toast-bar.is-info { background: var(--indigo-soft); border-color: var(--indigo-border); color: var(--indigo-text); }

.notice-bar {
  display: flex; align-items: center; justify-content: space-between; gap: 12px;
  padding: 11px 14px; border-radius: var(--radius-lg);
  background: var(--amber-soft); border: 1px solid var(--amber-border); color: var(--amber-text);
  font-size: 12px;
}
.notice-close {
  border: none; background: transparent; color: inherit; font-size: 18px; line-height: 1;
  cursor: pointer; padding: 0 4px; opacity: 0.72; flex-shrink: 0;
}
.notice-close:hover { opacity: 1; }

/* Unified Vertical Command Console Shell (Single Elevation) */
.console-shell {
  position: relative;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-shell);
  overflow: hidden;
  --mx: 50%;
  --my: 18%;
}
.console-shell::before {
  content: "";
  position: absolute;
  inset: 0;
  pointer-events: none;
  background: radial-gradient(460px circle at var(--mx) var(--my), var(--spotlight), transparent 65%);
  opacity: 0;
  transition: opacity 0.22s var(--ease);
}
.console-shell:hover::before { opacity: 1; }

.console-accent-bar {
  height: 3px;
  width: 100%;
  background: linear-gradient(90deg, #e11d48 0%, #6366f1 55%, #0ea5e9 100%);
}

/* Section 1: Employee Identity & Rich Details Dossier */
.emp-section {
  position: relative;
  padding: 14px 18px 13px;
  background: linear-gradient(180deg, var(--surface-2) 0%, var(--surface) 100%);
  border-bottom: 1px solid var(--border);
}

.emp-hero {
  display: flex;
  align-items: center;
  gap: 13px;
}

.emp-avatar {
  position: relative;
  width: 58px;
  height: 70px;
  border-radius: 12px;
  overflow: hidden;
  background: linear-gradient(145deg, var(--indigo-soft) 0%, var(--surface-3) 100%);
  border: 1.5px solid var(--indigo-border);
  color: var(--indigo-text);
  font-weight: 800;
  font-size: 21px;
  display: grid;
  place-items: center;
  flex-shrink: 0;
  box-shadow: 0 6px 16px -8px rgba(15, 23, 42, 0.28);
  transition: transform 0.2s var(--ease), border-color 0.2s var(--ease);
}
.emp-section.has-emp .emp-avatar {
  border-color: var(--indigo);
}
.emp-avatar:hover { transform: translateY(-2px); }
.emp-avatar img {
  position: absolute; inset: 0; width: 100%; height: 100%;
  object-fit: cover; object-position: top center; display: block;
}

.emp-identity {
  min-width: 0;
  flex: 1;
}
.emp-name {
  font-size: 16px;
  font-weight: 800;
  letter-spacing: -0.015em;
  color: var(--text);
  line-height: 1.2;
  text-wrap: balance;
  word-break: break-word;
}
.emp-thainame {
  font-size: 12px;
  font-weight: 600;
  color: var(--text-2);
  margin-top: 1px;
}
.emp-meta-line {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 2px 7px;
  font-size: 11.5px;
  color: var(--muted);
  margin-top: 3px;
}
.emp-meta-line b { color: var(--text); font-weight: 700; }
.meta-sep { opacity: 0.45; }

.emp-recert-line {
  margin-top: 3px;
  font-size: 11.5px;
  font-weight: 600;
  color: var(--text-2);
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 2px 6px;
}
.emp-recert-line .st-ok { color: var(--emerald-text); font-weight: 700; }
.emp-recert-line .st-warn { color: var(--amber-text); font-weight: 700; }
.emp-recert-line .st-bad { color: var(--rose-text); font-weight: 700; }

/* Rich Employee Specification Grid (Compact 3-Column Hairline Rows) */
.emp-details-grid {
  margin-top: 10px;
  padding-top: 10px;
  border-top: 1px solid var(--hairline);
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 8px 14px;
  animation: fadeSlideIn 0.2s var(--ease);
}
.emp-detail-item {
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: 1px;
}
.emp-detail-item.is-wide {
  grid-column: 1 / -1;
}
.emp-detail-label {
  font-size: 10.5px;
  font-weight: 600;
  color: var(--muted);
  line-height: 1.25;
}
.emp-detail-val {
  font-size: 12px;
  font-weight: 700;
  color: var(--text);
  line-height: 1.3;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.emp-detail-val.wrap {
  white-space: normal;
  line-height: 1.35;
}
.emp-detail-val.st-ok { color: var(--emerald-text); }
.emp-detail-val.st-warn { color: var(--amber-text); }
.emp-detail-val.st-bad { color: var(--rose-text); }
.emp-detail-sub {
  font-size: 10.5px;
  color: var(--muted);
  line-height: 1.25;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.emp-empty-hint {
  margin-top: 9px;
  padding-top: 8px;
  border-top: 1px solid var(--hairline);
  font-size: 11.5px;
  color: var(--muted);
}

/* Skeleton Loader for Employee Lookup */
.skel-line {
  display: block;
  height: 11px;
  border-radius: 5px;
  background: linear-gradient(90deg, var(--surface-3) 25%, var(--surface-2) 50%, var(--surface-3) 75%);
  background-size: 200% 100%;
  animation: shimmer 1.2s ease-in-out infinite;
}
@keyframes shimmer {
  0% { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}
@keyframes fadeSlideIn {
  from { opacity: 0; transform: translateY(4px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes popPulse {
  0% { transform: scale(1); }
  45% { transform: scale(1.06); }
  100% { transform: scale(1); }
}
.just-filled { animation: popPulse 0.2s var(--ease); }

/* Section 2: Vertical 3-Step Form Flow */
.form-section {
  position: relative;
  padding: 14px 18px 16px;
}

.form-head {
  margin-bottom: 11px;
}
.form-title {
  margin: 0;
  font-size: 14.5px;
  font-weight: 800;
  letter-spacing: -0.015em;
  color: var(--text);
  text-wrap: balance;
}
.form-sub {
  margin: 2px 0 0;
  font-size: 11.5px;
  color: var(--muted);
  line-height: 1.4;
}

.step-stack {
  position: relative;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.step-row {
  position: relative;
  display: grid;
  grid-template-columns: 26px 1fr;
  gap: 10px;
  align-items: start;
}
.step-row:not(:last-child)::after {
  content: "";
  position: absolute;
  left: 12px;
  top: 28px;
  bottom: -9px;
  width: 2px;
  background: var(--border);
  transition: background 0.2s var(--ease);
}
.step-row.is-done:not(:last-child)::after {
  background: var(--indigo);
}

.step-node {
  width: 26px;
  height: 26px;
  border-radius: 50%;
  border: 1.5px solid var(--border-strong);
  background: var(--surface-2);
  color: var(--muted);
  font-family: "IBM Plex Mono", monospace;
  font-size: 11.5px;
  font-weight: 700;
  display: grid;
  place-items: center;
  margin-top: 1px;
  position: relative;
  z-index: 1;
  transition: transform 0.18s var(--ease), background 0.18s var(--ease), border-color 0.18s var(--ease), color 0.18s var(--ease);
}
.step-row:focus-within .step-node {
  border-color: var(--indigo);
  color: var(--indigo-text);
  background: var(--indigo-soft);
  transform: scale(1.06);
}
.step-row.is-done .step-node {
  border-color: var(--indigo);
  background: var(--indigo);
  color: #ffffff;
}

.field { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.field-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
}
.field label {
  font-size: 12px;
  font-weight: 700;
  color: var(--text);
}
.inline-link {
  font-size: 11px;
  font-weight: 700;
  color: var(--indigo-text);
  text-decoration: none;
  white-space: nowrap;
  transition: opacity 0.15s var(--ease);
}
.inline-link:hover { text-decoration: underline; opacity: 0.88; }

.inline-text-btn {
  border: none;
  background: transparent;
  color: var(--indigo-text);
  font-family: inherit;
  font-size: 11px;
  font-weight: 700;
  cursor: pointer;
  padding: 1px 4px;
  border-radius: 5px;
  white-space: nowrap;
  transition: background 0.15s var(--ease);
}
.inline-text-btn:hover { background: var(--indigo-soft); }

.field input[type="text"],
.field input[type="password"] {
  width: 100%;
  min-height: 38px;
  padding: 7px 12px;
  border-radius: var(--radius-md);
  border: 1.5px solid var(--border-strong);
  background: var(--surface-2);
  color: var(--text);
  font-family: inherit;
  font-size: 13px;
  font-weight: 600;
  outline: none;
  transition: border-color 0.16s var(--ease), box-shadow 0.16s var(--ease), background 0.16s var(--ease);
}
.field input:hover { border-color: var(--indigo-border); }
.field input:focus {
  border-color: var(--indigo);
  background: var(--surface);
  box-shadow: 0 0 0 3px var(--indigo-soft);
}
.field-hint {
  font-size: 11px;
  color: var(--muted);
  line-height: 1.35;
  min-height: 15px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.field-hint.is-ok { color: var(--emerald-text); font-weight: 600; }
.field-hint.is-warn { color: var(--amber-text); font-weight: 600; }

/* Monogram Keycap Initials Inputs */
.initials-pair {
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  align-items: center;
  gap: 8px;
}
.initial-box {
  position: relative;
}
.initial-box input {
  text-align: center;
  font-size: 16px !important;
  font-weight: 800 !important;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  min-height: 38px !important;
}
.initials-slash {
  font-size: 15px;
  font-weight: 700;
  color: var(--muted);
  user-select: none;
}

/* Tactile Option Toggle Switch */
.option-row {
  margin-top: 12px;
  padding-top: 10px;
  border-top: 1px solid var(--hairline);
}
.switch-label {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  cursor: pointer;
  user-select: none;
}
.switch-copy {
  display: flex;
  flex-direction: column;
  gap: 1px;
  min-width: 0;
}
.switch-title {
  font-size: 12px;
  font-weight: 700;
  color: var(--text);
}
.switch-desc {
  font-size: 11px;
  color: var(--muted);
}
.switch-ctrl {
  position: relative;
  width: 42px;
  height: 23px;
  flex-shrink: 0;
}
.switch-ctrl input {
  position: absolute;
  opacity: 0;
  width: 100%;
  height: 100%;
  margin: 0;
  cursor: pointer;
}
.switch-track {
  position: absolute;
  inset: 0;
  border-radius: 999px;
  background: var(--border-strong);
  transition: background 0.18s var(--ease);
}
.switch-track::after {
  content: "";
  position: absolute;
  top: 2.5px;
  left: 3px;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: #ffffff;
  box-shadow: 0 2px 5px rgba(15, 23, 42, 0.25);
  transition: transform 0.18s var(--ease);
}
.switch-ctrl input:checked + .switch-track {
  background: var(--rose);
}
.switch-ctrl input:checked + .switch-track::after {
  transform: translateX(18px);
}
.switch-ctrl input:focus-visible + .switch-track {
  outline: 2px solid var(--indigo);
  outline-offset: 2px;
}

/* Primary Vertical Action Bar */
.action-bar {
  margin-top: 12px;
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 9px;
  align-items: stretch;
}

.btn {
  position: relative;
  overflow: hidden;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  min-height: 40px;
  padding: 8px 15px;
  border-radius: var(--radius-md);
  border: 1.5px solid var(--border-strong);
  background: var(--surface-2);
  color: var(--text);
  font-family: inherit;
  font-size: 12.5px;
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  white-space: nowrap;
  transition: transform 0.16s var(--ease), border-color 0.16s var(--ease), background 0.16s var(--ease), color 0.16s var(--ease), box-shadow 0.16s var(--ease);
}
.btn:hover:not(:disabled) {
  border-color: var(--indigo-border);
  background: var(--indigo-soft);
  color: var(--indigo-text);
  transform: translateY(-1px);
}
.btn:active:not(:disabled) { transform: scale(0.985); }
.btn:focus-visible { outline: 2px solid var(--indigo); outline-offset: 2px; }
.btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
.btn.sm { min-height: 34px; padding: 6px 12px; font-size: 12px; }
.btn.primary { background: var(--indigo); border-color: var(--indigo); color: #fff; }
.btn.primary:hover:not(:disabled) { background: var(--indigo-hover); color: #fff; }

.btn.cta-delete {
  background: linear-gradient(135deg, #e11d48 0%, #be123c 100%);
  border-color: #e11d48;
  color: #ffffff;
  font-size: 13.5px;
  box-shadow: 0 10px 24px -10px rgba(225, 29, 72, 0.58);
  padding: 10px 18px;
  min-width: 0;
}
.btn.cta-delete::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(105deg, transparent 35%, rgba(255, 255, 255, 0.22) 50%, transparent 65%);
  transform: translateX(-110%);
  transition: transform 0.55s var(--ease);
  pointer-events: none;
}
.btn.cta-delete:hover:not(:disabled) {
  background: linear-gradient(135deg, #f43f5e 0%, #be123c 100%);
  border-color: #f43f5e;
  color: #ffffff;
  box-shadow: 0 14px 28px -10px rgba(225, 29, 72, 0.68);
  transform: translateY(-1px);
}
.btn.cta-delete:hover:not(:disabled)::after {
  transform: translateX(110%);
}
.cta-label-text {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.modal-backdrop {
  position: fixed; inset: 0; z-index: 60;
  background: rgba(2, 6, 23, 0.62); backdrop-filter: blur(5px);
  display: none; align-items: center; justify-content: center; padding: 16px;
}
.modal-backdrop.open { display: flex; }
.modal-card {
  width: min(440px, 96vw); background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--radius-xl); box-shadow: var(--shadow-modal); overflow: hidden;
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

@media (max-width: 520px) {
  main { padding: 14px 12px 32px; justify-content: flex-start; }
  .emp-section, .form-section { padding: 16px; }
  .emp-avatar { width: 62px; height: 74px; font-size: 20px; }
  .emp-details-grid { grid-template-columns: 1fr; gap: 9px; }
  .action-bar { grid-template-columns: 1fr; }
}

@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.001ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.001ms !important;
  }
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
      <div id="cleanerBrandTitle" class="brand-title"><?php echo htmlspecialchars($cleaner_site_title, ENT_QUOTES); ?></div>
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
      <strong>โหมดดูอย่างเดียว:</strong> เข้าสู่ระบบ <span data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span> เพื่อค้นหาข้อมูลพนักงานจากฐานข้อมูลอัตโนมัติ
    </div>
    <button id="authBtn" class="btn sm primary" type="button">เข้าสู่ระบบ CS2</button>
  </div>

  <div id="mixedContentNotice" class="notice-bar" style="display:none;">
    <div>
      <strong>ข้อควรระวัง Mixed Content:</strong> แนะนำให้เปิดหน้านี้ผ่าน <code>http://utlnet/...</code> เพื่อเชื่อมต่อ Moodle บนเครือข่ายภายใน
    </div>
  </div>

  <!-- Unified Vertical Command Console -->
  <div id="consoleShell" class="console-shell">
    <div class="console-accent-bar"></div>

    <!-- Top Section: Employee Profile & Detailed Dossier -->
    <section id="empProfileSection" class="emp-section" aria-label="รายละเอียดพนักงาน">
      <div class="emp-hero">
        <div class="emp-avatar" id="empAvatar">
          <span id="empAvatarInitial">U</span>
          <img id="empAvatarImg" alt="รูปพนักงาน" referrerpolicy="no-referrer" style="display:none;">
        </div>
        <div class="emp-identity">
          <div class="emp-name" id="empDisplayName">ยังไม่ได้ระบุพนักงาน</div>
          <div class="emp-thainame" id="empThaiName" style="display:none;"></div>
          <div class="emp-meta-line">
            <span>EN <b class="mono" id="empEnLabel">-</b></span>
            <span class="meta-sep" aria-hidden="true">·</span>
            <span>UID <b class="mono" id="empUidLabel">-</b></span>
            <span id="empDeptLabel" style="display:none;"></span>
            <span id="certifyBadge" style="display:none;"></span>
          </div>
          <div id="empRecertLine" class="emp-recert-line" style="display:none;"></div>
        </div>
      </div>

      <div id="empDetailsGrid" class="emp-details-grid" style="display:none;"></div>
      <div id="empDetailsEmpty" class="emp-empty-hint">
        กรอกรหัสพนักงาน (EN) ด้านล่างเพื่อดึงรูปถ่าย แผนก ตำแหน่ง หัวหน้างาน อายุงาน และสถานะใบรับรองอัตโนมัติ
      </div>

      <div id="codesToolbarRow" hidden style="display:none;">
        <input type="checkbox" id="autoJumpOnChipCheck" checked>
      </div>
      <div id="codesChipRow" hidden style="display:none;"></div>
    </section>

    <!-- Bottom Section: Vertical 3-Step Deletion Launcher -->
    <section class="form-section" aria-label="กรอกข้อมูลเพื่อไปหน้าลบข้อสอบใน Moodle">
      <div class="form-head">
        <h1 class="form-title">ค้นหาและเปิดหน้าลบข้อสอบใน Moodle</h1>
        <p class="form-sub">กรอกรหัสพนักงานและรหัสวิชา ระบบจะดึงตัวอักษรชื่อ/สกุลและสแกนหาทุกหน้าอัตโนมัติ</p>
      </div>

      <div class="step-stack">
        <!-- Step 1: Employee EN -->
        <div class="step-row" id="stepRow1">
          <div class="step-node" id="stepNode1">1</div>
          <div class="field">
            <div class="field-head">
              <label for="empEnInput">รหัสพนักงาน (EN)</label>
            </div>
            <input type="text" id="empEnInput" class="mono" placeholder="พิมพ์ EN เช่น 435866, 346230" autocomplete="off">
            <span class="field-hint" id="empLookupHint">พิมพ์ EN ระบบจะค้นหาข้อมูลพนักงานและดึงชื่อ/นามสกุลให้อัตโนมัติ</span>
          </div>
        </div>

        <!-- Step 2: Course Code -->
        <div class="step-row" id="stepRow2">
          <div class="step-node" id="stepNode2">2</div>
          <div class="field">
            <div class="field-head">
              <label for="courseCodeInput">รหัสวิชา (Course Code)</label>
              <a id="openCourseBtn" class="inline-link" href="#" target="utl_moodle_window" rel="noopener" style="display:none;">เปิดหน้าวิชา ↗</a>
            </div>
            <input type="text" id="courseCodeInput" list="courseCodeList" class="mono" placeholder="เช่น AZCL1010, AZ5S1010, HB3OS020" autocomplete="off">
            <datalist id="courseCodeList"></datalist>
            <span class="field-hint" id="courseTitleHint">เลือกหรือพิมพ์รหัสวิชาที่ต้องการเข้าไปลบข้อสอบ</span>
          </div>
        </div>

        <!-- Step 3: Name Initials -->
        <div class="step-row" id="stepRow3">
          <div class="step-node" id="stepNode3">3</div>
          <div class="field">
            <div class="field-head">
              <label for="tiFirstInput">ตัวอักษรขึ้นต้น ชื่อ / นามสกุล</label>
              <button type="button" id="clearInitialsBtn" class="inline-text-btn">แสดงทั้งหมด</button>
            </div>
            <div class="initials-pair">
              <div class="initial-box">
                <input type="text" id="tiFirstInput" class="mono" maxlength="1" placeholder="ชื่อ" title="ตัวอักษรขึ้นต้นชื่อ (tifirst)" autocomplete="off">
              </div>
              <span class="initials-slash" aria-hidden="true">/</span>
              <div class="initial-box">
                <input type="text" id="tiLastInput" class="mono" maxlength="1" placeholder="สกุล" title="ตัวอักษรขึ้นต้นนามสกุล (tilast)" autocomplete="off">
              </div>
            </div>
            <span class="field-hint">อัปเดตอัตโนมัติตาม EN เพื่อกรองรายชื่อในหน้า Report ทันที</span>
          </div>
        </div>
      </div>

      <!-- Filter Option Toggle -->
      <div class="option-row">
        <label class="switch-label" for="onlyNotFullCheck">
          <span class="switch-copy">
            <span class="switch-title">เลือกเฉพาะข้อสอบที่ได้คะแนนไม่เต็ม</span>
            <span class="switch-desc">ข้ามรายการที่ได้คะแนนเต็มอัตโนมัติเพื่อลดความผิดพลาด</span>
          </span>
          <span class="switch-ctrl">
            <input type="checkbox" id="onlyNotFullCheck" checked>
            <span class="switch-track"></span>
          </span>
        </label>
      </div>

      <!-- Action Buttons -->
      <div class="action-bar">
        <button type="button" id="resetFieldsBtn" class="btn" title="ล้างข้อมูลช่องกรอกทั้งหมด">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
          รีเซ็ต
        </button>
        <a id="autoGoMoodleDeleteBtn" class="btn cta-delete" href="http://th1srelearning/moodle/login/index.php" target="utl_moodle_window" rel="noopener">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
          <span id="autoGoBtnLabel" class="cta-label-text">ไปหน้าลบข้อสอบ ↗</span>
        </a>
      </div>

      <details class="viewer-hidden" hidden style="display:none;">
        <summary>ตั้งค่าขั้นสูง</summary>
        <input type="hidden" id="quizIdInput" value="">
        <a id="openQuizReportBtn" href="http://th1srelearning/moodle/mod/quiz/report.php" style="display:none;"></a>
      </details>
    </section>
  </div>
</main>

<!-- CS2 Auth Modal (Strictly Certification System 2.0 ONLY, never Moodle) -->
<div id="authModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="authModalTitle">
  <div class="modal-card">
    <div class="modal-head">
      <h3 id="authModalTitle">เข้าสู่ระบบ <span data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span></h3>
      <button type="button" id="authCloseBtn" class="notice-close" aria-label="ปิด">&times;</button>
    </div>
    <form id="authForm">
      <div class="modal-body">
        <p style="margin:0;font-size:12px;color:var(--muted);">ใช้บัญชี <b data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></b> สำหรับค้นหาข้อมูลพนักงานและบันทึก Log (ห้ามกรอกรหัสผ่าน Moodle ในหน้านี้)</p>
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
        <button type="button" id="authCancelBtn" class="btn sm">ยกเลิก</button>
        <button type="submit" id="authSubmitBtn" class="btn sm primary">เข้าสู่ระบบ</button>
      </div>
    </form>
  </div>
</div>

<script src="cleaner.js?v=<?php echo $cleaner_js_ver; ?>"></script>
<script>
(function () {
  window.addEventListener('storage', function (ev) {
    if (!ev || ev.key !== 'cs2_site_titles_v1' || !ev.newValue) return;
    try {
      var parsed = JSON.parse(ev.newValue);
      if (!parsed || typeof parsed !== 'object') return;
      if (typeof parsed.cleanerTitle === 'string' && parsed.cleanerTitle.trim()) {
        var nextCleanerTitle = parsed.cleanerTitle.trim();
        document.title = nextCleanerTitle;
        var brandEl = document.getElementById('cleanerBrandTitle');
        if (brandEl) brandEl.textContent = nextCleanerTitle;
      }
      if (typeof parsed.mainTitle === 'string' && parsed.mainTitle.trim()) {
        var nextMainTitle = parsed.mainTitle.trim();
        var nodes = document.querySelectorAll('[data-cs2-main-title]');
        for (var i = 0; i < nodes.length; i++) {
          nodes[i].textContent = nextMainTitle;
        }
      }
    } catch (e) {}
  });
})();
</script>
</body>
</html>
