<?php
header('Content-Type: text/html; charset=utf-8');
require_once dirname(__FILE__) . '/site_titles_helper.php';
$site_titles = cs2_load_site_titles(dirname(__FILE__));
$main_site_title = $site_titles['mainTitle'];
$exam_site_title = $site_titles['examTitle'];
$default_logo_url = 'https://i.pinimg.com/1200x/aa/0f/2b/aa0f2bd873a441d87e92e4c408031307.jpg';
$logo_file_path = dirname(__FILE__) . '/data/logo.php';
$logo_url = file_exists($logo_file_path) ? ('api.php?action=logo&v=' . @filemtime($logo_file_path)) : $default_logo_url;
?>
<!doctype html>
<html lang="th" data-theme="dark" class="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($exam_site_title, ENT_QUOTES); ?></title>
<script>
(function () {
  try {
    var saved = localStorage.getItem('utl_theme_v1');
    var theme = saved === 'light' ? 'light' : 'dark';
    var root = document.documentElement;
    root.setAttribute('data-theme', theme);
    if (theme === 'dark') root.classList.add('dark');
    else root.classList.remove('dark');
  } catch (e) {}
})();
</script>
<link id="appFavicon" rel="icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>">
<link id="appShortcutIcon" rel="shortcut icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>">
<link rel="apple-touch-icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600;700&family=IBM+Plex+Sans+Thai:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
:root,
html[data-theme="light"] {
  --bg: #f1f5fb;
  --bg-glow-1: rgba(99, 102, 241, 0.08);
  --bg-glow-2: rgba(14, 165, 233, 0.07);
  --bg-glow-3: rgba(124, 58, 237, 0.06);
  --surface: #ffffff;
  --surface-2: #f8fafd;
  --surface-3: #edf2f9;
  --surface-glass: rgba(255, 255, 255, 0.94);
  --border: #dfe6f2;
  --border-strong: #c5d1e3;
  --text: #0f172a;
  --text-strong: #020617;
  --text-2: #334155;
  --muted: #64748b;
  --header-bg: linear-gradient(180deg, rgba(11, 18, 36, 0.97) 0%, rgba(15, 23, 42, 0.95) 100%);
  --indigo: #4f46e5;
  --indigo-hover: #4338ca;
  --indigo-soft: #eef2ff;
  --indigo-border: #c7d2fe;
  --indigo-text: #4338ca;
  --cyan: #0891b2;
  --cyan-bright: #06b6d4;
  --cyan-soft: rgba(6, 182, 212, 0.1);
  --cyan-border: rgba(6, 182, 212, 0.34);
  --emerald: #059669;
  --emerald-soft: #ecfdf5;
  --emerald-border: #a7f3d0;
  --emerald-text: #047857;
  --violet: #7c3aed;
  --violet-hover: #6d28d9;
  --violet-soft: #f5f3ff;
  --violet-border: #ddd6fe;
  --violet-text: #6d28d9;
  --rose: #e11d48;
  --rose-soft: #fff1f2;
  --rose-border: #fecdd3;
  --rose-text: #be123c;
  --amber: #d97706;
  --amber-soft: #fffbeb;
  --amber-border: #fde68a;
  --amber-text: #b45309;
  --row-hover: #f5f7ff;
  --group-row-bg: #f1f4fb;
  --shadow-card: 0 1px 2px rgba(15, 23, 42, 0.04), 0 10px 26px -16px rgba(15, 23, 42, 0.12);
  --shadow-modal: 0 24px 60px -12px rgba(15, 23, 42, 0.32);
  --radius-lg: 15px;
  --radius-md: 11px;
  --radius-sm: 8px;
  --ease: cubic-bezier(0.16, 1, 0.3, 1);

  /* Motion Variables */
  --mx: 50vw;
  --my: 24vh;
  --tx: 0;
  --ty: 0;
  --spot-alpha: 0;
  --hero-mx: 50%;
  --hero-my: 50%;
  --hero-glow: 0;
  --motion-intensity: 0.28;
  color-scheme: light;
}

html[data-theme="dark"],
html.dark {
  --bg: #070d1a;
  --bg-glow-1: rgba(99, 102, 241, 0.16);
  --bg-glow-2: rgba(14, 165, 233, 0.14);
  --bg-glow-3: rgba(139, 92, 246, 0.13);
  --surface: rgba(14, 23, 41, 0.9);
  --surface-2: rgba(18, 30, 52, 0.92);
  --surface-3: rgba(27, 42, 70, 0.88);
  --surface-glass: rgba(15, 24, 44, 0.86);
  --border: rgba(125, 211, 252, 0.15);
  --border-strong: rgba(148, 163, 184, 0.28);
  --text: #f1f5f9;
  --text-strong: #ffffff;
  --text-2: #cbd5e1;
  --muted: #93a7c2;
  --header-bg: linear-gradient(180deg, rgba(7, 13, 27, 0.96) 0%, rgba(11, 20, 38, 0.92) 100%);
  --indigo: #6366f1;
  --indigo-hover: #7c3aed;
  --indigo-soft: rgba(99, 102, 241, 0.18);
  --indigo-border: rgba(129, 140, 248, 0.42);
  --indigo-text: #c7d2fe;
  --cyan: #22d3ee;
  --cyan-bright: #67e8f9;
  --cyan-soft: rgba(34, 211, 238, 0.14);
  --cyan-border: rgba(56, 189, 248, 0.36);
  --emerald: #10b981;
  --emerald-soft: rgba(16, 185, 129, 0.15);
  --emerald-border: rgba(52, 211, 153, 0.38);
  --emerald-text: #6ee7b7;
  --violet: #8b5cf6;
  --violet-hover: #7c3aed;
  --violet-soft: rgba(139, 92, 246, 0.18);
  --violet-border: rgba(167, 139, 250, 0.42);
  --violet-text: #ddd6fe;
  --rose: #e11d48;
  --rose-soft: rgba(244, 63, 94, 0.16);
  --rose-border: rgba(251, 113, 133, 0.4);
  --rose-text: #fda4af;
  --amber: #f59e0b;
  --amber-soft: rgba(245, 158, 11, 0.15);
  --amber-border: rgba(251, 191, 36, 0.38);
  --amber-text: #fcd34d;
  --row-hover: rgba(99, 102, 241, 0.1);
  --group-row-bg: rgba(19, 31, 56, 0.94);
  --shadow-card: 0 2px 6px rgba(2, 6, 23, 0.4), 0 18px 42px -22px rgba(2, 6, 23, 0.85);
  --shadow-modal: 0 28px 70px -12px rgba(2, 6, 23, 0.88);
  --motion-intensity: 1;
  color-scheme: dark;
}

* { box-sizing: border-box; }
html, body { margin: 0; padding: 0; }
body {
  position: relative;
  font-family: "Plus Jakarta Sans", "IBM Plex Sans Thai", "Leelawadee UI", "Segoe UI", sans-serif;
  background-color: var(--bg);
  background-image:
    radial-gradient(960px 460px at 10% -4%, var(--bg-glow-1), transparent 64%),
    radial-gradient(820px 420px at 90% 4%, var(--bg-glow-2), transparent 62%),
    radial-gradient(760px 480px at 54% 96%, var(--bg-glow-3), transparent 66%);
  color: var(--text);
  font-size: 13px;
  line-height: 1.45;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  -webkit-font-smoothing: antialiased;
}
html[data-theme="dark"] body,
html.dark body { letter-spacing: 0.008em; }
.mono { font-family: "IBM Plex Mono", ui-monospace, SFMono-Regular, Consolas, monospace; font-variant-numeric: tabular-nums; }
.tnum { font-variant-numeric: tabular-nums; }

@media (min-width: 1120px) {
  body { height: 100vh; overflow: hidden; }
}

/* =========================================================================
   GPU-Composited Semiconductor Backdrop & Cursor Spotlight
   ========================================================================= */
.exam-ic-backdrop {
  position: fixed;
  inset: 0;
  z-index: 0;
  pointer-events: none;
  overflow: hidden;
  contain: strict;
  opacity: 0.14;
  transition: opacity 0.25s var(--ease);
}
html[data-theme="dark"] .exam-ic-backdrop,
html.dark .exam-ic-backdrop {
  opacity: 0.92;
}
.exam-ic-layer {
  position: absolute;
  inset: -18px;
  will-change: transform;
  transform: translate3d(
    calc(var(--tx) * -7px * var(--motion-intensity)),
    calc(var(--ty) * -7px * var(--motion-intensity)),
    0
  );
}
.exam-ic-layer svg { width: 100%; height: 100%; display: block; }

.exam-spotlight {
  position: fixed;
  inset: 0;
  z-index: 1;
  pointer-events: none;
  opacity: calc(var(--spot-alpha) * var(--motion-intensity));
  background: radial-gradient(
    540px circle at var(--mx) var(--my),
    rgba(56, 189, 248, 0.11) 0%,
    rgba(139, 92, 246, 0.06) 36%,
    transparent 72%
  );
  transition: opacity 0.3s var(--ease);
  will-change: opacity;
}

/* =========================================================================
   Header (Certification v3.0 ULTRA Lockup + Utility Controls + Theme Pill)
   ========================================================================= */
header {
  position: relative;
  z-index: 30;
  background: var(--header-bg);
  backdrop-filter: blur(18px);
  -webkit-backdrop-filter: blur(18px);
  color: #f8fafc;
  padding: 10px 20px;
  flex-shrink: 0;
  border-bottom: 1px solid rgba(56, 189, 248, 0.18);
  box-shadow: 0 10px 30px -16px rgba(2, 6, 23, 0.78);
  overflow: hidden;
}
/* Subtle etched IC trace sheen on header */
.hdr-ic-traces {
  position: absolute;
  inset: 0;
  pointer-events: none;
  opacity: 0.48;
  z-index: 0;
  transform: translate3d(
    calc(var(--tx) * -5px * var(--motion-intensity)),
    0,
    0
  );
  will-change: transform;
}
header::before {
  content: "";
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 0;
  opacity: calc(var(--spot-alpha) * var(--motion-intensity));
  background: radial-gradient(
    380px circle at var(--mx) 50%,
    rgba(56, 189, 248, 0.16) 0%,
    rgba(139, 92, 246, 0.08) 42%,
    transparent 72%
  );
}
header::after {
  content: "";
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  height: 2px;
  background: linear-gradient(90deg, #22d3ee 0%, #6366f1 42%, #8b5cf6 74%, #10b981 100%);
  opacity: 0.85;
  pointer-events: none;
}
.header-inner {
  position: relative;
  z-index: 1;
  max-width: 1680px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
}
.brand {
  display: flex;
  align-items: center;
  gap: 12px;
  min-width: 0;
}
.brand-mark {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  flex-shrink: 0;
  overflow: hidden;
  background: radial-gradient(circle at 35% 30%, rgba(34, 211, 238, 0.28), rgba(10, 18, 34, 0.94));
  border: 1.5px solid rgba(56, 189, 248, 0.62);
  box-shadow: 0 0 18px rgba(34, 211, 238, 0.34), inset 0 0 8px rgba(139, 92, 246, 0.25);
  display: grid;
  place-items: center;
  color: #fff;
  font-weight: 800;
  font-size: 16px;
  text-decoration: none;
  transition: transform 0.18s var(--ease), border-color 0.18s var(--ease), box-shadow 0.18s var(--ease);
}
.brand-mark:hover {
  transform: scale(1.06);
  border-color: #67e8f9;
  box-shadow: 0 0 24px rgba(56, 189, 248, 0.5);
}
.brand-mark img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  border-radius: 50%;
}
.brand-copy {
  display: flex;
  flex-direction: column;
  gap: 1px;
  min-width: 0;
}
.brand-top-row {
  display: flex;
  align-items: center;
  gap: 7px;
  line-height: 1.15;
}
.brand-main-name {
  font-weight: 800;
  font-size: 17px;
  letter-spacing: -0.02em;
  color: #ffffff;
  white-space: nowrap;
}
.brand-main-ver {
  font-weight: 800;
  font-size: 16px;
  letter-spacing: -0.02em;
  color: #67e8f9;
  white-space: nowrap;
}
.brand-ultra-badge {
  display: inline-flex;
  align-items: center;
  padding: 2px 8px;
  border-radius: 999px;
  font-size: 9.5px;
  font-weight: 800;
  letter-spacing: 0.08em;
  color: #ffffff;
  background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 58%, #38bdf8 100%);
  box-shadow: 0 0 14px rgba(139, 92, 246, 0.58), inset 0 1px 0 rgba(255, 255, 255, 0.32);
  white-space: nowrap;
}
.brand-title {
  font-weight: 500;
  font-size: 11.5px;
  letter-spacing: 0.005em;
  color: #9eb3cc;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.brand-org-sep {
  width: 1px;
  height: 28px;
  background: rgba(148, 163, 184, 0.24);
  flex-shrink: 0;
}
.brand-org {
  font-size: 10.5px;
  font-weight: 600;
  letter-spacing: 0.06em;
  line-height: 1.35;
  color: #8ea4c2;
  white-space: nowrap;
  flex-shrink: 0;
}
@media (max-width: 1260px) {
  .brand-org-sep,
  .brand-org { display: none; }
}

.header-actions {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-shrink: 0;
  flex-wrap: wrap;
}
.conn-text {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 11px;
  border-radius: var(--radius-sm);
  border: 1px solid rgba(148, 163, 184, 0.24);
  background: rgba(15, 25, 45, 0.72);
  font-size: 11.5px;
  font-weight: 600;
  color: #94a3b8;
  white-space: nowrap;
}
.conn-text::before {
  content: "";
  width: 14px;
  height: 14px;
  border-radius: 50%;
  flex-shrink: 0;
  background: rgba(148, 163, 184, 0.2);
  border: 1.5px solid rgba(148, 163, 184, 0.55);
}
.conn-text.live {
  color: #6ee7b7;
  background: rgba(6, 78, 59, 0.44);
  border-color: rgba(52, 211, 153, 0.48);
  box-shadow: 0 0 16px -6px rgba(16, 185, 129, 0.5);
}
.conn-text.live::before {
  background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236ee7b7' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'/%3E%3C/svg%3E") center/11px no-repeat, rgba(16, 185, 129, 0.2);
  border-color: rgba(52, 211, 153, 0.6);
}

.hdr-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  min-height: 33px;
  border-radius: var(--radius-sm);
  border: 1px solid rgba(148, 163, 184, 0.26);
  background: rgba(20, 32, 56, 0.78);
  color: #f1f5f9;
  font-family: inherit;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  white-space: nowrap;
  transition: background 0.16s var(--ease), border-color 0.16s var(--ease), transform 0.16s var(--ease), box-shadow 0.16s var(--ease);
}
.hdr-btn:hover {
  background: rgba(30, 47, 79, 0.92);
  border-color: rgba(125, 211, 252, 0.45);
  transform: translateY(-1px);
}
.hdr-btn:focus-visible { outline: 2px solid #38bdf8; outline-offset: 2px; }
.hdr-btn.auth-in {
  border-color: rgba(129, 140, 248, 0.58);
  background: linear-gradient(135deg, rgba(79, 70, 229, 0.85) 0%, rgba(109, 40, 217, 0.85) 100%);
  color: #ffffff;
}
.hdr-btn.auth-in:hover {
  border-color: #a5b4fc;
  box-shadow: 0 6px 18px -6px rgba(99, 102, 241, 0.65);
}
.hdr-btn.auth-out {
  border-color: rgba(251, 113, 133, 0.58);
  background: linear-gradient(135deg, rgba(225, 29, 72, 0.86) 0%, rgba(190, 18, 60, 0.92) 100%);
  color: #ffffff;
  box-shadow: 0 6px 16px -8px rgba(225, 29, 72, 0.65);
}
.hdr-btn.auth-out:hover {
  background: linear-gradient(135deg, #f43f5e 0%, #be123c 100%);
  border-color: #fda4af;
}
.hdr-btn.primary {
  background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
  border-color: rgba(167, 139, 250, 0.62);
  color: #ffffff;
  box-shadow: 0 6px 18px -6px rgba(124, 58, 237, 0.65);
}
.hdr-btn.primary:hover {
  background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
  border-color: #c4b5fd;
  box-shadow: 0 8px 22px -6px rgba(139, 92, 246, 0.78);
}
.hdr-btn.resync-btn {
  background: rgba(17, 30, 54, 0.86);
  border-color: rgba(125, 211, 252, 0.34);
  color: #e0f2fe;
}
.hdr-btn.resync-btn:hover {
  background: rgba(14, 116, 144, 0.38);
  border-color: rgba(56, 189, 248, 0.65);
  color: #ffffff;
}
.hdr-btn svg { width: 14px; height: 14px; flex-shrink: 0; }

/* Compact Pill Light / Dark Theme Toggle (Directly Next to Logout) */
.theme-pill {
  position: relative;
  display: inline-grid;
  grid-template-columns: 1fr 1fr;
  align-items: center;
  height: 33px;
  min-width: 122px;
  padding: 2px;
  border-radius: 999px;
  border: 1px solid rgba(56, 189, 248, 0.34);
  background: rgba(10, 18, 34, 0.86);
  box-shadow: inset 0 1px 3px rgba(2, 6, 23, 0.6), 0 0 14px -6px rgba(34, 211, 238, 0.32);
  cursor: pointer;
  font-family: inherit;
  user-select: none;
  transition: border-color 0.18s var(--ease), box-shadow 0.18s var(--ease);
}
.theme-pill:hover {
  border-color: rgba(103, 232, 249, 0.65);
  box-shadow: inset 0 1px 3px rgba(2, 6, 23, 0.6), 0 0 18px -4px rgba(56, 189, 248, 0.45);
}
.theme-pill:focus-visible { outline: 2px solid #38bdf8; outline-offset: 2px; }
.theme-pill-thumb {
  position: absolute;
  top: 2px;
  left: 2px;
  width: calc(50% - 2px);
  height: calc(100% - 4px);
  border-radius: 999px;
  background: linear-gradient(135deg, rgba(14, 165, 233, 0.34) 0%, rgba(99, 102, 241, 0.44) 100%);
  border: 1px solid rgba(103, 232, 249, 0.65);
  box-shadow: 0 0 12px rgba(34, 211, 238, 0.35);
  transform: translate3d(0, 0, 0);
  transition: transform 0.22s var(--ease), background 0.22s var(--ease), border-color 0.22s var(--ease);
  pointer-events: none;
}
html[data-theme="dark"] .theme-pill-thumb,
html.dark .theme-pill-thumb {
  transform: translate3d(100%, 0, 0);
}
html[data-theme="light"] .theme-pill-thumb {
  background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
  border-color: rgba(254, 243, 199, 0.78);
  box-shadow: 0 0 12px rgba(245, 158, 11, 0.45);
}
.theme-pill-opt {
  position: relative;
  z-index: 1;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 4px;
  font-size: 11px;
  font-weight: 700;
  color: #94a3b8;
  padding: 0 7px;
  white-space: nowrap;
  transition: color 0.18s var(--ease);
}
.theme-pill-opt svg { width: 12px; height: 12px; flex-shrink: 0; }
html[data-theme="light"] .theme-pill-opt.is-light { color: #0f172a; }
html[data-theme="dark"] .theme-pill-opt.is-dark,
html.dark .theme-pill-opt.is-dark { color: #e0f2fe; }

/* =========================================================================
   Main Layout
   ========================================================================= */
main {
  position: relative;
  z-index: 10;
  max-width: 1680px;
  width: 100%;
  margin: 0 auto;
  padding: 13px 20px 16px;
  display: flex;
  flex-direction: column;
  gap: 11px;
  flex: 1;
  min-height: 0;
}

.banner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 8px 14px;
  border-radius: var(--radius-md);
  background: var(--emerald-soft);
  border: 1px solid var(--emerald-border);
  color: var(--emerald-text);
  font-size: 12px;
  flex-shrink: 0;
  overflow: hidden;
  transition: opacity 0.35s var(--ease), transform 0.35s var(--ease), max-height 0.35s var(--ease), padding 0.35s var(--ease), margin 0.35s var(--ease);
  animation: slideDown 0.24s var(--ease);
  max-height: 120px;
}
.banner.hiding {
  opacity: 0; transform: translateY(-8px); max-height: 0; padding-top: 0; padding-bottom: 0; border-width: 0; margin-top: -11px;
}
@keyframes slideDown { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: translateY(0); } }
.banner-left { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.banner-close {
  background: none; border: none; color: inherit; cursor: pointer;
  font-size: 17px; line-height: 1; padding: 2px 6px; border-radius: 6px; opacity: 0.75;
}
.banner-close:hover { opacity: 1; background: rgba(16, 185, 129, 0.14); }

/* =========================================================================
   Hero Summary Card (Unified Semiconductor Glass Band with Dynamic Sheen)
   ========================================================================= */
.hero-wrap {
  position: relative;
  flex-shrink: 0;
  margin-bottom: 4px;
  border-radius: var(--radius-lg);
  background: var(--surface-glass);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border: 1px solid var(--border);
  box-shadow: var(--shadow-card);
  transition: border-color 0.2s var(--ease);
}
html[data-theme="dark"] .hero-wrap,
html.dark .hero-wrap {
  background: linear-gradient(155deg, rgba(16, 27, 48, 0.88) 0%, rgba(11, 20, 38, 0.94) 100%);
  border-color: rgba(56, 189, 248, 0.24);
  box-shadow:
    0 18px 42px -20px rgba(2, 6, 23, 0.86),
    0 0 28px -14px rgba(99, 102, 241, 0.28),
    inset 0 1px 0 rgba(186, 230, 253, 0.16);
}
/* Dynamic IC border sheen on hero card */
.hero-wrap::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: inherit;
  padding: 1.5px;
  pointer-events: none;
  z-index: 2;
  background: radial-gradient(
    320px circle at var(--hero-mx) var(--hero-my),
    rgba(103, 232, 249, 0.9) 0%,
    rgba(139, 92, 246, 0.55) 45%,
    transparent 76%
  );
  -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  -webkit-mask-composite: xor;
  mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  mask-composite: exclude;
  opacity: calc(var(--hero-glow) * 0.85 * var(--motion-intensity));
  transition: opacity 0.24s var(--ease);
}

.hero-grid {
  position: relative;
  z-index: 1;
  display: grid;
  gap: 0;
  grid-template-columns: 1fr;
  align-items: stretch;
}
@media (min-width: 1080px) {
  .hero-grid { grid-template-columns: minmax(0, 1.32fr) minmax(0, 1fr); }
}

.panel {
  position: relative;
  background: transparent;
  border: none;
  border-radius: 0;
  padding: 15px 18px;
  overflow: hidden;
}
@media (min-width: 1080px) {
  .sum-panel {
    border-left: 1px solid var(--border);
  }
}
@media (max-width: 1079px) {
  .sum-panel {
    border-top: 1px solid var(--border);
  }
}

.hero-compact-btn {
  position: absolute;
  right: 16px;
  bottom: -11px;
  z-index: 25;
  height: 22px;
  padding: 0 11px;
  border-radius: 999px;
  border: 1px solid var(--border-strong);
  background: var(--surface);
  color: var(--text-2);
  font-family: inherit;
  font-size: 10.5px;
  font-weight: 700;
  line-height: 1;
  display: inline-flex;
  align-items: center;
  gap: 4px;
  cursor: pointer;
  box-shadow: 0 4px 12px rgba(2, 6, 23, 0.24);
  transition: background 0.15s var(--ease), color 0.15s var(--ease), border-color 0.15s var(--ease), transform 0.15s var(--ease);
}
html[data-theme="dark"] .hero-compact-btn,
html.dark .hero-compact-btn {
  background: #101d35;
  border-color: rgba(129, 140, 248, 0.4);
  color: #cbd5e1;
}
.hero-compact-btn:hover {
  background: var(--violet-soft);
  color: var(--violet-text);
  border-color: var(--violet-border);
  transform: translateY(-1px);
}
.hero-compact-btn:focus-visible { outline: 2px solid var(--indigo); outline-offset: 2px; }
.hero-compact-btn svg {
  width: 11px;
  height: 11px;
  flex-shrink: 0;
  transition: transform 0.2s var(--ease);
}
.hero-wrap:not(.is-compact) .hero-compact-btn svg { transform: rotate(180deg); }

/* Employee Profile Panel */
.emp-panel::before {
  content: "";
  position: absolute;
  top: -60px;
  right: -60px;
  width: 220px;
  height: 220px;
  background: radial-gradient(circle, rgba(99, 102, 241, 0.12), transparent 70%);
  pointer-events: none;
}
.emp-layout { display: flex; gap: 15px; align-items: flex-start; height: 100%; }
.emp-photo-frame {
  width: 66px;
  height: 66px;
  border-radius: 50%;
  flex-shrink: 0;
  background: linear-gradient(135deg, #3b82f6 0%, #6366f1 55%, #8b5cf6 100%);
  border: 2px solid rgba(103, 232, 249, 0.55);
  overflow: hidden;
  position: relative;
  display: grid;
  place-items: center;
  color: #ffffff;
  font-weight: 800;
  font-size: 20px;
  box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.12), 0 8px 20px -10px rgba(79, 70, 229, 0.65);
}
.emp-photo-frame img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: top center;
  display: block;
  position: relative;
  z-index: 2;
  background: var(--surface);
}
.emp-photo-initials { position: relative; z-index: 1; letter-spacing: 0.02em; }
.emp-info { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 10px; }
.emp-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; flex-wrap: wrap; }
.emp-name-wrap { min-width: 0; flex: 1; }
.emp-name {
  font-size: 16.5px;
  font-weight: 800;
  letter-spacing: -0.015em;
  line-height: 1.25;
  color: var(--text-strong);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.emp-thainame {
  font-size: 12.5px;
  font-weight: 500;
  color: var(--text-2);
  margin-top: 2px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.emp-meta-line {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 6px;
  font-size: 11.5px;
  color: var(--muted);
  margin-top: 3px;
}
.emp-meta-line b { color: var(--text); font-weight: 700; }
.emp-sync-time {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  font-size: 11px;
  color: var(--muted);
  white-space: nowrap;
}
.emp-sync-time::before {
  content: "";
  width: 12px;
  height: 12px;
  opacity: 0.7;
  background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2.1' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='9'/%3E%3Cpolyline points='12 7 12 12 15 14'/%3E%3C/svg%3E") center/contain no-repeat;
}

.emp-details-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 8px 14px;
  padding-top: 10px;
  border-top: 1px solid var(--border);
}
@media (min-width: 680px) {
  .emp-details-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
}
.emp-field { min-width: 0; }
.emp-field-label { font-size: 10.5px; font-weight: 600; color: var(--muted); line-height: 1.2; margin-bottom: 2px; }
.emp-field-val {
  font-size: 12px;
  font-weight: 600;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.emp-field-sub { font-size: 10.5px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.emp-field-val.st-ok { color: var(--emerald-text); }
.emp-field-val.st-warn { color: var(--amber-text); }
.emp-field-val.st-bad { color: var(--rose-text); }

.skel {
  display: inline-block;
  height: 12px;
  width: 78%;
  border-radius: 5px;
  background: linear-gradient(90deg, var(--surface-3) 25%, var(--border) 50%, var(--surface-3) 75%);
  background-size: 200% 100%;
  animation: shimmer 1.2s infinite;
}
@keyframes shimmer { from { background-position: 200% 0; } to { background-position: -200% 0; } }
.emp-note-line {
  font-size: 11px;
  color: var(--muted);
  padding-top: 8px;
  border-top: 1px solid var(--border);
}
.emp-head-right { display: flex; flex-direction: column; align-items: flex-end; gap: 6px; flex-shrink: 0; }
.emp-compact-meta {
  display: none;
  align-items: center;
  flex-wrap: wrap;
  gap: 6px;
  font-size: 11.5px;
  color: var(--text-2);
}
.emp-compact-meta .c-sep { color: var(--border-strong); }
.emp-compact-meta .st-ok { color: var(--emerald-text); font-weight: 700; }
.emp-compact-meta .st-warn { color: var(--amber-text); font-weight: 700; }
.emp-compact-meta .st-bad { color: var(--rose-text); font-weight: 700; }

/* Compact Hero Mode */
.hero-wrap.is-compact .emp-panel { padding: 11px 16px; }
.hero-wrap.is-compact .emp-layout { align-items: center; gap: 13px; }
.hero-wrap.is-compact .emp-photo-frame { width: 48px; height: 48px; font-size: 16px; }
.hero-wrap.is-compact .emp-info { gap: 2px; }
.hero-wrap.is-compact .emp-head { align-items: center; gap: 8px; flex-wrap: nowrap; }
.hero-wrap.is-compact .emp-name { font-size: 15.5px; line-height: 1.2; }
.hero-wrap.is-compact .emp-meta-line { font-size: 11px; gap: 6px; margin-top: 2px; flex-wrap: nowrap; overflow: hidden; white-space: nowrap; }
.hero-wrap.is-compact .emp-sync-time { font-size: 11px; }
.hero-wrap.is-compact .emp-thainame,
.hero-wrap.is-compact .emp-details-grid,
.hero-wrap.is-compact .emp-note-line { display: none !important; }
.hero-wrap.is-compact .emp-compact-meta {
  display: flex;
  font-size: 11px;
  gap: 5px;
  flex-wrap: nowrap;
  overflow: hidden;
  white-space: nowrap;
}
.hero-wrap.is-compact .sum-panel {
  padding: 11px 16px;
  gap: 10px;
  justify-content: center;
}
@media (min-width: 1080px) {
  .hero-wrap.is-compact .sum-panel {
    flex-direction: row;
    align-items: center;
    gap: 14px;
  }
}
.hero-wrap.is-compact .sum-top {
  gap: 12px;
  flex: 1 1 auto;
  min-width: 0;
}
.hero-wrap.is-compact .ring-wrap { width: 54px; height: 54px; }
.hero-wrap.is-compact .ring-pct {
  font-size: 12px;
  font-weight: 800;
  letter-spacing: -0.03em;
  line-height: 1;
}
.hero-wrap.is-compact .ring-sub { display: none; }
.hero-wrap.is-compact .bars-col { gap: 4px; }
.hero-wrap.is-compact #sumBarsList { gap: 4px; }
.hero-wrap.is-compact #sumBarsList > div:not(:first-child) { display: none; }
.hero-wrap.is-compact .bar-head { font-size: 11px; margin-bottom: 4px; }
.hero-wrap.is-compact .bar-track { height: 5px; }
.hero-wrap.is-compact .sum-rule { display: none; }
.hero-wrap.is-compact .kpi-strip {
  padding: 2px;
  border-top: none;
  display: flex;
  align-items: center;
  flex-wrap: nowrap;
  gap: 6px;
  overflow-x: auto;
  scrollbar-width: none;
  flex-shrink: 0;
}
.hero-wrap.is-compact .kpi-strip::-webkit-scrollbar { display: none; }
.hero-wrap.is-compact .kpi-tile {
  padding: 5px 10px;
  min-height: 29px;
  border-radius: 999px;
  display: inline-flex;
  align-items: center;
  gap: 5px;
  white-space: nowrap;
  flex-shrink: 0;
}
.hero-wrap.is-compact .kpi-num { font-size: 12.5px; line-height: 1; }
.hero-wrap.is-compact .kpi-lbl { font-size: 11px; line-height: 1.15; margin-top: 0; }

.login-err {
  display: none;
  padding: 8px 11px;
  border-radius: 8px;
  margin-bottom: 12px;
  font-size: 12.5px;
  font-weight: 600;
  background: var(--rose-soft);
  color: var(--rose-text);
  border: 1px solid var(--rose-border);
}
.login-err.open { display: block; }

/* Readiness Summary Panel */
.sum-panel { display: flex; flex-direction: column; justify-content: space-between; gap: 12px; }
.sum-top { display: flex; align-items: center; gap: 16px; }
.ring-wrap { position: relative; width: 84px; height: 84px; flex-shrink: 0; }
.ring-wrap svg { width: 100%; height: 100%; display: block; }
html[data-theme="dark"] .ring-wrap svg,
html.dark .ring-wrap svg {
  filter: drop-shadow(0 0 8px rgba(34, 211, 238, 0.25));
}
.ring-center {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  line-height: 1.05;
  pointer-events: none;
}
.ring-pct {
  font-size: 17px;
  font-weight: 800;
  letter-spacing: -0.03em;
  color: var(--text-strong);
  font-variant-numeric: tabular-nums;
}
html[data-theme="dark"] .ring-pct,
html.dark .ring-pct {
  color: #67e8f9;
}
.ring-sub { font-size: 10.5px; font-weight: 600; color: var(--muted); margin-top: 3px; font-variant-numeric: tabular-nums; }
.ring-arc { transition: stroke-dashoffset 0.7s var(--ease); }

.bars-col { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 10px; }
#sumBarsList { display: flex; flex-direction: column; gap: 10px; }
.bar-head { display: flex; justify-content: space-between; align-items: baseline; font-size: 11.5px; font-weight: 600; margin-bottom: 5px; gap: 8px; }
.bar-head span:first-child { color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.bar-head .mono { color: var(--muted); }
.bar-track { height: 7px; border-radius: 999px; background: var(--surface-3); overflow: hidden; }
.bar-fill { height: 100%; border-radius: 999px; transition: width 0.55s var(--ease); }
.bar-fill.req { background: linear-gradient(90deg, #06b6d4, #6366f1, #8b5cf6); }
.bar-fill.gen { background: linear-gradient(90deg, #0284c7, #22d3ee); }
.bar-fill.b-year { background: linear-gradient(90deg, #2563eb, #38bdf8); }
.bar-fill.b-auto { background: linear-gradient(90deg, #e11d48, #fb7185); }
.bar-fill.b-secure { background: linear-gradient(90deg, #d97706, #fbbf24); }
.bar-fill.b-ojt { background: linear-gradient(90deg, #7c3aed, #a78bfa); }
.bar-fill.b-6m { background: linear-gradient(90deg, #059669, #34d399); }
.bar-fill.b-1y { background: linear-gradient(90deg, #7c3aed, #a78bfa); }
.bar-fill.b-other { background: linear-gradient(90deg, #4b5563, #94a3b8); }
.bar-head .bar-lbl-dot { display: inline-flex; align-items: center; gap: 6px; min-width: 0; }
.bar-head .bar-lbl-dot::before { content: ""; width: 7px; height: 7px; border-radius: 999px; flex: 0 0 7px; background: currentColor; }
.bar-head .bar-lbl-dot.d-year { color: #2563eb; }
html[data-theme="dark"] .bar-head .bar-lbl-dot.d-year, html.dark .bar-head .bar-lbl-dot.d-year { color: #60a5fa; }
.bar-head .bar-lbl-dot.d-auto { color: #dc2626; }
html[data-theme="dark"] .bar-head .bar-lbl-dot.d-auto, html.dark .bar-head .bar-lbl-dot.d-auto { color: #fb7185; }
.bar-head .bar-lbl-dot.d-secure { color: #b45309; }
html[data-theme="dark"] .bar-head .bar-lbl-dot.d-secure, html.dark .bar-head .bar-lbl-dot.d-secure { color: #fbbf24; }
.bar-head .bar-lbl-dot.d-ojt { color: #7c3aed; }
html[data-theme="dark"] .bar-head .bar-lbl-dot.d-ojt, html.dark .bar-head .bar-lbl-dot.d-ojt { color: #c4b5fd; }
.bar-head .bar-lbl-dot.d-6m { color: #059669; }
html[data-theme="dark"] .bar-head .bar-lbl-dot.d-6m, html.dark .bar-head .bar-lbl-dot.d-6m { color: #34d399; }
.bar-head .bar-lbl-dot.d-1y { color: #7c3aed; }
html[data-theme="dark"] .bar-head .bar-lbl-dot.d-1y, html.dark .bar-head .bar-lbl-dot.d-1y { color: #c4b5fd; }
.bar-head .bar-lbl-dot.d-other { color: var(--text-2); }
.sum-rule { font-size: 11px; color: var(--muted); text-align: right; margin-top: 1px; }

/* Clickable KPI Status Pills */
.kpi-strip {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(84px, 1fr));
  gap: 6px;
  padding-top: 10px;
  border-top: 1px solid var(--border);
}
.kpi-tile {
  appearance: none;
  background: var(--surface-2);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 7px 9px;
  text-align: left;
  cursor: pointer;
  font-family: inherit;
  transition: transform 0.15s var(--ease), border-color 0.15s var(--ease), background 0.15s var(--ease), box-shadow 0.15s var(--ease);
}
.kpi-tile:hover { transform: translateY(-1px); border-color: var(--border-strong); background: var(--surface-3); }
.kpi-tile:focus-visible { outline: 2px solid var(--indigo); outline-offset: 2px; }
.kpi-tile.k-pass {
  background: var(--emerald-soft);
  border-color: var(--emerald-border);
  color: var(--emerald-text);
}
.kpi-tile.k-fail {
  background: var(--rose-soft);
  border-color: var(--rose-border);
  color: var(--rose-text);
}
.kpi-tile.k-wait {
  background: var(--amber-soft);
  border-color: var(--amber-border);
  color: var(--amber-text);
}
.kpi-tile.k-pass .kpi-lbl { color: var(--emerald-text); opacity: 0.92; }
.kpi-tile.k-fail .kpi-lbl { color: var(--rose-text); opacity: 0.92; }
.kpi-tile.k-wait .kpi-lbl { color: var(--amber-text); opacity: 0.92; }
.kpi-num { font-size: 16px; font-weight: 800; line-height: 1.15; }
.kpi-lbl { font-size: 10.5px; font-weight: 700; color: var(--muted); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.kpi-tile.k-pass .kpi-num { color: var(--emerald-text); }
.kpi-tile.k-fail .kpi-num { color: var(--rose-text); }
.kpi-tile.k-wait .kpi-num { color: var(--amber-text); }
.kpi-tile.k-6m .kpi-num { color: var(--emerald-text); }
.kpi-tile.k-1y .kpi-num { color: var(--violet-text); }
.kpi-tile.k-cert-year { border-color: rgba(59, 130, 246, 0.38); background: rgba(59, 130, 246, 0.1); color: #2563eb; }
.kpi-tile.k-cert-year .kpi-num, .kpi-tile.k-cert-year .kpi-lbl { color: #2563eb; }
html[data-theme="dark"] .kpi-tile.k-cert-year, html.dark .kpi-tile.k-cert-year { color: #60a5fa; }
html[data-theme="dark"] .kpi-tile.k-cert-year .kpi-num, html[data-theme="dark"] .kpi-tile.k-cert-year .kpi-lbl,
html.dark .kpi-tile.k-cert-year .kpi-num, html.dark .kpi-tile.k-cert-year .kpi-lbl { color: #93c5fd; }
.kpi-tile.k-cert-auto { border-color: rgba(220, 38, 38, 0.36); background: rgba(220, 38, 38, 0.1); color: #dc2626; }
.kpi-tile.k-cert-auto .kpi-num, .kpi-tile.k-cert-auto .kpi-lbl { color: #dc2626; }
html[data-theme="dark"] .kpi-tile.k-cert-auto, html.dark .kpi-tile.k-cert-auto { color: #fb7185; }
html[data-theme="dark"] .kpi-tile.k-cert-auto .kpi-num, html[data-theme="dark"] .kpi-tile.k-cert-auto .kpi-lbl,
html.dark .kpi-tile.k-cert-auto .kpi-num, html.dark .kpi-tile.k-cert-auto .kpi-lbl { color: #fda4af; }
.kpi-tile.k-cert-secure { border-color: rgba(245, 158, 11, 0.42); background: rgba(251, 191, 36, 0.14); color: #b45309; }
.kpi-tile.k-cert-secure .kpi-num, .kpi-tile.k-cert-secure .kpi-lbl { color: #b45309; }
html[data-theme="dark"] .kpi-tile.k-cert-secure, html.dark .kpi-tile.k-cert-secure { color: #fbbf24; }
html[data-theme="dark"] .kpi-tile.k-cert-secure .kpi-num, html[data-theme="dark"] .kpi-tile.k-cert-secure .kpi-lbl,
html.dark .kpi-tile.k-cert-secure .kpi-num, html.dark .kpi-tile.k-cert-secure .kpi-lbl { color: #fde68a; }
.kpi-tile.k-cert-ojt { border-color: rgba(139, 92, 246, 0.4); background: rgba(139, 92, 246, 0.12); color: #7c3aed; }
.kpi-tile.k-cert-ojt .kpi-num, .kpi-tile.k-cert-ojt .kpi-lbl { color: #7c3aed; }
html[data-theme="dark"] .kpi-tile.k-cert-ojt, html.dark .kpi-tile.k-cert-ojt { color: #c4b5fd; }
html[data-theme="dark"] .kpi-tile.k-cert-ojt .kpi-num, html[data-theme="dark"] .kpi-tile.k-cert-ojt .kpi-lbl,
html.dark .kpi-tile.k-cert-ojt .kpi-num, html.dark .kpi-tile.k-cert-ojt .kpi-lbl { color: #ddd6fe; }
.kpi-tile.k-cert-6m { border-color: rgba(16, 185, 129, 0.38); background: rgba(16, 185, 129, 0.1); color: #059669; }
.kpi-tile.k-cert-6m .kpi-num, .kpi-tile.k-cert-6m .kpi-lbl { color: #059669; }
html[data-theme="dark"] .kpi-tile.k-cert-6m, html.dark .kpi-tile.k-cert-6m { color: #6ee7b7; }
html[data-theme="dark"] .kpi-tile.k-cert-6m .kpi-num, html[data-theme="dark"] .kpi-tile.k-cert-6m .kpi-lbl,
html.dark .kpi-tile.k-cert-6m .kpi-num, html.dark .kpi-tile.k-cert-6m .kpi-lbl { color: #6ee7b7; }
.kpi-tile.k-cert-1y { border-color: rgba(124, 58, 237, 0.38); background: rgba(124, 58, 237, 0.1); color: #7c3aed; }
.kpi-tile.k-cert-1y .kpi-num, .kpi-tile.k-cert-1y .kpi-lbl { color: #7c3aed; }
html[data-theme="dark"] .kpi-tile.k-cert-1y, html.dark .kpi-tile.k-cert-1y { color: #c4b5fd; }
html[data-theme="dark"] .kpi-tile.k-cert-1y .kpi-num, html[data-theme="dark"] .kpi-tile.k-cert-1y .kpi-lbl,
html.dark .kpi-tile.k-cert-1y .kpi-num, html.dark .kpi-tile.k-cert-1y .kpi-lbl { color: #ddd6fe; }
.kpi-tile.k-cert-other { border-color: rgba(107, 114, 128, 0.36); background: rgba(107, 114, 128, 0.12); color: var(--text-2); }
.kpi-tile.k-cert-other .kpi-num { color: var(--text-2); }
.kpi-tile.is-active,
.kpi-tile.is-active:hover {
  border-color: currentColor;
  box-shadow: inset 0 0 0 1px currentColor, 0 0 14px -6px currentColor;
}

/* =========================================================================
   Workspace Container, Action Row, Filter Bar & Violet/Indigo Exam Table
   ========================================================================= */
.workspace {
  position: relative;
  background: var(--surface-glass);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-card);
  display: flex;
  flex-direction: column;
  flex: 1;
  min-height: 0;
  overflow: hidden;
}
html[data-theme="dark"] .workspace,
html.dark .workspace {
  background: linear-gradient(180deg, rgba(14, 23, 41, 0.92) 0%, rgba(10, 17, 32, 0.95) 100%);
  border-color: rgba(129, 140, 248, 0.22);
}

.tabs-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  padding: 10px 15px;
  border-bottom: 1px solid var(--border);
  flex-wrap: wrap;
  flex-shrink: 0;
  background: transparent;
}
.tabs {
  display: flex;
  align-items: center;
  gap: 4px;
  flex-wrap: wrap;
  padding: 3px;
  background: var(--surface-2);
  border: 1px solid var(--border);
  border-radius: 10px;
}
.tabs:has(.tab-empty-note) {
  padding: 0;
  background: transparent;
  border: none;
}
.tab {
  padding: 6px 12px;
  border-radius: 7px;
  border: 1px solid transparent;
  background: transparent;
  color: var(--text-2);
  font-family: inherit;
  font-weight: 600;
  font-size: 12px;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  white-space: nowrap;
  transition: background 0.16s var(--ease), color 0.16s var(--ease), box-shadow 0.16s var(--ease);
}
.tab:hover { color: var(--text-strong); background: var(--surface-3); }
.tab.active {
  background: var(--violet-soft);
  color: var(--violet-text);
  border-color: var(--violet-border);
  box-shadow: 0 2px 10px -4px rgba(124, 58, 237, 0.4);
}
.tab.cycle-6m { background: #059669; color: #fff; border-color: #059669; opacity: 0.9; }
.tab.cycle-1y { background: #7c3aed; color: #fff; border-color: #7c3aed; opacity: 0.9; }
.tab.cert-year { background: #2563eb; color: #fff; border-color: #3b82f6; opacity: 0.9; }
.tab.cert-auto { background: #dc2626; color: #fff; border-color: #ef4444; opacity: 0.9; }
.tab.cert-secure { background: #f59e0b; color: #0f172a; border-color: #fbbf24; opacity: 0.94; }
.tab.cert-ojt { background: #7c3aed; color: #fff; border-color: #8b5cf6; opacity: 0.9; }
.tab.cert-other { background: #475569; color: #fff; border-color: #64748b; opacity: 0.9; }
.tab.cert-year:hover, .tab.cert-auto:hover, .tab.cert-secure:hover, .tab.cert-ojt:hover, .tab.cert-other:hover, .tab.cycle-6m:hover, .tab.cycle-1y:hover { opacity: 1; filter: brightness(1.06); }
.tab.cert-year.active, .tab.cert-auto.active, .tab.cert-secure.active, .tab.cert-ojt.active, .tab.cert-other.active, .tab.cycle-6m.active, .tab.cycle-1y.active {
  opacity: 1;
  box-shadow: 0 0 0 2px var(--bg), 0 0 0 4px rgba(124, 58, 237, 0.45);
}
html[data-theme="dark"] .tab.cert-year.active, html[data-theme="dark"] .tab.cert-auto.active, html[data-theme="dark"] .tab.cert-secure.active, html[data-theme="dark"] .tab.cert-ojt.active, html[data-theme="dark"] .tab.cert-other.active, html[data-theme="dark"] .tab.cycle-6m.active, html[data-theme="dark"] .tab.cycle-1y.active,
html.dark .tab.cert-year.active, html.dark .tab.cert-auto.active, html.dark .tab.cert-secure.active, html.dark .tab.cert-ojt.active, html.dark .tab.cert-other.active, html.dark .tab.cycle-6m.active, html.dark .tab.cycle-1y.active {
  box-shadow: 0 0 0 2px #0b1324, 0 0 0 4px rgba(103, 232, 249, 0.55);
}
.tab.cert-year .tab-cnt, .tab.cert-auto .tab-cnt, .tab.cert-ojt .tab-cnt, .tab.cert-other .tab-cnt, .tab.cycle-6m .tab-cnt, .tab.cycle-1y .tab-cnt {
  background: rgba(255, 255, 255, 0.22); padding: 1px 6px; border-radius: 999px; opacity: 1; color: #fff;
}
.tab.cert-secure .tab-cnt {
  background: rgba(15, 23, 42, 0.16); padding: 1px 6px; border-radius: 999px; opacity: 1; color: #0f172a;
}
.tab-cnt { font-size: 11px; opacity: 0.78; font-weight: 700; }
.tab.active .tab-cnt { opacity: 1; }
.tab-sep { width: 1px; height: 18px; background: var(--border-strong); margin: 0 4px; }

.tab-empty-note {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 6px 13px;
  border-radius: 999px;
  background: var(--cyan-soft);
  border: 1px solid var(--cyan-border);
  color: var(--cyan-bright);
  font-size: 12px;
  font-weight: 600;
}
html[data-theme="light"] .tab-empty-note {
  color: #0369a1;
  background: #f0f9ff;
  border-color: #bae6fd;
}
.tab-empty-note::before {
  content: "";
  width: 14px;
  height: 14px;
  flex-shrink: 0;
  background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2338bdf8' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='9'/%3E%3Cline x1='12' y1='16' x2='12' y2='12'/%3E%3Cline x1='12' y1='8' x2='12.01' y2='8'/%3E%3C/svg%3E") center/contain no-repeat;
}

.right-controls { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
.role-label {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  font-size: 11.5px;
  font-weight: 600;
  color: var(--muted);
  padding: 6px 11px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border);
  background: var(--surface-2);
  white-space: nowrap;
}
.role-label.can-edit {
  color: var(--emerald-text);
  background: var(--emerald-soft);
  border-color: var(--emerald-border);
}
.role-label.is-admin {
  color: var(--indigo-text);
  background: var(--indigo-soft);
  border-color: var(--indigo-border);
}

/* Buttons */
.btn {
  padding: 6px 12px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border-strong);
  background: var(--surface-2);
  color: var(--text);
  font-family: inherit;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  white-space: nowrap;
  transition: background 0.16s var(--ease), border-color 0.16s var(--ease), color 0.16s var(--ease), transform 0.16s var(--ease), box-shadow 0.16s var(--ease);
}
.btn:hover {
  background: var(--surface-3);
  border-color: var(--indigo-border);
  color: var(--text-strong);
  transform: translateY(-1px);
}
.btn:active { transform: translateY(0); }
.btn:focus-visible { outline: 2px solid var(--indigo); outline-offset: 2px; }
.btn:disabled { opacity: 0.48; cursor: not-allowed; transform: none; }
.btn svg { width: 13.5px; height: 13.5px; flex-shrink: 0; }

/* Active Filter Pill (Violet / Indigo / Cyan Accent) */
.btn.active {
  background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
  color: #ffffff;
  border-color: rgba(167, 139, 250, 0.72);
  box-shadow: 0 6px 18px -6px rgba(99, 102, 241, 0.65);
}
.btn.active:hover {
  background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
  color: #ffffff;
}

.btn-primary {
  background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
  color: #ffffff;
  border-color: rgba(167, 139, 250, 0.58);
  box-shadow: 0 6px 18px -8px rgba(124, 58, 237, 0.65);
}
.btn-primary:hover {
  background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
  border-color: #c4b5fd;
  color: #ffffff;
  box-shadow: 0 8px 22px -6px rgba(139, 92, 246, 0.75);
}
.btn-teal { background: var(--emerald); color: #fff; border-color: var(--emerald); }
.btn-teal:hover { opacity: 0.92; border-color: var(--emerald); color: #fff; }
.btn-violet { background: var(--violet); color: #fff; border-color: var(--violet); }
.btn-violet:hover { opacity: 0.92; border-color: var(--violet); color: #fff; }
.btn-danger { background: linear-gradient(135deg, #e11d48 0%, #be123c 100%); color: #fff; border-color: rgba(251, 113, 133, 0.55); }
.btn-danger:hover { opacity: 0.94; color: #fff; }
.btn-ghost-danger { color: var(--rose-text); border-color: var(--rose-border); background: var(--rose-soft); }
.btn-ghost-danger:hover { opacity: 0.92; color: var(--rose-text); }
.btn-sm { padding: 5px 10px; font-size: 11.5px; }

.toolbar-right { margin-left: auto; }
.btn-cs2-send {
  background: linear-gradient(135deg, #059669 0%, #0d9488 100%);
  color: #fff;
  border-color: rgba(52, 211, 153, 0.55);
  box-shadow: 0 4px 12px -4px rgba(5, 150, 105, 0.5);
  font-weight: 700;
}
.btn-cs2-send:hover:not(:disabled) {
  background: linear-gradient(135deg, #10b981 0%, #0d9488 100%);
  color: #fff;
}
.btn-cs2-sent {
  background: var(--emerald-soft);
  color: var(--emerald-text);
  border-color: var(--emerald-border);
  font-weight: 700;
}
.btn-cs2-pending {
  background: var(--surface-2);
  color: var(--muted);
  border-color: var(--border);
  font-weight: 600;
}
.btn-cs2-sync {
  background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
  color: #fff;
  border-color: rgba(129, 140, 248, 0.55);
  box-shadow: 0 4px 12px -4px rgba(59, 130, 246, 0.5);
  font-weight: 700;
}
.btn-cs2-sync:hover:not(:disabled) { color: #fff; filter: brightness(1.06); }
.btn-cs2-synced {
  background: var(--indigo-soft);
  color: var(--indigo-text);
  border-color: var(--indigo-border);
  font-weight: 700;
}

/* Cycle Context Bar */
.cycle-bar {
  display: none;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 10px 15px;
  border-bottom: 1px solid var(--border);
  flex-wrap: wrap;
  flex-shrink: 0;
  animation: slideDown 0.2s var(--ease);
}
.cycle-bar.open { display: flex; }
.cycle-bar.c-6m { background: rgba(5, 150, 105, 0.1); border-bottom-color: rgba(52, 211, 153, 0.28); }
.cycle-bar.c-1y { background: rgba(124, 58, 237, 0.12); border-bottom-color: rgba(167, 139, 250, 0.3); }
.cycle-bar.c-year { background: rgba(59, 130, 246, 0.11); border-bottom-color: rgba(96, 165, 250, 0.3); }
.cycle-bar.c-auto { background: rgba(220, 38, 38, 0.11); border-bottom-color: rgba(251, 113, 133, 0.3); }
.cycle-bar.c-secure { background: rgba(245, 158, 11, 0.14); border-bottom-color: rgba(251, 191, 36, 0.36); }
.cycle-bar.c-ojt { background: rgba(139, 92, 246, 0.12); border-bottom-color: rgba(167, 139, 250, 0.34); }
.cycle-bar.c-other { background: rgba(100, 116, 139, 0.12); border-bottom-color: rgba(148, 163, 184, 0.28); }
.cycle-bar.c-cat { background: var(--surface-2); border-bottom-color: var(--border); }
.cycle-bar-title { font-size: 13px; font-weight: 700; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.cycle-bar.c-6m .cycle-bar-title { color: #059669; }
.cycle-bar.c-1y .cycle-bar-title { color: #7c3aed; }
.cycle-bar.c-year .cycle-bar-title { color: #2563eb; }
.cycle-bar.c-auto .cycle-bar-title { color: #dc2626; }
.cycle-bar.c-secure .cycle-bar-title { color: #b45309; }
.cycle-bar.c-ojt .cycle-bar-title { color: #7c3aed; }
.cycle-bar.c-other .cycle-bar-title { color: var(--text); }
html[data-theme="dark"] .cycle-bar.c-6m .cycle-bar-title, html.dark .cycle-bar.c-6m .cycle-bar-title { color: #6ee7b7; }
html[data-theme="dark"] .cycle-bar.c-1y .cycle-bar-title, html.dark .cycle-bar.c-1y .cycle-bar-title { color: #c4b5fd; }
html[data-theme="dark"] .cycle-bar.c-year .cycle-bar-title, html.dark .cycle-bar.c-year .cycle-bar-title { color: #93c5fd; }
html[data-theme="dark"] .cycle-bar.c-auto .cycle-bar-title, html.dark .cycle-bar.c-auto .cycle-bar-title { color: #fda4af; }
html[data-theme="dark"] .cycle-bar.c-secure .cycle-bar-title, html.dark .cycle-bar.c-secure .cycle-bar-title { color: #fde68a; }
html[data-theme="dark"] .cycle-bar.c-ojt .cycle-bar-title, html.dark .cycle-bar.c-ojt .cycle-bar-title { color: #ddd6fe; }
.cycle-bar.c-cat .cycle-bar-title { color: var(--text); }
.cycle-bar-meta { font-size: 11.5px; color: var(--muted); margin-top: 2px; }
.cycle-cert-link { font-size: 11.5px; font-weight: 600; margin-top: 3px; color: var(--text-2); }
.cycle-cert-link.st-ok { color: var(--emerald-text); }
.cycle-cert-link.st-warn { color: var(--amber-text); }
.cycle-cert-link.st-bad { color: var(--rose-text); }

/* Filter Toolbar */
.toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  padding: 10px 15px;
  border-bottom: 1px solid var(--border);
  flex-wrap: wrap;
  flex-shrink: 0;
  background: var(--surface-2);
}
.toolbar-group { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
.search-box { position: relative; display: flex; align-items: center; }
.search-box svg {
  position: absolute;
  left: 11px;
  width: 14px;
  height: 14px;
  color: var(--muted);
  pointer-events: none;
}
.search {
  padding: 7px 32px 7px 33px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border-strong);
  background: var(--surface);
  color: var(--text-strong);
  width: 265px;
  font-family: inherit;
  font-size: 12.5px;
  transition: border-color 0.16s var(--ease), box-shadow 0.16s var(--ease);
}
.search::placeholder { color: var(--muted); }
.search:focus {
  outline: none;
  border-color: var(--indigo);
  box-shadow: 0 0 0 3px var(--indigo-soft);
}
.kbd-hint {
  position: absolute;
  right: 9px;
  font-size: 10.5px;
  font-weight: 700;
  color: var(--muted);
  pointer-events: none;
  padding: 1px 5px;
  border: 1px solid var(--border);
  border-radius: 4px;
  background: var(--surface-2);
}
.search-box.has-val .kbd-hint { display: none; }

/* Exam Table */
.table-wrap { flex: 1; min-height: 220px; overflow: auto; position: relative; }
.table-wrap::-webkit-scrollbar { width: 8px; height: 8px; }
.table-wrap::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.36); border-radius: 999px; }
.table-wrap::-webkit-scrollbar-thumb:hover { background: rgba(129, 140, 248, 0.6); }
table { width: 100%; border-collapse: collapse; min-width: 980px; }
thead th {
  position: sticky;
  top: 0;
  z-index: 3;
  background: var(--surface-2);
  color: var(--muted);
  font-size: 11.5px;
  font-weight: 700;
  text-align: left;
  padding: 10px 15px;
  border-bottom: 1px solid var(--border-strong);
  white-space: nowrap;
}
html[data-theme="dark"] thead th,
html.dark thead th {
  background: rgba(15, 25, 46, 0.98);
  color: #a9bdd8;
  border-bottom: 1px solid rgba(129, 140, 248, 0.32);
}
tbody td {
  padding: 10px 15px;
  border-bottom: 1px solid var(--border);
  vertical-align: middle;
}
tbody tr.data-row { transition: background 0.14s var(--ease); }
tbody tr.data-row:hover { background: var(--row-hover); }
.group-row td {
  background: var(--group-row-bg);
  color: var(--indigo-text);
  font-size: 12px;
  font-weight: 800;
  padding: 8px 15px;
  border-bottom: 1px solid var(--border);
}
html[data-theme="dark"] .group-row td,
html.dark .group-row td {
  color: #e2e8f0;
  background: linear-gradient(90deg, rgba(79, 70, 229, 0.18) 0%, rgba(16, 26, 46, 0.94) 55%);
}
.course-title-cell { display: flex; flex-direction: column; gap: 2px; }
.course-link { color: var(--text-strong); text-decoration: none; font-weight: 600; transition: color 0.14s; }
.course-link:hover { color: var(--cyan-bright); text-decoration: underline; }
html[data-theme="light"] .course-link:hover { color: var(--indigo-text); }
.course-meta-sub { font-size: 11px; color: var(--muted); }
.course-meta-sub .tag-6m { color: #059669; font-weight: 700; }
.course-meta-sub .tag-1y { color: #7c3aed; font-weight: 700; }
.course-meta-sub .tag-year { color: #2563eb; font-weight: 700; }
.course-meta-sub .tag-auto { color: #dc2626; font-weight: 700; }
.course-meta-sub .tag-secure { color: #b45309; font-weight: 700; }
.course-meta-sub .tag-ojt { color: #7c3aed; font-weight: 700; }
.course-meta-sub .tag-other { color: #64748b; font-weight: 700; }

.cert-badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 2px 8px;
  border-radius: 6px;
  font-size: 10.5px;
  font-weight: 700;
  line-height: 1.35;
  letter-spacing: 0.01em;
  white-space: nowrap;
}
.cert-badge.b-year { background: #2563eb; color: #ffffff; }
.cert-badge.b-auto { background: #dc2626; color: #ffffff; }
.cert-badge.b-secure { background: #f59e0b; color: #0f172a; }
.cert-badge.b-ojt { background: #7c3aed; color: #ffffff; }
.cert-badge.b-6m { background: #059669; color: #ffffff; }
.cert-badge.b-1y { background: #7c3aed; color: #ffffff; }
.cert-badge.b-other, .cert-badge.b-cat { background: #475569; color: #ffffff; }
.cert-dot { width: 8px; height: 8px; border-radius: 999px; flex-shrink: 0; display: inline-block; }
.cert-dot.d-year { background: #3b82f6; }
.cert-dot.d-auto { background: #ef4444; }
.cert-dot.d-secure { background: #fbbf24; }
.cert-dot.d-ojt { background: #8b5cf6; }
.cert-dot.d-6m { background: #10b981; }
.cert-dot.d-1y { background: #8b5cf6; }
.cert-dot.d-other, .cert-dot.d-cat { background: #64748b; }

/* Dashed "+ ระบุ Certify" Chip (Violet/Indigo Accent) */
.cat-cell-btn {
  display: inline-flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 4px;
  padding: 4px 8px;
  border-radius: 7px;
  border: 1px solid transparent;
  background: transparent;
  color: var(--muted);
  font-family: inherit;
  font-size: 11px;
  font-weight: 600;
  cursor: pointer;
  text-align: left;
  max-width: 100%;
  transition: background 0.14s var(--ease), border-color 0.14s var(--ease), color 0.14s var(--ease);
}
.cat-cell-btn:hover {
  background: var(--violet-soft);
  border-color: var(--violet-border);
  color: var(--violet-text);
}
.cat-cell-btn.empty-editable {
  border: 1px dashed var(--indigo-border);
  background: rgba(99, 102, 241, 0.06);
  color: var(--indigo-text);
  padding: 4px 10px;
}
.cat-cell-btn.empty-editable:hover {
  background: var(--violet-soft);
  border-color: var(--violet);
  color: var(--text-strong);
}
.cat-cell-btn.is-static { cursor: default; pointer-events: none; padding: 2px 0; }

.cat-popover {
  position: fixed;
  z-index: 70;
  min-width: 224px;
  max-width: 288px;
  background: var(--surface);
  border: 1px solid var(--indigo-border);
  border-radius: var(--radius-md);
  padding: 9px;
  box-shadow: var(--shadow-modal);
  display: none;
  animation: popIn 0.14s var(--ease);
}
html[data-theme="dark"] .cat-popover,
html.dark .cat-popover {
  background: #0f1b33;
}
.cat-popover.open { display: block; }
.cat-pop-title { font-size: 11px; font-weight: 700; color: var(--muted); padding: 2px 6px 6px; border-bottom: 1px solid var(--border); margin-bottom: 5px; }
.cat-pop-item {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 6px 8px;
  border-radius: 7px;
  cursor: pointer;
  font-size: 12px;
  font-weight: 600;
  color: var(--text);
  transition: background 0.12s;
}
.cat-pop-item:hover { background: var(--surface-3); }
.cat-pop-item input[type="checkbox"] { width: 15px; height: 15px; accent-color: var(--violet); cursor: pointer; flex-shrink: 0; }
.cat-pop-foot { border-top: 1px solid var(--border); margin-top: 5px; padding-top: 6px; display: flex; align-items: center; justify-content: space-between; gap: 6px; }
.cat-btn {
  padding: 4px 9px;
  border-radius: 7px;
  font-family: inherit;
  font-size: 11px;
  font-weight: 600;
  cursor: pointer;
  border: 1px solid var(--border);
  background: var(--surface-2);
  color: var(--muted);
  transition: all 0.14s var(--ease);
}
.cat-btn:hover { border-color: var(--border-strong); color: var(--text); }
.cat-btn.required { background: var(--indigo-soft); color: var(--indigo-text); border-color: var(--indigo-border); }

/* High-Contrast Status Indicators */
.status-txt {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 700;
  white-space: nowrap;
}
.status-txt.passed { color: var(--emerald-text); }
.status-txt.failed { color: var(--rose-text); }
.status-txt.not_taken { color: var(--amber-text); }
.actions { display: flex; justify-content: flex-end; gap: 6px; align-items: center; }
.empty { text-align: center; padding: 48px 20px; color: var(--muted); font-size: 13px; }
.c-ok { color: var(--emerald-text); }
.c-fail { color: var(--rose-text); }
.c-wait { color: var(--amber-text); }
.c-muted { color: var(--muted); font-size: 11.5px; }

/* Back to top FAB */
.to-top-btn {
  position: absolute;
  right: 16px;
  bottom: 16px;
  z-index: 6;
  width: 36px;
  height: 36px;
  border-radius: 999px;
  border: 1px solid var(--indigo-border);
  background: var(--surface-2);
  color: var(--text-strong);
  box-shadow: 0 10px 22px -8px rgba(2, 6, 23, 0.55);
  cursor: pointer;
  display: none;
  place-items: center;
  font-size: 14px;
  font-weight: 700;
  transition: transform 0.16s var(--ease), background 0.16s var(--ease);
}
.to-top-btn.show { display: grid; }
.to-top-btn:hover { transform: translateY(-2px); background: var(--violet); color: #fff; border-color: var(--violet); }

/* Modals */
.modal-bg {
  position: fixed;
  inset: 0;
  background: rgba(3, 8, 20, 0.68);
  backdrop-filter: blur(6px);
  -webkit-backdrop-filter: blur(6px);
  display: none;
  align-items: center;
  justify-content: center;
  padding: 16px;
  z-index: 50;
}
.modal-bg.open { display: flex; animation: fadeIn 0.16s var(--ease); }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
.modal {
  width: 100%;
  max-width: 680px;
  max-height: 86vh;
  overflow: auto;
  background: var(--surface);
  border: 1px solid var(--border-strong);
  border-radius: var(--radius-lg);
  padding: 20px;
  box-shadow: var(--shadow-modal);
  animation: popIn 0.2s var(--ease);
}
html[data-theme="dark"] .modal,
html.dark .modal {
  background: #0e182d;
  border-color: rgba(129, 140, 248, 0.34);
}
.modal.modal-lg { max-width: 840px; }
@keyframes popIn { from { opacity: 0; transform: scale(0.96) translateY(8px); } to { opacity: 1; transform: scale(1) translateY(0); } }
.modal-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 14px; }
.modal-title { font-size: 15.5px; font-weight: 800; letter-spacing: -0.01em; color: var(--text-strong); }
.modal-foot {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  margin-top: 14px;
  padding-top: 12px;
  border-top: 1px solid var(--border);
  flex-wrap: wrap;
}
.attempt-item {
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  padding: 10px 14px;
  margin-bottom: 8px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  background: var(--surface-2);
}
.attempt-item.latest-pass { border-color: var(--emerald-border); background: var(--emerald-soft); }
.attempt-item.latest-fail { border-color: var(--rose-border); background: var(--rose-soft); }

.picker-switch { display: flex; gap: 6px; margin-bottom: 10px; flex-wrap: wrap; }
.picker-tools { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; flex-wrap: wrap; }
.picker-tools .search { flex: 1; min-width: 180px; width: auto; padding-left: 12px; }
.picker-list {
  max-height: 46vh;
  overflow: auto;
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  background: var(--surface-2);
}
.picker-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  border-bottom: 1px solid var(--border);
  cursor: pointer;
  transition: background 0.12s;
}
.picker-item:last-child { border-bottom: none; }
.picker-item:hover { background: var(--row-hover); }
.picker-item input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--violet); flex-shrink: 0; cursor: pointer; }
.picker-main { min-width: 0; flex: 1; }
.picker-title { font-weight: 600; font-size: 12.5px; color: var(--text-strong); }
.picker-meta { font-size: 11px; color: var(--muted); display: flex; gap: 8px; flex-wrap: wrap; margin-top: 2px; }

.form-field { margin-bottom: 12px; }
.form-label,
.form-field label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 5px; color: var(--text); }
.form-input,
.form-textarea,
.form-field input[type="text"],
.form-field input[type="password"] {
  width: 100%;
  padding: 8px 11px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border-strong);
  background: var(--surface-2);
  color: var(--text-strong);
  font-family: inherit;
  font-size: 12.5px;
}
.form-input:focus,
.form-textarea:focus,
.form-field input:focus { outline: none; border-color: var(--indigo); box-shadow: 0 0 0 3px var(--indigo-soft); }
.form-textarea { min-height: 72px; resize: vertical; }
.snap-summary {
  display: flex;
  gap: 14px;
  flex-wrap: wrap;
  padding: 10px 12px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border);
  background: var(--surface-2);
  font-size: 12px;
  font-weight: 700;
}

.round-card {
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  background: var(--surface-2);
  margin-bottom: 10px;
  overflow: hidden;
}
.round-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 10px;
  padding: 12px 14px;
  flex-wrap: wrap;
}
.round-title { font-weight: 700; font-size: 13.5px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; color: var(--text-strong); }
.round-cycle-txt { display: inline-flex; align-items: center; gap: 4px; padding: 2px 7px; border-radius: 6px; font-size: 11px; font-weight: 700; }
.round-cycle-txt.t-6m { background: #059669; color: #fff; }
.round-cycle-txt.t-1y { background: #7c3aed; color: #fff; }
.round-cycle-txt.t-year { background: #2563eb; color: #fff; }
.round-cycle-txt.t-auto { background: #dc2626; color: #fff; }
.round-cycle-txt.t-secure { background: #f59e0b; color: #0f172a; }
.round-cycle-txt.t-ojt { background: #8b5cf6; color: #fff; }
.round-cycle-txt.t-other { background: #475569; color: #fff; }
.round-meta { font-size: 11.5px; color: var(--muted); margin-top: 3px; }
.round-note { font-size: 11.5px; color: var(--text-2); margin-top: 6px; padding-top: 6px; border-top: 1px dashed var(--border); }
.round-actions { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.round-body { border-top: 1px solid var(--border); background: var(--surface); padding: 8px 10px; overflow-x: auto; }
.round-mini-table { width: 100%; border-collapse: collapse; min-width: 560px; font-size: 12px; }
.round-mini-table th { position: static; background: var(--surface-2); padding: 6px 8px; font-size: 11px; }
.round-mini-table td { padding: 6px 8px; border-bottom: 1px solid var(--border); }
.round-mini-table tr:last-child td { border-bottom: none; }
.hist-tag {
  display: inline-flex;
  align-items: center;
  padding: 1px 7px;
  border-radius: 999px;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.01em;
}
.hist-tag.auto { background: var(--cyan-soft); color: var(--cyan-bright); border: 1px solid var(--cyan-border); }
html[data-theme="light"] .hist-tag.auto { color: #0284c7; }
.hist-tag.edited { background: var(--amber-soft); color: var(--amber-text); border: 1px solid var(--amber-border); }
.hist-edit-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 10px; margin-bottom: 10px; }
.hist-edit-table-wrap { border: 1px solid var(--border); border-radius: var(--radius-md); overflow: auto; max-height: 310px; background: var(--surface); margin-bottom: 10px; }
.hist-edit-table { width: 100%; border-collapse: collapse; min-width: 640px; font-size: 12px; }
.hist-edit-table th { position: sticky; top: 0; background: var(--surface-2); padding: 7px 8px; font-size: 11px; text-align: left; border-bottom: 1px solid var(--border); z-index: 1; }
.hist-edit-table td { padding: 6px 6px; border-bottom: 1px solid var(--border); vertical-align: middle; }
.hist-edit-table tr:last-child td { border-bottom: none; }
.hist-edit-input, .hist-edit-select {
  width: 100%;
  padding: 5px 7px;
  border-radius: 6px;
  border: 1px solid var(--border-strong);
  background: var(--surface-2);
  color: var(--text-strong);
  font: inherit;
  font-size: 12px;
}
.hist-add-row {
  display: grid;
  grid-template-columns: 110px 1fr 120px auto;
  gap: 6px;
  align-items: center;
  padding: 8px 10px;
  border: 1px dashed var(--border-strong);
  border-radius: var(--radius-sm);
  background: var(--surface-2);
  margin-bottom: 12px;
}
@media (max-width: 720px) { .hist-add-row { grid-template-columns: 1fr 1fr; } }

/* Block Manager Modal */
.bm-section { margin-bottom: 14px; }
.bm-section-title { font-size: 11.5px; font-weight: 700; color: var(--muted); margin-bottom: 7px; }
.bm-chips { display: flex; flex-wrap: wrap; gap: 6px; }
.bm-add-row { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
.bm-add-row .form-input { flex: 1; min-width: 200px; }
.bm-list { border: 1px solid var(--border); border-radius: var(--radius-md); overflow: hidden; background: var(--surface-2); }
.bm-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  flex-wrap: wrap;
  padding: 10px 12px;
  border-bottom: 1px solid var(--border);
  background: var(--surface);
}
.bm-row:last-child { border-bottom: none; }
.bm-row.is-hidden { background: var(--surface-2); opacity: 0.78; }
.bm-row-main { min-width: 0; flex: 1; }
.bm-row-title { font-size: 13px; font-weight: 700; color: var(--text-strong); display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
.bm-row-meta { font-size: 11px; color: var(--muted); margin-top: 2px; }
.bm-row-actions { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.bm-empty { padding: 14px; font-size: 12px; color: var(--muted); }

/* Toast */
.toast {
  position: fixed;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%) translateY(10px);
  background: rgba(15, 25, 46, 0.96);
  color: #f8fafc;
  padding: 9px 16px;
  border-radius: 10px;
  font-size: 12.5px;
  font-weight: 600;
  box-shadow: 0 14px 32px rgba(2, 6, 23, 0.52);
  border: 1px solid rgba(103, 232, 249, 0.34);
  opacity: 0;
  pointer-events: none;
  z-index: 60;
  transition: opacity 0.18s var(--ease), transform 0.18s var(--ease);
}
.toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }

/* Bookmarklet Installer Modal */
.bml-drop {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
  padding: 20px 16px;
  border-radius: var(--radius-md);
  border: 1.5px dashed var(--indigo-border);
  background: var(--indigo-soft);
  text-align: center;
  margin-bottom: 14px;
}
.bml-drag-link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 20px;
  border-radius: 10px;
  background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
  color: #fff;
  font-size: 14px;
  font-weight: 700;
  text-decoration: none;
  cursor: grab;
  box-shadow: 0 8px 20px -8px rgba(79, 70, 229, 0.7);
  transition: transform 0.15s var(--ease), box-shadow 0.15s var(--ease);
}
.bml-drag-link:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.8); }
.bml-drag-link:active { cursor: grabbing; transform: translateY(0); }
.bml-hint { font-size: 11.5px; color: var(--text-2); }
.bml-steps { display: flex; flex-direction: column; gap: 8px; margin-bottom: 14px; }
.bml-step {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 9px 12px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border);
  background: var(--surface-2);
  font-size: 12.5px;
  color: var(--text);
}
.bml-step-num {
  width: 22px;
  height: 22px;
  border-radius: 999px;
  flex-shrink: 0;
  background: var(--indigo);
  color: #fff;
  font-size: 11.5px;
  font-weight: 800;
  display: grid;
  place-items: center;
}
.bml-code-box {
  display: flex;
  gap: 8px;
  align-items: center;
  padding: 8px 10px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border);
  background: var(--surface-2);
}
.bml-code-input {
  flex: 1;
  min-width: 0;
  border: none;
  background: transparent;
  color: var(--text-2);
  font-family: "IBM Plex Mono", ui-monospace, monospace;
  font-size: 11px;
  outline: none;
}

body.is-viewer .viewer-hidden { display: none !important; }
.hist-recent-tag {
  display: inline-block;
  margin-left: 5px;
  padding: 1px 6px;
  border-radius: 999px;
  font-size: 10px;
  font-weight: 700;
  background: rgba(14, 165, 233, 0.14);
  color: #0369a1;
  border: 1px solid rgba(14, 165, 233, 0.28);
  vertical-align: middle;
  white-space: nowrap;
}
html[data-theme="dark"] .hist-recent-tag,
html.dark .hist-recent-tag {
  background: rgba(56, 189, 248, 0.16);
  color: #7dd3fc;
  border-color: rgba(56, 189, 248, 0.36);
}

/* Reduced Motion & Touch Guardrails */
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
  .exam-ic-layer, .hdr-ic-traces { transform: none !important; }
  .exam-spotlight, header::before, .hero-wrap::before { display: none !important; }
}
html.exam-motion-off .exam-ic-layer,
html.exam-motion-off .hdr-ic-traces { transform: none !important; }
html.exam-motion-off .exam-spotlight,
html.exam-motion-off header::before,
html.exam-motion-off .hero-wrap::before { display: none !important; }

/* Clean Forced Light Mode for Print */
@media print {
  :root,
  html,
  html[data-theme="dark"],
  html.dark {
    --bg: #ffffff !important;
    --surface: #ffffff !important;
    --surface-2: #f8fafc !important;
    --surface-3: #e2e8f0 !important;
    --surface-glass: #ffffff !important;
    --border: #cbd5e1 !important;
    --border-strong: #94a3b8 !important;
    --text: #0f172a !important;
    --text-strong: #000000 !important;
    --text-2: #334155 !important;
    --muted: #475569 !important;
    --indigo-text: #3730a3 !important;
    --emerald-text: #047857 !important;
    --rose-text: #be123c !important;
    --amber-text: #b45309 !important;
    --group-row-bg: #f1f5f9 !important;
    color-scheme: light !important;
  }
  .exam-ic-backdrop,
  .exam-spotlight,
  .hdr-ic-traces,
  header .header-actions,
  .toolbar,
  .cycle-bar,
  .actions,
  .to-top-btn,
  .banner,
  .right-controls,
  .hero-compact-btn { display: none !important; }
  header {
    background: #ffffff !important;
    color: #0f172a !important;
    border-bottom: 2px solid #cbd5e1 !important;
    box-shadow: none !important;
    padding: 8px 0 !important;
  }
  header::after, header::before, .hero-wrap::before { display: none !important; }
  .brand-main-name, .brand-main-ver, .brand-title, .brand-org { color: #0f172a !important; }
  body { height: auto !important; overflow: visible !important; background: #ffffff !important; color: #000000 !important; }
  main { padding: 8px 0 0 !important; max-width: none !important; }
  .hero-wrap, .workspace, .panel {
    background: #ffffff !important;
    box-shadow: none !important;
    border-color: #cbd5e1 !important;
    overflow: visible !important;
  }
  .ring-pct { color: #0f172a !important; }
  thead th { background: #f1f5f9 !important; color: #0f172a !important; position: static !important; }
  .group-row td { background: #f1f5f9 !important; color: #0f172a !important; }
  .table-wrap { overflow: visible !important; }
}
</style>
</head>
<body class="is-viewer">

<!-- Faint Ambient Semiconductor / IC Backdrop -->
<div class="exam-ic-backdrop" aria-hidden="true">
  <div class="exam-ic-layer">
    <svg viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" fill="none">
      <g stroke="#38bdf8" stroke-opacity="0.11" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round">
        <path d="M0 110 H240 L290 60 H520"/>
        <path d="M0 132 H195 L255 192 H420"/>
        <path d="M1600 118 H1340 L1285 63 H1040"/>
        <path d="M1600 156 H1390 L1320 226 H1180"/>
        <path d="M0 780 H210 L268 722 H430"/>
        <path d="M1600 790 H1360 L1302 732 H1120"/>
      </g>
      <g fill="#67e8f9" fill-opacity="0.35">
        <circle cx="290" cy="60" r="2.8"/>
        <circle cx="420" cy="192" r="2.5"/>
        <circle cx="1285" cy="63" r="2.8"/>
        <circle cx="1180" cy="226" r="2.5"/>
        <circle cx="268" cy="722" r="2.5"/>
        <circle cx="1302" cy="732" r="2.8"/>
      </g>
    </svg>
  </div>
</div>
<div class="exam-spotlight" aria-hidden="true"></div>

<header>
  <!-- Subtle header IC trace graphics -->
  <svg class="hdr-ic-traces" viewBox="0 0 1600 72" preserveAspectRatio="xMidYMid slice" fill="none" aria-hidden="true">
    <g stroke="#38bdf8" stroke-opacity="0.22" stroke-width="1.1" stroke-linecap="round">
      <path d="M510 14 H670 L692 36 H820"/>
      <path d="M550 56 H660 L688 28 H760"/>
      <path d="M745 58 H850 L874 34 H960"/>
      <path d="M620 42 H710"/>
    </g>
    <g fill="#67e8f9" fill-opacity="0.45">
      <circle cx="670" cy="14" r="2.2"/>
      <circle cx="820" cy="36" r="2.2"/>
      <circle cx="760" cy="28" r="2"/>
      <circle cx="960" cy="34" r="2"/>
    </g>
  </svg>

  <div class="header-inner">
    <div class="brand">
      <a id="examBrandHomeLink" class="brand-mark" href="index.php?page=expire#expire" title="ไปที่หน้า Expiring Certifications">
        <img id="brandLogoImg" src="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" alt="<?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?>" referrerpolicy="no-referrer" onerror="this.style.display='none';this.parentNode.textContent='U';">
      </a>
      <div class="brand-copy">
        <div id="examBrandTopRow" class="brand-top-row"><?php echo cs2_render_brand_top_row_html($main_site_title, 'brand-'); ?></div>
        <div id="examBrandTitle" class="brand-title"><?php echo htmlspecialchars($exam_site_title, ENT_QUOTES); ?></div>
      </div>
      <span class="brand-org-sep" aria-hidden="true"></span>
      <div class="brand-org">UTAC THAI LIMITED |<br>TECH TRAINER PORTAL</div>
    </div>

    <div id="header-actions" class="header-actions">
      <span id="connLabel" class="conn-text viewer-hidden">รอข้อมูลจาก Moodle</span>
      <button id="printBtn" class="hdr-btn viewer-hidden" type="button" title="พิมพ์รายงาน">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
        พิมพ์
      </button>
      <a id="resyncExamsBtn" class="hdr-btn resync-btn" href="http://th1srelearning/moodle/login/index.php#utl_exam_flow=1&force=1&resync=1" target="utl_moodle_window" title="ล้างแคชเก่าและซิงค์ผลสอบทั้งหมดจาก Moodle ใหม่ทันที (ใช้หลังลบข้อสอบหรืออัปเดตประวัติ)">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
        ซิงค์คะแนนใหม่
      </a>
      <a id="goMoodleBtn" class="hdr-btn primary viewer-hidden" href="http://th1srelearning/moodle/login/index.php#utl_exam_flow=1" target="utl_moodle_window" title="เปิดหน้าเข้าสู่ระบบ Moodle (ใช้แท็บเดิมซ้ำ)">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        ไปที่ Moodle
      </a>
      <button id="themeBtn" class="theme-pill" type="button" role="switch" aria-checked="true" title="สลับโหมดสี Light / Dark">
        <span class="theme-pill-thumb" aria-hidden="true"></span>
        <span class="theme-pill-opt is-light">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
          Light
        </span>
        <span class="theme-pill-opt is-dark">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
          Dark
        </span>
      </button>
      <button id="authBtn" class="hdr-btn auth-in" type="button" title="เข้าสู่ระบบเพื่อแก้ไขข้อมูล">เข้าสู่ระบบ</button>
    </div>
  </div>
</header>

<main>
  <div id="banner" class="banner" style="display:none;">
    <div class="banner-left" id="bannerText"></div>
    <button id="bannerClose" class="banner-close" type="button" aria-label="ปิด">&times;</button>
  </div>

  <div class="hero-wrap is-compact" id="heroWrap">
    <div class="hero-grid" id="heroGrid">
      <section class="panel emp-panel" id="empPanel" aria-label="ข้อมูลพนักงานจาก Current Employee">
        <div class="emp-layout">
          <div class="emp-photo-frame" id="empPhotoFrame">
            <span class="emp-photo-initials" id="avatar">U</span>
            <img id="empPhotoImg" alt="รูปพนักงาน" referrerpolicy="no-referrer" style="display:none;">
          </div>
          <div class="emp-info">
            <div class="emp-head">
              <div class="emp-name-wrap">
                <div class="emp-name" id="empName">-</div>
                <div class="emp-thainame" id="empThaiName" style="display:none;"></div>
                <div class="emp-meta-line">
                  <span>EN: <b class="mono" id="empEn">ไม่ระบุ</b></span>
                  <span aria-hidden="true">|</span>
                  <span>UID: <b class="mono" id="empUid">-</b></span>
                  <span aria-hidden="true">|</span>
                  <span id="empCount">รวม 0 วิชา</span>
                </div>
              </div>
              <div class="emp-head-right">
                <div class="emp-sync-time mono" id="syncTime">-</div>
              </div>
            </div>
            <div id="empCompactMeta" class="emp-compact-meta"></div>
            <div id="empDetailsGrid" class="emp-details-grid"></div>
            <div id="empNoteLine" class="emp-note-line" style="display:none;"></div>
          </div>
        </div>
      </section>

      <section class="panel sum-panel" aria-label="สรุปผลการสอบ">
        <div class="sum-top">
          <div class="ring-wrap">
            <svg width="88" height="88" viewBox="0 0 88 88" style="transform:rotate(-90deg)">
              <defs>
                <linearGradient id="ringGradOk" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#22d3ee"/>
                  <stop offset="55%" stop-color="#6366f1"/>
                  <stop offset="100%" stop-color="#10b981"/>
                </linearGradient>
                <linearGradient id="ringGradFail" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#f43f5e"/>
                  <stop offset="100%" stop-color="#fb923c"/>
                </linearGradient>
              </defs>
              <circle cx="44" cy="44" r="35" fill="none" stroke="var(--surface-3)" stroke-width="6.5"></circle>
              <circle id="donutArc" class="ring-arc" cx="44" cy="44" r="35" fill="none" stroke="url(#ringGradOk)" stroke-width="6.5" stroke-linecap="round" stroke-dasharray="219.91" stroke-dashoffset="219.91"></circle>
            </svg>
            <div class="ring-center">
              <div class="ring-pct mono" id="donutPct">0%</div>
              <div class="ring-sub mono" id="donutSub">0/0</div>
            </div>
          </div>
          <div class="bars-col" id="barsCol">
            <div id="sumBarsList"></div>
            <div class="sum-rule" id="sumRule">ตัดสินจากผลสอบครั้งล่าสุด (ย้อนหลัง 5 เดือน) · เกณฑ์ผ่าน 100%</div>
          </div>
        </div>

        <div class="kpi-strip" id="kpiStrip"></div>
      </section>
    </div>
    <button type="button" id="heroCompactBtn" class="hero-compact-btn" aria-expanded="false" aria-controls="heroGrid" title="สลับแสดงข้อมูลส่วนบนแบบกระชับ / เต็ม">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
      <span id="heroCompactBtnLabel">ขยาย</span>
    </button>
  </div>

  <section class="workspace">
    <div class="tabs-row">
      <div class="tabs" id="tabsList"></div>
      <div class="right-controls">
        <span id="roleChip" class="role-label viewer-hidden">ดูอย่างเดียว</span>
        <button id="toggleAllCertBtn" class="btn" type="button" style="display:none;" title="สลับแสดง Certify ทั้งหมดสำหรับจัดการรายวิชา">แสดง Certify ทั้งหมด</button>
        <button id="manageBlocksBtn" class="btn" type="button" style="display:none;">จัดการบล็อค</button>
        <button id="openPickerBtn" class="btn btn-primary" type="button" style="display:none;">+ จัดรายวิชา Certify</button>
        <button id="openHistoryBtn" class="btn" type="button">ประวัติรอบสอบ <span class="mono" id="histCount">0</span></button>
        <button id="resetCatBtn" class="btn" type="button" style="display:none;">รีเซ็ตหมวดหมู่</button>
      </div>
    </div>

    <div id="cycleBar" class="cycle-bar">
      <div>
        <div class="cycle-bar-title" id="cycleBarTitle"></div>
        <div class="cycle-bar-meta" id="cycleBarMeta"></div>
        <div class="cycle-cert-link" id="cycleCertLink" style="display:none;"></div>
      </div>
      <div class="toolbar-group" id="cycleBarActions"></div>
    </div>

    <div class="toolbar">
      <div class="toolbar-group">
        <div class="search-box" id="searchBox">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input id="searchInput" class="search" type="search" placeholder="ค้นหารหัสวิชา / ชื่อวิชา...">
          <span class="kbd-hint mono">/</span>
        </div>
        <button class="btn active" data-status="all" type="button" id="stAll">ทั้งหมด (0)</button>
        <button class="btn" data-status="passed" type="button" id="stPass">สอบผ่านแล้ว (0)</button>
        <button class="btn" data-status="failed" type="button" id="stFail">ไม่ผ่าน (0)</button>
        <button class="btn" data-status="not_taken" type="button" id="stWait">ยังไม่สอบ (0)</button>
      </div>
      <div class="toolbar-group toolbar-right">
        <button id="syncCs2Btn" class="btn btn-cs2-sync viewer-hidden" type="button" style="display:none;" title="อัปเดตข้อมูลผลการสอบปัจจุบันของพนักงานไปที่ <?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?> (กรณีเพิ่มข้อสอบหรือยังสอบไม่เสร็จ)">↻ อัปเดตข้อมูลไประบบหลัก</button>
        <button id="submitCs2Btn" class="btn btn-cs2-send" type="button" style="display:none;">✓ อัปเดตการสอบเสร็จสิ้น → <span data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span></button>
        <div id="exportActionsGroup" class="toolbar-group viewer-hidden">
          <button id="csvBtn" class="btn" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Export CSV
          </button>
          <button id="jsonBtn" class="btn" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
            คัดลอก JSON
          </button>
        </div>
      </div>
    </div>

    <div class="table-wrap" id="tableWrap">
      <table>
        <thead>
          <tr>
            <th style="width:115px;">รหัสวิชา</th>
            <th>ชื่อวิชา / แบบทดสอบ</th>
            <th style="width:136px;">หมวดหมู่ (Certify)</th>
            <th style="width:268px;">วันที่สอบล่าสุด</th>
            <th style="width:186px;text-align:right;">คะแนนล่าสุด</th>
            <th style="width:138px;">สถานะ</th>
            <th style="width:196px;text-align:right;">จัดการ</th>
          </tr>
        </thead>
        <tbody id="tbody"></tbody>
      </table>
    </div>
    <button id="toTopBtn" class="to-top-btn" type="button" title="กลับขึ้นด้านบน" aria-label="กลับขึ้นด้านบน">↑</button>
  </section>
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
        <div class="c-muted" id="pickerSub">สิทธิ์ระดับ Admin / Editor / User</div>
      </div>
      <button id="pickerClose" class="btn" type="button">ปิด</button>
    </div>
    <div class="picker-switch" id="pickerSwitch"></div>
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
      <input id="archiveLabel" class="form-input" type="text" maxlength="160" placeholder="เช่น สอบรอบ 6 เดือน (ครึ่งปีหลัง 2569)">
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
        <div class="modal-title">ประวัติรอบการสอบ (Certify / รอบสอบ)</div>
        <div class="c-muted" id="roundHistSub">บันทึกอัตโนมัติเมื่อซิงก์ผลสอบ · สามารถเพิ่ม แก้ไข หรือลบประวัติได้</div>
      </div>
      <div class="toolbar-group">
        <button id="roundHistAddBtn" class="btn btn-primary btn-sm" type="button" style="display:none;">+ เพิ่มประวัติ</button>
        <button id="roundHistClose" class="btn" type="button">ปิด</button>
      </div>
    </div>
    <div class="picker-switch" id="roundHistFilters"></div>
    <div id="roundHistList"></div>
  </div>
</div>

<div id="histEditBg" class="modal-bg" role="dialog" aria-modal="true">
  <div class="modal modal-lg">
    <div class="modal-head">
      <div>
        <div class="modal-title" id="histEditTitle">แก้ไขประวัติรอบการสอบ</div>
        <div class="c-muted" id="histEditSub">ปรับแก้ชื่อรอบ หมายเหตุ สถานะ วันที่ หรือเพิ่ม/ลบรายวิชาในประวัติ</div>
      </div>
      <button id="histEditClose" class="btn" type="button">ปิด</button>
    </div>
    <div class="hist-edit-grid">
      <div class="form-field" style="margin-bottom:0;">
        <label class="form-label" for="histEditCycle">บล็อค / รอบ Certify</label>
        <select id="histEditCycle" class="form-input"></select>
      </div>
      <div class="form-field" style="margin-bottom:0;">
        <label class="form-label" for="histEditLabel">ชื่อรอบการสอบ</label>
        <input id="histEditLabel" class="form-input" type="text" maxlength="160" placeholder="เช่น AUTO (2569)">
      </div>
    </div>
    <div class="form-field">
      <label class="form-label" for="histEditNote">หมายเหตุ (ไม่บังคับ)</label>
      <textarea id="histEditNote" class="form-textarea" maxlength="500" style="min-height:56px;" placeholder="รายละเอียดเพิ่มเติม..."></textarea>
    </div>
    <div class="hist-edit-table-wrap">
      <table class="hist-edit-table">
        <thead>
          <tr>
            <th style="width:104px;">รหัสวิชา</th>
            <th>ชื่อวิชา</th>
            <th style="width:120px;">สถานะ</th>
            <th style="width:118px;">คะแนน (เช่น 20/20)</th>
            <th style="width:165px;">วันที่สอบ</th>
            <th style="width:44px;text-align:center;">ลบ</th>
          </tr>
        </thead>
        <tbody id="histEditRows"></tbody>
      </table>
    </div>
    <div class="hist-add-row">
      <input id="histAddCode" class="hist-edit-input mono" type="text" placeholder="รหัสวิชา (เช่น AZAU1010)" list="histCourseDatalist">
      <input id="histAddTitle" class="hist-edit-input" type="text" placeholder="ชื่อวิชา (เว้นว่างได้ถ้าเลือกจากรายการ)">
      <select id="histAddStatus" class="hist-edit-select">
        <option value="passed">✓ สอบผ่านแล้ว</option>
        <option value="failed">✕ ไม่ผ่าน</option>
        <option value="not_taken">• ยังไม่สอบ</option>
      </select>
      <button id="histAddCourseBtn" class="btn btn-teal btn-sm" type="button">+ เพิ่มวิชา</button>
      <datalist id="histCourseDatalist"></datalist>
    </div>
    <div class="modal-foot">
      <span class="c-muted" id="histEditSummary">รวม 0 วิชา</span>
      <div class="toolbar-group">
        <button id="histEditCancel" class="btn" type="button">ยกเลิก</button>
        <button id="histEditSave" class="btn btn-primary" type="button">บันทึกการเปลี่ยนแปลง</button>
      </div>
    </div>
  </div>
</div>

<div id="blocksBg" class="modal-bg" role="dialog" aria-modal="true">
  <div class="modal">
    <div class="modal-head">
      <div>
        <div class="modal-title">จัดการบล็อค / รอบ Certify</div>
        <div class="c-muted">เชื่อมโยงกับ Certify ในระบบ <span data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span> · เพิ่ม ซ่อน หรือลบบล็อคที่ไม่ได้ใช้งาน</div>
      </div>
      <button id="blocksClose" class="btn" type="button">ปิด</button>
    </div>
    <div class="bm-section">
      <div class="bm-section-title">เพิ่ม Certify จากระบบ <span data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span></div>
      <div id="bmCertChips" class="bm-chips"></div>
    </div>
    <div class="bm-section">
      <div class="bm-section-title">เพิ่มบล็อคกำหนดเอง</div>
      <div class="bm-add-row">
        <input id="bmCustomInput" class="form-input" type="text" maxlength="40" placeholder="เช่น SECURE, ESD, สอบรอบ 3 เดือน...">
        <button id="bmCustomAddBtn" class="btn btn-primary" type="button">+ เพิ่มบล็อค</button>
      </div>
    </div>
    <div class="bm-section" style="margin-bottom:0;">
      <div class="bm-section-title">บล็อคทั้งหมด (ซ่อน / แสดง / ลบ)</div>
      <div id="bmList" class="bm-list"></div>
    </div>
    <div class="modal-foot">
      <button id="bmRestoreBtn" class="btn" type="button">กู้คืนบล็อคเริ่มต้น</button>
      <span class="c-muted">ข้อมูลรายวิชาและประวัติเก่าจะไม่ถูกลบเมื่อซ่อนหรือลบบล็อค</span>
    </div>
  </div>
</div>

<div id="loginBg" class="modal-bg" role="dialog" aria-modal="true" aria-label="เข้าสู่ระบบเพื่อแก้ไขข้อมูล">
  <div class="modal" style="max-width:420px;">
    <div class="modal-head">
      <div>
        <div class="modal-title">เข้าสู่ระบบเพื่อแก้ไขข้อมูล</div>
        <div class="c-muted">ใช้บัญชีเดียวกับ <span id="examLoginBrandName"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span> (Admin / Editor / User)</div>
      </div>
      <button id="loginClose" class="btn" type="button">ปิด</button>
    </div>
    <form id="examLoginForm" autocomplete="on">
      <div id="loginErrBox" class="login-err"></div>
      <div class="form-field">
        <label for="loginUsername">Username</label>
        <input id="loginUsername" type="text" placeholder="เช่น admin หรือรหัสพนักงาน" required autocomplete="username">
      </div>
      <div class="form-field">
        <label for="loginPassword">Password</label>
        <input id="loginPassword" type="password" placeholder="กรอกรหัสผ่าน" required autocomplete="current-password">
      </div>
      <div class="modal-foot">
        <span class="c-muted">เข้าสู่ระบบเพื่อจัดการบล็อคและรายวิชา</span>
        <div class="toolbar-group">
          <button id="loginCancelBtn" class="btn" type="button">ยกเลิก</button>
          <button id="loginSubmitBtn" class="btn btn-primary" type="submit">เข้าสู่ระบบ</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div id="catPopover" class="cat-popover" role="dialog" aria-label="เลือก Certify ของรายวิชา"></div>

<div id="toast" class="toast"></div>

<script>
(function () {
  'use strict';
  window.name = 'utl_exam_dashboard';

  const MOODLE_BASE = 'http://th1srelearning/moodle';
  const PASSING_SCORE = 100;
  let MAIN_SITE_TITLE = '<?php echo str_replace(array("\\", "'", "\r", "\n", "</"), array("\\\\", "\\'", "", "", "<\\/"), (string)$main_site_title); ?>';
  const SERVER_GET = {};

  const K_CAT = 'utl_course_categories_v1';
  const K_THEME = 'utl_theme_v1';
  const K_TITLES = 'utl_course_titles_v1';
  const K_URLS = 'utl_course_urls_v1';
  const K_EXAMS = 'utl_cached_exams_v1';
  const K_PROFILES = 'utl_cached_profiles_v1';
  const K_CE_CACHE = 'utl_company_emp_cache_v1';
  const K_BLOCKS_CACHE = 'utl_exam_blocks_cache_v1';
  const K_EMP_VIEW = 'utl_hero_view_v2';
  const K_DEL_AUTOSIG = 'utl_exam_del_autosig_v1';
  const K_PENDING_RESYNC = 'utl_exam_pending_resync_v1';
  const K_AUTH = 'cs2_auth_token';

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
  const safeImgUrl = (u) => {
    const s = String(u || '').trim();
    return /^https?:\/\//i.test(s) ? s : '';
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
    let s = String(str).replace(/\s+/g, ' ').trim();
    const prefixRe = /^(?:finished|submitted|completed|graded|in\s*progress|เสร็จสมบูรณ์|เสร็จสิ้น|แล้วเสร็จ|ทำเสร็จแล้ว|ทำเสร็จ|เสร็จเมื่อ|เสร็จ|ส่งแล้ว|ส่งเมื่อ|ให้คะแนนแล้ว|กำลังดำเนินการ)\s*[:\-–—]?\s*/i;
    for (let i = 0; i < 6; i++) {
      const next = s.replace(prefixRe, '').trim();
      if (next === s) break;
      s = next;
    }
    s = s.replace(/(\d{1,2}:\d{2})(am|pm)\b/gi, '$1 $2');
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
    const num = s.match(/(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/);
    if (num) {
      let y = parseInt(num[3], 10); if (y >= 2400) y -= 543;
      const mo = parseInt(num[2], 10) - 1;
      const da = parseInt(num[1], 10);
      if (mo >= 0 && mo <= 11 && da >= 1 && da <= 31) {
        return new Date(y, mo, da, h, min).getTime();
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
    let coursesCount = 0;
    const cArr = tryJson(p.get('courses') || '');
    if (Array.isArray(cArr)) {
      coursesCount = cArr.length;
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

    const syncMode = String(p.get('sync') || '').trim().toLowerCase();
    const resync = p.get('resync') === '1';
    const partialReplace = p.get('replace') === '1';

    return {
      en: (p.get('en') || '').trim().toUpperCase() || 'ไม่ระบุ',
      user: (p.get('user') || '').trim() || 'พนักงาน UTL',
      uid: (p.get('uid') || '').trim() || '-',
      codes, titles, urls, exams,
      coursesCount,
      syncMode,
      resync,
      partialReplace,
      syncedAt: new Date().toISOString(),
      source: 'moodle_url'
    };
  }

  function hasPendingResyncFlag() {
    try {
      const ts = parseInt(localStorage.getItem(K_PENDING_RESYNC) || '0', 10) || 0;
      if (!ts) return false;
      if (Date.now() - ts > 10 * 60 * 1000) {
        localStorage.removeItem(K_PENDING_RESYNC);
        return false;
      }
      return true;
    } catch { return false; }
  }

  function consumePendingResyncFlag() {
    try { localStorage.removeItem(K_PENDING_RESYNC); } catch {}
  }

  function hydrate(incoming) {
    if (!incoming) return null;
    const realUid = incoming.uid && incoming.uid !== '-';
    const uidKey = realUid ? incoming.uid : incoming.user;
    const examsCache = loadJson(K_EXAMS, {});
    const pendingResync = hasPendingResyncFlag();
    const hasMoodleData = Boolean(realUid || incoming.coursesCount > 0 || incoming.exams.length > 0 || incoming.syncMode);
    const isFullSync =
      incoming.syncMode === 'full' ||
      incoming.resync === true ||
      (pendingResync && hasMoodleData && incoming.syncMode !== 'partial') ||
      (incoming.syncMode !== 'partial' && (incoming.coursesCount >= 2 || incoming.codes.length >= 2));

    const mergedMap = new Map();
    const keyOf = (ex) => `${normCode(ex.code)}|${(ex.quiz || '').trim()}|${(ex.date || '').trim()}|${(ex.grade || '').trim()}`;

    if (isFullSync) {
      // Full Moodle sync is authoritative: replace cached attempts so deleted Moodle attempts are immediately removed
      incoming.exams.forEach((x) => mergedMap.set(keyOf(x), x));
      if (pendingResync && hasMoodleData) consumePendingResyncFlag();
    } else if (incoming.syncMode === 'partial' && incoming.partialReplace && incoming.codes.length > 0) {
      // Single-course full-list refresh: replace only the refreshed course(s), keep other courses intact
      const replacedCodes = new Set(incoming.codes.map(normCode));
      (examsCache[uidKey] || []).forEach((x) => {
        if (!replacedCodes.has(normCode(x.code))) mergedMap.set(keyOf(x), x);
      });
      incoming.exams.forEach((x) => mergedMap.set(keyOf(x), x));
    } else {
      (examsCache[uidKey] || []).forEach((x) => mergedMap.set(keyOf(x), x));
      incoming.exams.forEach((x) => mergedMap.set(keyOf(x), x));
    }

    const mergedExamsRaw = Array.from(mergedMap.values());
    const datedCodeGrade = new Set(
      mergedExamsRaw
        .filter((x) => String(x.date || '').trim() !== '')
        .map((x) => `${normCode(x.code)}|${String(x.grade || '').trim()}`)
    );
    const mergedExams = mergedExamsRaw.filter((x) => {
      if (String(x.date || '').trim() !== '') return true;
      return !datedCodeGrade.has(`${normCode(x.code)}|${String(x.grade || '').trim()}`);
    });
    if (isFullSync || mergedExams.length) {
      examsCache[uidKey] = mergedExams;
      saveJson(K_EXAMS, examsCache);
    }

    let mergedCodes = incoming.codes.slice();
    let user = incoming.user;
    let en = incoming.en;
    if (realUid) {
      const profCache = loadJson(K_PROFILES, {});
      const prev = profCache[incoming.uid] || { codes: [] };
      const set = isFullSync && incoming.codes.length > 0
        ? new Set(incoming.codes.map(normCode).filter(Boolean))
        : new Set([...(prev.codes || []), ...incoming.codes].map(normCode).filter(Boolean));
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

    return {
      ...incoming,
      user, en,
      codes: mergedCodes,
      exams: mergedExams,
      titles, urls,
      isFullSync,
      freshResync: Boolean(incoming.resync || (pendingResync && hasMoodleData))
    };
  }

  const DEFAULT_BLOCKS = [
    { id: 'cert_YEAR', label: 'YEAR', kind: 'certify', certifyCode: 'YEAR', hidden: false },
    { id: 'cert_AUTO', label: 'AUTO', kind: 'certify', certifyCode: 'AUTO', hidden: false },
    { id: 'required', label: 'วิชาสอบประจำรอบ', kind: 'builtin_cat', certifyCode: '', hidden: true },
    { id: 'general', label: 'วิชาทั่วไป', kind: 'builtin_cat', certifyCode: '', hidden: true },
    { id: '6m', label: 'สอบรอบ 6 เดือน', kind: 'cycle', certifyCode: '', hidden: true },
    { id: '1y', label: 'สอบครบปี', kind: 'cycle', certifyCode: '', hidden: true }
  ];
  const emptyPlan = () => ({ en: '', uid: '', user: '', active: { 'cert_YEAR': [], 'cert_AUTO': [], '6m': [], '1y': [] }, history: [], updatedBy: '', updatedAt: 0 });
  let apiMode = location.port === '3000' ? 'node' : 'php';

  function loadCachedBlocks() {
    const raw = loadJson(K_BLOCKS_CACHE, null);
    if (Array.isArray(raw) && raw.length >= 0 && raw !== null) {
      return raw.filter((b) => b && typeof b.id === 'string' && /^[a-zA-Z0-9_-]{1,48}$/.test(b.id));
    }
    return DEFAULT_BLOCKS.map((b) => Object.assign({}, b));
  }

  function getAuthToken() {
    try { return localStorage.getItem(K_AUTH) || sessionStorage.getItem(K_AUTH) || ''; } catch { return ''; }
  }
  function apiUrlFor(name, query) {
    if (apiMode === 'node') {
      const map = {
        me: '/api/auth/me',
        login: '/api/auth/login',
        logout: '/api/auth/logout',
        exam_plans_get: '/api/exam-plans' + (query ? '?' + query : ''),
        exam_blocks_save: '/api/exam-plans/blocks/save',
        exam_plan_save: '/api/exam-plans/save',
        exam_plan_archive_round: '/api/exam-plans/archive',
        exam_plan_history_update: '/api/exam-plans/history/update',
        exam_plan_history_delete: '/api/exam-plans/history/delete',
        exam_submit_completed: '/api/exam-plans/submit-completed',
        company_lookup: '/api/company-employees/lookup' + (query ? '?' + query : '')
      };
      return map[name] || '/api/' + name;
    }
    if (name === 'company_lookup') {
      return 'company_employees_api.php?action=lookup' + (query ? '&' + query : '');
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
    if (apiMode === 'php' && name !== 'company_lookup' && (res.status === 404 || ct.indexOf('application/json') === -1)) {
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
    dark: (() => { try { return localStorage.getItem(K_THEME) !== 'light'; } catch { return true; } })(),
    empView: localStorage.getItem(K_EMP_VIEW) === 'full' ? 'full' : 'compact',
    cats: loadJson(K_CAT, {}),
    catFilter: 'all',
    statusFilter: 'all',
    search: '',
    bannerOpen: true,
    rows: [],
    currentUser: null,
    canEdit: false,
    companyEmp: null,
    companyEmpStatus: 'idle', // idle | loading | found | not_found | auth_required | unavailable
    companyEmpEnLoaded: '',
    plan: emptyPlan(),
    planKeyLoaded: '',
    blocks: loadCachedBlocks(),
    recertifyTypes: ['YEAR', 'AUTO', 'SECURE'],
    pickerCycle: 'cert_YEAR',
    pickerSelected: new Set(),
    pickerSearch: '',
    archiveCycle: 'cert_YEAR',
    histFilter: 'all',
    expandedHist: new Set(),
    confirmDeleteId: '',
    confirmBlockDeleteId: '',
    confirmBarDelete: false,
    lastRingPct: null,
    autoSaveBusy: false,
    autoSavedSigs: {},
    histEditId: '',
    histEditCourses: [],
    examCertRecords: [],
    showAllCertBlocks: false,
    cs2SubmitBusy: false,
    cs2SubmittedSigs: {},
    cs2SyncBusy: false,
    cs2SyncedSigs: {}
  };

  const CERTIFY_EXPIRING_DAYS = 40;

  function blockById(id) {
    return (state.blocks || []).find((b) => b.id === id) || null;
  }
  function visibleBlocks() {
    return (state.blocks || []).filter((b) => !b.hidden);
  }
  function assignableBlocks() {
    return (state.blocks || []).filter((b) => b.kind !== 'builtin_cat');
  }
  function visibleAssignableBlocks() {
    return (state.blocks || []).filter((b) => !b.hidden && b.kind !== 'builtin_cat');
  }
  function certRecordDaysLeft(rec) {
    if (!rec) return null;
    const expStr = String(rec.expireDate || '').trim();
    if (!expStr) return null;
    if (typeof rec.daysLeft === 'number' && !isNaN(rec.daysLeft)) return rec.daysLeft;
    const now = new Date();
    const todayStart = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const m = /^(\d{4})-(\d{2})-(\d{2})/.exec(expStr);
    let expStart;
    if (m) {
      expStart = new Date(parseInt(m[1], 10), parseInt(m[2], 10) - 1, parseInt(m[3], 10));
    } else {
      const parsed = new Date(expStr);
      if (isNaN(parsed.getTime())) return null;
      expStart = new Date(parsed.getFullYear(), parsed.getMonth(), parsed.getDate());
    }
    return Math.round((expStart.getTime() - todayStart.getTime()) / 86400000);
  }
  function isCertBlockExpiringWithin40Days(block) {
    if (!block || block.kind !== 'certify' || !block.certifyCode) return false;
    const rec = employeeCertRecordFor(block.certifyCode);
    const d = certRecordDaysLeft(rec);
    return d !== null && d <= CERTIFY_EXPIRING_DAYS;
  }
  function employeeMatchedBlocks(baseBlocks, _setsByBlockId) {
    if (state.canEdit && state.showAllCertBlocks) {
      return baseBlocks;
    }
    return baseBlocks.filter((b) => {
      if (b.kind === 'certify') {
        return isCertBlockExpiringWithin40Days(b);
      }
      return true;
    });
  }
  function blockCourseList(blockId) {
    return (state.plan && state.plan.active && Array.isArray(state.plan.active[blockId])) ? state.plan.active[blockId] : [];
  }
  function blockCourseSet(blockId) {
    return new Set(blockCourseList(blockId).map((x) => normCode(x && x.code)).filter(Boolean));
  }
  function blockLabel(blockId, fallback) {
    const b = blockById(blockId);
    if (b && b.label) return b.label;
    if (fallback) return fallback;
    if (blockId === '6m') return 'สอบรอบ 6 เดือน';
    if (blockId === '1y') return 'สอบครบปี';
    if (String(blockId || '').indexOf('cert_') === 0) return String(blockId).slice(5);
    return String(blockId || '');
  }
  function blockTone(block) {
    if (!block) return 'other';
    if (typeof block === 'string') {
      const found = blockById(block);
      if (found) block = found;
      else {
        const up = block.toUpperCase();
        if (up === 'CERT_YEAR' || up === 'YEAR') return 'year';
        if (up === 'CERT_AUTO' || up === 'AUTO') return 'auto';
        if (up === 'CERT_SECURE' || up === 'SECURE') return 'secure';
        if (up === 'CERT_OJT' || up === 'OJT') return 'ojt';
        if (up === '6M') return '6m';
        if (up === '1Y') return '1y';
        return 'other';
      }
    }
    if (block.kind === 'builtin_cat') return 'cat';
    const cc = String(block.certifyCode || block.label || '').trim().toUpperCase();
    if (cc === 'YEAR' || block.id === 'cert_YEAR') return 'year';
    if (cc === 'AUTO' || block.id === 'cert_AUTO') return 'auto';
    if (cc === 'SECURE' || block.id === 'cert_SECURE') return 'secure';
    if (cc === 'OJT' || block.id === 'cert_OJT') return 'ojt';
    if (block.id === '6m') return '6m';
    if (block.id === '1y') return '1y';
    return 'other';
  }
  function makeCertBlockId(code) {
    const clean = String(code || '').trim().toUpperCase().replace(/[^A-Z0-9_-]+/g, '_').replace(/^_+|_+$/g, '');
    return 'cert_' + (clean ? clean.slice(0, 40) : 'CUSTOM');
  }
  function makeCustomBlockId(label) {
    const clean = String(label || '').trim().toUpperCase().replace(/[^A-Z0-9_-]+/g, '_').replace(/^_+|_+$/g, '');
    const base = clean ? ('custom_' + clean.slice(0, 28)) : ('custom_' + Date.now().toString(36));
    let id = base;
    let i = 2;
    while (blockById(id)) {
      id = base.slice(0, 38) + '_' + i;
      i++;
    }
    return id;
  }
  function allSystemCertifyTypes() {
    const seen = {};
    const out = [];
    const push = (raw) => {
      const v = String(raw || '').trim();
      if (!v) return;
      const k = v.toUpperCase();
      if (seen[k]) return;
      seen[k] = true;
      out.push(v);
    };
    (state.recertifyTypes || []).forEach(push);
    const ce = state.companyEmp;
    if (ce && Array.isArray(ce.certRecords)) {
      ce.certRecords.forEach((rec) => push(rec && rec.certify));
    } else if (ce && ce.certify) {
      push(ce.certify);
    }
    return out;
  }
  function employeeCertRecordFor(certCode) {
    const target = String(certCode || '').trim().toUpperCase();
    if (!target) return null;
    if (Array.isArray(state.examCertRecords) && state.examCertRecords.length) {
      const hits = state.examCertRecords.filter((rec) => String((rec && rec.certify) || '').trim().toUpperCase() === target);
      if (hits.length) {
        hits.sort((a, b) => {
          const da = certRecordDaysLeft(a);
          const db = certRecordDaysLeft(b);
          return (da == null ? 999999 : da) - (db == null ? 999999 : db);
        });
        return hits[0];
      }
    }
    const ce = state.companyEmp;
    if (!ce) return null;
    if (Array.isArray(ce.certRecords) && ce.certRecords.length) {
      const hits = ce.certRecords.filter((rec) => String((rec && rec.certify) || '').trim().toUpperCase() === target);
      if (hits.length) {
        hits.sort((a, b) => {
          const da = certRecordDaysLeft(a);
          const db = certRecordDaysLeft(b);
          return (da == null ? 999999 : da) - (db == null ? 999999 : db);
        });
        return hits[0];
      }
    }
    if (ce.certify && String(ce.certify).trim().toUpperCase() === target) {
      return { certify: ce.certify, expireDate: ce.expireDate || '', daysLeft: ce.daysLeft, status: ce.certStatus || 'Active', site: '', line: '' };
    }
    return null;
  }

  function defaultCat(code) {
    if (CATALOG[code]) return CATALOG[code].c;
    if (/^(SEC|PDPA|NET|OPS|SAFE|BCP|COMP|ISO|CLOUD|AZ[A-Z0-9]{2}|HB|LA|LZ)/i.test(code)) return 'required';
    return 'general';
  }

  const EXAM_LOOKBACK_MONTHS = 5;
  const RECENT_HISTORY_WINDOW_MS = 30 * 24 * 60 * 60 * 1000;

  function getExamLookbackCutoffTs() {
    const now = new Date();
    const d = new Date(now.getFullYear(), now.getMonth() - EXAM_LOOKBACK_MONTHS, 1, now.getHours(), now.getMinutes(), now.getSeconds(), now.getMilliseconds());
    const maxDay = new Date(d.getFullYear(), d.getMonth() + 1, 0).getDate();
    d.setDate(Math.min(now.getDate(), maxDay));
    return d.getTime();
  }

  function buildRecentHistoryMap() {
    const out = {};
    const histList = (state.plan && Array.isArray(state.plan.history)) ? state.plan.history : [];
    if (!histList.length) return out;
    const now = Date.now();
    const lookbackCutoff = getExamLookbackCutoffTs();
    histList.forEach((h) => {
      if (!h || !Array.isArray(h.courses)) return;
      const savedAt = Number(h.savedAt || 0) || 0;
      const roundLabel = String(h.roundLabel || h.cycleLabel || '').trim();
      h.courses.forEach((c) => {
        if (!c) return;
        const code = normCode(c.code);
        if (!code) return;
        const st = String(c.status || 'not_taken');
        if (st !== 'passed' && st !== 'failed') return;
        const dateStr = String(c.displayDate || '').trim();
        if (!dateStr || dateStr === '-') return;
        const examTs = parseDateTs(dateStr);
        if (!examTs || examTs < lookbackCutoff) return;
        const ageMs = now - examTs;
        if (ageMs > RECENT_HISTORY_WINDOW_MS || ageMs < -86400000) return;
        const prev = out[code];
        if (!prev || examTs > prev.examTs || (examTs === prev.examTs && savedAt > prev.savedAt)) {
          out[code] = {
            status: st,
            scorePercent: (typeof c.scorePercent === 'number' && !isNaN(c.scorePercent)) ? c.scorePercent : null,
            scoreRaw: String(c.scoreRaw || '-'),
            displayDate: dateStr,
            title: String(c.title || ''),
            url: String(c.url || ''),
            examTs,
            savedAt,
            roundLabel
          };
        }
      });
    });
    return out;
  }

  function buildRows() {
    const { payload, cats } = state;
    const lookbackCutoff = getExamLookbackCutoffTs();
    const byCode = {};
    const allExamCodes = [];
    const fallbackQuizTitleByCode = {};
    payload.exams.forEach((ex, idx) => {
      const c = normCode(ex.code);
      if (!c) return;
      allExamCodes.push(c);
      if (!fallbackQuizTitleByCode[c] && ex.quiz) fallbackQuizTitleByCode[c] = stripCodePrefix(ex.quiz, c);
      const ts = parseDateTs(ex.date);
      // นับเฉพาะผลสอบย้อนหลังไม่เกิน 5 เดือน (ถ้าเก่ากว่า 5 เดือนหรือไม่มีวันที่ ให้ถือว่ายังไม่สอบ)
      if (!ts || ts < lookbackCutoff) return;
      if (!byCode[c]) byCode[c] = [];
      byCode[c].push({ ...ex, idx, percent: parseGrade(ex.grade), ts, isLatest: false });
    });

    const recentHistByCode = buildRecentHistoryMap();

    const activeObj = (state.plan && state.plan.active && typeof state.plan.active === 'object') ? state.plan.active : {};
    const planMetaByCode = {};
    Object.keys(activeObj).forEach((blkId) => {
      const list = activeObj[blkId];
      if (!Array.isArray(list)) return;
      list.forEach((it) => {
        const c = normCode(it && it.code);
        if (c && !planMetaByCode[c]) planMetaByCode[c] = it;
      });
    });

    const codes = Array.from(new Set([...payload.codes, ...allExamCodes, ...Object.keys(byCode), ...Object.keys(planMetaByCode)]));
    return codes.map((code) => {
      const meta = CATALOG[code];
      const savedMeta = planMetaByCode[code] || null;
      const attempts = (byCode[code] || []).sort((a, b) => {
        if (a.ts && !b.ts) return -1;
        if (!a.ts && b.ts) return 1;
        if (a.ts && b.ts && a.ts !== b.ts) return b.ts - a.ts;
        return b.idx - a.idx;
      });
      const histHit = recentHistByCode[code] || null;
      let latest = attempts[0] || null;
      let fromHistory = false;
      let historyRoundLabel = '';

      // After a fresh full resync from Moodle, live Moodle attempts are 100% authoritative (never resurrect deleted attempts from CS2 history).
      // Also on any live Moodle sync, never let an old "failed" snapshot in history overwrite live Moodle results.
      const allowHistOverlay = Boolean(
        histHit &&
        !payload.freshResync &&
        !(payload.source === 'moodle_url' && histHit.status === 'failed')
      );

      if (allowHistOverlay && (!latest || (histHit.examTs > (latest.ts || 0)))) {
        const histAttempt = {
          quiz: histHit.title || code,
          grade: histHit.scoreRaw || '-',
          percent: histHit.scorePercent,
          date: histHit.displayDate,
          ts: histHit.examTs,
          idx: -1,
          isLatest: true,
          fromHistory: true,
          roundLabel: histHit.roundLabel
        };
        attempts.unshift(histAttempt);
        latest = histAttempt;
        fromHistory = true;
        historyRoundLabel = histHit.roundLabel;
      } else if (latest) {
        latest.isLatest = true;
      }

      const scorePercent = latest ? latest.percent : null;
      const status = attempts.length === 0
        ? 'not_taken'
        : (fromHistory && (histHit.status === 'passed' || histHit.status === 'failed')
          ? histHit.status
          : (scorePercent != null && scorePercent >= PASSING_SCORE ? 'passed' : 'failed'));

      const category = (cats[code] === 'required' || cats[code] === 'general') ? cats[code] : defaultCat(code);
      const title = payload.titles[code] || (meta && meta.t) || (savedMeta && savedMeta.title) || (histHit && histHit.title) || (latest && latest.quiz ? stripCodePrefix(latest.quiz, code) : '') || fallbackQuizTitleByCode[code] || ('รายวิชา ' + code);
      const courseUrl = payload.urls[code] || (savedMeta && savedMeta.url) || (histHit && histHit.url) || (meta && meta.id ? MOODLE_BASE + '/course/view.php?id=' + meta.id : '') || (MOODLE_BASE + '/course/search.php?search=' + encodeURIComponent(code));
      return {
        code, title, category, status,
        scorePercent,
        scoreRaw: latest ? latest.grade : '-',
        displayDate: latest && String(latest.date || '').trim() ? latest.date : '-',
        attempts, courseUrl, fromHistory, historyRoundLabel
      };
    }).sort((a, b) => (a.category === b.category ? a.code.localeCompare(b.code) : (a.category === 'required' ? -1 : 1)));
  }

  let toastTimer = null;
  function showToast(msg) {
    const el = document.getElementById('toast');
    el.textContent = msg;
    el.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.classList.remove('show'), 2500);
  }

  function animateRingPct(targetPct) {
    const el = document.getElementById('donutPct');
    const prev = state.lastRingPct;
    if (prev === targetPct) { el.textContent = targetPct + '%'; return; }
    state.lastRingPct = targetPct;
    const startVal = prev == null ? 0 : prev;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      el.textContent = targetPct + '%';
      return;
    }
    const startTs = performance.now();
    const dur = 500;
    const tick = (now) => {
      const t = Math.min(1, (now - startTs) / dur);
      const eased = 1 - Math.pow(1 - t, 3);
      el.textContent = Math.round(startVal + (targetPct - startVal) * eased) + '%';
      if (t < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  }

  function renderCompanyEmployeeSection(total, reqLen, genLen) {
    const p = state.payload;
    const ce = state.companyEmp;
    const displayName = (ce && ce.name) ? ce.name : p.user;
    const thaiName = (ce && ce.thaiName) ? ce.thaiName : '';
    const displayEn = (ce && ce.en) ? ce.en : p.en;

    const initials = (displayName || 'U').replace(/[^\p{L}\p{N}\s]/gu, '').trim().split(/\s+/).map((w) => w[0]).join('').slice(0, 2).toUpperCase() || 'U';
    document.getElementById('avatar').textContent = initials;

    const imgEl = document.getElementById('empPhotoImg');
    const avatarEl = document.getElementById('avatar');
    const picUrl = ce ? safeImgUrl(ce.picture) : (displayEn && displayEn !== 'ไม่ระบุ' && displayEn !== '-' ? 'https://th1srhrweb01.th.utacgroup.com/hrci/personpicture/' + encodeURIComponent(displayEn) + '.jpg' : '');
    if (picUrl) {
      if (imgEl.dataset.src !== picUrl) {
        imgEl.dataset.src = picUrl;
        imgEl.style.display = 'none';
        avatarEl.style.display = '';
        imgEl.onload = () => { imgEl.style.display = 'block'; avatarEl.style.display = 'none'; };
        imgEl.onerror = () => { imgEl.style.display = 'none'; avatarEl.style.display = ''; };
        imgEl.src = picUrl;
      } else if (imgEl.complete && imgEl.naturalWidth > 0) {
        imgEl.style.display = 'block';
        avatarEl.style.display = 'none';
      }
    } else {
      imgEl.style.display = 'none';
      avatarEl.style.display = '';
      imgEl.dataset.src = '';
    }

    document.getElementById('empName').textContent = displayName || '-';
    const thEl = document.getElementById('empThaiName');
    if (thaiName) {
      thEl.style.display = '';
      thEl.textContent = thaiName;
    } else {
      thEl.style.display = 'none';
    }
    document.getElementById('empEn').textContent = displayEn || 'ไม่ระบุ';
    document.getElementById('empUid').textContent = p.uid || '-';
    document.getElementById('empCount').textContent = 'รวม ' + total + ' วิชา (ประจำรอบ ' + reqLen + ' · ทั่วไป ' + genLen + ')';
    document.getElementById('syncTime').textContent = fmtTime(p.syncedAt);

    const isCompact = state.empView === 'compact';
    const heroWrapEl = document.getElementById('heroWrap');
    if (heroWrapEl) heroWrapEl.classList.toggle('is-compact', isCompact);
    const empPanelEl = document.getElementById('empPanel');
    if (empPanelEl) empPanelEl.classList.toggle('is-compact', isCompact);
    const heroBtnEl = document.getElementById('heroCompactBtn');
    const heroBtnLblEl = document.getElementById('heroCompactBtnLabel');
    if (heroBtnEl) {
      heroBtnEl.setAttribute('aria-expanded', isCompact ? 'false' : 'true');
      heroBtnEl.title = isCompact ? 'ขยายดูข้อมูลพนักงานและสรุปผลแบบเต็ม' : 'ย่อข้อมูลพนักงานและสรุปผลให้กระชับ';
    }
    if (heroBtnLblEl) {
      heroBtnLblEl.textContent = isCompact ? 'ขยาย' : 'ย่อ';
    }
    const compactMetaEl = document.getElementById('empCompactMeta');
    if (compactMetaEl) {
      if (ce) {
        const cParts = [];
        if (ce.dept) cParts.push(esc(ce.dept));
        if (ce.position) cParts.push(esc(ce.position));
        if (ce.inRecertify) {
          const stCls = ce.certStatus === 'Expired' ? 'st-bad' : (ce.certStatus === 'Expiring Soon' ? 'st-warn' : 'st-ok');
          const certTxt = (ce.certify ? ce.certify + ' · ' : '') + (ce.certStatus || 'Active') + (ce.expireDate ? ' (' + ce.expireDate + ')' : '');
          cParts.push('<span class="' + stCls + '">' + esc(certTxt) + '</span>');
        }
        compactMetaEl.innerHTML = cParts.join('<span class="c-sep">·</span>');
      } else {
        compactMetaEl.innerHTML = '';
      }
    }

    const grid = document.getElementById('empDetailsGrid');
    const noteEl = document.getElementById('empNoteLine');

    if (state.companyEmpStatus === 'loading' && !ce) {
      grid.innerHTML = Array(4).fill(
        '<div class="emp-field"><div class="emp-field-label"><span class="skel" style="width:45%;height:9px;"></span></div><div class="emp-field-val"><span class="skel"></span></div></div>'
      ).join('');
      grid.style.display = '';
      noteEl.style.display = 'none';
      return;
    }

    if (ce) {
      const fields = [];
      if (ce.dept) fields.push({ label: 'Dept (แผนก)', val: ce.dept });
      if (ce.group) fields.push({ label: 'Group (กลุ่ม)', val: ce.group });
      if (ce.position) fields.push({ label: 'Position (ตำแหน่ง)', val: ce.position });
      if (ce.supervisor) fields.push({ label: 'Supervisor (หัวหน้างาน)', val: ce.supervisor });
      if (ce.doh || ce.workingText) {
        fields.push({
          label: 'DOH / อายุงาน',
          val: ce.doh || ce.workingText || '-',
          sub: ce.workingDetail || (ce.doh && ce.workingText ? ce.workingText : '')
        });
      }
      if (ce.ageDetail || ce.ageText) {
        fields.push({ label: 'อายุ', val: ce.ageDetail || ce.ageText });
      }
      if (ce.inRecertify) {
        const stCls = ce.certStatus === 'Expired' ? 'st-bad' : (ce.certStatus === 'Expiring Soon' ? 'st-warn' : 'st-ok');
        const subParts = [];
        if (ce.certify) subParts.push(ce.certify);
        if (ce.expireDate) subParts.push('หมดอายุ ' + ce.expireDate);
        if (ce.daysLeft != null) subParts.push(ce.daysLeft < 0 ? ('เกิน ' + Math.abs(ce.daysLeft) + ' วัน') : ('เหลือ ' + ce.daysLeft + ' วัน'));
        fields.push({ label: 'Recertify Status', val: ce.certStatus || 'Active', sub: subParts.join(' · '), cls: stCls });
      }
      if (ce.subordinateCount > 0) {
        fields.push({ label: 'ผู้ใต้บังคับบัญชา', val: ce.subordinateCount + ' คน', sub: ce.subordinateCertCount > 0 ? ('ในระบบ Cert ' + ce.subordinateCertCount + ' คน') : '' });
      }

      if (fields.length > 0) {
        grid.style.display = '';
        grid.innerHTML = fields.map((f) =>
          '<div class="emp-field" title="' + esc(f.val + (f.sub ? ' — ' + f.sub : '')) + '">' +
            '<div class="emp-field-label">' + esc(f.label) + '</div>' +
            '<div class="emp-field-val ' + (f.cls || '') + '">' + esc(f.val) + '</div>' +
            (f.sub ? '<div class="emp-field-sub">' + esc(f.sub) + '</div>' : '') +
          '</div>'
        ).join('');
      } else {
        grid.style.display = 'none';
      }
      noteEl.style.display = 'none';
      return;
    }

    grid.style.display = 'none';
    if (state.companyEmpStatus === 'auth_required') {
      noteEl.style.display = '';
      noteEl.textContent = 'เข้าสู่ระบบในหน้าหลัก (' + MAIN_SITE_TITLE + ') เพื่อแสดงรายละเอียดจาก Current Employee';
    } else if (state.companyEmpStatus === 'not_found') {
      noteEl.style.display = '';
      noteEl.textContent = 'ไม่พบข้อมูลรหัสพนักงาน EN นี้ในฐานข้อมูล Current Employee';
    } else if (state.companyEmpStatus === 'unavailable') {
      noteEl.style.display = '';
      noteEl.textContent = 'ข้อมูล Current Employee (แผนก, กลุ่ม, ตำแหน่ง, หัวหน้างาน, อายุงาน) จะแสดงอัตโนมัติเมื่อเชื่อมต่อฐานข้อมูลบน utlnet';
    } else {
      noteEl.style.display = 'none';
    }
  }

  function render() {
    document.body.classList.toggle('is-viewer', !state.canEdit);
    const themeMode = state.dark ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', themeMode);
    document.documentElement.classList.toggle('dark', state.dark);
    const themeBtnEl = document.getElementById('themeBtn');
    if (themeBtnEl) {
      themeBtnEl.setAttribute('aria-checked', state.dark ? 'true' : 'false');
      themeBtnEl.title = state.dark ? 'สลับเป็นโหมดสว่าง (Light)' : 'สลับเป็นโหมดมืด (Dark)';
    }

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
    const connEl = document.getElementById('connLabel');
    if (p.source === 'moodle_url') {
      connEl.textContent = 'เชื่อมต่อ Moodle แล้ว';
      connEl.classList.add('live');
    } else {
      connEl.textContent = 'รอข้อมูลจาก Moodle';
      connEl.classList.remove('live');
    }

    renderCompanyEmployeeSection(total, reqRows.length, genRows.length);

    const banner = document.getElementById('banner');
    if (state.bannerOpen && p.source === 'moodle_url') {
      banner.style.display = 'flex';
      const hint = p.exams.length === 0 ? ' · ยังไม่พบผลสอบ' : '';
      document.getElementById('bannerText').innerHTML =
        '<strong>เชื่อมต่อข้อมูลจาก Moodle สำเร็จ</strong> · UID <span class="mono">' + esc(p.uid) +
        '</span> · EN <span class="mono">' + esc((state.companyEmp && state.companyEmp.en) || p.en) + '</span> · พบ <b>' + total +
        '</b> วิชา · ผ่าน ' + passCnt + ' · ไม่ผ่าน ' + failCnt + ' · ยังไม่สอบ ' + waitCnt + esc(hint);
    } else if (!state.bannerOpen) {
      banner.style.display = 'none';
      banner.classList.remove('hiding');
    }

    const assignAll = assignableBlocks();
    const setsByBlockId = {};
    assignAll.forEach((b) => { setsByBlockId[b.id] = blockCourseSet(b.id); });
    const visBlocksAll = visibleBlocks();
    const hiddenCount = (state.blocks || []).filter((b) => b.hidden).length;
    const visBlocks = employeeMatchedBlocks(visBlocksAll, setsByBlockId);
    const assignVis = visBlocks.filter((b) => b.kind !== 'builtin_cat');

    // Default directly to the first matching visible Certify/block (no "ทั้งหมด" tab unless all blocks are hidden)
    const preferredBlk = assignVis[0] || visBlocks[0] || null;
    if (visBlocks.length > 0) {
      const activeBlk = visBlocks.find((b) => b.id === state.catFilter);
      if (!activeBlk) {
        state.catFilter = preferredBlk ? preferredBlk.id : 'all';
        state.confirmBarDelete = false;
      }
    } else {
      state.catFilter = 'all';
      state.confirmBarDelete = false;
    }
    const activeBlock = state.catFilter === 'all' ? null : blockById(state.catFilter);
    const histList = (state.plan && Array.isArray(state.plan.history)) ? state.plan.history : [];

    const isCycleTab = !!(activeBlock && activeBlock.kind !== 'builtin_cat');
    const isCatTab = !!(activeBlock && activeBlock.kind === 'builtin_cat');
    const byCat = !activeBlock
      ? rows
      : (isCatTab
        ? rows.filter((r) => r.category === activeBlock.id)
        : rows.filter((r) => setsByBlockId[activeBlock.id] && setsByBlockId[activeBlock.id].has(r.code)));

    // Summary ring, progress bars, and KPI counts follow the active Certify/filter tab
    const sTotal = byCat.length;
    const sPass = byCat.filter((r) => r.status === 'passed').length;
    const sFail = byCat.filter((r) => r.status === 'failed').length;
    const sWait = byCat.filter((r) => r.status === 'not_taken').length;
    const sPct = sTotal ? Math.round((sPass / sTotal) * 100) : 0;

    const circ = 2 * Math.PI * 35;
    const arc = document.getElementById('donutArc');
    arc.style.strokeDasharray = String(circ);
    arc.style.strokeDashoffset = String(circ - (sPct / 100) * circ);
    arc.setAttribute('stroke', sFail > 0 && sPass === 0 ? 'url(#ringGradFail)' : 'url(#ringGradOk)');
    animateRingPct(sPct);
    document.getElementById('donutSub').textContent = sPass + '/' + sTotal;
    document.getElementById('sumRule').textContent = activeBlock
      ? ('สรุปผลเฉพาะ ' + activeBlock.label + ' · ตัดสินจากผลสอบครั้งล่าสุด (ย้อนหลัง 5 เดือน) · เกณฑ์ผ่าน 100%')
      : 'ตัดสินจากผลสอบครั้งล่าสุด (ย้อนหลัง 5 เดือน) · เกณฑ์ผ่าน 100%';

    // Progress bars strictly follow visible Certify/Cycle blocks (fallback to built-in categories if all hidden)
    const barsListEl = document.getElementById('sumBarsList');
    let barsHtml = '';
    if (assignVis.length > 0) {
      let barBlocks = assignVis.slice(0, 3);
      if (isCycleTab && activeBlock) {
        barBlocks = [activeBlock].concat(barBlocks.filter((b) => b.id !== activeBlock.id)).slice(0, 3);
      }
      barBlocks.forEach((b) => {
        const bSet = setsByBlockId[b.id] || new Set();
        const bRows = rows.filter((r) => bSet.has(r.code));
        const bPass = bRows.filter((r) => r.status === 'passed').length;
        const bPct = bRows.length ? Math.round((bPass / bRows.length) * 100) : 0;
        const tone = blockTone(b);
        barsHtml += '<div>' +
          '<div class="bar-head"><span class="bar-lbl-dot d-' + tone + '">' + esc(b.label) + '</span>' +
          '<span class="mono">' + bPass + '/' + bRows.length + ' (' + bPct + '%)</span></div>' +
          '<div class="bar-track"><div class="bar-fill b-' + tone + '" style="width:' + bPct + '%;"></div></div>' +
          '</div>';
      });
    } else {
      barsHtml = '<div>' +
        '<div class="bar-head"><span>วิชาสอบประจำรอบ</span><span class="mono">' + reqPass + '/' + reqRows.length + ' (' + reqPct + '%)</span></div>' +
        '<div class="bar-track"><div class="bar-fill req" style="width:' + reqPct + '%;"></div></div>' +
        '</div><div>' +
        '<div class="bar-head"><span>วิชาทั่วไป / เสริมความรู้</span><span class="mono">' + genPass + '/' + genRows.length + ' (' + genPct + '%)</span></div>' +
        '<div class="bar-track"><div class="bar-fill gen" style="width:' + genPct + '%;"></div></div>' +
        '</div>';
    }
    barsListEl.innerHTML = barsHtml;

    // Dynamic KPI strip: 3 scoped status tiles + visible Certify/Cycle blocks only (no hidden fallbacks)
    const scopeHint = activeBlock ? (' ใน ' + activeBlock.label) : '';
    let kpiHtml =
      '<button class="kpi-tile k-pass' + (state.statusFilter === 'passed' ? ' is-active' : '') + '" data-kpi="passed" type="button" title="กรองเฉพาะวิชาที่สอบผ่านแล้ว' + esc(scopeHint) + '">' +
        '<div class="kpi-num mono">' + sPass + '</div>' +
        '<div class="kpi-lbl">สอบผ่านแล้ว</div>' +
      '</button>' +
      '<button class="kpi-tile k-fail' + (state.statusFilter === 'failed' ? ' is-active' : '') + '" data-kpi="failed" type="button" title="กรองเฉพาะวิชาที่ไม่ผ่าน' + esc(scopeHint) + '">' +
        '<div class="kpi-num mono">' + sFail + '</div>' +
        '<div class="kpi-lbl">ไม่ผ่าน</div>' +
      '</button>' +
      '<button class="kpi-tile k-wait' + (state.statusFilter === 'not_taken' ? ' is-active' : '') + '" data-kpi="not_taken" type="button" title="กรองเฉพาะวิชาที่ยังไม่สอบ' + esc(scopeHint) + '">' +
        '<div class="kpi-num mono">' + sWait + '</div>' +
        '<div class="kpi-lbl">ยังไม่สอบ</div>' +
      '</button>';
    assignVis.forEach((b) => {
      const tone = blockTone(b);
      const cnt = (setsByBlockId[b.id] || new Set()).size;
      const actCls = state.catFilter === b.id ? ' is-active' : '';
      kpiHtml += '<button class="kpi-tile k-cert-' + tone + actCls + '" data-kpi="blk:' + esc(b.id) + '" type="button" title="เปิดบล็อค ' + esc(b.label) + '">' +
        '<div class="kpi-num mono">' + cnt + '</div>' +
        '<div class="kpi-lbl">' + esc(b.label) + '</div>' +
      '</button>';
    });
    document.getElementById('kpiStrip').innerHTML = kpiHtml;

    // Render dynamic tabs strictly by visible Certify/blocks expiring within 40 days
    const tabsEl = document.getElementById('tabsList');
    let tabsHtml = '';
    const filteredOutCertCount = visBlocksAll.filter((b) => b.kind === 'certify' && !isCertBlockExpiringWithin40Days(b)).length;
    if (visBlocks.length === 0) {
      tabsHtml = '<span class="tab-empty-note">ไม่มี Certify ที่ใกล้หมดอายุภายใน 40 วัน</span>';
    } else {
      let sawBuiltin = false;
      let addedSep = false;
      visBlocks.forEach((b) => {
        if (b.kind === 'builtin_cat') {
          sawBuiltin = true;
        } else if (sawBuiltin && !addedSep) {
          tabsHtml += '<span class="tab-sep" aria-hidden="true"></span>';
          addedSep = true;
        }
        const cnt = b.kind === 'builtin_cat'
          ? (b.id === 'required' ? reqRows.length : genRows.length)
          : (setsByBlockId[b.id] ? setsByBlockId[b.id].size : 0);
        const tone = blockTone(b);
        const cls = b.kind === 'builtin_cat' ? '' : (tone === '6m' ? ' cycle-6m' : (tone === '1y' ? ' cycle-1y' : (' cert-' + tone)));
        let titleAttr = '';
        if (b.kind === 'certify' && b.certifyCode) {
          const rec = employeeCertRecordFor(b.certifyCode);
          const dLeft = certRecordDaysLeft(rec);
          if (rec && rec.expireDate) {
            const dTxt = dLeft == null ? '' : (dLeft < 0 ? (' · เกินกำหนด ' + Math.abs(dLeft) + ' วัน') : (' · เหลือ ' + dLeft + ' วัน'));
            titleAttr = ' title="หมดอายุ ' + esc(rec.expireDate) + esc(dTxt) + '"';
          }
        }
        tabsHtml += '<button class="tab' + cls + (state.catFilter === b.id ? ' active' : '') + '" data-cat="' + esc(b.id) + '" type="button"' + titleAttr + '>' +
          esc(b.label) + ' <span class="tab-cnt mono">' + cnt + '</span></button>';
      });
    }
    tabsEl.innerHTML = tabsHtml;

    const toggleAllBtn = document.getElementById('toggleAllCertBtn');
    if (toggleAllBtn) {
      if (state.canEdit && (filteredOutCertCount > 0 || state.showAllCertBlocks)) {
        toggleAllBtn.style.display = '';
        toggleAllBtn.className = state.showAllCertBlocks ? 'btn active' : 'btn';
        toggleAllBtn.textContent = state.showAllCertBlocks ? 'เฉพาะใกล้หมดอายุ ≤40 วัน' : ('แสดง Certify ทั้งหมด (+' + filteredOutCertCount + ')');
      } else {
        toggleAllBtn.style.display = 'none';
      }
    }

    document.getElementById('histCount').textContent = histList.length;
    document.getElementById('resetCatBtn').style.display = Object.keys(state.cats).length ? '' : 'none';

    const roleChip = document.getElementById('roleChip');
    if (state.canEdit && state.currentUser) {
      const r = state.currentUser.role;
      roleChip.className = 'role-label ' + (r === 'admin' ? 'is-admin' : 'can-edit');
      const roleLbl = r === 'admin' ? 'Admin' : (r === 'editor' ? 'Editor' : 'User');
      roleChip.textContent = roleLbl + ': ' + (state.currentUser.username || '') + ' · แก้ไขได้';
    } else if (state.currentUser) {
      roleChip.className = 'role-label';
      roleChip.textContent = (state.currentUser.role || 'viewer') + ': ดูอย่างเดียว';
    } else {
      roleChip.className = 'role-label';
      roleChip.textContent = 'ดูอย่างเดียว (เฉพาะ Admin/Editor/User)';
    }
    const authBtn = document.getElementById('authBtn');
    if (authBtn) {
      if (state.currentUser) {
        authBtn.className = 'hdr-btn auth-out';
        authBtn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>ออกจากระบบ';
        authBtn.title = 'ออกจากระบบการแก้ไข (' + (state.currentUser.username || '') + ')';
      } else {
        authBtn.className = 'hdr-btn auth-in';
        authBtn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>เข้าสู่ระบบ';
        authBtn.title = 'เข้าสู่ระบบเพื่อแก้ไขข้อมูล (Admin / Editor / User)';
      }
    }
    const manageBtn = document.getElementById('manageBlocksBtn');
    manageBtn.style.display = state.canEdit ? '' : 'none';
    manageBtn.textContent = hiddenCount > 0 ? ('จัดการบล็อค (ซ่อน ' + hiddenCount + ')') : 'จัดการบล็อค';
    document.getElementById('openPickerBtn').style.display = (state.canEdit && assignAll.length > 0) ? '' : 'none';

    const cycleBar = document.getElementById('cycleBar');
    const certLinkEl = document.getElementById('cycleCertLink');
    if (activeBlock) {
      const tone = blockTone(activeBlock);
      const cPass = byCat.filter((r) => r.status === 'passed').length;
      const cFail = byCat.filter((r) => r.status === 'failed').length;
      const cWait = byCat.filter((r) => r.status === 'not_taken').length;
      const upd = (isCycleTab && state.plan && state.plan.updatedAt) ? (' · อัปเดตล่าสุด ' + fmtTime(state.plan.updatedAt) + (state.plan.updatedBy ? ' โดย ' + state.plan.updatedBy : '')) : '';
      const barCls = isCatTab ? 'c-cat' : ('c-' + tone);
      cycleBar.className = 'cycle-bar open ' + barCls;
      const kindSub = activeBlock.kind === 'certify' ? 'Certify' : (activeBlock.kind === 'cycle' ? 'รอบสอบ' : 'หมวดหมู่');
      document.getElementById('cycleBarTitle').innerHTML = '<span>' + esc(activeBlock.label) + '</span><span style="font-weight:500;font-size:11.5px;color:var(--muted);">· ' + kindSub + ' · ' + byCat.length + ' วิชา</span>';
      const cHist = byCat.filter((r) => r.fromHistory).length;
      const histNote = cHist > 0 ? (' · ดึงผลสอบล่าสุดภายใน 1 เดือนจากประวัติ ' + cHist + ' วิชา') : '';
      const hasAutoSaved = isCycleTab && ((state.plan && Array.isArray(state.plan.history)) ? state.plan.history.some((h) => h && h.cycle === activeBlock.id && h.autoSaved) : false);
      const autoNote = hasAutoSaved ? ' · บันทึกอัตโนมัติแล้ว' : '';
      document.getElementById('cycleBarMeta').textContent = 'ผ่าน ' + cPass + ' · ไม่ผ่าน ' + cFail + ' · ยังไม่สอบ ' + cWait + upd + histNote + autoNote;

      if (activeBlock.kind === 'certify' && activeBlock.certifyCode) {
        const rec = employeeCertRecordFor(activeBlock.certifyCode);
        certLinkEl.style.display = '';
        if (rec) {
          const stCls = rec.status === 'Expired' ? 'st-bad' : (rec.status === 'Expiring Soon' ? 'st-warn' : 'st-ok');
          const parts = [MAIN_SITE_TITLE + ': ' + (rec.status || 'Active')];
          if (rec.expireDate) parts.push('หมดอายุ ' + rec.expireDate);
          if (rec.daysLeft != null) parts.push(rec.daysLeft < 0 ? ('เกินกำหนด ' + Math.abs(rec.daysLeft) + ' วัน') : ('เหลือ ' + rec.daysLeft + ' วัน'));
          if (rec.site || rec.line) parts.push([rec.site, rec.line].filter(Boolean).join(' / '));
          certLinkEl.className = 'cycle-cert-link ' + stCls;
          certLinkEl.textContent = parts.join(' · ');
        } else if (state.companyEmp) {
          certLinkEl.className = 'cycle-cert-link';
          certLinkEl.textContent = MAIN_SITE_TITLE + ': พนักงานคนนี้ยังไม่มีรายการ Certify ' + activeBlock.certifyCode;
        } else {
          certLinkEl.className = 'cycle-cert-link';
          certLinkEl.textContent = 'เชื่อมโยงกับ Certify "' + activeBlock.certifyCode + '" ในระบบ ' + MAIN_SITE_TITLE;
        }
      } else {
        certLinkEl.style.display = 'none';
      }

      const actEl = document.getElementById('cycleBarActions');
      if (state.canEdit) {
        let btns = '';
        if (isCycleTab) {
          const addCls = tone === '6m' || tone === 'auto' ? 'btn-teal' : (tone === '1y' ? 'btn-violet' : 'btn-primary');
          btns += '<button id="cycleAddBtn" class="btn ' + addCls + '" type="button">+ เพิ่ม / จัดรายวิชา</button>';
          btns += '<button id="cycleArchiveBtn" class="btn" type="button" title="ประวัติจะบันทึกให้อัตโนมัติเมื่อซิงก์จาก Moodle กดปุ่มนี้หากต้องการเพิ่มรอบเอง"' + (byCat.length === 0 ? ' disabled' : '') + '>+ บันทึกประวัติเพิ่ม</button>';
        }
        btns += '<button id="cycleHideBtn" class="btn" type="button">ซ่อนบล็อค</button>';
        if (state.confirmBarDelete) {
          btns += '<button id="cycleDelOkBtn" class="btn btn-danger" type="button">ยืนยันลบบล็อค</button>';
          btns += '<button id="cycleDelCancelBtn" class="btn" type="button">ยกเลิก</button>';
        } else {
          btns += '<button id="cycleDelBtn" class="btn btn-ghost-danger" type="button">ลบบล็อค</button>';
        }
        actEl.innerHTML = btns;
        if (isCycleTab) {
          document.getElementById('cycleAddBtn').onclick = () => openPicker(activeBlock.id);
          document.getElementById('cycleArchiveBtn').onclick = () => openArchive(activeBlock.id);
        }
        document.getElementById('cycleHideBtn').onclick = () => toggleBlockHidden(activeBlock.id, true);
        actEl.style.display = '';
        if (state.confirmBarDelete) {
          document.getElementById('cycleDelOkBtn').onclick = () => deleteBlock(activeBlock.id);
          document.getElementById('cycleDelCancelBtn').onclick = () => { state.confirmBarDelete = false; render(); };
        } else {
          document.getElementById('cycleDelBtn').onclick = () => { state.confirmBarDelete = true; render(); };
        }
      } else {
        actEl.innerHTML = '';
        actEl.style.display = 'none';
      }
    } else {
      cycleBar.className = 'cycle-bar';
      certLinkEl.style.display = 'none';
    }

    const mId = empIdentity();
    const goMoodleBtn = document.getElementById('goMoodleBtn');
    if (goMoodleBtn) {
      const mParams = new URLSearchParams();
      mParams.set('utl_exam_flow', '1');
      if (mId.en) mParams.set('en', mId.en);
      if (mId.user && !looksLikeCourse(mId.user)) mParams.set('user', mId.user);
      if (isCycleTab && activeBlock && byCat.length > 0 && byCat.length <= 30) {
        mParams.set('priority', byCat.map((r) => normCode(r.code)).filter(Boolean).join(','));
      }
      if (!state.payload || !Array.isArray(state.payload.exams) || state.payload.exams.length === 0) {
        mParams.set('force', '1');
      }
      goMoodleBtn.setAttribute('href', MOODLE_BASE + '/login/index.php#' + mParams.toString());
    }
    const resyncExamsBtn = document.getElementById('resyncExamsBtn');
    if (resyncExamsBtn) {
      const rParams = new URLSearchParams();
      rParams.set('utl_exam_flow', '1');
      rParams.set('force', '1');
      rParams.set('resync', '1');
      if (mId.en) rParams.set('en', mId.en);
      if (mId.user && !looksLikeCourse(mId.user)) rParams.set('user', mId.user);
      if (isCycleTab && activeBlock && byCat.length > 0 && byCat.length <= 30) {
        rParams.set('priority', byCat.map((r) => normCode(r.code)).filter(Boolean).join(','));
      }
      resyncExamsBtn.setAttribute('href', MOODLE_BASE + '/login/index.php#' + rParams.toString());
    }

    document.getElementById('stAll').textContent = 'ทั้งหมด (' + byCat.length + ')';
    document.getElementById('stPass').textContent = 'สอบผ่านแล้ว (' + sPass + ')';
    document.getElementById('stFail').textContent = 'ไม่ผ่าน (' + sFail + ')';

    const syncCs2Btn = document.getElementById('syncCs2Btn');
    if (syncCs2Btn) {
      if (isCycleTab && activeBlock && state.canEdit) {
        syncCs2Btn.style.display = '';
        const mIdSync = empIdentity();
        const syncSig = sTotal > 0 ? computeAutoHistorySignature(activeBlock.id, byCat) : '';
        const syncKey = (mIdSync.en || '') + '|' + activeBlock.id + '|' + syncSig;
        const alreadySynced = sTotal > 0 && (
          !!state.cs2SyncedSigs[syncKey] ||
          histList.some((h) => h && h.cycle === activeBlock.id && h.syncedToCs2 && h.signature === syncSig)
        );
        if (state.cs2SyncBusy) {
          syncCs2Btn.disabled = true;
          syncCs2Btn.className = 'btn btn-cs2-sync viewer-hidden';
          syncCs2Btn.textContent = 'กำลังอัปเดตไประบบหลัก...';
          syncCs2Btn.title = '';
        } else if (sTotal === 0) {
          syncCs2Btn.disabled = true;
          syncCs2Btn.className = 'btn btn-cs2-pending viewer-hidden';
          syncCs2Btn.textContent = '↻ อัปเดตข้อมูลไประบบหลัก';
          syncCs2Btn.title = 'ยังไม่มีรายวิชาในบล็อคนี้สำหรับอัปเดตไปที่ ' + MAIN_SITE_TITLE;
        } else if (alreadySynced) {
          syncCs2Btn.disabled = false;
          syncCs2Btn.className = 'btn btn-cs2-synced viewer-hidden';
          syncCs2Btn.textContent = '✓ อัปเดตข้อมูลแล้ว (' + sPass + '/' + sTotal + ')';
          syncCs2Btn.title = 'อัปเดตข้อมูลผลการสอบปัจจุบันของพนักงานไปที่ ' + MAIN_SITE_TITLE + ' แล้ว (คลิกเพื่ออัปเดตซ้ำได้)';
        } else {
          syncCs2Btn.disabled = false;
          syncCs2Btn.className = 'btn btn-cs2-sync viewer-hidden';
          syncCs2Btn.textContent = '↻ อัปเดตข้อมูลไประบบหลัก (' + sPass + '/' + sTotal + ')';
          syncCs2Btn.title = 'อัปเดตข้อมูลผลการสอบปัจจุบันของพนักงาน (' + sPass + '/' + sTotal + ') ไปที่ ' + MAIN_SITE_TITLE + ' (กรณีเพิ่มข้อสอบหรือยังสอบไม่เสร็จ)';
        }
      } else {
        syncCs2Btn.style.display = 'none';
      }
    }

    const submitCs2Btn = document.getElementById('submitCs2Btn');
    if (submitCs2Btn) {
      if (isCycleTab && activeBlock) {
        submitCs2Btn.style.display = '';
        const allPassed = sTotal > 0 && sPass === sTotal && sFail === 0 && sWait === 0;
        const mId = empIdentity();
        const sig = allPassed ? computeAutoHistorySignature(activeBlock.id, byCat) : '';
        const subKey = (mId.en || '') + '|' + activeBlock.id + '|' + sig;
        const alreadySent = allPassed && (
          !!state.cs2SubmittedSigs[subKey] ||
          histList.some((h) => h && h.cycle === activeBlock.id && h.submittedToCs2 && h.signature === sig)
        );
        if (state.cs2SubmitBusy) {
          submitCs2Btn.disabled = true;
          submitCs2Btn.className = 'btn btn-cs2-send';
          submitCs2Btn.textContent = 'กำลังส่งผลสอบไป ' + MAIN_SITE_TITLE + '...';
          submitCs2Btn.title = '';
        } else if (allPassed) {
          submitCs2Btn.disabled = false;
          if (alreadySent) {
            submitCs2Btn.className = 'btn btn-cs2-sent';
            submitCs2Btn.textContent = '✓ ส่งผลสอบไป ' + MAIN_SITE_TITLE + ' แล้ว';
            submitCs2Btn.title = 'ส่งผลสอบครบ 100% ไปยังหน้า "พนักงานที่สอบผ่านครบ · รออัปเดตวันหมดอายุ" แล้ว (คลิกเพื่อส่งซ้ำได้)';
          } else {
            submitCs2Btn.className = 'btn btn-cs2-send';
            submitCs2Btn.textContent = '✓ อัปเดตการสอบเสร็จสิ้น → ' + MAIN_SITE_TITLE;
            submitCs2Btn.title = 'ส่งผลสอบ ' + activeBlock.label + ' (' + sPass + '/' + sTotal + ') ไปโชว์ในหน้า "พนักงานที่สอบผ่านครบ · รออัปเดตวันหมดอายุ"';
          }
        } else {
          submitCs2Btn.disabled = true;
          submitCs2Btn.className = 'btn btn-cs2-pending';
          submitCs2Btn.textContent = sTotal === 0
            ? 'ยังไม่มีรายวิชาในบล็อคนี้'
            : ('อัปเดตการสอบเสร็จสิ้น (' + sPass + '/' + sTotal + ')');
          submitCs2Btn.title = 'ต้องสอบผ่านครบ 100% ทุกรายวิชาใน ' + activeBlock.label + ' ก่อนจึงจะอัปเดตไปที่ ' + MAIN_SITE_TITLE + ' ได้';
        }
      } else {
        submitCs2Btn.style.display = 'none';
      }
    }
    document.getElementById('stWait').textContent = 'ยังไม่สอบ (' + byCat.filter((r) => r.status === 'not_taken').length + ')';
    document.querySelectorAll('[data-status]').forEach((b) => b.classList.toggle('active', b.dataset.status === state.statusFilter));
    document.getElementById('searchBox').classList.toggle('has-val', state.search.length > 0);

    const q = state.search.trim().toLowerCase();
    const filtered = byCat.filter((r) => {
      if (state.statusFilter !== 'all' && r.status !== state.statusFilter) return false;
      if (q && !(r.code + ' ' + r.title).toLowerCase().includes(q)) return false;
      return true;
    });

    const tbody = document.getElementById('tbody');
    if (filtered.length === 0) {
      let msg = 'ไม่พบข้อมูลรายวิชา (กรุณาเปิดผ่านหน้า Expiring Certifications หรือกดปุ่ม "ไปที่ Moodle ↗" ด้านบน เพื่อดึงผลสอบจาก Moodle)';
      if (isCycleTab && byCat.length === 0) {
        msg = state.canEdit
          ? 'ยังไม่มีรายวิชาในบล็อค "' + activeBlock.label + '" — กดปุ่ม "+ เพิ่ม / จัดรายวิชา" ด้านบนเพื่อเลือกวิชาที่มีอยู่ของพนักงาน'
          : 'ยังไม่มีรายวิชาในบล็อค "' + activeBlock.label + '" (เฉพาะระดับ Admin, Editor หรือ User ที่เพิ่มรายวิชาได้)';
      } else if (byCat.length > 0) {
        msg = 'ไม่พบรายวิชาที่ตรงกับเงื่อนไขการค้นหา';
      }
      tbody.innerHTML = '<tr><td colspan="7" class="empty">' + esc(msg) + '</td></tr>';
      return;
    }

    const rowHtml = (r) => {
      const stLabel = r.status === 'passed' ? '✓ สอบผ่านแล้ว' : (r.status === 'failed' ? '✕ ไม่ผ่าน / รอสอบซ่อม' : '• ยังไม่สอบ');
      const scoreHtml = r.scorePercent == null
        ? '<span class="c-muted">-</span>'
        : '<b class="mono" style="color:' + (r.status === 'passed' ? 'var(--emerald-text)' : 'var(--rose-text)') + '">' + fmtPct(r.scorePercent) + '</b> <span class="c-muted mono">(' + esc(r.scoreRaw) + ')</span>';

      const assignedBlocks = assignAll.filter((b) => setsByBlockId[b.id] && setsByBlockId[b.id].has(r.code));
      let catCellHtml = '';
      if (assignedBlocks.length > 0) {
        const badges = assignedBlocks.map((b) =>
          '<span class="cert-badge b-' + blockTone(b) + '">' + esc(b.label) + '</span>'
        ).join('');
        if (state.canEdit) {
          catCellHtml = '<button class="cat-cell-btn" data-cert-pop="' + esc(r.code) + '" type="button" title="คลิกเพื่อเพิ่ม/เปลี่ยน Certify">' + badges + '</button>';
        } else {
          catCellHtml = '<div class="cat-cell-btn is-static">' + badges + '</div>';
        }
      } else if (state.canEdit) {
        catCellHtml = '<button class="cat-cell-btn empty-editable" data-cert-pop="' + esc(r.code) + '" type="button">+ ระบุ Certify</button>';
      } else {
        catCellHtml = '<span class="c-muted">-</span>';
      }

      let act = '';
      if (r.status === 'not_taken') {
        act = '<a class="btn btn-primary btn-sm" href="' + esc(r.courseUrl) + '">เข้าสู่ห้องสอบ ↗</a>';
      } else if (r.status === 'failed') {
        act = '<button class="btn btn-sm" data-hist="' + esc(r.code) + '" type="button">ประวัติ (' + r.attempts.length + ')</button>' +
              '<a class="btn btn-danger btn-sm" href="' + esc(r.courseUrl) + '">เข้าสอบซ่อม ↗</a>';
      } else {
        act = '<button class="btn btn-sm" data-hist="' + esc(r.code) + '" type="button">ดูผลสอบ (' + r.attempts.length + ')</button>' +
              '<a class="btn btn-sm" href="' + esc(r.courseUrl) + '" title="เปิดวิชาใน Moodle">↗</a>';
      }
      if (isCycleTab && state.canEdit && activeBlock) {
        act += '<button class="btn btn-ghost-danger btn-sm" data-cycle-rm="' + esc(r.code) + '" data-cycle="' + esc(activeBlock.id) + '" type="button" title="เอาออกจากบล็อคนี้">✕</button>';
      }
      return '<tr class="data-row">' +
        '<td class="mono" style="font-weight:700;font-size:12px;">' + esc(r.code) + '</td>' +
        '<td><div class="course-title-cell"><a class="course-link" href="' + esc(r.courseUrl) + '">' + esc(r.title) + '</a></div></td>' +
        '<td>' + catCellHtml + '</td>' +
        '<td class="tnum" style="font-size:12px;color:var(--muted);white-space:nowrap;">' + esc(r.displayDate) + (r.fromHistory ? '<span class="hist-recent-tag" title="อัปเดตจากประวัติการสอบภายใน 1 เดือน' + (r.historyRoundLabel ? ' (' + esc(r.historyRoundLabel) + ')' : '') + '">≤1ด.</span>' : '') + '</td>' +
        '<td style="text-align:right;white-space:nowrap;">' + scoreHtml + '</td>' +
        '<td style="white-space:nowrap;"><span class="status-txt ' + r.status + '">' + stLabel + '</span></td>' +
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
    } else if (isCycleTab && activeBlock) {
      const subTitle = activeBlock.kind === 'certify' ? ('Certify ' + activeBlock.label) : activeBlock.label;
      tbody.innerHTML = '<tr class="group-row"><td colspan="7">' + esc(subTitle) + ' — ' + filtered.length + ' วิชา</td></tr>' + filtered.map(rowHtml).join('');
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
    if (!token) { state.currentUser = null; state.canEdit = false; render(); return; }
    try {
      const data = await apiCall('me');
      const u = data && data.user ? data.user : null;
      state.currentUser = u;
      state.canEdit = !!(u && (u.role === 'editor' || u.role === 'admin' || u.role === 'user'));
    } catch {
      state.currentUser = null;
      state.canEdit = false;
    }
    render();
    void maybeAutoSaveHistory();
  }

  async function loadCompanyEmployee(force) {
    const id = empIdentity();
    if (!id.en) {
      state.companyEmp = null;
      state.companyEmpStatus = 'idle';
      state.companyEmpEnLoaded = '';
      render();
      return;
    }
    if (!force && state.companyEmpEnLoaded === id.en) return;
    state.companyEmpEnLoaded = id.en;

    const cache = loadJson(K_CE_CACHE, {});
    if (cache[id.en]) {
      state.companyEmp = cache[id.en];
      state.companyEmpStatus = 'found';
      render();
    } else {
      state.companyEmp = null;
      state.companyEmpStatus = 'loading';
      render();
    }

    const token = getAuthToken();
    if (!token) {
      if (!cache[id.en]) state.companyEmpStatus = 'auth_required';
      render();
      return;
    }

    try {
      const data = await apiCall('company_lookup', { query: 'en=' + encodeURIComponent(id.en) });
      if (data && data.found && data.employee) {
        state.companyEmp = data.employee;
        state.companyEmpStatus = 'found';
        cache[id.en] = data.employee;
        saveJson(K_CE_CACHE, cache);
      } else {
        if (!cache[id.en]) {
          state.companyEmp = null;
          state.companyEmpStatus = 'not_found';
        }
      }
    } catch (err) {
      if (!cache[id.en]) {
        if (err && err.status === 401) state.companyEmpStatus = 'auth_required';
        else state.companyEmpStatus = 'unavailable';
      }
    }
    render();
  }

  async function loadExamPlan(force) {
    const id = empIdentity();
    if (!id.en && !id.uid) { state.plan = emptyPlan(); state.planKeyLoaded = ''; render(); return; }
    const key = id.en + '|' + id.uid;
    if (!force && state.planKeyLoaded === key) return;
    state.planKeyLoaded = key;
    try {
      const qs = new URLSearchParams();
      if (id.en) qs.set('en', id.en);
      if (id.uid) qs.set('uid', id.uid);
      const data = await apiCall('exam_plans_get', { query: qs.toString() });
      if (data && data.plan) state.plan = data.plan;
      if (data && Array.isArray(data.blocks)) {
        state.blocks = data.blocks;
        saveJson(K_BLOCKS_CACHE, data.blocks);
      }
      if (data && Array.isArray(data.recertifyTypes) && data.recertifyTypes.length) {
        state.recertifyTypes = data.recertifyTypes;
      }
      if (data && Array.isArray(data.certRecords)) {
        state.examCertRecords = data.certRecords;
      } else {
        state.examCertRecords = [];
      }
    } catch {}
    render();
    void maybeAutoSaveHistory();
  }

  async function saveBlocksConfig(nextBlocks, successMsg) {
    if (!state.canEdit) { showToast('เฉพาะผู้ใช้ระดับ Admin, Editor หรือ User เท่านั้น'); return; }
    const data = await apiCall('exam_blocks_save', {
      method: 'POST',
      body: { blocks: nextBlocks }
    });
    if (data && Array.isArray(data.blocks)) {
      state.blocks = data.blocks;
      saveJson(K_BLOCKS_CACHE, data.blocks);
    } else {
      state.blocks = nextBlocks;
      saveJson(K_BLOCKS_CACHE, nextBlocks);
    }
    if (data && Array.isArray(data.recertifyTypes) && data.recertifyTypes.length) {
      state.recertifyTypes = data.recertifyTypes;
    }
    const nextSets = {};
    assignableBlocks().forEach((b) => { nextSets[b.id] = blockCourseSet(b.id); });
    const nextVis = employeeMatchedBlocks(visibleBlocks(), nextSets);
    const nextAssign = nextVis.filter((b) => b.kind !== 'builtin_cat');
    const active = state.catFilter === 'all' ? null : blockById(state.catFilter);
    if (!active || active.hidden || !nextVis.some((b) => b.id === active.id)) {
      const nextPreferred = nextAssign[0] || nextVis[0] || null;
      state.catFilter = nextPreferred ? nextPreferred.id : 'all';
      state.confirmBarDelete = false;
    }
    render();
    if (document.getElementById('blocksBg').classList.contains('open')) renderBlocksManager();
    if (successMsg) showToast(successMsg);
  }

  async function toggleBlockHidden(blockId, hideFlag) {
    const b = blockById(blockId);
    if (!b) return;
    const next = state.blocks.map((item) => item.id === blockId ? Object.assign({}, item, { hidden: !!hideFlag }) : item);
    try {
      await saveBlocksConfig(next, hideFlag ? ('ซ่อนบล็อค "' + b.label + '" แล้ว') : ('แสดงบล็อค "' + b.label + '" แล้ว'));
    } catch (err) {
      showToast('บันทึกไม่สำเร็จ: ' + (err && err.message ? err.message : 'Error'));
    }
  }

  async function deleteBlock(blockId) {
    const b = blockById(blockId);
    if (!b) return;
    const next = state.blocks.filter((item) => item.id !== blockId);
    state.confirmBlockDeleteId = '';
    state.confirmBarDelete = false;
    try {
      await saveBlocksConfig(next, 'ลบบล็อค "' + b.label + '" ออกจากแถบแท็บแล้ว');
    } catch (err) {
      showToast('ลบไม่สำเร็จ: ' + (err && err.message ? err.message : 'Error'));
    }
  }

  function renderBlocksManager() {
    const chipEl = document.getElementById('bmCertChips');
    const existingCertCodes = new Set(
      (state.blocks || [])
        .filter((b) => b.kind === 'certify' && b.certifyCode)
        .map((b) => String(b.certifyCode).toUpperCase())
    );
    const availableCerts = allSystemCertifyTypes().filter((t) => !existingCertCodes.has(String(t).toUpperCase()));
    if (availableCerts.length === 0) {
      chipEl.innerHTML = '<span class="c-muted">เพิ่ม Certify จากระบบ ' + esc(MAIN_SITE_TITLE) + ' ครบทั้งหมดแล้ว</span>';
    } else {
      chipEl.innerHTML = availableCerts.map((t) =>
        '<button class="btn btn-sm" data-bm-add-cert="' + esc(t) + '" type="button"><span class="cert-dot d-' + blockTone(t) + '"></span>+ ' + esc(t) + '</button>'
      ).join('');
    }

    const listEl = document.getElementById('bmList');
    if (!state.blocks || state.blocks.length === 0) {
      listEl.innerHTML = '<div class="bm-empty">ยังไม่มีบล็อคในแถบแท็บ — เพิ่ม Certify ด้านบน หรือกด "กู้คืนบล็อคเริ่มต้น"</div>';
      return;
    }
    listEl.innerHTML = state.blocks.map((b) => {
      const kindTxt = b.kind === 'certify' ? 'Certify จากระบบ 2.0' : (b.kind === 'cycle' ? 'รอบสอบ' : 'หมวดหมู่');
      const cntTxt = b.kind === 'builtin_cat'
        ? (state.rows.filter((r) => r.category === b.id).length + ' วิชา')
        : (blockCourseSet(b.id).size + ' วิชาที่ผูกไว้');
      const hideBtn = b.hidden
        ? '<button class="btn btn-teal btn-sm" data-bm-show="' + esc(b.id) + '" type="button">แสดง</button>'
        : '<button class="btn btn-sm" data-bm-hide="' + esc(b.id) + '" type="button">ซ่อน</button>';
      let delBtns = '';
      if (state.confirmBlockDeleteId === b.id) {
        delBtns =
          '<button class="btn btn-danger btn-sm" data-bm-del-ok="' + esc(b.id) + '" type="button">ยืนยันลบ</button>' +
          '<button class="btn btn-sm" data-bm-del-cancel="1" type="button">ยกเลิก</button>';
      } else {
        delBtns = '<button class="btn btn-ghost-danger btn-sm" data-bm-del="' + esc(b.id) + '" type="button">ลบ</button>';
      }
      const statusTxt = b.hidden ? '<span style="font-size:11px;color:var(--muted);font-weight:600;">(ซ่อนอยู่)</span>' : '';
      const badgeHtml = b.kind === 'builtin_cat'
        ? '<span>' + esc(b.label) + '</span>'
        : '<span class="cert-badge b-' + blockTone(b) + '">' + esc(b.label) + '</span>';
      return '<div class="bm-row' + (b.hidden ? ' is-hidden' : '') + '">' +
        '<div class="bm-row-main">' +
          '<div class="bm-row-title">' + badgeHtml + statusTxt + '</div>' +
          '<div class="bm-row-meta">' + esc(kindTxt) + ' · ' + esc(cntTxt) + '</div>' +
        '</div>' +
        '<div class="bm-row-actions">' + hideBtn + delBtns + '</div>' +
      '</div>';
    }).join('');
  }

  function openBlocksManager() {
    if (!state.canEdit) { showToast('เฉพาะผู้ใช้ระดับ Admin, Editor หรือ User เท่านั้น'); return; }
    state.confirmBlockDeleteId = '';
    document.getElementById('bmCustomInput').value = '';
    renderBlocksManager();
    document.getElementById('blocksBg').classList.add('open');
  }

  function defaultRoundLabel(cycle) {
    const d = new Date();
    const yThai = d.getFullYear() + 543;
    if (cycle === '6m') {
      const half = d.getMonth() < 6 ? 'ครึ่งปีแรก' : 'ครึ่งปีหลัง';
      return 'สอบรอบ 6 เดือน (' + half + ' ' + yThai + ')';
    }
    if (cycle === '1y') return 'สอบครบปี ' + yThai;
    return blockLabel(cycle) + ' (' + yThai + ')';
  }

  function syncPickerSelectionFromPlan(cycle) {
    const list = blockCourseList(cycle);
    state.pickerCycle = cycle;
    state.pickerSelected = new Set(list.map((x) => normCode(x && x.code)).filter(Boolean));
  }

  function renderPicker() {
    const blocks = assignableBlocks();
    const switchEl = document.getElementById('pickerSwitch');
    switchEl.innerHTML = blocks.map((b) => {
      const active = b.id === state.pickerCycle;
      const tone = blockTone(b);
      const actCls = active ? (tone === '6m' || tone === 'auto' ? 'btn-teal' : (tone === '1y' ? 'btn-violet' : 'btn-primary')) : '';
      const cnt = active ? state.pickerSelected.size : blockCourseSet(b.id).size;
      const hid = b.hidden ? ' · ซ่อน' : '';
      return '<button class="btn ' + actCls + '" data-pick-block="' + esc(b.id) + '" type="button">' + esc(b.label) + ' (' + cnt + ')' + hid + '</button>';
    }).join('');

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
              '<span>·</span>' +
              '<span class="' + stCls + '">' + stTxt + (r.scorePercent != null ? ' ' + fmtPct(r.scorePercent) : '') + '</span>' +
              '<span>·</span>' +
              '<span>' + esc(r.displayDate) + '</span>' +
            '</div>' +
          '</div>' +
        '</label>';
      }).join('');
    }
    document.getElementById('pickerCount').textContent = blockLabel(state.pickerCycle) + ' · เลือกแล้ว ' + state.pickerSelected.size + ' วิชา';
  }

  function openPicker(cycle) {
    if (!state.canEdit) { showToast('เฉพาะผู้ใช้ระดับ Admin, Editor หรือ User ที่เพิ่มรายวิชาได้'); return; }
    const id = empIdentity();
    if (!id.en && !id.uid) { showToast('กรุณาเปิดข้อมูลพนักงานจาก Moodle ก่อน'); return; }
    const all = assignableBlocks();
    const vis = visibleAssignableBlocks();
    const chosen = (cycle && all.some((b) => b.id === cycle))
      ? cycle
      : ((vis[0] && vis[0].id) || (all[0] && all[0].id) || '');
    if (!chosen) { showToast('กรุณาเพิ่มบล็อคในหน้า "จัดการบล็อค" ก่อน'); return; }
    state.pickerSearch = '';
    document.getElementById('pickerSearch').value = '';
    document.getElementById('pickerSub').textContent = 'พนักงาน: ' + ((state.companyEmp && state.companyEmp.name) || id.user || '-') + ' · EN ' + (id.en || '-') + ' · UID ' + (id.uid || '-');
    syncPickerSelectionFromPlan(chosen);
    renderPicker();
    document.getElementById('pickerBg').classList.add('open');
  }

  async function saveCycleCourses(cycle, codesArr, successMsg) {
    const id = empIdentity();
    if (!id.en && !id.uid) { showToast('ไม่พบรหัสพนักงาน (EN/UID)'); return; }
    const byCode = {};
    state.rows.forEach((r) => { byCode[r.code] = r; });
    const saved = blockCourseList(cycle).reduce((acc, it) => {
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
    const lbl = blockLabel(cycle);
    const data = await apiCall('exam_plan_save', {
      method: 'POST',
      body: { en: id.en, uid: id.uid, user: (state.companyEmp && state.companyEmp.name) || id.user, cycle, cycleLabel: lbl, courses }
    });
    if (data && data.plan) state.plan = data.plan;
    render();
    showToast(successMsg || ('บันทึก "' + lbl + '" แล้ว (' + courses.length + ' วิชา)'));
  }

  function openArchive(cycle) {
    if (!state.canEdit) { showToast('เฉพาะผู้ใช้ระดับ Admin, Editor หรือ User ที่บันทึกประวัติได้'); return; }
    const set = blockCourseSet(cycle);
    const snapRows = state.rows.filter((r) => set.has(r.code));
    if (!snapRows.length) { showToast('ยังไม่มีรายวิชาในบล็อคนี้'); return; }
    state.archiveCycle = cycle;
    document.getElementById('archiveSub').textContent = blockLabel(cycle) + ' · ' + ((state.companyEmp && state.companyEmp.name) || state.payload.user || '-') + ' (EN ' + (state.payload.en || '-') + ')';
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

  function computeAutoHistorySignature(cycle, snapRows) {
    const parts = [String(cycle || '')];
    snapRows
      .slice()
      .sort((a, b) => String(a.code || '').localeCompare(String(b.code || '')))
      .forEach((r) => {
        parts.push([normCode(r.code), r.status || 'not_taken', String(r.scoreRaw || '-'), String(r.displayDate || '-')].join('~'));
      });
    const raw = parts.join('|');
    let h = 2166136261;
    for (let i = 0; i < raw.length; i++) {
      h ^= raw.charCodeAt(i);
      h = Math.imul(h, 16777619);
    }
    return 'as_' + (h >>> 0).toString(16);
  }

  function loadDeletedAutoSigs() {
    const v = loadJson(K_DEL_AUTOSIG, {});
    return (v && typeof v === 'object') ? v : {};
  }

  function rememberDeletedAutoSig(sig) {
    if (!sig) return;
    const map = loadDeletedAutoSigs();
    map[sig] = Date.now();
    saveJson(K_DEL_AUTOSIG, map);
  }

  async function maybeAutoSaveHistory() {
    if (!state.canEdit || state.autoSaveBusy) return;
    if (!state.payload || state.payload.source !== 'moodle_url') return;
    const id = empIdentity();
    if (!id.en && !id.uid) return;
    const expectedKey = id.en + '|' + id.uid;
    if (state.planKeyLoaded !== expectedKey) return;
    if (!Array.isArray(state.rows) || state.rows.length === 0) return;

    const deletedSigs = loadDeletedAutoSigs();
    const existingHist = (state.plan && Array.isArray(state.plan.history)) ? state.plan.history : [];
    const blocks = visibleAssignableBlocks();
    const queue = [];

    blocks.forEach((b) => {
      const set = blockCourseSet(b.id);
      if (set.size === 0) return;
      const snapRows = state.rows.filter((r) => set.has(r.code));
      if (snapRows.length === 0) return;
      const hasLiveTaken = snapRows.some((r) => !r.fromHistory && (r.status === 'passed' || r.status === 'failed'));
      if (!hasLiveTaken) return;
      const sig = computeAutoHistorySignature(b.id, snapRows);
      const cacheKey = expectedKey + '|' + b.id + '|' + sig;
      if (deletedSigs[sig]) return;
      if (state.autoSavedSigs[cacheKey]) return;
      if (existingHist.some((h) => h && h.cycle === b.id && h.signature === sig)) {
        state.autoSavedSigs[cacheKey] = true;
        return;
      }
      queue.push({ block: b, snapRows, sig, cacheKey });
    });

    if (queue.length === 0) return;
    state.autoSaveBusy = true;
    const savedLabels = [];
    try {
      for (let i = 0; i < queue.length; i++) {
        const item = queue[i];
        const courses = item.snapRows.map((r) => ({
          code: r.code, title: r.title, url: r.courseUrl,
          status: r.status, scorePercent: r.scorePercent, scoreRaw: r.scoreRaw, displayDate: r.displayDate
        }));
        const data = await apiCall('exam_plan_archive_round', {
          method: 'POST',
          body: {
            en: id.en,
            uid: id.uid,
            user: (state.companyEmp && state.companyEmp.name) || id.user,
            cycle: item.block.id,
            cycleLabel: blockLabel(item.block.id),
            roundLabel: defaultRoundLabel(item.block.id),
            note: 'บันทึกอัตโนมัติจากผลสอบ Moodle',
            autoSaved: true,
            signature: item.sig,
            courses
          }
        });
        state.autoSavedSigs[item.cacheKey] = true;
        if (data && data.plan) state.plan = data.plan;
        if (!data || !data.skipped) savedLabels.push(blockLabel(item.block.id));
      }
      if (savedLabels.length > 0) {
        render();
        showToast('บันทึกประวัติ ' + savedLabels.join(', ') + ' อัตโนมัติแล้ว');
      }
    } catch (_err) {
      // ignore silent auto-save failure so UI stays usable
    } finally {
      state.autoSaveBusy = false;
    }
  }

  async function submitCompletedToCs2() {
    if (state.cs2SubmitBusy) return;
    const activeBlock = state.catFilter === 'all' ? null : blockById(state.catFilter);
    if (!activeBlock || activeBlock.kind === 'builtin_cat') {
      showToast('กรุณาเลือกบล็อค Certify ที่สอบผ่านครบก่อน');
      return;
    }
    const id = empIdentity();
    if (!id.en) {
      showToast('ไม่พบรหัสพนักงาน (EN) สำหรับส่งผลสอบไปที่ ' + MAIN_SITE_TITLE);
      return;
    }
    const set = blockCourseSet(activeBlock.id);
    const snapRows = state.rows.filter((r) => set.has(r.code));
    const total = snapRows.length;
    const passed = snapRows.filter((r) => r.status === 'passed').length;
    if (total === 0 || passed !== total) {
      showToast('ต้องสอบผ่านครบ 100% ทุกรายวิชาก่อนอัปเดตไปที่ ' + MAIN_SITE_TITLE + ' (' + passed + '/' + total + ')');
      return;
    }
    const sig = computeAutoHistorySignature(activeBlock.id, snapRows);
    const courses = snapRows.map((r) => ({
      code: r.code,
      title: r.title,
      url: r.courseUrl,
      status: r.status,
      scorePercent: r.scorePercent,
      scoreRaw: r.scoreRaw,
      displayDate: r.displayDate
    }));
    state.cs2SubmitBusy = true;
    render();
    try {
      const data = await apiCall('exam_submit_completed', {
        method: 'POST',
        body: {
          en: id.en,
          uid: id.uid,
          user: (state.companyEmp && state.companyEmp.name) || id.user,
          cycle: activeBlock.id,
          cycleLabel: blockLabel(activeBlock.id),
          roundLabel: defaultRoundLabel(activeBlock.id),
          signature: sig,
          courses
        }
      });
      if (data && data.plan) state.plan = data.plan;
      state.cs2SubmittedSigs[id.en + '|' + activeBlock.id + '|' + sig] = true;
      showToast('อัปเดตการสอบเสร็จสิ้น (' + blockLabel(activeBlock.id) + ') ไปที่ ' + MAIN_SITE_TITLE + ' เรียบร้อยแล้ว');
    } catch (err) {
      showToast('ส่งผลสอบไม่สำเร็จ: ' + (err && err.message ? err.message : 'Error'));
    } finally {
      state.cs2SubmitBusy = false;
      render();
    }
  }

  async function syncCurrentToCs2() {
    if (state.cs2SyncBusy) return;
    if (!state.canEdit) {
      showToast('เฉพาะผู้ใช้ระดับ Admin, Editor หรือ User ที่อัปเดตข้อมูลไป ' + MAIN_SITE_TITLE + ' ได้');
      return;
    }
    const activeBlock = state.catFilter === 'all' ? null : blockById(state.catFilter);
    if (!activeBlock || activeBlock.kind === 'builtin_cat') {
      showToast('กรุณาเลือกบล็อค Certify ที่ต้องการอัปเดตข้อมูลก่อน');
      return;
    }
    const id = empIdentity();
    if (!id.en) {
      showToast('ไม่พบรหัสพนักงาน (EN) สำหรับอัปเดตข้อมูลไปที่ ' + MAIN_SITE_TITLE);
      return;
    }
    const set = blockCourseSet(activeBlock.id);
    const snapRows = state.rows.filter((r) => set.has(r.code));
    const total = snapRows.length;
    if (total === 0) {
      showToast('ยังไม่มีรายวิชาในบล็อคนี้สำหรับอัปเดตไปที่ ' + MAIN_SITE_TITLE);
      return;
    }
    const passed = snapRows.filter((r) => r.status === 'passed').length;
    const sig = computeAutoHistorySignature(activeBlock.id, snapRows);
    const courses = snapRows.map((r) => ({
      code: r.code,
      title: r.title,
      url: r.courseUrl,
      status: r.status,
      scorePercent: r.scorePercent,
      scoreRaw: r.scoreRaw,
      displayDate: r.displayDate
    }));
    state.cs2SyncBusy = true;
    render();
    try {
      const data = await apiCall('exam_sync_current', {
        method: 'POST',
        body: {
          en: id.en,
          uid: id.uid,
          user: (state.companyEmp && state.companyEmp.name) || id.user,
          cycle: activeBlock.id,
          cycleLabel: blockLabel(activeBlock.id),
          roundLabel: defaultRoundLabel(activeBlock.id),
          signature: sig,
          courses
        }
      });
      if (data && data.plan) state.plan = data.plan;
      state.cs2SyncedSigs[id.en + '|' + activeBlock.id + '|' + sig] = true;
      if (data && data.isComplete) {
        state.cs2SubmittedSigs[id.en + '|' + activeBlock.id + '|' + sig] = true;
      }
      const extraNote = (data && data.pendingCleared)
        ? ' · นำออกจากรายการรออัปเดตวันหมดอายุแล้ว'
        : '';
      showToast('อัปเดตข้อมูลปัจจุบัน (' + blockLabel(activeBlock.id) + ' · ' + passed + '/' + total + ') ไปที่ ' + MAIN_SITE_TITLE + ' เรียบร้อยแล้ว' + extraNote);
    } catch (err) {
      showToast('อัปเดตข้อมูลไม่สำเร็จ: ' + (err && err.message ? err.message : 'Error'));
    } finally {
      state.cs2SyncBusy = false;
      render();
    }
  }

  function renderRoundHistory() {
    const id = empIdentity();
    document.getElementById('roundHistSub').textContent = 'พนักงาน: ' + ((state.companyEmp && state.companyEmp.name) || id.user || '-') + ' · EN ' + (id.en || '-') + ' · UID ' + (id.uid || '-');
    const addTopBtn = document.getElementById('roundHistAddBtn');
    if (addTopBtn) addTopBtn.style.display = state.canEdit ? '' : 'none';
    const all = (state.plan && Array.isArray(state.plan.history)) ? state.plan.history : [];

    // Dynamic filter buttons covering existing blocks and history entries
    const fSeen = {};
    const fList = [];
    const addFilter = (fid, label) => {
      if (!fid || fSeen[fid]) return;
      fSeen[fid] = true;
      fList.push({ id: fid, label });
    };
    assignableBlocks().forEach((b) => addFilter(b.id, b.label));
    all.forEach((h) => addFilter(h.cycle, h.cycleLabel || blockLabel(h.cycle)));
    if (state.histFilter !== 'all' && !fSeen[state.histFilter]) state.histFilter = 'all';
    document.getElementById('roundHistFilters').innerHTML =
      '<button class="btn' + (state.histFilter === 'all' ? ' active' : '') + '" data-hfilter="all" type="button">ทั้งหมด (' + all.length + ')</button>' +
      fList.map((f) =>
        '<button class="btn' + (state.histFilter === f.id ? ' active' : '') + '" data-hfilter="' + esc(f.id) + '" type="button">' + esc(f.label) + '</button>'
      ).join('');

    const items = all.filter((h) => state.histFilter === 'all' || h.cycle === state.histFilter);
    const el = document.getElementById('roundHistList');
    if (items.length === 0) {
      el.innerHTML = '<div class="empty" style="padding:28px;">ยังไม่มีประวัติรอบการสอบที่บันทึกไว้</div>';
      return;
    }
    el.innerHTML = items.map((h) => {
      const tone = blockTone(h.cycle);
      const cLabelText = h.cycleLabel || blockLabel(h.cycle);
      const cLabel = '<span class="round-cycle-txt t-' + tone + '">' + esc(cLabelText) + '</span>';
      const autoBadge = h.autoSaved
        ? '<span class="hist-tag auto">อัตโนมัติ</span>'
        : (h.editedAt ? '<span class="hist-tag edited">แก้ไขแล้ว</span>' : '');
      const sum = h.summary || { total: (h.courses || []).length, passed: 0, failed: 0, notTaken: 0 };
      const expanded = state.expandedHist.has(h.id);
      let editBtns = '';
      if (state.canEdit) {
        if (state.confirmDeleteId === h.id) {
          editBtns =
            '<button class="btn btn-danger btn-sm" data-hdel-ok="' + esc(h.id) + '" type="button">ยืนยันลบ</button>' +
            '<button class="btn btn-sm" data-hdel-cancel="1" type="button">ยกเลิก</button>';
        } else {
          editBtns =
            '<button class="btn btn-sm" data-hedit="' + esc(h.id) + '" type="button">แก้ไข</button>' +
            '<button class="btn btn-teal btn-sm" data-huse="' + esc(h.id) + '" type="button">↻ นำมาใช้รอบนี้</button>' +
            '<button class="btn btn-ghost-danger btn-sm" data-hdel="' + esc(h.id) + '" type="button">ลบ</button>';
        }
      }
      let detailHtml = '';
      if (expanded) {
        const rowsHtml = (h.courses || []).map((c) => {
          const stLabel = c.status === 'passed' ? '✓ ผ่าน' : (c.status === 'failed' ? '✕ ไม่ผ่าน' : '• ยังไม่สอบ');
          const sc = c.scorePercent == null ? '-' : (fmtPct(c.scorePercent) + ' (' + esc(c.scoreRaw || '-') + ')');
          return '<tr>' +
            '<td class="mono" style="font-weight:700;">' + esc(c.code) + '</td>' +
            '<td>' + esc(c.title || c.code) + '</td>' +
            '<td class="mono" style="text-align:right;">' + sc + '</td>' +
            '<td><span class="status-txt ' + esc(c.status || 'not_taken') + '">' + stLabel + '</span></td>' +
            '<td style="color:var(--muted);font-size:11px;">' + esc(c.displayDate || '-') + '</td>' +
          '</tr>';
        }).join('');
        detailHtml = '<div class="round-body"><table class="round-mini-table"><thead><tr><th>รหัสวิชา</th><th>ชื่อวิชา</th><th style="text-align:right;">คะแนนตอนบันทึก</th><th>สถานะ</th><th>วันที่สอบ</th></tr></thead><tbody>' + rowsHtml + '</tbody></table></div>';
      }
      const metaTail = h.editedAt
        ? (' · แก้ไขล่าสุด ' + esc(fmtTime(h.editedAt)) + ' โดย <b>' + esc(h.editedBy || '-') + '</b>')
        : '';
      return '<div class="round-card">' +
        '<div class="round-head">' +
          '<div style="min-width:0;flex:1;">' +
            '<div class="round-title">' + cLabel + '<span aria-hidden="true" style="color:var(--muted);">·</span><span>' + esc(h.roundLabel) + '</span>' + autoBadge + '</div>' +
            '<div class="round-meta">บันทึกเมื่อ ' + esc(fmtTime(h.savedAt)) + ' โดย <b>' + esc(h.savedBy || '-') + '</b>' + metaTail + ' · รวม ' + sum.total + ' วิชา (<span class="c-ok">ผ่าน ' + sum.passed + '</span> · <span class="c-fail">ไม่ผ่าน ' + sum.failed + '</span> · <span class="c-wait">ยังไม่สอบ ' + sum.notTaken + '</span>)</div>' +
            (h.note ? '<div class="round-note">' + esc(h.note) + '</div>' : '') +
          '</div>' +
          '<div class="round-actions">' +
            '<button class="btn btn-sm" data-htoggle="' + esc(h.id) + '" type="button">' + (expanded ? 'ซ่อนวิชา' : 'ดูรายวิชา (' + (h.courses || []).length + ')') + '</button>' +
            editBtns +
          '</div>' +
        '</div>' +
        detailHtml +
      '</div>';
    }).join('');
  }

  function renderHistEditRows() {
    const tbody = document.getElementById('histEditRows');
    if (!tbody) return;
    const list = state.histEditCourses || [];
    if (list.length === 0) {
      tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:var(--muted);padding:16px;">ยังไม่มีรายวิชา — เพิ่มรายวิชาจากช่องด้านล่าง</td></tr>';
    } else {
      tbody.innerHTML = list.map((c, idx) =>
        '<tr>' +
          '<td class="mono" style="font-weight:700;">' + esc(c.code) + '</td>' +
          '<td><input class="hist-edit-input" type="text" data-he-idx="' + idx + '" data-he-field="title" value="' + esc(c.title || c.code) + '"></td>' +
          '<td><select class="hist-edit-select" data-he-idx="' + idx + '" data-he-field="status">' +
            '<option value="passed"' + (c.status === 'passed' ? ' selected' : '') + '>✓ ผ่าน</option>' +
            '<option value="failed"' + (c.status === 'failed' ? ' selected' : '') + '>✕ ไม่ผ่าน</option>' +
            '<option value="not_taken"' + (c.status === 'not_taken' ? ' selected' : '') + '>• ยังไม่สอบ</option>' +
          '</select></td>' +
          '<td><input class="hist-edit-input mono" type="text" data-he-idx="' + idx + '" data-he-field="scoreRaw" value="' + esc(c.scoreRaw || '-') + '" placeholder="เช่น 20/20"></td>' +
          '<td><input class="hist-edit-input" type="text" data-he-idx="' + idx + '" data-he-field="displayDate" value="' + esc(c.displayDate || '-') + '" placeholder="วันที่สอบ"></td>' +
          '<td style="text-align:center;"><button class="btn btn-ghost-danger btn-sm" type="button" data-he-del="' + idx + '" title="ลบวิชานี้">✕</button></td>' +
        '</tr>'
      ).join('');
    }
    const pCnt = list.filter((c) => c.status === 'passed').length;
    const fCnt = list.filter((c) => c.status === 'failed').length;
    const wCnt = list.filter((c) => c.status === 'not_taken').length;
    document.getElementById('histEditSummary').textContent = 'รวม ' + list.length + ' วิชา (ผ่าน ' + pCnt + ' · ไม่ผ่าน ' + fCnt + ' · ยังไม่สอบ ' + wCnt + ')';
  }

  function openHistEditor(entry) {
    if (!state.canEdit) { showToast('เฉพาะผู้ใช้ระดับ Admin, Editor หรือ User เท่านั้น'); return; }
    const isEdit = !!(entry && entry.id);
    state.histEditId = isEdit ? entry.id : '';

    const cycleSel = document.getElementById('histEditCycle');
    const blocks = assignableBlocks();
    const seenIds = {};
    let optsHtml = '';
    blocks.forEach((b) => {
      seenIds[b.id] = true;
      optsHtml += '<option value="' + esc(b.id) + '">' + esc(b.label) + '</option>';
    });
    if (isEdit && entry.cycle && !seenIds[entry.cycle]) {
      optsHtml += '<option value="' + esc(entry.cycle) + '">' + esc(entry.cycleLabel || entry.cycle) + '</option>';
    }
    cycleSel.innerHTML = optsHtml;

    const dl = document.getElementById('histCourseDatalist');
    dl.innerHTML = (state.rows || []).map((r) =>
      '<option value="' + esc(r.code) + '">' + esc(r.title || r.code) + '</option>'
    ).join('');

    const preferredCycle = isEdit
      ? entry.cycle
      : ((state.histFilter !== 'all' && blocks.some((b) => b.id === state.histFilter))
        ? state.histFilter
        : ((blockById(state.catFilter) && blockById(state.catFilter).kind !== 'builtin_cat')
          ? state.catFilter
          : ((blocks[0] && blocks[0].id) || '6m')));
    if (preferredCycle) cycleSel.value = preferredCycle;

    document.getElementById('histEditTitle').textContent = isEdit ? 'แก้ไขประวัติรอบการสอบ' : 'เพิ่มประวัติรอบการสอบใหม่';
    document.getElementById('histEditLabel').value = isEdit ? (entry.roundLabel || '') : defaultRoundLabel(cycleSel.value);
    document.getElementById('histEditNote').value = isEdit ? (entry.note || '') : '';
    document.getElementById('histAddCode').value = '';
    document.getElementById('histAddTitle').value = '';
    document.getElementById('histAddStatus').value = 'passed';

    if (isEdit) {
      state.histEditCourses = (entry.courses || []).map((c) => ({
        code: normCode(c.code),
        title: String(c.title || c.code || ''),
        url: String(c.url || ''),
        status: (c.status === 'passed' || c.status === 'failed') ? c.status : 'not_taken',
        scorePercent: (typeof c.scorePercent === 'number' && !isNaN(c.scorePercent)) ? c.scorePercent : null,
        scoreRaw: String(c.scoreRaw || '-'),
        displayDate: String(c.displayDate || '-')
      }));
    } else {
      const cSet = blockCourseSet(cycleSel.value);
      const snap = state.rows.filter((r) => cSet.has(r.code));
      state.histEditCourses = snap.map((r) => ({
        code: r.code, title: r.title, url: r.courseUrl,
        status: r.status, scorePercent: r.scorePercent, scoreRaw: r.scoreRaw, displayDate: r.displayDate
      }));
    }

    renderHistEditRows();
    document.getElementById('histEditBg').classList.add('open');
  }

  function openRoundHistory() {
    state.confirmDeleteId = '';
    renderRoundHistory();
    document.getElementById('roundHistBg').classList.add('open');
  }

  function prepareResyncFromMoodle() {
    try {
      const examsCache = loadJson(K_EXAMS, {});
      const id = empIdentity();
      const keysToClear = [];
      if (state.payload && state.payload.uid && state.payload.uid !== '-') keysToClear.push(state.payload.uid);
      if (state.payload && state.payload.user) keysToClear.push(state.payload.user);
      if (id.uid && id.uid !== '-') keysToClear.push(id.uid);
      if (id.user) keysToClear.push(id.user);
      if (id.en) keysToClear.push(id.en);
      let changed = false;
      keysToClear.forEach((k) => {
        if (k && Object.prototype.hasOwnProperty.call(examsCache, k)) {
          delete examsCache[k];
          changed = true;
        }
      });
      if (changed) saveJson(K_EXAMS, examsCache);
      localStorage.setItem(K_PENDING_RESYNC, String(Date.now()));
    } catch {}
    showToast('กำลังล้างแคชและเปิด Moodle เพื่อซิงค์ข้อสอบใหม่ทั้งหมด...');
  }

  function buildResyncUrlForCourse(courseCode) {
    const mId = empIdentity();
    const rParams = new URLSearchParams();
    rParams.set('utl_exam_flow', '1');
    rParams.set('force', '1');
    rParams.set('resync', '1');
    if (mId.en) rParams.set('en', mId.en);
    if (mId.user && !looksLikeCourse(mId.user)) rParams.set('user', mId.user);
    if (courseCode) rParams.set('priority', normCode(courseCode));
    return MOODLE_BASE + '/login/index.php#' + rParams.toString();
  }

  function openHistory(code) {
    const r = state.rows.find((x) => x.code === code);
    if (!r) return;
    document.getElementById('modalTitle').textContent = r.code + ' — ' + r.title;
    document.getElementById('modalSub').textContent = 'จำนวนการสอบทั้งหมด ' + r.attempts.length + ' ครั้ง (ย้อนหลัง 5 เดือน) · ตัดสินจากผลสอบครั้งล่าสุด · เกณฑ์ผ่าน 100% เท่านั้น';
    const resyncHref = buildResyncUrlForCourse(r.code);
    const body = r.attempts.map((a, i) => {
      const passed = a.percent != null && a.percent >= PASSING_SCORE;
      const cls = a.isLatest ? (passed ? 'latest-pass' : 'latest-fail') : '';
      return '<div class="attempt-item ' + cls + '">' +
        '<div>' +
          '<div style="font-weight:700;">ครั้งที่ ' + (r.attempts.length - i) + (a.isLatest ? ' · ครั้งล่าสุด (ใช้ตัดสิน)' : '') + (a.fromHistory ? ' · จากประวัติ' + (a.roundLabel ? ' (' + esc(a.roundLabel) + ')' : '') : '') + '</div>' +
          '<div class="c-muted">' + esc(a.date || '-') + '</div>' +
        '</div>' +
        '<div style="text-align:right;">' +
          '<div class="mono" style="font-weight:800;font-size:15px;">' + fmtPct(a.percent) + '</div>' +
          '<div class="c-muted mono">' + esc(a.grade) + '</div>' +
        '</div>' +
      '</div>';
    }).join('') +
      '<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-top:12px;">' +
        '<a id="modalResyncBtn" class="btn" href="' + esc(resyncHref) + '" target="utl_moodle_window" style="border-color:rgba(16,185,129,0.45);color:#059669;font-weight:700;">↻ ซิงค์ข้อสอบใหม่</a>' +
        '<a class="btn btn-primary" href="' + esc(r.courseUrl) + '">เปิดห้องสอบใน Moodle ↗</a>' +
      '</div>';
    document.getElementById('modalBody').innerHTML = body;
    const modalResyncBtn = document.getElementById('modalResyncBtn');
    if (modalResyncBtn) {
      modalResyncBtn.onclick = () => {
        prepareResyncFromMoodle();
        document.getElementById('modalBg').classList.remove('open');
      };
    }
    document.getElementById('modalBg').classList.add('open');
  }

  // Event listeners
  const resyncExamsBtnEl = document.getElementById('resyncExamsBtn');
  if (resyncExamsBtnEl) {
    resyncExamsBtnEl.onclick = () => { prepareResyncFromMoodle(); };
  }
  document.getElementById('themeBtn').onclick = () => {
    state.dark = !state.dark;
    const nextTheme = state.dark ? 'dark' : 'light';
    try { localStorage.setItem(K_THEME, nextTheme); } catch {}
    document.documentElement.setAttribute('data-theme', nextTheme);
    document.documentElement.classList.toggle('dark', state.dark);
    render();
  };
  document.getElementById('printBtn').onclick = () => window.print();

  // Unified hero section compact/full toggle (bottom-right small button)
  document.getElementById('heroCompactBtn').onclick = () => {
    const mode = state.empView === 'compact' ? 'full' : 'compact';
    state.empView = mode;
    try { localStorage.setItem(K_EMP_VIEW, mode); } catch {}
    render();
  };

  // Inline Login / Logout directly in exam.php
  function openExamLoginModal() {
    const errBox = document.getElementById('loginErrBox');
    errBox.textContent = '';
    errBox.classList.remove('open');
    document.getElementById('loginPassword').value = '';
    document.getElementById('loginBg').classList.add('open');
    setTimeout(() => { document.getElementById('loginUsername').focus(); }, 40);
  }
  function closeExamLoginModal() {
    document.getElementById('loginBg').classList.remove('open');
  }
  async function handleExamLogout() {
    const token = getAuthToken();
    if (token) {
      try { await apiCall('logout', { method: 'POST', body: {} }); } catch {}
    }
    try { localStorage.removeItem(K_AUTH); sessionStorage.removeItem(K_AUTH); } catch {}
    state.currentUser = null;
    state.canEdit = false;
    state.confirmBarDelete = false;
    closeCertPopover();
    document.querySelectorAll('.modal-bg.open').forEach((m) => m.classList.remove('open'));
    render();
    showToast('ออกจากระบบการแก้ไขแล้ว (โหมดดูอย่างเดียว)');
  }
  document.getElementById('authBtn').onclick = () => {
    if (state.currentUser) {
      void handleExamLogout();
    } else {
      openExamLoginModal();
    }
  };
  document.getElementById('loginClose').onclick = closeExamLoginModal;
  document.getElementById('loginCancelBtn').onclick = closeExamLoginModal;
  document.getElementById('loginBg').onclick = (e) => { if (e.target.id === 'loginBg') closeExamLoginModal(); };
  document.getElementById('examLoginForm').onsubmit = async (e) => {
    e.preventDefault();
    const errBox = document.getElementById('loginErrBox');
    const submitBtn = document.getElementById('loginSubmitBtn');
    const username = document.getElementById('loginUsername').value.trim();
    const password = document.getElementById('loginPassword').value;
    errBox.textContent = '';
    errBox.classList.remove('open');
    submitBtn.disabled = true;
    submitBtn.textContent = 'กำลังเข้าสู่ระบบ...';
    try {
      const data = await apiCall('login', { method: 'POST', body: { username, password } });
      if (!data || !data.token) throw new Error('เข้าสู่ระบบไม่สำเร็จ');
      try { localStorage.setItem(K_AUTH, data.token); } catch {}
      closeExamLoginModal();
      await loadCurrentUser();
      await Promise.all([loadCompanyEmployee(true), loadExamPlan(true)]);
      const roleTxt = (state.currentUser && state.currentUser.role) ? state.currentUser.role : '';
      showToast(state.canEdit
        ? ('เข้าสู่ระบบสำเร็จ (' + username + ' · ' + roleTxt + ') — แก้ไขได้แล้ว')
        : ('เข้าสู่ระบบสำเร็จ (' + username + ' · ' + roleTxt + ') — ดูอย่างเดียว'));
    } catch (err) {
      errBox.textContent = (err && err.message) ? err.message : 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
      errBox.classList.add('open');
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = 'เข้าสู่ระบบ';
    }
  };

  // Banner auto-show & auto-hide helpers
  let bannerHideTimer = null;
  let bannerDoneTimer = null;
  function clearBannerTimers() {
    clearTimeout(bannerHideTimer);
    clearTimeout(bannerDoneTimer);
    bannerHideTimer = null;
    bannerDoneTimer = null;
  }
  function dismissBanner(immediate) {
    clearBannerTimers();
    const banner = document.getElementById('banner');
    if (immediate) {
      state.bannerOpen = false;
      banner.classList.remove('hiding');
      banner.style.display = 'none';
      return;
    }
    banner.classList.add('hiding');
    bannerDoneTimer = setTimeout(() => {
      state.bannerOpen = false;
      banner.classList.remove('hiding');
      banner.style.display = 'none';
    }, 360);
  }
  function scheduleBannerAutoHide(delayMs) {
    clearBannerTimers();
    if (!state.bannerOpen || state.payload.source !== 'moodle_url') return;
    bannerHideTimer = setTimeout(() => dismissBanner(false), delayMs || 4500);
  }
  function triggerBannerAutoShow() {
    if (state.payload.source !== 'moodle_url') return;
    clearBannerTimers();
    state.bannerOpen = true;
    const banner = document.getElementById('banner');
    banner.classList.remove('hiding');
    render();
    scheduleBannerAutoHide(4500);
  }
  const bannerEl = document.getElementById('banner');
  bannerEl.addEventListener('mouseenter', () => clearBannerTimers());
  bannerEl.addEventListener('mouseleave', () => {
    if (state.bannerOpen && state.payload.source === 'moodle_url') scheduleBannerAutoHide(2200);
  });
  document.getElementById('bannerClose').onclick = () => dismissBanner(true);

  // Quick Certify popover inside the หมวดหมู่ column
  let popOpenCode = '';
  const catPopover = document.getElementById('catPopover');
  function closeCertPopover() {
    popOpenCode = '';
    catPopover.classList.remove('open');
  }
  function openCertPopover(anchorEl, code) {
    if (!state.canEdit) { showToast('เฉพาะผู้ใช้ระดับ Admin, Editor หรือ User เท่านั้น'); return; }
    if (popOpenCode === code && catPopover.classList.contains('open')) { closeCertPopover(); return; }
    popOpenCode = code;
    const row = state.rows.find((x) => x.code === code);
    const blks = assignableBlocks();
    const checksHtml = blks.length
      ? blks.map((b) => {
          const checked = blockCourseSet(b.id).has(code) ? ' checked' : '';
          return '<label class="cat-pop-item">' +
            '<input type="checkbox" data-pop-block="' + esc(b.id) + '" data-pop-code="' + esc(code) + '"' + checked + '>' +
            '<span class="cert-dot d-' + blockTone(b) + '"></span>' +
            '<span style="flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + esc(b.label) + (b.hidden ? ' (ซ่อน)' : '') + '</span>' +
          '</label>';
        }).join('')
      : '<div class="c-muted" style="padding:8px;">ยังไม่มีบล็อค Certify — กด "จัดการบล็อค" เพื่อเพิ่ม</div>';
    const curCat = row ? row.category : 'required';
    catPopover.innerHTML =
      '<div class="cat-pop-title mono">' + esc(code) + ' · กำหนด Certify</div>' +
      checksHtml +
      '<div class="cat-pop-foot">' +
        '<button class="btn btn-sm" data-pop-cat="' + esc(code) + '" type="button">กลุ่ม: ' + (curCat === 'required' ? 'ประจำรอบ ⇄' : 'ทั่วไป ⇄') + '</button>' +
        '<button class="btn btn-sm" data-pop-close="1" type="button">ปิด</button>' +
      '</div>';
    catPopover.classList.add('open');
    const rect = anchorEl.getBoundingClientRect();
    const popW = catPopover.offsetWidth || 240;
    const popH = catPopover.offsetHeight || 180;
    const left = Math.min(Math.max(8, rect.left), window.innerWidth - popW - 8);
    const top = (rect.bottom + popH + 10 > window.innerHeight) ? Math.max(8, rect.top - popH - 6) : (rect.bottom + 6);
    catPopover.style.left = left + 'px';
    catPopover.style.top = top + 'px';
  }
  catPopover.onchange = async (e) => {
    const cb = e.target.closest('[data-pop-block]');
    if (!cb) return;
    const blkId = cb.dataset.popBlock;
    const code = normCode(cb.dataset.popCode);
    const cur = blockCourseList(blkId).map((x) => normCode(x && x.code)).filter(Boolean);
    const set = new Set(cur);
    if (cb.checked) set.add(code); else set.delete(code);
    try {
      await saveCycleCourses(blkId, Array.from(set), (cb.checked ? 'เพิ่ม ' : 'นำ ') + code + (cb.checked ? ' เข้า ' : ' ออกจาก ') + blockLabel(blkId) + ' แล้ว');
    } catch (err) {
      cb.checked = !cb.checked;
      showToast('บันทึกไม่สำเร็จ: ' + (err && err.message ? err.message : 'Error'));
    }
  };
  catPopover.onclick = (e) => {
    if (e.target.closest('[data-pop-close]')) { closeCertPopover(); return; }
    const catBtn = e.target.closest('[data-pop-cat]');
    if (catBtn) {
      const code = catBtn.dataset.popCat;
      const cur = state.rows.find((x) => x.code === code);
      state.cats[code] = (cur && cur.category === 'required') ? 'general' : 'required';
      saveJson(K_CAT, state.cats);
      render();
      const nextCat = state.cats[code];
      catBtn.textContent = 'กลุ่ม: ' + (nextCat === 'required' ? 'ประจำรอบ ⇄' : 'ทั่วไป ⇄');
      showToast('อัปเดตกลุ่ม ' + code + ' แล้ว');
    }
  };
  document.addEventListener('click', (e) => {
    if (catPopover.classList.contains('open') && !catPopover.contains(e.target) && !e.target.closest('[data-cert-pop]')) {
      closeCertPopover();
    }
  });

  document.getElementById('tabsList').onclick = (e) => {
    const b = e.target.closest('[data-cat]');
    if (!b) return;
    state.catFilter = b.dataset.cat;
    state.confirmBarDelete = false;
    render();
  };
  document.querySelectorAll('[data-status]').forEach((b) => b.onclick = () => { state.statusFilter = b.dataset.status; render(); });
  document.getElementById('kpiStrip').onclick = (e) => {
    const b = e.target.closest('[data-kpi]');
    if (!b) return;
    const k = b.dataset.kpi || '';
    if (k.indexOf('blk:') === 0) {
      const blkId = k.slice(4);
      const blk = blockById(blkId);
      if (blk && blk.hidden) {
        showToast('บล็อค "' + blk.label + '" ถูกซ่อนอยู่ กด "จัดการบล็อค" เพื่อแสดง');
        return;
      }
      state.catFilter = blkId;
      state.statusFilter = 'all';
      state.confirmBarDelete = false;
    } else {
      state.statusFilter = (state.statusFilter === k ? 'all' : k);
    }
    render();
  };
  document.getElementById('searchInput').oninput = (e) => { state.search = e.target.value; render(); };
  document.getElementById('resetCatBtn').onclick = () => {
    state.cats = {}; saveJson(K_CAT, {}); render(); showToast('รีเซ็ตหมวดหมู่เรียบร้อยแล้ว');
  };

  // Keyboard shortcuts: "/" focuses search, Esc closes modals/popover or clears search
  document.addEventListener('keydown', (e) => {
    const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
    if (e.key === '/' && tag !== 'input' && tag !== 'textarea') {
      e.preventDefault();
      document.getElementById('searchInput').focus();
    } else if (e.key === 'Escape') {
      if (catPopover.classList.contains('open')) {
        closeCertPopover();
        return;
      }
      const openModals = document.querySelectorAll('.modal-bg.open');
      if (openModals.length) {
        openModals.forEach((m) => m.classList.remove('open'));
      } else if (document.activeElement === document.getElementById('searchInput') && state.search) {
        state.search = '';
        document.getElementById('searchInput').value = '';
        render();
      }
    }
  });

  // Back to top inside table scroll container
  const tableWrap = document.getElementById('tableWrap');
  const toTopBtn = document.getElementById('toTopBtn');
  tableWrap.addEventListener('scroll', () => {
    toTopBtn.classList.toggle('show', tableWrap.scrollTop > 260);
    if (catPopover.classList.contains('open')) closeCertPopover();
  });
  toTopBtn.onclick = () => tableWrap.scrollTo({ top: 0, behavior: 'smooth' });

  document.getElementById('tbody').onclick = async (e) => {
    const popBtn = e.target.closest('[data-cert-pop]');
    if (popBtn) {
      e.stopPropagation();
      openCertPopover(popBtn, popBtn.dataset.certPop);
      return;
    }
    const rmBtn = e.target.closest('[data-cycle-rm]');
    if (rmBtn) {
      if (!state.canEdit) { showToast('เฉพาะผู้ใช้ระดับ Admin, Editor หรือ User เท่านั้น'); return; }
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
    const hBtn = e.target.closest('[data-hist]');
    if (hBtn) openHistory(hBtn.dataset.hist);
  };

  document.getElementById('modalClose').onclick = () => document.getElementById('modalBg').classList.remove('open');
  document.getElementById('modalBg').onclick = (e) => { if (e.target.id === 'modalBg') e.target.classList.remove('open'); };

  document.getElementById('toggleAllCertBtn').onclick = () => {
    state.showAllCertBlocks = !state.showAllCertBlocks;
    render();
  };
  document.getElementById('syncCs2Btn').onclick = () => void syncCurrentToCs2();
  document.getElementById('submitCs2Btn').onclick = () => void submitCompletedToCs2();
  document.getElementById('manageBlocksBtn').onclick = () => openBlocksManager();
  document.getElementById('openPickerBtn').onclick = () => {
    const active = blockById(state.catFilter);
    openPicker(active && active.kind !== 'builtin_cat' ? active.id : '');
  };
  document.getElementById('openHistoryBtn').onclick = () => openRoundHistory();

  document.getElementById('blocksClose').onclick = () => document.getElementById('blocksBg').classList.remove('open');
  document.getElementById('blocksBg').onclick = (e) => { if (e.target.id === 'blocksBg') e.target.classList.remove('open'); };
  document.getElementById('bmCertChips').onclick = async (e) => {
    const btn = e.target.closest('[data-bm-add-cert]');
    if (!btn) return;
    const code = btn.dataset.bmAddCert;
    const id = makeCertBlockId(code);
    const existing = blockById(id);
    const next = existing
      ? state.blocks.map((b) => b.id === id ? Object.assign({}, b, { hidden: false }) : b)
      : state.blocks.concat([{ id, label: code, kind: 'certify', certifyCode: code, hidden: false }]);
    try {
      await saveBlocksConfig(next, 'เพิ่มบล็อค Certify "' + code + '" แล้ว');
    } catch (err) {
      showToast('เพิ่มบล็อคไม่สำเร็จ: ' + (err && err.message ? err.message : 'Error'));
    }
  };
  async function addCustomBlockFromInput() {
    const inp = document.getElementById('bmCustomInput');
    const label = inp.value.trim();
    if (!label) { showToast('กรุณากรอกชื่อ Certify หรือชื่อบล็อค'); inp.focus(); return; }
    const sysMatch = allSystemCertifyTypes().find((t) => String(t).toUpperCase() === label.toUpperCase());
    const id = sysMatch ? makeCertBlockId(sysMatch) : makeCustomBlockId(label);
    const existing = blockById(id);
    const next = existing
      ? state.blocks.map((b) => b.id === id ? Object.assign({}, b, { hidden: false }) : b)
      : state.blocks.concat([{
          id,
          label: sysMatch || label,
          kind: sysMatch ? 'certify' : 'cycle',
          certifyCode: sysMatch || '',
          hidden: false
        }]);
    try {
      await saveBlocksConfig(next, 'เพิ่มบล็อค "' + (sysMatch || label) + '" แล้ว');
      inp.value = '';
    } catch (err) {
      showToast('เพิ่มบล็อคไม่สำเร็จ: ' + (err && err.message ? err.message : 'Error'));
    }
  }
  document.getElementById('bmCustomAddBtn').onclick = () => addCustomBlockFromInput();
  document.getElementById('bmCustomInput').onkeydown = (e) => {
    if (e.key === 'Enter') { e.preventDefault(); addCustomBlockFromInput(); }
  };
  document.getElementById('bmRestoreBtn').onclick = async () => {
    try {
      await saveBlocksConfig(DEFAULT_BLOCKS.map((b) => Object.assign({}, b)), 'กู้คืนบล็อคเริ่มต้น (YEAR, AUTO) แล้ว');
    } catch (err) {
      showToast('กู้คืนไม่สำเร็จ: ' + (err && err.message ? err.message : 'Error'));
    }
  };
  document.getElementById('bmList').onclick = (e) => {
    const hideBtn = e.target.closest('[data-bm-hide]');
    if (hideBtn) { toggleBlockHidden(hideBtn.dataset.bmHide, true); return; }
    const showBtn = e.target.closest('[data-bm-show]');
    if (showBtn) { toggleBlockHidden(showBtn.dataset.bmShow, false); return; }
    const delBtn = e.target.closest('[data-bm-del]');
    if (delBtn) { state.confirmBlockDeleteId = delBtn.dataset.bmDel; renderBlocksManager(); return; }
    if (e.target.closest('[data-bm-del-cancel]')) { state.confirmBlockDeleteId = ''; renderBlocksManager(); return; }
    const delOk = e.target.closest('[data-bm-del-ok]');
    if (delOk) { deleteBlock(delOk.dataset.bmDelOk); return; }
  };

  document.getElementById('pickerClose').onclick = () => document.getElementById('pickerBg').classList.remove('open');
  document.getElementById('pickerCancel').onclick = () => document.getElementById('pickerBg').classList.remove('open');
  document.getElementById('pickerBg').onclick = (e) => { if (e.target.id === 'pickerBg') e.target.classList.remove('open'); };
  document.getElementById('pickerSwitch').onclick = (e) => {
    const btn = e.target.closest('[data-pick-block]');
    if (!btn) return;
    syncPickerSelectionFromPlan(btn.dataset.pickBlock);
    renderPicker();
  };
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
      const targetBlk = blockById(targetCycle);
      if (targetBlk && !targetBlk.hidden) state.catFilter = targetCycle;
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
    const set = blockCourseSet(cycle);
    const courses = state.rows.filter((r) => set.has(r.code)).map((r) => ({
      code: r.code, title: r.title, url: r.courseUrl,
      status: r.status, scorePercent: r.scorePercent, scoreRaw: r.scoreRaw, displayDate: r.displayDate
    }));
    const btn = document.getElementById('archiveSave');
    btn.disabled = true;
    try {
      const data = await apiCall('exam_plan_archive_round', {
        method: 'POST',
        body: { en: id.en, uid: id.uid, user: (state.companyEmp && state.companyEmp.name) || id.user, cycle, cycleLabel: blockLabel(cycle), roundLabel: label, note, courses }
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
  document.getElementById('roundHistAddBtn').onclick = () => openHistEditor(null);
  document.getElementById('roundHistFilters').onclick = (e) => {
    const btn = e.target.closest('[data-hfilter]');
    if (!btn) return;
    state.histFilter = btn.dataset.hfilter;
    renderRoundHistory();
  };
  document.getElementById('roundHistList').onclick = async (e) => {
    const tgl = e.target.closest('[data-htoggle]');
    if (tgl) {
      const hid = tgl.dataset.htoggle;
      if (state.expandedHist.has(hid)) state.expandedHist.delete(hid); else state.expandedHist.add(hid);
      renderRoundHistory();
      return;
    }
    const editBtn = e.target.closest('[data-hedit]');
    if (editBtn) {
      if (!state.canEdit) return;
      const hid = editBtn.dataset.hedit;
      const entry = ((state.plan && state.plan.history) || []).find((x) => x.id === hid);
      if (entry) openHistEditor(entry);
      return;
    }
    const useBtn = e.target.closest('[data-huse]');
    if (useBtn) {
      if (!state.canEdit) return;
      const hid = useBtn.dataset.huse;
      const entry = ((state.plan && state.plan.history) || []).find((x) => x.id === hid);
      if (!entry) return;
      try {
        await saveCycleCourses(entry.cycle, (entry.courses || []).map((c) => c.code), 'นำรายวิชาจาก "' + entry.roundLabel + '" มาใช้เรียบร้อยแล้ว');
        document.getElementById('roundHistBg').classList.remove('open');
        const targetBlk = blockById(entry.cycle);
        if (targetBlk && !targetBlk.hidden) state.catFilter = entry.cycle;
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
      const removedEntry = ((state.plan && state.plan.history) || []).find((x) => x.id === hid);
      const id = empIdentity();
      try {
        const data = await apiCall('exam_plan_history_delete', {
          method: 'POST',
          body: { en: id.en, uid: id.uid, historyId: hid }
        });
        if (removedEntry && removedEntry.signature) rememberDeletedAutoSig(removedEntry.signature);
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

  // History Edit / Add modal events
  document.getElementById('histEditClose').onclick = () => document.getElementById('histEditBg').classList.remove('open');
  document.getElementById('histEditCancel').onclick = () => document.getElementById('histEditBg').classList.remove('open');
  document.getElementById('histEditBg').onclick = (e) => { if (e.target.id === 'histEditBg') e.target.classList.remove('open'); };
  document.getElementById('histEditCycle').onchange = (e) => {
    if (!state.histEditId) {
      document.getElementById('histEditLabel').value = defaultRoundLabel(e.target.value);
    }
  };
  document.getElementById('histEditRows').onchange = (e) => {
    const el = e.target;
    const idx = parseInt(el.dataset.heIdx, 10);
    const field = el.dataset.heField;
    if (isNaN(idx) || !field || !state.histEditCourses[idx]) return;
    const row = state.histEditCourses[idx];
    row[field] = el.value;
    if (field === 'scoreRaw') {
      const p = parseGrade(el.value);
      row.scorePercent = p;
      if (p != null) {
        row.status = p >= PASSING_SCORE ? 'passed' : 'failed';
      }
    }
    renderHistEditRows();
  };
  document.getElementById('histEditRows').oninput = (e) => {
    const el = e.target;
    const idx = parseInt(el.dataset.heIdx, 10);
    const field = el.dataset.heField;
    if (isNaN(idx) || !field || !state.histEditCourses[idx]) return;
    state.histEditCourses[idx][field] = el.value;
    if (field === 'scoreRaw') {
      state.histEditCourses[idx].scorePercent = parseGrade(el.value);
    }
  };
  document.getElementById('histEditRows').onclick = (e) => {
    const btn = e.target.closest('[data-he-del]');
    if (!btn) return;
    const idx = parseInt(btn.dataset.heDel, 10);
    if (isNaN(idx)) return;
    state.histEditCourses.splice(idx, 1);
    renderHistEditRows();
  };
  document.getElementById('histAddCode').onchange = () => {
    const code = normCode(document.getElementById('histAddCode').value);
    const hit = (state.rows || []).find((r) => r.code === code);
    if (hit && !document.getElementById('histAddTitle').value.trim()) {
      document.getElementById('histAddTitle').value = hit.title || hit.code;
    }
  };
  document.getElementById('histAddCourseBtn').onclick = () => {
    const code = normCode(document.getElementById('histAddCode').value);
    if (!code) { showToast('กรุณากรอกรหัสวิชา'); document.getElementById('histAddCode').focus(); return; }
    if (state.histEditCourses.some((c) => normCode(c.code) === code)) {
      showToast('มีรหัสวิชา ' + code + ' อยู่ในรายการแล้ว');
      return;
    }
    const live = (state.rows || []).find((r) => r.code === code);
    const title = document.getElementById('histAddTitle').value.trim() || (live && live.title) || code;
    const st = document.getElementById('histAddStatus').value || 'passed';
    state.histEditCourses.push({
      code,
      title,
      url: (live && live.courseUrl) || '',
      status: st,
      scorePercent: (live && live.scorePercent != null) ? live.scorePercent : (st === 'passed' ? 100 : null),
      scoreRaw: (live && live.scoreRaw && live.scoreRaw !== '-') ? live.scoreRaw : (st === 'passed' ? '100%' : '-'),
      displayDate: (live && live.displayDate && live.displayDate !== '-') ? live.displayDate : '-'
    });
    document.getElementById('histAddCode').value = '';
    document.getElementById('histAddTitle').value = '';
    renderHistEditRows();
  };
  document.getElementById('histEditSave').onclick = async () => {
    const cycle = document.getElementById('histEditCycle').value;
    const roundLabel = document.getElementById('histEditLabel').value.trim();
    const note = document.getElementById('histEditNote').value.trim();
    if (!roundLabel) { showToast('กรุณาระบุชื่อรอบการสอบ'); return; }
    if (!state.histEditCourses.length) { showToast('ต้องมีรายวิชาอย่างน้อย 1 วิชา'); return; }
    const id = empIdentity();
    const btn = document.getElementById('histEditSave');
    btn.disabled = true;
    try {
      const payloadCourses = state.histEditCourses.map((c) => {
        const scoreRaw = String(c.scoreRaw || '-').trim() || '-';
        const pct = parseGrade(scoreRaw);
        return {
          code: normCode(c.code),
          title: String(c.title || c.code).trim(),
          url: String(c.url || ''),
          status: (c.status === 'passed' || c.status === 'failed') ? c.status : 'not_taken',
          scorePercent: pct != null ? pct : c.scorePercent,
          scoreRaw,
          displayDate: String(c.displayDate || '-').trim() || '-'
        };
      });
      const isEdit = !!state.histEditId;
      const data = await apiCall(isEdit ? 'exam_plan_history_update' : 'exam_plan_archive_round', {
        method: 'POST',
        body: isEdit
          ? { en: id.en, uid: id.uid, historyId: state.histEditId, cycle, cycleLabel: blockLabel(cycle), roundLabel, note, courses: payloadCourses }
          : { en: id.en, uid: id.uid, user: (state.companyEmp && state.companyEmp.name) || id.user, cycle, cycleLabel: blockLabel(cycle), roundLabel, note, courses: payloadCourses }
      });
      if (data && data.plan) state.plan = data.plan;
      document.getElementById('histEditBg').classList.remove('open');
      renderRoundHistory();
      render();
      showToast(isEdit ? ('แก้ไขประวัติ "' + roundLabel + '" แล้ว') : ('เพิ่มประวัติ "' + roundLabel + '" แล้ว'));
    } catch (err) {
      showToast('บันทึกไม่สำเร็จ: ' + (err && err.message ? err.message : 'Error'));
    } finally {
      btn.disabled = false;
    }
  };

  document.getElementById('csvBtn').onclick = () => {
    const blks = assignableBlocks().map((b) => ({ label: b.label, set: blockCourseSet(b.id) }));
    const ce = state.companyEmp;
    const head = ['EN','ชื่อพนักงาน','Dept','Group','Position','Supervisor','รหัสวิชา','ชื่อวิชา','หมวดหมู่','Certify / รอบสอบ','วันที่สอบล่าสุด','คะแนนล่าสุด (%)','คะแนนดิบ','จำนวนครั้ง','สถานะ (เกณฑ์ 100%)'];
    const lines = [head, ...state.rows.map((r) => [
      (ce && ce.en) || state.payload.en,
      (ce && ce.name) || state.payload.user,
      (ce && ce.dept) || '-',
      (ce && ce.group) || '-',
      (ce && ce.position) || '-',
      (ce && ce.supervisor) || '-',
      r.code, r.title, r.category === 'required' ? 'วิชาสอบประจำรอบ' : 'วิชาทั่วไป',
      blks.filter((b) => b.set.has(r.code)).map((b) => b.label).join(' / ') || '-',
      r.displayDate, r.scorePercent == null ? '-' : r.scorePercent, r.scoreRaw,
      r.attempts.length, r.status === 'passed' ? 'สอบผ่านแล้ว' : (r.status === 'failed' ? 'ไม่ผ่าน' : 'ยังไม่สอบ')
    ])].map((row) => row.map((v) => '"' + String(v == null ? '' : v).replace(/"/g, '""') + '"').join(','));
    const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'utl-exam-' + (state.payload.en && state.payload.en !== 'ไม่ระบุ' ? state.payload.en : (state.payload.uid || 'report')) + '.csv';
    a.click();
    showToast('ส่งออกไฟล์ CSV เรียบร้อยแล้ว');
  };

  document.getElementById('jsonBtn').onclick = async () => {
    const txt = JSON.stringify({
      employee: {
        en: (state.companyEmp && state.companyEmp.en) || state.payload.en,
        user: (state.companyEmp && state.companyEmp.name) || state.payload.user,
        thaiName: (state.companyEmp && state.companyEmp.thaiName) || '',
        uid: state.payload.uid,
        dept: (state.companyEmp && state.companyEmp.dept) || '',
        group: (state.companyEmp && state.companyEmp.group) || '',
        position: (state.companyEmp && state.companyEmp.position) || '',
        supervisor: (state.companyEmp && state.companyEmp.supervisor) || '',
        doh: (state.companyEmp && state.companyEmp.doh) || '',
        workingDetail: (state.companyEmp && state.companyEmp.workingDetail) || ''
      },
      passingScore: PASSING_SCORE,
      rule: 'latest_attempt_only',
      cyclePlans: state.plan.active,
      roundHistoryCount: (state.plan.history || []).length,
      courses: state.rows
    }, null, 2);
    try { await navigator.clipboard.writeText(txt); } catch {
      const ta = document.createElement('textarea'); ta.value = txt; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); ta.remove();
    }
    showToast('คัดลอก JSON เรียบร้อยแล้ว');
  };

  window.addEventListener('hashchange', () => {
    const next = hydrate(parseParams());
    if (next) {
      state.payload = next;
      triggerBannerAutoShow();
      loadCompanyEmployee(true);
      loadExamPlan(true);
      showToast('อัปเดตข้อมูลจาก Moodle แล้ว (' + next.exams.length + ' รายการผลสอบ)');
    }
  });

  // อัปเดตหน้า exam.php ที่เปิดค้างไว้ในแท็บอื่นทันที เมื่อมีแท็บ Moodle ส่งผลสอบใหม่หรือเมื่อ Admin เปลี่ยนชื่อเว็บเพจ
  window.addEventListener('storage', (ev) => {
    if (!ev) return;
    if (ev.key === 'cs2_site_titles_v1' && ev.newValue) {
      try {
        const parsed = JSON.parse(ev.newValue);
        if (parsed && typeof parsed === 'object') {
          if (typeof parsed.examTitle === 'string' && parsed.examTitle.trim()) {
            const nextExamTitle = parsed.examTitle.trim();
            document.title = nextExamTitle;
            const brandEl = document.getElementById('examBrandTitle');
            if (brandEl) brandEl.textContent = nextExamTitle;
          }
          if (typeof parsed.mainTitle === 'string' && parsed.mainTitle.trim()) {
            const nextMainTitle = parsed.mainTitle.trim();
            const topRowEl = document.getElementById('examBrandTopRow');
            if (topRowEl) {
              const m = nextMainTitle.match(/^(.+?)\s+(v?\d+(?:\.\d+)*)(?:\s+(ULTRA|PRO|PLUS|MAX|BETA))?$/i);
              topRowEl.textContent = '';
              const nSpan = document.createElement('span');
              nSpan.className = 'brand-main-name';
              if (m) {
                nSpan.textContent = m[1].trim();
                topRowEl.appendChild(nSpan);
                const vSpan = document.createElement('span');
                vSpan.className = 'brand-main-ver';
                vSpan.textContent = m[2].trim();
                topRowEl.appendChild(vSpan);
                if (m[3]) {
                  const bSpan = document.createElement('span');
                  bSpan.className = 'brand-ultra-badge';
                  bSpan.textContent = m[3].trim().toUpperCase();
                  topRowEl.appendChild(bSpan);
                }
              } else {
                nSpan.textContent = nextMainTitle;
                topRowEl.appendChild(nSpan);
              }
            }
            MAIN_SITE_TITLE = nextMainTitle;
            document.querySelectorAll('[data-cs2-main-title="1"]').forEach((node) => { node.textContent = nextMainTitle; });
            const loginBrandEl = document.getElementById('examLoginBrandName');
            if (loginBrandEl) loginBrandEl.textContent = nextMainTitle;
            const homeLink = document.getElementById('examBrandHomeLink');
            if (homeLink) homeLink.title = 'ไปที่หน้า Expiring Certifications (' + nextMainTitle + ')';
            const logoImg = document.getElementById('brandLogoImg');
            if (logoImg) logoImg.alt = nextMainTitle;
            render();
          }
        }
      } catch (e) {}
      return;
    }
    if (ev.key === K_THEME && (ev.newValue === 'dark' || ev.newValue === 'light')) {
      const nextDark = ev.newValue === 'dark';
      if (state.dark !== nextDark) {
        state.dark = nextDark;
        render();
      }
      return;
    }
    if (ev.key !== K_EXAMS || !state.payload) return;
    const realUid = state.payload.uid && state.payload.uid !== '-';
    const uidKey = realUid ? state.payload.uid : state.payload.user;
    if (!uidKey) return;
    const examsCache = loadJson(K_EXAMS, {});
    const updatedList = examsCache[uidKey];
    if (!Array.isArray(updatedList)) return;
    state.payload = {
      ...state.payload,
      exams: updatedList,
      syncedAt: new Date().toISOString(),
      source: 'moodle_url'
    };
    render();
    showToast('อัปเดตผลสอบล่าสุดจาก Moodle อัตโนมัติแล้ว');
  });

  // GPU-composited mouse-driven spotlight & semiconductor IC sheen (rAF + smooth lerp)
  function initExamMotion() {
    const root = document.documentElement;
    const reducedMq = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
    const coarseMq = window.matchMedia ? window.matchMedia('(pointer: coarse)') : null;
    const fineMq = window.matchMedia ? window.matchMedia('(pointer: fine)') : null;

    const isMotionBlocked = () => {
      const reduced = reducedMq ? reducedMq.matches : false;
      const touchOnly = coarseMq ? (coarseMq.matches && !(fineMq && fineMq.matches)) : (('ontouchstart' in window) && navigator.maxTouchPoints > 0);
      return reduced || touchOnly;
    };

    let rafId = 0;
    let active = false;
    let curMx = window.innerWidth * 0.5;
    let curMy = Math.min(window.innerHeight * 0.25, 220);
    let tgtMx = curMx;
    let tgtMy = curMy;
    let curTx = 0;
    let curTy = 0;
    let tgtTx = 0;
    let tgtTy = 0;
    let curSpot = 0;
    let tgtSpot = 0;
    let curHeroGlow = 0;
    let tgtHeroGlow = 0;
    let heroX = 50;
    let heroY = 50;
    let heroTgtX = 50;
    let heroTgtY = 50;

    const LERP = 0.095;
    const EPS = 0.0012;

    const resetVars = () => {
      root.style.setProperty('--tx', '0');
      root.style.setProperty('--ty', '0');
      root.style.setProperty('--spot-alpha', '0');
      const hero = document.getElementById('heroWrap');
      if (hero) hero.style.setProperty('--hero-glow', '0');
    };

    const tick = () => {
      rafId = 0;
      if (!active) return;

      curMx += (tgtMx - curMx) * LERP;
      curMy += (tgtMy - curMy) * LERP;
      curTx += (tgtTx - curTx) * LERP;
      curTy += (tgtTy - curTy) * LERP;
      curSpot += (tgtSpot - curSpot) * 0.11;
      curHeroGlow += (tgtHeroGlow - curHeroGlow) * 0.12;
      heroX += (heroTgtX - heroX) * 0.14;
      heroY += (heroTgtY - heroY) * 0.14;

      root.style.setProperty('--mx', curMx.toFixed(1) + 'px');
      root.style.setProperty('--my', curMy.toFixed(1) + 'px');
      root.style.setProperty('--tx', curTx.toFixed(4));
      root.style.setProperty('--ty', curTy.toFixed(4));
      root.style.setProperty('--spot-alpha', curSpot.toFixed(3));

      const hero = document.getElementById('heroWrap');
      if (hero) {
        hero.style.setProperty('--hero-mx', heroX.toFixed(1) + '%');
        hero.style.setProperty('--hero-my', heroY.toFixed(1) + '%');
        hero.style.setProperty('--hero-glow', curHeroGlow.toFixed(3));
      }

      const settled =
        Math.abs(tgtMx - curMx) < 0.35 &&
        Math.abs(tgtMy - curMy) < 0.35 &&
        Math.abs(tgtTx - curTx) < EPS &&
        Math.abs(tgtTy - curTy) < EPS &&
        Math.abs(tgtSpot - curSpot) < EPS &&
        Math.abs(tgtHeroGlow - curHeroGlow) < EPS &&
        Math.abs(heroTgtX - heroX) < 0.15 &&
        Math.abs(heroTgtY - heroY) < 0.15;

      if (!settled) {
        rafId = window.requestAnimationFrame(tick);
      }
    };

    const schedule = () => {
      if (!active || rafId) return;
      rafId = window.requestAnimationFrame(tick);
    };

    const onPointerMove = (e) => {
      if (!active) return;
      if (e.pointerType && e.pointerType !== 'mouse' && e.pointerType !== 'pen') return;
      const modalOpen = Boolean(document.querySelector('.modal-bg.open'));
      const vw = Math.max(window.innerWidth, 1);
      const vh = Math.max(window.innerHeight, 1);
      tgtMx = e.clientX;
      tgtMy = e.clientY;
      tgtTx = Math.max(-1, Math.min(1, (e.clientX / vw) * 2 - 1));
      tgtTy = Math.max(-1, Math.min(1, (e.clientY / vh) * 2 - 1));
      tgtSpot = modalOpen ? 0.25 : 1;

      const hero = document.getElementById('heroWrap');
      if (hero && !modalOpen) {
        const rect = hero.getBoundingClientRect();
        const pad = 120;
        const nearHero =
          e.clientX >= rect.left - pad &&
          e.clientX <= rect.right + pad &&
          e.clientY >= rect.top - pad &&
          e.clientY <= rect.bottom + pad;
        if (nearHero && rect.width > 0 && rect.height > 0) {
          heroTgtX = Math.max(-15, Math.min(115, ((e.clientX - rect.left) / rect.width) * 100));
          heroTgtY = Math.max(-15, Math.min(115, ((e.clientY - rect.top) / rect.height) * 100));
          tgtHeroGlow = 1;
        } else {
          tgtHeroGlow = 0;
        }
      } else {
        tgtHeroGlow = 0;
      }
      schedule();
    };

    const onPointerLeave = () => {
      if (!active) return;
      tgtTx = 0;
      tgtTy = 0;
      tgtSpot = 0;
      tgtHeroGlow = 0;
      schedule();
    };

    const syncMotionAvailability = () => {
      if (isMotionBlocked()) {
        active = false;
        if (rafId) {
          window.cancelAnimationFrame(rafId);
          rafId = 0;
        }
        root.classList.add('exam-motion-off');
        resetVars();
      } else {
        root.classList.remove('exam-motion-off');
        active = true;
      }
    };

    syncMotionAvailability();
    window.addEventListener('pointermove', onPointerMove, { passive: true });
    document.addEventListener('mouseleave', onPointerLeave, { passive: true });
    window.addEventListener('blur', onPointerLeave, { passive: true });
    if (reducedMq && reducedMq.addEventListener) {
      reducedMq.addEventListener('change', syncMotionAvailability);
    }
    if (coarseMq && coarseMq.addEventListener) {
      coarseMq.addEventListener('change', syncMotionAvailability);
    }
  }

  initExamMotion();
  render();
  if (state.payload.source === 'moodle_url') scheduleBannerAutoHide(4500);
  loadCurrentUser();
  loadCompanyEmployee(true);
  loadExamPlan(true);
})();
</script>
</body>
</html>