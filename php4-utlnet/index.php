<?php
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-cache, no-store, must-revalidate');
$default_logo_url = 'https://i.pinimg.com/1200x/aa/0f/2b/aa0f2bd873a441d87e92e4c408031307.jpg';
$logo_file_path = dirname(__FILE__) . '/data/logo.php';
$logo_url = file_exists($logo_file_path) ? ('api.php?action=logo&v=' . @filemtime($logo_file_path)) : $default_logo_url;
require_once dirname(__FILE__) . '/site_titles_helper.php';
$site_titles = cs2_load_site_titles(dirname(__FILE__));
$main_site_title = $site_titles['mainTitle'];
$main_site_subtitle = $site_titles['mainSubtitle'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></title>
    <meta name="description" content="Local-server employee certification and expiration tracking system (<?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?>)." />
    <link id="appFavicon" rel="icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" />
    <link id="appShortcutIcon" rel="shortcut icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" />
    <link rel="apple-touch-icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" />
    <script>
        (function () {
            try {
                var activeUser = localStorage.getItem('cs2_portal_theme_active_user');
                var saved = activeUser ? localStorage.getItem('cs2_portal_theme_u_' + activeUser) : '';
                var theme = (saved === 'dark' || saved === 'light') ? saved : 'light';
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
    <style>
* {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8fafc;
            color: #334155;
            line-height: 1.6;
        }

        .login-container {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            overflow: hidden;
            background: radial-gradient(ellipse at 20% 20%, #101d3b 0%, #091124 52%, #050914 100%);
            perspective: 1200px;
            isolation: isolate;
        }

        .login-parallax-layer {
            position: absolute;
            inset: -5.5%;
            pointer-events: none;
            will-change: transform;
            transform: translate3d(0, 0, 0);
        }

        .login-layer-far {
            z-index: 0;
        }

        .login-bg-factory {
            position: absolute;
            inset: 0;
            background-image: url('login-bg-factory.jpg');
            background-size: cover;
            background-position: center 46%;
            background-repeat: no-repeat;
            filter: saturate(1.06) contrast(1.04) brightness(0.92);
            transform: scale(1.03);
        }

        .login-layer-mid {
            z-index: 1;
        }

        .login-mid-wafer {
            position: absolute;
            inset: 0;
            background-image: url('login-bg-factory.jpg');
            background-size: cover;
            background-position: center 46%;
            background-repeat: no-repeat;
            filter: saturate(1.14) contrast(1.08) brightness(0.98);
            -webkit-mask-image: linear-gradient(to bottom, transparent 0%, transparent 46%, rgba(0, 0, 0, 0.52) 58%, #000 72%, #000 100%);
            mask-image: linear-gradient(to bottom, transparent 0%, transparent 46%, rgba(0, 0, 0, 0.52) 58%, #000 72%, #000 100%);
            transform: scale(1.045);
        }

        .login-bg-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(56, 189, 248, 0.065) 1px, transparent 1px),
                linear-gradient(90deg, rgba(139, 92, 246, 0.065) 1px, transparent 1px);
            background-size: 52px 52px;
            -webkit-mask-image: radial-gradient(ellipse 80% 72% at 50% 52%, #000 18%, transparent 100%);
            mask-image: radial-gradient(ellipse 80% 72% at 50% 52%, #000 18%, transparent 100%);
            pointer-events: none;
            opacity: 0.72;
        }

        .login-aurora {
            position: absolute;
            border-radius: 50%;
            filter: blur(92px);
            opacity: 0.26;
            pointer-events: none;
            will-change: transform;
            mix-blend-mode: screen;
        }

        .login-aurora.orb-1 {
            width: 460px;
            height: 460px;
            top: -120px;
            left: -100px;
            background: radial-gradient(circle, #06b6d4 0%, #2563eb 60%, transparent 80%);
            animation: loginOrbDrift1 16s ease-in-out infinite alternate;
        }

        .login-aurora.orb-2 {
            width: 500px;
            height: 500px;
            bottom: -140px;
            right: -110px;
            background: radial-gradient(circle, #ec4899 0%, #7c3aed 58%, transparent 80%);
            animation: loginOrbDrift2 19s ease-in-out infinite alternate;
        }

        .login-aurora.orb-3 {
            width: 340px;
            height: 340px;
            top: 40%;
            left: 55%;
            background: radial-gradient(circle, #38bdf8 0%, #6366f1 62%, transparent 80%);
            opacity: 0.18;
            animation: loginOrbDrift3 14s ease-in-out infinite alternate;
        }

        @keyframes loginOrbDrift1 {
            0% { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(70px, 50px, 0) scale(1.1); }
        }

        @keyframes loginOrbDrift2 {
            0% { transform: translate3d(0, 0, 0) scale(1.04); }
            100% { transform: translate3d(-68px, -55px, 0) scale(0.95); }
        }

        @keyframes loginOrbDrift3 {
            0% { transform: translate3d(-40%, -50%, 0) scale(0.92); }
            100% { transform: translate3d(-22%, -36%, 0) scale(1.12); }
        }

        .login-layer-near {
            z-index: 2;
        }

        .login-circuit-canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
            pointer-events: none;
            opacity: 0.92;
        }

        .login-particles {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .login-particle {
            position: absolute;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: rgba(125, 211, 252, 0.72);
            box-shadow: 0 0 12px rgba(56, 189, 248, 0.85);
            animation: loginParticleFloat linear infinite;
        }

        .login-particle.p1 { left: 12%; top: 82%; width: 5px; height: 5px; animation-duration: 13s; animation-delay: 0s; }
        .login-particle.p2 { left: 26%; top: 92%; width: 3px; height: 3px; animation-duration: 17s; animation-delay: -4s; background: rgba(232, 121, 249, 0.75); box-shadow: 0 0 12px rgba(232, 121, 249, 0.85); }
        .login-particle.p3 { left: 42%; top: 88%; width: 4px; height: 4px; animation-duration: 15s; animation-delay: -8s; }
        .login-particle.p4 { left: 68%; top: 95%; width: 5px; height: 5px; animation-duration: 19s; animation-delay: -2s; background: rgba(129, 140, 248, 0.78); box-shadow: 0 0 12px rgba(129, 140, 248, 0.9); }
        .login-particle.p5 { left: 84%; top: 86%; width: 3px; height: 3px; animation-duration: 14s; animation-delay: -6s; }
        .login-particle.p6 { left: 91%; top: 72%; width: 4px; height: 4px; animation-duration: 16s; animation-delay: -10s; background: rgba(244, 114, 182, 0.72); box-shadow: 0 0 12px rgba(244, 114, 182, 0.8); }

        @keyframes loginParticleFloat {
            0% { transform: translate3d(0, 0, 0) scale(0.8); opacity: 0; }
            15% { opacity: 0.78; }
            85% { opacity: 0.58; }
            100% { transform: translate3d(0, -95vh, 0) scale(1.2); opacity: 0; }
        }

        .login-bg-vignette {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 3;
            background:
                radial-gradient(ellipse 68% 72% at 50% 48%, rgba(6, 12, 28, 0.16) 0%, rgba(5, 10, 24, 0.44) 64%, rgba(3, 7, 18, 0.74) 100%);
        }

        .login-viewport-spotlight {
            position: absolute;
            top: 0;
            left: 0;
            width: 680px;
            height: 680px;
            margin-left: -340px;
            margin-top: -340px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 4;
            background: radial-gradient(
                circle at center,
                rgba(34, 211, 238, 0.16) 0%,
                rgba(99, 102, 241, 0.11) 34%,
                rgba(168, 85, 247, 0.05) 56%,
                transparent 72%
            );
            mix-blend-mode: screen;
            opacity: 0;
            will-change: transform, opacity;
            transform: translate3d(-999px, -999px, 0);
            transition: opacity 0.4s ease;
        }

        .login-viewport-spotlight.is-visible {
            opacity: 1;
        }

        .login-card {
            position: relative;
            z-index: 5;
            background: rgba(12, 20, 38, 0.76);
            -webkit-backdrop-filter: blur(22px) saturate(135%);
            backdrop-filter: blur(22px) saturate(135%);
            padding: 2.35rem 2.15rem 2.1rem;
            border-radius: 26px;
            border: 1px solid rgba(148, 163, 184, 0.22);
            box-shadow:
                0 32px 70px -16px rgba(2, 6, 23, 0.85),
                0 0 0 1px rgba(56, 189, 248, 0.09) inset,
                0 1px 0 rgba(255, 255, 255, 0.16) inset;
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            transform-style: preserve-3d;
            will-change: transform;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease, border-color 0.3s ease;
            animation: loginCardRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .login-card.is-motion-active {
            transition: box-shadow 0.3s ease, border-color 0.3s ease;
        }

        @keyframes loginCardRise {
            from { opacity: 0; transform: translate3d(0, 22px, 0) scale(0.96); }
            to { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }

        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 10%;
            right: 10%;
            height: 2px;
            background: linear-gradient(
                90deg,
                transparent 0%,
                rgba(34, 211, 238, 0.85) calc(var(--sheen-x, 50%) - 18%),
                rgba(129, 140, 248, 0.95) var(--sheen-x, 50%),
                rgba(236, 72, 153, 0.82) calc(var(--sheen-x, 50%) + 18%),
                transparent 100%
            );
            opacity: 0.92;
            pointer-events: none;
            z-index: 3;
        }

        .login-card-border-sheen {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1.5px;
            background: radial-gradient(
                280px circle at var(--sheen-x, 50%) var(--sheen-y, 0%),
                rgba(56, 189, 248, 0.95) 0%,
                rgba(129, 140, 248, 0.62) 34%,
                rgba(236, 72, 153, 0.38) 58%,
                transparent 80%
            );
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            opacity: var(--sheen-opacity, 0.35);
            transition: opacity 0.3s ease;
            pointer-events: none;
            z-index: 3;
        }

        .login-card-spotlight {
            position: absolute;
            inset: 0;
            background: radial-gradient(
                340px circle at var(--spot-x, 50%) var(--spot-y, 20%),
                rgba(56, 189, 248, 0.14) 0%,
                rgba(139, 92, 246, 0.07) 38%,
                transparent 66%
            );
            opacity: var(--spot-opacity, 0);
            transition: opacity 0.35s ease;
            pointer-events: none;
            z-index: 0;
        }

        .login-card:hover .login-card-spotlight {
            opacity: 1;
        }

        .login-card > *:not(.login-card-spotlight):not(.login-card-border-sheen) {
            position: relative;
            z-index: 1;
        }

        .login-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.75rem;
            text-align: center;
        }

        .login-logo-stage {
            position: relative;
            width: 162px;
            height: 162px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.15rem;
        }

        .login-logo-glow {
            position: absolute;
            inset: -10px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, #06b6d4, #3b82f6, #8b5cf6, #ec4899, #06b6d4);
            filter: blur(18px);
            opacity: 0.45;
            animation: loginRingSpin 8s linear infinite, loginGlowPulse 4s ease-in-out infinite alternate;
            pointer-events: none;
        }

        .login-logo-ring {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            padding: 3px;
            background: conic-gradient(from 0deg, #22d3ee, #3b82f6, #a855f7, #ec4899, #22d3ee);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            animation: loginRingSpin 6.5s linear infinite;
            pointer-events: none;
        }

        .login-logo-orbit {
            position: absolute;
            inset: -11px;
            border-radius: 50%;
            border: 1px dashed rgba(125, 211, 252, 0.34);
            animation: loginRingSpinReverse 18s linear infinite;
            pointer-events: none;
        }

        @keyframes loginRingSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes loginRingSpinReverse {
            from { transform: rotate(360deg); }
            to { transform: rotate(0deg); }
        }

        @keyframes loginGlowPulse {
            from { opacity: 0.34; transform: scale(0.96); }
            to { opacity: 0.58; transform: scale(1.04); }
        }

        .login-logo-stage img.app-logo-img {
            position: relative;
            z-index: 1;
            width: 146px;
            height: 146px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(15, 23, 42, 0.9);
            box-shadow: 0 12px 30px rgba(2, 6, 23, 0.65);
            transition: transform 0.35s cubic-bezier(0.34, 1.35, 0.64, 1);
        }

        .login-card:hover .login-logo-stage img.app-logo-img {
            transform: scale(1.04);
        }

        .login-card h1.login-title {
            margin: 0;
            font-family: 'Kanit', sans-serif;
            font-size: 1.62rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            background: linear-gradient(135deg, #ffffff 0%, #bae6fd 48%, #c4b5fd 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-align: center;
            line-height: 1.25;
        }

        .login-subtitle {
            margin: 0.3rem 0 0;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(148, 163, 184, 0.88);
        }

        .login-card .form-group {
            margin-bottom: 1.05rem;
        }

        .login-card .form-group::before {
            display: none !important;
            content: none !important;
        }

        .login-card .form-group label {
            color: rgba(226, 232, 240, 0.92);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            margin-bottom: 0.42rem;
        }

        .login-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .login-input-icon {
            position: absolute;
            left: 0.88rem;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: rgba(125, 211, 252, 0.78);
            pointer-events: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 0.22s ease, transform 0.22s ease;
        }

        .login-input-icon svg {
            width: 17px;
            height: 17px;
            display: block;
        }

        .login-card .form-group input {
            width: 100%;
            padding: 0.78rem 2.75rem 0.78rem 2.65rem;
            border: 1.5px solid rgba(148, 163, 184, 0.24);
            border-radius: 13px;
            font-size: 0.94rem;
            color: #f8fafc;
            background: rgba(15, 23, 42, 0.62);
            box-shadow: inset 0 2px 6px rgba(2, 6, 23, 0.28);
            text-transform: none !important;
            transition: border-color 0.24s ease, box-shadow 0.24s ease, background 0.24s ease, transform 0.2s ease;
        }

        .login-card .form-group input::placeholder {
            color: rgba(148, 163, 184, 0.56);
        }

        .login-card .form-group input:focus {
            outline: none;
            border-color: #38bdf8;
            background: rgba(15, 23, 42, 0.84);
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.22), 0 8px 20px -8px rgba(56, 189, 248, 0.45);
            transform: translateY(-1px);
        }

        .login-input-wrap:focus-within .login-input-icon {
            color: #38bdf8;
            transform: translateY(-50%) scale(1.08);
        }

        .login-card .form-group input:-webkit-autofill,
        .login-card .form-group input:-webkit-autofill:focus {
            -webkit-text-fill-color: #f8fafc;
            -webkit-box-shadow: 0 0 0 40px #121c33 inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        .login-pw-toggle {
            position: absolute;
            right: 0.55rem;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: rgba(148, 163, 184, 0.78);
            width: 32px;
            height: 32px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
            transition: color 0.18s ease, background 0.18s ease;
        }

        .login-pw-toggle:hover {
            color: #e0f2fe;
            background: rgba(148, 163, 184, 0.14);
        }

        .login-pw-toggle svg {
            width: 17px;
            height: 17px;
            display: block;
        }

        .login-submit-btn {
            position: relative;
            width: 100%;
            margin-top: 0.65rem;
            padding: 0.86rem 1.25rem;
            border: none;
            border-radius: 13px;
            background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 52%, #8b5cf6 100%);
            background-size: 185% 185%;
            color: #ffffff;
            font-size: 0.98rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            overflow: hidden;
            will-change: transform;
            transform: translate3d(var(--mag-x, 0px), var(--mag-y, 0px), 0) scale(var(--mag-scale, 1));
            box-shadow: 0 10px 26px -8px rgba(59, 130, 246, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.3);
            transition: transform 0.22s cubic-bezier(0.34, 1.35, 0.64, 1), box-shadow 0.26s ease, background-position 0.45s ease;
        }

        .login-submit-btn.is-magnetic-active {
            transition: box-shadow 0.26s ease, background-position 0.45s ease;
        }

        .login-submit-btn::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(
                140px circle at var(--btn-x, 50%) var(--btn-y, 50%),
                rgba(255, 255, 255, 0.28) 0%,
                rgba(186, 230, 253, 0.12) 45%,
                transparent 72%
            );
            opacity: 0;
            transition: opacity 0.26s ease;
            pointer-events: none;
        }

        .login-submit-btn::after {
            content: "";
            position: absolute;
            top: 0;
            left: -85%;
            width: 55%;
            height: 100%;
            background: linear-gradient(110deg, transparent 0%, rgba(255, 255, 255, 0.42) 50%, transparent 100%);
            transform: skewX(-22deg);
            transition: left 0.62s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }

        .login-submit-btn:hover {
            background-position: 100% 50%;
            box-shadow: 0 16px 34px -8px rgba(56, 189, 248, 0.74), 0 0 22px rgba(139, 92, 246, 0.36), inset 0 1px 0 rgba(255, 255, 255, 0.42);
        }

        .login-submit-btn:not(.is-magnetic-active):hover {
            --mag-y: -2px;
        }

        .login-submit-btn:hover::before {
            opacity: 1;
        }

        .login-submit-btn:hover::after {
            left: 140%;
        }

        .login-submit-btn:active {
            --mag-scale: 0.982;
        }

        .login-submit-arrow {
            display: inline-flex;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .login-submit-btn:hover .login-submit-arrow {
            transform: translateX(5px);
        }

        .login-card .alert-error {
            background: rgba(190, 18, 60, 0.22);
            color: #fecdd3;
            border: 1px solid rgba(251, 113, 133, 0.4);
            border-radius: 12px;
            font-size: 0.85rem;
            padding: 0.7rem 0.9rem;
            margin-bottom: 1rem;
            animation: loginShake 0.38s ease;
        }

        .login-card .alert-success {
            background: rgba(16, 185, 129, 0.16);
            color: #a7f3d0;
            border: 1px solid rgba(52, 211, 153, 0.34);
            border-radius: 12px;
        }

        @keyframes loginShake {
            0%, 100% { transform: translateX(0); }
            22% { transform: translateX(-6px); }
            48% { transform: translateX(6px); }
            74% { transform: translateX(-3px); }
        }

        .login-footer-note {
            margin-top: 1.35rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(148, 163, 184, 0.14);
            text-align: center;
            font-size: 0.74rem;
            color: rgba(148, 163, 184, 0.72);
            letter-spacing: 0.03em;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 1.85rem 1.4rem 1.65rem;
                border-radius: 22px;
            }
            .login-logo-stage {
                width: 136px;
                height: 136px;
            }
            .login-logo-stage img.app-logo-img {
                width: 122px;
                height: 122px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .login-aurora,
            .login-particle,
            .login-logo-glow,
            .login-logo-ring,
            .login-logo-orbit,
            .login-card {
                animation: none !important;
            }
            .login-parallax-layer,
            .login-card,
            .login-submit-btn {
                transform: none !important;
                transition: box-shadow 0.2s ease, border-color 0.2s ease, background-color 0.2s ease !important;
            }
            .login-viewport-spotlight,
            .login-circuit-canvas {
                display: none !important;
            }
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #374151;
        }

        .form-group {
            position: relative;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.75rem 0.75rem 0.75rem 2.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .form-group input[type="text"]:not(#empPicture):not(#empDohEmploy):not(#empExpire):not(#empStartDate) {
            text-transform: uppercase;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1), 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateY(-1px);
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .form-group::before {
            content: '';
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.6;
            z-index: 1;
            margin-top: 0.5rem;
        }

        .form-group.en::before {
            content: '🆔';
            font-size: 16px;
            background: none;
        }

        .form-group.name::before {
            content: '👤';
            font-size: 16px;
            background: none;
        }

        .form-group.picture::before {
            content: '📷';
            font-size: 16px;
            background: none;
        }

        .form-group.group::before {
            content: '🏢';
            font-size: 16px;
            background: none;
        }

        .form-group.position::before {
            content: '💼';
            font-size: 16px;
            background: none;
        }

        .form-group.supervisor::before {
            content: '👨‍💼';
            font-size: 16px;
            background: none;
        }

        .form-group.line::before {
            content: '🏭';
            font-size: 16px;
            background: none;
        }

        .form-group.site::before {
            content: '📍';
            font-size: 16px;
            background: none;
        }

        .form-group.recertify::before {
            content: '📋';
            font-size: 16px;
            background: none;
        }

        .form-group.date::before {
            content: '📅';
            font-size: 16px;
            background: none;
        }

        .btn {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }

        /* Dashboard Page Buttons */
        #dashboard .btn {
            background: #059669;
        }

        #dashboard .btn:hover {
            background: #047857;
        }

        /* Employees Page Buttons */
        #employees .btn:not(.btn-danger):not(.btn-success):not(.btn-secondary) {
            background: #7c3aed;
        }

        #employees .btn:not(.btn-danger):not(.btn-success):not(.btn-secondary):hover {
            background: #6d28d9;
        }

        /* Expire Page Buttons */
        #expire .btn:not(.btn-danger):not(.btn-success):not(.btn-secondary) {
            background: #ea580c;
        }

        #expire .btn:not(.btn-danger):not(.btn-success):not(.btn-secondary):hover {
            background: #dc2626;
        }

        /* Logs Page Buttons */
        #logs .btn:not(.btn-danger):not(.btn-success):not(.btn-secondary) {
            background: #0891b2;
        }

        #logs .btn:not(.btn-danger):not(.btn-success):not(.btn-secondary):hover {
            background: #0e7490;
        }

        /* Users Page Buttons */
        #users .btn:not(.btn-danger):not(.btn-success):not(.btn-secondary) {
            background: #be185d;
        }

        #users .btn:not(.btn-danger):not(.btn-success):not(.btn-secondary):hover {
            background: #9d174d;
        }

        .btn-danger {
            background: #ef4444;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-success {
            background: #10b981;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-secondary {
            background: #6b7280;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .btn-logout {
            background: #ef4444;
            color: white;
            padding: 0.4rem 0.9rem;
            font-size: 0.8rem;
        }

        .btn-logout:hover {
            background: #dc2626;
        }

        .btn-manual {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.34);
            padding: 0.4rem 0.85rem;
            font-size: 0.8rem;
            text-decoration: none;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 0.38rem;
            backdrop-filter: blur(6px);
        }

        .btn-manual:hover {
            background: rgba(255, 255, 255, 0.28);
            border-color: rgba(255, 255, 255, 0.55);
            color: #ffffff;
        }

        .btn-full {
            width: 100%;
            justify-content: center;
        }

        .app-container {
            display: none;
            min-height: 100vh;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 0.45rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            color: white;
            font-size: 1.2rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            font-weight: 600;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .nav-tabs {
            position: relative;
            background: rgba(255, 255, 255, 0.92);
            -webkit-backdrop-filter: blur(14px);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            padding: 0.62rem 1.75rem;
            display: flex;
            align-items: center;
            gap: 0.45rem;
            overflow-x: auto;
            overflow-y: hidden;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            scrollbar-width: none;
            z-index: 20;
        }

        .nav-tabs::-webkit-scrollbar {
            display: none;
        }

        .nav-tab-indicator {
            position: absolute;
            top: 0.62rem;
            left: 0;
            height: calc(100% - 1.24rem);
            width: 0;
            border-radius: 13px;
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            box-shadow: 0 6px 18px -4px rgba(37, 99, 235, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.32);
            pointer-events: none;
            opacity: 0;
            z-index: 0;
            overflow: hidden;
            transition:
                transform 0.38s cubic-bezier(0.34, 1.28, 0.64, 1),
                width 0.38s cubic-bezier(0.34, 1.28, 0.64, 1),
                background 0.32s ease,
                box-shadow 0.32s ease,
                opacity 0.2s ease;
        }

        .nav-tab-indicator::after {
            content: "";
            position: absolute;
            top: 0;
            left: -75%;
            width: 55%;
            height: 100%;
            background: linear-gradient(110deg, transparent 0%, rgba(255, 255, 255, 0.28) 50%, transparent 100%);
            transform: skewX(-18deg);
            animation: navIndicatorSheen 4.8s ease-in-out infinite;
        }

        @keyframes navIndicatorSheen {
            0%, 62%, 100% { left: -75%; opacity: 0; }
            72% { opacity: 1; }
            90% { left: 130%; opacity: 0; }
        }

        .nav-tab {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 0.52rem;
            padding: 0.54rem 0.98rem;
            cursor: pointer;
            border-radius: 13px;
            color: #475569;
            font-size: 0.89rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            white-space: nowrap;
            user-select: none;
            overflow: hidden;
            transition: color 0.24s ease, background 0.24s ease, transform 0.22s ease, box-shadow 0.24s ease;
            --tab-color: #2563eb;
            --tab-soft: rgba(37, 99, 235, 0.1);
            --tab-grad: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            --tab-glow: rgba(37, 99, 235, 0.45);
        }

        .nav-tab[data-page="dashboard"] {
            --tab-color: #2563eb;
            --tab-soft: rgba(37, 99, 235, 0.11);
            --tab-grad: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%);
            --tab-glow: rgba(37, 99, 235, 0.48);
        }

        .nav-tab[data-page="employees"] {
            --tab-color: #7c3aed;
            --tab-soft: rgba(124, 58, 237, 0.11);
            --tab-grad: linear-gradient(135deg, #6d28d9 0%, #8b5cf6 100%);
            --tab-glow: rgba(124, 58, 237, 0.48);
        }

        .nav-tab[data-page="expire"] {
            --tab-color: #ea580c;
            --tab-soft: rgba(234, 88, 12, 0.11);
            --tab-grad: linear-gradient(135deg, #c2410c 0%, #f59e0b 100%);
            --tab-glow: rgba(234, 88, 12, 0.48);
        }

        .nav-tab[data-page="logs"] {
            --tab-color: #0891b2;
            --tab-soft: rgba(8, 145, 178, 0.11);
            --tab-grad: linear-gradient(135deg, #0e7490 0%, #06b6d4 100%);
            --tab-glow: rgba(8, 145, 178, 0.48);
        }

        .nav-tab[data-page="users"] {
            --tab-color: #be185d;
            --tab-soft: rgba(190, 24, 93, 0.11);
            --tab-grad: linear-gradient(135deg, #9d174d 0%, #db2777 100%);
            --tab-glow: rgba(190, 24, 93, 0.48);
        }

        .nav-tab[data-page="company"] {
            --tab-color: #3730a3;
            --tab-soft: rgba(79, 70, 229, 0.11);
            --tab-grad: linear-gradient(135deg, #312e81 0%, #4f46e5 100%);
            --tab-glow: rgba(79, 70, 229, 0.48);
        }

        .nav-tab-icon {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--tab-soft);
            color: var(--tab-color);
            flex-shrink: 0;
            pointer-events: none;
            transition: transform 0.25s cubic-bezier(0.34, 1.4, 0.64, 1), background 0.24s ease, color 0.24s ease;
        }

        .nav-tab-icon svg {
            width: 15px;
            height: 15px;
            display: block;
            pointer-events: none;
        }

        .nav-tab-label {
            pointer-events: none;
            line-height: 1.2;
        }

        .nav-tab:not(.active):hover {
            color: var(--tab-color);
            background: var(--tab-soft);
            transform: translateY(-1px);
        }

        .nav-tab:not(.active):hover .nav-tab-icon {
            transform: scale(1.1) rotate(-4deg);
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }

        .nav-tab:active {
            transform: scale(0.97);
        }

        .nav-tab.active {
            color: #ffffff;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.16);
        }

        .nav-tabs.no-indicator .nav-tab.active {
            background: var(--tab-grad);
            box-shadow: 0 6px 18px -4px var(--tab-glow);
        }

        .nav-tab.active .nav-tab-icon {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: scale(1.06);
        }

        .nav-tab-ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.42);
            transform: scale(0);
            animation: navTabRipple 0.55s ease-out forwards;
            pointer-events: none;
        }

        .nav-tab:not(.active) .nav-tab-ripple {
            background: var(--tab-soft);
        }

        @keyframes navTabRipple {
            to {
                transform: scale(3.2);
                opacity: 0;
            }
        }

        .main-content {
            padding: 0;
            width: 100%;
            max-width: 100%;
            margin: 0;
        }

        .page {
            display: none;
            width: 100%;
            padding: 2rem;
        }

        .page.active {
            display: block;
        }

        /* Page Background Colors */
        #dashboard {
            background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 50%, #a5d6a7 100%);
            min-height: calc(100vh - 140px);
            position: relative;
        }

        #dashboard::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(76, 175, 80, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(139, 195, 74, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        #employees {
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 50%, #ce93d8 100%);
            min-height: calc(100vh - 140px);
            position: relative;
        }

        #employees::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 70%, rgba(156, 39, 176, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 70% 30%, rgba(123, 31, 162, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        #expire {
            background: linear-gradient(135deg, #fff3e0 0%, #ffcc80 50%, #ffb74d 100%);
            min-height: calc(100vh - 140px);
            position: relative;
        }

        #expire::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 25% 75%, rgba(255, 152, 0, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 75% 25%, rgba(255, 87, 34, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        #logs {
            background: linear-gradient(135deg, #e3f2fd 0%, #90caf9 50%, #64b5f6 100%);
            min-height: calc(100vh - 140px);
            position: relative;
        }

        #logs::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 40% 60%, rgba(33, 150, 243, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 60% 40%, rgba(3, 169, 244, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        #users {
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd9 50%, #f48fb1 100%);
            min-height: calc(100vh - 140px);
            position: relative;
        }

        #users::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 35% 65%, rgba(233, 30, 99, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 65% 35%, rgba(194, 24, 91, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        /* ================= Company Employees Page ================= */
        #company {
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 52%, #c7d2fe 100%);
            min-height: calc(100vh - 140px);
            position: relative;
        }

        #company::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 25%, rgba(79, 70, 229, 0.12) 0%, transparent 50%),
                        radial-gradient(circle at 80% 75%, rgba(6, 182, 212, 0.10) 0%, transparent 50%);
            pointer-events: none;
        }

        #company .company-shell {
            position: relative;
            z-index: 1;
            max-width: 1480px;
            margin: 0 auto;
        }

        .company-header-card {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(99, 102, 241, 0.16);
            border-radius: 18px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 10px 30px rgba(49, 46, 129, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .company-header-title {
            display: flex;
            align-items: center;
            gap: 0.9rem;
        }

        .company-header-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.45rem;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.28);
            flex-shrink: 0;
        }

        .company-header-title h2 {
            margin: 0;
            font-size: 1.35rem;
            font-weight: 700;
            color: #1e1b4b;
        }

        .company-meta {
            margin-top: 0.2rem;
            font-size: 0.84rem;
            color: #64748b;
            font-weight: 500;
        }

        .company-header-actions {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .company-action-btn {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #1e293b;
            padding: 0.58rem 1rem;
            border-radius: 10px;
            font-size: 0.86rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            transition: all 0.2s ease;
        }

        .company-action-btn:hover:not(:disabled) {
            transform: translateY(-1px);
            border-color: #6366f1;
            color: #4338ca;
            box-shadow: 0 6px 14px rgba(79, 70, 229, 0.14);
        }

        .company-action-btn:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .company-action-btn.primary {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.25);
        }

        .company-action-btn.primary:hover:not(:disabled) {
            color: #fff;
            box-shadow: 0 10px 22px rgba(79, 70, 229, 0.34);
        }

        .company-action-btn.resigned-btn {
            border-color: #fecdd3;
            background: #fff1f2;
            color: #be123c;
        }

        .company-action-btn.resigned-btn:hover:not(:disabled) {
            border-color: #f43f5e;
            background: #ffe4e6;
            color: #9f1239;
            box-shadow: 0 6px 14px rgba(244, 63, 94, 0.16);
        }

        .company-resigned-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            background: #e11d48;
            color: #fff;
            font-size: 0.72rem;
            font-weight: 700;
            line-height: 1;
        }

        #companyResignedModal .modal-content.resigned-modal-content,
        .resigned-modal-content {
            max-width: 1380px;
            width: 95vw;
            max-height: 92vh;
            padding: 0;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(225, 29, 72, 0.18);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
            background: #fff;
        }

        .resigned-modal-header {
            background: linear-gradient(135deg, #be123c 0%, #881337 100%);
            color: #fff;
            padding: 0.85rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-shrink: 0;
        }

        .resigned-modal-header h3 {
            margin: 0;
            font-size: 1.04rem;
            font-weight: 700;
            color: #fff;
        }

        .resigned-modal-header p {
            margin: 0.15rem 0 0;
            font-size: 0.78rem;
            color: rgba(255, 241, 242, 0.9);
        }

        .resigned-toolbar {
            padding: 0.65rem 1.2rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        .resigned-toolbar-left,
        .resigned-toolbar-right {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .resigned-search-input {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 0.46rem 0.8rem;
            font-size: 0.84rem;
            min-width: 220px;
            background: #fff;
            color: #0f172a;
        }

        .resigned-search-input:focus {
            outline: none;
            border-color: #e11d48;
            box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.12);
        }

        .resigned-filter-btn {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #475569;
            border-radius: 999px;
            padding: 0.36rem 0.8rem;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .resigned-filter-btn:hover {
            border-color: #fda4af;
            color: #be123c;
        }

        .resigned-filter-btn.active {
            background: #be123c;
            border-color: #be123c;
            color: #fff;
        }

        .resigned-notice-bar {
            margin: 0.75rem 1.25rem 0;
            padding: 0.65rem 0.9rem;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 500;
            flex-shrink: 0;
        }

        .resigned-notice-bar.is-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
        }

        .resigned-notice-bar.is-warn {
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
        }

        .resigned-body {
            flex: 1 1 auto;
            min-height: 200px;
            overflow: auto;
            padding: 0.55rem 1rem 0.75rem;
        }

        .resigned-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.79rem;
        }

        .resigned-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #f1f5f9;
            color: #334155;
            font-weight: 700;
            font-size: 0.75rem;
            text-align: left;
            padding: 0.52rem 0.55rem;
            border-bottom: 1px solid #cbd5e1;
            white-space: nowrap;
        }

        .resigned-table tbody td {
            padding: 0.42rem 0.55rem;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
            color: #1e293b;
            line-height: 1.32;
        }

        .resigned-table tbody tr:hover {
            background: #fff1f2;
        }

        .resigned-photo-img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            cursor: pointer;
            border: 1.5px solid #e2e8f0;
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }

        .resigned-photo-img:hover {
            transform: scale(1.16);
            border-color: #6366f1;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.28);
        }

        .resigned-tenure-pill {
            display: inline-block;
            padding: 0.16rem 0.48rem;
            border-radius: 7px;
            background: #f0fdfa;
            border: 1px solid #99f6e4;
            color: #0f766e;
            font-size: 0.74rem;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .resigned-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.16rem 0.5rem;
            border-radius: 999px;
            font-size: 0.71rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .resigned-status-pill.is-left {
            background: #ffe4e6;
            color: #be123c;
        }

        .resigned-status-pill.is-rejoined {
            background: #dcfce7;
            color: #166534;
        }

        .resigned-empty {
            text-align: center;
            padding: 2.25rem 1rem;
            color: #64748b;
            font-size: 0.88rem;
        }

        .company-filter-card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(99, 102, 241, 0.15);
            border-radius: 16px;
            padding: 1.15rem 1.25rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 8px 24px rgba(30, 27, 75, 0.06);
        }

        .company-filter-grid {
            display: grid;
            grid-template-columns: minmax(210px, 1.3fr) minmax(210px, 1.3fr) minmax(190px, 1.1fr) auto;
            gap: 0.9rem;
            align-items: end;
        }

        .company-filter-row2 {
            display: grid;
            grid-template-columns: minmax(220px, 1fr) minmax(220px, 1fr);
            gap: 0.9rem;
            align-items: end;
            margin-top: 0.85rem;
        }

        .ce-multi {
            position: relative;
            width: 100%;
        }

        .ce-multi-trigger {
            width: 100%;
            min-height: 40px;
            padding: 0.3rem 0.65rem 0.3rem 0.75rem;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            color: #0f172a;
            font-size: 0.86rem;
            font-family: inherit;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.45rem;
            cursor: pointer;
            text-align: left;
            transition: all 0.2s ease;
        }

        .ce-multi-trigger:hover {
            border-color: #818cf8;
            background: #fff;
        }

        .ce-multi.open .ce-multi-trigger {
            background: #fff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
        }

        .ce-multi-summary {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.3rem;
            flex: 1;
            min-width: 0;
        }

        .ce-multi-placeholder {
            color: #475569;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ce-multi-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.28rem;
            max-width: 190px;
            padding: 0.16rem 0.48rem;
            border-radius: 999px;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            color: #3730a3;
            font-size: 0.74rem;
            font-weight: 700;
            line-height: 1.25;
        }

        .ce-multi-chip-text {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .ce-multi-chip-none {
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: #475569;
        }

        .ce-multi-chip-x {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 14px;
            height: 14px;
            border-radius: 999px;
            background: rgba(55, 48, 163, 0.14);
            color: #312e81;
            font-size: 0.72rem;
            line-height: 1;
            flex-shrink: 0;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .ce-multi-chip-x:hover {
            background: rgba(55, 48, 163, 0.28);
        }

        .ce-multi-chip.ce-cert-chip {
            border-width: 1px;
            padding: 0.14rem 0.46rem;
        }

        .ce-multi-chip.ce-cert-chip .ce-multi-chip-x {
            background: rgba(255, 255, 255, 0.28);
            color: inherit;
        }

        .ce-multi-chip.ce-cert-chip .ce-multi-chip-x:hover {
            background: rgba(255, 255, 255, 0.45);
        }

        .ce-multi-more {
            display: inline-flex;
            align-items: center;
            padding: 0.15rem 0.48rem;
            border-radius: 999px;
            background: #4f46e5;
            color: #fff;
            font-size: 0.72rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .ce-multi-controls {
            display: inline-flex;
            align-items: center;
            gap: 0.28rem;
            flex-shrink: 0;
        }

        .ce-multi-clear {
            width: 20px;
            height: 20px;
            border: none;
            border-radius: 999px;
            background: #e2e8f0;
            color: #475569;
            font-size: 0.85rem;
            line-height: 1;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 0;
            transition: all 0.15s ease;
        }

        .ce-multi-clear.visible {
            display: inline-flex;
        }

        .ce-multi-clear:hover {
            background: #cbd5e1;
            color: #0f172a;
        }

        .ce-multi-arrow {
            font-size: 0.75rem;
            color: #64748b;
            line-height: 1;
            transition: transform 0.18s ease;
        }

        .ce-multi.open .ce-multi-arrow {
            transform: rotate(180deg);
            color: #4f46e5;
        }

        .ce-multi-menu {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            min-width: 260px;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.16);
            z-index: 650;
            overflow: hidden;
        }

        .ce-multi.open .ce-multi-menu {
            display: block;
            animation: ceDropFade 0.14s ease both;
        }

        @keyframes ceDropFade {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .ce-multi-search-wrap {
            padding: 0.55rem;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .ce-multi-search {
            width: 100%;
            height: 34px;
            padding: 0 0.7rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #0f172a;
            font-size: 0.82rem;
            font-family: inherit;
        }

        .ce-multi-search:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.14);
        }

        .ce-multi-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.4rem;
            padding: 0.4rem 0.65rem;
            background: #eef2ff;
            border-bottom: 1px solid #e0e7ff;
            flex-wrap: wrap;
        }

        .ce-multi-action-btns {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
        }

        .ce-multi-action {
            border: none;
            background: transparent;
            color: #4338ca;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            padding: 0.12rem 0.25rem;
            border-radius: 6px;
            transition: background 0.15s ease;
        }

        .ce-multi-action:hover {
            background: rgba(79, 70, 229, 0.1);
            text-decoration: none;
        }

        .ce-multi-count {
            font-size: 0.73rem;
            font-weight: 700;
            color: #4f46e5;
        }

        .ce-multi-list {
            max-height: 250px;
            overflow-y: auto;
            padding: 0.28rem 0;
        }

        .ce-multi-item {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.44rem 0.75rem;
            font-size: 0.83rem;
            color: #1e293b;
            cursor: pointer;
            user-select: none;
            transition: background 0.12s ease;
            margin: 0;
        }

        .ce-multi-item:hover {
            background: #eef2ff;
        }

        .ce-multi-item.is-checked {
            background: #f5f3ff;
            font-weight: 600;
        }

        .ce-multi-item-sep {
            border-top: 1px dashed #cbd5e1;
            margin-top: 0.22rem;
            padding-top: 0.56rem;
        }

        .ce-multi-item input[type="checkbox"] {
            width: 15px;
            height: 15px;
            margin: 0;
            flex-shrink: 0;
            accent-color: #4f46e5;
            cursor: pointer;
        }

        .ce-multi-item-label {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            flex: 1;
        }

        .ce-multi-empty {
            padding: 0.9rem 0.75rem;
            font-size: 0.8rem;
            color: #94a3b8;
            text-align: center;
        }

        .company-field label {
            display: block;
            font-size: 0.78rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 0.38rem;
            letter-spacing: 0.01em;
        }

        .company-input-wrap {
            position: relative;
        }

        .company-input,
        .company-select {
            width: 100%;
            height: 40px;
            padding: 0 2rem 0 0.85rem;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            color: #0f172a;
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }

        .company-select {
            padding-right: 0.85rem;
            cursor: pointer;
        }

        .company-input:focus,
        .company-select:focus {
            outline: none;
            background: #fff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
        }

        .company-clear-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 22px;
            height: 22px;
            border: none;
            border-radius: 999px;
            background: #e2e8f0;
            color: #475569;
            font-size: 0.85rem;
            line-height: 1;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        }

        .company-clear-btn.visible {
            display: inline-flex;
        }

        .company-clear-btn:hover {
            background: #4f46e5;
            color: #fff;
        }

        .company-combobox-list {
            position: absolute;
            top: calc(100% + 5px);
            left: 0;
            right: 0;
            max-height: 250px;
            overflow-y: auto;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.16);
            z-index: 80;
            padding: 0.35rem;
            display: none;
        }

        .company-combobox-list.open {
            display: block;
            animation: companyFadeUp 0.16s ease-out both;
        }

        .company-combo-item {
            padding: 0.48rem 0.7rem;
            border-radius: 8px;
            font-size: 0.84rem;
            color: #1e293b;
            cursor: pointer;
            transition: background 0.12s ease;
        }

        .company-combo-item:hover,
        .company-combo-item.active {
            background: #eef2ff;
            color: #3730a3;
            font-weight: 600;
        }

        .company-combo-empty {
            padding: 0.6rem 0.75rem;
            font-size: 0.82rem;
            color: #94a3b8;
            text-align: center;
        }

        .company-filter-btns {
            display: flex;
            gap: 0.55rem;
        }

        .company-filter-subrow {
            margin-top: 0.85rem;
            padding-top: 0.8rem;
            border-top: 1px dashed rgba(99, 102, 241, 0.22);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .ce-recert-toggle {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.62rem;
            padding: 0.42rem 0.9rem 0.42rem 0.55rem;
            border-radius: 999px;
            background: #f8fafc;
            border: 1.5px solid #cbd5e1;
            cursor: pointer;
            user-select: none;
            transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        .ce-recert-toggle:hover {
            border-color: #6366f1;
            background: #eef2ff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.14);
        }

        .ce-recert-toggle.active {
            background: linear-gradient(135deg, #ecfdf5 0%, #eef2ff 100%);
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.16), 0 8px 20px rgba(16, 185, 129, 0.18);
        }

        .ce-recert-toggle-input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
            pointer-events: none;
        }

        .ce-recert-switch {
            width: 40px;
            height: 22px;
            border-radius: 999px;
            background: #cbd5e1;
            position: relative;
            flex-shrink: 0;
            transition: background 0.24s ease;
        }

        .ce-recert-knob {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.24);
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .ce-recert-toggle-input:checked + .ce-recert-switch {
            background: linear-gradient(135deg, #10b981 0%, #4f46e5 100%);
        }

        .ce-recert-toggle-input:checked + .ce-recert-switch .ce-recert-knob {
            transform: translateX(18px);
        }

        .ce-recert-toggle-text {
            font-size: 0.82rem;
            font-weight: 700;
            color: #1e293b;
            transition: color 0.2s ease;
        }

        .ce-recert-toggle.active .ce-recert-toggle-text {
            color: #065f46;
        }

        .ce-recert-count-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.12rem 0.54rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
            background: #e2e8f0;
            color: #334155;
            transition: all 0.2s ease;
        }

        .ce-recert-toggle.active .ce-recert-count-badge {
            background: linear-gradient(135deg, #059669 0%, #4f46e5 100%);
            color: #fff;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.35);
        }

        .ce-recert-toggle-hint {
            font-size: 0.76rem;
            color: #64748b;
            font-weight: 500;
        }

        .company-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .company-stat-card {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 16px;
            padding: 1.15rem 1rem 1.05rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(30, 27, 75, 0.06);
            border: 1px solid rgba(99, 102, 241, 0.12);
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }

        .company-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--ce-accent, #4f46e5);
        }

        .company-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 30px rgba(49, 46, 129, 0.12);
        }

        .company-stat-icon {
            width: 38px;
            height: 38px;
            margin: 0 auto 0.55rem;
            border-radius: 11px;
            background: var(--ce-accent-bg, #eef2ff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }

        .company-stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--ce-accent, #1e1b4b);
            line-height: 1.15;
            word-break: break-word;
        }

        .company-stat-label {
            margin-top: 0.3rem;
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
        }

        .company-notice {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border: 1px solid #fcd34d;
            border-radius: 14px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.25rem;
            display: none;
            gap: 0.85rem;
            align-items: flex-start;
            color: #78350f;
            box-shadow: 0 6px 18px rgba(180, 83, 9, 0.08);
        }

        .company-notice.visible {
            display: flex;
        }

        .company-notice-icon {
            font-size: 1.4rem;
            line-height: 1;
            flex-shrink: 0;
        }

        .company-notice-title {
            font-weight: 700;
            font-size: 0.94rem;
            margin-bottom: 0.25rem;
            color: #92400e;
        }

        .company-notice-body {
            font-size: 0.84rem;
            line-height: 1.5;
        }

        .company-table-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 32px rgba(30, 27, 75, 0.09);
            border: 1px solid rgba(99, 102, 241, 0.14);
        }

        .company-table-wrap {
            overflow-x: auto;
        }

        .company-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 1080px;
            font-size: 0.77rem;
        }

        .company-table thead th {
            position: sticky;
            top: 0;
            z-index: 5;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            color: #fff;
            font-weight: 700;
            font-size: 0.76rem;
            padding: 0.56rem 0.45rem;
            text-align: center;
            white-space: nowrap;
            border-bottom: 2px solid #4338ca;
            user-select: none;
        }

        .company-table thead th.sortable {
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .company-table thead th.sortable:hover {
            background: linear-gradient(135deg, #312e81 0%, #4338ca 100%);
        }

        .company-sort-ind {
            margin-left: 0.28rem;
            font-size: 0.7rem;
            opacity: 0.55;
        }

        .company-table thead th.sorted .company-sort-ind {
            opacity: 1;
            color: #a5b4fc;
        }

        .company-table tbody tr {
            transition: background 0.15s ease, transform 0.15s ease;
            animation: companyFadeUp 0.22s ease both;
        }

        .company-table tbody tr:hover {
            background: #eef2ff;
        }

        .company-table tbody td {
            padding: 0.34rem 0.45rem;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
            vertical-align: middle;
            color: #1e293b;
        }

        .company-table tbody td.name-cell {
            text-align: left;
        }

        .company-avatar-btn {
            border: none;
            background: transparent;
            padding: 0;
            cursor: zoom-in;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.18s ease;
        }

        .company-avatar-btn:hover {
            transform: scale(1.14);
        }

        .company-avatar {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            object-fit: cover;
            object-position: top center;
            border: 2px solid #c7d2fe;
            box-shadow: 0 2px 6px rgba(79, 70, 229, 0.16);
            background: #e2e8f0;
        }

        .company-avatar-fallback {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
            color: #3730a3;
            font-weight: 700;
            font-size: 0.72rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #c7d2fe;
        }

        .company-en-btn {
            border: none;
            background: transparent;
            padding: 0.18rem 0.42rem;
            border-radius: 7px;
            font-weight: 800;
            color: #3730a3;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .company-en-btn:hover {
            background: #e0e7ff;
            color: #1e1b4b;
        }

        .company-eng-name {
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            flex-wrap: wrap;
        }

        .company-thai-name {
            font-size: 0.76rem;
            color: #64748b;
            margin-top: 0.1rem;
        }

        .company-recert-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.2rem;
            padding: 0.08rem 0.45rem;
            border-radius: 999px;
            font-size: 0.66rem;
            font-weight: 700;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .ce-sub-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.24rem;
            padding: 0.09rem 0.46rem;
            border-radius: 999px;
            font-size: 0.66rem;
            font-weight: 800;
            line-height: 1.3;
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
            color: #3730a3;
            border: 1px solid #a5b4fc;
            cursor: pointer;
            vertical-align: middle;
            white-space: nowrap;
            box-shadow: 0 1px 4px rgba(79, 70, 229, 0.16);
            transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .ce-sub-chip svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .ce-sub-chip:hover {
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            color: #ffffff;
            border-color: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.32);
        }

        .ce-sub-chip:focus-visible {
            outline: 2px solid #6366f1;
            outline-offset: 2px;
        }

        .ce-sub-chip:active {
            transform: scale(0.96);
        }

        .ce-modal-sub-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.24rem 0.68rem;
            border-radius: 999px;
            border: 1px solid #a5b4fc;
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
            color: #3730a3;
            font-size: 0.78rem;
            font-weight: 800;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease, color 0.15s ease;
        }

        .ce-modal-sub-btn svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .ce-modal-sub-btn:hover {
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            color: #ffffff;
            border-color: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.28);
        }

        .company-tenure-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.12rem 0.46rem;
            border-radius: 999px;
            font-size: 0.69rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .company-age-chip {
            display: inline-flex;
            align-items: center;
            padding: 0.06rem 0.4rem;
            border-radius: 999px;
            font-size: 0.64rem;
            font-weight: 700;
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
        }

        .company-tenure-pill.t-new { background: #e0f2fe; color: #0369a1; }
        .company-tenure-pill.t-mid { background: #dcfce7; color: #166534; }
        .company-tenure-pill.t-senior { background: #fef3c7; color: #92400e; }
        .company-tenure-pill.t-vet { background: #ede9fe; color: #5b21b6; }
        .company-tenure-pill.t-na { background: #f1f5f9; color: #64748b; }

        .company-dept-badge {
            display: inline-block;
            padding: 0.13rem 0.44rem;
            border-radius: 7px;
            background: #eef2ff;
            color: #3730a3;
            font-weight: 700;
            font-size: 0.69rem;
            border: 1px solid #c7d2fe;
            line-height: 1.25;
        }

        .company-table tbody tr.is-recertified td:first-child {
            box-shadow: inset 3px 0 0 #10b981;
        }

        .company-table tbody tr.is-recertified {
            background: linear-gradient(90deg, rgba(236, 253, 245, 0.48) 0%, rgba(255, 255, 255, 0) 22%);
        }

        .company-table tbody tr.is-recertified:hover {
            background: #eef2ff;
        }

        .company-certify-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.17rem 0.54rem !important;
            border-radius: 7px !important;
            font-size: 0.69rem !important;
            font-weight: 800 !important;
            white-space: nowrap;
            letter-spacing: 0.02em;
            line-height: 1.25;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.12);
        }

        .company-cert-extra {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 0.28rem;
            padding: 0.1rem 0.42rem;
            border-radius: 999px;
            border: 1.5px solid #c7d2fe;
            font-size: 0.63rem;
            font-weight: 800;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #fff;
            vertical-align: middle;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(79, 70, 229, 0.28);
            transition: transform 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
        }

        .company-cert-extra:hover {
            transform: translateY(-1px) scale(1.08);
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            box-shadow: 0 5px 12px rgba(79, 70, 229, 0.42);
        }

        .company-cert-extra:active {
            transform: scale(0.96);
        }

        .ce-days-cert-tag {
            display: inline-flex;
            align-items: center;
            padding: 0.06rem 0.36rem !important;
            border-radius: 5px !important;
            font-size: 0.6rem !important;
            font-weight: 800 !important;
            letter-spacing: 0.02em;
            line-height: 1.25;
            white-space: nowrap;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.12);
        }

        /* Company Multi-Cert List Pop-up (+1 / +N) */
        #ceCertListModal {
            z-index: 1500;
        }

        #ceCertListModal .modal-content {
            max-width: 780px;
            width: 94%;
            max-height: 92vh;
            display: flex;
            flex-direction: column;
            padding: 0;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 64px rgba(15, 23, 42, 0.32);
            border: 1px solid rgba(99, 102, 241, 0.24);
            animation: ceModalPop 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes ceModalPop {
            from { opacity: 0; transform: translateY(12px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .ce-certlist-topbar {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 55%, #065f46 100%);
            color: #fff;
            padding: 0.9rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            flex-shrink: 0;
        }

        .ce-certlist-head {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            min-width: 0;
        }

        .ce-certlist-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.5);
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.16);
        }

        .ce-certlist-avatar-fb {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.95rem;
            color: #fff;
            background: rgba(255, 255, 255, 0.22);
            border: 2px solid rgba(255, 255, 255, 0.45);
            flex-shrink: 0;
        }

        .ce-certlist-title {
            margin: 0;
            font-size: 1.02rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .ce-certlist-sub {
            font-size: 0.8rem;
            opacity: 0.9;
            margin-top: 0.14rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ce-certlist-body {
            padding: 0.95rem 1.25rem;
            background: #f8fafc;
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
        }

        .ce-certlist-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.65rem;
            margin-bottom: 0.95rem;
        }

        .ce-certlist-stat {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.6rem 0.8rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        .ce-certlist-stat-label {
            font-size: 0.76rem;
            font-weight: 700;
            color: #475569;
        }

        .ce-certlist-stat-val {
            font-size: 1.08rem;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .ce-certlist-stat.st-active .ce-certlist-stat-val { color: #16a34a; }
        .ce-certlist-stat.st-warn .ce-certlist-stat-val { color: #d97706; }
        .ce-certlist-stat.st-expired .ce-certlist-stat-val { color: #dc2626; }

        .ce-certlist-table-wrap {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow-x: auto;
            max-height: 52vh;
            overflow-y: auto;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        }

        .ce-certlist-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 580px;
            font-size: 0.8rem;
        }

        .ce-certlist-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            color: #fff;
            font-weight: 700;
            font-size: 0.74rem;
            padding: 0.56rem 0.65rem;
            text-align: center;
            white-space: nowrap;
        }

        .ce-certlist-table tbody td {
            padding: 0.58rem 0.65rem;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
            vertical-align: middle;
            color: #1e293b;
            font-weight: 600;
        }

        .ce-certlist-table tbody tr:last-child td {
            border-bottom: none;
        }

        .ce-certlist-table tbody tr:hover td {
            background: #eef2ff;
        }

        .ce-certlist-footer {
            padding: 0.78rem 1.25rem;
            background: #fff;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.55rem;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        /* Company Subordinates List Pop-up */
        #ceSubListModal {
            z-index: 1500;
        }

        #ceSubListModal .modal-content {
            max-width: 980px;
            width: 95%;
            max-height: 92vh;
            display: flex;
            flex-direction: column;
            padding: 0;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 64px rgba(15, 23, 42, 0.34);
            border: 1px solid rgba(99, 102, 241, 0.28);
            animation: ceModalPop 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ce-sublist-topbar {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 55%, #4f46e5 100%);
            color: #fff;
            padding: 0.9rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            flex-shrink: 0;
        }

        .ce-sublist-body {
            padding: 0.95rem 1.25rem;
            background: #f8fafc;
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
        }

        .ce-sublist-topbar-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-shrink: 0;
        }

        .ce-sublist-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.32rem;
            height: 34px;
            padding: 0 0.78rem;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.32);
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.16s ease, transform 0.16s ease, border-color 0.16s ease;
        }

        .ce-sublist-back-btn:hover {
            background: rgba(255, 255, 255, 0.28);
            border-color: rgba(255, 255, 255, 0.55);
            transform: translateX(-2px);
        }

        .ce-sublist-back-btn:active {
            transform: scale(0.96);
        }

        .ce-sublist-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.3rem;
            margin-bottom: 0.75rem;
            padding: 0.42rem 0.72rem;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 10px;
            font-size: 0.76rem;
            color: #475569;
        }

        .ce-sublist-crumb {
            display: inline-flex;
            align-items: center;
            padding: 0.12rem 0.48rem;
            border-radius: 999px;
            border: 1px solid transparent;
            background: transparent;
            color: #3730a3;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.14s ease, color 0.14s ease, border-color 0.14s ease;
        }

        .ce-sublist-crumb:hover {
            background: #fff;
            border-color: #a5b4fc;
        }

        .ce-sublist-crumb.is-current {
            background: #4f46e5;
            color: #fff;
            cursor: default;
        }

        .ce-sublist-crumb-sep {
            color: #94a3b8;
            font-weight: 700;
            user-select: none;
        }

        .ce-sublist-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.65rem;
            margin-bottom: 0.8rem;
        }

        .ce-sublist-stat {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.58rem 0.82rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        .ce-sublist-stat-label {
            font-size: 0.76rem;
            font-weight: 700;
            color: #475569;
        }

        .ce-sublist-stat-val {
            font-size: 1.08rem;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .ce-sublist-stat.st-total .ce-sublist-stat-val { color: #3730a3; }
        .ce-sublist-stat.st-cert .ce-sublist-stat-val { color: #059669; }
        .ce-sublist-stat.st-alert .ce-sublist-stat-val { color: #dc2626; }

        .ce-sublist-search-row {
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .ce-sublist-search {
            flex: 1;
            min-width: 0;
            padding: 0.52rem 0.85rem;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.84rem;
            color: #0f172a;
            background: #fff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .ce-sublist-search:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }

        .ce-sublist-table-wrap {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow-x: auto;
            max-height: 52vh;
            overflow-y: auto;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        }

        .ce-sublist-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 780px;
            font-size: 0.78rem;
        }

        .ce-sublist-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            color: #fff;
            font-weight: 700;
            font-size: 0.72rem;
            padding: 0.54rem 0.5rem;
            text-align: center;
            white-space: nowrap;
        }

        .ce-sublist-table tbody td {
            padding: 0.44rem 0.5rem;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
            vertical-align: middle;
            color: #1e293b;
            font-weight: 500;
        }

        .ce-sublist-table tbody td.name-cell {
            text-align: left;
        }

        .ce-sublist-table tbody tr:last-child td {
            border-bottom: none;
        }

        .ce-sublist-table tbody tr:hover td {
            background: #eef2ff;
        }

        .ce-sublist-table tbody tr.is-recertified td:first-child {
            box-shadow: inset 3px 0 0 #10b981;
        }

        .ce-sublist-footer {
            padding: 0.78rem 1.25rem;
            background: #fff;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.55rem;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        .ce-sublist-footer .ce-sublist-footer-hint {
            margin-right: auto;
            font-size: 0.76rem;
            color: #64748b;
            font-weight: 600;
        }

        @media (max-width: 640px) {
            .ce-sublist-stats {
                grid-template-columns: 1fr;
            }
        }

        .ce-cert-more-link {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.14rem 0.48rem;
            border-radius: 999px;
            border: 1px solid #a5b4fc;
            background: #eef2ff;
            color: #3730a3;
            font-size: 0.67rem;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .ce-cert-more-link:hover {
            background: #4f46e5;
            color: #fff;
            border-color: #4f46e5;
        }

        .company-expire-text {
            font-size: 0.72rem;
            font-weight: 700;
            color: #334155;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .company-days-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.14rem 0.5rem;
            border-radius: 999px;
            font-size: 0.69rem;
            font-weight: 800;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .company-days-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .company-days-pill.d-active {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
        .company-days-pill.d-active .company-days-dot {
            background: #16a34a;
        }

        .company-days-pill.d-warn {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }
        .company-days-pill.d-warn .company-days-dot {
            background: #d97706;
            animation: ceCertPulse 1.5s infinite ease-in-out;
        }

        .company-days-pill.d-expired {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        .company-days-pill.d-expired .company-days-dot {
            background: #dc2626;
            animation: ceCertPulse 1.2s infinite ease-in-out;
        }

        .company-days-pill.d-na {
            background: #f1f5f9;
            color: #94a3b8;
            font-weight: 600;
        }

        @keyframes ceCertPulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.45; transform: scale(1.35); }
        }

        .ce-cert-section-row th {
            background: linear-gradient(135deg, #065f46 0%, #3730a3 100%) !important;
            color: #fff !important;
            font-size: 0.76rem !important;
            letter-spacing: 0.02em;
            padding: 0.44rem 0.82rem !important;
            border-bottom: none !important;
        }

        .ce-cert-stack {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.35rem;
        }

        .ce-cert-meta-sub {
            font-size: 0.7rem;
            color: #64748b;
            font-weight: 600;
            margin-left: 0.25rem;
        }

        .ce-muted-cell {
            color: #94a3b8;
            font-weight: 500;
        }

        .company-skeleton-bar {
            height: 14px;
            border-radius: 6px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: companyShimmer 1.3s infinite linear;
        }

        .company-skeleton-circle {
            width: 42px;
            height: 42px;
            margin: 0 auto;
            border-radius: 999px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: companyShimmer 1.3s infinite linear;
        }

        .company-empty-state {
            text-align: center;
            padding: 2.8rem 1rem;
            color: #64748b;
        }

        .company-empty-state .empty-icon {
            font-size: 2.4rem;
            margin-bottom: 0.5rem;
        }

        .company-pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.9rem 1.2rem;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            flex-wrap: wrap;
        }

        .company-page-info {
            font-size: 0.82rem;
            color: #475569;
            font-weight: 600;
        }

        .company-page-controls {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .company-page-btn {
            min-width: 34px;
            height: 34px;
            padding: 0 0.55rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #334155;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .company-page-btn:hover:not(:disabled) {
            border-color: #4f46e5;
            color: #4f46e5;
            background: #eef2ff;
        }

        .company-page-btn.active {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
        }

        .company-page-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .company-page-dots {
            padding: 0 0.25rem;
            color: #94a3b8;
            font-weight: 700;
        }

        .company-jump-form {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            margin-left: 0.35rem;
        }

        .company-jump-input {
            width: 58px;
            height: 34px;
            padding: 0 0.45rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            text-align: center;
            font-size: 0.82rem;
        }

        /* Company Employee Detail Pop-up (Split Card matching ref #2) */
        #companyEmpModal .modal-content {
            max-width: 790px;
            width: 94%;
            max-height: 92vh;
            display: flex;
            flex-direction: column;
            padding: 0;
            border-radius: 20px;
            overflow: hidden;
            border: none;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.38);
            animation: modalPopIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .ce-modal-topbar {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 65%, #4338ca 100%);
            color: #fff;
            padding: 0.85rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .ce-modal-title-wrap {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
            min-width: 0;
        }

        .ce-modal-title {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #fff;
        }

        .ce-modal-close {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            font-size: 1.3rem;
            line-height: 1;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .ce-modal-close:hover {
            background: rgba(255, 255, 255, 0.28);
            transform: rotate(90deg);
        }

        .ce-modal-split {
            display: grid;
            grid-template-columns: 245px minmax(0, 1fr);
            gap: 1.15rem;
            padding: 1rem 1.25rem 0.95rem;
            background: #fff;
            align-items: start;
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
        }

        .ce-modal-photo-pane {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            position: sticky;
            top: 0;
            padding-top: 0.35rem;
        }

        .ce-modal-photo-btn {
            position: relative;
            display: block;
            width: 100%;
            height: 300px;
            border: 2px solid #c7d2fe;
            background: #f1f5f9;
            padding: 0;
            cursor: zoom-in;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 14px 30px rgba(30, 27, 75, 0.16);
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        }

        .ce-modal-photo-btn:hover {
            transform: translateY(-2px) scale(1.015);
            border-color: #6366f1;
            box-shadow: 0 20px 38px rgba(79, 70, 229, 0.28);
        }

        .ce-modal-photo-btn:hover .ce-modal-photo {
            transform: scale(1.05);
        }

        .ce-modal-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
            transition: transform 0.28s ease;
        }

        .ce-modal-photo-fallback {
            width: 100%;
            height: 300px;
            border-radius: 14px;
            border: 2px dashed #c7d2fe;
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
            color: #3730a3;
            font-size: 3rem;
            font-weight: 800;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
        }

        .ce-modal-photo-fallback small {
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
        }

        .ce-modal-zoom-hint {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(15, 23, 42, 0.78);
            color: #fff;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.26rem 0.72rem;
            border-radius: 999px;
            white-space: nowrap;
            backdrop-filter: blur(4px);
            pointer-events: none;
            transition: all 0.2s ease;
        }

        .ce-modal-photo-btn:hover .ce-modal-zoom-hint {
            background: #4f46e5;
            transform: translateX(-50%) scale(1.05);
        }

        .ce-modal-badge {
            padding: 0.16rem 0.58rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
        }

        .ce-modal-badge.recert {
            background: #22c55e;
            color: #fff;
        }

        .ce-detail-table-wrap {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .ce-detail-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.84rem;
        }

        .ce-detail-table tr {
            border-bottom: 1px solid #e2e8f0;
            transition: background 0.15s ease;
        }

        .ce-detail-table tr:last-child {
            border-bottom: none;
        }

        .ce-detail-table tr:hover td {
            background: #eef2ff;
        }

        .ce-detail-table th {
            width: 128px;
            background: linear-gradient(135deg, #1e1b4b 0%, #2e2a72 100%);
            color: #fff;
            font-weight: 700;
            text-align: left;
            padding: 0.42rem 0.78rem;
            font-size: 0.78rem;
            white-space: nowrap;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .ce-detail-table tr:last-child th {
            border-bottom: none;
        }

        .ce-detail-table td {
            padding: 0.42rem 0.82rem;
            color: #0f172a;
            font-weight: 600;
            word-break: break-word;
            background: #fff;
        }

        .ce-age-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.14rem 0.58rem;
            border-radius: 999px;
            background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
            color: #be123c;
            border: 1px solid #fecdd3;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .ce-modal-footer {
            display: flex;
            gap: 0.6rem;
            justify-content: flex-end;
            flex-wrap: wrap;
            border-top: 1px solid #e2e8f0;
            padding: 0.72rem 1.25rem;
            background: #f8fafc;
            flex-shrink: 0;
        }

        @keyframes companyShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        @keyframes companyFadeUp {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 1024px) {
            .company-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .company-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .company-filter-grid,
            .company-filter-row2,
            .company-stats-grid {
                grid-template-columns: 1fr;
            }
            .ce-modal-split {
                grid-template-columns: 1fr;
            }
            .ce-modal-photo-pane {
                position: static;
                padding-top: 0;
            }
            .ce-modal-photo-btn,
            .ce-modal-photo-fallback {
                max-width: 240px;
                height: 250px;
                margin: 0 auto;
            }
            .ce-detail-table th {
                width: 108px;
            }
        }

        @media print {
            .header, .nav-tabs, .company-filter-card, .company-header-actions, .company-pagination-bar, .company-notice {
                display: none !important;
            }
            #company {
                background: #fff !important;
            }
            .company-table-wrap {
                max-height: none !important;
                overflow: visible !important;
            }
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.25rem;
        }

        .site-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .site-summary-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 1.1rem 1.2rem;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .site-summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981, #34d399);
        }

        .site-summary-card.has-warning::before {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .site-summary-card.has-danger::before {
            background: linear-gradient(90deg, #ef4444, #f87171);
        }

        .site-summary-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.1);
            border-color: #cbd5e1;
        }

        .site-summary-card.is-active {
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2), 0 8px 20px rgba(15, 23, 42, 0.08);
        }

        .site-summary-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.7rem;
        }

        .site-summary-name {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
        }

        .site-summary-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .site-summary-total {
            text-align: right;
            line-height: 1.15;
        }

        .site-summary-total-num {
            font-size: 1.35rem;
            font-weight: 800;
            color: #1e293b;
        }

        .site-summary-total-label {
            font-size: 0.72rem;
            color: #64748b;
            font-weight: 500;
        }

        .site-progress-bar {
            display: flex;
            height: 7px;
            border-radius: 999px;
            overflow: hidden;
            background: #e2e8f0;
            margin-bottom: 0.85rem;
        }

        .site-progress-seg.active {
            background: #10b981;
        }

        .site-progress-seg.expiring {
            background: #f59e0b;
        }

        .site-progress-seg.expired {
            background: #ef4444;
        }

        .site-summary-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.5rem;
        }

        .site-mini-stat {
            border-radius: 10px;
            padding: 0.5rem 0.45rem;
            text-align: center;
            border: 1px solid transparent;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .site-mini-stat:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 5px 12px rgba(15, 23, 42, 0.08);
        }

        .site-mini-stat.active {
            background: #ecfdf5;
            color: #047857;
        }

        .site-mini-stat.active:hover {
            border-color: #6ee7b7;
        }

        .site-mini-stat.expiring {
            background: #fffbeb;
            color: #b45309;
        }

        .site-mini-stat.expiring:hover {
            border-color: #fcd34d;
        }

        .site-mini-stat.expired {
            background: #fef2f2;
            color: #b91c1c;
        }

        .site-mini-stat.expired:hover {
            border-color: #fca5a5;
        }

        .site-mini-value {
            font-size: 1.1rem;
            font-weight: 800;
            line-height: 1.2;
            font-variant-numeric: tabular-nums;
        }

        .site-mini-label {
            font-size: 0.68rem;
            font-weight: 600;
            opacity: 0.9;
            margin-top: 0.1rem;
        }

        .site-mini-pct {
            font-size: 0.66rem;
            opacity: 0.78;
        }

        .site-summary-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 0.55rem;
            padding-top: 0.45rem;
            border-top: 1px dashed #e2e8f0;
            font-size: 0.7rem;
            color: #64748b;
            font-weight: 600;
        }

        .site-summary-cta {
            color: #3b82f6;
            font-weight: 700;
            transition: transform 0.2s ease;
        }

        .site-summary-card:hover .site-summary-cta {
            transform: translateX(3px);
        }

        .site-summary-empty {
            grid-column: 1 / -1;
            text-align: center;
            color: #64748b;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 1rem;
            font-size: 0.9rem;
        }

        .stat-card {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            padding: 1.35rem 1.25rem 1.2rem;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -36px;
            right: -36px;
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.09) 0%, transparent 70%);
            pointer-events: none;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(59, 130, 246, 0.14);
            border-color: #bfdbfe;
        }

        .stat-card.success::before {
            background: linear-gradient(90deg, #10b981, #34d399);
        }

        .stat-card.success::after {
            background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);
        }

        .stat-card.success:hover {
            box-shadow: 0 10px 26px rgba(16, 185, 129, 0.16);
            border-color: #a7f3d0;
        }

        .stat-card.warning::before {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .stat-card.warning::after {
            background: radial-gradient(circle, rgba(245, 158, 11, 0.11) 0%, transparent 70%);
        }

        .stat-card.warning:hover {
            box-shadow: 0 10px 26px rgba(245, 158, 11, 0.2);
            border-color: #fde68a;
        }

        .stat-card.danger::before {
            background: linear-gradient(90deg, #ef4444, #f87171);
        }

        .stat-card.danger::after {
            background: radial-gradient(circle, rgba(239, 68, 68, 0.11) 0%, transparent 70%);
        }

        .stat-card.danger:hover {
            box-shadow: 0 10px 26px rgba(239, 68, 68, 0.2);
            border-color: #fecaca;
        }

        .stat-card.clickable {
            cursor: pointer;
        }

        .stat-card.clickable:active {
            transform: translateY(-1px) scale(0.99);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 0.65rem;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8), 0 3px 10px rgba(59, 130, 246, 0.14);
        }

        .stat-card.success .stat-icon {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8), 0 3px 10px rgba(16, 185, 129, 0.16);
        }

        .stat-card.warning .stat-icon {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8), 0 3px 10px rgba(245, 158, 11, 0.18);
        }

        .stat-card.danger .stat-icon {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8), 0 3px 10px rgba(239, 68, 68, 0.18);
        }

        .stat-value {
            font-size: 2.35rem;
            font-weight: 800;
            line-height: 1.1;
            color: #1e3a8a;
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.02em;
        }

        .stat-card.success .stat-value {
            color: #047857;
        }

        .stat-card.warning .stat-value {
            color: #b45309;
        }

        .stat-card.danger .stat-value {
            color: #b91c1c;
        }

        .stat-label {
            color: #475569;
            font-size: 0.92rem;
            font-weight: 600;
            margin-top: 0.35rem;
        }

        .stat-meta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            margin-top: 0.5rem;
            flex-wrap: wrap;
        }

        .stat-pct-pill {
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.16rem 0.55rem;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #dbeafe;
        }

        .stat-card.success .stat-pct-pill {
            background: #ecfdf5;
            color: #047857;
            border-color: #a7f3d0;
        }

        .stat-card.warning .stat-pct-pill {
            background: #fffbeb;
            color: #b45309;
            border-color: #fde68a;
        }

        .stat-card.danger .stat-pct-pill {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .stat-click-hint {
            font-size: 0.7rem;
            font-weight: 600;
            color: #64748b;
            opacity: 0.85;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .stat-card.warning.clickable:hover .stat-click-hint {
            color: #b45309;
            transform: translateX(2px);
        }

        .stat-card.danger.clickable:hover .stat-click-hint {
            color: #b91c1c;
            transform: translateX(2px);
        }

        .charts-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            align-items: stretch;
        }

        .charts-row > .card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .charts-row > .card > .card-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        @media (max-width: 1100px) {
            .charts-row {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
        }

        /* Page-specific header colors */
        #employees .card-title {
            color: #7c3aed;
            background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #7c3aed;
        }

        #expire .card-title {
            color: #ea580c;
            background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 100%);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #ea580c;
        }

        #logs .card-title {
            color: #0891b2;
            background: linear-gradient(135deg, #f0f9ff 0%, #dbeafe 100%);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #0891b2;
        }

        #users .card-title {
            color: #be185d;
            background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 100%);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #be185d;
            white-space: nowrap;
        }

        #users .card-header {
            gap: 1rem;
            flex-wrap: wrap;
        }

        .users-toolbar-controls {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex: 1 1 380px;
            justify-content: flex-start;
            flex-wrap: wrap;
            min-width: 0;
        }

        .users-search-wrap {
            position: relative;
            flex: 1 1 210px;
            max-width: 300px;
            min-width: 170px;
        }

        .users-search-icon {
            position: absolute;
            left: 0.72rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.85rem;
            color: #be185d;
            pointer-events: none;
            line-height: 1;
        }

        .users-search-input {
            width: 100%;
            padding: 0.56rem 2rem 0.56rem 2.15rem;
            border: 1.5px solid #f9a8d4;
            border-radius: 10px;
            font-size: 0.86rem;
            color: #1e293b;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(190, 24, 93, 0.06);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .users-search-input::placeholder {
            color: #94a3b8;
        }

        .users-search-input:focus {
            outline: none;
            border-color: #be185d;
            box-shadow: 0 0 0 3px rgba(190, 24, 93, 0.14);
        }

        .users-search-clear {
            position: absolute;
            right: 0.45rem;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: #fce7f3;
            color: #9d174d;
            width: 20px;
            height: 20px;
            border-radius: 999px;
            font-size: 0.78rem;
            line-height: 1;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
        }

        .users-search-clear:hover {
            background: #fbcfe8;
            color: #831843;
        }

        .users-search-clear.visible {
            display: inline-flex;
        }

        .users-role-filter-group {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.24rem;
            background: #fdf2f8;
            border: 1.5px solid #fbcfe8;
            border-radius: 11px;
            flex-wrap: wrap;
        }

        .user-role-btn {
            border: none;
            background: transparent;
            color: #9d174d;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.42rem 0.78rem;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            line-height: 1.15;
            white-space: nowrap;
            transition: background 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
        }

        .user-role-btn:hover {
            background: #fce7f3;
            color: #831843;
        }

        .user-role-btn.active {
            background: linear-gradient(135deg, #be185d 0%, #9d174d 100%);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(157, 23, 77, 0.28);
        }

        .user-role-count {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.08rem 0.38rem;
            border-radius: 999px;
            background: rgba(190, 24, 93, 0.12);
            color: #9d174d;
        }

        .user-role-btn.active .user-role-count {
            background: rgba(255, 255, 255, 0.24);
            color: #ffffff;
        }

        .users-count-summary {
            margin-left: auto;
            font-size: 0.82rem;
            font-weight: 600;
            color: #9d174d;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(190, 24, 93, 0.18);
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            white-space: nowrap;
        }

        .users-empty-row td {
            text-align: center;
            padding: 2rem 1rem !important;
            color: #64748b;
            background: #fffafc;
        }

        .users-reset-inline-btn {
            margin-top: 0.55rem;
            border: 1px solid #f9a8d4;
            background: #fdf2f8;
            color: #9d174d;
            padding: 0.34rem 0.85rem;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
        }

        .users-reset-inline-btn:hover {
            background: #fce7f3;
            color: #831843;
        }

        @media (max-width: 960px) {
            .users-toolbar-controls {
                order: 3;
                flex-basis: 100%;
            }
            .users-search-wrap {
                max-width: none;
            }
        }

        /* Menu Visibility Permissions Modal */
        .menu-perm-modal-content {
            max-width: 720px;
            width: 95%;
            max-height: 90vh;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .menu-perm-modal-header {
            background: linear-gradient(135deg, #be185d 0%, #9d174d 100%);
            color: #ffffff;
            padding: 0.95rem 1.35rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-shrink: 0;
        }

        .menu-perm-header-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .menu-perm-header-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .menu-perm-modal-header h3 {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 700;
            color: #ffffff;
        }

        .menu-perm-subtitle {
            margin: 0.15rem 0 0;
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.86);
        }

        .menu-perm-close {
            border: none;
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            font-size: 1.3rem;
            line-height: 1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background 0.18s ease;
        }

        .menu-perm-close:hover {
            background: rgba(255, 255, 255, 0.34);
        }

        .menu-perm-body {
            padding: 0.95rem 1.35rem;
            background: #ffffff;
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
        }

        .menu-perm-note {
            font-size: 0.78rem;
            color: #831843;
            background: #fdf2f8;
            border: 1px solid #fbcfe8;
            border-left: 4px solid #be185d;
            border-radius: 10px;
            padding: 0.55rem 0.85rem;
            margin-bottom: 0.75rem;
            line-height: 1.4;
        }

        .menu-perm-table-wrap {
            border: 1px solid #f1d0e0;
            border-radius: 12px;
            overflow-x: auto;
        }

        .menu-perm-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 520px;
        }

        .menu-perm-table thead th {
            background: #fdf2f8;
            color: #9d174d;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 0.6rem 0.7rem;
            border-bottom: 1px solid #fbcfe8;
            text-align: center;
            white-space: nowrap;
        }

        .menu-perm-table thead th:first-child {
            text-align: left;
            padding-left: 1rem;
        }

        .menu-perm-table tbody td {
            padding: 0.56rem 0.7rem;
            border-bottom: 1px solid #f1f5f9;
            text-align: center;
            vertical-align: middle;
        }

        .menu-perm-table tbody tr:last-child td {
            border-bottom: none;
        }

        .menu-perm-table tbody tr:hover td {
            background: #fffafc;
        }

        .menu-perm-section-row td {
            background: #fdf2f8;
            color: #9d174d;
            font-size: 0.74rem;
            font-weight: 700;
            text-align: left !important;
            padding: 0.45rem 1rem !important;
            border-top: 1px solid #fbcfe8;
            border-bottom: 1px solid #fbcfe8;
            letter-spacing: 0.02em;
        }

        .menu-perm-page-cell {
            text-align: left !important;
            padding-left: 1rem !important;
        }

        .menu-perm-page-name {
            font-weight: 700;
            font-size: 0.88rem;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .menu-perm-page-desc {
            font-size: 0.74rem;
            color: #64748b;
            margin-top: 0.12rem;
        }

        .menu-perm-lock-hint {
            display: inline-block;
            margin-left: 0.35rem;
            font-size: 0.68rem;
            font-weight: 600;
            color: #9d174d;
            background: #fce7f3;
            padding: 0.08rem 0.42rem;
            border-radius: 999px;
        }

        .menu-perm-switch {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 24px;
            cursor: pointer;
            margin: 0;
        }

        .menu-perm-switch input {
            opacity: 0;
            width: 0;
            height: 0;
            position: absolute;
        }

        .menu-perm-slider {
            position: absolute;
            inset: 0;
            background: #cbd5e1;
            border-radius: 999px;
            transition: background 0.2s ease, box-shadow 0.2s ease;
        }

        .menu-perm-slider::before {
            content: "";
            position: absolute;
            width: 18px;
            height: 18px;
            left: 3px;
            top: 3px;
            background: #ffffff;
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s ease;
        }

        .menu-perm-switch input:checked + .menu-perm-slider {
            background: linear-gradient(135deg, #be185d 0%, #9d174d 100%);
        }

        .menu-perm-switch input:checked + .menu-perm-slider::before {
            transform: translateX(20px);
        }

        .menu-perm-switch input:focus-visible + .menu-perm-slider {
            box-shadow: 0 0 0 3px rgba(190, 24, 93, 0.25);
        }

        .menu-perm-switch input:disabled + .menu-perm-slider {
            opacity: 0.58;
            cursor: not-allowed;
        }

        .menu-perm-footer {
            padding: 0.85rem 1.35rem;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            align-items: center;
            flex-shrink: 0;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .menu-perm-footer-right {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        /* Bulk Role Edit Trigger & Modal */
        .bulk-role-btn-trigger {
            border: 1px solid rgba(190, 24, 93, 0.28);
            background: #fdf2f8;
            color: #9d174d;
            border-radius: 10px;
            padding: 0.6rem 0.95rem;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: background 0.18s ease, transform 0.18s ease, border-color 0.18s ease;
        }
        .bulk-role-btn-trigger:hover {
            background: #fce7f3;
            border-color: rgba(190, 24, 93, 0.48);
            transform: translateY(-1px);
        }
        .bulk-role-btn-trigger.has-selection {
            background: linear-gradient(135deg, #be185d 0%, #9d174d 100%);
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 4px 12px rgba(157, 23, 77, 0.26);
        }
        .user-check-col {
            width: 44px;
            text-align: center !important;
        }
        .user-row-check {
            width: 17px;
            height: 17px;
            accent-color: #be185d;
            cursor: pointer;
            vertical-align: middle;
        }
        .user-row-check:disabled {
            cursor: not-allowed;
            opacity: 0.45;
        }
        .bulk-role-target-box {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            background: #fdf2f8;
            border: 1px solid #fbcfe8;
            border-radius: 10px;
            padding: 0.75rem 0.95rem;
            margin-bottom: 0.85rem;
        }
        .bulk-role-target-box label {
            font-size: 0.84rem;
            font-weight: 700;
            color: #831843;
            white-space: nowrap;
        }
        .bulk-role-target-box select {
            flex: 1;
            min-width: 190px;
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            border: 1px solid #f9a8d4;
            font-size: 0.88rem;
            font-weight: 600;
            color: #1e293b;
            background: #ffffff;
        }
        .bulk-role-tools {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.55rem;
            font-size: 0.8rem;
            color: #64748b;
            flex-wrap: wrap;
        }
        .bulk-role-list {
            border: 1px solid #f1d0e0;
            border-radius: 10px;
            max-height: 290px;
            overflow-y: auto;
            background: #ffffff;
        }
        .bulk-role-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.52rem 0.85rem;
            border-bottom: 1px solid #f1f5f9;
            cursor: pointer;
            transition: background 0.14s ease;
        }
        .bulk-role-item:last-child { border-bottom: none; }
        .bulk-role-item:hover { background: #fffafc; }
        .bulk-role-item-info { flex: 1; min-width: 0; }
        .bulk-role-item-name {
            font-size: 0.84rem;
            font-weight: 700;
            color: #1e293b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .bulk-role-item-sub {
            font-size: 0.74rem;
            color: #64748b;
        }
        .bulk-role-badge {
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.14rem 0.52rem;
            border-radius: 999px;
            text-transform: uppercase;
            background: #f1f5f9;
            color: #475569;
            flex-shrink: 0;
        }
        .bulk-role-badge.r-admin { background: #fef3c7; color: #92400e; }
        .bulk-role-badge.r-editor { background: #fce7f3; color: #9d174d; }
        .bulk-role-badge.r-user { background: #dbeafe; color: #1e40af; }
        .bulk-role-badge.r-viewer { background: #f1f5f9; color: #475569; }

        .menu-perm-btn-trigger {
            background: linear-gradient(135deg, #9d174d 0%, #7c2d7c 100%);
            color: #ffffff;
            border: none;
            padding: 0.6rem 1.1rem;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            box-shadow: 0 2px 8px rgba(157, 23, 77, 0.22);
            transition: transform 0.15s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }

        .menu-perm-btn-trigger:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(157, 23, 77, 0.3);
        }

        .card-content {
            padding: 1.5rem;
        }

        .filters {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .filter-group label {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 500;
        }

        .filter-group select,
        .filter-group input {
            padding: 0.4rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.8rem;
            min-width: 120px;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .table th {
            padding: 0.5rem 0.3rem;
            text-align: center;
            font-weight: 600;
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
            font-size: 0.7rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            letter-spacing: 0.025em;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }

        /* Dashboard page table headers */
        #dashboard .table th {
            background: linear-gradient(135deg, #059669 0%, #047857 50%, #065f46 100%);
            border-bottom: 3px solid #064e3b;
        }

        #dashboard .table th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #10b981 0%, #059669 100%);
        }

        #dashboard .table th:hover {
            background: linear-gradient(135deg, #064e3b 0%, #059669 50%, #047857 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.3);
        }

        #dashboard .table th:hover::after {
            background: linear-gradient(90deg, #34d399 0%, #10b981 100%);
            height: 3px;
        }

        /* Employees page table headers */
        #employees .table th {
            background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 50%, #5b21b6 100%);
            border-bottom: 3px solid #581c87;
        }

        #employees .table th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #a855f7 0%, #7c3aed 100%);
        }

        #employees .table th:hover {
            background: linear-gradient(135deg, #581c87 0%, #7c3aed 50%, #6d28d9 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(124, 58, 237, 0.3);
        }

        #employees .table th:hover::after {
            background: linear-gradient(90deg, #c084fc 0%, #a855f7 100%);
            height: 3px;
        }

        /* Expire page table headers */
        #expire .table th {
            background: linear-gradient(135deg, #ea580c 0%, #dc2626 50%, #b91c1c 100%);
            border-bottom: 3px solid #991b1b;
        }

        #expire .table th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #f97316 0%, #ea580c 100%);
        }

        #expire .table th:hover {
            background: linear-gradient(135deg, #991b1b 0%, #ea580c 50%, #dc2626 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(234, 88, 12, 0.3);
        }

        #expire .table th:hover::after {
            background: linear-gradient(90deg, #fb923c 0%, #f97316 100%);
            height: 3px;
        }

        /* Logs page table headers */
        #logs .table th {
            background: linear-gradient(135deg, #0891b2 0%, #0e7490 50%, #155e75 100%);
            border-bottom: 3px solid #164e63;
        }

        #logs .table th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #06b6d4 0%, #0891b2 100%);
        }

        #logs .table th:hover {
            background: linear-gradient(135deg, #164e63 0%, #0891b2 50%, #0e7490 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(8, 145, 178, 0.3);
        }

        #logs .table th:hover::after {
            background: linear-gradient(90deg, #22d3ee 0%, #06b6d4 100%);
            height: 3px;
        }

        /* Users page table headers */
        #users .table th {
            background: linear-gradient(135deg, #be185d 0%, #9d174d 50%, #831843 100%);
            border-bottom: 3px solid #701a75;
        }

        #users .table th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #ec4899 0%, #be185d 100%);
        }

        #users .table th:hover {
            background: linear-gradient(135deg, #701a75 0%, #be185d 50%, #9d174d 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(190, 24, 93, 0.3);
        }

        #users .table th:hover::after {
            background: linear-gradient(90deg, #f472b6 0%, #ec4899 100%);
            height: 3px;
        }

        /* Common table header effects */
        .table th::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.08) 0%, transparent 100%);
            pointer-events: none;
        }

        .table th:last-child {
            border-right: none;
        }

        .table td {
            padding: 0.5rem 0.4rem;
            border-bottom: 1px solid #f1f5f9;
            text-align: center;
            font-size: 0.8rem;
            vertical-align: middle;
        }

        /* Employee names in Employee Management table */
        #employees .table td:nth-child(3) {
            font-size: 0.8rem;
            font-weight: normal;
            color: inherit;
        }

        .table tr:hover {
            background: #f8fafc;
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-expiring {
            background: #fef3c7;
            color: #92400e;
        }

        .status-expired {
            background: #fee2e2;
            color: #991b1b;
        }

        .employee-photo {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e2e8f0;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .employee-photo:hover {
            transform: scale(1.1);
        }

        .photo-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .photo-modal.active {
            display: flex;
        }

        .photo-modal-content {
            position: relative;
            max-width: 90vw;
            max-height: 90vh;
            width: auto;
            height: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .photo-modal img {
            max-width: 100%;
            max-height: 70vh;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
            background: white;
            display: block;
        }

        .photo-close {
            position: absolute;
            top: -40px;
            right: 0;
            background: white;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .photo-close:hover {
            background: #f3f4f6;
        }

        .employee-info {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 1rem auto 0;
            width: 100%;
        }

        .employee-info h3 {
            margin: 0 0 0.5rem 0;
            color: #1e293b;
            font-size: 1.1rem;
        }

        .employee-info p {
            margin: 0;
            color: #64748b;
            font-size: 0.9rem;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes modalPopIn {
            0% { opacity: 0; transform: translateY(18px) scale(0.94); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes popupRowFade {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes popupBarFill {
            from { transform: scaleX(0); }
            to { transform: scaleX(1); }
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(5px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
            animation: modalFadeIn 0.2s ease both;
        }

        .modal-content {
            background: white;
            border-radius: 18px;
            padding: 0;
            width: 92%;
            max-width: 700px;
            max-height: 90vh;
            overflow: hidden;
            box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.35);
        }

        .modal.active .modal-content {
            animation: modalPopIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        /* Modern Dashboard Detail Modal (#siteAlertModal) */
        #siteAlertModal .modal-content {
            max-width: 1180px;
            width: 95vw;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 24px 64px -16px rgba(15, 23, 42, 0.28);
            overflow: hidden;
        }

        #siteAlertModal .modal-header {
            background: #ffffff;
            color: #0f172a;
            padding: 1.1rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-shrink: 0;
        }

        #siteAlertModal .modal-header::before {
            display: none;
            content: none;
        }

        .sa-header-left {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            min-width: 0;
        }

        .sa-header-emblem {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .sa-header-emblem.tone-danger { background: #fef2f2; color: #dc2626; border-color: #fecaca; }
        .sa-header-emblem.tone-warning { background: #fffbeb; color: #d97706; border-color: #fde68a; }
        .sa-header-emblem.tone-success { background: #ecfdf5; color: #059669; border-color: #a7f3d0; }
        .sa-header-emblem.tone-info { background: #eff6ff; color: #2563eb; border-color: #bfdbfe; }

        .sa-header-emblem svg {
            width: 20px;
            height: 20px;
        }

        .sa-header-copy {
            min-width: 0;
        }

        #siteAlertModal .modal-title {
            margin: 0;
            font-size: 1.12rem;
            font-weight: 700;
            color: #0f172a;
            text-shadow: none;
            line-height: 1.25;
            letter-spacing: -0.01em;
            display: block;
            font-variant-numeric: tabular-nums;
        }

        #siteAlertModal .modal-title::before {
            display: none;
            content: none;
        }

        .sa-header-subtitle {
            margin: 0.18rem 0 0;
            font-size: 0.78rem;
            color: #64748b;
            line-height: 1.35;
        }

        #siteAlertModal .sa-close-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        #siteAlertModal .sa-close-btn:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        #siteAlertModal .sa-close-btn:focus-visible {
            outline: 2px solid #2563eb;
            outline-offset: 2px;
        }

        #siteAlertModal .modal-body {
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 0;
            flex: 1;
            overflow: hidden;
            background: #ffffff;
        }

        #siteAlertSummary {
            margin: 0;
            padding: 1rem 1.5rem 0.95rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            flex-shrink: 0;
        }

        .sa-metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(165px, 1fr));
            gap: 0.75rem;
            margin-bottom: 0.9rem;
        }

        .sa-metric-btn {
            appearance: none;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.2rem;
            padding: 0.75rem 0.95rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            text-align: left;
            cursor: pointer;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, transform 0.16s ease, background-color 0.16s ease;
        }

        .sa-metric-btn:hover {
            border-color: #cbd5e1;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }

        .sa-metric-btn:focus-visible {
            outline: 2px solid #2563eb;
            outline-offset: 2px;
        }

        .sa-metric-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            white-space: nowrap;
        }

        .sa-metric-row {
            display: flex;
            align-items: baseline;
            gap: 0.45rem;
            width: 100%;
        }

        .sa-metric-num {
            font-size: 1.55rem;
            font-weight: 700;
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
            color: #0f172a;
        }

        .sa-metric-sub {
            font-size: 0.72rem;
            color: #94a3b8;
            font-variant-numeric: tabular-nums;
        }

        .sa-metric-btn.tone-danger .sa-metric-num { color: #dc2626; }
        .sa-metric-btn.tone-orange .sa-metric-num { color: #ea580c; }
        .sa-metric-btn.tone-crimson .sa-metric-num { color: #991b1b; }
        .sa-metric-btn.tone-warning .sa-metric-num { color: #d97706; }
        .sa-metric-btn.tone-success .sa-metric-num { color: #059669; }
        .sa-metric-btn.tone-info .sa-metric-num { color: #2563eb; }

        .sa-metric-btn.is-active {
            border-color: #0f172a;
            box-shadow: 0 0 0 2px rgba(15, 23, 42, 0.08);
        }
        .sa-metric-btn.is-active.tone-danger { border-color: #dc2626; background: #fffafa; box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.12); }
        .sa-metric-btn.is-active.tone-orange { border-color: #ea580c; background: #fffaf5; box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.12); }
        .sa-metric-btn.is-active.tone-crimson { border-color: #991b1b; background: #fff8f8; box-shadow: 0 0 0 2px rgba(153, 27, 27, 0.12); }
        .sa-metric-btn.is-active.tone-warning { border-color: #d97706; background: #fffdf5; box-shadow: 0 0 0 2px rgba(217, 119, 6, 0.12); }
        .sa-metric-btn.is-active.tone-success { border-color: #059669; background: #f6fef9; box-shadow: 0 0 0 2px rgba(5, 150, 105, 0.12); }
        .sa-metric-btn.is-active.tone-info { border-color: #2563eb; background: #f5f9ff; box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.12); }

        .sa-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .sa-site-bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
            min-width: 0;
        }

        .sa-filter-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #475569;
            white-space: nowrap;
        }

        .sa-site-segmented {
            display: inline-flex;
            align-items: center;
            gap: 0.2rem;
            padding: 3px;
            background: #e2e8f0;
            border-radius: 10px;
            flex-wrap: wrap;
        }

        .sa-site-tab {
            appearance: none;
            border: none;
            background: transparent;
            color: #475569;
            font-size: 0.76rem;
            font-weight: 600;
            padding: 0.36rem 0.7rem;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            white-space: nowrap;
            transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        }

        .sa-site-tab:hover {
            color: #0f172a;
        }

        .sa-site-tab.is-active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12);
        }

        .sa-site-tab-count {
            font-size: 0.71rem;
            font-weight: 600;
            color: #64748b;
            font-variant-numeric: tabular-nums;
        }

        .sa-site-tab.is-active .sa-site-tab-count {
            color: #2563eb;
        }

        .sa-site-select {
            height: 36px;
            padding: 0 0.75rem;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
            color: #0f172a;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            outline: none;
        }

        .sa-site-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .sa-toolbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex: 1;
            justify-content: flex-end;
            min-width: 240px;
        }

        .sa-search-wrap {
            position: relative;
            flex: 1;
            max-width: 310px;
            min-width: 190px;
        }

        .sa-search-icon {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: #94a3b8;
            pointer-events: none;
        }

        .sa-search-input {
            width: 100%;
            height: 36px;
            padding: 0 0.8rem 0 2.15rem;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 0.8rem;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .sa-search-input::placeholder {
            color: #94a3b8;
        }

        .sa-search-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .sa-result-meta {
            font-size: 0.76rem;
            font-weight: 500;
            color: #64748b;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .sa-dash-sync-btn {
            height: 34px;
            padding: 0 0.78rem;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            font-size: 0.76rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .sa-dash-sync-btn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .sa-dash-sync-btn.is-on {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        .sa-progress-track {
            height: 6px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
            display: flex;
            margin-bottom: 0.85rem;
            transform-origin: left center;
            animation: popupBarFill 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        #siteAlertModal .sa-table-wrap {
            flex: 1;
            min-height: 0;
            overflow: auto;
            background: #ffffff;
            border: none;
            border-radius: 0;
            box-shadow: none;
        }

        #siteAlertModal .sa-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.8rem;
        }

        #siteAlertModal .sa-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #f8fafc !important;
            color: #475569 !important;
            font-size: 0.72rem !important;
            font-weight: 600 !important;
            text-transform: none !important;
            letter-spacing: 0.01em !important;
            text-shadow: none !important;
            box-shadow: none !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 0.68rem 0.65rem !important;
            white-space: nowrap !important;
            text-align: left;
            vertical-align: middle;
        }

        #siteAlertModal .sa-table thead th.col-center { text-align: center; }
        #siteAlertModal .sa-table thead th.col-right { text-align: right; }

        #siteAlertModal .sa-table tbody tr {
            background: #ffffff;
            transition: background-color 0.14s ease;
        }

        #siteAlertModal .sa-table tbody tr:hover {
            background: #f8fafc;
        }

        #siteAlertModal .sa-table tbody td {
            padding: 0.58rem 0.65rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            color: #334155;
            font-size: 0.79rem;
            line-height: 1.35;
        }

        #siteAlertModal .sa-table tbody tr:last-child td {
            border-bottom: none;
        }

        .sa-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #e2e8f0;
            display: block;
            margin: 0 auto;
            cursor: pointer;
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }

        .sa-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.16);
        }

        .sa-en-cell {
            font-family: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.77rem;
            font-weight: 600;
            color: #0f172a;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
            text-align: center;
        }

        .sa-name-primary {
            font-weight: 600;
            color: #0f172a;
            font-size: 0.81rem;
            line-height: 1.3;
        }

        .sa-name-meta {
            font-size: 0.71rem;
            color: #64748b;
            margin-top: 0.1rem;
            font-weight: 500;
        }

        .sa-muted-cell {
            color: #475569;
            font-size: 0.76rem;
        }

        .sa-date-cell {
            font-family: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.76rem;
            color: #334155;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
            text-align: center;
        }

        .sa-days-cell {
            font-family: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.79rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
            text-align: right;
        }

        .sa-days-cell.is-expired { color: #dc2626; }
        .sa-days-cell.is-critical { color: #d97706; }
        .sa-days-cell.is-ok { color: #059669; }

        .sa-status-text {
            font-size: 0.74rem;
            font-weight: 600;
            white-space: nowrap;
            display: inline-block;
        }

        .sa-status-text.status-expired { color: #dc2626; }
        .sa-status-text.status-expiring-soon { color: #d97706; }
        .sa-status-text.status-active { color: #059669; }

        .sa-recert-tag {
            display: inline-block;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 0.16rem 0.45rem;
            border-radius: 6px;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .sa-empty-state {
            padding: 2.5rem 1.5rem;
            text-align: center;
            color: #64748b;
        }

        .sa-empty-title {
            font-size: 0.92rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.3rem;
        }

        .sa-empty-desc {
            font-size: 0.79rem;
            color: #94a3b8;
            margin-bottom: 0.85rem;
        }

        .sa-empty-reset {
            padding: 0.42rem 0.9rem;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
        }

        .sa-empty-reset:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        #siteAlertEmployeesTable tr.popup-row-anim {
            animation: popupRowFade 0.18s ease both;
        }

        @media (max-width: 768px) {
            #siteAlertModal .modal-content {
                width: 98vw;
                max-height: 92vh;
                border-radius: 14px;
            }
            #siteAlertModal .modal-header,
            #siteAlertSummary {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            .sa-toolbar-right {
                width: 100%;
                justify-content: space-between;
            }
            .sa-search-wrap {
                max-width: none;
            }
        }

        /* Logo Upload & Resize Modal (#logoModal) */
        #logoModal .modal-content {
            max-width: 540px;
            width: 95vw;
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 24px 64px -16px rgba(15, 23, 42, 0.28);
            overflow: hidden;
        }

        #logoModal .modal-header {
            background: #ffffff;
            color: #0f172a;
            padding: 1.05rem 1.35rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        #logoModal .modal-header::before,
        #logoModal .modal-title::before {
            display: none;
            content: none;
        }

        #logoModal .modal-title {
            margin: 0;
            font-size: 1.06rem;
            font-weight: 700;
            color: #0f172a;
            text-shadow: none;
            display: block;
            line-height: 1.25;
        }

        .logo-modal-subtitle {
            margin: 0.16rem 0 0;
            font-size: 0.76rem;
            color: #64748b;
        }

        #logoModal .modal-body {
            padding: 1.15rem 1.35rem 1.25rem;
        }

        .logo-stage-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1.05rem 1rem 0.9rem;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-bottom: 1rem;
        }

        .logo-canvas-frame {
            position: relative;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #cbd5e1;
            box-shadow: 0 10px 24px -10px rgba(15, 23, 42, 0.22);
            background-color: #ffffff;
            background-image:
                linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
                linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
                linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
            background-size: 16px 16px;
            background-position: 0 0, 0 8px, 8px -8px, -8px 0;
            user-select: none;
            touch-action: none;
        }

        .logo-canvas-frame.is-draggable {
            cursor: grab;
        }

        .logo-canvas-frame.is-dragging {
            cursor: grabbing;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16), 0 10px 24px -10px rgba(15, 23, 42, 0.22);
        }

        #logoEditorCanvas {
            width: 100%;
            height: 100%;
            display: block;
        }

        #logoPreviewImg {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .logo-stage-hint {
            margin-top: 0.55rem;
            font-size: 0.73rem;
            color: #64748b;
        }

        #logoFileInfo {
            margin-top: 0.28rem;
            font-size: 0.76rem;
            font-weight: 600;
            color: #334155;
            font-variant-numeric: tabular-nums;
            text-align: center;
        }

        .logo-editor-controls {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            margin-bottom: 1rem;
        }

        .logo-editor-controls.is-disabled {
            opacity: 0.52;
            pointer-events: none;
        }

        .logo-control-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.35rem;
        }

        .logo-control-label {
            font-size: 0.76rem;
            font-weight: 600;
            color: #334155;
        }

        .logo-zoom-readout {
            font-family: 'IBM Plex Mono', ui-monospace, monospace;
            font-size: 0.75rem;
            font-weight: 700;
            color: #2563eb;
            font-variant-numeric: tabular-nums;
        }

        .logo-zoom-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo-step-btn {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            font-size: 0.95rem;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
            flex-shrink: 0;
            transition: background-color 0.14s ease, border-color 0.14s ease;
        }

        .logo-step-btn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .logo-zoom-slider {
            flex: 1;
            accent-color: #2563eb;
            cursor: pointer;
            height: 6px;
        }

        .logo-center-btn {
            height: 30px;
            padding: 0 0.65rem;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            font-size: 0.73rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.14s ease, color 0.14s ease;
        }

        .logo-center-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .logo-options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .logo-seg-group {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: 1fr;
            gap: 3px;
            padding: 3px;
            background: #e2e8f0;
            border-radius: 9px;
        }

        .logo-seg-btn {
            appearance: none;
            border: none;
            background: transparent;
            color: #475569;
            font-size: 0.73rem;
            font-weight: 600;
            padding: 0.36rem 0.35rem;
            border-radius: 7px;
            cursor: pointer;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
            transition: background-color 0.14s ease, color 0.14s ease, box-shadow 0.14s ease;
        }

        .logo-seg-btn:hover {
            color: #0f172a;
        }

        .logo-seg-btn.is-active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12);
        }

        .logo-file-picker {
            padding: 0.7rem 0.85rem;
            border-radius: 10px;
            border: 1px dashed #cbd5e1;
            background: #f8fafc;
        }

        .logo-file-picker label {
            display: block;
            font-size: 0.76rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.35rem;
        }

        .logo-file-picker input[type="file"] {
            width: 100%;
            font-size: 0.78rem;
            color: #475569;
        }

        .logo-modal-footer {
            margin-top: 1.15rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
            display: flex;
            gap: 0.65rem;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo-bg-remove-box {
            padding: 0.65rem 0.8rem;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
        }

        .logo-toggle-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .logo-check-label {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.77rem;
            font-weight: 600;
            color: #1e293b;
            cursor: pointer;
            user-select: none;
        }

        .logo-check-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #2563eb;
            cursor: pointer;
        }

        .logo-tol-row {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            padding-top: 0.35rem;
            border-top: 1px solid #e2e8f0;
        }

        .logo-tol-row.is-hidden {
            display: none;
        }

        @media (max-width: 520px) {
            .logo-options-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Smaller modal for user management */
        #userModal .modal-content {
            max-width: 450px;
            width: 95%;
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.25rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .modal-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .modal-title {
            font-size: 1.35rem;
            font-weight: 600;
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .modal-title::before {
            content: '👤';
            font-size: 1.5rem;
        }

        #userModal .modal-title::before {
            content: '👥';
            font-size: 1.5rem;
        }

        .emp-modal-title-wrap {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            min-width: 0;
            position: relative;
            z-index: 1;
        }

        .emp-history-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.42rem;
            padding: 0.36rem 0.78rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.38);
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            backdrop-filter: blur(6px);
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.16);
            transition: background 0.18s ease, transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
            white-space: nowrap;
        }

        .emp-history-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.7);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.24);
        }

        .emp-history-btn:active {
            transform: scale(0.97);
        }

        .emp-history-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 0.38rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.94);
            color: #4f46e5;
            font-size: 0.72rem;
            font-weight: 800;
            line-height: 1;
        }

        #employeeHistoryModal {
            z-index: 1200;
        }

        #employeeHistoryModal .modal-content {
            max-width: 720px;
            width: 94%;
            max-height: 88vh;
            padding: 0;
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border: none;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.38);
            animation: modalPopIn 0.26s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .emp-hist-topbar {
            background: linear-gradient(135deg, #312e81 0%, #4f46e5 55%, #7c3aed 100%);
            color: #fff;
            padding: 0.95rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            flex-shrink: 0;
        }

        .emp-hist-head {
            display: flex;
            align-items: center;
            gap: 0.78rem;
            min-width: 0;
        }

        .emp-hist-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            object-fit: cover;
            object-position: top center;
            border: 2px solid rgba(255, 255, 255, 0.72);
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.16);
        }

        .emp-hist-avatar-fb {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            border: 2px solid rgba(255, 255, 255, 0.55);
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            font-weight: 800;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .emp-hist-title {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .emp-hist-sub {
            margin-top: 0.16rem;
            font-size: 0.79rem;
            color: rgba(255, 255, 255, 0.88);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .emp-hist-body {
            padding: 0.95rem 1.2rem;
            background: #f8fafc;
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
        }

        .emp-hist-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
            flex-wrap: wrap;
            margin-bottom: 0.85rem;
        }

        .emp-hist-tabs {
            display: inline-flex;
            background: #e2e8f0;
            padding: 3px;
            border-radius: 10px;
            gap: 3px;
        }

        .emp-hist-tab {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.34rem 0.75rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .emp-hist-tab:hover {
            color: #1e293b;
        }

        .emp-hist-tab.active {
            background: #fff;
            color: #4f46e5;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.1);
        }

        .emp-hist-summary {
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
        }

        .emp-hist-list {
            display: flex;
            flex-direction: column;
            gap: 0.72rem;
        }

        .emp-hist-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #6366f1;
            border-radius: 12px;
            padding: 0.78rem 0.92rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .emp-hist-item:hover {
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
        }

        .emp-hist-item.t-add { border-left-color: #10b981; }
        .emp-hist-item.t-edit { border-left-color: #4f46e5; }
        .emp-hist-item.t-hide,
        .emp-hist-item.t-unhide { border-left-color: #f59e0b; }
        .emp-hist-item.t-delete,
        .emp-hist-item.t-permanent_delete { border-left-color: #ef4444; }
        .emp-hist-item.t-restore { border-left-color: #0d9488; }

        .emp-hist-item-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 0.48rem;
        }

        .emp-hist-item-left {
            display: flex;
            align-items: center;
            gap: 0.48rem;
            flex-wrap: wrap;
        }

        .emp-hist-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.14rem 0.55rem;
            border-radius: 999px;
            font-size: 0.69rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .emp-hist-badge.t-add { background: #dcfce7; color: #166534; }
        .emp-hist-badge.t-edit { background: #e0e7ff; color: #3730a3; }
        .emp-hist-badge.t-hide,
        .emp-hist-badge.t-unhide { background: #fef3c7; color: #92400e; }
        .emp-hist-badge.t-delete,
        .emp-hist-badge.t-permanent_delete { background: #fee2e2; color: #991b1b; }
        .emp-hist-badge.t-restore { background: #ccfbf1; color: #115e59; }

        .emp-hist-by {
            font-size: 0.8rem;
            font-weight: 700;
            color: #1e293b;
        }

        .emp-hist-time {
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            white-space: nowrap;
        }

        .emp-hist-changes {
            display: flex;
            flex-direction: column;
            gap: 0.36rem;
            padding-top: 0.42rem;
            border-top: 1px dashed #e2e8f0;
        }

        .emp-hist-diff-row {
            display: grid;
            grid-template-columns: 112px minmax(0, 1fr);
            gap: 0.5rem;
            align-items: start;
            font-size: 0.79rem;
        }

        .emp-hist-field {
            font-weight: 700;
            color: #475569;
            padding-top: 0.12rem;
        }

        .emp-hist-vals {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.34rem;
            min-width: 0;
        }

        .emp-hist-old {
            display: inline-block;
            padding: 0.12rem 0.46rem;
            border-radius: 6px;
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
            text-decoration: line-through;
            word-break: break-word;
            max-width: 100%;
        }

        .emp-hist-arrow {
            color: #64748b;
            font-weight: 800;
            font-size: 0.82rem;
        }

        .emp-hist-new {
            display: inline-block;
            padding: 0.12rem 0.46rem;
            border-radius: 6px;
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            font-weight: 700;
            word-break: break-word;
            max-width: 100%;
        }

        .emp-hist-note {
            font-size: 0.8rem;
            color: #475569;
            padding-top: 0.2rem;
        }

        .emp-hist-empty {
            text-align: center;
            padding: 2.6rem 1.2rem;
            background: #fff;
            border: 1.5px dashed #cbd5e1;
            border-radius: 14px;
            color: #64748b;
        }

        .emp-hist-empty-icon {
            font-size: 2.2rem;
            margin-bottom: 0.45rem;
        }

        .emp-hist-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.6rem;
            border-top: 1px solid #e2e8f0;
            padding: 0.72rem 1.2rem;
            background: #fff;
            flex-shrink: 0;
        }

        @media (max-width: 640px) {
            .emp-hist-diff-row {
                grid-template-columns: 1fr;
                gap: 0.2rem;
            }
            .emp-history-btn {
                font-size: 0.76rem;
                padding: 0.3rem 0.64rem;
            }
        }

        /* Employees Page: All Edit History Button & Modal */
        .emp-page-history-btn {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .emp-page-history-btn:hover {
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.36);
        }

        /* Employees Page: Pending Expire Update Button & Modal */
        .pending-expire-btn {
            background: linear-gradient(135deg, #0f766e 0%, #059669 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            gap: 0.42rem;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.24);
            position: relative;
        }

        .pending-expire-btn:hover {
            background: linear-gradient(135deg, #0d9488 0%, #047857 100%);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.36);
        }

        .pending-expire-btn.has-items {
            background: linear-gradient(135deg, #d97706 0%, #ea580c 100%);
            box-shadow: 0 4px 14px rgba(217, 119, 6, 0.34);
        }

        .pending-expire-btn.has-items:hover {
            background: linear-gradient(135deg, #b45309 0%, #c2410c 100%);
            box-shadow: 0 6px 18px rgba(217, 119, 6, 0.46);
        }

        .pending-expire-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.24);
            color: #fff;
            line-height: 1;
        }

        .pending-expire-btn.has-items .pending-expire-count {
            background: #fff;
            color: #c2410c;
        }

        .pending-expire-row-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.22rem;
            margin-top: 0.22rem;
            padding: 0.14rem 0.45rem;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 700;
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fcd34d;
            white-space: nowrap;
            cursor: pointer;
        }

        .pending-expire-row-tag:hover {
            background: #fde68a;
            color: #92400e;
        }

        #pendingExpireModal {
            z-index: 1140;
        }

        #pendingExpireModal .modal-content {
            max-width: 1180px;
            width: 96%;
            max-height: 92vh;
            padding: 0;
            border-radius: 16px;
            overflow: visible;
            display: flex;
            flex-direction: column;
            border: none;
            box-shadow: 0 24px 64px rgba(15, 23, 42, 0.36);
            animation: modalPopIn 0.24s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        #pendingExpireModal .emp-hist-topbar {
            border-radius: 16px 16px 0 0;
            padding: 0.72rem 1.1rem;
        }

        #pendingExpireModal .emp-hist-title {
            font-size: 1rem;
        }

        #pendingExpireModal .emp-hist-sub {
            font-size: 0.76rem;
        }

        #pendingExpireModal .all-hist-filters {
            padding: 0.65rem 1.1rem;
            gap: 0.5rem;
        }

        #pendingExpireModal .emp-hist-footer {
            border-radius: 0 0 16px 16px;
            padding: 0.6rem 1.1rem;
        }

        .pending-expire-body {
            padding: 0.65rem 1.1rem 0.75rem;
            overflow-y: auto;
            flex: 1;
            background: #f8fafc;
        }

        .pending-expire-table-wrap {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            overflow: auto;
            max-height: 60vh;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        }

        .pending-expire-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
            background: #ffffff;
        }

        .pending-expire-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: linear-gradient(135deg, #4338ca 0%, #6366f1 100%) !important;
            color: #ffffff !important;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-align: center;
            padding: 0.48rem 0.5rem;
            border-bottom: 2px solid #3730a3;
            border-right: 1px solid rgba(255, 255, 255, 0.16);
            white-space: nowrap;
            text-shadow: 0 1px 1px rgba(15, 23, 42, 0.25);
        }

        .pending-expire-table thead th:last-child {
            border-right: none;
        }

        .pending-expire-table tbody td {
            color: #1e293b;
            font-size: 0.79rem;
            line-height: 1.25;
            padding: 0.36rem 0.48rem;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
            vertical-align: middle;
        }

        .pending-expire-table .employee-photo {
            width: 32px;
            height: 32px;
            border-width: 1.5px;
            display: block;
            margin: 0 auto;
        }

        .pending-expire-table .pe-name {
            font-weight: 700;
            color: #0f172a;
            font-size: 0.8rem;
            white-space: nowrap;
        }

        .pending-expire-table .pe-sup {
            font-size: 0.7rem;
            color: #64748b;
            margin-top: 1px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 210px;
        }

        .pending-expire-table .pe-site-line {
            white-space: nowrap;
            font-size: 0.74rem;
            line-height: 1.2;
        }

        .pending-expire-table .pe-site-line b {
            color: #0f172a;
            font-weight: 700;
        }

        .pending-expire-table .pe-site-line span {
            color: #64748b;
            font-size: 0.7rem;
        }

        .pending-expire-table .recertify-badge,
        .pending-expire-table [class^="recertify-"] {
            padding: 0.16rem 0.48rem;
            font-size: 0.71rem;
            line-height: 1.2;
        }

        .pending-expire-table .status-badge {
            padding: 0.16rem 0.5rem;
            font-size: 0.71rem;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .pending-expire-table .pe-round {
            font-size: 0.69rem;
            color: #64748b;
            margin-top: 1px;
            white-space: nowrap;
        }

        .pending-expire-table tbody tr:nth-child(even) td {
            background: #f8fafc;
        }

        .pending-expire-table tbody tr:hover td {
            background: #fffbeb;
        }

        .pending-expire-table tbody tr:last-child td {
            border-bottom: none;
        }

        .pending-expire-empty {
            padding: 2.4rem 1rem;
            text-align: center;
            color: #64748b;
            font-size: 0.9rem;
            background: #fff;
            border-radius: 12px;
            border: 1px dashed #cbd5e1;
        }

        .pending-expire-pass-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.2rem;
            padding: 0.14rem 0.46rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            white-space: nowrap;
        }

        .pending-expire-update-btn {
            background: linear-gradient(135deg, #d97706 0%, #ea580c 100%);
            color: #fff;
            border: none;
            border-radius: 7px;
            padding: 0.3rem 0.62rem;
            font-size: 0.74rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(217, 119, 6, 0.24);
        }

        .pending-expire-update-btn:hover {
            background: linear-gradient(135deg, #b45309 0%, #c2410c 100%);
        }

        #allEditHistoryModal {
            z-index: 1150;
        }

        #allEditHistoryModal .modal-content {
            max-width: 1080px;
            width: 95%;
            max-height: 90vh;
            padding: 0;
            border-radius: 20px;
            overflow: visible;
            display: flex;
            flex-direction: column;
            border: none;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.38);
            animation: modalPopIn 0.26s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        #allEditHistoryModal .emp-hist-topbar {
            border-radius: 20px 20px 0 0;
        }

        .all-hist-filters {
            padding: 0.88rem 1.2rem 0.78rem;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            flex-shrink: 0;
            position: relative;
            z-index: 20;
        }

        .all-hist-filter-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 0.65rem;
            margin-bottom: 0.72rem;
        }

        .all-hist-filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.28rem;
            min-width: 0;
        }

        .all-hist-filter-group label {
            font-size: 0.74rem;
            font-weight: 700;
            color: #475569;
            letter-spacing: 0.01em;
        }

        .all-hist-filter-group .multi-dropdown {
            width: 100%;
            min-width: 0;
        }

        .all-hist-filter-group .multi-dropdown-toggle {
            width: 100%;
            min-height: 36px;
            font-size: 0.8rem;
        }

        .all-hist-filter-group:last-child .multi-dropdown-menu {
            left: auto;
            right: 0;
        }

        .all-hist-toolbar-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .all-hist-search-wrap {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex: 1 1 260px;
            min-width: 0;
        }

        .all-hist-search {
            flex: 1;
            min-width: 0;
            padding: 0.44rem 0.78rem;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.82rem;
            background: #f8fafc;
            color: #0f172a;
            outline: none;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
        }

        .all-hist-search:focus {
            background: #fff;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.14);
        }

        .all-hist-actions-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .all-hist-clear-btn {
            padding: 0.38rem 0.76rem;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.16s ease;
            white-space: nowrap;
        }

        .all-hist-clear-btn:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .all-hist-body {
            padding: 0.85rem 1.2rem 1rem;
            background: #f8fafc;
            flex: 1 1 auto;
            min-height: 220px;
            overflow-y: auto;
            position: relative;
            z-index: 1;
        }

        .all-hist-summary-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 0.7rem;
            font-size: 0.79rem;
            font-weight: 600;
            color: #64748b;
        }

        .all-hist-emp-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            flex-wrap: wrap;
            margin-bottom: 0.44rem;
        }

        .all-hist-emp-ident {
            display: flex;
            align-items: center;
            gap: 0.58rem;
            min-width: 0;
        }

        .all-hist-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            object-fit: cover;
            object-position: top center;
            border: 1.5px solid #cbd5e1;
            background: #f1f5f9;
            flex-shrink: 0;
        }

        .all-hist-avatar-fb {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
            color: #3730a3;
            font-weight: 800;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .all-hist-emp-name {
            font-size: 0.88rem;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            flex-wrap: wrap;
        }

        .all-hist-en-chip {
            padding: 0.08rem 0.42rem;
            border-radius: 6px;
            background: #eef2ff;
            color: #3730a3;
            border: 1px solid #c7d2fe;
            font-size: 0.72rem;
            font-weight: 800;
        }

        .all-hist-meta-chips {
            display: flex;
            align-items: center;
            gap: 0.34rem;
            flex-wrap: wrap;
            margin-top: 0.16rem;
        }

        .all-hist-chip {
            display: inline-flex;
            align-items: center;
            padding: 0.08rem 0.42rem;
            border-radius: 6px;
            background: #f1f5f9;
            color: #475569;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .all-hist-chip.is-expire {
            background: #fffbeb;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .all-hist-edit-link {
            padding: 0.24rem 0.56rem;
            border-radius: 8px;
            border: 1px solid #c7d2fe;
            background: #eef2ff;
            color: #4338ca;
            font-size: 0.72rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .all-hist-edit-link:hover {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #fff;
        }

        #allEditHistoryModal .emp-hist-footer {
            border-radius: 0 0 20px 20px;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .all-hist-pagination {
            display: flex;
            align-items: center;
            gap: 0.36rem;
            flex-wrap: wrap;
        }

        .all-hist-page-btn {
            padding: 0.28rem 0.62rem;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
            font-size: 0.76rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .all-hist-page-btn:hover:not(:disabled) {
            border-color: #6366f1;
            color: #4f46e5;
            background: #eef2ff;
        }

        .all-hist-page-btn.active {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #fff;
        }

        .all-hist-page-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        @media (max-width: 980px) {
            .all-hist-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 720px) {
            .all-hist-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .all-hist-filter-group:nth-child(2n) .multi-dropdown-menu {
                left: auto;
                right: 0;
            }
        }

        @media (max-width: 560px) {
            .all-hist-filter-grid {
                grid-template-columns: 1fr;
            }
            .all-hist-filter-group .multi-dropdown-menu,
            .all-hist-filter-group:last-child .multi-dropdown-menu {
                left: 0;
                right: 0;
                max-width: 100%;
                min-width: 0;
            }
        }

        .close-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: white;
            padding: 0.5rem;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            position: relative;
            z-index: 1;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .modal-body {
            padding: 1.25rem;
            max-height: calc(90vh - 100px);
            overflow-y: auto;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
        }

        .delete-mode-tabs {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .delete-mode-btn {
            padding: 0.55rem 0.5rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            color: #475569;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }

        .delete-mode-btn:hover {
            border-color: #6366f1;
            color: #4338ca;
            background: #eef2ff;
        }

        .delete-mode-btn.active {
            border-color: #6366f1;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.28);
        }

        @media (max-width: 560px) {
            .delete-mode-tabs {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .form-section {
            background: #f8fafc;
            border-radius: 10px;
            padding: 1rem;
            border-left: 4px solid #3b82f6;
            margin-bottom: 1rem;
        }

        .form-section-title {
            font-size: 1rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-section.personal {
            border-left-color: #10b981;
        }

        .form-section.work {
            border-left-color: #f59e0b;
        }

        .form-section.dates {
            border-left-color: #ef4444;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
        }

        .pagination button {
            padding: 0.5rem 1rem;
            border: 1px solid #d1d5db;
            background: white;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .pagination button:hover:not(:disabled) {
            background: #f3f4f6;
        }

        .pagination button.active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .pagination button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .chart-container {
            height: 220px;
            margin: 0.75rem 0;
            display: flex;
            align-items: end;
            justify-content: space-around;
            border: none;
            border-radius: 12px;
            padding: 1rem;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            position: relative;
            overflow: hidden;
        }

        .chart-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(59, 130, 246, 0.05) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(16, 185, 129, 0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        .chart-bar {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            border-radius: 8px 8px 0 0;
            min-height: 20px;
            width: 60px;
            display: flex;
            align-items: end;
            justify-content: center;
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
            position: relative;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .chart-bar:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
        }

        .chart-bar.danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .chart-bar.danger:hover {
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }

        .chart-bar.warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .chart-bar.warning:hover {
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
        }

        .chart-bar.success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .chart-bar.success:hover {
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        }

        .chart-label {
            position: absolute;
            bottom: -35px;
            font-size: 0.75rem;
            color: #475569;
            text-align: center;
            width: 100%;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        /* Monthly Chart Styles */
        @keyframes monthlyBarRise {
            from {
                transform: scaleY(0);
                opacity: 0.35;
            }
            to {
                transform: scaleY(1);
                opacity: 1;
            }
        }

        @keyframes monthlyShimmer {
            0% { transform: translateX(-120%); }
            100% { transform: translateX(120%); }
        }

        @keyframes peakPulse {
            0%, 100% { box-shadow: 0 6px 18px rgba(239, 68, 68, 0.32), 0 0 0 0 rgba(239, 68, 68, 0.35); }
            50% { box-shadow: 0 8px 24px rgba(239, 68, 68, 0.46), 0 0 0 5px rgba(239, 68, 68, 0); }
        }

        .monthly-chart-shell {
            display: flex;
            flex-direction: column;
            flex: 1;
            width: 100%;
            min-height: 360px;
            height: 100%;
            background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 0.95rem 1rem 0.75rem;
            position: relative;
        }

        .monthly-chart-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 0.6rem;
        }

        .monthly-chart-badges {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .monthly-summary-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.74rem;
            font-weight: 700;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #dbeafe;
        }

        .monthly-summary-pill.peak {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .monthly-chart-legend {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            font-size: 0.7rem;
            font-weight: 600;
            color: #64748b;
        }

        .monthly-legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            display: inline-block;
            margin-right: 0.28rem;
            vertical-align: middle;
        }

        .monthly-chart-body {
            position: relative;
            flex: 1;
            min-height: 245px;
            display: flex;
            flex-direction: column;
            padding-left: 2.55rem;
        }

        .monthly-plot-area {
            position: relative;
            flex: 1;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 0.45rem;
            padding: 1.9rem 0.35rem 0;
            border-bottom: 1.5px solid #cbd5e1;
        }

        .monthly-gridlines {
            position: absolute;
            top: 1.9rem;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 1;
        }

        .monthly-gridline {
            position: absolute;
            left: 0;
            right: 0;
            border-top: 1px dashed #e2e8f0;
        }

        .monthly-gridline-label {
            position: absolute;
            left: -2.45rem;
            top: -0.52rem;
            width: 2.1rem;
            text-align: right;
            font-size: 0.67rem;
            font-weight: 600;
            color: #94a3b8;
            font-variant-numeric: tabular-nums;
        }

        .monthly-col {
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            cursor: pointer;
            border-radius: 10px 10px 0 0;
            transition: background 0.2s ease;
        }

        .monthly-col:hover {
            background: rgba(59, 130, 246, 0.055);
        }

        .monthly-col.is-empty {
            cursor: default;
        }

        .monthly-value-badge {
            font-size: 0.72rem;
            font-weight: 800;
            color: #334155;
            margin-bottom: 0.28rem;
            line-height: 1;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .monthly-col:hover .monthly-value-badge {
            transform: translateY(-3px) scale(1.08);
            color: #0f172a;
        }

        .monthly-value-badge.is-peak {
            color: #b91c1c;
            background: #fee2e2;
            border: 1px solid #fecaca;
            padding: 0.14rem 0.42rem;
            border-radius: 999px;
            font-size: 0.68rem;
        }

        .monthly-value-badge.is-zero {
            color: #cbd5e1;
            font-weight: 600;
            font-size: 0.66rem;
        }

        .monthly-bar {
            width: 78%;
            max-width: 44px;
            background: linear-gradient(180deg, #60a5fa 0%, #2563eb 100%);
            border-radius: 10px 10px 2px 2px;
            min-height: 3px;
            position: relative;
            overflow: hidden;
            transform-origin: bottom center;
            animation: monthlyBarRise 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, filter 0.22s ease;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.22);
        }

        .monthly-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 45%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.28) 0%, transparent 100%);
            border-radius: 10px 10px 0 0;
            pointer-events: none;
        }

        .monthly-bar::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, transparent 25%, rgba(255, 255, 255, 0.42) 50%, transparent 75%);
            transform: translateX(-120%);
            pointer-events: none;
        }

        .monthly-col:hover .monthly-bar {
            transform: scaleX(1.08) translateY(-2px);
            filter: brightness(1.06);
        }

        .monthly-col:hover .monthly-bar::after {
            animation: monthlyShimmer 0.75s ease forwards;
        }

        .monthly-bar.high {
            background: linear-gradient(180deg, #fb7185 0%, #ef4444 45%, #dc2626 100%);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.28);
        }

        .monthly-bar.high.is-peak {
            animation: monthlyBarRise 0.6s cubic-bezier(0.22, 1, 0.36, 1) both, peakPulse 2.4s ease-in-out 0.8s infinite;
        }

        .monthly-col:hover .monthly-bar.high {
            box-shadow: 0 8px 24px rgba(239, 68, 68, 0.42);
        }

        .monthly-bar.medium {
            background: linear-gradient(180deg, #fcd34d 0%, #f59e0b 50%, #d97706 100%);
            box-shadow: 0 5px 15px rgba(245, 158, 11, 0.28);
        }

        .monthly-col:hover .monthly-bar.medium {
            box-shadow: 0 8px 24px rgba(245, 158, 11, 0.42);
        }

        .monthly-bar.low {
            background: linear-gradient(180deg, #34d399 0%, #10b981 55%, #059669 100%);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.26);
        }

        .monthly-col:hover .monthly-bar.low {
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
        }

        .monthly-bar.zero {
            background: #e2e8f0;
            box-shadow: none;
            min-height: 2px;
        }

        .monthly-tooltip {
            position: absolute;
            bottom: calc(100% + 6px);
            left: 50%;
            transform: translateX(-50%) translateY(6px);
            background: #0f172a;
            color: #f8fafc;
            padding: 0.42rem 0.65rem;
            border-radius: 9px;
            font-size: 0.69rem;
            line-height: 1.35;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.18s ease, transform 0.18s ease;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.26);
            z-index: 20;
            text-align: center;
        }

        .monthly-tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 5px solid transparent;
            border-top-color: #0f172a;
        }

        .monthly-col:hover .monthly-tooltip {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .monthly-tooltip strong {
            display: block;
            color: #ffffff;
            font-size: 0.72rem;
        }

        .monthly-tooltip span {
            color: #94a3b8;
            font-size: 0.64rem;
        }

        .monthly-labels-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.45rem;
            padding: 0.48rem 0.35rem 0;
        }

        .monthly-label {
            flex: 1;
            min-width: 0;
            font-size: 0.68rem;
            color: #475569;
            text-align: center;
            font-weight: 600;
            white-space: nowrap;
            padding: 0.16rem 0.1rem;
            border-radius: 6px;
        }

        .monthly-label.is-current {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 700;
        }

        .monthly-label.is-peak {
            color: #b91c1c;
            font-weight: 800;
        }

        .monthly-chart-hint {
            text-align: right;
            font-size: 0.68rem;
            color: #94a3b8;
            margin-top: 0.35rem;
        }

        /* Status Overview Donut Chart Styles */
        .so-wrapper {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.9rem;
        }

        .so-top-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.28rem 0.78rem;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            border: 1px solid transparent;
        }

        .so-top-pill.good {
            background: #ecfdf5;
            color: #047857;
            border-color: #a7f3d0;
        }

        .so-top-pill.warn {
            background: #fffbeb;
            color: #b45309;
            border-color: #fde68a;
        }

        .so-top-pill.bad {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .so-donut-box {
            position: relative;
            width: 236px;
            height: 236px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .so-donut-svg {
            width: 100%;
            height: 100%;
            display: block;
            overflow: visible;
            filter: drop-shadow(0 8px 18px rgba(15, 23, 42, 0.1));
        }

        .so-donut-seg {
            cursor: pointer;
            transform-origin: 120px 120px;
            transition: opacity 0.22s ease, stroke-width 0.22s cubic-bezier(0.22, 1, 0.36, 1), filter 0.22s ease;
        }

        .so-donut-box.has-hover .so-donut-seg {
            opacity: 0.32;
        }

        .so-donut-box.has-hover .so-donut-seg.is-hovered {
            opacity: 1;
            stroke-width: 30;
            filter: drop-shadow(0 4px 12px rgba(15, 23, 42, 0.24));
        }

        .so-donut-seg.seg-animate {
            animation: soArcReveal 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes soArcReveal {
            from {
                opacity: 0;
                transform: scale(0.92) rotate(-18deg);
            }
            to {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        .so-donut-center {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            pointer-events: none;
            padding: 0 2.5rem;
            transition: transform 0.2s ease;
        }

        .so-center-val {
            font-size: 1.9rem;
            font-weight: 800;
            line-height: 1.05;
            color: #0f172a;
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.02em;
            transition: color 0.2s ease;
        }

        .so-center-label {
            font-size: 0.8rem;
            font-weight: 700;
            color: #475569;
            margin-top: 0.2rem;
        }

        .so-center-sub {
            font-size: 0.7rem;
            font-weight: 600;
            color: #64748b;
            margin-top: 0.12rem;
        }

        .so-legend-list {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 0.48rem;
        }

        .so-legend-card {
            width: 100%;
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 0.65rem;
            padding: 0.56rem 0.78rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            cursor: pointer;
            text-align: left;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
        }

        .so-legend-card:hover,
        .so-legend-card.is-hovered {
            transform: translateY(-1px);
            background: #fff;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
        }

        .so-legend-card.st-active:hover,
        .so-legend-card.st-active.is-hovered {
            border-color: #34d399;
        }

        .so-legend-card.st-expiring:hover,
        .so-legend-card.st-expiring.is-hovered {
            border-color: #fbbf24;
        }

        .so-legend-card.st-expired:hover,
        .so-legend-card.st-expired.is-hovered {
            border-color: #f87171;
        }

        .so-legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 4px;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.16);
        }

        .so-legend-dot.active { background: linear-gradient(135deg, #34d399 0%, #059669 100%); }
        .so-legend-dot.expiring { background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%); }
        .so-legend-dot.expired { background: linear-gradient(135deg, #f87171 0%, #dc2626 100%); }

        .so-legend-mid {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 0.24rem;
        }

        .so-legend-name {
            font-size: 0.8rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.2;
        }

        .so-legend-bar-track {
            width: 100%;
            height: 6px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .so-legend-bar-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .so-legend-bar-fill.active { background: linear-gradient(90deg, #34d399 0%, #059669 100%); }
        .so-legend-bar-fill.expiring { background: linear-gradient(90deg, #fbbf24 0%, #d97706 100%); }
        .so-legend-bar-fill.expired { background: linear-gradient(90deg, #f87171 0%, #dc2626 100%); }

        .so-legend-right {
            text-align: right;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .so-legend-count {
            font-size: 0.92rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.15;
        }

        .so-legend-pct {
            font-size: 0.7rem;
            font-weight: 700;
            color: #64748b;
        }

        .so-hint {
            font-size: 0.73rem;
            color: #64748b;
            font-weight: 600;
            text-align: center;
        }

        @media (max-width: 1100px) {
            .so-donut-box {
                width: 210px;
                height: 210px;
            }
            .so-center-val {
                font-size: 1.65rem;
            }
        }

        /* Modern Site Alert Styles */
        .site-alerts-toolbar {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.65rem;
            padding: 0.65rem 0.9rem;
            background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            margin-bottom: 0.25rem;
        }

        .site-alerts-summary-chips {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.45rem;
            font-size: 0.76rem;
            font-weight: 700;
            color: #334155;
        }

        .site-summary-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.22rem 0.62rem;
            border-radius: 999px;
            background: #fff;
            border: 1px solid #cbd5e1;
            font-variant-numeric: tabular-nums;
        }

        .site-summary-chip.exp { color: #b91c1c; border-color: #fecaca; background: #fef2f2; }
        .site-summary-chip.crit { color: #b45309; border-color: #fde68a; background: #fffbeb; }
        .site-summary-chip.warn { color: #1d4ed8; border-color: #bfdbfe; background: #eff6ff; }

        .site-alerts-filters {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.38rem;
        }

        .site-filter-btn {
            padding: 0.28rem 0.68rem;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #475569;
            font-size: 0.74rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .site-filter-btn:hover {
            border-color: #6366f1;
            color: #3730a3;
        }

        .site-filter-btn.active {
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            border-color: #4338ca;
            color: #fff;
            box-shadow: 0 3px 10px rgba(79, 70, 229, 0.26);
        }

        .site-alert-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            border-top: 4px solid #ef4444;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            animation: siteCardIn 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes siteCardIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .site-alert-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.12);
            border-color: #cbd5e1;
        }

        .site-alert-card.warning { border-top-color: #f59e0b; }
        .site-alert-card.success { border-top-color: #3b82f6; }

        .site-alert-top {
            padding: 0.9rem 1rem 0.72rem;
            background: linear-gradient(180deg, rgba(254, 242, 242, 0.72) 0%, rgba(255, 255, 255, 0) 100%);
        }

        .site-alert-card.warning .site-alert-top {
            background: linear-gradient(180deg, rgba(255, 251, 235, 0.8) 0%, rgba(255, 255, 255, 0) 100%);
        }

        .site-alert-card.success .site-alert-top {
            background: linear-gradient(180deg, rgba(239, 246, 255, 0.8) 0%, rgba(255, 255, 255, 0) 100%);
        }

        .site-alert-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.55rem;
        }

        .site-alert-title {
            font-size: 1rem;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.45rem;
            letter-spacing: -0.01em;
        }

        .site-pulse-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #ef4444;
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.55);
            animation: sitePulse 1.8s ease-out infinite;
            flex-shrink: 0;
        }

        .site-alert-card.warning .site-pulse-dot {
            background: #f59e0b;
            animation: none;
        }

        .site-alert-card.success .site-pulse-dot {
            background: #3b82f6;
            animation: none;
        }

        @keyframes sitePulse {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.55); }
            70% { box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .site-alert-count {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #fff;
            padding: 0.22rem 0.72rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            box-shadow: 0 3px 10px rgba(239, 68, 68, 0.28);
        }

        .site-alert-count.warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            box-shadow: 0 3px 10px rgba(245, 158, 11, 0.28);
        }

        .site-alert-count.success {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            box-shadow: 0 3px 10px rgba(59, 130, 246, 0.28);
        }

        .site-risk-bar {
            width: 100%;
            height: 7px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
            display: flex;
            margin-bottom: 0.48rem;
        }

        .site-risk-seg {
            height: 100%;
            transition: width 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .site-risk-seg.exp { background: linear-gradient(90deg, #f87171 0%, #dc2626 100%); }
        .site-risk-seg.crit { background: linear-gradient(90deg, #fbbf24 0%, #d97706 100%); }
        .site-risk-seg.warn { background: linear-gradient(90deg, #60a5fa 0%, #2563eb 100%); }

        .site-mini-pills {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.32rem;
        }

        .site-mini-pill {
            font-size: 0.66rem;
            font-weight: 700;
            padding: 0.14rem 0.48rem;
            border-radius: 999px;
            font-variant-numeric: tabular-nums;
        }

        .site-mini-pill.exp { background: #fee2e2; color: #991b1b; }
        .site-mini-pill.crit { background: #fef3c7; color: #92400e; }
        .site-mini-pill.warn { background: #dbeafe; color: #1e40af; }

        .site-alert-list {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            padding: 0.2rem 0.9rem 0.85rem;
            flex: 1;
        }

        .site-alert-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            padding: 0.46rem 0.62rem;
            background: #f8fafc;
            border-radius: 10px;
            font-size: 0.78rem;
            border: 1px solid #e2e8f0;
            transition: transform 0.16s ease, background 0.16s ease, border-color 0.16s ease;
        }

        .site-alert-item:hover {
            background: #eef2ff;
            border-color: #c7d2fe;
            transform: translateX(3px);
        }

        .site-alert-person {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 0;
            flex: 1;
        }

        .site-alert-initials {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.66rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .site-alert-initials.expired { background: #fee2e2; color: #991b1b; }
        .site-alert-initials.critical { background: #fef3c7; color: #92400e; }
        .site-alert-initials.warning { background: #dbeafe; color: #1e40af; }

        .site-alert-meta {
            min-width: 0;
            flex: 1;
        }

        .site-alert-name {
            font-weight: 700;
            color: #1e293b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.25;
        }

        .site-alert-sub {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            margin-top: 0.1rem;
            font-size: 0.66rem;
            color: #64748b;
            font-weight: 600;
        }

        .site-alert-cert-tag {
            padding: 0.04rem 0.34rem !important;
            border-radius: 4px !important;
            font-size: 0.58rem !important;
            font-weight: 800 !important;
            line-height: 1.25;
        }

        .site-alert-days {
            font-weight: 800;
            padding: 0.2rem 0.54rem;
            border-radius: 999px;
            font-size: 0.68rem;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
            flex-shrink: 0;
        }

        .site-alert-days.expired {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .site-alert-days.critical {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
            border: 1px solid #fcd34d;
        }

        .site-alert-days.warning {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1e40af;
            border: 1px solid #93c5fd;
        }

        .site-alert-more-btn {
            margin: 0 0.9rem 0.9rem;
            padding: 0.48rem 0.75rem;
            border-radius: 10px;
            border: 1px dashed #a5b4fc;
            background: #eef2ff;
            color: #3730a3;
            font-size: 0.76rem;
            font-weight: 700;
            text-align: center;
            transition: background 0.16s ease, color 0.16s ease, border-style 0.16s ease;
        }

        .site-alert-card:hover .site-alert-more-btn {
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            border-color: #4338ca;
            border-style: solid;
            color: #fff;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 3000;
            transform: translateX(400px);
            transition: transform 0.3s ease-in-out;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            max-width: 350px;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            background: #10b981;
        }

        .notification.error {
            background: #ef4444;
        }

        .notification.info {
            background: #3b82f6;
        }

        .notification.warning {
            background: #f59e0b;
        }

        .confirm-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 3000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .confirm-modal.active {
            display: flex;
        }

        .confirm-content {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            width: 90%;
            max-width: 450px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transform: scale(0.9);
            transition: transform 0.2s ease-out;
        }

        .confirm-modal.active .confirm-content {
            transform: scale(1);
        }

        .confirm-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }

        .confirm-icon.primary {
            background: #dbeafe;
            color: #3b82f6;
        }

        .confirm-icon.success {
            background: #dcfce7;
            color: #10b981;
        }

        .confirm-icon.danger {
            background: #fee2e2;
            color: #ef4444;
        }

        .confirm-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
            text-align: center;
            margin-bottom: 0.75rem;
        }

        .confirm-message {
            color: #6b7280;
            text-align: center;
            margin-bottom: 2rem;
            line-height: 1.5;
        }

        .confirm-buttons {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
        }

        .confirm-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            min-width: 100px;
        }

        .confirm-btn-primary {
            background: #3b82f6;
            color: white;
        }

        .confirm-btn-primary:hover {
            background: #2563eb;
        }

        .confirm-btn-success {
            background: #10b981;
            color: white;
        }

        .confirm-btn-success:hover {
            background: #059669;
        }

        .confirm-btn-danger {
            background: #ef4444;
            color: white;
        }

        .confirm-btn-danger:hover {
            background: #dc2626;
        }

        .confirm-btn-cancel {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .confirm-btn-cancel:hover {
            background: #e5e7eb;
        }

        .urgent-expiry {
            background-color: #fef3c7 !important;
            color: #dc2626 !important;
            font-weight: 300;
        }

        .urgent-expiry td {
            color: #dc2626 !important;
        }

        .recertify-auto {
            background-color: #dc2626 !important;
            color: white !important;
            padding: 0.2rem 0.4rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.7rem;
        }

        .recertify-year {
            background-color: #3b82f6 !important;
            color: white !important;
            padding: 0.2rem 0.4rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.7rem;
        }

        .recertify-secure {
            background-color: #fbbf24 !important;
            color: #1f2937 !important;
            padding: 0.2rem 0.4rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.7rem;
        }

        .recertify-ojt {
            background-color: #8b5cf6 !important;
            color: white !important;
            padding: 0.2rem 0.4rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.7rem;
        }

        .recertify-other {
            background-color: #6b7280 !important;
            color: white !important;
            padding: 0.2rem 0.4rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.7rem;
        }

        .deleted-row {
            opacity: 0.5;
            background: #fef2f2;
        }

        .hidden-row {
            opacity: 0.7;
            background: #f1f5f9;
        }

        .hidden-badge {
            display: inline-block;
            margin-left: 0.35rem;
            padding: 0.1rem 0.4rem;
            border-radius: 6px;
            font-size: 0.62rem;
            font-weight: 600;
            background: #fef3c7;
            color: #92400e;
            vertical-align: middle;
        }

        .action-buttons {
            display: flex;
            gap: 0.25rem;
            align-items: center;
            justify-content: center;
        }

        #employees .btn.btn-hide {
            background: #f59e0b;
            color: white;
            padding: 0.3rem 0.45rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        #employees .btn.btn-hide:hover {
            background: #d97706;
        }

        #employees .btn.btn-unhide {
            background: #0ea5e9;
            color: white;
            padding: 0.3rem 0.45rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        #employees .btn.btn-unhide:hover {
            background: #0284c7;
        }

        .btn-sm {
            padding: 0.3rem 0.6rem;
            font-size: 0.7rem;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 0;
            }

            .page {
                padding: 1rem;
            }

            .header {
                padding: 0.45rem 0.9rem;
            }

            .nav-tabs {
                padding: 0.52rem 0.85rem;
                gap: 0.35rem;
            }

            .nav-tab {
                padding: 0.48rem 0.78rem;
                font-size: 0.83rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .filters {
                flex-direction: column;
                align-items: stretch;
            }

            .modal-content {
                margin: 0.5rem;
                width: calc(100% - 1rem);
                max-height: 95vh;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
        #expire .card,
        #employees .card {
            overflow: visible;
        }
        #expire .card-header,
        #employees .card-header {
            border-radius: 12px 12px 0 0;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .expire-header-actions {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            flex-wrap: wrap;
        }
        .expire-nav-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.42rem;
            padding: 0.5rem 0.95rem;
            border-radius: 9px;
            font-size: 0.84rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }
        .expire-nav-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.04);
        }
        .expire-nav-btn-exam {
            border: 1px solid #16a34a;
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(22, 163, 74, 0.28);
        }
        .expire-nav-btn-exam:hover {
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.38);
            color: #ffffff;
        }
        .expire-nav-btn-cleaner {
            border: 1px solid #e11d48;
            background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(225, 29, 72, 0.28);
        }
        .expire-nav-btn-cleaner:hover {
            box-shadow: 0 4px 12px rgba(225, 29, 72, 0.38);
            color: #ffffff;
        }
        .expire-bat-action-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
        }
        .expire-bat-guide-badge {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid #ffffff;
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: #ffffff;
            font-size: 1rem;
            font-weight: 800;
            line-height: 1;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(234, 88, 12, 0.38);
            transition: transform 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
        }
        .expire-bat-guide-badge:hover {
            background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.52);
            transform: scale(1.08);
        }
        .expire-bat-guide-badge:focus-visible {
            outline: 2px solid #fb923c;
            outline-offset: 2px;
        }
        .moodle-guide-modal-content {
            width: min(1160px, 95vw);
            max-width: 1160px;
            max-height: 94vh;
            padding: 0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border-radius: 16px;
            background: #0b1224;
            border: 1px solid rgba(148, 163, 184, 0.28);
            box-shadow: 0 24px 64px rgba(2, 6, 23, 0.65);
        }
        .moodle-guide-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.8rem 1.1rem;
            background: linear-gradient(135deg, #111b36 0%, #17254a 100%);
            border-bottom: 1px solid rgba(148, 163, 184, 0.2);
            color: #f8fafc;
        }
        .moodle-guide-modal-title {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            min-width: 0;
        }
        .moodle-guide-modal-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: #ffffff;
            font-weight: 800;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 10px rgba(249, 115, 22, 0.4);
        }
        .moodle-guide-modal-title h3 {
            margin: 0;
            font-size: 0.98rem;
            font-weight: 700;
            color: #f8fafc;
            line-height: 1.25;
        }
        .moodle-guide-modal-title p {
            margin: 0.12rem 0 0;
            font-size: 0.76rem;
            color: #94a3b8;
            line-height: 1.25;
        }
        .moodle-guide-modal-actions {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            flex-shrink: 0;
        }
        .moodle-guide-dl-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.42rem 0.8rem;
            border-radius: 8px;
            border: 1px solid rgba(251, 146, 60, 0.55);
            background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }
        .moodle-guide-dl-btn:hover {
            filter: brightness(1.08);
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.4);
            transform: translateY(-1px);
        }
        .moodle-guide-close-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid rgba(148, 163, 184, 0.25);
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
            font-size: 1.35rem;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .moodle-guide-close-btn:hover {
            background: rgba(239, 68, 68, 0.25);
            color: #ffffff;
        }
        .moodle-guide-body {
            padding: 0.85rem;
            overflow: auto;
            background: #070d1c;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1 1 auto;
        }
        .moodle-guide-img {
            display: block;
            max-width: 100%;
            max-height: calc(94vh - 118px);
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45);
            cursor: zoom-in;
            transition: transform 0.2s ease;
        }
        .moodle-guide-body.is-zoomed {
            align-items: flex-start;
            justify-content: flex-start;
        }
        .moodle-guide-body.is-zoomed .moodle-guide-img {
            max-width: none;
            max-height: none;
            width: 150%;
            cursor: zoom-out;
        }
        .moodle-guide-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.6rem 1.1rem;
            background: #0f172a;
            border-top: 1px solid rgba(148, 163, 184, 0.18);
            color: #94a3b8;
            font-size: 0.76rem;
        }
        .moodle-guide-done-btn {
            padding: 0.38rem 0.9rem;
            border-radius: 8px;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: rgba(255, 255, 255, 0.08);
            color: #f8fafc;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        .moodle-guide-done-btn:hover {
            background: rgba(255, 255, 255, 0.16);
        }
        #expire .filters,
        #employees .filters {
            align-items: flex-end;
        }
        #employees .multi-dropdown-toggle:hover,
        #employees .multi-dropdown.open .multi-dropdown-toggle {
            border-color: #7c3aed;
        }
        #employees .multi-dropdown.open .multi-dropdown-toggle {
            box-shadow: 0 0 0 2px rgba(124, 58, 237, 0.16);
        }
        #employees .multi-dropdown-label.has-selection {
            color: #6d28d9;
        }
        #employees .multi-dropdown-search-wrap input:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 2px rgba(124, 58, 237, 0.15);
        }
        #employees .multi-dropdown-action {
            color: #6d28d9;
        }
        #employees .multi-dropdown-action:hover {
            background: #f5f3ff;
        }
        #employees .filter-group .multi-dropdown-item input[type="checkbox"] {
            accent-color: #7c3aed;
        }
        .multi-dropdown {
            position: relative;
            min-width: 170px;
        }
        .multi-dropdown.multi-dropdown-compact {
            min-width: 140px;
        }
        .multi-dropdown-toggle {
            width: 100%;
            height: 33px;
            padding: 0.4rem 0.6rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #ffffff;
            color: #334155;
            font-size: 0.8rem;
            font-family: inherit;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            cursor: pointer;
            text-align: left;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .multi-dropdown-toggle:hover {
            border-color: #ea580c;
        }
        .multi-dropdown.open .multi-dropdown-toggle {
            border-color: #ea580c;
            box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
        }
        .multi-dropdown-label {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            flex: 1;
        }
        .multi-dropdown-label.has-selection {
            color: #c2410c;
            font-weight: 600;
        }
        .multi-dropdown-arrow {
            font-size: 0.7rem;
            color: #64748b;
            flex-shrink: 0;
            transition: transform 0.15s ease;
        }
        .multi-dropdown.open .multi-dropdown-arrow {
            transform: rotate(180deg);
        }
        .multi-dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            min-width: 220px;
            max-width: 300px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            z-index: 600;
            overflow: hidden;
        }
        .multi-dropdown.open .multi-dropdown-menu {
            display: block;
        }
        .multi-dropdown-search-wrap {
            padding: 0.45rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .multi-dropdown-search-wrap input {
            width: 100%;
            min-width: 0;
            padding: 0.35rem 0.5rem;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 0.78rem;
        }
        .multi-dropdown-search-wrap input:focus {
            outline: none;
            border-color: #ea580c;
        }
        .multi-dropdown-actions {
            display: flex;
            justify-content: space-between;
            padding: 0.3rem 0.6rem;
            background: #fff7ed;
            border-bottom: 1px solid #fed7aa;
        }
        .multi-dropdown-action {
            border: none;
            background: transparent;
            color: #c2410c;
            font-size: 0.73rem;
            font-weight: 600;
            cursor: pointer;
            padding: 0.15rem 0.25rem;
        }
        .multi-dropdown-action:hover {
            text-decoration: underline;
        }
        .multi-dropdown-list {
            max-height: 230px;
            overflow-y: auto;
            padding: 0.25rem 0;
        }
        .filter-group label.multi-dropdown-item,
        .all-hist-filter-group label.multi-dropdown-item {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 0.5rem;
            padding: 0.42rem 0.68rem;
            font-size: 0.8rem;
            font-weight: 500;
            color: #334155;
            cursor: pointer;
            user-select: none;
            margin: 0;
            width: 100%;
            box-sizing: border-box;
        }
        .filter-group label.multi-dropdown-item:hover {
            background: #fff7ed;
        }
        .all-hist-filter-group label.multi-dropdown-item:hover {
            background: #eef2ff;
            color: #312e81;
        }
        .filter-group .multi-dropdown-item input[type="checkbox"],
        .all-hist-filter-group .multi-dropdown-item input[type="checkbox"] {
            width: 14px;
            height: 14px;
            min-width: 14px;
            flex-shrink: 0;
            margin: 0;
            padding: 0;
            accent-color: #ea580c;
            cursor: pointer;
        }
        .all-hist-filter-group .multi-dropdown-item input[type="checkbox"] {
            accent-color: #4f46e5;
        }
        .multi-dropdown-item span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .multi-dropdown-empty {
            padding: 0.6rem 0.75rem;
            font-size: 0.78rem;
            color: #94a3b8;
            text-align: center;
        }

        /* ===== Dashboard Empty States (Shared) ===== */
        .so-empty-state {
            text-align: center;
            color: #6b7280;
            padding: 2rem 1rem;
        }
        .site-alerts-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 2.2rem 1rem;
            color: #64748b;
        }
        .site-alerts-empty-icon {
            font-size: 2.8rem;
            margin-bottom: 0.75rem;
        }
        .site-alerts-empty-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
        }
        .site-alerts-empty-sub {
            font-size: 0.88rem;
            margin-top: 0.25rem;
        }
        .site-alerts-filter-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 1.8rem 1rem;
            color: #64748b;
            background: #f8fafc;
            border-radius: 14px;
            border: 1px dashed #cbd5e1;
        }
        .site-alerts-filter-empty-icon {
            font-size: 1.6rem;
            margin-bottom: 0.4rem;
        }
        .site-alerts-filter-empty-title {
            font-weight: 700;
            color: #334155;
        }
        .site-alerts-filter-empty-sub {
            font-size: 0.8rem;
            margin-top: 0.2rem;
        }

        /* ===== Dashboard Crystal-Glass Theme (Light, Airy & Easy on the Eyes) ===== */
        #dashboard {
            background:
                radial-gradient(ellipse at 10% 6%, rgba(56, 189, 248, 0.14) 0%, transparent 45%),
                radial-gradient(ellipse at 88% 10%, rgba(129, 140, 248, 0.14) 0%, transparent 46%),
                radial-gradient(ellipse at 78% 88%, rgba(244, 114, 182, 0.11) 0%, transparent 46%),
                radial-gradient(ellipse at 20% 82%, rgba(45, 212, 191, 0.09) 0%, transparent 44%),
                linear-gradient(160deg, #f8fafc 0%, #f1f5ff 48%, #f8f5ff 100%);
            min-height: calc(100vh - 120px);
            position: relative;
            overflow: hidden;
            color: #0f172a;
        }

        #dashboard::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(99, 102, 241, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(14, 165, 233, 0.04) 1px, transparent 1px);
            background-size: 48px 48px;
            -webkit-mask-image: radial-gradient(ellipse 92% 85% at 50% 25%, #000 35%, transparent 100%);
            mask-image: radial-gradient(ellipse 92% 85% at 50% 25%, #000 35%, transparent 100%);
            pointer-events: none;
            z-index: 0;
        }

        #dashboard::after {
            content: '';
            position: absolute;
            top: -110px;
            left: 50%;
            transform: translateX(-50%);
            width: 72%;
            height: 240px;
            background: radial-gradient(ellipse at center, rgba(56, 189, 248, 0.14) 0%, rgba(167, 139, 250, 0.08) 45%, transparent 72%);
            filter: blur(30px);
            pointer-events: none;
            z-index: 0;
        }

        #dashboard > * {
            position: relative;
            z-index: 1;
        }

        /* Top KPI Stat Cards */
        #dashboard .stat-card {
            background: rgba(255, 255, 255, 0.72);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow:
                0 10px 30px -12px rgba(15, 23, 42, 0.1),
                0 0 0 1px rgba(148, 163, 184, 0.16),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        }

        #dashboard .stat-card::before {
            height: 3px;
            left: 12%;
            right: 12%;
            border-radius: 0 0 999px 999px;
            background: linear-gradient(90deg, #06b6d4, #6366f1);
            opacity: 0.9;
        }

        #dashboard .stat-card::after {
            background: radial-gradient(circle, rgba(56, 189, 248, 0.14) 0%, transparent 70%);
        }

        #dashboard .stat-card:hover {
            transform: translateY(-4px);
            background: rgba(255, 255, 255, 0.88);
            box-shadow:
                0 18px 36px -14px rgba(14, 165, 233, 0.22),
                0 0 0 1px rgba(56, 189, 248, 0.32),
                inset 0 1px 0 #ffffff;
        }

        #dashboard .stat-card.success::before {
            background: linear-gradient(90deg, #10b981, #34d399);
        }
        #dashboard .stat-card.success::after {
            background: radial-gradient(circle, rgba(16, 185, 129, 0.14) 0%, transparent 70%);
        }
        #dashboard .stat-card.success:hover {
            box-shadow:
                0 18px 36px -14px rgba(16, 185, 129, 0.22),
                0 0 0 1px rgba(52, 211, 153, 0.38);
        }

        #dashboard .stat-card.warning::before {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }
        #dashboard .stat-card.warning::after {
            background: radial-gradient(circle, rgba(245, 158, 11, 0.14) 0%, transparent 70%);
        }
        #dashboard .stat-card.warning:hover {
            box-shadow:
                0 18px 36px -14px rgba(245, 158, 11, 0.22),
                0 0 0 1px rgba(251, 191, 36, 0.42);
        }

        #dashboard .stat-card.danger::before {
            background: linear-gradient(90deg, #f43f5e, #ec4899);
        }
        #dashboard .stat-card.danger::after {
            background: radial-gradient(circle, rgba(244, 63, 94, 0.14) 0%, transparent 70%);
        }
        #dashboard .stat-card.danger:hover {
            box-shadow:
                0 18px 36px -14px rgba(244, 63, 94, 0.22),
                0 0 0 1px rgba(251, 113, 133, 0.42);
        }

        #dashboard .stat-icon {
            background: linear-gradient(135deg, rgba(224, 242, 254, 0.92) 0%, rgba(224, 231, 255, 0.92) 100%);
            border: 1px solid rgba(56, 189, 248, 0.28);
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }
        #dashboard .stat-card.success .stat-icon {
            background: linear-gradient(135deg, rgba(209, 250, 229, 0.92) 0%, rgba(236, 253, 245, 0.95) 100%);
            border-color: rgba(16, 185, 129, 0.26);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }
        #dashboard .stat-card.warning .stat-icon {
            background: linear-gradient(135deg, rgba(254, 243, 199, 0.92) 0%, rgba(255, 251, 235, 0.95) 100%);
            border-color: rgba(245, 158, 11, 0.28);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.14), inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }
        #dashboard .stat-card.danger .stat-icon {
            background: linear-gradient(135deg, rgba(255, 228, 230, 0.92) 0%, rgba(252, 231, 243, 0.92) 100%);
            border-color: rgba(244, 63, 94, 0.28);
            box-shadow: 0 4px 12px rgba(244, 63, 94, 0.14), inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        #dashboard .stat-value {
            color: #0369a1;
            text-shadow: none;
        }
        #dashboard .stat-card.success .stat-value {
            color: #047857;
            text-shadow: none;
        }
        #dashboard .stat-card.warning .stat-value {
            color: #b45309;
            text-shadow: none;
        }
        #dashboard .stat-card.danger .stat-value {
            color: #be123c;
            text-shadow: none;
        }

        #dashboard .stat-label {
            color: #475569;
            letter-spacing: 0.01em;
        }

        #dashboard .stat-pct-pill {
            background: rgba(14, 165, 233, 0.1);
            color: #0369a1;
            border-color: rgba(14, 165, 233, 0.24);
        }
        #dashboard .stat-card.success .stat-pct-pill {
            background: rgba(16, 185, 129, 0.11);
            color: #047857;
            border-color: rgba(16, 185, 129, 0.24);
        }
        #dashboard .stat-card.warning .stat-pct-pill {
            background: rgba(245, 158, 11, 0.12);
            color: #b45309;
            border-color: rgba(245, 158, 11, 0.26);
        }
        #dashboard .stat-card.danger .stat-pct-pill {
            background: rgba(244, 63, 94, 0.11);
            color: #be123c;
            border-color: rgba(244, 63, 94, 0.26);
        }

        #dashboard .stat-click-hint {
            color: #64748b;
        }
        #dashboard .stat-card.warning.clickable:hover .stat-click-hint {
            color: #b45309;
        }
        #dashboard .stat-card.danger.clickable:hover .stat-click-hint {
            color: #be123c;
        }

        /* Site Summary Cards */
        #dashboard .site-summary-card {
            background: rgba(255, 255, 255, 0.72);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 18px;
            box-shadow:
                0 10px 26px -12px rgba(15, 23, 42, 0.09),
                0 0 0 1px rgba(148, 163, 184, 0.16),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        }

        #dashboard .site-summary-card::before {
            height: 3px;
            left: 12%;
            right: 12%;
            border-radius: 0 0 999px 999px;
            background: linear-gradient(90deg, #10b981, #34d399);
        }
        #dashboard .site-summary-card.has-warning::before {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }
        #dashboard .site-summary-card.has-danger::before {
            background: linear-gradient(90deg, #f43f5e, #ec4899);
        }

        #dashboard .site-summary-card:hover {
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.88);
            box-shadow:
                0 16px 32px -12px rgba(15, 23, 42, 0.14),
                0 0 0 1px rgba(56, 189, 248, 0.32);
        }

        #dashboard .site-summary-card.is-active {
            background: rgba(255, 255, 255, 0.92);
            box-shadow:
                0 0 0 2px rgba(14, 165, 233, 0.45),
                0 14px 30px -12px rgba(14, 165, 233, 0.22);
        }

        #dashboard .site-summary-name {
            color: #0f172a;
        }
        #dashboard .site-summary-icon {
            background: linear-gradient(135deg, rgba(224, 242, 254, 0.92) 0%, rgba(224, 231, 255, 0.92) 100%);
            border: 1px solid rgba(99, 102, 241, 0.2);
        }
        #dashboard .site-summary-total-num {
            color: #0f172a;
            font-variant-numeric: tabular-nums;
        }
        #dashboard .site-summary-total-label {
            color: #64748b;
        }
        #dashboard .site-progress-bar {
            background: rgba(148, 163, 184, 0.2);
        }
        #dashboard .site-mini-stat.active {
            background: rgba(236, 253, 245, 0.86);
            border-color: rgba(16, 185, 129, 0.18);
            color: #047857;
        }
        #dashboard .site-mini-stat.active:hover {
            border-color: rgba(16, 185, 129, 0.48);
            box-shadow: 0 5px 14px rgba(16, 185, 129, 0.14);
        }
        #dashboard .site-mini-stat.expiring {
            background: rgba(255, 251, 235, 0.88);
            border-color: rgba(245, 158, 11, 0.2);
            color: #b45309;
        }
        #dashboard .site-mini-stat.expiring:hover {
            border-color: rgba(245, 158, 11, 0.48);
            box-shadow: 0 5px 14px rgba(245, 158, 11, 0.14);
        }
        #dashboard .site-mini-stat.expired {
            background: rgba(255, 241, 242, 0.88);
            border-color: rgba(244, 63, 94, 0.2);
            color: #be123c;
        }
        #dashboard .site-mini-stat.expired:hover {
            border-color: rgba(244, 63, 94, 0.48);
            box-shadow: 0 5px 14px rgba(244, 63, 94, 0.14);
        }
        #dashboard .site-summary-footer {
            border-top-color: rgba(148, 163, 184, 0.22);
            color: #64748b;
        }
        #dashboard .site-summary-cta {
            color: #0284c7;
        }
        #dashboard .site-summary-empty {
            background: rgba(255, 255, 255, 0.68);
            border-color: rgba(148, 163, 184, 0.36);
            color: #64748b;
        }

        /* Main Dashboard Glass Cards (Filters, Charts, Alerts) */
        #dashboard .card {
            position: relative;
            background: rgba(255, 255, 255, 0.72);
            -webkit-backdrop-filter: blur(20px);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 22px;
            box-shadow:
                0 14px 36px -14px rgba(15, 23, 42, 0.1),
                0 0 0 1px rgba(148, 163, 184, 0.16),
                inset 0 1px 0 rgba(255, 255, 255, 0.96);
            color: #0f172a;
        }

        #dashboard .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 10%;
            right: 10%;
            height: 2.5px;
            background: linear-gradient(90deg, transparent, #06b6d4 28%, #6366f1 55%, #ec4899 82%, transparent);
            opacity: 0.78;
            pointer-events: none;
            z-index: 2;
        }

        #dashboard .card-header {
            background: rgba(255, 255, 255, 0.38);
            border-bottom: 1px solid rgba(148, 163, 184, 0.18);
            padding: 1.15rem 1.4rem;
        }

        #dashboard .card-title {
            color: #0f172a;
            font-size: 1.12rem;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        #dashboard .card-content {
            background: transparent;
        }

        /* Dashboard Buttons & Filter Inputs */
        #dashboard .btn-secondary {
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(148, 163, 184, 0.32);
            color: #334155;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }

        #dashboard .btn-secondary:hover {
            background: rgba(224, 242, 254, 0.8);
            border-color: rgba(14, 165, 233, 0.45);
            color: #0369a1;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.15);
        }

        #dashboard .filter-group label {
            color: #334155;
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        #dashboard .filter-group select,
        #dashboard .filter-group input {
            background: rgba(255, 255, 255, 0.86);
            border: 1px solid rgba(148, 163, 184, 0.34);
            color: #1e293b;
            color-scheme: light;
            border-radius: 11px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        #dashboard .filter-group select:hover,
        #dashboard .filter-group input:hover {
            border-color: rgba(14, 165, 233, 0.48);
            background: #ffffff;
        }

        #dashboard .filter-group select:focus,
        #dashboard .filter-group input:focus {
            outline: none;
            background: #ffffff;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.16);
        }

        #dashboard .filter-group select option {
            background: #ffffff;
            color: #0f172a;
        }

        /* 12-Month Expiration Chart */
        #dashboard .monthly-chart-shell {
            background: rgba(248, 250, 252, 0.68);
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 16px;
        }

        #dashboard .monthly-summary-pill {
            background: rgba(14, 165, 233, 0.1);
            color: #0369a1;
            border-color: rgba(14, 165, 233, 0.24);
        }

        #dashboard .monthly-summary-pill.peak {
            background: rgba(244, 63, 94, 0.1);
            color: #be123c;
            border-color: rgba(244, 63, 94, 0.26);
        }

        #dashboard .monthly-chart-legend {
            color: #64748b;
        }

        #dashboard .monthly-plot-area {
            border-bottom-color: rgba(148, 163, 184, 0.34);
        }

        #dashboard .monthly-gridline {
            border-top-color: rgba(148, 163, 184, 0.22);
        }

        #dashboard .monthly-gridline-label {
            color: #64748b;
        }

        #dashboard .monthly-col:hover {
            background: rgba(14, 165, 233, 0.06);
        }

        #dashboard .monthly-value-badge {
            color: #334155;
        }

        #dashboard .monthly-col:hover .monthly-value-badge {
            color: #0f172a;
        }

        #dashboard .monthly-value-badge.is-peak {
            background: rgba(255, 228, 230, 0.92);
            color: #be123c;
            border-color: rgba(244, 63, 94, 0.3);
        }

        #dashboard .monthly-value-badge.is-zero {
            color: #cbd5e1;
        }

        #dashboard .monthly-bar.zero {
            background: rgba(148, 163, 184, 0.24);
        }

        #dashboard .monthly-tooltip {
            background: rgba(15, 23, 42, 0.95);
            border: 1px solid rgba(56, 189, 248, 0.32);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.22);
        }

        #dashboard .monthly-tooltip::after {
            border-top-color: rgba(15, 23, 42, 0.95);
        }

        #dashboard .monthly-label {
            color: #475569;
        }

        #dashboard .monthly-label.is-current {
            background: rgba(14, 165, 233, 0.12);
            color: #0369a1;
        }

        #dashboard .monthly-label.is-peak {
            color: #be123c;
        }

        #dashboard .monthly-chart-hint {
            color: #64748b;
        }

        /* Status Overview Donut Chart */
        #dashboard .so-empty-state {
            color: #64748b;
        }

        #dashboard .so-top-pill.good {
            background: rgba(236, 253, 245, 0.92);
            color: #047857;
            border-color: rgba(16, 185, 129, 0.26);
        }
        #dashboard .so-top-pill.warn {
            background: rgba(255, 251, 235, 0.92);
            color: #b45309;
            border-color: rgba(245, 158, 11, 0.28);
        }
        #dashboard .so-top-pill.bad {
            background: rgba(255, 241, 242, 0.92);
            color: #be123c;
            border-color: rgba(244, 63, 94, 0.28);
        }

        #dashboard .so-donut-svg {
            filter: drop-shadow(0 8px 18px rgba(15, 23, 42, 0.09));
        }

        #dashboard .so-donut-track {
            stroke: rgba(148, 163, 184, 0.16);
        }

        #dashboard .so-donut-box.has-hover .so-donut-seg.is-hovered {
            filter: drop-shadow(0 4px 12px rgba(15, 23, 42, 0.18));
        }

        #dashboard .so-center-val {
            color: #0f172a;
        }
        #dashboard .so-center-val[data-so-color="active"] {
            color: #059669;
        }
        #dashboard .so-center-val[data-so-color="expiring"] {
            color: #d97706;
        }
        #dashboard .so-center-val[data-so-color="expired"] {
            color: #e11d48;
        }
        #dashboard .so-center-label {
            color: #475569;
        }
        #dashboard .so-center-sub {
            color: #64748b;
        }

        #dashboard .so-legend-card {
            background: rgba(255, 255, 255, 0.68);
            border-color: rgba(148, 163, 184, 0.22);
            color: #1e293b;
        }
        #dashboard .so-legend-card:hover,
        #dashboard .so-legend-card.is-hovered {
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
        }
        #dashboard .so-legend-name {
            color: #1e293b;
        }
        #dashboard .so-legend-name span {
            color: #64748b !important;
        }
        #dashboard .so-legend-bar-track {
            background: rgba(148, 163, 184, 0.2);
        }
        #dashboard .so-legend-count {
            color: #0f172a;
        }
        #dashboard .so-legend-pct {
            color: #64748b;
        }
        #dashboard .so-hint {
            color: #64748b;
        }

        /* Expiration Alerts by Site */
        #dashboard .site-alerts-empty {
            color: #64748b;
        }
        #dashboard .site-alerts-empty-title {
            color: #0f172a;
        }
        #dashboard .site-alerts-filter-empty {
            background: rgba(248, 250, 252, 0.72);
            border-color: rgba(148, 163, 184, 0.34);
            color: #64748b;
        }
        #dashboard .site-alerts-filter-empty-title {
            color: #334155;
        }

        #dashboard .site-alerts-toolbar {
            background: rgba(248, 250, 252, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.22);
        }

        #dashboard .site-alerts-summary-chips {
            color: #334155;
        }

        #dashboard .site-summary-chip {
            background: rgba(255, 255, 255, 0.88);
            border-color: rgba(148, 163, 184, 0.28);
            color: #334155;
        }
        #dashboard .site-summary-chip.exp {
            background: rgba(255, 241, 242, 0.92);
            border-color: rgba(244, 63, 94, 0.26);
            color: #be123c;
        }
        #dashboard .site-summary-chip.crit {
            background: rgba(255, 251, 235, 0.92);
            border-color: rgba(245, 158, 11, 0.28);
            color: #b45309;
        }
        #dashboard .site-summary-chip.warn {
            background: rgba(240, 249, 255, 0.92);
            border-color: rgba(14, 165, 233, 0.26);
            color: #0369a1;
        }

        #dashboard .site-filter-btn {
            background: rgba(255, 255, 255, 0.86);
            border-color: rgba(148, 163, 184, 0.3);
            color: #475569;
        }
        #dashboard .site-filter-btn:hover {
            border-color: rgba(14, 165, 233, 0.48);
            color: #0369a1;
        }
        #dashboard .site-filter-btn.active {
            background: linear-gradient(135deg, #06b6d4 0%, #4f46e5 55%, #7c3aed 100%);
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.26);
        }

        #dashboard .site-alert-card {
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.94);
            border-top: 3px solid #f43f5e;
            box-shadow:
                0 8px 24px -10px rgba(15, 23, 42, 0.08),
                0 0 0 1px rgba(148, 163, 184, 0.16);
        }
        #dashboard .site-alert-card.warning {
            border-top-color: #f59e0b;
        }
        #dashboard .site-alert-card.success {
            border-top-color: #0ea5e9;
        }
        #dashboard .site-alert-card:hover {
            background: rgba(255, 255, 255, 0.94);
            border-top-color: #f43f5e;
            box-shadow:
                0 14px 30px -12px rgba(15, 23, 42, 0.14),
                0 0 0 1px rgba(56, 189, 248, 0.28);
        }
        #dashboard .site-alert-card.warning:hover {
            border-top-color: #f59e0b;
        }
        #dashboard .site-alert-card.success:hover {
            border-top-color: #0ea5e9;
        }

        #dashboard .site-alert-top {
            background: linear-gradient(180deg, rgba(255, 241, 242, 0.65) 0%, rgba(255, 255, 255, 0) 100%);
        }
        #dashboard .site-alert-card.warning .site-alert-top {
            background: linear-gradient(180deg, rgba(255, 251, 235, 0.72) 0%, rgba(255, 255, 255, 0) 100%);
        }
        #dashboard .site-alert-card.success .site-alert-top {
            background: linear-gradient(180deg, rgba(240, 249, 255, 0.72) 0%, rgba(255, 255, 255, 0) 100%);
        }

        #dashboard .site-alert-title {
            color: #0f172a;
        }
        #dashboard .site-risk-bar {
            background: rgba(148, 163, 184, 0.2);
        }
        #dashboard .site-mini-pill.exp {
            background: #ffe4e6;
            color: #9f1239;
        }
        #dashboard .site-mini-pill.crit {
            background: #fef3c7;
            color: #92400e;
        }
        #dashboard .site-mini-pill.warn {
            background: #e0f2fe;
            color: #075985;
        }

        #dashboard .site-alert-item {
            background: rgba(248, 250, 252, 0.85);
            border-color: rgba(148, 163, 184, 0.2);
        }
        #dashboard .site-alert-item:hover {
            background: rgba(240, 249, 255, 0.96);
            border-color: rgba(56, 189, 248, 0.42);
        }
        #dashboard .site-alert-initials.expired {
            background: #ffe4e6;
            color: #be123c;
        }
        #dashboard .site-alert-initials.critical {
            background: #fef3c7;
            color: #b45309;
        }
        #dashboard .site-alert-initials.warning {
            background: #e0f2fe;
            color: #0369a1;
        }
        #dashboard .site-alert-name {
            color: #0f172a;
        }
        #dashboard .site-alert-sub {
            color: #64748b;
        }

        #dashboard .site-alert-days.expired {
            background: #ffe4e6;
            color: #9f1239;
            border-color: #fda4af;
        }
        #dashboard .site-alert-days.critical {
            background: #fef3c7;
            color: #92400e;
            border-color: #fcd34d;
        }
        #dashboard .site-alert-days.warning {
            background: #e0f2fe;
            color: #075985;
            border-color: #7dd3fc;
        }

        #dashboard .site-alert-more-btn {
            background: rgba(240, 249, 255, 0.85);
            border: 1px dashed rgba(14, 165, 233, 0.42);
            color: #0369a1;
        }
        #dashboard .site-alert-card:hover .site-alert-more-btn {
            background: linear-gradient(135deg, #06b6d4 0%, #4f46e5 55%, #7c3aed 100%);
            border-color: transparent;
            border-style: solid;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25);
        }

        @media (prefers-reduced-motion: reduce) {
            #dashboard .stat-card,
            #dashboard .site-summary-card,
            #dashboard .site-alert-card,
            #dashboard .so-donut-seg,
            #dashboard .monthly-bar {
                transition: none !important;
                animation: none !important;
            }
        }

        /* Expire page Exam action column */
        #expire .table th.expire-exam-col,
        #expire .table td.expire-exam-cell {
            text-align: center;
            width: 68px;
            white-space: nowrap;
        }
        .expire-exam-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #ffffff;
            border: 1px solid rgba(79, 70, 229, 0.25);
            box-shadow: 0 3px 10px rgba(79, 70, 229, 0.28);
            text-decoration: none;
            cursor: pointer;
            vertical-align: middle;
            transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }
        .expire-exam-btn:hover {
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            color: #ffffff;
            transform: translateY(-1px) scale(1.05);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.38);
        }
        .expire-exam-btn:active {
            transform: translateY(0) scale(0.97);
        }
        .expire-exam-btn:focus-visible {
            outline: 2px solid #4f46e5;
            outline-offset: 2px;
        }
        .expire-exam-btn svg {
            width: 17px;
            height: 17px;
            display: block;
        }

        /* ==============================================================
           Thai New Year 2027 Mandatory Re-login Notice & Greeting Modal
           Royal Navy (#0b1b3a) & Brushed Gold (#d4af37) Theme
           ============================================================== */
        .login-ny2027-notice {
            display: none;
            margin-bottom: 1rem;
            padding: 0.78rem 0.95rem;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(11, 27, 58, 0.94) 0%, rgba(23, 47, 94, 0.92) 100%);
            border: 1px solid rgba(232, 196, 106, 0.62);
            box-shadow: 0 10px 24px -12px rgba(2, 6, 23, 0.75), inset 0 1px 0 rgba(255, 238, 186, 0.22);
            color: #fef3c7;
            font-size: 0.85rem;
            line-height: 1.5;
            text-align: center;
        }
        .login-ny2027-notice-title {
            display: block;
            font-weight: 700;
            font-size: 0.88rem;
            color: #f6d57a;
            margin-bottom: 0.18rem;
            letter-spacing: 0.01em;
        }

        .ny2027-overlay {
            position: fixed;
            inset: 0;
            z-index: 12000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
            background: radial-gradient(circle at 50% 35%, rgba(16, 36, 78, 0.68), rgba(5, 11, 26, 0.82));
            -webkit-backdrop-filter: blur(5px);
            backdrop-filter: blur(5px);
            opacity: 0;
            transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .ny2027-overlay.open {
            display: flex;
            opacity: 1;
        }

        .ny2027-dialog {
            position: relative;
            padding: 10px;
            border-radius: 22px;
            background: linear-gradient(155deg, #0a1836 0%, #132955 52%, #09152e 100%);
            border: 1.5px solid rgba(232, 196, 106, 0.78);
            box-shadow:
                0 32px 72px -18px rgba(2, 6, 23, 0.84),
                0 0 0 4px rgba(10, 24, 54, 0.75),
                0 0 0 5px rgba(232, 196, 106, 0.3),
                inset 0 1px 0 rgba(255, 240, 196, 0.35);
            overflow: hidden;
            transform: translateY(10px) scale(0.97);
            transition: transform 0.24s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .ny2027-overlay.open .ny2027-dialog {
            transform: translateY(0) scale(1);
        }

        .ny2027-banner-frame {
            position: relative;
            width: min(740px, 92vw, calc((100vh - 96px) * 1.3333));
            aspect-ratio: 4 / 3;
            border-radius: 14px;
            overflow: hidden;
            border: 1.5px solid rgba(232, 196, 106, 0.72);
            box-shadow: 0 14px 30px -14px rgba(2, 6, 23, 0.72);
            background: #0f173b;
        }
        .ny2027-banner-img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            user-select: none;
            -webkit-user-drag: none;
        }

        /* Interactive hotspot aligned directly onto the card's "เข้าสู่ระบบ (Dashboard)" button */
        .ny2027-enter-hotspot {
            position: absolute;
            left: 33.4%;
            top: 84.0%;
            width: 33.2%;
            height: 8.6%;
            border-radius: 14px;
            border: 2px solid transparent;
            background: transparent;
            padding: 0;
            cursor: pointer;
            transition: background 0.18s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
        }
        .ny2027-enter-hotspot:hover,
        .ny2027-enter-hotspot:focus-visible {
            background: rgba(56, 189, 248, 0.14);
            border-color: rgba(103, 232, 249, 0.92);
            box-shadow: 0 0 24px rgba(56, 189, 248, 0.65), inset 0 0 14px rgba(167, 139, 250, 0.25);
            transform: scale(1.018);
            outline: none;
        }
        .ny2027-enter-hotspot:active {
            transform: scale(0.985);
        }

        @media (max-width: 640px) {
            .ny2027-overlay {
                padding: 14px 10px;
            }
            .ny2027-dialog {
                padding: 7px;
                border-radius: 16px;
            }
            .ny2027-banner-frame {
                border-radius: 11px;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .ny2027-overlay,
            .ny2027-dialog,
            .ny2027-enter-hotspot {
                transition: none !important;
            }
        }

        /* =====================================================================
           UTAC TECH TRAINER PORTAL — UNIFIED DARK/LIGHT SEMICONDUCTOR THEME
           Scoped strictly to authenticated portal (#appContainer & modals).
           Login page (#loginContainer) remains 100% untouched.
           ===================================================================== */
        :root {
            --portal-bg: #070d1a;
            --portal-bg-elevated: #0c1526;
            --portal-surface: rgba(13, 22, 39, 0.88);
            --portal-surface-2: rgba(17, 28, 49, 0.92);
            --portal-surface-solid: #0f192d;
            --portal-input-bg: rgba(9, 16, 30, 0.86);
            --portal-border: rgba(148, 163, 184, 0.16);
            --portal-border-strong: rgba(148, 163, 184, 0.28);
            --portal-text: #e2e8f0;
            --portal-text-strong: #f8fafc;
            --portal-text-muted: #94a3b8;
            --portal-table-head: rgba(15, 25, 45, 0.96);
            --portal-table-row-alt: rgba(15, 23, 42, 0.42);
            --portal-table-hover: rgba(56, 189, 248, 0.08);
            --portal-shadow: 0 18px 42px -18px rgba(2, 6, 23, 0.78);
            --portal-spotlight-alpha: 0.15;
            --portal-sheen-alpha: 0.24;
            --page-accent: #22d3ee;
            --page-accent-2: #14b8a6;
            --page-accent-rgb: 34, 211, 238;
            --page-accent-2-rgb: 20, 184, 166;
        }

        html[data-theme="light"] {
            --portal-bg: #f1f5f9;
            --portal-bg-elevated: #ffffff;
            --portal-surface: rgba(255, 255, 255, 0.94);
            --portal-surface-2: rgba(248, 250, 252, 0.96);
            --portal-surface-solid: #ffffff;
            --portal-input-bg: #ffffff;
            --portal-border: rgba(148, 163, 184, 0.26);
            --portal-border-strong: rgba(100, 116, 139, 0.34);
            --portal-text: #334155;
            --portal-text-strong: #0f172a;
            --portal-text-muted: #64748b;
            --portal-table-head: #f8fafc;
            --portal-table-row-alt: rgba(248, 250, 252, 0.72);
            --portal-table-hover: rgba(14, 165, 233, 0.06);
            --portal-shadow: 0 12px 32px -14px rgba(15, 23, 42, 0.1);
            --portal-spotlight-alpha: 0.055;
            --portal-sheen-alpha: 0.11;
        }

        /* Per-page distinct accents (Dark Mode) */
        #appContainer[data-active-page="dashboard"] {
            --page-accent: #22d3ee;
            --page-accent-2: #14b8a6;
            --page-accent-rgb: 34, 211, 238;
            --page-accent-2-rgb: 20, 184, 166;
        }
        #appContainer[data-active-page="employees"] {
            --page-accent: #a78bfa;
            --page-accent-2: #6366f1;
            --page-accent-rgb: 167, 139, 250;
            --page-accent-2-rgb: 99, 102, 241;
        }
        #appContainer[data-active-page="expire"] {
            --page-accent: #fbbf24;
            --page-accent-2: #f59e0b;
            --page-accent-rgb: 251, 191, 36;
            --page-accent-2-rgb: 245, 158, 11;
        }
        #appContainer[data-active-page="logs"] {
            --page-accent: #34d399;
            --page-accent-2: #38bdf8;
            --page-accent-rgb: 52, 211, 153;
            --page-accent-2-rgb: 56, 189, 248;
        }
        #appContainer[data-active-page="users"] {
            --page-accent: #fb7185;
            --page-accent-2: #ec4899;
            --page-accent-rgb: 251, 113, 133;
            --page-accent-2-rgb: 236, 72, 153;
        }
        #appContainer[data-active-page="company"] {
            --page-accent: #38bdf8;
            --page-accent-2: #f59e0b;
            --page-accent-rgb: 56, 189, 248;
            --page-accent-2-rgb: 245, 158, 11;
        }

        /* Per-page refined accents (Light Mode) */
        html[data-theme="light"] #appContainer[data-active-page="dashboard"] {
            --page-accent: #0891b2;
            --page-accent-2: #0d9488;
            --page-accent-rgb: 8, 145, 178;
            --page-accent-2-rgb: 13, 148, 136;
        }
        html[data-theme="light"] #appContainer[data-active-page="employees"] {
            --page-accent: #7c3aed;
            --page-accent-2: #4f46e5;
            --page-accent-rgb: 124, 58, 237;
            --page-accent-2-rgb: 79, 70, 229;
        }
        html[data-theme="light"] #appContainer[data-active-page="expire"] {
            --page-accent: #d97706;
            --page-accent-2: #ea580c;
            --page-accent-rgb: 217, 119, 6;
            --page-accent-2-rgb: 234, 88, 12;
        }
        html[data-theme="light"] #appContainer[data-active-page="logs"] {
            --page-accent: #059669;
            --page-accent-2: #0284c7;
            --page-accent-rgb: 5, 150, 105;
            --page-accent-2-rgb: 2, 132, 199;
        }
        html[data-theme="light"] #appContainer[data-active-page="users"] {
            --page-accent: #e11d48;
            --page-accent-2: #db2777;
            --page-accent-rgb: 225, 29, 72;
            --page-accent-2-rgb: 219, 39, 119;
        }
        html[data-theme="light"] #appContainer[data-active-page="company"] {
            --page-accent: #2563eb;
            --page-accent-2: #d97706;
            --page-accent-rgb: 37, 99, 235;
            --page-accent-2-rgb: 217, 119, 6;
        }

        html[data-theme="dark"] body {
            background: #070d1a;
            color: #e2e8f0;
        }
        html[data-theme="light"] body {
            background: #f1f5f9;
            color: #334155;
        }

        /* Portal canvas & atmospheric semiconductor backdrop */
        #appContainer {
            position: relative;
            background-color: var(--portal-bg);
            color: var(--portal-text);
            isolation: isolate;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        html[data-theme="dark"] #appContainer {
            background-image:
                radial-gradient(ellipse 68% 45% at 15% 0%, rgba(var(--page-accent-rgb), 0.14) 0%, transparent 62%),
                radial-gradient(ellipse 56% 42% at 88% 8%, rgba(var(--page-accent-2-rgb), 0.1) 0%, transparent 60%),
                linear-gradient(rgba(148, 163, 184, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148, 163, 184, 0.03) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 48px 48px, 48px 48px;
        }

        html[data-theme="light"] #appContainer {
            background-image:
                radial-gradient(ellipse 65% 40% at 14% 0%, rgba(var(--page-accent-rgb), 0.08) 0%, transparent 62%),
                radial-gradient(ellipse 52% 38% at 88% 6%, rgba(var(--page-accent-2-rgb), 0.06) 0%, transparent 58%),
                linear-gradient(rgba(15, 23, 42, 0.024) 1px, transparent 1px),
                linear-gradient(90deg, rgba(15, 23, 42, 0.024) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 52px 52px, 52px 52px;
        }

        /* Subtle mouse-driven ambient cursor spotlight (Portal only) */
        .portal-cursor-spotlight {
            position: fixed;
            top: 0;
            left: 0;
            width: 580px;
            height: 580px;
            margin-left: -290px;
            margin-top: -290px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            background: radial-gradient(
                circle at center,
                rgba(var(--page-accent-rgb), var(--portal-spotlight-alpha)) 0%,
                rgba(var(--page-accent-2-rgb), calc(var(--portal-spotlight-alpha) * 0.52)) 38%,
                transparent 70%
            );
            opacity: 0;
            will-change: transform, opacity;
            transform: translate3d(-999px, -999px, 0);
            transition: opacity 0.35s ease;
        }
        .portal-cursor-spotlight.is-visible {
            opacity: 1;
        }
        html[data-theme="dark"] .portal-cursor-spotlight {
            mix-blend-mode: screen;
        }

        #appContainer .main-content {
            position: relative;
            z-index: 1;
        }

        /* Sleek Semiconductor Top Header */
        #appContainer .header {
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 0.62rem 1.5rem;
            background: linear-gradient(180deg, rgba(10, 17, 32, 0.96) 0%, rgba(8, 14, 27, 0.94) 100%);
            -webkit-backdrop-filter: blur(18px) saturate(140%);
            backdrop-filter: blur(18px) saturate(140%);
            border-bottom: 1px solid rgba(var(--page-accent-rgb), 0.22);
            box-shadow: 0 8px 28px -12px rgba(2, 6, 23, 0.8), 0 1px 0 rgba(var(--page-accent-rgb), 0.14) inset;
            overflow: hidden;
        }

        html[data-theme="light"] #appContainer .header {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.97) 0%, rgba(248, 250, 252, 0.95) 100%);
            border-bottom: 1px solid rgba(var(--page-accent-rgb), 0.24);
            box-shadow: 0 6px 22px -12px rgba(15, 23, 42, 0.12);
        }

        #appContainer .header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, rgba(var(--page-accent-rgb), 0.85) 26%, rgba(var(--page-accent-2-rgb), 0.8) 74%, transparent 100%);
            pointer-events: none;
        }

        #appContainer .header::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(360px circle at var(--portal-mx, 50%) var(--portal-my, 50%), rgba(var(--page-accent-rgb), var(--portal-sheen-alpha)), transparent 65%);
            opacity: 0;
            transition: opacity 0.28s ease;
            pointer-events: none;
            z-index: 0;
        }
        #appContainer .header.is-sheen-hover::after {
            opacity: 1;
        }

        #appContainer .header > * {
            position: relative;
            z-index: 1;
        }

        .portal-brand-group {
            display: flex;
            align-items: center;
            gap: 0.82rem;
            min-width: 0;
        }

        .portal-logo-ring {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            padding: 2px;
            background: linear-gradient(135deg, var(--page-accent), var(--page-accent-2));
            box-shadow: 0 0 16px rgba(var(--page-accent-rgb), 0.35);
            flex-shrink: 0;
        }

        .portal-brand-copy {
            display: flex;
            flex-direction: column;
            gap: 1px;
            min-width: 0;
        }

        #appContainer .header h1,
        .portal-brand-top-row {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 7px;
            line-height: 1.15;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #ffffff;
            text-shadow: none;
            white-space: nowrap;
        }
        html[data-theme="light"] #appContainer .header h1,
        html[data-theme="light"] .portal-brand-top-row {
            color: #0f172a;
            text-shadow: none;
        }

        .portal-brand-main-name {
            font-weight: 800;
            font-size: 17px;
            letter-spacing: -0.02em;
            color: #ffffff;
            white-space: nowrap;
        }
        html[data-theme="light"] .portal-brand-main-name {
            color: #0f172a;
        }

        .portal-brand-main-ver {
            font-weight: 800;
            font-size: 16px;
            letter-spacing: -0.02em;
            color: #67e8f9;
            white-space: nowrap;
        }
        html[data-theme="light"] .portal-brand-main-ver {
            color: #0284c7;
        }

        .portal-brand-ultra-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #ffffff;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 58%, #38bdf8 100%);
            box-shadow: 0 0 14px rgba(139, 92, 246, 0.58), inset 0 1px 0 rgba(255, 255, 255, 0.32);
            white-space: nowrap;
        }
        html[data-theme="light"] .portal-brand-ultra-badge {
            box-shadow: 0 2px 10px rgba(99, 102, 241, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.35);
        }

        .portal-brand-subtitle {
            font-weight: 500;
            font-size: 11.5px;
            letter-spacing: 0.005em;
            color: #9eb3cc;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        html[data-theme="light"] .portal-brand-subtitle {
            color: #475569;
        }

        .portal-brand-org-sep {
            width: 1px;
            height: 28px;
            background: rgba(148, 163, 184, 0.24);
            flex-shrink: 0;
        }
        html[data-theme="light"] .portal-brand-org-sep {
            background: rgba(148, 163, 184, 0.38);
        }

        .portal-brand-org {
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.06em;
            line-height: 1.35;
            color: #8ea4c2;
            white-space: nowrap;
            flex-shrink: 0;
        }
        html[data-theme="light"] .portal-brand-org {
            color: #64748b;
        }

        .portal-header-controls {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .portal-user-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.56rem;
            padding: 0.24rem 0.82rem 0.24rem 0.32rem;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.22);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }
        html[data-theme="light"] .portal-user-pill {
            background: #f8fafc;
            border-color: rgba(148, 163, 184, 0.34);
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }

        #appContainer .user-info {
            color: var(--portal-text-strong);
            font-size: 0.84rem;
            font-weight: 600;
            text-shadow: none;
        }

        #appContainer .btn-manual {
            display: inline-flex;
            align-items: center;
            gap: 0.42rem;
            padding: 0.44rem 0.88rem;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #e2e8f0;
            background: rgba(30, 41, 59, 0.78);
            border: 1px solid rgba(148, 163, 184, 0.24);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
            text-decoration: none;
            transition: border-color 0.2s ease, background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }
        #appContainer .btn-manual:hover {
            color: #ffffff;
            background: rgba(var(--page-accent-rgb), 0.16);
            border-color: rgba(var(--page-accent-rgb), 0.52);
            box-shadow: 0 0 14px rgba(var(--page-accent-rgb), 0.22);
            transform: translateY(-1px);
        }
        html[data-theme="light"] #appContainer .btn-manual {
            color: #1e293b;
            background: #ffffff;
            border-color: rgba(148, 163, 184, 0.36);
        }
        html[data-theme="light"] #appContainer .btn-manual:hover {
            color: var(--page-accent);
            background: rgba(var(--page-accent-rgb), 0.08);
            border-color: rgba(var(--page-accent-rgb), 0.45);
        }

        /* Compact Pill-Shaped Light / Dark Toggle right next to Logout */
        .portal-theme-toggle {
            position: relative;
            display: inline-grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            padding: 3px;
            height: 36px;
            min-width: 132px;
            border-radius: 999px;
            border: 1px solid rgba(var(--page-accent-rgb), 0.34);
            background: rgba(10, 18, 34, 0.92);
            box-shadow: inset 0 1px 4px rgba(2, 6, 23, 0.6), 0 0 14px rgba(var(--page-accent-rgb), 0.14);
            cursor: pointer;
            user-select: none;
            font-family: inherit;
            transition: border-color 0.22s ease, box-shadow 0.22s ease, background 0.22s ease;
        }
        .portal-theme-toggle:hover {
            border-color: rgba(var(--page-accent-rgb), 0.68);
            box-shadow: inset 0 1px 4px rgba(2, 6, 23, 0.55), 0 0 18px rgba(var(--page-accent-rgb), 0.28);
        }
        .portal-theme-toggle:focus-visible {
            outline: 2px solid var(--page-accent);
            outline-offset: 2px;
        }
        html[data-theme="light"] .portal-theme-toggle {
            background: #e2e8f0;
            border-color: rgba(148, 163, 184, 0.48);
            box-shadow: inset 0 1px 3px rgba(15, 23, 42, 0.1);
        }

        .portal-theme-thumb {
            position: absolute;
            top: 3px;
            left: 3px;
            width: calc(50% - 3px);
            height: calc(100% - 6px);
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(var(--page-accent-rgb), 0.28) 0%, rgba(var(--page-accent-2-rgb), 0.32) 100%);
            border: 1px solid rgba(var(--page-accent-rgb), 0.6);
            box-shadow: 0 0 12px rgba(var(--page-accent-rgb), 0.34), inset 0 1px 0 rgba(255, 255, 255, 0.22);
            transform: translate3d(100%, 0, 0);
            transition: transform 0.26s cubic-bezier(0.34, 1.35, 0.64, 1), background 0.24s ease, border-color 0.24s ease, box-shadow 0.24s ease;
            pointer-events: none;
        }
        html[data-theme="light"] .portal-theme-thumb {
            transform: translate3d(0, 0, 0);
            background: #ffffff;
            border-color: rgba(var(--page-accent-rgb), 0.42);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.12);
        }

        .portal-theme-opt {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.28rem;
            padding: 0 0.45rem;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            color: #94a3b8;
            transition: color 0.22s ease;
            pointer-events: none;
        }
        .portal-theme-opt svg {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
        }
        html[data-theme="dark"] .portal-theme-opt.is-dark {
            color: #e0f2fe;
        }
        html[data-theme="light"] .portal-theme-opt.is-light {
            color: #0f172a;
        }
        html[data-theme="light"] .portal-theme-opt.is-dark {
            color: #64748b;
        }

        #appContainer .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 0.38rem;
            padding: 0.46rem 0.96rem;
            border-radius: 10px;
            background: linear-gradient(135deg, #f43f5e 0%, #dc2626 100%);
            border: 1px solid rgba(254, 202, 202, 0.28);
            color: #ffffff;
            font-size: 0.84rem;
            font-weight: 700;
            box-shadow: 0 6px 18px -6px rgba(244, 63, 94, 0.65);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }
        #appContainer .btn-logout:hover {
            transform: translateY(-1px);
            filter: brightness(1.06);
            box-shadow: 0 10px 22px -6px rgba(244, 63, 94, 0.8);
        }

        /* Unified Navigation Tabs Bar (Semiconductor Glass + Glowing Active Accent) */
        #appContainer .nav-tabs {
            background: rgba(9, 15, 29, 0.92);
            border-bottom: 1px solid rgba(var(--page-accent-rgb), 0.2);
            box-shadow: 0 10px 28px -14px rgba(2, 6, 23, 0.72);
            padding: 0.56rem 1.5rem;
            gap: 0.5rem;
        }
        html[data-theme="light"] #appContainer .nav-tabs {
            background: rgba(255, 255, 255, 0.92);
            border-bottom: 1px solid rgba(var(--page-accent-rgb), 0.2);
            box-shadow: 0 6px 20px -12px rgba(15, 23, 42, 0.08);
        }

        #appContainer .nav-tab {
            color: #94a3b8;
            border: 1px solid transparent;
            border-radius: 11px;
        }
        html[data-theme="light"] #appContainer .nav-tab {
            color: #475569;
        }

        #appContainer .nav-tab[data-page="dashboard"] { --tab-color: #22d3ee; --tab-soft: rgba(34, 211, 238, 0.14); --tab-glow: rgba(34, 211, 238, 0.42); }
        #appContainer .nav-tab[data-page="employees"] { --tab-color: #a78bfa; --tab-soft: rgba(167, 139, 250, 0.14); --tab-glow: rgba(167, 139, 250, 0.42); }
        #appContainer .nav-tab[data-page="expire"] { --tab-color: #fbbf24; --tab-soft: rgba(251, 191, 36, 0.14); --tab-glow: rgba(251, 191, 36, 0.42); }
        #appContainer .nav-tab[data-page="logs"] { --tab-color: #34d399; --tab-soft: rgba(52, 211, 153, 0.14); --tab-glow: rgba(52, 211, 153, 0.42); }
        #appContainer .nav-tab[data-page="users"] { --tab-color: #fb7185; --tab-soft: rgba(251, 113, 133, 0.14); --tab-glow: rgba(251, 113, 133, 0.42); }
        #appContainer .nav-tab[data-page="company"] { --tab-color: #38bdf8; --tab-soft: rgba(56, 189, 248, 0.14); --tab-glow: rgba(56, 189, 248, 0.42); }

        html[data-theme="light"] #appContainer .nav-tab[data-page="dashboard"] { --tab-color: #0891b2; --tab-soft: rgba(8, 145, 178, 0.12); }
        html[data-theme="light"] #appContainer .nav-tab[data-page="employees"] { --tab-color: #7c3aed; --tab-soft: rgba(124, 58, 237, 0.12); }
        html[data-theme="light"] #appContainer .nav-tab[data-page="expire"] { --tab-color: #d97706; --tab-soft: rgba(217, 119, 6, 0.12); }
        html[data-theme="light"] #appContainer .nav-tab[data-page="logs"] { --tab-color: #059669; --tab-soft: rgba(5, 150, 105, 0.12); }
        html[data-theme="light"] #appContainer .nav-tab[data-page="users"] { --tab-color: #e11d48; --tab-soft: rgba(225, 29, 72, 0.12); }
        html[data-theme="light"] #appContainer .nav-tab[data-page="company"] { --tab-color: #2563eb; --tab-soft: rgba(37, 99, 235, 0.12); }

        html[data-theme="dark"] #appContainer .nav-tab:not(.active):hover {
            color: #f8fafc;
            background: rgba(var(--page-accent-rgb), 0.1);
            border-color: rgba(148, 163, 184, 0.18);
        }
        html[data-theme="dark"] #appContainer .nav-tab:not(.active):hover .nav-tab-icon {
            background: rgba(15, 23, 42, 0.9);
            color: var(--tab-color);
            box-shadow: 0 0 12px var(--tab-glow);
        }
        html[data-theme="dark"] #appContainer .nav-tab-indicator {
            border-radius: 11px;
            border: 1px solid rgba(var(--page-accent-rgb), 0.48);
            border-bottom: 2px solid var(--page-accent);
        }

        /* Subtle Mouse-Driven Border Sheen on Portal Cards */
        #appContainer .card,
        #appContainer .stat-card,
        #appContainer .site-summary-card,
        #appContainer .company-header-card,
        #appContainer .company-filter-card,
        #appContainer .company-stat-card,
        #appContainer .company-table-card {
            position: relative;
        }
        #appContainer .card::after,
        #appContainer .company-header-card::after,
        #appContainer .company-filter-card::after,
        #appContainer .company-stat-card::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1px;
            background: radial-gradient(
                280px circle at var(--portal-mx, 50%) var(--portal-my, 0%),
                rgba(var(--page-accent-rgb), 0.72) 0%,
                rgba(var(--page-accent-2-rgb), 0.34) 40%,
                transparent 72%
            );
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.28s ease;
            pointer-events: none;
            z-index: 2;
        }
        #appContainer .card.is-sheen-hover::after,
        #appContainer .company-header-card.is-sheen-hover::after,
        #appContainer .company-filter-card.is-sheen-hover::after,
        #appContainer .company-stat-card.is-sheen-hover::after {
            opacity: 0.9;
        }
        html[data-theme="light"] #appContainer .card.is-sheen-hover::after,
        html[data-theme="light"] #appContainer .company-header-card.is-sheen-hover::after,
        html[data-theme="light"] #appContainer .company-filter-card.is-sheen-hover::after,
        html[data-theme="light"] #appContainer .company-stat-card.is-sheen-hover::after {
            opacity: 0.42;
        }

        /* ================================================================
           DARK MODE — SEMICONDUCTOR / IC SURFACES ACROSS ALL 6 PAGES
           ================================================================ */
        html[data-theme="dark"] #appContainer .card,
        html[data-theme="dark"] #dashboard .card {
            background: var(--portal-surface) !important;
            border: 1px solid rgba(var(--page-accent-rgb), 0.18) !important;
            box-shadow: var(--portal-shadow), inset 0 1px 0 rgba(255, 255, 255, 0.05) !important;
            color: var(--portal-text);
        }

        html[data-theme="dark"] #appContainer .card-header,
        html[data-theme="dark"] #dashboard .card-header {
            background: linear-gradient(180deg, rgba(16, 26, 46, 0.9) 0%, rgba(12, 20, 36, 0.72) 100%) !important;
            border-bottom: 1px solid rgba(var(--page-accent-rgb), 0.18) !important;
        }

        html[data-theme="dark"] #appContainer .card-title,
        html[data-theme="dark"] #dashboard .card-title {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] #employees .card-title,
        html[data-theme="dark"] #expire .card-title,
        html[data-theme="dark"] #logs .card-title,
        html[data-theme="dark"] #users .card-title {
            background: linear-gradient(135deg, rgba(var(--page-accent-rgb), 0.18) 0%, rgba(15, 25, 45, 0.94) 100%) !important;
            color: #f8fafc !important;
            border: 1px solid rgba(var(--page-accent-rgb), 0.36) !important;
            border-left: 4px solid var(--page-accent) !important;
            box-shadow: 0 8px 24px -12px rgba(var(--page-accent-rgb), 0.48), inset 0 1px 0 rgba(255, 255, 255, 0.08) !important;
            text-shadow: 0 0 18px rgba(var(--page-accent-rgb), 0.28);
        }

        html[data-theme="dark"] #appContainer .filters {
            background: rgba(9, 16, 30, 0.56);
            border: 1px solid rgba(148, 163, 184, 0.14);
            border-radius: 14px;
            padding: 1rem;
        }

        html[data-theme="dark"] #appContainer .filter-group label,
        html[data-theme="dark"] #appContainer .form-group label,
        html[data-theme="dark"] #appContainer .company-field label {
            color: #cbd5e1 !important;
        }

        html[data-theme="dark"] #appContainer input[type="text"],
        html[data-theme="dark"] #appContainer input[type="date"],
        html[data-theme="dark"] #appContainer input[type="number"],
        html[data-theme="dark"] #appContainer input[type="password"],
        html[data-theme="dark"] #appContainer select,
        html[data-theme="dark"] #appContainer textarea,
        html[data-theme="dark"] #appContainer .company-input,
        html[data-theme="dark"] #appContainer .company-select,
        html[data-theme="dark"] #appContainer .users-search-input {
            background: var(--portal-input-bg) !important;
            color: #f1f5f9 !important;
            border: 1px solid rgba(148, 163, 184, 0.24) !important;
            color-scheme: dark;
        }

        html[data-theme="dark"] #appContainer input:focus,
        html[data-theme="dark"] #appContainer select:focus,
        html[data-theme="dark"] #appContainer textarea:focus,
        html[data-theme="dark"] #appContainer .company-input:focus {
            border-color: var(--page-accent) !important;
            box-shadow: 0 0 0 3px rgba(var(--page-accent-rgb), 0.2) !important;
            outline: none;
        }

        html[data-theme="dark"] #appContainer option {
            background: #0f172a;
            color: #f1f5f9;
        }

        /* Multi-select dropdowns (Employees, Expire, Company, Modals) */
        html[data-theme="dark"] #appContainer .multi-dropdown-toggle,
        html[data-theme="dark"] .modal .multi-dropdown-toggle,
        html[data-theme="dark"] #appContainer .multi-dropdown-trigger,
        html[data-theme="dark"] #appContainer .ce-multi-trigger {
            background: var(--portal-input-bg) !important;
            border: 1px solid rgba(148, 163, 184, 0.28) !important;
            color: #f1f5f9 !important;
        }
        html[data-theme="dark"] #appContainer .multi-dropdown-label,
        html[data-theme="dark"] .modal .multi-dropdown-label {
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] #appContainer .multi-dropdown-label.has-selection,
        html[data-theme="dark"] .modal .multi-dropdown-label.has-selection {
            color: var(--page-accent) !important;
            font-weight: 700;
        }
        html[data-theme="dark"] #appContainer .multi-dropdown-arrow,
        html[data-theme="dark"] .modal .multi-dropdown-arrow {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] #appContainer .multi-dropdown-toggle:hover,
        html[data-theme="dark"] #appContainer .multi-dropdown.open .multi-dropdown-toggle,
        html[data-theme="dark"] .modal .multi-dropdown-toggle:hover,
        html[data-theme="dark"] .modal .multi-dropdown.open .multi-dropdown-toggle,
        html[data-theme="dark"] #appContainer .multi-dropdown-trigger:hover,
        html[data-theme="dark"] #appContainer .ce-multi-trigger:hover,
        html[data-theme="dark"] #appContainer .ce-multi.open .ce-multi-trigger {
            border-color: var(--page-accent) !important;
            box-shadow: 0 0 0 3px rgba(var(--page-accent-rgb), 0.18) !important;
        }
        html[data-theme="dark"] #appContainer .multi-dropdown-menu,
        html[data-theme="dark"] .modal .multi-dropdown-menu,
        html[data-theme="dark"] #appContainer .ce-multi-menu {
            background: #0f1b31 !important;
            border: 1px solid rgba(var(--page-accent-rgb), 0.36) !important;
            box-shadow: 0 18px 42px rgba(2, 6, 23, 0.85) !important;
            color: #f1f5f9 !important;
            z-index: 600 !important;
        }
        html[data-theme="dark"] #appContainer .multi-dropdown-item,
        html[data-theme="dark"] .modal .multi-dropdown-item,
        html[data-theme="dark"] #appContainer .ce-multi-item,
        html[data-theme="dark"] #appContainer .ce-multi-placeholder {
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] #appContainer .multi-dropdown-item:hover,
        html[data-theme="dark"] .modal .multi-dropdown-item:hover,
        html[data-theme="dark"] #appContainer .ce-multi-item:hover {
            background: rgba(var(--page-accent-rgb), 0.16) !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] #appContainer .multi-dropdown-actions,
        html[data-theme="dark"] #appContainer .multi-dropdown-search-wrap,
        html[data-theme="dark"] .modal .multi-dropdown-actions,
        html[data-theme="dark"] .modal .multi-dropdown-search-wrap,
        html[data-theme="dark"] #appContainer .ce-multi-actions,
        html[data-theme="dark"] #appContainer .ce-multi-search-wrap {
            background: rgba(9, 16, 30, 0.9) !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
        }
        html[data-theme="dark"] #appContainer .multi-dropdown-action,
        html[data-theme="dark"] .modal .multi-dropdown-action,
        html[data-theme="dark"] #appContainer .ce-multi-action {
            background: rgba(var(--page-accent-rgb), 0.14) !important;
            color: var(--page-accent) !important;
            border-color: rgba(var(--page-accent-rgb), 0.32) !important;
        }
        html[data-theme="dark"] #appContainer .multi-dropdown-action:hover,
        html[data-theme="dark"] .modal .multi-dropdown-action:hover {
            background: rgba(var(--page-accent-rgb), 0.24) !important;
            color: #ffffff !important;
        }

        /* Secondary buttons in Dark Mode */
        html[data-theme="dark"] #appContainer .btn-secondary {
            background: rgba(30, 41, 59, 0.85);
            color: #e2e8f0;
            border: 1px solid rgba(148, 163, 184, 0.26);
        }
        html[data-theme="dark"] #appContainer .btn-secondary:hover {
            background: rgba(var(--page-accent-rgb), 0.16);
            border-color: rgba(var(--page-accent-rgb), 0.5);
            color: #ffffff;
        }

        /* Clear legacy Light Mode pastel page backgrounds across ALL 6 pages in Dark Mode */
        html[data-theme="dark"] #dashboard,
        html[data-theme="dark"] #employees,
        html[data-theme="dark"] #expire,
        html[data-theme="dark"] #logs,
        html[data-theme="dark"] #users,
        html[data-theme="dark"] #company {
            background: transparent !important;
        }
        html[data-theme="dark"] #dashboard::before,
        html[data-theme="dark"] #employees::before,
        html[data-theme="dark"] #expire::before,
        html[data-theme="dark"] #logs::before,
        html[data-theme="dark"] #users::before,
        html[data-theme="dark"] #company::before {
            background: none !important;
        }

        /* Ensure .status-expiring-soon has crisp styling in Light Mode too */
        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.24rem 0.62rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            white-space: nowrap;
        }
        .status-expiring,
        .status-expiring-soon {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }

        /* Tables across all pages in Dark Mode — High-Contrast Deep Navy Rows */
        html[data-theme="dark"] #appContainer .table-container {
            background: #0b1324 !important;
            border: 1px solid rgba(var(--page-accent-rgb), 0.24) !important;
            border-radius: 14px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04);
        }
        html[data-theme="dark"] #appContainer .table,
        html[data-theme="dark"] .modal .table {
            background: #0b1324 !important;
            color: #f1f5f9 !important;
        }
        html[data-theme="dark"] #appContainer .table th,
        html[data-theme="dark"] .modal .table th {
            background: #101c34 !important;
            color: #f8fafc !important;
            text-shadow: none !important;
            border-bottom: 2px solid rgba(var(--page-accent-rgb), 0.38) !important;
            border-right: 1px solid rgba(148, 163, 184, 0.14) !important;
        }
        html[data-theme="dark"] #appContainer .table tbody tr,
        html[data-theme="dark"] .modal .table tbody tr {
            background: #0b1324 !important;
        }
        html[data-theme="dark"] #appContainer .table tbody tr:nth-child(even),
        html[data-theme="dark"] .modal .table tbody tr:nth-child(even) {
            background: #111c33 !important;
        }
        html[data-theme="dark"] #appContainer .table tbody tr:hover,
        html[data-theme="dark"] .modal .table tbody tr:hover {
            background: rgba(var(--page-accent-rgb), 0.16) !important;
        }
        html[data-theme="dark"] #appContainer .table td,
        html[data-theme="dark"] .modal .table td {
            color: #f1f5f9 !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.15) !important;
            background: transparent !important;
        }
        html[data-theme="dark"] #employees .table td:nth-child(2),
        html[data-theme="dark"] #employees .table td:nth-child(3),
        html[data-theme="dark"] #expire .table td:nth-child(2),
        html[data-theme="dark"] #expire .table td:nth-child(3) {
            color: #f8fafc !important;
            font-weight: 600;
        }

        /* Special Row States (Urgent / Deleted / Hidden) in Dark Mode */
        html[data-theme="dark"] #appContainer .table tbody tr.urgent-expiry,
        html[data-theme="dark"] .modal .table tbody tr.urgent-expiry {
            background: rgba(245, 158, 11, 0.13) !important;
            background-color: rgba(245, 158, 11, 0.13) !important;
        }
        html[data-theme="dark"] #appContainer .table tbody tr.urgent-expiry:hover {
            background: rgba(245, 158, 11, 0.22) !important;
        }
        html[data-theme="dark"] #appContainer .table tbody tr.urgent-expiry td,
        html[data-theme="dark"] .modal .table tbody tr.urgent-expiry td {
            color: #fef3c7 !important;
        }
        html[data-theme="dark"] #appContainer .table tbody tr.deleted-row {
            background: rgba(244, 63, 94, 0.12) !important;
            opacity: 0.72;
        }
        html[data-theme="dark"] #appContainer .table tbody tr.deleted-row td {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] #appContainer .table tbody tr.hidden-row {
            background: rgba(100, 116, 139, 0.18) !important;
        }
        html[data-theme="dark"] #appContainer .table tbody tr.hidden-row td {
            color: #cbd5e1 !important;
        }

        /* Status, Role, Company & Action Badges in Dark Mode */
        html[data-theme="dark"] .status-active {
            background: rgba(16, 185, 129, 0.2) !important;
            color: #6ee7b7 !important;
            border: 1px solid rgba(52, 211, 153, 0.42) !important;
        }
        html[data-theme="dark"] .status-expiring,
        html[data-theme="dark"] .status-expiring-soon {
            background: rgba(245, 158, 11, 0.22) !important;
            color: #fde68a !important;
            border: 1px solid rgba(251, 191, 36, 0.46) !important;
        }
        html[data-theme="dark"] .status-expired {
            background: rgba(244, 63, 94, 0.24) !important;
            color: #fda4af !important;
            border: 1px solid rgba(251, 113, 133, 0.46) !important;
        }
        html[data-theme="dark"] .hidden-badge {
            background: rgba(148, 163, 184, 0.24) !important;
            color: #f1f5f9 !important;
            border: 1px solid rgba(148, 163, 184, 0.36);
        }
        html[data-theme="dark"] .bulk-role-badge {
            background: rgba(148, 163, 184, 0.2) !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(148, 163, 184, 0.3);
        }
        html[data-theme="dark"] .bulk-role-badge.r-admin {
            background: rgba(245, 158, 11, 0.22) !important;
            color: #fde68a !important;
            border-color: rgba(251, 191, 36, 0.42);
        }
        html[data-theme="dark"] .bulk-role-badge.r-editor {
            background: rgba(244, 63, 94, 0.22) !important;
            color: #fda4af !important;
            border-color: rgba(251, 113, 133, 0.42);
        }
        html[data-theme="dark"] .bulk-role-badge.r-user {
            background: rgba(56, 189, 248, 0.22) !important;
            color: #7dd3fc !important;
            border-color: rgba(56, 189, 248, 0.42);
        }
        html[data-theme="dark"] .bulk-role-badge.r-viewer {
            background: rgba(148, 163, 184, 0.2) !important;
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.35);
        }
        html[data-theme="dark"] .company-days-pill.d-active {
            background: rgba(16, 185, 129, 0.2) !important;
            color: #6ee7b7 !important;
            border-color: rgba(52, 211, 153, 0.42) !important;
        }
        html[data-theme="dark"] .company-days-pill.d-warn {
            background: rgba(245, 158, 11, 0.22) !important;
            color: #fde68a !important;
            border-color: rgba(251, 191, 36, 0.45) !important;
        }
        html[data-theme="dark"] .company-days-pill.d-expired {
            background: rgba(244, 63, 94, 0.24) !important;
            color: #fda4af !important;
            border-color: rgba(251, 113, 133, 0.45) !important;
        }
        html[data-theme="dark"] .company-days-pill.d-na {
            background: rgba(148, 163, 184, 0.14) !important;
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] .company-dept-badge {
            background: rgba(56, 189, 248, 0.18) !important;
            color: #bae6fd !important;
            border: 1px solid rgba(56, 189, 248, 0.34) !important;
        }
        html[data-theme="dark"] .resigned-status-pill.is-left {
            background: rgba(244, 63, 94, 0.22) !important;
            color: #fda4af !important;
        }
        html[data-theme="dark"] .resigned-status-pill.is-rejoined {
            background: rgba(16, 185, 129, 0.2) !important;
            color: #6ee7b7 !important;
        }
        html[data-theme="dark"] .employee-photo {
            border-color: rgba(148, 163, 184, 0.35) !important;
        }
        html[data-theme="dark"] #appContainer .checkbox-group label,
        html[data-theme="dark"] #appContainer .users-count-summary,
        html[data-theme="dark"] #appContainer .pagination-info {
            color: #e2e8f0 !important;
        }

        /* Pagination in Dark Mode */
        html[data-theme="dark"] #appContainer .pagination button,
        html[data-theme="dark"] #appContainer .company-page-btn {
            background: rgba(15, 25, 45, 0.9);
            color: #cbd5e1;
            border: 1px solid rgba(148, 163, 184, 0.24);
        }
        html[data-theme="dark"] #appContainer .pagination button:hover:not(:disabled),
        html[data-theme="dark"] #appContainer .company-page-btn:hover:not(:disabled) {
            border-color: var(--page-accent);
            color: #ffffff;
            background: rgba(var(--page-accent-rgb), 0.18);
        }
        html[data-theme="dark"] #appContainer .pagination button.active,
        html[data-theme="dark"] #appContainer .company-page-btn.active {
            background: linear-gradient(135deg, var(--page-accent), var(--page-accent-2));
            color: #04101f;
            border-color: transparent;
            font-weight: 700;
        }

        /* ================================================================
           PAGE 1: DASHBOARD — CYAN / TEAL IC-GRID ACCENT
           ================================================================ */
        html[data-theme="dark"] #dashboard {
            background: transparent !important;
        }
        html[data-theme="dark"] #dashboard .stat-card {
            background: linear-gradient(160deg, rgba(14, 24, 44, 0.94) 0%, rgba(10, 18, 34, 0.96) 100%) !important;
            border: 1px solid rgba(34, 211, 238, 0.22) !important;
            box-shadow: 0 18px 38px -16px rgba(2, 6, 23, 0.85), inset 0 1px 0 rgba(255, 255, 255, 0.06) !important;
        }
        html[data-theme="dark"] #dashboard .stat-card:hover {
            border-color: rgba(34, 211, 238, 0.5) !important;
            box-shadow: 0 22px 44px -16px rgba(2, 6, 23, 0.9), 0 0 22px rgba(34, 211, 238, 0.14) !important;
        }
        html[data-theme="dark"] #dashboard .stat-icon {
            background: rgba(34, 211, 238, 0.12) !important;
            border: 1px solid rgba(34, 211, 238, 0.28) !important;
        }
        html[data-theme="dark"] #dashboard .stat-card.success .stat-icon {
            background: rgba(16, 185, 129, 0.14) !important;
            border-color: rgba(52, 211, 153, 0.32) !important;
        }
        html[data-theme="dark"] #dashboard .stat-card.warning .stat-icon {
            background: rgba(245, 158, 11, 0.14) !important;
            border-color: rgba(251, 191, 36, 0.34) !important;
        }
        html[data-theme="dark"] #dashboard .stat-card.danger .stat-icon {
            background: rgba(244, 63, 94, 0.14) !important;
            border-color: rgba(251, 113, 133, 0.34) !important;
        }
        html[data-theme="dark"] #dashboard .stat-value {
            color: #38bdf8 !important;
            text-shadow: 0 0 24px rgba(34, 211, 238, 0.28);
        }
        html[data-theme="dark"] #dashboard .stat-card.success .stat-value { color: #34d399 !important; }
        html[data-theme="dark"] #dashboard .stat-card.warning .stat-value { color: #fbbf24 !important; }
        html[data-theme="dark"] #dashboard .stat-card.danger .stat-value { color: #fb7185 !important; }
        html[data-theme="dark"] #dashboard .stat-label,
        html[data-theme="dark"] #dashboard .stat-click-hint {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] #dashboard .stat-pct-pill {
            background: rgba(34, 211, 238, 0.14) !important;
            color: #67e8f9 !important;
            border: 1px solid rgba(34, 211, 238, 0.28) !important;
        }
        html[data-theme="dark"] #dashboard .stat-card.success .stat-pct-pill { background: rgba(16, 185, 129, 0.15) !important; color: #6ee7b7 !important; border-color: rgba(52, 211, 153, 0.3) !important; }
        html[data-theme="dark"] #dashboard .stat-card.warning .stat-pct-pill { background: rgba(245, 158, 11, 0.15) !important; color: #fcd34d !important; border-color: rgba(251, 191, 36, 0.3) !important; }
        html[data-theme="dark"] #dashboard .stat-card.danger .stat-pct-pill { background: rgba(244, 63, 94, 0.16) !important; color: #fda4af !important; border-color: rgba(251, 113, 133, 0.32) !important; }

        /* Site Summary Cards in Dark Mode */
        html[data-theme="dark"] #dashboard .site-summary-card {
            background: linear-gradient(160deg, rgba(13, 23, 42, 0.94) 0%, rgba(9, 17, 32, 0.96) 100%) !important;
            border: 1px solid rgba(34, 211, 238, 0.2) !important;
            box-shadow: 0 14px 30px -14px rgba(2, 6, 23, 0.8) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] #dashboard .site-summary-card:hover {
            border-color: rgba(34, 211, 238, 0.48) !important;
        }
        html[data-theme="dark"] #dashboard .site-summary-title,
        html[data-theme="dark"] #dashboard .site-summary-total strong,
        html[data-theme="dark"] #dashboard .site-summary-name {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] #dashboard .site-summary-sub,
        html[data-theme="dark"] #dashboard .site-summary-footer,
        html[data-theme="dark"] #dashboard .site-summary-total span {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] #dashboard .site-stat-box,
        html[data-theme="dark"] #dashboard .site-summary-metric {
            background: rgba(15, 25, 45, 0.82) !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }
        html[data-theme="dark"] #dashboard .site-stat-box.active,
        html[data-theme="dark"] #dashboard .site-summary-metric.active {
            background: rgba(16, 185, 129, 0.12) !important;
            border-color: rgba(52, 211, 153, 0.26) !important;
        }
        html[data-theme="dark"] #dashboard .site-stat-box.expiring,
        html[data-theme="dark"] #dashboard .site-summary-metric.expiring {
            background: rgba(245, 158, 11, 0.12) !important;
            border-color: rgba(251, 191, 36, 0.26) !important;
        }
        html[data-theme="dark"] #dashboard .site-stat-box.expired,
        html[data-theme="dark"] #dashboard .site-summary-metric.expired {
            background: rgba(244, 63, 94, 0.12) !important;
            border-color: rgba(251, 113, 133, 0.26) !important;
        }
        html[data-theme="dark"] #dashboard .site-summary-action {
            color: #38bdf8 !important;
        }

        /* Dashboard Charts & Site Alerts in Dark Mode */
        html[data-theme="dark"] #dashboard .monthly-chart-shell,
        html[data-theme="dark"] #dashboard .monthly-plot-area {
            background: rgba(9, 16, 30, 0.56) !important;
            border-color: rgba(34, 211, 238, 0.16) !important;
        }
        html[data-theme="dark"] #dashboard .monthly-gridline {
            border-color: rgba(148, 163, 184, 0.14) !important;
        }
        html[data-theme="dark"] #dashboard .monthly-gridline-label,
        html[data-theme="dark"] #dashboard .monthly-label,
        html[data-theme="dark"] #dashboard .monthly-chart-legend,
        html[data-theme="dark"] #dashboard .monthly-chart-hint {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] #dashboard .monthly-summary-pill {
            background: rgba(34, 211, 238, 0.12) !important;
            color: #67e8f9 !important;
            border-color: rgba(34, 211, 238, 0.28) !important;
        }
        html[data-theme="dark"] #dashboard .monthly-summary-pill.peak {
            background: rgba(245, 158, 11, 0.14) !important;
            color: #fcd34d !important;
            border-color: rgba(251, 191, 36, 0.32) !important;
        }
        html[data-theme="dark"] #dashboard .so-legend-card {
            background: rgba(14, 23, 42, 0.88) !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] #dashboard .so-legend-name,
        html[data-theme="dark"] #dashboard .so-legend-count,
        html[data-theme="dark"] #dashboard .so-center-total,
        html[data-theme="dark"] #dashboard .so-center-value {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] #dashboard .so-legend-pct,
        html[data-theme="dark"] #dashboard .so-center-label {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] #dashboard .so-legend-bar-track {
            background: rgba(148, 163, 184, 0.18) !important;
        }
        html[data-theme="dark"] #dashboard .site-alert-card {
            background: rgba(13, 22, 40, 0.92) !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            box-shadow: 0 14px 32px -16px rgba(2, 6, 23, 0.85) !important;
        }
        html[data-theme="dark"] #dashboard .site-alert-top {
            background: linear-gradient(180deg, rgba(244, 63, 94, 0.12) 0%, transparent 100%) !important;
        }
        html[data-theme="dark"] #dashboard .site-alert-card.warning .site-alert-top {
            background: linear-gradient(180deg, rgba(245, 158, 11, 0.12) 0%, transparent 100%) !important;
        }
        html[data-theme="dark"] #dashboard .site-alert-card.success .site-alert-top {
            background: linear-gradient(180deg, rgba(34, 211, 238, 0.12) 0%, transparent 100%) !important;
        }
        html[data-theme="dark"] #dashboard .site-alert-title,
        html[data-theme="dark"] #dashboard .site-alert-name {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] #dashboard .site-alert-sub {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] #dashboard .site-alert-item {
            background: rgba(15, 25, 45, 0.78) !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }
        html[data-theme="dark"] #dashboard .site-alert-item:hover {
            background: rgba(34, 211, 238, 0.12) !important;
            border-color: rgba(34, 211, 238, 0.36) !important;
        }
        html[data-theme="dark"] #dashboard .site-alert-more-btn {
            background: rgba(34, 211, 238, 0.1) !important;
            border-color: rgba(34, 211, 238, 0.36) !important;
            color: #67e8f9 !important;
        }
        html[data-theme="dark"] #dashboard .site-summary-chip,
        html[data-theme="dark"] #dashboard .site-filter-btn {
            background: rgba(15, 25, 45, 0.86) !important;
            border-color: rgba(148, 163, 184, 0.22) !important;
            color: #cbd5e1 !important;
        }

        /* ================================================================
           PAGE 2: EMPLOYEES — ELECTRIC VIOLET / INDIGO ACCENT
           ================================================================ */
        #employees .card-header {
            border-top: 2px solid rgba(var(--page-accent-rgb), 0.72);
        }
        html[data-theme="dark"] #employees #employeeCount {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.16) 0%, rgba(79, 70, 229, 0.14) 100%) !important;
            border: 1px solid rgba(167, 139, 250, 0.28) !important;
            border-left: 4px solid #a78bfa !important;
            color: #ddd6fe !important;
            box-shadow: 0 8px 22px -12px rgba(139, 92, 246, 0.45) !important;
        }
        html[data-theme="dark"] #employees .table th {
            border-bottom-color: rgba(167, 139, 250, 0.34) !important;
        }

        /* ================================================================
           PAGE 3: EXPIRING CERTIFICATIONS — AMBER / GOLD WARNING ACCENT
           ================================================================ */
        #expire .card-header {
            border-top: 2px solid rgba(var(--page-accent-rgb), 0.78);
        }
        html[data-theme="dark"] #expire #expireCount {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.16) 0%, rgba(217, 119, 6, 0.14) 100%) !important;
            border: 1px solid rgba(251, 191, 36, 0.32) !important;
            border-left: 4px solid #fbbf24 !important;
            color: #fde68a !important;
            box-shadow: 0 8px 22px -12px rgba(245, 158, 11, 0.45) !important;
        }
        html[data-theme="dark"] #expire .table th {
            border-bottom-color: rgba(251, 191, 36, 0.34) !important;
        }

        /* ================================================================
           PAGE 4: ACTIVITY LOGS — EMERALD / SKY TELEMETRY ACCENT
           ================================================================ */
        #logs .card-header {
            border-top: 2px solid rgba(var(--page-accent-rgb), 0.78);
        }
        html[data-theme="dark"] #logs #logsCount {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.16) 0%, rgba(14, 165, 233, 0.14) 100%) !important;
            border: 1px solid rgba(52, 211, 153, 0.3) !important;
            border-left: 4px solid #34d399 !important;
            color: #a7f3d0 !important;
            box-shadow: 0 8px 22px -12px rgba(16, 185, 129, 0.42) !important;
        }
        #logs #logsTable td:first-child {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.8rem;
            font-variant-numeric: tabular-nums;
        }
        html[data-theme="dark"] #logs #logsTable td:first-child {
            color: #6ee7b7;
        }
        html[data-theme="dark"] #logs #logsTable pre,
        html[data-theme="dark"] #logs #logsTable code {
            background: rgba(9, 16, 30, 0.9) !important;
            color: #7dd3fc !important;
            border: 1px solid rgba(52, 211, 153, 0.22);
            border-radius: 8px;
            padding: 0.35rem 0.5rem;
        }

        /* ================================================================
           PAGE 5: USER MANAGEMENT — ROSE / MAGENTA ADMIN ACCENT
           ================================================================ */
        #users .card-header {
            border-top: 2px solid rgba(var(--page-accent-rgb), 0.78);
        }
        html[data-theme="dark"] #users #usersCount {
            background: linear-gradient(135deg, rgba(244, 63, 94, 0.16) 0%, rgba(219, 39, 119, 0.14) 100%) !important;
            border: 1px solid rgba(251, 113, 133, 0.32) !important;
            border-left: 4px solid #fb7185 !important;
            color: #fecdd3 !important;
            box-shadow: 0 8px 22px -12px rgba(244, 63, 94, 0.45) !important;
        }
        html[data-theme="dark"] #users .users-role-filter-group {
            background: rgba(9, 16, 30, 0.88) !important;
            border: 1px solid rgba(251, 113, 133, 0.28) !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }
        html[data-theme="dark"] #users .user-role-btn {
            background: rgba(15, 25, 45, 0.88) !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(251, 113, 133, 0.22) !important;
        }
        html[data-theme="dark"] #users .user-role-btn:hover {
            background: rgba(244, 63, 94, 0.16) !important;
            border-color: rgba(251, 113, 133, 0.55) !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] #users .user-role-btn.active {
            background: linear-gradient(135deg, #e11d48 0%, #db2777 100%) !important;
            color: #ffffff !important;
            border-color: transparent !important;
            box-shadow: 0 6px 18px -6px rgba(244, 63, 94, 0.65) !important;
        }
        html[data-theme="dark"] #users .user-role-count {
            background: rgba(251, 113, 133, 0.2) !important;
            color: #fecdd3 !important;
        }
        html[data-theme="dark"] #users .user-role-btn.active .user-role-count {
            background: rgba(255, 255, 255, 0.26) !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] #users .bulk-role-btn-trigger {
            background: rgba(15, 25, 45, 0.92) !important;
            color: #fecdd3 !important;
            border: 1px solid rgba(251, 113, 133, 0.36) !important;
        }
        html[data-theme="dark"] #users .bulk-role-btn-trigger:hover {
            background: rgba(244, 63, 94, 0.18) !important;
            border-color: rgba(251, 113, 133, 0.62) !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] #users .bulk-role-btn-trigger.has-selection {
            background: linear-gradient(135deg, #e11d48 0%, #db2777 100%) !important;
            color: #ffffff !important;
            border-color: transparent !important;
            box-shadow: 0 6px 18px -6px rgba(244, 63, 94, 0.65) !important;
        }
        html[data-theme="dark"] #users .users-count-summary {
            background: rgba(244, 63, 94, 0.18) !important;
            color: #fecdd3 !important;
            border: 1px solid rgba(251, 113, 133, 0.36) !important;
        }
        html[data-theme="dark"] #users .users-empty-row td {
            background: #0b1324 !important;
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] #users .users-reset-inline-btn {
            background: rgba(244, 63, 94, 0.18) !important;
            color: #fecdd3 !important;
            border-color: rgba(251, 113, 133, 0.4) !important;
        }
        html[data-theme="dark"] #users .users-search-wrap {
            background: rgba(9, 16, 30, 0.88);
            border-color: rgba(251, 113, 133, 0.28);
        }

        /* ================================================================
           PAGE 6: COMPANY EMPLOYEES — SAPPHIRE / GOLD WIRE-BOND (REFERENCE STYLE)
           ================================================================ */
        html[data-theme="dark"] #company {
            background: transparent !important;
        }
        html[data-theme="dark"] #company .company-header-card {
            background:
                linear-gradient(135deg, rgba(13, 22, 42, 0.96) 0%, rgba(10, 18, 35, 0.96) 100%) !important;
            border: 1px solid rgba(56, 189, 248, 0.24) !important;
            box-shadow: 0 18px 40px -18px rgba(2, 6, 23, 0.85), inset 0 1px 0 rgba(56, 189, 248, 0.14) !important;
        }
        html[data-theme="dark"] #company .company-header-icon {
            background: linear-gradient(135deg, rgba(34, 211, 238, 0.2), rgba(59, 130, 246, 0.28)) !important;
            border: 1.5px solid rgba(56, 189, 248, 0.55) !important;
            border-radius: 50% !important;
            box-shadow: 0 0 18px rgba(56, 189, 248, 0.32) !important;
        }
        html[data-theme="dark"] #company .company-header-title h2 {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] #company .company-meta {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] #company .company-action-btn {
            background: rgba(20, 31, 54, 0.92) !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(148, 163, 184, 0.26) !important;
        }
        html[data-theme="dark"] #company .company-action-btn:hover:not(:disabled) {
            border-color: rgba(56, 189, 248, 0.58) !important;
            background: rgba(56, 189, 248, 0.14) !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] #company .company-action-btn.primary {
            background: linear-gradient(135deg, #22d3ee 0%, #3b82f6 58%, #2563eb 100%) !important;
            color: #ffffff !important;
            border: 1px solid rgba(125, 211, 252, 0.42) !important;
            box-shadow: 0 8px 22px -6px rgba(56, 189, 248, 0.65) !important;
        }
        html[data-theme="dark"] #company .company-action-btn.resigned-btn {
            background: rgba(159, 18, 57, 0.28) !important;
            color: #fda4af !important;
            border: 1px solid rgba(251, 113, 133, 0.42) !important;
        }

        html[data-theme="dark"] #company .company-filter-card {
            background: linear-gradient(160deg, rgba(13, 22, 40, 0.95) 0%, rgba(10, 17, 32, 0.95) 100%) !important;
            border: 1px solid rgba(56, 189, 248, 0.2) !important;
            box-shadow: 0 18px 40px -18px rgba(2, 6, 23, 0.82) !important;
        }
        html[data-theme="dark"] #company .company-filter-subrow {
            border-top-color: rgba(148, 163, 184, 0.14) !important;
        }
        html[data-theme="dark"] #company .ce-recert-toggle {
            background: rgba(15, 25, 45, 0.92) !important;
            border: 1px solid rgba(56, 189, 248, 0.24) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] #company .ce-recert-toggle-text {
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] #company .ce-recert-toggle-hint {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] #company .ce-recert-count-badge {
            background: rgba(56, 189, 248, 0.18) !important;
            color: #7dd3fc !important;
            border: 1px solid rgba(56, 189, 248, 0.34) !important;
        }

        /* 4 Summary Cards with Circuit Trace Corner Art (Dark & Light) */
        #company .company-stat-card {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='120' viewBox='0 0 180 120'%3E%3Cg fill='none' stroke='%2338bdf8' stroke-opacity='0.14' stroke-width='1.1'%3E%3Cpath d='M180 22 H138 L124 36 H92'/%3E%3Cpath d='M180 42 H148 L136 54 H110'/%3E%3Cpath d='M0 86 H34 L48 72 H76'/%3E%3Ccircle cx='92' cy='36' r='2.4' fill='%2338bdf8' fill-opacity='0.28'/%3E%3Ccircle cx='110' cy='54' r='2.2' fill='%2338bdf8' fill-opacity='0.26'/%3E%3Ccircle cx='76' cy='72' r='2.2' fill='%2338bdf8' fill-opacity='0.24'/%3E%3C/g%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right center;
            background-size: cover;
        }
        html[data-theme="dark"] #company .company-stat-card {
            background-color: rgba(13, 22, 41, 0.94) !important;
            border: 1px solid rgba(148, 163, 184, 0.18) !important;
            box-shadow: 0 16px 34px -16px rgba(2, 6, 23, 0.85), inset 0 1px 0 rgba(255, 255, 255, 0.06) !important;
        }
        html[data-theme="dark"] #company .company-stat-card::before {
            height: 3px !important;
            box-shadow: 0 0 14px var(--ce-accent, #38bdf8);
        }
        html[data-theme="dark"] #company .company-stat-card:hover {
            border-color: rgba(var(--page-accent-rgb), 0.48) !important;
            transform: translateY(-2px);
        }
        html[data-theme="dark"] #company .company-stat-icon {
            background: rgba(15, 25, 46, 0.9) !important;
            border: 1px solid rgba(148, 163, 184, 0.22) !important;
        }
        html[data-theme="dark"] #company .company-stat-value {
            color: var(--ce-accent, #38bdf8) !important;
            filter: brightness(1.32);
            font-variant-numeric: tabular-nums;
            text-shadow: 0 0 22px rgba(56, 189, 248, 0.24);
        }
        html[data-theme="dark"] #company .company-stat-label {
            color: #94a3b8 !important;
        }

        html[data-theme="dark"] #company .company-table-card {
            background: rgba(11, 19, 36, 0.95) !important;
            border: 1px solid rgba(56, 189, 248, 0.22) !important;
            box-shadow: 0 18px 42px -18px rgba(2, 6, 23, 0.88) !important;
        }
        html[data-theme="dark"] #company .company-table {
            background: #0b1324 !important;
            color: #f1f5f9 !important;
        }
        html[data-theme="dark"] #company .company-table thead th {
            background: #101c34 !important;
            color: #f8fafc !important;
            border-bottom: 2px solid rgba(56, 189, 248, 0.34) !important;
        }
        html[data-theme="dark"] #company .company-table thead th.sortable:hover {
            color: #38bdf8 !important;
            background: rgba(56, 189, 248, 0.12) !important;
        }
        html[data-theme="dark"] #company .company-table tbody tr {
            background: #0b1324 !important;
        }
        html[data-theme="dark"] #company .company-table tbody td {
            color: #f1f5f9 !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.15) !important;
            background: transparent !important;
        }
        html[data-theme="dark"] #company .company-table tbody tr:nth-child(even) {
            background: #111c33 !important;
        }
        html[data-theme="dark"] #company .company-table tbody tr:hover {
            background: rgba(56, 189, 248, 0.14) !important;
        }
        /* Company Employees Table Cells & Pills in Dark Mode */
        html[data-theme="dark"] #company .company-en-btn {
            color: #7dd3fc !important;
        }
        html[data-theme="dark"] #company .company-en-btn:hover {
            background: rgba(56, 189, 248, 0.18) !important;
            color: #e0f2fe !important;
        }
        html[data-theme="dark"] #company .company-eng-name {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] #company .company-thai-name {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] #company .company-recert-chip {
            background: rgba(16, 185, 129, 0.2) !important;
            color: #6ee7b7 !important;
            border: 1px solid rgba(52, 211, 153, 0.44) !important;
        }
        html[data-theme="dark"] #company .ce-sub-chip {
            background: rgba(99, 102, 241, 0.24) !important;
            color: #c7d2fe !important;
            border: 1px solid rgba(129, 140, 248, 0.45) !important;
        }
        html[data-theme="dark"] #company .company-tenure-pill.t-new {
            background: rgba(56, 189, 248, 0.2) !important;
            color: #7dd3fc !important;
            border: 1px solid rgba(56, 189, 248, 0.36);
        }
        html[data-theme="dark"] #company .company-tenure-pill.t-mid {
            background: rgba(16, 185, 129, 0.2) !important;
            color: #6ee7b7 !important;
            border: 1px solid rgba(52, 211, 153, 0.38);
        }
        html[data-theme="dark"] #company .company-tenure-pill.t-senior {
            background: rgba(245, 158, 11, 0.2) !important;
            color: #fde68a !important;
            border: 1px solid rgba(251, 191, 36, 0.38);
        }
        html[data-theme="dark"] #company .company-tenure-pill.t-vet {
            background: rgba(139, 92, 246, 0.24) !important;
            color: #ddd6fe !important;
            border: 1px solid rgba(167, 139, 250, 0.42);
        }
        html[data-theme="dark"] #company .company-tenure-pill.t-na {
            background: rgba(148, 163, 184, 0.16) !important;
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] #company .company-expire-text {
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] #company .company-pagination-bar {
            background: rgba(10, 17, 32, 0.94) !important;
            border-top: 1px solid rgba(148, 163, 184, 0.16) !important;
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] #company .company-notice {
            background: rgba(245, 158, 11, 0.14) !important;
            border-color: rgba(251, 191, 36, 0.34) !important;
            color: #fde68a !important;
        }

        /* Dark Mode Modals inside authenticated portal */
        html[data-theme="dark"] .modal-content,
        html[data-theme="dark"] .site-alert-modal-dialog,
        html[data-theme="dark"] .ce-detail-modal,
        html[data-theme="dark"] .resigned-modal-content,
        html[data-theme="dark"] .employee-info {
            background: #0f1a30 !important;
            color: #f1f5f9 !important;
            border: 1px solid rgba(56, 189, 248, 0.28) !important;
            box-shadow: 0 28px 65px rgba(2, 6, 23, 0.85) !important;
        }
        html[data-theme="dark"] .modal-header,
        html[data-theme="dark"] #siteAlertModal .modal-header {
            background: #101d35 !important;
            color: #f8fafc !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.18) !important;
        }
        html[data-theme="dark"] .modal-body,
        html[data-theme="dark"] #siteAlertModal .modal-body,
        html[data-theme="dark"] .modal-footer,
        html[data-theme="dark"] .menu-perm-footer,
        html[data-theme="dark"] .emp-hist-topbar {
            background: #0c1528 !important;
            color: #f1f5f9 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
        }
        html[data-theme="dark"] .modal-title,
        html[data-theme="dark"] .employee-info h3 {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .modal-body label,
        html[data-theme="dark"] .modal-content label,
        html[data-theme="dark"] .employee-info p {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] .modal-content input,
        html[data-theme="dark"] .modal-content select,
        html[data-theme="dark"] .modal-content textarea {
            background: rgba(9, 16, 30, 0.94) !important;
            color: #f8fafc !important;
            border: 1px solid rgba(148, 163, 184, 0.28) !important;
            color-scheme: dark;
        }

        /* Site Alert / Expiring Soon / Expired Popup Modal (#siteAlertModal) in Dark Mode */
        html[data-theme="dark"] #siteAlertModal .sa-header-subtitle {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-close-btn {
            background: rgba(15, 25, 45, 0.92) !important;
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.3) !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-close-btn:hover {
            background: rgba(244, 63, 94, 0.24) !important;
            color: #ffffff !important;
            border-color: rgba(251, 113, 133, 0.5) !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-header-emblem.tone-warning { background: rgba(245, 158, 11, 0.18) !important; color: #fbbf24 !important; border-color: rgba(251, 191, 36, 0.42) !important; }
        html[data-theme="dark"] #siteAlertModal .sa-header-emblem.tone-danger { background: rgba(244, 63, 94, 0.2) !important; color: #fb7185 !important; border-color: rgba(251, 113, 133, 0.42) !important; }
        html[data-theme="dark"] #siteAlertModal .sa-header-emblem.tone-success { background: rgba(16, 185, 129, 0.18) !important; color: #34d399 !important; border-color: rgba(52, 211, 153, 0.42) !important; }
        html[data-theme="dark"] #siteAlertModal .sa-header-emblem.tone-info { background: rgba(56, 189, 248, 0.18) !important; color: #38bdf8 !important; border-color: rgba(56, 189, 248, 0.42) !important; }
        html[data-theme="dark"] #siteAlertSummary,
        html[data-theme="dark"] #siteAlertModal #siteAlertSummary,
        html[data-theme="dark"] #siteAlertModal .sa-metrics-grid,
        html[data-theme="dark"] #siteAlertModal .sa-toolbar {
            background: #0c1528 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn {
            background: #101c34 !important;
            border: 1px solid rgba(148, 163, 184, 0.22) !important;
            color: #f1f5f9 !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn:hover {
            background: #152544 !important;
            border-color: rgba(56, 189, 248, 0.42) !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-metric-label { color: #cbd5e1 !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-sub { color: #94a3b8 !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn.tone-danger .sa-metric-num { color: #fb7185 !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn.tone-orange .sa-metric-num { color: #fb923c !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn.tone-crimson .sa-metric-num { color: #fda4af !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn.tone-warning .sa-metric-num { color: #fbbf24 !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn.tone-success .sa-metric-num { color: #34d399 !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn.tone-info .sa-metric-num { color: #60a5fa !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn.is-active.tone-danger { border-color: #fb7185 !important; background: rgba(244, 63, 94, 0.16) !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn.is-active.tone-orange { border-color: #fb923c !important; background: rgba(249, 115, 22, 0.16) !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn.is-active.tone-crimson { border-color: #fda4af !important; background: rgba(225, 29, 72, 0.18) !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn.is-active.tone-warning { border-color: #fbbf24 !important; background: rgba(245, 158, 11, 0.16) !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn.is-active.tone-success { border-color: #34d399 !important; background: rgba(16, 185, 129, 0.16) !important; }
        html[data-theme="dark"] #siteAlertModal .sa-metric-btn.is-active.tone-info { border-color: #60a5fa !important; background: rgba(59, 130, 246, 0.16) !important; }
        html[data-theme="dark"] #siteAlertModal .sa-filter-label,
        html[data-theme="dark"] #siteAlertModal .sa-result-meta {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-site-segmented {
            background: rgba(9, 16, 30, 0.92) !important;
            border: 1px solid rgba(148, 163, 184, 0.24) !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-site-tab {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-site-tab:hover {
            background: rgba(56, 189, 248, 0.14) !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-site-tab.is-active {
            background: linear-gradient(135deg, rgba(34, 211, 238, 0.26) 0%, rgba(59, 130, 246, 0.28) 100%) !important;
            color: #ffffff !important;
            border: 1px solid rgba(56, 189, 248, 0.48) !important;
            box-shadow: 0 4px 12px rgba(2, 6, 23, 0.5) !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-site-tab-count {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-site-tab.is-active .sa-site-tab-count {
            color: #7dd3fc !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-dash-sync-btn {
            background: rgba(15, 25, 45, 0.92) !important;
            border-color: rgba(148, 163, 184, 0.28) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-progress-track {
            background: rgba(148, 163, 184, 0.2) !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-table-wrap,
        html[data-theme="dark"] #siteAlertModal .sa-table {
            background: #0b1324 !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-table thead th {
            background: #101c34 !important;
            color: #f8fafc !important;
            border-bottom: 2px solid rgba(56, 189, 248, 0.34) !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-table tbody tr {
            background: #0b1324 !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-table tbody tr:nth-child(even) {
            background: #111c33 !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-table tbody tr:hover {
            background: rgba(56, 189, 248, 0.14) !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-table tbody td {
            color: #f1f5f9 !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.14) !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-en-cell,
        html[data-theme="dark"] #siteAlertModal .sa-name-primary {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-name-meta,
        html[data-theme="dark"] #siteAlertModal .sa-muted-cell {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-date-cell {
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] #siteAlertModal .sa-days-cell.is-expired { color: #fda4af !important; }
        html[data-theme="dark"] #siteAlertModal .sa-days-cell.is-critical { color: #fde68a !important; }
        html[data-theme="dark"] #siteAlertModal .sa-days-cell.is-ok { color: #6ee7b7 !important; }
        html[data-theme="dark"] #siteAlertModal .sa-status-text.status-expired { color: #fda4af !important; }
        html[data-theme="dark"] #siteAlertModal .sa-status-text.status-expiring-soon { color: #fde68a !important; }
        html[data-theme="dark"] #siteAlertModal .sa-status-text.status-active { color: #6ee7b7 !important; }

        /* Company Resigned History Modal (#companyResignedModal) in Dark Mode */
        html[data-theme="dark"] .resigned-toolbar {
            background: #0e182d !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.18) !important;
        }
        html[data-theme="dark"] .resigned-filter-btn {
            background: rgba(15, 25, 45, 0.92) !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(148, 163, 184, 0.28) !important;
        }
        html[data-theme="dark"] .resigned-filter-btn:hover {
            background: rgba(244, 63, 94, 0.18) !important;
            border-color: rgba(251, 113, 133, 0.5) !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] .resigned-filter-btn.active {
            background: linear-gradient(135deg, #be123c 0%, #e11d48 100%) !important;
            color: #ffffff !important;
            border-color: transparent !important;
        }
        html[data-theme="dark"] .resigned-toolbar .company-action-btn {
            background: rgba(20, 31, 54, 0.94) !important;
            color: #f1f5f9 !important;
            border: 1px solid rgba(148, 163, 184, 0.3) !important;
        }
        html[data-theme="dark"] .resigned-toolbar .company-action-btn:hover:not(:disabled) {
            background: rgba(56, 189, 248, 0.16) !important;
            border-color: rgba(56, 189, 248, 0.5) !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] .resigned-toolbar .company-action-btn.resigned-btn {
            background: rgba(159, 18, 57, 0.3) !important;
            color: #fda4af !important;
            border-color: rgba(251, 113, 133, 0.44) !important;
        }
        html[data-theme="dark"] .resigned-toolbar .company-action-btn:disabled {
            opacity: 0.48 !important;
        }
        html[data-theme="dark"] .resigned-body,
        html[data-theme="dark"] .resigned-table {
            background: #0b1324 !important;
        }
        html[data-theme="dark"] .resigned-table thead th {
            background: #101c34 !important;
            color: #f8fafc !important;
            border-bottom: 2px solid rgba(251, 113, 133, 0.36) !important;
        }
        html[data-theme="dark"] .resigned-table tbody tr {
            background: #0b1324 !important;
        }
        html[data-theme="dark"] .resigned-table tbody tr:nth-child(even) {
            background: #111c33 !important;
        }
        html[data-theme="dark"] .resigned-table tbody tr:hover {
            background: rgba(244, 63, 94, 0.16) !important;
        }
        html[data-theme="dark"] .resigned-table tbody td {
            color: #f1f5f9 !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.14) !important;
        }
        html[data-theme="dark"] .resigned-tenure-pill {
            background: rgba(20, 184, 166, 0.2) !important;
            border-color: rgba(45, 212, 191, 0.42) !important;
            color: #5eead4 !important;
        }
        html[data-theme="dark"] .resigned-notice-bar.is-info {
            background: rgba(56, 189, 248, 0.14) !important;
            color: #bae6fd !important;
            border-color: rgba(56, 189, 248, 0.32) !important;
        }
        html[data-theme="dark"] .resigned-notice-bar.is-warn {
            background: rgba(245, 158, 11, 0.16) !important;
            color: #fde68a !important;
            border-color: rgba(251, 191, 36, 0.34) !important;
        }
        html[data-theme="dark"] .resigned-modal-content td div,
        html[data-theme="dark"] .resigned-modal-content td {
            color: #f1f5f9 !important;
        }

        /* Site Titles Modal (Polished Light & Dark + Live Brand Preview) */
        #siteTitlesModal .modal-title::before {
            display: none !important;
            content: none !important;
        }
        #siteTitlesModal .modal-content {
            max-width: 600px !important;
        }
        #siteTitlesModal input[type="text"] {
            text-transform: none !important;
            font-family: inherit;
        }
        .st-info-note {
            margin-bottom: 1rem;
            padding: 0.72rem 0.92rem;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.82rem;
            color: #475569;
            line-height: 1.55;
        }
        html[data-theme="dark"] .st-info-note {
            background: rgba(15, 28, 52, 0.82);
            border-color: rgba(56, 189, 248, 0.28);
            color: #cbd5e1;
        }
        html[data-theme="dark"] .st-info-note strong {
            color: #f8fafc;
        }
        .st-preview-wrap {
            margin-bottom: 1.05rem;
            padding: 0.78rem 1rem;
            border-radius: 12px;
            background: linear-gradient(180deg, rgba(10, 17, 32, 0.97) 0%, rgba(8, 14, 27, 0.95) 100%);
            border: 1px solid rgba(56, 189, 248, 0.3);
            box-shadow: 0 8px 24px -14px rgba(2, 6, 23, 0.75), inset 0 1px 0 rgba(56, 189, 248, 0.16);
            overflow: hidden;
        }
        .st-preview-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #67e8f9;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .st-preview-bar {
            display: flex;
            align-items: center;
            gap: 0.72rem;
            min-width: 0;
        }
        .st-preview-logo {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid rgba(56, 189, 248, 0.55);
            flex-shrink: 0;
            background: rgba(15, 23, 42, 0.9);
        }
        .st-preview-wrap .portal-brand-main-name { color: #ffffff !important; font-size: 16px; }
        .st-preview-wrap .portal-brand-main-ver { color: #67e8f9 !important; font-size: 15px; }
        .st-preview-wrap .portal-brand-subtitle { color: #9eb3cc !important; font-size: 11px; }
        .st-preview-wrap .portal-brand-org-sep { background: rgba(148, 163, 184, 0.26) !important; height: 24px; }
        .st-preview-wrap .portal-brand-org { color: #8ea4c2 !important; font-size: 9.8px; }
        .st-sync-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.18rem 0.6rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            color: #0369a1;
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            white-space: nowrap;
        }
        html[data-theme="dark"] .st-sync-pill {
            color: #67e8f9;
            background: rgba(14, 165, 233, 0.16);
            border-color: rgba(56, 189, 248, 0.34);
        }
        .st-field-hint {
            margin-top: 0.32rem;
            font-size: 0.74rem;
            color: #64748b;
            line-height: 1.4;
        }
        html[data-theme="dark"] .st-field-hint {
            color: #94a3b8;
        }
        .st-footer-bar {
            margin-top: 1.3rem;
            padding-top: 1.05rem;
            border-top: 1px solid #e2e8f0;
            display: flex;
            gap: 0.75rem;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        html[data-theme="dark"] .st-footer-bar {
            border-top-color: rgba(148, 163, 184, 0.2);
        }
        html[data-theme="dark"] #siteTitlesModal .btn-secondary {
            background: rgba(30, 41, 59, 0.92) !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(148, 163, 184, 0.32) !important;
        }
        html[data-theme="dark"] #siteTitlesModal .btn-secondary:hover {
            background: rgba(51, 65, 85, 0.96) !important;
            color: #ffffff !important;
            border-color: rgba(56, 189, 248, 0.45) !important;
        }

        /* =========================================================================
           COMPREHENSIVE DARK MODE COVERAGE — ALL MODALS, POPUPS, TABLES & PANELS
           ========================================================================= */

        /* 1. Global Modal Surfaces, Headers, Footers & Secondary Buttons */
        html[data-theme="dark"] .modal-content {
            background: #0d1629 !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(148, 163, 184, 0.24) !important;
            box-shadow: 0 28px 64px -12px rgba(2, 6, 23, 0.85) !important;
        }
        html[data-theme="dark"] .modal-body {
            background: #0b1324 !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .modal .btn-secondary,
        html[data-theme="dark"] .emp-hist-footer .btn-secondary,
        html[data-theme="dark"] .ce-modal-footer .btn-secondary,
        html[data-theme="dark"] .ce-certlist-footer .btn-secondary,
        html[data-theme="dark"] .ce-sublist-footer .btn-secondary,
        html[data-theme="dark"] .menu-perm-footer .btn-secondary,
        html[data-theme="dark"] .logo-modal-footer .btn-secondary {
            background: #1e293b !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(148, 163, 184, 0.34) !important;
        }
        html[data-theme="dark"] .modal .btn-secondary:hover,
        html[data-theme="dark"] .emp-hist-footer .btn-secondary:hover,
        html[data-theme="dark"] .ce-modal-footer .btn-secondary:hover,
        html[data-theme="dark"] .ce-certlist-footer .btn-secondary:hover,
        html[data-theme="dark"] .ce-sublist-footer .btn-secondary:hover,
        html[data-theme="dark"] .menu-perm-footer .btn-secondary:hover,
        html[data-theme="dark"] .logo-modal-footer .btn-secondary:hover {
            background: #334155 !important;
            color: #ffffff !important;
            border-color: rgba(56, 189, 248, 0.45) !important;
        }
        html[data-theme="dark"] .close-btn {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
            border: 1px solid rgba(148, 163, 184, 0.28) !important;
        }
        html[data-theme="dark"] .close-btn:hover {
            background: rgba(239, 68, 68, 0.24) !important;
            color: #fecaca !important;
            border-color: rgba(248, 113, 113, 0.45) !important;
        }

        /* 2. Pending Exam Updates Modal (#pendingExpireModal) + Edit History Modals */
        html[data-theme="dark"] .emp-hist-body,
        html[data-theme="dark"] .all-hist-body,
        html[data-theme="dark"] .pending-expire-body {
            background: #0b1324 !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .all-hist-filters {
            background: #0f192e !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.18) !important;
        }
        html[data-theme="dark"] .all-hist-filter-group label {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] .all-hist-search {
            background: #0c1527 !important;
            color: #f8fafc !important;
            border: 1px solid rgba(148, 163, 184, 0.28) !important;
        }
        html[data-theme="dark"] .all-hist-search::placeholder {
            color: #64748b !important;
        }
        html[data-theme="dark"] .all-hist-search:focus {
            border-color: #38bdf8 !important;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2) !important;
        }
        html[data-theme="dark"] .all-hist-clear-btn {
            background: #1e293b !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(148, 163, 184, 0.34) !important;
        }
        html[data-theme="dark"] .all-hist-clear-btn:hover {
            background: #334155 !important;
            color: #ffffff !important;
            border-color: rgba(56, 189, 248, 0.45) !important;
        }
        html[data-theme="dark"] .emp-hist-summary {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] .emp-hist-summary strong,
        html[data-theme="dark"] .emp-hist-summary b {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .pending-expire-table-wrap {
            background: #0f192e !important;
            border: 1px solid rgba(148, 163, 184, 0.22) !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04) !important;
        }
        html[data-theme="dark"] .pending-expire-table {
            background: #0f192e !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .pending-expire-table thead th {
            background: linear-gradient(180deg, #1d2c54 0%, #162344 100%) !important;
            color: #e2e8f0 !important;
            border-bottom: 1px solid rgba(129, 140, 248, 0.35) !important;
        }
        html[data-theme="dark"] .pending-expire-table tbody tr {
            background: #0f192e !important;
        }
        html[data-theme="dark"] .pending-expire-table tbody tr:nth-child(even) {
            background: #121e36 !important;
        }
        html[data-theme="dark"] .pending-expire-table tbody td {
            color: #e2e8f0 !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.14) !important;
            background: transparent !important;
        }
        html[data-theme="dark"] .pending-expire-table tbody tr:hover td {
            background: rgba(56, 189, 248, 0.1) !important;
        }
        html[data-theme="dark"] .pending-expire-table .pe-name,
        html[data-theme="dark"] .pending-expire-table .pe-site-line b {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .pending-expire-table .pe-sup,
        html[data-theme="dark"] .pending-expire-table .pe-site-line span,
        html[data-theme="dark"] .pending-expire-table .pe-round,
        html[data-theme="dark"] .pending-expire-table .pe-when {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] .pending-expire-pass-pill {
            background: rgba(16, 185, 129, 0.18) !important;
            color: #6ee7b7 !important;
            border: 1px solid rgba(52, 211, 153, 0.44) !important;
        }
        html[data-theme="dark"] .pending-expire-empty {
            background: #0f192e !important;
            color: #94a3b8 !important;
            border: 1px dashed rgba(148, 163, 184, 0.25) !important;
        }
        html[data-theme="dark"] .pending-expire-row-tag {
            background: rgba(245, 158, 11, 0.18) !important;
            color: #fcd34d !important;
            border-color: rgba(251, 191, 36, 0.42) !important;
        }
        html[data-theme="dark"] .pending-expire-btn {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.34) !important;
        }
        html[data-theme="dark"] .pending-expire-btn.has-items {
            background: rgba(245, 158, 11, 0.2) !important;
            color: #fde68a !important;
            border-color: rgba(251, 191, 36, 0.5) !important;
        }
        html[data-theme="dark"] .pending-expire-count {
            background: rgba(15, 23, 42, 0.72) !important;
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] .emp-hist-footer {
            background: #0f192e !important;
            border-top: 1px solid rgba(148, 163, 184, 0.18) !important;
            color: #94a3b8 !important;
        }

        /* High-Contrast Status Badges across ALL Dark Mode Tables & Modals */
        html[data-theme="dark"] .status-badge.status-active {
            background: rgba(16, 185, 129, 0.2) !important;
            color: #6ee7b7 !important;
            border: 1px solid rgba(52, 211, 153, 0.45) !important;
        }
        html[data-theme="dark"] .status-badge.status-expiring,
        html[data-theme="dark"] .status-badge.status-warning {
            background: rgba(245, 158, 11, 0.22) !important;
            color: #fde68a !important;
            border: 1px solid rgba(251, 191, 36, 0.52) !important;
        }
        html[data-theme="dark"] .status-badge.status-expired,
        html[data-theme="dark"] .status-badge.status-danger {
            background: rgba(244, 63, 94, 0.22) !important;
            color: #fda4af !important;
            border: 1px solid rgba(251, 113, 133, 0.5) !important;
        }

        /* Employee & All Edit History Timeline Cards */
        html[data-theme="dark"] .emp-hist-tabs {
            background: #0f192e !important;
            border: 1px solid rgba(148, 163, 184, 0.2) !important;
        }
        html[data-theme="dark"] .emp-hist-tab {
            color: #94a3b8 !important;
            background: transparent !important;
        }
        html[data-theme="dark"] .emp-hist-tab:hover {
            color: #f8fafc !important;
            background: rgba(30, 41, 59, 0.72) !important;
        }
        html[data-theme="dark"] .emp-hist-tab.active {
            background: #1e293b !important;
            color: #38bdf8 !important;
            box-shadow: 0 2px 8px rgba(2, 6, 23, 0.4) !important;
        }
        html[data-theme="dark"] .emp-hist-item {
            background: #111c33 !important;
            border: 1px solid rgba(148, 163, 184, 0.2) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .emp-hist-item:hover {
            background: #162442 !important;
            border-color: rgba(56, 189, 248, 0.34) !important;
        }
        html[data-theme="dark"] .emp-hist-by,
        html[data-theme="dark"] .emp-hist-field {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .emp-hist-time,
        html[data-theme="dark"] .emp-hist-note,
        html[data-theme="dark"] .emp-hist-arrow {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] .emp-hist-old {
            background: rgba(244, 63, 94, 0.18) !important;
            color: #fda4af !important;
            border: 1px solid rgba(251, 113, 133, 0.3) !important;
        }
        html[data-theme="dark"] .emp-hist-new {
            background: rgba(16, 185, 129, 0.18) !important;
            color: #6ee7b7 !important;
            border: 1px solid rgba(52, 211, 153, 0.34) !important;
        }
        html[data-theme="dark"] .emp-hist-badge.t-add { background: rgba(16, 185, 129, 0.2) !important; color: #6ee7b7 !important; }
        html[data-theme="dark"] .emp-hist-badge.t-edit { background: rgba(59, 130, 246, 0.2) !important; color: #93c5fd !important; }
        html[data-theme="dark"] .emp-hist-badge.t-hide,
        html[data-theme="dark"] .emp-hist-badge.t-unhide { background: rgba(245, 158, 11, 0.2) !important; color: #fcd34d !important; }
        html[data-theme="dark"] .emp-hist-badge.t-delete,
        html[data-theme="dark"] .emp-hist-badge.t-permanent_delete { background: rgba(244, 63, 94, 0.2) !important; color: #fda4af !important; }
        html[data-theme="dark"] .emp-hist-badge.t-restore { background: rgba(139, 92, 246, 0.22) !important; color: #d8b4fe !important; }
        html[data-theme="dark"] .emp-hist-empty {
            background: #0f192e !important;
            color: #94a3b8 !important;
            border: 1px dashed rgba(148, 163, 184, 0.24) !important;
        }
        html[data-theme="dark"] .emp-hist-empty-title {
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .all-hist-en-chip {
            background: rgba(99, 102, 241, 0.2) !important;
            color: #c7d2fe !important;
            border-color: rgba(129, 140, 248, 0.36) !important;
        }
        html[data-theme="dark"] .all-hist-chip {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
            border-color: rgba(148, 163, 184, 0.26) !important;
        }
        html[data-theme="dark"] .all-hist-edit-link {
            background: rgba(56, 189, 248, 0.16) !important;
            color: #7dd3fc !important;
            border-color: rgba(56, 189, 248, 0.35) !important;
        }
        html[data-theme="dark"] .all-hist-page-btn {
            background: #16223b !important;
            color: #cbd5e1 !important;
            border-color: rgba(148, 163, 184, 0.28) !important;
        }
        html[data-theme="dark"] .all-hist-page-btn.active {
            background: #4f46e5 !important;
            color: #ffffff !important;
            border-color: #818cf8 !important;
        }

        /* 3. Multi-Select Filter Dropdowns & Comboboxes */
        html[data-theme="dark"] .multi-dropdown-menu,
        html[data-theme="dark"] .multi-dropdown-list,
        html[data-theme="dark"] .company-combobox-list {
            background: #0f172a !important;
            color: #f1f5f9 !important;
            border: 1px solid rgba(56, 189, 248, 0.28) !important;
            box-shadow: 0 18px 40px -10px rgba(2, 6, 23, 0.85) !important;
        }
        html[data-theme="dark"] .multi-dropdown-toggle {
            background: #0c1527 !important;
            color: #f1f5f9 !important;
            border-color: rgba(148, 163, 184, 0.28) !important;
        }
        html[data-theme="dark"] .multi-dropdown-item,
        html[data-theme="dark"] .company-combo-item {
            background: transparent !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .multi-dropdown-item:hover,
        html[data-theme="dark"] .company-combo-item:hover {
            background: rgba(56, 189, 248, 0.14) !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] .multi-dropdown-actions {
            background: #0b1324 !important;
            border-top-color: rgba(148, 163, 184, 0.18) !important;
        }
        html[data-theme="dark"] .ce-multi-chip {
            background: rgba(99, 102, 241, 0.22) !important;
            color: #e0e7ff !important;
            border-color: rgba(129, 140, 248, 0.42) !important;
        }
        html[data-theme="dark"] .ce-multi-chip-none {
            background: rgba(30, 41, 59, 0.8) !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.24) !important;
        }
        html[data-theme="dark"] .ce-multi-chip-x,
        html[data-theme="dark"] .ce-multi-clear,
        html[data-theme="dark"] .company-clear-btn,
        html[data-theme="dark"] .users-search-clear {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
            border-color: rgba(148, 163, 184, 0.3) !important;
        }

        /* 4. Employee Form Modal (#employeeModal), User Modal (#userModal) & Delete Logs Modal */
        html[data-theme="dark"] .form-section {
            background: rgba(15, 25, 45, 0.86) !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .form-section-title {
            color: #f8fafc !important;
            border-bottom-color: rgba(148, 163, 184, 0.18) !important;
        }
        html[data-theme="dark"] .emp-history-btn {
            background: rgba(99, 102, 241, 0.18) !important;
            color: #c7d2fe !important;
            border-color: rgba(129, 140, 248, 0.38) !important;
        }
        html[data-theme="dark"] .emp-history-count {
            background: rgba(15, 23, 42, 0.8) !important;
            color: #a5b4fc !important;
        }
        html[data-theme="dark"] #pictureUrlDisplay {
            background: #0c1527 !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.24) !important;
        }
        html[data-theme="dark"] #calculatedExpire,
        html[data-theme="dark"] #recertificationUpdateSection {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.14) 0%, rgba(99, 102, 241, 0.14) 100%) !important;
            border-color: rgba(56, 189, 248, 0.36) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .calc-expire-note {
            background: rgba(16, 185, 129, 0.16) !important;
            border-left-color: #34d399 !important;
        }
        html[data-theme="dark"] .calc-expire-note-text {
            color: #6ee7b7 !important;
        }
        html[data-theme="dark"] #deleteLogsPreview {
            background: rgba(245, 158, 11, 0.16) !important;
            color: #fde68a !important;
            border-left-color: #f59e0b !important;
        }
        html[data-theme="dark"] .delete-mode-tabs {
            background: #0f192e !important;
            border-color: rgba(148, 163, 184, 0.22) !important;
        }
        html[data-theme="dark"] .delete-mode-btn {
            background: #13203a !important;
            color: #cbd5e1 !important;
            border-color: rgba(148, 163, 184, 0.26) !important;
        }
        html[data-theme="dark"] .delete-mode-btn.active {
            background: #4f46e5 !important;
            color: #ffffff !important;
            border-color: #818cf8 !important;
        }

        /* User Modal Profile Picture Upload & Interactive Resize Widget (Light & Dark) */
        .upic-dropzone {
            margin-top: 0.6rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            padding: 0.62rem 0.85rem;
            border-radius: 12px;
            border: 1.5px dashed rgba(99, 102, 241, 0.38);
            background: linear-gradient(135deg, rgba(248, 250, 252, 0.96) 0%, rgba(238, 242, 255, 0.72) 100%);
            transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }
        .upic-dropzone.is-dragover {
            border-color: #4f46e5;
            background: rgba(99, 102, 241, 0.12);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.18);
        }
        .upic-upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.42rem;
            padding: 0.46rem 0.9rem;
            border-radius: 9px;
            border: 1px solid rgba(79, 70, 229, 0.25);
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.24);
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }
        .upic-upload-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.06);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.32);
        }
        .upic-drop-hint {
            font-size: 0.76rem;
            color: #64748b;
            line-height: 1.35;
        }
        .upic-editor-panel {
            margin-top: 0.85rem;
            padding: 1rem;
            border-radius: 14px;
            border: 1px solid rgba(148, 163, 184, 0.28);
            background: rgba(248, 250, 252, 0.95);
            display: none;
        }
        .upic-editor-grid {
            display: flex;
            align-items: center;
            gap: 1.1rem;
            flex-wrap: wrap;
        }
        .upic-stage-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.42rem;
            flex-shrink: 0;
            margin: 0 auto;
        }
        .upic-stage-ring {
            position: relative;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid rgba(99, 102, 241, 0.48);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.16);
            background-color: #f1f5f9;
            background-image:
                linear-gradient(45deg, rgba(148, 163, 184, 0.18) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(148, 163, 184, 0.18) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, rgba(148, 163, 184, 0.18) 75%),
                linear-gradient(-45deg, transparent 75%, rgba(148, 163, 184, 0.18) 75%);
            background-size: 16px 16px;
            background-position: 0 0, 0 8px, 8px -8px, -8px 0;
        }
        .upic-canvas {
            width: 100%;
            height: 100%;
            display: block;
            cursor: grab;
            touch-action: none;
            user-select: none;
        }
        .upic-canvas.is-dragging {
            cursor: grabbing;
        }
        .upic-fallback-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }
        .upic-stage-tip {
            font-size: 0.72rem;
            color: #64748b;
            text-align: center;
        }
        .upic-controls {
            flex: 1 1 220px;
            min-width: 210px;
            display: flex;
            flex-direction: column;
            gap: 0.72rem;
        }
        .upic-ctrl-block {
            display: flex;
            flex-direction: column;
            gap: 0.34rem;
        }
        .upic-ctrl-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            font-size: 0.78rem;
            font-weight: 600;
            color: #334155;
        }
        .upic-badge {
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.14rem 0.5rem;
            border-radius: 999px;
            background: rgba(79, 70, 229, 0.1);
            color: #4338ca;
            font-variant-numeric: tabular-nums;
        }
        .upic-zoom-row {
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }
        .upic-step-btn {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            border: 1px solid rgba(148, 163, 184, 0.42);
            background: #ffffff;
            color: #1e293b;
            font-size: 1rem;
            font-weight: 700;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .upic-step-btn:hover {
            background: #eef2ff;
            border-color: #6366f1;
            color: #4338ca;
        }
        .upic-zoom-slider {
            flex: 1;
            accent-color: #4f46e5;
            cursor: pointer;
            margin: 0 !important;
            padding: 0 !important;
            height: 6px;
        }
        .upic-size-select {
            width: 100%;
            padding: 0.46rem 0.68rem !important;
            border-radius: 9px !important;
            font-size: 0.8rem !important;
            border: 1px solid rgba(148, 163, 184, 0.4) !important;
            background: #ffffff !important;
            color: #1e293b !important;
        }
        .upic-actions-row {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }
        .upic-mini-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.38rem 0.68rem;
            border-radius: 8px;
            border: 1px solid rgba(148, 163, 184, 0.38);
            background: #ffffff;
            color: #334155;
            font-size: 0.76rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .upic-mini-btn:hover {
            background: #f1f5f9;
            border-color: #6366f1;
            color: #4338ca;
        }
        .upic-mini-btn.is-danger {
            color: #dc2626;
            border-color: rgba(239, 68, 68, 0.32);
            margin-left: auto;
        }
        .upic-mini-btn.is-danger:hover {
            background: rgba(239, 68, 68, 0.1);
            border-color: #ef4444;
            color: #b91c1c;
        }
        .upic-cors-note {
            display: none;
            font-size: 0.74rem;
            line-height: 1.4;
            padding: 0.48rem 0.68rem;
            border-radius: 9px;
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.32);
            color: #92400e;
        }
        html[data-theme="dark"] .upic-dropzone {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(30, 41, 59, 0.8) 100%) !important;
            border-color: rgba(99, 102, 241, 0.44) !important;
        }
        html[data-theme="dark"] .upic-dropzone.is-dragover {
            border-color: #818cf8 !important;
            background: rgba(79, 70, 229, 0.24) !important;
        }
        html[data-theme="dark"] .upic-drop-hint,
        html[data-theme="dark"] .upic-stage-tip {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] .upic-editor-panel {
            background: #0b1324 !important;
            border-color: rgba(148, 163, 184, 0.24) !important;
        }
        html[data-theme="dark"] .upic-stage-ring {
            border-color: rgba(129, 140, 248, 0.56) !important;
            background-color: #13203a !important;
            box-shadow: 0 10px 26px rgba(2, 6, 23, 0.55) !important;
        }
        html[data-theme="dark"] .upic-ctrl-head {
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .upic-badge {
            background: rgba(99, 102, 241, 0.24) !important;
            color: #c7d2fe !important;
        }
        html[data-theme="dark"] .upic-step-btn,
        html[data-theme="dark"] .upic-mini-btn {
            background: #13203a !important;
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.28) !important;
        }
        html[data-theme="dark"] .upic-step-btn:hover,
        html[data-theme="dark"] .upic-mini-btn:hover {
            background: rgba(99, 102, 241, 0.24) !important;
            border-color: #818cf8 !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] .upic-mini-btn.is-danger {
            color: #fca5a5 !important;
            border-color: rgba(248, 113, 113, 0.34) !important;
        }
        html[data-theme="dark"] .upic-mini-btn.is-danger:hover {
            background: rgba(239, 68, 68, 0.2) !important;
            border-color: #f87171 !important;
            color: #fecaca !important;
        }
        html[data-theme="dark"] .upic-size-select {
            background: #13203a !important;
            color: #f1f5f9 !important;
            border-color: rgba(148, 163, 184, 0.28) !important;
        }
        html[data-theme="dark"] .upic-cors-note {
            background: rgba(245, 158, 11, 0.14) !important;
            border-color: rgba(251, 191, 36, 0.34) !important;
            color: #fde68a !important;
        }

        /* 5. Company Employee Detail, Certify List & Subordinates Modals */
        html[data-theme="dark"] .ce-modal-split,
        html[data-theme="dark"] .ce-modal-photo-pane,
        html[data-theme="dark"] .ce-certlist-body,
        html[data-theme="dark"] .ce-sublist-body {
            background: #0b1324 !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .ce-modal-photo-pane {
            border-right-color: rgba(148, 163, 184, 0.18) !important;
        }
        html[data-theme="dark"] .ce-modal-photo-btn,
        html[data-theme="dark"] .ce-modal-photo-fallback {
            background: #111c33 !important;
            border-color: rgba(56, 189, 248, 0.34) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .ce-detail-table-wrap,
        html[data-theme="dark"] .ce-certlist-table-wrap,
        html[data-theme="dark"] .ce-sublist-table-wrap {
            background: #0f192e !important;
            border: 1px solid rgba(148, 163, 184, 0.22) !important;
        }
        html[data-theme="dark"] .ce-detail-table,
        html[data-theme="dark"] .ce-certlist-table,
        html[data-theme="dark"] .ce-sublist-table {
            background: #0f192e !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .ce-detail-table th {
            background: #14213b !important;
            color: #94a3b8 !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.16) !important;
        }
        html[data-theme="dark"] .ce-detail-table td {
            background: #0f192e !important;
            color: #f1f5f9 !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.14) !important;
        }
        html[data-theme="dark"] .ce-detail-table tr:hover td {
            background: rgba(56, 189, 248, 0.08) !important;
        }
        html[data-theme="dark"] .ce-cert-section-row th {
            background: linear-gradient(90deg, rgba(14, 165, 233, 0.22), rgba(99, 102, 241, 0.22)) !important;
            color: #7dd3fc !important;
        }
        html[data-theme="dark"] .ce-modal-footer,
        html[data-theme="dark"] .ce-certlist-footer,
        html[data-theme="dark"] .ce-sublist-footer {
            background: #0f192e !important;
            border-top: 1px solid rgba(148, 163, 184, 0.18) !important;
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] .ce-certlist-stat,
        html[data-theme="dark"] .ce-sublist-stat {
            background: #111c33 !important;
            border: 1px solid rgba(148, 163, 184, 0.22) !important;
        }
        html[data-theme="dark"] .ce-certlist-stat-label,
        html[data-theme="dark"] .ce-sublist-stat-label,
        html[data-theme="dark"] .ce-sublist-footer-hint {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] .ce-certlist-stat-val,
        html[data-theme="dark"] .ce-sublist-stat-val {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .ce-certlist-table thead th,
        html[data-theme="dark"] .ce-sublist-table thead th {
            background: #162340 !important;
            color: #cbd5e1 !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.22) !important;
        }
        html[data-theme="dark"] .ce-certlist-table tbody td,
        html[data-theme="dark"] .ce-sublist-table tbody td {
            color: #e2e8f0 !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.14) !important;
        }
        html[data-theme="dark"] .ce-certlist-table tbody tr:hover td,
        html[data-theme="dark"] .ce-sublist-table tbody tr:hover td {
            background: rgba(56, 189, 248, 0.1) !important;
        }
        html[data-theme="dark"] .ce-sublist-breadcrumb {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
        }
        html[data-theme="dark"] .ce-sublist-crumb {
            background: #1e293b !important;
            color: #cbd5e1 !important;
            border-color: rgba(148, 163, 184, 0.28) !important;
        }
        html[data-theme="dark"] .ce-sublist-crumb.is-current {
            background: rgba(56, 189, 248, 0.2) !important;
            color: #7dd3fc !important;
            border-color: rgba(56, 189, 248, 0.42) !important;
        }
        html[data-theme="dark"] .ce-sublist-search {
            background: #0c1527 !important;
            color: #f8fafc !important;
            border-color: rgba(148, 163, 184, 0.28) !important;
        }
        html[data-theme="dark"] .ce-modal-sub-btn,
        html[data-theme="dark"] .ce-cert-more-link {
            background: rgba(56, 189, 248, 0.16) !important;
            color: #7dd3fc !important;
            border-color: rgba(56, 189, 248, 0.36) !important;
        }
        html[data-theme="dark"] .ce-age-pill,
        html[data-theme="dark"] .company-age-chip {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
            border-color: rgba(148, 163, 184, 0.28) !important;
        }
        html[data-theme="dark"] .company-empty-state {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] .company-empty-title {
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .company-skeleton-bar,
        html[data-theme="dark"] .company-skeleton-circle {
            background: linear-gradient(90deg, #16223b 25%, #1f3154 50%, #16223b 75%) !important;
        }

        /* 6. Confirm Modal (#confirmModal) */
        html[data-theme="dark"] .confirm-content {
            background: #0f172a !important;
            color: #f1f5f9 !important;
            border: 1px solid rgba(148, 163, 184, 0.28) !important;
            box-shadow: 0 28px 64px -12px rgba(2, 6, 23, 0.88) !important;
        }
        html[data-theme="dark"] .confirm-title {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .confirm-message {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] .confirm-btn-cancel {
            background: #1e293b !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(148, 163, 184, 0.34) !important;
        }
        html[data-theme="dark"] .confirm-btn-cancel:hover {
            background: #334155 !important;
            color: #ffffff !important;
        }

        /* 7. Upload Logo & Cropper Modal (#logoModal) */
        html[data-theme="dark"] .logo-stage-box,
        html[data-theme="dark"] .logo-editor-controls,
        html[data-theme="dark"] .logo-bg-remove-box,
        html[data-theme="dark"] .logo-file-picker {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.22) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .logo-control-label,
        html[data-theme="dark"] .logo-check-label,
        html[data-theme="dark"] .logo-file-picker label {
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .logo-stage-hint,
        html[data-theme="dark"] #logoFileInfo,
        html[data-theme="dark"] .logo-modal-subtitle {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] .logo-step-btn,
        html[data-theme="dark"] .logo-center-btn,
        html[data-theme="dark"] .logo-seg-group,
        html[data-theme="dark"] .logo-seg-btn {
            background: #1e293b !important;
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.3) !important;
        }
        html[data-theme="dark"] .logo-seg-btn.is-active {
            background: #4f46e5 !important;
            color: #ffffff !important;
            border-color: #818cf8 !important;
        }
        html[data-theme="dark"] .logo-modal-footer {
            border-top-color: rgba(148, 163, 184, 0.18) !important;
        }

        /* 8. Menu Permissions Modal (#menuPermissionsModal) & Bulk Role Modal (#bulkRoleModal) */
        html[data-theme="dark"] .menu-perm-modal-content {
            background: #0d1629 !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(148, 163, 184, 0.24) !important;
        }
        html[data-theme="dark"] .menu-perm-body {
            background: #0b1324 !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .menu-perm-note {
            background: rgba(14, 165, 233, 0.14) !important;
            border-color: rgba(56, 189, 248, 0.32) !important;
            color: #bae6fd !important;
        }
        html[data-theme="dark"] .menu-perm-table-wrap {
            background: #0f192e !important;
            border: 1px solid rgba(148, 163, 184, 0.22) !important;
        }
        html[data-theme="dark"] .menu-perm-table {
            background: #0f192e !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .menu-perm-table thead th {
            background: #162340 !important;
            color: #f1f5f9 !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.22) !important;
        }
        html[data-theme="dark"] .menu-perm-table tbody td {
            color: #e2e8f0 !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.14) !important;
        }
        html[data-theme="dark"] .menu-perm-table tbody tr:hover td {
            background: rgba(56, 189, 248, 0.08) !important;
        }
        html[data-theme="dark"] .menu-perm-section-row td {
            background: #182745 !important;
            color: #7dd3fc !important;
        }
        html[data-theme="dark"] .menu-perm-page-name {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .menu-perm-page-desc {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] .menu-perm-lock-hint {
            background: rgba(30, 41, 59, 0.85) !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.24) !important;
        }
        html[data-theme="dark"] .menu-perm-footer {
            background: #0f192e !important;
            border-top: 1px solid rgba(148, 163, 184, 0.18) !important;
        }
        html[data-theme="dark"] .bulk-role-target-box,
        html[data-theme="dark"] .bulk-role-list {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.22) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .bulk-role-target-box label,
        html[data-theme="dark"] .bulk-role-item-name {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .bulk-role-item {
            background: transparent !important;
            border-bottom-color: rgba(148, 163, 184, 0.14) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .bulk-role-item:hover {
            background: rgba(56, 189, 248, 0.1) !important;
        }

        /* 9. Moodle Install Guide Modal & Photo Modal */
        html[data-theme="dark"] .moodle-guide-modal-content {
            background: #0d1629 !important;
            border: 1px solid rgba(148, 163, 184, 0.24) !important;
        }
        html[data-theme="dark"] .moodle-guide-body {
            background: #0b1324 !important;
        }
        html[data-theme="dark"] .moodle-guide-footer {
            background: #0f192e !important;
            border-top-color: rgba(148, 163, 184, 0.18) !important;
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] .moodle-guide-done-btn {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border: 1px solid rgba(148, 163, 184, 0.34) !important;
        }
        html[data-theme="dark"] .photo-modal-content {
            background: #0f172a !important;
            color: #f8fafc !important;
            border: 1px solid rgba(148, 163, 184, 0.26) !important;
        }

        /* 10. Main Page Count Summary Bars, Pagination, Charts, Dashboard Widgets & Alerts */
        html[data-theme="dark"] #employeeCount {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.2) 0%, rgba(99, 102, 241, 0.14) 100%) !important;
            border-color: rgba(167, 139, 250, 0.36) !important;
            color: #e9d5ff !important;
        }
        html[data-theme="dark"] #expireCount {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.2) 0%, rgba(234, 88, 12, 0.14) 100%) !important;
            border-color: rgba(251, 191, 36, 0.38) !important;
            color: #fde68a !important;
        }
        html[data-theme="dark"] #logsCount {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.2) 0%, rgba(59, 130, 246, 0.14) 100%) !important;
            border-color: rgba(56, 189, 248, 0.38) !important;
            color: #bae6fd !important;
        }
        html[data-theme="dark"] #usersCount {
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.2) 0%, rgba(168, 85, 247, 0.14) 100%) !important;
            border-color: rgba(244, 114, 182, 0.38) !important;
            color: #fbcfe8 !important;
        }
        html[data-theme="dark"] .pagination button {
            background: #13203a !important;
            color: #cbd5e1 !important;
            border-color: rgba(148, 163, 184, 0.26) !important;
        }
        html[data-theme="dark"] .pagination button:hover:not(:disabled) {
            background: #1e3156 !important;
            color: #ffffff !important;
            border-color: rgba(56, 189, 248, 0.45) !important;
        }
        html[data-theme="dark"] .pagination button.active {
            background: linear-gradient(135deg, #4f46e5, #0284c7) !important;
            color: #ffffff !important;
            border-color: #38bdf8 !important;
        }
        html[data-theme="dark"] .chart-container,
        html[data-theme="dark"] .site-alerts-toolbar,
        html[data-theme="dark"] .site-mini-stat,
        html[data-theme="dark"] .site-summary-empty {
            background: rgba(15, 25, 45, 0.84) !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .site-mini-pill,
        html[data-theme="dark"] .so-top-pill,
        html[data-theme="dark"] .monthly-value-badge,
        html[data-theme="dark"] .sa-empty-reset {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.3) !important;
        }
        html[data-theme="dark"] .expire-nav-btn-cleaner {
            background: rgba(244, 63, 94, 0.18) !important;
            color: #fda4af !important;
            border-color: rgba(251, 113, 133, 0.42) !important;
        }
        html[data-theme="dark"] .expire-nav-btn-cleaner:hover {
            background: rgba(244, 63, 94, 0.28) !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] .expire-bat-guide-badge {
            background: rgba(15, 23, 42, 0.92) !important;
            color: #7dd3fc !important;
            border-color: rgba(56, 189, 248, 0.42) !important;
        }
        html[data-theme="dark"] .alert-success {
            background: rgba(16, 185, 129, 0.18) !important;
            color: #6ee7b7 !important;
            border-color: rgba(52, 211, 153, 0.4) !important;
        }
        html[data-theme="dark"] .alert-error {
            background: rgba(244, 63, 94, 0.18) !important;
            color: #fda4af !important;
            border-color: rgba(251, 113, 133, 0.4) !important;
        }
        html[data-theme="dark"] .resigned-name-en {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .resigned-sub-text {
            color: #94a3b8 !important;
        }

        /* Responsive header polish */
        @media (max-width: 1080px) {
            .portal-brand-org-sep,
            .portal-brand-org {
                display: none;
            }
        }
        @media (max-width: 640px) {
            #appContainer .header {
                padding: 0.55rem 0.9rem;
                flex-wrap: wrap;
                gap: 0.55rem;
            }
            .portal-theme-toggle {
                min-width: 114px;
                height: 32px;
            }
            .portal-theme-opt {
                font-size: 0.7rem;
            }
        }

        /* Respect reduced motion */
        @media (prefers-reduced-motion: reduce) {
            .portal-cursor-spotlight,
            #appContainer .header::after,
            #appContainer .card::after,
            #appContainer .company-header-card::after,
            #appContainer .company-filter-card::after,
            #appContainer .company-stat-card::after {
                display: none !important;
            }
            .portal-theme-thumb,
            #appContainer,
            #appContainer .btn-manual,
            #appContainer .btn-logout {
                transition: none !important;
            }
        }

        /* Automatic Clean Light Mode for Printing */
        @media print {
            html,
            html[data-theme="dark"],
            body,
            #appContainer,
            #appContainer .page,
            #company,
            #dashboard,
            #employees,
            #expire,
            #logs,
            #users {
                background: #ffffff !important;
                background-image: none !important;
                color: #0f172a !important;
            }
            .portal-cursor-spotlight,
            .portal-theme-toggle,
            #appContainer .header,
            #appContainer .nav-tabs {
                display: none !important;
            }
            #appContainer .card,
            #appContainer .stat-card,
            #appContainer .site-summary-card,
            #company .company-header-card,
            #company .company-stat-card,
            #company .company-table-card,
            #appContainer .table-container {
                background: #ffffff !important;
                background-image: none !important;
                color: #0f172a !important;
                border: 1px solid #cbd5e1 !important;
                box-shadow: none !important;
            }
            #appContainer .table th,
            #company .company-table thead th {
                background: #f1f5f9 !important;
                color: #0f172a !important;
                border-bottom: 1px solid #94a3b8 !important;
            }
            #appContainer .table td,
            #company .company-table tbody td,
            #company .company-header-title h2,
            #company .company-stat-value,
            #company .company-stat-label {
                color: #0f172a !important;
                text-shadow: none !important;
                filter: none !important;
            }
        }
    </style>
</head>
<body>
<!-- Login Screen -->
    <div id="loginContainer" class="login-container">
        <div class="login-parallax-layer login-layer-far" data-parallax-depth="far" aria-hidden="true">
            <div class="login-bg-factory"></div>
        </div>
        <div class="login-parallax-layer login-layer-mid" data-parallax-depth="mid" aria-hidden="true">
            <div class="login-mid-wafer"></div>
            <div class="login-bg-grid"></div>
            <div class="login-aurora orb-1"></div>
            <div class="login-aurora orb-2"></div>
            <div class="login-aurora orb-3"></div>
        </div>
        <div class="login-parallax-layer login-layer-near" data-parallax-depth="near" aria-hidden="true">
            <canvas id="loginCircuitCanvas" class="login-circuit-canvas"></canvas>
            <div class="login-particles">
                <span class="login-particle p1"></span>
                <span class="login-particle p2"></span>
                <span class="login-particle p3"></span>
                <span class="login-particle p4"></span>
                <span class="login-particle p5"></span>
                <span class="login-particle p6"></span>
            </div>
        </div>
        <div class="login-bg-vignette" aria-hidden="true"></div>
        <div id="loginViewportSpotlight" class="login-viewport-spotlight" aria-hidden="true"></div>
        <div id="loginCard" class="login-card">
            <div class="login-card-border-sheen" aria-hidden="true"></div>
            <div class="login-card-spotlight" aria-hidden="true"></div>
            <div class="login-brand">
                <div class="login-logo-stage">
                    <div class="login-logo-glow" aria-hidden="true"></div>
                    <div class="login-logo-orbit" aria-hidden="true"></div>
                    <div class="login-logo-ring" aria-hidden="true"></div>
                    <img id="loginLogoImg"
                         class="app-logo-img"
                         src="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>"
                         data-default-logo="<?php echo htmlspecialchars($default_logo_url, ENT_QUOTES); ?>"
                         alt="Logo">
                </div>
                <h1 id="loginTitle" class="login-title"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></h1>
                <p class="login-subtitle">Tech Trainer Portal</p>
            </div>
            <div id="loginNy2027Notice" class="login-ny2027-notice" role="status" aria-live="polite">
                <span class="login-ny2027-notice-title">สวัสดีปีใหม่ไทย ๒๕๗๐ (2027)</span>
                <span id="loginNy2027NoticeText">กรุณาเข้าสู่ระบบใหม่อีกครั้งเพื่อรับคำอวยพรปีใหม่ไทย 2027</span>
            </div>
            <div id="loginError" class="alert alert-error" style="display: none;"></div>
            <form id="setupForm" style="display: none;">
                <div class="alert alert-success" style="margin-bottom: 1rem; font-size: 0.86rem;">
                    ตั้งค่ารหัสผ่านผู้ดูแลระบบ (admin) ครั้งแรกสำหรับเซิร์ฟเวอร์ในเครื่องนี้
                </div>
                <div class="form-group">
                    <label for="setupFullName">Full Name</label>
                    <div class="login-input-wrap">
                        <span class="login-input-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                        <input type="text" id="setupFullName" placeholder="Administrator" value="Administrator">
                    </div>
                </div>
                <div class="form-group">
                    <label for="setupPassword">Admin Password (min 6 characters)</label>
                    <div class="login-input-wrap">
                        <span class="login-input-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                        <input type="password" id="setupPassword" minlength="6" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="setupConfirmPassword">Confirm Password</label>
                    <div class="login-input-wrap">
                        <span class="login-input-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
                        <input type="password" id="setupConfirmPassword" minlength="6" placeholder="••••••••" required>
                    </div>
                </div>
                <button type="submit" class="login-submit-btn">
                    <span id="setupSpinner" class="loading" style="display: none;"></span>
                    <span>Create Admin &amp; Enter</span>
                    <span class="login-submit-arrow" aria-hidden="true">→</span>
                </button>
            </form>
            <form id="loginForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="login-input-wrap">
                        <span class="login-input-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                        <input type="text" id="username" placeholder="Enter your username or E/N" autocomplete="username" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="login-input-wrap">
                        <span class="login-input-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                        <input type="password" id="password" placeholder="Enter your password" autocomplete="current-password" required>
                        <button type="button" id="toggleLoginPassword" class="login-pw-toggle" title="แสดง/ซ่อนรหัสผ่าน" aria-label="Show or hide password">
                            <svg id="loginPwEyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>
                <button type="submit" class="login-submit-btn">
                    <span id="loginSpinner" class="loading" style="display: none;"></span>
                    <span>Sign In</span>
                    <span class="login-submit-arrow" aria-hidden="true">→</span>
                </button>
            </form>
            <div class="login-footer-note">UTAC Thai Limited • Recertification Management</div>
        </div>
    </div>

    <!-- Main Application -->
    <div id="appContainer" class="app-container" data-active-page="dashboard">
        <div id="portalCursorSpotlight" class="portal-cursor-spotlight" aria-hidden="true"></div>
        <!-- Header -->
        <header class="header">
            <div class="portal-brand-group">
                <span class="portal-logo-ring">
                    <img id="headerLogoImg"
                         class="app-logo-img"
                         src="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>"
                         data-default-logo="<?php echo htmlspecialchars($default_logo_url, ENT_QUOTES); ?>"
                         alt="Logo" 
                         style="width: 38px; height: 38px; border-radius: 50%; object-fit: contain; background: transparent; border: none; box-shadow: none; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.28));">
                </span>
                <div class="portal-brand-copy">
                    <h1 id="headerAppTitle" class="portal-brand-top-row"><?php echo cs2_render_brand_top_row_html($main_site_title, 'portal-brand-'); ?></h1>
                    <div id="headerAppSubtitle" class="portal-brand-subtitle"><?php echo htmlspecialchars($main_site_subtitle, ENT_QUOTES); ?></div>
                </div>
                <span class="portal-brand-org-sep" aria-hidden="true"></span>
                <div class="portal-brand-org">UTAC THAI LIMITED |<br>TECH TRAINER PORTAL</div>
            </div>
            <div class="header-right">
                <div class="portal-header-controls">
                    <div class="portal-user-pill">
                        <img id="currentUserProfile"
                             referrerpolicy="no-referrer"
                             src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNGRkZGRkYiLz4KPHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4PSI4IiB5PSI4Ij4KPHBhdGggZD0iTTEyIDEyQzE0LjIwOTEgMTIgMTYgMTAuMjA5MSAxNiA4QzE2IDUuNzkwODYgMTQuMjA5MSA0IDEyIDRDOS43OTA4NiA0IDggNS43OTA4NiA4IDhDOCAxMC4yMDkxIDkuNzkwODYgMTIgMTIgMTJaIiBmaWxsPSIjOUI5QkEwIi8+CjxwYXRoIGQ9Ik0xMiAxNEM5LjMzIDEzLjk5IDcuMDEgMTUuNzQgNiAxOC4yNFYyMEgxOFYxOC4yNEMxNi45OSAxNS43NCAxNC42NyAxMy45OSAxMiAxNFoiIGZpbGw9IiM5QjlCQTAiLz4KPC9zdmc+Cjwvc3ZnPgo=" 
                             alt="Profile" 
                             style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(56,189,248,0.45); box-shadow: 0 2px 6px rgba(0,0,0,0.25); cursor: pointer; transition: all 0.2s ease;"
                             onclick="openCurrentUserProfile()"
                             onmouseover="this.style.transform='scale(1.05)'; this.style.borderColor='rgba(56,189,248,0.9)'"
                             onmouseout="this.style.transform='scale(1)'; this.style.borderColor='rgba(56,189,248,0.45)'"
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNGRkZGRkYiLz4KPHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4PSI4IiB5PSI4Ij4KPHBhdGggZD0iTTEyIDEyQzE0LjIwOTEgMTIgMTYgMTAuMjA5MSAxNiA4QzE2IDUuNzkwODYgMTQuMjA5MSA0IDEyIDRDOS43OTA4NiA0IDggNS43OTA4NiA4IDhDOCAxMC4yMDkxIDkuNzkwODYgMTIgMTIgMTJaIiBmaWxsPSIjOUI5QkEwIi8+CjxwYXRoIGQ9Ik0xMiAxNEM5LjMzIDEzLjk5IDcuMDEgMTUuNzQgNiAxOC4yNFYyMEgxOFYxOC4yNEMxNi45OSAxNS43NCAxNC42NyAxMy45OSAxMiAxNFoiIGZpbGw9IiM5QjlCQTAiLz4KPC9zdmc+Cjwvc3ZnPgo='">
                        <span id="currentUser" class="user-info"></span>
                    </div>
                    <a id="userManualBtn" class="btn btn-manual" href="user_manual.php" target="_blank" rel="noopener" title="เปิดคู่มือการใช้งาน <?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?> (ระดับ User &amp; Viewer)">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        <span>คู่มือใช้งาน</span>
                    </a>
                    <button type="button" id="portalThemeToggle" class="portal-theme-toggle" role="switch" aria-checked="false" aria-label="สลับโหมดสี Light / Dark" title="สลับโหมด Light / Dark">
                        <span class="portal-theme-thumb" aria-hidden="true"></span>
                        <span class="portal-theme-opt is-light">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                            <span>Light</span>
                        </span>
                        <span class="portal-theme-opt is-dark">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                            <span>Dark</span>
                        </span>
                    </button>
                    <button id="logoutBtn" class="btn btn-logout">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        <span>Logout</span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Navigation -->
        <nav class="nav-tabs" id="mainNavTabs">
            <div class="nav-tab-indicator" id="navTabIndicator" aria-hidden="true"></div>
            <div class="nav-tab active" data-page="dashboard">
                <span class="nav-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg></span>
                <span class="nav-tab-label">Dashboard</span>
            </div>
            <div class="nav-tab" data-page="employees">
                <span class="nav-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                <span class="nav-tab-label">Employees</span>
            </div>
            <div class="nav-tab" data-page="expire">
                <span class="nav-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg></span>
                <span class="nav-tab-label">Expire</span>
            </div>
            <div class="nav-tab" data-page="logs">
                <span class="nav-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg></span>
                <span class="nav-tab-label">Log View</span>
            </div>
            <div class="nav-tab" data-page="users">
                <span class="nav-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><circle cx="12" cy="10" r="2.2"/><path d="M9.5 15a2.8 2.8 0 0 1 5 0"/></svg></span>
                <span class="nav-tab-label">User Management</span>
            </div>
            <div class="nav-tab" data-page="company">
                <span class="nav-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M16 10h.01M8 10h.01M12 14h.01M16 14h.01M8 14h.01"/></svg></span>
                <span class="nav-tab-label">Company Employees</span>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Dashboard Page -->
            <div id="dashboard" class="page active">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div class="stat-value" id="totalEmployees">0</div>
                        <div class="stat-label">Total Employees</div>
                        <div class="stat-meta">
                            <span class="stat-pct-pill" id="totalEmployeesPct">100%</span>
                        </div>
                    </div>
                    <div class="stat-card success">
                        <div class="stat-icon">✅</div>
                        <div class="stat-value" id="activeEmployees">0</div>
                        <div class="stat-label">Active</div>
                        <div class="stat-meta">
                            <span class="stat-pct-pill" id="activeEmployeesPct">0.0%</span>
                        </div>
                    </div>
                    <div class="stat-card warning clickable" role="button" tabindex="0" onclick="openStatusDetailModal('Expiring Soon')" title="คลิกเพื่อดูรายชื่อพนักงานที่ใกล้หมดอายุ">
                        <div class="stat-icon">⏳</div>
                        <div class="stat-value" id="expiringSoon">0</div>
                        <div class="stat-label">Expiring Soon</div>
                        <div class="stat-meta">
                            <span class="stat-pct-pill" id="expiringSoonPct">0.0%</span>
                            <span class="stat-click-hint">คลิกดูรายชื่อ ›</span>
                        </div>
                    </div>
                    <div class="stat-card danger clickable" role="button" tabindex="0" onclick="openStatusDetailModal('Expired')" title="คลิกเพื่อดูรายชื่อพนักงานที่หมดอายุแล้ว">
                        <div class="stat-icon">🚨</div>
                        <div class="stat-value" id="expiredEmployees">0</div>
                        <div class="stat-label">Expired</div>
                        <div class="stat-meta">
                            <span class="stat-pct-pill" id="expiredEmployeesPct">0.0%</span>
                            <span class="stat-click-hint">คลิกดูรายชื่อ ›</span>
                        </div>
                    </div>
                </div>

                <!-- Site Summary Cards -->
                <div id="siteSummaryGrid" class="site-summary-grid"></div>

                <!-- Dashboard Filters -->
                <div class="card" style="margin-bottom: 1.5rem;">
                    <div class="card-header">
                        <h2 class="card-title">📊 Dashboard Filters</h2>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="clearDashboardFilters()">Clear All</button>
                    </div>
                    <div class="card-content">
                        <div class="filters">
                            <div class="filter-group">
                                <label>Supervisor</label>
                                <select id="dashSupervisorFilter">
                                    <option value="">All Supervisors</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Expire Year</label>
                                <select id="dashExpireYearFilter">
                                    <option value="">All Years</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Expire Month</label>
                                <select id="dashExpireMonthFilter">
                                    <option value="">All Months</option>
                                    <option value="1">Jan</option>
                                    <option value="2">Feb</option>
                                    <option value="3">Mar</option>
                                    <option value="4">Apr</option>
                                    <option value="5">May</option>
                                    <option value="6">Jun</option>
                                    <option value="7">Jul</option>
                                    <option value="8">Aug</option>
                                    <option value="9">Sep</option>
                                    <option value="10">Oct</option>
                                    <option value="11">Nov</option>
                                    <option value="12">Dec</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Line</label>
                                <select id="dashLineFilter">
                                    <option value="">All Lines</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Site</label>
                                <select id="dashSiteFilter">
                                    <option value="">All Sites</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Recertify</label>
                                <select id="dashRecertifyFilter">
                                    <option value="">All Types</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Position</label>
                                <select id="dashPositionFilter">
                                    <option value="">All Positions</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="charts-row">
                    <!-- 12-Month Expire Summary -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">📈 12-Month Expiration Summary</h2>
                        </div>
                        <div class="card-content">
                            <div id="monthlyExpireChart" style="flex: 1; display: flex; flex-direction: column; width: 100%; min-height: 360px;">
                            </div>
                        </div>
                    </div>

                    <!-- Status Pie Chart -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">🥧 Status Overview</h2>
                        </div>
                        <div class="card-content">
                            <div id="statusPieChart" style="flex: 1; min-height: 360px; padding: 0.5rem 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1rem; position: relative;">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Site-based Expiration Alerts -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">🚨 Expiration Alerts by Site</h2>
                    </div>
                    <div class="card-content">
                        <div id="siteAlertsContainer" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 0.9rem;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employees Page -->
            <div id="employees" class="page">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Employee Management</h2>
                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                            <button type="button" id="pendingExpireBtn" class="btn pending-expire-btn" onclick="openPendingExpireModal()" title="ตรวจสอบพนักงานที่สอบผ่านครบทุกรายวิชาในหน้า UTL e-Learning และรออัปเดต Expire Date">
                                <span>✓</span>
                                <span>รออัปเดตวันหมดอายุ</span>
                                <span id="pendingExpireCount" class="pending-expire-count">0</span>
                            </button>
                            <button type="button" id="allEditHistoryBtn" class="btn emp-page-history-btn" onclick="openAllEditHistoryModal()" title="ดูประวัติการแก้ไขพนักงานทั้งหมด">
                                <span>🕘</span>
                                <span>ประวัติการแก้ไข</span>
                            </button>
                            <button id="updateDataBtn" class="btn btn-secondary">
                                <span id="updateSpinner" class="loading" style="display: none;"></span>
                                Update Data
                            </button>
                            <button id="addEmployeeBtn" class="btn">Add Employee</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="filters">
                            <div class="filter-group">
                                <label>Search</label>
                                <div style="display: flex; gap: 0.5rem;">
                                    <input type="text" id="searchInput" placeholder="Search by name, EN, supervisor..." style="flex: 1;" onkeypress="if(event.key==='Enter') searchEmployees()">
                                    <button type="button" class="btn btn-sm" onclick="searchEmployees()" style="white-space: nowrap;">🔍 Search</button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="clearAllFilters()" style="white-space: nowrap;">Clear All</button>
                                </div>
                            </div>
                            <div class="filter-group">
                                <label>Supervisor</label>
                                <select id="supervisorFilter" multiple style="display: none;"></select>
                                <div class="multi-dropdown" data-multi-id="supervisorFilter" data-placeholder="All Supervisors" data-searchable="true">
                                    <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                        <span class="multi-dropdown-label">All Supervisors</span>
                                        <span class="multi-dropdown-arrow">&#9662;</span>
                                    </button>
                                    <div class="multi-dropdown-menu">
                                        <div class="multi-dropdown-search-wrap">
                                            <input type="text" class="multi-dropdown-search" placeholder="Search supervisor...">
                                        </div>
                                        <div class="multi-dropdown-actions">
                                            <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                            <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                        </div>
                                        <div class="multi-dropdown-list"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-group">
                                <label>Expire Year</label>
                                <select id="expireYearFilter" multiple style="display: none;"></select>
                                <div class="multi-dropdown multi-dropdown-compact" data-multi-id="expireYearFilter" data-placeholder="All Years">
                                    <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                        <span class="multi-dropdown-label">All Years</span>
                                        <span class="multi-dropdown-arrow">&#9662;</span>
                                    </button>
                                    <div class="multi-dropdown-menu">
                                        <div class="multi-dropdown-actions">
                                            <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                            <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                        </div>
                                        <div class="multi-dropdown-list"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-group">
                                <label>Expire Month</label>
                                <select id="expireMonthFilter" multiple style="display: none;">
                                    <option value="1">Jan</option>
                                    <option value="2">Feb</option>
                                    <option value="3">Mar</option>
                                    <option value="4">Apr</option>
                                    <option value="5">May</option>
                                    <option value="6">Jun</option>
                                    <option value="7">Jul</option>
                                    <option value="8">Aug</option>
                                    <option value="9">Sep</option>
                                    <option value="10">Oct</option>
                                    <option value="11">Nov</option>
                                    <option value="12">Dec</option>
                                </select>
                                <div class="multi-dropdown multi-dropdown-compact" data-multi-id="expireMonthFilter" data-placeholder="All Months">
                                    <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                        <span class="multi-dropdown-label">All Months</span>
                                        <span class="multi-dropdown-arrow">&#9662;</span>
                                    </button>
                                    <div class="multi-dropdown-menu">
                                        <div class="multi-dropdown-actions">
                                            <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                            <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                        </div>
                                        <div class="multi-dropdown-list"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-group">
                                <label>Line</label>
                                <select id="lineFilter" multiple style="display: none;"></select>
                                <div class="multi-dropdown" data-multi-id="lineFilter" data-placeholder="All Lines" data-searchable="true">
                                    <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                        <span class="multi-dropdown-label">All Lines</span>
                                        <span class="multi-dropdown-arrow">&#9662;</span>
                                    </button>
                                    <div class="multi-dropdown-menu">
                                        <div class="multi-dropdown-search-wrap">
                                            <input type="text" class="multi-dropdown-search" placeholder="Search line...">
                                        </div>
                                        <div class="multi-dropdown-actions">
                                            <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                            <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                        </div>
                                        <div class="multi-dropdown-list"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-group">
                                <label>Site</label>
                                <select id="siteFilter">
                                    <option value="">All Sites</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Recertify</label>
                                <select id="recertifyFilter" multiple style="display: none;"></select>
                                <div class="multi-dropdown multi-dropdown-compact" data-multi-id="recertifyFilter" data-placeholder="All Types">
                                    <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                        <span class="multi-dropdown-label">All Types</span>
                                        <span class="multi-dropdown-arrow">&#9662;</span>
                                    </button>
                                    <div class="multi-dropdown-menu">
                                        <div class="multi-dropdown-actions">
                                            <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                            <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                        </div>
                                        <div class="multi-dropdown-list"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-group">
                                <label>Position</label>
                                <select id="positionFilter">
                                    <option value="">All Positions</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Status</label>
                                <select id="statusFilter">
                                    <option value="">All Status</option>
                                    <option value="Active">Active</option>
                                    <option value="Expiring Soon">Expiring Soon</option>
                                    <option value="Expired">Expired</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Show Deleted</label>
                                <input type="checkbox" id="showDeleted">
                            </div>
                            <div class="filter-group" id="showHiddenGroup" style="display: none;">
                                <label>Show Hidden</label>
                                <input type="checkbox" id="showHidden">
                            </div>
                        </div>

                        <div id="employeeCount" style="margin-bottom: 1rem; padding: 1rem 1.25rem; background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 50%, #ddd6fe 100%); border-radius: 12px; border-left: 4px solid #7c3aed; font-weight: 500; color: #7c3aed; box-shadow: 0 4px 12px rgba(124, 58, 237, 0.15); position: relative; overflow: hidden;">
                            <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: radial-gradient(circle, rgba(124, 58, 237, 0.1) 0%, transparent 70%); border-radius: 50%;"></div>
                            <div style="position: absolute; bottom: -30px; left: -30px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(168, 85, 247, 0.08) 0%, transparent 70%); border-radius: 50%;"></div>
                            <div style="position: relative; z-index: 1;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                                    <span style="font-size: 1.2rem;">👥</span>
                                    <span style="font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">Employee Management Information</span>
                                </div>
                            </div>
                        </div>

                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Photo</th>
                                        <th>EN</th>
                                        <th>Name</th>
                                        <th>Group</th>
                                        <th>Position</th>
                                        <th>DOH</th>
                                        <th>Supervisor</th>
                                        <th>Site</th>
                                        <th>Line</th>
                                        <th>Certify</th>
                                        <th>Expire Date</th>
                                        <th>Days Left</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="employeesTable"></tbody>
                            </table>
                        </div>

                        <div id="employeesPagination" class="pagination"></div>
                    </div>
                </div>
            </div>

            <!-- Expire Page -->
            <div id="expire" class="page">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Expiring Certifications</h2>
                        <div class="expire-header-actions">
                            <a id="expireEnterExamBtn" class="expire-nav-btn expire-nav-btn-exam" href="http://th1srelearning/moodle/login/index.php#utl_exam_flow=1" target="_blank" rel="noopener" title="ล็อกอิน Moodle เพื่อตรวจสอบรายวิชาข้อสอบและเข้าสู่หน้าทำข้อสอบอัตโนมัติ" style="display: none;">
                                <span>เข้าสู่ห้องสอบ</span>
                            </a>
                            <a id="expireAttemptCleanerBtn" class="expire-nav-btn expire-nav-btn-cleaner" href="attempt_cleaner/index.php" target="_blank" rel="noopener" title="เปิดหน้า UTL e-Learning · ลบประวัติการสอบ (Attempt Cleaner)" style="display: none;">
                                <span>ลบประวัติการสอบ</span>
                            </a>
                            <div id="expireBatActionWrap" class="expire-bat-action-wrap" style="display: none;">
                                <button type="button" id="moodleInstallGuideBtn" class="expire-bat-guide-badge" title="ดูคู่มือวิธีติดตั้งและดาวน์โหลด Install_UTL_Moodle_Redirect.bat" aria-label="ดูวิธีติดตั้งและดาวน์โหลด Install_UTL_Moodle_Redirect.bat">!</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="filters">
                            <div class="filter-group">
                                <label>Search</label>
                                <div style="display: flex; gap: 0.5rem;">
                                    <input type="text" id="expireSearchInput" placeholder="Search by name, EN, supervisor..." style="flex: 1;" onkeypress="if(event.key==='Enter') searchExpire()">
                                    <button type="button" class="btn btn-sm" onclick="searchExpire()" style="white-space: nowrap;">🔍 Search</button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="clearExpireFilters()" style="white-space: nowrap;">Clear All</button>
                                </div>
                            </div>
                            <div class="filter-group">
                                <label>Days Range</label>
                                <select id="expireRangeFilter">
                                    <option value="all">All</option>
                                    <option value="30">Next 30 days</option>
                                    <option value="60">Next 60 days</option>
                                    <option value="90">Next 90 days</option>
                                    <option value="-1">Expired</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Supervisor</label>
                                <div class="multi-dropdown" data-multi-id="expireSupervisorFilter" data-placeholder="All Supervisors" data-searchable="true">
                                    <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                        <span class="multi-dropdown-label">All Supervisors</span>
                                        <span class="multi-dropdown-arrow">&#9662;</span>
                                    </button>
                                    <div class="multi-dropdown-menu">
                                        <div class="multi-dropdown-search-wrap">
                                            <input type="text" class="multi-dropdown-search" placeholder="Search supervisor...">
                                        </div>
                                        <div class="multi-dropdown-actions">
                                            <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                            <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                        </div>
                                        <div class="multi-dropdown-list"></div>
                                    </div>
                                    <select id="expireSupervisorFilter" multiple style="display: none;"></select>
                                </div>
                            </div>
                            <div class="filter-group">
                                <label>Expire Year</label>
                                <select id="expireExpireYearFilter" multiple style="display: none;"></select>
                                <div class="multi-dropdown multi-dropdown-compact" data-multi-id="expireExpireYearFilter" data-placeholder="All Years">
                                    <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                        <span class="multi-dropdown-label">All Years</span>
                                        <span class="multi-dropdown-arrow">&#9662;</span>
                                    </button>
                                    <div class="multi-dropdown-menu">
                                        <div class="multi-dropdown-actions">
                                            <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                            <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                        </div>
                                        <div class="multi-dropdown-list"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-group">
                                <label>Expire Month</label>
                                <select id="expireExpireMonthFilter" multiple style="display: none;">
                                    <option value="1">Jan</option>
                                    <option value="2">Feb</option>
                                    <option value="3">Mar</option>
                                    <option value="4">Apr</option>
                                    <option value="5">May</option>
                                    <option value="6">Jun</option>
                                    <option value="7">Jul</option>
                                    <option value="8">Aug</option>
                                    <option value="9">Sep</option>
                                    <option value="10">Oct</option>
                                    <option value="11">Nov</option>
                                    <option value="12">Dec</option>
                                </select>
                                <div class="multi-dropdown multi-dropdown-compact" data-multi-id="expireExpireMonthFilter" data-placeholder="All Months">
                                    <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                        <span class="multi-dropdown-label">All Months</span>
                                        <span class="multi-dropdown-arrow">&#9662;</span>
                                    </button>
                                    <div class="multi-dropdown-menu">
                                        <div class="multi-dropdown-actions">
                                            <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                            <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                        </div>
                                        <div class="multi-dropdown-list"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-group">
                                <label>Line</label>
                                <select id="expireLineFilter">
                                    <option value="">All Lines</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Site</label>
                                <select id="expireSiteFilter">
                                    <option value="">All Sites</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Recertify</label>
                                <div class="multi-dropdown multi-dropdown-compact" data-multi-id="expireRecertifyFilter" data-placeholder="All Types">
                                    <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                        <span class="multi-dropdown-label">All Types</span>
                                        <span class="multi-dropdown-arrow">&#9662;</span>
                                    </button>
                                    <div class="multi-dropdown-menu">
                                        <div class="multi-dropdown-actions">
                                            <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                            <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                        </div>
                                        <div class="multi-dropdown-list"></div>
                                    </div>
                                    <select id="expireRecertifyFilter" multiple style="display: none;"></select>
                                </div>
                            </div>
                            <div class="filter-group">
                                <label>Position</label>
                                <select id="expirePositionFilter">
                                    <option value="">All Positions</option>
                                </select>
                            </div>
                        </div>

                        <div id="expireCount" style="margin-bottom: 1rem; padding: 1rem 1.25rem; background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 50%, #fdba74 100%); border-radius: 12px; border-left: 4px solid #ea580c; font-weight: 500; color: #ea580c; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.15); position: relative; overflow: hidden;">
                            <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: radial-gradient(circle, rgba(234, 88, 12, 0.1) 0%, transparent 70%); border-radius: 50%;"></div>
                            <div style="position: absolute; bottom: -30px; left: -30px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(251, 146, 60, 0.08) 0%, transparent 70%); border-radius: 50%;"></div>
                            <div style="position: relative; z-index: 1;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                                    <span style="font-size: 1.2rem;">⏰</span>
                                    <span style="font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">Expiring Certifications</span>
                                </div>
                            </div>
                        </div>

                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Picture</th>
                                        <th>EN</th>
                                        <th>Name</th>
                                        <th>Group</th>
                                        <th>Position</th>
                                        <th>Supervisor</th>
                                        <th>Line</th>
                                        <th>Site</th>
                                        <th>Certify</th>
                                        <th>Expire</th>
                                        <th>Days Left</th>
                                        <th>Status</th>
                                        <th class="expire-exam-col" style="width: 68px; text-align: center;">Exam</th>
                                    </tr>
                                </thead>
                                <tbody id="expireTable"></tbody>
                            </table>
                        </div>

                        <div id="expirePagination" class="pagination"></div>
                    </div>
                </div>
            </div>

            <!-- Logs Page -->
            <div id="logs" class="page">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Activity Logs</h2>
                        <button id="deleteLogsBtn" class="btn btn-danger">🗑️ Delete Logs</button>
                    </div>
                    <div class="card-content">
                        <div class="filters">
                            <div class="filter-group">
                                <label>Action Type</label>
                                <select id="logTypeFilter">
                                    <option value="">All Actions</option>
                                    <option value="ADD">Add</option>
                                    <option value="EDIT">Edit</option>
                                    <option value="DELETE">Delete</option>
                                    <option value="RESTORE">Restore</option>
                                    <option value="HIDE">Hide</option>
                                    <option value="UNHIDE">Unhide</option>
                                    <option value="LOGIN">Login</option>
                                    <option value="LOGOUT">Logout</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>User</label>
                                <select id="logUserFilter">
                                    <option value="">All Users</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Year</label>
                                <select id="logYearFilter">
                                    <option value="">All Years</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Month</label>
                                <select id="logMonthFilter">
                                    <option value="">All Months</option>
                                    <option value="1">January</option>
                                    <option value="2">February</option>
                                    <option value="3">March</option>
                                    <option value="4">April</option>
                                    <option value="5">May</option>
                                    <option value="6">June</option>
                                    <option value="7">July</option>
                                    <option value="8">August</option>
                                    <option value="9">September</option>
                                    <option value="10">October</option>
                                    <option value="11">November</option>
                                    <option value="12">December</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Day</label>
                                <select id="logDayFilter">
                                    <option value="">All Days</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Date Range</label>
                                <div style="display: flex; gap: 0.25rem; align-items: center;">
                                    <input type="date" id="logDateFrom" style="width: 130px; font-size: 0.75rem; padding: 0.3rem;">
                                    <span style="font-size: 0.7rem; color: #6b7280;">to</span>
                                    <input type="date" id="logDateTo" style="width: 130px; font-size: 0.75rem; padding: 0.3rem;">
                                </div>
                            </div>
                            <div class="filter-group">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="clearLogFilters()" style="white-space: nowrap;">Clear All</button>
                            </div>
                            <div class="filter-group">
                                <label for="logUserSearch">Search by User</label>
                                <input type="text" id="logUserSearch" placeholder="Search username or name..." style="width: 190px; font-size: 0.85rem; padding: 0.45rem 0.7rem;">
                            </div>
                        </div>

                        <div id="logsCount" style="margin-bottom: 1rem; padding: 1rem 1.25rem; background: linear-gradient(135deg, #f0f9ff 0%, #dbeafe 50%, #bae6fd 100%); border-radius: 12px; border-left: 4px solid #0891b2; font-weight: 500; color: #0891b2; box-shadow: 0 4px 12px rgba(8, 145, 178, 0.15); position: relative; overflow: hidden;">
                            <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: radial-gradient(circle, rgba(8, 145, 178, 0.1) 0%, transparent 70%); border-radius: 50%;"></div>
                            <div style="position: absolute; bottom: -30px; left: -30px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(14, 165, 233, 0.08) 0%, transparent 70%); border-radius: 50%;"></div>
                            <div style="position: relative; z-index: 1;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                                    <span style="font-size: 1.2rem;">👥</span>
                                    <span style="font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">Employee Management Information</span>
                                </div>
                            </div>
                        </div>

                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Timestamp</th>
                                        <th>Action</th>
                                        <th>User</th>
                                        <th>Details</th>
                                        <th style="width: 200px;">Changes</th>
                                    </tr>
                                </thead>
                                <tbody id="logsTable"></tbody>
                            </table>
                        </div>

                        <div id="logsPagination" class="pagination"></div>
                    </div>
                </div>
            </div>

            <!-- Users Page -->
            <div id="users" class="page">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">User Management</h2>
                        <div class="users-toolbar-controls">
                            <div class="users-search-wrap">
                                <span class="users-search-icon" aria-hidden="true">🔍</span>
                                <input type="text" id="userSearchInput" class="users-search-input" placeholder="ค้นหา Username หรือชื่อ..." autocomplete="off">
                                <button type="button" id="userSearchClearBtn" class="users-search-clear" title="ล้างคำค้นหา" aria-label="Clear search">×</button>
                            </div>
                            <div id="userRoleFilterGroup" class="users-role-filter-group" role="group" aria-label="Filter users by level">
                                <button type="button" class="user-role-btn active" data-user-role-filter="all">All <span class="user-role-count" data-role-count="all">0</span></button>
                                <button type="button" class="user-role-btn" data-user-role-filter="admin">👑 Admin <span class="user-role-count" data-role-count="admin">0</span></button>
                                <button type="button" class="user-role-btn" data-user-role-filter="editor">✏️ Editor <span class="user-role-count" data-role-count="editor">0</span></button>
                                <button type="button" class="user-role-btn" data-user-role-filter="user">👤 User <span class="user-role-count" data-role-count="user">0</span></button>
                                <button type="button" class="user-role-btn" data-user-role-filter="viewer">👁️ Viewer <span class="user-role-count" data-role-count="viewer">0</span></button>
                            </div>
                        </div>
                        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;">
                            <button id="bulkRoleBtn" type="button" class="bulk-role-btn-trigger">🔄 เปลี่ยน Role</button>
                            <button id="menuPermissionsBtn" type="button" class="menu-perm-btn-trigger">🔐 สิทธิ์เมนู</button>
                            <button id="uploadLogoBtn" type="button" class="btn btn-secondary">🖼️ Upload Logo</button>
                            <button id="siteTitlesBtn" type="button" class="btn btn-secondary" style="display: none;">✏️ ชื่อเว็บเพจ</button>
                            <button id="addUserBtn" class="btn">Add User</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div id="usersCount" style="margin-bottom: 1rem; padding: 1rem 1.25rem; background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 50%, #fbcfe8 100%); border-radius: 12px; border-left: 4px solid #be185d; font-weight: 500; color: #be185d; box-shadow: 0 4px 12px rgba(190, 24, 93, 0.15); position: relative; overflow: hidden;">
                            <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: radial-gradient(circle, rgba(190, 24, 93, 0.1) 0%, transparent 70%); border-radius: 50%;"></div>
                            <div style="position: absolute; bottom: -30px; left: -30px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(219, 39, 119, 0.08) 0%, transparent 70%); border-radius: 50%;"></div>
                            <div style="position: relative; z-index: 1;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem; flex-wrap: wrap;">
                                    <span style="font-size: 1.2rem;">👥</span>
                                    <span style="font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">Employee Management Information</span>
                                    <span id="usersCountSummary" class="users-count-summary"></span>
                                </div>
                            </div>
                        </div>

                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="user-check-col"><input type="checkbox" id="selectAllUsersCheckbox" class="user-row-check" title="เลือกผู้ใช้ทั้งหมดที่แสดง" aria-label="เลือกผู้ใช้ทั้งหมด"></th>
                                        <th>Profile</th>
                                        <th>Username</th>
                                        <th>Full Name</th>
                                        <th>Role</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="usersTable"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Company Employees Directory Page -->
            <div id="company" class="page">
                <div class="company-shell">
                    <div class="company-header-card">
                        <div class="company-header-title">
                            <div class="company-header-icon">🏢</div>
                            <div>
                                <h2>Current Employee List</h2>
                                <div id="companyMetaInfo" class="company-meta">กำลังเตรียมข้อมูลพนักงานบริษัท...</div>
                            </div>
                        </div>
                        <div class="company-header-actions">
                            <button type="button" id="companyResignedBtn" class="company-action-btn resigned-btn" style="display:none;">🚪 พนักงานออก <span id="companyResignedBadge" class="company-resigned-badge" style="display:none;">0</span></button>
                            <button type="button" id="companyExportCsvBtn" class="company-action-btn" disabled>📥 Export CSV</button>
                            <button type="button" id="companyPrintBtn" class="company-action-btn">🖨️ Print</button>
                        </div>
                    </div>

                    <div class="company-filter-card">
                        <form id="companyFilterForm" autocomplete="off">
                            <div class="company-filter-grid">
                                <div class="company-field">
                                    <label for="companySearchInput">Search (E/N or Name)</label>
                                    <div class="company-input-wrap">
                                        <input type="text" id="companySearchInput" class="company-input" placeholder="Enter E/N or name...">
                                        <button type="button" id="companySearchClear" class="company-clear-btn" aria-label="Clear search">&times;</button>
                                    </div>
                                </div>
                                <div class="company-field">
                                    <label for="companySupTrigger">Sup Code</label>
                                    <div class="ce-multi" id="companySupMulti">
                                        <div id="companySupTrigger" class="ce-multi-trigger" role="button" tabindex="0" aria-haspopup="listbox" aria-expanded="false">
                                            <span class="ce-multi-summary" id="companySupSummary"><span class="ce-multi-placeholder">All Supervisors</span></span>
                                            <span class="ce-multi-controls">
                                                <button type="button" class="ce-multi-clear" id="companySupClear" title="ล้าง Sup Code">&times;</button>
                                                <span class="ce-multi-arrow">&#9662;</span>
                                            </span>
                                        </div>
                                        <div class="ce-multi-menu" id="companySupMenu">
                                            <div class="ce-multi-search-wrap">
                                                <input type="text" class="ce-multi-search" id="companySupSearch" placeholder="ค้นหา Supervisor..." autocomplete="off">
                                            </div>
                                            <div class="ce-multi-actions">
                                                <span class="ce-multi-action-btns">
                                                    <button type="button" class="ce-multi-action" id="companySupSelectAll">เลือกทั้งหมด</button>
                                                    <button type="button" class="ce-multi-action" id="companySupClearAll">ล้างค่า</button>
                                                </span>
                                                <span class="ce-multi-count" id="companySupCount">0 รายการ</span>
                                            </div>
                                            <div class="ce-multi-list" id="companySupList" role="listbox" aria-multiselectable="true"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="company-field">
                                    <label for="companyDeptTrigger">Dept</label>
                                    <div class="ce-multi" id="companyDeptMulti">
                                        <div id="companyDeptTrigger" class="ce-multi-trigger" role="button" tabindex="0" aria-haspopup="listbox" aria-expanded="false">
                                            <span class="ce-multi-summary" id="companyDeptSummary"><span class="ce-multi-placeholder">All Departments</span></span>
                                            <span class="ce-multi-controls">
                                                <button type="button" class="ce-multi-clear" id="companyDeptClear" title="ล้าง Dept">&times;</button>
                                                <span class="ce-multi-arrow">&#9662;</span>
                                            </span>
                                        </div>
                                        <div class="ce-multi-menu" id="companyDeptMenu">
                                            <div class="ce-multi-search-wrap">
                                                <input type="text" class="ce-multi-search" id="companyDeptSearch" placeholder="ค้นหา Dept..." autocomplete="off">
                                            </div>
                                            <div class="ce-multi-actions">
                                                <span class="ce-multi-action-btns">
                                                    <button type="button" class="ce-multi-action" id="companyDeptSelectAll">เลือกทั้งหมด</button>
                                                    <button type="button" class="ce-multi-action" id="companyDeptClearAll">ล้างค่า</button>
                                                </span>
                                                <span class="ce-multi-count" id="companyDeptCount">0 รายการ</span>
                                            </div>
                                            <div class="ce-multi-list" id="companyDeptList" role="listbox" aria-multiselectable="true"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="company-filter-btns">
                                    <button type="submit" class="company-action-btn primary">🔍 Submit</button>
                                    <button type="button" id="companyResetBtn" class="company-action-btn">↺ Reset</button>
                                </div>
                            </div>
                            <div class="company-filter-row2">
                                <div class="company-field">
                                    <label for="companyPositionTrigger">Position</label>
                                    <div class="ce-multi" id="companyPositionMulti">
                                        <div id="companyPositionTrigger" class="ce-multi-trigger" role="button" tabindex="0" aria-haspopup="listbox" aria-expanded="false">
                                            <span class="ce-multi-summary" id="companyPositionSummary"><span class="ce-multi-placeholder">All Positions</span></span>
                                            <span class="ce-multi-controls">
                                                <button type="button" class="ce-multi-clear" id="companyPositionClear" title="ล้าง Position">&times;</button>
                                                <span class="ce-multi-arrow">&#9662;</span>
                                            </span>
                                        </div>
                                        <div class="ce-multi-menu" id="companyPositionMenu">
                                            <div class="ce-multi-search-wrap">
                                                <input type="text" class="ce-multi-search" id="companyPositionSearch" placeholder="ค้นหา Position..." autocomplete="off">
                                            </div>
                                            <div class="ce-multi-actions">
                                                <span class="ce-multi-action-btns">
                                                    <button type="button" class="ce-multi-action" id="companyPositionSelectAll">เลือกทั้งหมด</button>
                                                    <button type="button" class="ce-multi-action" id="companyPositionClearAll">ล้างค่า</button>
                                                </span>
                                                <span class="ce-multi-count" id="companyPositionCount">0 รายการ</span>
                                            </div>
                                            <div class="ce-multi-list" id="companyPositionList" role="listbox" aria-multiselectable="true"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="company-field">
                                    <label for="companyCertifyTrigger">Certify (<span data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span>)</label>
                                    <div class="ce-multi" id="companyCertifyMulti">
                                        <div id="companyCertifyTrigger" class="ce-multi-trigger" role="button" tabindex="0" aria-haspopup="listbox" aria-expanded="false">
                                            <span class="ce-multi-summary" id="companyCertifySummary"><span class="ce-multi-placeholder">All Certify Types</span></span>
                                            <span class="ce-multi-controls">
                                                <button type="button" class="ce-multi-clear" id="companyCertifyClear" title="ล้าง Certify">&times;</button>
                                                <span class="ce-multi-arrow">&#9662;</span>
                                            </span>
                                        </div>
                                        <div class="ce-multi-menu" id="companyCertifyMenu">
                                            <div class="ce-multi-search-wrap">
                                                <input type="text" class="ce-multi-search" id="companyCertifySearch" placeholder="ค้นหา Certify..." autocomplete="off">
                                            </div>
                                            <div class="ce-multi-actions">
                                                <span class="ce-multi-action-btns">
                                                    <button type="button" class="ce-multi-action" id="companyCertifySelectAll">เลือกทั้งหมด</button>
                                                    <button type="button" class="ce-multi-action" id="companyCertifyClearAll">ล้างค่า</button>
                                                </span>
                                                <span class="ce-multi-count" id="companyCertifyCount">0 รายการ</span>
                                            </div>
                                            <div class="ce-multi-list" id="companyCertifyList" role="listbox" aria-multiselectable="true"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="company-filter-subrow">
                                <label class="ce-recert-toggle" for="companyOnlyRecertify" id="companyOnlyRecertLabel">
                                    <input type="checkbox" id="companyOnlyRecertify" class="ce-recert-toggle-input">
                                    <span class="ce-recert-switch"><span class="ce-recert-knob"></span></span>
                                    <span class="ce-recert-toggle-text">แสดงเฉพาะพนักงานที่มีรายชื่อในระบบ <span data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span></span>
                                    <span class="ce-recert-count-badge" id="companyRecertCountBadge">0 คน</span>
                                </label>
                                <span class="ce-recert-toggle-hint">ดึงข้อมูล Certify / Expire Date / Days Left อัตโนมัติและกรองจากฐานข้อมูลทั้งหมด</span>
                            </div>
                        </form>
                    </div>

                    <div id="companyNotice" class="company-notice" role="status">
                        <div class="company-notice-icon">⚙️</div>
                        <div>
                            <div id="companyNoticeTitle" class="company-notice-title">ต้องตั้งค่าการเชื่อมต่อฐานข้อมูลพนักงาน</div>
                            <div id="companyNoticeBody" class="company-notice-body"></div>
                        </div>
                    </div>

                    <div class="company-stats-grid">
                        <div class="company-stat-card" style="--ce-accent: #4f46e5; --ce-accent-bg: #eef2ff;">
                            <div class="company-stat-icon">👥</div>
                            <div id="companyStatTotal" class="company-stat-value">-</div>
                            <div class="company-stat-label">Employees Shown</div>
                        </div>
                        <div class="company-stat-card" style="--ce-accent: #0284c7; --ce-accent-bg: #e0f2fe;">
                            <div class="company-stat-icon">🏬</div>
                            <div id="companyStatDept" class="company-stat-value">All</div>
                            <div class="company-stat-label">Selected Dept</div>
                        </div>
                        <div class="company-stat-card" style="--ce-accent: #059669; --ce-accent-bg: #dcfce7;">
                            <div class="company-stat-icon">🧑‍💼</div>
                            <div id="companyStatSups" class="company-stat-value">-</div>
                            <div class="company-stat-label">Supervisors</div>
                        </div>
                        <div class="company-stat-card" style="--ce-accent: #d97706; --ce-accent-bg: #fef3c7;">
                            <div class="company-stat-icon">⏳</div>
                            <div id="companyStatTenure" class="company-stat-value">-</div>
                            <div class="company-stat-label">Avg. Tenure (Years)</div>
                        </div>
                    </div>

                    <div class="company-table-card">
                        <div class="company-table-wrap">
                            <table class="company-table">
                                <thead>
                                    <tr>
                                        <th style="width: 56px;">No.</th>
                                        <th style="width: 72px;">Picture</th>
                                        <th class="sortable" data-ce-sort="en" style="width: 96px;">E/N <span class="company-sort-ind">↕</span></th>
                                        <th class="sortable" data-ce-sort="name" style="min-width: 220px; text-align: left;">Eng name <span class="company-sort-ind">↕</span></th>
                                        <th class="sortable" data-ce-sort="group">Group <span class="company-sort-ind">↕</span></th>
                                        <th class="sortable" data-ce-sort="position">Position <span class="company-sort-ind">↕</span></th>
                                        <th class="sortable" data-ce-sort="supervisor">Supervisor <span class="company-sort-ind">↕</span></th>
                                        <th class="sortable" data-ce-sort="doh" style="width: 112px;">Employ <span class="company-sort-ind">↕</span></th>
                                        <th class="sortable" data-ce-sort="workingYears" style="width: 100px;">Working <span class="company-sort-ind">↕</span></th>
                                        <th class="sortable" data-ce-sort="dept" style="width: 86px;">Dept <span class="company-sort-ind">↕</span></th>
                                        <th class="sortable" data-ce-sort="certify" style="width: 112px;">Certify <span class="company-sort-ind">↕</span></th>
                                        <th class="sortable" data-ce-sort="expireDate" style="width: 98px;">Expire Date <span class="company-sort-ind">↕</span></th>
                                        <th class="sortable" data-ce-sort="daysLeft" style="width: 148px;">Days Left <span class="company-sort-ind">↕</span></th>
                                    </tr>
                                </thead>
                                <tbody id="companyEmployeesBody"></tbody>
                            </table>
                        </div>
                        <div class="company-pagination-bar">
                            <div id="companyPageInfo" class="company-page-info">-</div>
                            <div id="companyPagination" class="company-page-controls"></div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Employee Modal -->
    <div id="employeeModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="emp-modal-title-wrap">
                    <h3 id="employeeModalTitle" class="modal-title">Add Employee</h3>
                    <button type="button" id="empEditHistoryBtn" class="emp-history-btn" style="display: none;" onclick="openEmployeeEditHistoryModal()" title="ดูประวัติการแก้ไขข้อมูลของพนักงานคนนี้">
                        <span>🕘</span>
                        <span>ประวัติการแก้ไข</span>
                        <span id="empEditHistoryCount" class="emp-history-count">0</span>
                    </button>
                </div>
                <button class="close-btn" onclick="closeEmployeeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="employeeForm">
                    <!-- Personal Information Section -->
                    <div class="form-section personal">
                        <div class="form-section-title">
                            <span>👤</span> Personal Information
                        </div>
                        <div class="form-grid">
                            <div class="form-group en">
                                <label for="empEN">🆔 Employee Number (EN)</label>
                                <input type="text" id="empEN" required placeholder="Enter employee number">
                                <div id="enNotification" style="margin-top: 0.75rem; padding: 1rem; border-radius: 8px; font-size: 0.9rem; display: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                    <div id="enNotificationContent"></div>
                                    <button type="button" id="autoFillBtn" class="btn btn-sm" style="margin-top: 0.75rem; display: none;" onclick="autoFillEmployeeData()">
                                        📋 Auto Fill ข้อมูลเดิม
                                    </button>
                                    <button type="button" id="companyAutoFillBtn" class="btn btn-sm" style="margin-top: 0.5rem; display: none; background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%); color: #fff;" onclick="autoFillFromCompanyData()">
                                        🏢 ดึงข้อมูลล่าสุดจาก Company Employees
                                    </button>
                                </div>
                            </div>
                            <div class="form-group name">
                                <label for="empName">👤 Full Name</label>
                                <input type="text" id="empName" required placeholder="Enter full name">
                            </div>
                            <div class="form-group picture" style="grid-column: span 2;">
                                <label for="empPicture">📷 Profile Picture (6-digit ID)</label>
                                <input type="text" id="empPicture" placeholder="Enter 6-digit number (e.g., 123456)" maxlength="6" pattern="[0-9]{6}">
                                <div id="pictureUrlDisplay" style="margin-top: 0.5rem; font-size: 0.85rem; color: #6b7280; word-break: break-all; padding: 0.5rem; background: #f8fafc; border-radius: 6px;"></div>
                                <div id="picturePreview" style="margin-top: 0.75rem; display: none; text-align: center;">
                                    <img id="previewImage" referrerpolicy="no-referrer" src="" alt="Preview" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Work Information Section -->
                    <div class="form-section work">
                        <div class="form-section-title">
                            <span>💼</span> Work Information
                        </div>
                        <div class="form-grid">
                            <div class="form-group group">
                                <label for="empGroup">🏢 Department/Group</label>
                                <input list="groupList" id="empGroup" required placeholder="Select or type department">
                                <datalist id="groupList"></datalist>
                            </div>
                            <div class="form-group position">
                                <label for="empPosition">💼 Position</label>
                                <input list="positionList" id="empPosition" required placeholder="Select or type position">
                                <datalist id="positionList"></datalist>
                            </div>
                            <div class="form-group supervisor">
                                <label for="empSupervisor">👨‍💼 Supervisor</label>
                                <input list="supervisorList" id="empSupervisor" placeholder="Select or type supervisor">
                                <datalist id="supervisorList"></datalist>
                            </div>
                            <div class="form-group line">
                                <label for="empLine">🏭 Production Line</label>
                                <input list="lineList" id="empLine" required placeholder="Select or type line">
                                <datalist id="lineList"></datalist>
                            </div>
                            <div class="form-group site">
                                <label for="empSite">📍 Work Site</label>
                                <input list="siteList" id="empSite" required placeholder="Select or type site">
                                <datalist id="siteList"></datalist>
                            </div>
                            <div class="form-group recertify">
                                <label for="empRecertify">📋 Recertification Type</label>
                                <input list="recertifyList" id="empRecertify" required placeholder="Select or type recertification type">
                                <datalist id="recertifyList"></datalist>
                            </div>
                        </div>
                    </div>

                    <!-- Date Information Section -->
                    <div class="form-section dates">
                        <div class="form-section-title">
                            <span>📅</span> Important Dates
                        </div>
                        <div class="form-grid">
                            <div class="form-group date">
                                <label for="empDohEmploy">📅 Date of Employment</label>
                                <input type="date" id="empDohEmploy" required>
                            </div>
                            <div class="form-group" style="grid-column: span 2;">
                                <label for="expireDateMode">⚙️ Expire Date Calculation Mode</label>
                                <select id="expireDateMode" onchange="toggleExpireDateMode()">
                                    <option value="manual">📝 Manual Date Selection</option>
                                    <option value="auto-4m">🔄 Auto Calculate - 4 Months Forward</option>
                                    <option value="auto-6m">🔄 Auto Calculate - 6 Months Forward</option>
                                    <option value="auto-2y">🔄 Auto Calculate - 2 Years Forward</option>
                                </select>
                            </div>
                            <div class="form-group date" id="manualExpireGroup">
                                <label for="empExpire">📅 Certification Expire Date</label>
                                <input type="date" id="empExpire" required>
                            </div>
                            <div class="form-group date" id="autoExpireGroup" style="display: none;">
                                <label for="empStartDate">📅 Certification Start Date</label>
                                <input type="date" id="empStartDate" onchange="calculateExpireDate()">
                                <div id="calculatedExpire" style="margin-top: 0.75rem; padding: 1rem; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 8px; font-size: 0.9rem; color: #0369a1; display: none; border-left: 4px solid #0ea5e9;">
                                    <strong>✅ Calculated Expire Date: </strong><span id="calculatedExpireDate"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Update Recertification Type Section (Only for Edit Mode) -->
                    <div id="recertificationUpdateSection" style="display: none; margin-top: 1.25rem; padding: 1rem; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 12px; border-left: 4px solid #0ea5e9;">
                        <div style="margin-bottom: 1rem;">
                            <h4 style="margin: 0 0 0.5rem 0; color: #0369a1; font-size: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                                🔄 Update Recertification Type
                            </h4>
                            <p style="margin: 0; font-size: 0.85rem; color: #0369a1; line-height: 1.4;">
                                Quick update recertification type and automatically calculate new expire date
                            </p>
                        </div>
                        
                        <!-- Start Date Selection -->
                        <div style="margin-bottom: 1rem; padding: 0.75rem; background: rgba(255, 255, 255, 0.6); border-radius: 8px; border: 1px solid rgba(14, 165, 233, 0.2);">
                            <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <input type="radio" id="startFromToday" name="startDateOption" value="today" checked onchange="updateStartDateOption()">
                                    <label for="startFromToday" style="font-size: 0.85rem; color: #0369a1; font-weight: 500; margin: 0;">📅 Start from Today</label>
                                </div>
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <input type="radio" id="startFromCustom" name="startDateOption" value="custom" onchange="updateStartDateOption()">
                                    <label for="startFromCustom" style="font-size: 0.85rem; color: #0369a1; font-weight: 500; margin: 0;">🗓️ Custom Start Date</label>
                                </div>
                                <div id="customStartDateGroup" style="display: none; margin-left: 1rem;">
                                    <input type="date" id="customStartDate" style="padding: 0.4rem; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.8rem;" onchange="updateRecertificationButtons()">
                                </div>
                            </div>
                            <div id="startDateDisplay" style="margin-top: 0.5rem; font-size: 0.8rem; color: #0369a1; font-weight: 500;">
                                Start Date: Today
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.75rem;">
                            <button type="button" class="btn" onclick="updateRecertificationType('AUTO', 6)" 
                                    style="padding: 0.75rem 1rem; font-size: 0.85rem; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; border-radius: 8px; display: flex; flex-direction: column; align-items: center; gap: 0.25rem;">
                                <span style="font-weight: 600;">🔴 Update AUTO</span>
                                <span id="autoButtonText" style="font-size: 0.75rem; opacity: 0.9;">+6 months from today</span>
                            </button>
                            <button type="button" class="btn" onclick="updateRecertificationType('YEAR', 6)" 
                                    style="padding: 0.75rem 1rem; font-size: 0.85rem; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: white; border-radius: 8px; display: flex; flex-direction: column; align-items: center; gap: 0.25rem;">
                                <span style="font-weight: 600;">🔵 Update YEAR</span>
                                <span id="yearButtonText" style="font-size: 0.75rem; opacity: 0.9;">+6 months from today</span>
                            </button>
                            <button type="button" class="btn" onclick="updateRecertificationType('SECURE', 24)" 
                                    style="padding: 0.75rem 1rem; font-size: 0.85rem; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; border-radius: 8px; display: flex; flex-direction: column; align-items: center; gap: 0.25rem;">
                                <span style="font-weight: 600;">🟡 Update SECURE</span>
                                <span id="secureButtonText" style="font-size: 0.75rem; opacity: 0.9;">+2 years from today</span>
                            </button>
                        </div>
                        <div id="recertificationPreview" style="margin-top: 1rem; padding: 0.75rem; background: rgba(255, 255, 255, 0.7); border-radius: 8px; font-size: 0.85rem; display: none;">
                            <div style="font-weight: 600; color: #0369a1; margin-bottom: 0.25rem;">Preview Changes:</div>
                            <div id="recertificationPreviewContent"></div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid #e2e8f0; display: flex; gap: 0.75rem; justify-content: space-between;">
                        <button type="button" class="btn" onclick="clearEmployeeForm()" style="padding: 0.6rem 1.5rem; font-size: 0.9rem; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                            🗑️ Clear All
                        </button>
                        <div style="display: flex; gap: 0.75rem;">
                            <button type="button" class="btn btn-secondary" onclick="closeEmployeeModal()" style="padding: 0.6rem 1.5rem; font-size: 0.9rem;">
                                ❌ Cancel
                            </button>
                            <button type="submit" class="btn" style="padding: 0.6rem 1.5rem; font-size: 0.9rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                                <span id="employeeFormSpinner" class="loading" style="display: none;"></span>
                                💾 Save Employee
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Employee Edit History Modal -->
    <div id="employeeHistoryModal" class="modal">
        <div class="modal-content">
            <div class="emp-hist-topbar">
                <div class="emp-hist-head">
                    <div id="empHistAvatarWrap"></div>
                    <div style="min-width: 0;">
                        <h3 class="emp-hist-title">
                            <span>🕘 ประวัติการแก้ไขข้อมูล</span>
                            <span id="empHistBadgeCount" class="ce-modal-badge recert">0 รายการ</span>
                        </h3>
                        <div id="empHistSub" class="emp-hist-sub">-</div>
                    </div>
                </div>
                <button type="button" class="ce-modal-close" onclick="closeEmployeeEditHistoryModal()" aria-label="Close">&times;</button>
            </div>
            <div class="emp-hist-body">
                <div class="emp-hist-toolbar">
                    <div class="emp-hist-tabs">
                        <button type="button" class="emp-hist-tab active" data-emp-hist-filter="all">ทั้งหมด</button>
                        <button type="button" class="emp-hist-tab" data-emp-hist-filter="edit">เฉพาะการแก้ไข (Edit)</button>
                    </div>
                    <div id="empHistSummary" class="emp-hist-summary"></div>
                </div>
                <div id="empHistList" class="emp-hist-list"></div>
            </div>
            <div class="emp-hist-footer">
                <button type="button" class="company-action-btn primary" onclick="closeEmployeeEditHistoryModal()">← กลับไปหน้าแก้ไข</button>
            </div>
        </div>
    </div>

    <!-- All Employees Edit History Modal -->
    <div id="allEditHistoryModal" class="modal">
        <div class="modal-content">
            <div class="emp-hist-topbar">
                <div class="emp-hist-head">
                    <div class="emp-hist-avatar-fb" aria-hidden="true">🕘</div>
                    <div style="min-width: 0;">
                        <h3 class="emp-hist-title">
                            <span>ประวัติการแก้ไขพนักงานทั้งหมด</span>
                            <span id="allHistBadgeCount" class="ce-modal-badge recert">0 รายการ</span>
                        </h3>
                        <div class="emp-hist-sub">กรองตาม Supervisor, Expire Year, Expire Month, Line และ Site (เลือกได้หลายรายการ)</div>
                    </div>
                </div>
                <button type="button" class="ce-modal-close" onclick="closeAllEditHistoryModal()" aria-label="Close">&times;</button>
            </div>
            <div class="all-hist-filters">
                <div class="all-hist-filter-grid">
                    <div class="all-hist-filter-group">
                        <label>Supervisor</label>
                        <select id="allHistSupervisorFilter" multiple style="display: none;"></select>
                        <div class="multi-dropdown" data-multi-id="allHistSupervisorFilter" data-placeholder="All Supervisors" data-searchable="true">
                            <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                <span class="multi-dropdown-label">All Supervisors</span>
                                <span class="multi-dropdown-arrow">&#9662;</span>
                            </button>
                            <div class="multi-dropdown-menu">
                                <div class="multi-dropdown-search-wrap">
                                    <input type="text" class="multi-dropdown-search" placeholder="Search supervisor...">
                                </div>
                                <div class="multi-dropdown-actions">
                                    <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                    <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                </div>
                                <div class="multi-dropdown-list"></div>
                            </div>
                        </div>
                    </div>
                    <div class="all-hist-filter-group">
                        <label>Expire Year</label>
                        <select id="allHistExpireYearFilter" multiple style="display: none;"></select>
                        <div class="multi-dropdown" data-multi-id="allHistExpireYearFilter" data-placeholder="All Years">
                            <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                <span class="multi-dropdown-label">All Years</span>
                                <span class="multi-dropdown-arrow">&#9662;</span>
                            </button>
                            <div class="multi-dropdown-menu">
                                <div class="multi-dropdown-actions">
                                    <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                    <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                </div>
                                <div class="multi-dropdown-list"></div>
                            </div>
                        </div>
                    </div>
                    <div class="all-hist-filter-group">
                        <label>Expire Month</label>
                        <select id="allHistExpireMonthFilter" multiple style="display: none;">
                            <option value="1">Jan</option>
                            <option value="2">Feb</option>
                            <option value="3">Mar</option>
                            <option value="4">Apr</option>
                            <option value="5">May</option>
                            <option value="6">Jun</option>
                            <option value="7">Jul</option>
                            <option value="8">Aug</option>
                            <option value="9">Sep</option>
                            <option value="10">Oct</option>
                            <option value="11">Nov</option>
                            <option value="12">Dec</option>
                        </select>
                        <div class="multi-dropdown" data-multi-id="allHistExpireMonthFilter" data-placeholder="All Months">
                            <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                <span class="multi-dropdown-label">All Months</span>
                                <span class="multi-dropdown-arrow">&#9662;</span>
                            </button>
                            <div class="multi-dropdown-menu">
                                <div class="multi-dropdown-actions">
                                    <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                    <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                </div>
                                <div class="multi-dropdown-list"></div>
                            </div>
                        </div>
                    </div>
                    <div class="all-hist-filter-group">
                        <label>Line</label>
                        <select id="allHistLineFilter" multiple style="display: none;"></select>
                        <div class="multi-dropdown" data-multi-id="allHistLineFilter" data-placeholder="All Lines" data-searchable="true">
                            <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                <span class="multi-dropdown-label">All Lines</span>
                                <span class="multi-dropdown-arrow">&#9662;</span>
                            </button>
                            <div class="multi-dropdown-menu">
                                <div class="multi-dropdown-search-wrap">
                                    <input type="text" class="multi-dropdown-search" placeholder="Search line...">
                                </div>
                                <div class="multi-dropdown-actions">
                                    <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                    <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                </div>
                                <div class="multi-dropdown-list"></div>
                            </div>
                        </div>
                    </div>
                    <div class="all-hist-filter-group">
                        <label>Site</label>
                        <select id="allHistSiteFilter" multiple style="display: none;"></select>
                        <div class="multi-dropdown" data-multi-id="allHistSiteFilter" data-placeholder="All Sites">
                            <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                <span class="multi-dropdown-label">All Sites</span>
                                <span class="multi-dropdown-arrow">&#9662;</span>
                            </button>
                            <div class="multi-dropdown-menu">
                                <div class="multi-dropdown-actions">
                                    <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                    <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                </div>
                                <div class="multi-dropdown-list"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="all-hist-toolbar-row">
                    <div class="all-hist-search-wrap">
                        <input type="text" id="allHistSearch" class="all-hist-search" placeholder="ค้นหา E/N, ชื่อพนักงาน, หรือชื่อผู้แก้ไข..." autocomplete="off">
                    </div>
                    <div class="all-hist-actions-right">
                        <div class="emp-hist-tabs">
                            <button type="button" class="emp-hist-tab active" data-all-hist-filter="edit">เฉพาะการแก้ไข (Edit)</button>
                            <button type="button" class="emp-hist-tab" data-all-hist-filter="all">ทั้งหมด</button>
                        </div>
                        <button type="button" id="allHistClearBtn" class="all-hist-clear-btn">ล้างตัวกรอง</button>
                    </div>
                </div>
            </div>
            <div class="all-hist-body">
                <div id="allHistSummaryBar" class="all-hist-summary-bar"></div>
                <div id="allHistList" class="emp-hist-list"></div>
            </div>
            <div class="emp-hist-footer">
                <div id="allHistPagination" class="all-hist-pagination"></div>
                <button type="button" class="company-action-btn" onclick="closeAllEditHistoryModal()">ปิด</button>
            </div>
        </div>
    </div>

    <!-- Pending Expire Date Update Modal -->
    <div id="pendingExpireModal" class="modal">
        <div class="modal-content">
            <div class="emp-hist-topbar">
                <div class="emp-hist-head">
                    <div class="emp-hist-avatar-fb" aria-hidden="true" style="background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%); color: #fff;">✓</div>
                    <div style="min-width: 0;">
                        <h3 class="emp-hist-title">
                            <span>พนักงานที่สอบผ่านครบ · รออัปเดตวันหมดอายุ</span>
                            <span id="pendingExpireModalBadge" class="ce-modal-badge recert">0 คน</span>
                        </h3>
                        <div class="emp-hist-sub">แสดงพนักงานที่ผลสอบรอบล่าสุดใน UTL e-Learning ผ่านครบ 100% และยังไม่ได้อัปเดต Expire Date (เมื่ออัปเดตแล้วรายชื่อจะหายไปอัตโนมัติ)</div>
                    </div>
                </div>
                <button type="button" class="ce-modal-close" onclick="closePendingExpireModal()" aria-label="Close">&times;</button>
            </div>
            <div class="all-hist-filters">
                <div class="all-hist-filter-grid">
                    <div class="all-hist-filter-group">
                        <label>Supervisor</label>
                        <select id="pendingExpireSupervisorFilter" multiple style="display: none;"></select>
                        <div class="multi-dropdown" data-multi-id="pendingExpireSupervisorFilter" data-placeholder="All Supervisors" data-searchable="true">
                            <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                <span class="multi-dropdown-label">All Supervisors</span>
                                <span class="multi-dropdown-arrow">&#9662;</span>
                            </button>
                            <div class="multi-dropdown-menu">
                                <div class="multi-dropdown-search-wrap">
                                    <input type="text" class="multi-dropdown-search" placeholder="Search supervisor...">
                                </div>
                                <div class="multi-dropdown-actions">
                                    <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                    <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                </div>
                                <div class="multi-dropdown-list"></div>
                            </div>
                        </div>
                    </div>
                    <div class="all-hist-filter-group">
                        <label>Expire Year</label>
                        <select id="pendingExpireExpireYearFilter" multiple style="display: none;"></select>
                        <div class="multi-dropdown" data-multi-id="pendingExpireExpireYearFilter" data-placeholder="All Years">
                            <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                <span class="multi-dropdown-label">All Years</span>
                                <span class="multi-dropdown-arrow">&#9662;</span>
                            </button>
                            <div class="multi-dropdown-menu">
                                <div class="multi-dropdown-actions">
                                    <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                    <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                </div>
                                <div class="multi-dropdown-list"></div>
                            </div>
                        </div>
                    </div>
                    <div class="all-hist-filter-group">
                        <label>Expire Month</label>
                        <select id="pendingExpireExpireMonthFilter" multiple style="display: none;">
                            <option value="1">Jan</option>
                            <option value="2">Feb</option>
                            <option value="3">Mar</option>
                            <option value="4">Apr</option>
                            <option value="5">May</option>
                            <option value="6">Jun</option>
                            <option value="7">Jul</option>
                            <option value="8">Aug</option>
                            <option value="9">Sep</option>
                            <option value="10">Oct</option>
                            <option value="11">Nov</option>
                            <option value="12">Dec</option>
                        </select>
                        <div class="multi-dropdown" data-multi-id="pendingExpireExpireMonthFilter" data-placeholder="All Months">
                            <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                <span class="multi-dropdown-label">All Months</span>
                                <span class="multi-dropdown-arrow">&#9662;</span>
                            </button>
                            <div class="multi-dropdown-menu">
                                <div class="multi-dropdown-actions">
                                    <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                    <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                </div>
                                <div class="multi-dropdown-list"></div>
                            </div>
                        </div>
                    </div>
                    <div class="all-hist-filter-group">
                        <label>Line</label>
                        <select id="pendingExpireLineFilter" multiple style="display: none;"></select>
                        <div class="multi-dropdown" data-multi-id="pendingExpireLineFilter" data-placeholder="All Lines" data-searchable="true">
                            <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                <span class="multi-dropdown-label">All Lines</span>
                                <span class="multi-dropdown-arrow">&#9662;</span>
                            </button>
                            <div class="multi-dropdown-menu">
                                <div class="multi-dropdown-search-wrap">
                                    <input type="text" class="multi-dropdown-search" placeholder="Search line...">
                                </div>
                                <div class="multi-dropdown-actions">
                                    <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                    <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                </div>
                                <div class="multi-dropdown-list"></div>
                            </div>
                        </div>
                    </div>
                    <div class="all-hist-filter-group">
                        <label>Site</label>
                        <select id="pendingExpireSiteFilter" multiple style="display: none;"></select>
                        <div class="multi-dropdown" data-multi-id="pendingExpireSiteFilter" data-placeholder="All Sites">
                            <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                <span class="multi-dropdown-label">All Sites</span>
                                <span class="multi-dropdown-arrow">&#9662;</span>
                            </button>
                            <div class="multi-dropdown-menu">
                                <div class="multi-dropdown-actions">
                                    <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                    <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                </div>
                                <div class="multi-dropdown-list"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="all-hist-toolbar-row">
                    <div class="all-hist-search-wrap">
                        <input type="text" id="pendingExpireSearchInput" class="all-hist-search" placeholder="ค้นหา EN, ชื่อพนักงาน, Supervisor, Line, Site หรือประเภท Certify..." oninput="onPendingExpireSearchInput(this.value)" autocomplete="off">
                    </div>
                    <div class="all-hist-actions-right">
                        <button type="button" id="pendingExpireRefreshBtn" class="btn btn-secondary btn-sm" onclick="refreshPendingExpireList()">↻ รีเฟรช</button>
                        <button type="button" id="pendingExpireClearBtn" class="all-hist-clear-btn" onclick="clearPendingExpireFilters()">ล้างตัวกรอง</button>
                    </div>
                </div>
            </div>
            <div class="pending-expire-body">
                <div id="pendingExpireSummaryText" class="all-hist-summary-bar"></div>
                <div id="pendingExpireListWrap"></div>
            </div>
            <div class="emp-hist-footer" style="justify-content: flex-end;">
                <button type="button" class="company-action-btn" onclick="closePendingExpireModal()">ปิด</button>
            </div>
        </div>
    </div>

    <!-- User Modal -->
    <div id="userModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="userModalTitle" class="modal-title">Add User</h3>
                <button class="close-btn" onclick="closeUserModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="userForm">
                    <div class="form-section">
                        <div class="form-section-title">
                            <span>👤</span> Account Information
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="newUsername">👤 Username (E/N)</label>
                                <input type="text" id="newUsername" required placeholder="Enter E/N or username">
                                <div id="userEnLookupStatus" style="display: none; margin-top: 0.45rem; padding: 0.52rem 0.72rem; border-radius: 8px; font-size: 0.76rem; line-height: 1.4;"></div>
                            </div>
                            <div class="form-group">
                                <label for="newPassword">🔒 Password</label>
                                <input type="password" id="newPassword" required placeholder="Enter password">
                            </div>
                            <div class="form-group">
                                <label for="confirmPassword">🔒 Confirm Password</label>
                                <input type="password" id="confirmPassword" required placeholder="Confirm password">
                                <div id="passwordMatch" style="margin-top: 0.5rem; font-size: 0.8rem; display: none;"></div>
                            </div>
                            <div class="form-group">
                                <label for="newRole">🎭 Role</label>
                                <select id="newRole" required>
                                    <option value="">Select role</option>
                                    <option value="viewer">👁️ Viewer - View only access</option>
                                    <option value="user">👤 User - Standard user access</option>
                                    <option value="editor">✏️ Editor - Can add/edit data</option>
                                    <option value="admin">👑 Admin - Full access</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title">
                            <span>📝</span> Personal Information
                        </div>
                        <div class="form-grid">
                            <div class="form-group" style="grid-column: span 2;">
                                <label for="fullName">👤 Full Name</label>
                                <input type="text" id="fullName" required placeholder="Enter first name and last name">
                            </div>
                            <div class="form-group" style="grid-column: span 2;">
                                <label for="profilePicture">📷 Profile Picture (URL หรือ อัปโหลดรูปภาพ)</label>
                                <input type="text" id="profilePicture" placeholder="วาง URL รูปภาพ หรืออัปโหลดไฟล์ด้านล่าง (ไม่บังคับ)">
                                <div id="profileDropzone" class="upic-dropzone">
                                    <input type="file" id="profilePictureFile" accept="image/png,image/jpeg,image/gif,image/webp" style="display: none;">
                                    <button type="button" id="profileUploadBtn" class="upic-upload-btn">
                                        <span>📁</span> อัปโหลดรูปภาพ
                                    </button>
                                    <span id="profileDropHint" class="upic-drop-hint">ลากไฟล์มาวางได้ · รองรับ PNG, JPG, GIF, WebP</span>
                                </div>
                                <div id="profilePreview" class="upic-editor-panel">
                                    <div class="upic-editor-grid">
                                        <div class="upic-stage-wrap">
                                            <div class="upic-stage-ring">
                                                <canvas id="profileCropCanvas" width="256" height="256" class="upic-canvas"></canvas>
                                                <img id="previewProfileImage" referrerpolicy="no-referrer" src="" alt="Profile Preview" class="upic-fallback-img">
                                            </div>
                                            <div id="profileStageTip" class="upic-stage-tip">ลากภาพเพื่อจัดตำแหน่ง · เลื่อนเมาส์เพื่อซูม</div>
                                        </div>
                                        <div class="upic-controls">
                                            <div id="profileResizeControls" style="display: flex; flex-direction: column; gap: 0.72rem;">
                                                <div class="upic-ctrl-block">
                                                    <div class="upic-ctrl-head">
                                                        <span>🔍 ปรับขนาด / ซูมภาพ</span>
                                                        <span id="profileZoomValue" class="upic-badge">100%</span>
                                                    </div>
                                                    <div class="upic-zoom-row">
                                                        <button type="button" id="profileZoomOutBtn" class="upic-step-btn" title="ลดขนาด">−</button>
                                                        <input type="range" id="profileZoomRange" class="upic-zoom-slider" min="50" max="300" step="1" value="100">
                                                        <button type="button" id="profileZoomInBtn" class="upic-step-btn" title="ขยายขนาด">+</button>
                                                    </div>
                                                </div>
                                                <div class="upic-ctrl-block">
                                                    <div class="upic-ctrl-head">
                                                        <span>📐 ขนาดภาพที่บันทึก</span>
                                                        <span id="profileOutputMeta" class="upic-badge">256×256 px</span>
                                                    </div>
                                                    <select id="profileOutputSize" class="upic-size-select">
                                                        <option value="160">160 × 160 px (ขนาดเล็ก / โหลดเร็ว)</option>
                                                        <option value="256" selected>256 × 256 px (มาตรฐาน · แนะนำ)</option>
                                                        <option value="384">384 × 384 px (คมชัดสูง)</option>
                                                        <option value="512">512 × 512 px (ความละเอียดสูงสุด)</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div id="profileCorsNote" class="upic-cors-note">
                                                รูปจาก URL ภายนอกไม่สามารถครอป/ปรับขนาดได้โดยตรง — หากต้องการปรับขนาดให้กดอัปโหลดไฟล์จากเครื่อง
                                            </div>
                                            <div class="upic-actions-row">
                                                <button type="button" id="profileRotateBtn" class="upic-mini-btn">↻ หมุน 90°</button>
                                                <button type="button" id="profileResetBtn" class="upic-mini-btn">↺ รีเซ็ต</button>
                                                <button type="button" id="profileRemoveBtn" class="upic-mini-btn is-danger">🗑️ ลบรูป</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; gap: 1rem; justify-content: flex-end;">
                        <button type="button" class="btn btn-secondary" onclick="closeUserModal()" style="padding: 0.75rem 1.5rem;">
                            ❌ Cancel
                        </button>
                        <button type="submit" class="btn" style="padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                            <span id="userFormSpinner" class="loading" style="display: none;"></span>
                            💾 Save User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Company Employee Detail Modal (Split Card matching ref #2) -->
    <div id="companyEmpModal" class="modal">
        <div class="modal-content">
            <div class="ce-modal-topbar">
                <div class="ce-modal-title-wrap">
                    <h3 id="ceModalTitle" class="ce-modal-title">Employee Details</h3>
                    <span id="ceModalRecertBadge" class="ce-modal-badge recert" style="display: none;">✓ อยู่ในระบบ Recertify</span>
                </div>
                <div class="ce-sublist-topbar-actions">
                    <button type="button" id="ceModalBackBtn" class="ce-sublist-back-btn" style="display: none;">← ย้อนกลับ</button>
                    <button type="button" class="ce-modal-close" onclick="closeCompanyEmpModal()" aria-label="Close">&times;</button>
                </div>
            </div>
            <div class="ce-modal-split">
                <div class="ce-modal-photo-pane">
                    <div id="ceModalAvatarWrap" style="width: 100%;"></div>
                </div>
                <div class="ce-detail-table-wrap">
                    <table class="ce-detail-table">
                        <tbody>
                            <tr><th>E/N</th><td id="ceModalEn">-</td></tr>
                            <tr><th>Eng Name</th><td id="ceModalName">-</td></tr>
                            <tr><th>Thai Name</th><td id="ceModalThai">-</td></tr>
                            <tr><th>Group</th><td id="ceModalGroup">-</td></tr>
                            <tr><th>Position</th><td id="ceModalPosition">-</td></tr>
                            <tr><th>Supervisor</th><td id="ceModalSupervisor">-</td></tr>
                            <tr id="ceModalSubRow" style="display: none;"><th>ลูกน้องกำกับดูแล</th><td id="ceModalSubCell">-</td></tr>
                            <tr><th>Employ Date</th><td id="ceModalDoh">-</td></tr>
                            <tr><th>Working</th><td id="ceModalTenure">-</td></tr>
                            <tr><th>Age (อายุ)</th><td id="ceModalAge">-</td></tr>
                            <tr><th>Dept</th><td id="ceModalDept">-</td></tr>
                            <tr class="ce-cert-section-row"><th colspan="2">🛡️ ข้อมูลจากระบบ <span data-cs2-main-title="1"><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></span></th></tr>
                            <tr><th>Certify</th><td id="ceModalCertify">-</td></tr>
                            <tr><th>Expire Date</th><td id="ceModalExpireDate">-</td></tr>
                            <tr><th>Days Left</th><td id="ceModalDaysLeft">-</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="ce-modal-footer">
                <button type="button" id="ceModalCopyBtn" class="company-action-btn">📋 คัดลอก E/N</button>
                <button type="button" id="ceModalAddRecertBtn" class="company-action-btn" style="border-color: #10b981; color: #047857;">➕ เพิ่มเข้า Recertify</button>
                <button type="button" id="ceModalRecertBtn" class="company-action-btn primary">🔍 เช็คในระบบ Recertify</button>
            </div>
        </div>
    </div>

    <!-- Company Multi-Cert List Modal (+1 / +N) -->
    <div id="ceCertListModal" class="modal">
        <div class="modal-content">
            <div class="ce-certlist-topbar">
                <div class="ce-certlist-head">
                    <div id="ceCertListAvatarWrap"></div>
                    <div style="min-width: 0;">
                        <h3 class="ce-certlist-title">
                            <span>🛡️ รายการ Certify ทั้งหมด</span>
                            <span id="ceCertListCountBadge" class="ce-modal-badge recert">0 รายการ</span>
                        </h3>
                        <div id="ceCertListSub" class="ce-certlist-sub">-</div>
                    </div>
                </div>
                <button type="button" class="ce-modal-close" onclick="closeCeCertListModal()" aria-label="Close">&times;</button>
            </div>
            <div class="ce-certlist-body">
                <div class="ce-certlist-stats">
                    <div class="ce-certlist-stat st-active">
                        <span class="ce-certlist-stat-label">✅ Active</span>
                        <span id="ceCertListActive" class="ce-certlist-stat-val">0</span>
                    </div>
                    <div class="ce-certlist-stat st-warn">
                        <span class="ce-certlist-stat-label">⏳ Expiring Soon</span>
                        <span id="ceCertListWarn" class="ce-certlist-stat-val">0</span>
                    </div>
                    <div class="ce-certlist-stat st-expired">
                        <span class="ce-certlist-stat-label">⚠️ Expired</span>
                        <span id="ceCertListExpired" class="ce-certlist-stat-val">0</span>
                    </div>
                </div>
                <div class="ce-certlist-table-wrap">
                    <table class="ce-certlist-table">
                        <thead>
                            <tr>
                                <th style="width: 44px;">#</th>
                                <th>Certify</th>
                                <th>Site</th>
                                <th>Line</th>
                                <th>Expire Date</th>
                                <th>Days Left</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="ceCertListBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="ce-certlist-footer">
                <button type="button" id="ceCertListDetailBtn" class="company-action-btn">👤 ดูข้อมูลพนักงาน</button>
                <button type="button" id="ceCertListRecertBtn" class="company-action-btn primary">🔍 เช็คในระบบ Recertify</button>
                <button type="button" class="company-action-btn" onclick="closeCeCertListModal()">ปิด</button>
            </div>
        </div>
    </div>

    <!-- Company Subordinates List Modal -->
    <div id="ceSubListModal" class="modal">
        <div class="modal-content">
            <div class="ce-sublist-topbar">
                <div class="ce-certlist-head">
                    <div id="ceSubListAvatarWrap"></div>
                    <div style="min-width: 0;">
                        <h3 class="ce-certlist-title">
                            <span>👥 รายชื่อลูกน้องกำกับดูแล</span>
                            <span id="ceSubListCountBadge" class="ce-modal-badge recert">0 คน</span>
                        </h3>
                        <div id="ceSubListSub" class="ce-certlist-sub">-</div>
                    </div>
                </div>
                <div class="ce-sublist-topbar-actions">
                    <button type="button" id="ceSubListBackBtn" class="ce-sublist-back-btn" style="display: none;">← ย้อนกลับ</button>
                    <button type="button" class="ce-modal-close" onclick="closeCeSubListModal()" aria-label="Close">&times;</button>
                </div>
            </div>
            <div class="ce-sublist-body">
                <div id="ceSubListBreadcrumb" class="ce-sublist-breadcrumb" style="display: none;"></div>
                <div class="ce-sublist-stats">
                    <div class="ce-sublist-stat st-total">
                        <span class="ce-sublist-stat-label">👥 ลูกน้องทั้งหมด</span>
                        <span id="ceSubListTotal" class="ce-sublist-stat-val">0</span>
                    </div>
                    <div class="ce-sublist-stat st-cert">
                        <span class="ce-sublist-stat-label">✅ มีในระบบ CS 2.0</span>
                        <span id="ceSubListCert" class="ce-sublist-stat-val">0</span>
                    </div>
                    <div class="ce-sublist-stat st-alert">
                        <span class="ce-sublist-stat-label">⚠️ ใกล้หมดอายุ / หมดอายุ</span>
                        <span id="ceSubListAlert" class="ce-sublist-stat-val">0</span>
                    </div>
                </div>
                <div class="ce-sublist-search-row">
                    <input type="text" id="ceSubListSearch" class="ce-sublist-search" placeholder="ค้นหา E/N, ชื่อ, ตำแหน่ง, แผนก หรือ Certify..." autocomplete="off">
                </div>
                <div class="ce-sublist-table-wrap">
                    <table class="ce-sublist-table">
                        <thead>
                            <tr>
                                <th style="width: 40px;">No.</th>
                                <th style="width: 48px;">Pic</th>
                                <th>E/N</th>
                                <th>Name</th>
                                <th>Group</th>
                                <th>Position</th>
                                <th>Dept</th>
                                <th>Working</th>
                                <th>Certify</th>
                                <th>Expire Date</th>
                                <th>Days Left</th>
                            </tr>
                        </thead>
                        <tbody id="ceSubListBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="ce-sublist-footer">
                <span id="ceSubListSupTags" class="ce-sublist-footer-hint"></span>
                <button type="button" id="ceSubListDetailBtn" class="company-action-btn">👤 ดูข้อมูลหัวหน้า</button>
                <button type="button" id="ceSubListFilterMainBtn" class="company-action-btn primary">🔍 แสดงในตารางหลัก</button>
                <button type="button" class="company-action-btn" onclick="closeCeSubListModal()">ปิด</button>
            </div>
        </div>
    </div>

    <!-- Photo Modal -->
    <div id="photoModal" class="photo-modal">
        <div class="photo-modal-content">
            <button class="photo-close" onclick="closePhotoModal()">&times;</button>
            <img id="photoModalImage" referrerpolicy="no-referrer" src="" alt="">
            <div class="employee-info">
                <h3 id="photoModalName"></h3>
                <p id="photoModalDetails"></p>
            </div>
        </div>
    </div>

    <!-- Delete Logs Modal -->
    <div id="deleteLogsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">🗑️ Delete Activity Logs</h3>
                <button class="close-btn" onclick="closeDeleteLogsModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-section">
                    <div class="form-section-title">
                        <span>📅</span> Select Time Period to Delete
                    </div>
                    <div class="delete-mode-tabs" role="tablist" aria-label="Delete log period mode">
                        <button type="button" class="delete-mode-btn active" data-delete-mode="month">📆 รายเดือน</button>
                        <button type="button" class="delete-mode-btn" data-delete-mode="week">🗓️ รายอาทิตย์</button>
                        <button type="button" class="delete-mode-btn" data-delete-mode="day">📌 รายวัน</button>
                        <button type="button" class="delete-mode-btn" data-delete-mode="range">📅 กำหนดวันที่</button>
                    </div>

                    <div id="deleteLogsMonthGroup" class="form-grid">
                        <div class="form-group">
                            <label for="deleteLogsYear">🗓️ Year</label>
                            <select id="deleteLogsYear">
                                <option value="">Select Year</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="deleteLogsMonth">📆 Month</label>
                            <select id="deleteLogsMonth">
                                <option value="">Select Month</option>
                                <option value="1">January</option>
                                <option value="2">February</option>
                                <option value="3">March</option>
                                <option value="4">April</option>
                                <option value="5">May</option>
                                <option value="6">June</option>
                                <option value="7">July</option>
                                <option value="8">August</option>
                                <option value="9">September</option>
                                <option value="10">October</option>
                                <option value="11">November</option>
                                <option value="12">December</option>
                            </select>
                        </div>
                    </div>

                    <div id="deleteLogsWeekGroup" class="form-grid" style="display: none;">
                        <div class="form-group" style="grid-column: 1 / -1;">
                            <label for="deleteLogsWeekDate">🗓️ เลือกวันที่ในสัปดาห์ที่ต้องการลบ (จันทร์–อาทิตย์)</label>
                            <input type="date" id="deleteLogsWeekDate">
                            <small id="deleteLogsWeekHint" style="color: #64748b; margin-top: 0.35rem; display: block;">ระบบจะคำนวณช่วงวันจันทร์ถึงอาทิตย์ของวันที่เลือกให้อัตโนมัติ</small>
                        </div>
                    </div>

                    <div id="deleteLogsDayGroup" class="form-grid" style="display: none;">
                        <div class="form-group" style="grid-column: 1 / -1;">
                            <label for="deleteLogsDayDate">📌 เลือกวันที่ต้องการลบ</label>
                            <input type="date" id="deleteLogsDayDate">
                        </div>
                    </div>

                    <div id="deleteLogsRangeGroup" class="form-grid" style="display: none;">
                        <div class="form-group">
                            <label for="deleteLogsDateFrom">📅 จากวันที่ (From)</label>
                            <input type="date" id="deleteLogsDateFrom">
                        </div>
                        <div class="form-group">
                            <label for="deleteLogsDateTo">📅 ถึงวันที่ (To)</label>
                            <input type="date" id="deleteLogsDateTo">
                        </div>
                    </div>

                    <div id="deleteLogsPreview" style="margin-top: 1rem; padding: 1rem; background: #fef3c7; border-radius: 8px; border-left: 4px solid #f59e0b; display: none;">
                        <div style="font-weight: 600; color: #92400e; margin-bottom: 0.5rem;">⚠️ Preview of logs to be deleted:</div>
                        <div id="deleteLogsCount" style="color: #92400e;"></div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeDeleteLogsModal()" style="padding: 0.75rem 2rem;">
                        ❌ Cancel
                    </button>
                    <button type="button" id="confirmDeleteLogsBtn" class="btn btn-danger" onclick="confirmDeleteLogs()" style="padding: 0.75rem 2rem;" disabled>
                        <span id="deleteLogsSpinner" class="loading" style="display: none;"></span>
                        🗑️ Delete Logs
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Site Alert Details Modal -->
    <div id="siteAlertModal" class="modal" role="dialog" aria-modal="true" aria-labelledby="siteAlertModalTitle">
        <div class="modal-content">
            <div class="modal-header">
                <div class="sa-header-left">
                    <div id="siteAlertHeaderEmblem" class="sa-header-emblem tone-danger" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    </div>
                    <div class="sa-header-copy">
                        <h3 id="siteAlertModalTitle" class="modal-title">Certification Details</h3>
                        <p id="siteAlertModalSubtitle" class="sa-header-subtitle"></p>
                    </div>
                </div>
                <button type="button" class="sa-close-btn" onclick="closeSiteAlertModal()" aria-label="ปิดหน้าต่าง">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body">
                <div id="siteAlertSummary"></div>
                
                <div class="table-container sa-table-wrap">
                    <table class="table sa-table">
                        <thead>
                            <tr>
                                <th class="col-center" style="width: 56px;">Photo</th>
                                <th class="col-center" style="width: 84px;">EN</th>
                                <th>Employee</th>
                                <th>Position</th>
                                <th>Supervisor</th>
                                <th>Line</th>
                                <th class="col-center" style="width: 86px;">Recertify</th>
                                <th class="col-center" style="width: 108px;">Expire Date</th>
                                <th class="col-right" style="width: 92px;">Days Left</th>
                                <th class="col-center" style="width: 112px;">Status</th>
                            </tr>
                        </thead>
                        <tbody id="siteAlertEmployeesTable"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modern Confirmation Modal -->
    <div id="confirmModal" class="confirm-modal">
        <div class="confirm-content">
            <div id="confirmIcon" class="confirm-icon primary">❓</div>
            <h3 id="confirmTitle" class="confirm-title">ยืนยันการดำเนินการ</h3>
            <p id="confirmMessage" class="confirm-message"></p>
            <div class="confirm-buttons">
                <button id="confirmCancel" class="confirm-btn confirm-btn-cancel">ยกเลิก</button>
                <button id="confirmOk" class="confirm-btn confirm-btn-primary">ตกลง</button>
            </div>
        </div>
    </div>
    <!-- Upload Logo Modal -->
    <div id="logoModal" class="modal" role="dialog" aria-modal="true" aria-labelledby="logoModalTitle">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h3 id="logoModalTitle" class="modal-title">Upload &amp; ปรับขนาดโลโก้ระบบ</h3>
                    <p class="logo-modal-subtitle">ลากปรับตำแหน่ง ย่อ/ขยาย และเลือกความละเอียดภาพได้ทันที</p>
                </div>
                <button class="sa-close-btn" type="button" onclick="closeLogoModal()" aria-label="ปิดหน้าต่าง">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="logo-stage-box">
                    <div id="logoCanvasFrame" class="logo-canvas-frame">
                        <canvas id="logoEditorCanvas" width="256" height="256"></canvas>
                        <img id="logoPreviewImg"
                             src="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>"
                             alt="Logo Preview"
                             referrerpolicy="no-referrer">
                    </div>
                    <div id="logoStageHint" class="logo-stage-hint">ลากภาพเพื่อจัดตำแหน่ง · เลื่อนลูกกลิ้งเมาส์เพื่อซูมเข้า/ออก</div>
                    <div id="logoFileInfo">ขนาดบันทึก 256×256 px · ซูม 100%</div>
                </div>

                <div id="logoEditorControls" class="logo-editor-controls">
                    <div>
                        <div class="logo-control-head">
                            <span class="logo-control-label">ย่อ / ขยายภาพในกรอบ (Zoom)</span>
                            <span id="logoZoomValue" class="logo-zoom-readout">100%</span>
                        </div>
                        <div class="logo-zoom-row">
                            <button type="button" id="logoZoomOutBtn" class="logo-step-btn" title="ย่อภาพ" aria-label="ย่อภาพ">−</button>
                            <input type="range" id="logoZoomRange" class="logo-zoom-slider" min="50" max="250" step="1" value="100">
                            <button type="button" id="logoZoomInBtn" class="logo-step-btn" title="ขยายภาพ" aria-label="ขยายภาพ">+</button>
                            <button type="button" id="logoResetTransformBtn" class="logo-center-btn" title="รีเซ็ตตำแหน่งและขนาดเป็นค่าเริ่มต้น">จัดกึ่งกลาง</button>
                        </div>
                    </div>

                    <div class="logo-bg-remove-box">
                        <div class="logo-toggle-row">
                            <label class="logo-check-label" for="logoRemoveBgCheck">
                                <input type="checkbox" id="logoRemoveBgCheck">
                                <span>ลบพื้นหลังอัตโนมัติ (โชว์เฉพาะรูปโลโก้)</span>
                            </label>
                            <label class="logo-check-label" for="logoClipCircleCheck">
                                <input type="checkbox" id="logoClipCircleCheck" checked>
                                <span>ตัดกรอบวงกลม (Favicon วงกลม)</span>
                            </label>
                        </div>
                        <div id="logoTolRow" class="logo-tol-row is-hidden">
                            <span class="logo-control-label" style="white-space: nowrap;">ความเข้มการลบพื้นหลัง</span>
                            <input type="range" id="logoBgTolRange" class="logo-zoom-slider" min="10" max="95" step="1" value="42">
                            <span id="logoBgTolValue" class="logo-zoom-readout">42</span>
                        </div>
                    </div>

                    <div class="logo-options-grid">
                        <div>
                            <div class="logo-control-head">
                                <span class="logo-control-label">ความละเอียดภาพ (px)</span>
                            </div>
                            <div class="logo-seg-group" id="logoSizeGroup" role="group" aria-label="เลือกความละเอียดภาพ">
                                <button type="button" class="logo-seg-btn" data-logo-size="128">128</button>
                                <button type="button" class="logo-seg-btn is-active" data-logo-size="256">256</button>
                                <button type="button" class="logo-seg-btn" data-logo-size="384">384</button>
                                <button type="button" class="logo-seg-btn" data-logo-size="512">512</button>
                            </div>
                        </div>
                        <div>
                            <div class="logo-control-head">
                                <span class="logo-control-label">พื้นหลังเมื่อย่อภาพ</span>
                            </div>
                            <div class="logo-seg-group" id="logoBgGroup" role="group" aria-label="เลือกสีพื้นหลัง">
                                <button type="button" class="logo-seg-btn is-active" data-logo-bg="transparent">โปร่งใส</button>
                                <button type="button" class="logo-seg-btn" data-logo-bg="#ffffff">ขาว</button>
                                <button type="button" class="logo-seg-btn" data-logo-bg="#0f172a">กรมท่า</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="logo-file-picker">
                    <label for="logoFileInput">เลือกไฟล์รูปภาพใหม่ (PNG, JPG, GIF, WebP)</label>
                    <input type="file" id="logoFileInput" accept="image/png,image/jpeg,image/gif,image/webp">
                </div>

                <div class="logo-modal-footer">
                    <button type="button" id="resetLogoBtn" class="btn btn-secondary btn-sm">↩ Reset Default</button>
                    <div style="display: flex; gap: 0.65rem;">
                        <button type="button" class="btn btn-secondary" onclick="closeLogoModal()">ยกเลิก</button>
                        <button type="button" id="saveLogoBtn" class="btn" disabled>💾 บันทึกโลโก้</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Site Titles Modal (Admin Only) -->
    <div id="siteTitlesModal"
         class="modal"
         data-main-title="<?php echo htmlspecialchars($site_titles['mainTitle'], ENT_QUOTES); ?>"
         data-main-subtitle="<?php echo htmlspecialchars($site_titles['mainSubtitle'], ENT_QUOTES); ?>"
         data-exam-title="<?php echo htmlspecialchars($site_titles['examTitle'], ENT_QUOTES); ?>"
         data-cleaner-title="<?php echo htmlspecialchars($site_titles['cleanerTitle'], ENT_QUOTES); ?>">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title">✏️ เปลี่ยนชื่อเว็บเพจและคำอธิบายย่อย (ทั้ง 3 หน้า + หน้า Login)</h3>
                <button class="close-btn" type="button" id="closeSiteTitlesModalBtn" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="st-info-note">
                    ชื่อแบรนด์หลักจะแสดงบนหัวเว็บเชื่อมถึงกันทั้ง <strong>หน้า Login</strong>, <strong>หน้าหลักระบบ</strong>, <strong>หน้าตรวจสอบสถานะการสอบ</strong> และ <strong>หน้าลบประวัติการสอบ</strong> ทันที ส่วนคำอธิบายย่อยแต่ละหน้าจะแสดงเป็นบรรทัดรองใต้ชื่อแบรนด์
                </div>

                <div class="st-preview-wrap" aria-label="ตัวอย่างหัวเว็บ">
                    <div class="st-preview-label">✨ ตัวอย่างหัวเว็บ (Live Preview)</div>
                    <div class="st-preview-bar">
                        <img class="st-preview-logo" src="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" alt="Logo" referrerpolicy="no-referrer">
                        <div class="portal-brand-copy">
                            <div id="siteTitlePreviewTop" class="portal-brand-top-row"><?php echo cs2_render_brand_top_row_html($site_titles['mainTitle'], 'portal-brand-'); ?></div>
                            <div id="siteTitlePreviewSub" class="portal-brand-subtitle"><?php echo htmlspecialchars($site_titles['mainSubtitle'], ENT_QUOTES); ?></div>
                        </div>
                        <span class="portal-brand-org-sep" aria-hidden="true"></span>
                        <div class="portal-brand-org">UTAC THAI LIMITED |<br>TECH TRAINER PORTAL</div>
                    </div>
                </div>

                <div class="form-group">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.35rem; flex-wrap: wrap;">
                        <label for="siteTitleMainInput" style="margin: 0;">1. ชื่อแบรนด์หลัก (หัวเว็บทั้ง 3 หน้า + หน้า Login)</label>
                        <span class="st-sync-pill">✓ อัปเดตทั้ง 3 หน้า + Login อัตโนมัติ</span>
                    </div>
                    <input type="text" id="siteTitleMainInput" maxlength="200" placeholder="เช่น Certification v3.0 Ultra" value="<?php echo htmlspecialchars($site_titles['mainTitle'], ENT_QUOTES); ?>">
                    <div class="st-field-hint">เคล็ดลับ: ใส่เลขเวอร์ชัน เช่น <strong>v3.0</strong> และคำต่อท้าย <strong>Ultra</strong> ระบบจะจัดสีฟ้าไซอันและป้ายเรืองแสงให้อัตโนมัติ</div>
                </div>
                <div class="form-group">
                    <label for="siteTitleMainSubInput">2. คำอธิบายย่อยหน้าหลัก (Main Portal)</label>
                    <input type="text" id="siteTitleMainSubInput" maxlength="200" placeholder="เช่น UTL Recertification · ระบบบริหารจัดการใบรับรองพนักงาน" value="<?php echo htmlspecialchars($site_titles['mainSubtitle'], ENT_QUOTES); ?>">
                </div>
                <div class="form-group">
                    <label for="siteTitleExamInput">3. คำอธิบายย่อยหน้าตรวจสอบสถานะการสอบ (UTL e-Learning)</label>
                    <input type="text" id="siteTitleExamInput" maxlength="200" placeholder="เช่น UTL e-Learning · ระบบตรวจสอบสถานะและการสอบพนักงาน" value="<?php echo htmlspecialchars($site_titles['examTitle'], ENT_QUOTES); ?>">
                </div>
                <div class="form-group">
                    <label for="siteTitleCleanerInput">4. คำอธิบายย่อยหน้าลบประวัติการสอบ (Attempt Cleaner)</label>
                    <input type="text" id="siteTitleCleanerInput" maxlength="200" placeholder="เช่น UTL e-Learning · ลบประวัติการสอบ" value="<?php echo htmlspecialchars($site_titles['cleanerTitle'], ENT_QUOTES); ?>">
                </div>
                <div class="st-footer-bar">
                    <button type="button" id="resetSiteTitlesBtn" class="btn btn-secondary btn-sm">↩ รีเซ็ตค่าเริ่มต้น</button>
                    <div style="display: flex; gap: 0.65rem;">
                        <button type="button" id="cancelSiteTitlesBtn" class="btn btn-secondary">ยกเลิก</button>
                        <button type="button" id="saveSiteTitlesBtn" class="btn">💾 บันทึกชื่อเว็บเพจ</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Permissions Modal -->
    <div id="menuPermissionsModal" class="modal">
        <div class="modal-content menu-perm-modal-content">
            <div class="menu-perm-modal-header">
                <div class="menu-perm-header-title">
                    <div class="menu-perm-header-icon">🔐</div>
                    <div>
                        <h3>กำหนดสิทธิ์เมนูและปุ่มใช้งานตาม Level</h3>
                        <p class="menu-perm-subtitle">เลือกว่าแต่ละระดับผู้ใช้จะเห็นเมนูด้านบนและปุ่มใช้งานในแต่ละหน้าได้หรือไม่</p>
                    </div>
                </div>
                <button type="button" id="menuPermCloseBtn" class="menu-perm-close" aria-label="Close">&times;</button>
            </div>
            <div class="menu-perm-body">
                <div class="menu-perm-note">
                    💡 การตั้งค่านี้จะมีผลทันทีกับทุกบัญชีที่ล็อกอินอยู่ (รวมถึงปุ่ม <b>รออัปเดตวันหมดอายุ</b>, <b>ประวัติการแก้ไข</b> และปุ่ม/คอลัมน์ในหน้าต่างๆ) ส่วนสิทธิ์การแก้ไข/ลบข้อมูลและจัดการผู้ใช้ยังคงจำกัดตามบทบาทเพื่อความปลอดภัย
                </div>
                <div class="menu-perm-table-wrap">
                    <table class="menu-perm-table">
                        <thead>
                            <tr>
                                <th>เมนู / สิทธิ์การใช้งาน</th>
                                <th>👑 Admin</th>
                                <th>✏️ Editor</th>
                                <th>👤 User</th>
                                <th>👁️ Viewer</th>
                            </tr>
                        </thead>
                        <tbody id="menuPermTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="menu-perm-footer">
                <button type="button" id="menuPermResetBtn" class="btn btn-secondary btn-sm">↩ คืนค่าเริ่มต้น</button>
                <div class="menu-perm-footer-right">
                    <button type="button" id="menuPermCancelBtn" class="btn btn-secondary">ยกเลิก</button>
                    <button type="button" id="menuPermSaveBtn" class="btn" style="background: #be185d;">💾 บันทึกสิทธิ์</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Role Update Modal -->
    <div id="bulkRoleModal" class="modal">
        <div class="modal-content menu-perm-modal-content">
            <div class="menu-perm-modal-header">
                <div class="menu-perm-header-title">
                    <div class="menu-perm-header-icon">🔄</div>
                    <div>
                        <h3>เปลี่ยน Role ของผู้ใช้ทีเดียวหลายคน</h3>
                        <p class="menu-perm-subtitle">เลือกผู้ใช้ที่ต้องการแล้วกำหนด Role ใหม่ครั้งเดียว (บัญชี admin จะถูกล็อกไว้)</p>
                    </div>
                </div>
                <button type="button" id="bulkRoleCloseBtn" class="menu-perm-close" aria-label="Close">&times;</button>
            </div>
            <div class="menu-perm-body">
                <div class="bulk-role-target-box">
                    <label for="bulkRoleSelect">เปลี่ยนเป็น Role:</label>
                    <select id="bulkRoleSelect">
                        <option value="viewer">👁️ Viewer - View only access</option>
                        <option value="user" selected>👤 User - Standard user access</option>
                        <option value="editor">✏️ Editor - Can add/edit data</option>
                        <option value="admin">👑 Admin - Full access</option>
                    </select>
                </div>
                <div class="bulk-role-tools">
                    <span id="bulkRoleSelectedCount">เลือกแล้ว 0 คน</span>
                    <div style="display:flex;gap:0.45rem;">
                        <button type="button" id="bulkRoleSelectVisibleBtn" class="btn btn-secondary btn-sm">เลือกทั้งหมด</button>
                        <button type="button" id="bulkRoleClearBtn" class="btn btn-secondary btn-sm">ล้างที่เลือก</button>
                    </div>
                </div>
                <div id="bulkRoleList" class="bulk-role-list"></div>
            </div>
            <div class="menu-perm-footer">
                <span style="font-size:0.78rem;color:#64748b;">การเปลี่ยน Role จะมีผลกับบัญชีที่ล็อกอินอยู่ทันที</span>
                <div class="menu-perm-footer-right">
                    <button type="button" id="bulkRoleCancelBtn" class="btn btn-secondary">ยกเลิก</button>
                    <button type="button" id="bulkRoleSaveBtn" class="btn" style="background:#be185d;">💾 บันทึก Role</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Resigned / Left-Company Employees History Modal -->
    <div id="companyResignedModal" class="modal">
        <div class="modal-content resigned-modal-content">
            <div class="resigned-modal-header">
                <div>
                    <h3>🚪 ประวัติพนักงานที่ออกจากบริษัท</h3>
                    <p id="companyResignedSubtitle">กำลังโหลดข้อมูล...</p>
                </div>
                <button type="button" id="companyResignedCloseBtn" class="menu-perm-close" aria-label="Close">&times;</button>
            </div>
            <div class="resigned-toolbar">
                <div class="resigned-toolbar-left">
                    <input type="text" id="companyResignedSearchInput" class="resigned-search-input" placeholder="ค้นหา E/N, ชื่อ, แผนก, ตำแหน่ง...">
                    <button type="button" class="resigned-filter-btn active" data-resigned-filter="all">ทั้งหมด</button>
                    <button type="button" class="resigned-filter-btn" data-resigned-filter="cert">เฉพาะมี Certify</button>
                    <button type="button" class="resigned-filter-btn" data-resigned-filter="rejoined">กลับมาแล้ว</button>
                </div>
                <div class="resigned-toolbar-right">
                    <button type="button" id="companyResignedRefreshBtn" class="company-action-btn">🔄 ตรวจสอบตอนนี้</button>
                    <button type="button" id="companyResignedDeleteSelBtn" class="company-action-btn resigned-btn" disabled>🗑️ ลบที่เลือก (0)</button>
                    <button type="button" id="companyResignedClearAllBtn" class="company-action-btn" disabled>ล้างประวัติทั้งหมด</button>
                </div>
            </div>
            <div id="companyResignedNotice" class="resigned-notice-bar is-info" style="display:none;"></div>
            <div class="resigned-body">
                <table class="resigned-table">
                    <thead>
                        <tr>
                            <th style="width:34px;text-align:center;"><input type="checkbox" id="companyResignedSelectAll" aria-label="เลือกทั้งหมด"></th>
                            <th style="width:46px;text-align:center;">รูป</th>
                            <th style="width:76px;">E/N</th>
                            <th style="min-width:170px;">ชื่อพนักงาน</th>
                            <th style="min-width:128px;">Dept / Group</th>
                            <th style="min-width:150px;">Position / Supervisor</th>
                            <th style="width:94px;">วันเริ่มงาน</th>
                            <th style="width:98px;">อายุงาน</th>
                            <th style="width:108px;">Certify</th>
                            <th style="width:144px;">สถานะ / วันที่ตรวจพบ</th>
                            <th style="width:62px;text-align:center;">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody id="companyResignedBody">
                        <tr><td colspan="11" class="resigned-empty">กำลังโหลดประวัติ...</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="menu-perm-footer">
                <span id="companyResignedSummary" style="font-size:0.8rem;color:#64748b;">0 รายการ</span>
                <div class="menu-perm-footer-right">
                    <button type="button" id="companyResignedDoneBtn" class="btn btn-secondary">ปิด</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Moodle Extension Install Guide Modal -->
    <?php $guideImgVer = @filemtime(dirname(__FILE__) . '/moodle-install-guide.webp'); if (!$guideImgVer) { $guideImgVer = 1; } ?>
    <div id="moodleInstallGuideModal" class="modal" role="dialog" aria-modal="true" aria-labelledby="moodleInstallGuideTitle">
        <div class="modal-content moodle-guide-modal-content">
            <div class="moodle-guide-modal-header">
                <div class="moodle-guide-modal-title">
                    <span class="moodle-guide-modal-icon" aria-hidden="true">!</span>
                    <div>
                        <h3 id="moodleInstallGuideTitle">วิธีติดตั้ง UTL Moodle Exam Redirect</h3>
                        <p>ติดตั้งครั้งเดียวจบแบบลากวาง (Drag &amp; Drop) — ไม่ต้องใช้เน็ต / ไม่ต้องลง Tampermonkey</p>
                    </div>
                </div>
                <div class="moodle-guide-modal-actions">
                    <button type="button" id="moodleInstallGuideDownloadBtn" class="moodle-guide-dl-btn">⬇️ ดาวน์โหลด Install_UTL_Moodle_Redirect.bat</button>
                    <button type="button" id="moodleInstallGuideCloseBtn" class="moodle-guide-close-btn" aria-label="Close">&times;</button>
                </div>
            </div>
            <div id="moodleInstallGuideBody" class="moodle-guide-body">
                <img id="moodleInstallGuideImg" class="moodle-guide-img" src="moodle-install-guide.webp?v=<?php echo $guideImgVer; ?>" alt="วิธีติดตั้ง UTL Moodle Exam Redirect" title="คลิกเพื่อขยาย / ย่อรูปภาพ">
            </div>
            <div class="moodle-guide-footer">
                <span>💡 คลิกที่รูปภาพเพื่อขยาย / ย่อ หรือกด ESC เพื่อปิดหน้าต่าง</span>
                <button type="button" id="moodleInstallGuideDoneBtn" class="moodle-guide-done-btn">ปิด</button>
            </div>
        </div>
    </div>

    <!-- Happy New Year 2027 Greeting Modal -->
    <?php $ny2027ImgVer = @filemtime(dirname(__FILE__) . '/ny2027-banner.png'); if (!$ny2027ImgVer) { $ny2027ImgVer = 1; } ?>
    <div id="ny2027GreetingModal" class="ny2027-overlay" role="dialog" aria-modal="true" aria-label="สวัสดีปีใหม่ ๒๕๗๐ HAPPY NEW YEAR 2027">
        <div class="ny2027-dialog">
            <div id="ny2027BannerFrame" class="ny2027-banner-frame">
                <img id="ny2027BannerImg" class="ny2027-banner-img" src="ny2027-banner.png?v=<?php echo $ny2027ImgVer; ?>" alt="สวัสดีปีใหม่ ๒๕๗๐ HAPPY NEW YEAR 2027 Certification v3.0 Ultra">
                <button type="button" id="ny2027EnterDashboardBtn" class="ny2027-enter-hotspot" aria-label="เข้าสู่ระบบ (Dashboard)" title="เข้าสู่ระบบ (Dashboard)"></button>
            </div>
        </div>
    </div>

    <?php $appJsVer = @filemtime(dirname(__FILE__) . '/app.js'); if (!$appJsVer) { $appJsVer = 1; } ?>
    <script src="app.js?v=<?php echo $appJsVer; ?>"></script>
</body>
</html>
