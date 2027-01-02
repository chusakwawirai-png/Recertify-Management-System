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
  /* Semiconductor Dark Palette */
  --bg-deep: #060b16;
  --bg-mid: #0a1426;
  --bg-elev: rgba(15, 25, 44, 0.84);
  --surface-glass: rgba(15, 26, 46, 0.82);
  --surface-glass-2: rgba(11, 20, 36, 0.9);
  --surface-input: rgba(12, 23, 42, 0.76);
  --surface-input-focus: rgba(10, 21, 40, 0.94);

  /* Text Tokens (High-Contrast Dark Optical Compensation) */
  --text: #f1f5f9;
  --text-strong: #ffffff;
  --text-2: #cbd5e1;
  --muted: #8ea1bc;

  /* Borders & Hairlines */
  --border: rgba(125, 211, 252, 0.18);
  --border-strong: rgba(148, 163, 184, 0.28);
  --hairline: rgba(148, 163, 184, 0.14);

  /* Brand & Semantic Accents */
  --cyan: #22d3ee;
  --cyan-bright: #67e8f9;
  --cyan-soft: rgba(34, 211, 238, 0.14);
  --cyan-border: rgba(56, 189, 248, 0.44);
  --sky: #38bdf8;
  --indigo: #6366f1;
  --violet: #a855f7;
  --emerald: #34d399;
  --emerald-soft: rgba(16, 185, 129, 0.15);
  --emerald-border: rgba(52, 211, 153, 0.36);
  --amber: #fbbf24;
  --amber-soft: rgba(245, 158, 11, 0.14);
  --amber-border: rgba(251, 191, 36, 0.36);
  --rose: #e11d48;
  --rose-bright: #f43f5e;
  --rose-soft: rgba(244, 63, 94, 0.16);
  --rose-border: rgba(251, 113, 133, 0.4);
  --rose-text: #fda4af;

  /* Geometry & Motion */
  --radius-xl: 20px;
  --radius-lg: 14px;
  --radius-md: 11px;
  --radius-sm: 8px;
  --ease: cubic-bezier(0.16, 1, 0.3, 1);

  /* Dynamic Motion Variables (updated by cleaner.js via rAF lerp) */
  --mx: 50vw;
  --my: 40vh;
  --tx: 0;
  --ty: 0;
  --spot-alpha: 0;
}

* { box-sizing: border-box; }
html, body { margin: 0; padding: 0; }
html { background-color: var(--bg-deep); color-scheme: dark; }

body {
  position: relative;
  font-family: "Plus Jakarta Sans", "IBM Plex Sans Thai", "Leelawadee UI", "Segoe UI", sans-serif;
  background-color: var(--bg-deep);
  background-image:
    radial-gradient(900px 620px at 84% 16%, rgba(14, 165, 233, 0.16), transparent 62%),
    radial-gradient(760px 560px at 14% 84%, rgba(56, 189, 248, 0.1), transparent 64%),
    radial-gradient(640px 440px at 78% 82%, rgba(99, 102, 241, 0.11), transparent 62%),
    linear-gradient(180deg, #070d1a 0%, #091326 52%, #060b16 100%);
  color: var(--text);
  font-size: 13.5px;
  line-height: 1.5;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  overflow-x: hidden;
  -webkit-font-smoothing: antialiased;
}
.mono {
  font-family: "IBM Plex Mono", ui-monospace, SFMono-Regular, Consolas, monospace;
  font-variant-numeric: tabular-nums;
}
body.is-viewer .viewer-hidden { display: none !important; }

/* =========================================================================
   Multi-Layer Semiconductor / Wafer Parallax Backdrop (GPU-Composited)
   ========================================================================= */
.ic-backdrop {
  position: fixed;
  inset: 0;
  z-index: 0;
  pointer-events: none;
  overflow: hidden;
  contain: strict;
}

.ic-layer {
  position: absolute;
  inset: -24px;
  will-change: transform;
}

.ic-layer-far {
  transform: translate3d(calc(var(--tx) * -6px), calc(var(--ty) * -6px), 0);
}
.ic-layer-mid {
  transform: translate3d(calc(var(--tx) * -10px), calc(var(--ty) * -10px), 0);
}
.ic-layer-near {
  transform: translate3d(calc(var(--tx) * -14px), calc(var(--ty) * -14px), 0);
}

.ic-svg {
  width: 100%;
  height: 100%;
  display: block;
}

/* Soft Cursor Spotlight Aura */
.cursor-spotlight {
  position: fixed;
  inset: 0;
  z-index: 1;
  pointer-events: none;
  opacity: var(--spot-alpha);
  background: radial-gradient(
    560px circle at var(--mx) var(--my),
    rgba(34, 211, 238, 0.14) 0%,
    rgba(56, 189, 248, 0.06) 34%,
    rgba(139, 92, 246, 0.03) 56%,
    transparent 74%
  );
  transition: opacity 0.35s var(--ease);
  will-change: opacity;
}

/* Subtle trace energy pulse animations (compositor opacity/dash) */
@keyframes icPulse {
  0%, 100% { opacity: 0.35; }
  50% { opacity: 0.95; }
}
@keyframes icAmberPulse {
  0%, 100% { opacity: 0.4; }
  50% { opacity: 1; }
}
.ic-node-cyan {
  animation: icPulse 4.2s ease-in-out infinite;
}
.ic-node-cyan.d2 { animation-delay: -1.6s; }
.ic-node-cyan.d3 { animation-delay: -2.9s; }
.ic-node-amber {
  animation: icAmberPulse 3.6s ease-in-out infinite;
}
.ic-node-amber.d2 { animation-delay: -1.8s; }

/* =========================================================================
   Minimal Top Header (Strictly Left-Aligned Emblem + Title + Subtitle)
   ========================================================================= */
header {
  position: sticky;
  top: 0;
  z-index: 30;
  background: linear-gradient(180deg, rgba(7, 13, 27, 0.92) 0%, rgba(9, 17, 34, 0.82) 100%);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  color: var(--text-strong);
  padding: 10px 24px;
  border-bottom: 1px solid rgba(56, 189, 248, 0.18);
  box-shadow: 0 8px 28px -12px rgba(2, 6, 23, 0.72);
}
header::after {
  content: "";
  position: absolute;
  left: 0;
  right: 0;
  bottom: -1px;
  height: 1px;
  background: linear-gradient(
    90deg,
    rgba(34, 211, 238, 0.75) 0%,
    rgba(56, 189, 248, 0.45) 38%,
    rgba(139, 92, 246, 0.35) 68%,
    rgba(34, 211, 238, 0.12) 100%
  );
  pointer-events: none;
}
.header-inner {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 14px;
}
.brand {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 12px;
  min-width: 0;
}
.brand-mark {
  position: relative;
  width: 38px;
  height: 38px;
  border-radius: 50%;
  flex-shrink: 0;
  overflow: hidden;
  background: radial-gradient(circle at 35% 30%, rgba(34, 211, 238, 0.25), rgba(10, 18, 34, 0.92));
  border: 1.5px solid rgba(56, 189, 248, 0.55);
  box-shadow: 0 0 16px rgba(34, 211, 238, 0.28), inset 0 0 8px rgba(56, 189, 248, 0.2);
  display: grid;
  place-items: center;
  color: #e0f2fe;
  font-weight: 800;
  font-size: 15px;
  text-decoration: none;
  transition: transform 0.2s var(--ease), border-color 0.2s var(--ease), box-shadow 0.2s var(--ease);
}
.brand-mark:hover {
  transform: scale(1.06);
  border-color: var(--cyan-bright);
  box-shadow: 0 0 22px rgba(34, 211, 238, 0.45);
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

/* =========================================================================
   Main Centered Stage
   ========================================================================= */
main {
  position: relative;
  z-index: 10;
  flex: 1;
  width: 100%;
  max-width: 616px;
  margin: 0 auto;
  padding: 20px 18px 28px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 12px;
}

/* Toast Notification */
.toast-bar {
  position: fixed;
  top: 72px;
  right: 22px;
  z-index: 80;
  max-width: min(440px, calc(100vw - 32px));
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 11px 15px;
  border-radius: var(--radius-md);
  background: rgba(15, 26, 46, 0.96);
  backdrop-filter: blur(14px);
  border: 1px solid var(--amber-border);
  color: #fde68a;
  font-size: 12.5px;
  font-weight: 600;
  box-shadow: 0 18px 36px -12px rgba(2, 6, 23, 0.78);
  opacity: 0;
  transform: translateY(-10px);
  pointer-events: none;
  transition: opacity 0.2s var(--ease), transform 0.2s var(--ease);
}
.toast-bar.show { opacity: 1; transform: translateY(0); pointer-events: auto; }
.toast-bar.is-ok {
  background: rgba(6, 36, 32, 0.95);
  border-color: var(--emerald-border);
  color: #6ee7b7;
}
.toast-bar.is-err {
  background: rgba(45, 11, 24, 0.96);
  border-color: var(--rose-border);
  color: #fda4af;
}
.toast-bar.is-info {
  background: rgba(10, 28, 48, 0.96);
  border-color: var(--cyan-border);
  color: #bae6fd;
}

/* Contextual Notice Bars */
.notice-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 11px 15px;
  border-radius: var(--radius-lg);
  background: rgba(34, 24, 12, 0.84);
  backdrop-filter: blur(12px);
  border: 1px solid rgba(251, 191, 36, 0.34);
  color: #fde68a;
  font-size: 12px;
  box-shadow: 0 12px 28px -14px rgba(2, 6, 23, 0.7);
}
.notice-bar code {
  background: rgba(251, 191, 36, 0.14);
  color: #fef3c7;
  padding: 1px 5px;
  border-radius: 4px;
  font-family: "IBM Plex Mono", monospace;
}
.notice-close {
  border: none;
  background: transparent;
  color: inherit;
  font-size: 18px;
  line-height: 1;
  cursor: pointer;
  padding: 0 4px;
  opacity: 0.75;
  flex-shrink: 0;
  transition: opacity 0.15s var(--ease);
}
.notice-close:hover { opacity: 1; }

/* =========================================================================
   Glassmorphic Semiconductor Console Shell (3D Tilt + Border Sheen)
   ========================================================================= */
.console-stage {
  perspective: 1200px;
}

.console-shell {
  position: relative;
  border-radius: var(--radius-xl);
  background: linear-gradient(
    165deg,
    rgba(19, 32, 54, 0.82) 0%,
    rgba(11, 20, 38, 0.9) 55%,
    rgba(14, 23, 42, 0.88) 100%
  );
  backdrop-filter: blur(22px) saturate(140%);
  -webkit-backdrop-filter: blur(22px) saturate(140%);
  border: 1px solid rgba(56, 189, 248, 0.3);
  box-shadow:
    0 28px 64px -18px rgba(2, 6, 23, 0.86),
    0 0 0 1px rgba(15, 23, 42, 0.65),
    0 0 38px -14px rgba(34, 211, 238, 0.24),
    0 12px 42px -18px rgba(168, 85, 247, 0.2),
    inset 0 1px 0 rgba(186, 230, 253, 0.24);
  overflow: hidden;
  --rx: 0deg;
  --ry: 0deg;
  --card-mx: 50%;
  --card-my: 20%;
  --card-glow: 0;
  transform: rotateX(var(--rx)) rotateY(var(--ry));
  transform-style: flat;
  will-change: transform;
}

/* Specular radial surface sheen following cursor inside the card */
.console-shell::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: inherit;
  pointer-events: none;
  z-index: 1;
  background: radial-gradient(
    420px circle at var(--card-mx) var(--card-my),
    rgba(56, 189, 248, 0.11) 0%,
    rgba(168, 85, 247, 0.04) 40%,
    transparent 70%
  );
  opacity: var(--card-glow);
  transition: opacity 0.26s var(--ease);
}

/* Dynamic glowing border sheen masked strictly to the 1.5px perimeter */
.console-shell::after {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: inherit;
  padding: 1.5px;
  pointer-events: none;
  z-index: 2;
  background:
    radial-gradient(
      280px circle at var(--card-mx) var(--card-my),
      rgba(103, 232, 249, 0.95) 0%,
      rgba(168, 85, 247, 0.55) 45%,
      transparent 75%
    );
  -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  -webkit-mask-composite: xor;
  mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  mask-composite: exclude;
  opacity: calc(0.28 + var(--card-glow) * 0.72);
  transition: opacity 0.26s var(--ease);
}

/* Corner illuminated hardware accents */
.shell-corner {
  position: absolute;
  width: 24px;
  height: 24px;
  pointer-events: none;
  z-index: 3;
}
.shell-corner.tl {
  top: 0; left: 0;
  border-top: 2px solid rgba(56, 189, 248, 0.9);
  border-left: 2px solid rgba(56, 189, 248, 0.9);
  border-top-left-radius: var(--radius-xl);
  filter: drop-shadow(0 0 6px rgba(34, 211, 238, 0.65));
}
.shell-corner.tr {
  top: 0; right: 0;
  border-top: 2px solid rgba(34, 211, 238, 0.88);
  border-right: 2px solid rgba(34, 211, 238, 0.88);
  border-top-right-radius: var(--radius-xl);
  filter: drop-shadow(0 0 6px rgba(34, 211, 238, 0.65));
}
.shell-corner.bl {
  bottom: 0; left: 0;
  border-bottom: 2px solid rgba(56, 189, 248, 0.8);
  border-left: 2px solid rgba(56, 189, 248, 0.8);
  border-bottom-left-radius: var(--radius-xl);
  filter: drop-shadow(0 0 6px rgba(34, 211, 238, 0.55));
}
.shell-corner.br {
  bottom: 0; right: 0;
  border-bottom: 2px solid rgba(192, 132, 252, 0.88);
  border-right: 2px solid rgba(192, 132, 252, 0.88);
  border-bottom-right-radius: var(--radius-xl);
  filter: drop-shadow(0 0 6px rgba(168, 85, 247, 0.6));
}

/* =========================================================================
   Section 1: Employee Identity & Detailed Dossier
   ========================================================================= */
.emp-section {
  position: relative;
  z-index: 2;
  padding: 20px 22px 15px;
  background: linear-gradient(180deg, rgba(24, 39, 64, 0.48) 0%, rgba(13, 23, 41, 0.14) 100%);
  border-bottom: 1px solid var(--hairline);
}

/* Faint microchip graphic etched softly into the upper-right of the employee header */
.emp-chip-motif {
  position: absolute;
  top: 10px;
  right: 16px;
  width: 118px;
  height: 76px;
  pointer-events: none;
  opacity: 0.34;
  z-index: 0;
}

.emp-hero {
  position: relative;
  z-index: 1;
  display: flex;
  align-items: center;
  gap: 15px;
}

.emp-avatar {
  position: relative;
  width: 56px;
  height: 56px;
  border-radius: 50%;
  overflow: hidden;
  background: radial-gradient(circle at 32% 28%, rgba(79, 70, 229, 0.52) 0%, rgba(18, 30, 56, 0.94) 74%);
  border: 2px solid rgba(99, 102, 241, 0.68);
  color: #e0e7ff;
  font-weight: 800;
  font-size: 22px;
  display: grid;
  place-items: center;
  flex-shrink: 0;
  box-shadow:
    0 0 0 4px rgba(56, 189, 248, 0.12),
    0 0 22px rgba(99, 102, 241, 0.36);
  transition: transform 0.2s var(--ease), border-color 0.2s var(--ease), box-shadow 0.2s var(--ease);
}
.emp-section.has-emp .emp-avatar {
  border-color: var(--cyan);
  box-shadow:
    0 0 0 4px rgba(34, 211, 238, 0.16),
    0 0 24px rgba(34, 211, 238, 0.34);
}
.emp-avatar:hover { transform: scale(1.04); }
.emp-avatar img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: top center;
  display: block;
}

.emp-identity {
  min-width: 0;
  flex: 1;
}
.emp-name {
  font-size: 17px;
  font-weight: 800;
  letter-spacing: -0.01em;
  color: var(--text-strong);
  line-height: 1.25;
  text-wrap: balance;
  word-break: break-word;
}
.emp-thainame {
  font-size: 12.5px;
  font-weight: 600;
  color: var(--text-2);
  margin-top: 2px;
}
.emp-meta-line {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 2px 10px;
  font-size: 12px;
  color: var(--muted);
  margin-top: 4px;
}
.emp-meta-line b {
  color: var(--text);
  font-weight: 700;
}
.meta-sep { opacity: 0.4; }

.emp-recert-line {
  margin-top: 4px;
  font-size: 11.5px;
  font-weight: 600;
  color: var(--text-2);
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 2px 7px;
}
.emp-recert-line .st-ok { color: var(--emerald); font-weight: 700; }
.emp-recert-line .st-warn { color: var(--amber); font-weight: 700; }
.emp-recert-line .st-bad { color: var(--rose-text); font-weight: 700; }

/* Rich Employee Specification Grid */
.emp-details-grid {
  position: relative;
  z-index: 1;
  margin-top: 13px;
  padding-top: 12px;
  border-top: 1px solid var(--hairline);
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px 14px;
  animation: fadeSlideIn 0.2s var(--ease);
}
.emp-detail-item {
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: 2px;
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
  color: var(--text-strong);
  line-height: 1.3;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.emp-detail-val.wrap {
  white-space: normal;
  line-height: 1.38;
}
.emp-detail-val.st-ok { color: var(--emerald); }
.emp-detail-val.st-warn { color: var(--amber); }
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
  position: relative;
  z-index: 1;
  margin-top: 13px;
  padding-top: 11px;
  border-top: 1px solid var(--hairline);
  font-size: 12px;
  color: #b4c4da;
  line-height: 1.45;
}

/* Skeleton Loader for Employee Lookup */
.skel-line {
  display: block;
  height: 11px;
  border-radius: 5px;
  background: linear-gradient(
    90deg,
    rgba(30, 48, 78, 0.7) 25%,
    rgba(56, 189, 248, 0.16) 50%,
    rgba(30, 48, 78, 0.7) 75%
  );
  background-size: 200% 100%;
  animation: shimmer 1.25s ease-in-out infinite;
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
  45% { transform: scale(1.04); }
  100% { transform: scale(1); }
}
.just-filled { animation: popPulse 0.2s var(--ease); }

/* =========================================================================
   Section 2: Vertical 3-Step Deletion Form
   ========================================================================= */
.form-section {
  position: relative;
  z-index: 2;
  padding: 18px 22px 22px;
}

.form-head {
  margin-bottom: 14px;
}
.form-title {
  margin: 0;
  font-size: 15.5px;
  font-weight: 800;
  letter-spacing: -0.01em;
  color: var(--text-strong);
  text-wrap: balance;
}
.form-sub {
  margin: 3px 0 0;
  font-size: 12px;
  color: var(--muted);
  line-height: 1.45;
}

.step-stack {
  position: relative;
  display: flex;
  flex-direction: column;
  gap: 13px;
}

.step-row {
  position: relative;
  display: grid;
  grid-template-columns: 28px 1fr;
  gap: 12px;
  align-items: start;
}
.step-row:not(:last-child)::after {
  content: "";
  position: absolute;
  left: 13px;
  top: 30px;
  bottom: -12px;
  width: 2px;
  background: linear-gradient(180deg, rgba(56, 189, 248, 0.34), rgba(148, 163, 184, 0.14));
  transition: background 0.2s var(--ease);
}
.step-row.is-done:not(:last-child)::after {
  background: linear-gradient(180deg, var(--cyan) 0%, rgba(56, 189, 248, 0.45) 100%);
  box-shadow: 0 0 8px rgba(34, 211, 238, 0.4);
}

.step-node {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  border: 1.5px solid rgba(103, 232, 249, 0.45);
  background: rgba(13, 26, 48, 0.92);
  color: #bae6fd;
  font-family: "IBM Plex Mono", monospace;
  font-size: 12px;
  font-weight: 700;
  display: grid;
  place-items: center;
  margin-top: 1px;
  position: relative;
  z-index: 1;
  box-shadow: 0 0 12px rgba(34, 211, 238, 0.14);
  transition: transform 0.18s var(--ease), background 0.18s var(--ease), border-color 0.18s var(--ease), color 0.18s var(--ease), box-shadow 0.18s var(--ease);
}
.step-row:focus-within .step-node {
  border-color: var(--cyan-bright);
  color: var(--text-strong);
  background: rgba(14, 116, 144, 0.45);
  box-shadow: 0 0 16px rgba(34, 211, 238, 0.45);
  transform: scale(1.06);
}
.step-row.is-done .step-node {
  border-color: var(--cyan-bright);
  background: linear-gradient(135deg, #06b6d4 0%, #0284c7 100%);
  color: #ffffff;
  box-shadow: 0 0 14px rgba(34, 211, 238, 0.48);
}

.field {
  display: flex;
  flex-direction: column;
  gap: 5px;
  min-width: 0;
}
.field-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
}
.field label {
  font-size: 12.5px;
  font-weight: 700;
  color: var(--text);
  letter-spacing: 0.005em;
}
.inline-link {
  font-size: 11.5px;
  font-weight: 700;
  color: var(--cyan-bright);
  text-decoration: none;
  white-space: nowrap;
  transition: opacity 0.15s var(--ease), color 0.15s var(--ease);
}
.inline-link:hover {
  text-decoration: underline;
  color: #ffffff;
}

.inline-text-btn {
  border: none;
  background: transparent;
  color: var(--cyan-bright);
  font-family: inherit;
  font-size: 11.5px;
  font-weight: 700;
  cursor: pointer;
  padding: 2px 6px;
  border-radius: 6px;
  white-space: nowrap;
  text-decoration: underline;
  text-underline-offset: 3px;
  text-decoration-color: rgba(103, 232, 249, 0.45);
  transition: background 0.15s var(--ease), color 0.15s var(--ease);
}
.inline-text-btn:hover {
  background: rgba(34, 211, 238, 0.14);
  color: #ffffff;
}
.inline-text-btn:focus-visible {
  outline: 2px solid var(--cyan);
  outline-offset: 2px;
}

/* Input With Optional Trailing Search Icon */
.input-wrap {
  position: relative;
  display: flex;
  align-items: center;
}
.input-wrap .input-icon {
  position: absolute;
  right: 12px;
  width: 16px;
  height: 16px;
  color: #7dd3fc;
  opacity: 0.72;
  pointer-events: none;
  transition: opacity 0.16s var(--ease), color 0.16s var(--ease);
}
.input-wrap:focus-within .input-icon {
  opacity: 1;
  color: var(--cyan-bright);
}
.input-wrap input {
  padding-right: 38px !important;
}

.field input[type="text"],
.field input[type="password"] {
  width: 100%;
  min-height: 41px;
  padding: 8px 13px;
  border-radius: var(--radius-md);
  border: 1px solid rgba(148, 163, 184, 0.28);
  background: var(--surface-input);
  color: var(--text-strong);
  font-family: inherit;
  font-size: 13.5px;
  font-weight: 600;
  outline: none;
  box-shadow: inset 0 1px 2px rgba(2, 6, 23, 0.42);
  transition: border-color 0.18s var(--ease), box-shadow 0.18s var(--ease), background 0.18s var(--ease);
}
.field input::placeholder {
  color: #7f93b0;
  font-weight: 500;
}
.field input:hover {
  border-color: rgba(56, 189, 248, 0.48);
  background: rgba(15, 28, 49, 0.86);
}
.field input:focus {
  border-color: var(--cyan);
  background: var(--surface-input-focus);
  box-shadow:
    0 0 0 3px rgba(34, 211, 238, 0.18),
    0 0 18px -2px rgba(34, 211, 238, 0.24),
    inset 0 1px 2px rgba(2, 6, 23, 0.5);
}

.field-hint {
  font-size: 11.5px;
  color: var(--muted);
  line-height: 1.38;
  min-height: 16px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.field-hint.is-ok { color: var(--emerald); font-weight: 600; }
.field-hint.is-warn { color: var(--amber); font-weight: 600; }

/* Monogram Keycap Initials Inputs */
.initials-pair {
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  align-items: center;
  gap: 10px;
}
.initial-box {
  position: relative;
}
.initial-box input {
  text-align: center;
  font-size: 15.5px !important;
  font-weight: 700 !important;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  min-height: 41px !important;
}
.initials-slash {
  font-size: 16px;
  font-weight: 600;
  color: rgba(148, 163, 184, 0.65);
  user-select: none;
}

/* Tactile Option Toggle Switch */
.option-row {
  margin-top: 15px;
  padding-top: 14px;
  border-top: 1px solid var(--hairline);
}
.switch-label {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  cursor: pointer;
  user-select: none;
}
.switch-copy {
  display: flex;
  flex-direction: column;
  gap: 2px;
  min-width: 0;
}
.switch-title {
  font-size: 12.5px;
  font-weight: 700;
  color: var(--text-strong);
}
.switch-desc {
  font-size: 11.5px;
  color: var(--muted);
}
.switch-ctrl {
  position: relative;
  width: 46px;
  height: 25px;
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
  background: rgba(51, 65, 85, 0.85);
  border: 1px solid rgba(148, 163, 184, 0.25);
  transition: background 0.18s var(--ease), border-color 0.18s var(--ease), box-shadow 0.18s var(--ease);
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
  box-shadow: 0 2px 6px rgba(2, 6, 23, 0.45);
  transition: transform 0.18s var(--ease);
}
.switch-ctrl input:checked + .switch-track {
  background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%);
  border-color: rgba(251, 113, 133, 0.65);
  box-shadow: 0 0 14px rgba(244, 63, 94, 0.45);
}
.switch-ctrl input:checked + .switch-track::after {
  transform: translateX(20px);
}
.switch-ctrl input:focus-visible + .switch-track {
  outline: 2px solid var(--cyan);
  outline-offset: 2px;
}

/* =========================================================================
   Primary Action Bar (Reset + Crimson Circuit CTA with Delicate Sheen)
   ========================================================================= */
.action-bar {
  margin-top: 15px;
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 10px;
  align-items: stretch;
}

.btn {
  position: relative;
  overflow: hidden;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  min-height: 43px;
  padding: 9px 16px;
  border-radius: var(--radius-md);
  border: 1px solid rgba(148, 163, 184, 0.3);
  background: rgba(21, 34, 56, 0.85);
  color: var(--text);
  font-family: inherit;
  font-size: 13px;
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  white-space: nowrap;
  transition: transform 0.16s var(--ease), border-color 0.16s var(--ease), background 0.16s var(--ease), color 0.16s var(--ease), box-shadow 0.16s var(--ease);
}
.btn:hover:not(:disabled) {
  border-color: rgba(56, 189, 248, 0.56);
  background: rgba(28, 46, 74, 0.94);
  color: var(--text-strong);
  box-shadow: 0 6px 18px -6px rgba(34, 211, 238, 0.28);
  transform: translateY(-1px);
}
.btn:active:not(:disabled) { transform: scale(0.985); }
.btn:focus-visible { outline: 2px solid var(--cyan); outline-offset: 2px; }
.btn:disabled { opacity: 0.48; cursor: not-allowed; transform: none; }
.btn.sm { min-height: 36px; padding: 6px 13px; font-size: 12px; }
.btn.primary {
  background: linear-gradient(135deg, #0284c7 0%, #4f46e5 100%);
  border-color: rgba(56, 189, 248, 0.5);
  color: #ffffff;
}
.btn.primary:hover:not(:disabled) {
  background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);
  border-color: rgba(125, 211, 252, 0.72);
  color: #ffffff;
}

.btn.cta-delete {
  background:
    linear-gradient(135deg, rgba(225, 29, 72, 0.92) 0%, rgba(190, 18, 60, 0.96) 52%, rgba(159, 18, 57, 0.96) 100%);
  border: 1px solid rgba(251, 113, 133, 0.62);
  color: #ffffff;
  font-size: 13.5px;
  font-weight: 700;
  letter-spacing: 0.01em;
  box-shadow:
    0 12px 26px -10px rgba(225, 29, 72, 0.65),
    0 0 18px -4px rgba(244, 63, 94, 0.34),
    inset 0 1px 0 rgba(255, 228, 230, 0.3);
  padding: 10px 20px;
  min-width: 0;
}
/* Subtle etched IC trace geometry inside primary CTA */
.btn.cta-delete::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(90deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px),
    linear-gradient(180deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
  background-size: 28px 14px;
  opacity: 0.55;
  pointer-events: none;
}
/* Delicate micro-sheen sweep on hover (never distorts hitbox or text) */
.btn.cta-delete::after {
  content: "";
  position: absolute;
  top: 0;
  bottom: 0;
  left: 0;
  width: 55%;
  background: linear-gradient(
    108deg,
    transparent 15%,
    rgba(255, 255, 255, 0.24) 50%,
    transparent 85%
  );
  transform: translate3d(-150%, 0, 0);
  transition: transform 0.6s var(--ease);
  pointer-events: none;
}
.btn.cta-delete:hover:not(:disabled) {
  background:
    linear-gradient(135deg, rgba(244, 63, 94, 0.96) 0%, rgba(225, 29, 72, 0.98) 54%, rgba(190, 18, 60, 0.98) 100%);
  border-color: rgba(253, 164, 175, 0.85);
  color: #ffffff;
  box-shadow:
    0 14px 30px -10px rgba(244, 63, 94, 0.78),
    0 0 24px -2px rgba(244, 63, 94, 0.45),
    inset 0 1px 0 rgba(255, 241, 242, 0.42);
  transform: translateY(-1px);
}
.btn.cta-delete:hover:not(:disabled)::after {
  transform: translate3d(260%, 0, 0);
}
.btn.cta-delete > * {
  position: relative;
  z-index: 1;
}
.cta-label-text {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* =========================================================================
   Dark Glassmorphic Auth Modal
   ========================================================================= */
.modal-backdrop {
  position: fixed;
  inset: 0;
  z-index: 60;
  background: rgba(2, 6, 23, 0.74);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  display: none;
  align-items: center;
  justify-content: center;
  padding: 16px;
}
.modal-backdrop.open { display: flex; }
.modal-card {
  width: min(440px, 96vw);
  background: linear-gradient(165deg, rgba(17, 29, 51, 0.96) 0%, rgba(10, 18, 34, 0.98) 100%);
  border: 1px solid rgba(56, 189, 248, 0.34);
  border-radius: var(--radius-xl);
  box-shadow: 0 28px 64px -14px rgba(2, 6, 23, 0.9), 0 0 30px -12px rgba(34, 211, 238, 0.25);
  overflow: hidden;
  color: var(--text);
}
.modal-head {
  padding: 15px 20px;
  border-bottom: 1px solid var(--hairline);
  background: rgba(15, 26, 46, 0.85);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}
.modal-head h3 {
  margin: 0;
  font-size: 15px;
  font-weight: 800;
  color: var(--text-strong);
}
.modal-body {
  padding: 18px 20px;
  display: flex;
  flex-direction: column;
  gap: 13px;
  font-size: 13px;
}
.modal-foot {
  padding: 13px 20px;
  border-top: 1px solid var(--hairline);
  background: rgba(8, 15, 29, 0.86);
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 8px;
}

/* =========================================================================
   Responsive & Reduced Motion / Touch Guardrails
   ========================================================================= */
@media (max-width: 640px) {
  header { padding: 9px 14px; }
  .brand-main-name { font-size: 15px; }
  .brand-main-ver { font-size: 14.5px; }
  .brand-title { font-size: 11px; }
  .brand-org-sep,
  .brand-org { display: none; }
  main { padding: 14px 12px 28px; justify-content: flex-start; }
  .emp-section, .form-section { padding: 16px; }
  .emp-chip-motif { opacity: 0.18; }
  .emp-details-grid { grid-template-columns: 1fr; gap: 9px; }
  .action-bar { grid-template-columns: 1fr; }
}

@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.001ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.001ms !important;
  }
  .ic-layer,
  .console-shell {
    transform: none !important;
  }
  .cursor-spotlight {
    display: none !important;
  }
}

html.ic-motion-off .ic-layer,
html.ic-motion-off .console-shell {
  transform: none !important;
}
html.ic-motion-off .cursor-spotlight {
  display: none !important;
}
</style>
</head>
<body class="is-viewer">

<!-- Multi-layer Semiconductor / Wafer / IC Parallax Background -->
<div class="ic-backdrop" aria-hidden="true">
  <!-- Far Layer: Silicon Wafers & Subtle Die Grid (max 6px travel) -->
  <div class="ic-layer ic-layer-far">
    <svg class="ic-svg" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" fill="none">
      <defs>
        <pattern id="waferDieGrid" width="22" height="22" patternUnits="userSpaceOnUse">
          <path d="M22 0H0V22" stroke="#38bdf8" stroke-opacity="0.16" stroke-width="0.75"/>
        </pattern>
        <radialGradient id="waferGradR" cx="50%" cy="50%" r="50%">
          <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.16"/>
          <stop offset="68%" stop-color="#0ea5e9" stop-opacity="0.06"/>
          <stop offset="100%" stop-color="#060b16" stop-opacity="0"/>
        </radialGradient>
        <radialGradient id="waferGradL" cx="50%" cy="50%" r="50%">
          <stop offset="0%" stop-color="#6366f1" stop-opacity="0.14"/>
          <stop offset="65%" stop-color="#0ea5e9" stop-opacity="0.05"/>
          <stop offset="100%" stop-color="#060b16" stop-opacity="0"/>
        </radialGradient>
        <clipPath id="waferClipR">
          <circle cx="1185" cy="405" r="228"/>
        </clipPath>
        <clipPath id="waferClipL">
          <circle cx="435" cy="705" r="215"/>
        </clipPath>
      </defs>

      <!-- Subtle architectural horizontal header/canvas gridlines -->
      <path d="M0 124 H1600 M0 786 H1600" stroke="#38bdf8" stroke-opacity="0.05" stroke-width="1"/>

      <!-- Right Silicon Wafer -->
      <g>
        <circle cx="1185" cy="405" r="236" fill="url(#waferGradR)"/>
        <circle cx="1185" cy="405" r="228" fill="#081426" fill-opacity="0.58" stroke="#38bdf8" stroke-opacity="0.22" stroke-width="1.2"/>
        <rect x="955" y="175" width="460" height="460" fill="url(#waferDieGrid)" clip-path="url(#waferClipR)"/>
        <circle cx="1185" cy="405" r="208" stroke="#7dd3fc" stroke-opacity="0.14" stroke-width="1" stroke-dasharray="6 8"/>
      </g>

      <!-- Bottom-Left Silicon Wafer -->
      <g>
        <circle cx="435" cy="705" r="224" fill="url(#waferGradL)"/>
        <circle cx="435" cy="705" r="215" fill="#081325" fill-opacity="0.56" stroke="#38bdf8" stroke-opacity="0.2" stroke-width="1.2"/>
        <rect x="215" y="485" width="440" height="440" fill="url(#waferDieGrid)" clip-path="url(#waferClipL)"/>
        <circle cx="435" cy="705" r="190" stroke="#a5b4fc" stroke-opacity="0.12" stroke-width="1" stroke-dasharray="5 9"/>
      </g>
    </svg>
  </div>

  <!-- Mid Layer: Isometric IC Packages & Primary PCB Bus Traces (max 10px travel) -->
  <div class="ic-layer ic-layer-mid">
    <svg class="ic-svg" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" fill="none">
      <defs>
        <linearGradient id="icChipFill" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#173459" stop-opacity="0.88"/>
          <stop offset="100%" stop-color="#0b172c" stop-opacity="0.92"/>
        </linearGradient>
        <linearGradient id="icChipStroke" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#67e8f9" stop-opacity="0.85"/>
          <stop offset="60%" stop-color="#38bdf8" stop-opacity="0.38"/>
          <stop offset="100%" stop-color="#818cf8" stop-opacity="0.55"/>
        </linearGradient>
        <filter id="icSoftGlow" x="-40%" y="-40%" width="180%" height="180%">
          <feGaussianBlur stdDeviation="7" result="blur"/>
          <feMerge>
            <feMergeNode in="blur"/>
            <feMergeNode in="SourceGraphic"/>
          </feMerge>
        </filter>
      </defs>

      <!-- Upper-Right PCB Trace Bus -->
      <g stroke="#38bdf8" stroke-opacity="0.28" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round">
        <path d="M1230 228 H1340 L1382 186 V96"/>
        <path d="M1215 248 H1365 L1412 201 H1590"/>
        <path d="M1388 300 H1488 L1532 256 H1600"/>
        <path d="M1426 244 L1476 194 H1585"/>
        <path d="M1340 278 L1292 326 H1198"/>
        <path d="M1374 316 L1432 374 H1575"/>
        <path d="M1284 148 V204 L1320 240"/>
        <path d="M1308 110 V176 L1352 220"/>
      </g>

      <!-- Upper-Right Isometric IC Package -->
      <g transform="translate(1424 236) rotate(45)" filter="url(#icSoftGlow)">
        <rect x="-46" y="-46" width="92" height="92" rx="12" fill="url(#icChipFill)" stroke="url(#icChipStroke)" stroke-width="1.8"/>
        <rect x="-32" y="-32" width="64" height="64" rx="7" fill="#0d223e" fill-opacity="0.7" stroke="#38bdf8" stroke-opacity="0.34" stroke-width="1"/>
      </g>

      <!-- Lower-Left PCB Trace Bus -->
      <g stroke="#38bdf8" stroke-opacity="0.26" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round">
        <path d="M18 612 H112 L162 662 V740"/>
        <path d="M12 652 H96 L146 702"/>
        <path d="M210 788 L266 732 H346 L388 690"/>
        <path d="M242 820 L312 750 H412"/>
        <path d="M142 848 V782 L182 742"/>
        <path d="M62 850 L122 790 H164"/>
        <path d="M268 620 V688 L234 722"/>
      </g>

      <!-- Lower-Left Isometric IC Package -->
      <g transform="translate(168 784) rotate(45)" filter="url(#icSoftGlow)">
        <rect x="-42" y="-42" width="84" height="84" rx="11" fill="url(#icChipFill)" stroke="url(#icChipStroke)" stroke-width="1.6"/>
        <rect x="-27" y="-27" width="54" height="54" rx="6" fill="#0d223e" fill-opacity="0.7" stroke="#67e8f9" stroke-opacity="0.3" stroke-width="1"/>
      </g>
    </svg>
  </div>

  <!-- Near Layer: Glowing Cyan & Amber Circuit Nodes & Precision Traces (max 14px travel) -->
  <div class="ic-layer ic-layer-near">
    <svg class="ic-svg" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" fill="none">
      <defs>
        <filter id="nodeGlowCyan" x="-120%" y="-120%" width="340%" height="340%">
          <feGaussianBlur stdDeviation="4.5" result="b"/>
          <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
        </filter>
        <filter id="nodeGlowAmber" x="-120%" y="-120%" width="340%" height="340%">
          <feGaussianBlur stdDeviation="4.5" result="b"/>
          <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
        </filter>
      </defs>

      <!-- Crisp bright secondary trace highlights -->
      <g stroke="#67e8f9" stroke-opacity="0.42" stroke-width="1.4" stroke-linecap="round">
        <path d="M1230 228 H1295"/>
        <path d="M1486 300 H1556"/>
        <path d="M242 820 L292 770"/>
        <path d="M92 652 L138 698"/>
      </g>
      <g stroke="#fbbf24" stroke-opacity="0.38" stroke-width="1.25" stroke-linecap="round">
        <path d="M1476 194 H1532"/>
        <path d="M1432 374 H1492"/>
        <path d="M210 788 L244 754"/>
        <path d="M112 612 L144 644"/>
      </g>

      <!-- Glowing Cyan Circuit Nodes -->
      <g filter="url(#nodeGlowCyan)">
        <circle class="ic-node-cyan" cx="1230" cy="228" r="3.6" fill="#67e8f9"/>
        <circle class="ic-node-cyan d2" cx="1382" cy="186" r="3.2" fill="#22d3ee"/>
        <circle class="ic-node-cyan d3" cx="1488" cy="300" r="3.8" fill="#67e8f9"/>
        <circle class="ic-node-cyan" cx="1340" cy="278" r="3" fill="#38bdf8"/>
        <circle class="ic-node-cyan d2" cx="1198" cy="326" r="3.2" fill="#67e8f9"/>
        <circle class="ic-node-cyan d3" cx="112" cy="612" r="3.5" fill="#67e8f9"/>
        <circle class="ic-node-cyan" cx="266" cy="732" r="3.6" fill="#22d3ee"/>
        <circle class="ic-node-cyan d2" cx="388" cy="690" r="3.2" fill="#67e8f9"/>
        <circle class="ic-node-cyan d3" cx="142" cy="848" r="3.2" fill="#38bdf8"/>
      </g>

      <!-- Glowing Amber/Gold Semiconductor Vias -->
      <g filter="url(#nodeGlowAmber)">
        <circle class="ic-node-amber" cx="1476" cy="194" r="3.4" fill="#fbbf24"/>
        <circle class="ic-node-amber d2" cx="1432" cy="374" r="3.2" fill="#f59e0b"/>
        <circle class="ic-node-amber" cx="1308" cy="176" r="2.8" fill="#fcd34d"/>
        <circle class="ic-node-amber d2" cx="210" cy="788" r="3.5" fill="#fbbf24"/>
        <circle class="ic-node-amber" cx="268" cy="688" r="3.1" fill="#f59e0b"/>
        <circle class="ic-node-amber d2" cx="96" cy="652" r="2.9" fill="#fcd34d"/>
      </g>
    </svg>
  </div>
</div>

<!-- Soft Radial Cursor Spotlight Aura -->
<div class="cursor-spotlight" aria-hidden="true"></div>

<!-- Strictly Minimal Top Header (Left Emblem + Title + Portal Tag Only) -->
<header>
  <div class="header-inner">
    <div class="brand">
      <a class="brand-mark" id="backLogoLink" href="../index.php?page=expire#expire" title="ไปที่หน้า Expiring Certifications">
        <img src="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" alt="TECH TRAINER" referrerpolicy="no-referrer" onerror="this.style.display='none';this.parentNode.textContent='U';">
      </a>
      <div class="brand-copy">
        <div id="cleanerBrandTopRow" class="brand-top-row"><?php echo cs2_render_brand_top_row_html($main_site_title, 'brand-'); ?></div>
        <div id="cleanerBrandTitle" class="brand-title"><?php echo htmlspecialchars($cleaner_site_title, ENT_QUOTES); ?></div>
      </div>
      <span class="brand-org-sep" aria-hidden="true"></span>
      <div class="brand-org">UTAC THAI LIMITED |<br>TECH TRAINER PORTAL</div>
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

  <!-- Unified Glassmorphic Vertical Command Console -->
  <div class="console-stage">
    <div id="consoleShell" class="console-shell">
      <span class="shell-corner tl" aria-hidden="true"></span>
      <span class="shell-corner tr" aria-hidden="true"></span>
      <span class="shell-corner bl" aria-hidden="true"></span>
      <span class="shell-corner br" aria-hidden="true"></span>

      <!-- Top Section: Employee Profile & Detailed Dossier -->
      <section id="empProfileSection" class="emp-section" aria-label="รายละเอียดพนักงาน">
        <!-- Subtle etched IC chip graphic in upper-right -->
        <svg class="emp-chip-motif" viewBox="0 0 120 78" fill="none" aria-hidden="true">
          <g stroke="#38bdf8" stroke-opacity="0.55" stroke-width="1">
            <rect x="64" y="18" width="28" height="28" rx="4" fill="#0f2544" fill-opacity="0.55"/>
            <rect x="70" y="24" width="16" height="16" rx="2" stroke-opacity="0.7"/>
            <path d="M70 18V8 M76 18V8 M82 18V8 M88 18V8"/>
            <path d="M70 46V56 M76 46V56 M82 46V56 M88 46V56"/>
            <path d="M64 24H44 L36 16 H14 M64 32H48 M64 40H52 L44 48 H24"/>
            <path d="M92 24H106 M92 32H112 M92 40H106"/>
          </g>
          <circle cx="14" cy="16" r="2" fill="#67e8f9"/>
          <circle cx="24" cy="48" r="2" fill="#67e8f9"/>
        </svg>

        <div class="emp-hero">
          <div class="emp-avatar" id="empAvatar">
            <span id="empAvatarInitial">U</span>
            <img id="empAvatarImg" alt="รูปพนักงาน" referrerpolicy="no-referrer" style="display:none;">
          </div>
          <div class="emp-identity">
            <div class="emp-name" id="empDisplayName">ยังไม่ได้ระบุพนักงาน</div>
            <div class="emp-thainame" id="empThaiName" style="display:none;"></div>
            <div class="emp-meta-line">
              <span>EN: <b class="mono" id="empEnLabel">-</b></span>
              <span>UID: <b class="mono" id="empUidLabel">-</b></span>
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
              <div class="input-wrap">
                <input type="text" id="empEnInput" class="mono" placeholder="พิมพ์ EN เช่น 435866, 346230" autocomplete="off">
                <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="11" cy="11" r="7"/>
                  <path d="m20 20-3.5-3.5"/>
                </svg>
              </div>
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
        var topRowEl = document.getElementById('cleanerBrandTopRow');
        if (topRowEl) {
          var m = nextMainTitle.match(/^(.+?)\s+(v?\d+(?:\.\d+)*)(?:\s+(ULTRA|PRO|PLUS|MAX|BETA))?$/i);
          topRowEl.textContent = '';
          var nSpan = document.createElement('span');
          nSpan.className = 'brand-main-name';
          if (m) {
            nSpan.textContent = m[1].trim();
            topRowEl.appendChild(nSpan);
            var vSpan = document.createElement('span');
            vSpan.className = 'brand-main-ver';
            vSpan.textContent = m[2].trim();
            topRowEl.appendChild(vSpan);
            if (m[3]) {
              var bSpan = document.createElement('span');
              bSpan.className = 'brand-ultra-badge';
              bSpan.textContent = m[3].trim().toUpperCase();
              topRowEl.appendChild(bSpan);
            }
          } else {
            nSpan.textContent = nextMainTitle;
            topRowEl.appendChild(nSpan);
          }
        }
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
