<?php
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-cache, no-store, must-revalidate');

require_once dirname(__FILE__) . '/site_titles_helper.php';
$site_titles = cs2_load_site_titles(dirname(__FILE__));
$main_site_title = $site_titles['mainTitle'];
$exam_site_title = $site_titles['examTitle'];
$cleaner_site_title = $site_titles['cleanerTitle'];

$default_logo_url = 'https://i.pinimg.com/1200x/aa/0f/2b/aa0f2bd873a441d87e92e4c408031307.jpg';
$logo_file_path = dirname(__FILE__) . '/data/logo.php';
$logo_url = file_exists($logo_file_path) ? ('api.php?action=logo&v=' . @filemtime($logo_file_path)) : $default_logo_url;

$req_role = isset($_GET['role']) ? strtolower(trim((string)$_GET['role'])) : 'user';
$initial_role = ($req_role === 'viewer') ? 'viewer' : 'user';
?>
<!DOCTYPE html>
<html lang="th" data-manual-role="<?php echo $initial_role; ?>">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>คู่มือการใช้งาน <?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?> (ระดับ User &amp; Viewer)</title>
<meta name="description" content="คู่มือการใช้งานระบบ <?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?> ฉบับสมบูรณ์สำหรับระดับ User และ Viewer ครอบคลุม Dashboard, Employees, Expiring Certifications, UTL e-Learning และ Attempt Cleaner" />
<link rel="icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" />
<script>
(function(){
  try {
    var mode = 'light';
    var activeUser = localStorage.getItem('cs2_portal_theme_active_user');
    if (activeUser) {
      var userTheme = localStorage.getItem('cs2_portal_theme_u_' + activeUser);
      if (userTheme === 'dark' || userTheme === 'light') mode = userTheme;
    } else {
      var manualTheme = localStorage.getItem('cs2_manual_theme');
      if (manualTheme === 'dark' || manualTheme === 'light') mode = manualTheme;
    }
    if (mode === 'dark') {
      document.documentElement.classList.add('dark');
      document.documentElement.setAttribute('data-theme', 'dark');
    } else {
      document.documentElement.setAttribute('data-theme', 'light');
    }
  } catch (e) {}
})();
</script>
<style>
:root {
  --bg: #f3f6fb;
  --bg-grid: rgba(15, 23, 42, 0.04);
  --bg-aura-a: rgba(14, 165, 233, 0.09);
  --bg-aura-b: rgba(99, 102, 241, 0.08);
  --surface: #ffffff;
  --surface-elev: #ffffff;
  --surface-subtle: #f1f5f9;
  --surface-muted: #f8fafc;
  --border: #e2e8f0;
  --border-strong: #cbd5e1;
  --text: #0f172a;
  --text-2: #334155;
  --muted: #64748b;
  --accent: #0284c7;
  --accent-2: #4f46e5;
  --accent-hover: #0369a1;
  --accent-soft: rgba(2, 132, 199, 0.10);
  --accent-border: rgba(2, 132, 199, 0.28);
  --accent-text: #0369a1;
  --violet-soft: rgba(79, 70, 229, 0.10);
  --violet-border: rgba(79, 70, 229, 0.28);
  --violet-text: #4338ca;
  --emerald: #059669;
  --emerald-soft: #ecfdf5;
  --emerald-border: #a7f3d0;
  --emerald-text: #065f46;
  --amber: #d97706;
  --amber-soft: #fffbeb;
  --amber-border: #fde68a;
  --amber-text: #92400e;
  --rose: #e11d48;
  --rose-soft: #fff1f2;
  --rose-border: #fecdd3;
  --rose-text: #9f1239;
  --sky-soft: #f0f9ff;
  --sky-border: #bae6fd;
  --sky-text: #075985;
  --header-bg: rgba(9, 15, 29, 0.96);
  --header-border: rgba(56, 189, 248, 0.22);
  --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
  --shadow-md: 0 16px 36px -22px rgba(15, 23, 42, 0.16);
  --radius-lg: 16px;
  --radius-md: 12px;
  --radius-sm: 8px;
  --ease: cubic-bezier(0.16, 1, 0.3, 1);
  --font-display: "Plus Jakarta Sans", "IBM Plex Sans Thai", "Leelawadee UI", "Sarabun", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
  --font-sans: "IBM Plex Sans Thai", "Sarabun", "Leelawadee UI", "Tahoma", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
  --font-mono: "IBM Plex Mono", "JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
}

html.dark {
  --bg: #060b16;
  --bg-grid: rgba(56, 189, 248, 0.045);
  --bg-aura-a: rgba(56, 189, 248, 0.11);
  --bg-aura-b: rgba(99, 102, 241, 0.12);
  --surface: #0d1526;
  --surface-elev: #111c33;
  --surface-subtle: #16223a;
  --surface-muted: #0a1222;
  --border: rgba(148, 163, 184, 0.16);
  --border-strong: rgba(148, 163, 184, 0.28);
  --text: #f1f5f9;
  --text-2: #cbd5e1;
  --muted: #94a3b8;
  --accent: #38bdf8;
  --accent-2: #818cf8;
  --accent-hover: #0ea5e9;
  --accent-soft: rgba(56, 189, 248, 0.14);
  --accent-border: rgba(56, 189, 248, 0.36);
  --accent-text: #7dd3fc;
  --violet-soft: rgba(129, 140, 248, 0.16);
  --violet-border: rgba(129, 140, 248, 0.38);
  --violet-text: #c7d2fe;
  --emerald: #10b981;
  --emerald-soft: rgba(16, 185, 129, 0.14);
  --emerald-border: rgba(52, 211, 153, 0.34);
  --emerald-text: #6ee7b7;
  --amber: #f59e0b;
  --amber-soft: rgba(245, 158, 11, 0.14);
  --amber-border: rgba(251, 191, 36, 0.34);
  --amber-text: #fcd34d;
  --rose: #f43f5e;
  --rose-soft: rgba(244, 63, 94, 0.15);
  --rose-border: rgba(251, 113, 133, 0.36);
  --rose-text: #fda4af;
  --sky-soft: rgba(56, 189, 248, 0.13);
  --sky-border: rgba(56, 189, 248, 0.32);
  --sky-text: #bae6fd;
  --header-bg: rgba(6, 11, 22, 0.92);
  --header-border: rgba(56, 189, 248, 0.24);
  --shadow-sm: 0 2px 10px rgba(0, 0, 0, 0.32);
  --shadow-md: 0 20px 44px -22px rgba(0, 0, 0, 0.7);
}

*, *::before, *::after {
  box-sizing: border-box;
}

html {
  scroll-behavior: smooth;
  scroll-padding-top: 86px;
}

body {
  margin: 0;
  font-family: var(--font-sans);
  background-color: var(--bg);
  background-image:
    radial-gradient(900px 460px at 14% -8%, var(--bg-aura-a), transparent 62%),
    radial-gradient(760px 440px at 88% 0%, var(--bg-aura-b), transparent 60%),
    linear-gradient(var(--bg-grid) 1px, transparent 1px),
    linear-gradient(90deg, var(--bg-grid) 1px, transparent 1px);
  background-size: auto, auto, 44px 44px, 44px 44px;
  background-attachment: fixed;
  color: var(--text);
  font-size: 15px;
  line-height: 1.72;
  -webkit-font-smoothing: antialiased;
}

html.dark body {
  letter-spacing: 0.01em;
}

.mono, .tnum {
  font-family: var(--font-mono);
  font-variant-numeric: tabular-nums;
}

/* Reading Progress Hairline */
.read-progress {
  position: fixed;
  top: 0;
  left: 0;
  height: 2.5px;
  width: 0%;
  background: linear-gradient(90deg, #38bdf8 0%, #6366f1 55%, #a855f7 100%);
  z-index: 80;
  transition: width 0.08s linear;
}

/* Top Bar — 3-Zone Contract with v3.0 ULTRA Semiconductor Header */
.topbar {
  position: sticky;
  top: 0;
  z-index: 50;
  background: var(--header-bg);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  border-bottom: 1px solid var(--header-border);
  box-shadow: 0 8px 28px -18px rgba(0, 0, 0, 0.55);
}

.topbar-inner {
  max-width: 1380px;
  margin: 0 auto;
  padding: 0 28px;
  height: 66px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 32px;
}

.topbar-brand {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  text-decoration: none;
  color: #f8fafc;
  white-space: nowrap;
  flex-shrink: 0;
}

.topbar-logo {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  overflow: hidden;
  border: 1.5px solid rgba(56, 189, 248, 0.55);
  box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.14), 0 4px 14px rgba(0, 0, 0, 0.4);
  background: #0f172a;
  color: #e0f2fe;
  display: grid;
  place-items: center;
  font-size: 14px;
  font-weight: 700;
  flex-shrink: 0;
  transition: transform 0.18s var(--ease), border-color 0.18s var(--ease);
}

.topbar-brand:hover .topbar-logo {
  transform: scale(1.04);
  border-color: rgba(56, 189, 248, 0.92);
}

.topbar-logo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.brand-top-row {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  font-family: var(--font-display);
  line-height: 1.1;
  white-space: nowrap;
}

.brand-main-name {
  font-size: 17px;
  font-weight: 800;
  letter-spacing: -0.02em;
  color: #ffffff;
}

.brand-main-ver {
  font-size: 15.5px;
  font-weight: 800;
  color: #38bdf8;
  letter-spacing: -0.01em;
}

.brand-ultra-badge {
  display: inline-flex;
  align-items: center;
  padding: 2px 8px;
  border-radius: 999px;
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 0.08em;
  color: #ffffff;
  background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 52%, #06b6d4 100%);
  box-shadow: 0 0 12px rgba(99, 102, 241, 0.55);
}

.topbar-nav {
  display: flex;
  align-items: center;
  gap: 22px;
  min-width: 0;
}

.topbar-nav a {
  text-decoration: none;
  color: rgba(226, 232, 240, 0.78);
  font-size: 13.5px;
  font-weight: 500;
  white-space: nowrap;
  flex-shrink: 0;
  padding: 6px 0;
  border-bottom: 2px solid transparent;
  transition: color 0.16s var(--ease), border-color 0.16s var(--ease);
}

.topbar-nav a:hover,
.topbar-nav a:focus-visible {
  color: #ffffff;
  border-bottom-color: #38bdf8;
  outline: none;
}

.btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 9px 18px;
  border-radius: 9px;
  border: 1px solid rgba(56, 189, 248, 0.45);
  background: linear-gradient(135deg, #0284c7 0%, #4f46e5 100%);
  color: #ffffff;
  font-family: inherit;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  white-space: nowrap;
  flex-shrink: 0;
  box-shadow: 0 6px 18px -8px rgba(56, 189, 248, 0.65);
  transition: transform 0.16s var(--ease), filter 0.16s var(--ease);
}

.btn-primary:hover {
  transform: translateY(-1px);
  filter: brightness(1.08);
}

.btn-primary:focus-visible,
.btn-secondary:focus-visible,
.role-btn:focus-visible,
.toc-link:focus-visible,
.faq-trigger:focus-visible,
.search-input:focus-visible {
  outline: 2px solid var(--accent);
  outline-offset: 2px;
}

.btn-secondary {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 8px 13px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border-strong);
  background: var(--surface);
  color: var(--text-2);
  font-family: inherit;
  font-size: 12.5px;
  font-weight: 600;
  text-decoration: none;
  cursor: pointer;
  white-space: nowrap;
  flex-shrink: 0;
  transition: background 0.16s var(--ease), color 0.16s var(--ease), border-color 0.16s var(--ease);
}

.btn-secondary:hover {
  background: var(--surface-subtle);
  color: var(--text);
  border-color: var(--accent-border);
}

/* Workspace Layout */
.shell {
  max-width: 1380px;
  margin: 0 auto;
  padding: 30px 28px 80px;
  display: grid;
  grid-template-columns: 280px minmax(0, 1fr);
  gap: 36px;
  align-items: start;
}

/* Sidebar */
.sidebar {
  position: sticky;
  top: 88px;
  max-height: calc(100vh - 108px);
  overflow-y: auto;
  padding-right: 6px;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.sidebar-tools {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.search-wrap {
  position: relative;
}

.search-icon {
  position: absolute;
  left: 11px;
  top: 50%;
  transform: translateY(-50%);
  width: 15px;
  height: 15px;
  color: var(--muted);
  pointer-events: none;
}

.search-input {
  width: 100%;
  padding: 9px 32px 9px 34px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border-strong);
  background: var(--surface);
  color: var(--text);
  font-family: inherit;
  font-size: 13px;
  transition: border-color 0.16s var(--ease);
}

.search-input::placeholder {
  color: var(--muted);
}

.search-clear {
  position: absolute;
  right: 7px;
  top: 50%;
  transform: translateY(-50%);
  width: 22px;
  height: 22px;
  border: none;
  border-radius: 5px;
  background: transparent;
  color: var(--muted);
  font-size: 15px;
  cursor: pointer;
  display: none;
  align-items: center;
  justify-content: center;
}

.search-clear.visible {
  display: inline-flex;
}

.search-clear:hover {
  background: var(--surface-subtle);
  color: var(--text);
}

.search-status {
  font-size: 12px;
  color: var(--muted);
  min-height: 16px;
  display: none;
}

.search-status.visible {
  display: block;
}

.sidebar-actions {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 8px;
}

/* Interactive Role Segmented Control */
.role-switcher {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 4px;
  padding: 4px;
  border-radius: 10px;
  background: var(--surface-subtle);
  border: 1px solid var(--border);
}

.role-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 8px 12px;
  border-radius: 7px;
  border: 1px solid transparent;
  background: transparent;
  color: var(--text-2);
  font-family: inherit;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  white-space: nowrap;
  transition: background 0.16s var(--ease), color 0.16s var(--ease), border-color 0.16s var(--ease), box-shadow 0.16s var(--ease);
}

.role-btn:hover {
  color: var(--text);
}

.role-btn.is-active {
  background: var(--surface);
  color: var(--accent-text);
  border-color: var(--accent-border);
  box-shadow: var(--shadow-sm);
}

.role-switcher-hero {
  display: inline-grid;
  grid-template-columns: 1fr 1fr;
  gap: 6px;
  padding: 5px;
  border-radius: 12px;
  background: var(--surface-subtle);
  border: 1px solid var(--border-strong);
  margin-bottom: 22px;
}

.role-switcher-hero .role-btn {
  padding: 9px 18px;
  font-size: 13.5px;
  border-radius: 8px;
}

.role-switcher-hero .role-btn.is-active[data-role-target="user"] {
  background: linear-gradient(135deg, rgba(2, 132, 199, 0.16), rgba(79, 70, 229, 0.16));
  color: var(--accent-text);
  border-color: var(--accent-border);
}

.role-switcher-hero .role-btn.is-active[data-role-target="viewer"] {
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.16), rgba(14, 165, 233, 0.16));
  color: var(--emerald-text);
  border-color: var(--emerald-border);
}

.toc-group {
  border-top: 1px solid var(--border);
  padding-top: 14px;
}

.toc-heading {
  font-size: 12px;
  font-weight: 600;
  color: var(--muted);
  margin: 0 0 8px 10px;
}

.toc-list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.toc-link {
  display: flex;
  align-items: baseline;
  gap: 9px;
  padding: 8px 10px;
  border-radius: var(--radius-sm);
  text-decoration: none;
  color: var(--text-2);
  font-size: 13px;
  font-weight: 500;
  line-height: 1.4;
  transition: background 0.14s var(--ease), color 0.14s var(--ease);
}

.toc-link:hover {
  background: var(--surface-subtle);
  color: var(--text);
}

.toc-link.active {
  background: var(--accent-soft);
  color: var(--accent-text);
  font-weight: 600;
}

.toc-num {
  font-family: var(--font-mono);
  font-size: 11.5px;
  color: var(--muted);
  flex-shrink: 0;
}

.toc-link.active .toc-num {
  color: var(--accent-text);
}

/* Main Content */
.content {
  min-width: 0;
  max-width: 960px;
  display: flex;
  flex-direction: column;
  gap: 34px;
}

/* Hero Cover */
.hero {
  position: relative;
  overflow: hidden;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 36px 38px 32px;
  box-shadow: var(--shadow-md);
}

.hero::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 2px;
  background: linear-gradient(90deg, #38bdf8 0%, #6366f1 55%, #10b981 100%);
  opacity: 0.9;
}

.hero-meta {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  color: var(--muted);
  margin-bottom: 14px;
}

.hero-meta strong {
  color: var(--accent-text);
  font-weight: 600;
}

.hero h1 {
  margin: 0 0 12px;
  font-family: var(--font-display);
  font-size: clamp(1.7rem, 2.7vw, 2.3rem);
  font-weight: 800;
  line-height: 1.24;
  letter-spacing: -0.025em;
  text-wrap: balance;
  color: var(--text);
}

.hero-lead {
  margin: 0 0 24px;
  font-size: 15.5px;
  color: var(--text-2);
  max-width: 72ch;
}

.quick-strip {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 16px;
  padding-top: 22px;
  border-top: 1px solid var(--border);
}

.quick-stat {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.quick-stat-val {
  font-family: var(--font-display);
  font-size: 18px;
  font-weight: 800;
  color: var(--text);
  font-variant-numeric: tabular-nums;
}

.quick-stat-label {
  font-size: 12.5px;
  color: var(--muted);
  line-height: 1.48;
}

/* Chapter Section */
.chapter {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 32px 36px;
  box-shadow: var(--shadow-sm);
  display: flex;
  flex-direction: column;
  gap: 22px;
}

.chapter.role-hidden,
.chapter.search-hidden {
  display: none;
}

.chapter-head {
  display: flex;
  flex-direction: column;
  gap: 6px;
  padding-bottom: 16px;
  border-bottom: 1px solid var(--border);
}

.chapter-kicker {
  font-size: 12.5px;
  font-weight: 600;
  color: var(--accent-text);
}

.chapter-head h2 {
  margin: 0;
  font-family: var(--font-display);
  font-size: 22px;
  font-weight: 700;
  line-height: 1.3;
  letter-spacing: -0.015em;
  text-wrap: balance;
  color: var(--text);
}

.chapter-desc {
  margin: 0;
  font-size: 14.5px;
  color: var(--text-2);
}

h3.sub-title {
  margin: 4px 0 0;
  font-size: 16px;
  font-weight: 700;
  color: var(--text);
}

p.prose {
  margin: 0;
  color: var(--text-2);
  max-width: 74ch;
}

/* Clean Data Tables */
.table-wrap {
  width: 100%;
  overflow-x: auto;
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
}

.data-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13.5px;
  text-align: left;
}

.data-table th {
  background: var(--surface-muted);
  color: var(--text);
  font-weight: 600;
  padding: 11px 14px;
  border-bottom: 1px solid var(--border);
  white-space: nowrap;
}

.data-table td {
  padding: 11px 14px;
  border-bottom: 1px solid var(--border);
  color: var(--text-2);
  vertical-align: top;
}

.data-table tr:last-child td {
  border-bottom: none;
}

.data-table tbody tr:hover {
  background: var(--surface-muted);
}

.status-ok {
  color: var(--emerald-text);
  font-weight: 600;
  white-space: nowrap;
}

.status-limit {
  color: var(--amber-text);
  font-weight: 600;
  white-space: nowrap;
}

.status-no {
  color: var(--rose-text);
  font-weight: 600;
  white-space: nowrap;
}

/* Ordered Step List */
.steps {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.step-item {
  display: grid;
  grid-template-columns: 32px minmax(0, 1fr);
  gap: 14px;
  align-items: start;
}

.step-num {
  width: 30px;
  height: 30px;
  border-radius: 8px;
  background: var(--accent-soft);
  color: var(--accent-text);
  border: 1px solid var(--accent-border);
  font-family: var(--font-mono);
  font-size: 13px;
  font-weight: 700;
  display: grid;
  place-items: center;
  margin-top: 2px;
}

.step-body strong {
  display: block;
  color: var(--text);
  font-size: 14.5px;
  margin-bottom: 2px;
}

.step-body p {
  margin: 0;
  font-size: 14px;
  color: var(--text-2);
}

/* Info / Tip / Caution Surface (all-around hairline border, NO thick left accent bar) */
.note-box {
  padding: 15px 18px;
  border-radius: var(--radius-md);
  border: 1px solid var(--border);
  background: var(--surface-muted);
  font-size: 13.5px;
  color: var(--text-2);
}

.note-box.is-info {
  background: var(--sky-soft);
  border-color: var(--sky-border);
  color: var(--sky-text);
}

.note-box.is-tip {
  background: var(--emerald-soft);
  border-color: var(--emerald-border);
  color: var(--emerald-text);
}

.note-box.is-warn {
  background: var(--amber-soft);
  border-color: var(--amber-border);
  color: var(--amber-text);
}

.note-box strong {
  display: block;
  margin-bottom: 3px;
  font-size: 14px;
}

/* Visual UI Preview Frames (Schematic Mockups of Real v3.0 Ultra Screens) */
.ui-frame {
  border: 1px solid var(--border-strong);
  border-radius: var(--radius-md);
  background: var(--surface-muted);
  overflow: hidden;
}

.ui-frame-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 9px 14px;
  background: var(--surface-subtle);
  border-bottom: 1px solid var(--border);
  font-size: 12px;
  color: var(--muted);
}

.ui-frame-title {
  font-weight: 600;
  color: var(--text-2);
}

.ui-frame-body {
  padding: 18px;
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.mock-app-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 11px 15px;
  border-radius: 10px;
  background: linear-gradient(135deg, #091224 0%, #111c36 100%);
  border: 1px solid rgba(56, 189, 248, 0.28);
  color: #f8fafc;
  font-size: 12.5px;
  flex-wrap: wrap;
}

.mock-brand-lockup {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-weight: 700;
}

.mock-brand-orb {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: radial-gradient(circle at 35% 35%, #38bdf8, #1e3a8a);
  border: 1px solid rgba(125, 211, 252, 0.7);
  display: inline-grid;
  place-items: center;
  font-size: 10px;
  font-weight: 800;
  color: #ffffff;
}

.mock-brand-ver {
  color: #38bdf8;
  font-weight: 800;
}

.mock-brand-ultra {
  padding: 1px 6px;
  border-radius: 999px;
  font-size: 9px;
  font-weight: 800;
  letter-spacing: 0.06em;
  background: linear-gradient(135deg, #6366f1, #06b6d4);
  color: #ffffff;
}

.mock-app-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.mock-tab {
  padding: 6px 12px;
  border-radius: 8px;
  border: 1px solid var(--border);
  background: var(--surface);
  color: var(--text-2);
  font-size: 12.5px;
  font-weight: 600;
  white-space: nowrap;
}

.mock-tab.is-active {
  background: linear-gradient(135deg, #0284c7, #4f46e5);
  border-color: transparent;
  color: #ffffff;
}

.mock-tab.is-hidden-role {
  opacity: 0.42;
  border-style: dashed;
  text-decoration: line-through;
}

.mock-toolbar {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}

.mock-btn-group {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.mock-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  border-radius: 8px;
  font-size: 12px;
  font-weight: 600;
  border: 1px solid var(--border-strong);
  background: var(--surface);
  color: var(--text);
  white-space: nowrap;
}

.mock-btn.is-green {
  background: #059669;
  border-color: #059669;
  color: #ffffff;
}

.mock-btn.is-red {
  background: #e11d48;
  border-color: #e11d48;
  color: #ffffff;
}

.mock-btn.is-indigo {
  background: #4f46e5;
  border-color: #4f46e5;
  color: #ffffff;
}

.mock-btn.is-teal {
  background: #0f766e;
  border-color: #0f766e;
  color: #ffffff;
}

.mock-btn.is-amber {
  background: #d97706;
  border-color: #d97706;
  color: #ffffff;
}

.mock-btn.is-cyan {
  background: #0284c7;
  border-color: #0284c7;
  color: #ffffff;
}

/* Exam Hero Ring Schematic */
.mock-exam-summary {
  display: grid;
  grid-template-columns: auto minmax(0, 1fr);
  gap: 18px;
  align-items: center;
  padding: 14px 16px;
  border-radius: 10px;
  background: var(--surface);
  border: 1px solid var(--border);
}

.mock-ring {
  width: 68px;
  height: 68px;
  border-radius: 50%;
  background: conic-gradient(#10b981 0deg 360deg);
  padding: 6px;
  display: grid;
  place-items: center;
  flex-shrink: 0;
}

.mock-ring-inner {
  width: 100%;
  height: 100%;
  border-radius: 50%;
  background: var(--surface);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  font-family: var(--font-mono);
  font-size: 13px;
  font-weight: 800;
  color: var(--emerald-text);
  line-height: 1.1;
}

.mock-exam-stats {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 8px;
}

.mock-stat-box {
  padding: 8px 10px;
  border-radius: 8px;
  border: 1px solid var(--border);
  background: var(--surface-muted);
  font-size: 12px;
}

.mock-stat-box strong {
  display: block;
  font-family: var(--font-mono);
  font-size: 15px;
  color: var(--text);
}

/* Workflow Diagram */
.flow-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 10px;
}

.flow-grid.is-four {
  grid-template-columns: repeat(4, minmax(0, 1fr));
}

.flow-node {
  padding: 14px 13px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border);
  background: var(--surface-muted);
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.flow-step-idx {
  font-family: var(--font-mono);
  font-size: 11px;
  font-weight: 700;
  color: var(--accent-text);
}

.flow-node strong {
  font-size: 13px;
  color: var(--text);
  line-height: 1.35;
}

.flow-node span {
  font-size: 12px;
  color: var(--muted);
  line-height: 1.48;
}

/* 2-Column Feature Breakdown Grid */
.two-col {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px;
}

.spec-block {
  padding: 16px 18px;
  border-radius: var(--radius-md);
  border: 1px solid var(--border);
  background: var(--surface-muted);
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.spec-block h4 {
  margin: 0;
  font-size: 14.5px;
  font-weight: 700;
  color: var(--text);
}

.spec-block p {
  margin: 0;
  font-size: 13.5px;
  color: var(--text-2);
}

/* Mock Vertical Attempt Cleaner Preview */
.mock-cleaner {
  max-width: 500px;
  margin: 0 auto;
  width: 100%;
  background: var(--surface);
  border: 1px solid var(--border-strong);
  border-radius: var(--radius-md);
  padding: 18px 20px;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.mock-cleaner-row {
  display: grid;
  grid-template-columns: 24px minmax(0, 1fr);
  gap: 10px;
  align-items: center;
}

.mock-cleaner-dot {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: var(--accent-soft);
  color: var(--accent-text);
  border: 1px solid var(--accent-border);
  font-family: var(--font-mono);
  font-size: 12px;
  font-weight: 700;
  display: grid;
  place-items: center;
}

.mock-field {
  border: 1px solid var(--border-strong);
  border-radius: 7px;
  padding: 7px 11px;
  background: var(--surface-muted);
  font-size: 12.5px;
  color: var(--text-2);
  display: flex;
  justify-content: space-between;
  gap: 8px;
}

/* FAQ Accordion */
.faq-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  flex-wrap: wrap;
}

.faq-list {
  display: flex;
  flex-direction: column;
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  overflow: hidden;
}

.faq-item {
  border-bottom: 1px solid var(--border);
  background: var(--surface);
}

.faq-item:last-child {
  border-bottom: none;
}

.faq-item.role-hidden {
  display: none;
}

.faq-trigger {
  width: 100%;
  text-align: left;
  background: transparent;
  border: none;
  padding: 15px 18px;
  font-family: inherit;
  font-size: 14.5px;
  font-weight: 600;
  color: var(--text);
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  transition: background 0.14s var(--ease);
}

.faq-trigger:hover {
  background: var(--surface-muted);
}

.faq-chevron {
  width: 18px;
  height: 18px;
  color: var(--muted);
  flex-shrink: 0;
  transition: transform 0.18s var(--ease);
}

.faq-item.open .faq-chevron {
  transform: rotate(180deg);
  color: var(--accent-text);
}

.faq-panel {
  display: none;
  padding: 0 18px 16px;
  font-size: 14px;
  color: var(--text-2);
  line-height: 1.68;
}

.faq-item.open .faq-panel {
  display: block;
}

/* Search Empty State */
.empty-search {
  display: none;
  padding: 40px 24px;
  text-align: center;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
}

.empty-search.visible {
  display: block;
}

.empty-search h3 {
  margin: 0 0 6px;
  font-size: 17px;
  color: var(--text);
}

.empty-search p {
  margin: 0 0 16px;
  font-size: 14px;
  color: var(--muted);
}

/* Footer */
.manual-footer {
  padding-top: 20px;
  border-top: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
  font-size: 13px;
  color: var(--muted);
}

/* Responsive */
@media (max-width: 1080px) {
  .shell {
    grid-template-columns: 1fr;
    gap: 24px;
    padding: 20px 18px 56px;
  }
  .sidebar {
    position: static;
    max-height: none;
    padding-right: 0;
  }
  .topbar-nav {
    display: none;
  }
  .quick-strip {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .flow-grid,
  .flow-grid.is-four {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 640px) {
  .topbar-inner {
    padding: 0 16px;
    height: 58px;
    gap: 14px;
  }
  .brand-main-name {
    font-size: 15px;
  }
  .brand-main-ver {
    font-size: 13.5px;
  }
  .hero,
  .chapter {
    padding: 22px 18px;
  }
  .two-col,
  .flow-grid,
  .flow-grid.is-four,
  .quick-strip,
  .mock-exam-summary,
  .mock-exam-stats {
    grid-template-columns: 1fr;
  }
  .role-switcher-hero {
    display: grid;
    width: 100%;
  }
}

@media (prefers-reduced-motion: reduce) {
  html {
    scroll-behavior: auto;
  }
  *, *::before, *::after {
    transition-duration: 0.001ms !important;
  }
}

/* Print / Save to PDF Stylesheet (Always crisp A4 Light Mode) */
@media print {
  @page {
    size: A4 portrait;
    margin: 14mm 14mm 16mm 14mm;
  }
  * {
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
  }
  html, html.dark, body {
    background: #ffffff !important;
    background-image: none !important;
    color: #0f172a !important;
    font-size: 10.5pt;
    line-height: 1.55;
  }
  .read-progress,
  .topbar,
  .sidebar,
  .role-switcher-hero,
  .faq-toolbar,
  .empty-search,
  .no-print {
    display: none !important;
  }
  .shell {
    display: block;
    max-width: none;
    padding: 0;
  }
  .content {
    max-width: none;
    gap: 16px;
  }
  .hero,
  .chapter {
    box-shadow: none !important;
    border-color: #cbd5e1 !important;
    background: #ffffff !important;
    color: #0f172a !important;
    padding: 16px 18px;
  }
  .hero h1, .chapter-head h2, h3.sub-title, .step-body strong, .spec-block h4, .data-table th, .quick-stat-val {
    color: #0f172a !important;
  }
  .hero-lead, .chapter-desc, .step-body p, .spec-block p, .data-table td, .faq-panel {
    color: #334155 !important;
  }
  .chapter.role-hidden {
    display: none !important;
  }
  .chapter.search-hidden:not(.role-hidden) {
    display: flex !important;
  }
  .chapter-head,
  .ui-frame,
  .note-box,
  .spec-block,
  .step-item,
  .faq-item {
    page-break-inside: avoid;
    break-inside: avoid;
  }
  .faq-item:not(.role-hidden) .faq-panel {
    display: block !important;
  }
  .faq-chevron {
    display: none !important;
  }
}
</style>
</head>
<body>
<div class="read-progress" id="readProgress" aria-hidden="true"></div>

<header class="topbar">
  <div class="topbar-inner">
    <a class="topbar-brand" id="manualBrandHomeLink" href="index.php" title="กลับสู่หน้าหลัก <?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?>">
      <span class="topbar-logo">
        <img id="manualBrandLogoImg" src="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" alt="<?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?>" referrerpolicy="no-referrer" onerror="this.style.display='none';this.parentNode.textContent='U';" />
      </span>
      <span id="manualBrandTopRow" class="brand-top-row"><?php echo cs2_render_brand_top_row_html($main_site_title, 'brand-'); ?></span>
    </a>

    <nav class="topbar-nav" id="topbarNav" aria-label="หมวดลัดคู่มือ">
      <a href="#ch-u1" data-nav-role="user">สิทธิ์ User</a>
      <a href="#ch-u3" data-nav-role="user">จัดการพนักงาน</a>
      <a href="#ch-u5" data-nav-role="user">ระบบสอบ Moodle</a>
      <a href="#ch-u6" data-nav-role="user">ลบประวัติการสอบ</a>
      <a href="#ch-faq" data-nav-role="both">แก้ปัญหา (FAQ)</a>

      <a href="#ch-v1" data-nav-role="viewer" style="display:none;">สิทธิ์ Viewer</a>
      <a href="#ch-v2" data-nav-role="viewer" style="display:none;">Dashboard</a>
      <a href="#ch-v3" data-nav-role="viewer" style="display:none;">ค้นหาพนักงาน</a>
      <a href="#ch-v5" data-nav-role="viewer" style="display:none;">เข้าสอบ Moodle</a>
    </nav>

    <button type="button" class="btn-primary" id="printManualBtn">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
      <span>พิมพ์ / บันทึก PDF</span>
    </button>
  </div>
</header>

<div class="shell" id="top">
  <aside class="sidebar" aria-label="สารบัญและเครื่องมือค้นหา">
    <div class="sidebar-tools">
      <div class="role-switcher" role="tablist" aria-label="เลือกระดับสิทธิ์คู่มือ">
        <button type="button" class="role-btn is-active" data-role-target="user" role="tab" aria-selected="true">ระดับ User</button>
        <button type="button" class="role-btn" data-role-target="viewer" role="tab" aria-selected="false">ระดับ Viewer</button>
      </div>

      <div class="search-wrap">
        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="manualSearch" class="search-input" placeholder="ค้นหาในคู่มือ (กด / เพื่อพิมพ์)..." autocomplete="off" />
        <button type="button" id="manualSearchClear" class="search-clear" aria-label="ล้างคำค้นหา">&times;</button>
      </div>
      <div id="searchStatus" class="search-status" aria-live="polite"></div>

      <div class="sidebar-actions">
        <a href="index.php" class="btn-secondary">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
          <span>กลับสู่ระบบหลัก</span>
        </a>
        <button type="button" id="themeToggleBtn" class="btn-secondary">
          <span id="themeToggleLabel">โหมดมืด</span>
        </button>
      </div>
    </div>

    <div class="toc-group">
      <p class="toc-heading" id="tocHeading">สารบัญระดับ User (8 บท)</p>
      <ul class="toc-list" id="tocList">
        <!-- User TOC -->
        <li data-toc-role="user"><a class="toc-link active" href="#ch-u1"><span class="toc-num">01</span><span>ภาพรวมและสิทธิ์ระดับ User</span></a></li>
        <li data-toc-role="user"><a class="toc-link" href="#ch-u2"><span class="toc-num">02</span><span>การใช้งานหน้า Dashboard</span></a></li>
        <li data-toc-role="user"><a class="toc-link" href="#ch-u3"><span class="toc-num">03</span><span>จัดการพนักงาน (Employees)</span></a></li>
        <li data-toc-role="user"><a class="toc-link" href="#ch-u4"><span class="toc-num">04</span><span>ใบรับรองใกล้หมดอายุ (Expire)</span></a></li>
        <li data-toc-role="user"><a class="toc-link" href="#ch-u5"><span class="toc-num">05</span><span>ระบบตรวจผลสอบ UTL e-Learning</span></a></li>
        <li data-toc-role="user"><a class="toc-link" href="#ch-u6"><span class="toc-num">06</span><span>ลบประวัติการสอบ (Attempt Cleaner)</span></a></li>
        <li data-toc-role="user"><a class="toc-link" href="#ch-u7"><span class="toc-num">07</span><span>Log View, Users และฐานข้อมูลบริษัท</span></a></li>
        <li data-toc-role="user"><a class="toc-link" href="#ch-faq"><span class="toc-num">08</span><span>คำถามที่พบบ่อยและการแก้ปัญหา</span></a></li>

        <!-- Viewer TOC -->
        <li data-toc-role="viewer" style="display:none;"><a class="toc-link" href="#ch-v1"><span class="toc-num">01</span><span>ภาพรวมและขอบเขตสิทธิ์ Viewer</span></a></li>
        <li data-toc-role="viewer" style="display:none;"><a class="toc-link" href="#ch-v2"><span class="toc-num">02</span><span>การดูสถิติหน้า Dashboard</span></a></li>
        <li data-toc-role="viewer" style="display:none;"><a class="toc-link" href="#ch-v3"><span class="toc-num">03</span><span>ค้นหาพนักงานและส่งออกรายงาน</span></a></li>
        <li data-toc-role="viewer" style="display:none;"><a class="toc-link" href="#ch-v4"><span class="toc-num">04</span><span>เช็กวันหมดอายุและกดเข้าสอบ</span></a></li>
        <li data-toc-role="viewer" style="display:none;"><a class="toc-link" href="#ch-v5"><span class="toc-num">05</span><span>เข้าสอบและดูผลใน UTL e-Learning</span></a></li>
        <li data-toc-role="viewer" style="display:none;"><a class="toc-link" href="#ch-faq"><span class="toc-num">06</span><span>คำถามที่พบบ่อยสำหรับ Viewer</span></a></li>
      </ul>
    </div>
  </aside>

  <main class="content" id="manualContent">
    <!-- Hero Cover -->
    <section class="hero">
      <div class="hero-meta">
        <span>UTAC THAI LIMITED · TECH TRAINER PORTAL</span>
        <span aria-hidden="true">·</span>
        <span>ระดับสิทธิ์ที่กำลังเปิดอ่าน: <strong id="heroRoleMeta">User (ผู้ใช้งาน)</strong></span>
        <span aria-hidden="true">·</span>
        <span>รองรับพิมพ์ / PDF ขนาด A4</span>
      </div>

      <div class="role-switcher-hero no-print" role="tablist" aria-label="สลับโหมดคู่มือระหว่างระดับ User และ Viewer">
        <button type="button" class="role-btn is-active" data-role-target="user" role="tab" aria-selected="true">คู่มือระดับ User (ผู้ใช้งาน)</button>
        <button type="button" class="role-btn" data-role-target="viewer" role="tab" aria-selected="false">คู่มือระดับ Viewer (ผู้ดูข้อมูล)</button>
      </div>

      <h1 id="heroTitle">คู่มือการใช้งาน <span data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span> สำหรับระดับ User</h1>
      <p class="hero-lead" id="heroLead">
        สรุปขั้นตอนการทำงานแบบเข้าใจง่ายสำหรับผู้ใช้งานระดับ <strong>User</strong> ครอบคลุมตั้งแต่การติดตามสถิติ Dashboard การจัดการข้อมูลพนักงาน การส่งเข้าสอบและซิงค์ผลใน Moodle ไปจนถึงการลบประวัติการสอบใน Attempt Cleaner และการอัปเดตวันหมดอายุใบรับรอง
      </p>

      <div class="quick-strip" id="heroQuickStrip">
        <div class="quick-stat">
          <div class="quick-stat-val" id="qStat1Val">6 หน้าหลัก</div>
          <div class="quick-stat-label" id="qStat1Lbl">Dashboard, Employees, Expire, Log View, Users และ Company Employees</div>
        </div>
        <div class="quick-stat">
          <div class="quick-stat-val" id="qStat2Val">100% ผ่านเกณฑ์</div>
          <div class="quick-stat-label" id="qStat2Lbl">ตัดสินจากคะแนนสอบครั้งล่าสุดในระบบ UTL e-Learning (Moodle)</div>
        </div>
        <div class="quick-stat">
          <div class="quick-stat-val" id="qStat3Val">ย้อนหลัง 5 เดือน</div>
          <div class="quick-stat-label" id="qStat3Lbl">ดึงเฉพาะประวัติสอบภายใน 5 เดือนล่าสุด หากเก่ากว่าจะแสดง "ยังไม่สอบ"</div>
        </div>
        <div class="quick-stat">
          <div class="quick-stat-val" id="qStat4Val">Light / Dark ส่วนตัว</div>
          <div class="quick-stat-label" id="qStat4Lbl">จดจำโหมดสีแยกตามแต่ละบัญชีผู้ใช้ (บัญชีใหม่เริ่มต้นเป็นโหมดสว่าง)</div>
        </div>
      </div>
    </section>

    <div class="empty-search" id="emptySearch">
      <h3>ไม่พบหัวข้อที่ตรงกับคำค้นหา</h3>
      <p>ลองใช้คำค้นที่สั้นลง เช่น "สอบ", "ซิงค์", "5 เดือน", "หมดอายุ", "Viewer" หรือสลับระดับสิทธิ์ด้านบน</p>
      <button type="button" class="btn-secondary" id="resetSearchBtn">ล้างคำค้นหา</button>
    </div>

    <!-- =========================================================
         USER MANUAL CHAPTERS (01 - 07)
         ========================================================= -->

    <!-- User Chapter 1 -->
    <article class="chapter" id="ch-u1" data-chapter-role="user">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 01 · พื้นฐานระบบและขอบเขตสิทธิ์</span>
        <h2>ภาพรวมระบบ การเข้าสู่ระบบ และตารางเทียบสิทธิ์ User vs Viewer</h2>
        <p class="chapter-desc">เข้าใจโครงสร้างหน้าจอ <span data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span> โหมดสีส่วนตัว และการเปรียบเทียบสิทธิ์ที่ใช้งานได้จริง</p>
      </div>

      <div class="ui-frame" aria-label="ตัวอย่างแถบด้านบนและเมนูของระดับ User">
        <div class="ui-frame-bar">
          <span class="ui-frame-title">โครงสร้างแถบหัวเรื่องและเมนูหลัก (ระดับ User)</span>
          <span>เข้าถึงได้ครบ 6 เมนูหลัก + สลับธีม Light / Dark ส่วนตัว</span>
        </div>
        <div class="ui-frame-body">
          <div class="mock-app-header">
            <span class="mock-brand-lockup">
              <span class="mock-brand-orb">U</span>
              <span>Certification <span class="mock-brand-ver">v3.0</span> <span class="mock-brand-ultra">ULTRA</span></span>
            </span>
            <span>[โปรไฟล์] ชื่อผู้ใช้ (ผู้ใช้งาน) · คู่มือใช้งาน · Light / Dark · Logout</span>
          </div>
          <div class="mock-app-tabs">
            <span class="mock-tab is-active">Dashboard</span>
            <span class="mock-tab">Employees</span>
            <span class="mock-tab">Expire</span>
            <span class="mock-tab">Log View</span>
            <span class="mock-tab">User Management</span>
            <span class="mock-tab">Company Employees</span>
          </div>
        </div>
      </div>

      <ol class="steps">
        <li class="step-item">
          <span class="step-num">1</span>
          <div class="step-body">
            <strong>เข้าสู่ระบบและตั้งค่าโหมดสีส่วนตัว (Light / Dark)</strong>
            <p>เปิดเบราว์เซอร์ Google Chrome หรือ Microsoft Edge เข้าสู่ระบบด้วย <strong>Username</strong> และ <strong>Password</strong> ระดับ User มุมขวาบนมีสวิตช์ <strong>Light / Dark</strong> ที่ระบบจะจดจำค่าแยกเฉพาะบัญชีของท่าน (บัญชีใหม่เริ่มต้นที่โหมดสว่างเสมอ)</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">2</span>
          <div class="step-body">
            <strong>ทางลัดคลิกโลโก้กลับหน้า Expiring Certifications</strong>
            <p>ขณะอยู่หน้า <strong>ระบบตรวจผลสอบ (UTL e-Learning)</strong> หรือหน้า <strong>ลบประวัติการสอบ (Attempt Cleaner)</strong> สามารถคลิกที่ <strong>โลโก้วงกลมมุมซ้ายบน</strong> เพื่อกระโดดกลับมาที่แท็บ <strong>Expiring Certifications</strong> ได้ทันทีในคลิกเดียว</p>
          </div>
        </li>
      </ol>

      <h3 class="sub-title">ตารางเปรียบเทียบสิทธิ์การใช้งานจริง (User vs Viewer)</h3>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>หน้าจอ / ฟังก์ชัน</th>
              <th>ระดับ User (ผู้ใช้งาน)</th>
              <th>ระดับ Viewer (ผู้ดูข้อมูล)</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Dashboard</strong></td>
              <td><span class="status-ok">ดู KPI + คลิกเจาะรายชื่อ</span></td>
              <td><span class="status-ok">ดู KPI + คลิกเจาะรายชื่อ</span></td>
            </tr>
            <tr>
              <td><strong>Employees</strong></td>
              <td><span class="status-ok">เพิ่ม / แก้ไข / ซ่อน / Update Data</span></td>
              <td><span class="status-limit">ค้นหาและดูอย่างเดียว</span></td>
            </tr>
            <tr>
              <td><strong>Expiring Certifications</strong></td>
              <td><span class="status-ok">เข้าห้องสอบ + ลบประวัติการสอบ</span></td>
              <td><span class="status-limit">ดูรายการ + กดเข้าห้องสอบ</span></td>
            </tr>
            <tr>
              <td><strong>UTL e-Learning (exam.php)</strong></td>
              <td><span class="status-ok">จัดรายวิชา + บล็อค + ส่งผลระบบหลัก</span></td>
              <td><span class="status-limit">เข้าสอบ + ซิงค์ + ดูผล/พิมพ์</span></td>
            </tr>
            <tr>
              <td><strong>Attempt Cleaner</strong></td>
              <td><span class="status-ok">ค้นหาและเปิดหน้าลบข้อสอบได้</span></td>
              <td><span class="status-no">ไม่มีสิทธิ์ใช้งาน</span></td>
            </tr>
            <tr>
              <td><strong>Log View</strong></td>
              <td><span class="status-limit">ดูและค้นหา (ห้ามลบ Log)</span></td>
              <td><span class="status-limit">ดูและค้นหาอย่างเดียว</span></td>
            </tr>
            <tr>
              <td><strong>User Management</strong></td>
              <td><span class="status-limit">ดูและเพิ่มเฉพาะบัญชี Viewer</span></td>
              <td><span class="status-no">ไม่แสดงเมนู</span></td>
            </tr>
            <tr>
              <td><strong>Company Employees</strong></td>
              <td><span class="status-ok">ค้นหา / Export CSV / Print</span></td>
              <td><span class="status-ok">ค้นหา / Export CSV / Print</span></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="note-box is-info">
        <strong>หมายเหตุเรื่องการตั้งค่าสิทธิ์แบบยืดหยุ่น</strong>
        ผู้ดูแลระบบ (Admin) สามารถปรับเปิดหรือปิดบางเมนูและปุ่มเพิ่มเติมได้ในหน้า "สิทธิ์เมนู" ดังนั้นรายการปุ่มที่ปรากฏบนหน้าจอจริงอาจแตกต่างเล็กน้อยตามนโยบายของแผนก
      </div>
    </article>

    <!-- User Chapter 2 -->
    <article class="chapter" id="ch-u2" data-chapter-role="user">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 02 · ติดตามภาพรวมหน่วยงาน</span>
        <h2>การใช้งานหน้า Dashboard</h2>
        <p class="chapter-desc">ตรวจสอบสุขภาพใบรับรองทั้งองค์กร แยกตาม Site และเจาะดูพนักงานที่ต้องเร่งต่ออายุได้ทันที</p>
      </div>

      <div class="two-col">
        <div class="spec-block">
          <h4>1. การ์ดสถิติ 4 กลุ่มหลัก (KPI Summary)</h4>
          <p>สรุปจำนวนและเปอร์เซ็นต์ของพนักงานทั้งหมด <strong>Total Employees</strong>, ใช้งานปกติ <strong>Active</strong>, ใกล้หมดอายุ <strong>Expiring Soon (&lt;30 วัน)</strong> และหมดอายุแล้ว <strong>Expired</strong> แบบเรียลไทม์</p>
        </div>
        <div class="spec-block">
          <h4>2. คลิกการ์ดเพื่อเปิดรายชื่อทันที</h4>
          <p>คลิกที่การ์ด <strong>Expiring Soon</strong> หรือ <strong>Expired</strong> เพื่อเปิดหน้าต่างสรุปรายชื่อ พร้อมตัวกรองแยกตาม Site (UTL1, UTL2A, UTL2B&amp;3T, UTL3A) และช่วงวันคงเหลือ Critical (0–10 วัน)</p>
        </div>
      </div>

      <div class="note-box is-tip">
        <strong>สูตรทำงานประจำสัปดาห์ที่แนะนำ</strong>
        เปิดหน้า Dashboard ทุกต้นสัปดาห์เพื่อเช็กจำนวน <strong>Critical (0–10 วัน)</strong> และ <strong>Expiring Soon</strong> จากนั้นคลิกไปแท็บ <strong>Expire</strong> เพื่อนัดพนักงานเข้าสอบ Recertify ล่วงหน้าก่อนถึงวันหมดอายุ
      </div>
    </article>

    <!-- User Chapter 3 -->
    <article class="chapter" id="ch-u3" data-chapter-role="user">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 03 · ฐานข้อมูลใบรับรองพนักงาน</span>
        <h2>การจัดการข้อมูลพนักงาน (Employee Management)</h2>
        <p class="chapter-desc">เพิ่ม แก้ไข ซ่อน/กู้คืน ตรวจสอบรายการรออัปเดตวันหมดอายุ และเช็กประวัติการแก้ไขทั้งหมด</p>
      </div>

      <div class="ui-frame" aria-label="แถบเครื่องมือหน้า Employee Management">
        <div class="ui-frame-bar">
          <span class="ui-frame-title">แถบปุ่มเครื่องมือหลัก · Employee Management</span>
          <span>มุมขวาบนของตารางรายชื่อพนักงาน</span>
        </div>
        <div class="ui-frame-body">
          <div class="mock-toolbar">
            <strong>Employee Management</strong>
            <div class="mock-btn-group">
              <span class="mock-btn is-teal">✓ รออัปเดตวันหมดอายุ (N)</span>
              <span class="mock-btn">🕘 ประวัติการแก้ไข</span>
              <span class="mock-btn">Update Data</span>
              <span class="mock-btn is-indigo">+ Add Employee</span>
            </div>
          </div>
        </div>
      </div>

      <ol class="steps">
        <li class="step-item">
          <span class="step-num">1</span>
          <div class="step-body">
            <strong>ค้นหาและกรองหลายเงื่อนไขพร้อมกัน</strong>
            <p>พิมพ์รหัส EN, ชื่อ หรือ Supervisor ในช่อง Search พร้อมเลือกตัวกรองหลายรายการ (Supervisor, Expire Year, Expire Month, Line, Site, Status) ร่วมกันได้ และกด <strong>Clear All</strong> เพื่อล้างทั้งหมด</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">2</span>
          <div class="step-body">
            <strong>เพิ่มพนักงานใหม่ (Add Employee) และแก้ไขข้อมูล</strong>
            <p>กด <strong>Add Employee</strong> แล้วกรอกรหัส EN ระบบจะดึงข้อมูลพื้นฐานและรูปถ่ายพนักงานให้อัตโนมัติ เลือกประเภท Certify (YEAR / AUTO / SECURE ฯลฯ) และกำหนดวันหมดอายุได้ทั้งแบบคำนวณอัตโนมัติหรือกรอกเอง</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">3</span>
          <div class="step-body">
            <strong>ตรวจรับรายการ "รออัปเดตวันหมดอายุ" หลังสอบผ่าน 100%</strong>
            <p>เมื่อมีการส่งผลสอบที่ผ่านครบ 100% จากหน้า UTL e-Learning ตัวเลขบนปุ่ม <strong>รออัปเดตวันหมดอายุ</strong> จะแสดงขึ้น คลิกเข้าไปตรวจผลและกด <strong>อัปเดตวันหมดอายุ</strong> เพื่อต่ออายุใบรับรองได้ทันที รายชื่อจะหายจากคิวอัตโนมัติเมื่ออัปเดตเสร็จ</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">4</span>
          <div class="step-body">
            <strong>ประวัติการแก้ไข, ซ่อน/กู้คืน และ Update Data</strong>
            <p>กด <strong>ประวัติการแก้ไข</strong> เพื่อดูบันทึกการเปลี่ยนแปลงย้อนหลัง ติ๊ก <strong>Show Hidden</strong> เพื่อดูและกู้คืนรายการที่ซ่อนไว้ และกด <strong>Update Data</strong> เพื่อซิงค์ข้อมูลล่าสุดกับฐานข้อมูลกลาง</p>
          </div>
        </li>
      </ol>
    </article>

    <!-- User Chapter 4 -->
    <article class="chapter" id="ch-u4" data-chapter-role="user">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 04 · ศูนย์รวมการติดตามและส่งสอบ</span>
        <h2>ใบรับรองใกล้หมดอายุ (Expiring Certifications)</h2>
        <p class="chapter-desc">คัดกรองพนักงานตามช่วงวันหมดอายุ ดูสถานะการสอบ และเข้าสู่ระบบห้องสอบหรือหน้าลบประวัติได้ในคลิกเดียว</p>
      </div>

      <div class="ui-frame" aria-label="แถบเครื่องมือหน้า Expiring Certifications">
        <div class="ui-frame-bar">
          <span class="ui-frame-title">ส่วนหัวของหน้า Expiring Certifications</span>
          <span>ทางลัดเข้าสู่ระบบสอบ UTL e-Learning และ Attempt Cleaner</span>
        </div>
        <div class="ui-frame-body">
          <div class="mock-toolbar">
            <strong>Expiring Certifications</strong>
            <div class="mock-btn-group">
              <span class="mock-btn is-green">เข้าสู่ห้องสอบ</span>
              <span class="mock-btn is-red">ลบประวัติการสอบ</span>
            </div>
          </div>
        </div>
      </div>

      <div class="two-col">
        <div class="spec-block">
          <h4>กรองช่วงเวลา (Days Range)</h4>
          <p>เลือกดูได้ 5 ระยะ: <strong>All</strong>, <strong>Next 30 days</strong>, <strong>Next 60 days</strong>, <strong>Next 90 days</strong> และ <strong>Expired</strong> (หมดอายุแล้ว) ใช้งานร่วมกับตัวกรอง Supervisor และ Expire Year ได้ทันที</p>
        </div>
        <div class="spec-block">
          <h4>คอลัมน์ Exam ในตาราง</h4>
          <p>แสดงความคืบหน้าการสอบของพนักงานแต่ละคนแบบชัดเจน พร้อมปุ่มลัดเปิดตรวจสอบรายวิชาที่ต้องสอบในรอบนั้น</p>
        </div>
        <div class="spec-block">
          <h4>ปุ่ม "เข้าสู่ห้องสอบ" (สีเขียว)</h4>
          <p>นำทางไปล็อกอิน Moodle แล้วส่วนเสริม <strong>UTL Moodle Exam Redirect (v2.13.0)</strong> จะดึงผลสอบและเปิดหน้า <strong>UTL e-Learning</strong> ให้อัตโนมัติ</p>
        </div>
        <div class="spec-block">
          <h4>ปุ่ม "ลบประวัติการสอบ" (สีแดง)</h4>
          <p>ลิงก์ล็อกอิน Moodle แล้วพาเข้าหน้า <strong>Attempt Cleaner</strong> เพื่อค้นหาและลบประวัติการสอบที่ไม่ผ่านหรือรอบสอบเก่า</p>
        </div>
      </div>
    </article>

    <!-- User Chapter 5 -->
    <article class="chapter" id="ch-u5" data-chapter-role="user">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 05 · หัวใจหลักของการสอบ Recertify</span>
        <h2>ระบบตรวจสอบสถานะและการสอบพนักงาน (UTL e-Learning)</h2>
        <p class="chapter-desc">ขั้นตอนครบวงจรตั้งแต่ล็อกอิน Moodle ตรวจความคืบหน้า จัดรายวิชา ซิงค์คะแนนใหม่ ไปจนถึงส่งผลกลับระบบหลัก</p>
      </div>

      <h3 class="sub-title">ลำดับขั้นตอน 5 ขั้นตอนจบครบในหน้าเดียว</h3>
      <div class="flow-grid" aria-label="ลำดับขั้นตอนการสอบและอัปเดตผล">
        <div class="flow-node">
          <span class="flow-step-idx">STEP 01</span>
          <strong>กดเข้าสู่ห้องสอบ</strong>
          <span>กดปุ่มสีเขียวจากหน้า Expire แล้วล็อกอิน Moodle</span>
        </div>
        <div class="flow-node">
          <span class="flow-step-idx">STEP 02</span>
          <strong>ดูวงแหวนความคืบหน้า</strong>
          <span>ระบบดึงผลสอบย้อนหลัง 5 เดือนมาแสดงอัตโนมัติ</span>
        </div>
        <div class="flow-node">
          <span class="flow-step-idx">STEP 03</span>
          <strong>เข้าทำข้อสอบ</strong>
          <span>กดปุ่มเข้าสอบ / สอบซ่อม ในวิชาที่ยังไม่ผ่าน 100%</span>
        </div>
        <div class="flow-node">
          <span class="flow-step-idx">STEP 04</span>
          <strong>ซิงค์ผลอัตโนมัติ</strong>
          <span>ส่งคำตอบใน Moodle แล้วหน้าผลสอบจะอัปเดตทันที</span>
        </div>
        <div class="flow-node">
          <span class="flow-step-idx">STEP 05</span>
          <strong>ส่งผลกลับระบบหลัก</strong>
          <span>กดอัปเดตข้อมูล หรือ อัปเดตการสอบเสร็จสิ้น</span>
        </div>
      </div>

      <div class="ui-frame" aria-label="ตัวอย่างหน้าจอ UTL e-Learning v3.0 Ultra">
        <div class="ui-frame-bar">
          <span class="ui-frame-title">หน้าจอ <span data-cs2-exam-title="1"><?php echo htmlspecialchars($exam_site_title, ENT_QUOTES); ?></span></span>
          <span>คลิกโลโก้มุมซ้ายบนเพื่อกลับหน้า Expiring Certifications ได้ทันที</span>
        </div>
        <div class="ui-frame-body">
          <div class="mock-exam-summary">
            <div class="mock-ring" aria-hidden="true">
              <div class="mock-ring-inner"><span>100%</span></div>
            </div>
            <div class="mock-exam-stats">
              <div class="mock-stat-box"><strong>สอบผ่านแล้ว</strong><span>คะแนนเต็ม 100%</span></div>
              <div class="mock-stat-box"><strong>ไม่ผ่าน</strong><span>ต่ำกว่า 100% · รอสอบซ่อม</span></div>
              <div class="mock-stat-box"><strong>ยังไม่สอบ</strong><span>ไม่มีผลใน 5 เดือนล่าสุด</span></div>
            </div>
          </div>
          <div class="mock-toolbar">
            <span style="font-size:12px;color:var(--muted);">แถบด้านบน:</span>
            <div class="mock-btn-group">
              <span class="mock-btn">พิมพ์</span>
              <span class="mock-btn is-teal">↻ ซิงค์คะแนนใหม่</span>
              <span class="mock-btn is-indigo">ไปที่ Moodle ↗</span>
              <span class="mock-btn">Light / Dark</span>
            </div>
          </div>
          <div class="mock-toolbar" style="padding-top:10px;border-top:1px solid var(--border);">
            <span style="font-size:12px;color:var(--muted);">แถบจัดการ (เฉพาะระดับ User ขึ้นไป):</span>
            <div class="mock-btn-group">
              <span class="mock-btn is-indigo">+ จัดรายวิชา Certify</span>
              <span class="mock-btn">จัดการบล็อค</span>
              <span class="mock-btn is-amber">↻ อัปเดตข้อมูลไประบบหลัก</span>
              <span class="mock-btn is-green">✓ อัปเดตการสอบเสร็จสิ้น</span>
            </div>
          </div>
        </div>
      </div>

      <h3 class="sub-title">เลือกกดปุ่มไหนให้ถูกสถานการณ์? (Cheat Sheet)</h3>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>สถานการณ์</th>
              <th>ปุ่มที่ควรกด</th>
              <th>ผลลัพธ์ที่ได้</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>เพิ่งลบประวัติการสอบใน Moodle หรือผลสอบยังไม่ล่าสุด</td>
              <td><strong>↻ ซิงค์คะแนนใหม่</strong></td>
              <td>ล้างแคชเดิมและดึงผลสอบทั้งหมดจาก Moodle ใหม่ทันที</td>
            </tr>
            <tr>
              <td>ต้องการเพิ่ม/ลดรายวิชาประจำรอบ Certify ของพนักงาน</td>
              <td><strong>+ จัดรายวิชา Certify</strong> / <strong>จัดการบล็อค</strong></td>
              <td>ปรับรายวิชาบังคับของหมวด Certify ที่ใกล้หมดอายุหรือทุกหมวด</td>
            </tr>
            <tr>
              <td>สอบยังไม่ครบทุกวิชา แต่ต้องการบันทึกความคืบหน้ากลับระบบหลัก</td>
              <td><strong>↻ อัปเดตข้อมูลไประบบหลัก</strong></td>
              <td>อัปเดตจำนวนวิชาที่สอบแล้วไปแสดงในหน้าหลักโดยยังไม่ปิดรอบ</td>
            </tr>
            <tr>
              <td>พนักงานสอบผ่านครบ <strong>100% ทุกรายวิชาประจำรอบ</strong></td>
              <td><strong>✓ อัปเดตการสอบเสร็จสิ้น</strong></td>
              <td>ส่งรายชื่อเข้าคิว "รออัปเดตวันหมดอายุ" ในหน้า Employees ทันที</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="note-box is-info">
        <strong>กฎเหล็ก 3 ข้อของการคิดคะแนนในระบบ</strong>
        1) นับเฉพาะผลสอบ <strong>ย้อนหลัง 5 เดือนล่าสุด</strong> (เก่ากว่านั้นจะขึ้น "ยังไม่สอบ") · 2) ยึดคะแนนของ <strong>การสอบครั้งล่าสุด</strong> เป็นเกณฑ์ตัดสิน · 3) ต้องได้ <strong>100% เต็ม</strong> จึงจะผ่านเกณฑ์
      </div>
    </article>

    <!-- User Chapter 6 -->
    <article class="chapter" id="ch-u6" data-chapter-role="user">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 06 · ล้างรอบสอบเก่าและประวัติที่ไม่ผ่าน</span>
        <h2>การลบประวัติการสอบใน Moodle (Attempt Cleaner)</h2>
        <p class="chapter-desc">เครื่องมือแบบ 3 ขั้นตอนแนวตั้ง ช่วยดึงชื่อพนักงาน สแกนหาทุกหน้าใน Moodle และติ๊กเลือกข้อสอบที่ต้องการลบให้อัตโนมัติ</p>
      </div>

      <div class="ui-frame" aria-label="ตัวอย่างหน้าจอ Attempt Cleaner v3.0 Ultra">
        <div class="ui-frame-bar">
          <span class="ui-frame-title"><span data-cs2-cleaner-title="1"><?php echo htmlspecialchars($cleaner_site_title, ENT_QUOTES); ?></span></span>
          <span>คลิกโลโก้มุมซ้ายบนเพื่อกลับหน้า Expiring Certifications</span>
        </div>
        <div class="ui-frame-body">
          <div class="mock-cleaner">
            <div style="font-size:12.5px;color:var(--muted);padding-bottom:8px;border-bottom:1px solid var(--border);">
              <strong style="color:var(--text);">การ์ดพนักงานด้านบน:</strong> พิมพ์รหัส EN ปุ๊บ ดึงรูปถ่าย ชื่อ-นามสกุล แผนก ตำแหน่ง หัวหน้างาน และสถานะ Certify อัตโนมัติ
            </div>
            <div class="mock-cleaner-row">
              <span class="mock-cleaner-dot">1</span>
              <div class="mock-field"><span>รหัสพนักงาน (EN)</span><span class="mono">เช่น 346230</span></div>
            </div>
            <div class="mock-cleaner-row">
              <span class="mock-cleaner-dot">2</span>
              <div class="mock-field"><span>รหัสวิชา (Course Code)</span><span class="mono">เช่น AZ5S1010</span></div>
            </div>
            <div class="mock-cleaner-row">
              <span class="mock-cleaner-dot">3</span>
              <div class="mock-field"><span>ตัวอักษรขึ้นต้น ชื่อ / นามสกุล</span><span class="mono">C / W (เติมอัตโนมัติ)</span></div>
            </div>
            <div style="font-size:12.5px;color:var(--text-2);">
              สวิตช์ป้องกันพลาด: <strong>เลือกเฉพาะข้อสอบที่ได้คะแนนไม่เต็ม</strong> (แนะนำให้เปิดไว้เสมอ)
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;">
              <span class="mock-btn">รีเซ็ต</span>
              <span class="mock-btn is-red">ไปหน้าลบข้อสอบ ↗</span>
            </div>
          </div>
        </div>
      </div>

      <ol class="steps">
        <li class="step-item">
          <span class="step-num">1</span>
          <div class="step-body">
            <strong>ขั้นที่ 1 — กรอกรหัสพนักงาน (EN)</strong>
            <p>พิมพ์รหัสพนักงาน 6 หลัก ระบบจะแสดงข้อมูลพนักงานด้านบนและเติมตัวอักษรขึ้นต้น ชื่อ/นามสกุล ในขั้นที่ 3 ให้อัตโนมัติ</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">2</span>
          <div class="step-body">
            <strong>ขั้นที่ 2 — เลือกหรือพิมพ์รหัสวิชา (Course Code)</strong>
            <p>พิมพ์รหัสวิชาหรือเลือกจากรายการแนะนำ เช่น <span class="mono">AZ5S1010</span>, <span class="mono">AZCL1010</span> แล้วตรวจสอบชื่อวิชาที่แสดง</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">3</span>
          <div class="step-body">
            <strong>ขั้นที่ 3 — เปิดสวิตช์ "เฉพาะข้อสอบที่ได้คะแนนไม่เต็ม" แล้วกดไปหน้าลบข้อสอบ</strong>
            <p>ระบบจะเปิดหน้า Report ใน Moodle และสแกนติ๊กเลือกข้อสอบที่ไม่ผ่านให้ครบทุกหน้าโดยอัตโนมัติ เมื่อยืนยันลบใน Moodle เสร็จแล้ว ให้กลับไปกด <strong>ซิงค์คะแนนใหม่</strong> ที่หน้าตรวจผลสอบทันที</p>
          </div>
        </li>
      </ol>

      <div class="note-box is-warn">
        <strong>ข้อควรระวังเรื่องรหัสผ่าน</strong>
        หากระบบขึ้นปุ่มให้เข้าสู่ระบบหลัก ให้กรอกเฉพาะบัญชีของ <span data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span> เท่านั้น ห้ามนำรหัสผ่าน Moodle มากรอกแทน
      </div>
    </article>

    <!-- User Chapter 7 -->
    <article class="chapter" id="ch-u7" data-chapter-role="user">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 07 · เมนูสนับสนุนงานประจำวัน</span>
        <h2>Log View, User Management และ Company Employees</h2>
        <p class="chapter-desc">ตรวจสอบย้อนหลังประวัติการใช้งาน สร้างบัญชีระดับ Viewer และค้นหาข้อมูลพนักงานบริษัททั้งหมด</p>
      </div>

      <div class="two-col">
        <div class="spec-block">
          <h4>Log View (ประวัติการใช้งานระบบ)</h4>
          <p>ค้นหาและตรวจสอบบันทึกการเพิ่ม แก้ไข หรืออัปเดตข้อมูลพร้อมชื่อผู้ทำรายการและเวลา ระดับ User สามารถอ่านและค้นหาได้อย่างเดียว (การลบ Log สงวนสิทธิ์เฉพาะ Admin)</p>
        </div>
        <div class="spec-block">
          <h4>User Management (สร้างบัญชี Viewer)</h4>
          <p>ระดับ User สามารถดูรายชื่อและกด <strong>Add User</strong> เพื่อสร้างบัญชีระดับ <strong>Viewer</strong> ให้พนักงานหรือหัวหน้างานใช้ดูข้อมูล/เข้าสอบได้ (ไม่สามารถสร้างหรือแก้ไขบัญชี User / Editor / Admin)</p>
        </div>
      </div>

      <h3 class="sub-title">การใช้งานหน้า Company Employees (Current Employee List)</h3>
      <ol class="steps">
        <li class="step-item">
          <span class="step-num">1</span>
          <div class="step-body">
            <strong>ค้นหาพนักงานบริษัทจากหลายตัวกรอง</strong>
            <p>กรองได้ทั้งจาก <strong>EN / ชื่อพนักงาน</strong>, <strong>Sup Code</strong> (เลือกได้หลายรายการ), ตำแหน่ง, แผนก และกลุ่มงาน</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">2</span>
          <div class="step-body">
            <strong>ขยายดูรูปถ่าย, Export CSV และ Print รายงาน</strong>
            <p>คลิกที่รูปพนักงานเพื่อขยายดูขนาดเต็ม และกด <strong>Export CSV</strong> เพื่อนำไฟล์ไปเปิดใน Excel หรือกด <strong>Print</strong> เพื่อสั่งพิมพ์รายงานทันที</p>
          </div>
        </li>
      </ol>
    </article>

    <!-- =========================================================
         VIEWER MANUAL CHAPTERS (01 - 05)
         ========================================================= -->

    <!-- Viewer Chapter 1 -->
    <article class="chapter role-hidden" id="ch-v1" data-chapter-role="viewer">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 01 · พื้นฐานสำหรับระดับ Viewer</span>
        <h2>ภาพรวมระบบและขอบเขตสิทธิ์ผู้ใช้งานระดับ Viewer (ผู้ดูข้อมูล)</h2>
        <p class="chapter-desc">คู่มือฉบับกระชับสำหรับผู้ใช้งานระดับ <strong>Viewer</strong> เพื่อดูข้อมูลใบรับรอง ตรวจสอบวันหมดอายุ และเข้าสอบ Recertify ด้วยตนเองอย่างถูกต้อง</p>
      </div>

      <div class="ui-frame" aria-label="ตัวอย่างแถบด้านบนและเมนูของระดับ Viewer">
        <div class="ui-frame-bar">
          <span class="ui-frame-title">หน้าจอหลักที่ระดับ Viewer มองเห็น</span>
          <span>แสดง 5 เมนูหลัก (ซ่อน User Management และปุ่มแก้ไขข้อมูล)</span>
        </div>
        <div class="ui-frame-body">
          <div class="mock-app-header">
            <span class="mock-brand-lockup">
              <span class="mock-brand-orb">U</span>
              <span>Certification <span class="mock-brand-ver">v3.0</span> <span class="mock-brand-ultra">ULTRA</span></span>
            </span>
            <span>[โปรไฟล์] ชื่อผู้ใช้ (ผู้ดูข้อมูล) · คู่มือใช้งาน · Light / Dark · Logout</span>
          </div>
          <div class="mock-app-tabs">
            <span class="mock-tab is-active">Dashboard</span>
            <span class="mock-tab">Employees</span>
            <span class="mock-tab">Expire</span>
            <span class="mock-tab">Log View</span>
            <span class="mock-tab is-hidden-role">User Management</span>
            <span class="mock-tab">Company Employees</span>
          </div>
        </div>
      </div>

      <h3 class="sub-title">สิ่งที่ระดับ Viewer ทำได้ vs สิ่งที่ถูกจำกัดสิทธิ์</h3>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>เมนู / ความสามารถ</th>
              <th>สิทธิ์ระดับ Viewer</th>
              <th>คำอธิบายแบบเข้าใจง่าย</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Dashboard</strong></td>
              <td><span class="status-ok">ดูและเจาะรายชื่อได้</span></td>
              <td>ดูตัวเลข KPI, กราฟแยกตาม Site และคลิกการ์ด Expiring Soon / Expired เพื่อดูรายชื่อพนักงาน</td>
            </tr>
            <tr>
              <td><strong>Employees</strong></td>
              <td><span class="status-limit">ดูข้อมูลอย่างเดียว</span></td>
              <td>ค้นหา/กรองรายชื่อ ดูรายการรออัปเดตวันหมดอายุ และประวัติการแก้ไขได้ (ไม่มีปุ่มเพิ่ม/แก้ไข/ซ่อน)</td>
            </tr>
            <tr>
              <td><strong>Expiring Certifications</strong></td>
              <td><span class="status-ok">ตรวจวันหมดอายุ + เข้าสอบ</span></td>
              <td>กรองช่วงวันหมดอายุ ดูคอลัมน์ Exam และกดปุ่มสีเขียว <strong>เข้าสู่ห้องสอบ</strong> เพื่อล็อกอิน Moodle ได้</td>
            </tr>
            <tr>
              <td><strong>UTL e-Learning (exam.php)</strong></td>
              <td><span class="status-ok">เข้าสอบ + ซิงค์ + ดูผล/พิมพ์</span></td>
              <td>ทำข้อสอบ ซิงค์คะแนนใหม่ ดูประวัติผลสอบ พิมพ์ Export CSV/JSON และสลับ Light/Dark ได้</td>
            </tr>
            <tr>
              <td><strong>จัดรายวิชา / ส่งผลระบบหลัก / ลบประวัติ</strong></td>
              <td><span class="status-no">สงวนสิทธิ์ระดับ User ขึ้นไป</span></td>
              <td>หากต้องการเพิ่มรายวิชาสอบ ลบประวัติข้อสอบไม่ผ่าน หรืออัปเดตวันหมดอายุ ให้แจ้ง Tech Trainer / หัวหน้างาน</td>
            </tr>
            <tr>
              <td><strong>Log View &amp; Company Employees</strong></td>
              <td><span class="status-ok">ดู ค้นหา Export CSV / Print</span></td>
              <td>ค้นหาพนักงานปัจจุบัน ขยายดูรูปถ่าย Export CSV และพิมพ์รายงานได้เต็มรูปแบบ</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="note-box is-tip">
        <strong>โหมดสว่าง / โหมดมืด (Light / Dark) ส่วนตัว</strong>
        บัญชีระดับ Viewer สามารถกดสลับ <strong>Light / Dark</strong> ที่มุมขวาบนได้ตามความสบายตา ระบบจะจำค่าไว้เฉพาะบัญชีของท่านโดยอัตโนมัติ (เมื่อเข้าใช้งานครั้งแรกจะเริ่มต้นที่โหมดสว่าง)
      </div>
    </article>

    <!-- Viewer Chapter 2 -->
    <article class="chapter role-hidden" id="ch-v2" data-chapter-role="viewer">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 02 · ภาพรวมสถานะใบรับรอง</span>
        <h2>การดูสถิติและติดตามรายชื่อในหน้า Dashboard</h2>
        <p class="chapter-desc">เช็กภาพรวมจำนวนพนักงานที่ใกล้หมดอายุหรือหมดอายุแล้วได้อย่างรวดเร็วภายในไม่กี่วินาที</p>
      </div>

      <div class="two-col">
        <div class="spec-block">
          <h4>ดูภาพรวมผ่านการ์ด KPI และกราฟ Site</h4>
          <p>หน้า Dashboard แสดงจำนวนพนักงานทั้งหมด <strong>Total</strong>, สถานะปกติ <strong>Active</strong>, ใกล้หมดอายุ <strong>Expiring Soon</strong> และหมดอายุ <strong>Expired</strong> พร้อมสัดส่วนแยกตามแต่ละ Site</p>
        </div>
        <div class="spec-block">
          <h4>คลิกการ์ดเพื่อเปิดรายชื่อ Pop-up</h4>
          <p>คลิกที่การ์ด <strong>Expiring Soon</strong> หรือ <strong>Expired</strong> เพื่อดูรายชื่อพนักงานแบบเรียงจากวันคงเหลือน้อยที่สุด พร้อมช่องค้นหาชื่อ/EN และตัวกรอง Site ได้ทันที</p>
        </div>
      </div>
    </article>

    <!-- Viewer Chapter 3 -->
    <article class="chapter role-hidden" id="ch-v3" data-chapter-role="viewer">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 03 · ค้นหาและรายงาน</span>
        <h2>การค้นหาพนักงาน (Employees) และฐานข้อมูลบริษัท (Company Employees)</h2>
        <p class="chapter-desc">วิธีค้นหาข้อมูลพนักงาน ตรวจสอบวันหมดอายุ ดูรูปถ่าย และส่งออกข้อมูลเป็นไฟล์ CSV หรือสั่งพิมพ์</p>
      </div>

      <ol class="steps">
        <li class="step-item">
          <span class="step-num">1</span>
          <div class="step-body">
            <strong>ค้นหาในหน้า Employees (โหมดดูอย่างเดียว)</strong>
            <p>พิมพ์รหัสพนักงาน (EN), ชื่อ หรือชื่อ Supervisor ในช่อง Search หรือเลือกตัวกรองหลายรายการพร้อมกัน (Supervisor, Expire Year, Expire Month, Status) เพื่อดูวันหมดอายุและประเภท Certify ของพนักงานได้อย่างรวดเร็ว</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">2</span>
          <div class="step-body">
            <strong>ตรวจสอบคิว "รออัปเดตวันหมดอายุ" และ "ประวัติการแก้ไข"</strong>
            <p>หากเปิดสิทธิ์ไว้ สามารถคลิกดูได้ว่าพนักงานคนใดสอบผ่านครบ 100% แล้วและกำลังรอเจ้าหน้าที่อัปเดตวันหมดอายุ รวมถึงดูบันทึกการแก้ไขย้อนหลังได้</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">3</span>
          <div class="step-body">
            <strong>ค้นหาและ Export รายงานในหน้า Company Employees</strong>
            <p>ค้นหาพนักงานปัจจุบันของบริษัทด้วย EN, ชื่อ, Sup Code, แผนก หรือตำแหน่ง คลิกที่รูปพนักงานเพื่อขยายดูขนาดใหญ่ และกดปุ่ม <strong>Export CSV</strong> หรือ <strong>Print</strong> เพื่อนำไปใช้งานต่อได้ทันที</p>
          </div>
        </li>
      </ol>
    </article>

    <!-- Viewer Chapter 4 -->
    <article class="chapter role-hidden" id="ch-v4" data-chapter-role="viewer">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 04 · ตรวจรอบสอบและเริ่มเข้าสอบ</span>
        <h2>การเช็กวันหมดอายุและเข้าสู่ห้องสอบ (Expiring Certifications)</h2>
        <p class="chapter-desc">ตรวจสอบรายชื่อที่ถึงรอบสอบ Recertify และกดปุ่มสีเขียวเพื่อเข้าสู่ระบบสอบ Moodle</p>
      </div>

      <div class="ui-frame" aria-label="แถบเครื่องมือหน้า Expiring Certifications สำหรับระดับ Viewer">
        <div class="ui-frame-bar">
          <span class="ui-frame-title">หน้า Expiring Certifications (มุมมองระดับ Viewer)</span>
          <span>แสดงปุ่ม "เข้าสู่ห้องสอบ" สีเขียว (ซ่อนปุ่มลบประวัติการสอบ)</span>
        </div>
        <div class="ui-frame-body">
          <div class="mock-toolbar">
            <strong>Expiring Certifications</strong>
            <div class="mock-btn-group">
              <span class="mock-btn is-green">เข้าสู่ห้องสอบ</span>
            </div>
          </div>
        </div>
      </div>

      <ol class="steps">
        <li class="step-item">
          <span class="step-num">1</span>
          <div class="step-body">
            <strong>กรองช่วงเวลาและค้นหาชื่อหรือ EN ของตนเอง</strong>
            <p>เลือก <strong>Days Range</strong> (เช่น <strong>Next 30 days</strong>, <strong>Next 60 days</strong>, <strong>Next 90 days</strong> หรือ <strong>Expired</strong>) แล้วพิมพ์รหัส EN หรือชื่อในช่องค้นหาเพื่อเช็กวันหมดอายุและคอลัมน์ <strong>Exam</strong></p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">2</span>
          <div class="step-body">
            <strong>กดปุ่ม "เข้าสู่ห้องสอบ" (ปุ่มสีเขียว)</strong>
            <p>ระบบจะพาไปยังหน้าล็อกอินของ <strong>UTL e-Learning (Moodle)</strong> ให้กรอกบัญชี Moodle ของพนักงาน เมื่อล็อกอินสำเร็จจะเข้าสู่หน้าแสดงรายวิชาและผลสอบอัตโนมัติ</p>
          </div>
        </li>
      </ol>
    </article>

    <!-- Viewer Chapter 5 -->
    <article class="chapter role-hidden" id="ch-v5" data-chapter-role="viewer">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 05 · การเข้าสอบและเช็กคะแนน</span>
        <h2>การเข้าสอบและตรวจสอบผลสอบใน UTL e-Learning (โหมด Viewer)</h2>
        <p class="chapter-desc">ทำตาม 4 ขั้นตอนง่ายๆ เพื่อทำข้อสอบ Recertify ให้ผ่าน 100% ครบทุกวิชาและตรวจสอบสถานะของตนเอง</p>
      </div>

      <div class="flow-grid is-four" aria-label="4 ขั้นตอนเข้าสอบสำหรับระดับ Viewer">
        <div class="flow-node">
          <span class="flow-step-idx">STEP 01</span>
          <strong>กดเข้าสู่ห้องสอบ</strong>
          <span>กดปุ่มสีเขียวจากหน้า Expire แล้วล็อกอิน Moodle</span>
        </div>
        <div class="flow-node">
          <span class="flow-step-idx">STEP 02</span>
          <strong>เช็กรายวิชาที่ต้องสอบ</strong>
          <span>ดูวงแหวน % และรายการวิชาประจำรอบที่ขึ้น "ยังไม่สอบ"</span>
        </div>
        <div class="flow-node">
          <span class="flow-step-idx">STEP 03</span>
          <strong>กดเข้าทำข้อสอบ</strong>
          <span>ทำข้อสอบใน Moodle ให้ได้คะแนนเต็ม 100% ทุกวิชา</span>
        </div>
        <div class="flow-node">
          <span class="flow-step-idx">STEP 04</span>
          <strong>ตรวจผล &amp; แจ้งเจ้าหน้าที่</strong>
          <span>กดซิงค์คะแนนใหม่ เช็กครบ 100% แล้วแจ้ง Tech Trainer</span>
        </div>
      </div>

      <div class="ui-frame" aria-label="หน้าจอตรวจผลสอบในโหมด Viewer">
        <div class="ui-frame-bar">
          <span class="ui-frame-title">ปุ่มที่ใช้งานได้ในหน้าตรวจผลสอบ (โหมด Viewer)</span>
          <span>คลิกโลโก้มุมซ้ายบนเพื่อกลับหน้า Expiring Certifications ได้ทันที</span>
        </div>
        <div class="ui-frame-body">
          <div class="mock-exam-summary">
            <div class="mock-ring" aria-hidden="true">
              <div class="mock-ring-inner"><span>100%</span></div>
            </div>
            <div class="mock-exam-stats">
              <div class="mock-stat-box"><strong>สอบผ่านแล้ว</strong><span>ผ่านเกณฑ์ 100%</span></div>
              <div class="mock-stat-box"><strong>ไม่ผ่าน</strong><span>ต้องเข้าสอบซ่อม</span></div>
              <div class="mock-stat-box"><strong>ยังไม่สอบ</strong><span>ยังไม่มีผลใน 5 เดือน</span></div>
            </div>
          </div>
          <div class="mock-toolbar">
            <span style="font-size:12px;color:var(--muted);">ปุ่มควบคุมสำหรับ Viewer:</span>
            <div class="mock-btn-group">
              <span class="mock-btn">พิมพ์</span>
              <span class="mock-btn is-teal">↻ ซิงค์คะแนนใหม่</span>
              <span class="mock-btn is-indigo">ไปที่ Moodle ↗</span>
              <span class="mock-btn">Light / Dark</span>
              <span class="mock-btn">Export CSV</span>
            </div>
          </div>
        </div>
      </div>

      <div class="two-col">
        <div class="spec-block">
          <h4>เกณฑ์ผ่านและช่วงเวลาย้อนหลัง 5 เดือน</h4>
          <p>ระบบดึงเฉพาะผลสอบ <strong>ย้อนหลัง 5 เดือนล่าสุด</strong> และตัดสินจาก <strong>ครั้งล่าสุด</strong> โดยต้องได้คะแนนเต็ม <strong>100%</strong> จึงจะขึ้นสถานะ <span class="status-ok">✓ สอบผ่านแล้ว</span></p>
        </div>
        <div class="spec-block">
          <h4>เมื่อสอบผ่านครบ 100% หรือพบข้อสอบติดล็อก</h4>
          <p>ระดับ Viewer จะไม่เห็นปุ่มจัดรายวิชาหรือปุ่มลบประวัติการสอบ หากสอบครบ 100% แล้ว หรือสอบไม่ผ่านจนต้องล้างรอบสอบ ให้แจ้ง <strong>หัวหน้างาน / Tech Trainer (ระดับ User ขึ้นไป)</strong> ช่วยดำเนินการต่อให้ครับ</p>
        </div>
      </div>
    </article>

    <!-- =========================================================
         SHARED & ROLE-AWARE FAQ CHAPTER
         ========================================================= -->
    <article class="chapter" id="ch-faq" data-chapter-role="both">
      <div class="chapter-head">
        <span class="chapter-kicker" id="faqKicker">บทที่ 08 · การแก้ไขปัญหาเบื้องต้น</span>
        <h2 id="faqTitle">คำถามที่พบบ่อย (FAQ &amp; Troubleshooting)</h2>
        <p class="chapter-desc">รวมคำตอบสำหรับอาการที่พบบ่อยระหว่างใช้งานระบบสอบและการตรวจสอบข้อมูล</p>
      </div>

      <div class="faq-toolbar no-print">
        <span style="font-size:13px;color:var(--muted);">คลิกที่คำถามเพื่อเปิดอ่าน (เมื่อสั่งพิมพ์เป็น PDF ระบบจะกางทุกข้อให้อัตโนมัติ)</span>
        <button type="button" id="toggleAllFaqBtn" class="btn-secondary">เปิดดูทุกข้อ</button>
      </div>

      <div class="faq-list" id="faqList">
        <div class="faq-item open" data-faq-role="both">
          <button type="button" class="faq-trigger" aria-expanded="true">
            <span>ทำข้อสอบใน Moodle เสร็จแล้ว ทำไมหน้าตรวจผลสอบยังไม่เปลี่ยนทันที?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            เมื่อกดยืนยันส่งคำตอบทั้งหมดใน Moodle จนถึงหน้าสรุปคะแนน ส่วนเสริม <strong>UTL Moodle Exam Redirect (v2.13.0)</strong> จะส่งผลกลับมาอัปเดตหน้าเว็บภายในไม่กี่วินาที หากยังไม่เปลี่ยนให้ลองกดปุ่ม <strong>ซิงค์คะแนนใหม่</strong> ที่มุมขวาบนของหน้าตรวจผลสอบ
          </div>
        </div>

        <div class="faq-item" data-faq-role="both">
          <button type="button" class="faq-trigger" aria-expanded="false">
            <span>เคยสอบผ่านวิชานี้มาก่อน แต่ทำไมตอนนี้ขึ้นสถานะ "ยังไม่สอบ"?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            ระบบนับเฉพาะประวัติการสอบย้อนหลังไม่เกิน <strong>5 เดือนล่าสุด</strong> เท่านั้น หากประวัติสอบครั้งก่อนเก่ากว่า 5 เดือน ระบบจะแสดงเป็น <strong>ยังไม่สอบ</strong> เพื่อให้เข้าสอบใหม่ตามรอบ Recertify ปัจจุบัน
          </div>
        </div>

        <div class="faq-item" data-faq-role="user">
          <button type="button" class="faq-trigger" aria-expanded="false">
            <span>ลบประวัติการสอบใน Moodle แล้ว ทำไมหน้าตรวจผลสอบยังโชว์คะแนนเดิมค้างอยู่?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            หลังยืนยันลบ Attempt ใน Moodle เสร็จแล้ว ให้กลับมาหน้า <strong>UTL e-Learning</strong> แล้วกดปุ่ม <strong>ซิงค์คะแนนใหม่</strong> ที่มุมขวาบน ระบบจะล้างแคชเดิมและดึงข้อมูลล่าสุดจาก Moodle มาแสดงแทนทันที
          </div>
        </div>

        <div class="faq-item" data-faq-role="user">
          <button type="button" class="faq-trigger" aria-expanded="false">
            <span>ควรเลือกกดปุ่มไหนระหว่าง "อัปเดตข้อมูลไประบบหลัก" กับ "อัปเดตการสอบเสร็จสิ้น"?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            กด <strong>↻ อัปเดตข้อมูลไประบบหลัก</strong> เมื่อพนักงานยังสอบไม่ครบทุกวิชา (หรือเพิ่งเพิ่มวิชา) แต่อยากให้หน้าหลักอัปเดตความคืบหน้า ส่วนปุ่ม <strong>✓ อัปเดตการสอบเสร็จสิ้น</strong> ใช้เมื่อพนักงานสอบผ่านครบ <strong>100% ทุกรายวิชาประจำรอบ</strong> เพื่อส่งเข้าคิว "รออัปเดตวันหมดอายุ"
          </div>
        </div>

        <div class="faq-item" data-faq-role="viewer">
          <button type="button" class="faq-trigger" aria-expanded="false">
            <span>ทำไมบัญชีระดับ Viewer ไม่เห็นปุ่ม Add/Edit พนักงาน หรือปุ่มลบประวัติการสอบ?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            บัญชีระดับ <strong>Viewer</strong> ถูกออกแบบมาเพื่อดูข้อมูล ตรวจสอบวันหมดอายุ และเข้าสอบ Recertify อย่างปลอดภัยโดยไม่เสี่ยงแก้ไขข้อมูลผิดพลาด หากจำเป็นต้องแก้ไขข้อมูลพนักงาน จัดรายวิชาเพิ่ม หรือลบประวัติการสอบ กรุณาติดต่อเจ้าหน้าที่ Tech Trainer (ระดับ User / Editor / Admin)
          </div>
        </div>

        <div class="faq-item" data-faq-role="viewer">
          <button type="button" class="faq-trigger" aria-expanded="false">
            <span>ระดับ Viewer สอบผ่านครบ 100% ทุกวิชาแล้ว ต้องทำอย่างไรต่อ?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            กดปุ่ม <strong>ซิงค์คะแนนใหม่</strong> เพื่อยืนยันว่าวงแหวนความคืบหน้าแสดง <strong>100%</strong> ครบทุกวิชาประจำรอบ จากนั้นแจ้งหัวหน้างานหรือเจ้าหน้าที่ Tech Trainer เพื่อตรวจสอบและอัปเดตวันหมดอายุใบรับรองในระบบหลักให้ครับ (สามารถกดปุ่ม <strong>พิมพ์</strong> หรือ <strong>Export CSV</strong> เก็บไว้เป็นหลักฐานได้)
          </div>
        </div>

        <div class="faq-item" data-faq-role="both">
          <button type="button" class="faq-trigger" aria-expanded="false">
            <span>การสลับโหมด Light / Dark มีผลกับผู้ใช้งานคนอื่นหรือไม่?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            ไม่มีผลกับผู้อื่นครับ ระบบจะจดจำโหมดสี <strong>แยกตามแต่ละบัญชีผู้ใช้</strong> โดยอัตโนมัติ และหากมีผู้ใช้งานใหม่เข้าสู่ระบบครั้งแรก ระบบจะตั้งค่าเริ่มต้นเป็น <strong>โหมดสว่าง (Light Mode)</strong> เสมอ
          </div>
        </div>

        <div class="faq-item" data-faq-role="both">
          <button type="button" class="faq-trigger" aria-expanded="false">
            <span>ต้องการบันทึกคู่มือนี้เป็นไฟล์ PDF หรือพิมพ์แจกพนักงาน ทำอย่างไร?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            เลือกระดับสิทธิ์ที่ต้องการ (<strong>ระดับ User</strong> หรือ <strong>ระดับ Viewer</strong>) แล้วกดปุ่ม <strong>พิมพ์ / บันทึก PDF</strong> ที่มุมขวาบน (หรือกด <strong>Ctrl + P</strong>) เลือกปลายทางเป็น <strong>Save as PDF</strong> ระบบจะจัดหน้าเป็นโหมดสว่างขนาด A4 พร้อมกางหัวข้อ FAQ ของระดับนั้นให้อัตโนมัติ
          </div>
        </div>
      </div>
    </article>

    <footer class="manual-footer">
      <span id="footerLabel"><span data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span> · คู่มือผู้ใช้งานระดับ <strong id="footerRoleName">User</strong></span>
      <span>UTAC THAI LIMITED · TECH TRAINER PORTAL</span>
    </footer>
  </main>
</div>

<script>
(function () {
  var THEME_KEY = 'cs2_manual_theme';
  var SITE_TITLES_KEY = 'cs2_site_titles_v1';
  var htmlEl = document.documentElement;
  var themeBtn = document.getElementById('themeToggleBtn');
  var themeLabel = document.getElementById('themeToggleLabel');
  var printBtn = document.getElementById('printManualBtn');
  var searchInput = document.getElementById('manualSearch');
  var searchClear = document.getElementById('manualSearchClear');
  var searchStatus = document.getElementById('searchStatus');
  var resetSearchBtn = document.getElementById('resetSearchBtn');
  var emptySearch = document.getElementById('emptySearch');
  var progressBar = document.getElementById('readProgress');
  var toggleAllFaqBtn = document.getElementById('toggleAllFaqBtn');

  var chapters = Array.prototype.slice.call(document.querySelectorAll('.chapter'));
  var tocItems = Array.prototype.slice.call(document.querySelectorAll('#tocList li'));
  var tocLinks = Array.prototype.slice.call(document.querySelectorAll('.toc-link'));
  var navLinks = Array.prototype.slice.call(document.querySelectorAll('#topbarNav a'));
  var faqItems = Array.prototype.slice.call(document.querySelectorAll('.faq-item'));
  var roleBtns = Array.prototype.slice.call(document.querySelectorAll('.role-btn[data-role-target]'));

  var currentRole = (htmlEl.getAttribute('data-manual-role') === 'viewer') ? 'viewer' : 'user';
  var currentMainTitle = '<?php echo str_replace(array("\\", "'", "\r", "\n", "</"), array("\\\\", "\\'", "", "", "<\\/"), (string)$main_site_title); ?>';

  var ROLE_COPY = {
    user: {
      meta: 'User (ผู้ใช้งาน)',
      footerRole: 'User',
      tocHeading: 'สารบัญระดับ User (8 บท)',
      faqKicker: 'บทที่ 08 · การแก้ไขปัญหาเบื้องต้น',
      faqTitle: 'คำถามที่พบบ่อยสำหรับระดับ User (FAQ)',
      titleSuffix: 'สำหรับระดับ User',
      lead: 'สรุปขั้นตอนการทำงานแบบเข้าใจง่ายสำหรับผู้ใช้งานระดับ <strong>User</strong> ครอบคลุมตั้งแต่การติดตามสถิติ Dashboard การจัดการข้อมูลพนักงาน การส่งเข้าสอบและซิงค์ผลใน Moodle ไปจนถึงการลบประวัติการสอบใน Attempt Cleaner และการอัปเดตวันหมดอายุใบรับรอง',
      stats: [
        ['6 หน้าหลัก', 'Dashboard, Employees, Expire, Log View, Users และ Company Employees'],
        ['100% ผ่านเกณฑ์', 'ตัดสินจากคะแนนสอบครั้งล่าสุดในระบบ UTL e-Learning (Moodle)'],
        ['ย้อนหลัง 5 เดือน', 'ดึงเฉพาะประวัติสอบภายใน 5 เดือนล่าสุด หากเก่ากว่าจะแสดง "ยังไม่สอบ"'],
        ['Light / Dark ส่วนตัว', 'จดจำโหมดสีแยกตามแต่ละบัญชีผู้ใช้ (บัญชีใหม่เริ่มต้นเป็นโหมดสว่าง)']
      ]
    },
    viewer: {
      meta: 'Viewer (ผู้ดูข้อมูล)',
      footerRole: 'Viewer',
      tocHeading: 'สารบัญระดับ Viewer (6 บท)',
      faqKicker: 'บทที่ 06 · การแก้ไขปัญหาเบื้องต้น',
      faqTitle: 'คำถามที่พบบ่อยสำหรับระดับ Viewer (FAQ)',
      titleSuffix: 'สำหรับระดับ Viewer',
      lead: 'คู่มือฉบับเข้าใจง่ายสำหรับผู้ใช้งานระดับ <strong>Viewer</strong> ครอบคลุมการดูภาพรวมสถิติใน Dashboard การค้นหาข้อมูลพนักงานและส่งออกรายงาน CSV/Print การตรวจสอบวันหมดอายุ และการเข้าทำข้อสอบ Recertify ใน UTL e-Learning ด้วยตนเอง',
      stats: [
        ['5 หน้าหลัก', 'Dashboard, Employees, Expire, Log View และ Company Employees'],
        ['โหมดดู + เข้าสอบ', 'ดูข้อมูลและเข้าสอบใน Moodle ได้อย่างปลอดภัยโดยไม่เสี่ยงแก้ไขข้อมูลพลาด'],
        ['100% · ย้อนหลัง 5 เดือน', 'ผ่านเกณฑ์ที่คะแนนเต็ม 100% โดยนับเฉพาะผลสอบภายใน 5 เดือนล่าสุด'],
        ['Light / Dark ส่วนตัว', 'สลับโหมดสว่าง/มืดได้ตามความถนัด ระบบจดจำแยกเฉพาะบัญชีของท่าน']
      ]
    }
  };

  function renderBrandTopRow(rawTitle) {
    var topRow = document.getElementById('manualBrandTopRow');
    if (!topRow) return;
    var clean = String(rawTitle || '').trim() || 'Certification v3.0 Ultra';
    topRow.textContent = '';
    var m = clean.match(/^(.+?)\s+(v?\d+(?:\.\d+)*)(?:\s+(ULTRA|PRO|PLUS|MAX|BETA))?$/i);
    var nSpan = document.createElement('span');
    nSpan.className = 'brand-main-name';
    if (m) {
      nSpan.textContent = m[1].trim();
      topRow.appendChild(nSpan);
      var vSpan = document.createElement('span');
      vSpan.className = 'brand-main-ver';
      vSpan.textContent = m[2].trim();
      topRow.appendChild(vSpan);
      if (m[3]) {
        var bSpan = document.createElement('span');
        bSpan.className = 'brand-ultra-badge';
        bSpan.textContent = m[3].trim().toUpperCase();
        topRow.appendChild(bSpan);
      }
    } else {
      nSpan.textContent = clean;
      topRow.appendChild(nSpan);
    }
  }

  function applyCustomSiteTitles(titlesObj) {
    if (!titlesObj || typeof titlesObj !== 'object') return;
    if (typeof titlesObj.mainTitle === 'string' && titlesObj.mainTitle.trim()) {
      currentMainTitle = titlesObj.mainTitle.trim();
      renderBrandTopRow(currentMainTitle);
      document.querySelectorAll('[data-cs2-main-title="1"]').forEach(function (el) {
        el.textContent = currentMainTitle;
      });
      var homeLink = document.getElementById('manualBrandHomeLink');
      if (homeLink) homeLink.title = 'กลับสู่หน้าหลัก ' + currentMainTitle;
      var logoImg = document.getElementById('manualBrandLogoImg');
      if (logoImg) logoImg.alt = currentMainTitle;
      updateDocumentTitle();
    }
    if (typeof titlesObj.examTitle === 'string' && titlesObj.examTitle.trim()) {
      document.querySelectorAll('[data-cs2-exam-title="1"]').forEach(function (el) {
        el.textContent = titlesObj.examTitle.trim();
      });
    }
    if (typeof titlesObj.cleanerTitle === 'string' && titlesObj.cleanerTitle.trim()) {
      document.querySelectorAll('[data-cs2-cleaner-title="1"]').forEach(function (el) {
        el.textContent = titlesObj.cleanerTitle.trim();
      });
    }
  }

  function updateDocumentTitle() {
    var roleText = currentRole === 'viewer' ? 'ระดับ Viewer' : 'ระดับ User';
    document.title = 'คู่มือการใช้งาน ' + currentMainTitle + ' (' + roleText + ')';
  }

  function applyTheme(mode) {
    var isDark = mode === 'dark';
    htmlEl.classList.toggle('dark', isDark);
    htmlEl.setAttribute('data-theme', isDark ? 'dark' : 'light');
    if (themeLabel) {
      themeLabel.textContent = isDark ? 'โหมดสว่าง' : 'โหมดมืด';
    }
  }

  function readPortalTheme() {
    try {
      var activeUser = localStorage.getItem('cs2_portal_theme_active_user');
      if (activeUser) {
        var userTheme = localStorage.getItem('cs2_portal_theme_u_' + activeUser);
        if (userTheme === 'dark' || userTheme === 'light') return userTheme;
      }
      var manualTheme = localStorage.getItem(THEME_KEY);
      if (manualTheme === 'dark' || manualTheme === 'light') return manualTheme;
    } catch (e) {}
    return 'light';
  }

  applyTheme(readPortalTheme());

  window.addEventListener('storage', function (ev) {
    if (!ev || !ev.key) return;
    if (ev.key === THEME_KEY || ev.key === 'cs2_portal_theme_active_user' || ev.key.indexOf('cs2_portal_theme_u_') === 0) {
      applyTheme(readPortalTheme());
      return;
    }
    if (ev.key === SITE_TITLES_KEY && ev.newValue) {
      try {
        applyCustomSiteTitles(JSON.parse(ev.newValue));
      } catch (e) {}
    }
  });

  if (themeBtn) {
    themeBtn.addEventListener('click', function () {
      var next = htmlEl.classList.contains('dark') ? 'light' : 'dark';
      applyTheme(next);
      try {
        localStorage.setItem(THEME_KEY, next);
        var activeUser = localStorage.getItem('cs2_portal_theme_active_user');
        if (activeUser) localStorage.setItem('cs2_portal_theme_u_' + activeUser, next);
      } catch (e) {}
    });
  }

  if (printBtn) {
    printBtn.addEventListener('click', function () {
      window.print();
    });
  }

  function isVisibleForRole(roleAttr) {
    return roleAttr === 'both' || roleAttr === currentRole;
  }

  function applyRole(role, updateUrl) {
    currentRole = (role === 'viewer') ? 'viewer' : 'user';
    htmlEl.setAttribute('data-manual-role', currentRole);
    var cfg = ROLE_COPY[currentRole];

    roleBtns.forEach(function (btn) {
      var active = btn.getAttribute('data-role-target') === currentRole;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-selected', active ? 'true' : 'false');
    });

    var heroRoleMeta = document.getElementById('heroRoleMeta');
    if (heroRoleMeta) heroRoleMeta.textContent = cfg.meta;
    var heroTitle = document.getElementById('heroTitle');
    if (heroTitle) {
      heroTitle.innerHTML = 'คู่มือการใช้งาน <span data-cs2-main-title="1"></span> ' + cfg.titleSuffix;
      var tSpan = heroTitle.querySelector('[data-cs2-main-title="1"]');
      if (tSpan) tSpan.textContent = currentMainTitle;
    }
    var heroLead = document.getElementById('heroLead');
    if (heroLead) heroLead.innerHTML = cfg.lead;
    var tocHeading = document.getElementById('tocHeading');
    if (tocHeading) tocHeading.textContent = cfg.tocHeading;
    var faqKicker = document.getElementById('faqKicker');
    if (faqKicker) faqKicker.textContent = cfg.faqKicker;
    var faqTitle = document.getElementById('faqTitle');
    if (faqTitle) faqTitle.textContent = cfg.faqTitle;
    var footerRoleName = document.getElementById('footerRoleName');
    if (footerRoleName) footerRoleName.textContent = cfg.footerRole;

    for (var s = 0; s < 4; s++) {
      var valEl = document.getElementById('qStat' + (s + 1) + 'Val');
      var lblEl = document.getElementById('qStat' + (s + 1) + 'Lbl');
      if (valEl) valEl.textContent = cfg.stats[s][0];
      if (lblEl) lblEl.textContent = cfg.stats[s][1];
    }

    chapters.forEach(function (ch) {
      var chRole = ch.getAttribute('data-chapter-role') || 'both';
      ch.classList.toggle('role-hidden', !isVisibleForRole(chRole));
    });

    tocItems.forEach(function (li) {
      var tRole = li.getAttribute('data-toc-role') || 'both';
      li.style.display = isVisibleForRole(tRole) ? '' : 'none';
    });

    navLinks.forEach(function (a) {
      var nRole = a.getAttribute('data-nav-role') || 'both';
      a.style.display = isVisibleForRole(nRole) ? '' : 'none';
    });

    faqItems.forEach(function (item) {
      var fRole = item.getAttribute('data-faq-role') || 'both';
      item.classList.toggle('role-hidden', !isVisibleForRole(fRole));
    });

    updateDocumentTitle();
    updateFaqToggleButton();
    runSearch();
    updateScrollState();

    if (updateUrl && window.history && typeof window.history.replaceState === 'function') {
      try {
        var u = new URL(window.location.href);
        u.searchParams.set('role', currentRole);
        window.history.replaceState(null, '', u.pathname + '?' + u.searchParams.toString() + u.hash);
      } catch (e) {}
    }
  }

  roleBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = btn.getAttribute('data-role-target');
      if (target && target !== currentRole) {
        applyRole(target, true);
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    });
  });

  function getActiveFaqItems() {
    return faqItems.filter(function (item) {
      return !item.classList.contains('role-hidden');
    });
  }

  function updateFaqToggleButton() {
    if (!toggleAllFaqBtn) return;
    var activeFaqs = getActiveFaqItems();
    var allOpen = activeFaqs.length > 0 && activeFaqs.every(function (item) {
      return item.classList.contains('open');
    });
    toggleAllFaqBtn.textContent = allOpen ? 'พับเก็บทุกข้อ' : 'เปิดดูทุกข้อ';
  }

  faqItems.forEach(function (item) {
    var btn = item.querySelector('.faq-trigger');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var willOpen = !item.classList.contains('open');
      item.classList.toggle('open', willOpen);
      btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      updateFaqToggleButton();
    });
  });

  if (toggleAllFaqBtn) {
    toggleAllFaqBtn.addEventListener('click', function () {
      var activeFaqs = getActiveFaqItems();
      var allOpen = activeFaqs.every(function (item) {
        return item.classList.contains('open');
      });
      var target = !allOpen;
      activeFaqs.forEach(function (item) {
        item.classList.toggle('open', target);
        var btn = item.querySelector('.faq-trigger');
        if (btn) btn.setAttribute('aria-expanded', target ? 'true' : 'false');
      });
      updateFaqToggleButton();
    });
  }

  function runSearch() {
    var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    if (searchClear) {
      searchClear.classList.toggle('visible', q.length > 0);
    }
    var activeChapters = chapters.filter(function (ch) {
      return !ch.classList.contains('role-hidden');
    });
    var visibleCount = 0;

    activeChapters.forEach(function (ch) {
      var text = (ch.textContent || '').toLowerCase();
      var match = !q || text.indexOf(q) >= 0;
      ch.classList.toggle('search-hidden', !match);
      if (match) visibleCount += 1;
      tocItems.forEach(function (li) {
        if (!isVisibleForRole(li.getAttribute('data-toc-role') || 'both')) return;
        var a = li.querySelector('a');
        if (a && a.getAttribute('href') === '#' + ch.id) {
          li.style.display = match ? '' : 'none';
        }
      });
    });

    if (q) {
      getActiveFaqItems().forEach(function (item) {
        var matched = (item.textContent || '').toLowerCase().indexOf(q) >= 0;
        if (matched) {
          item.classList.add('open');
          var btn = item.querySelector('.faq-trigger');
          if (btn) btn.setAttribute('aria-expanded', 'true');
        }
      });
      updateFaqToggleButton();
    }

    if (searchStatus) {
      if (q) {
        searchStatus.textContent = 'พบเนื้อหาที่ตรงกัน ' + visibleCount + ' จาก ' + activeChapters.length + ' บท';
        searchStatus.classList.add('visible');
      } else {
        searchStatus.textContent = '';
        searchStatus.classList.remove('visible');
      }
    }
    if (emptySearch) {
      emptySearch.classList.toggle('visible', q.length > 0 && visibleCount === 0);
    }
  }

  if (searchInput) {
    searchInput.addEventListener('input', runSearch);
  }
  if (searchClear) {
    searchClear.addEventListener('click', function () {
      searchInput.value = '';
      runSearch();
      searchInput.focus();
    });
  }
  if (resetSearchBtn) {
    resetSearchBtn.addEventListener('click', function () {
      searchInput.value = '';
      runSearch();
      searchInput.focus();
    });
  }

  document.addEventListener('keydown', function (ev) {
    if (ev.key === '/' && document.activeElement !== searchInput && !ev.ctrlKey && !ev.metaKey && !ev.altKey) {
      var tag = (document.activeElement && document.activeElement.tagName || '').toLowerCase();
      if (tag !== 'input' && tag !== 'textarea' && searchInput) {
        ev.preventDefault();
        searchInput.focus();
      }
    }
  });

  function updateScrollState() {
    var doc = document.documentElement;
    var scrollTop = window.pageYOffset || doc.scrollTop || 0;
    var maxScroll = Math.max(1, doc.scrollHeight - window.innerHeight);
    if (progressBar) {
      progressBar.style.width = Math.min(100, Math.max(0, (scrollTop / maxScroll) * 100)).toFixed(1) + '%';
    }

    var visibleChapters = chapters.filter(function (ch) {
      return !ch.classList.contains('role-hidden') && !ch.classList.contains('search-hidden');
    });
    var activeId = visibleChapters.length ? visibleChapters[0].id : '';
    for (var i = 0; i < visibleChapters.length; i++) {
      var rect = visibleChapters[i].getBoundingClientRect();
      if (rect.top <= 140) {
        activeId = visibleChapters[i].id;
      }
    }
    tocLinks.forEach(function (link) {
      link.classList.toggle('active', link.getAttribute('href') === '#' + activeId);
    });
  }

  window.addEventListener('scroll', updateScrollState, { passive: true });
  window.addEventListener('resize', updateScrollState);

  applyRole(currentRole, false);
})();
</script>
</body>
</html>
