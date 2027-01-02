<?php
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-cache, no-store, must-revalidate');
$default_logo_url = 'https://i.pinimg.com/1200x/aa/0f/2b/aa0f2bd873a441d87e92e4c408031307.jpg';
$logo_file_path = dirname(__FILE__) . '/data/logo.php';
$logo_url = file_exists($logo_file_path) ? ('api.php?action=logo&v=' . @filemtime($logo_file_path)) : $default_logo_url;
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>คู่มือการใช้งาน Certification System 2.0 (สำหรับผู้ใช้งานระดับ User)</title>
<meta name="description" content="คู่มือการใช้งานระบบ Certification System 2.0 ฉบับสมบูรณ์สำหรับผู้ใช้งานระดับ User ครอบคลุมทุกเมนู การสอบ UTL e-Learning และการลบประวัติการสอบ" />
<link rel="icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" />
<style>
:root {
  --bg: #f6f8fb;
  --surface: #ffffff;
  --surface-subtle: #f1f5f9;
  --surface-muted: #f8fafc;
  --border: #e2e8f0;
  --border-strong: #cbd5e1;
  --text: #0f172a;
  --text-2: #334155;
  --muted: #64748b;
  --accent: #3730a3;
  --accent-hover: #312e81;
  --accent-soft: #eef2ff;
  --accent-border: #c7d2fe;
  --accent-text: #3730a3;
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
  --sky: #0284c7;
  --sky-soft: #f0f9ff;
  --sky-border: #bae6fd;
  --sky-text: #075985;
  --header-bg: rgba(255, 255, 255, 0.92);
  --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04);
  --shadow-md: 0 10px 30px -18px rgba(15, 23, 42, 0.16);
  --radius-lg: 14px;
  --radius-md: 10px;
  --radius-sm: 7px;
  --ease: cubic-bezier(0.16, 1, 0.3, 1);
  --font-sans: "IBM Plex Sans Thai", "Leelawadee UI", "Sarabun", "Tahoma", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
  --font-mono: "IBM Plex Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
}

html.dark {
  --bg: #0b1120;
  --surface: #111827;
  --surface-subtle: #1e293b;
  --surface-muted: #0f172a;
  --border: #1f2d42;
  --border-strong: #334155;
  --text: #f1f5f9;
  --text-2: #cbd5e1;
  --muted: #94a3b8;
  --accent: #6366f1;
  --accent-hover: #818cf8;
  --accent-soft: rgba(99, 102, 241, 0.16);
  --accent-border: rgba(129, 140, 248, 0.34);
  --accent-text: #a5b4fc;
  --emerald: #10b981;
  --emerald-soft: rgba(16, 185, 129, 0.14);
  --emerald-border: rgba(52, 211, 153, 0.32);
  --emerald-text: #6ee7b7;
  --amber: #f59e0b;
  --amber-soft: rgba(245, 158, 11, 0.14);
  --amber-border: rgba(251, 191, 36, 0.32);
  --amber-text: #fcd34d;
  --rose: #f43f5e;
  --rose-soft: rgba(244, 63, 94, 0.15);
  --rose-border: rgba(251, 113, 133, 0.34);
  --rose-text: #fda4af;
  --sky: #38bdf8;
  --sky-soft: rgba(56, 189, 248, 0.14);
  --sky-border: rgba(56, 189, 248, 0.3);
  --sky-text: #7dd3fc;
  --header-bg: rgba(11, 17, 32, 0.92);
  --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.3);
  --shadow-md: 0 14px 36px -20px rgba(0, 0, 0, 0.65);
}

*, *::before, *::after {
  box-sizing: border-box;
}

html {
  scroll-behavior: smooth;
  scroll-padding-top: 84px;
}

body {
  margin: 0;
  font-family: var(--font-sans);
  background: var(--bg);
  color: var(--text);
  font-size: 15px;
  line-height: 1.7;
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
  background: var(--accent);
  z-index: 60;
  transition: width 0.08s linear;
}

/* Top Bar (3-zone contract: Brand — 4 nav links — 1 primary CTA) */
.topbar {
  position: sticky;
  top: 0;
  z-index: 40;
  background: var(--header-bg);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-bottom: 1px solid var(--border);
}

.topbar-inner {
  max-width: 1360px;
  margin: 0 auto;
  padding: 0 28px;
  height: 62px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 32px;
}

.topbar-brand {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  color: var(--text);
  font-weight: 700;
  font-size: 15.5px;
  letter-spacing: -0.01em;
  white-space: nowrap;
  flex-shrink: 0;
}

.topbar-logo {
  width: 30px;
  height: 30px;
  border-radius: 8px;
  overflow: hidden;
  border: 1px solid var(--border-strong);
  background: var(--accent);
  color: #ffffff;
  display: grid;
  place-items: center;
  font-size: 13px;
  font-weight: 700;
  flex-shrink: 0;
}

.topbar-logo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.topbar-nav {
  display: flex;
  align-items: center;
  gap: 24px;
  min-width: 0;
}

.topbar-nav a {
  text-decoration: none;
  color: var(--text-2);
  font-size: 13.5px;
  font-weight: 500;
  white-space: nowrap;
  flex-shrink: 0;
  padding: 4px 0;
  border-bottom: 1.5px solid transparent;
  transition: color 0.16s var(--ease), border-color 0.16s var(--ease);
}

.topbar-nav a:hover,
.topbar-nav a:focus-visible {
  color: var(--accent-text);
  border-bottom-color: var(--accent);
  outline: none;
}

.btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 8px 16px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--accent);
  background: var(--accent);
  color: #ffffff;
  font-family: inherit;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  white-space: nowrap;
  flex-shrink: 0;
  transition: background 0.16s var(--ease), transform 0.16s var(--ease);
}

.btn-primary:hover {
  background: var(--accent-hover);
  transform: translateY(-1px);
}

.btn-primary:focus-visible,
.btn-secondary:focus-visible,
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
  padding: 7px 12px;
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
}

/* Workspace Layout */
.shell {
  max-width: 1360px;
  margin: 0 auto;
  padding: 28px 28px 72px;
  display: grid;
  grid-template-columns: 272px minmax(0, 1fr);
  gap: 36px;
  align-items: start;
}

/* Sidebar */
.sidebar {
  position: sticky;
  top: 84px;
  max-height: calc(100vh - 104px);
  overflow-y: auto;
  padding-right: 6px;
  display: flex;
  flex-direction: column;
  gap: 18px;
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
  gap: 2px;
}

.toc-link {
  display: flex;
  align-items: baseline;
  gap: 8px;
  padding: 7px 10px;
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
  max-width: 920px;
  display: flex;
  flex-direction: column;
  gap: 40px;
}

/* Hero Banner */
.hero {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 36px 38px 32px;
  box-shadow: var(--shadow-sm);
}

.hero-meta {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  color: var(--muted);
  margin-bottom: 12px;
}

.hero h1 {
  margin: 0 0 12px;
  font-size: clamp(1.75rem, 2.8vw, 2.3rem);
  font-weight: 700;
  line-height: 1.25;
  letter-spacing: -0.02em;
  text-wrap: balance;
  color: var(--text);
}

.hero-lead {
  margin: 0 0 26px;
  font-size: 15.5px;
  color: var(--text-2);
  max-width: 70ch;
}

.quick-strip {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 14px;
  padding-top: 22px;
  border-top: 1px solid var(--border);
}

.quick-stat {
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.quick-stat-val {
  font-size: 18px;
  font-weight: 700;
  color: var(--text);
  font-variant-numeric: tabular-nums;
}

.quick-stat-label {
  font-size: 12.5px;
  color: var(--muted);
  line-height: 1.45;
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
  gap: 14px;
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
  margin-top: 1px;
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

/* Visual UI Preview Frames (Schematic Mockups of Real CS2 Screens) */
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

/* Mock App Header & Tabs */
.mock-app-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 10px 14px;
  border-radius: var(--radius-sm);
  background: #1e293b;
  color: #f8fafc;
  font-size: 13px;
  flex-wrap: wrap;
}

.mock-app-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.mock-tab {
  padding: 6px 11px;
  border-radius: 7px;
  border: 1px solid var(--border);
  background: var(--surface);
  color: var(--text-2);
  font-size: 12.5px;
  font-weight: 600;
  white-space: nowrap;
}

.mock-tab.is-active {
  background: var(--accent);
  border-color: var(--accent);
  color: #ffffff;
}

/* Mock Toolbar Buttons matching real CS2 colors */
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
  padding: 7px 13px;
  border-radius: 7px;
  font-size: 12.5px;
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

/* Workflow Diagram (Horizontal 5-step chain) */
.flow-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 10px;
}

.flow-node {
  padding: 13px 12px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border);
  background: var(--surface);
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
  line-height: 1.45;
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
  max-width: 480px;
  margin: 0 auto;
  width: 100%;
  background: var(--surface);
  border: 1px solid var(--border-strong);
  border-radius: var(--radius-md);
  padding: 16px 18px;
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
  font-family: var(--font-mono);
  font-size: 12px;
  font-weight: 700;
  display: grid;
  place-items: center;
}

.mock-field {
  border: 1px solid var(--border-strong);
  border-radius: 6px;
  padding: 6px 10px;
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

/* Highlight mark for search */
mark.search-hit {
  background: #fef08a;
  color: #0f172a;
  padding: 0 2px;
  border-radius: 3px;
}

/* Responsive */
@media (max-width: 1024px) {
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
  .flow-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 640px) {
  .topbar-inner {
    padding: 0 16px;
    height: 56px;
  }
  .hero,
  .chapter {
    padding: 22px 18px;
  }
  .two-col,
  .flow-grid,
  .quick-strip {
    grid-template-columns: 1fr;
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

/* Print / Save to PDF Stylesheet */
@media print {
  @page {
    size: A4 portrait;
    margin: 14mm 14mm 16mm 14mm;
  }
  * {
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
  }
  body {
    background: #ffffff !important;
    color: #0f172a !important;
    font-size: 11pt;
    line-height: 1.55;
  }
  .read-progress,
  .topbar,
  .sidebar,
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
    gap: 18px;
  }
  .hero,
  .chapter {
    box-shadow: none !important;
    border-color: #cbd5e1 !important;
    background: #ffffff !important;
    padding: 18px 20px;
    page-break-inside: avoid;
    break-inside: avoid;
  }
  .chapter {
    page-break-inside: auto;
    break-inside: auto;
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
  .faq-panel {
    display: block !important;
  }
  .faq-chevron {
    display: none !important;
  }
  .chapter.search-hidden {
    display: flex !important;
  }
  .manual-footer {
    margin-top: 12px;
    font-size: 9.5pt;
  }
}
</style>
</head>
<body>
<div class="read-progress" id="readProgress" aria-hidden="true"></div>

<header class="topbar">
  <div class="topbar-inner">
    <a class="topbar-brand" href="#top">
      <span class="topbar-logo">
        <img src="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" alt="Certification System 2.0" referrerpolicy="no-referrer" onerror="this.style.display='none';this.parentNode.textContent='CS';" />
      </span>
      <span>Certification System 2.0</span>
    </a>

    <nav class="topbar-nav" aria-label="หมวดลัดคู่มือ">
      <a href="#ch1">สิทธิ์ User</a>
      <a href="#ch3">จัดการพนักงาน</a>
      <a href="#ch5">ระบบสอบ Moodle</a>
      <a href="#ch6">ลบประวัติการสอบ</a>
      <a href="#ch8">แก้ปัญหา (FAQ)</a>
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
      <div class="search-wrap">
        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="manualSearch" class="search-input" placeholder="ค้นหาในคู่มือ เช่น ซิงค์, 5 เดือน..." autocomplete="off" />
        <button type="button" id="manualSearchClear" class="search-clear" aria-label="ล้างคำค้นหา">&times;</button>
      </div>
      <div id="searchStatus" class="search-status" aria-live="polite"></div>

      <div class="sidebar-actions">
        <a href="index.php" class="btn-secondary">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
          <span>กลับสู่ CS2</span>
        </a>
        <button type="button" id="themeToggleBtn" class="btn-secondary">
          <span id="themeToggleLabel">โหมดมืด</span>
        </button>
      </div>
    </div>

    <div class="toc-group">
      <p class="toc-heading">สารบัญเนื้อหา (8 บท)</p>
      <ul class="toc-list" id="tocList">
        <li><a class="toc-link active" href="#ch1"><span class="toc-num">01</span><span>ภาพรวมและสิทธิ์ระดับ User</span></a></li>
        <li><a class="toc-link" href="#ch2"><span class="toc-num">02</span><span>การใช้งานหน้า Dashboard</span></a></li>
        <li><a class="toc-link" href="#ch3"><span class="toc-num">03</span><span>จัดการพนักงาน (Employees)</span></a></li>
        <li><a class="toc-link" href="#ch4"><span class="toc-num">04</span><span>ใบรับรองใกล้หมดอายุ (Expire)</span></a></li>
        <li><a class="toc-link" href="#ch5"><span class="toc-num">05</span><span>ระบบตรวจผลสอบ UTL e-Learning</span></a></li>
        <li><a class="toc-link" href="#ch6"><span class="toc-num">06</span><span>ลบประวัติการสอบ (Attempt Cleaner)</span></a></li>
        <li><a class="toc-link" href="#ch7"><span class="toc-num">07</span><span>Log View, Users และฐานข้อมูลบริษัท</span></a></li>
        <li><a class="toc-link" href="#ch8"><span class="toc-num">08</span><span>คำถามที่พบบ่อยและการแก้ปัญหา</span></a></li>
      </ul>
    </div>
  </aside>

  <main class="content" id="manualContent">
    <!-- Hero Cover -->
    <section class="hero">
      <div class="hero-meta">
        <span>คู่มือการใช้งานอย่างเป็นทางการ</span>
        <span aria-hidden="true">·</span>
        <span>ระดับสิทธิ์ผู้ใช้งาน: User</span>
        <span aria-hidden="true">·</span>
        <span>รองรับการพิมพ์และบันทึกเป็น PDF</span>
      </div>
      <h1>คู่มือการใช้งานระบบ Certification System 2.0 สำหรับระดับ User</h1>
      <p class="hero-lead">
        คู่มือฉบับนี้อธิบายขั้นตอนการใช้งานทุกหน้าจอที่ผู้ใช้งานระดับ <strong>User</strong> สามารถเข้าถึงได้ ตั้งแต่การตรวจสอบสถิติใบรับรอง การเพิ่มและอัปเดตข้อมูลพนักงาน การส่งพนักงานเข้าสอบใน Moodle การลบประวัติการสอบ ไปจนถึงการอัปเดตผลการสอบกลับเข้าสู่ระบบ
      </p>

      <div class="quick-strip">
        <div class="quick-stat">
          <div class="quick-stat-val">6 หน้าหลัก</div>
          <div class="quick-stat-label">Dashboard, Employees, Expire, Log View, Users และ Company Employees</div>
        </div>
        <div class="quick-stat">
          <div class="quick-stat-val">100% ผ่านเกณฑ์</div>
          <div class="quick-stat-label">ตัดสินจากคะแนนสอบครั้งล่าสุดในระบบ Moodle</div>
        </div>
        <div class="quick-stat">
          <div class="quick-stat-val">ย้อนหลัง 5 เดือน</div>
          <div class="quick-stat-label">ช่วงเวลาดึงผลสอบอัตโนมัติ หากเก่ากว่าจะแสดง "ยังไม่สอบ"</div>
        </div>
        <div class="quick-stat">
          <div class="quick-stat-val">3 ขั้นตอน</div>
          <div class="quick-stat-label">ขั้นตอนลบประวัติการสอบใน Attempt Cleaner</div>
        </div>
      </div>
    </section>

    <div class="empty-search" id="emptySearch">
      <h3>ไม่พบหัวข้อที่ตรงกับคำค้นหา</h3>
      <p>ลองใช้คำค้นที่สั้นลง เช่น "สอบ", "ซิงค์", "ลบประวัติ", "หมดอายุ" หรือ "Viewer"</p>
      <button type="button" class="btn-secondary" id="resetSearchBtn">ล้างคำค้นหา</button>
    </div>

    <!-- Chapter 1 -->
    <article class="chapter" id="ch1" data-chapter="01">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 01 · พื้นฐานและขอบเขตสิทธิ์</span>
        <h2>ภาพรวมระบบ การเข้าสู่ระบบ และสิทธิ์ผู้ใช้งานระดับ User</h2>
        <p class="chapter-desc">ทำความเข้าใจโครงสร้างแถบเมนูด้านบน วิธีเข้าใช้งาน และตารางสรุปขอบเขตสิทธิ์ระหว่าง User กับผู้ดูแลระบบ</p>
      </div>

      <h3 class="sub-title">การเข้าสู่ระบบและการใช้งานแถบด้านบน</h3>
      <ol class="steps">
        <li class="step-item">
          <span class="step-num">1</span>
          <div class="step-body">
            <strong>เข้าสู่ระบบด้วยบัญชี Certification System 2.0</strong>
            <p>เปิดเบราว์เซอร์ (แนะนำ Google Chrome หรือ Microsoft Edge) เข้า URL ระบบภายในองค์กร กรอก <strong>Username</strong> และ <strong>Password</strong> ของบัญชีระดับ User แล้วกดปุ่มเข้าสู่ระบบ</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">2</span>
          <div class="step-body">
            <strong>ตรวจสอบข้อมูลโปรไฟล์ส่วนตัวและออกจากระบบ</strong>
            <p>มุมขวาบนจะแสดงรูปโปรไฟล์ ชื่อผู้ใช้ และระดับสิทธิ์ สามารถคลิกที่รูปโปรไฟล์เพื่อดูข้อมูลบัญชี (Username, Role, วันที่สร้าง) และกดปุ่ม <strong>Logout</strong> ทุกครั้งเมื่อเลิกใช้งานบนเครื่องคอมพิวเตอร์ส่วนกลาง</p>
          </div>
        </li>
      </ol>

      <div class="ui-frame" aria-label="ตัวอย่างโครงสร้างแถบเมนูหลัก">
        <div class="ui-frame-bar">
          <span class="ui-frame-title">ตัวอย่างโครงสร้างหน้าจอหลัก (ระดับ User)</span>
          <span>แถบด้านบน + เมนูนำทาง 6 แท็บ</span>
        </div>
        <div class="ui-frame-body">
          <div class="mock-app-header">
            <strong>Certification System 2.0</strong>
            <span>[รูปโปรไฟล์] ชื่อผู้ใช้งาน (user) &nbsp;·&nbsp; Logout</span>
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

      <h3 class="sub-title">ตารางสรุปสิทธิ์ผู้ใช้งานระดับ User (ค่าเริ่มต้นของระบบ)</h3>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>หน้าจอ / ฟังก์ชัน</th>
              <th>สิทธิ์ระดับ User</th>
              <th>รายละเอียดการใช้งานจริง</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Dashboard</strong></td>
              <td><span class="status-ok">ใช้งานได้เต็มรูปแบบ</span></td>
              <td>ดูตัวเลข KPI, กราฟสรุป และคลิกการ์ด Expiring Soon / Expired เพื่อดูรายชื่อพนักงาน</td>
            </tr>
            <tr>
              <td><strong>Employees</strong></td>
              <td><span class="status-ok">เพิ่ม / แก้ไข / อัปเดตได้</span></td>
              <td>เพิ่มพนักงาน, แก้ไข, ซ่อน/กู้คืน, Update Data, ดูรายการรออัปเดตวันหมดอายุ และประวัติการแก้ไข</td>
            </tr>
            <tr>
              <td><strong>Expiring Certifications</strong></td>
              <td><span class="status-ok">ใช้งานได้เต็มรูปแบบ</span></td>
              <td>กรองรายการใกล้หมดอายุ, กดปุ่ม <strong>เข้าสู่ห้องสอบ</strong> (สีเขียว), กดปุ่ม <strong>ลบประวัติการสอบ</strong> (สีแดง) และคอลัมน์ Exam</td>
            </tr>
            <tr>
              <td><strong>UTL e-Learning (exam.php)</strong></td>
              <td><span class="status-ok">แก้ไขและอัปเดต CS2 ได้</span></td>
              <td>จัดรายวิชา Certify, จัดการบล็อค, ซิงค์ข้อสอบใหม่, โหมดมืด/สว่าง, อัปเดตข้อมูลไป CS2 และอัปเดตการสอบเสร็จสิ้น</td>
            </tr>
            <tr>
              <td><strong>Attempt Cleaner</strong></td>
              <td><span class="status-ok">ใช้งานได้เต็มรูปแบบ</span></td>
              <td>ค้นหาพนักงานด้วย EN เลือกรหัสวิชา และเปิดหน้าลบข้อสอบใน Moodle อัตโนมัติ</td>
            </tr>
            <tr>
              <td><strong>Log View</strong></td>
              <td><span class="status-limit">ดูข้อมูลอย่างเดียว</span></td>
              <td>ค้นหาและตรวจสอบประวัติการใช้งานได้ แต่ไม่สามารถลบ Log ได้ (สงวนสิทธิ์สำหรับ Admin)</td>
            </tr>
            <tr>
              <td><strong>User Management</strong></td>
              <td><span class="status-limit">จำกัดเฉพาะ Viewer</span></td>
              <td>ดูรายชื่อและกด <strong>Add User</strong> เพื่อสร้างบัญชีระดับ <strong>Viewer</strong> เท่านั้น ไม่สามารถแก้ไข/เปลี่ยน Role หรืออัปโหลดโลโก้</td>
            </tr>
            <tr>
              <td><strong>Company Employees</strong></td>
              <td><span class="status-limit">ค้นหา / Export / Print</span></td>
              <td>ค้นหาพนักงานบริษัททั้งหมด ส่งออก CSV และสั่งพิมพ์ได้ (ปุ่ม "พนักงานออก" สงวนสิทธิ์สำหรับ Admin โดยค่าเริ่มต้น)</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="note-box is-info">
        <strong>หมายเหตุเรื่องการตั้งค่าสิทธิ์เมนู</strong>
        ผู้ดูแลระบบ (Admin) สามารถปรับเปิดหรือปิดบางเมนูและปุ่ม (เช่น ปุ่มเข้าสู่ห้องสอบ, ลบประวัติการสอบ, ปุ่มติดตั้ง .BAT หรือรายชื่อพนักงานออก) เพิ่มเติมได้ผ่านหน้า "สิทธิ์เมนู" ดังนั้นบางปุ่มที่แสดงอาจปรับเปลี่ยนตามนโยบายของแผนก
      </div>
    </article>

    <!-- Chapter 2 -->
    <article class="chapter" id="ch2" data-chapter="02">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 02 · ติดตามภาพรวม</span>
        <h2>การใช้งานหน้า Dashboard</h2>
        <p class="chapter-desc">ตรวจสถานะใบรับรองพนักงานทั้งหน่วยงานอย่างรวดเร็วผ่านการ์ดสรุปตัวเลขและกราฟวิเคราะห์</p>
      </div>

      <div class="two-col">
        <div class="spec-block">
          <h4>1. การ์ดสถิติหลัก (KPI Cards)</h4>
          <p>แสดงจำนวนและสัดส่วนร้อยละของพนักงาน 4 กลุ่มหลัก ได้แก่ <strong>Total Employees</strong> (ทั้งหมด), <strong>Active</strong> (ยังไม่หมดอายุ), <strong>Expiring Soon</strong> (ใกล้หมดอายุ) และ <strong>Expired</strong> (หมดอายุแล้ว)</p>
        </div>
        <div class="spec-block">
          <h4>2. คลิกการ์ดเพื่อเจาะดูรายชื่อทันที</h4>
          <p>สามารถคลิกที่การ์ด <strong>Expiring Soon</strong> หรือ <strong>Expired</strong> เพื่อเปิดหน้าต่างป๊อปอัปรายชื่อพนักงานในกลุ่มนั้นได้ทันที โดยไม่ต้องสลับไปกรองข้อมูลใหม่</p>
        </div>
      </div>

      <div class="note-box is-tip">
        <strong>แนวทางการใช้งานประจำวัน</strong>
        แนะนำให้ตรวจสอบตัวเลขในการ์ด <strong>Expiring Soon</strong> ทุกต้นสัปดาห์ จากนั้นสลับไปที่แท็บ <strong>Expire</strong> เพื่อจัดคิวให้พนักงานเข้าทำข้อสอบ Recertify ล่วงหน้าก่อนวันหมดอายุจริง
      </div>
    </article>

    <!-- Chapter 3 -->
    <article class="chapter" id="ch3" data-chapter="03">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 03 · ฐานข้อมูลใบรับรองพนักงาน</span>
        <h2>การจัดการข้อมูลพนักงาน (Employee Management)</h2>
        <p class="chapter-desc">ค้นหา เพิ่ม แก้ไข อัปเดตวันหมดอายุ และตรวจสอบรายชื่อพนักงานที่สอบผ่านครบพร้อมต่ออายุใบรับรอง</p>
      </div>

      <div class="ui-frame" aria-label="แถบปุ่มคำสั่งหน้า Employee Management">
        <div class="ui-frame-bar">
          <span class="ui-frame-title">แถบปุ่มเครื่องมือหลัก · Employee Management</span>
          <span>มุมขวาบนของตารางพนักงาน</span>
        </div>
        <div class="ui-frame-body">
          <div class="mock-toolbar">
            <strong>Employee Management</strong>
            <div class="mock-btn-group">
              <span class="mock-btn is-teal">✓ รออัปเดตวันหมดอายุ (N)</span>
              <span class="mock-btn">🕘 ประวัติการแก้ไข</span>
              <span class="mock-btn">Update Data</span>
              <span class="mock-btn is-indigo">Add Employee</span>
            </div>
          </div>
        </div>
      </div>

      <ol class="steps">
        <li class="step-item">
          <span class="step-num">1</span>
          <div class="step-body">
            <strong>ค้นหาและกรองรายชื่อพนักงาน</strong>
            <p>พิมพ์รหัสพนักงาน (EN), ชื่อ หรือชื่อ Supervisor ในช่อง Search แล้วกด Enter หรือปุ่ม <strong>Search</strong> สามารถใช้ตัวกรองแบบเลือกหลายรายการ (Supervisor, Status ฯลฯ) ร่วมกันได้ และกด <strong>Clear All</strong> เพื่อล้างเงื่อนไขทั้งหมด</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">2</span>
          <div class="step-body">
            <strong>เพิ่มพนักงานใหม่ (Add Employee) และแก้ไขข้อมูล</strong>
            <p>กดปุ่ม <strong>Add Employee</strong> เพื่อกรอกรหัส EN (ระบบจะช่วยดึงข้อมูลพื้นฐานและรูปภาพพนักงานให้หากมีในฐานข้อมูล) กำหนดประเภท Certify และวันหมดอายุ (Manual หรือคำนวณอัตโนมัติตามรอบ) หากต้องการแก้ไขรายการเดิม ให้กดปุ่มแก้ไขในแถวของพนักงานคนนั้น</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">3</span>
          <div class="step-body">
            <strong>ตรวจสอบรายการ "รออัปเดตวันหมดอายุ"</strong>
            <p>เมื่อพนักงานสอบผ่านครบ 100% ในหน้า UTL e-Learning และมีการกดส่งข้อมูลกลับมาที่ CS2 ตัวเลขสีเขียวบนปุ่ม <strong>รออัปเดตวันหมดอายุ</strong> จะเพิ่มขึ้น คลิกเข้าไปเพื่อตรวจสอบผลสอบและกดอัปเดตวันหมดอายุใหม่ให้พนักงานได้ทันที</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">4</span>
          <div class="step-body">
            <strong>ดูประวัติการแก้ไข ซ่อน/กู้คืน และ Update Data</strong>
            <p>กด <strong>ประวัติการแก้ไข</strong> เพื่อดูบันทึกว่าใครแก้ไขข้อมูลพนักงานคนใดเมื่อไร หากซ่อนรายชื่อพนักงานไว้ สามารถติ๊ก <strong>Show Hidden</strong> เพื่อเรียกดูและกดกู้คืน (Restore) ได้ ส่วนปุ่ม <strong>Update Data</strong> ใช้รีเฟรชและซิงค์ข้อมูลพนักงานให้เป็นปัจจุบัน</p>
          </div>
        </li>
      </ol>
    </article>

    <!-- Chapter 4 -->
    <article class="chapter" id="ch4" data-chapter="04">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 04 · ศูนย์รวมการติดตามและเข้าสอบ</span>
        <h2>การติดตามใบรับรองใกล้หมดอายุ (Expiring Certifications)</h2>
        <p class="chapter-desc">คัดกรองพนักงานที่ถึงรอบสอบ Recertify และเข้าสู่ระบบห้องสอบหรือระบบลบประวัติการสอบได้ในคลิกเดียว</p>
      </div>

      <div class="ui-frame" aria-label="แถบปุ่มหน้า Expiring Certifications">
        <div class="ui-frame-bar">
          <span class="ui-frame-title">ส่วนหัวของหน้า Expiring Certifications</span>
          <span>ทางลัดเข้าสู่ระบบสอบและลบประวัติการสอบ</span>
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
          <h4>ตัวกรองข้อมูลที่ใช้งานบ่อย</h4>
          <p>เลือกช่วงเวลาในช่อง <strong>Days Range</strong> ได้ 5 แบบ คือ <strong>All</strong>, <strong>Next 30 days</strong>, <strong>Next 60 days</strong>, <strong>Next 90 days</strong> และ <strong>Expired</strong> (หมดอายุแล้ว) พร้อมกรองร่วมกับ Supervisor และ Expire Year ได้</p>
        </div>
        <div class="spec-block">
          <h4>คอลัมน์ Exam ในตาราง</h4>
          <p>แต่ละแถวของพนักงานจะมีคอลัมน์ <strong>Exam</strong> แสดงสถานะการสอบล่าสุดและปุ่มลัดสำหรับตรวจสอบรายละเอียดรายวิชาของพนักงานรายบุคคล</p>
        </div>
        <div class="spec-block">
          <h4>ปุ่ม "เข้าสู่ห้องสอบ" (ปุ่มสีเขียว)</h4>
          <p>เปิดหน้าเข้าสู่ระบบ Moodle เพื่อให้พนักงานล็อกอิน จากนั้นส่วนเสริมจะตรวจสอบรายวิชาและพาเข้าสู่หน้า <strong>UTL e-Learning · ระบบตรวจสอบสถานะการสอบพนักงาน</strong> โดยอัตโนมัติ</p>
        </div>
        <div class="spec-block">
          <h4>ปุ่ม "ลบประวัติการสอบ" (ปุ่มสีแดง)</h4>
          <p>ลิงก์ไปล็อกอิน Moodle แล้วเปิดหน้า <strong>Attempt Cleaner</strong> สำหรับค้นหาและลบประวัติการสอบเดิมของพนักงาน (เช่น กรณีสอบไม่ผ่านหรือต้องการล้างรอบสอบเก่า)</p>
        </div>
      </div>
    </article>

    <!-- Chapter 5 -->
    <article class="chapter" id="ch5" data-chapter="05">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 05 · ขั้นตอนหลักในการสอบ Recertify</span>
        <h2>ระบบตรวจสอบสถานะการสอบพนักงาน (UTL e-Learning)</h2>
        <p class="chapter-desc">ขั้นตอนครบวงจรตั้งแต่การล็อกอิน Moodle การทำข้อสอบ การซิงค์ผลสอบใหม่ ไปจนถึงการส่งผลกลับเข้าสู่ Certification System 2.0</p>
      </div>

      <h3 class="sub-title">ภาพรวมลำดับการทำงาน (Workflow)</h3>
      <div class="flow-grid" aria-label="ลำดับขั้นตอนการสอบและอัปเดตผล">
        <div class="flow-node">
          <span class="flow-step-idx">STEP 01</span>
          <strong>กดเข้าสู่ห้องสอบ</strong>
          <span>กดปุ่มสีเขียวจากหน้า Expire แล้วล็อกอิน Moodle</span>
        </div>
        <div class="flow-node">
          <span class="flow-step-idx">STEP 02</span>
          <strong>ตรวจสอบรายวิชา</strong>
          <span>ระบบดึงผลสอบย้อนหลัง 5 เดือนเข้าหน้าตรวจผลสอบ</span>
        </div>
        <div class="flow-node">
          <span class="flow-step-idx">STEP 03</span>
          <strong>เข้าทำข้อสอบ</strong>
          <span>กดปุ่ม "เข้าสู่ห้องสอบ" หรือ "เข้าสอบซ่อม" ในแต่ละวิชา</span>
        </div>
        <div class="flow-node">
          <span class="flow-step-idx">STEP 04</span>
          <strong>อัปเดตสถานะทันที</strong>
          <span>เมื่อส่งข้อสอบใน Moodle หน้าผลสอบจะอัปเดตอัตโนมัติ</span>
        </div>
        <div class="flow-node">
          <span class="flow-step-idx">STEP 05</span>
          <strong>ส่งผลกลับ CS2</strong>
          <span>กดอัปเดตข้อมูลไป CS2 หรืออัปเดตการสอบเสร็จสิ้น</span>
        </div>
      </div>

      <div class="ui-frame" aria-label="ปุ่มควบคุมสำคัญในหน้าตรวจสอบผลสอบ">
        <div class="ui-frame-bar">
          <span class="ui-frame-title">ปุ่มควบคุมหลัก · UTL e-Learning (exam.php)</span>
          <span>ระดับ User มีสิทธิ์ใช้งานและแก้ไขครบทุกปุ่ม</span>
        </div>
        <div class="ui-frame-body">
          <div class="mock-toolbar">
            <span style="font-size:12.5px;color:var(--muted);">แถบด้านบน:</span>
            <div class="mock-btn-group">
              <span class="mock-btn">พิมพ์</span>
              <span class="mock-btn is-teal">↻ ซิงค์ข้อสอบใหม่</span>
              <span class="mock-btn is-indigo">ไปที่ Moodle ↗</span>
              <span class="mock-btn">โหมดมืด / โหมดสว่าง</span>
            </div>
          </div>
          <div class="mock-toolbar" style="padding-top:10px;border-top:1px solid var(--border);">
            <span style="font-size:12.5px;color:var(--muted);">แถบจัดการและส่งผล:</span>
            <div class="mock-btn-group">
              <span class="mock-btn is-indigo">+ จัดรายวิชา Certify</span>
              <span class="mock-btn">จัดการบล็อค</span>
              <span class="mock-btn is-amber">↻ อัปเดตข้อมูลไป CS2</span>
              <span class="mock-btn is-green">✓ อัปเดตการสอบเสร็จสิ้น → CS2</span>
            </div>
          </div>
        </div>
      </div>

      <h3 class="sub-title">เกณฑ์การคำนวณสถานะการสอบ (สำคัญ)</h3>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>เงื่อนไขระบบ</th>
              <th>รายละเอียดการทำงาน</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>ช่วงเวลาย้อนหลัง 5 เดือน</strong></td>
              <td>ระบบจะดึงและนับเฉพาะประวัติการสอบที่เกิดขึ้นภายใน <strong>5 เดือนล่าสุด</strong> เท่านั้น หากไม่เคยสอบหรือประวัติเก่ากว่า 5 เดือนจะแสดง <span class="mono">- | - | • ยังไม่สอบ</span></td>
            </tr>
            <tr>
              <td><strong>ตัดสินจากผลสอบครั้งล่าสุด</strong></td>
              <td>หากพนักงานสอบหลายครั้ง ระบบยึดคะแนนของ <strong>ครั้งล่าสุด</strong> เป็นเกณฑ์ตัดสิน (กดปุ่ม "ดูผลสอบ" หรือ "ประวัติ" เพื่อดูย้อนหลังทุกครั้งในรอบ 5 เดือนได้)</td>
            </tr>
            <tr>
              <td><strong>เกณฑ์สอบผ่าน 100%</strong></td>
              <td>ต้องได้คะแนนเต็ม <strong>100%</strong> จึงจะแสดงสถานะ <span class="status-ok">✓ สอบผ่านแล้ว</span> หากได้น้อยกว่า 100% จะแสดง <span class="status-no">✕ ไม่ผ่าน / รอสอบซ่อม</span></td>
            </tr>
          </tbody>
        </table>
      </div>

      <h3 class="sub-title">อธิบายหน้าที่ปุ่มสำคัญแต่ละปุ่ม</h3>
      <ol class="steps">
        <li class="step-item">
          <span class="step-num">1</span>
          <div class="step-body">
            <strong>ปุ่ม "ซิงค์ข้อสอบใหม่" (สีเขียวมรกต มุมขวาบน)</strong>
            <p>ใช้เมื่อต้องการล้างแคชเก่าและดึงผลสอบทั้งหมดจาก Moodle ใหม่ทันที โดยเฉพาะ <strong>หลังจากลบประวัติการสอบใน Moodle</strong> หรือเมื่อต้องการตรวจสอบให้แน่ใจว่าข้อมูลล่าสุดตรงกับ Moodle 100%</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">2</span>
          <div class="step-body">
            <strong>ปุ่ม "+ จัดรายวิชา Certify" และ "จัดการบล็อค"</strong>
            <p>ใช้กำหนดหรือปรับปรุงว่าพนักงานต้องสอบรายวิชาใดบ้างในหมวด Certify ที่ใกล้หมดอายุ และสามารถกดปุ่ม <strong>แสดง Certify ทั้งหมด</strong> เพื่อดูหรือจัดรายวิชาของหมวดอื่นๆ ได้</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">3</span>
          <div class="step-body">
            <strong>ปุ่ม "↻ อัปเดตข้อมูลไป CS2" (กรณีเพิ่มข้อสอบหรือยังสอบไม่เสร็จ)</strong>
            <p>ใช้บันทึกความคืบหน้าผลสอบปัจจุบันของพนักงานส่งไปอัปเดตที่ Certification System 2.0 <strong>แม้จะยังสอบไม่ครบทุกวิชา</strong> หรือเพิ่งเพิ่มรายวิชาสอบใหม่เข้ามา เพื่อให้หน้าหลัก CS2 แสดงจำนวนวิชาที่สอบแล้วอย่างถูกต้อง</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">4</span>
          <div class="step-body">
            <strong>ปุ่ม "✓ อัปเดตการสอบเสร็จสิ้น → Certification System 2.0"</strong>
            <p>จะปรากฏให้กดเมื่อพนักงานสอบผ่านครบ <strong>100% ทุกรายวิชาประจำรอบ</strong> เมื่อกดแล้ว ระบบจะส่งชื่อพนักงานเข้าสู่รายการ "รออัปเดตวันหมดอายุ" ในหน้า Employees โดยอัตโนมัติ</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">5</span>
          <div class="step-body">
            <strong>สลับโหมดมืด / โหมดสว่าง และ Export ข้อมูล</strong>
            <p>ผู้ใช้งานทุกระดับสามารถกดปุ่ม <strong>โหมดมืด / โหมดสว่าง</strong> ที่มุมขวาบนได้ตามความถนัด และสามารถกด <strong>พิมพ์</strong>, <strong>Export CSV</strong> หรือ <strong>คัดลอก JSON</strong> เพื่อนำผลสอบไปทำรายงานต่อได้</p>
          </div>
        </li>
      </ol>
    </article>

    <!-- Chapter 6 -->
    <article class="chapter" id="ch6" data-chapter="06">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 06 · ล้างประวัติการสอบที่ไม่ผ่าน</span>
        <h2>การลบประวัติการสอบใน Moodle (Attempt Cleaner)</h2>
        <p class="chapter-desc">เครื่องมือช่วยค้นหาและนำทางไปยังหน้าลบข้อสอบใน Moodle แบบแนวตั้ง 3 ขั้นตอน ลดความผิดพลาดและไม่ต้องไล่หาทีละหน้าเอง</p>
      </div>

      <div class="ui-frame" aria-label="ตัวอย่างหน้าจอแนวตั้งของ Attempt Cleaner">
        <div class="ui-frame-bar">
          <span class="ui-frame-title">หน้าจอแนวตั้ง · UTL e-Learning · ลบประวัติการสอบ</span>
          <span>กรอกเพียง 3 ขั้นตอน ระบบสแกนทุกหน้าอัตโนมัติ</span>
        </div>
        <div class="ui-frame-body">
          <div class="mock-cleaner">
            <div style="font-size:12.5px;color:var(--muted);padding-bottom:8px;border-bottom:1px solid var(--border);">
              <strong style="color:var(--text);">การ์ดข้อมูลพนักงานด้านบน:</strong> แสดงรูปถ่าย, ชื่อ-สกุล, EN, UID, แผนก, ตำแหน่ง, หัวหน้างาน, อายุงาน และสถานะ Certify อัตโนมัติเมื่อพิมพ์ EN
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
              <div class="mock-field"><span>ตัวอักษรขึ้นต้น ชื่อ / นามสกุล</span><span class="mono">C / W (ดึงอัตโนมัติ)</span></div>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding-top:4px;font-size:12.5px;">
              <span>สวิตช์: <strong>เลือกเฉพาะข้อสอบที่ได้คะแนนไม่เต็ม</strong> (เปิดเป็นค่าเริ่มต้น)</span>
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
            <p>พิมพ์รหัสพนักงาน 6 หลัก (เช่น <span class="mono">346230</span>) ระบบจะค้นหาจากฐานข้อมูลและแสดงรูปถ่าย ชื่อ-นามสกุล แผนก ตำแหน่ง หัวหน้างาน อายุงาน พร้อมเติมตัวอักษรขึ้นต้น ชื่อ/สกุล ในขั้นที่ 3 ให้อัตโนมัติ</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">2</span>
          <div class="step-body">
            <strong>ขั้นที่ 2 — เลือกหรือพิมพ์รหัสวิชา (Course Code)</strong>
            <p>พิมพ์หรือเลือกรหัสวิชาจากรายการแนะนำ (เช่น <span class="mono">AZ5S1010</span>, <span class="mono">AZCL1010</span>) ระบบจะแสดงชื่อวิชาให้ตรวจสอบความถูกต้องทันที</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">3</span>
          <div class="step-body">
            <strong>ขั้นที่ 3 — ตรวจสอบชื่อ/สกุล และตั้งค่าตัวกรองคะแนน</strong>
            <p>ตรวจสอบตัวอักษรขึ้นต้น ชื่อ / นามสกุล และแนะนำให้เปิดสวิตช์ <strong>"เลือกเฉพาะข้อสอบที่ได้คะแนนไม่เต็ม"</strong> ค้างไว้ เพื่อป้องกันการเผลอลบข้อสอบที่พนักงานสอบได้คะแนนเต็ม 100% ไปแล้ว</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">4</span>
          <div class="step-body">
            <strong>กด "ไปหน้าลบข้อสอบ ↗" แล้วกลับมาซิงค์ผลใหม่</strong>
            <p>ระบบจะเปิดหน้า Quiz Report ใน Moodle พร้อมติ๊กเลือกข้อสอบที่ตรงเงื่อนไขให้โดยอัตโนมัติ (สแกนให้ทุกหน้า) เมื่อกดยืนยันลบใน Moodle เสร็จแล้ว ให้กลับไปหน้า <strong>ระบบตรวจสอบสถานะการสอบพนักงาน</strong> แล้วกดปุ่ม <strong>ซิงค์ข้อสอบใหม่</strong> เพื่อให้หน้าเว็บอัปเดตประวัติล่าสุดทันที</p>
          </div>
        </li>
      </ol>

      <div class="note-box is-warn">
        <strong>ข้อควรระวังด้านความปลอดภัยบัญชี</strong>
        หากหน้า Attempt Cleaner แสดงปุ่ม "เข้าสู่ระบบ CS2" ให้กรอกเฉพาะบัญชี <strong>Certification System 2.0</strong> เท่านั้น ห้ามนำรหัสผ่าน Moodle มากรอกในหน้าต่างเข้าสู่ระบบของ CS2
      </div>
    </article>

    <!-- Chapter 7 -->
    <article class="chapter" id="ch7" data-chapter="07">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 07 · เมนูสนับสนุนงานประจำวัน</span>
        <h2>Log View, User Management และ Company Employees</h2>
        <p class="chapter-desc">วิธีตรวจสอบประวัติการใช้งาน การสร้างบัญชีระดับ Viewer และการค้นหาข้อมูลพนักงานปัจจุบันของบริษัท</p>
      </div>

      <div class="two-col">
        <div class="spec-block">
          <h4>Log View (ประวัติการใช้งานระบบ)</h4>
          <p>ใช้ค้นหาและตรวจสอบย้อนหลังว่ามีการเพิ่ม แก้ไข หรืออัปเดตข้อมูลใดบ้างในระบบ พร้อมระบุชื่อผู้ดำเนินการและวันเวลา ระดับ User สามารถอ่านและค้นหาได้อย่างเดียว ไม่สามารถลบ Log</p>
        </div>
        <div class="spec-block">
          <h4>User Management (เพิ่มบัญชี Viewer)</h4>
          <p>ระดับ User สามารถดูรายชื่อบัญชีระดับ <strong>Viewer</strong> และกดปุ่ม <strong>Add User</strong> เพื่อสร้างบัญชีระดับ Viewer ให้ผู้ที่ต้องการดูข้อมูลอย่างเดียวได้ โดยไม่สามารถสร้างหรือแก้ไขบัญชีระดับ User, Editor หรือ Admin</p>
        </div>
      </div>

      <h3 class="sub-title">การใช้งานหน้า Company Employees (Current Employee List)</h3>
      <ol class="steps">
        <li class="step-item">
          <span class="step-num">1</span>
          <div class="step-body">
            <strong>ค้นหาพนักงานปัจจุบันจากหลายเงื่อนไข</strong>
            <p>ค้นหาได้ทั้งจาก <strong>E/N หรือชื่อพนักงาน</strong>, <strong>Sup Code</strong> (เลือกได้หลายหัวหน้างาน), ตำแหน่ง, แผนก และกลุ่มงาน</p>
          </div>
        </li>
        <li class="step-item">
          <span class="step-num">2</span>
          <div class="step-body">
            <strong>คลิกรูปพนักงานเพื่อขยายดู และส่งออกรายงาน</strong>
            <p>คลิกที่รูปพนักงานเพื่อขยายดูภาพขนาดเต็ม และใช้ปุ่ม <strong>Export CSV</strong> เพื่อนำรายชื่อที่กรองแล้วไปใช้งานต่อใน Excel หรือกด <strong>Print</strong> เพื่อสั่งพิมพ์เอกสารได้ทันที</p>
          </div>
        </li>
      </ol>
    </article>

    <!-- Chapter 8 -->
    <article class="chapter" id="ch8" data-chapter="08">
      <div class="chapter-head">
        <span class="chapter-kicker">บทที่ 08 · การแก้ไขปัญหาเบื้องต้น</span>
        <h2>คำถามที่พบบ่อย (FAQ &amp; Troubleshooting)</h2>
        <p class="chapter-desc">แนวทางแก้ไขอาการที่พบบ่อยระหว่างใช้งานระบบสอบและการอัปเดตข้อมูล</p>
      </div>

      <div class="faq-toolbar no-print">
        <span style="font-size:13px;color:var(--muted);">คลิกที่หัวข้อคำถามเพื่อดูวิธีแก้ไข (เมื่อสั่งพิมพ์เป็น PDF ระบบจะกางคำตอบทั้งหมดให้อัตโนมัติ)</span>
        <button type="button" id="toggleAllFaqBtn" class="btn-secondary">เปิดดูทุกข้อ</button>
      </div>

      <div class="faq-list" id="faqList">
        <div class="faq-item open">
          <button type="button" class="faq-trigger" aria-expanded="true">
            <span>ทำข้อสอบใน Moodle เสร็จแล้ว ทำไมหน้าตรวจสอบสถานะยังไม่เปลี่ยนทันที?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            เมื่อกดยืนยันส่งคำตอบ (ส่งคำตอบทั้งหมดและสิ้นสุดการทำแบบทดสอบ) จนถึงหน้าสรุปคะแนนใน Moodle ส่วนเสริมจะส่งผลสอบกลับมาอัปเดตหน้าตรวจสอบสถานะให้อัตโนมัติภายในไม่กี่วินาที หากยังไม่เปลี่ยนให้ตรวจสอบว่า 1) ติดตั้งส่วนเสริม <strong>UTL Moodle Redirect</strong> เวอร์ชันล่าสุดบนเบราว์เซอร์แล้ว 2) ลองกดปุ่ม <strong>ซิงค์ข้อสอบใหม่</strong> ที่มุมขวาบนของหน้าตรวจสอบสถานะ
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger" aria-expanded="false">
            <span>ลบประวัติการสอบใน Moodle ออกแล้ว ทำไมในหน้าตรวจสอบผลสอบยังเห็นประวัติเดิมค้างอยู่?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            หลังจากลบ Attempt ใน Moodle เสร็จเรียบร้อย ให้กลับมาที่หน้า <strong>UTL e-Learning · ระบบตรวจสอบสถานะการสอบพนักงาน</strong> แล้วกดปุ่ม <strong>ซิงค์ข้อสอบใหม่</strong> (ปุ่มสีเขียวด้านบน) หรือกดปุ่ม <strong>ซิงค์ใหม่</strong> ในหน้าต่างประวัติการสอบ ระบบจะล้างแคชเดิมและดึงข้อมูลล่าสุดจาก Moodle มาแทนที่ทันที
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger" aria-expanded="false">
            <span>พนักงานเคยสอบผ่านวิชานี้มาก่อน แต่ทำไมตอนนี้ขึ้นสถานะ "ยังไม่สอบ"?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            ระบบถูกกำหนดให้ดึงเฉพาะผลสอบย้อนหลังไม่เกิน <strong>5 เดือน</strong> เท่านั้น หากการสอบครั้งล่าสุดของพนักงานเก่ากว่า 5 เดือน ระบบจะถือว่ายังไม่สอบในรอบปัจจุบันและแสดง <span class="mono">- | - | • ยังไม่สอบ</span> เพื่อให้พนักงานเข้าสอบใหม่ตามรอบ Recertify
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger" aria-expanded="false">
            <span>ต้องกดปุ่มไหนระหว่าง "อัปเดตข้อมูลไป CS2" กับ "อัปเดตการสอบเสร็จสิ้น → CS2"?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            ใช้ <strong>↻ อัปเดตข้อมูลไป CS2</strong> เมื่อพนักงานยังสอบไม่ครบทุกวิชา หรือเพิ่งเพิ่มรายวิชาสอบใหม่ แต่อยากให้หน้าหลัก CS2 แสดงจำนวนวิชาที่สอบไปแล้วเป็นปัจจุบัน ส่วนปุ่ม <strong>✓ อัปเดตการสอบเสร็จสิ้น → CS2</strong> ใช้เมื่อพนักงานสอบผ่านครบ 100% ทุกรายวิชาประจำรอบ เพื่อส่งเรื่องไปรออัปเดตวันหมดอายุ
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger" aria-expanded="false">
            <span>ไม่เห็นปุ่มบางปุ่ม เช่น ปุ่มเข้าสู่ห้องสอบ, ปุ่มลบประวัติการสอบ หรือเมนูบางแท็บ?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            1) ลองกด <strong>Ctrl + F5</strong> เพื่อรีเฟรชแคชหน้าเว็บให้โหลดเวอร์ชันล่าสุด<br />
            2) ตรวจสอบมุมขวาบนว่าเข้าสู่ระบบด้วยบัญชีระดับ <strong>user</strong> ถูกต้องหรือไม่ (หากเป็นระดับ viewer จะไม่เห็นปุ่มแก้ไข)<br />
            3) หากยังไม่แสดง ให้ติดต่อผู้ดูแลระบบ (Admin) ตรวจสอบการตั้งค่าในเมนู <strong>สิทธิ์เมนู</strong>
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger" aria-expanded="false">
            <span>ต้องการบันทึกคู่มือนี้เก็บไว้เป็นไฟล์ PDF หรือพิมพ์แจกพนักงาน ทำอย่างไร?</span>
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-panel">
            กดปุ่ม <strong>พิมพ์ / บันทึก PDF</strong> ที่มุมขวาบนของหน้านี้ (หรือกด <strong>Ctrl + P</strong>) จากนั้นเลือกเครื่องพิมพ์เป็น <strong>Save as PDF / บันทึกเป็น PDF</strong> หน้าคู่มือจะจัดรูปเล่มขนาด A4 อัตโนมัติพร้อมกางหัวข้อ FAQ ครบทุกข้อ
          </div>
        </div>
      </div>
    </article>

    <footer class="manual-footer">
      <span>Certification System 2.0 · คู่มือผู้ใช้งานระดับ User</span>
      <span>หากพบปัญหาสิทธิ์การใช้งานหรือการติดตั้งส่วนเสริม กรุณาติดต่อผู้ดูแลระบบ (Admin)</span>
    </footer>
  </main>
</div>

<script>
(function () {
  var THEME_KEY = 'cs2_manual_theme';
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
  var tocLinks = Array.prototype.slice.call(document.querySelectorAll('.toc-link'));
  var faqItems = Array.prototype.slice.call(document.querySelectorAll('.faq-item'));

  function applyTheme(mode) {
    var isDark = mode === 'dark';
    htmlEl.classList.toggle('dark', isDark);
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
      var examTheme = localStorage.getItem('utl_theme_v1') || localStorage.getItem('utl_exam_theme');
      if (examTheme === 'dark' || examTheme === 'light') return examTheme;
    } catch (e) {}
    return 'light';
  }

  applyTheme(readPortalTheme());

  window.addEventListener('storage', function (ev) {
    if (!ev || !ev.key) return;
    if (ev.key === THEME_KEY || ev.key === 'cs2_portal_theme_active_user' || ev.key.indexOf('cs2_portal_theme_u_') === 0) {
      applyTheme(readPortalTheme());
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

  function updateFaqToggleButton() {
    if (!toggleAllFaqBtn) return;
    var allOpen = faqItems.every(function (item) {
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
      var allOpen = faqItems.every(function (item) {
        return item.classList.contains('open');
      });
      var target = !allOpen;
      faqItems.forEach(function (item) {
        item.classList.toggle('open', target);
        var btn = item.querySelector('.faq-trigger');
        if (btn) btn.setAttribute('aria-expanded', target ? 'true' : 'false');
      });
      updateFaqToggleButton();
    });
    updateFaqToggleButton();
  }

  function runSearch() {
    var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    if (searchClear) {
      searchClear.classList.toggle('visible', q.length > 0);
    }
    var visibleCount = 0;
    chapters.forEach(function (ch) {
      var text = (ch.textContent || '').toLowerCase();
      var match = !q || text.indexOf(q) >= 0;
      ch.classList.toggle('search-hidden', !match);
      if (match) visibleCount += 1;
      var link = document.querySelector('.toc-link[href="#' + ch.id + '"]');
      if (link && link.parentNode) {
        link.parentNode.style.display = match ? '' : 'none';
      }
    });

    if (q) {
      faqItems.forEach(function (item) {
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
        searchStatus.textContent = 'พบเนื้อหาที่ตรงกัน ' + visibleCount + ' จาก ' + chapters.length + ' บท';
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

  function updateScrollState() {
    var doc = document.documentElement;
    var scrollTop = window.pageYOffset || doc.scrollTop || 0;
    var maxScroll = Math.max(1, doc.scrollHeight - window.innerHeight);
    if (progressBar) {
      progressBar.style.width = Math.min(100, Math.max(0, (scrollTop / maxScroll) * 100)).toFixed(1) + '%';
    }

    var activeId = chapters.length ? chapters[0].id : '';
    for (var i = 0; i < chapters.length; i++) {
      if (chapters[i].classList.contains('search-hidden')) continue;
      var rect = chapters[i].getBoundingClientRect();
      if (rect.top <= 130) {
        activeId = chapters[i].id;
      }
    }
    tocLinks.forEach(function (link) {
      link.classList.toggle('active', link.getAttribute('href') === '#' + activeId);
    });
  }

  window.addEventListener('scroll', updateScrollState, { passive: true });
  window.addEventListener('resize', updateScrollState);
  updateScrollState();
})();
</script>
</body>
</html>
