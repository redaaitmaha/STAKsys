<!doctype html>
<html lang="en" data-force-theme="light" class="light">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="STAK — Minimalist CRM for Freelancers & Small Teams" />
    <meta
      name="description"
      content="STAK is a minimalist CRM for freelancers, studios, and small teams. Clients, projects, tasks, invoices and payments in one clean interface. Free while in beta."
    />
    <meta
      name="keywords"
      content="CRM, freelancer CRM, small team CRM, invoicing, deadline calendar, project management, STAK"
    />
    <meta name="author" content="STAK" />
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large" />
    <meta name="googlebot" content="index, follow" />
    <meta name="language" content="English" />
    <link rel="canonical" href="https://stak.app/" />

    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://stak.app/" />
    <meta property="og:title" content="STAK — Minimalist CRM for Freelancers & Small Teams" />
    <meta
      property="og:description"
      content="People, projects, tasks, and money — nothing more. STAK is a minimalist CRM that stays out of your way."
    />
    <meta property="og:site_name" content="STAK" />
    <meta property="og:locale" content="en_US" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="STAK — Minimalist CRM for Freelancers & Small Teams" />
    <meta
      name="twitter:description"
      content="People, projects, tasks, and money — nothing more. Free while in beta."
    />

    <meta name="theme-color" content="#e85416" />
    <meta name="mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-title" content="STAK" />
    <meta name="application-name" content="STAK" />

    <link rel="icon" type="image/svg+xml" href="{{ asset(config('logos.icon_color')) }}" />
    <link rel="apple-touch-icon" href="{{ asset(config('logos.icon_color')) }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap"
      rel="stylesheet"
    />

    <title>STAK — Minimalist CRM for Freelancers &amp; Small Teams</title>

    <link rel="stylesheet" href="./assets/main.css" />
    <style>
      :root {
        --color-primary: #e85416;
        --color-primary-hover: #cf470d;
        --stak-orange: #e85416;
        --stak-orange-deep: #cf470d;
        --stak-orange-soft: rgba(232, 84, 22, 0.09);
        --stak-line: #e4e4e7;
        --stak-ink: #18181b;
        --stak-ink-muted: #52525b;
        --stak-surface: #fff;
      }

      html { scroll-behavior: smooth; }
      body { font-family: 'Inter Tight', system-ui, -apple-system, sans-serif; }

      /* ============================================================
         Section rhythm
         ============================================================ */
      main > section { scroll-margin-top: 120px; }
      .stak-section { padding-top: 4rem; padding-bottom: 4rem; }
      @media (min-width: 1024px) {
        .stak-section { padding-top: 6.5rem; padding-bottom: 6.5rem; }
      }

      .stak-head { text-align: center; max-width: 720px; margin-inline: auto; margin-bottom: 3rem; }
      @media (min-width: 1024px) { .stak-head { margin-bottom: 4.5rem; } }
      .stak-head h2 { margin-top: 1.25rem; }
      .stak-head p { margin-top: 1rem; color: var(--stak-ink-muted); }

      .badge.badge-white-v2 {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.12em;
        line-height: 1;
        border-color: var(--color-primary) !important;
        color: var(--color-primary) !important;
      }
      section h2 { font-weight: 600; letter-spacing: -0.02em; }

      /* ============================================================
         Buttons
         ============================================================ */
      .btn-primary-v2 { background: #e85416 !important; border-color: #e85416 !important; color: #fff !important; }
      .btn-primary-v2:hover { background: #cf470d !important; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(232,84,22,0.3); }
      .btn-gray-v2 { background: #f4f4f5 !important; color: #18181b !important; border-color: #e4e4e7 !important; }
      .btn-gray-v2:hover { background: #e4e4e7 !important; transform: translateY(-1px); }
      .btn-secondary-v2 { background: transparent !important; color: #18181b !important; border-color: #e4e4e7 !important; }
      .btn-secondary-v2:hover { background: #f4f4f5 !important; }
      .btn-xl-v2, .btn-md-v2 { transition: all .25s ease-out !important; }
      .btn-xl-v2:active, .btn-md-v2:active { transform: scale(0.97) !important; }

      .bg-primary { background: #e85416 !important; }
      .text-primary { color: #e85416 !important; }
      .border-primary { border-color: #e85416 !important; }
      .hover\:border-primary-400:hover { border-color: #e85416 !important; }
      img.brightness-0.invert { filter: brightness(0) invert(1) !important; }

      /* ============================================================
         Accessibility — focus
         ============================================================ */
      a:focus-visible, button:focus-visible, summary:focus-visible,
      .nav-hamburger:focus-visible, .footer-social-link:focus-visible {
        outline: 2px solid #e85416 !important;
        outline-offset: 3px;
        border-radius: 9999px;
      }
      input:focus-visible, select:focus-visible, textarea:focus-visible {
        outline: 2px solid #e85416 !important;
        outline-offset: 2px;
      }

      header nav a, .top-nav a, .close-top-nav,
      .mobile-menu-toggle, .footer-link-v2 {
        transition: color .25s ease-out, background-color .25s ease-out,
                    border-color .25s ease-out, transform .25s ease-out, box-shadow .25s ease-out;
      }

      /* ============================================================
         Hero
         ============================================================ */
      .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 30px;
        padding: 0 14px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
        color: var(--stak-ink-muted);
        background: #fff;
        border: 1px solid var(--stak-line);
        box-shadow: 0 1px 2px rgba(16,24,40,.05), 0 8px 20px -8px rgba(16,24,40,.12);
        margin-bottom: 1.25rem;
      }
      .hero-badge-dot {
        width: 7px; height: 7px; border-radius: 9999px; background: #e85416; flex-shrink: 0;
        box-shadow: 0 0 0 3px rgba(232,84,22,.14);
      }
      .hero-split {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 3rem;
        text-align: center;
      }
      @media (min-width: 1024px) { .hero-split { gap: 4rem; } }
      .hero-copy { max-width: 780px; margin-inline: auto; }
      .hero-copy h1 { max-width: 680px; margin-inline: auto; }
      .hero-copy p { max-width: 560px; margin-inline: auto; }
      .hero-cta-row {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: center;
        gap: 1rem; margin-top: 1.75rem;
      }

      /* hero trust row */
      .hero-avatars { display: flex; align-items: center; gap: 1rem; justify-content: center; }
      .hero-avatar {
        width: 40px; height: 40px; border-radius: 9999px; flex-shrink: 0;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 600; color: #fff;
        border: 2px solid #fff;
        box-shadow: 0 2px 8px rgba(16,24,40,.14);
      }
      .hero-avatar + .hero-avatar { margin-left: -14px; }
      .hero-avatar--a { background: #e85416; }
      .hero-avatar--b { background: #2563eb; }
      .hero-avatar--c { background: #7c3aed; }
      .hero-avatar--d { background: #0d9488; }
      .hero-avatar--more { background: #18181b; font-size: 11px; }

      /* ============================================================
         Product stage — layered panels
         ============================================================ */
      .hero-stage {
        position: relative;
        width: 100%;
        max-width: 980px;
        margin-inline: auto;
        padding: 2.5rem 0 3rem;
      }
      @media (min-width: 1024px) { .hero-stage { padding: 3.5rem 1.5rem 4rem; } }

      .hero-calendar {
        position: relative; z-index: 1;
        width: 100%; max-width: 720px; margin-inline: auto;
        border-radius: 1.5rem;
        background: #fff;
        border: 1px solid var(--stak-line);
        padding: 6px;
        box-shadow:
          0 1px 2px rgba(16,24,40,.06),
          0 12px 24px -8px rgba(16,24,40,.12),
          0 28px 64px -16px rgba(16,24,40,.18);
      }
      .hero-calendar-inner {
        border-radius: calc(1.5rem - 6px);
        border: 1px solid #f4f4f5;
        overflow: hidden;
      }

      .hero-float {
        position: absolute; z-index: 2;
        background: #fff;
        border: 1px solid var(--stak-line);
        border-radius: 1rem;
        box-shadow:
          0 1px 2px rgba(16,24,40,.06),
          0 8px 16px -6px rgba(16,24,40,.12),
          0 24px 48px -16px rgba(16,24,40,.18);
        transition: transform .3s ease-out, box-shadow .3s ease-out;
      }
      .hero-float:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 40px -20px rgba(16,24,40,.22);
      }
      .hero-invoice-card { top: -1.25rem; right: -0.75rem; width: 300px; }
      @media (min-width: 1280px) { .hero-invoice-card { right: -1rem; width: 320px; } }
      .hero-sync-card { bottom: 0; left: -0.75rem; width: 270px; }
      @media (min-width: 1280px) { .hero-sync-card { left: -1rem; width: 290px; } }
      @media (max-width: 1023px) {
        .hero-invoice-card { right: -0.25rem; }
        .hero-sync-card { left: -0.25rem; }
      }
      @media (max-width: 767px) {
        .hero-invoice-card, .hero-sync-card {
          position: static; width: 100%; max-width: 360px;
          margin-inline: auto; margin-top: -1rem;
        }
        .hero-stage { padding-bottom: 1rem; display: flex; flex-direction: column; }
      }

      /* invoice maker card */
      .invm { padding: 14px; }
      .invm-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
      .invm-title { font-size: 12.5px; font-weight: 600; color: #3f3f46; }
      .invm-client { font-size: 11px; color: #71717a; }
      .invm-row { display: flex; justify-content: space-between; font-size: 11.5px; color: #3f3f46; }
      .invm-row + .invm-row { margin-top: 4px; }
      .invm-sub { color: #71717a; }
      .invm-total { border-top: 1px dashed var(--stak-line); margin-top: 8px; padding-top: 8px; font-weight: 700; }
      .invm-tax { display: flex; justify-content: flex-end; font-size: 11px; color: #71717a; margin-top: 5px; gap: 10px; }
      .invm-send { margin-top: 10px; }
      .invm-send a {
        display: flex; align-items: center; justify-content: center;
        height: 30px; border-radius: 9999px;
        background: #e85416; color: #fff;
        font-size: 12px; font-weight: 600; gap: 6px;
        transition: background .25s ease-out, transform .25s ease-out;
      }
      .invm-send a:hover { background: #cf470d; }
      .invm-send a:active { transform: scale(.97); }

      /* sync card */
      .sync-card { padding: 14px; }
      .sync-head { display: flex; align-items: center; gap: 10px; }
      .sync-ico {
        display: inline-flex; align-items: center; justify-content: center;
        width: 30px; height: 30px; border-radius: 10px; flex-shrink: 0;
        background: var(--stak-orange-soft); color: #e85416;
      }
      .sync-ico svg { width: 15px; height: 15px; }
      .sync-text { font-size: 12px; font-weight: 600; color: #3f3f46; line-height: 1.4; }
      .sync-meta { font-size: 10.5px; color: #a1a1aa; margin-top: 3px; }

      /* mini calendar */
      .mini-cal-title { font-size: 13px; font-weight: 600; color: #3f3f46; }
      .mini-cal-nav { display: flex; gap: 4px; }
      .mini-cal-nav button {
        display: inline-flex; align-items: center; justify-content: center;
        width: 26px; height: 26px; border-radius: 9999px;
        border: 1px solid var(--stak-line); background: #fafafa;
        cursor: pointer; color: #71717a; transition: all .2s ease-out;
      }
      .mini-cal-nav button:hover { border-color: #e85416; color: #e85416; }
      .mini-cal-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); padding: 0 8px 2px; }
      .mini-cal-dow {
        font-size: 9px; font-weight: 600; text-transform: uppercase;
        letter-spacing: .08em; color: #a1a1aa; text-align: center; padding: 4px 0 6px;
      }
      .mini-cal-cell {
        position: relative; display: flex; flex-direction: column; align-items: center; gap: 3px;
        padding: 4px 2px 7px; border: 0; background: transparent; border-radius: 10px;
      }
      .mini-cal-num { font-size: 11.5px; line-height: 21px; width: 21px; height: 21px; border-radius: 9999px; color: #3f3f46; }
      .mini-cal-cell.is-out .mini-cal-num { color: #d4d4d8; }
      .mini-cal-cell.is-today .mini-cal-num { background: #e85416; color: #fff; font-weight: 600; }
      .mini-cal-dots { display: flex; align-items: center; gap: 3px; min-height: 5px; }
      .mini-cal-dot { width: 5px; height: 5px; border-radius: 9999px; }
      .mini-cal-over { font-size: 8.5px; font-weight: 600; color: #a1a1aa; }

      /* ============================================================
         Pillars — tabbed section
         ============================================================ */
      .stak-tabbar { border-bottom: 1px solid var(--stak-line); }
      .stak-tab {
        position: relative; padding: 14px 22px; font-size: 15px; font-weight: 500;
        color: rgba(82,82,91,.7); cursor: pointer; background: none; border: 0;
        transition: color .25s ease-out;
      }
      .stak-tab:hover { color: var(--stak-ink); }
      .stak-tab[aria-selected='true'] { color: var(--stak-orange); }
      .stak-tab-underline {
        position: absolute; bottom: -1px; height: 2px; background: #e85416;
        transition: left .3s ease, width .3s ease;
      }
      #features { scroll-margin-top: 120px; }
      @media (min-width: 1024px) {
        .stak-pillars-pin { position: relative; }
        .stak-pillars-pin > .stak-pillars-sticky {
          position: sticky;
          top: 0;
          min-height: 100vh;
          display: flex;
          flex-direction: column;
          justify-content: center;
        }
      }
      .stak-pillar-list { display: grid; gap: 1.25rem; margin: 0; padding: 0; list-style: none; }
      .stak-pillar-item { display: flex; gap: 1rem; align-items: flex-start; }
      .stak-pillar-ico {
        flex-shrink: 0; width: 36px; height: 36px; border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--stak-orange-soft); color: #e85416;
      }
      .stak-panel { display: none; }
      .stak-panel.is-active { display: block; animation: stak-panel-in .35s ease-out both; }
      @keyframes stak-panel-in {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: none; }
      }
      @media (max-width: 1023.98px) {
        .stak-panel,
        .stak-panel.is-active { display: block; animation: none; }
        .stak-panel ~ .stak-panel { margin-top: 3.5rem; }
      }
      @media (min-width: 1024px) {
        .stak-inv-pin { position: relative; }
        .stak-inv-pin > .stak-inv-sticky {
          position: sticky;
          top: 0;
          min-height: 100vh;
          display: flex;
          flex-direction: column;
          justify-content: center;
        }
      }

      /* ============================================================
         Logo / trust marquee
         ============================================================ */
      .stak-marquee { position: relative; overflow: hidden; }
      .stak-marquee::before,
      .stak-marquee::after {
        content: ''; position: absolute; top: 0; bottom: 0; width: 18%;
        z-index: 2; pointer-events: none;
      }
      .stak-marquee::before { left: 0; background: linear-gradient(to right, #fafafa, transparent); }
      .stak-marquee::after { right: 0; background: linear-gradient(to left, #fafafa, transparent); }
      .stak-marquee-track {
        display: flex; align-items: center; gap: 3.5rem; width: max-content;
        animation: stak-marquee-scroll 32s linear infinite;
      }
      .stak-marquee:hover .stak-marquee-track { animation-play-state: paused; }
      @keyframes stak-marquee-scroll {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
      }
      .stak-marquee-item {
        font-size: 15px; font-weight: 600; letter-spacing: -0.01em;
        color: #a1a1aa; white-space: nowrap;
      }

      /* ============================================================
         Dark "how it works" band
         ============================================================ */
      .stak-band {
        position: relative;
        border-radius: 2rem;
        background: #18181b;
        padding: 4rem 1.75rem;
        overflow: hidden;
        isolation: isolate;
      }
      @media (min-width: 1024px) { .stak-band { padding: 7rem 3rem; } }
      .stak-band::before {
        content: ''; position: absolute; inset: -30%; z-index: -1; pointer-events: none;
        background:
          radial-gradient(28% 38% at 18% 22%, rgba(232,84,22,.42), transparent 62%),
          radial-gradient(24% 32% at 82% 26%, rgba(232,84,22,.30), transparent 60%),
          radial-gradient(32% 40% at 50% 88%, rgba(232,84,22,.24), transparent 64%);
        filter: blur(60px);
      }
      .stak-band__badge {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 11px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase;
        color: #fbbf24; background: rgba(255,255,255,.07);
        border: 1px solid rgba(255,255,255,.12);
        padding: .35rem .8rem; border-radius: 9999px;
      }
      .stak-band-step-num {
        display: inline-flex; align-items: center; justify-content: center;
        width: 48px; height: 48px; border-radius: 9999px;
        font-size: 15px; font-weight: 700;
        color: #fff; background: rgba(232,84,22,.18);
        border: 1px solid rgba(232,84,22,.45);
      }

      /* ============================================================
         Feature cards
         ============================================================ */
      .stak-features > div {
        transition: transform .25s ease-out, box-shadow .25s ease-out, border-color .25s ease-out;
        border-radius: 16px;
      }
      .stak-features > div:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 8px -2px rgba(16,24,40,.06), 0 12px 28px -8px rgba(16,24,40,.1);
        border-color: rgba(232, 84, 22, 0.35);
      }
      .stak-features .feature-icon-chip {
        background: var(--stak-orange-soft);
        border: 1px solid rgba(232, 84, 22, 0.16);
        color: #e85416;
        border-radius: 12px;
      }
      .stak-features .feature-icon-chip svg { color: #e85416 !important; }

      /* ============================================================
         Calendar showcase — illustrative month mockup
         ============================================================ */
      .inv-bullet { display: flex; gap: 10px; align-items: flex-start; }
      .inv-bullet-dot { width: 8px; height: 8px; border-radius: 9999px; background: #e85416; margin-top: 6px; flex-shrink: 0; }

      .stak-cal-dow {
        text-align: center;
        padding-bottom: 4px;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: rgba(82, 82, 91, .5);
      }

      .stak-cal-frame {
        border-radius: 20px;
        padding: 12px;
      }
      .stak-cal-surface {
        border-radius: 20px;
        padding: 16px;
      }
      .stak-cal-layout { display: grid; gap: 1.5rem; }
      .stak-cal-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 6px;
      }
      .stak-cal-headrow {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
      }
      .stak-cal-head { display: flex; align-items: center; gap: 12px; }
      .stak-cal-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        flex-shrink: 0;
      }
      .stak-cal-caption {
        font-size: 11px;
        line-height: 1.4;
        padding: 6px 12px;
      }
      .stak-cal-legend {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px 16px;
        margin-top: 20px;
        padding-top: 16px;
        font-size: 11px;
      }
      .stak-cal-legend-item { display: inline-flex; align-items: center; gap: 6px; }
      .stak-cal-railcard {
        border-radius: 20px;
        padding: 24px;
      }
      .stak-cal-cards {
        display: grid;
        gap: 1.5rem;
        margin-top: 1.5rem;
      }
      .stak-cal-card {
        border-radius: 20px;
        padding: 24px;
      }
      .stak-cal-card:hover { border-color: rgba(232, 84, 22, .4); }
      .stak-cal-railcard h3,
      .stak-cal-card h3 { margin-bottom: 6px; }

      .stak-cal-sub { color: rgba(82, 82, 91, .65); }
      .stak-cal-sub--soft { color: rgba(82, 82, 91, .7); }
      .stak-cal-sub--faint { color: rgba(82, 82, 91, .55); }
      .stak-cal-chip { background: rgba(232, 84, 22, .1); }

      @media (min-width: 640px) {
        .stak-cal-frame { padding: 20px; }
        .stak-cal-surface { padding: 24px; }
      }
      @media (min-width: 768px) {
        .stak-cal-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      }
      @media (min-width: 1024px) {
        .stak-cal-frame { padding: 24px; }
        .stak-cal-layout { grid-template-columns: 1.6fr 1fr; align-items: center; }
      }
      @media (min-width: 1280px) {
        .stak-cal-cards { grid-template-columns: repeat(3, minmax(0, 1fr)); }
      }
      @media (max-width: 640px) {
        .stak-cal-surface { padding: 12px; }
        .stak-cal-railcard { padding: 18px; }
        .stak-cal-card { padding: 18px; }
        .stak-cal-icon { width: 36px; height: 36px; }
      }

      .stak-cal-cell {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        gap: 6px;
        min-height: 68px;
        padding: 10px 4px;
        border: 1px solid var(--stak-line);
        border-radius: 12px;
        background: #fff;
        transition: border-color .3s ease-out, box-shadow .3s ease-out;
      }
      .stak-cal-cell:hover { border-color: rgba(232, 84, 22, .45); }

      .stak-cal-cell--muted { border-color: transparent; background: transparent; }
      .stak-cal-cell--muted:hover { border-color: transparent; }

      .stak-cal-cell--today {
        border-color: var(--stak-orange);
        background: var(--stak-orange-soft);
        box-shadow: inset 0 0 0 1px rgba(232, 84, 22, .22);
      }

      .stak-cal-cell__num { font-size: 12px; line-height: 1; font-weight: 500; color: var(--stak-ink); }
      .stak-cal-cell--muted .stak-cal-cell__num { color: rgba(82, 82, 91, .28); }

      .stak-cal-cell__num--today {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        border-radius: 9999px;
        background: var(--stak-orange);
        color: #fff;
        font-weight: 600;
      }

      .stak-cal-dots { display: flex; align-items: center; gap: 4px; }
      .stak-cal-dot, .stak-cal-legend-dot { border-radius: 9999px; }
      .stak-cal-dot { width: 6px; height: 6px; }
      .stak-cal-legend-dot { width: 8px; height: 8px; }

      @media (max-width: 640px) {
        .stak-cal-cell { min-height: 54px; padding: 6px 2px; gap: 4px; }
        .stak-cal-cell__num { font-size: 11px; }
      }

      /* ============================================================
         Invoice automation flow
         ============================================================ */
      .inv-flow-step {
        display: flex; gap: 12px; padding: 12px; border-radius: 12px;
        border: 1px solid transparent;
        transition: border-color .3s ease-out, background-color .3s ease-out;
      }
      .inv-flow-step + .inv-flow-step { margin-top: 6px; }
      .inv-flow-step.is-active { border-color: rgba(232,84,22,.28); background: rgba(232,84,22,.035); }
      .inv-flow-badge {
        display: flex; align-items: center; justify-content: center;
        width: 26px; height: 26px; border-radius: 9999px;
        font-size: 10px; font-weight: 700;
        background: #f4f4f5; color: #71717a; flex-shrink: 0;
        transition: background-color .3s ease-out, color .3s ease-out;
      }
      .inv-flow-step.is-active .inv-flow-badge { background: #e85416; color: #fff; }
      .inv-flow-label { font-size: 12px; font-weight: 600; color: #3f3f46; }
      .inv-check {
        width: 16px; height: 16px; border-radius: 5px;
        border: 1.5px solid #d4d4d8;
        display: inline-flex; align-items: center; justify-content: center;
        transition: all .25s ease-out; flex-shrink: 0;
      }
      .inv-check.is-done { background: #e85416; border-color: #e85416; }
      .inv-check svg { opacity: 0; transform: scale(.5); transition: all .25s ease-out; }
      .inv-check.is-done svg { opacity: 1; transform: scale(1); }
      .mini-inv-task { display: flex; align-items: center; gap: 8px; font-size: 11.5px; color: #3f3f46; }
      .inv-line-row {
        display: flex; justify-content: space-between; font-size: 12px; color: #3f3f46;
        opacity: 0; transform: translateY(4px);
        transition: opacity .35s ease-out, transform .35s ease-out;
      }
      .inv-line-row.is-shown { opacity: 1; transform: none; }
      .inv-line-total {
        border-top: 1px dashed var(--stak-line);
        padding-top: 8px; margin-top: 8px; font-weight: 700;
      }
      .inv-status-pill {
        font-size: 10px; font-weight: 700; letter-spacing: .03em;
        padding: 3px 10px; border-radius: 9999px;
        background: #f4f4f5; color: #71717a;
        transition: background-color .3s ease-out, color .3s ease-out;
      }
      .inv-status-pill.is-ready { background: rgba(232,84,22,.1); color: #e85416; }
      .inv-status-pill.is-sent { background: rgba(16,185,129,.12); color: #059669; }

      /* ============================================================
         Testimonials
         ============================================================ */
      .stak-testimonials > div { transition: transform .25s ease-out, box-shadow .25s ease-out; }
      .stak-testimonials > div:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.06); }
      .stak-testimonials > div.stak-quote-featured {
        background: rgba(232, 84, 22, 0.04);
        border-color: rgba(232, 84, 22, 0.22);
      }
      .testimonial-avatar {
        width: 36px; height: 36px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 600; color: #fff; flex-shrink: 0;
        border: 2px solid rgba(255,255,255,.6);
        box-shadow: 0 2px 6px rgba(16,24,40,.12);
      }
      .testimonial-avatar.t-orange { background: #e85416; }
      .testimonial-avatar.t-blue   { background: #2563eb; }
      .testimonial-avatar.t-violet { background: #7c3aed; }
      .testimonial-avatar.t-teal   { background: #0d9488; }

      /* ============================================================
         Pricing
         ============================================================ */
      .pricing-featured {
        border-color: #e85416 !important;
        box-shadow: 0 0 0 4px rgba(232,84,22,0.08), 0 8px 24px rgba(0,0,0,0.06) !important;
      }
      @media (min-width: 1024px) {
        .pricing-featured { transform: scale(1.04); z-index: 10; }
        .stak-pricing { align-items: stretch; padding-block: 1rem; }
      }
      .pricing-featured .btn-primary-v2 { box-shadow: 0 4px 12px rgba(232,84,22,0.3) !important; }
      .stak-pricing > div { transition: transform .25s ease-out, box-shadow .25s ease-out; }

      /* ============================================================
         FAQ
         ============================================================ */
      .faq-summary {
        transition: background .2s ease-out, color .2s ease-out;
        border-radius: 12px; padding: 20px 24px; list-style: none;
      }
      .faq-summary:hover { background: #f4f4f5; }
      .faq-summary::-webkit-details-marker { display: none; }
      .faq-summary .faq-icon {
        transition: transform .25s ease-out, background-color .25s ease-out,
                    color .25s ease-out, border-color .25s ease-out;
      }
      .faq-summary svg { transition: transform .25s ease-out; }
      details[open] > .faq-summary { background: #fff; color: #e85416; }
      details[open] > .faq-summary .faq-icon { background: #e85416; color: #fff; border-color: #e85416; }
      details[open] > .faq-summary .faq-icon svg { transform: rotate(45deg); }
      .faq-content {
        display: grid; grid-template-rows: 0fr;
        transition: grid-template-rows .3s cubic-bezier(.2,.8,.2,1);
      }
      .faq-content > div { overflow: hidden; }
      details[open] .faq-content { grid-template-rows: 1fr; }

      /* ============================================================
         Final CTA
         ============================================================ */
      .cta-final {
        background:
          radial-gradient(ellipse 60% 80% at 50% -20%, rgba(232,84,22,0.10), transparent 60%),
          radial-gradient(ellipse 40% 60% at 85% 110%, rgba(232,84,22,0.07), transparent 60%),
          linear-gradient(180deg, #fafafa 0%, #f4f4f5 100%);
        border: 1px solid var(--stak-line);
      }

      /* ============================================================
         Footer glow
         ============================================================ */
      footer .footer-bg-glow {
        position: absolute; top: -420px; right: -420px;
        width: 840px; height: 840px;
        background: radial-gradient(circle, rgba(232,84,22,0.14) 0%, rgba(232,84,22,0.05) 40%, transparent 65%);
        pointer-events: none;
        animation: glow-pulse 8s ease-in-out infinite;
      }
      @keyframes glow-pulse { 0%,100% { opacity: .8; } 50% { opacity: 1; } }

      /* ============================================================
         Scroll reveal
         ============================================================ */
      .stak-reveal {
        opacity: 0; transform: translateY(16px);
        transition: opacity .5s ease-out, transform .5s cubic-bezier(.2,.8,.2,1);
      }
      .stak-reveal.stak-reveal-visible { opacity: 1; transform: none; }

      /* ============================================================
         Mobile submenu accordion
         ============================================================ */
      .mobile-submenu { overflow: hidden; max-height: 0; transition: max-height .3s ease-out; }
      .mobile-submenu.is-open { max-height: 640px; }
      .mobile-menu-toggle .menu-arrow { transition: transform .3s ease-out; }
      .mobile-menu-toggle[aria-expanded='true'] .menu-arrow { transform: rotate(-90deg); }

      /* ============================================================
         Reduced motion
         ============================================================ */
      @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
          animation-duration: .01ms !important;
          animation-iteration-count: 1 !important;
          transition-duration: .01ms !important;
        }
        .hero-float { transform: none !important; }
        .stak-reveal { opacity: 1 !important; transform: none !important; }
        .stak-marquee-track { animation: none !important; }
      }
    </style>
  </head>
  <body class="bg-white dark:bg-background-5">
    <!-- =========================
         Top nav strip
    ===========================-->
    <div class="px-5 py-1.5 bg-primary top-nav">
      <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-4 min-w-0">
          <figure class="size-9 shrink-0 max-[400px]:pt-0.5">
            <img
              src="{{ asset(config('logos.full_mono_white')) }}"
              alt="STAK"
              class="h-7 w-auto"
            />
          </figure>
          <figcaption class="text-white text-[10px] md:text-tagline-2 font-normal leading-[150%] truncate">
            STAK v1 is live — free forever, for freelancers &amp; small teams
          </figcaption>
        </div>

        <div class="flex items-center gap-x-3 shrink-0">
          <a
            href="/register"
            class="shadow-1 bg-background-5 hidden md:inline-block border-stroke-7 text-accent px-4 py-1 rounded-full cursor-pointer text-center transition-all duration-300 ease-in-out font-normal text-nowrap hover:scale-102"
          >
            <span>Get Started</span>
          </a>
          <a
            href="#features"
            class="shadow-1 bg-transparent border-white/40 h-8 flex items-center justify-center text-white border px-4 py-1 rounded-full cursor-pointer text-center transition-all duration-300 ease-in-out font-normal text-nowrap hover:scale-102"
          >
            <span>Learn More</span>
          </a>
          <button type="button" class="close-top-nav size-6 cursor-pointer ml-1" aria-label="Dismiss announcement">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="none">
              <path
                d="M22.8358 22.3639L22.3643 22.8353C22.104 23.0956 21.6819 23.0956 21.4215 22.8353L16.0004 17.4141L10.5792 22.8352C10.3189 23.0956 9.89675 23.0956 9.6364 22.8352L9.16499 22.3638C8.90464 22.1035 8.90464 21.6814 9.16499 21.421L14.5862 15.9999L9.16499 10.5787C8.90464 10.3184 8.90464 9.89626 9.16499 9.63591L9.63639 9.16451C9.89674 8.90416 10.3189 8.90416 10.5792 9.16451L16.0004 14.5857L21.4215 9.1645C21.6819 8.90415 22.104 8.90415 22.3643 9.1645L22.8358 9.6359C23.0961 9.89625 23.0961 10.3184 22.8358 10.5787L17.4146 15.9999L22.8358 21.421C23.0961 21.6814 23.0961 22.1035 22.8358 22.3639Z"
                fill="#fff"
              />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- =========================
         Header
    ===========================-->
    <header>
      <div
        class="header-one lp:!max-w-[1290px] has-top-nav fixed top-13.5 left-1/2 z-50 mx-auto flex w-full max-w-[350px] -translate-x-1/2 items-center justify-between rounded-full bg-white px-2.5 py-2.5 backdrop-blur-[25px] min-[425px]:max-w-[375px] min-[500px]:max-w-[450px] sm:max-w-[540px] md:max-w-[720px] lg:max-w-[960px] xl:max-w-[1140px] xl:py-0"
      >
        <div>
          <a href="/" aria-label="STAK home">
            <figure class="hidden lg:block">
              <img src="{{ asset(config('logos.full_color_dark_wordmark')) }}" alt="STAK" style="display:block;height:36px;width:auto" />
            </figure>
            <figure class="block lg:hidden">
              <img src="{{ asset(config('logos.full_color_dark_wordmark')) }}" alt="STAK" style="height:36px;width:auto" />
            </figure>
          </a>
        </div>

        <nav class="hidden items-center xl:flex">
          <ul class="flex items-center">
            <!-- Platform mega menu -->
            <li class="nav-item relative cursor-pointer py-2.5" data-menu="platform-mega-menu">
              <a
                href="#"
                class="text-tagline-1 text-secondary/60 hover:text-secondary flex items-center gap-1 rounded-full border border-transparent px-4 py-2 font-normal"
              >
                <span>Platform</span>
                <span class="nav-arrow block origin-center translate-y-px transition-all duration-300">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                  </svg>
                </span>
              </a>
              <div>
                <div class="dropdown-menu-bridge fixed left-1/2 -translate-x-1/2 top-full w-full h-3 z-40 lg:w-[760px] pointer-events-none bg-transparent opacity-0"></div>
                <div
                  id="platform-mega-menu"
                  class="dropdown-menu fixed left-1/2 -translate-x-1/2 top-full mt-2 pointer-events-none transition-all duration-300 opacity-0 lg:w-[760px] w-full bg-white z-50 rounded-[20px] p-6 border border-stroke-1"
                >
                  <div class="grid grid-cols-12 gap-x-6 gap-y-4">
                    <div class="col-span-6 space-y-1">
                      <a href="#features" class="rounded-xl p-3 flex items-start gap-3 group relative transition-all duration-300 hover:bg-background-3">
                        <span class="mt-0.5 size-9 rounded-lg border border-stroke-1 bg-white flex items-center justify-center shrink-0 text-primary">
                          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                          </svg>
                        </span>
                        <span>
                          <span class="block text-tagline-1 font-normal text-secondary">Four pillars</span>
                          <span class="block text-tagline-2 text-secondary/60">Clients, projects, tasks &amp; money</span>
                        </span>
                      </a>
                      <a href="#calendar" class="rounded-xl p-3 flex items-start gap-3 group relative transition-all duration-300 hover:bg-background-3">
                        <span class="mt-0.5 size-9 rounded-lg border border-stroke-1 bg-white flex items-center justify-center shrink-0 text-primary">
                          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                          </svg>
                        </span>
                        <span>
                          <span class="block text-tagline-1 font-normal text-secondary">Deadline calendar</span>
                          <span class="block text-tagline-2 text-secondary/60">Every due date in one view</span>
                        </span>
                      </a>
                    </div>
                    <div class="col-span-6 space-y-1">
                      <a href="#invoicing" class="rounded-xl p-3 flex items-start gap-3 group relative transition-all duration-300 hover:bg-background-3">
                        <span class="mt-0.5 size-9 rounded-lg border border-stroke-1 bg-white flex items-center justify-center shrink-0 text-primary">
                          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75" />
                          </svg>
                        </span>
                        <span>
                          <span class="block text-tagline-1 font-normal text-secondary">Automated invoicing</span>
                          <span class="block text-tagline-2 text-secondary/60">Tasks become line items</span>
                        </span>
                      </a>
                      <a href="#pricing" class="rounded-xl p-3 flex items-start gap-3 group relative transition-all duration-300 hover:bg-background-3">
                        <span class="mt-0.5 size-9 rounded-lg border border-stroke-1 bg-white flex items-center justify-center shrink-0 text-primary">
                          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                          </svg>
                        </span>
                        <span>
                          <span class="block text-tagline-1 font-normal text-secondary">Pricing</span>
                          <span class="block text-tagline-2 text-secondary/60">Free while in beta</span>
                        </span>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </li>

            <li class="nav-item relative cursor-pointer py-2.5">
              <a
                href="#calendar"
                class="text-tagline-1 text-secondary/60 hover:text-secondary flex items-center gap-1 rounded-full border border-transparent px-4 py-2 font-normal"
              >
                <span>Calendar</span>
              </a>
            </li>

            <li class="nav-item relative cursor-pointer py-2.5">
              <a
                href="#invoicing"
                class="text-tagline-1 text-secondary/60 hover:text-secondary flex items-center gap-1 rounded-full border border-transparent px-4 py-2 font-normal"
              >
                <span>Invoicing</span>
              </a>
            </li>

            <li class="nav-item relative cursor-pointer py-2.5">
              <a
                href="#pricing"
                class="text-tagline-1 text-secondary/60 hover:text-secondary flex items-center gap-1 rounded-full border border-transparent px-4 py-2 font-normal"
              >
                <span>Pricing</span>
              </a>
            </li>

            <!-- Resources dropdown -->
            <li class="nav-item relative cursor-pointer py-2.5" data-menu="resources-dropdown-menu">
              <a
                href="#"
                class="text-tagline-1 text-secondary/60 hover:text-secondary flex items-center gap-1 rounded-full border border-transparent px-4 py-2 font-normal"
              >
                <span>Resources</span>
                <span class="nav-arrow block origin-center translate-y-px transition-all duration-300">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                  </svg>
                </span>
              </a>
              <div>
                <div class="dropdown-menu-bridge absolute left-1/2 -translate-x-1/2 top-full w-full h-3 z-40 min-w-[300px] pointer-events-none bg-transparent opacity-0"></div>
                <ul
                  id="resources-dropdown-menu"
                  class="dropdown-menu mt-2 w-[300px] rounded-3xl p-3 bg-white shadow-14 absolute left-1/2 -translate-x-1/2 top-full z-50 pointer-events-none transition-all duration-300 opacity-0 space-y-1 border border-stroke-1"
                >
                  <li>
                    <a href="#faqs" class="p-3 rounded-2xl flex items-start gap-3 transition-all duration-300 hover:bg-background-3">
                      <span class="size-10 shrink-0 rounded-[10px] bg-white border border-stroke-1 flex items-center justify-center text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 13.625a1 1 0 1 0 0-2 1 1 0 0 0 0 2ZM6.44 7.06a2.25 2.25 0 1 1 3.13 2.06c-.5.23-.82.75-.82 1.3v.33" />
                          <circle cx="8.625" cy="8.625" r="7.75" />
                        </svg>
                      </span>
                      <span>
                        <span class="block text-tagline-1 font-normal text-secondary">FAQ</span>
                        <span class="block text-tagline-2 text-secondary/60">Common questions answered</span>
                      </span>
                    </a>
                  </li>
                  <li><div class="h-px bg-stroke-4 w-[calc(100%-16px)] mx-auto"></div></li>
                  <li>
                    <a href="#features" class="p-3 rounded-2xl flex items-start gap-3 transition-all duration-300 hover:bg-background-3">
                      <span class="size-10 shrink-0 rounded-[10px] bg-white border border-stroke-1 flex items-center justify-center text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                      </span>
                      <span>
                        <span class="block text-tagline-1 font-normal text-secondary">Documentation</span>
                        <span class="block text-tagline-2 text-secondary/60">How every screen works</span>
                      </span>
                    </a>
                  </li>
                  <li><div class="h-px bg-stroke-4 w-[calc(100%-16px)] mx-auto"></div></li>
                  <li>
                    <a href="/login" class="p-3 rounded-2xl flex items-start gap-3 transition-all duration-300 hover:bg-background-3">
                      <span class="size-10 shrink-0 rounded-[10px] bg-white border border-stroke-1 flex items-center justify-center text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                        </svg>
                      </span>
                      <span>
                        <span class="block text-tagline-1 font-normal text-secondary">Log in</span>
                        <span class="block text-tagline-2 text-secondary/60">Back to your workspace</span>
                      </span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>
          </ul>
        </nav>

        <div class="hidden items-center justify-center xl:flex">
          <a
            href="/register"
            class="btn-md-v2 btn-primary-v2 inline-flex h-11 cursor-pointer items-center justify-center gap-1.5 rounded-full px-6 text-center font-medium lowercase"
          >
            <span class="inline-block first-letter:uppercase">Get started</span>
          </a>
        </div>

        <div class="block xl:hidden">
          <button
            type="button"
            class="nav-hamburger bg-background-4 flex size-12 cursor-pointer flex-col items-center justify-center gap-[5px] rounded-full"
            aria-label="Open menu"
          >
            <span class="bg-stroke-9 block h-0.5 w-6"></span>
            <span class="bg-stroke-9 block h-0.5 w-6"></span>
            <span class="bg-stroke-9 block h-0.5 w-6"></span>
          </button>
        </div>
      </div>

      <!-- =========================
           Mobile menu
      ===========================-->
      <aside class="sidebar fixed top-0 right-0 z-[9999] h-screen w-full translate-x-full rounded-l-3xl bg-white transition-all duration-300 sm:w-1/2 xl:hidden">
        <div class="space-y-4 p-5 sm:p-8 lg:p-9">
          <div class="flex items-center justify-between">
            <a href="/" aria-label="STAK home">
              <figure class="max-w-[44px]">
                <img src="{{ asset(config('logos.icon_color')) }}" alt="STAK" class="block w-full" />
              </figure>
            </a>
            <button
              type="button"
              class="nav-hamburger-close bg-background-4 relative flex size-10 cursor-pointer flex-col items-center justify-center gap-1.5 rounded-full"
              aria-label="Close menu"
            >
              <span class="bg-stroke-9/60 absolute block h-0.5 w-4 rotate-45"></span>
              <span class="bg-stroke-9/60 absolute block h-0.5 w-4 -rotate-45"></span>
            </button>
          </div>

          <div class="scroll-bar mt-6 h-[85vh] w-full overflow-x-hidden overflow-y-auto pb-10">
            <p class="text-secondary text-tagline-1 relative mb-2 block font-normal before:bg-stroke-4 before:absolute before:top-1/2 before:-right-16 before:h-px before:w-full before:-translate-y-1/2 before:content-['']">
              Menu
            </p>
            <ul class="space-y-2">
              <li class="space-y-2">
                <button type="button" class="mobile-menu-toggle flex w-full cursor-pointer items-center justify-between py-2.5" data-menu="product" aria-expanded="false">
                  <span class="text-secondary/60 text-tagline-1 block font-normal">Product</span>
                  <span class="menu-arrow rotate-90 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                      <path d="M10 12L14 8L10 4" class="stroke-secondary/60" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </button>
                <ul class="mobile-submenu" data-submenu="product">
                  <li><a href="#features" class="text-tagline-1 text-secondary ml-4 block py-2.5 text-left font-normal">Features</a></li>
                  <li><a href="#calendar" class="text-tagline-1 text-secondary ml-4 block py-2.5 text-left font-normal">Calendar</a></li>
                  <li><a href="#invoicing" class="text-tagline-1 text-secondary ml-4 block py-2.5 text-left font-normal">Invoicing</a></li>
                  <li><a href="#pricing" class="text-tagline-1 text-secondary ml-4 block py-2.5 text-left font-normal">Pricing</a></li>
                  <li><a href="#faqs" class="text-tagline-1 text-secondary ml-4 block py-2.5 text-left font-normal">FAQ</a></li>
                </ul>
              </li>
              <li class="space-y-2">
                <button type="button" class="mobile-menu-toggle flex w-full cursor-pointer items-center justify-between py-2.5" data-menu="account" aria-expanded="false">
                  <span class="text-secondary/60 text-tagline-1 block font-normal">Account</span>
                  <span class="menu-arrow transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                      <path d="M10 12L14 8L10 4" class="stroke-secondary/60" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </button>
                <ul class="mobile-submenu" data-submenu="account">
                  <li><a href="/login" class="text-tagline-1 text-secondary ml-4 block py-2.5 text-left font-normal">Login</a></li>
                  <li><a href="/register" class="text-tagline-1 text-secondary ml-4 block py-2.5 text-left font-normal">Create account</a></li>
                </ul>
              </li>
            </ul>
          </div>
        </div>
      </aside>
    </header>

    <main>
      <!-- =========================
           Hero
      ===========================-->
      <section class="relative overflow-hidden pt-36 lg:pt-44 pb-10 bg-background-3">
        <div class="main-container relative z-20">
          <div class="hero-split">
            <div class="hero-copy">
              <span class="hero-badge"><span class="hero-badge-dot"></span>Free while in beta</span>
              <h1 class="font-medium">
                People, projects, tasks,<br />
                and <span class="text-primary">money</span> — nothing more.
              </h1>
              <p class="mb-7 md:mb-10">
                STAK is a minimalist CRM for freelancers, studios, and small teams.
                Speed over features. Clarity over complexity. Utility over engagement.
              </p>

              <ul class="hero-cta-row">
                <li class="list-none">
                  <a
                    href="/register"
                    class="btn-xl-v2 btn-primary-v2 inline-flex h-12 cursor-pointer items-center justify-center gap-2 rounded-full px-7 text-center font-medium lowercase"
                  >
                    <span class="inline-block first-letter:uppercase">Get started</span>
                    <svg class="relative size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3" />
                    </svg>
                  </a>
                </li>
                <li class="list-none">
                  <a
                    href="#features"
                    class="btn-xl-v2 btn-gray-v2 inline-flex h-12 cursor-pointer items-center justify-center gap-2 rounded-full px-7 text-center font-medium lowercase"
                  >
                    <span class="inline-block first-letter:uppercase">See how it works</span>
                  </a>
                </li>
              </ul>

              <div class="hero-avatars mt-9">
                <div class="flex items-center">
                  <span class="hero-avatar hero-avatar--a">AR</span>
                  <span class="hero-avatar hero-avatar--b">MC</span>
                  <span class="hero-avatar hero-avatar--c">JO</span>
                  <span class="hero-avatar hero-avatar--d">SP</span>
                  <span class="hero-avatar hero-avatar--more">99+</span>
                </div>
                <div class="text-left">
                  <p class="text-tagline-2 font-medium block text-secondary">Trusted by freelancers worldwide</p>
                  <p class="text-tagline-3">Clients, projects and invoices in one place</p>
                </div>
              </div>
            </div>

            <!-- product stage -->
            <div class="w-full">
              <div class="hero-stage" id="stak-stage">
                <div class="hero-calendar">
                  <div class="hero-calendar-inner">
                    <div class="flex items-center justify-between px-4 pt-3.5 pb-1">
                      <span class="mini-cal-title" id="mini-cal-label"></span>
                      <div class="mini-cal-nav">
                        <button type="button" id="mini-cal-prev" aria-label="Previous month">
                          <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                          </svg>
                        </button>
                        <button type="button" id="mini-cal-next" aria-label="Next month">
                          <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                          </svg>
                        </button>
                      </div>
                    </div>
                    <div class="flex items-center justify-between border-b border-stroke-1 px-4 pt-1.5 pb-2 text-[10px] text-secondary/60">
                      <span class="inline-flex items-center gap-1.5"><span class="mini-cal-dot" style="background:#2563eb"></span>Task</span>
                      <span class="inline-flex items-center gap-1.5"><span class="mini-cal-dot" style="background:#f59e0b"></span>Invoice</span>
                      <span class="inline-flex items-center gap-1.5"><span class="mini-cal-dot" style="background:#ef4444"></span>Deadline</span>
                    </div>
                    <div class="mini-cal-grid" id="mini-cal-grid"></div>
                    <div class="flex items-center justify-between border-t border-stroke-1 px-4 py-2.5">
                      <span class="text-[10px] text-secondary/60" id="hero-cal-today"></span>
                      <a href="/register" class="text-primary text-[11px] font-medium hover:underline">Plan your week →</a>
                    </div>
                  </div>
                </div>

                <div class="hero-float hero-invoice-card">
                  <div class="invm">
                    <div class="invm-head">
                      <div>
                        <p class="invm-title">Invoice #0048</p>
                        <p class="invm-client">Acme Studio</p>
                      </div>
                      <span class="inv-status-pill is-ready">READY</span>
                    </div>
                    <div class="invm-row"><span class="invm-sub">Select client</span><span>Acme Studio</span></div>
                    <div class="invm-row"><span>Landing page redesign</span><span>$1,200.00</span></div>
                    <div class="invm-row"><span>API integration (6h × $85)</span><span>$510.00</span></div>
                    <div class="invm-tax"><span>Tax (8%)</span><span>$136.80</span></div>
                    <div class="invm-row invm-total"><span>Total</span><span class="text-primary">$1,846.80</span></div>
                    <div class="invm-send">
                      <a href="/register">Send — free</a>
                    </div>
                  </div>
                </div>

                <div class="hero-float hero-sync-card">
                  <div class="sync-card">
                    <div class="sync-head">
                      <span class="sync-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12a7.5 7.5 0 0 1 13.06-4.94M4.5 12a7.5 7.5 0 0 0 13.06 4.94M19.5 4.5V8h-3.5M4.5 19.5V16h3.5M20.25 12a8.25 8.25 0 1 1-16.5 0 8.25 8.25 0 0 1 16.5 0Z" />
                        </svg>
                      </span>
                      <div>
                        <p class="sync-text">Synced across clients, projects &amp; invoices</p>
                        <p class="sync-meta">3 invoices auto-generated this week</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- trust marquee -->
          <div class="stak-marquee mt-4 lg:mt-8">
            <div class="stak-marquee-track">
              <span class="stak-marquee-item">Acme Studio</span>
              <span class="stak-marquee-item">Bright Co</span>
              <span class="stak-marquee-item">Nova Labs</span>
              <span class="stak-marquee-item">Halcyon Design</span>
              <span class="stak-marquee-item">Kite &amp; Co</span>
              <span class="stak-marquee-item">Meridian Works</span>
              <span class="stak-marquee-item">Acme Studio</span>
              <span class="stak-marquee-item">Bright Co</span>
              <span class="stak-marquee-item">Nova Labs</span>
              <span class="stak-marquee-item">Halcyon Design</span>
              <span class="stak-marquee-item">Kite &amp; Co</span>
              <span class="stak-marquee-item">Meridian Works</span>
            </div>
          </div>
        </div>
      </section>

      <!-- =========================
           Pillars — tabbed
      ===========================-->
      <div class="stak-pillars-pin" id="pillars-pin">
      <section class="stak-section bg-white" id="features">
        <div class="main-container">
          <div class="stak-head">
            <span class="badge badge-white-v2 uppercase">Four pillars</span>
            <h2>Everything you need to run your business.</h2>
            <p>Four pillars. One clean interface. No bloated dashboards, no noise.</p>
          </div>

          <div class="stak-tabbar relative mb-10 hidden items-center justify-center lg:flex" role="tablist">
            <div class="stak-tab-underline" id="stak-tab-underline"></div>
            <button type="button" class="stak-tab" role="tab" aria-selected="true" data-tab="clients">Clients</button>
            <button type="button" class="stak-tab" role="tab" aria-selected="false" data-tab="projects">Projects</button>
            <button type="button" class="stak-tab" role="tab" aria-selected="false" data-tab="tasks">Tasks</button>
            <button type="button" class="stak-tab" role="tab" aria-selected="false" data-tab="money">Money</button>
          </div>

          <!-- Clients -->
          <div class="stak-panel is-active" data-panel="clients">
            <div class="grid gap-10 lg:grid-cols-2 lg:gap-16 items-center">
              <div>
                <span class="badge badge-white-v2 uppercase">Clients</span>
                <h2 class="mt-5 mb-4">Every client, linked to their work.</h2>
                <p class="mb-8 text-tagline-1 text-secondary/70">
                  Store names, emails, companies, and notes. Every client links to their projects and
                  invoices automatically — no lookup tables, no duplicate records.
                </p>
                <ul class="stak-pillar-list mb-9">
                  <li class="stak-pillar-item">
                    <span class="stak-pillar-ico">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" /></svg>
                    </span>
                    <div>
                      <strong class="text-tagline-1 font-medium text-secondary">Contact records that stay clean</strong>
                      <p class="text-tagline-2 text-secondary/60">Name, email, company and notes — nothing you'll never fill in.</p>
                    </div>
                  </li>
                  <li class="stak-pillar-item">
                    <span class="stak-pillar-ico">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" /></svg>
                    </span>
                    <div>
                      <strong class="text-tagline-1 font-medium text-secondary">Linked automatically</strong>
                      <p class="text-tagline-2 text-secondary/60">Projects and invoices attach themselves to the right client.</p>
                    </div>
                  </li>
                  <li class="stak-pillar-item">
                    <span class="stak-pillar-ico">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z" /></svg>
                    </span>
                    <div>
                      <strong class="text-tagline-1 font-medium text-secondary">Search that actually finds</strong>
                      <p class="text-tagline-2 text-secondary/60">Type a few letters, jump straight to the record.</p>
                    </div>
                  </li>
                </ul>
                <a href="/register" class="btn-xl-v2 btn-primary-v2 inline-flex h-12 items-center justify-center rounded-full px-7 font-medium">Create free account</a>
              </div>
              <div class="rounded-3xl border border-stroke-1 bg-background-3 p-6 lg:p-8">
                <div class="flex items-center justify-between mb-5">
                  <span class="text-tagline-1 font-semibold">Clients</span>
                  <span class="text-[10px] font-bold rounded-full bg-primary/10 text-primary px-2.5 py-1">6 ACTIVE</span>
                </div>
                <div class="space-y-3">
                  <div class="flex items-center gap-3 rounded-xl bg-white border border-stroke-1 p-3">
                    <span class="testimonial-avatar t-orange">AS</span>
                    <div class="min-w-0">
                      <p class="text-tagline-1 font-semibold truncate">Acme Studio</p>
                      <p class="text-tagline-2 text-secondary/60 truncate">hello@acme.studio · 3 projects</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-3 rounded-xl bg-white border border-stroke-1 p-3">
                    <span class="testimonial-avatar t-blue">BC</span>
                    <div class="min-w-0">
                      <p class="text-tagline-1 font-semibold truncate">Bright Co</p>
                      <p class="text-tagline-2 text-secondary/60 truncate">ops@bright.co · 2 projects</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-3 rounded-xl bg-white border border-stroke-1 p-3">
                    <span class="testimonial-avatar t-violet">NL</span>
                    <div class="min-w-0">
                      <p class="text-tagline-1 font-semibold truncate">Nova Labs</p>
                      <p class="text-tagline-2 text-secondary/60 truncate">team@novalabs.io · 1 project</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-3 rounded-xl bg-white border border-stroke-1 p-3">
                    <span class="testimonial-avatar t-teal">HD</span>
                    <div class="min-w-0">
                      <p class="text-tagline-1 font-semibold truncate">Halcyon Design</p>
                      <p class="text-tagline-2 text-secondary/60 truncate">studio@halcyon.design · 4 projects</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Projects -->
          <div class="stak-panel" data-panel="projects">
            <div class="grid gap-10 lg:grid-cols-2 lg:gap-16 items-center">
              <div>
                <span class="badge badge-white-v2 uppercase">Projects</span>
                <h2 class="mt-5 mb-4">Scope work, then watch it move.</h2>
                <p class="mb-8 text-tagline-1 text-secondary/70">
                  Set budgets, dates and status. Track progress with linked tasks so you always know
                  what's done, what's late, and what's next.
                </p>
                <ul class="stak-pillar-list mb-9">
                  <li class="stak-pillar-item">
                    <span class="stak-pillar-ico">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38" /></svg>
                    </span>
                    <div>
                      <strong class="text-tagline-1 font-medium text-secondary">Budget &amp; dates</strong>
                      <p class="text-tagline-2 text-secondary/60">Know the scope and the deadline before you start.</p>
                    </div>
                  </li>
                  <li class="stak-pillar-item">
                    <span class="stak-pillar-ico">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                    </span>
                    <div>
                      <strong class="text-tagline-1 font-medium text-secondary">Progress from real tasks</strong>
                      <p class="text-tagline-2 text-secondary/60">Completion is derived, never manually maintained.</p>
                    </div>
                  </li>
                  <li class="stak-pillar-item">
                    <span class="stak-pillar-ico">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
                    </span>
                    <div>
                      <strong class="text-tagline-1 font-medium text-secondary">Deadlines that surface</strong>
                      <p class="text-tagline-2 text-secondary/60">Project deadlines land on the shared calendar.</p>
                    </div>
                  </li>
                </ul>
                <a href="/register" class="btn-xl-v2 btn-primary-v2 inline-flex h-12 items-center justify-center rounded-full px-7 font-medium">Start a project</a>
              </div>
              <div class="rounded-3xl border border-stroke-1 bg-background-3 p-6 lg:p-8">
                <div class="flex items-center justify-between mb-5">
                  <span class="text-tagline-1 font-semibold">Website relaunch</span>
                  <span class="text-[10px] font-bold rounded-full bg-primary/10 text-primary px-2.5 py-1">IN PROGRESS</span>
                </div>
                <div class="space-y-4">
                  <div>
                    <div class="flex items-center justify-between text-tagline-2 mb-1.5">
                      <span class="text-secondary/70">Budget used</span>
                      <span class="font-semibold">$3,400 / $6,000</span>
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-white overflow-hidden">
                      <div class="h-full rounded-full bg-primary" style="width:57%"></div>
                    </div>
                  </div>
                  <div class="grid grid-cols-3 gap-3 pt-2">
                    <div class="rounded-xl bg-white border border-stroke-1 p-3 text-center">
                      <p class="text-heading-6 font-semibold">12</p>
                      <p class="text-[10px] text-secondary/60">Tasks</p>
                    </div>
                    <div class="rounded-xl bg-white border border-stroke-1 p-3 text-center">
                      <p class="text-heading-6 font-semibold">8</p>
                      <p class="text-[10px] text-secondary/60">Done</p>
                    </div>
                    <div class="rounded-xl bg-white border border-stroke-1 p-3 text-center">
                      <p class="text-heading-6 font-semibold text-red-500">1</p>
                      <p class="text-[10px] text-secondary/60">Overdue</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Tasks -->
          <div class="stak-panel" data-panel="tasks">
            <div class="grid gap-10 lg:grid-cols-2 lg:gap-16 items-center">
              <div>
                <span class="badge badge-white-v2 uppercase">Tasks</span>
                <h2 class="mt-5 mb-4">Break work into pieces you'll finish.</h2>
                <p class="mb-8 text-tagline-1 text-secondary/70">
                  Priorities, due dates and clear statuses. Nothing to configure, nothing to learn —
                  just a list that tells you the truth.
                </p>
                <ul class="stak-pillar-list mb-9">
                  <li class="stak-pillar-item">
                    <span class="stak-pillar-ico">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                    </span>
                    <div>
                      <strong class="text-tagline-1 font-medium text-secondary">Statuses that mean something</strong>
                      <p class="text-tagline-2 text-secondary/60">Todo, doing, done — and overdue when it matters.</p>
                    </div>
                  </li>
                  <li class="stak-pillar-item">
                    <span class="stak-pillar-ico">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    </span>
                    <div>
                      <strong class="text-tagline-1 font-medium text-secondary">Due dates that pull their weight</strong>
                      <p class="text-tagline-2 text-secondary/60">Every date feeds the calendar automatically.</p>
                    </div>
                  </li>
                  <li class="stak-pillar-item">
                    <span class="stak-pillar-ico">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" /></svg>
                    </span>
                    <div>
                      <strong class="text-tagline-1 font-medium text-secondary">Billable when you say so</strong>
                      <p class="text-tagline-2 text-secondary/60">Flag tracked work and it becomes invoice line items.</p>
                    </div>
                  </li>
                </ul>
                <a href="/register" class="btn-xl-v2 btn-primary-v2 inline-flex h-12 items-center justify-center rounded-full px-7 font-medium">Add your first task</a>
              </div>
              <div class="rounded-3xl border border-stroke-1 bg-background-3 p-6 lg:p-8">
                <div class="flex items-center justify-between mb-5">
                  <span class="text-tagline-1 font-semibold">Today</span>
                  <span class="text-[10px] font-bold rounded-full bg-red-500/10 text-red-500 px-2.5 py-1">1 OVERDUE</span>
                </div>
                <div class="space-y-2.5">
                  <label class="flex items-center gap-3 rounded-xl bg-white border border-stroke-1 p-3 cursor-pointer">
                    <span class="inv-check is-done"><svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></span>
                    <span class="text-tagline-2 line-through text-secondary/50">Client call prep — Acme Studio</span>
                  </label>
                  <label class="flex items-center gap-3 rounded-xl bg-white border border-stroke-1 p-3 cursor-pointer">
                    <span class="inv-check"></span>
                    <span class="text-tagline-2">Homepage QA — Acme Studio</span>
                  </label>
                  <label class="flex items-center gap-3 rounded-xl bg-white border border-stroke-1 p-3 cursor-pointer">
                    <span class="inv-check"></span>
                    <span class="text-tagline-2">API review — Acme Studio</span>
                  </label>
                  <label class="flex items-center gap-3 rounded-xl bg-white border border-red-200 p-3 cursor-pointer">
                    <span class="inv-check"></span>
                    <span class="text-tagline-2 text-red-500">Send chase email — overdue</span>
                  </label>
                </div>
              </div>
            </div>
          </div>

          <!-- Money -->
          <div class="stak-panel" data-panel="money">
            <div class="grid gap-10 lg:grid-cols-2 lg:gap-16 items-center">
              <div>
                <span class="badge badge-white-v2 uppercase">Money</span>
                <h2 class="mt-5 mb-4">Invoices and payments, without the retyping.</h2>
                <p class="mb-8 text-tagline-1 text-secondary/70">
                  Create invoices, record payments, track what's owed. Status updates itself as money
                  arrives, so you always know where you stand.
                </p>
                <ul class="stak-pillar-list mb-9">
                  <li class="stak-pillar-item">
                    <span class="stak-pillar-ico">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    </span>
                    <div>
                      <strong class="text-tagline-1 font-medium text-secondary">Totals, tax, numbering — automatic</strong>
                      <p class="text-tagline-2 text-secondary/60">The invoice numbers and totals itself.</p>
                    </div>
                  </li>
                  <li class="stak-pillar-item">
                    <span class="stak-pillar-ico">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5-3.75h13.5M6 12h9m-9 3.5h9m-9 3.5h5" /></svg>
                    </span>
                    <div>
                      <strong class="text-tagline-1 font-medium text-secondary">Tasks become line items</strong>
                      <p class="text-tagline-2 text-secondary/60">Rates and hours you already tracked flow straight in.</p>
                    </div>
                  </li>
                  <li class="stak-pillar-item">
                    <span class="stak-pillar-ico">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    </span>
                    <div>
                      <strong class="text-tagline-1 font-medium text-secondary">Payments recorded, status updated</strong>
                      <p class="text-tagline-2 text-secondary/60">Paid, partial, overdue — no manual bookkeeping.</p>
                    </div>
                  </li>
                </ul>
                <a href="/register" class="btn-xl-v2 btn-primary-v2 inline-flex h-12 items-center justify-center rounded-full px-7 font-medium">Send an invoice</a>
              </div>
              <div class="rounded-3xl border border-stroke-1 bg-background-3 p-6 lg:p-8">
                <div class="flex items-center justify-between mb-4">
                  <span class="text-tagline-1 font-semibold">INV-0047 · Acme Studio</span>
                  <span class="inv-status-pill is-sent">PAID</span>
                </div>
                <div class="space-y-1.5">
                  <div class="inv-line-row is-shown"><span>Landing page redesign</span><span>$1,200.00</span></div>
                  <div class="inv-line-row is-shown"><span>API integration (6h × $85)</span><span>$510.00</span></div>
                  <div class="inv-line-row is-shown"><span>Content upload (4h × $85)</span><span>$340.00</span></div>
                  <div class="inv-line-row is-shown" style="padding-top:8px;border-top:1px dashed #e4e4e7"><span class="text-secondary/60">Tax (8%)</span><span class="text-secondary/60">$164.00</span></div>
                  <div class="inv-line-row is-shown inv-line-total"><span>Total due</span><span class="text-primary">$2,214.00</span></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      </div>

      <!-- =========================
           How it works — dark band
      ===========================-->
      <section class="stak-section bg-white">
        <div class="main-container">
          <div class="stak-band text-center">
            <span class="stak-band__badge">How it works</span>
            <h2 class="text-white font-normal mt-5 mb-14 lg:mb-20 max-w-[560px] mx-auto">
              From client to cash<br class="hidden md:block" />
              <span class="text-primary">in minutes.</span>
            </h2>

            <div class="flex flex-col md:flex-row items-start md:items-center justify-center gap-10 md:gap-14 text-left">
              <div class="max-w-[320px]">
                <span class="stak-band-step-num">01</span>
                <h3 class="text-heading-6 md:text-heading-5 font-normal mt-4 mb-2 text-white">Add a client</h3>
                <p class="text-tagline-1 text-white/60">Enter a name, email and company. That's it — no fields you'll never fill in.</p>
              </div>
              <div class="max-w-[320px]">
                <span class="stak-band-step-num">02</span>
                <h3 class="text-heading-6 md:text-heading-5 font-normal mt-4 mb-2 text-white">Create a project</h3>
                <p class="text-tagline-1 text-white/60">Set a budget, add tasks, and start tracking work with real due dates.</p>
              </div>
              <div class="max-w-[320px]">
                <span class="stak-band-step-num">03</span>
                <h3 class="text-heading-6 md:text-heading-5 font-normal mt-4 mb-2 text-white">Send an invoice</h3>
                <p class="text-tagline-1 text-white/60">Bill your client, record the payment, and get paid. No calculator required.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- =========================
           Calendar showcase
      ===========================-->
      <section class="stak-section bg-white" id="calendar">
        <div class="main-container">
          <div class="stak-head">
            <span class="badge badge-white-v2 uppercase">Deadline calendar</span>
            <h2>Every deadline, one calendar.</h2>
            <p>
              Task due dates, invoice due dates and project deadlines land on one month grid — with
              overdue days flagged the moment they slip.
            </p>
          </div>

          @php
            $stakCalDow = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
            $stakCalMarks = [
                3  => ['#e85416'],
                5  => ['#f59e0b'],
                9  => ['#e85416'],
                12 => ['#ef4444'],
                17 => ['#e85416', '#f59e0b'],
                19 => ['#e85416'],
                23 => ['#f59e0b'],
                26 => ['#e85416'],
                30 => ['#ef4444'],
            ];
            $stakCalCells = [];
            for ($stakLead = 6; $stakLead >= 1; $stakLead--) {
                $stakCalCells[] = ['day' => 28 - $stakLead + 1, 'muted' => true, 'today' => false, 'marks' => []];
            }
            for ($stakDay = 1; $stakDay <= 31; $stakDay++) {
                $stakCalCells[] = [
                    'day'   => $stakDay,
                    'muted' => false,
                    'today' => $stakDay === 17,
                    'marks' => $stakCalMarks[$stakDay] ?? [],
                ];
            }
            $stakCalTrail = (7 - (count($stakCalCells) % 7)) % 7;
            for ($stakTrail = 1; $stakTrail <= $stakCalTrail; $stakTrail++) {
                $stakCalCells[] = ['day' => $stakTrail, 'muted' => true, 'today' => false, 'marks' => []];
            }
          @endphp

          <div class="stak-cal-frame border border-stroke-1 bg-white shadow-1">
            <div class="stak-cal-layout">

              {{-- ---------- calendar mockup ---------- --}}
              <div class="stak-cal-surface border border-stroke-1 bg-background-3">
                <div class="stak-cal-headrow">
                  <div class="stak-cal-head">
                    <span class="stak-cal-icon inline-flex items-center justify-center border border-stroke-1 bg-white text-primary">
                      <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                      </svg>
                    </span>
                    <div>
                      <p class="text-tagline-1 font-semibold leading-tight">March 2026</p>
                      <p class="text-tagline-3 stak-cal-sub--faint leading-tight">All clients · all projects</p>
                    </div>
                  </div>
                  <span class="stak-cal-caption rounded-full border border-stroke-1 bg-white font-semibold text-secondary/60">Month</span>
                </div>

                <div class="stak-cal-grid">
                  @foreach ($stakCalDow as $stakDow)
                    <div class="stak-cal-dow">{{ $stakDow }}</div>
                  @endforeach

                  @foreach ($stakCalCells as $stakCell)
                    <div class="stak-cal-cell{{ $stakCell['muted'] ? ' stak-cal-cell--muted' : '' }}{{ $stakCell['today'] ? ' stak-cal-cell--today' : '' }}">
                      <span class="stak-cal-cell__num{{ $stakCell['today'] ? ' stak-cal-cell__num--today' : '' }}">{{ $stakCell['day'] }}</span>
                      @if (count($stakCell['marks']))
                        <span class="stak-cal-dots">
                          @foreach ($stakCell['marks'] as $stakMark)
                            <span class="stak-cal-dot" style="background: {{ $stakMark }}"></span>
                          @endforeach
                        </span>
                      @endif
                    </div>
                  @endforeach
                </div>

                <div class="stak-cal-legend border-t border-stroke-1 text-secondary/60">
                  <span class="stak-cal-legend-item"><span class="stak-cal-legend-dot" style="background:#e85416"></span>Task</span>
                  <span class="stak-cal-legend-item"><span class="stak-cal-legend-dot" style="background:#f59e0b"></span>Invoice due</span>
                  <span class="stak-cal-legend-item"><span class="stak-cal-legend-dot" style="background:#ef4444"></span>Overdue</span>
                </div>
              </div>

              {{-- ---------- legend rail ---------- --}}
              <div class="flex flex-col gap-4">
                <div class="stak-cal-railcard border border-stroke-1 bg-white shadow-1">
                  <span class="stak-cal-icon stak-cal-chip inline-flex items-center justify-center text-primary mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
                  </span>
                  <h3 class="text-tagline-1 font-semibold mb-1.5">Three markers, one glance</h3>
                  <p class="text-tagline-2 stak-cal-sub">
                    Orange for tasks, amber for invoices, red the moment something goes overdue — and
                    today always carries the brand ring.
                  </p>
                </div>

                <div class="stak-cal-railcard border border-stroke-1 bg-background-3">
                  <p class="text-tagline-2 stak-cal-sub--soft">
                    Every dot is a date you promised someone. No lists to scroll, no dashboard to
                    learn — just the month, marked up.
                  </p>
                </div>

                <a href="/register" class="btn-md-v2 btn-primary-v2 inline-flex h-11 w-full items-center justify-center gap-2 rounded-full font-medium">
                  Plan your week
                  <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3" /></svg>
                </a>
              </div>
            </div>
          </div>

          {{-- capability cards --}}
          <div class="stak-cal-cards">
            <div class="stak-cal-card border border-stroke-1 bg-white transition-all duration-300 hover:-translate-y-1">
              <span class="stak-cal-icon stak-cal-chip inline-flex items-center justify-center text-primary mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
              </span>
              <h3 class="text-tagline-1 font-semibold mb-1.5">A month at a glance</h3>
              <p class="text-tagline-2 stak-cal-sub">One grid, every client. Scan the month instead of opening ten project pages.</p>
            </div>

            <div class="stak-cal-card border border-stroke-1 bg-white transition-all duration-300 hover:-translate-y-1">
              <span class="stak-cal-icon stak-cal-chip inline-flex items-center justify-center text-primary mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
              </span>
              <h3 class="text-tagline-1 font-semibold mb-1.5">Overdue, marked in red</h3>
              <p class="text-tagline-2 stak-cal-sub">The day a deadline slips, its dot flips to red. No report to run, no filter to remember.</p>
            </div>

            <div class="stak-cal-card border border-stroke-1 bg-white transition-all duration-300 hover:-translate-y-1">
              <span class="stak-cal-icon stak-cal-chip inline-flex items-center justify-center text-primary mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
              </span>
              <h3 class="text-tagline-1 font-semibold mb-1.5">Today, always ringed</h3>
              <p class="text-tagline-2 stak-cal-sub">Today carries the brand ring, so the calendar always opens on the right context.</p>
            </div>
          </div>
        </div>
      </section>


      <!-- =========================
           Feature grid
      ===========================-->
      <section class="stak-section bg-white">
        <div class="main-container">
          <div class="stak-head">
            <span class="badge badge-white-v2 uppercase">Features</span>
            <h2>Four pillars, six surfaces.</h2>
            <p>No bloated dashboards, no noise — just the pieces you'll actually use.</p>
          </div>

          <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3 stak-features">
            <div class="rounded-2xl border border-stroke-1 p-6 lg:p-8 bg-white">
              <div class="feature-icon-chip mb-5 flex size-12 items-center justify-center rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" /></svg>
              </div>
              <h3 class="text-heading-6 md:text-heading-5 mb-2">Clients</h3>
              <p class="text-tagline-1">Store names, emails, companies and notes. Every client links to their projects and invoices automatically.</p>
            </div>

            <div class="rounded-2xl border border-stroke-1 p-6 lg:p-8 bg-white">
              <div class="feature-icon-chip mb-5 flex size-12 items-center justify-center rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
              </div>
              <h3 class="text-heading-6 md:text-heading-5 mb-2">Projects</h3>
              <p class="text-tagline-1">Scope work with budgets, dates and status. Track progress with linked tasks.</p>
            </div>

            <div class="rounded-2xl border border-stroke-1 p-6 lg:p-8 bg-white">
              <div class="feature-icon-chip mb-5 flex size-12 items-center justify-center rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
              </div>
              <h3 class="text-heading-6 md:text-heading-5 mb-2">Tasks</h3>
              <p class="text-tagline-1">Break work into manageable pieces with priorities, due dates and clear statuses.</p>
            </div>

            <div class="rounded-2xl border border-stroke-1 p-6 lg:p-8 bg-white">
              <div class="feature-icon-chip mb-5 flex size-12 items-center justify-center rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75" /></svg>
              </div>
              <h3 class="text-heading-6 md:text-heading-5 mb-2">Invoices &amp; payments</h3>
              <p class="text-tagline-1">Create invoices, record payments, track what's owed. Status updates itself as money arrives.</p>
            </div>

            <div class="rounded-2xl border border-stroke-1 p-6 lg:p-8 bg-white">
              <div class="feature-icon-chip mb-5 flex size-12 items-center justify-center rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6.75a1.5 1.5 0 0 1 1.5-1.5h.75a1.5 1.5 0 0 1 1.5 1.5v.75a1.5 1.5 0 0 1-1.5 1.5H12a1.5 1.5 0 0 0-1.5 1.5v.75a1.5 1.5 0 0 0 1.5 1.5h.75a1.5 1.5 0 0 0 1.5-1.5" /></svg>
              </div>
              <h3 class="text-heading-6 md:text-heading-5 mb-2">Deadline calendar</h3>
              <p class="text-tagline-1">Every task due date, invoice due date and project deadline lands on one calendar — with overdue alerts before they bite.</p>
            </div>

            <div class="rounded-2xl border border-stroke-1 p-6 lg:p-8 bg-white">
              <div class="feature-icon-chip mb-5 flex size-12 items-center justify-center rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6.75h4.5v4.5" /></svg>
              </div>
              <h3 class="text-heading-6 md:text-heading-5 mb-2">Automated invoicing</h3>
              <p class="text-tagline-1">Pick a client, pull tracked tasks into line items, and STAK totals, taxes and numbers the invoice for you.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- =========================
           Invoice automation story
      ===========================-->
      <div class="stak-inv-pin" id="inv-pin">
      <section class="stak-section bg-white" id="invoicing">
        <div class="main-container">
          <div class="grid gap-10 lg:gap-16 lg:grid-cols-2 items-center">
            <div>
              <span class="badge badge-white-v2 uppercase">Automated invoicing</span>
              <h2 class="mt-5 mb-4">
                Deadlines tracked.<br class="hidden lg:block" /> Invoices generated.
              </h2>
              <p class="mb-8 text-tagline-1 text-secondary/70">
                While the calendar keeps your week honest, STAK turns finished work into money.
                No retyping line items, no calculator, no stale numbers.
              </p>

              <div class="space-y-5">
                <div class="inv-bullet">
                  <span class="inv-bullet-dot"></span>
                  <div>
                    <p class="text-tagline-1 font-semibold mb-1">Pick a client</p>
                    <p class="text-tagline-2 text-secondary/70">Their projects and tasks are already in STAK — no lookup, no switching tabs.</p>
                  </div>
                </div>
                <div class="inv-bullet">
                  <span class="inv-bullet-dot"></span>
                  <div>
                    <p class="text-tagline-1 font-semibold mb-1">Tasks become line items</p>
                    <p class="text-tagline-2 text-secondary/70">Billable work you tracked flows straight into the invoice. Rates and hours included.</p>
                  </div>
                </div>
                <div class="inv-bullet">
                  <span class="inv-bullet-dot"></span>
                  <div>
                    <p class="text-tagline-1 font-semibold mb-1">Totals, tax, numbering — automatic</p>
                    <p class="text-tagline-2 text-secondary/70">The invoice totals itself, numbers itself, and lands on the calendar as a due date.</p>
                  </div>
                </div>
              </div>

              <div class="mt-9 flex flex-wrap items-center gap-4">
                <a href="/register" class="btn-xl-v2 btn-primary-v2 inline-flex h-12 items-center justify-center rounded-full px-7 font-medium">Create free account</a>
                <span class="text-tagline-2 text-secondary/60">First invoice in ~2 minutes</span>
              </div>
            </div>

            <div id="inv-flow">
              <div class="rounded-3xl border border-stroke-1 bg-white p-6 lg:p-8 shadow-1">
                <div class="inv-flow-step" data-flow-step="1">
                  <span class="inv-flow-badge">1</span>
                  <div class="grow" style="min-width:0;overflow:hidden">
                    <div class="flex items-center justify-between gap-3">
                      <span class="inv-flow-label">Select client</span>
                      <span class="text-[10px] text-secondary/50" data-flow-meta="1">—</span>
                    </div>
                    <div class="flex gap-2 mt-2.5 flex-wrap" data-flow-panel="1" hidden>
                      <span class="text-[11px] rounded-full border border-stroke-1 bg-primary/5 text-primary px-3 py-1 font-medium">Acme Studio</span>
                      <span class="text-[11px] rounded-full border border-stroke-1 px-3 py-1 text-secondary/60">Bright Co</span>
                      <span class="text-[11px] rounded-full border border-stroke-1 px-3 py-1 text-secondary/60">Nova Labs</span>
                    </div>
                  </div>
                </div>

                <div class="inv-flow-step" data-flow-step="2">
                  <span class="inv-flow-badge">2</span>
                  <div class="grow" style="min-width:0;overflow:hidden">
                    <div class="flex items-center justify-between gap-3">
                      <span class="inv-flow-label">Import billable tasks</span>
                      <span class="text-[10px] text-secondary/50" data-flow-meta="2">—</span>
                    </div>
                    <div class="mt-2.5 space-y-1.5" data-flow-panel="2" hidden>
                      <div class="mini-inv-task"><span class="inv-check is-done"><svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></span>Landing page redesign — $1,200</div>
                      <div class="mini-inv-task"><span class="inv-check is-done"><svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></span>API integration — 6h × $85</div>
                      <div class="mini-inv-task"><span class="inv-check is-done"><svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></span>Content upload — 4h × $85</div>
                    </div>
                  </div>
                </div>

                <div class="inv-flow-step" data-flow-step="3">
                  <span class="inv-flow-badge">3</span>
                  <div class="grow" style="min-width:0;overflow:hidden">
                    <div class="flex items-center justify-between gap-3">
                      <span class="inv-flow-label">Invoice generated</span>
                      <span class="inv-status-pill" data-flow-pill>—</span>
                    </div>
                  </div>
                </div>

                <div class="rounded-xl border border-stroke-1 bg-background-3 p-4 mt-4" data-flow-invoice hidden>
                  <div class="flex items-center justify-between mb-3">
                    <span class="text-tagline-2 font-semibold">INV-0047 · Acme Studio</span>
                    <span class="text-tagline-2 text-secondary/60">Net 14</span>
                  </div>
                  <div class="space-y-1.5">
                    <div class="inv-line-row is-shown"><span>Landing page redesign</span><span>$1,200.00</span></div>
                    <div class="inv-line-row is-shown"><span>API integration (6h × $85)</span><span>$510.00</span></div>
                    <div class="inv-line-row is-shown"><span>Content upload (4h × $85)</span><span>$340.00</span></div>
                    <div class="inv-line-row is-shown" style="padding-top:8px;border-top:1px dashed #e4e4e7"><span class="text-secondary/60">Tax (8%)</span><span class="text-secondary/60">$164.00</span></div>
                    <div class="inv-line-row is-shown inv-line-total"><span>Total due</span><span class="text-primary">$2,214.00</span></div>
                  </div>
                  <div class="flex items-center justify-between mt-4 pt-3 border-t border-stroke-1">
                    <span class="text-[10px] text-secondary/50">Due date auto-added to your calendar</span>
                    <a href="/register" class="btn-md-v2 btn-primary-v2 !h-8 !px-4 text-[12px] inline-flex items-center gap-1.5 rounded-full font-medium">Send — free</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      </div>

      <!-- =========================
           Testimonials
      ===========================-->
      <section class="stak-section bg-white">
        <div class="main-container">
          <div class="stak-head">
            <span class="badge badge-white-v2 uppercase">Real stories</span>
            <h2>Trusted by the way you work.</h2>
          </div>

          <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3 stak-testimonials items-stretch">
            <div class="stak-quote-featured rounded-2xl border border-stroke-1 p-6 lg:p-8 md:col-span-2 xl:col-span-1 xl:row-span-1 flex flex-col">
              <div class="flex gap-1 text-primary mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
              </div>
              <p class="mb-6 text-heading-6 font-medium text-secondary leading-snug">
                "I've tried a dozen CRMs. STAK is the only one that doesn't get in my way. Clients, invoices, payments — all in one clean screen."
              </p>
              <div class="flex items-center gap-3 mt-auto">
                <span class="testimonial-avatar t-orange">AR</span>
                <div>
                  <p class="text-tagline-1 font-semibold">Alex Rivera</p>
                  <p class="text-tagline-2 text-secondary/70">Freelance Designer</p>
                </div>
              </div>
            </div>

            <div class="rounded-2xl border border-stroke-1 p-6 lg:p-8 bg-white flex flex-col">
              <div class="flex gap-1 text-primary mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
              </div>
              <p class="mb-6">"We run a small studio with 5 people. STAK replaced three separate tools. The undo-delete feature alone saved us once."</p>
              <div class="flex items-center gap-3 mt-auto">
                <span class="testimonial-avatar t-violet">MC</span>
                <div>
                  <p class="text-tagline-1 font-semibold">Maya Chen</p>
                  <p class="text-tagline-2 text-secondary/70">Studio Owner</p>
                </div>
              </div>
            </div>

            <div class="rounded-2xl border border-stroke-1 p-6 lg:p-8 bg-white flex flex-col">
              <div class="flex gap-1 text-primary mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z" /></svg>
              </div>
              <p class="mb-6">"I was spending more time managing my CRM than doing actual work. STAK changed that. Minimal, fast, dead simple."</p>
              <div class="flex items-center gap-3 mt-auto">
                <span class="testimonial-avatar t-teal">JO</span>
                <div>
                  <p class="text-tagline-1 font-semibold">James Okafor</p>
                  <p class="text-tagline-2 text-secondary/70">Freelance Developer</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- =========================
           Pricing
      ===========================-->
      <section class="stak-section bg-white" id="pricing">
        <div class="main-container">
          <div class="stak-head">
            <span class="badge badge-white-v2 uppercase">Pricing</span>
            <h2>Built for the solo founder.</h2>
            <p>Currently free for everyone while STAK is in development.</p>
          </div>

          <div class="grid gap-6 lg:grid-cols-3 stak-pricing">
            <div class="rounded-2xl border border-stroke-1 p-6 lg:p-8 bg-white flex flex-col">
              <h3 class="text-heading-6 md:text-heading-5 mb-1">Freelancer</h3>
              <p class="text-tagline-2 mb-6">For solo operators</p>
              <div class="flex items-baseline gap-1 mb-6">
                <span class="text-heading-3 font-medium">$0</span>
                <span class="text-tagline-1">/month</span>
              </div>
              <ul class="space-y-3 mb-8 text-tagline-1">
                <li class="flex items-start gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 text-primary shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg> Unlimited clients</li>
                <li class="flex items-start gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 text-primary shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg> Unlimited projects &amp; tasks</li>
                <li class="flex items-start gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 text-primary shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg> Unlimited invoices</li>
                <li class="flex items-start gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 text-primary shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg> Payment tracking</li>
              </ul>
              <a href="/register" class="btn-xl-v2 btn-gray-v2 inline-flex h-12 w-full items-center justify-center rounded-full text-center font-medium mt-auto">Get started</a>
            </div>

            <div class="rounded-2xl border-2 border-primary/70 p-6 lg:p-8 shadow-lg relative pricing-featured flex flex-col">
              <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-primary px-4 py-1 text-xs font-semibold text-white uppercase tracking-wide">Most popular</span>
              <h3 class="text-heading-6 md:text-heading-5 mb-1">Studio</h3>
              <p class="text-tagline-2 mb-6">Best for small teams &amp; agencies</p>
              <div class="flex items-baseline gap-1 mb-6">
                <span class="text-heading-3 font-medium">$0</span>
                <span class="text-tagline-1">/month</span>
              </div>
              <ul class="space-y-3 mb-8 text-tagline-1">
                <li class="flex items-start gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 text-primary shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg> Everything in Freelancer</li>
                <li class="flex items-start gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 text-primary shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg> All features unlocked</li>
                <li class="flex items-start gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 text-primary shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg> No limits</li>
                <li class="flex items-start gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 text-primary shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg> Priority support</li>
              </ul>
              <a href="/register" class="btn-xl-v2 btn-primary-v2 inline-flex h-12 w-full items-center justify-center rounded-full text-center font-medium mt-auto">Start free</a>
            </div>

            <div class="rounded-2xl border border-stroke-1 p-6 lg:p-8 bg-white flex flex-col">
              <h3 class="text-heading-6 md:text-heading-5 mb-1">Enterprise</h3>
              <p class="text-tagline-2 mb-6">For growing teams &amp; businesses</p>
              <div class="flex items-baseline gap-1 mb-6">
                <span class="text-heading-3 font-medium">Contact</span>
              </div>
              <ul class="space-y-3 mb-8 text-tagline-1">
                <li class="flex items-start gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 text-primary shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg> Everything in Studio</li>
                <li class="flex items-start gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 text-primary shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg> Custom onboarding</li>
                <li class="flex items-start gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 text-primary shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg> SSO &amp; advanced security</li>
                <li class="flex items-start gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 text-primary shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg> Dedicated support</li>
              </ul>
              <a href="/register" class="btn-xl-v2 btn-gray-v2 inline-flex h-12 w-full items-center justify-center rounded-full text-center font-medium mt-auto">Contact sales</a>
            </div>
          </div>
        </div>
      </section>

      <!-- =========================
           FAQ
      ===========================-->
      <section class="stak-section bg-white" id="faqs">
        <div class="main-container max-w-[820px]">
          <div class="stak-head">
            <span class="badge badge-white-v2 uppercase">FAQ</span>
            <h2>We've got answers.</h2>
          </div>

          <div class="divide-y divide-stroke-1 border-y border-stroke-1">
            <details class="group py-6" open>
              <summary class="faq-summary flex cursor-pointer items-center justify-between gap-4 text-heading-6 md:text-heading-5 font-medium list-none">
                What is STAK?
                <span class="faq-icon inline-flex size-8 items-center justify-center rounded-full border border-stroke-1 bg-background-3">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
                </span>
              </summary>
              <div class="faq-content">
                <div>
                  <p class="pt-4 pr-12 text-tagline-1">STAK is a minimalist CRM for freelancers, studios and small teams. It helps you manage clients, projects, tasks, invoices and payments — all in one clean interface.</p>
                </div>
              </div>
            </details>

            <details class="group py-6">
              <summary class="faq-summary flex cursor-pointer items-center justify-between gap-4 text-heading-6 md:text-heading-5 font-medium list-none">
                Is it free?
                <span class="faq-icon inline-flex size-8 items-center justify-center rounded-full border border-stroke-1 bg-background-3">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
                </span>
              </summary>
              <div class="faq-content">
                <div>
                  <p class="pt-4 pr-12 text-tagline-1">Yes, STAK is currently free while in development. There are no limits on clients, projects, invoices or payments. If pricing changes, existing users will be grandfathered.</p>
                </div>
              </div>
            </details>

            <details class="group py-6">
              <summary class="faq-summary flex cursor-pointer items-center justify-between gap-4 text-heading-6 md:text-heading-5 font-medium list-none">
                Can I export my data?
                <span class="faq-icon inline-flex size-8 items-center justify-center rounded-full border border-stroke-1 bg-background-3">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
                </span>
              </summary>
              <div class="faq-content">
                <div>
                  <p class="pt-4 pr-12 text-tagline-1">Absolutely. Your data is yours. You can export all your clients, projects, invoices and payments at any time.</p>
                </div>
              </div>
            </details>

            <details class="group py-6">
              <summary class="faq-summary flex cursor-pointer items-center justify-between gap-4 text-heading-6 md:text-heading-5 font-medium list-none">
                What makes it different from other CRMs?
                <span class="faq-icon inline-flex size-8 items-center justify-center rounded-full border border-stroke-1 bg-background-3">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
                </span>
              </summary>
              <div class="faq-content">
                <div>
                  <p class="pt-4 pr-12 text-tagline-1">Most CRMs are packed with features you don't need. STAK focuses on four pillars: clients, projects, tasks and money. No feeds, no animations, no distractions — just clean tables and forms.</p>
                </div>
              </div>
            </details>
          </div>
        </div>
      </section>

      <!-- =========================
           Final CTA
      ===========================-->
      <section class="stak-section bg-white">
        <div class="main-container">
          <div class="cta-final rounded-3xl px-6 py-12 lg:px-16 lg:py-16 text-center overflow-hidden relative">
            <h2 class="max-w-[680px] mx-auto mb-5">Ready to simplify your workflow?</h2>
            <p class="max-w-[520px] mx-auto mb-8 text-secondary/70">
              No sign-up friction. No credit card. Just a clean CRM that works.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
              <a href="/register" class="btn-xl-v2 btn-primary-v2 inline-flex h-12 items-center justify-center rounded-full px-7 font-medium">Create free account</a>
              <a href="/login" class="btn-xl-v2 btn-gray-v2 inline-flex h-12 items-center justify-center rounded-full px-7 font-medium">Log in</a>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- =========================
         Footer
    ===========================-->
    <footer class="footer footer-three bg-background-2 relative overflow-hidden">
      <div class="footer-bg-glow" aria-hidden="true"></div>
      <div class="main-container relative">
        <div class="grid grid-cols-12 gap-x-0 gap-y-16 pt-16 pb-16 lg:gap-x-8 xl:pt-[100px]">
          <div class="col-span-12 lg:col-span-4">
            <div class="xl:max-w-[306px]">
              <figure>
                <img src="{{ asset(config('logos.full_color_dark_wordmark')) }}" alt="STAK" style="height:36px;width:auto" />
              </figure>
              <p class="text-secondary mt-4 mb-7">
                A minimalist CRM for freelancers, studios and small teams. People, projects, tasks
                and money — nothing more.
              </p>
              <div class="flex items-center gap-3">
                <a href="#" class="footer-social-link" aria-label="Facebook">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" /></svg>
                </a>
                <div class="bg-stroke-1 h-5 w-px"></div>
                <a href="#" class="footer-social-link" aria-label="Instagram">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><rect x="1" y="1" width="14" height="14" rx="4" class="stroke-secondary" stroke-width="1.5" /><circle cx="8" cy="8" r="3" class="stroke-secondary" stroke-width="1.5" /><circle cx="11.5" cy="4.5" r="1" class="fill-secondary" /></svg>
                </a>
                <div class="bg-stroke-1 h-5 w-px"></div>
                <a href="#" class="footer-social-link" aria-label="YouTube">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="14" viewBox="0 0 22 16" fill="none"><rect x="1" y="1" width="20" height="14" rx="4" class="stroke-secondary" stroke-width="1.5" /><path d="M10 5.2 13.6 8 10 10.8V5.2Z" class="fill-secondary" /></svg>
                </a>
                <div class="bg-stroke-1 h-5 w-px"></div>
                <a href="#" class="footer-social-link" aria-label="LinkedIn">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6ZM6 9H2v12h4V9ZM4 4a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z" /></svg>
                </a>
              </div>
            </div>
          </div>

          <div class="col-span-12 grid grid-cols-12 gap-x-0 gap-y-8 lg:col-span-8">
            <div class="col-span-12 md:col-span-4">
              <div class="space-y-8">
                <p class="sm:text-heading-6 text-tagline-1 text-secondary font-normal">Product</p>
                <ul class="space-y-5">
                  <li><a href="#features" class="footer-link-v2">Features</a></li>
                  <li><a href="#calendar" class="footer-link-v2">Deadline calendar</a></li>
                  <li><a href="#invoicing" class="footer-link-v2">Invoicing</a></li>
                  <li><a href="#pricing" class="footer-link-v2">Pricing</a></li>
                </ul>
              </div>
            </div>
            <div class="col-span-12 md:col-span-4">
              <div class="space-y-8">
                <p class="sm:text-heading-6 text-tagline-1 text-secondary font-normal">Support</p>
                <ul class="space-y-5">
                  <li><a href="#faqs" class="footer-link-v2">FAQ</a></li>
                  <li><a href="#" class="footer-link-v2">Documentation</a></li>
                  <li><a href="#" class="footer-link-v2">Tutorials</a></li>
                  <li><a href="#" class="footer-link-v2">Contact</a></li>
                </ul>
              </div>
            </div>
            <div class="col-span-12 md:col-span-4">
              <div class="space-y-8">
                <p class="sm:text-heading-6 text-tagline-1 text-secondary font-normal">Account</p>
                <ul class="space-y-5">
                  <li><a href="/login" class="footer-link-v2">Log in</a></li>
                  <li><a href="/register" class="footer-link-v2">Create account</a></li>
                  <li><a href="#" class="footer-link-v2">Terms &amp; conditions</a></li>
                  <li><a href="#" class="footer-link-v2">Privacy policy</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="relative overflow-hidden pt-6 pb-[60px] text-center">
          <div class="footer-divider bg-stroke-2 absolute top-0 right-0 left-0 mx-auto h-px w-full"></div>
          <p class="text-secondary/60">Copyright &copy; STAK — smart application for modern business</p>
        </div>
      </div>
    </footer>

    <script src="./assets/main.js"></script>

    <script>
      (function () {
        var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        /* ---------- announcement bar ---------- */
        var closeTopNav = document.querySelector('.close-top-nav');
        var topNav = document.querySelector('.top-nav');
        var headerBar = document.querySelector('.header-one');
        if (closeTopNav && topNav) {
          closeTopNav.addEventListener('click', function () {
            topNav.style.display = 'none';
            if (headerBar) headerBar.classList.remove('has-top-nav');
          });
        }

        /* ---------- mobile menu ---------- */
        var sidebar = document.querySelector('.sidebar');
        var openBtn = document.querySelector('.nav-hamburger');
        var closeBtn = document.querySelector('.nav-hamburger-close');
        if (openBtn && sidebar) {
          openBtn.addEventListener('click', function () { sidebar.classList.remove('translate-x-full'); });
        }
        if (closeBtn && sidebar) {
          closeBtn.addEventListener('click', function () { sidebar.classList.add('translate-x-full'); });
        }
        document.querySelectorAll('.mobile-menu-toggle').forEach(function (btn) {
          btn.addEventListener('click', function () {
            var key = btn.getAttribute('data-menu');
            var sub = document.querySelector('.mobile-submenu[data-submenu="' + key + '"]');
            if (!sub) return;
            var open = sub.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
          });
        });
        document.querySelectorAll('.sidebar a').forEach(function (a) {
          a.addEventListener('click', function () {
            if (sidebar) sidebar.classList.add('translate-x-full');
          });
        });

        /* ---------- pillars tabs ---------- */
        var tabs = Array.prototype.slice.call(document.querySelectorAll('.stak-tab'));
        var panels = Array.prototype.slice.call(document.querySelectorAll('.stak-panel'));
        var underline = document.getElementById('stak-tab-underline');
        var featuresSection = document.getElementById('features');
        var pillarsPin = document.getElementById('pillars-pin');
        var pillarIndex = 0;
        var pillarLockUntil = 0;
        var PILLAR_LOCK = 1200;
        var PILLAR_STEP_VH = 0.8;
        var scrollTicking = false;

        var startInvFlow = function () {};
        var stopInvFlow = function () {};

        function moveUnderline(tab) {
          if (!underline || !tab) return;
          underline.style.left = tab.offsetLeft + 'px';
          underline.style.width = tab.offsetWidth + 'px';
        }

        function equalisePanels() {
          if (!panels.length) return;
          if (window.innerWidth < 1024) {
            panels.forEach(function (p) { p.style.minHeight = ''; });
            return;
          }
          panels.forEach(function (p) { p.style.display = 'block'; p.style.visibility = 'hidden'; });
          var max = 0;
          panels.forEach(function (p) { max = Math.max(max, p.offsetHeight); });
          panels.forEach(function (p) {
            p.style.display = '';
            p.style.visibility = '';
            p.style.minHeight = max ? max + 'px' : '';
          });
        }

        function selectTab(tab, quiet) {
          var key = tab.getAttribute('data-tab');
          var i = tabs.indexOf(tab);
          if (i > -1) pillarIndex = i;
          tabs.forEach(function (t) {
            t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
          });
          panels.forEach(function (p) {
            p.classList.toggle('is-active', p.getAttribute('data-panel') === key);
          });
          moveUnderline(tab);
          if (key === 'money') { startInvFlow(); } else { stopInvFlow(); }
          if (!quiet) equalisePanels();
        }

        function pillarsPinned() {
          return !prefersReduced && window.innerWidth >= 1024 && !!pillarsPin;
        }

        function pillarsTravel() {
          if (!pillarsPin || !featuresSection) return 0;
          return pillarsPin.offsetHeight - featuresSection.offsetHeight;
        }

        function layoutPillarsPin() {
          if (!pillarsPin || !featuresSection) return;
          if (!pillarsPinned()) {
            pillarsPin.style.height = '';
            featuresSection.classList.remove('stak-pillars-sticky');
            return;
          }
          featuresSection.classList.add('stak-pillars-sticky');
          var stickyH = featuresSection.offsetHeight;
          var vh = window.innerHeight || document.documentElement.clientHeight;
          var step = Math.round(Math.max(vh * PILLAR_STEP_VH, 320));
          pillarsPin.style.height = (stickyH + step * tabs.length) + 'px';
        }

        function pillarFromScroll() {
          if (prefersReduced || !pillarsPin || !featuresSection || tabs.length < 2) return;
          if (!pillarsPinned()) return;

          var travel = pillarsTravel();
          if (travel <= 0) return;

          var progress = -pillarsPin.getBoundingClientRect().top / travel;
          if (progress < 0) progress = 0;
          if (progress > 1) progress = 1;

          var idx = Math.min(tabs.length - 1, Math.floor(progress * tabs.length));
          if (idx !== pillarIndex) selectTab(tabs[idx], true);
        }

        function onPillarScroll() {
          if (scrollTicking) return;
          scrollTicking = true;
          window.requestAnimationFrame(function () {
            scrollTicking = false;
            if (Date.now() < pillarLockUntil) return;
            pillarFromScroll();
          });
        }

        tabs.forEach(function (tab) {
          tab.addEventListener('click', function () {
            var i = tabs.indexOf(tab);
            if (i < 0) return;
            selectTab(tab);
            pillarLockUntil = Date.now() + PILLAR_LOCK;

            if (!pillarsPinned()) return;
            var travel = pillarsTravel();
            if (travel <= 0) return;

            var wrapperTop = pillarsPin.getBoundingClientRect().top +
              (window.pageYOffset || document.documentElement.scrollTop || 0);
            window.scrollTo({
              top: Math.round(wrapperTop + ((i + 0.5) / tabs.length) * travel),
              behavior: 'smooth'
            });
            pillarLockUntil = Date.now() + PILLAR_LOCK;
          });
        });

        if (tabs.length) {
          selectTab(tabs[0]);
          equalisePanels();
          layoutPillarsPin();
          pillarFromScroll();

          window.addEventListener('scroll', onPillarScroll, { passive: true });
          window.addEventListener('resize', function () {
            var active = document.querySelector('.stak-tab[aria-selected="true"]');
            moveUnderline(active);
            equalisePanels();
            layoutPillarsPin();
            pillarFromScroll();
          });
          window.addEventListener('load', function () {
            equalisePanels();
            layoutPillarsPin();
            pillarFromScroll();
          });

          document.addEventListener('visibilitychange', function () {
            if (!document.hidden) pillarFromScroll();
          });
        }

        /* ---------- 1. mini month calendar ---------- */
        var CAL_COLORS = { task: '#2563eb', invoice: '#f59e0b', project: '#ef4444' };

        var mockToday = new Date();
        mockToday.setHours(0, 0, 0, 0);

        function isoKey(d) {
          return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        }

        function buildCalItems() {
          function inDays(n) { var d = new Date(mockToday); d.setDate(mockToday.getDate() + n); return isoKey(d); }
          return [
            { date: inDays(-1), type: 'invoice', overdue: true },
            { date: inDays(0), type: 'task', overdue: false },
            { date: inDays(0), type: 'invoice', overdue: false },
            { date: inDays(1), type: 'task', overdue: false },
            { date: inDays(2), type: 'project', overdue: false },
            { date: inDays(2), type: 'task', overdue: false },
            { date: inDays(4), type: 'invoice', overdue: false },
            { date: inDays(6), type: 'task', overdue: false },
            { date: inDays(9), type: 'project', overdue: false }
          ];
        }

        var calItems = buildCalItems();
        var calCursor = new Date(mockToday);
        var calGrid = document.getElementById('mini-cal-grid');
        var calLabel = document.getElementById('mini-cal-label');

        function makeCell(date, isOut) {
          var key = isoKey(date);
          var cellItems = calItems.filter(function (it) { return it.date === key; });

          var btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'mini-cal-cell' + (isOut ? ' is-out' : '') + (date.getTime() === mockToday.getTime() ? ' is-today' : '');
          btn.setAttribute('aria-label', date.toDateString());

          var num = document.createElement('span');
          num.className = 'mini-cal-num';
          num.textContent = date.getDate();
          btn.appendChild(num);

          if (cellItems.length) {
            var dots = document.createElement('span');
            dots.className = 'mini-cal-dots';
            cellItems.slice(0, 3).forEach(function (it) {
              var dot = document.createElement('span');
              dot.className = 'mini-cal-dot';
              dot.style.background = it.overdue ? '#ef4444' : CAL_COLORS[it.type];
              dots.appendChild(dot);
            });
            if (cellItems.length > 3) {
              var more = document.createElement('span');
              more.className = 'mini-cal-over';
              more.textContent = '+' + (cellItems.length - 3);
              dots.appendChild(more);
            }
            btn.appendChild(dots);
          }

          return btn;
        }

        function renderCalendar() {
          if (!calGrid || !calLabel) return;
          var year = calCursor.getFullYear();
          var month = calCursor.getMonth();
          var MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];
          calLabel.textContent = MONTHS[month] + ' ' + year;

          while (calGrid.firstChild) { calGrid.removeChild(calGrid.firstChild); }

          ['Mo','Tu','We','Th','Fr','Sa','Su'].forEach(function (dow) {
            var el = document.createElement('div');
            el.className = 'mini-cal-dow';
            el.textContent = dow;
            calGrid.appendChild(el);
          });

          var startOffset = (new Date(year, month, 1).getDay() + 6) % 7;
          var daysInMonth = new Date(year, month + 1, 0).getDate();

          for (var lead = startOffset; lead >= 1; lead--) {
            calGrid.appendChild(makeCell(new Date(year, month, 1 - lead), true));
          }
          for (var d = 1; d <= daysInMonth; d++) {
            calGrid.appendChild(makeCell(new Date(year, month, d), false));
          }
          var used = startOffset + daysInMonth;
          var trailing = (7 - (used % 7)) % 7;
          for (var j = 1; j <= trailing; j++) {
            calGrid.appendChild(makeCell(new Date(year, month + 1, j), true));
          }
        }

        var prevBtn = document.getElementById('mini-cal-prev');
        var nextBtn = document.getElementById('mini-cal-next');
        if (prevBtn) { prevBtn.addEventListener('click', function () { calCursor.setMonth(calCursor.getMonth() - 1); renderCalendar(); }); }
        if (nextBtn) { nextBtn.addEventListener('click', function () { calCursor.setMonth(calCursor.getMonth() + 1); renderCalendar(); }); }
        renderCalendar();

        (function () {
          var MONTHS_SHORT = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
          var calToday = document.getElementById('hero-cal-today');
          if (calToday) {
            calToday.textContent = 'Today is ' + MONTHS_SHORT[mockToday.getMonth()] + ' ' + mockToday.getDate() +
              ' — ' + mockToday.getFullYear();
          }
        })();

        /* ---------- 2. invoice automation flow (scroll-driven) ---------- */
        var invFlow = document.getElementById('inv-flow');
        if (invFlow) {
          var invPin = document.getElementById('inv-pin');
          var invSection = document.getElementById('invoicing');
          var INV_STEPS = 4;
          var INV_STEP_VH = 0.7;
          var invStepIndex = 0;
          var invTicking = false;

          function flowReset() {
            Array.prototype.forEach.call(invFlow.querySelectorAll('[data-flow-step]'), function (s) {
              s.classList.remove('is-active');
            });
            Array.prototype.forEach.call(invFlow.querySelectorAll('[data-flow-panel]'), function (p) {
              p.hidden = true;
            });
            Array.prototype.forEach.call(invFlow.querySelectorAll('[data-flow-meta]'), function (m) {
              m.textContent = '—';
            });
            var pill = invFlow.querySelector('[data-flow-pill]');
            if (pill) { pill.textContent = '—'; pill.classList.remove('is-ready', 'is-sent'); }
            var invoice = invFlow.querySelector('[data-flow-invoice]');
            if (invoice) invoice.hidden = true;
            Array.prototype.forEach.call(invFlow.querySelectorAll('.inv-line-row'), function (r) {
              r.classList.remove('is-shown');
            });
          }

          function flowStep(n) {
            var step = invFlow.querySelector('[data-flow-step="' + n + '"]');
            if (step) step.classList.add('is-active');

            if (n === 1) {
              var panel1 = invFlow.querySelector('[data-flow-panel="1"]');
              if (panel1) panel1.hidden = false;
            }
            if (n === 2) {
              var panel1b = invFlow.querySelector('[data-flow-panel="1"]');
              if (panel1b) panel1b.hidden = true;
              var meta1 = invFlow.querySelector('[data-flow-meta="1"]');
              if (meta1) meta1.textContent = 'Acme Studio';
              var panel2 = invFlow.querySelector('[data-flow-panel="2"]');
              if (panel2) panel2.hidden = false;
            }
            if (n === 3) {
              var panel2b = invFlow.querySelector('[data-flow-panel="2"]');
              if (panel2b) panel2b.hidden = true;
              var meta2 = invFlow.querySelector('[data-flow-meta="2"]');
              if (meta2) meta2.textContent = '3 tasks · 10h';
              var pill = invFlow.querySelector('[data-flow-pill]');
              if (pill) { pill.textContent = 'READY'; pill.classList.add('is-ready'); }
              var invoice = invFlow.querySelector('[data-flow-invoice]');
              if (invoice) invoice.hidden = false;
            }
            if (n === 4) {
              var steps = invFlow.querySelectorAll('[data-flow-step]');
              if (steps.length) steps[steps.length - 1].classList.add('is-active');
              var pill4 = invFlow.querySelector('[data-flow-pill]');
              if (pill4) { pill4.textContent = 'SENT'; pill4.classList.remove('is-ready'); pill4.classList.add('is-sent'); }
            }
          }

          function invShowStep(n) {
            flowReset();
            for (var i = 1; i <= n; i++) flowStep(i);
            if (n >= 3) {
              Array.prototype.forEach.call(invFlow.querySelectorAll('.inv-line-row'), function (r) {
                r.classList.add('is-shown');
              });
            }
          }

          function invPinned() {
            return !prefersReduced && window.innerWidth >= 1024 && !!invPin;
          }

          function layoutInvPin() {
            if (!invPin || !invSection) return;
            if (!invPinned()) {
              invPin.style.height = '';
              invSection.classList.remove('stak-inv-sticky');
              if (!prefersReduced) {
                invShowStep(INV_STEPS);
                invStepIndex = INV_STEPS;
              }
              return;
            }
            invSection.classList.add('stak-inv-sticky');
            var stickyH = invSection.offsetHeight;
            var vh = window.innerHeight || document.documentElement.clientHeight;
            var step = Math.round(Math.max(vh * INV_STEP_VH, 320));
            invPin.style.height = (stickyH + step * INV_STEPS) + 'px';
          }

          function invFromScroll() {
            if (!invPinned() || !invSection) return;
            var travel = invPin.offsetHeight - invSection.offsetHeight;
            if (travel <= 0) return;

            var progress = -invPin.getBoundingClientRect().top / travel;
            if (progress < 0) progress = 0;
            if (progress > 1) progress = 1;

            var idx = Math.min(INV_STEPS, Math.floor(progress * INV_STEPS) + 1);
            if (idx !== invStepIndex) {
              invStepIndex = idx;
              invShowStep(idx);
            }
          }

          function onInvScroll() {
            if (invTicking) return;
            invTicking = true;
            window.requestAnimationFrame(function () {
              invTicking = false;
              invFromScroll();
            });
          }

          if (prefersReduced) {
            invShowStep(INV_STEPS);
          } else {
            layoutInvPin();
            invFromScroll();

            window.addEventListener('scroll', onInvScroll, { passive: true });
            window.addEventListener('resize', function () {
              layoutInvPin();
              invFromScroll();
            });
            window.addEventListener('load', function () {
              layoutInvPin();
              invFromScroll();
            });
          }
        }

        /* ---------- 4. scroll reveal ---------- */
        if ('IntersectionObserver' in window) {
          var targets = document.querySelectorAll(
            '.stak-head, .stak-features, .stak-testimonials, .stak-pricing, .stak-band, .stak-marquee'
          );
          targets.forEach(function (el) { el.classList.add('stak-reveal'); });

          var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
              if (entry.isIntersecting) {
                entry.target.classList.add('stak-reveal-visible');
                observer.unobserve(entry.target);
              }
            });
          }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

          targets.forEach(function (el) { observer.observe(el); });
        }
      })();
    </script>
  </body>
</html>