@php
    $currentUser = auth()->user();
    $isAdmin = strtolower((string) ($currentUser?->typeUser?->nom ?? '')) === 'admin';
@endphp
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Planex') · Planex</title>
    <style>
        :root {
            color-scheme: light;
            --paper: #f4f0e7;
            --surface: #fffdf8;
            --surface-2: #f9f5ed;
            --ink: #203a33;
            --text: #293a35;
            --muted: #64736c;
            --line: #ddd5c8;
            --green: #214b40;
            --green-2: #2e6253;
            --green-soft: #e5eee8;
            --terracotta: #a84f36;
            --terracotta-soft: #f3e5dc;
            --gold: #d1ad61;
            --danger: #a83e36;
            --danger-soft: #f7e6e1;
            --shadow: 0 12px 34px rgba(40, 52, 43, .07);
            --radius: 18px;
        }
        * { box-sizing: border-box; }
        html { min-width: 320px; background: var(--paper); }
        body {
            margin: 0;
            color: var(--text);
            background-color: var(--paper);
            background-image: linear-gradient(to bottom, rgba(81, 98, 83, .035) 1px, transparent 1px);
            background-size: 100% 32px;
            font: 16px/1.55 "Segoe UI", Tahoma, Arial, sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        button, a, select { touch-action: manipulation; }
        button, .button { cursor: pointer; }
        :focus-visible { outline: 3px solid var(--gold); outline-offset: 3px; }
        .skip-link {
            position: fixed; z-index: 20; top: 10px; left: 10px; transform: translateY(-160%);
            padding: 10px 14px; border-radius: 8px; color: #fff; background: var(--green);
        }
        .skip-link:focus { transform: translateY(0); }
        .app-shell { min-height: 100vh; display: grid; grid-template-columns: 258px minmax(0, 1fr); }
        .sidebar {
            min-height: 100vh; padding: 28px 18px 20px; color: #f6f1e7; background: var(--green);
            display: flex; flex-direction: column; gap: 28px;
        }
        .brand { display: flex; align-items: center; gap: 12px; padding: 4px 9px; }
        .brand-mark {
            width: 42px; height: 42px; flex: 0 0 42px; display: grid; place-items: center;
            border: 1px solid rgba(255,255,255,.42); border-radius: 13px; color: #f7e9c7;
            font: 700 20px/1 Georgia, serif; letter-spacing: -.06em;
        }
        .brand-name { display: block; font-size: 17px; font-weight: 750; letter-spacing: .14em; }
        .brand-caption { display: block; margin-top: 2px; color: #c2d0c6; font-size: 10px; letter-spacing: .16em; }
        .nav-caption { margin: 0 10px -16px; color: #aebfb4; font-size: 10px; font-weight: 700; letter-spacing: .18em; }
        .side-nav { display: grid; gap: 6px; }
        .nav-link {
            min-height: 46px; padding: 9px 12px; border-radius: 11px; display: flex; align-items: center; gap: 12px;
            color: #e2e9e1; transition: background-color .18s ease, color .18s ease;
        }
        .nav-link:hover { color: #fff; background: rgba(255,255,255,.09); }
        .nav-link.is-active { color: var(--ink); background: #f3ecdc; font-weight: 700; }
        .nav-index { width: 22px; color: #b9c9bc; font: 12px/1.2 Georgia, serif; }
        .nav-link.is-active .nav-index { color: var(--terracotta); }
        .sidebar-note { margin-top: auto; padding: 15px; border: 1px solid rgba(255,255,255,.18); border-radius: 14px; color: #e1e9e1; }
        .sidebar-note strong { display: block; margin-bottom: 3px; color: #f4ddb0; font: 17px Georgia, serif; }
        .sidebar-note span { color: #c2d0c6; font-size: 12px; }
        .main-column { min-width: 0; }
        .topbar {
            min-height: 76px; padding: 16px clamp(18px, 4vw, 52px); border-bottom: 1px solid rgba(78, 87, 68, .14);
            display: flex; align-items: center; justify-content: space-between; gap: 18px;
        }
        .topbar-kicker { color: var(--muted); font-size: 11px; font-weight: 700; letter-spacing: .15em; text-transform: uppercase; }
        .user-chip { display: flex; align-items: center; gap: 10px; }
        .user-initial {
            width: 38px; height: 38px; display: grid; place-items: center; border: 1px solid var(--line);
            border-radius: 50%; color: var(--green); background: var(--surface); font-weight: 750;
        }
        .user-name { display: block; font-size: 13px; font-weight: 700; }
        .user-role { display: block; color: var(--muted); font-size: 11px; text-transform: capitalize; }
        main { width: min(100%, 1500px); margin: 0 auto; padding: 34px clamp(18px, 4vw, 52px) 56px; }
        .page-wrap { display: grid; gap: 22px; }
        .page-intro { display: flex; align-items: end; justify-content: space-between; gap: 22px; }
        .eyebrow { margin: 0 0 8px; color: var(--terracotta); font-size: 11px; font-weight: 800; letter-spacing: .17em; text-transform: uppercase; }
        h1, h2, h3, p { margin-top: 0; }
        h1 { margin-bottom: 7px; color: var(--ink); font: 500 clamp(30px, 4vw, 43px)/1.12 Georgia, "Times New Roman", serif; letter-spacing: -.035em; }
        h2 { margin-bottom: 5px; color: var(--ink); font: 500 25px/1.2 Georgia, "Times New Roman", serif; }
        h3 { color: var(--ink); font-size: 16px; }
        .page-subtitle { max-width: 660px; margin: 0; color: var(--muted); }
        .panel { min-width: 0; padding: 22px; border: 1px solid var(--line); border-radius: var(--radius); background: var(--surface); box-shadow: var(--shadow); }
        .panel-heading { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 18px; }
        .panel-heading p { margin: 0; color: var(--muted); font-size: 13px; }
        .button {
            min-height: 44px; padding: 10px 16px; border: 1px solid transparent; border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center; gap: 8px; font-weight: 750;
            transition: background-color .18s ease, border-color .18s ease, color .18s ease;
        }
        .button-primary { color: #fff; background: var(--green); }
        .button-primary:hover { background: #173c33; }
        .button-secondary { border-color: var(--line); color: var(--green); background: var(--surface); }
        .button-secondary:hover { border-color: var(--green-2); background: var(--green-soft); }
        .button-danger { border-color: #eac6bc; color: var(--danger); background: var(--surface); }
        .button-danger:hover { background: var(--danger-soft); }
        .button-small { min-height: 36px; padding: 6px 10px; font-size: 13px; }
        .button-row { display: flex; flex-wrap: wrap; gap: 8px; }
        .stat-strip { padding: 15px 18px; border: 1px solid var(--line); border-left: 4px solid var(--gold); border-radius: 12px; background: rgba(255,253,248,.82); }
        .stat-strip strong { margin-right: 7px; color: var(--ink); font: 22px Georgia, serif; }
        .stat-strip span { color: var(--muted); font-size: 13px; }
        .table-wrap { overflow-x: auto; border: 1px solid var(--line); border-radius: 13px; }
        table { width: 100%; border-collapse: collapse; background: var(--surface); }
        th, td { padding: 13px 15px; border-bottom: 1px solid #ece5da; text-align: left; vertical-align: middle; }
        th { color: var(--muted); background: #f8f4eb; font-size: 11px; letter-spacing: .1em; text-transform: uppercase; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #fbf8f1; }
        .table-primary { color: var(--ink); font-weight: 700; }
        .table-sub { display: block; color: var(--muted); font-size: 12px; }
        .badge { min-height: 27px; padding: 4px 9px; border: 1px solid transparent; border-radius: 999px; display: inline-flex; align-items: center; font-size: 12px; font-weight: 750; white-space: nowrap; }
        .badge-green { color: #275745; border-color: #c8ddd0; background: #e8f2e9; }
        .badge-amber { color: #765919; border-color: #e8d7a8; background: #f8efd6; }
        .badge-red { color: #873c32; border-color: #edc9be; background: #f9eae4; }
        .badge-neutral { color: #4f5d56; border-color: #d8d9cf; background: #f0f0e9; }
        .empty-state { padding: 36px 22px; border: 1px dashed #cfc6b7; border-radius: 14px; color: var(--muted); background: #faf7f0; text-align: center; }
        .empty-state strong { display: block; margin-bottom: 5px; color: var(--ink); font: 22px Georgia, serif; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .field { min-width: 0; display: grid; align-content: start; gap: 7px; }
        .field-wide { grid-column: 1 / -1; }
        .field label { color: var(--ink); font-size: 13px; font-weight: 750; }
        .required-mark { color: var(--terracotta); }
        .input, .select, .textarea {
            width: 100%; min-height: 46px; padding: 10px 12px; border: 1px solid #cfc8bb; border-radius: 9px;
            color: var(--text); background: #fffefa; transition: border-color .16s ease, box-shadow .16s ease;
        }
        .textarea { min-height: 110px; resize: vertical; }
        .input:focus, .select:focus, .textarea:focus { border-color: var(--green-2); box-shadow: 0 0 0 3px rgba(46,98,83,.14); outline: none; }
        .field-error { margin: 0; color: var(--danger); font-size: 12px; font-weight: 650; }
        .field-help { margin: 0; color: var(--muted); font-size: 12px; }
        .form-actions { margin-top: 24px; padding-top: 18px; border-top: 1px solid var(--line); display: flex; justify-content: end; gap: 10px; }
        .alert { padding: 13px 16px; border: 1px solid; border-radius: 11px; }
        .alert-success { color: #24533f; border-color: #bdd8c4; background: #e7f2e8; }
        .alert-errors { color: #833c32; border-color: #e8c0b5; background: #faeae4; }
        .alert-errors ul { margin: 6px 0 0; padding-left: 21px; }
        .detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .detail-item { padding: 14px 16px; border: 1px solid #e7dfd2; border-radius: 11px; background: #fbf8f1; }
        .detail-item dt { margin-bottom: 4px; color: var(--muted); font-size: 11px; font-weight: 750; letter-spacing: .1em; text-transform: uppercase; }
        .detail-item dd { margin: 0; color: var(--ink); font-weight: 650; overflow-wrap: anywhere; }
        .agenda-overview { padding: 20px 22px; border: 1px solid #d6cdbd; border-radius: 16px; display: flex; align-items: center; justify-content: space-between; gap: 20px; background: #f8f3e8; }
        .agenda-overview p { margin: 0; color: var(--muted); }
        .agenda-overview strong { color: var(--ink); font: 26px Georgia, serif; }
        .agenda-day { overflow: hidden; border: 1px solid var(--line); border-radius: 15px; background: var(--surface); box-shadow: var(--shadow); }
        .agenda-day-title { padding: 13px 18px; border-bottom: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center; gap: 12px; background: #f9f5ed; }
        .agenda-day-title h2 { margin: 0; font-size: 20px; }
        .agenda-day-title span { color: var(--muted); font-size: 12px; }
        .agenda-list { margin: 0; padding: 6px 0; list-style: none; }
        .agenda-entry { min-height: 82px; padding: 13px 17px; display: grid; grid-template-columns: 82px 14px minmax(0,1fr) auto; align-items: center; gap: 13px; }
        .agenda-entry + .agenda-entry { border-top: 1px solid #eee8dd; }
        .agenda-time { color: var(--green); font: 700 14px Georgia, serif; }
        .agenda-dot { width: 10px; height: 10px; border: 2px solid var(--terracotta); border-radius: 50%; background: var(--surface); box-shadow: 0 0 0 4px var(--terracotta-soft); }
        .agenda-entry-main strong { display: block; color: var(--ink); }
        .agenda-entry-main span { color: var(--muted); font-size: 12px; }
        .agenda-entry-actions { display: flex; gap: 7px; }
        .agenda-layout { display: grid; gap: 16px; }
        .cabinet-picker { padding: 18px; border: 1px solid var(--line); border-radius: 14px; background: var(--surface); }
        .cabinet-picker form { display: grid; grid-template-columns: minmax(220px, 1fr) auto; align-items: end; gap: 12px; }
        .inline-note { padding: 14px 16px; border-left: 3px solid var(--gold); border-radius: 8px; color: #53625a; background: #f8f2e3; }
        .welcome-grid { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(280px, .9fr); gap: 24px; align-items: stretch; }
        .welcome-copy { padding: clamp(24px, 5vw, 54px); border: 1px solid var(--line); border-radius: 22px; background: var(--surface); box-shadow: var(--shadow); }
        .welcome-copy h1 { max-width: 700px; font-size: clamp(39px, 6vw, 68px); }
        .welcome-copy > p:not(.eyebrow) { max-width: 540px; color: var(--muted); font-size: 17px; }
        .welcome-preview { padding: 24px; border-radius: 22px; color: #f6f2e9; background: var(--green); display: flex; flex-direction: column; justify-content: center; }
        .welcome-preview .preview-label { color: #d6c18b; font-size: 11px; font-weight: 800; letter-spacing: .16em; }
        .preview-row { padding: 14px 0; border-bottom: 1px solid rgba(255,255,255,.2); display: grid; grid-template-columns: 62px 1fr; gap: 13px; }
        .preview-row:last-of-type { border-bottom: 0; }
        .preview-row time { color: #e3c77e; font: 15px Georgia, serif; }
        .preview-row span { color: #f5f0e6; }
        .preview-footnote { margin: 18px 0 0; color: #c5d2c8; font-size: 12px; }
        .public-hero { display: grid; grid-template-columns: minmax(0, 1.12fr) minmax(300px, .88fr); gap: 20px; align-items: stretch; }
        .hero-copy { padding: clamp(26px, 5vw, 58px); border: 1px solid var(--line); border-radius: 24px; background: var(--surface); box-shadow: var(--shadow); }
        .hero-copy h1 { max-width: 720px; margin: 14px 0 17px; font-size: clamp(42px, 6vw, 74px); }
        .hero-copy > p:not(.eyebrow) { max-width: 570px; margin-bottom: 24px; color: var(--muted); font-size: 17px; }
        .hero-stamp { display: inline-flex; align-items: center; gap: 8px; color: var(--green); font-size: 12px; font-weight: 750; letter-spacing: .07em; text-transform: uppercase; }
        .hero-stamp::before { width: 8px; height: 8px; border-radius: 50%; background: var(--terracotta); content: ""; }
        .week-card { padding: 25px; border-radius: 24px; color: #f7f2e8; background: var(--green); display: flex; flex-direction: column; justify-content: space-between; box-shadow: var(--shadow); }
        .week-card-head { display: flex; align-items: start; justify-content: space-between; gap: 14px; }
        .week-card-head span { color: #d6c18b; font-size: 10px; font-weight: 800; letter-spacing: .16em; }
        .week-card-head strong { color: #f7f2e8; font: 20px Georgia, serif; }
        .week-days { margin-top: 26px; display: grid; gap: 10px; }
        .week-day { min-height: 54px; padding: 9px 11px; border: 1px solid rgba(255,255,255,.18); border-radius: 11px; display: grid; grid-template-columns: 46px minmax(0,1fr) auto; align-items: center; gap: 10px; }
        .week-day time { color: #e3c77e; font: 14px Georgia, serif; }
        .week-day span { color: #f5f0e6; font-size: 13px; }
        .week-day b { width: 9px; height: 9px; border-radius: 50%; background: #d6a88e; }
        .week-day:nth-child(2) b { background: #d6c18b; }
        .week-day:nth-child(3) b { background: #9dc2a9; }
        .week-day:nth-child(4) b { background: #d6a88e; }
        .week-caption { margin: 17px 0 0; color: #c5d2c8; font-size: 12px; }
        .section-heading { margin: 36px 0 16px; display: flex; align-items: end; justify-content: space-between; gap: 16px; }
        .section-heading p { max-width: 520px; margin: 0; color: var(--muted); font-size: 13px; }
        .feature-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 13px; }
        .feature-card { min-height: 180px; padding: 20px; border: 1px solid var(--line); border-radius: 15px; background: rgba(255,253,248,.85); }
        .feature-number { color: var(--terracotta); font: 17px Georgia, serif; }
        .feature-card h3 { margin: 22px 0 7px; font: 21px Georgia, serif; }
        .feature-card p { margin: 0; color: var(--muted); font-size: 13px; }
        .story-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(260px, .72fr); gap: 16px; align-items: stretch; }
        .story-panel { padding: clamp(22px, 4vw, 36px); border: 1px solid var(--line); border-radius: 18px; background: var(--surface); }
        .story-panel > p { color: var(--muted); }
        .principle-list { margin: 0; padding: 0; list-style: none; }
        .principle-list li { padding: 13px 0; border-bottom: 1px solid var(--line); display: grid; grid-template-columns: 30px 1fr; gap: 10px; }
        .principle-list li:last-child { border-bottom: 0; }
        .principle-list b { color: var(--terracotta); font: 15px Georgia, serif; }
        .principle-list span { color: var(--ink); font-size: 14px; font-weight: 650; }
        .price-card { max-width: 820px; margin: 0 auto; padding: clamp(24px, 5vw, 46px); border: 1px solid #cfc6b5; border-radius: 22px; background: var(--surface); box-shadow: var(--shadow); }
        .price-top { display: flex; align-items: start; justify-content: space-between; gap: 16px; }
        .price-label { padding: 6px 10px; border-radius: 999px; color: var(--green); background: var(--green-soft); font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .price-amount { margin: 22px 0; color: var(--ink); font: 42px Georgia, serif; }
        .price-amount small { color: var(--muted); font: 14px "Segoe UI", sans-serif; }
        .price-features { margin: 24px 0; padding: 0; list-style: none; display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 12px 20px; }
        .price-features li { color: var(--text); font-size: 14px; }
        .price-features li::before { margin-right: 9px; color: var(--terracotta); content: "↗"; }
        .contact-grid { display: grid; grid-template-columns: minmax(0,1fr) minmax(280px,.7fr); gap: 18px; align-items: start; }
        .contact-aside { padding: 24px; border-radius: 17px; color: #f7f2e8; background: var(--green); }
        .contact-aside h2 { color: #f7f2e8; }
        .contact-aside p { color: #d1ddd3; }
        .login-wrap { width: min(100%, 540px); margin: 4vh auto; }
        .login-card { padding: clamp(23px, 5vw, 40px); border: 1px solid var(--line); border-radius: 20px; background: var(--surface); box-shadow: var(--shadow); }
        .login-card .form-grid { grid-template-columns: 1fr; }
        .topbar-actions { display: flex; align-items: center; gap: 13px; }
        .text-link { color: var(--green); font-size: 13px; font-weight: 750; text-decoration: underline; text-decoration-color: #b9c9bc; text-underline-offset: 4px; }
        footer { padding: 0 clamp(18px, 4vw, 52px) 26px; color: #78837b; font-size: 12px; }
        @media (max-width: 900px) {
            .app-shell { grid-template-columns: 220px minmax(0,1fr); }
            .sidebar { padding-inline: 13px; }
            .welcome-grid { grid-template-columns: 1fr; }
            .public-hero { grid-template-columns: 1fr; }
            .week-card { min-height: 330px; }
            .contact-grid, .story-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 700px) {
            .app-shell { display: block; }
            .sidebar { min-height: 0; padding: 14px 16px 12px; gap: 13px; }
            .brand { padding: 0 4px; }
            .brand-mark { width: 36px; height: 36px; flex-basis: 36px; }
            .nav-caption, .sidebar-note { display: none; }
            .side-nav { grid-template-columns: repeat(2, minmax(0,1fr)); gap: 5px; }
            .nav-link { min-height: 42px; padding: 7px 9px; font-size: 13px; }
            .topbar { min-height: 61px; padding: 10px 18px; }
            main { padding-top: 24px; }
            .page-intro { align-items: start; flex-direction: column; }
            .page-intro > .button { align-self: stretch; }
            .form-grid, .detail-grid { grid-template-columns: 1fr; }
            .field-wide { grid-column: auto; }
            .agenda-entry { grid-template-columns: 60px 12px minmax(0,1fr); gap: 10px; }
            .agenda-entry-actions { grid-column: 3; }
            .cabinet-picker form { grid-template-columns: 1fr; }
            .agenda-overview { align-items: start; flex-direction: column; }
            .feature-grid { grid-template-columns: 1fr; }
            .feature-card { min-height: 0; }
            .price-features { grid-template-columns: 1fr; }
            .price-top { flex-direction: column; }
            .topbar-actions { gap: 8px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#main-content">Aller au contenu principal</a>
    <div class="app-shell">
        <aside class="sidebar" aria-label="Menu Planex">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">P.</span>
                <span><span class="brand-name">PLANEX</span><span class="brand-caption">AGENDA DE CABINET</span></span>
            </a>
            @auth
                <p class="nav-caption">VOTRE ESPACE</p>
                <nav class="side-nav" aria-label="Navigation principale">
                    <a class="nav-link {{ request()->routeIs('rdvs.*') ? 'is-active' : '' }}" href="{{ route('rdvs.index') }}"><span class="nav-index">01</span>Agenda</a>
                    <a class="nav-link {{ request()->routeIs('clients.*') ? 'is-active' : '' }}" href="{{ route('clients.index') }}"><span class="nav-index">02</span>Clients</a>
                    @if ($isAdmin)
                        <a class="nav-link {{ request()->routeIs('agent_ais.*') ? 'is-active' : '' }}" href="{{ route('agent_ais.index') }}"><span class="nav-index">03</span>Agents IA</a>
                        <a class="nav-link {{ request()->routeIs('cabinets.*') ? 'is-active' : '' }}" href="{{ route('cabinets.index') }}"><span class="nav-index">04</span>Cabinets</a>
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}" href="{{ route('users.index') }}"><span class="nav-index">05</span>Équipe</a>
                        <a class="nav-link {{ request()->routeIs('type_users.*') ? 'is-active' : '' }}" href="{{ route('type_users.index') }}"><span class="nav-index">06</span>Rôles</a>
                    @endif
                </nav>
                <p class="nav-caption">PLANEX</p>
                <nav class="side-nav" aria-label="Pages publiques">
                    <a class="nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}" href="{{ route('about') }}"><span class="nav-index">↗</span>À propos</a>
                    <a class="nav-link {{ request()->routeIs('pricing') ? 'is-active' : '' }}" href="{{ route('pricing') }}"><span class="nav-index">↗</span>Tarifs</a>
                    <a class="nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}" href="{{ route('contact') }}"><span class="nav-index">↗</span>Contact</a>
                </nav>
            @else
                <p class="nav-caption">DÉCOUVRIR PLANEX</p>
                <nav class="side-nav" aria-label="Navigation principale">
                    <a class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}"><span class="nav-index">01</span>Accueil</a>
                    <a class="nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}" href="{{ route('about') }}"><span class="nav-index">02</span>À propos</a>
                    <a class="nav-link {{ request()->routeIs('pricing') ? 'is-active' : '' }}" href="{{ route('pricing') }}"><span class="nav-index">03</span>Tarifs</a>
                    <a class="nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}" href="{{ route('contact') }}"><span class="nav-index">04</span>Contact</a>
                </nav>
            @endauth
            <div class="sidebar-note"><strong>Le fil de la journée</strong><span>Un planning lisible, des rendez-vous bien suivis.</span></div>
        </aside>
        <div class="main-column">
            <header class="topbar">
                <span class="topbar-kicker">Organisation · rendez-vous · équipe</span>
                @auth
                    <div class="topbar-actions">
                        <div class="user-chip">
                            <span class="user-initial" aria-hidden="true">{{ mb_substr($currentUser->nom ?? 'P', 0, 1) }}</span>
                            <span><span class="user-name">{{ $currentUser->nom ?? 'Membre' }}</span><span class="user-role">{{ $currentUser->typeUser?->nom ?? 'Équipe' }}</span></span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="button button-secondary button-small" type="submit">Déconnexion</button>
                        </form>
                    </div>
                @else
                    <a class="button button-primary button-small" href="{{ route('login') }}">Connexion équipe</a>
                @endauth
            </header>
            <main id="main-content">
                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-errors" role="alert" tabindex="-1">
                        <strong>{{ $errors->has('contact') ? 'Envoi indisponible.' : 'Vérifiez les champs indiqués.' }}</strong>
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                @yield('content')
            </main>
            <footer>Planex · Une organisation calme pour les journées bien remplies.</footer>
        </div>
    </div>
</body>
</html>
