<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#1c2b25">
    <link rel="icon" type="image/svg+xml" href="{{ asset('usahakita-mark.svg') }}">
  <meta name="description" content="UsahaKita POS Builder — bangun aplikasi kasir Android sesuai identitas dan kebutuhan tokomu, tanpa coding.">
  <title>UsahaKita — Kasir yang terasa milikmu</title>
  <style>
    :root {
      --forest: #1c2b25;
      --forest-2: #263a30;
      --cream: #f3eee4;
      --paper: #fffdf8;
      --lime: #d9ef59;
      --orange: #eb7950;
      --ink: #1c2b25;
      --muted: #68776f;
      --line: rgba(28,43,37,.17);
      --shadow: 0 24px 60px rgba(9, 19, 14, .16);
      --radius: 24px;
      --max: 1240px;
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      margin: 0;
      color: var(--ink);
      background: var(--cream);
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      line-height: 1.55;
      -webkit-font-smoothing: antialiased;
    }
    a { color: inherit; text-decoration: none; }
    button { font: inherit; }
    .container { width: min(var(--max), calc(100% - 48px)); margin-inline: auto; }
    .eyebrow {
      display: inline-flex; align-items: center; gap: 10px;
      color: var(--orange); font-size: .76rem; font-weight: 850;
      letter-spacing: .16em; text-transform: uppercase;
    }
    .eyebrow::before { content: ""; width: 24px; height: 2px; background: currentColor; }
    .section { padding: 112px 0; }
    .section-head { max-width: 720px; margin-bottom: 48px; }
    .section-head h2 {
      margin: 16px 0 14px; font-size: clamp(2.3rem, 5vw, 4.3rem);
      line-height: .99; letter-spacing: -.065em; font-weight: 900;
    }
    .section-head p { color: var(--muted); font-size: 1.08rem; max-width: 620px; }
    .accent { color: var(--orange); }
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 11px;
      min-height: 54px; padding: 0 23px; border: 1px solid transparent;
      border-radius: 13px; background: var(--lime); color: var(--forest);
      font-weight: 850; cursor: pointer; transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
    }
    .btn:hover { transform: translateY(-3px); box-shadow: 0 12px 24px rgba(0,0,0,.13); }
    .btn:focus-visible, a:focus-visible { outline: 3px solid var(--orange); outline-offset: 4px; }
    .btn-dark { background: var(--forest); color: var(--paper); }
    .btn-outline { background: transparent; border-color: var(--line); color: var(--forest); }
    .google-mark {
      display: grid; place-items: center; width: 23px; height: 23px; border-radius: 50%;
      background: white; font-weight: 900; font-size: 15px; color: #4285f4;
    }

    /* Navigation */
    .nav-wrap { position: absolute; inset: 0 0 auto; z-index: 10; }
    .nav {
      min-height: 88px; display: flex; align-items: center; justify-content: space-between;
    }
    .brand { display: inline-flex; align-items: center; gap: 12px; font-size: 1.2rem; font-weight: 950; letter-spacing: -.045em; }
    .brand-mark {
      width: 39px; height: 39px; display: grid; place-items: center;
      background: var(--forest); color: var(--lime); border-radius: 11px 11px 11px 3px;
      font-size: 1.25rem; font-weight: 950;
    }
    .nav-links { display: flex; align-items: center; gap: 28px; color: #53645b; font-size: .9rem; font-weight: 700; }
    .nav-links a:hover { color: var(--orange); }
    .nav .btn { min-height: 44px; padding-inline: 18px; font-size: .88rem; }

    /* Hero */
    .hero {
      min-height: 790px; display: grid; grid-template-columns: 57.5% 42.5%;
      background: var(--cream); overflow: hidden;
    }
    .hero-left { padding: 160px 7.5vw 70px max(48px, calc((100vw - var(--max))/2)); display: flex; flex-direction: column; }
    .hero-copy { max-width: 760px; margin-top: 30px; }
    .hero h1 {
      margin: 22px 0 24px; font-size: clamp(4rem, 7.1vw, 7.1rem);
      line-height: .86; letter-spacing: -.085em; font-weight: 950;
    }
    .hero-lead { max-width: 590px; color: #64736b; font-size: clamp(1.05rem, 1.5vw, 1.3rem); line-height: 1.6; }
    .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
    .hero-notes { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-top: auto; padding-top: 74px; max-width: 790px; }
    .note { border-top: 1px solid var(--ink); padding-top: 12px; }
    .note strong { display: block; font-size: .95rem; margin-bottom: 5px; }
    .note span { color: var(--muted); font-size: .83rem; line-height: 1.45; display: block; }
    .hero-right {
      position: relative; display: grid; place-items: center; padding: 130px 40px 60px;
      background: var(--forest); isolation: isolate;
    }
    .hero-right::before, .hero-right::after {
      content: ""; position: absolute; z-index: -1; border: 1px solid rgba(217,239,89,.35);
      width: 430px; height: 430px; border-radius: 50%; top: -160px; right: -160px;
      box-shadow: 0 0 0 48px rgba(217,239,89,.045), 0 0 0 96px rgba(217,239,89,.035);
    }
    .hero-right::after { width: 230px; height: 230px; top: auto; right: auto; bottom: -130px; left: -100px; opacity: .5; }
    .login-card {
      width: min(100%, 450px); padding: 42px 40px 38px; background: var(--paper);
      border-radius: 28px; box-shadow: 19px 21px 0 rgba(0,0,0,.28);
      animation: rise .75s both;
    }
    .login-card h2 { margin: 15px 0 10px; font-size: 2.25rem; line-height: 1.02; letter-spacing: -.065em; }
    .login-card > p { color: var(--muted); margin: 0 0 28px; }
    .login-card .btn { width: 100%; min-height: 62px; font-size: 1rem; border: 1px solid var(--forest); }
    .login-safe { display: flex; gap: 11px; border-top: 1px solid var(--line); margin-top: 27px; padding-top: 23px; color: #68776f; font-size: .83rem; }
    .dot { width: 9px; height: 9px; flex: 0 0 9px; border-radius: 50%; background: #75b76c; margin-top: 6px; }
    .login-foot { color: #87928b; font-size: .76rem; margin-top: 20px; }
    .auth-note { margin-top: 14px; font-size: .72rem; color: #9a6a54; }

    /* Problem */
    .problem { background: var(--paper); }
    .problem-grid { display: grid; grid-template-columns: .9fr 1.1fr; gap: 70px; align-items: center; }
    .stat-panel {
      background: var(--forest); color: var(--paper); border-radius: var(--radius);
      padding: 42px; min-height: 310px; display: flex; flex-direction: column; justify-content: space-between;
      position: relative; overflow: hidden;
    }
    .stat-panel::after {
      content: "%"; position: absolute; right: 10px; bottom: -100px; font-size: 18rem;
      line-height: 1; font-weight: 950; color: rgba(217,239,89,.08);
    }
    .stat-number { font-size: clamp(4.7rem, 9vw, 7.5rem); font-weight: 950; line-height: .9; letter-spacing: -.09em; color: var(--lime); }
    .stat-panel p { max-width: 300px; color: #d1d9d3; margin: 14px 0 0; }
    .stat-source { font-size: .76rem; color: #aebbb2; margin-top: 28px; }
    .problem-list { display: grid; grid-template-columns: 1fr 1fr; gap: 28px 25px; }
    .problem-item { border-top: 1px solid var(--line); padding-top: 17px; }
    .problem-item b { color: var(--orange); font-size: .78rem; letter-spacing: .1em; }
    .problem-item h3 { margin: 8px 0 6px; font-size: 1.12rem; }
    .problem-item p { margin: 0; color: var(--muted); font-size: .91rem; }

    /* Process */
    .process { background: var(--cream); }
    .process-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .process-card {
      min-height: 280px; padding: 28px; border: 1px solid var(--line); border-radius: 19px;
      display: flex; flex-direction: column; justify-content: space-between; background: rgba(255,253,248,.48);
    }
    .process-card:nth-child(2) { background: var(--lime); border-color: var(--lime); transform: translateY(22px); }
    .process-index { color: var(--orange); font-weight: 900; letter-spacing: .12em; font-size: .78rem; }
    .process-card h3 { font-size: 1.7rem; letter-spacing: -.055em; margin: 22px 0 8px; }
    .process-card p { color: var(--muted); margin: 0; font-size: .94rem; }
    .process-card:nth-child(2) p { color: #536044; }
    .process-symbol { font-size: 2rem; font-weight: 900; color: var(--forest); }

    /* Product mockup */
    .showcase { background: var(--forest); color: var(--paper); overflow: hidden; }
    .showcase .section-head p { color: #b9c5bc; }
    .showcase .eyebrow { color: var(--lime); }
    .showcase-layout { display: grid; grid-template-columns: .85fr 1.15fr; gap: 65px; align-items: center; }
    .feature-list { display: grid; gap: 0; }
    .feature-row { display: flex; gap: 17px; padding: 18px 0; border-bottom: 1px solid rgba(255,255,255,.15); }
    .feature-icon {
      flex: 0 0 42px; height: 42px; border-radius: 12px; display: grid; place-items: center;
      background: rgba(217,239,89,.13); color: var(--lime); font-size: 1.15rem; font-weight: 900;
    }
    .feature-row h3 { margin: 0 0 3px; font-size: 1rem; }
    .feature-row p { margin: 0; color: #aebbb2; font-size: .86rem; }
    .device-stage { min-height: 520px; position: relative; display: grid; place-items: center; }
    .dashboard {
      width: min(100%, 560px); background: #f8f7f1; color: var(--forest); border-radius: 18px;
      padding: 20px; box-shadow: 0 25px 60px rgba(0,0,0,.25); transform: rotate(-3deg);
    }
    .dash-top { display: flex; align-items: center; justify-content: space-between; padding-bottom: 18px; border-bottom: 1px solid #e3e5dc; }
    .dash-brand { font-weight: 950; letter-spacing: -.04em; }
    .dash-pill { background: #e9f4b0; padding: 6px 10px; border-radius: 99px; font-size: .68rem; font-weight: 800; }
    .dash-label { color: #77847c; font-size: .7rem; margin-top: 18px; }
    .dash-total { font-size: 2rem; font-weight: 950; letter-spacing: -.06em; }
    .dash-items { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 18px; }
    .dash-item { background: white; padding: 12px; border-radius: 12px; border: 1px solid #e9e9e2; }
    .dash-thumb { height: 70px; border-radius: 8px; background: linear-gradient(135deg,#e9d0a7,#c6a077); margin-bottom: 9px; }
    .dash-item:nth-child(2) .dash-thumb { background: linear-gradient(135deg,#e8b28f,#bd6f50); }
    .dash-item:nth-child(3) .dash-thumb { background: linear-gradient(135deg,#c8d9a1,#76916d); }
    .dash-item b { display: block; font-size: .76rem; }
    .dash-item small { color: #78857c; font-size: .7rem; }
    .phone {
      position: absolute; right: -5px; bottom: 0; width: 190px; padding: 9px;
      border: 5px solid #101b16; border-radius: 30px; background: #101b16;
      box-shadow: 0 20px 50px rgba(0,0,0,.35); transform: rotate(7deg);
    }
    .phone-screen { min-height: 330px; background: #f8f7f1; border-radius: 20px; padding: 16px 12px; color: var(--forest); }
    .phone-notch { width: 55px; height: 10px; background: #101b16; border-radius: 0 0 9px 9px; margin: -16px auto 16px; }
    .phone-screen strong { font-size: .92rem; }
    .phone-total { background: var(--forest); color: white; border-radius: 12px; padding: 13px; margin: 13px 0; }
    .phone-total small { color: #bdc9c0; display: block; font-size: .62rem; }
    .phone-total b { color: var(--lime); font-size: 1.15rem; }
    .phone-product { display: flex; align-items: center; justify-content: space-between; padding: 9px 0; border-bottom: 1px solid #e4e7de; font-size: .68rem; }
    .phone-product b { font-size: .7rem; }

    /* Roles */
    .roles { background: var(--paper); }
    .role-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .role-card { border: 1px solid var(--line); border-radius: 20px; padding: 30px; background: var(--cream); }
    .role-card.featured { background: var(--forest); color: var(--paper); border-color: var(--forest); transform: translateY(-12px); }
    .role-tag { color: var(--orange); font-size: .76rem; font-weight: 900; letter-spacing: .12em; }
    .role-card h3 { font-size: 1.75rem; letter-spacing: -.06em; margin: 13px 0 20px; }
    .role-card ul { padding: 0; margin: 0; list-style: none; display: grid; gap: 12px; }
    .role-card li { display: flex; gap: 10px; color: var(--muted); font-size: .9rem; }
    .role-card.featured li { color: #c2cec5; }
    .role-card li::before { content: "✓"; color: #83a64a; font-weight: 950; }

    /* Differentiators / markets */
    .difference { background: var(--cream); }
    .difference-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 60px; align-items: start; }
    .difference-statement { background: var(--lime); padding: 38px; border-radius: 22px; }
    .difference-statement h3 { margin: 0; font-size: clamp(2rem, 4vw, 3.5rem); line-height: .98; letter-spacing: -.07em; }
    .difference-statement p { margin-bottom: 0; color: #526044; max-width: 430px; }
    .difference-points { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
    .difference-point { border-top: 1px solid var(--line); padding-top: 12px; }
    .difference-point b { color: var(--orange); font-size: .75rem; }
    .difference-point h4 { margin: 6px 0; font-size: 1rem; }
    .difference-point p { margin: 0; color: var(--muted); font-size: .83rem; }
    .market-strip { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 54px; }
    .market { padding: 24px; background: var(--paper); border-radius: 16px; min-height: 145px; }
    .market span { color: var(--orange); font-size: 1.5rem; }
    .market h4 { margin: 14px 0 3px; font-size: 1rem; }
    .market p { margin: 0; color: var(--muted); font-size: .8rem; }

    /* Pricing */
    .pricing { background: var(--paper); }
    .pricing-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; align-items: stretch; }
    .price-card { border: 1px solid var(--line); border-radius: 20px; padding: 30px; display: flex; flex-direction: column; }
    .price-card:nth-child(2) { background: var(--forest); color: var(--paper); border-color: var(--forest); }
    .price-name { font-size: .8rem; letter-spacing: .13em; font-weight: 900; color: var(--orange); }
    .price-card h3 { margin: 13px 0 8px; font-size: 2rem; letter-spacing: -.06em; }
    .price-card p { color: var(--muted); min-height: 50px; margin: 0 0 25px; font-size: .9rem; }
    .price-card:nth-child(2) p { color: #bbc8be; }
    .price-detail { font-size: 1.15rem; font-weight: 900; margin-bottom: 22px; }
    .price-card .btn { margin-top: auto; }
    .pricing-note { color: var(--muted); font-size: .8rem; margin-top: 20px; }

    /* CTA footer */
    .final-cta { padding: 92px 0; background: var(--forest); color: var(--paper); text-align: center; position: relative; overflow: hidden; }
    .final-cta::before { content: "U"; position: absolute; font-size: 30rem; line-height: .8; font-weight: 950; color: rgba(217,239,89,.035); left: -20px; bottom: -110px; }
    .final-cta .container { position: relative; }
    .final-cta h2 { max-width: 850px; margin: 18px auto; font-size: clamp(2.6rem, 6vw, 5.2rem); line-height: .96; letter-spacing: -.075em; }
    .final-cta p { color: #b8c5bc; max-width: 590px; margin: 0 auto 27px; }
    footer { background: #14211b; color: #b5c1b8; padding: 28px 0; font-size: .82rem; }
    .footer-inner { display: flex; align-items: center; justify-content: space-between; gap: 20px; }
    footer .brand { color: var(--paper); font-size: 1rem; }
    footer .brand-mark { width: 31px; height: 31px; font-size: 1rem; }

    @keyframes rise { from { opacity: 0; transform: translateY(22px); } to { opacity: 1; transform: translateY(0); } }
    @media (prefers-reduced-motion: no-preference) {
      .reveal { animation: rise .7s both; }
    }
    @media (max-width: 1050px) {
      .hero { grid-template-columns: 1fr 430px; }
      .hero-left { padding-left: 40px; padding-right: 35px; }
      .hero h1 { font-size: clamp(3.8rem, 7vw, 5.7rem); }
      .nav-links { gap: 15px; }
      .showcase-layout { gap: 35px; }
      .phone { right: -15px; }
    }
    @media (max-width: 820px) {
      .container { width: min(100% - 36px, var(--max)); }
      .section { padding: 78px 0; }
      .nav { min-height: 76px; }
      .nav-links { display: none; }
      .hero { display: flex; flex-direction: column; min-height: auto; }
      .hero-left { padding: 125px 24px 48px; min-height: 650px; }
      .hero-copy { margin-top: 28px; }
      .hero h1 { font-size: clamp(4rem, 12vw, 6.3rem); }
      .hero-notes { padding-top: 50px; }
      .hero-right { min-height: 610px; padding: 65px 24px; }
      .login-card { max-width: 460px; }
      .problem-grid, .showcase-layout, .difference-grid { grid-template-columns: 1fr; gap: 35px; }
      .device-stage { min-height: 490px; }
      .process-grid, .role-grid, .pricing-grid { grid-template-columns: 1fr; }
      .process-card:nth-child(2), .role-card.featured { transform: none; }
      .market-strip { grid-template-columns: 1fr 1fr; }
      .price-card p { min-height: auto; }
    }
    @media (max-width: 520px) {
      .container { width: calc(100% - 32px); }
      .nav .btn { min-height: 40px; padding-inline: 13px; font-size: .78rem; }
      .brand { font-size: 1.05rem; }
      .brand-mark { width: 35px; height: 35px; }
      .hero-left { padding: 112px 20px 40px; min-height: 650px; }
      .hero h1 { font-size: clamp(3.55rem, 15vw, 4.8rem); }
      .hero-lead { font-size: 1rem; }
      .hero-notes { grid-template-columns: 1fr; gap: 13px; padding-top: 38px; }
      .note { display: grid; grid-template-columns: 125px 1fr; gap: 8px; }
      .note strong { margin: 0; }
      .hero-right { min-height: 570px; padding: 50px 18px; }
      .login-card { padding: 32px 24px; border-radius: 22px; }
      .login-card h2 { font-size: 2rem; }
      .problem-list, .difference-points { grid-template-columns: 1fr; }
      .stat-panel { padding: 30px; min-height: 275px; }
      .dash-items { gap: 6px; }
      .dash-item { padding: 8px; }
      .dash-thumb { height: 48px; }
      .dashboard { padding: 14px; }
      .phone { width: 155px; right: -4px; }
      .phone-screen { min-height: 300px; padding: 14px 9px; }
      .device-stage { min-height: 430px; }
      .market-strip { grid-template-columns: 1fr 1fr; gap: 8px; }
      .market { padding: 17px; min-height: 135px; }
      .footer-inner { align-items: flex-start; flex-direction: column; }
      .final-cta { padding: 76px 0; }
    }

    /* Reveal dibuat bertahap; konten tetap terlihat tanpa JavaScript. */
    .reveal { opacity: 0; transform: translateY(28px); transition: opacity .7s cubic-bezier(.22,1,.36,1), transform .7s cubic-bezier(.22,1,.36,1); transition-delay: var(--delay, 0ms); }
    .reveal.is-visible { opacity: 1; transform: none; }
    .hero .hero-copy, .hero .hero-notes, .login-card, .section-head, .stat-panel, .problem-item, .process-card, .feature-row, .device-stage, .role-card, .difference-statement, .difference-point, .market, .price-card, .final-cta .container { will-change: transform, opacity; }
    .problem-item:nth-child(even), .difference-point:nth-child(even), .market:nth-child(even) { transform: translateY(18px); }
    .problem-item.reveal.is-visible, .difference-point.reveal.is-visible, .market.reveal.is-visible { transform: none; }
    .section.problem { position: relative; }
    .section.problem::before, .section.showcase::before { content: ""; display: block; width: 100%; height: 1px; margin-bottom: -1px; background: linear-gradient(90deg, transparent, rgba(28,43,37,.18), transparent); }
    .process { clip-path: polygon(0 2%, 100% 0, 100% 98%, 0 100%); }
    .showcase { position: relative; }
    .showcase-layout { position: relative; }
    .device-stage { transform: translateX(18px); }
    .device-stage.reveal.is-visible { transform: translateX(18px); }
    .roles .role-card:nth-child(2) { margin-top: 28px; }
    .pricing .price-card:nth-child(2) { margin-top: -18px; }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      .reveal, .reveal.is-visible, .device-stage, .device-stage.reveal.is-visible { opacity: 1; transform: none; transition: none; }
    }
    @media (max-width: 820px) {
      .process { clip-path: none; }
      .device-stage, .device-stage.reveal.is-visible { transform: none; }
      .roles .role-card:nth-child(2), .pricing .price-card:nth-child(2) { margin-top: 0; }
    }
    @media (max-width: 520px) {
      .hero-right { overflow: hidden; }
      .device-stage { width: 100%; min-height: 410px; overflow: hidden; }
      .dashboard { width: min(100%, 390px); transform: rotate(-2deg) translateX(-8px); }
      .phone { width: clamp(132px, 39vw, 155px); right: -7px; transform: rotate(5deg); }
      .phone-screen { min-height: 285px; }
      .showcase-layout { gap: 18px; }
      .feature-row { padding-block: 15px; }
    }
  </style>
</head>
<body>
  <div class="nav-wrap">
    <nav class="nav container" aria-label="Navigasi utama">
      <a class="brand" href="#beranda" aria-label="UsahaKita beranda">
        <span class="brand-mark">U</span><span>UsahaKita</span>
      </a>
      <div class="nav-links">
        <a href="#solusi">Solusi</a>
        <a href="#fitur">Fitur</a>
        <a href="#akses">Hak akses</a>
        <a href="#paket">Paket</a>
      </div>
      <a class="btn btn-dark" href="#login">Masuk <span aria-hidden="true">↗</span></a>
    </nav>
  </div>

  <main>
    <section class="hero" id="beranda">
      <div class="hero-left">
        <div class="hero-copy">
          <span class="eyebrow">Owner builder / POS offline</span>
          <h1>Kasir yang<br>terasa <span class="accent">milikmu.</span></h1>
          <p class="hero-lead">Rakit konfigurasi toko sekali. UsahaKita mengubahnya menjadi aplikasi kasir yang siap dipakai, bahkan ketika internet sedang tidak bersahabat.</p>
          <div class="hero-actions">
            <a class="btn btn-dark" href="#login">Mulai dengan Google <span aria-hidden="true">↗</span></a>
            <a class="btn btn-outline" href="#solusi">Kenali UsahaKita <span aria-hidden="true">↓</span></a>
          </div>
        </div>
        <div class="hero-notes">
          <div class="note"><strong>01 / Konfigurasi</strong><span>Produk, QRIS, kasir, dan identitas toko dalam satu tempat.</span></div>
          <div class="note"><strong>02 / Offline</strong><span>Transaksi tetap berjalan di perangkat toko.</span></div>
          <div class="note"><strong>03 / APK nyata</strong><span>Build aplikasi Android, bukan sekadar preview browser.</span></div>
        </div>
      </div>
      <div class="hero-right" id="login">
        <div class="login-card">
          <span class="eyebrow">Mulai dari sini</span>
          <h2>Bangun toko<br>pertamamu.</h2>
          <p>Masuk dengan akun Google. Data toko dan akses build akan tersimpan pada akunmu.</p>

          <!-- INTEGRATION POINT:
               Hubungkan tombol ini ke endpoint/alur Google OAuth yang sudah digunakan project.
               Jangan membuat autentikasi palsu. Backend tetap memvalidasi JWT.
               Contoh: ganti href="#" dengan URL login Google dari aplikasi yang sebenarnya. -->
          <a class="btn" href="{{ route('auth.google') }}" id="google-login">
            <span class="google-mark" aria-hidden="true">G</span>
            Lanjutkan dengan Google
          </a>
          <div class="login-safe"><span class="dot"></span><span>Login aman melalui Google OAuth. UsahaKita tidak meminta password Google-mu.</span></div>
          <p class="login-foot">Dengan melanjutkan, kamu menggunakan UsahaKita untuk mengelola konfigurasi toko dan build APK milikmu.</p>
          <p class="auth-note">Catatan integrasi: hubungkan tombol ini ke mekanisme OAuth/JWT yang sudah ada.</p>
        </div>
      </div>
    </section>

    <section class="section problem" id="masalah">
      <div class="container problem-grid">
        <div class="stat-panel">
          <div>
            <span class="eyebrow" style="color:var(--lime)">Konteks UMKM</span>
            <div class="stat-number">58,22%</div>
            <p>responden tidak melakukan pencatatan keuangan secara formal.</p>
          </div>
          <div class="stat-source">Survei terhadap 304 UMKM · Sumber: Kajian Bank Indonesia.<br>Angka merujuk pada responden survei, bukan seluruh UMKM Indonesia.</div>
        </div>
        <div>
          <div class="section-head" style="margin-bottom:32px">
            <span class="eyebrow">Masalah sehari-hari</span>
            <h2>Usaha kecil punya <span class="accent">kebutuhan besar.</span></h2>
            <p>Banyak proses usaha kecil masih bergantung pada catatan manual dan kebiasaan operasional.</p>
          </div>
          <div class="problem-list">
            <article class="problem-item"><b>01</b><h3>Transaksi</h3><p>Pencatatan manual rawan terlewat dan sulit ditelusuri.</p></article>
            <article class="problem-item"><b>02</b><h3>Stok</h3><p>Jumlah barang tidak selalu terpantau setelah penjualan.</p></article>
            <article class="problem-item"><b>03</b><h3>Laporan</h3><p>Rekap penjualan dan keuangan menyita waktu.</p></article>
            <article class="problem-item"><b>04</b><h3>Akses teknologi</h3><p>Tidak semua pemilik usaha mampu membuat aplikasi sendiri.</p></article>
          </div>
        </div>
      </div>
    </section>

    <section class="section process" id="solusi">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow">Solusi UsahaKita</span>
          <h2>Dari dashboard web menjadi <span class="accent">aplikasi kasir milik toko.</span></h2>
          <p>Pengaturan yang dibuat pemilik menjadi konfigurasi aplikasi Android khusus untuk kebutuhan tokonya.</p>
        </div>
        <div class="process-grid">
          <article class="process-card">
            <div class="process-index">01 / WEBSITE PEMILIK</div>
            <div><div class="process-symbol">⌘</div><h3>Atur kebutuhan toko</h3><p>Kelola identitas usaha, katalog produk, akun kasir, dan metode pembayaran melalui website.</p></div>
          </article>
          <article class="process-card">
            <div class="process-index">02 / KONFIGURASI</div>
            <div><div class="process-symbol">✳</div><h3>Susun konfigurasi</h3><p>UsahaKita menyiapkan konfigurasi berdasarkan pengaturan yang diberikan pemilik.</p></div>
          </article>
          <article class="process-card">
            <div class="process-index">03 / APK POS</div>
            <div><div class="process-symbol">▣</div><h3>Gunakan di Android</h3><p>Aplikasi kasir khusus toko siap diunduh dan dipasang pada perangkat Android.</p></div>
          </article>
        </div>
      </div>
    </section>

    <section class="section showcase" id="fitur">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow">Pengalaman produk</span>
          <h2>Dua bagian, <span style="color:var(--lime)">satu alur operasional.</span></h2>
          <p>Website menjadi tempat konfigurasi; aplikasi Android digunakan untuk melayani transaksi sehari-hari.</p>
        </div>
        <div class="showcase-layout">
          <div class="feature-list">
            <article class="feature-row"><span class="feature-icon">▤</span><div><h3>Identitas toko</h3><p>Nama, logo, alamat, dan informasi pada struk.</p></div></article>
            <article class="feature-row"><span class="feature-icon">▦</span><div><h3>Katalog produk</h3><p>Tambah, edit, hapus produk, foto, dan harga.</p></div></article>
            <article class="feature-row"><span class="feature-icon">♙</span><div><h3>Pengaturan kasir</h3><p>Akun pengguna, hak akses, dan modal awal.</p></div></article>
            <article class="feature-row"><span class="feature-icon">▧</span><div><h3>Pembayaran QRIS</h3><p>Memasukkan konfigurasi QRIS statis sesuai kebutuhan toko.</p></div></article>
            <article class="feature-row"><span class="feature-icon">↗</span><div><h3>Transaksi & riwayat</h3><p>Pencatatan penjualan dan penelusuran transaksi harian.</p></div></article>
            <article class="feature-row"><span class="feature-icon">▣</span><div><h3>Cetak struk</h3><p>Mendukung pencetakan melalui printer Bluetooth.</p></div></article>
            <article class="feature-row"><span class="feature-icon">⌁</span><div><h3>Operasional offline</h3><p>Transaksi tetap berjalan pada perangkat toko ketika offline.</p></div></article>
          </div>
          <div class="device-stage" aria-label="Ilustrasi dashboard dan aplikasi POS">
            <div class="dashboard">
              <div class="dash-top"><div class="dash-brand">UsahaKita <span style="color:#eb7950">/</span> Ringkasan toko</div><span class="dash-pill">DASHBOARD PEMILIK</span></div>
              <div class="dash-label">PENJUALAN HARI INI</div>
              <div class="dash-total">Rp 1.250.000</div>
              <div class="dash-items">
                <div class="dash-item"><div class="dash-thumb"></div><b>Kopi susu</b><small>Rp 18.000</small></div>
                <div class="dash-item"><div class="dash-thumb"></div><b>Roti bakar</b><small>Rp 15.000</small></div>
                <div class="dash-item"><div class="dash-thumb"></div><b>Teh lemon</b><small>Rp 12.000</small></div>
              </div>
              <div style="display:flex;justify-content:space-between;align-items:center;margin-top:18px;color:#78857c;font-size:.72rem"><span>Ringkasan produk toko</span><b style="color:#1c2b25">+ Transaksi baru</b></div>
            </div>
            <div class="phone">
              <div class="phone-screen">
                <div class="phone-notch"></div>
                <strong>UsahaKita</strong><div style="font-size:.65rem;color:#77847c">Kedai Pagi · Kasir</div>
                <div class="phone-total"><small>PENJUALAN HARI INI</small><b>Rp 1.250.000</b></div>
                <div style="font-size:.72rem;font-weight:900;margin:12px 0 4px">Produk pilihan</div>
                <div class="phone-product"><span>Kopi susu</span><b>18.000</b></div>
                <div class="phone-product"><span>Roti bakar</span><b>15.000</b></div>
                <div class="phone-product"><span>Teh lemon</span><b>12.000</b></div>
                <div style="margin-top:16px;background:#d9ef59;text-align:center;padding:10px;border-radius:9px;font-size:.7rem;font-weight:900">+ Transaksi baru</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section roles" id="akses">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow">Fitur & akses</span>
          <h2>Akses disesuaikan dengan <span class="accent">tanggung jawab.</span></h2>
          <p>Pemilik mengatur peran; setiap jenis pengguna melihat fitur sesuai izin yang diberikan.</p>
        </div>
        <div class="role-grid">
          <article class="role-card">
            <span class="role-tag">01 / WEBSITE + KONTROL</span><h3>Pemilik usaha</h3>
            <ul><li>Kelola identitas, produk, foto, dan harga.</li><li>Atur QRIS dan informasi struk.</li><li>Buat akun kasir dan hak akses.</li><li>Tentukan modal awal harian.</li><li>Buat APK POS.</li></ul>
          </article>
          <article class="role-card featured">
            <span class="role-tag">02 / APLIKASI ANDROID</span><h3>Kasir biasa</h3>
            <ul><li>Pilih produk dan lakukan transaksi.</li><li>Lihat transaksi harian.</li><li>Lihat uang modal untuk rekonsiliasi.</li><li>Cetak struk via Bluetooth.</li></ul>
          </article>
          <article class="role-card">
            <span class="role-tag">03 / APLIKASI ANDROID</span><h3>Super kasir</h3>
            <ul><li>Seluruh fitur kasir biasa.</li><li>Lihat dashboard dan estimasi keuntungan.</li><li>Ringkasan harian, mingguan, bulanan.</li><li>Akses pengaturan sesuai izin pemilik.</li></ul>
          </article>
        </div>
        <p style="color:var(--muted);font-size:.83rem;margin-top:20px">Prinsip akses: super kasir tidak otomatis mendapat semua izin—pemilik tetap dapat membatasi kewenangannya.</p>
      </div>
    </section>

    <section class="section difference">
      <div class="container">
        <div class="difference-grid">
          <div class="difference-statement">
            <span class="eyebrow">Nilai utama</span>
            <h3>Aplikasi kasir milik usaha sendiri.</h3>
            <p>Dibuat melalui pengaturan web, bukan dari proses coding pemilik toko.</p>
          </div>
          <div class="difference-points">
            <div class="difference-point"><b>01</b><h4>APK khusus toko</h4><p>Nama, identitas, dan konfigurasi masing-masing usaha.</p></div>
            <div class="difference-point"><b>02</b><h4>Tanpa coding</h4><p>Pengaturan dilakukan melalui website.</p></div>
            <div class="difference-point"><b>03</b><h4>Kendali pemilik</h4><p>Produk, akun kasir, dan hak akses diatur pemilik.</p></div>
            <div class="difference-point"><b>04</b><h4>Dua tingkat kasir</h4><p>Kasir biasa dan super kasir dengan izin berbeda.</p></div>
            <div class="difference-point"><b>05</b><h4>Praktis di Android</h4><p>Transaksi dan cetak struk Bluetooth.</p></div>
            <div class="difference-point"><b>06</b><h4>Mulai dari gratis</h4><p>Satu kesempatan membuat APK untuk mencoba.</p></div>
          </div>
        </div>
        <div class="market-strip">
          <article class="market"><span>▦</span><h4>Warung & toko</h4><p>Kelontong · sembako</p></article>
          <article class="market"><span>◒</span><h4>Kuliner</h4><p>Kedai · kafe · minuman</p></article>
          <article class="market"><span>◇</span><h4>Retail kecil</h4><p>Pakaian · kosmetik</p></article>
          <article class="market"><span>⌂</span><h4>Usaha rumahan</h4><p>Produk lokal · lainnya</p></article>
        </div>
      </div>
    </section>

    <section class="section pricing" id="paket">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow">Model bisnis</span>
          <h2>Mulai dari gratis, <span class="accent">berkembang saat dibutuhkan.</span></h2>
          <p>Rancangan pendapatan berbasis kuota pembuatan APK. Harga premium masih perlu divalidasi.</p>
        </div>
        <div class="pricing-grid">
          <article class="price-card">
            <span class="price-name">FREE</span><h3>Mulai mencoba.</h3><p>Untuk mencoba layanan dan memulai membangun aplikasi kasir.</p>
            <div class="price-detail">1 APK</div>
            <a class="btn btn-outline" href="#login">Mulai dengan Google</a>
          </article>
          <article class="price-card">
            <span class="price-name" style="color:var(--lime)">PREMIUM</span><h3>Untuk kebutuhan rutin.</h3><p>Kuota build lebih besar untuk usaha yang terus berkembang.</p>
            <div class="price-detail">Hingga 20 APK / bulan</div>
            <a class="btn" href="#login">Hubungi admin</a>
          </article>
          <article class="price-card">
            <span class="price-name">DEVELOPER</span><h3>Kelola platform.</h3><p>Akses pengelolaan platform dan pengguna.</p>
            <div class="price-detail">Tanpa batas kuota produk</div>
            <a class="btn btn-outline" href="#login">Pelajari akses</a>
          </article>
        </div>
        <p class="pricing-note">Upgrade melalui layanan admin. WhatsApp admin: 088216183968. Harga premium ditentukan setelah riset kesediaan membayar.</p>
      </div>
    </section>

    <section class="final-cta">
      <div class="container">
        <span class="eyebrow" style="color:var(--lime)">UsahaKita POS Builder</span>
        <h2>Bisnismu punya cara sendiri. Aplikasi kasirmu juga seharusnya begitu.</h2>
        <p>Mulai bangun aplikasi kasir yang sesuai dengan identitas dan kebutuhan tokomu—tanpa harus membangun semuanya dari nol.</p>
        <a class="btn" href="#login">Mulai dengan Google <span aria-hidden="true">↗</span></a>
      </div>
    </section>
  </main>

  <footer>
    <div class="container footer-inner">
      <a class="brand" href="#beranda"><span class="brand-mark">U</span><span>UsahaKita</span></a>
      <span>Teknologi kasir yang lebih mudah dijangkau.</span>
      <span>© UsahaKita POS Builder</span>
    </div>
  </footer>
  <script>
    (() => {
      const items = [...document.querySelectorAll('.section-head, .stat-panel, .problem-item, .process-card, .feature-row, .device-stage, .role-card, .difference-statement, .difference-point, .market, .price-card, .final-cta .container')];
      items.forEach((item, index) => { item.classList.add('reveal'); item.style.setProperty('--delay', `${(index % 4) * 90}ms`); });
      if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) { items.forEach(item => item.classList.add('is-visible')); return; }
      const observer = new IntersectionObserver(entries => entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); } }), { threshold: .14, rootMargin: '0px 0px -6% 0px' });
      items.forEach(item => observer.observe(item));
    })();
  </script>
</body>
</html>
