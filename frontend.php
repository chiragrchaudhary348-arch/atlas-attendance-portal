<?php
declare(strict_types=1);
$BACKEND_API = 'backend.php';
// Only our own scripts may run, and the page cannot be framed or send data elsewhere.
header_remove('X-Powered-By');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: blob:; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'");
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') header('Strict-Transport-Security: max-age=31536000');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta name="theme-color" content="#3F463A">
    <title>ATLAS — Demo College of Computer Studies (6-D CR-12)</title>
    <link rel="manifest" href="manifest.json">
    <link rel="icon" type="image/png" sizes="192x192" href="icons/icon-192.png">
    <link rel="apple-touch-icon" href="icons/apple-touch-icon.png">
    <meta name="apple-mobile-web-app-title" content="ATLAS">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Figtree:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&family=Noto+Sans+Gujarati:wght@400;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="assets/chart.umd.js"></script>
    <script>window.APP_CONFIG = <?= json_encode(['apiBase' => $BACKEND_API], JSON_UNESCAPED_SLASHES) ?>;</script>
    <style>
        :root { --olive: #3F463A; --sand: #EADFCF; --ivory: #FAF6F0; --terra: #A84438; }
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; overflow-x: hidden; -webkit-tap-highlight-color: transparent; }
        h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        .safe-bottom { padding-bottom: env(safe-area-inset-bottom, 0.5rem); }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: rgba(63, 70, 58, 0.35); border-radius: 9999px; }
        .dark ::-webkit-scrollbar-thumb { background: rgba(217, 203, 182, 0.30); }

        .atelier-bg {
            background-color: #EDE5DA;
            background-image:
                radial-gradient(880px circle at 10% 8%, rgba(63, 70, 58, 0.14), transparent 56%),
                radial-gradient(760px circle at 92% 90%, rgba(217, 203, 182, 0.65), transparent 55%),
                linear-gradient(to right, rgba(63, 70, 58, 0.045) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(63, 70, 58, 0.045) 1px, transparent 1px);
            background-size: auto, auto, 38px 38px, 38px 38px;
        }
        .dark .atelier-bg {
            background-color: #1A1E17;
            background-image:
                radial-gradient(920px circle at 14% 12%, rgba(63, 70, 58, 0.55), transparent 58%),
                radial-gradient(720px circle at 88% 88%, rgba(217, 203, 182, 0.13), transparent 54%),
                linear-gradient(to right, rgba(217, 203, 182, 0.038) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(217, 203, 182, 0.038) 1px, transparent 1px);
            background-size: auto, auto, 38px 38px, 38px 38px;
        }
        .glass-panel { background: rgba(250, 246, 240, 0.90); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); }
        .dark .glass-panel { background: rgba(29, 48, 42, 0.85); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); }

        .sidebar-surface { background: linear-gradient(175deg, #3F463A 0%, #2F352B 100%); color: #F3ECE0; }
        .dark .sidebar-surface { background: linear-gradient(175deg, #2F352B 0%, #191D17 100%); color: #EDE5D7; }

        .hero-olive-sand {
            background: radial-gradient(480px circle at 90% 10%, rgba(217, 203, 182, 0.24), transparent 55%), linear-gradient(135deg, #3F463A 0%, #333A2F 62%, #262B23 100%);
            color: #F6F1E9;
        }
        .sand-card { background: linear-gradient(145deg, #E5D9C7 0%, #EADFCF 100%); color: #2A2F26; }
        .dark .sand-card { background: linear-gradient(145deg, rgba(217, 203, 182, 0.94) 0%, rgba(196, 180, 155, 0.92) 100%); color: #20241D; }
        .lux-rim { box-shadow: 0 1px 0 rgba(255, 255, 255, 0.45) inset, 0 18px 40px -20px rgba(41, 46, 37, 0.28); }
        .dark .lux-rim { box-shadow: 0 1px 0 rgba(217, 203, 182, 0.10) inset, 0 22px 44px -20px rgba(0, 0, 0, 0.68); }

        .tilt-3d { position: relative; will-change: transform; transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease; }
        .tilt-3d::after {
            content: ""; position: absolute; inset: 0; border-radius: inherit; pointer-events: none; opacity: 0; transition: opacity 0.26s ease;
            background: radial-gradient(420px circle at var(--mx, 50%) var(--my, 50%), rgba(217, 203, 182, 0.18), transparent 72%); z-index: 1;
        }
        .tilt-3d.is-tilting { transition: transform 0.08s ease-out; }
        .tilt-3d.is-tilting::after { opacity: 1; }
        .tilt-3d > * { position: relative; z-index: 2; }

        input[type="range"].olive-slider { accent-color: #3F463A; }
        .dark input[type="range"].olive-slider { accent-color: #EADFCF; }
        input[type="range"].terra-slider { accent-color: #A84438; }

        /* =========================================================================
           SMOOTH STAGGERED REVEAL & SKELETON SHIMMER (Dashboard V14 Style)
           ========================================================================= */
        @keyframes atlasRise {
            from { opacity: 0; transform: translateY(18px) scale(0.985); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes atlasFade {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        @keyframes atlasShimmer {
            0%   { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        /* Entry animation runs only while #app has .is-entering (page load / login), never on button clicks. */
        #app.is-entering .stagger-in { opacity: 0; animation: atlasRise 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
        #app.is-entering .delay-1 { animation-delay: 0.06s; }
        #app.is-entering .delay-2 { animation-delay: 0.14s; }
        #app.is-entering .delay-3 { animation-delay: 0.22s; }
        #app.is-entering .delay-4 { animation-delay: 0.30s; }
        #app.is-entering .delay-5 { animation-delay: 0.38s; }
        #app.is-entering .view-enter { animation: atlasFade 0.32s cubic-bezier(0.22, 1, 0.36, 1); }

        .skeleton-box {
            background: linear-gradient(90deg, rgba(63,70,58,0.08) 25%, rgba(217,203,182,0.28) 50%, rgba(63,70,58,0.08) 75%);
            background-size: 200% 100%;
            animation: atlasShimmer 1.3s ease-in-out infinite;
            border-radius: 14px;
        }
        .dark .skeleton-box {
            background: linear-gradient(90deg, rgba(217,203,182,0.06) 25%, rgba(217,203,182,0.16) 50%, rgba(217,203,182,0.06) 75%);
            background-size: 200% 100%;
        }

        @media (prefers-reduced-motion: reduce) {
            #app.is-entering .stagger-in, #app.is-entering .view-enter, .skeleton-box { animation: none !important; opacity: 1 !important; transform: none !important; }
            .tilt-3d { transition: none !important; transform: none !important; }
        }

        #app .pa-mark-btn, #app .btn-touch { min-width: 46px; min-height: 44px; }
        #app button:focus-visible, #app a:focus-visible, #modal-dialog button:focus-visible, #modal-dialog a:focus-visible { outline: 3px solid #C29244; outline-offset: 2px; }
        button, a, select, input { touch-action: manipulation; }
        .no-bar { scrollbar-width: none; } .no-bar::-webkit-scrollbar { display: none; }
        .dark { color-scheme: dark; }

        /* Olive-leaf buttons: two round and two sharp corners that swap, an inner line, and light that runs across. */
        /* one simple shape: a solid pill, no inner lines. Effects: ripple from the tap, light sweep, gentle press. */
        :is(#app, #modal-dialog) :is(button, a).rounded-xl { position: relative; overflow: hidden; isolation: isolate; }
        :is(#app, #modal-dialog) :is(button, a).rounded-xl::before { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(105deg, transparent 38%, rgba(255, 255, 255, .28) 50%, transparent 62%); transform: translateX(-110%); pointer-events: none; }
        .ripple { position: absolute; border-radius: 50%; background: currentColor; opacity: .22; pointer-events: none; transform: scale(0); z-index: 0; }
        #app .cal-day-btn::after, #app .stu-cal-day::after, #app aside nav button::after { display: none; }
        @media (hover: hover) {
            :is(#app, #modal-dialog) :is(button, a).rounded-xl:not(:disabled):hover { box-shadow: 0 10px 20px -12px rgba(47, 53, 43, .6); }
            :is(#app, #modal-dialog) :is(button, a).rounded-xl:not(:disabled):hover::before { transform: translateX(110%); transition: transform .7s ease; }
        }
        #app .pa-mark-btn[aria-pressed="true"] { box-shadow: 0 6px 14px -8px currentColor; }
        #app .pa-mark-btn:disabled { opacity: 1; cursor: default; }
        .wa-ic { display: grid; place-items: center; width: 28px; height: 28px; flex: none; border-radius: 50% 50% 50% 4px; background: rgba(255, 255, 255, .2); transition: transform .3s cubic-bezier(.34, 1.56, .64, 1); }
        @media (hover: hover) { .wa-leaf:hover .wa-ic { transform: rotate(-14deg) scale(1.12); } }

        /* Policy switch: four separate marks (Modular) or one whole-day mark (Aggregate) */

        .agg-note { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px 16px; padding: 12px 14px; border-radius: 18px 6px 18px 6px; background: rgba(194, 146, 68, .16); border: 1px solid rgba(194, 146, 68, .45); font-size: 14px; line-height: 1.45; } .agg-note p { flex: 1 1 220px; }
        .agg-mark { min-width: 92px; padding: 9px 12px; border-radius: 14px 5px 14px 5px; text-align: center; font-size: 13px; font-weight: 800; background: rgba(120, 125, 110, .18); } .agg-mark.P { background: #047857; color: #fff; } .agg-mark.A { background: #B91C1C; color: #fff; }
        .ao-th { min-height: 34px; font-weight: 800; cursor: pointer; text-decoration: underline; text-underline-offset: 4px; text-decoration-thickness: 1px; }
        .day-leaf { display: grid; justify-items: center; gap: 1px; padding: 8px 0; border-radius: 16px 5px 16px 5px; color: #fff; font-size: 12px; line-height: 1.25; cursor: pointer; transition: transform .15s; } .day-leaf strong { font-size: 19px; } .day-leaf.P { background: #047857; } .day-leaf.A { background: #B91C1C; } .day-leaf:active { transform: scale(.95); }

        /* Login: the college ID card that fills in while typing */
        .idc { position: relative; width: 100%; max-width: 400px; margin: 0 auto; border-radius: 26px 8px 26px 8px; overflow: hidden; color: #2F352B; background: linear-gradient(150deg, #FBF8F3, #E5D9C7); box-shadow: 0 26px 50px -24px rgba(20, 24, 16, .75), inset 0 0 0 1px rgba(63, 70, 58, .25); }
        .idc-top { display: flex; align-items: center; gap: 12px; padding: 26px 18px 14px; background: linear-gradient(135deg, #4F5A47, #2F352B); color: #F1E9D2; }
        .idc-top::before { content: ""; position: absolute; top: 10px; left: 50%; width: 54px; height: 9px; margin-left: -27px; border-radius: 9px; background: #12150F; box-shadow: inset 0 1px 3px #000, 0 1px 0 rgba(255, 255, 255, .15); }
        .idc-logo { width: 46px; height: 46px; flex: none; padding: 8px; border-radius: 14px 5px 14px 5px; background: #EADFCF; }
        .idc-body { display: flex; align-items: center; gap: 14px; padding: 16px 18px 12px; } .idc-pic { width: 64px; height: 76px; flex: none; border-radius: 14px 5px 14px 5px; background: #CBBBA1; overflow: hidden; }
        .idc-no { font: 700 21px/1.2 'JetBrains Mono', ui-monospace, monospace; letter-spacing: .02em; overflow-wrap: anywhere; color: #6C5E43; } .idc-no.on { color: #2F352B; }
        .idc-bars { display: flex; align-items: stretch; gap: 2px; height: 30px; padding: 0 18px; margin-bottom: 16px; } .idc-bars i { background: #3F463A; border-radius: 1px; }
        .step { display: flex; gap: 10px; align-items: flex-start; font-size: 14px; line-height: 1.45; } .step b { display: grid; place-items: center; width: 24px; height: 24px; flex: none; border-radius: 9px 3px 9px 3px; background: #4F5A47; color: #F1E9D2; font-size: 13px; }

        #net-bar { position: fixed; inset: 0 0 auto; height: 3px; z-index: 70; background: #C29244; opacity: 0; transition: opacity .2s .25s; pointer-events: none; }
        body.busy #net-bar { opacity: 1; }

        /* =================================================================
           SAGE SKIN  #3F463A  #8C9377  #D9CBB6  #F1E9D2
           ================================================================= */
        body { font-family: 'Figtree', 'Noto Sans Gujarati', system-ui, sans-serif; }
        h1, h2, h3, .font-display, .font-seriflux { font-family: 'Figtree', 'Noto Sans Gujarati', system-ui, sans-serif !important; }
        .atelier-bg, .dark .atelier-bg { background-image: none; }
        .atelier-bg { background-color: #EDE5DA; }
        .dark .atelier-bg { background-color: #1A1E17; background-image: radial-gradient(900px 500px at 70% -10%, rgba(140,147,119,.35), transparent 70%); background-attachment: fixed; }
        .glass-panel, .dark .glass-panel { backdrop-filter: none; -webkit-backdrop-filter: none; }
        .glass-panel { background: #FDFBF7; }
        .dark .glass-panel { background: linear-gradient(155deg, #353B30, #262B23 70%); }
        header.glass-panel { background: #FDFBF7; } .dark header.glass-panel { background: #23271F; }
        #app .rounded-3xl { border-radius: 26px; }
        .dark #app .rounded-3xl.glass-panel { box-shadow: inset 1px 1px 0 rgba(241,233,210,.20), 0 16px 30px -18px rgba(0,0,0,.7); }
        .tilt-3d::after { display: none; }
        .hero-olive-sand { border-radius: 16px 56px 16px 40px !important; background: linear-gradient(150deg, #4F5A47, #3F463A 62%, #2F352B) !important; box-shadow: inset 1.5px 1.5px 0 rgba(241,233,210,.28), 0 20px 30px -16px rgba(0,0,0,.6); }
        .att-lec-btn, .lecrow { border-radius: inherit; }
        .hero-olive-sand:has(.att-lec-btn) { border-radius: 22px !important; }

        /* buttons: calm pills, quick press */
        :is(#app, #modal-dialog) :is(button, a).rounded-xl { border-radius: 999px; transition: transform .12s ease, background-color .18s, border-color .18s; }
        :is(#app, #modal-dialog) :is(button, a).rounded-xl:active { transform: scale(.97); }
        :is(#app, #modal-dialog) input.rounded-xl, :is(#app, #modal-dialog) select.rounded-xl, :is(#app, #modal-dialog) textarea.rounded-xl { border-radius: 18px; }

        /* wave block with icon tiles (phones and tablets) */
        .wavebox { margin: 0 -16px; }
        .wavebox svg.wv { display: block; width: 100%; height: 70px; margin-bottom: -1px; }
        .wavebox .sheet-in { background: linear-gradient(#F8F3EA, #E8DCC8); color: #3F463A; padding: 6px 18px 24px; border-radius: 0 0 40px 14px; }
        .tiles3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px 8px; justify-items: center; }
        .tile3 { display: block; width: 100%; max-width: 104px; text-align: center; font-weight: 700; font-size: 14px; color: #3F463A; cursor: pointer; line-height: 1.3; }
        .tile3 i { display: grid; place-items: center; width: 74px; height: 70px; margin: 0 auto 7px; border-radius: 26px; background: linear-gradient(150deg, #FDFBF7, #EADFCF); box-shadow: inset 1px 1px 0 #fff, 0 10px 18px -9px rgba(63,70,58,.55); color: #3F463A; transition: transform .15s; }
        .tile3 i svg { width: 30px; height: 30px; }
        .tile3:active i { transform: scale(.94); }
        .tile3 small { display: block; font-weight: 600; font-size: 12px; color: #6C6A55; }
        .pbar { position: relative; height: 10px; border-radius: 9px; background: rgba(0,0,0,.42); }
        .pbar b { position: absolute; inset: 0 auto 0 0; border-radius: 9px; background: linear-gradient(90deg, #8C9377, #D9CBB6, #F1E9D2); }
        .pbar b.low { background: linear-gradient(90deg, #9B1D31, #FF8086); }
        .pbar u { position: absolute; left: 75%; top: -4px; width: 2px; height: 18px; background: #fff; }

        /* bottom bar with a centre button */
        .wnav { position: fixed; left: 0; right: 0; bottom: 0; z-index: 30; padding-bottom: env(safe-area-inset-bottom, 0px); background: linear-gradient(#0000 26px, #E8DCC8 26px); }
        .dark .wnav { background: linear-gradient(#0000 26px, #23271F 26px); }
        .wnav > svg { position: absolute; left: 50%; top: 0; transform: translateX(-50%); width: 150px; height: 40px; fill: #E8DCC8; }
        .dark .wnav > svg { fill: #23271F; }
        .wnav .wrow { position: relative; z-index: 2; display: grid; grid-template-columns: 1fr 1fr 92px 1fr 1fr; align-items: end; height: 76px; }
        .wnav button.wi { display: flex; flex-direction: column; align-items: center; gap: 2px; min-height: 56px; padding: 6px 0 8px; font-size: 12px; font-weight: 700; color: #6C6A55; cursor: pointer; position: relative; }
        .dark .wnav button.wi { color: #D9CBB6; }
        .wnav button.wi[aria-current="page"] { color: #3F463A; } .dark .wnav button.wi[aria-current="page"] { color: #F1E9D2; }
        .wnav button.wi[aria-current="page"]::after { content: ""; position: absolute; bottom: 3px; width: 18px; height: 3px; border-radius: 3px; background: currentColor; }
        .wnav button.wc { align-self: start; justify-self: center; margin-top: -8px; width: 66px; height: 66px; border-radius: 50%; display: grid; place-items: center; cursor: pointer; color: #F1E9D2; background: linear-gradient(145deg, #4F5A47, #3F463A); border: 4px solid #E8DCC8; box-shadow: 0 12px 20px -6px rgba(0,0,0,.5); }
        .wnav button.wc svg { width: 28px; height: 28px; }
        .dark .wnav button.wc { color: #3F463A; background: linear-gradient(145deg, #FDFBF7, #EADFCF); border-color: #23271F; }

        /* phone top bar with the notch (students) */
        .bumpbar { position: sticky; top: 0; z-index: 20; height: 76px; }
        .bumpbar > svg { position: absolute; inset: 0; width: 100%; height: 76px; }
        .bumpbar > svg path { fill: #E8DCC8; } .dark .bumpbar > svg path { fill: #2F352B; }
        .bumpbar .side-btn { position: absolute; top: 8px; width: 46px; height: 46px; display: grid; place-items: center; cursor: pointer; }
        .bumpbar .side-btn svg { width: 24px; height: 24px; }
        .bumpbar .avatar { position: absolute; top: 10px; left: 50%; margin-left: -25px; width: 50px; height: 50px; border-radius: 50%; display: grid; place-items: center; font-weight: 800; color: #F1E9D2; background: linear-gradient(145deg, #8C9377, #3F463A); box-shadow: 0 8px 14px -4px rgba(0,0,0,.45); }

        /* dates hang from the top of their card */
        .hangs { display: grid; grid-template-columns: repeat(7, 1fr); gap: 7px; align-items: start; }
        .day-leaf { border-radius: 0 0 24px 24px; padding: 14px 0 10px; box-shadow: inset 0 -1px 0 rgba(255,255,255,.4), 0 10px 14px -8px rgba(0,0,0,.55); }
        .day-leaf.P { background: linear-gradient(#24705200, #247052 70%); background-color: #2E6E58; } .day-leaf.A { background: #A92B3C; }
        #app .cal-day-btn, #app .stu-cal-day { border-radius: 14px; }

        /* register rows and marking */
        #app [data-row] { border-radius: 24px; }
        #app .pa-mark-btn { width: 48px; border-radius: 18px; }
        #app .pa-mark-btn[aria-pressed="true"] { box-shadow: none; }
        #app #actbar { border-radius: 36px; background: #F1E9D2 !important; color: #3F463A; }
        #app #actbar span { color: #3F463A; }
        #app #actbar button { border-radius: 26px; color: #3F463A; border-color: rgba(63,70,58,.35); white-space: nowrap; }
        #app #actbar #btn-next-lec, #app #actbar [class*="bg-emerald-"] { background: #3F463A; color: #F1E9D2; border-color: transparent; }

        /* desktop rail */
        @media (min-width: 1024px) {
            aside.rail { width: 118px !important; padding: 16px 10px !important; background: #3F463A; }
            .dark aside.rail { background: #151812; }
            aside.rail .rail-brand { flex-direction: column; gap: 6px; text-align: center; padding-bottom: 12px; }
            aside.rail .rail-brand .rail-sub, aside.rail .rail-class { display: none; }
            aside.rail nav { margin-top: 12px; scrollbar-width: none; }
            aside.rail nav button { flex-direction: column; justify-content: center; gap: 3px !important; padding: 9px 4px !important; font-size: 12px !important; text-align: center; border-radius: 22px !important; position: relative; }
            aside.rail nav button > span:first-child { flex-direction: column; gap: 3px; line-height: 1.2; }
            aside.rail nav button > span:first-child svg { width: 22px; height: 22px; }
            aside.rail nav button > span + span { position: absolute; top: 2px; right: 4px; font-size: 10px; padding: 0 6px; }
            aside.rail .rail-foot .grid { grid-template-columns: 1fr; }
            aside.rail .rail-foot > div:first-child:not(.grid) { flex-direction: column; gap: 4px; text-align: center; }
            aside.rail .rail-foot button { border-radius: 18px !important; flex-direction: column; font-size: 11px; line-height: 1.2; }
        }

        /* dashboard pieces */
        .lecx { text-align: left; border-radius: 26px; padding: 16px 18px; cursor: pointer; transition: transform .15s; }
        .lecx:active { transform: scale(.98); }
        .lecx.todo { background: linear-gradient(150deg, #F8F3EA, #EADFCF); color: #3F463A; }
        .chipP { background: rgba(21,128,90,.18); color: #0F6043; } .chipA { background: rgba(190,45,60,.16); color: #9B1D31; }
        .dark .chipP { background: rgba(111,214,176,.18); color: #8FE6C5; } .dark .chipA { background: rgba(255,128,134,.18); color: #FFA3A8; }

        /* login: cream sheet under a wave */
        .login-sheet { background: #F6F1E9 !important; color: #3F463A !important; border: 0 !important; }
        .login-sheet h2, .login-sheet p, .login-sheet label, .login-sheet summary, .login-sheet strong, .login-sheet span { color: #3F463A !important; }
        .login-sheet input { background: #EAE4CC !important; color: #3F463A !important; border: 1px solid rgba(63,70,58,.3) !important; border-radius: 28px !important; padding-left: 20px; }
        .login-sheet input::placeholder { color: #7A705A !important; }
        .login-sheet .rounded-2xl { border-color: rgba(63,70,58,.22) !important; background: transparent; }
        .login-sheet div:has(> .ltab-btn) { border: 0 !important; background: rgba(63,70,58,.08) !important; border-radius: 999px !important; }
        .login-sheet [data-ltab] { color: #3F463A !important; background: transparent; }
        .login-sheet [data-ltab][aria-pressed="true"] { background: #3F463A !important; color: #F1E9D2 !important; }
        .login-sheet [data-ltab][aria-pressed="true"] * { color: #F1E9D2 !important; }
        .login-sheet button[type="submit"] { background: #3F463A !important; color: #F1E9D2 !important; border-radius: 30px !important; }
        .login-sheet button[type="submit"] * { color: #F1E9D2 !important; }
        .login-sheet button[aria-label="Show password"] { color: #3F463A !important; }
        .login-sheet #login-err { background: #F9E0E2 !important; border-color: #C4485A !important; color: #8E1528 !important; }
        .login-wave { display: none; }
        @media (max-width: 1023px) {
            .login-wave { display: block; width: calc(100% + 32px); margin: 0 -16px -21px; height: 76px; }
            .login-sheet { margin: 0 -16px !important; max-width: none !important; width: calc(100% + 32px) !important; border-radius: 0 !important; box-shadow: none !important; padding-bottom: 28px !important; }
        }


        /* ---- policy switch: two plain choices ---- */
        .pol { display: inline-grid; grid-template-columns: 1fr 1fr; gap: 4px; padding: 4px; border-radius: 18px; background: #EDE5DA; border: 1px solid #D9CBB6; }
        .pol button { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 44px; padding: 2px 14px; border: 0; border-radius: 14px; background: transparent; color: #4F5A47; cursor: pointer; line-height: 1.15; transition: background-color .2s, color .2s; }
        .pol-t { font-size: 13px; font-weight: 800; } .pol-s { font-size: 10.5px; font-weight: 600; opacity: .85; }
        .pol button[aria-pressed="true"] { background: #FDFBF7; color: #2F352B; box-shadow: 0 3px 10px -3px rgba(63,70,58,.35), inset 0 -3px 0 #A89572; }
        .dark .pol { background: #22261F; border-color: rgba(217,203,182,.3); } .dark .pol button { color: #EADFCF; }
        .dark .pol button[aria-pressed="true"] { background: #F1E9D2; color: #2F352B; }
        @media (max-width: 420px) { .pol button { padding: 2px 8px; } }

        /* ---- light look (default): cream and sage, coral for the main action, little dark green ---- */
        html:not(.dark) .atelier-bg { background-color: #F6F1E9; background-image: radial-gradient(700px 420px at 100% 0, rgba(217,203,182,.45), transparent 70%), radial-gradient(600px 400px at 0 100%, rgba(232,130,92,.14), transparent 70%); }
        html:not(.dark) .glass-panel { background: #FDFBF7; }
        html:not(.dark) header.glass-panel { background: #FDFBF7; }
        html:not(.dark) #app .rounded-3xl.glass-panel { box-shadow: 0 12px 28px -18px rgba(63,70,58,.4); }
        html:not(.dark) .hero-olive-sand { background: linear-gradient(140deg, #F3EDE2, #E5D9C7) !important; box-shadow: inset 1.5px 1.5px 0 #fff, 0 16px 28px -18px rgba(63,70,58,.55); }
        html:not(.dark) .hero-olive-sand, html:not(.dark) .hero-olive-sand button { color: #2F352B; }
        html:not(.dark) .hero-olive-sand :is([class*="text-sand-"], h2, h3, strong) { color: #2F352B; }
        html:not(.dark) .hero-olive-sand:has(.att-lec-btn) { border: 2px solid #3F463A; }
        html:not(.dark) .hero-olive-sand :is(.text-red-300) { color: #8E1528; }
        html:not(.dark) .hero-olive-sand :is(.text-emerald-300) { color: #0C5A3F; }
        html:not(.dark) .hero-olive-sand [class*="bg-black/"], html:not(.dark) .hero-olive-sand [class*="bg-sand-300/"] { background: rgba(255,255,255,.65); }
        html:not(.dark) .hero-olive-sand [class*="border-sand-300/"] { border-color: rgba(63,70,58,.25); }
        html:not(.dark) .hero-olive-sand .sc-btn.bg-sand-300, html:not(.dark) .hero-olive-sand #day-card { background-color: #FDFBF7; }
        html:not(.dark) .hero-olive-sand #day-card { background: none; }
        html:not(.dark) .hero-olive-sand .pbar { background: rgba(63,70,58,.16); }
        html:not(.dark) .hero-olive-sand .pbar b:not(.low) { background: linear-gradient(90deg, #A89572, #65705A); }
        html:not(.dark) .hero-olive-sand .pbar u { background: #2F352B; }
        html { --g-tick: rgba(63,70,58,.3); --g-track: rgba(63,70,58,.14); --g-arc: #65705A; --g-face: #FDFBF7; --g-ring: rgba(63,70,58,.15); --g-mark: #A89572; }
        html.dark { --g-tick: rgba(241,233,210,.35); --g-track: rgba(0,0,0,.4); --g-arc: #EADFCF; --g-face: #22261F; --g-ring: rgba(241,233,210,.3); --g-mark: #fff; }
        html:not(.dark) #qa-attend { background: #A89572; color: #2B1208; border-color: transparent; }
        html:not(.dark) .hero-olive-sand :is(#qa-req, #qa-wa) { background: #FDFBF7; color: #2F352B; }
        html:not(.dark) .sidebar-surface { background: #FDFBF7 !important; border-color: #E5D9C7 !important; }
        html:not(.dark) aside.rail :is(div, span, strong, button) { color: #3F463A; }
        html:not(.dark) aside.rail nav button.bg-sand-300 { background: #D9CBB6; }
        html:not(.dark) aside.rail nav button.bg-sand-300 * { color: #191D17; }
        html:not(.dark) aside.rail nav button > span + span { color: #fff; background: #B65445; }
        html:not(.dark) aside.rail .rail-foot button { background: #F6F1E9; border-color: #E5D9C7; }
        html:not(.dark) aside.rail .rail-foot #adm-logout-btn, html:not(.dark) aside.rail .rail-foot #stu-logout-btn { background: #FBE3DA; }
        html:not(.dark) .wnav { background: linear-gradient(#0000 26px, #FDFBF7 26px); }
        html:not(.dark) .wnav > svg { fill: #FDFBF7; }
        html:not(.dark) .wnav button.wc { background: linear-gradient(145deg, #BBA884, #A89572); color: #2B1208; border-color: #FDFBF7; }
        html:not(.dark) .bumpbar > svg path { fill: #EDE5DA; }
        html:not(.dark) .bumpbar .avatar { background: linear-gradient(145deg, #D9CBB6, #A89572); color: #191D17; }
        html:not(.dark) :is(#app, #modal-dialog) .btn-pri-soft, html:not(.dark) :is(#app, #modal-dialog) button.bg-olive-700 { background-color: #3F463A; }
        html:not(.dark) .idc-top { background: linear-gradient(140deg, #EDE5DA, #D9CBB6) !important; color: #2F352B !important; }
        html:not(.dark) .idc-top * { color: #2F352B; }
        html:not(.dark) .login-sheet button[type="submit"], html:not(.dark) .login-sheet [data-ltab][aria-pressed="true"] { background: #3F463A !important; }
        html:not(.dark) .login-wave path { fill: #FDFBF7; } html:not(.dark) .login-sheet { background: #FDFBF7 !important; }

        /* home tiles get their own soft colours */
        .tiles3 .tile3:nth-child(1) i { background: linear-gradient(150deg, #FFE3D6, #F7BFA6); color: #8A3517; }
        .tiles3 .tile3:nth-child(2) i { background: linear-gradient(150deg, #E3F1DC, #BFDAB5); color: #275336; }
        .tiles3 .tile3:nth-child(3) i { background: linear-gradient(150deg, #E0EEF5, #BBD8E8); color: #1D4C66; }
        .tiles3 .tile3:nth-child(4) i { background: linear-gradient(150deg, #EEE6F7, #D3C3EA); color: #4B3275; }
        .tiles3 .tile3:nth-child(5) i { background: linear-gradient(150deg, #FFF1C9, #F5D98A); color: #6E4D06; }
        .tiles3 .tile3:nth-child(6) i { background: linear-gradient(150deg, #FCE1E8, #F2BBCB); color: #862645; }
        .ai-drop { display: flex; flex-direction: column; align-items: center; gap: 4px; padding: 16px; text-align: center; border: 2px dashed #A89572; border-radius: 22px; cursor: pointer; font-size: 14px; }
        .ai-drop svg { width: 26px; height: 26px; } .ai-drop span { font-size: 12px; opacity: .85; }
        #ai-photo:focus-visible + #ai-result, .ai-drop:focus-within { outline: 2px solid #A89572; }

        /* =================================================================
           OLIVE GROVE #3F463A  +  WARM SAND #D9CBB6 : classic, two kinds of button
           ================================================================= */
        h1, h2, h3, .font-seriflux, .plan-days b { font-family: 'Cormorant Garamond', 'Noto Sans Gujarati', Georgia, serif !important; font-variant-numeric: lining-nums; letter-spacing: .005em; }
        h1 { font-weight: 700; } h2.text-2xl { font-size: 1.75rem; line-height: 1.15; } h3.text-base { font-size: 1.2rem; } h3.text-lg { font-size: 1.45rem; }
        #app .rounded-3xl, #modal-dialog { border-radius: 22px; }
        html:not(.dark) .glass-panel { border-color: #E5D9C7; }
        /* main button: solid olive; other buttons: soft sand fill */
        :is(#app, #modal-dialog) :is(button, a).rounded-xl { letter-spacing: .01em; }
        html:not(.dark) :is(#app, #modal-dialog) .btn-main, html:not(.dark) #app :is(#qa-attend, #btn-next-lec), html:not(.dark) .login-sheet button[type="submit"] { background: #3F463A !important; color: #F6F1E9 !important; border-color: transparent !important; box-shadow: 0 10px 18px -12px rgba(47,53,43,.75); }
        html:not(.dark) #app #qa-attend *, html:not(.dark) .login-sheet button[type="submit"] * { color: #F6F1E9 !important; }
        html:not(.dark) :is(#app, #modal-dialog) button.rounded-xl.border:not(.bg-olive-700, .bg-terra-500, .pa-mark-btn, [aria-pressed="true"]) { border-color: transparent; background-color: rgba(63,70,58,.09); }
        .dark :is(#app, #modal-dialog) button.rounded-xl.border:not(.bg-terra-500, .pa-mark-btn, [aria-pressed="true"], .btn-main) { border-color: transparent; background-color: rgba(217,203,182,.13); }
        html:not(.dark) :is(#app, #modal-dialog) button.bg-terra-500 { background: #99503F; color: #fff; }
        @media (hover: hover) { :is(#app, #modal-dialog) :is(button, a).rounded-xl:not(:disabled):hover { transform: translateY(-1px); } }
        /* quiet monochrome tiles */
        html:not(.dark) .tiles3 .tile3:nth-child(n) i { background: linear-gradient(150deg, #FDFBF7, #EADFCF); color: #3F463A; box-shadow: inset 1px 1px 0 #fff, 0 10px 18px -12px rgba(63,70,58,.6); }
        @media (hover: hover) { .tile3 i { transition: transform .2s ease, box-shadow .2s ease; } .tile3:hover i { transform: translateY(-3px); } }
        /* olive side rail and phone centre button */
        html:not(.dark) .sidebar-surface { background: #3F463A !important; border-color: #3F463A !important; }
        html:not(.dark) aside.rail :is(div, span, strong, button) { color: #EFE6D8; }
        html:not(.dark) aside.rail nav button.bg-sand-300 { background: #D9CBB6; } html:not(.dark) aside.rail nav button.bg-sand-300 * { color: #2F352B; }
        html:not(.dark) aside.rail nav button > span + span { color: #fff; background: #99503F; }
        html:not(.dark) aside.rail .rail-foot button, html:not(.dark) aside.rail .rail-foot #adm-logout-btn, html:not(.dark) aside.rail .rail-foot #stu-logout-btn { background: transparent; border: 1px solid rgba(217,203,182,.4); }
        html:not(.dark) .wnav button.wc { background: #3F463A; color: #F6F1E9; border-color: #FDFBF7; box-shadow: 0 10px 18px -8px rgba(47,53,43,.6); }

        /* login: the ID card hangs from a lanyard, swings once and catches the light */
        .lanyard { pointer-events: none; position: relative; max-width: 400px; margin: 0 auto; transform-origin: 50% 0; }
        .lanyard .strap { display: block; width: 22px; height: 92px; margin: -58px auto -20px; position: relative; z-index: 2; border-radius: 0 0 6px 6px; background: linear-gradient(90deg, rgba(0,0,0,.18), transparent 30% 70%, rgba(0,0,0,.18)), #3F463A; pointer-events: none; }
        .lanyard .strap::after { content: ""; position: absolute; left: 50%; bottom: -6px; width: 30px; height: 14px; margin-left: -15px; border-radius: 5px; background: linear-gradient(180deg, #D9CBB6, #A89572); box-shadow: 0 2px 4px rgba(47,53,43,.45); }
        .lanyard .idc { box-shadow: 0 26px 40px -26px rgba(47,53,43,.75); }
        .lanyard .idc::after { content: ""; position: absolute; top: -20%; bottom: -20%; width: 34%; left: -50%; transform: skewX(-18deg); background: linear-gradient(90deg, transparent, rgba(255,246,222,.65), transparent); pointer-events: none; }
        #app.is-entering .lanyard { animation: sway 2.4s cubic-bezier(.3,.6,.3,1) both; }
        #app.is-entering .lanyard .idc::after { animation: shine 1.3s .7s ease both; }
        @keyframes sway { 0% { transform: rotate(5deg); } 25% { transform: rotate(-3deg); } 48% { transform: rotate(1.6deg); } 70% { transform: rotate(-.7deg); } 100% { transform: none; } }
        @keyframes shine { to { left: 130%; } }

        /* AI assistant */
        .ai-note { margin-top: 8px; padding: 9px 12px; border-radius: 12px; font-size: 13px; font-weight: 700; background: rgba(86,112,74,.16); overflow-wrap: anywhere; }
        .ai-note.bad { background: rgba(153,80,63,.14); border: 1px solid #99503F; }
        .as-copy { margin-top: 6px; font-size: 11px; font-weight: 700; opacity: .7; text-decoration: underline; cursor: pointer; }
        .as-msg pre { margin: 6px 0; padding: 8px 10px; border-radius: 10px; background: rgba(0,0,0,.08); white-space: pre-wrap; font-size: 12.5px; }
        .as-ideas { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-top: 10px; }
        .as-ideas button { padding: 8px 14px; border-radius: 999px; border: 1px solid #A89572; font-size: 13px; font-weight: 700; line-height: 1.3; cursor: pointer; }
        @media (min-width: 1024px) { .as-log { height: min(58vh, 560px); } }
        .ai-key { display: flex; align-items: center; gap: 8px; width: 100%; min-height: 44px; padding: 0 14px; border-radius: 999px; border: 1px solid #A89572; font-size: 13px; font-weight: 700; cursor: pointer; }
        .ai-key span { flex: 1; text-align: left; } .ai-key.on { background: rgba(86,112,74,.14); } .ai-key b { text-decoration: underline; text-underline-offset: 3px; }
        .as-log { display: flex; flex-direction: column; gap: 8px; height: min(44vh, 420px); min-height: 180px; overflow-y: auto; margin: 10px 0; padding: 4px 2px; font-size: 14px; line-height: 1.5; }
        .as-msg { max-width: 92%; padding: 10px 14px; border-radius: 18px 18px 18px 4px; background: rgba(140,147,119,.16); align-self: flex-start; }
        .as-msg.me { align-self: flex-end; border-radius: 18px 18px 4px 18px; background: #3F463A; color: #F6F1E9; }
        .dark .as-msg.me { background: #D9CBB6; color: #191D17; }
        .as-empty { margin: auto; text-align: center; opacity: .8; line-height: 2; }
        .as-card { margin-top: 8px; padding: 10px 12px; border-radius: 14px; border: 1px solid #A89572; background: rgba(253,251,247,.75); max-height: 190px; overflow-y: auto; font-size: 13px; }
        .dark .as-card { background: rgba(0,0,0,.25); } .as-card li.head { font-weight: 800; } .as-card.danger { border-color: #99503F; border-width: 2px; }
        .as-wait { display: flex; gap: 5px; } .as-wait i { width: 7px; height: 7px; border-radius: 50%; background: currentColor; animation: dot 1s infinite ease-in-out; } .as-wait i:nth-child(2) { animation-delay: .15s; } .as-wait i:nth-child(3) { animation-delay: .3s; }
        @keyframes dot { 50% { opacity: .25; transform: translateY(-3px); } }
        .as-form { display: flex; align-items: flex-end; gap: 8px; } .as-form textarea { flex: 1; min-width: 0; resize: none; }
        .as-clip { display: grid; place-items: center; width: 48px; height: 48px; flex: none; border-radius: 50%; border: 1px solid #A89572; cursor: pointer; } .as-clip:focus-within { outline: 3px solid #A89572; }
        .as-chip { display: inline-flex; align-items: center; gap: 6px; padding: 4px 4px 4px 10px; margin-bottom: 8px; border-radius: 999px; border: 1px solid #A89572; font-size: 12px; font-weight: 700; }
        .as-chip button { width: 28px; height: 28px; font-size: 18px; cursor: pointer; }
        #modal-dialog.dragging, .ai-drop.dragging { outline: 3px dashed #A89572; outline-offset: -6px; }
        .ck { width: 20px; height: 20px; flex: none; accent-color: #3F463A; } .dark .ck { accent-color: #D9CBB6; }

        .weak { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 16px; border-radius: 18px; border: 2px solid #99503F; background: rgba(153,80,63,.10); font-size: 14px; }
        .whatif { border: 1px solid #A89572; border-radius: 22px; }

        /* student planner */
        .plan-days { display: grid; grid-template-columns: repeat(auto-fill, minmax(52px, 1fr)); gap: 8px; }
        .plan-days button { display: grid; justify-items: center; padding: 8px 0; border-radius: 26px; border: 1px solid #A89572; cursor: pointer; transition: transform .12s, background-color .18s; }
        .plan-days button:active { transform: scale(.94); }
        .plan-days b { font-size: 20px; line-height: 1.1; } .plan-days small { font-size: 11px; font-weight: 700; }
        .plan-days button[aria-pressed="true"] { background: #99503F; border-color: #99503F; color: #fff; text-decoration: line-through; }
        .plan-out { display: grid; justify-items: center; gap: 2px; padding: 16px; border-radius: 20px; text-align: center; font-size: 13px; background: #3F463A; color: #F6F1E9; }
        .plan-out strong { font-size: 52px; line-height: 1.1; } .plan-out.low { background: #99503F; }

        .role-chip { flex: none; padding: 2px 10px; border-radius: 999px; font-size: 11px; font-weight: 800; letter-spacing: .08em; background: #3F463A; color: #F6F1E9; }
        .dark .role-chip { background: #D9CBB6; color: #191D17; }
        .bumpbar .avatar.stu b { font-size: 9px; letter-spacing: .04em; }

        /* student identity card: plain and formal */
        .stucard { border-radius: 14px; overflow: hidden; background: #FDFBF7; color: #2F352B; border: 1px solid #D9CBB6; box-shadow: 0 16px 30px -22px rgba(47,53,43,.55); }
        .stucard header { display: flex; align-items: center; gap: 12px; padding: 12px 16px; background: #3F463A; color: #F6F1E9; }
        .stucard header > :first-child { width: 34px; height: 34px; flex: none; padding: 6px; border-radius: 8px; background: #EADFCF; color: #3F463A; }
        .stucard header strong { display: block; font-size: 13px; line-height: 1.3; } .stucard header span { display: block; font-size: 11px; opacity: .85; }
        .stucard-body { padding: 14px 16px 12px; } .stucard h2 { font-size: 22px; line-height: 1.2; padding-bottom: 8px; border-bottom: 1px solid #D9CBB6; overflow-wrap: anywhere; }
        .stucard dl { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 14px; margin-top: 10px; }
        .stucard dt { font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #6C5E43; } .stucard dd { font-size: 14px; font-weight: 700; overflow-wrap: anywhere; }
        .stucard footer { display: flex; justify-content: space-between; padding: 7px 16px; font-size: 10.5px; font-weight: 800; letter-spacing: .12em; background: #EDE5DA; color: #3F463A; }
        .dark .stucard { background: #222720; color: #EDE5D7; border-color: #3b4233; } .dark .stucard h2 { border-color: #3b4233; } .dark .stucard dt { color: #C5B295; } .dark .stucard footer { background: #2b3127; color: #D9CBB6; }

        /* computer side menu: one short row per page, so everything fits without scrolling */
        @media (min-width: 1024px) {
            #app aside.rail { width: 196px !important; padding: 14px 10px !important; }
            #app aside.rail .rail-brand { flex-direction: row; justify-content: flex-start; text-align: left; padding: 0 6px 10px; }
            #app aside.rail nav { margin-top: 8px; min-height: 0; overflow-y: auto; }
            #app aside.rail nav button { flex-direction: row; justify-content: space-between; min-height: 0 !important; padding: 7px 10px !important; font-size: 13px !important; text-align: left; border-radius: 10px !important; }
            #app aside.rail nav button > span:first-child { flex-direction: row; gap: 10px; }
            #app aside.rail nav button > span:first-child svg { width: 17px; height: 17px; }
            #app aside.rail nav button > span + span { position: static; }
            #app aside.rail .rail-foot { padding-top: 8px; }
            #app aside.rail .rail-foot > div:first-child:not(.grid) { flex-direction: row; justify-content: center; gap: 8px; }
            #app aside.rail .rail-foot .grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 4px; }
            #app aside.rail .rail-foot button { min-height: 0 !important; border-radius: 10px !important; padding: 6px 4px !important; font-size: 10.5px !important; gap: 3px; }
        }

        /* calendar on a computer: full width, low rows, so a whole month fits on one screen */
        @media (min-width: 1024px) {
            #app :is(.cal-day-btn, .stu-cal-day) { aspect-ratio: auto !important; width: 100% !important; height: 46px !important; min-height: 0 !important; border-radius: 12px !important; }
        }

        /* large monitors: use the width instead of leaving empty sides */
        @media (min-width: 1536px) { #app main { max-width: 1760px !important; } }

        /* computer screens: normal sized controls, not stretched phone buttons */
        @media (min-width: 1024px) and (pointer: fine) {
            :is(#app, #modal-dialog) :is(button, a).rounded-xl:not(.pa-mark-btn, .cal-day-btn, .stu-cal-day, .att-lec-btn, .day-leaf) { min-height: 36px !important; padding-top: 6px; padding-bottom: 6px; font-size: 13px !important; }
            :is(#app, #modal-dialog) :is(input, select).rounded-xl { min-height: 38px !important; padding-top: 6px; padding-bottom: 6px; font-size: 13.5px; }
            #app .pa-mark-btn { min-height: 34px !important; height: 34px; min-width: 40px; }
            #app .login-sheet { max-width: 420px; width: 100%; } .login-sheet input { min-height: 44px !important; } .login-sheet button[type="submit"] { min-height: 42px !important; font-size: 14px !important; }
            #app .lanyard, #app .idc { max-width: 340px; }
            #app .hero-olive-sand #qa-attend { align-self: center; }
        }

        @media (prefers-reduced-motion: reduce) {
            #app.is-entering .lanyard, .lanyard .idc::after, .as-wait i { animation: none !important; }
            :is(#app, #modal-dialog) :is(button, a), .tile3 i { transition: none !important; }
        }

        @media print {
            body { background: #fff !important; color: #000 !important; background-image: none !important; }
            #app, #toast-stack, #modal-root, #net-bar { display: none !important; }
            #print-area { display: block !important; width: 100% !important; margin: 0 !important; padding: 0 !important; }
            .page-break { page-break-after: always; }
            @page { size: A4 portrait; margin: 8mm 10mm; }
        }
    </style>
    <link rel="stylesheet" href="assets/tailwind.css?v=<?= (int)@filemtime(__DIR__ . '/assets/tailwind.css') ?>">
</head>
<body class="atelier-bg text-olive-900 dark:text-sand-100 min-h-screen flex flex-col transition-colors duration-200 antialiased">
    <div id="net-bar" aria-hidden="true"></div>
    <div id="toast-stack" role="status" aria-live="polite" class="fixed bottom-[158px] lg:bottom-24 right-4 z-[60] flex flex-col gap-2 max-w-sm w-[calc(100%-2rem)] pointer-events-none"></div>
    <div id="modal-root" class="fixed inset-0 bg-[#191D17]/70 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div id="modal-dialog" role="dialog" aria-modal="true" aria-label="Window" tabindex="-1" data-tilt="modal" class="tilt-3d lux-rim glass-panel border border-olive-700/20 dark:border-sand-300/20 rounded-3xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto p-5 sm:p-6"></div>
    </div>
    <div id="print-area" class="hidden"></div>
    <div id="app" class="flex-1 flex flex-col"></div>

    <script>
    (() => {
        'use strict';
        const API_BASE = window.APP_CONFIG?.apiBase || 'backend.php';
        const WEEKDAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const WORKING_DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const MONTHS_FULL = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

        // FULL SUBJECT NAME MAP (Guaranteed everywhere in UI)
        const SUBJECT_FULL = {
            DWDM: 'Data Warehousing and Data Mining',
            CSPS: 'Communication and Soft Skills for Professional Success',
            MAD:  'Mobile Application Development',
            DMM:  'Digital Marketing & Management',
            NS:   'Network Security',
            MENT: 'Mentoring'
        };
        const fullSub = (code, fallback = '') => {
            const c = String(code || '').trim().toUpperCase();
            if (SUBJECT_FULL[c]) return SUBJECT_FULL[c];
            return fallback ? String(fallback).replace(/\s*\(.*?\).*$/, '').trim() || fallback : c;
        };

        const ATLAS_SVG = (col = '#3F463A') => `
            <svg viewBox="0 0 120 120" class="w-full h-full block" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M56 14 C56 14 48 16 44 26 L19 82 L37 82 L56 39 Z" fill="${col}"/>
                <path d="M64 14 C64 14 72 16 76 26 L101 82 L83 82 L64 39 Z" fill="${col}"/>
                <path d="M16 90 L55 90 L55 97 C42 97 37 101 33 112 L9 112 Z" fill="${col}"/>
                <path d="M104 90 L65 90 L65 97 C78 97 83 101 87 112 L111 112 Z" fill="${col}"/>
            </svg>`;
        const LOGO_MARK = `<div class="w-10 h-10 rounded-2xl bg-sand-300 border border-olive-700/15 p-1.5 flex items-center justify-center shadow-sm shrink-0">${ATLAS_SVG('#3F463A')}</div>`;
        const LOGO_SIDE = `<div class="w-10 h-10 rounded-2xl bg-sand-300 p-1.5 flex items-center justify-center shadow-md shrink-0">${ATLAS_SVG('#3F463A')}</div>`;

        const ICONS = {
            grid: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>`,
            check: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>`,
            users: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`,
            inbox: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>`,
            filter: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>`,
            calendar: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>`,
            layers: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>`,
            audit: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>`,
            spark: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 3-1.9 5.8L4.3 10.7l5.8 1.9L12 18.4l1.9-5.8 5.8-1.9-5.8-1.9L12 3z"/></svg>`,
            print: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>`,
            key: `<svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg>`,
            eye: `<svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`,
            logout: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>`,
            edit: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>`,
            more: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg>`,
            sun: `<svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>`,
            moon: `<svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>`,
            sliders: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/></svg>`,
            clock: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`,
            file: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>`,
            plus: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>`,
            upload: `<svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>`,
            download: `<svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>`,
            umbrella: `<svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 12a11.05 11.05 0 0 0-22 0zm-5 7a3 3 0 0 1-6 0v-7"/></svg>`,
            lock: `<svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>`,
            whatsapp: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 8.4 8.4 0 0 1-4-1L3 21l2.1-5.3A8.4 8.4 0 0 1 4 11.5 8.5 8.5 0 0 1 20.9 9"/></svg>`,
            ban: `<svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.9" y1="4.9" x2="19.1" y2="19.1"/></svg>`,
            kebab: `<svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="currentColor"><circle cx="12" cy="5" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="12" cy="19" r="1.8"/></svg>`,
        };

        const CLS = {
            card: 'tilt-3d lux-rim glass-panel border border-olive-700/15 dark:border-sand-300/15 rounded-3xl',
            cardSoft: 'tilt-3d glass-panel border border-olive-700/15 dark:border-sand-300/15 rounded-2xl',
            inp: 'w-full px-3.5 py-2.5 rounded-xl border border-olive-700/20 dark:border-sand-300/20 bg-sand-50/90 dark:bg-olive-950/75 text-olive-900 dark:text-sand-100 placeholder:text-olive-400 dark:placeholder:text-sand-400/50 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-olive-700/35 dark:focus:ring-sand-300/40 transition',
            lbl: 'block text-[12px] font-bold uppercase tracking-widest text-olive-600 dark:text-sand-300/80 mb-1.5',
            btnSec: 'inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl border border-olive-700/20 dark:border-sand-300/20 bg-sand-50/80 dark:bg-olive-900/60 text-olive-800 dark:text-sand-200 text-xs font-bold hover:border-olive-700 dark:hover:border-sand-300 transition cursor-pointer',
            btnPri: 'btn-main inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-olive-700 hover:bg-olive-800 dark:bg-sand-300 dark:hover:bg-sand-200 text-sand-100 dark:text-olive-950 text-xs font-extrabold shadow-sm transition cursor-pointer',
            btnSand: 'btn-main inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-sand-300 hover:bg-sand-200 text-olive-900 text-xs font-extrabold shadow-sm transition cursor-pointer',
            btnDanger: 'inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-terra-500 hover:bg-terra-600 text-white text-xs font-extrabold shadow-sm transition cursor-pointer',
            pillWrap: 'inline-flex rounded-xl bg-sand-200/80 dark:bg-olive-950/80 border border-olive-700/15 dark:border-sand-300/15 p-1'
        };

        const todayYMD = () => { const d = new Date(); return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`; };

        const state = {
            loading: true, dbHealthy: null, csrfToken: '', session: null,
            loginTab: 'student', loginBusy: false,
            forceNewPasswordMode: false,
            darkMode: localStorage.getItem('atlas_theme3') === 'dark',
            mobileMoreOpen: false,
            adminSection: 'dashboard', activeDivisionId: 1,
            divisions: [], totalStudentsAllDivs: 0, students: [], timetable: [], holidays: [], attendanceDays: [],
            pendingRequestsCount: 0, adminRequests: [],
            schedules: [], activeScheduleId: 1,
            dashboardSeries: [], adminGranularity: 'daily',
            calYear: new Date().getFullYear(), calMonth: new Date().getMonth(),
            stuCalYear: new Date().getFullYear(), stuCalMonth: new Date().getMonth(), stuSelectedCalDate: '',
            attDate: todayYMD(), attWeekPattern: 'W124', attScheduleId: 0, attDayData: null,
            workingMarks: {}, workingWholeAbsent: new Set(), selectedLectureId: null,
            editingFinalized: false, attDirty: false, attKey: '',
            studentSearch: '', showStudentPasswords: false, pctFilterQuery: '',
            ttWeekPattern: 'W124', ttScheduleId: 0,
            auditLogs: [],
            stuSection: 'overview', stuScope: 'semester', stuGranularity: 'daily', stuHistoryFilter: 'ALL', stuSchedWeekPattern: 'W124',
            stuPortalData: null, expandedDayDates: new Set(), simAttend: 10, simMiss: 0,
            policyMode: 'BLUEPRINT', allOverReport: null, aoLoading: false, aoUpto: '', aoSearch: '', aoBelow: '', aoOn: 'all', aoSort: 'roll', waScope: 'DAILY', waTargets: [], waInfo: null, waLoading: false, waDate: todayYMD(), waMonth: todayYMD().slice(0, 7), waThreshold: '75', waSearch: '', waSkipped: new Set(),
            waWho: ['S', 'P', 'B'].includes(localStorage.getItem('atlas_wa_who')) ? localStorage.getItem('atlas_wa_who') : 'B',
            waLangS: localStorage.getItem('atlas_wa_lang_s') === 'gu' ? 'gu' : 'en', waLangP: localStorage.getItem('atlas_wa_lang_p') === 'en' ? 'en' : 'gu',
            letterLang: 'gu', letterPct: '75', aiChat: [], aiBusy: false, planMonth: 0, planMiss: new Set(), defaultSecrets: []
        };
        let activeChart = null;
        let lastScreen = '', isEntering = false;

        const esc = (s) => s == null ? '' : String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
        const parseYMD = (ymd) => { const p = String(ymd || '').split('-').map(Number); return (p.length === 3 && !p.some(isNaN)) ? new Date(p[0], p[1] - 1, p[2]) : new Date(); };
        const fmtDate = (ymd) => parseYMD(ymd).toLocaleDateString('en-IN', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
        const fmtDateLong = (ymd) => parseYMD(ymd).toLocaleDateString('en-IN', { day: '2-digit', month: 'long', year: 'numeric' });
        const fmtTime = (s, e) => {
            const t12 = (hm) => { const p = String(hm || '').slice(0, 5).split(':'); if (p.length !== 2) return hm; let h = parseInt(p[0], 10); const ap = h >= 12 ? 'PM' : 'AM'; h = h === 0 ? 12 : (h > 12 ? h - 12 : h); return `${String(h).padStart(2, '0')}:${p[1]} ${ap}`; };
            return `${t12(s)} – ${t12(e)}`;
        };
        const initials = (n) => { const p = String(n || 'ST').trim().split(/\s+/); return p.length === 1 ? p[0].slice(0, 2).toUpperCase() : (p[0][0] + p[p.length - 1][0]).toUpperCase(); };
        const avatarCls = (seed) => {
            const c = ['bg-olive-700 text-sand-100 dark:bg-sand-300 dark:text-olive-900', 'bg-sand-300 text-olive-900 dark:bg-olive-700 dark:text-sand-100', 'bg-olive-500 text-sand-50 dark:bg-sand-400 dark:text-olive-950'];
            let sum = 0; for (const ch of String(seed || '')) sum += ch.charCodeAt(0); return c[sum % c.length];
        };

        // Live Number Roll-Up (Dashboard V14 Effect)
        function animateCounters() {
            if (!isEntering) return;
            if (window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) return;
            document.querySelectorAll('[data-count]').forEach(el => {
                const target = parseFloat(el.dataset.count);
                if (isNaN(target)) return;
                const suffix = el.dataset.suffix || '';
                const dec = el.dataset.dec ? Number(el.dataset.dec) : 0;
                const dur = 520, start = performance.now();
                const step = (now) => {
                    const p = Math.min(1, (now - start) / dur);
                    const ease = 1 - Math.pow(1 - p, 3);
                    const cur = target * ease;
                    el.textContent = (dec > 0 ? cur.toFixed(dec) : Math.round(cur)) + suffix;
                    if (p < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            });
        }

        let activeTiltEl = null, tiltRafId = 0, pendingTiltEvent = null;
        function resetTilt(el) { if (el) { el.classList.remove('is-tilting'); el.style.transform = ''; } }
        function processTilt() {
            tiltRafId = 0; const e = pendingTiltEvent; if (!e) return;
            if (e.buttons === 1 && e.target?.tagName === 'INPUT' && e.target.type === 'range') return;
            const el = e.target?.closest?.('.tilt-3d') || null;
            if (activeTiltEl && activeTiltEl !== el) { resetTilt(activeTiltEl); activeTiltEl = null; }
            if (!el) return;
            const r = el.getBoundingClientRect(); if (r.width < 20 || r.height < 20 || r.height > 420 || el.dataset.tilt === 'wide' || el.querySelector('input, select') || el.id === 'modal-dialog') { resetTilt(el); return; } // tall cards and forms stay flat
            const nx = (e.clientX - r.left) / r.width, ny = (e.clientY - r.top) / r.height, mode = el.dataset.tilt || 'card';
            let maxX = 4.0, maxY = 4.8, lift = 1.008;
            if (mode === 'hero') { maxX = 6.2; maxY = 7.0; lift = 1.012; }
            else if (mode === 'modal') { maxX = 2.4; maxY = 3.0; lift = 1.004; }
            else if (mode === 'wide' || r.width > 680) { maxX = 1.0; maxY = 1.3; lift = 1.001; }
            el.style.setProperty('--mx', `${(nx * 100).toFixed(1)}%`);
            el.style.setProperty('--my', `${(ny * 100).toFixed(1)}%`);
            el.classList.add('is-tilting');
            el.style.transform = `perspective(1200px) rotateX(${((ny - 0.5) * -2 * maxX).toFixed(2)}deg) rotateY(${((nx - 0.5) * 2 * maxY).toFixed(2)}deg) scale3d(${lift},${lift},1)`;
            activeTiltEl = el;
        }
        function initUniversal3DTilt() {
            if (!window.matchMedia?.('(pointer: fine)').matches) return;
            document.addEventListener('pointermove', (e) => { pendingTiltEvent = e; if (!tiltRafId) tiltRafId = requestAnimationFrame(processTilt); }, { passive: true });
            document.addEventListener('pointerleave', () => { resetTilt(activeTiltEl); activeTiltEl = null; });
        }

        // 9876543210, 09876543210 or +91 98765 43210 -> 9876543210; '' when it is not a valid Indian mobile number.
        function normalizeMobile(raw) {
            let d = String(raw || '').replace(/\D/g, '');
            if (d.length === 12 && d.startsWith('91')) d = d.slice(2); else if (d.length === 11 && d[0] === '0') d = d.slice(1);
            return /^[6-9]\d{9}$/.test(d) ? d : '';
        }
        function buildWhatsAppUrl(phone, message) {
            const digits = String(phone || '').replace(/\D/g, ''), enc = encodeURIComponent(String(message || ''));
            if (digits.length === 10) return `https://wa.me/91${digits}?text=${enc}`;
            return digits.length > 10 ? `https://wa.me/${digits}?text=${enc}` : `https://wa.me/?text=${enc}`;
        }
        function applyTheme() {
            document.documentElement.classList.toggle('dark', state.darkMode);
            localStorage.setItem('atlas_theme3', state.darkMode ? 'dark' : 'light');
        }
        function toast(msg, type = 'info') {
            const stack = document.getElementById('toast-stack'); if (!stack) return;
            const bg = { success: 'bg-olive-700 text-sand-100 border border-sand-300/30', danger: 'bg-terra-600 text-white', warning: 'bg-ochre-500 text-olive-950', info: 'bg-olive-900 text-sand-100' }[type] || 'bg-olive-900 text-sand-100';
            const el = document.createElement('div');
            el.className = `pointer-events-auto px-4 py-3 rounded-2xl shadow-lg text-xs font-semibold ${bg} stagger-in`;
            el.textContent = msg; stack.replaceChildren(el); setTimeout(() => el.remove(), 3500);
        }
        let modalOnClose = null, modalOpener = null;
        const isModalOpen = () => !document.getElementById('modal-root').classList.contains('hidden');
        function openModal(html, maxW = 'max-w-lg', extraCls = '') {
            const root = document.getElementById('modal-root'), dlg = document.getElementById('modal-dialog');
            if (!isModalOpen()) modalOpener = document.activeElement;
            dlg.className = `tilt-3d lux-rim glass-panel border border-olive-700/20 dark:border-sand-300/20 rounded-3xl shadow-2xl w-full ${maxW} max-h-[90vh] overflow-y-auto p-5 sm:p-6 outline-none ${extraCls}`;
            dlg.style.transform = ''; dlg.innerHTML = html; dlg.scrollTop = 0; root.classList.remove('hidden'); root.classList.add('flex'); document.body.style.overflow = 'hidden'; dlg.focus({ preventScroll: true }); return dlg;
        }
        function closeModal() {
            if (!isModalOpen()) return;
            const r = document.getElementById('modal-root'), dlg = document.getElementById('modal-dialog'); resetTilt(dlg); r.classList.add('hidden'); r.classList.remove('flex'); document.body.style.overflow = '';
            const cb = modalOnClose; modalOnClose = null; if (cb) cb();
            if (modalOpener?.isConnected) modalOpener.focus({ preventScroll: true });
        }
        document.getElementById('modal-root').addEventListener('pointerdown', (e) => { if (e.target.id === 'modal-root') closeModal(); });
        document.addEventListener('keydown', (e) => { if (e.key !== 'Escape') return; if (isModalOpen()) closeModal(); else if (state.mobileMoreOpen) { state.mobileMoreOpen = false; render(); } });
        function confirmModal({ title, message, confirmText = 'Confirm', cancelText = 'Cancel', danger = false }) {
            return new Promise((resolve) => {
                const dlg = openModal(`<h3 class="text-lg font-extrabold mb-2">${esc(title)}</h3><p class="text-sm text-olive-600 dark:text-sand-200/80">${esc(message)}</p><div class="flex justify-end gap-2 mt-6"><button type="button" id="cm-no" class="${CLS.btnSec} min-h-[44px]">${esc(cancelText)}</button><button type="button" id="cm-yes" class="${danger ? CLS.btnDanger : CLS.btnPri} min-h-[44px]">${esc(confirmText)}</button></div>`);
                modalOnClose = () => resolve(false);
                dlg.querySelector('#cm-no').onclick = closeModal;
                dlg.querySelector('#cm-yes').onclick = () => { modalOnClose = null; closeModal(); resolve(true); };
            });
        }
        let netCount = 0;
        async function netFetch(...args) { netCount++; document.body.classList.add('busy'); try { return await fetch(...args); } catch (_) { throw new Error('Cannot reach the server. Check that Apache and MySQL are running.'); } finally { if (--netCount === 0) document.body.classList.remove('busy'); } }
        async function triggerA4Print(htmlContent, landscape = false) {
            const area = document.getElementById('print-area'); if (!area) return; area.innerHTML = `${landscape ? '<style>@page { size: A4 landscape; }</style>' : ''}${htmlContent}`;
            // Wait for the logos and the Gujarati font, so the first print is complete.
            await Promise.race([Promise.all([...[...area.querySelectorAll('img')].map(i => i.decode().catch(() => {})), document.fonts?.load("700 14px 'Noto Sans Gujarati'", 'અ').catch(() => {}), document.fonts?.load("400 14px 'Noto Sans Gujarati'", 'અ').catch(() => {})]), new Promise(r => setTimeout(r, 2500))]);
            setTimeout(() => window.print(), 60);
        }

        async function apiGet(action, params = {}) {
            const url = new URL(API_BASE, window.location.href); url.searchParams.set('action', action); url.searchParams.set('_ts', String(Date.now()));
            Object.entries(params).forEach(([k, v]) => { if (v != null) url.searchParams.set(k, String(v)); });
            const res = await netFetch(url.toString(), { method: 'GET', credentials: 'same-origin', cache: 'no-store', headers: { Accept: 'application/json' } });
            const rawText = await res.text();
            let data;
            try {
                data = JSON.parse(rawText);
            } catch (_) {
                throw new Error(`Server returned HTML instead of JSON from ${url.pathname} (HTTP ${res.status}). Check that backend.php exists in the same folder.`);
            } if (data.csrf_token) state.csrfToken = data.csrf_token;
            if (res.status === 401 && action !== 'session' && action !== 'health') { state.session = null; applyTheme(); render(); throw new Error(data.error || 'Session expired.'); }
            if (!res.ok || !data.ok) throw new Error(data.error || `Request failed (${res.status})`);
            return data;
        }
        const inFlight = new Map();
        function apiPost(action, payload = {}) {
            const key = action + JSON.stringify(payload); if (inFlight.has(key)) return inFlight.get(key);
            const job = sendPost(action, payload).finally(() => inFlight.delete(key)); inFlight.set(key, job); return job;
        }
        async function sendPost(action, payload = {}, isRetry = false) {
            if (!state.csrfToken) { try { await apiGet('health'); } catch (_) {} }
            const url = new URL(API_BASE, window.location.href); url.searchParams.set('action', action);
            const res = await netFetch(url.toString(), { method: 'POST', credentials: 'same-origin', cache: 'no-store', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-Token': state.csrfToken || '' }, body: JSON.stringify({ ...payload, csrf_token: state.csrfToken || '' }) });
            const rawText = await res.text();
            let data;
            try {
                data = JSON.parse(rawText);
            } catch (_) {
                throw new Error(`Server returned HTML instead of JSON from ${url.pathname} (HTTP ${res.status}). Check that backend.php exists in the same folder.`);
            } if (data.csrf_token) state.csrfToken = data.csrf_token;
            if (res.status === 403 && !isRetry && /token/i.test(data.error || '')) { try { await apiGet('health'); } catch (_) {} return sendPost(action, payload, true); }
            if (res.status === 401 && !['login_admin', 'login_student'].includes(action)) { state.session = null; applyTheme(); render(); throw new Error(data.error || 'Session expired.'); }
            if (!res.ok || !data.ok) throw new Error(data.error || `Request failed (${res.status})`);
            return data;
        }

        function getDivisionsList() { return state.divisions.length ? state.divisions : [{ id: 1, name: '6-D', course: 'BCA', semester: 'VI', classroom: 'CR-12', remainingLectures: 24, isMain: true, studentCount: state.students.length }]; }
        function getActiveDiv() { const l = getDivisionsList(); return l.find(d => Number(d.id) === Number(state.activeDivisionId)) || l.find(d => d.isMain) || l[0]; }
        function getSchedulesList() { return state.schedules.length ? state.schedules : [{ id: 1, divisionId: getActiveDiv().id, name: 'Schedule 1', isActive: true }]; }
        function parsePercentageThreshold(raw) { const m = String(raw || '').match(/(\d+(?:\.\d+)?)/); if (!m) return null; const v = parseFloat(m[1]); return (!isNaN(v) && v >= 0 && v <= 100.01) ? v : null; }

        // =========================================================================
        // INSTALL ATLAS AS AN APP
        // =========================================================================
        let installPrompt = null;
        const isInstalled = () => window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
        const isIos = () => /iphone|ipad|ipod/i.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
        const isPhone = () => isIos() || /android/i.test(navigator.userAgent);
        const canOfferInstall = () => !isInstalled() && Boolean(installPrompt || isPhone());
        window.addEventListener('beforeinstallprompt', (e) => { e.preventDefault(); installPrompt = e; updateInstallButtons(); });
        window.addEventListener('appinstalled', () => { installPrompt = null; updateInstallButtons(); toast('ATLAS is installed. Open it from your home screen.', 'success'); });
        function updateInstallButtons() { document.querySelectorAll('.install-app').forEach(b => b.classList.toggle('hidden', !canOfferInstall())); }
        const installFab = () => `<button type="button" class="install-app ${canOfferInstall() ? '' : 'hidden'} fixed right-4 z-30 min-h-[50px] px-5 rounded-2xl bg-olive-700 dark:bg-sand-300 text-sand-100 dark:text-olive-950 border border-sand-300/40 shadow-2xl text-sm font-extrabold flex items-center gap-2 cursor-pointer" style="bottom:calc(16px + env(safe-area-inset-bottom, 0px))">${ICONS.download}<span>Install ATLAS</span></button>`;
        async function installApp() {
            if (installPrompt) { const p = installPrompt; installPrompt = null; p.prompt(); await p.userChoice.catch(() => {}); updateInstallButtons(); return; }
            // No install window from the browser (iPhone, or a browser without support): show how to do it by hand.
            const steps = isIos() ? ['Open this page in Safari.', 'Tap the Share button (square with an arrow).', 'Tap "Add to Home Screen", then "Add".'] : ['Open this page in Chrome (not inside WhatsApp or Instagram).', 'Tap the three dots at the top right.', 'Tap "Install app" or "Add to Home screen".'];
            const dlg = openModal(`<h3 class="text-lg font-extrabold mb-3">Install ATLAS</h3>${window.isSecureContext ? '' : '<p class="p-3 mb-3 rounded-xl bg-ochre-500/20 text-sm">This address is not secure (http). Installing works on the live https website.</p>'}<ol class="space-y-2.5 mb-5">${steps.map((s, i) => `<li class="flex gap-3 items-start text-sm"><span class="w-7 h-7 shrink-0 rounded-full bg-olive-700 dark:bg-sand-300 text-sand-100 dark:text-olive-950 font-extrabold flex items-center justify-center">${i + 1}</span><span class="pt-1">${s}</span></li>`).join('')}</ol><button type="button" id="ins-ok" class="${CLS.btnPri} w-full min-h-[46px]">OK</button>`, 'max-w-sm');
            dlg.querySelector('#ins-ok').onclick = closeModal;
        }
        document.addEventListener('click', (e) => { if (e.target.closest?.('.install-app')) installApp(); });
        if ('serviceWorker' in navigator && window.isSecureContext) window.addEventListener('load', () => navigator.serviceWorker.register('sw.js').catch(() => {}));

        async function bootApp() {
            state.loading = true; render();
            try {
                // Always fetch fresh health + CSRF token, and clear any leftover session
                // so opening localhost ALWAYS shows the Login screen first.
                const health = await apiGet('health');
                state.dbHealthy = Boolean(health.dbReady);
                const sess = await apiGet('session');
                if (sess.authenticated) {
                    try { await apiPost('logout'); } catch (_) {}
                }
                state.session = null;
                state.forceNewPasswordMode = false;
            } catch (err) {
                state.session = null;
                state.dbHealthy = false;
                toast(err.message || 'Unable to connect to backend.php.', 'danger');
            } finally {
                state.loading = false;
                applyTheme();
                render();
            }
        }

        async function loadAdminData(divIdOverride = null) {
            const targetDiv = divIdOverride || state.activeDivisionId || 0;
            const boot = await apiGet('bootstrap_admin', targetDiv > 0 ? { division_id: targetDiv } : {});
            if (boot.admin && state.session?.role === 'admin') { state.session.user = boot.admin; }
            state.divisions = boot.divisions || [];
            const mainDiv = state.divisions.find(d => d.isMain) || state.divisions[0];
            state.activeDivisionId = Number(boot.activeDivisionId || mainDiv?.id || 1);
            state.totalStudentsAllDivs = boot.totalStudentsAllDivs || 0;
            state.pendingRequestsCount = boot.pendingRequestsCount || 0;
            state.students = boot.students || []; state.timetable = boot.timetable || []; state.holidays = boot.holidays || []; state.attendanceDays = boot.attendanceDays || [];
            state.policyMode = boot.policyMode === 'REAL' ? 'REAL' : 'BLUEPRINT'; state.defaultSecrets = boot.defaultSecrets || [];
            state.schedules = boot.schedules || [{ id: 1, divisionId: state.activeDivisionId, name: 'Schedule 1', isActive: true }];
            state.activeScheduleId = Number(boot.activeScheduleId || state.schedules[0].id);
            if (!state.schedules.some(s => Number(s.id) === Number(state.ttScheduleId))) state.ttScheduleId = state.activeScheduleId;
            if (!state.schedules.some(s => Number(s.id) === Number(state.attScheduleId))) state.attScheduleId = state.activeScheduleId;
            const dayRec = state.attendanceDays.find(d => d.attendance_date === state.attDate && Number(d.total_count) > 0);
            if (!state.attDirty && !state.editingFinalized && dayRec?.week_pattern) state.attWeekPattern = dayRec.week_pattern;
            const [statsRes] = await Promise.all([apiGet('dashboard_stats', { division_id: state.activeDivisionId, granularity: state.adminGranularity }), loadAttendanceDay(false)]);
            state.dashboardSeries = statsRes.series || [];
        }

        const attKeyOf = () => [getActiveDiv().id, state.attDate, state.attScheduleId, state.attWeekPattern].join('|');
        // Marks that are not saved yet survive a reload of the same day (skipLec: this lecture starts fresh).
        async function loadAttendanceDay(shouldRender = true, explicitSchedId = 0, skipLec = 0) {
            try {
                const params = { division_id: getActiveDiv().id, date: state.attDate, week_pattern: state.attWeekPattern };
                if (explicitSchedId > 0) params.schedule_id = explicitSchedId;
                const res = await apiGet('attendance_day', params);
                state.attDayData = res; if (res.scheduleId) state.attScheduleId = Number(res.scheduleId);
                const wholeSet = new Set((res.wholeAbsentIds || []).map(Number)), marks = {}, key = attKeyOf(), sameDay = state.attKey === key, keep = state.attDirty && sameDay;
                (res.lectures || []).forEach(lec => {
                    const lid = String(lec.id), old = keep && Number(lid) !== Number(skipLec) ? state.workingMarks[lid] : null; marks[lid] = {};
                    state.students.forEach(stu => {
                        const sid = String(stu.id), savedVal = res.marks?.[lid]?.[sid];
                        marks[lid][sid] = old ? (old[sid] || '') : ['P', 'A'].includes(savedVal) ? savedVal : (wholeSet.has(Number(stu.id)) ? 'A' : '');
                    });
                });
                state.workingMarks = marks; state.workingWholeAbsent = new Set(); state.attKey = key;
                if (!keep) { state.attDirty = false; if (!(skipLec && sameDay)) state.editingFinalized = false; }
                state.selectedLectureId = (res.lectures || []).length > 0 ? (res.lectures.some(l => String(l.id) === String(state.selectedLectureId)) ? state.selectedLectureId : String(res.lectures[0].id)) : null;
            } catch (err) { toast(err.message, 'danger'); }
            if (shouldRender) render();
        }
        async function canLeaveMarks() {
            if (!state.attDirty) return true;
            const ok = await confirmModal({ title: 'Leave without saving?', message: `The marks for ${fmtDate(state.attKey.split('|')[1])} are not saved yet.`, confirmText: 'Discard marks', cancelText: 'Keep marking', danger: true });
            if (ok) state.attDirty = false; else render();
            return ok;
        }
        async function openAttendanceDate(ymd, schedId = 0, week = '') {
            if (!ymd || !await canLeaveMarks()) return;
            state.attDate = ymd;
            // A recorded day opens with the timetable and week it was marked with.
            const rec = state.attendanceDays.find(d => d.attendance_date === ymd && Number(d.total_count) > 0);
            state.attWeekPattern = week || rec?.week_pattern || 'W124'; if (!schedId && rec) schedId = Number(rec.schedule_id) || 0;
            const dt = parseYMD(ymd); state.calYear = dt.getFullYear(); state.calMonth = dt.getMonth();
            await loadAttendanceDay(false, schedId); if (state.adminSection !== 'attendance') goSection('attendance'); else render();
        }
        const stepDay = (ymd, step) => { const d = parseYMD(ymd); do d.setDate(d.getDate() + step); while (d.getDay() === 0); return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`; };
        const isCancelledLec = (id) => (state.attDayData?.cancelledSlotIds || []).map(Number).includes(Number(id));
        const activeLecs = () => (state.attDayData?.lectures || []).filter(l => !isCancelledLec(l.id));
        const lecCount = (id) => { const v = state.students.map(s => state.workingMarks[String(id)]?.[String(s.id)] || ''), p = v.filter(x => x === 'P').length, a = v.filter(x => x === 'A').length; return { p, a, left: v.length - p - a, total: v.length }; };
        const isAttLocked = () => state.attDayData?.dayRecord?.status === 'FINALIZED' && !state.editingFinalized;
        const hasWeek3 = (schedId) => state.timetable.some(t => Number(t.scheduleId) === Number(schedId) && t.weekPattern === 'W3');
        const nextLec = () => { const l = activeLecs(), i = l.findIndex(x => String(x.id) === String(state.selectedLectureId)); return [...l.slice(i + 1), ...l.slice(0, Math.max(i, 0))].find(x => lecCount(x.id).left) || null; };

        // Open a section, remember it for the phone Back button, then load its data.
        const sectionLoaders = { audit: () => loadAuditLogs(), requests: () => loadAdminRequests(), all_over: () => loadAllOverReport(), whatsapp: () => loadWhatsappTargets() };
        async function goSection(sec, push = true) {
            const isStu = state.session?.role === 'student', key = isStu ? 'stuSection' : 'adminSection';
            if (sec === 'letters') { if (state.mobileMoreOpen) { state.mobileMoreOpen = false; render(); } return openLettersModal(); }
            if (sec === 'assistant') { if (state.mobileMoreOpen) { state.mobileMoreOpen = false; render(); } return openAssistantModal(); }
            if (push && state[key] !== sec) history.pushState({ sec }, '');
            state[key] = sec; state.mobileMoreOpen = false; render(); window.scrollTo(0, 0);
            if (!isStu && sectionLoaders[sec]) await sectionLoaders[sec]();
        }
        window.addEventListener('popstate', (e) => {
            if (!state.session || state.forceNewPasswordMode) return;
            const cur = state.session.role === 'student' ? state.stuSection : state.adminSection;
            if (isModalOpen() || state.mobileMoreOpen) { closeModal(); state.mobileMoreOpen = false; history.pushState({ sec: cur }, ''); render(); return; }
            if (e.state?.sec) goSection(e.state.sec, false);
        });
        window.addEventListener('beforeunload', (e) => { if (state.attDirty && state.session) { e.preventDefault(); e.returnValue = ''; } });

        async function loadAdminRequests() {
            try { const r = await apiGet('list_attendance_requests', { division_id: getActiveDiv().id }); state.adminRequests = r.requests || []; state.pendingRequestsCount = state.adminRequests.filter(x => x.status === 'PENDING').length; render(); }
            catch (err) { toast(err.message, 'danger'); }
        }
        async function refreshDashboardGraph() { try { const r = await apiGet('dashboard_stats', { division_id: getActiveDiv().id, granularity: state.adminGranularity }); state.dashboardSeries = r.series || []; } catch (_) {} }
        async function loadAuditLogs() { try { const r = await apiGet('audit_logs'); state.auditLogs = r.logs || []; render(); } catch (err) { toast(err.message, 'danger'); } }

        async function setPolicyMode(mode) {
            try { await apiPost('set_policy_mode', { mode }); state.policyMode = mode; await loadAdminData(getActiveDiv().id); if (state.adminSection === 'whatsapp') await loadWhatsappTargets(); else if (state.adminSection === 'all_over') await loadAllOverReport(); render(); }
            catch (err) { toast(err.message, 'danger'); render(); }
        }
        let aoLoadSeq = 0;
        async function loadAllOverReport() {
            const seq = ++aoLoadSeq; state.aoLoading = true; render();
            try {
                const r = await apiGet('all_over_report', { division_id: getActiveDiv().id, ...(state.aoUpto ? { upto: state.aoUpto } : {}) });
                if (seq !== aoLoadSeq) return; // a newer date or division was chosen meanwhile
                state.allOverReport = r; if (state.aoOn !== 'all' && !r.months.some(m => m.ym === state.aoOn)) state.aoOn = 'all';
            } catch (err) { if (seq === aoLoadSeq) { state.allOverReport = null; toast(err.message, 'danger'); } }
            if (seq === aoLoadSeq) { state.aoLoading = false; render(); }
        }
        const aoPolicy = () => state.policyMode;
        // One value of a student for a month ('all' = total): percentage, present and total under the chosen policy.
        function aoCell(r, ym) {
            const real = aoPolicy() === 'REAL', m = ym === 'all' ? null : r.months.find(x => x.ym === ym);
            if (ym !== 'all' && !m) return { pct: null, p: 0, t: 0 };
            const [pct, p, t] = m ? (real ? [m.pct, m.present, m.total] : [m.dayPct, m.dayPresent, m.dayTotal]) : real ? [r.realPct, r.realPresent, r.realTotal] : [r.blueprintPct, r.blueprintPresent, r.blueprintTotal];
            return { pct: t > 0 ? Number(pct) : null, p, t };
        }
        function aoVisibleRows() {
            const q = state.aoSearch.trim().toLowerCase(), below = parsePercentageThreshold(state.aoBelow);
            const list = (state.allOverReport?.rows || []).filter(r => (!q || [r.fullName, r.rollNumber, r.enrollmentNumber].some(x => String(x).toLowerCase().includes(q))) && (below === null || (aoCell(r, state.aoOn).pct !== null && aoCell(r, state.aoOn).pct < below)));
            const v = (r) => aoCell(r, state.aoOn).pct ?? 999;
            return state.aoSort === 'low' ? [...list].sort((a, b) => v(a) - v(b)) : state.aoSort === 'high' ? [...list].sort((a, b) => (aoCell(b, state.aoOn).pct ?? -1) - (aoCell(a, state.aoOn).pct ?? -1)) : list;
        }

        let waLoadSeq = 0;
        async function loadWhatsappTargets() {
            const seq = ++waLoadSeq, scope = state.waScope, params = { division_id: getActiveDiv().id, scope };
            if (scope === 'DAILY') params.date = state.waDate; else params.threshold = parsePercentageThreshold(state.waThreshold) ?? 75;
            if (scope === 'MONTHLY') params.month = state.waMonth;
            state.waLoading = true; state.waTargets = []; state.waInfo = null; state.waSkipped = new Set(); render();
            try {
                const r = await apiGet('whatsapp_targets', params);
                if (seq !== waLoadSeq) return; // a newer date or filter was chosen meanwhile
                state.waTargets = r.targets || []; state.waInfo = r;
            } catch (err) { if (seq === waLoadSeq) toast(err.message, 'danger'); }
            if (seq === waLoadSeq) { state.waLoading = false; render(); }
        }

        // ---- WhatsApp: which chats were already opened (kept in this browser, per class + report) ----
        const waListKey = () => [getActiveDiv().id, state.waScope, state.waScope === 'DAILY' ? state.waDate : state.waScope === 'MONTHLY' ? state.waMonth : todayYMD()].join('|');
        function waOpenedStore() { try { return JSON.parse(localStorage.getItem('atlas_wa_opened') || '{}') || {}; } catch (_) { return {}; } }
        const waOpenedSet = () => new Set(waOpenedStore()[waListKey()] || []);
        function waSaveOpened(set) {
            const all = waOpenedStore(), key = waListKey(); delete all[key]; if (set.size) all[key] = [...set];
            localStorage.setItem('atlas_wa_opened', JSON.stringify(Object.fromEntries(Object.entries(all).slice(-40))));
        }

        // who: 'S' = student, 'P' = parent. Each has its own language.
        function buildWaMessage(t, who, lang) {
            const info = state.waInfo || {}, div = getActiveDiv(), en = lang === 'en', isStu = who === 'S', agg = info.policyMode !== 'REAL';
            const id = `${t.fullName} (Roll No. ${t.rollNumber}, ${div.name})`, idGu = `${t.fullName} (રોલ નં. ${t.rollNumber}, ${div.name})`;
            const out = [en ? '*Demo College of Computer Studies*' : '*ડેમો કોલેજ ઓફ કોમ્પ્યુટર સ્ટડીઝ*', en ? 'Attendance Alert' : 'હાજરી અંગે જાણ', ''];
            if (info.scope === 'DAILY') {
                const d = parseYMD(info.date), dmy = String(info.date).split('-').reverse().join('/');
                const day = en ? WEEKDAYS[d.getDay()] : ['રવિવાર', 'સોમવાર', 'મંગળવાર', 'બુધવાર', 'ગુરુવાર', 'શુક્રવાર', 'શનિવાર'][d.getDay()];
                const abs = t.absentLectures || [], full = abs.length >= t.totalLectures, cnt = new Map(); abs.forEach(n => cnt.set(n, (cnt.get(n) || 0) + 1));
                const list = [...cnt].map(([n, c]) => `- ${n}${c > 1 ? ` (${c} ${en ? 'lectures' : 'લેક્ચર'})` : ''}`);
                if (en) {
                    out.push(isStu ? `Dear ${id},` : 'Dear Parent,');
                    out.push(`${isStu ? 'You were' : `Your ward ${id} was`} absent ${full ? 'for the full day' : `in ${abs.length} of ${t.totalLectures} lectures`} on ${dmy} (${day}).`, '', 'Absent in:', ...list);
                    if (!full && agg) out.push('', 'This day is counted as a full-day absence.');
                } else {
                    out.push(isStu ? `પ્રિય ${idGu},` : 'માનનીય વાલીશ્રી,');
                    out.push(`${isStu ? 'તમે' : `આપના પાલ્ય ${idGu}`} તા. ${dmy} (${day}) ના રોજ ${full ? 'આખો દિવસ' : `${t.totalLectures} માંથી ${abs.length} લેક્ચરમાં`} ગેરહાજર ${isStu ? 'રહ્યા હતા' : 'રહેલ છે'}.`, '', 'ગેરહાજર લેક્ચર:', ...list);
                    if (!full && agg) out.push('', 'આ દિવસ આખા દિવસની ગેરહાજરી તરીકે ગણાશે.');
                }
            } else {
                const [yy, mm] = String(info.month || '').split('-').map(Number), monthly = info.scope === 'MONTHLY';
                const guM = ['જાન્યુઆરી', 'ફેબ્રુઆરી', 'માર્ચ', 'એપ્રિલ', 'મે', 'જૂન', 'જુલાઈ', 'ઓગસ્ટ', 'સપ્ટેમ્બર', 'ઓક્ટોબર', 'નવેમ્બર', 'ડિસેમ્બર'];
                if (en) {
                    out.push(isStu ? `Dear ${id},` : 'Dear Parent,');
                    out.push(`${isStu ? 'Your attendance' : `The attendance of your ward ${id}`} ${monthly ? `for ${MONTHS_FULL[mm - 1]} ${yy}` : 'for the semester so far'} is *${t.pct}%* (${t.present} of ${t.total} ${agg ? 'days' : 'lectures'}). This is below ${info.threshold}%.`);
                } else {
                    out.push(isStu ? `પ્રિય ${idGu},` : 'માનનીય વાલીશ્રી,');
                    out.push(`${isStu ? 'તમારી' : `આપના પાલ્ય ${idGu} ની`} ${monthly ? `${guM[mm - 1]} ${yy} ની` : 'સેમેસ્ટરની અત્યાર સુધીની'} હાજરી *${t.pct}%* છે (${t.total} માંથી ${t.present} ${agg ? 'દિવસ' : 'લેક્ચર'}). આ હાજરી ${info.threshold}% થી ઓછી છે.`);
                }
            }
            out.push('', en ? (isStu ? 'Please attend college regularly. If this is a mistake, contact your class mentor.' : 'Please encourage your ward to attend college regularly. For details, contact the class mentor.')
                : (isStu ? 'કૃપા કરીને નિયમિત કોલેજ આવો. જો આમાં ભૂલ હોય તો ક્લાસ મેન્ટરનો સંપર્ક કરો.' : 'આપના પાલ્યને નિયમિત કોલેજ આવવા પ્રોત્સાહિત કરવા વિનંતી. વધુ માહિતી માટે ક્લાસ મેન્ટરનો સંપર્ક કરો.'));
            return out.join('\n');
        }
        const waPhone = (t, who) => normalizeMobile(who === 'S' ? t.phoneNumber : t.parentPhoneNumber);
        const waLang = (who) => who === 'S' ? state.waLangS : state.waLangP;
        const waRoles = () => state.waWho === 'B' ? ['S', 'P'] : [state.waWho];
        const waUrl = (t, who) => buildWhatsAppUrl(waPhone(t, who), buildWaMessage(t, who, waLang(who)));
        function waVisibleTargets() { const q = state.waSearch.trim().toLowerCase(); return state.waTargets.filter(t => !q || t.fullName.toLowerCase().includes(q) || t.rollNumber.toLowerCase().includes(q)); }
        async function loadStudentPortalData() { const r = await apiGet('student_portal', { granularity: state.stuGranularity }); state.stuPortalData = r; if (r.student && state.session) state.session.user = r.student; }

        // =========================================================================
        // LOW ATTENDANCE LETTER (Gujarati and English)
        // =========================================================================
        const LETTER_LOGO_COLLEGE = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA5MCA5MCI+PGNpcmNsZSBjeD0iNDUiIGN5PSI0NSIgcj0iNDIiIGZpbGw9IiNmZmYiIHN0cm9rZT0iIzMzMyIgc3Ryb2tlLXdpZHRoPSIzIi8+PHRleHQgeD0iNDUiIHk9IjQyIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTMiIGZvbnQtd2VpZ2h0PSI3MDAiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkRFTU88L3RleHQ+PHRleHQgeD0iNDUiIHk9IjYwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTMiIGZvbnQtd2VpZ2h0PSI3MDAiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkNPTExFR0U8L3RleHQ+PC9zdmc+';
        const LETTER_LOGO_UNI = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA5MCA5MCI+PGNpcmNsZSBjeD0iNDUiIGN5PSI0NSIgcj0iNDIiIGZpbGw9IiNmZmYiIHN0cm9rZT0iIzMzMyIgc3Ryb2tlLXdpZHRoPSIzIi8+PHRleHQgeD0iNDUiIHk9IjQyIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTMiIGZvbnQtd2VpZ2h0PSI3MDAiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkRFTU88L3RleHQ+PHRleHQgeD0iNDUiIHk9IjYwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTMiIGZvbnQtd2VpZ2h0PSI3MDAiIHRleHQtYW5jaG9yPSJtaWRkbGUiPlVOSTwvdGV4dD48L3N2Zz4=';
        const LETTER_TEXT = {
            gu: {
                date: 'તારીખ', to: 'પ્રતિ ,', dear: 'માનનીય વાલીશ્રી,', subjectLabel: 'વિષય :', subject: 'કોલેજમાં ઓછી હાજરી બાબત', name: 'નામ :', sem: 'સેમેસ્ટર :', cls: 'વર્ગ :', roll: 'રોલ નં. :', month: 'મહિનો :', att: 'હાજરી :', greet: 'વાલીશ્રી નમસ્કાર,',
                p1: 'આપને એડમિશન સમયે આપવામાં આવેલ વેલકમ કીટમાં દર્શાવ્યા અનુસાર આપના પાલ્યની હાજરી 80 ટકા કે તેથી વધુ હોવી જરૂરી છે.',
                p2: 'ડેમો યુનિવર્સિટીના નિયમોનુસાર આપના પાલ્યની હાજરી 80 ટકાથી ઓછી હશે તો યુનિવર્સિટી પરીક્ષા તે આપી શકશે નહીં. આથી આપને જણાવવાનું કે આપના પાલ્યની કોલેજમાં હાજરી જળવાય તે બાબતે તેને પ્રોત્સાહિત કરવા વિનંતી. ઓછી હાજરીને કારણે જો આપનો પાલ્ય પરીક્ષાથી વંચિત રહી જશે તો તે અંગે સંપૂર્ણ જવાબદારી જે તે વિદ્યાર્થીની રહેશે જેની ગંભીર નોંધ લેવા વિનંતી. આ બાબતે કોઈ વધુ માહિતીની જરૂર હોય તો તેના ક્લાસ મેન્ટરશ્રી(વર્ગ શિક્ષક)નો રૂબરૂમાં સંપર્ક કોલેજ સમય દરમિયાન કરી શકો છો.',
                mentor: 'ક્લાસ મેન્ટરશ્રી(વર્ગ શિક્ષક)નું નામ :', copy: 'આ પત્રની કોપી સહી કરીને કોલેજના સરનામે પરત /પોસ્ટ મોકલવા વિનંતી.', dirName: 'ડાયરેક્ટરનું નામ', dirRole: '(ડાયરેક્ટર –બીસીએ)'
            },
            en: {
                date: 'Date', to: 'To,', dear: 'Respected Guardian,', subjectLabel: 'Subject :', subject: 'Regarding Low Attendance in College', name: 'Name :', sem: 'Semester :', cls: 'Class :', roll: 'Roll No. :', month: 'Month :', att: 'Attendance :', greet: 'Dear Guardian,',
                p1: 'As stated in the Welcome Kit given to you at the time of admission, your ward must maintain an attendance of 80% or above.',
                p2: 'As per the rules of Demo University, if the attendance of your ward is below 80%, they will not be allowed to appear for the university examination. You are therefore requested to encourage your ward to attend college regularly. If your ward is not allowed to appear for the examination because of low attendance, the full responsibility will rest with the student. Please take serious note of this. For any further information, you may meet the Class Mentor (Class Teacher) in person during college hours.',
                mentor: 'Name of Class Mentor (Class Teacher) :', copy: 'Please sign a copy of this letter and return it or post it to the college address.', dirName: 'Director Name', dirRole: '(Director – BCA)'
            }
        };
        function buildLetterHtml(lang, { dateStr, stuName, semStr, divStr, rollStr, m1, m2, mentorStr, pageBreak = false }) {
            const t = LETTER_TEXT[lang === 'en' ? 'en' : 'gu'], body = lang === 'en' ? "'Times New Roman',Georgia,serif" : "'Noto Sans Gujarati','Nirmala UI','Shruti',sans-serif", sz = lang === 'en' ? '16.5px;line-height:1.62' : '15.5px;line-height:1.75';
            const line = (v, flex = '1', pad = '0 6px') => `<span style="flex:${flex};border-bottom:1px solid #111;padding:${pad};font-weight:700;min-height:1.5em;line-height:1.5;">${esc(v ?? '')}</span>`;
            const row = (inner) => `<div style="display:flex;align-items:flex-end;gap:6px;margin-bottom:9px;">${inner}</div>`;
            const monthRow = (m) => row(`<span>${t.month}</span>${line(m?.month, '0 0 200px')}<span style="margin-left:26px;">${t.att}</span>${line(m?.pct, '0 0 92px', '0 6px;text-align:center')}<span>%</span>`);
            return `
            <div class="${pageBreak ? 'page-break' : ''}" style="break-inside:avoid;font-family:${body};font-size:${sz};color:#000;background:#fff;">
                <div style="display:flex;align-items:flex-start;gap:14px;font-family:Arial,Helvetica,sans-serif;">
                    <img src="${LETTER_LOGO_COLLEGE}" alt="" style="width:88px;height:88px;object-fit:contain;flex:none;">
                    <div style="flex:1;line-height:1.35;">
                        <div style="font-size:14px;">Demo Education Trust</div>
                        <div style="font-size:31px;font-weight:700;line-height:1.15;white-space:nowrap;font-variant:small-caps;letter-spacing:.2px;">Demo College of Computer Studies</div>
                        <div style="font-size:15px;white-space:nowrap;">A sample college of DEMO UNIVERSITY</div>
                        <div style="font-size:12.5px;margin-top:4px;">123 College Road, Demo City<br>Website : example.edu | E-mail : office@example.edu</div>
                    </div>
                    <img src="${LETTER_LOGO_UNI}" alt="" style="width:86px;height:90px;object-fit:contain;flex:none;">
                </div>
                <div style="padding:0 34px 0 102px;">
                    <div style="display:flex;justify-content:flex-end;align-items:flex-end;gap:6px;margin:28px 0 14px;"><span>${t.date}</span>${line(dateStr, '0 0 118px', '0 4px;text-align:center')}</div>
                    <div style="margin-bottom:6px;">${t.to}</div>
                    <div style="margin-bottom:10px;">${t.dear}</div>
                    <div style="text-align:center;font-size:1.12em;font-weight:700;margin-bottom:12px;">${t.subjectLabel} <span style="text-decoration:underline;text-underline-offset:5px;">${t.subject}</span></div>
                    ${row(`<span>${t.name}</span>${line(stuName)}`)}
                    ${row(`<span>${t.sem}</span>${line(semStr, '0 0 105px')}<span style="margin-left:8px;">${t.cls}</span>${line(divStr, '0 0 95px')}<span style="margin-left:4px;">${t.roll}</span>${line(rollStr)}`)}
                    ${monthRow(m1)}${monthRow(m2)}
                    <div style="margin:4px 0 6px;">${t.greet}</div>
                    <p style="text-align:justify;text-indent:58px;margin:0 0 4px;">${t.p1}</p>
                    <p style="text-align:justify;text-indent:58px;margin:0 0 6px;">${t.p2}</p>
                    ${row(`<span>${t.mentor}</span>${line(mentorStr)}`)}
                    <div>${t.copy}</div>
                    <div style="margin-top:54px;margin-left:-56px;width:230px;text-align:center;font-family:Arial,Helvetica,sans-serif;font-size:14px;font-weight:700;line-height:1.35;">Director<br>DEMO COLLEGE OF<br>COMPUTER STUDIES<br>Demo City</div>
                    <div style="margin-top:8px;">${t.dirName}</div>
                    <div>${t.dirRole}</div>
                </div>
            </div>`;
        }

        function openStudentPasswordModal(stu) {
            const dlg = openModal(`
                <h3 class="text-base font-extrabold mb-1">Student Password — ${esc(stu.rollNumber)}</h3>
                <p class="text-xs opacity-75 mb-4">${esc(stu.fullName)} • Current: <strong class="font-mono">${stu.passwordPlain ? esc(stu.passwordPlain) : (stu.mustChangePassword ? `Birthdate (${esc(stu.dob || 'Roll No')})` : 'Hashed')}</strong></p>
                <form id="spw-form" class="space-y-3">
                    <div><label class="${CLS.lbl}">Set New Password</label><input id="spw-new" minlength="4" placeholder="Enter new password" class="${CLS.inp} font-mono"></div>
                    <div class="flex flex-wrap justify-between gap-2 pt-2">
                        <button type="button" id="spw-dob" class="${CLS.btnSec}">Reset to birthdate</button>
                        <div class="flex gap-2">
                            <button type="button" id="spw-cancel" class="${CLS.btnSec}">Cancel</button>
                            <button type="submit" class="${CLS.btnPri}">Save Password</button>
                        </div>
                    </div>
                </form>
            `, 'max-w-sm');
            dlg.querySelector('#spw-cancel').onclick = closeModal;
            dlg.querySelector('#spw-dob').onclick = async () => {
                try { await apiPost('admin_set_student_password', { student_id: stu.id, reset_to_dob: true }); closeModal(); toast(`Reset ${stu.rollNumber} to first-time login.`, 'success'); await loadAdminData(getActiveDiv().id); render(); }
                catch (err) { toast(err.message, 'danger'); }
            };
            dlg.querySelector('#spw-form').onsubmit = async (e) => {
                e.preventDefault();
                const np = dlg.querySelector('#spw-new').value.trim(); if (np.length < 4) { toast('Min 4 characters required.', 'warning'); return; }
                try { await apiPost('admin_set_student_password', { student_id: stu.id, new_password: np }); closeModal(); toast(`Password updated for ${stu.rollNumber}.`, 'success'); await loadAdminData(getActiveDiv().id); render(); }
                catch (err) { toast(err.message, 'danger'); }
            };
        }

        // =========================================================================
        // DEDICATED FULL-SCREEN FIRST-TIME PASSWORD SETUP (Smooth Staggered Reveal)
        // =========================================================================
        function renderForceNewPasswordScreen() {
            const stu = state.session?.user || {};
            return `
            <div class="min-h-screen flex flex-col">
                <header class="stagger-in delay-1 px-4 sm:px-8 pt-6 pb-3 flex flex-col items-center text-center gap-2">
                    <div class="w-14 h-14 rounded-2xl bg-olive-700 dark:bg-sand-300 p-2.5 shadow-lg">${ATLAS_SVG(state.darkMode ? '#2F352B' : '#F1E9D2')}</div>
                    <div>
                        <div class="font-display font-extrabold text-xl tracking-wide text-olive-900 dark:text-sand-100">ATLAS</div>
                        <div class="text-xs font-medium text-olive-600 dark:text-sand-300/75">Demo College of Computer Studies</div>
                    </div>
                </header>
                <main class="flex-1 flex items-center justify-center p-4 sm:p-8">
                    <div data-tilt="hero" class="stagger-in delay-2 w-full max-w-md tilt-3d lux-rim glass-panel rounded-[28px] border border-olive-700/20 dark:border-sand-300/20 p-7 sm:p-9 space-y-5">
                        <div class="text-center space-y-1.5">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-olive-700/10 dark:bg-sand-300/15 text-olive-700 dark:text-sand-200 text-[12px] font-mono font-bold uppercase tracking-wider">First-Time Setup</span>
                            <h1 class="text-2xl font-extrabold text-olive-900 dark:text-sand-100 pt-1">Generate New Password</h1>
                            <p class="text-xs text-olive-600 dark:text-sand-300/75 leading-relaxed">Welcome, <strong>${esc(stu.fullName || 'Student')}</strong> (${esc(stu.rollNumber || '')})!<br>Create a personal password before entering your dashboard.</p>
                        </div>
                        <form id="fsp-screen-form" autocomplete="off" class="space-y-4">
                            <div>
                                <label class="${CLS.lbl}" for="fsp-1">New Password</label>
                                <div class="relative">
                                    <input id="fsp-1" type="password" required minlength="4" placeholder="Enter at least 4 characters" class="${CLS.inp} pr-11">
                                    <button type="button" id="fsp-eye-1" aria-label="Show password" class="absolute right-3 top-1/2 -translate-y-1/2 text-olive-500 dark:text-sand-300/70 hover:text-olive-800 cursor-pointer">${ICONS.eye}</button>
                                </div>
                                <div class="mt-2 space-y-1">
                                    <div class="h-1.5 w-full rounded-full bg-olive-700/10 dark:bg-sand-300/15 overflow-hidden">
                                        <div id="fsp-strength-bar" class="h-full w-0 rounded-full transition-all duration-300 bg-terra-500"></div>
                                    </div>
                                    <div id="fsp-strength-txt" class="text-[12px] font-semibold text-olive-500 dark:text-sand-300/65">Strength: Enter at least 4 characters</div>
                                </div>
                            </div>
                            <div>
                                <label class="${CLS.lbl}" for="fsp-2">Confirm New Password</label>
                                <div class="relative">
                                    <input id="fsp-2" type="password" required minlength="4" placeholder="Re-enter your password" class="${CLS.inp} pr-11">
                                    <button type="button" id="fsp-eye-2" aria-label="Show password" class="absolute right-3 top-1/2 -translate-y-1/2 text-olive-500 dark:text-sand-300/70 hover:text-olive-800 cursor-pointer">${ICONS.eye}</button>
                                </div>
                            </div>
                            <div id="fsp-err" class="hidden p-3 rounded-xl bg-terra-500/15 border border-terra-500/35 text-xs text-terra-500 font-semibold"></div>
                            <button type="submit" id="fsp-submit-btn" class="w-full py-3 rounded-xl bg-olive-700 hover:bg-olive-800 dark:bg-sand-300 dark:hover:bg-sand-200 text-sand-100 dark:text-olive-950 text-sm font-extrabold shadow-md transition cursor-pointer">Save Password &amp; Enter ATLAS &rarr;</button>
                        </form>
                        <button type="button" id="fsp-logout" class="w-full text-center text-xs font-semibold text-olive-500 dark:text-sand-300/60 hover:text-terra-500 cursor-pointer pt-1">Sign out and use another account</button>
                    </div>
                </main>
            </div>`;
        }

        function bindForceNewPasswordEvents() {
            const wireEye = (btnId, inpId) => {
                document.getElementById(btnId)?.addEventListener('click', () => {
                    const inp = document.getElementById(inpId);
                    if (inp) inp.type = inp.type === 'password' ? 'text' : 'password';
                });
            };
            wireEye('fsp-eye-1', 'fsp-1');
            wireEye('fsp-eye-2', 'fsp-2');
            document.getElementById('fsp-1')?.addEventListener('input', (e) => {
                const v = e.target.value;
                const bar = document.getElementById('fsp-strength-bar');
                const txt = document.getElementById('fsp-strength-txt');
                if (!bar || !txt) return;
                if (!v.length) { bar.style.width = '0%'; txt.textContent = 'Strength: Enter at least 4 characters'; return; }
                let score = 0;
                if (v.length >= 4) score++;
                if (v.length >= 6) score++;
                if (/[0-9]/.test(v) && /[a-zA-Z]/.test(v)) score++;
                if (/[^a-zA-Z0-9]/.test(v) || v.length >= 9) score++;
                if (score <= 1) { bar.style.width = '30%'; bar.className = 'h-full rounded-full transition-all duration-300 bg-red-500'; txt.textContent = 'Strength: Weak'; }
                else if (score === 2) { bar.style.width = '65%'; bar.className = 'h-full rounded-full transition-all duration-300 bg-amber-500'; txt.textContent = 'Strength: Good'; }
                else { bar.style.width = '100%'; bar.className = 'h-full rounded-full transition-all duration-300 bg-emerald-600'; txt.textContent = 'Strength: Strong'; }
            });
            document.getElementById('fsp-logout')?.addEventListener('click', async () => {
                try { await apiPost('logout'); } catch (_) {}
                state.session = null; state.forceNewPasswordMode = false; render();
            });
            document.getElementById('fsp-screen-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = e.target.querySelector('button[type="submit"]');
                const p1 = (document.getElementById('fsp-1')?.value || '').trim();
                const p2 = (document.getElementById('fsp-2')?.value || '').trim();
                const errEl = document.getElementById('fsp-err');
                const showErr = (m) => { if (errEl) { errEl.textContent = m; errEl.classList.remove('hidden'); } };
                if (p1.length < 4) { showErr('Password must be at least 4 characters.'); return; }
                if (p1 !== p2) { showErr('Passwords do not match. Please re-enter.'); return; }
                if (errEl) errEl.classList.add('hidden');
                if (btn) { btn.disabled = true; btn.textContent = 'Saving password...'; }
                try {
                    await apiPost('student_change_password', { new_password: p1 });
                    state.forceNewPasswordMode = false;
                    if (state.session?.user) state.session.user.mustChangePassword = false;
                    toast('Personal password saved! Welcome to ATLAS.', 'success');
                    await loadStudentPortalData();
                    render();
                } catch (err) {
                    showErr(err?.message || 'Unable to save password. Please try again.');
                    if (btn) { btn.disabled = false; btn.textContent = 'Save Password & Enter ATLAS →'; }
                }
            });
        }

        // =========================================================================
        // LOGIN SCREEN — LOGO & COLLEGE NAME ABOVE THE CARD (STAGGERED REVEAL)
        // =========================================================================
        const idcEmpty = () => state.loginTab === 'student' ? '24D . . .' : 'Username';
        // Bars drawn from what is typed (decoration only).
        function idcBars(text) { let h = 7; const src = text || 'ATLAS'; let out = ''; for (let i = 0; i < 46; i++) { h = (h * 31 + src.charCodeAt(i % src.length) + i) % 997; out += `<i style="flex:${1 + h % 4};opacity:${h % 5 === 0 ? .25 : 1}"></i>`; } return out; }
        function renderLoginScreen() {
            const isStu = state.loginTab === 'student', inp = `${CLS.inp} min-h-[52px] !text-base`;
            const eye = (id) => `<button type="button" id="${id}" aria-label="Show password" class="absolute right-0 top-0 h-full w-12 flex items-center justify-center text-olive-600 dark:text-sand-300 cursor-pointer">${ICONS.eye}</button>`;
            const err = '<div id="login-err" role="alert" class="hidden p-3 rounded-2xl bg-red-700/10 dark:bg-red-400/15 border border-red-700/40 dark:border-red-400/40 text-sm text-red-800 dark:text-red-200 font-semibold"></div>';
            return `
            <div class="min-h-screen flex flex-col">
                <div class="px-4 sm:px-8 pt-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">${state.dbHealthy === false ? '<span class="px-2.5 py-1 rounded-full text-[12px] font-semibold bg-red-700/15 text-red-800 dark:text-red-200">Server offline</span>' : ''}</div>
                    <button type="button" id="login-theme-btn" class="${CLS.btnSec} min-h-[42px]">${state.darkMode ? `${ICONS.sun}<span>Light</span>` : `${ICONS.moon}<span>Dark</span>`}</button>
                </div>
                <main class="flex-1 w-full max-w-5xl mx-auto px-4 sm:px-6 pt-3 pb-6 grid lg:grid-cols-2 gap-5 lg:gap-14 items-center content-start lg:content-center">
                    <div class="stagger-in delay-1">
                        <div class="hidden lg:block mb-8"><h1 class="font-seriflux text-6xl font-bold tracking-tight leading-none">ATLAS<br>Attendance</h1><p class="mt-4 text-base max-w-sm">Your attendance, day by day, for BCA Semester VI, Division 6-D.</p></div>
                        <div class="lanyard" aria-hidden="true"><span class="strap"></span><div class="idc">
                            <div class="idc-top"><span class="idc-logo">${ATLAS_SVG('#3F463A')}</span><span><strong class="block font-seriflux text-2xl leading-none">ATLAS</strong><span class="block text-[12px] mt-1 leading-tight">Demo College of Computer Studies</span></span></div>
                            <div class="idc-body"><span class="idc-pic"><svg viewBox="0 0 64 76" width="64" height="76"><circle cx="32" cy="29" r="13" fill="#6F6349"/><path d="M8 76c0-17 10-27 24-27s24 10 24 27z" fill="#6F6349"/></svg></span>
                                <span class="min-w-0"><span class="block text-[12px] font-bold">${isStu ? 'STUDENT' : 'CR / MENTOR'}</span><span id="idc-no" class="block idc-no">${idcEmpty()}</span><span class="block text-[12px] mt-0.5">BCA Sem VI • 2026-27</span></span></div>
                            <div id="idc-bars" class="idc-bars">${idcBars('')}</div>
                        </div></div>
                    </div>
                    <div class="stagger-in delay-2 w-full max-w-md mx-auto min-w-0">
                    <svg class="login-wave" viewBox="0 0 390 76" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0C8 36 70 40 190 44S384 50 390 76H0z" fill="#F6F1E9"/></svg>
                    <div class="login-sheet rounded-[30px] p-5 sm:p-7 shadow-2xl">
                        <div class="grid grid-cols-2 gap-1.5 p-1.5 rounded-2xl bg-sand-200/85 dark:bg-olive-950/85 border border-olive-700/15 dark:border-sand-300/15 mb-5">
                            ${[['student', 'Student'], ['admin', 'CR / Mentor']].map(([v, l]) => `<button type="button" data-ltab="${v}" aria-pressed="${state.loginTab === v}" class="ltab-btn min-h-[44px] rounded-xl text-sm font-extrabold cursor-pointer ${state.loginTab === v ? 'bg-olive-700 text-sand-100 dark:bg-sand-300 dark:text-olive-950 shadow-sm' : 'text-olive-700 dark:text-sand-200'}">${l}</button>`).join('')}
                        </div>
                        <h2 class="text-2xl font-extrabold">${isStu ? 'Hello, student' : 'Staff login'}</h2>
                        <p class="text-sm opacity-90 mt-1 mb-5">${isStu ? 'See your attendance in a few seconds.' : 'For the CR and the class mentor.'}</p>
                        ${isStu ? `
                        <form id="stu-login-form" autocomplete="off" class="space-y-4">
                            <div><label class="block text-sm font-bold mb-1.5" for="inp-enroll">Roll or enrollment number</label><input id="inp-enroll" type="text" required autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="24D001" class="${inp} font-mono uppercase"></div>
                            <div><label class="block text-sm font-bold mb-1.5" for="inp-spass">Password</label><div class="relative"><input id="inp-spass" type="password" required autocomplete="current-password" placeholder="Your password" class="${inp} pr-12">${eye('login-spass-eye')}</div></div>
                            ${err}
                            <button type="submit" class="${CLS.btnPri} w-full min-h-[54px] !text-base disabled:opacity-50">Open my attendance</button>
                            <details class="rounded-2xl border border-olive-700/20 dark:border-sand-300/20 px-4"><summary class="min-h-[48px] flex items-center justify-between text-sm font-bold cursor-pointer"><span>First time here?</span><span aria-hidden="true">+</span></summary><div class="space-y-2.5 pb-4"><p class="step"><b>1</b><span>Type your roll number.</span></p><p class="step"><b>2</b><span>Password is your full birthdate. 12 January 2006 is <strong class="font-mono">12012006</strong>.</span></p><p class="step"><b>3</b><span>Create your own password. Use that one from next time.</span></p></div></details>
                            <details class="rounded-2xl border border-olive-700/20 dark:border-sand-300/20 px-4"><summary class="min-h-[48px] flex items-center justify-between text-sm font-bold cursor-pointer"><span>Forgot your password?</span><span aria-hidden="true">+</span></summary><p class="text-sm pb-4">Ask your CR or mentor to reset it. Then log in with your birthdate again.</p></details>
                        </form>` : `
                        <form id="adm-login-form" autocomplete="off" class="space-y-4">
                            <div><label class="block text-sm font-bold mb-1.5" for="inp-user">Username</label><input id="inp-user" type="text" required autocomplete="off" autocapitalize="none" spellcheck="false" placeholder="Your username" class="${inp} font-mono"></div>
                            <div><label class="block text-sm font-bold mb-1.5" for="inp-pass">Password</label><div class="relative"><input id="inp-pass" type="password" required autocomplete="new-password" placeholder="Your password" class="${inp} pr-12">${eye('login-apass-eye')}</div></div>
                            ${err}
                            <button type="submit" class="${CLS.btnPri} w-full min-h-[54px] !text-base disabled:opacity-50">Log in</button>
                        </form>`}
                    </div></div>
                </main>
                <footer class="text-center px-4 pt-2 pb-4 text-[12px] opacity-90">&copy; 2026 ATLAS • Demo College of Computer Studies</footer>
                <div class="h-16 lg:hidden"></div>
                ${installFab()}
            </div>`;
        }

        function bindLoginEvents() {
            document.getElementById('login-theme-btn')?.addEventListener('click', () => { state.darkMode = !state.darkMode; applyTheme(); render(); });
            document.getElementById('login-spass-eye')?.addEventListener('click', () => { const i = document.getElementById('inp-spass'); if (i) i.type = i.type === 'password' ? 'text' : 'password'; });
            document.getElementById('login-apass-eye')?.addEventListener('click', () => { const i = document.getElementById('inp-pass'); i.type = i.type === 'password' ? 'text' : 'password'; });
            const drawCard = () => { const v = (document.getElementById('inp-enroll') || document.getElementById('inp-user'))?.value || ''; const n = document.getElementById('idc-no'), b = document.getElementById('idc-bars'); if (n) { n.textContent = v.trim() ? (state.loginTab === 'student' ? v.trim().toUpperCase() : v.trim()) : idcEmpty(); n.classList.toggle('on', Boolean(v.trim())); } if (b) b.innerHTML = idcBars(v.trim().toUpperCase()); };
            ['inp-enroll', 'inp-user'].forEach(id => document.getElementById(id)?.addEventListener('input', drawCard)); drawCard();
            // The form is not redrawn while checking, so nothing has to be typed again after a mistake.
            const setBusy = (e, on, label) => { state.loginBusy = on; const b = e.target.querySelector('[type="submit"]'); if (b) { b.disabled = on; b.textContent = label; } document.getElementById('login-err')?.classList.add('hidden'); };
            document.querySelectorAll('.ltab-btn').forEach(b => b.addEventListener('click', () => { state.loginTab = b.dataset.ltab; render(); }));

            document.getElementById('stu-login-form')?.addEventListener('submit', async (e) => {
                e.preventDefault(); if (state.loginBusy) return;
                const enroll = document.getElementById('inp-enroll').value.trim().toUpperCase();
                const pass   = document.getElementById('inp-spass').value.trim();
                setBusy(e, true, 'Verifying...');
                try {
                    const res = await apiPost('login_student', { enrollment_number: enroll, password: pass });
                    state.session = { role: 'student', user: res.user };
                    state.stuSection = 'overview';
                    state.expandedDayDates = new Set();
                    if (res.mustChangePassword) {
                        state.forceNewPasswordMode = true;
                        if (state.session?.user) state.session.user.mustChangePassword = true;
                        state.loginBusy = false; applyTheme(); render();
                        return;
                    }
                    state.forceNewPasswordMode = false;
                    await loadStudentPortalData(); history.replaceState({ sec: 'overview' }, '');
                    state.loginBusy = false; applyTheme(); render();
                    toast(`Welcome, ${res.user.fullName}`, 'success');
                } catch (err) {
                    state.session = null; setBusy(e, false, 'Open my attendance');
                    const el = document.getElementById('login-err'); if (el) { el.textContent = err.message; el.classList.remove('hidden'); } document.getElementById('inp-spass')?.select();
                }
            });

            document.getElementById('adm-login-form')?.addEventListener('submit', async (e) => {
                e.preventDefault(); if (state.loginBusy) return;
                const username = document.getElementById('inp-user').value.trim(), password = document.getElementById('inp-pass').value;
                setBusy(e, true, 'Authenticating...');
                try {
                    const res = await apiPost('login_admin', { username, password });
                    state.session = { role: 'admin', user: res.user }; state.adminSection = 'dashboard';
                    await loadAdminData(); history.replaceState({ sec: 'dashboard' }, ''); toast(`Signed in as ${res.user.fullName}`, 'success');
                } catch (err) {
                    state.session = null; setBusy(e, false, 'Log in');
                    const el = document.getElementById('login-err'); if (el) { el.textContent = err.message; el.classList.remove('hidden'); } document.getElementById('inp-pass')?.select(); return;
                }
                state.loginBusy = false; applyTheme(); render();
            });
        }

        // =========================================================================
        // ADMIN PORTAL
        // =========================================================================
        const WAVE = (fill) => `<svg class="wv" viewBox="0 0 390 70" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0C8 34 70 38 190 41S384 46 390 70H0z" fill="${fill}"/></svg>`;
        const tile = (attrs, icon, label, sub) => `<button type="button" ${attrs} class="tile3 ${attrs.includes('data-sec') ? 'adm-nav-btn' : attrs.includes('data-ssec') ? 'stu-nav-btn' : ''}"><i>${icon}</i>${label}<small>${esc(sub)}</small></button>`;
        const waveTiles = (tiles) => `<div class="wavebox lg:hidden stagger-in delay-2">${WAVE('#F8F3EA')}<div class="sheet-in"><div class="tiles3">${tiles.join('')}</div></div></div>`;
        const notch = `<svg viewBox="0 0 150 40" aria-hidden="true"><path d="M0 26C28 26 30 0 75 0s47 26 75 26v14H0z"/></svg>`;

        // Modular = every lecture has its own mark. Aggregate = one absent lecture makes the whole day absent.
        const policySwitch = () => `<div class="pol" data-mode="${state.policyMode}" role="group" aria-label="Attendance policy">
            <button type="button" data-policy="REAL" aria-pressed="${state.policyMode === 'REAL'}" title="Modular: each lecture counts separately"><span class="pol-t">Modular</span><span class="pol-s">per lecture</span></button>
            <button type="button" data-policy="BLUEPRINT" aria-pressed="${state.policyMode !== 'REAL'}" title="Aggregate: one absent lecture makes the whole day absent"><span class="pol-t">Aggregate</span><span class="pol-s">whole day</span></button></div>`;
        const isAgg = () => state.policyMode !== 'REAL';
        // Students with at least one absent lecture on this day.
        function dayAbsentMap() { const m = new Map(); activeLecs().forEach(l => state.students.forEach(s => { if (state.workingMarks[String(l.id)]?.[String(s.id)] === 'A') m.set(String(s.id), [...(m.get(String(s.id)) || []), l.code]); })); return m; }

        function renderAdminPortal() {
            const div = getActiveDiv(), divList = getDivisionsList(), lowCount = state.students.filter(s => s.metrics.isLowAttendance).length;
            const user = state.session.user, isMentor = Boolean(user.isMentor);
            const nav = [
                { id: 'dashboard', icon: ICONS.grid, label: 'Dashboard' },
                { id: 'attendance', icon: ICONS.check, label: 'Attendance' },
                { id: 'assistant', icon: ICONS.spark, label: 'AI Assistant' },
                { id: 'letters', icon: ICONS.print, label: 'Letters' },
                { id: 'students', icon: ICONS.users, label: 'Students', badge: lowCount > 0 ? `${lowCount} <75%` : '' },
                { id: 'requests', icon: ICONS.inbox, label: 'Requests', badge: state.pendingRequestsCount > 0 ? `${state.pendingRequestsCount}` : '' },
                { id: 'pct_filter', icon: ICONS.filter, label: '% Filter' },
                { id: 'all_over', icon: ICONS.file, label: 'All-Over Report' },
                ...(isMentor ? [{ id: 'whatsapp', icon: ICONS.whatsapp, label: 'WhatsApp Alerts' }] : []),
                { id: 'timetable', icon: ICONS.calendar, label: 'Timetable' },
                { id: 'divisions', icon: ICONS.layers, label: 'Divisions' },
                { id: 'audit', icon: ICONS.audit, label: 'Audit Logs' }
            ];
            const views = {
                dashboard: () => renderAdminDashboard(div),
                attendance: () => renderAdminAttendance(div),
                students: () => renderAdminStudents(div),
                requests: () => renderAdminRequests(div),
                pct_filter: () => renderAdminPctFilter(div),
                all_over: () => renderAdminAllOverReport(div),
                whatsapp: () => renderAdminWhatsapp(div),
                timetable: () => renderAdminTimetable(div),
                divisions: () => renderAdminDivisions(),
                audit: () => renderAdminAudit()
            };
            const roleLabel = isMentor ? 'MENTOR' : 'CR';

            return `
            <div class="min-h-screen flex pb-28 lg:pb-0">
                <aside class="rail hidden lg:flex lg:shrink-0 sidebar-surface border-r border-sand-300/15 flex-col p-5 sticky top-0 h-screen z-20">
                    <div class="rail-brand flex items-center gap-3 pb-4 border-b border-sand-300/15">
                        ${LOGO_SIDE}
                        <div class="min-w-0">
                            <div class="font-display font-extrabold text-base text-sand-100 truncate">ATLAS</div>
                            <div class="rail-sub text-[12px] font-mono text-sand-300/70 truncate">DEMO • 2026–27</div>
                        </div>
                    </div>
                    <div class="rail-class mt-4 px-3.5 py-2.5 rounded-2xl bg-sand-300/15 border border-sand-300/20 flex items-center justify-between">
                        <div><div class="text-[11.5px] font-bold uppercase text-sand-300/75">Active Class</div><div class="text-xs font-extrabold text-sand-100">${esc(div.name)} • ${esc(div.classroom)}</div></div>
                        <span class="px-2 py-0.5 rounded-md bg-sand-300 text-olive-950 text-[11.5px] font-extrabold">${state.students.length}</span>
                    </div>
                    <nav class="flex-1 mt-5 space-y-1 overflow-y-auto pr-0.5">
                        ${nav.map(i => {
                            const act = state.adminSection === i.id;
                            return `<button type="button" data-sec="${i.id}" class="adm-nav-btn w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition cursor-pointer ${act ? 'bg-sand-300 text-olive-950 font-bold' : 'text-sand-200/80 hover:bg-sand-300/15'}"><span class="flex items-center gap-3">${i.icon}<span>${i.label}</span></span>${i.badge ? `<span class="px-2 py-0.5 rounded-full text-[11.5px] font-bold ${act ? 'bg-olive-900/15 text-olive-950' : 'bg-terra-500 text-white'}">${i.badge}</span>` : ''}</button>`;
                        }).join('')}
                    </nav>
                    <div class="rail-foot pt-4 border-t border-sand-300/15 space-y-2">
                        <div class="flex items-center justify-between px-1 text-xs">
                            <span class="text-sand-300/75 truncate">User: <strong>${esc(user.username)}</strong></span>
                            <span class="px-2 py-0.5 rounded-md text-[11.5px] font-extrabold bg-sand-300/20 text-sand-200">${roleLabel}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-1.5">
                            <button type="button" id="adm-pass-btn" class="py-2 px-2 rounded-xl border border-sand-300/20 bg-sand-300/10 text-sand-100 text-[12px] font-bold flex items-center justify-center gap-1 cursor-pointer">${ICONS.key}<span>Account</span></button>
                            <button type="button" id="adm-theme-btn" class="py-2 px-2 rounded-xl border border-sand-300/20 bg-sand-300/10 text-sand-100 text-[12px] font-bold flex items-center justify-center gap-1 cursor-pointer disabled:opacity-40">${state.darkMode ? ICONS.sun : ICONS.moon}</button>
                        </div>
                        <button type="button" id="adm-logout-btn" class="w-full py-2.5 rounded-xl bg-terra-500/25 hover:bg-terra-600 text-sand-100 text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer">${ICONS.logout}<span>Logout</span></button>
                    </div>
                </aside>

                <div class="flex-1 min-w-0 flex flex-col">
                    <header class="sticky top-0 z-10 glass-panel border-b border-olive-700/15 dark:border-sand-300/15 px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="lg:hidden">${LOGO_MARK}</div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2"><h1 class="sr-only sm:not-sr-only font-display font-extrabold text-base sm:text-lg truncate">ATLAS Attendance</h1><span class="role-chip">${isMentor ? 'MENTOR' : 'CR'}</span></div>
                                <p class="hidden sm:block text-[12px] text-olive-500 dark:text-sand-300/70 truncate">BCA Sem-VI • ${esc(div.name)} (${esc(div.classroom)}) • ${state.students.length} Students</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                            ${policySwitch()}
                            <select id="global-div-select" aria-label="Division" class="max-w-[74px] sm:max-w-none min-h-[44px] px-2 sm:px-3 py-2 rounded-xl border border-olive-700/20 dark:border-sand-300/20 bg-sand-50/90 dark:bg-olive-950/80 text-xs font-bold">${divList.map(d => `<option value="${d.id}" ${Number(d.id) === Number(div.id) ? 'selected' : ''}>${esc(d.name)}</option>`).join('')}</select>
                        </div>
                    </header>
                    <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-5 view-enter">${state.defaultSecrets.length ? `<div role="alert" class="weak"><span><strong>Before going live, change:</strong> ${esc(state.defaultSecrets.join(', '))}. These are still the built-in ones.</span><button type="button" id="weak-fix" class="${CLS.btnSec} min-h-[44px]">Account</button></div>` : ''}${(views[state.adminSection] || views.dashboard)()}</main>
                </div>

                <nav class="wnav lg:hidden" aria-label="Main">${notch}<div class="wrow">
                    ${[['dashboard', ICONS.grid, 'Home'], ['students', ICONS.users, 'Students'], ['attendance', ICONS.check, 'Attendance'], isMentor ? ['whatsapp', ICONS.whatsapp, 'WhatsApp'] : ['all_over', ICONS.file, 'Report'], ['more', ICONS.more, 'More']].map(([id, ic, label], i) => `<button type="button" data-mtab="${id}" class="mob-nav-btn ${i === 2 ? 'wc' : 'wi'}" aria-label="${label}" ${state.adminSection === id ? 'aria-current="page"' : ''}>${ic}${i === 2 ? '' : `<span>${label}</span>`}${id === 'more' && state.pendingRequestsCount ? `<span class="absolute top-1 right-2 min-w-[18px] px-1 rounded-full bg-terra-500 text-white text-[11px] leading-[18px]">${state.pendingRequestsCount}</span>` : ''}</button>`).join('')}
                </div></nav>

                ${state.mobileMoreOpen ? `<div id="mob-more-backdrop" class="lg:hidden fixed inset-0 bg-[#191D17]/70 backdrop-blur-sm z-40 flex items-end"><div class="w-full max-h-[88vh] overflow-y-auto glass-panel rounded-t-3xl border-t border-olive-700/20 dark:border-sand-300/20 p-4 space-y-4 safe-bottom">
                    <div class="flex items-center justify-between"><h2 class="font-display font-extrabold text-lg">More</h2><button type="button" id="mob-more-close" class="${CLS.btnSec} min-h-[44px]">Close</button></div>
                    <div class="grid grid-cols-3 gap-2">${nav.filter(n => !['dashboard', 'attendance', 'students', isMentor ? 'whatsapp' : 'all_over'].includes(n.id)).map(n => `<button type="button" data-sec="${n.id}" class="adm-nav-btn min-h-[78px] p-2 rounded-2xl border flex flex-col items-center justify-center gap-1.5 text-xs font-bold text-center cursor-pointer ${state.adminSection === n.id ? 'sand-card border-olive-700/30' : 'bg-sand-50/80 dark:bg-olive-900/70 border-olive-700/15 dark:border-sand-300/15'}">${n.icon}<span>${n.label}</span>${n.badge ? `<span class="px-2 rounded-full bg-terra-500 text-white">${n.badge}</span>` : ''}</button>`).join('')}</div>
                    <button type="button" class="install-app ${canOfferInstall() ? '' : 'hidden'} ${CLS.btnPri} w-full min-h-[46px]">${ICONS.download}<span>Install ATLAS</span></button>
                    <div class="grid grid-cols-3 gap-2"><button type="button" id="mob-pass-btn" class="${CLS.btnSec} min-h-[46px]">${ICONS.key}<span>Account</span></button><button type="button" id="mob-theme-btn" class="${CLS.btnSec} min-h-[46px]">${state.darkMode ? ICONS.sun : ICONS.moon}<span>${state.darkMode ? 'Light' : 'Dark'}</span></button><button type="button" id="mob-logout-btn" class="${CLS.btnDanger} min-h-[46px]">${ICONS.logout}<span>Logout</span></button></div>
                </div></div>` : ''}
            </div>`;
        }

        function renderAdminDashboard(div) {
            const d = state.attDayData, lecsCount = d?.lectures?.length || 0;
            const dayStatus = d?.holiday ? 'Holiday' : d?.dayRecord?.status === 'FINALIZED' ? 'Finalized' : d?.dayRecord?.status === 'DRAFT' ? 'Draft' : 'Pending';
            let dayP = 0, dayA = 0, eligible = 0, below = 0, totP = 0, totH = 0;
            Object.values(state.workingMarks || {}).forEach(m => Object.values(m).forEach(v => { if (v === 'P') dayP++; else if (v === 'A') dayA++; }));
            state.students.forEach(s => { totP += s.metrics.present; totH += s.metrics.total; if (s.metrics.total > 0) { if (s.metrics.isEligible) eligible++; else below++; } });
            const overallPct = totH > 0 ? Number(((totP / totH) * 100).toFixed(2)) : 0;

            const isToday = state.attDate === todayYMD(), dayDone = d?.dayRecord?.status === 'FINALIZED', absentIds = new Set();
            activeLecs().forEach(l => Object.entries(state.workingMarks[String(l.id)] || {}).forEach(([sid, v]) => { if (v === 'A') absentIds.add(sid); }));
            const dayText = d?.holiday ? `Holiday: ${esc(d.holiday.title)}` : parseYMD(state.attDate).getDay() === 0 ? 'Sunday, no lectures' : d?.future ? 'Opens on that day' : !lecsCount ? 'No lectures scheduled' : dayDone ? (absentIds.size ? `${absentIds.size} student${absentIds.size === 1 ? '' : 's'} absent` : 'Everyone was present') : dayP + dayA > 0 ? 'Attendance is not finished' : 'Attendance is not taken yet';
            const dayLecs = activeLecs().filter(l => lecCount(l.id).p + lecCount(l.id).a > 0), markedIds = new Set();
            dayLecs.forEach(l => Object.entries(state.workingMarks[String(l.id)] || {}).forEach(([sid, v]) => { if (v) markedIds.add(sid); }));
            const presentN = [...markedIds].filter(id => !absentIds.has(id)).length;
            const dayCard = !dayLecs.length ? `<div class="my-3 text-lg font-extrabold text-olive-900">Not marked</div><div class="text-xs text-olive-800">${fmtDate(state.attDate)}</div>`
                : isAgg() ? `<div class="my-3 font-display text-3xl font-extrabold tabular-nums text-olive-900" id="day-card">${presentN}P <span class="text-red-800 text-2xl">${absentIds.size}A</span></div><div class="text-xs text-olive-800">${fmtDate(state.attDate)} • ${markedIds.size} students, whole day</div>`
                : `<div class="my-2.5 space-y-1 text-olive-900" id="day-card">${dayLecs.map(l => { const c = lecCount(l.id); return `<div class="flex justify-between gap-2 text-sm font-extrabold tabular-nums"><span>${esc(l.code)}</span><span>${c.p}P <span class="text-red-800">${c.a}A</span></span></div>`; }).join('')}</div><div class="text-xs text-olive-800">${fmtDate(state.attDate)} • lecture by lecture</div>`;
            const lecs = activeLecs(), doneLecs = lecs.filter(l => !lecCount(l.id).left && lecCount(l.id).total).length, partly = lecs.some(l => lecCount(l.id).p + lecCount(l.id).a > 0);
            const isMentor = Boolean(state.session?.user?.isMentor), absentList = state.students.filter(s => absentIds.has(String(s.id)));
            const mainLabel = dayDone ? 'View attendance' : partly ? 'Continue marking' : 'Take attendance';
            const head = d?.holiday || !lecs.length || dayDone ? dayText : partly ? `${doneLecs} of ${lecs.length} lectures marked` : dayText;
            const soft = 'bg-sand-300/15 text-sand-100 border border-sand-300/30';
            return `
            <div class="stagger-in delay-1 hero-olive-sand p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="min-w-0"><p class="text-xs font-bold text-sand-200">${isToday ? 'Today • ' : ''}${fmtDate(state.attDate)} • Division ${esc(div.name)}</p><h2 class="text-2xl sm:text-3xl font-extrabold text-sand-100 mt-1 leading-tight">${head}</h2>
                    ${lecs.length && !d?.holiday ? `<div class="pbar mt-3 max-w-sm"><b style="width:${(doneLecs / lecs.length * 100).toFixed(0)}%"></b></div>` : ''}
                    ${isAgg() && markedIds.size ? `<p class="mt-3 text-sand-100 font-extrabold text-xl tabular-nums" id="day-card">${presentN}P <span class="text-red-300">${absentIds.size}A</span> <span class="text-xs font-semibold text-sand-200">whole day, ${markedIds.size} students</span></p>` : ''}</div>
                <div class="flex flex-col sm:flex-row gap-2 lg:shrink-0"><button type="button" id="qa-attend" class="min-h-[52px] px-6 rounded-xl bg-sand-100 text-olive-900 text-sm font-extrabold flex items-center justify-center gap-2 cursor-pointer">${ICONS.check}<span>${mainLabel}</span></button></div>
            </div>
            ${waveTiles([
                tile('id="qa-tile"', ICONS.check, 'Attendance', lecs.length ? `${doneLecs}/${lecs.length} done` : 'No class'),
                tile('data-sec="students"', ICONS.users, 'Students', `${below} below 75%`),
                tile('data-sec="assistant"', ICONS.spark, 'AI Assistant', 'Ask anything'),
                ...(isMentor ? [tile('data-sec="whatsapp"', ICONS.whatsapp, 'WhatsApp', 'Absentees')] : []),
                tile('data-sec="requests"', ICONS.inbox, 'Requests', `${state.pendingRequestsCount} new`),
                tile('data-sec="all_over"', ICONS.file, 'Report', 'Month wise'),
                tile('data-sec="timetable"', ICONS.clock, 'Timetable', 'Lectures'),
                tile('id="qa-tile-letters"', ICONS.print, 'Letters', 'Print')
            ])}
            ${lecs.length && !d?.holiday ? `<div class="stagger-in delay-2 grid grid-cols-2 lg:grid-cols-4 gap-3" ${isAgg() ? '' : 'id="day-card"'}>${lecs.map(l => { const c = lecCount(l.id), open = c.p + c.a > 0; return `<button type="button" data-dlec="${l.id}" class="lecx ${open ? 'glass-panel border border-olive-700/15 dark:border-sand-300/15' : 'todo'}"><span class="flex items-baseline justify-between gap-2"><strong class="text-xl">${esc(l.code)}</strong><span class="text-xs font-bold opacity-80">${esc(String(l.start || '').slice(0, 5))}</span></span><span class="block text-xs font-semibold opacity-80 mt-0.5">${esc(l.faculty)} • ${esc(l.room)}</span>${open ? `<span class="flex flex-wrap gap-1.5 mt-3"><span class="chipP px-2.5 py-1 rounded-full text-xs font-extrabold">${c.p}P</span><span class="chipA px-2.5 py-1 rounded-full text-xs font-extrabold">${c.a}A</span></span>` : '<span class="block mt-3 text-center rounded-full py-2 bg-olive-800 text-sand-100 text-xs font-extrabold">Mark now</span>'}</button>`; }).join('')}</div>` : ''}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="stagger-in delay-3 lg:col-span-4 hero-olive-sand p-5 flex flex-col items-center gap-3">
                    <h3 class="self-start text-base font-extrabold text-sand-100">Class attendance</h3>
                    ${renderGaugeSvg(overallPct, 220)}
                    <p class="text-xs font-semibold text-sand-200 tabular-nums">${totP}/${totH} ${state.policyMode === 'REAL' ? 'lectures • Modular' : 'days • Aggregate'}</p>
                    <div class="w-full flex justify-between items-center text-xs font-bold text-sand-100"><span>${eligible} eligible</span><button type="button" id="qa-low" class="underline underline-offset-4 min-h-[36px] text-red-300 cursor-pointer">${below} below 75%</button></div>
                </div>
                <div class="stagger-in delay-4 lg:col-span-5 min-w-0 ${CLS.card} p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3"><h3 class="text-base font-extrabold">Attendance trend</h3><div class="${CLS.pillWrap}">${['daily', 'weekly', 'monthly'].map(g => `<button type="button" data-agran="${g}" class="adm-gran-btn min-h-[40px] px-3 py-1.5 rounded-lg text-xs font-bold capitalize cursor-pointer ${state.adminGranularity === g ? 'bg-olive-700 text-sand-100 dark:bg-sand-300 dark:text-olive-950' : 'opacity-80'}">${g}</button>`).join('')}</div></div>
                    ${state.dashboardSeries.length === 0 ? `<div class="h-64 flex items-center justify-center text-xs opacity-80">No finalized attendance data yet.</div>` : `<div class="relative h-72 w-full min-w-0 overflow-hidden"><canvas id="overall-attendance-chart"></canvas></div>`}
                </div>
                <div class="stagger-in delay-4 lg:col-span-3 ${CLS.card} p-5">
                    <div class="flex items-center justify-between mb-2"><h3 class="text-base font-extrabold">Absent on this day</h3><strong class="text-red-700 dark:text-red-300 text-lg">${absentList.length}</strong></div>
                    ${absentList.slice(0, 6).map(s => `<div class="flex items-center justify-between gap-2 py-2.5 border-b border-olive-700/10 dark:border-sand-300/10 text-xs"><span class="min-w-0"><strong class="block truncate">${esc(s.fullName)}</strong><span class="font-mono opacity-80">${esc(s.rollNumber)}</span></span><span class="chipA px-2.5 py-1 rounded-full font-extrabold">A</span></div>`).join('') || '<p class="py-8 text-center text-xs opacity-80">No one is marked absent.</p>'}
                    ${absentList.length > 6 ? '<button type="button" data-sec="attendance" class="adm-nav-btn mt-2 min-h-[40px] text-xs font-extrabold underline underline-offset-4">See all in attendance</button>' : ''}
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div class="stagger-in delay-4 lg:col-span-12 ${CLS.card} p-5">${renderCalendarWidget()}</div>

            </div>`;
        }

        function renderCalendarWidget() {
            const y = state.calYear, m = state.calMonth, firstDow = new Date(y, m, 1).getDay(), daysInMonth = new Date(y, m + 1, 0).getDate();
            const finSet = new Set(), draftSet = new Set(), holMap = new Map();
            state.attendanceDays.forEach(d => { if (Number(d.total_count) > 0) (d.status === 'FINALIZED' ? finSet : draftSet).add(d.attendance_date); });
            state.holidays.forEach(h => holMap.set(h.holiday_date, h.title));
            let cells = '<div></div>'.repeat(firstDow);
            for (let day = 1; day <= daysInMonth; day++) {
                const ymd = `${y}-${String(m + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`, isSel = ymd === state.attDate;
                let cls = 'bg-sand-200/55 dark:bg-olive-900/70 text-olive-800 dark:text-sand-200';
                if (holMap.has(ymd)) cls = 'bg-[#5c787e]/25 text-[#375157] dark:text-[#b2cdd2] font-bold';
                else if (finSet.has(ymd)) cls = 'bg-emerald-700 text-white font-bold';
                else if (draftSet.has(ymd)) cls = 'bg-ochre-500/25 text-[#6f4c10] dark:text-[#f0c987] font-bold';
                cells += `<button type="button" data-caldate="${ymd}" class="cal-day-btn aspect-square rounded-xl text-xs flex items-center justify-center cursor-pointer ${cls} ${isSel ? 'ring-2 ring-terra-500' : ''}">${day}</button>`;
            }
            return `<div class="flex items-center justify-between mb-3"><h3 class="font-display font-bold text-sm">${MONTHS_FULL[m]} ${y}</h3><div class="flex gap-1"><button type="button" id="cal-prev" class="w-8 h-8 rounded-lg border border-olive-700/20 text-xs font-bold cursor-pointer">&lsaquo;</button><button type="button" id="cal-next" class="w-8 h-8 rounded-lg border border-olive-700/20 text-xs font-bold cursor-pointer">&rsaquo;</button></div></div><div class="grid grid-cols-7 gap-1 text-center text-[11.5px] font-bold opacity-80 mb-1"><span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span></div><div class="grid grid-cols-7 gap-1.5">${cells}</div>`;
        }

        function renderAdminRequests(div) {
            return `
            <div data-tilt="wide" class="stagger-in delay-1 ${CLS.card} p-4 sm:p-5 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-olive-700/15 dark:border-sand-300/15">
                    <div><h2 class="text-base sm:text-lg font-extrabold">Student Correction Requests — ${esc(div.name)}</h2><p class="text-xs opacity-80">Approving a slot request automatically updates attendance to Present (P) and refreshes division stats.</p></div>
                    <button type="button" id="btn-refresh-reqs" class="${CLS.btnSec}">Refresh</button>
                </div>
                ${state.adminRequests.length === 0 ? `<p class="text-xs opacity-80 py-8 text-center">No attendance dispute requests submitted yet.</p>` : `<div class="space-y-3">${state.adminRequests.map(r => `
                    <div class="p-4 rounded-2xl border border-olive-700/15 dark:border-sand-300/15 bg-sand-50/70 dark:bg-olive-900/50 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="space-y-0.5 min-w-0">
                            <div class="font-bold text-sm">${esc(r.full_name)} <span class="font-mono opacity-80">(${esc(r.roll_number)})</span></div>
                            <div class="font-mono opacity-75">${esc(r.attendance_date)} ${r.subject_code ? `• ${esc(fullSub(r.subject_code, r.subject_name))}` : ''}</div>
                            <div class="opacity-85">${esc(r.reason)}</div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-2.5 py-1 rounded-full font-extrabold text-[11.5px] ${r.status === 'APPROVED' ? 'bg-emerald-700 text-white' : r.status === 'REJECTED' ? 'bg-terra-500 text-white' : 'bg-ochre-500/25 text-[#6f4c10] dark:text-[#f0c987]'}">${esc(r.status)}</span>
                            ${r.status === 'PENDING' ? `<button type="button" data-reqapp="${r.id}" class="btn-req-app ${CLS.btnPri} py-1.5 px-3">Approve</button><button type="button" data-reqrej="${r.id}" class="btn-req-rej ${CLS.btnDanger} py-1.5 px-3">Reject</button>` : ''}
                        </div>
                    </div>`).join('')}</div>`}
            </div>`;
        }

        const PA_BASE = 'pa-mark-btn rounded-xl text-sm font-extrabold border cursor-pointer';
        const paCls = (x, on) => `${PA_BASE} ${on ? (x === 'P' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-red-700 text-white border-red-700') : 'border-olive-700/30 dark:border-sand-300/30 bg-sand-50/80 dark:bg-olive-950/60'}`;
        const attCountText = (id) => { const c = lecCount(id); return `<strong class="text-emerald-700 dark:text-emerald-400">${c.p} Present</strong> • <strong class="text-red-700 dark:text-red-400">${c.a} Absent</strong>${c.left ? ` • ${c.left} left` : ''}`; };
        const lecBadge = (id) => { if (isCancelledLec(id)) return 'Cancelled'; const c = lecCount(id); return c.total && !c.left ? (c.a ? `${c.a} absent` : 'All present') : c.left === c.total ? 'Not marked' : `${c.left} left`; };
        const lecBar = (id) => { const c = lecCount(id), w = (n) => c.total ? (n / c.total * 100).toFixed(1) : 0; return `<span class="block h-full bg-emerald-600" style="width:${w(c.p)}%"></span><span class="block h-full bg-red-600" style="width:${w(c.a)}%"></span>`; };
        const aggBar = (a) => { const t = state.students.length || 1; return `<span class="block h-full bg-emerald-600" style="width:${((t - a) / t * 100).toFixed(1)}%"></span><span class="block h-full bg-red-600" style="width:${(a / t * 100).toFixed(1)}%"></span>`; };
        function renderActbar() {
            const lecs = activeLecs(), done = lecs.filter(l => !lecCount(l.id).left).length, all = lecs.length > 0 && done === lecs.length, nx = nextLec(), fin = state.attDayData?.dayRecord?.status === 'FINALIZED';
            return `<div id="actbar" class="sticky bottom-[92px] lg:bottom-4 z-20 hero-olive-sand rounded-2xl border border-sand-300/25 shadow-2xl p-2 flex items-center gap-2">
                <span class="hidden sm:block flex-1 pl-2 text-sm">${done} of ${lecs.length} lectures marked${state.attDirty ? ' • not saved' : ''}</span>
                ${fin ? '' : `<button type="button" id="btn-save-draft" class="flex-1 sm:flex-none min-h-[46px] px-2 sm:px-4 rounded-xl border border-sand-300/35 text-sand-100 text-[13px] sm:text-sm font-bold whitespace-nowrap cursor-pointer">Save Draft</button>`}
                ${nx && !all ? `<button type="button" id="btn-next-lec" class="flex-1 sm:flex-none min-h-[46px] px-2 sm:px-4 rounded-xl bg-sand-300 text-olive-950 text-[13px] sm:text-sm font-extrabold whitespace-nowrap cursor-pointer">Next: ${esc(nx.code)}</button>` : ''}
                <button type="button" id="btn-finish-day" ${state.students.length ? '' : 'disabled'} class="flex-1 sm:flex-none min-h-[46px] px-2 sm:px-4 rounded-xl text-[13px] sm:text-sm font-extrabold whitespace-nowrap cursor-pointer disabled:opacity-40 ${all ? 'bg-emerald-700 text-white' : 'border border-sand-300/35 text-sand-100'}">${fin ? 'Save Update' : 'Finish Day'}</button>
            </div>`;
        }
        function renderAdminAttendance(div) {
            const d = state.attDayData, dow = d?.dayOfWeek || WEEKDAYS[parseYMD(state.attDate).getDay()], lectures = d?.lectures || [], holiday = d?.holiday || null;
            const isFin = d?.dayRecord?.status === 'FINALIZED', isLocked = isAttLocked(), schedules = getSchedulesList();
            const lec = lectures.find(l => String(l.id) === String(state.selectedLectureId)) || lectures[0] || null, canc = lec && isCancelledLec(lec.id);
            const agg = isAgg(), dayAbs = agg ? dayAbsentMap() : new Map(), act = activeLecs(), idx = lec ? act.findIndex(l => l.id === lec.id) : -1, prev = idx > 0 ? act[idx - 1] : null;
            const sel = 'min-h-[44px] w-full lg:w-auto px-3 rounded-xl border border-olive-700/25 dark:border-sand-300/25 bg-sand-50/90 dark:bg-olive-950/80 text-sm font-bold', step = `${CLS.btnSec} btn-touch text-lg`;
            return `
            <div data-tilt="wide" class="stagger-in delay-1 ${CLS.card} p-4 sm:p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div><h2 class="text-base sm:text-lg font-extrabold">Daily Attendance (${esc(div.name)})</h2><p class="text-xs opacity-80">${fmtDate(state.attDate)} • ${act.length} lecture${act.length === 1 ? '' : 's'}${isFin ? ' • Finished' : ''}</p></div>
                    <div class="flex items-center gap-1.5 w-full sm:w-auto"><button type="button" id="att-prev" aria-label="Previous day" class="${step}">&lsaquo;</button><input type="date" id="att-date-picker" aria-label="Date" value="${state.attDate}" class="${sel} flex-1 min-w-0 text-center"><button type="button" id="att-next" aria-label="Next day" class="${step}">&rsaquo;</button><button type="button" id="att-today" class="${CLS.btnSec} min-h-[44px]">Today</button></div>
                </div>
                <div class="flex flex-wrap items-end gap-2">
                    <div class="sched-ai flex items-end gap-2 flex-1 lg:flex-none min-w-0">
                        <label class="flex-1 min-w-0"><span class="${CLS.lbl}">Schedule</span><select id="att-sched-select" class="${sel}">${schedules.map(sc => `<option value="${sc.id}" ${Number(sc.id) === Number(state.attScheduleId) ? 'selected' : ''}>${esc(sc.name)}</option>`).join('')}</select></label>
                        ${!holiday && lectures.length && !agg ? `<button type="button" id="btn-ai-attendance" ${isLocked ? 'disabled' : ''} class="${CLS.btnPri} min-h-[44px] shrink-0 disabled:opacity-40">${ICONS.spark}<span>AI Attendance</span></button>` : ''}
                    </div>
                    ${hasWeek3(state.attScheduleId) || state.attWeekPattern === 'W3' ? `<select id="att-wp-select" aria-label="Week" class="${sel}"><option value="W124" ${state.attWeekPattern === 'W124' ? 'selected' : ''}>Week 1, 2, 4</option><option value="W3" ${state.attWeekPattern === 'W3' ? 'selected' : ''}>Week 3</option></select>` : ''}
                    ${!holiday && !isFin ? `<button type="button" id="btn-declare-holiday" class="${CLS.btnSec} min-h-[44px]">${ICONS.umbrella}<span>Holiday</span></button>` : ''}
                </div>
                ${holiday ? `<div class="p-4 rounded-xl bg-[#5c787e]/15 border border-[#5c787e]/45 flex justify-between items-center gap-2"><strong>Holiday: ${esc(holiday.title)}</strong><button type="button" id="btn-remove-holiday" class="${CLS.btnDanger} min-h-[44px]">Remove</button></div>` : isLocked && !agg ? `<div class="p-3 rounded-xl bg-olive-700/15 dark:bg-sand-300/15 flex justify-between items-center gap-2 text-sm"><span class="flex items-center gap-2">${ICONS.lock}<span>Finished &amp; locked</span></span><button type="button" id="btn-enable-edit" class="${CLS.btnPri} min-h-[44px]">Edit Attendance</button></div>` : ''}
                ${!holiday && !lectures.length ? `<p class="py-6 text-center text-sm opacity-80">${d?.future ? `Attendance for ${fmtDate(state.attDate)} opens on that day. You can still mark it as a holiday.` : dow === 'Sunday' ? 'Sunday has no lectures.' : `No lectures on ${dow} in this timetable. Try the other week, or add lectures in Timetable.`}</p>` : ''}
            </div>
            ${!holiday && lec ? `
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-5 items-start">
                    <div data-keep="lecs" class="no-bar stagger-in delay-2 min-w-0 lg:col-span-4 lg:sticky lg:top-24 flex lg:flex-col gap-2 overflow-x-auto lg:overflow-visible p-0.5 -m-0.5">
                        ${lectures.map((l, i) => { const on = l.id === lec.id, c = isCancelledLec(l.id); return `<div class="relative shrink-0 w-[172px] lg:w-full flex rounded-2xl border ${on ? 'hero-olive-sand border-sand-300/40 shadow-lg' : 'glass-panel border-olive-700/20 dark:border-sand-300/20'}"><button type="button" data-lec="${l.id}" aria-pressed="${on}" class="att-lec-btn flex-1 min-w-0 text-left p-3 pr-0 cursor-pointer"><span class="block text-[12px] font-mono ${on ? 'text-sand-200' : 'opacity-80'}">${i + 1}. ${esc(l.start)}–${esc(l.end)}</span><span class="block font-extrabold text-sm leading-snug mt-0.5 ${c ? 'line-through opacity-80' : ''}"><span class="lg:hidden">${esc(l.code)}</span><span class="hidden lg:inline">${esc(fullSub(l.code, l.name))}</span></span><span class="block text-[12px] mt-0.5 ${on ? 'text-sand-200' : 'opacity-80'}">${esc(l.faculty)} • ${esc(l.room)}</span><span data-lecbadge="${l.id}" class="block text-[12px] font-bold mt-1.5">${agg && !c && lecCount(l.id).p + lecCount(l.id).a ? (dayAbs.size ? `${dayAbs.size} absent` : 'All present') : lecBadge(l.id)}</span><span data-lecbar="${l.id}" class="mt-1 flex h-1.5 rounded-full overflow-hidden ${on ? 'bg-sand-300/25' : 'bg-olive-700/15 dark:bg-sand-300/15'}">${c ? '' : agg && lecCount(l.id).p + lecCount(l.id).a ? aggBar(dayAbs.size) : lecBar(l.id)}</span></button><button type="button" data-lecmenu="${l.id}" aria-label="Options for ${esc(fullSub(l.code, l.name))}" class="btn-lec-menu w-11 h-11 shrink-0 flex items-center justify-center cursor-pointer">${ICONS.kebab}</button></div>`; }).join('')}
                    </div>
                    <div class="min-w-0 lg:col-span-8 space-y-3">
                        <div class="stagger-in delay-3 ${CLS.card} p-4 sm:p-5 space-y-3">
                            <div><h3 class="text-lg font-extrabold leading-snug">${esc(fullSub(lec.code, lec.name))}</h3><p class="text-xs opacity-80">${esc(fmtTime(lec.start, lec.end))} • ${esc(lec.faculty)} • ${esc(lec.room)}</p>${canc ? '' : `<p id="att-count" class="text-sm mt-1" aria-live="polite">${agg ? (lecCount(lec.id).p + lecCount(lec.id).a ? `<strong class="text-emerald-700 dark:text-emerald-400">${state.students.length - dayAbs.size} Present</strong> • <strong class="text-red-700 dark:text-red-400">${dayAbs.size} Absent</strong> (whole day)` : 'Not marked yet') : attCountText(lec.id)}</p>`}</div>
                            ${agg && !canc && state.students.length ? `<div class="agg-note"><p><strong>Automatic from Modular.</strong> One absent lecture makes the whole day absent.</p><button type="button" id="btn-mark-modular" class="${CLS.btnPri} min-h-[44px]">${isFin ? 'Edit in Modular' : 'Mark in Modular'}</button></div>` : ''}
                            ${!isLocked && !agg && !canc && state.students.length ? `<div class="flex flex-wrap gap-2"><button type="button" id="btn-all-p" class="${CLS.btnPri} min-h-[44px]">All Present</button><button type="button" id="btn-all-a" class="${CLS.btnSec} min-h-[44px]">All Absent</button>${prev && !lecCount(prev.id).left ? `<button type="button" id="btn-copy-lec" data-from="${prev.id}" class="${CLS.btnSec} min-h-[44px]">Same as ${esc(prev.code)}</button>` : ''}</div>` : ''}
                            ${canc ? `<div class="p-4 rounded-xl bg-red-600/10 border border-red-600/30 text-sm flex flex-wrap items-center justify-between gap-3"><span class="font-bold">Cancelled on ${fmtDate(state.attDate)}. It does not count for anyone.</span><button type="button" id="btn-restore-lec" class="${CLS.btnPri} min-h-[44px]">Restore Lecture</button></div>` : !state.students.length ? '<p class="py-6 text-center text-sm opacity-80">No students in this division yet.</p>' : `
                            <div class="space-y-2">${state.students.map(s => { const raw = state.workingMarks[String(lec.id)]?.[String(s.id)] || '', why = dayAbs.get(String(s.id)), v = agg && raw && why ? 'A' : raw; return `<div data-row="${s.id}" class="p-2.5 pl-3.5 rounded-2xl border flex items-center justify-between gap-2 ${v === 'A' ? 'border-red-600/40 bg-red-600/10' : 'border-olive-700/15 dark:border-sand-300/15'}"><div class="min-w-0"><div class="font-bold text-sm leading-snug">${esc(s.fullName)}</div><div class="font-mono text-[12px] opacity-75">${esc(s.rollNumber)}${why ? ` • absent in ${esc([...new Set(why)].join(', '))}` : ''}</div></div><div class="flex gap-2 shrink-0">${agg ? `<span class="agg-mark ${v}">${v === 'P' ? 'Present' : v === 'A' ? 'Absent' : 'Not marked'}</span>` : ['P', 'A'].map(x => `<button type="button" ${isLocked ? 'disabled' : ''} data-stu="${s.id}" data-val="${x}" aria-pressed="${v === x}" aria-label="${x === 'P' ? 'Present' : 'Absent'}: ${esc(s.fullName)}" class="${paCls(x, v === x)}">${x}</button>`).join('')}</div></div>`; }).join('')}</div>`}
                        </div>
                        ${isLocked || (agg && !state.attDirty) ? '' : renderActbar()}
                    </div>
                </div>` : ''}
            <div class="stagger-in delay-4 ${CLS.card} p-4"><h3 class="text-sm font-extrabold mb-2">Recorded Dates</h3><div data-keep="days" class="no-bar flex gap-2 overflow-x-auto">${state.attendanceDays.filter(r => Number(r.total_count) > 0).map(rd => `<button type="button" data-rdate="${rd.attendance_date}" data-rwp="${rd.week_pattern}" data-rsched="${rd.schedule_id || 0}" class="recent-day-btn shrink-0 min-h-[42px] px-3.5 rounded-xl text-xs font-bold border cursor-pointer ${rd.attendance_date === state.attDate ? 'bg-olive-700 text-sand-100 border-olive-700 dark:bg-sand-300 dark:text-olive-950' : 'border-olive-700/25 dark:border-sand-300/25'}">${fmtDate(rd.attendance_date)}${rd.status === 'FINALIZED' ? '' : ' (Draft)'}</button>`).join('') || '<span class="text-xs opacity-80">None yet.</span>'}</div></div>`;
        }

        function renderWhatsAppBtn(s) {
            if (!s.metrics?.isLowAttendance || !state.session?.user?.isMentor) return '';
            return `<a href="${esc(buildWhatsAppUrl(s.phoneNumber, s.whatsappMessage))}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-[#2c6b4f] text-white text-xs font-extrabold">WA</a>`;
        }

        function renderAdminStudents(div) {
            const q = state.studentSearch.trim().toLowerCase();
            const list = state.students.filter(s => (!q || s.fullName.toLowerCase().includes(q) || s.rollNumber.toLowerCase().includes(q) || s.enrollmentNumber.toLowerCase().includes(q)));
            const lowStudents = state.students.filter(s => s.metrics.isLowAttendance);
            return `
            <div data-tilt="wide" class="stagger-in delay-1 ${CLS.card} p-4 sm:p-5 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-olive-700/15 dark:border-sand-300/15">
                    <div><h2 class="text-base sm:text-lg font-extrabold">Students — ${esc(div.name)}</h2><p class="text-xs opacity-80">${list.length} of ${state.students.length} students</p></div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" id="btn-toggle-spw" class="${CLS.btnSec}">${ICONS.eye}<span>${state.showStudentPasswords ? 'Hide Pass' : 'Show Pass'}</span></button>
                        <button type="button" id="btn-open-letters" class="${CLS.btnSec}">${ICONS.print}<span>Letters (${lowStudents.length})</span></button>
                        <button type="button" id="btn-csv-import" class="${CLS.btnSec}">${ICONS.upload}<span>CSV</span></button>
                        <a href="${esc(API_BASE)}?action=export_students_csv&division_id=${div.id}" class="${CLS.btnSec}">${ICONS.download}<span>Export</span></a>
                        <button type="button" id="btn-add-stu" class="${CLS.btnPri}">${ICONS.plus}<span>Add</span></button>
                    </div>
                </div>
                <input type="search" id="stu-search-inp" value="${esc(state.studentSearch)}" placeholder="Search name, roll, or enrollment..." class="${CLS.inp}">
                <div class="space-y-2.5">${list.map(s => `
                    <div class="p-3.5 rounded-2xl border border-olive-700/15 dark:border-sand-300/15 bg-sand-50/70 dark:bg-olive-900/50 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl ${avatarCls(s.rollNumber)} flex items-center justify-center font-extrabold shrink-0">${initials(s.fullName)}</div>
                            <div class="min-w-0">
                                <div class="font-bold text-sm leading-snug">${esc(s.fullName)}</div>
                                <div class="font-mono opacity-75">${esc(s.rollNumber)} • ${esc(s.enrollmentNumber)} • <strong class="${s.metrics.total === 0 ? '' : s.metrics.isEligible ? 'text-emerald-700 dark:text-emerald-400' : 'text-red-700 dark:text-red-400'}">${s.metrics.total === 0 ? 'No data' : `${s.metrics.pct}%`}</strong></div>
                                <div class="mt-1.5 h-1.5 w-40 max-w-full rounded-full overflow-hidden bg-olive-700/15 dark:bg-sand-300/15"><div class="h-full ${s.metrics.isEligible ? 'bg-emerald-600' : 'bg-red-600'}" style="width:${s.metrics.pct}%"></div></div>
                                ${state.showStudentPasswords ? `<div class="font-mono text-[12px] mt-0.5 text-olive-700 dark:text-sand-300">Pass: <strong>${s.passwordPlain ? esc(s.passwordPlain) : (s.mustChangePassword ? `Birthdate ${esc(s.dob || 'RollNo')}` : 'Hashed')}</strong></div>` : ''}
                            </div>
                        </div>
                        <div class="grid grid-cols-4 sm:flex gap-1.5 w-full sm:w-auto">
                            <button type="button" data-pwstu="${s.id}" class="btn-pw-stu ${CLS.btnSec} min-h-[42px] px-2.5">${ICONS.key}<span>Pass</span></button>
                            <button type="button" data-vstu="${s.id}" class="btn-view-stu ${CLS.btnSec} min-h-[42px] px-2.5">Report</button>
                            <button type="button" data-estu="${s.id}" class="btn-edit-stu ${CLS.btnSec} min-h-[42px] px-2.5">Edit</button>
                            <button type="button" data-dstu="${s.id}" class="btn-del-stu ${CLS.btnDanger} min-h-[42px] px-2.5">Del</button>
                        </div>
                    </div>`).join('') || '<p class="py-8 text-center text-sm opacity-80">No student matches this search.</p>'}</div>
            </div>`;
        }

        function renderAdminPctFilter(div) {
            const threshold = parsePercentageThreshold(state.pctFilterQuery), hasValid = threshold !== null;
            const filtered = hasValid ? state.students.filter(s => Number(s.metrics.pct) < threshold) : [];
            return `<div class="stagger-in delay-1 ${CLS.card} p-5 space-y-4"><div class="flex justify-between items-center"><h2 class="text-base font-extrabold">% Filter — ${esc(div.name)}</h2>${hasValid ? `<button type="button" id="btn-print-pct-list" class="${CLS.btnPri}">${ICONS.print}<span>Print (${filtered.length})</span></button>` : ''}</div><input id="pct-filter-inp" value="${esc(state.pctFilterQuery)}" placeholder="Enter percentage e.g. 75" aria-label="Below percentage" inputmode="decimal" class="${CLS.inp} font-mono">${hasValid && !filtered.length ? `<p class="py-6 text-center text-sm opacity-80">No student is below ${threshold}%.</p>` : ''}${filtered.map(s => `<div class="p-3 rounded-xl border border-olive-700/15 flex justify-between text-xs"><strong>${esc(s.fullName)} (${esc(s.rollNumber)})</strong><span class="font-mono font-extrabold text-red-700 dark:text-red-400">${s.metrics.pct}%</span></div>`).join('')}</div>`;
        }

        const dmy = (ymd) => String(ymd || '').split('-').reverse().join('/');
        const monShort = (ym) => { const [y, m] = ym.split('-').map(Number); return `${MONTHS_SHORT[m - 1]} ${y}`; };
        function renderAdminAllOverReport(div) {
            const rep = state.allOverReport, real = aoPolicy() === 'REAL', months = rep?.months || [], rows = aoVisibleRows(), all = rep?.rows || [], unit = real ? 'lectures' : 'days';
            const withData = all.map(r => aoCell(r, 'all')).filter(c => c.pct !== null), sumP = withData.reduce((n, c) => n + c.p, 0), sumT = withData.reduce((n, c) => n + c.t, 0), low = withData.filter(c => c.pct < 75).length;
            const colour = (p) => p === null ? 'opacity-80' : p < 75 ? 'text-red-700 dark:text-red-400' : 'text-emerald-700 dark:text-emerald-400', show = (c) => c.pct === null ? '–' : `${c.pct}%`;
            const inpCls = `${CLS.inp} min-h-[46px]`, chip = (on) => `shrink-0 min-h-[42px] px-3.5 rounded-xl text-xs font-bold border cursor-pointer ${on ? 'bg-olive-700 text-sand-100 border-olive-700 dark:bg-sand-300 dark:text-olive-950' : 'border-olive-700/25 dark:border-sand-300/25'}`;
            const below = parsePercentageThreshold(state.aoBelow);
            const empty = state.aoLoading ? 'Preparing the report…' : !rep ? 'Could not load the report. Open this page again.' : !months.length ? 'No finished attendance yet for these dates.' : 'No student matches. Change the search or the percentage.';
            return `
            <div class="stagger-in delay-1 ${CLS.card} p-4 sm:p-5 space-y-4">
                <div class="flex flex-wrap justify-between items-center gap-3">
                    <div><h2 class="text-lg font-extrabold">All-Over Report — ${esc(div.name)}</h2><p class="text-xs opacity-80">${rep?.lastDate ? `${real ? 'Modular (lectures)' : 'Aggregate (days)'} • up to ${dmy(rep.lastDate)} • ${rep.dayCount} college day${rep.dayCount === 1 ? '' : 's'}` : 'Month by month and total'}</p></div>
                    <div class="flex w-full sm:w-auto"><button type="button" id="ao-print" ${rows.length && months.length ? '' : 'disabled'} class="${CLS.btnPri} min-h-[46px] flex-1 sm:flex-none disabled:opacity-40">${ICONS.print}<span>Print (${months.length ? rows.length : 0})</span></button></div>
                </div>
                ${sumT ? `<div class="grid grid-cols-3 gap-2 text-center"><div class="hero-olive-sand rounded-2xl p-3"><div class="text-xl sm:text-2xl font-extrabold tabular-nums">${(sumP / sumT * 100).toFixed(1)}%</div><div class="text-[12px] opacity-90">Class average</div></div><div class="sand-card rounded-2xl p-3"><div class="text-xl sm:text-2xl font-extrabold tabular-nums">${low}</div><div class="text-[12px]">Below 75%</div></div><div class="rounded-2xl p-3 border border-olive-700/15 dark:border-sand-300/15"><div class="text-xl sm:text-2xl font-extrabold tabular-nums">${withData.length - low}</div><div class="text-[12px]">75% or more</div></div></div>` : ''}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                    <div class="col-span-2 lg:col-span-1"><label class="${CLS.lbl}" for="ao-search">Search</label><input id="ao-search" type="search" value="${esc(state.aoSearch)}" placeholder="Name or roll no." class="${inpCls}"></div>
                    <div><label class="${CLS.lbl}" for="ao-upto">Up to date</label><input id="ao-upto" type="date" value="${esc(state.aoUpto)}" class="${inpCls}"></div>
                    <div><label class="${CLS.lbl}" for="ao-below">Below %</label><input id="ao-below" inputmode="decimal" value="${esc(state.aoBelow)}" placeholder="50" class="${inpCls} font-mono"></div>
                    <div><label class="${CLS.lbl}" for="ao-on">Check % of</label><select id="ao-on" class="${inpCls}"><option value="all">Total</option>${months.map(m => `<option value="${m.ym}" ${state.aoOn === m.ym ? 'selected' : ''}>${monShort(m.ym)}</option>`).join('')}</select></div>
                </div>
            </div>
            <div class="stagger-in delay-2 ${CLS.card} p-4 sm:p-5">
                <div class="flex items-center justify-between gap-2 mb-3"><h3 class="text-sm font-extrabold">${rows.length} student${rows.length === 1 ? '' : 's'}${below !== null ? ` below ${below}% in ${state.aoOn === 'all' ? 'total' : monShort(state.aoOn)}` : ''}</h3></div>
                ${!rows.length || !months.length ? `<p class="py-10 text-center text-sm opacity-80">${empty}</p>` : `
                <div class="hidden lg:block overflow-x-auto"><table class="w-full text-sm tabular-nums"><thead><tr class="text-left border-b-2 border-olive-700/25 dark:border-sand-300/25"><th class="py-1 pr-3 font-bold"><button type="button" data-aosort="roll" class="ao-th">Roll${state.aoSort === 'roll' ? ' ↓' : ''}</button></th><th class="py-2.5 pr-3 font-bold">Name</th>${months.map(m => `<th class="py-2.5 px-2 text-right font-bold whitespace-nowrap">${monShort(m.ym)}<span class="block text-[12px] font-normal opacity-80">up to ${dmy(m.lastDate).slice(0, 5)}</span></th>`).join('')}<th class="py-1 pl-3 text-right font-bold"><button type="button" data-aosort="${state.aoSort === 'low' ? 'high' : 'low'}" class="ao-th">Total${state.aoSort === 'low' ? ' ↑' : state.aoSort === 'high' ? ' ↓' : ''}</button><span class="block text-[12px] font-normal opacity-80">${unit}</span></th></tr></thead>
                    <tbody>${rows.map(r => { const t = aoCell(r, 'all'); return `<tr class="border-b border-olive-700/10 dark:border-sand-300/10"><td class="py-2.5 pr-3 font-mono text-[13px]">${esc(r.rollNumber)}</td><td class="py-2.5 pr-3 font-bold">${esc(r.fullName)}</td>${months.map(m => { const c = aoCell(r, m.ym); return `<td class="py-2.5 px-2 text-right whitespace-nowrap"><span class="font-bold ${colour(c.pct)}">${show(c)}</span>${c.t ? `<span class="block text-[12px] opacity-80">${c.p}/${c.t}</span>` : ''}</td>`; }).join('')}<td class="py-2.5 pl-3 text-right whitespace-nowrap"><span class="text-base font-extrabold ${colour(t.pct)}">${show(t)}</span>${t.t ? `<span class="block text-[12px] opacity-80">${t.p}/${t.t}</span>` : ''}</td></tr>`; }).join('')}</tbody></table></div>
                <div class="lg:hidden space-y-2.5">${rows.map(r => { const t = aoCell(r, 'all'); return `<div class="p-3 rounded-2xl border border-olive-700/15 dark:border-sand-300/15"><div class="flex items-start justify-between gap-3"><div class="min-w-0"><div class="font-bold text-sm leading-snug">${esc(r.fullName)}</div><div class="font-mono text-[12px] opacity-80">${esc(r.rollNumber)}</div></div><div class="text-right shrink-0 tabular-nums"><div class="text-xl font-extrabold leading-tight ${colour(t.pct)}">${show(t)}</div><div class="text-[12px] opacity-80">${t.p}/${t.t} ${unit}</div></div></div>
                    <div class="grid grid-cols-3 gap-1.5 mt-2.5">${months.map(m => { const c = aoCell(r, m.ym); return `<div class="rounded-xl bg-olive-700/[.07] dark:bg-sand-300/10 px-2 py-1.5 text-center tabular-nums"><div class="text-[12px] opacity-80">${monShort(m.ym)}</div><div class="text-sm font-bold ${colour(c.pct)}">${show(c)}</div><div class="text-[12px] opacity-80">${c.t ? `${c.p}/${c.t}` : 'No data'}</div></div>`; }).join('')}</div></div>`; }).join('')}</div>`}
            </div>`;
        }

        // Prints exactly the list on screen: same policy, search, percentage and order.
        function printAllOverReport(div) {
            const rep = state.allOverReport, rows = aoVisibleRows(), months = rep?.months || []; if (!rows.length || !months.length) return;
            const real = aoPolicy() === 'REAL', below = parsePercentageThreshold(state.aoBelow), td = 'border:1px solid #555;padding:4px 6px;', wide = months.length > 4;
            const cell = (c, bold) => `<td style="${td}text-align:right;white-space:nowrap;">${c.pct === null ? '–' : `<span style="font-weight:${bold || c.pct < 75 ? 700 : 400};${c.pct < 75 ? 'color:#b00020;' : ''}">${c.pct}%</span> <span style="font-size:.86em;">(${c.p}/${c.t})</span>`}</td>`;
            const note = [real ? 'Modular (counted by lectures)' : 'Aggregate (counted by days: one absent lecture = whole day absent)', below !== null ? `Below ${below}% in ${state.aoOn === 'all' ? 'total' : monShort(state.aoOn)}` : '', state.aoSearch.trim() ? `Search: ${esc(state.aoSearch.trim())}` : ''].filter(Boolean).join(' • ');
            triggerA4Print(`<div style="font-family:Arial,Helvetica,sans-serif;color:#000;">
                <div style="text-align:center;margin-bottom:10px;"><div style="font-size:18px;font-weight:700;">Demo College of Computer Studies</div><div style="font-size:14px;font-weight:700;margin-top:3px;">Attendance Report: BCA Semester VI, Division ${esc(div.name)}</div><div style="font-size:12px;margin-top:3px;">Attendance up to ${dmy(rep.lastDate)} • ${rows.length} student${rows.length === 1 ? '' : 's'}</div><div style="font-size:12px;">${note}</div></div>
                <table style="width:calc(100% - 2px);border-collapse:collapse;font-size:${wide ? 11 : months.length > 2 ? 10.5 : 11.5}px;"><thead style="display:table-header-group;"><tr style="background:#eee;"><th style="${td}">No.</th><th style="${td}">Roll</th><th style="${td}text-align:left;">Name</th>${months.map(m => `<th style="${td}">${monShort(m.ym)}<br><span style="font-weight:400;">up to ${dmy(m.lastDate)}</span></th>`).join('')}<th style="${td}">Total</th></tr></thead>
                <tbody>${rows.map((r, i) => `<tr style="break-inside:avoid;"><td style="${td}text-align:center;">${i + 1}</td><td style="${td}white-space:nowrap;">${esc(r.rollNumber)}</td><td style="${td}">${esc(r.fullName)}</td>${months.map(m => cell(aoCell(r, m.ym))).join('')}${cell(aoCell(r, 'all'), true)}</tr>`).join('')}</tbody></table>
                <div style="display:flex;justify-content:space-between;margin-top:44px;font-size:12px;break-inside:avoid;"><span>Class Mentor: ____________________</span><span>Date: ${dmy(todayYMD())}</span></div></div>`, wide);
        }

        function renderAdminWhatsapp(div) {
            const scope = state.waScope, info = state.waInfo, list = waVisibleTargets(), roles = waRoles(), opened = waOpenedSet();
            const roleName = { S: 'Student', P: 'Parent' };
            const jobs = list.flatMap(t => roles.filter(w => waPhone(t, w)).map(w => ({ t, w, key: `${t.id}:${w}` })));
            const doneCount = jobs.filter(j => opened.has(j.key)).length, next = jobs.find(j => !opened.has(j.key) && !state.waSkipped.has(j.key));
            const missing = list.reduce((n, t) => n + roles.filter(w => !waPhone(t, w)).length, 0);
            const seg = (attr, items, cur) => `<div class="flex w-full rounded-xl bg-sand-200/80 dark:bg-olive-950/80 border border-olive-700/15 dark:border-sand-300/15 p-1">${items.map(([v, l]) => `<button type="button" ${attr}="${v}" aria-pressed="${cur === v}" class="flex-1 min-h-[40px] px-2 rounded-lg text-xs font-bold cursor-pointer ${cur === v ? 'bg-olive-700 text-sand-100 dark:bg-sand-300 dark:text-olive-950' : 'opacity-75'}">${l}</button>`).join('')}</div>`;
            const langs = [['en', 'English'], ['gu', 'ગુજરાતી']], stepBtn = `${CLS.btnSec} min-h-[44px] min-w-[44px]`;
            const waBtn = 'wa-leaf inline-flex items-center justify-center gap-2 min-h-[46px] px-3 rounded-xl text-sm font-extrabold cursor-pointer';

            const filters = scope === 'DAILY' ? `
                    <div class="flex items-center gap-2">
                        <button type="button" data-wastep="-1" aria-label="Previous day" class="${stepBtn}">&lsaquo;</button>
                        <input id="wa-date" type="date" aria-label="Date" value="${esc(state.waDate)}" class="${CLS.inp} min-w-0 flex-1 min-h-[44px] text-center font-bold">
                        <button type="button" data-wastep="1" aria-label="Next day" class="${stepBtn}">&rsaquo;</button>
                        <button type="button" data-waday="${todayYMD()}" class="wa-day-btn ${stepBtn}">Today</button>
                    </div>
` : `
                    <div class="grid ${scope === 'MONTHLY' ? 'grid-cols-2' : 'grid-cols-1'} gap-2">
                        ${scope === 'MONTHLY' ? `<div><label class="${CLS.lbl}" for="wa-month">Month</label><input id="wa-month" type="month" value="${esc(state.waMonth)}" class="${CLS.inp} min-h-[44px]"></div>` : ''}
                        <div><label class="${CLS.lbl}" for="wa-threshold">Below %</label><input id="wa-threshold" inputmode="decimal" value="${esc(state.waThreshold)}" class="${CLS.inp} min-h-[44px] font-mono"></div>
                    </div>`;

            const emptyText = state.waLoading ? 'Loading…' : !info ? 'Could not load the list. Open this page again.'
                : state.waTargets.length ? 'No name or roll number matches your search.'
                : !info.hasData ? (scope === 'DAILY' ? `No attendance is marked for ${fmtDate(state.waDate)}.` : 'No finalized attendance for this period.')
                : scope === 'DAILY' ? 'Everyone was present on this day.' : `No student is below ${info.threshold}%.`;

            return `
            <div class="stagger-in delay-1 ${CLS.card} p-4 sm:p-5 space-y-4">
                <div class="flex justify-between items-center gap-2"><div><h2 class="text-base sm:text-lg font-extrabold">WhatsApp Alerts — ${esc(div.name)}</h2><p class="text-xs opacity-80">${state.policyMode === 'REAL' ? 'Modular' : 'Aggregate'} policy</p></div></div>
                ${seg('data-wascope', [['DAILY', 'Day absentees'], ['MONTHLY', 'Monthly %'], ['ALL_OVER', 'Overall %']], scope)}
                <div class="space-y-2">${filters}</div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-olive-700/15 dark:border-sand-300/15">
                    <div><div class="${CLS.lbl}">Send to</div>${seg('data-wawho', [['S', 'Student'], ['P', 'Parent'], ['B', 'Both']], state.waWho)}</div>
                    ${roles.includes('S') ? `<div><div class="${CLS.lbl}">Student message in</div>${seg('data-walangs', langs, state.waLangS)}</div>` : ''}
                    ${roles.includes('P') ? `<div><div class="${CLS.lbl}">Parent message in</div>${seg('data-walangp', langs, state.waLangP)}</div>` : ''}
                </div>
            </div>
            ${info?.dayStatus === 'DRAFT' && state.waTargets.length ? `<div class="p-3.5 rounded-2xl bg-ochre-500/15 border border-ochre-500/40 text-xs font-bold">This day is still a draft. Finish the day first, so parents do not get a wrong message.</div>` : ''}
            ${jobs.length ? `
            <div id="wa-next-bar" class="sticky top-[68px] z-[9] rounded-2xl hero-olive-sand border border-sand-300/25 shadow-xl p-3.5 space-y-2.5">
                <div class="flex items-center justify-between gap-2 text-xs"><strong>${doneCount} of ${jobs.length} chats opened</strong>${doneCount || state.waSkipped.size ? `<button type="button" id="wa-reset" class="underline opacity-80 min-h-[32px] px-1 cursor-pointer">Start again</button>` : ''}</div>
                <div class="h-1.5 rounded-full bg-sand-300/20 overflow-hidden"><div class="h-full bg-emerald-400" style="width:${(doneCount / jobs.length * 100).toFixed(1)}%"></div></div>
                ${next ? `<div class="flex gap-2"><a id="wa-next" data-wakey="${next.key}" href="${esc(waUrl(next.t, next.w))}" target="atlas_wa" class="wa-open ${waBtn} flex-1 min-w-0 min-h-[48px] bg-emerald-600 hover:bg-emerald-700 text-white text-sm"><i class="wa-ic">${ICONS.whatsapp}</i><span class="truncate">Next: ${esc(next.t.fullName)}</span><span class="shrink-0">(${roleName[next.w]})</span></a><button type="button" id="wa-skip" data-wakey="${next.key}" class="${waBtn} border border-sand-300/30 text-sand-100">Skip</button></div>
                <p class="text-[12px] opacity-80">WhatsApp opens one chat at a time. Press Send there, come back, then tap Next.</p>` : `<p class="text-xs font-bold">${doneCount === jobs.length ? 'All chats opened.' : `Finished. ${jobs.length - doneCount} skipped.`}</p>`}
            </div>` : ''}
            <div class="stagger-in delay-2 ${CLS.card} p-4 sm:p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2"><h3 class="text-sm font-extrabold">${list.length} student${list.length === 1 ? '' : 's'}</h3>${missing ? `<span class="text-xs font-bold text-red-700 dark:text-red-300">${missing} number${missing === 1 ? '' : 's'} missing</span>` : ''}</div>
                ${state.waTargets.length ? `<input id="wa-search" type="search" value="${esc(state.waSearch)}" placeholder="Search name or roll no." aria-label="Search" class="${CLS.inp} min-h-[44px]">` : ''}
                <div class="space-y-2.5">${list.map(t => `
                    <div class="p-3 rounded-2xl border border-olive-700/15 dark:border-sand-300/15 bg-sand-50/70 dark:bg-olive-900/50 space-y-2.5 text-xs">
                        <div class="flex items-start justify-between gap-2"><div class="min-w-0"><div class="font-bold text-sm">${esc(t.fullName)}</div><div class="opacity-80 mt-0.5"><span class="font-mono">${esc(t.rollNumber)}</span> • ${t.pct !== undefined ? `${t.present}/${t.total} ${info.policyMode === 'REAL' ? 'lectures' : 'days'}` : `Absent in ${t.absentLectures.length} of ${t.totalLectures} lectures`}</div></div>
                        <div class="flex items-center gap-2 shrink-0">${t.pct !== undefined ? `<span class="font-mono font-extrabold text-red-700 dark:text-red-400 text-sm">${t.pct}%</span>` : ''}<button type="button" data-waprev="${t.id}" class="wa-preview min-h-[36px] px-2 underline opacity-80 cursor-pointer">Preview</button></div></div>
                        <div class="grid ${roles.length > 1 ? 'grid-cols-2' : 'grid-cols-1'} gap-2">${roles.map(w => {
                            const key = `${t.id}:${w}`, isOpen = opened.has(key);
                            return waPhone(t, w)
                                ? `<a data-wakey="${key}" href="${esc(waUrl(t, w))}" target="atlas_wa" class="wa-open ${waBtn} ${isOpen ? 'border border-emerald-600/50 text-emerald-700 dark:text-emerald-300' : 'bg-[#2c6b4f] hover:bg-[#24583f] text-white'}">${isOpen ? '<span>✓</span>' : `<i class="wa-ic">${ICONS.whatsapp}</i>`}<span>${roleName[w]}${isOpen ? ' opened' : ''}</span></a>`
                                : `<button type="button" data-waadd="${t.id}" data-warole="${w}" class="wa-add ${waBtn} border border-dashed border-terra-500/60 text-terra-500">${ICONS.plus}<span>${roleName[w]} no.</span></button>`;
                        }).join('')}</div>
                    </div>`).join('') || `<p class="text-xs opacity-80 text-center py-8">${esc(emptyText)}</p>`}</div>
            </div>`;
        }

        function openWaPreviewModal(t) {
            const bubble = (w, name) => `<div><div class="${CLS.lbl}">${name} — ${waLang(w) === 'gu' ? 'ગુજરાતી' : 'English'}</div><div class="p-3 rounded-2xl bg-emerald-600/10 border border-emerald-600/25 text-sm whitespace-pre-wrap break-words" style="font-family:'Inter','Noto Sans Gujarati','Shruti',sans-serif">${esc(buildWaMessage(t, w, waLang(w)))}</div></div>`;
            const dlg = openModal(`<div class="flex justify-between items-center gap-2 mb-3"><h3 class="text-base font-extrabold">Message preview</h3><button type="button" id="wp-close" class="${CLS.btnSec} min-h-[44px]">Close</button></div><div class="space-y-4">${waRoles().map(w => bubble(w, w === 'S' ? 'Student' : 'Parent')).join('')}</div>`);
            dlg.querySelector('#wp-close').onclick = closeModal;
        }

        function renderAdminTimetable(div) {
            const schedules = getSchedulesList(), currentSched = schedules.find(s => Number(s.id) === Number(state.ttScheduleId)) || schedules[0];
            const slots = state.timetable.filter(t => Number(t.scheduleId) === Number(currentSched.id) && t.weekPattern === state.ttWeekPattern);
            return `<div class="stagger-in delay-1 ${CLS.card} p-5 space-y-4"><div class="flex flex-wrap justify-between items-center gap-2"><h2 class="text-base font-extrabold">Timetable — ${esc(div.name)}</h2><button type="button" id="btn-new-schedule" class="${CLS.btnPri}">${ICONS.plus}<span>New Schedule</span></button></div><div class="flex flex-wrap gap-2"><select id="tt-sched-select" class="px-3 py-2 rounded-xl border border-olive-700/20 text-xs font-bold">${schedules.map(sc => `<option value="${sc.id}" ${Number(sc.id) === Number(currentSched.id) ? 'selected' : ''}>${esc(sc.name)}${sc.isActive ? ' (Active)' : ''}</option>`).join('')}</select><button type="button" id="btn-activate-sched" class="${CLS.btnSec}">Set Active</button><button type="button" id="btn-add-slot" class="${CLS.btnPri}">Add Slot</button><button type="button" id="btn-reset-tt" class="${CLS.btnSec}">Load Official 6-D</button><div class="${CLS.pillWrap}"><button type="button" data-twp="W124" class="tt-wp-btn min-h-[40px] px-3 py-1 rounded-lg text-xs font-bold ${state.ttWeekPattern === 'W124' ? 'bg-olive-700 text-sand-100' : ''}">${hasWeek3(currentSched.id) || state.ttWeekPattern === 'W3' ? 'Week 1, 2, 4' : 'All weeks'}</button><button type="button" data-twp="W3" class="tt-wp-btn min-h-[40px] px-3 py-1 rounded-lg text-xs font-bold ${state.ttWeekPattern === 'W3' ? 'bg-olive-700 text-sand-100' : ''}">${hasWeek3(currentSched.id) ? 'Week 3' : '+ Separate week 3'}</button></div></div><div class="grid grid-cols-1 md:grid-cols-2 gap-3">${WORKING_DAYS.map(day => { const ds = slots.filter(s => s.dayOfWeek === day).sort((a, b) => a.order - b.order); if (!ds.length) return ''; return `<div class="${CLS.cardSoft} p-4 space-y-2"><h3 class="font-bold text-sm">${day}</h3>${ds.map(sl => `<div class="p-2.5 rounded-xl border border-olive-700/15 flex justify-between items-center text-xs gap-2"><div class="min-w-0"><strong class="block leading-snug">${esc(fullSub(sl.code, sl.name))}</strong><div class="opacity-80">${esc(fmtTime(sl.start, sl.end))} • ${esc(sl.faculty)} • ${esc(sl.room)}</div></div><div class="flex gap-1 shrink-0"><button type="button" data-eslot="${sl.id}" class="btn-edit-slot ${CLS.btnSec} min-h-[40px] px-3">Edit</button><button type="button" data-dslot="${sl.id}" class="btn-del-slot ${CLS.btnDanger} min-h-[40px] px-3">Del</button></div></div>`).join('')}</div>`; }).join('')}</div></div>`;
        }

        function renderAdminDivisions() {
            return `<div class="stagger-in delay-1 ${CLS.card} p-5 space-y-4"><div class="flex justify-between"><h2 class="text-base font-extrabold">Divisions</h2><button type="button" id="btn-add-div" class="${CLS.btnPri}">Add Division</button></div><div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">${getDivisionsList().map(d => `<div class="${CLS.cardSoft} p-4 space-y-2"><div class="font-display font-extrabold text-lg">${esc(d.name)}</div><div class="text-xs opacity-75">${esc(d.classroom)} • ${d.studentCount} students</div><div class="flex gap-2"><button type="button" data-ediv="${d.id}" class="btn-edit-div flex-1 ${CLS.btnSec}">Edit</button>${!d.isMain ? `<button type="button" data-ddiv="${d.id}" class="btn-del-div ${CLS.btnDanger}">Del</button>` : ''}</div></div>`).join('')}</div></div>`;
        }

        function renderAdminAudit() {
            return `<div class="stagger-in delay-1 ${CLS.card} p-5 space-y-3"><div class="flex justify-between"><h2 class="text-base font-extrabold">Audit Trail</h2><button type="button" id="btn-refresh-audit" class="${CLS.btnSec}">Refresh</button></div>${state.auditLogs.map(l => `<div class="p-3 rounded-xl border border-olive-700/15 text-xs flex justify-between"><strong>${esc(l.details)}</strong><span class="font-mono opacity-80">${esc(l.created_at)}</span></div>`).join('') || '<p class="text-xs opacity-80">No entries.</p>'}</div>`;
        }

        // =========================================================================
        // STUDENT PORTAL — BEST-IN-CLASS EXPERIENCE
        // Full Green/Red Calendar + Month Switcher + Plain-Language Simulator + Full Subject Names
        // =========================================================================
        function renderGaugeSvg(pct, size = 176) {
            const v = Math.max(0, Math.min(100, Number(pct) || 0)), r = 66, C = 2 * Math.PI * r, arc = 0.75;
            const ticks = Array.from({ length: 46 }, (_, i) => { const a = (135 + i * 6) * Math.PI / 180; return `<line x1="${90 + Math.cos(a) * 80}" y1="${90 + Math.sin(a) * 80}" x2="${90 + Math.cos(a) * 86}" y2="${90 + Math.sin(a) * 86}" style="stroke:var(--g-tick)" stroke-width="2"/>`; }).join('');
            const mark = (135 + 270 * 0.75) * Math.PI / 180;
            return `<div class="relative shrink-0" style="width:${size}px;height:${size}px"><svg viewBox="0 0 180 180" class="w-full h-full" aria-hidden="true">${ticks}<g transform="rotate(135 90 90)"><circle cx="90" cy="90" r="${r}" fill="none" style="stroke:var(--g-track)" stroke-width="12" stroke-linecap="round" stroke-dasharray="${C * arc} ${C}"/><circle cx="90" cy="90" r="${r}" fill="none" style="stroke:${v >= 75 ? 'var(--g-arc)' : '#D9485A'}" stroke-width="12" stroke-linecap="round" stroke-dasharray="${C * arc * v / 100} ${C}"/></g><line x1="${90 + Math.cos(mark) * 57}" y1="${90 + Math.sin(mark) * 57}" x2="${90 + Math.cos(mark) * 77}" y2="${90 + Math.sin(mark) * 77}" style="stroke:var(--g-mark)" stroke-width="3"/><circle cx="90" cy="90" r="50" style="fill:var(--g-face);stroke:var(--g-ring)"/></svg><div class="absolute inset-0 flex flex-col items-center justify-center"><span class="text-3xl font-extrabold text-sand-100 tabular-nums" data-count="${v}" data-dec="1" data-suffix="%">${v.toFixed(1)}%</span><span class="text-[11px] font-bold ${v >= 75 ? 'text-emerald-300' : 'text-red-300'}">${v >= 75 ? 'SAFE' : 'BELOW 75%'}</span></div></div>`;
        }

        function renderStudentFullCalendar(history, holidays) {
            const y = state.stuCalYear, m = state.stuCalMonth;
            const firstDow = new Date(y, m, 1).getDay();
            const daysInMonth = new Date(y, m + 1, 0).getDate();
            const histMap = new Map();
            (history || []).forEach(d => histMap.set(d.date, d));
            const holMap = new Map();
            (holidays || []).forEach(h => holMap.set(h.holiday_date, h.title));

            let mP = 0, mA = 0, cells = '<div></div>'.repeat(firstDow);
            for (let day = 1; day <= daysInMonth; day++) {
                const ymd = `${y}-${String(m + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const rec = histMap.get(ymd);
                const isHol = holMap.has(ymd);
                const isSun = new Date(y, m, day).getDay() === 0;
                const isSel = state.stuSelectedCalDate === ymd;

                let cls = 'bg-sand-200/50 dark:bg-olive-900/60 text-olive-700 dark:text-sand-300/70';
                let title = ymd;
                if (isHol) { cls = 'bg-[#5c787e]/30 text-[#2c464c] dark:text-[#b2cdd2] font-bold'; title = `Holiday: ${holMap.get(ymd)}`; }
                else if (rec?.dayStatus === 'P') { mP++; cls = 'bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold shadow-sm'; title = `${ymd}: Present (${rec.present}/${rec.total})`; }
                else if (rec?.dayStatus === 'A') { mA++; cls = 'bg-red-600 hover:bg-red-700 text-white font-extrabold shadow-sm'; title = `${ymd}: Absent`; }
                else if (isSun) { cls = 'text-olive-500 dark:text-sand-400/80'; }

                cells += `<button type="button" data-scald="${ymd}" title="${esc(title)}" class="stu-cal-day aspect-square rounded-xl text-xs sm:text-sm flex flex-col items-center justify-center transition cursor-pointer ${cls} ${isSel ? 'ring-2 ring-offset-2 ring-olive-900 dark:ring-sand-200' : ''}">${day}</button>`;
            }

            const selRec = state.stuSelectedCalDate ? histMap.get(state.stuSelectedCalDate) : null;
            const selHol = state.stuSelectedCalDate ? holMap.get(state.stuSelectedCalDate) : null;

            return `
            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="font-display font-extrabold text-base sm:text-lg">${MONTHS_FULL[m]} ${y}</h3>
                        <p class="text-xs opacity-80">Green = Present (${mP}d) • Red = Absent (${mA}d)</p>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" id="stu-cal-prev" class="${CLS.btnSec} px-3 py-1.5">&lsaquo; Prev</button>
                        <button type="button" id="stu-cal-today" class="${CLS.btnSec} px-3 py-1.5">Today</button>
                        <button type="button" id="stu-cal-next" class="${CLS.btnSec} px-3 py-1.5">Next &rsaquo;</button>
                    </div>
                </div>
                <div class="grid grid-cols-7 gap-1.5 text-center text-[12px] font-bold uppercase opacity-80"><span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span></div>
                <div class="grid grid-cols-7 gap-1.5 sm:gap-2">${cells}</div>
                <div class="flex flex-wrap gap-4 pt-2 border-t border-olive-700/15 dark:border-sand-300/15 text-[12px] font-semibold">
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-md bg-emerald-600"></span>Present</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-md bg-red-600"></span>Absent</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-md bg-[#5c787e]/50"></span>Holiday</span>
                </div>
                ${state.stuSelectedCalDate ? `
                    <div class="p-4 rounded-2xl bg-sand-200/60 dark:bg-olive-900/70 border border-olive-700/15 dark:border-sand-300/15 space-y-2 view-enter">
                        <div class="flex items-center justify-between text-xs">
                            <strong>${fmtDate(state.stuSelectedCalDate)}</strong>
                            ${selRec ? `<span class="px-2.5 py-0.5 rounded-full font-extrabold ${selRec.dayStatus === 'P' ? 'bg-emerald-700 text-white' : 'bg-red-700 text-white'}">${selRec.dayStatus === 'P' ? 'Present Day' : 'Absent Day'} (${selRec.present}/${selRec.total})</span>` : selHol ? `<span class="px-2.5 py-0.5 rounded-full bg-[#5c787e]/30 font-bold">Holiday: ${esc(selHol)}</span>` : `<span class="opacity-80">No lectures recorded</span>`}
                        </div>
                        ${selRec ? `<div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">${(selRec.lectures || []).map(l => `<div class="p-2.5 rounded-xl bg-sand-50/90 dark:bg-olive-950/75 border border-olive-700/15 dark:border-sand-300/15 flex items-center justify-between text-xs gap-2"><div class="min-w-0"><div class="font-bold leading-snug">${esc(fullSub(l.code, l.name))}</div><div class="text-[12px] opacity-80">${esc(fmtTime(l.start, l.end))} • ${esc(l.room)}</div></div><span class="px-2 py-0.5 rounded-md font-extrabold shrink-0 ${l.status === 'P' ? 'bg-emerald-700 text-white' : 'bg-red-700 text-white'}">${l.status === 'P' ? 'P' : 'A'}</span></div>`).join('')}</div>` : ''}
                    </div>` : ''}
            </div>`;
        }

        // =========================================================================
        // STUDENT PLANNER: college days left in each month
        // =========================================================================
        // Sunday, holidays, weekdays without lectures and (6-D, week 3 five-day timetable) the third Saturday are not college days.
        function collegeDaysLeft(p, year, month) {
            const sixD = String(p.student.divisionName) === '6-D';
            const weekdays = new Set(sixD ? WORKING_DAYS : (p.activeTimetable || []).map(s => s.dayOfWeek));
            if (!weekdays.size) WORKING_DAYS.slice(0, 5).forEach(d => weekdays.add(d));
            const off = new Set((p.holidays || []).map(h => h.holiday_date)), done = new Set((p.history || []).map(d => d.date)), today = todayYMD(), out = [];
            for (let day = 1, n = new Date(year, month + 1, 0).getDate(); day <= n; day++) {
                const ymd = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`, wd = new Date(year, month, day).getDay();
                if (ymd < today || done.has(ymd) || off.has(ymd) || !weekdays.has(WEEKDAYS[wd]) || (sixD && wd === 6 && day >= 15 && day <= 21)) continue;
                out.push(ymd);
            }
            return out;
        }
        function planMonths(p) {
            const now = new Date();
            return [0, 1, 2, 3].map(i => { const d = new Date(now.getFullYear(), now.getMonth() + i, 1); return { y: d.getFullYear(), m: d.getMonth(), days: collegeDaysLeft(p, d.getFullYear(), d.getMonth()) }; }).filter(x => x.days.length).slice(0, 3);
        }
        function renderPlanner(p, present, total) {
            const months = planMonths(p);
            if (!months.length) return `<div class="${CLS.card} p-5 text-sm">No college days are left to plan.</div>`;
            const at = Math.min(state.planMonth, months.length - 1), sel = months[at];
            // Earlier months count with the absences chosen there, all other days as present.
            const upto = months.slice(0, at + 1), days = upto.reduce((a, x) => a + x.days.length, 0), miss = upto.reduce((a, x) => a + x.days.filter(d => state.planMiss.has(d)).length, 0);
            const t = total + days, pr = present + days - miss, pct = t ? pr / t * 100 : 0, here = sel.days.filter(d => state.planMiss.has(d)).length;
            const canMiss = Math.max(0, Math.min(days, Math.floor(pr + miss - 0.75 * t))) - miss, short = Math.ceil(0.75 * t - pr);
            return `<div class="stagger-in delay-2 ${CLS.card} p-5 space-y-4">
                <div><h2 class="text-xl font-extrabold">Plan your month</h2><p class="text-sm opacity-80">Tap the days you may be absent.</p></div>
                <div class="${CLS.pillWrap} w-full">${months.map((x, i) => `<button type="button" data-pm="${i}" aria-pressed="${i === at}" class="plan-btn flex-1 min-h-[44px] rounded-lg text-sm font-bold cursor-pointer ${i === at ? 'bg-olive-700 text-sand-100 dark:bg-sand-300 dark:text-olive-950' : ''}">${MONTHS_SHORT[x.m]} ${x.y}</button>`).join('')}</div>
                <p class="text-sm font-bold">${sel.days.length} college day${sel.days.length === 1 ? '' : 's'} ${at === 0 && sel.m === new Date().getMonth() ? 'left in' : 'in'} ${MONTHS_FULL[sel.m]}${here ? ` • ${here} absent` : ''}</p>
                <div class="plan-days">${sel.days.map(d => `<button type="button" data-pday="${d}" aria-pressed="${state.planMiss.has(d)}" aria-label="${fmtDate(d)}"><b>${Number(d.slice(8))}</b><small>${WEEKDAYS[parseYMD(d).getDay()].slice(0, 3)}</small></button>`).join('')}</div>
                <div class="plan-out ${pct >= 75 ? '' : 'low'}" role="status"><strong class="font-seriflux">${pct.toFixed(1)}%</strong><span>at the end of ${MONTHS_FULL[sel.m]} (${pr} of ${t} days)</span>
                    <span class="font-bold">${pct >= 75 ? (canMiss > 0 ? `You can miss ${canMiss} more day${canMiss === 1 ? '' : 's'} and stay at 75% or above.` : 'Do not miss any more days.') : `Below 75%: ${short} fewer absence${short === 1 ? '' : 's'} needed, or attend more days later.`}</span></div>
            </div>`;
        }

        function renderStudentPortal() {
            const p = state.stuPortalData;
            if (!p) {
                // Dashboard V14 Skeleton Shimmer Loading State
                return `
                <div class="min-h-screen flex flex-col max-w-5xl w-full mx-auto p-6 space-y-5">
                    <div class="skeleton-box h-36 w-full"></div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4"><div class="skeleton-box h-24"></div><div class="skeleton-box h-24"></div><div class="skeleton-box h-24"></div><div class="skeleton-box h-24"></div></div>
                    <div class="skeleton-box h-72 w-full"></div>
                </div>`;
            }

            const stu = p.student, m = p.metrics, history = p.history || [], subjects = p.subjects || [], months = p.months || [], requests = p.requests || [], holidays = p.holidays || [];
            const activeMonth = months[months.length - 1] || { label: m.monthName, pct: m.pct, present: m.present, total: m.total };
            // Students always see the Aggregate policy (one Absent lecture = whole day Absent), never the per-lecture Modular %.
            const semPct = m.dayPct ?? m.pct, semPresent = m.daysPresent ?? m.present, semTotal = m.totalDays ?? m.total, semEligible = m.dayIsEligible ?? m.isEligible;
            const heroPct = state.stuScope === 'month' ? activeMonth.pct : semPct;

            // Plain-language Simulator math
            const simTot = m.total + state.simAttend + state.simMiss;
            const simPres = m.present + state.simAttend;
            const simPct = simTot > 0 ? Number(((simPres / simTot) * 100).toFixed(1)) : 0;
            const simSafe = simPct >= 75;
            const simVerdict = simTot === 0 ? 'No attendance recorded yet.'
                : simSafe ? `You are SAFE! Your attendance jumps from ${m.pct.toFixed(1)}% to ${simPct.toFixed(1)}% (Above 75%).`
                : `Still BELOW 75%. You need ${Math.max(0, 3 * simTot - 4 * simPres)} more present day(s) to reach the safe zone.`;

            const nav = [
                { id: 'overview', icon: ICONS.grid, label: 'Overview' },
                { id: 'calendar', icon: ICONS.calendar, label: 'Calendar' },
                { id: 'schedule', icon: ICONS.clock, label: 'Schedule' },
                { id: 'subjects', icon: ICONS.file, label: 'Subjects' },
                { id: 'simulator', icon: ICONS.sliders, label: 'Simulator' },
                { id: 'requests', icon: ICONS.inbox, label: 'Requests', badge: requests.filter(r => r.status === 'PENDING').length || '' }
            ];

            const hero = `
                <div class="stagger-in delay-1 hero-olive-sand p-5 sm:p-7 flex flex-col sm:flex-row items-center justify-between gap-5">
                    <div class="space-y-2 text-center sm:text-left min-w-0">
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                            
                            <div class="inline-flex rounded-lg bg-black/25 p-0.5 border border-sand-300/20 text-[11.5px] font-bold">
                                <button type="button" data-sc="month" class="sc-btn min-h-[34px] px-2.5 py-1 rounded-md cursor-pointer ${state.stuScope === 'month' ? 'bg-sand-300 text-olive-950' : 'text-sand-200/75'}">This Month</button>
                                <button type="button" data-sc="semester" class="sc-btn min-h-[34px] px-2.5 py-1 rounded-md cursor-pointer ${state.stuScope === 'semester' ? 'bg-sand-300 text-olive-950' : 'text-sand-200/75'}">Whole Semester</button>
                            </div>
                        </div>
                        <h2 class="text-2xl font-extrabold text-sand-100 leading-tight">My attendance</h2>
                        <div class="text-xs text-sand-200/80">${state.stuScope === 'month' ? `${esc(activeMonth.label)}: ${activeMonth.present}/${activeMonth.total} days` : `Whole Semester: ${semPresent}/${semTotal} days`} • Target: 75%</div>
                        <div class="text-xs font-semibold pt-0.5 ${semEligible ? 'text-emerald-300' : 'text-red-300'}">
                            ${semTotal === 0 ? 'No attendance recorded yet.' : semEligible ? `Safe! You can miss up to ${Math.floor((4 * semPresent - 3 * semTotal) / 3)} more day(s) and stay above 75%.` : `Action needed: attend the next ${m.requiredFuturePresent} day${m.requiredFuturePresent === 1 ? '' : 's'} in a row to reach 75%.`}
                        </div>
                    </div>
                    <div class="lg:hidden w-full"><div class="flex items-end gap-3 mb-3"><span class="text-6xl font-extrabold leading-none text-sand-100 tabular-nums" data-count="${heroPct}" data-dec="1" data-suffix="%">${Number(heroPct).toFixed(1)}%</span></div><div class="pbar"><b class="${heroPct >= 75 ? '' : 'low'}" style="width:${Math.min(100, heroPct)}%"></b><u></u></div><p class="text-[12px] font-bold text-sand-200 text-right mt-2">75% needed</p></div>
                    <div class="hidden lg:block">${renderGaugeSvg(heroPct)}</div>
                </div>`;

            const idCard = `
                <section class="stucard stagger-in delay-1" aria-label="Student identity card">
                    <header>${LOGO_MARK}<div><strong>Demo College of Computer Studies</strong><span>Demo City</span></div></header>
                    <div class="stucard-body">
                        <h2>${esc(stu.fullName)}</h2>
                        <dl>${[['Roll No.', stu.rollNumber], ['Enrollment No.', stu.enrollmentNumber], ['Course', `BCA Sem ${stu.semester || 'VI'}`], ['Division', stu.divisionName], ['Academic Year', stu.academicYear || '2026-27']].filter(r => r[1]).map(r => `<div><dt>${r[0]}</dt><dd>${esc(r[1])}</dd></div>`).join('')}</dl>
                    </div>
                    <footer><span>STUDENT</span><span>ATLAS Attendance</span></footer>
                </section>`;

            const lastDays = history.slice(0, 7).reverse();
            const dayStrip = lastDays.length ? `<div class="stagger-in delay-2 ${CLS.card} p-4 sm:p-5"><h3 class="text-sm font-extrabold mb-3">Last ${lastDays.length} college day${lastDays.length === 1 ? '' : 's'}</h3><div class="hangs -mt-1">${lastDays.map(d => `<button type="button" data-stripday="${d.date}" class="day-leaf ${d.dayStatus}" aria-label="${fmtDate(d.date)}: ${d.dayStatus === 'P' ? 'Present' : 'Absent'}"><span>${parseYMD(d.date).toLocaleDateString('en-IN', { weekday: 'short' })}</span><strong>${parseYMD(d.date).getDate()}</strong><span>${d.dayStatus === 'P' ? 'P' : 'A'}</span></button>`).join('')}</div></div>` : '';
            const monthCards = months.length > 0 ? `
                <div class="stagger-in delay-2 ${CLS.card} p-5 space-y-3">
                    <h3 class="text-sm font-extrabold">Past &amp; Current Months Summary</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">${months.map(mo => `
                        <button type="button" data-jumpm="${esc(mo.ym)}" class="stu-jump-month text-left p-3.5 rounded-2xl border border-olive-700/15 dark:border-sand-300/15 bg-sand-50/75 dark:bg-olive-900/50 hover:border-olive-700 transition cursor-pointer">
                            <div class="text-[12px] font-bold opacity-80">${esc(mo.label)}</div>
                            <div class="font-display text-2xl font-extrabold mt-1 tabular-nums ${mo.pct >= 75 ? 'text-emerald-700 dark:text-emerald-400' : 'text-red-700 dark:text-red-400'}">${mo.pct.toFixed(1)}%</div>
                            <div class="text-[12px] opacity-80">${mo.present}/${mo.total} days</div>
                        </button>`).join('')}
                    </div>
                </div>` : '';

            const calendarCard = `<div class="stagger-in delay-2 ${CLS.card} p-5">${renderStudentFullCalendar(history, holidays)}</div>`;

            const subjectsView = `
                <div class="stagger-in delay-3 ${CLS.card} p-5 space-y-3">
                    <h2 class="text-base font-extrabold">Subject-Wise Attendance (Full Names)</h2>
                    ${subjects.length === 0 ? '<p class="text-xs opacity-80">No finalized subject data yet.</p>' : `
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <thead><tr class="border-b border-olive-700/15 dark:border-sand-300/15 opacity-80 text-[12px] uppercase"><th class="py-2.5">Subject Name</th><th class="py-2.5">Lectures</th><th class="py-2.5">Labs</th><th class="py-2.5 text-right">%</th></tr></thead>
                            <tbody class="divide-y divide-olive-700/10 dark:divide-sand-300/10">
                                ${subjects.map(s => `<tr><td class="py-3 font-bold">${esc(fullSub(s.code, s.name))}</td><td class="py-3 font-mono">${s.lecT ? `${s.lecP}/${s.lecT}` : '—'}</td><td class="py-3 font-mono">${s.labT ? `${s.labP}/${s.labT}` : 'No lab'}</td><td class="py-3 text-right font-mono font-extrabold ${s.pct >= 75 ? 'text-emerald-700 dark:text-emerald-400' : 'text-red-700 dark:text-red-400'}">${s.pct.toFixed(2)}%</td></tr>`).join('')}
                            </tbody>
                        </table>
                    </div>`}
                </div>`;

            // SUPER-CLEAR VISUAL BEFORE -> AFTER SIMULATOR
            const whatIf = `
                <div class="stagger-in delay-2 ${CLS.card} p-5 sm:p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-extrabold">Attendance Predictor (What-If?)</h2>
                            <p class="text-xs opacity-80">Slide below to see in 1 second whether you will pass the 75% rule.</p>
                        </div>
                    </div>

                    <!-- BEFORE -> AFTER VISUAL COMPARISON -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-stretch">
                        <div class="p-4 rounded-2xl bg-sand-200/70 dark:bg-olive-900/70 border border-olive-700/15 text-center flex flex-col justify-center">
                            <div class="text-[12px] font-bold uppercase tracking-wider opacity-80">Today (Before)</div>
                            <div class="font-display text-3xl font-extrabold mt-1 tabular-nums">${m.pct.toFixed(1)}%</div>
                            <div class="text-[12px] opacity-80 mt-0.5">${m.present} of ${m.total} days</div>
                        </div>
                        <div class="hidden sm:flex items-center justify-center text-2xl font-extrabold opacity-40">&rarr;</div>
                        <div id="sim-after-card" class="p-4 rounded-2xl border-2 text-center flex flex-col justify-center transition-colors ${simSafe ? 'bg-emerald-600/15 border-emerald-600 text-emerald-800 dark:text-emerald-200' : 'bg-red-600/15 border-red-600 text-red-800 dark:text-red-200'}">
                            <div class="text-[12px] font-bold uppercase tracking-wider">Projected (After)</div>
                            <div id="sim-result-pct" class="font-display text-3xl font-extrabold mt-1 tabular-nums">${simPct.toFixed(1)}%</div>
                            <div id="sim-status-badge" class="inline-block mx-auto mt-1.5 px-3 py-0.5 rounded-full text-[11.5px] font-extrabold text-white ${simSafe ? 'bg-emerald-600' : 'bg-red-600'}">${simSafe ? 'SAFE (≥ 75%)' : 'BELOW 75%'}</div>
                        </div>
                    </div>

                    <div id="sim-verdict-box" class="p-4 rounded-2xl text-xs sm:text-sm font-bold text-center transition-colors ${simSafe ? 'bg-emerald-600/15 text-emerald-800 dark:text-emerald-200 border border-emerald-600/30' : 'bg-red-600/15 text-red-800 dark:text-red-200 border border-red-600/30'}">${esc(simVerdict)}</div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2 text-xs">
                        <div class="p-4 rounded-2xl bg-sand-50/75 dark:bg-olive-950/60 border border-olive-700/15 space-y-2">
                            <div class="flex justify-between font-bold"><span>If I ATTEND next days</span><strong id="sim-att-val" class="text-emerald-700 dark:text-emerald-400 font-mono text-sm">+${state.simAttend}</strong></div>
                            <input id="sim-att-range" type="range" min="0" max="45" value="${state.simAttend}" class="olive-slider w-full cursor-pointer">
                        </div>
                        <div class="p-4 rounded-2xl bg-sand-50/75 dark:bg-olive-950/60 border border-olive-700/15 space-y-2">
                            <div class="flex justify-between font-bold"><span>If I MISS next days</span><strong id="sim-miss-val" class="text-red-600 font-mono text-sm">+${state.simMiss}</strong></div>
                            <input id="sim-miss-range" type="range" min="0" max="30" value="${state.simMiss}" class="terra-slider w-full cursor-pointer">
                        </div>
                    </div>
                </div>`;
            const simView = `${renderPlanner(p, semPresent, semTotal)}<details class="whatif"><summary class="min-h-[48px] flex items-center justify-between px-4 text-sm font-bold cursor-pointer"><span>Free what-if calculator</span><span aria-hidden="true">+</span></summary>${whatIf}</details>`;

            const reqView = `<div class="stagger-in delay-2 ${CLS.card} p-5 space-y-4"><h2 class="text-base font-extrabold">Attendance Correction Requests</h2><p class="text-xs opacity-80">Marked absent by mistake? Send a quick note to your CR / Mentor.</p><form id="stu-req-form" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5"><input id="req-date" type="date" required value="${todayYMD()}" class="sm:col-span-4 ${CLS.inp} text-xs"><input id="req-reason" required placeholder="Reason (e.g. Present in Network Security lab)" class="sm:col-span-6 ${CLS.inp} text-xs"><button type="submit" class="sm:col-span-2 ${CLS.btnPri}">Submit</button></form><div class="space-y-2 pt-2">${requests.map(r => `<div class="p-3 rounded-xl border border-olive-700/15 flex justify-between items-center text-xs gap-2"><div><strong class="font-mono">${esc(r.attendance_date)}</strong> — ${esc(r.reason)}</div><span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-bold shrink-0 ${r.status === 'APPROVED' ? 'bg-emerald-700 text-white' : r.status === 'REJECTED' ? 'bg-red-700 text-white' : 'bg-ochre-500/25 text-[#6f4c10] dark:text-[#f0c987]'}">${esc(r.status)}</span></div>`).join('') || '<p class="text-xs opacity-80">No requests submitted yet.</p>'}</div></div>`;

            const activeSched = p.activeSchedule || { name: 'Active Schedule' };
            const activeSlots = (p.activeTimetable || []).filter(s => s.weekPattern === state.stuSchedWeekPattern);
            const hasW3Slots = (p.activeTimetable || []).some(s => s.weekPattern === 'W3');
            const scheduleView = `
                <div class="stagger-in delay-2 ${CLS.card} p-5 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-olive-700/15 dark:border-sand-300/15">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-base sm:text-lg font-extrabold">Active Class Schedule</h2>
                                <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-extrabold bg-emerald-700 text-white">${esc(activeSched.name)}</span>
                            </div>
                            <p class="text-xs opacity-80 mt-0.5">Live timetable currently used for attendance in Division ${esc(stu.divisionName)} (${esc(stu.classroom)})</p>
                        </div>
                        ${hasW3Slots ? `<div class="${CLS.pillWrap}">
                            <button type="button" data-sswp="W124" class="stu-swp-btn px-3 py-1 rounded-lg text-xs font-bold cursor-pointer ${state.stuSchedWeekPattern === 'W124' ? 'bg-olive-700 text-sand-100 dark:bg-sand-300 dark:text-olive-950' : 'opacity-80'}">Week 1, 2, 4</button>
                            <button type="button" data-sswp="W3" class="stu-swp-btn px-3 py-1 rounded-lg text-xs font-bold cursor-pointer ${state.stuSchedWeekPattern === 'W3' ? 'bg-olive-700 text-sand-100 dark:bg-sand-300 dark:text-olive-950' : 'opacity-80'}">Week 3</button>
                        </div>` : ''}
                    </div>
                    ${activeSlots.length === 0 ? `<div class="p-8 text-center text-xs opacity-80">No lectures scheduled for ${esc(state.stuSchedWeekPattern)} in ${esc(activeSched.name)}.</div>` : `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        ${WORKING_DAYS.map(day => {
                            const ds = activeSlots.filter(s => s.dayOfWeek === day).sort((a, b) => a.order - b.order);
                            if (!ds.length) return '';
                            const isToday = WEEKDAYS[new Date().getDay()] === day;
                            return `
                            <div class="${CLS.cardSoft} p-4 space-y-2.5 ${isToday ? 'ring-2 ring-olive-700/40 dark:ring-sand-300/40' : ''}">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-display font-extrabold text-sm">${day}</h3>
                                    ${isToday ? `<span class="px-2 py-0.5 rounded-md bg-olive-700 dark:bg-sand-300 text-sand-100 dark:text-olive-950 text-[11.5px] font-extrabold uppercase">Today</span>` : ''}
                                </div>
                                <div class="space-y-2">
                                    ${ds.map(sl => `
                                    <div class="p-2.5 rounded-xl bg-sand-50/80 dark:bg-olive-950/60 border border-olive-700/15 dark:border-sand-300/15 flex items-center justify-between gap-2 text-xs">
                                        <div class="min-w-0">
                                            <div class="font-bold leading-snug">${esc(fullSub(sl.code, sl.name))}</div>
                                            <div class="text-[12px] opacity-80 font-mono">${esc(fmtTime(sl.start, sl.end))} • ${esc(sl.faculty)} • ${esc(sl.room)}</div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-md text-[11.5px] font-extrabold shrink-0 ${sl.type === 'LAB' ? 'bg-ochre-500/20 text-[#6f4c10] dark:text-[#f0c987]' : 'bg-olive-700/10 dark:bg-sand-300/15'}">${esc(sl.type)}</span>
                                    </div>`).join('')}
                                </div>
                            </div>`;
                        }).join('')}
                    </div>`}
                </div>`;

            const nextDay = (p.activeTimetable || []).filter(s => s.weekPattern === 'W124' && s.dayOfWeek === WEEKDAYS[new Date().getDay()]).sort((a, b) => a.order - b.order);
            const waiting = requests.filter(r => r.status === 'PENDING').length;
            const tiles = waveTiles([
                tile('data-ssec="calendar"', ICONS.calendar, 'Calendar', `${semPresent} present`),
                tile('data-ssec="subjects"', ICONS.file, 'Subjects', `${subjects.length} subjects`),
                tile('data-ssec="schedule"', ICONS.clock, 'Timetable', nextDay.length ? `${nextDay.length} today` : 'No class today'),
                tile('data-ssec="simulator"', ICONS.sliders, 'Planner', 'What if?'),
                tile('data-ssec="requests"', ICONS.inbox, 'Requests', waiting ? `${waiting} waiting` : 'Report a mark'),
                tile('id="stu-trend-tile"', ICONS.grid, 'Trend', 'Graph')
            ]);
            const trendCard = `<div id="stu-trend" class="stagger-in delay-3 ${CLS.card} p-5"><div class="flex justify-between items-center mb-3 gap-2"><h2 class="text-base font-extrabold">Overall Trend Graph</h2><div class="${CLS.pillWrap}">${['daily', 'weekly', 'monthly'].map(g => `<button type="button" data-sgran="${g}" class="stu-gran-btn min-h-[40px] px-2.5 py-1 rounded-lg text-[12px] font-bold capitalize cursor-pointer ${state.stuGranularity === g ? 'bg-olive-700 text-sand-100 dark:bg-sand-300 dark:text-olive-950' : 'opacity-80'}">${g}</button>`).join('')}</div></div>${(p.series || []).length ? `<div class="relative h-64 w-full min-w-0 overflow-hidden"><canvas id="overall-attendance-chart"></canvas></div>` : `<div class="h-44 flex items-center justify-center text-xs opacity-80">No trend data yet.</div>`}</div>`;
            const overview = `<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div class="lg:col-span-5 min-w-0">${idCard}</div>
                <div class="lg:col-span-7 min-w-0">${hero}${tiles}</div>
                ${dayStrip || monthCards ? `<div class="lg:col-span-12 min-w-0 space-y-5">${dayStrip}${monthCards}</div>` : ''}
                <div class="lg:col-span-7 min-w-0">${trendCard}</div>
                <div class="lg:col-span-5 min-w-0">${subjectsView}</div></div>`;

            const main = { overview, calendar: `${calendarCard}${dayStrip}`, schedule: scheduleView, subjects: subjectsView, simulator: simView, requests: reqView }[state.stuSection] || overview;

            return `
            <div class="min-h-screen flex pb-28 lg:pb-0">
                <aside class="rail hidden lg:flex lg:shrink-0 sidebar-surface border-r border-sand-300/15 flex-col p-5 sticky top-0 h-screen">
                    <div class="rail-brand flex items-center gap-3 pb-4 border-b border-sand-300/15">${LOGO_SIDE}<div><div class="font-display font-extrabold text-base text-sand-100">ATLAS</div><div class="rail-sub text-[11.5px] font-mono text-sand-300/70">STUDENT PORTAL</div></div></div>
                    <nav class="flex-1 mt-5 space-y-1">${nav.map(i => `<button type="button" data-ssec="${i.id}" class="stu-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold cursor-pointer ${state.stuSection === i.id ? 'bg-sand-300 text-olive-950 font-bold' : 'text-sand-200/80 hover:bg-sand-300/15'}"><span class="flex items-center gap-3">${i.icon}<span>${i.label}</span></span>${i.badge ? `<span class="px-2 py-0.5 rounded-full bg-terra-500 text-white text-[11.5px] font-bold">${i.badge}</span>` : ''}</button>`).join('')}</nav>
                    <div class="rail-foot pt-4 border-t border-sand-300/15 space-y-2"><button type="button" id="stu-change-pass-btn" class="w-full py-2 rounded-xl border border-sand-300/25 bg-sand-300/10 hover:bg-sand-300/20 text-sand-100 text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer">${ICONS.key}<span>Change Password</span></button><button type="button" id="stu-theme-btn" class="w-full py-2 rounded-xl border border-sand-300/20 text-sand-100 text-xs font-bold cursor-pointer">${state.darkMode ? 'Light Mode' : 'Dark Mode'}</button><button type="button" id="stu-logout-btn" class="w-full py-2.5 rounded-xl bg-terra-500/30 hover:bg-terra-600 text-sand-100 text-xs font-bold cursor-pointer">Logout</button></div>
                </aside>
                <div class="flex-1 min-w-0 flex flex-col">
                    <header class="bumpbar lg:hidden">
                        <svg viewBox="0 0 390 76" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0H390V34C390 52 376 58 352 58H262C232 58 234 72 195 72S158 58 128 58H38C14 58 0 52 0 34z"/></svg>
                        <button type="button" id="stu-mob-theme" class="side-btn left-4" aria-label="${state.darkMode ? 'Light mode' : 'Dark mode'}">${state.darkMode ? ICONS.sun : ICONS.moon}</button>
                        <span class="avatar stu" title="${esc(stu.fullName)}"><b>STUDENT</b></span>
                        <button type="button" id="stu-menu" class="side-btn right-4" aria-label="Menu">${ICONS.more}</button>
                    </header>
                    <main class="flex-1 max-w-6xl w-full mx-auto p-4 sm:p-6 space-y-5 view-enter">${main}</main>
                </div>
                <nav class="wnav lg:hidden" aria-label="Main">${notch}<div class="wrow">
                    ${[['overview', ICONS.grid, 'Home'], ['subjects', ICONS.file, 'Subjects'], ['calendar', ICONS.calendar, 'Calendar'], ['simulator', ICONS.sliders, 'Planner']].map(([id, ic, label], i) => `<button type="button" data-ssec="${id}" class="stu-nav-btn ${i === 2 ? 'wc' : 'wi'}" aria-label="${label}" ${state.stuSection === id ? 'aria-current="page"' : ''}>${ic}${i === 2 ? '' : `<span>${label}</span>`}</button>`).join('')}
                    <button type="button" id="stu-more" class="wi" ${['schedule', 'requests'].includes(state.stuSection) ? 'aria-current="page"' : ''}>${ICONS.more}<span>More</span></button>
                </div></nav>
                ${state.mobileMoreOpen ? `<div id="stu-sheet" class="lg:hidden fixed inset-0 bg-black/60 z-40 flex items-end"><div class="w-full max-h-[88vh] overflow-y-auto glass-panel rounded-t-3xl p-4 space-y-3 safe-bottom" role="dialog" aria-modal="true" aria-label="More">
                    <div class="flex items-center justify-between gap-2"><div class="min-w-0"><h2 class="font-extrabold text-lg leading-tight">${esc(stu.fullName)}</h2><p class="text-xs opacity-80">${esc(stu.rollNumber)}</p></div><button type="button" id="stu-sheet-close" class="${CLS.btnSec} min-h-[44px]">Close</button></div>
                    <div class="grid grid-cols-2 gap-2">${nav.map(i => `<button type="button" data-ssec="${i.id}" class="stu-nav-btn ${CLS.btnSec} min-h-[50px] !justify-start">${i.icon}<span>${i.label}</span></button>`).join('')}</div>
                    <button type="button" class="install-app ${canOfferInstall() ? '' : 'hidden'} ${CLS.btnPri} w-full min-h-[46px]">${ICONS.download}<span>Install ATLAS</span></button>
                    <div class="grid grid-cols-2 gap-2"><button type="button" id="stu-mob-pass" class="${CLS.btnSec} min-h-[46px]">${ICONS.key}<span>Change password</span></button><button type="button" id="stu-mob-logout" class="${CLS.btnDanger} min-h-[46px]">${ICONS.logout}<span>Logout</span></button></div>
                </div></div>` : ''}
            </div>`;
        }

        function renderOverallChart(series, gran) {
            const ctx = document.getElementById('overall-attendance-chart');
            if (!ctx || typeof Chart === 'undefined' || !series?.length) return;
            if (activeChart) { try { activeChart.destroy(); } catch (_) {} activeChart = null; }
            const isDark = document.documentElement.classList.contains('dark'), col = isDark ? '#EADFCF' : '#3F463A';
            Chart.defaults.color = col; Chart.defaults.borderColor = isDark ? 'rgba(241,233,210,.14)' : 'rgba(63,70,58,.14)';
            activeChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: series.map(p => p.label),
                    datasets: [
                        { type: 'line', label: 'Cumulative %', data: series.map(p => p.cumPct), borderColor: col, tension: 0.3, borderWidth: 2.5, pointRadius: 4, order: 1 },
                        { type: 'bar', label: `${gran.toUpperCase()} %`, data: series.map(p => p.periodPct), backgroundColor: isDark ? 'rgba(217,203,182,0.22)' : 'rgba(63,70,58,0.22)', borderRadius: 6, order: 2 },
                        { type: 'line', label: '75% Target', data: series.map(() => 75), borderColor: '#b65445', borderDash: [6, 4], pointRadius: 0, order: 0 }
                    ]
                },
                options: { responsive: true, maintainAspectRatio: false, ...(isEntering ? {} : { animation: false }), scales: { y: { min: 0, max: 100 } } }
            });
        }

        // Lecture words in a message ("lec 2", "DWDM", "aakho divas") are read here and removed before the roll numbers are parsed.
        const AI_ALLDAY = /(?<![\p{L}\p{N}])(?:aa?kh[oa]?\s*(?:di(?:v|w)as|day|din)|akhaday|whole\s*day|full\s*day|all\s*day|all\s*lectures?|badha\s*lec(?:ture)?s?|આખો\s*દિવસ|पूरा\s*दिन)(?:\s*(?:ma|માં|me|में))?(?![\p{L}\p{N}])/giu;
        function aiLineTarget(line) {
            const t = { all: false, nums: [], codes: [] };
            let text = line.replace(AI_ALLDAY, () => { t.all = true; return ' '; });
            text = text.replace(/(?<![\p{L}\p{N}])(?:(\d{1,2})\s*(?:st|nd|rd|th)\s*(?:lec(?:ture)?|period)|(?:lec(?:ture)?|lek|period)\s*(?:no\.?|number)?\s*[-.:#]?\s*(\d{1,2}))(?:\s*(?:ma|માં|me|में))?\s*:?/giu, (m, a, b) => { t.nums.push(Number(a || b)); return ' '; });
            [...new Set(activeLecs().map(l => String(l.code).toUpperCase()).concat(['DWDM', 'CSPS', 'MAD', 'DMM', 'NS', 'MENT']))].forEach(code => {
                const re = new RegExp(`(?<![A-Za-z0-9])${code.replace(/[^A-Z0-9]/g, '')}(?![A-Za-z0-9])(?:\\s*(?:lab|lecture|lec))?(?:\\s*(?:ma|માં|me))?\\s*:?`, 'gi');
                if (re.test(text)) { t.codes.push(code); text = text.replace(re, ' '); }
            });
            return { ...t, text: text.replace(/\s+/g, ' ').trim() };
        }
        function aiResolveLectures(t, fallback) {
            const lecs = activeLecs();
            if (t.all) return lecs;
            if (t.nums.length || t.codes.length) {
                const bad = t.nums.find(n => !lecs[n - 1]) ?? t.codes.find(c => !lecs.some(l => String(l.code).toUpperCase() === c));
                if (bad !== undefined) throw new Error(`This day has no lecture "${bad}".`);
                return lecs.filter((l, i) => t.nums.includes(i + 1) || t.codes.includes(String(l.code).toUpperCase()));
            }
            return fallback === 'all' ? lecs : lecs.filter(l => String(l.id) === String(fallback));
        }
        const shrinkPhoto = (file) => new Promise((ok, fail) => {
            const img = new Image(), url = URL.createObjectURL(file);
            img.onload = () => { const k = Math.min(1, 2200 / Math.max(img.width, img.height)), c = document.createElement('canvas'); c.width = Math.round(img.width * k); c.height = Math.round(img.height * k); const x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height); x.drawImage(img, 0, 0, c.width, c.height); URL.revokeObjectURL(url); ok(c.toDataURL('image/jpeg', 0.85)); };
            img.onerror = () => { URL.revokeObjectURL(url); fail(new Error('This file is not a photo the browser can open. Use JPG or PNG.')); };
            img.src = url;
        });

        function openAiAttendanceModal() {
            const lecs = activeLecs(), lecName = (l) => `${lecs.indexOf(l) + 1}. ${l.code} ${String(l.start || '').slice(0, 5)}`;
            const dlg = openModal(`<div class="flex items-center justify-between gap-2 mb-3"><h3 class="text-lg font-extrabold">AI Attendance</h3><button type="button" id="ai-cancel" class="${CLS.btnSec} min-h-[44px]">Close</button></div>
                <div id="ai-key-box" class="mb-3"></div>
                <label class="${CLS.lbl}" for="ai-target">Fill for</label>
                <select id="ai-target" class="${CLS.inp} min-h-[46px] mb-3"><option value="all">Whole day (all lectures)</option>${lecs.map(l => `<option value="${l.id}">${esc(lecName(l))}</option>`).join('')}</select>
                <label class="${CLS.lbl}" for="ai-prompt-inp">Write a message</label>
                <textarea id="ai-prompt-inp" rows="3" placeholder="5, 9, 12 absent&#10;or: DWDM ma 1 thi 4 absent" class="${CLS.inp}"></textarea>
                <button type="button" id="ai-read-msg" class="${CLS.btnPri} w-full min-h-[48px] mt-2">${ICONS.check}<span>Check message</span></button>
                <div class="my-3 text-center text-xs font-bold opacity-70">or</div>
                <label class="ai-drop" for="ai-photo" tabindex="0" role="button">${ICONS.download}<strong>Upload or drop an attendance sheet</strong><span>Photo, PDF, Excel or CSV. It is sent to an outside AI service (Google or Claude) to be read. ATLAS does not save it.</span></label>
                <input id="ai-photo" type="file" accept="${AI_ACCEPT}" class="sr-only">
                <div id="ai-result" class="mt-3" aria-live="polite"></div>`, 'max-w-lg');
            const box = dlg.querySelector('#ai-result'), target = () => dlg.querySelector('#ai-target').value;
            dlg.querySelector('#ai-cancel').onclick = closeModal;
            const fail = (msg) => { box.innerHTML = `<div class="p-3 rounded-2xl border border-red-600/40 text-sm font-bold text-red-700 dark:text-red-300" role="alert">${esc(msg)}</div>`; };
            const busy = (msg) => { box.innerHTML = `<div class="p-4 text-center text-sm font-bold">${esc(msg)}</div>`; };
            const useDate = async (date) => {
                if (!date || date === state.attDate) return true;
                if (!await canLeaveMarks()) return false;
                state.attDate = date; await loadAttendanceDay(false, state.attScheduleId); render(); return true;
            };
            // plan = { lectureId: { studentId: 'P'|'A' } }. Nothing changes until "Fill attendance" is tapped.
            const preview = (plan) => {
                const rows = activeLecs().filter(l => plan[l.id]);
                if (!rows.length) return fail('No lecture to fill on this day.');
                const roll = new Map(state.students.map(s => [String(s.id), s.rollNumber]));
                box.innerHTML = `<div class="space-y-2">${rows.map(l => {
                    const m = plan[l.id], a = Object.keys(m).filter(id => m[id] === 'A').map(id => roll.get(String(id))).filter(Boolean), p = Object.values(m).filter(v => v === 'P').length, missing = state.students.length - Object.keys(m).length;
                    return `<div class="p-3 rounded-2xl border border-olive-700/20 dark:border-sand-300/20 text-sm"><div class="flex justify-between gap-2 font-extrabold"><span>${esc(l.code)} ${esc(String(l.start || '').slice(0, 5))}</span><span><span class="chipP px-2 py-0.5 rounded-full">${p}P</span> <span class="chipA px-2 py-0.5 rounded-full">${a.length}A</span></span></div><div class="text-xs mt-1">${a.length ? 'Absent: ' + esc(a.join(', ')) : 'No one absent'}</div>${missing ? `<div class="text-xs mt-1 font-bold text-red-700 dark:text-red-300">${missing} not found. Mark them by hand.</div>` : ''}</div>`;
                }).join('')}</div><button type="button" id="ai-apply" class="${CLS.btnPri} w-full min-h-[50px] mt-3">Fill attendance</button>`;
                box.querySelector('#ai-apply').onclick = () => {
                    if (isAttLocked()) return fail('This day is locked. Close this, tap Edit Attendance, then try again.');
                    state.workingWholeAbsent = new Set();
                    Object.entries(plan).forEach(([lid, m]) => { state.workingMarks[lid] = state.workingMarks[lid] || {}; Object.assign(state.workingMarks[lid], m); });
                    state.attDirty = true; closeModal(); render(); toast('Filled. Check the list, then save.', 'success');
                };
                box.scrollIntoView({ block: 'nearest' });
            };
            dlg.querySelector('#ai-read-msg').onclick = async () => {
                const lines = dlg.querySelector('#ai-prompt-inp').value.split('\n').map(x => x.trim()).filter(Boolean);
                if (!lines.length) return fail('Write who is absent or present.');
                const fallback = target(); busy('Reading the message...');
                try {
                    const parts = [];
                    for (const line of lines) {
                        const t = aiLineTarget(line), words = (t.text.match(/absent|present|gair\s*hajar|hajar|ગેરહાજર|હાજર/gi) || []).length;
                        if (t.nums.length + t.codes.length > 1 && words > 1) throw new Error('Write each lecture on its own line.');
                        parts.push({ t, res: await apiPost('ai_parse_attendance', { division_id: getActiveDiv().id, prompt: t.text }) });
                    }
                    const dates = [...new Set(parts.map(x => x.res.date).filter(Boolean))];
                    if (dates.length > 1) throw new Error('Use only one date in a message.');
                    if (!await useDate(dates[0])) return fail('Kept your unsaved marks; nothing changed.');
                    if (!activeLecs().length) throw new Error('This day has no lectures.');
                    const plan = {};
                    parts.forEach(({ t, res }) => aiResolveLectures(t, fallback).forEach(l => { plan[l.id] = Object.assign(plan[l.id] || {}, res.marksByStudentId); }));
                    preview(plan);
                } catch (err) { fail(err.message); }
            };
            dlg.querySelector('.ai-drop').onkeydown = (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); dlg.querySelector('#ai-photo').click(); } };
            const readSheet = async (file) => {
                if (!file) return;
                const fallback = target(); busy('Reading the sheet. This can take up to a minute...');
                try {
                    const res = await apiPost('ai_sheet_attendance', { division_id: getActiveDiv().id, image: (await aiReadFile(file)).data });
                    const plan = {}, all = activeLecs(), cols = res.columns;
                    if (cols.length === 1) aiResolveLectures({ all: false, nums: [], codes: [] }, fallback).forEach(l => { plan[l.id] = cols[0].marks; });
                    else {
                        const used = new Set();
                        cols.forEach((c, i) => {
                            const t = aiLineTarget(c.label);
                            let hit = t.codes.length ? all.filter(l => !used.has(l.id) && t.codes.includes(String(l.code).toUpperCase())) : t.nums.length ? [all[t.nums[0] - 1]].filter(Boolean) : [];
                            if (cols.filter(o => o.label === c.label).length > 1) hit = hit.slice(0, 1);
                            if (!hit.length && cols.length === all.length) hit = [all[i]];
                            hit.forEach(l => { used.add(l.id); plan[l.id] = c.marks; });
                        });
                        if (!Object.keys(plan).length) throw new Error(`The sheet has ${cols.length} columns that do not match today's lectures. Photograph one column at a time and choose the lecture above.`);
                    }
                    preview(plan);
                } catch (err) { fail(err.message); }
            };
            dlg.querySelector('#ai-photo').onchange = (e) => { const f = e.target.files[0]; e.target.value = ''; readSheet(f); };
            bindDrop(dlg.querySelector('.ai-drop'), (files) => readSheet(files[0]));
            mountAiKey(dlg.querySelector('#ai-key-box'));
        }

        // =========================================================================
        // AI ASSISTANT: chat, files, drag and drop, API key
        // =========================================================================
        const AI_ACCEPT = 'image/jpeg,image/png,image/webp,application/pdf,.pdf,.csv,.txt,.xlsx';
        const toDataUrl = (blob) => new Promise((ok, fail) => { const r = new FileReader(); r.onload = () => ok(r.result); r.onerror = () => fail(new Error('Could not read the file.')); r.readAsDataURL(blob); });
        const textDataUrl = async (text) => (await toDataUrl(new Blob([text], { type: 'text/plain' }))).replace(/^data:[^;]*(;charset=[^;]*)?;/, 'data:text/plain;');
        // Excel files are turned into plain rows in the browser, so the server needs no extra library.
        async function xlsxToText(file) {
            const buf = await file.arrayBuffer(), v = new DataView(buf), dec = new TextDecoder(), parts = new Map();
            let e = buf.byteLength - 22; while (e >= 0 && v.getUint32(e, true) !== 0x06054b50) e--;
            if (e < 0 || !window.DecompressionStream) throw new Error('This Excel file cannot be read here. Save it as CSV and add that.');
            for (let p = v.getUint32(e + 16, true), i = 0; i < v.getUint16(e + 10, true); i++) {
                const n = v.getUint16(p + 28, true), name = dec.decode(new Uint8Array(buf, p + 46, n)), local = v.getUint32(p + 42, true);
                parts.set(name, { method: v.getUint16(p + 10, true), size: v.getUint32(p + 20, true), start: local + 30 + v.getUint16(local + 26, true) + v.getUint16(local + 28, true) });
                p += 46 + n + v.getUint16(p + 30, true) + v.getUint16(p + 32, true);
            }
            const xml = async (name) => {
                const x = parts.get(name); if (!x) return null;
                let blob = new Blob([new Uint8Array(buf, x.start, x.size)]);
                if (x.method === 8) blob = await new Response(blob.stream().pipeThrough(new DecompressionStream('deflate-raw'))).blob();
                return new DOMParser().parseFromString(await blob.text(), 'application/xml');
            };
            const shared = [...((await xml('xl/sharedStrings.xml'))?.getElementsByTagName('si') || [])].map(si => [...si.getElementsByTagName('t')].map(t => t.textContent).join(''));
            const lines = [];
            for (const name of [...parts.keys()].filter(n => /^xl\/worksheets\/sheet\d+\.xml$/.test(n)).sort()) {
                for (const row of (await xml(name)).getElementsByTagName('row')) {
                    const cells = [];
                    for (const c of row.getElementsByTagName('c')) {
                        const col = [...(c.getAttribute('r') || 'A').replace(/\d+/g, '')].reduce((a, ch) => a * 26 + ch.charCodeAt(0) - 64, 0) - 1, type = c.getAttribute('t');
                        let val = type === 'inlineStr' ? c.textContent : c.getElementsByTagName('v')[0]?.textContent || '';
                        if (type === 's') val = shared[Number(val)] || '';
                        else if (/^\d(\.\d+)?E\+?\d+$/i.test(val)) val = String(Number(val));
                        cells[col] = val.replace(/[\r\n,]+/g, ' ');
                    }
                    const line = Array.from(cells, x => x || '').join(', '); if (line.replace(/[, ]/g, '')) lines.push(line);
                }
            }
            return lines.join('\n');
        }
        async function aiReadFile(file) {
            const name = file.name || 'file';
            if (/^image\/(jpeg|png|webp)$/.test(file.type)) return { name, data: await shrinkPhoto(file) };
            if (file.size > 3 * 1024 * 1024) throw new Error(`${name} is too large. Use a file under 3 MB.`);
            if (/\.pdf$/i.test(name) || file.type === 'application/pdf') return { name, data: (await toDataUrl(file)).replace(/^data:[^;]*;/, 'data:application/pdf;') };
            if (/\.xlsx$/i.test(name)) return { name, data: await textDataUrl(await xlsxToText(file)) };
            if (/\.(csv|txt)$/i.test(name) || file.type.startsWith('text/')) return { name, data: await textDataUrl(await file.text()) };
            throw new Error('Use a photo (JPG, PNG), PDF, Excel, CSV or text file.');
        }
        function bindDrop(el, onFiles) {
            let depth = 0;
            el.ondragenter = (e) => { e.preventDefault(); depth++; el.classList.add('dragging'); };
            el.ondragover = (e) => e.preventDefault();
            el.ondragleave = () => { if (--depth <= 0) el.classList.remove('dragging'); };
            el.ondrop = (e) => { e.preventDefault(); depth = 0; el.classList.remove('dragging'); if (e.dataTransfer?.files?.length) onFiles([...e.dataTransfer.files]); };
        }
        // Tap effect: a soft wave spreads from where the finger touched.
        document.addEventListener('pointerdown', (e) => {
            const b = e.target.closest?.(':is(#app, #modal-dialog) :is(button.rounded-xl, a.rounded-xl, .tile3, .wnav button)');
            if (!b || b.disabled || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const r = b.getBoundingClientRect(), d = Math.hypot(r.width, r.height) * 2, dot = document.createElement('span');
            if (getComputedStyle(b).position === 'static') b.style.position = 'relative';
            const host = b.classList.contains('tile3') ? b.querySelector('i') || b : b, h = host.getBoundingClientRect();
            if (host !== b) { host.style.position = 'relative'; host.style.overflow = 'hidden'; }
            dot.className = 'ripple'; dot.setAttribute('aria-hidden', 'true');
            Object.assign(dot.style, { width: `${d}px`, height: `${d}px`, left: `${e.clientX - h.left - d / 2}px`, top: `${e.clientY - h.top - d / 2}px` });
            host.appendChild(dot);
            dot.animate([{ transform: 'scale(0)', opacity: .24 }, { transform: 'scale(1)', opacity: 0 }], { duration: 650, easing: 'cubic-bezier(.22,1,.36,1)' }).onfinish = () => dot.remove();
            setTimeout(() => dot.remove(), 900);
        });
        // A file dropped beside the box must not replace the app with that file.
        ['dragover', 'drop'].forEach(t => window.addEventListener(t, (e) => e.preventDefault()));

        function mountAiKey(box) {
            let open = false, info = null;
            const draw = (msg = '', bad = false) => {
                const has = Boolean(info?.last4), who = ({ claude: 'Claude', google: 'Google', groq: 'Groq', openrouter: 'OpenRouter', cerebras: 'Cerebras', xai: 'xAI', openai: 'OpenAI' })[info?.provider] || 'AI';
                box.innerHTML = `<button type="button" id="ai-key-toggle" class="ai-key ${has ? 'on' : ''}" aria-expanded="${open}">${ICONS.key}<span>${!info ? 'API key' : has ? `${who} •••• ${esc(info.last4)}${info.source === 'env' ? ' (.env)' : ''}` : 'No API key yet'}</span><b>${has ? 'Change' : 'Add'}</b></button>
                    ${msg ? `<p class="ai-note ${bad ? 'bad' : ''}" role="${bad ? 'alert' : 'status'}">${esc(msg)}</p>` : ''}
                    ${open ? `<form id="ai-key-form" autocomplete="off" class="mt-2 space-y-2">
                        <input id="ai-key-inp" type="password" autocomplete="off" placeholder="Paste any AI API key" aria-label="API key" class="${CLS.inp} font-mono min-h-[44px]">
                        <div class="flex gap-2"><button type="submit" class="${CLS.btnPri} flex-1 min-h-[44px]">Save key</button>${info?.source === 'app' ? `<button type="button" id="ai-key-remove" class="${CLS.btnSec} min-h-[44px]">Remove</button>` : ''}</div>
                        <p class="text-xs opacity-80">The key is stored encrypted on your server. It is never shown again.</p></form>` : ''}`;
                box.querySelector('#ai-key-toggle').onclick = () => { open = !open; draw(); };
                // Pasting is enough: the key is checked and saved at once.
                box.querySelector('#ai-key-inp')?.addEventListener('paste', (e) => setTimeout(() => { const v = e.target.value.trim(); if (v.length >= 20) box.querySelector('#ai-key-form').requestSubmit(); }, 0));
                box.querySelector('#ai-key-remove')?.addEventListener('click', () => save({ remove: true }, 'Key removed.'));
                box.querySelector('#ai-key-form')?.addEventListener('submit', (e) => { e.preventDefault(); save({ key: box.querySelector('#ai-key-inp').value.trim() }, 'Key saved. It now works for both CR and Mentor until it expires or you change it.'); });
            };
            let saving = false;
            const save = async (data, okText) => {
                if (saving) return; saving = true; draw('Checking the key…');
                try { info = await apiPost('ai_key_save', data); open = false; draw(info.warning || okText, Boolean(info.warning)); }
                catch (err) { open = true; draw('Not saved. ' + err.message, true); }
                saving = false;
            };
            draw(); apiGet('ai_key_status').then(r => { info = r; draw(); }).catch(err => draw(err.message));
        }

        // "Attendance" from the assistant is only filled into the screen; Save stays with the person.
        async function aiFillFromAssistant(a) {
            closeModal();
            if (state.policyMode !== 'REAL') await setPolicyMode('REAL');
            await openAttendanceDate(a.date);
            if (state.attDate !== a.date) return;
            if (isAttLocked()) return toast('This day is locked. Tap Edit Attendance first.', 'warning');
            try {
                const t = aiLineTarget(String(a.lecture));
                if (/^\d{1,2}$/.test(String(a.lecture))) t.nums.push(Number(a.lecture));
                const lecs = aiResolveLectures(t, 'all'); if (!lecs.length) throw new Error('This day has no lectures.');
                const absent = new Set(a.absentIds.map(String));
                lecs.forEach(l => { const m = state.workingMarks[String(l.id)] || (state.workingMarks[String(l.id)] = {}); state.students.forEach(s => { m[String(s.id)] = absent.has(String(s.id)) ? 'A' : 'P'; }); });
                state.workingWholeAbsent = new Set(); state.attDirty = true; render(); toast('Filled. Check the list, then save.', 'success');
            } catch (err) { toast(err.message, 'danger'); }
        }
        const AI_SCREENS = { dashboard: 'Home', attendance: 'Attendance', students: 'Students', requests: 'Requests', pct_filter: '% Filter', all_over: 'All-Over Report', whatsapp: 'WhatsApp', timetable: 'Timetable', letters: 'Letters' };
        // Very small formatter. The text is escaped first, so nothing in an answer can become HTML of its own.
        const chatHtml = (t) => esc(t).replace(/```\w*\n?([\s\S]*?)```/g, '<pre>$1</pre>').replace(/\*\*([^*\n]+)\*\*/g, '<strong>$1</strong>').replace(/`([^`\n]+)`/g, '<code>$1</code>').replace(/^#{1,4} +(.+)$/gm, '<strong>$1</strong>').replace(/^\s*[*-] +/gm, '• ');
        const AI_IDEAS = ['Who is below 75%?', 'Aaje class mate notice lakhi aapo', 'Explain data mining simply', 'Kal ni hajri ma 5 ane 9 absent'];
        function openAssistantModal() {
            const chat = state.aiChat, pending = [];
            const dlg = openModal(`<div class="flex items-center justify-between gap-2 mb-2"><h3 class="text-xl font-extrabold mr-auto">AI Assistant</h3><button type="button" id="as-new" class="${CLS.btnSec} min-h-[44px]">New chat</button><button type="button" id="as-close" class="${CLS.btnSec} min-h-[44px]">Close</button></div>
                <div id="as-key"></div>
                <div id="as-log" class="as-log" aria-live="polite"></div>
                <div id="as-files" class="flex flex-wrap gap-2"></div>
                <form id="as-form" class="as-form"><label class="as-clip" for="as-file" title="Add a file">${ICONS.plus}<span class="sr-only">Add a file</span></label><input id="as-file" type="file" multiple accept="${AI_ACCEPT}" class="sr-only">
                    <textarea id="as-text" rows="2" aria-label="Message" placeholder="Ask anything, or drop a file here" class="${CLS.inp}"></textarea>
                    <button type="submit" id="as-send" class="${CLS.btnPri} min-h-[48px]">Send</button></form>
                <p class="text-[12px] opacity-75 mt-2">Lists of numbers are matched on your server. Other questions and files go to your AI service, with student names and attendance.</p>`, 'max-w-3xl');
            const $ = (s) => dlg.querySelector(s), log = $('#as-log');
            const draw = () => {
                log.innerHTML = chat.length ? chat.map((m, i) => `<div class="as-msg ${m.role}"><div class="whitespace-pre-wrap break-words">${m.role === 'me' ? esc(m.text) : chatHtml(m.text)}</div>${m.role === 'me' ? '' : `<button type="button" class="as-copy" data-copy="${i}">Copy</button>`}
                    ${(m.cards || []).map(c => `<ul class="as-card ${c.danger ? 'danger' : ''}">${c.lines.map((l, n) => `<li class="${n ? '' : 'head'}">${esc(l)}</li>`).join('')}</ul>`).join('')}
                    ${m.planId ? `<div class="flex gap-2 mt-2"><button type="button" data-yes="${i}" class="${(m.cards || []).some(c => c.danger) ? CLS.btnDanger : CLS.btnPri} min-h-[44px]">Yes, do it</button><button type="button" data-no="${i}" class="${CLS.btnSec} min-h-[44px]">Cancel</button></div>` : ''}
                    ${(m.client || []).map((a, n) => a.type === 'fill_attendance' ? `<button type="button" data-client="${i},${n}" class="${CLS.btnPri} min-h-[44px] mt-2">Fill attendance ${esc(dmy(a.date))} • ${a.absentIds.length} absent</button>` : AI_SCREENS[a.screen] ? `<button type="button" data-client="${i},${n}" class="${CLS.btnSec} min-h-[44px] mt-2">Open ${esc(AI_SCREENS[a.screen])}</button>` : '').join('')}</div>`).join('')
                    : `<div class="as-empty"><p class="font-bold">Write in English, Hindi or Gujarati.</p><p>Ask anything, or drop a timetable or a list of numbers.</p><div class="as-ideas">${AI_IDEAS.map(q => `<button type="button" data-idea="${esc(q)}">${esc(q)}</button>`).join('')}</div></div>`;
                log.scrollTop = log.scrollHeight;
                log.querySelectorAll('[data-idea]').forEach(b => b.onclick = () => { $('#as-text').value = b.dataset.idea; $('#as-form').requestSubmit(); });
                log.querySelectorAll('[data-copy]').forEach(b => b.onclick = async () => { try { await navigator.clipboard.writeText(chat[b.dataset.copy].text); b.textContent = 'Copied'; } catch (_) { toast('Copy is not available here. Select the text instead.', 'info'); } });
                log.querySelectorAll('[data-yes]').forEach(b => b.onclick = async () => {
                    const m = chat[b.dataset.yes], planId = m.planId; m.planId = ''; draw();
                    try { const r = await apiPost('ai_apply', { plan_id: planId }); chat.push({ role: 'ai', text: `Done. ${r.done} change${r.done === 1 ? '' : 's'} saved.` }); await loadAdminData(getActiveDiv().id); render(); }
                    catch (err) { chat.push({ role: 'ai', text: err.message }); }
                    draw();
                });
                log.querySelectorAll('[data-no]').forEach(b => b.onclick = () => { const m = chat[b.dataset.no]; m.planId = ''; m.cards = []; m.text += '\n(Cancelled. Nothing was changed.)'; draw(); });
                log.querySelectorAll('[data-client]').forEach(b => b.onclick = () => {
                    const [i, n] = b.dataset.client.split(',').map(Number), a = chat[i].client[n];
                    if (a.type === 'fill_attendance') return aiFillFromAssistant(a);
                    closeModal(); goSection(a.screen);
                });
            };
            const drawFiles = () => {
                $('#as-files').innerHTML = pending.map((f, i) => `<span class="as-chip">${ICONS.file}<span>${esc(f.name)}</span><button type="button" data-unfile="${i}" aria-label="Remove ${esc(f.name)}">×</button></span>`).join('');
                dlg.querySelectorAll('[data-unfile]').forEach(b => b.onclick = () => { pending.splice(Number(b.dataset.unfile), 1); drawFiles(); });
            };
            const add = async (files) => {
                for (const f of files) {
                    if (pending.length >= 3) { toast('Add at most 3 files at a time.', 'warning'); break; }
                    try { pending.push(await aiReadFile(f)); } catch (err) { toast(err.message, 'danger'); }
                }
                drawFiles();
            };
            $('#as-close').onclick = closeModal;
            $('#as-new').onclick = () => { if (state.aiBusy) return; chat.length = 0; draw(); };
            $('#as-file').onchange = (e) => { add([...e.target.files]); e.target.value = ''; };
            bindDrop(dlg, add);
            $('#as-text').onkeydown = (e) => { if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); $('#as-form').requestSubmit(); } };
            $('#as-form').onsubmit = async (e) => {
                e.preventDefault(); const text = $('#as-text').value.trim();
                if (state.aiBusy || (!text && !pending.length)) return;
                const history = chat.slice(-8).map(m => ({ role: m.role === 'me' ? 'user' : 'ai', text: m.text })), files = pending.splice(0);
                chat.push({ role: 'me', text: [text, ...files.map(f => `📎 ${f.name}`)].filter(Boolean).join('\n') });
                state.aiBusy = true; $('#as-text').value = ''; $('#as-send').disabled = true; drawFiles(); draw();
                log.insertAdjacentHTML('beforeend', '<div class="as-msg ai as-wait"><i></i><i></i><i></i><span class="sr-only">Working</span></div>'); log.scrollTop = log.scrollHeight;
                try {
                    const r = await apiPost('ai_chat', { division_id: getActiveDiv().id, message: text, files, history });
                    chat.push({ role: 'ai', text: r.reply || 'OK.', cards: r.cards, planId: r.planId, client: r.client });
                } catch (err) { chat.push({ role: 'ai', text: err.message }); pending.push(...files); $('#as-text').value = text; }
                state.aiBusy = false; $('#as-send').disabled = false; drawFiles(); draw();
            };
            mountAiKey($('#as-key')); draw();
        }

        // =========================================================================
        // LETTERS: single or bulk, Gujarati, English or both
        // =========================================================================
        const letterLangs = () => state.letterLang === 'both' ? ['gu', 'en'] : [state.letterLang];
        const letterPages = (st, date, mentor, lang, pageBreak) => buildLetterHtml(lang, { dateStr: date, stuName: st.fullName, semStr: st.semester || 'VI', divStr: st.divisionName, rollStr: st.rollNumber, m1: st.months?.[0], m2: st.months?.[1] || null, mentorStr: mentor || 'Class Mentor', pageBreak });
        function openLettersModal() {
            const div = getActiveDiv(), hasAny = state.students.some(s => Number(s.metrics.total) > 0), off = new Set();
            const dlg = openModal(`
                <div class="flex justify-between items-center gap-2 mb-4"><h3 class="text-xl font-extrabold">Attendance Letters (${esc(div.name)})</h3><button type="button" id="ltr-close" class="${CLS.btnSec} min-h-[44px]">Close</button></div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                    <div><label class="${CLS.lbl}" for="ltr-pct">Students below %</label><input id="ltr-pct" inputmode="decimal" value="${esc(state.letterPct)}" class="${CLS.inp} font-mono min-h-[44px]"></div>
                    <div><div class="${CLS.lbl}">Language</div><div class="${CLS.pillWrap} w-full">${[['gu', 'ગુજરાતી'], ['en', 'English'], ['both', 'Both']].map(([v, l]) => `<button type="button" data-ltrlang="${v}" aria-pressed="${state.letterLang === v}" class="flex-1 min-h-[36px] rounded-lg text-xs font-bold cursor-pointer ${state.letterLang === v ? 'bg-olive-700 text-sand-100 dark:bg-sand-300 dark:text-olive-950' : ''}">${l}</button>`).join('')}</div></div>
                </div>
                <div id="ltr-list"></div>`, 'max-w-xl');
            const draw = () => {
                const t = parsePercentageThreshold(state.letterPct), list = t === null ? [] : state.students.filter(s => Number(s.metrics.total) > 0 && Number(s.metrics.pct) < t), box = dlg.querySelector('#ltr-list');
                const chosen = () => list.filter(s => !off.has(Number(s.id)));
                const label = () => { const n = chosen().length, b = box.querySelector('#ltr-all'); if (b) { b.disabled = !n; b.querySelector('span').textContent = `Bulk print (${n})`; } };
                box.innerHTML = list.length ? `<button type="button" id="ltr-all" class="${CLS.btnPri} w-full min-h-[50px] mb-3 !text-sm disabled:opacity-40">${ICONS.print}<span></span></button>
                    <label class="flex items-center gap-2 text-sm font-bold mb-2 min-h-[36px] cursor-pointer"><input type="checkbox" id="ltr-every" class="ck" ${off.size ? '' : 'checked'}> Select all ${list.length}</label>
                    <div class="space-y-2">${list.map(s => `<div class="p-3 rounded-xl border border-olive-700/15 dark:border-sand-300/15 flex items-center gap-3 text-xs"><input type="checkbox" class="ck ltr-ck" data-id="${s.id}" ${off.has(Number(s.id)) ? '' : 'checked'} aria-label="Select ${esc(s.fullName)}"><div class="min-w-0 flex-1"><strong>${esc(s.fullName)}</strong><div class="opacity-80 mt-0.5">${esc(s.rollNumber)} • <span class="text-red-700 dark:text-red-400 font-bold">${s.metrics.pct}%</span> (${s.metrics.present}/${s.metrics.total})</div></div><button type="button" data-pstu="${s.id}" class="btn-print-letter ${CLS.btnSec} min-h-[44px]">Print</button></div>`).join('')}</div>`
                    : `<div class="p-6 text-center rounded-2xl border border-olive-700/15 dark:border-sand-300/15 text-sm">${t === null ? 'Enter a percentage from 0 to 100.' : hasAny ? `No student is below ${t}%.` : 'Finish at least one day of attendance first.'}</div>`;
                label();
                box.querySelector('#ltr-all')?.addEventListener('click', () => openBulkLettersPrint(new Set(chosen().map(s => Number(s.id)))));
                box.querySelector('#ltr-every')?.addEventListener('change', (e) => { list.forEach(s => e.target.checked ? off.delete(Number(s.id)) : off.add(Number(s.id))); draw(); });
                box.querySelectorAll('.ltr-ck').forEach(c => c.onchange = () => { c.checked ? off.delete(Number(c.dataset.id)) : off.add(Number(c.dataset.id)); box.querySelector('#ltr-every').checked = !list.some(s => off.has(Number(s.id))); label(); });
                box.querySelectorAll('.btn-print-letter').forEach(b => b.onclick = () => { const s = state.students.find(x => Number(x.id) === Number(b.dataset.pstu)); if (s) printStudentLetter(s); });
            };
            dlg.querySelector('#ltr-close').onclick = closeModal;
            dlg.querySelector('#ltr-pct').oninput = (e) => { state.letterPct = e.target.value; off.clear(); draw(); };
            dlg.querySelectorAll('[data-ltrlang]').forEach(b => b.onclick = () => { state.letterLang = b.dataset.ltrlang; openLettersModal(); });
            draw();
        }
        async function printStudentLetter(stu) {
            try {
                const langs = letterLangs(), info = await apiGet('letter_data', { student_id: stu.id, lang: langs[0] });
                await apiPost('mark_letter_printed', { id: stu.id });
                const st = { ...info.student, months: info.months };
                triggerA4Print(langs.map((lang, i) => letterPages(st, info.date, info.mentorName, lang, i < langs.length - 1)).join(''));
            } catch (err) { toast(err.message, 'danger'); }
        }
        async function openBulkLettersPrint(only) {
            try {
                const langs = letterLangs(), res = await apiGet('bulk_letter_data', { division_id: getActiveDiv().id, threshold: parsePercentageThreshold(state.letterPct) ?? 75, lang: langs[0] });
                const list = (res.letters || []).filter(s => !(only instanceof Set) || only.has(Number(s.id)));
                if (!list.length) { const hasAnyFin = state.students.some(s => Number(s.metrics.total) > 0); toast(hasAnyFin ? `No student is below ${res.threshold}%.` : 'No finalized attendance yet. Mark attendance first.', 'info'); return; }
                const pages = list.map((st, i) => langs.map((lang, n) => letterPages(st, res.date, res.mentorName, lang, i < list.length - 1 || n < langs.length - 1)).join('')).join('');
                for (const st of list) await apiPost('mark_letter_printed', { id: st.id });
                triggerA4Print(pages);
            } catch (err) { toast(err.message, 'danger'); }
        }

        function printPctFilteredList(div, threshold, filtered) {
            const rowsHtml = filtered.map((s, i) => `<tr><td style="border:1px solid #cbd5e1;padding:6px;text-align:center;">${i + 1}</td><td style="border:1px solid #cbd5e1;padding:6px;font-family:monospace;font-weight:700;">${esc(s.rollNumber)}</td><td style="border:1px solid #cbd5e1;padding:6px;">${esc(s.fullName)}</td><td style="border:1px solid #cbd5e1;padding:6px;font-family:monospace;">${esc(s.enrollmentNumber)}</td><td style="border:1px solid #cbd5e1;padding:6px;">${esc(s.phoneNumber || '—')}</td><td style="border:1px solid #cbd5e1;padding:6px;text-align:center;">${s.metrics.present}/${s.metrics.total}</td><td style="border:1px solid #cbd5e1;padding:6px;text-align:right;font-weight:700;color:#dc2626;">${s.metrics.pct}%</td></tr>`).join('');
            triggerA4Print(`<div style="font-family:'Inter',Arial,sans-serif;color:#2F352B;"><div style="text-align:center;border-bottom:2px solid #3F463A;padding-bottom:8px;margin-bottom:12px;"><div style="font-size:18px;font-weight:800;">Demo College of Computer Studies</div><div style="font-size:12px;">BCA Sem-VI • Division ${esc(div.name)} (${esc(div.classroom)}) • Below ${threshold}% • Date: ${fmtDateLong(todayYMD())}</div></div><table style="width:100%;border-collapse:collapse;font-size:11.5px;"><thead><tr style="background:#F1E9D2;"><th style="border:1px solid #cbd5e1;padding:6px;">Sr.</th><th style="border:1px solid #cbd5e1;padding:6px;">Roll</th><th style="border:1px solid #cbd5e1;padding:6px;">Name</th><th style="border:1px solid #cbd5e1;padding:6px;">Enrollment</th><th style="border:1px solid #cbd5e1;padding:6px;">Phone</th><th style="border:1px solid #cbd5e1;padding:6px;">P/T</th><th style="border:1px solid #cbd5e1;padding:6px;">%</th></tr></thead><tbody>${rowsHtml}</tbody></table></div>`);
        }

        function openStudentModal(existing, focusId = '') {
            const isEdit = Boolean(existing), divList = getDivisionsList(), targetDivId = isEdit ? Number(existing.divisionId) : Number(getActiveDiv().id);
            const dlg = openModal(`<h3 class="text-lg font-extrabold mb-3">${isEdit ? 'Edit Student' : 'Add Student'}</h3><form id="m-stu-form" class="space-y-3 text-sm"><div><label class="${CLS.lbl}">Division</label><select id="ms-div" class="${CLS.inp}">${divList.map(d => `<option value="${d.id}" ${Number(d.id) === targetDivId ? 'selected' : ''}>${esc(d.name)}</option>`).join('')}</select></div><div><label class="${CLS.lbl}">Full Name</label><input id="ms-name" required value="${isEdit ? esc(existing.fullName) : ''}" class="${CLS.inp}"></div><div class="grid grid-cols-2 gap-2"><div><label class="${CLS.lbl}">Roll</label><input id="ms-roll" required value="${isEdit ? esc(existing.rollNumber) : ''}" class="${CLS.inp} font-mono uppercase"></div><div><label class="${CLS.lbl}">Enrollment</label><input id="ms-enroll" required value="${isEdit ? esc(existing.enrollmentNumber) : ''}" class="${CLS.inp} font-mono uppercase"></div></div><div class="grid grid-cols-2 gap-2"><div><label class="${CLS.lbl}">Birthdate (DDMMYYYY)</label><input id="ms-dob" maxlength="10" inputmode="numeric" placeholder="12012006" value="${isEdit ? esc(existing.dob || '') : ''}" class="${CLS.inp} font-mono"></div><div><label class="${CLS.lbl}" for="ms-phone">Student Phone</label><input id="ms-phone" type="tel" value="${isEdit ? esc(existing.phoneNumber) : ''}" class="${CLS.inp}"></div></div><div><label class="${CLS.lbl}" for="ms-parent">Parent Number</label><input id="ms-parent" type="tel" inputmode="tel" maxlength="16" placeholder="10-digit WhatsApp number" value="${isEdit ? esc(existing.parentPhoneNumber || '') : ''}" class="${CLS.inp}"></div><div><label class="${CLS.lbl}">Address</label><textarea id="ms-addr" rows="2" class="${CLS.inp}">${isEdit ? esc(existing.fullAddress || '') : ''}</textarea></div><div class="flex justify-end gap-2"><button type="button" id="ms-cancel" class="${CLS.btnSec}">Cancel</button><button type="submit" class="${CLS.btnPri}">Save</button></div></form>`);
            dlg.querySelector('#ms-cancel').onclick = closeModal;
            if (focusId) dlg.querySelector('#' + focusId)?.focus();
            dlg.querySelector('#m-stu-form').onsubmit = async (e) => {
                e.preventDefault();
                const parentRaw = dlg.querySelector('#ms-parent').value.trim();
                if (parentRaw && !normalizeMobile(parentRaw)) { toast('Parent Number must be a valid 10-digit mobile number.', 'warning'); dlg.querySelector('#ms-parent').focus(); return; }
                try { const divId = Number(dlg.querySelector('#ms-div').value); await apiPost('save_student', { id: isEdit ? existing.id : 0, division_id: divId, full_name: dlg.querySelector('#ms-name').value.trim(), roll_number: dlg.querySelector('#ms-roll').value.trim().toUpperCase(), enrollment_number: dlg.querySelector('#ms-enroll').value.trim().toUpperCase(), dob: dlg.querySelector('#ms-dob').value.trim(), phone_number: dlg.querySelector('#ms-phone').value.trim(), parent_phone_number: parentRaw, full_address: dlg.querySelector('#ms-addr').value.trim() }); closeModal(); toast('Saved.', 'success'); await loadAdminData(state.adminSection === 'whatsapp' ? getActiveDiv().id : divId); if (state.adminSection === 'whatsapp') await loadWhatsappTargets(); else render(); }
                catch (err) { toast(err.message, 'danger'); }
            };
        }

        function openCsvImportModal() {
            const div = getActiveDiv();
            const dlg = openModal(`<h3 class="text-lg font-extrabold mb-2">Import Students (CSV)</h3><p class="text-xs opacity-80 mb-3 font-mono">RollNumber,FullName,EnrollmentNumber,Phone,FullAddress,DOB (DDMMYYYY),ParentNumber (optional)</p><form id="m-csv-form" class="space-y-3"><textarea id="mc-text" rows="6" required class="${CLS.inp} font-mono text-xs"></textarea><div class="flex justify-end gap-2"><button type="button" id="mc-cancel" class="${CLS.btnSec}">Cancel</button><button type="submit" class="${CLS.btnPri}">Import</button></div></form>`);
            dlg.querySelector('#mc-cancel').onclick = closeModal;
            dlg.querySelector('#m-csv-form').onsubmit = async (e) => {
                e.preventDefault();
                try { const res = await apiPost('import_students_csv', { division_id: div.id, csv_text: dlg.querySelector('#mc-text').value }); toast(`Imported ${res.inserted} (${res.skipped} skipped).`, 'success'); closeModal(); await loadAdminData(div.id); render(); }
                catch (err) { toast(err.message, 'danger'); }
            };
        }

        function openStudentQuickReportModal(stu) {
            const m = stu.metrics;
            const dlg = openModal(`<h3 class="text-base font-extrabold mb-1">${esc(stu.fullName)}</h3><div class="font-mono text-xs opacity-80 mb-4">${esc(stu.rollNumber)} • ${esc(stu.enrollmentNumber)}</div><div class="grid grid-cols-3 gap-2 text-center mb-4 tabular-nums"><div class="p-3 rounded-xl bg-sand-200/70 dark:bg-olive-900/70"><div class="text-[11.5px] opacity-80">Total</div><div class="text-xl font-extrabold">${m.total}</div></div><div class="p-3 rounded-xl bg-sand-200/70 dark:bg-olive-900/70"><div class="text-[11.5px] opacity-80">Present</div><div class="text-xl font-extrabold">${m.present}</div></div><div class="p-3 rounded-xl bg-sand-200/70 dark:bg-olive-900/70"><div class="text-[11.5px] opacity-80">%</div><div class="text-xl font-extrabold ${m.isEligible ? 'text-emerald-700 dark:text-emerald-400' : 'text-red-700 dark:text-red-400'}">${m.pct}%</div></div></div><div class="text-xs space-y-1 mb-4"><div>Student Phone: <strong class="font-mono">${esc(stu.phoneNumber || 'Not added')}</strong></div><div>Parent Number: <strong class="font-mono">${esc(stu.parentPhoneNumber || 'Not added')}</strong></div></div><div class="flex justify-end gap-2">${renderWhatsAppBtn(stu)}<button type="button" id="sr-ok" class="${CLS.btnPri}">Close</button></div>`);
            dlg.querySelector('#sr-ok').onclick = closeModal;
        }

        function openCreateScheduleModal() {
            const div = getActiveDiv(), schedules = getSchedulesList();
            const dlg = openModal(`<h3 class="text-lg font-extrabold mb-3">New Timetable Schedule</h3><form id="m-sched-form" class="space-y-3"><div><label class="${CLS.lbl}">Name</label><input id="msc-name" required value="Schedule ${schedules.length + 1}" class="${CLS.inp}"></div><div><label class="${CLS.lbl}">Copy From</label><select id="msc-copy" class="${CLS.inp}"><option value="0">Blank</option>${schedules.map(sc => `<option value="${sc.id}">${esc(sc.name)}</option>`).join('')}</select></div><div class="flex justify-end gap-2"><button type="button" id="msc-cancel" class="${CLS.btnSec}">Cancel</button><button type="submit" class="${CLS.btnPri}">Create</button></div></form>`);
            dlg.querySelector('#msc-cancel').onclick = closeModal;
            dlg.querySelector('#m-sched-form').onsubmit = async (e) => {
                e.preventDefault();
                try { const res = await apiPost('create_schedule', { division_id: div.id, name: dlg.querySelector('#msc-name').value.trim(), copy_from_schedule_id: Number(dlg.querySelector('#msc-copy').value) || 0, set_active: true }); state.ttScheduleId = Number(res.scheduleId); state.attScheduleId = Number(res.scheduleId); toast(`Created ${res.name}`, 'success'); closeModal(); await loadAdminData(div.id); render(); }
                catch (err) { toast(err.message, 'danger'); }
            };
        }

        function openDeclareHolidayModal() {
            const dlg = openModal(`<h3 class="text-lg font-extrabold mb-3">Declare Holiday</h3><form id="m-hol-form" class="space-y-3"><div><label class="${CLS.lbl}">Title</label><input id="mh-title" required class="${CLS.inp}"></div><div><label class="${CLS.lbl}">Category</label><select id="mh-reason" class="${CLS.inp}"><option>Public / Festival Holiday</option><option>Institutional Holiday</option><option>Exam / Event Holiday</option></select></div><div class="flex justify-end gap-2"><button type="button" id="mh-cancel" class="${CLS.btnSec}">Cancel</button><button type="submit" class="${CLS.btnPri}">Declare</button></div></form>`);
            dlg.querySelector('#mh-cancel').onclick = closeModal;
            dlg.querySelector('#m-hol-form').onsubmit = async (e) => {
                e.preventDefault();
                try { await apiPost('declare_holiday', { division_id: getActiveDiv().id, date: state.attDate, title: dlg.querySelector('#mh-title').value.trim(), reason_type: dlg.querySelector('#mh-reason').value }); state.attDirty = false; toast('Holiday declared.', 'success'); closeModal(); await loadAdminData(getActiveDiv().id); render(); }
                catch (err) { toast(err.message, 'danger'); }
            };
        }

        function openDivisionModal(existing) {
            const isEdit = Boolean(existing);
            const dlg = openModal(`<h3 class="text-lg font-extrabold mb-3">${isEdit ? `Configure ${esc(existing.name)}` : 'Add Division'}</h3><form id="m-div-form" class="space-y-3">${!isEdit ? `<div><label class="${CLS.lbl}">Name</label><input id="md-name" required class="${CLS.inp} font-mono uppercase"></div>` : ''}<div><label class="${CLS.lbl}">Classroom</label><input id="md-room" required value="${isEdit ? esc(existing.classroom) : ''}" class="${CLS.inp} font-mono"></div><div><label class="${CLS.lbl}">Remaining Lectures</label><input id="md-rem" type="number" required value="${isEdit ? existing.remainingLectures : 24}" class="${CLS.inp}"></div><div class="flex justify-end gap-2"><button type="button" id="md-cancel" class="${CLS.btnSec}">Cancel</button><button type="submit" class="${CLS.btnPri}">Save</button></div></form>`);
            dlg.querySelector('#md-cancel').onclick = closeModal;
            dlg.querySelector('#m-div-form').onsubmit = async (e) => {
                e.preventDefault();
                try { await apiPost('save_division', { id: isEdit ? existing.id : 0, name: isEdit ? existing.name : dlg.querySelector('#md-name').value.trim().toUpperCase(), classroom: dlg.querySelector('#md-room').value.trim(), remaining_lectures: Number(dlg.querySelector('#md-rem').value) || 0 }); toast('Saved.', 'success'); closeModal(); await loadAdminData(getActiveDiv().id); render(); }
                catch (err) { toast(err.message, 'danger'); }
            };
        }

        function openTimetableModal(existing) {
            const isEdit = Boolean(existing), div = getActiveDiv();
            const dlg = openModal(`<h3 class="text-lg font-extrabold mb-3">${isEdit ? 'Edit Slot' : 'Add Slot'}</h3><form id="m-tt-form" class="space-y-3"><div class="grid grid-cols-2 gap-3"><div><label class="${CLS.lbl}">Day</label><select id="mt-day" class="${CLS.inp}">${WORKING_DAYS.map(d => `<option value="${d}" ${(isEdit ? existing.dayOfWeek : 'Monday') === d ? 'selected' : ''}>${d}</option>`).join('')}</select></div><div><label class="${CLS.lbl}">Order</label><input id="mt-ord" type="number" required value="${isEdit ? existing.order : 1}" class="${CLS.inp}"></div></div><div class="grid grid-cols-2 gap-3"><div><label class="${CLS.lbl}">Start</label><input id="mt-start" type="time" required value="${isEdit ? existing.start : '08:00'}" class="${CLS.inp}"></div><div><label class="${CLS.lbl}">End</label><input id="mt-end" type="time" required value="${isEdit ? existing.end : '09:00'}" class="${CLS.inp}"></div></div><div class="grid grid-cols-2 gap-3"><div><label class="${CLS.lbl}">Code</label><input id="mt-code" required value="${isEdit ? esc(existing.code) : ''}" class="${CLS.inp} font-mono uppercase"></div><div><label class="${CLS.lbl}">Faculty</label><input id="mt-fac" required value="${isEdit ? esc(existing.faculty) : ''}" class="${CLS.inp} font-mono uppercase"></div></div><div><label class="${CLS.lbl}">Full Subject Name</label><input id="mt-name" required value="${isEdit ? esc(fullSub(existing.code, existing.name)) : ''}" class="${CLS.inp}"></div><div class="grid grid-cols-2 gap-3"><div><label class="${CLS.lbl}">Room</label><input id="mt-room" required value="${isEdit ? esc(existing.room) : esc(div.classroom)}" class="${CLS.inp} font-mono"></div><div><label class="${CLS.lbl}">Type</label><select id="mt-type" class="${CLS.inp}">${['LECTURE', 'LAB', 'MENTORING'].map(t => `<option value="${t}" ${(isEdit ? existing.type : 'LECTURE') === t ? 'selected' : ''}>${t}</option>`).join('')}</select></div></div><div class="flex justify-end gap-2"><button type="button" id="mt-cancel" class="${CLS.btnSec}">Cancel</button><button type="submit" class="${CLS.btnPri}">Save</button></div></form>`);
            dlg.querySelector('#mt-cancel').onclick = closeModal;
            dlg.querySelector('#m-tt-form').onsubmit = async (e) => {
                e.preventDefault();
                try { await apiPost('save_timetable_slot', { id: isEdit ? existing.id : 0, division_id: div.id, schedule_id: isEdit && existing.scheduleId ? existing.scheduleId : state.ttScheduleId, week_pattern: isEdit && existing.weekPattern ? existing.weekPattern : state.ttWeekPattern, day_of_week: dlg.querySelector('#mt-day').value, order: Number(dlg.querySelector('#mt-ord').value) || 1, start: dlg.querySelector('#mt-start').value, end: dlg.querySelector('#mt-end').value, code: dlg.querySelector('#mt-code').value.trim().toUpperCase(), faculty: dlg.querySelector('#mt-fac').value.trim().toUpperCase(), name: dlg.querySelector('#mt-name').value.trim(), room: dlg.querySelector('#mt-room').value.trim(), type: dlg.querySelector('#mt-type').value }); toast('Saved.', 'success'); closeModal(); await loadAdminData(div.id); render(); }
                catch (err) { toast(err.message, 'danger'); }
            };
        }

        function openChangePasswordModal() {
            const user = state.session?.user || {};
            const dlg = openModal(`<h3 class="text-lg font-extrabold mb-3">Update Account</h3><form id="m-pass-form" class="space-y-3"><div><label class="${CLS.lbl}">Username</label><input id="mp-user" value="${esc(user.username || '')}" class="${CLS.inp} font-mono"></div><div><label class="${CLS.lbl}">Current Password</label><input id="mp-cur" type="password" required class="${CLS.inp}"></div><div><label class="${CLS.lbl}">New Password</label><input id="mp-new" type="password" minlength="6" class="${CLS.inp}"></div><div class="flex justify-end gap-2"><button type="button" id="mp-cancel" class="${CLS.btnSec}">Cancel</button><button type="submit" class="${CLS.btnPri}">Save</button></div></form>`);
            dlg.querySelector('#mp-cancel').onclick = closeModal;
            dlg.querySelector('#m-pass-form').onsubmit = async (e) => {
                e.preventDefault();
                try { const r = await apiPost('change_admin_credentials', { new_username: dlg.querySelector('#mp-user').value.trim(), current_password: dlg.querySelector('#mp-cur').value, new_password: dlg.querySelector('#mp-new').value }); if (state.session?.user && r.username) state.session.user.username = r.username; closeModal(); toast('Updated.', 'success'); render(); }
                catch (err) { toast(err.message, 'danger'); }
            };
        }

        async function toggleCancelLecture(lecId, isCanc) {
            try {
                await apiPost(isCanc ? 'restore_lecture' : 'cancel_lecture', { division_id: getActiveDiv().id, timetable_slot_id: Number(lecId), date: state.attDate });
                if (isCanc) state.editingFinalized = true; // a restored lecture has to be marked again
                await loadAttendanceDay(true, state.attScheduleId, lecId);
                toast(isCanc ? 'Lecture restored. Mark its attendance.' : 'Lecture cancelled for this date.', isCanc ? 'success' : 'info');
            } catch (err) { toast(err.message, 'danger'); }
        }
        // One tap changes only that student's row, so marking stays fast with a full class.
        function setMark(stuId, val) {
            const sid = String(stuId), lid = String(state.selectedLectureId); state.workingMarks[lid] = state.workingMarks[lid] || {}; state.workingMarks[lid][sid] = val; state.attDirty = true;
            const row = document.querySelector(`[data-row="${sid}"]`), q = (s) => document.querySelector(s);
            if (row) { row.className = row.className.replace(/border-olive-700\/15 dark:border-sand-300\/15|border-red-600\/40 bg-red-600\/10/, val === 'A' ? 'border-red-600/40 bg-red-600/10' : 'border-olive-700/15 dark:border-sand-300/15'); row.querySelectorAll('.pa-mark-btn').forEach(b => { const on = b.dataset.val === val; b.className = paCls(b.dataset.val, on); b.setAttribute('aria-pressed', on); }); }
            const badge = q(`[data-lecbadge="${lid}"]`), bar = q(`[data-lecbar="${lid}"]`), cnt = q('#att-count'), act = q('#actbar');
            if (badge) badge.textContent = lecBadge(lid); if (bar) bar.innerHTML = lecBar(lid); if (cnt) cnt.innerHTML = attCountText(lid); if (act) { act.outerHTML = renderActbar(); bindActbar(); }
        }
        function setAllMarks(fn) { const lid = String(state.selectedLectureId); state.workingMarks[lid] = {}; state.students.forEach(s => { state.workingMarks[lid][String(s.id)] = fn(String(s.id)); }); state.attDirty = true; render(); }
        function bindActbar() {
            const payload = () => ({ division_id: getActiveDiv().id, schedule_id: state.attScheduleId, date: state.attDate, week_pattern: state.attWeekPattern, marks: state.workingMarks, whole_absent_ids: Array.from(state.workingWholeAbsent), authorized_edit: state.editingFinalized });
            const jump = (id) => { state.selectedLectureId = String(id); render(); window.scrollTo(0, 0); };
            document.getElementById('btn-next-lec')?.addEventListener('click', () => { const n = nextLec(); if (n) jump(n.id); });
            document.getElementById('btn-save-draft')?.addEventListener('click', async () => {
                try { await apiPost('save_attendance_draft', payload()); state.attDirty = false; await loadAdminData(getActiveDiv().id); render(); toast('Draft saved.', 'success'); } catch (err) { toast(err.message, 'danger'); }
            });
            document.getElementById('btn-finish-day')?.addEventListener('click', async () => {
                const lecs = activeLecs(), open = lecs.find(l => lecCount(l.id).left);
                if (!lecs.length) { toast('All lectures of this day are cancelled.', 'warning'); return; }
                if (open) { jump(open.id); toast(`${fullSub(open.code, open.name)}: ${lecCount(open.id).left} students are not marked.`, 'warning'); return; }
                const absent = new Set(); lecs.forEach(l => Object.entries(state.workingMarks[String(l.id)] || {}).forEach(([s, v]) => { if (v === 'A') absent.add(s); }));
                if (!await confirmModal({ title: 'Finish this day?', message: `${fmtDate(state.attDate)}: ${lecs.length} lecture${lecs.length === 1 ? '' : 's'}, ${absent.size} student${absent.size === 1 ? '' : 's'} absent in at least one. You can still edit it later.`, confirmText: 'Finish Day' })) return;
                try { await apiPost('finish_attendance_day', payload()); state.editingFinalized = false; state.attDirty = false; await loadAdminData(getActiveDiv().id); render(); toast('Attendance finished.', 'success'); } catch (err) { toast(err.message, 'danger'); }
            });
        }

        function bindAdminEvents() {
            const toggleTheme = () => { state.darkMode = !state.darkMode; applyTheme(); render(); };
            document.getElementById('adm-theme-btn')?.addEventListener('click', toggleTheme);
            const doLogout = async () => { if (!await canLeaveMarks()) return; try { await apiPost('logout'); } catch (_) {} state.session = null; state.aiChat = []; state.attDirty = false; state.mobileMoreOpen = false; state.loginTab = 'admin'; applyTheme(); render(); };
            document.getElementById('adm-logout-btn')?.addEventListener('click', doLogout);
            document.getElementById('mob-logout-btn')?.addEventListener('click', doLogout);
            document.getElementById('adm-pass-btn')?.addEventListener('click', openChangePasswordModal);
            document.getElementById('weak-fix')?.addEventListener('click', () => openChangePasswordModal());
            document.getElementById('mob-pass-btn')?.addEventListener('click', () => { state.mobileMoreOpen = false; render(); openChangePasswordModal(); });
            document.getElementById('global-div-select')?.addEventListener('change', async (e) => { const id = Number(e.target.value); if (!await canLeaveMarks()) return; state.attScheduleId = 0; state.attWeekPattern = 'W124'; state.ttWeekPattern = 'W124'; state.allOverReport = null; await loadAdminData(id); if (sectionLoaders[state.adminSection]) await sectionLoaders[state.adminSection](); else render(); });
            const go2 = (id, fn) => document.getElementById(id)?.addEventListener('click', fn);
            document.querySelectorAll('.adm-nav-btn').forEach(b => b.addEventListener('click', () => goSection(b.dataset.sec)));
            document.querySelectorAll('[data-policy]').forEach(b => b.addEventListener('click', () => { if (b.dataset.policy === state.policyMode) return; const sw = document.querySelector('.pol'); if (sw) sw.dataset.mode = b.dataset.policy; setPolicyMode(b.dataset.policy); }));
            go2('btn-mark-modular', async () => { const fin = state.attDayData?.dayRecord?.status === 'FINALIZED'; await setPolicyMode('REAL'); if (fin) { state.editingFinalized = true; render(); } });
            document.getElementById('mob-theme-btn')?.addEventListener('click', toggleTheme);
            document.getElementById('mob-more-close')?.addEventListener('click', () => { state.mobileMoreOpen = false; render(); });
            const go = (id, fn) => document.getElementById(id)?.addEventListener('click', fn);
            go('qa-req', () => goSection('requests'));
            // Marking is done lecture by lecture, so an unfinished day opens in Modular.
            const openMarking = async () => { if (isAgg() && state.attDayData?.dayRecord?.status !== 'FINALIZED') await setPolicyMode('REAL'); goSection('attendance'); };
            go('qa-attend', openMarking); go('qa-mark', openMarking); go('qa-tile', openMarking); go('qa-tile-letters', openLettersModal);
            document.querySelectorAll('[data-dlec]').forEach(b => b.addEventListener('click', () => { state.selectedLectureId = b.dataset.dlec; openMarking(); })); go('qa-letters', openLettersModal); go('qa-report', () => goSection('all_over'));
            go('qa-wa', () => { state.waScope = 'DAILY'; state.waDate = state.attDate; state.waSearch = ''; goSection('whatsapp'); });
            go('qa-low', () => { state.pctFilterQuery = '75'; goSection('pct_filter'); });
            go('ao-print', () => printAllOverReport(getActiveDiv()));
            document.querySelectorAll('[data-aosort]').forEach(b => b.addEventListener('click', () => { state.aoSort = b.dataset.aosort; render(); }));
            [['ao-search', 'input', 'aoSearch'], ['ao-below', 'input', 'aoBelow'], ['ao-on', 'change', 'aoOn']].forEach(([id, ev, key]) => document.getElementById(id)?.addEventListener(ev, (e) => { state[key] = e.target.value; render(); }));
            document.getElementById('ao-upto')?.addEventListener('change', (e) => { state.aoUpto = e.target.value; loadAllOverReport(); });
            const goWaDate = (ymd) => { if (!ymd) return; state.waDate = ymd; loadWhatsappTargets(); };
            document.getElementById('wa-date')?.addEventListener('change', (e) => goWaDate(e.target.value));
            document.querySelectorAll('.wa-day-btn').forEach(b => b.addEventListener('click', () => goWaDate(b.dataset.waday)));
            document.querySelectorAll('[data-wastep]').forEach(b => b.addEventListener('click', () => goWaDate(stepDay(state.waDate, Number(b.dataset.wastep)))));
            document.getElementById('wa-month')?.addEventListener('change', (e) => { if (e.target.value) { state.waMonth = e.target.value; loadWhatsappTargets(); } });
            document.getElementById('wa-threshold')?.addEventListener('change', (e) => { const t = parsePercentageThreshold(e.target.value); if (t === null) toast('Enter a number from 0 to 100.', 'warning'); else state.waThreshold = String(t); loadWhatsappTargets(); });
            document.querySelectorAll('[data-wascope]').forEach(b => b.addEventListener('click', () => { state.waScope = b.dataset.wascope; loadWhatsappTargets(); }));
            const waPref = (attr, prop, store) => document.querySelectorAll(`[data-${attr}]`).forEach(b => b.addEventListener('click', () => { state[prop] = b.getAttribute(`data-${attr}`); localStorage.setItem(store, state[prop]); render(); }));
            waPref('wawho', 'waWho', 'atlas_wa_who'); waPref('walangs', 'waLangS', 'atlas_wa_lang_s'); waPref('walangp', 'waLangP', 'atlas_wa_lang_p');
            // Mark after the click finishes, so the link still opens before the list is redrawn.
            document.querySelectorAll('.wa-open').forEach(a => a.addEventListener('click', () => { const s = waOpenedSet(); s.add(a.dataset.wakey); waSaveOpened(s); setTimeout(render, 0); }));
            document.getElementById('wa-skip')?.addEventListener('click', (e) => { state.waSkipped.add(e.currentTarget.dataset.wakey); render(); });
            document.getElementById('wa-reset')?.addEventListener('click', async () => { if (!await confirmModal({ title: 'Start again?', message: 'This clears the opened marks for this list. The same people may get the message twice.', confirmText: 'Start again' })) return; waSaveOpened(new Set()); state.waSkipped = new Set(); render(); });
            document.querySelectorAll('.wa-preview').forEach(b => b.addEventListener('click', () => { const t = state.waTargets.find(x => Number(x.id) === Number(b.dataset.waprev)); if (t) openWaPreviewModal(t); }));
            document.querySelectorAll('.wa-add').forEach(b => b.addEventListener('click', () => { const s = state.students.find(x => Number(x.id) === Number(b.dataset.waadd)); if (s) openStudentModal(s, b.dataset.warole === 'S' ? 'ms-phone' : 'ms-parent'); }));
            document.getElementById('wa-search')?.addEventListener('input', (e) => { state.waSearch = e.target.value; const pos = e.target.selectionStart; render(); const el = document.getElementById('wa-search'); if (el) { el.focus(); el.setSelectionRange(pos, pos); } });
            document.querySelectorAll('.mob-nav-btn').forEach(b => b.addEventListener('click', async () => { const t = b.dataset.mtab; if (t === 'more') { state.mobileMoreOpen = !state.mobileMoreOpen; render(); return; } goSection(t); }));
            document.getElementById('mob-more-backdrop')?.addEventListener('click', (e) => { if (e.target.id === 'mob-more-backdrop') { state.mobileMoreOpen = false; render(); } });
            document.querySelectorAll('.adm-gran-btn').forEach(b => b.addEventListener('click', async () => { state.adminGranularity = b.dataset.agran; await refreshDashboardGraph(); render(); }));
            document.getElementById('cal-prev')?.addEventListener('click', () => { if (state.calMonth === 0) { state.calMonth = 11; state.calYear--; } else state.calMonth--; render(); });
            document.getElementById('cal-next')?.addEventListener('click', () => { if (state.calMonth === 11) { state.calMonth = 0; state.calYear++; } else state.calMonth++; render(); });
            document.querySelectorAll('.cal-day-btn').forEach(b => b.addEventListener('click', () => openAttendanceDate(b.dataset.caldate)));

            document.getElementById('btn-refresh-reqs')?.addEventListener('click', loadAdminRequests);
            document.querySelectorAll('.btn-req-app').forEach(b => b.addEventListener('click', async () => {
                try {
                    await apiPost('resolve_attendance_request', { request_id: Number(b.dataset.reqapp), status: 'APPROVED' });
                    toast('Approved! Attendance & division stats updated.', 'success');
                    await loadAdminData(getActiveDiv().id);
                    await loadAdminRequests();
                } catch (err) { toast(err.message, 'danger'); }
            }));
            document.querySelectorAll('.btn-req-rej').forEach(b => b.addEventListener('click', async () => {
                try { await apiPost('resolve_attendance_request', { request_id: Number(b.dataset.reqrej), status: 'REJECTED' }); toast('Rejected.', 'info'); await loadAdminRequests(); }
                catch (err) { toast(err.message, 'danger'); }
            }));

            document.getElementById('btn-ai-attendance')?.addEventListener('click', openAiAttendanceModal);
            document.getElementById('att-date-picker')?.addEventListener('change', (e) => openAttendanceDate(e.target.value));
            go('att-prev', () => openAttendanceDate(stepDay(state.attDate, -1))); go('att-next', () => openAttendanceDate(stepDay(state.attDate, 1))); go('att-today', () => openAttendanceDate(todayYMD()));
            document.getElementById('att-sched-select')?.addEventListener('change', async (e) => { const id = Number(e.target.value); if (!await canLeaveMarks()) return; state.attScheduleId = id; if (!hasWeek3(id)) state.attWeekPattern = 'W124'; await loadAttendanceDay(true, id); });
            document.getElementById('att-wp-select')?.addEventListener('change', async (e) => { const w = e.target.value; if (!await canLeaveMarks()) return; state.attWeekPattern = w; await loadAttendanceDay(true, state.attScheduleId); });
            document.querySelectorAll('.att-lec-btn').forEach(b => b.addEventListener('click', () => { state.selectedLectureId = b.dataset.lec; render(); }));
            document.querySelectorAll('.recent-day-btn').forEach(b => b.addEventListener('click', () => openAttendanceDate(b.dataset.rdate, Number(b.dataset.rsched) || 0, b.dataset.rwp)));
            go('btn-enable-edit', () => { state.editingFinalized = true; render(); });
            document.querySelectorAll('.pa-mark-btn').forEach(b => b.addEventListener('click', () => setMark(b.dataset.stu, b.dataset.val)));
            go('btn-all-p', () => setAllMarks(() => 'P')); go('btn-all-a', () => setAllMarks(() => 'A'));
            go('btn-copy-lec', (e) => { const from = state.workingMarks[String(e.currentTarget.dataset.from)] || {}; setAllMarks((sid) => from[sid] || ''); });
            go('btn-restore-lec', () => toggleCancelLecture(state.selectedLectureId, true));
            bindActbar();
            document.querySelectorAll('.btn-lec-menu').forEach(b => b.addEventListener('click', () => {
                const lec = (state.attDayData?.lectures || []).find(l => Number(l.id) === Number(b.dataset.lecmenu)); if (!lec) return; const isCanc = isCancelledLec(lec.id);
                const dlg = openModal(`<h3 class="text-base font-extrabold mb-1">${esc(fullSub(lec.code, lec.name))}</h3><p class="text-xs opacity-75 mb-4">${esc(fmtTime(lec.start, lec.end))} • ${esc(lec.faculty)} • ${esc(lec.room)}</p>
                    <div class="space-y-2"><button type="button" id="lm-edit" class="${CLS.btnSec} w-full min-h-[46px]">${ICONS.edit}<span>Edit Lecture</span></button><button type="button" id="lm-cancel" class="${isCanc ? CLS.btnPri : CLS.btnDanger} w-full min-h-[46px]"><span>${isCanc ? 'Restore Lecture' : 'Cancel Lecture (this date only)'}</span></button><p class="text-xs opacity-75">${isCanc ? 'After restoring, mark its attendance again.' : 'The marks of this lecture on this date are removed and it stops counting.'}</p><button type="button" id="lm-close" class="${CLS.btnSec} w-full min-h-[46px]">Close</button></div>`, 'max-w-sm');
                dlg.querySelector('#lm-close').onclick = closeModal;
                dlg.querySelector('#lm-edit').onclick = () => { closeModal(); openTimetableModal(lec); };
                dlg.querySelector('#lm-cancel').onclick = () => { closeModal(); toggleCancelLecture(lec.id, isCanc); };
            }));
            document.getElementById('btn-declare-holiday')?.addEventListener('click', openDeclareHolidayModal);
            document.getElementById('btn-remove-holiday')?.addEventListener('click', async () => {
                if (!await confirmModal({ title: 'Remove Holiday?', message: `Re-open ${fmtDate(state.attDate)}?`, confirmText: 'Remove', danger: true })) return;
                try { await apiPost('remove_holiday', { division_id: getActiveDiv().id, date: state.attDate }); toast('Removed.', 'info'); await loadAdminData(getActiveDiv().id); render(); }
                catch (err) { toast(err.message, 'danger'); }
            });

            const sInp = document.getElementById('stu-search-inp');
            if (sInp) sInp.addEventListener('input', (e) => { state.studentSearch = e.target.value; const pos = e.target.selectionStart; render(); const f = document.getElementById('stu-search-inp'); if (f) { f.focus(); f.setSelectionRange(pos, pos); } });
            document.getElementById('btn-toggle-spw')?.addEventListener('click', () => { state.showStudentPasswords = !state.showStudentPasswords; render(); });
            document.getElementById('btn-open-letters')?.addEventListener('click', openLettersModal);
            document.getElementById('btn-add-stu')?.addEventListener('click', () => openStudentModal(null));
            document.getElementById('btn-csv-import')?.addEventListener('click', openCsvImportModal);
            document.querySelectorAll('.btn-pw-stu').forEach(b => b.addEventListener('click', () => { const s = state.students.find(x => Number(x.id) === Number(b.dataset.pwstu)); if (s) openStudentPasswordModal(s); }));
            document.querySelectorAll('.btn-view-stu').forEach(b => b.addEventListener('click', () => { const s = state.students.find(x => Number(x.id) === Number(b.dataset.vstu)); if (s) openStudentQuickReportModal(s); }));
            document.querySelectorAll('.btn-edit-stu').forEach(b => b.addEventListener('click', () => { const s = state.students.find(x => Number(x.id) === Number(b.dataset.estu)); if (s) openStudentModal(s); }));
            document.querySelectorAll('.btn-del-stu').forEach(b => b.addEventListener('click', async () => {
                const s = state.students.find(x => Number(x.id) === Number(b.dataset.dstu));
                if (!s || !await confirmModal({ title: 'Delete Student?', message: `${s.fullName} and all their attendance will be deleted. This cannot be undone.`, confirmText: 'Delete', danger: true })) return;
                try { await apiPost('delete_student', { id: s.id }); toast('Deleted.', 'info'); await loadAdminData(getActiveDiv().id); render(); }
                catch (err) { toast(err.message, 'danger'); }
            }));

            const pctInp = document.getElementById('pct-filter-inp');
            if (pctInp) pctInp.addEventListener('input', (e) => { state.pctFilterQuery = e.target.value; const pos = e.target.selectionStart; render(); const f = document.getElementById('pct-filter-inp'); if (f) { f.focus(); f.setSelectionRange(pos, pos); } });
            document.getElementById('btn-print-pct-list')?.addEventListener('click', () => { const t = parsePercentageThreshold(state.pctFilterQuery); if (t !== null) printPctFilteredList(getActiveDiv(), t, state.students.filter(s => Number(s.metrics.pct) < t)); });

            document.getElementById('btn-new-schedule')?.addEventListener('click', openCreateScheduleModal);
            document.getElementById('tt-sched-select')?.addEventListener('change', (e) => { state.ttScheduleId = Number(e.target.value); if (!hasWeek3(state.ttScheduleId)) state.ttWeekPattern = 'W124'; render(); });
            document.getElementById('btn-activate-sched')?.addEventListener('click', async () => { try { await apiPost('set_active_schedule', { division_id: getActiveDiv().id, schedule_id: state.ttScheduleId }); state.activeScheduleId = state.ttScheduleId; state.attScheduleId = state.ttScheduleId; toast('Activated.', 'success'); await loadAdminData(getActiveDiv().id); render(); } catch (err) { toast(err.message, 'danger'); } });
            document.querySelectorAll('.tt-wp-btn').forEach(b => b.addEventListener('click', () => { state.ttWeekPattern = b.dataset.twp; render(); }));
            document.getElementById('btn-add-slot')?.addEventListener('click', () => openTimetableModal(null));
            document.getElementById('btn-reset-tt')?.addEventListener('click', async () => { if (!await confirmModal({ title: 'Load the official 6-D timetable?', message: 'The lectures shown here will match the college timetable. Attendance already marked stays safe.', confirmText: 'Load' })) return; try { const r = await apiPost('reset_default_timetable', { division_id: getActiveDiv().id, schedule_id: state.ttScheduleId, week_pattern: state.ttWeekPattern }); toast(r.kept ? `${r.count} lectures loaded. ${r.kept} old lecture(s) stay because attendance is marked with them.` : `${r.count} lectures loaded.`, 'success'); await loadAdminData(getActiveDiv().id); render(); } catch (err) { toast(err.message, 'danger'); } });
            document.querySelectorAll('.btn-edit-slot').forEach(b => b.addEventListener('click', () => { const sl = state.timetable.find(x => Number(x.id) === Number(b.dataset.eslot)); if (sl) openTimetableModal(sl); }));
            document.querySelectorAll('.btn-del-slot').forEach(b => b.addEventListener('click', async () => { const sl = state.timetable.find(x => Number(x.id) === Number(b.dataset.dslot)); if (!sl || !await confirmModal({ title: 'Delete Slot?', message: `${fullSub(sl.code, sl.name)}, ${sl.dayOfWeek}. Attendance already marked for this lecture is deleted for every date and cannot be brought back.`, confirmText: 'Delete', danger: true })) return; try { await apiPost('delete_timetable_slot', { id: sl.id }); toast('Deleted.', 'info'); await loadAdminData(getActiveDiv().id); render(); } catch (err) { toast(err.message, 'danger'); } }));

            document.getElementById('btn-add-div')?.addEventListener('click', () => openDivisionModal(null));
            document.querySelectorAll('.btn-edit-div').forEach(b => b.addEventListener('click', () => { const d = getDivisionsList().find(x => Number(x.id) === Number(b.dataset.ediv)); if (d) openDivisionModal(d); }));
            document.querySelectorAll('.btn-del-div').forEach(b => b.addEventListener('click', async () => { const d = getDivisionsList().find(x => Number(x.id) === Number(b.dataset.ddiv)); if (!d || !await confirmModal({ title: 'Delete Division?', message: `Delete ${d.name}?`, confirmText: 'Delete', danger: true })) return; try { await apiPost('delete_division', { id: d.id }); toast('Deleted.', 'info'); await loadAdminData(); render(); } catch (err) { toast(err.message, 'danger'); } }));
            document.getElementById('btn-refresh-audit')?.addEventListener('click', loadAuditLogs);
        }

        function openStudentChangePasswordModal() {
            const dlg = openModal(`
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-lg font-extrabold flex items-center gap-2">${ICONS.key}<span>Change Password</span></h3>
                    <button type="button" id="scp-close" class="${CLS.btnSec} py-1 px-2.5">Close</button>
                </div>
                <p class="text-xs opacity-75 mb-4">Set a new personal password for your ATLAS student account.</p>
                <form id="scp-form" autocomplete="off" class="space-y-3.5">
                    <div>
                        <label class="${CLS.lbl}" for="scp-1">New Password</label>
                        <div class="relative">
                            <input id="scp-1" type="password" required minlength="4" placeholder="Enter at least 4 characters" class="${CLS.inp} pr-11">
                            <button type="button" id="scp-eye-1" aria-label="Show password" class="absolute right-3 top-1/2 -translate-y-1/2 text-olive-500 dark:text-sand-300/70 cursor-pointer">${ICONS.eye}</button>
                        </div>
                    </div>
                    <div>
                        <label class="${CLS.lbl}" for="scp-2">Confirm New Password</label>
                        <div class="relative">
                            <input id="scp-2" type="password" required minlength="4" placeholder="Re-enter new password" class="${CLS.inp} pr-11">
                            <button type="button" id="scp-eye-2" aria-label="Show password" class="absolute right-3 top-1/2 -translate-y-1/2 text-olive-500 dark:text-sand-300/70 cursor-pointer">${ICONS.eye}</button>
                        </div>
                    </div>
                    <div id="scp-err" class="hidden p-2.5 rounded-xl bg-terra-500/15 border border-terra-500/35 text-xs text-terra-500 font-semibold"></div>
                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" id="scp-cancel" class="${CLS.btnSec}">Cancel</button>
                        <button type="submit" id="scp-submit" class="${CLS.btnPri}">Save Password</button>
                    </div>
                </form>
            `, 'max-w-sm');
            const wireEye = (bId, iId) => dlg.querySelector('#' + bId)?.addEventListener('click', () => {
                const inp = dlg.querySelector('#' + iId);
                if (inp) inp.type = inp.type === 'password' ? 'text' : 'password';
            });
            wireEye('scp-eye-1', 'scp-1');
            wireEye('scp-eye-2', 'scp-2');
            dlg.querySelector('#scp-close').onclick = closeModal;
            dlg.querySelector('#scp-cancel').onclick = closeModal;
            dlg.querySelector('#scp-form').onsubmit = async (e) => {
                e.preventDefault();
                const btn = dlg.querySelector('#scp-submit');
                const p1 = (dlg.querySelector('#scp-1')?.value || '').trim();
                const p2 = (dlg.querySelector('#scp-2')?.value || '').trim();
                const errEl = dlg.querySelector('#scp-err');
                const showErr = (m) => { if (errEl) { errEl.textContent = m; errEl.classList.remove('hidden'); } };
                if (p1.length < 4) { showErr('Password must be at least 4 characters.'); return; }
                if (p1 !== p2) { showErr('Passwords do not match.'); return; }
                if (errEl) errEl.classList.add('hidden');
                if (btn) { btn.disabled = true; btn.textContent = 'Saving...'; }
                try {
                    await apiPost('student_change_password', { new_password: p1 });
                    if (state.session?.user) state.session.user.mustChangePassword = false;
                    closeModal();
                    toast('Password updated successfully!', 'success');
                } catch (err) {
                    showErr(err?.message || 'Unable to update password.');
                    if (btn) { btn.disabled = false; btn.textContent = 'Save Password'; }
                }
            };
        }

        function bindStudentEvents() {
            const toggleTheme = () => { state.darkMode = !state.darkMode; applyTheme(); render(); };
            document.getElementById('stu-change-pass-btn')?.addEventListener('click', openStudentChangePasswordModal);
            const sheet = (open) => { state.mobileMoreOpen = open; render(); };
            document.getElementById('stu-menu')?.addEventListener('click', () => sheet(true));
            document.getElementById('stu-more')?.addEventListener('click', () => sheet(true));
            document.getElementById('stu-sheet-close')?.addEventListener('click', () => sheet(false));
            document.getElementById('stu-sheet')?.addEventListener('click', (e) => { if (e.target.id === 'stu-sheet') sheet(false); });
            document.getElementById('stu-trend-tile')?.addEventListener('click', () => document.getElementById('stu-trend')?.scrollIntoView({ behavior: 'smooth', block: 'start' }));
            document.getElementById('stu-mob-pass')?.addEventListener('click', () => { state.mobileMoreOpen = false; render(); openStudentChangePasswordModal(); });
            document.getElementById('stu-theme-btn')?.addEventListener('click', toggleTheme);
            document.getElementById('stu-mob-theme')?.addEventListener('click', toggleTheme);
            const doLogout = async () => { try { await apiPost('logout'); } catch (_) {} state.session = null; state.planMiss = new Set(); state.planMonth = 0; state.mobileMoreOpen = false; state.stuPortalData = null; state.forceNewPasswordMode = false; state.loginTab = 'student'; applyTheme(); toast('Signed out.', 'info'); render(); };
            document.getElementById('stu-logout-btn')?.addEventListener('click', doLogout);
            document.getElementById('stu-mob-logout')?.addEventListener('click', doLogout);
            document.querySelectorAll('.stu-nav-btn').forEach(b => b.addEventListener('click', () => goSection(b.dataset.ssec)));
            document.querySelectorAll('.sc-btn').forEach(b => b.addEventListener('click', () => { state.stuScope = b.dataset.sc; render(); }));
            document.querySelectorAll('.stu-gran-btn').forEach(b => b.addEventListener('click', async () => { state.stuGranularity = b.dataset.sgran; await loadStudentPortalData(); render(); }));
            document.querySelectorAll('.stu-swp-btn').forEach(b => b.addEventListener('click', () => { state.stuSchedWeekPattern = b.dataset.sswp; render(); }));

            // Student Calendar Month Switcher & Date Selection
            document.getElementById('stu-cal-prev')?.addEventListener('click', () => { if (state.stuCalMonth === 0) { state.stuCalMonth = 11; state.stuCalYear--; } else state.stuCalMonth--; state.stuSelectedCalDate = ''; render(); });
            document.getElementById('stu-cal-next')?.addEventListener('click', () => { if (state.stuCalMonth === 11) { state.stuCalMonth = 0; state.stuCalYear++; } else state.stuCalMonth++; state.stuSelectedCalDate = ''; render(); });
            document.getElementById('stu-cal-today')?.addEventListener('click', () => { const n = new Date(); state.stuCalYear = n.getFullYear(); state.stuCalMonth = n.getMonth(); state.stuSelectedCalDate = todayYMD(); render(); });
            document.querySelectorAll('.stu-cal-day').forEach(b => b.addEventListener('click', () => { state.stuSelectedCalDate = b.dataset.scald; render(); }));
            document.querySelectorAll('[data-stripday]').forEach(b => b.addEventListener('click', () => { const d = parseYMD(b.dataset.stripday); state.stuCalYear = d.getFullYear(); state.stuCalMonth = d.getMonth(); state.stuSelectedCalDate = b.dataset.stripday; goSection('calendar'); }));
            document.querySelectorAll('.stu-jump-month').forEach(b => b.addEventListener('click', () => {
                const [yy, mm] = String(b.dataset.jumpm || '').split('-').map(Number);
                if (yy && mm) { state.stuCalYear = yy; state.stuCalMonth = mm - 1; state.stuSelectedCalDate = ''; state.stuSection = 'calendar'; render(); }
            }));

            document.getElementById('stu-req-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const date = document.getElementById('req-date').value, reason = document.getElementById('req-reason').value.trim();
                if (!date || !reason) return;
                try {
                    await apiPost('submit_attendance_request', { attendance_date: date, reason });
                    toast('Request submitted to CR/Mentor!', 'success');
                    await loadStudentPortalData(); render();
                } catch (err) { toast(err.message, 'danger'); }
            });

            // Live Plain-Language Simulator Updates
            const updateSim = () => {
                const m = state.stuPortalData?.metrics; if (!m) return;
                const t = m.total + state.simAttend + state.simMiss, p = m.present + state.simAttend;
                const pct = t > 0 ? Number(((p / t) * 100).toFixed(1)) : 0;
                const safe = pct >= 75;
                const need = Math.max(0, 3 * t - 4 * p);

                const a = document.getElementById('sim-att-val'), ms = document.getElementById('sim-miss-val');
                const rp = document.getElementById('sim-result-pct'), badge = document.getElementById('sim-status-badge');
                const card = document.getElementById('sim-after-card'), vBox = document.getElementById('sim-verdict-box');

                if (a) a.textContent = `+${state.simAttend}`;
                if (ms) ms.textContent = `+${state.simMiss}`;
                if (rp) rp.textContent = `${pct.toFixed(1)}%`;
                if (badge) { badge.className = `inline-block mx-auto mt-1.5 px-3 py-0.5 rounded-full text-[11.5px] font-extrabold text-white ${safe ? 'bg-emerald-600' : 'bg-red-600'}`; badge.textContent = safe ? 'SAFE (≥ 75%)' : 'BELOW 75%'; }
                if (card) card.className = `p-4 rounded-2xl border-2 text-center flex flex-col justify-center transition-colors ${safe ? 'bg-emerald-600/15 border-emerald-600 text-emerald-800 dark:text-emerald-200' : 'bg-red-600/15 border-red-600 text-red-800 dark:text-red-200'}`;
                if (vBox) {
                    vBox.className = `p-4 rounded-2xl text-xs sm:text-sm font-bold text-center transition-colors ${safe ? 'bg-emerald-600/15 text-emerald-800 dark:text-emerald-200 border border-emerald-600/30' : 'bg-red-600/15 text-red-800 dark:text-red-200 border border-red-600/30'}`;
                    vBox.textContent = t === 0 ? 'No attendance recorded yet.' : safe ? `You are SAFE! Your attendance moves from ${m.pct.toFixed(1)}% to ${pct.toFixed(1)}% (Above 75%).` : `Still BELOW 75%. You need ${need} more present day(s) to reach the safe zone.`;
                }
            };
            document.querySelectorAll('[data-pm]').forEach(b => b.addEventListener('click', () => { state.planMonth = Number(b.dataset.pm); render(); }));
            document.querySelectorAll('[data-pday]').forEach(b => b.addEventListener('click', () => { const d = b.dataset.pday; state.planMiss.has(d) ? state.planMiss.delete(d) : state.planMiss.add(d); render(); document.querySelector(`[data-pday="${d}"]`)?.focus({ preventScroll: true }); }));
            document.getElementById('sim-att-range')?.addEventListener('input', (e) => { state.simAttend = Number(e.target.value) || 0; updateSim(); });
            document.getElementById('sim-miss-range')?.addEventListener('input', (e) => { state.simMiss = Number(e.target.value) || 0; updateSim(); });
            document.querySelectorAll('.sim-preset-btn').forEach(b => b.addEventListener('click', () => {
                const [att, miss] = String(b.dataset.simpreset || '0,0').split(',').map(Number);
                state.simAttend = att || 0; state.simMiss = miss || 0;
                const ra = document.getElementById('sim-att-range'), rm = document.getElementById('sim-miss-range');
                if (ra) ra.value = String(state.simAttend);
                if (rm) rm.value = String(state.simMiss);
                updateSim();
            }));
        }

        function render() {
            const root = document.getElementById('app'); if (!root) return;
            // Animate only when a new screen is entered (login, first-time password, admin, student).
            const screen = state.loading ? 'loading' : !state.session ? 'login' : state.session.role === 'student' && state.forceNewPasswordMode ? 'set-password' : state.session.role;
            isEntering = screen !== lastScreen; lastScreen = screen;
            root.classList.toggle('is-entering', isEntering);
            const act = document.activeElement, keepId = act && root.contains(act) ? act.id : '', sel = keepId && act.tagName === 'INPUT' && ['text', 'search'].includes(act.type) ? [act.selectionStart, act.selectionEnd] : null;
            const scrolls = {}; root.querySelectorAll('[data-keep]').forEach(el => { scrolls[el.dataset.keep] = el.scrollLeft; });
            drawScreen(root);
            root.querySelectorAll('[data-keep]').forEach(el => { if (scrolls[el.dataset.keep]) el.scrollLeft = scrolls[el.dataset.keep]; });
            if (keepId) { const el = document.getElementById(keepId); if (el) { el.focus({ preventScroll: true }); if (sel) try { el.setSelectionRange(...sel); } catch (_) {} } }
        }
        function drawScreen(root) {
            if (state.loading) {
                root.innerHTML = `<div class="min-h-screen flex flex-col items-center justify-center p-6 text-center"><div class="w-14 h-14 rounded-2xl bg-olive-700 p-2.5 shadow-lg animate-pulse">${ATLAS_SVG('#F1E9D2')}</div><div class="mt-4 text-sm font-bold font-mono text-olive-700 dark:text-sand-300">Initializing ATLAS...</div></div>`;
                return;
            }
            if (!state.session) { root.innerHTML = renderLoginScreen(); bindLoginEvents(); return; }
            if (state.session.role === 'student' && state.forceNewPasswordMode) {
                root.innerHTML = renderForceNewPasswordScreen(); bindForceNewPasswordEvents(); return;
            }
            if (state.session.role === 'admin') {
                root.innerHTML = renderAdminPortal(); bindAdminEvents();
                if (state.adminSection === 'dashboard' && state.dashboardSeries.length > 0) renderOverallChart(state.dashboardSeries, state.adminGranularity);
                animateCounters();
                return;
            }
            if (state.session.role === 'student') {
                root.innerHTML = renderStudentPortal(); bindStudentEvents();
                if (state.stuSection === 'overview' && state.stuPortalData?.series?.length > 0) {
                    renderOverallChart(state.stuPortalData.series, state.stuGranularity);
                }
                animateCounters();
            }
        }

        window.addEventListener('DOMContentLoaded', () => {
            applyTheme();
            bootApp();
        });
    })();
    </script>
</body>
</html>
