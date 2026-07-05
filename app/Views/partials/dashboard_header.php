<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ELTRIVE Organization Reporting Portal dashboard">
    <title><?= esc($pageTitle ?? 'Dashboard') ?></title>
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            color-scheme: light;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --bg: #f4f7fb;
            --surface: #ffffff;
            --surface-soft: rgba(255,255,255,.9);
            --text: #0f172a;
            --text-muted: #5f687f;
            --border: rgba(15, 23, 42, .12);
            --primary: #0f9d58;
            --primary-strong: #0b7a40;
            --primary-soft: rgba(15, 157, 88, .14);
            --shadow: 0 28px 65px rgba(15, 23, 42, .12);
        }
        html[data-theme='dark'] {
            color-scheme: dark;
            --bg: #08131f;
            --surface: #0f1b2d;
            --surface-soft: rgba(15, 23, 42, .52);
            --text: #f8fafc;
            --text-muted: #94a3b8;
            --border: rgba(148, 163, 184, .16);
            --primary: #24b14a;
            --primary-strong: #1c8a3a;
            --primary-soft: rgba(36, 177, 74, .18);
            --shadow: 0 32px 75px rgba(0,0,0,.35);
        }
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(15,157,88,.11), transparent 24%), radial-gradient(circle at bottom right, rgba(15,157,88,.09), transparent 18%), linear-gradient(180deg, var(--bg) 0%, #eef5f4 42%, var(--bg) 100%);
            color: var(--text);
            font-family: inherit;
        }
        .app-shell { min-height: 100vh; display: flex; }
        .sidebar { width: 280px; background: linear-gradient(180deg, rgba(15,157,88,.18), rgba(15,157,88,.04)); border-right: 1px solid var(--border); padding: 1.5rem 1rem; backdrop-filter: blur(12px); transition: width .25s ease, padding .25s ease; overflow: hidden; }
        .sidebar.collapsed { width: 88px; padding-left: .75rem; padding-right: .75rem; }
        .sidebar .brand { display:flex; align-items:center; gap:.8rem; padding: .4rem .65rem .9rem; margin-bottom: 1.5rem; transition: justify-content .25s ease; }
        .sidebar .brand img { width: 46px; height: auto; border-radius: 12px; }
        .sidebar .brand span { font-weight: 800; letter-spacing: .03em; }
        .sidebar .brand small { display:block; color: var(--text-muted); font-size: .75rem; }
        .sidebar.collapsed .brand > div { display: none; }
        .sidebar.collapsed .brand { justify-content:center; padding-left: 0; padding-right: 0; }
        .nav-link { color: var(--text); border-radius: 1rem; padding: .75rem 1rem; margin-bottom: .45rem; display:flex; align-items:center; gap:.8rem; font-weight: 600; transition: background-color .2s ease, color .2s ease, transform .2s ease, padding .25s ease; }
        .sidebar.collapsed .nav-link { justify-content:center; padding: .75rem .45rem; }
        .sidebar.collapsed .nav-link span { display: none; }
        .sidebar.collapsed .nav-link i { margin: 0; }
        .nav-link:hover, .nav-link:focus-visible { background: var(--primary-soft); color: var(--primary-strong); text-decoration:none; transform: translateX(2px); }
        .nav-link.active { background: linear-gradient(90deg, var(--primary), var(--primary-strong)); color:white; box-shadow: 0 16px 30px rgba(15,157,88,.18); }
        .nav-link.disabled { opacity:.55; pointer-events:none; }
        .main-panel { flex:1; display:flex; flex-direction:column; min-width:0; }
        .topbar { background: var(--surface-soft); border-bottom: 1px solid var(--border); padding: 1rem 1.4rem; display:flex; align-items:center; justify-content:space-between; gap:1rem; backdrop-filter: blur(12px); }
        .topbar-left, .topbar-right { display:flex; align-items:center; gap:.8rem; }
        .topbar .btn-icon { width: 44px; height: 44px; border-radius: 50%; border: 1px solid var(--border); background: var(--surface); color: var(--text); display:grid; place-items:center; }
        .page-title { font-size: 1.25rem; font-weight: 800; margin:0; }
        .profile-pill { display:flex; align-items:center; gap:.7rem; padding:.5rem .8rem; border:1px solid var(--border); border-radius: 999px; background: var(--surface); }
        .profile-pill .profile-name { color: var(--text); }
        .profile-pill .role-text { color: var(--text-muted); }
        .content { padding: 1.6rem; display:flex; flex-direction:column; gap:1.3rem; }
        .welcome-card { background: linear-gradient(135deg, rgba(15,157,88,.14), rgba(15,157,88,.04)); border: 1px solid var(--border); border-radius: 1.5rem; padding: 1.4rem 1.5rem; box-shadow: var(--shadow); overflow:hidden; position:relative; }
        .welcome-card::after { content:''; position:absolute; inset:auto 0 0 auto; width:220px; height:220px; background: radial-gradient(circle, rgba(15,157,88,.18) 0, transparent 70%); pointer-events:none; }
        .summary-grid { display:grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; }
        .summary-card { background: var(--surface); border: 1px solid var(--border); border-radius: 1.25rem; padding: 1.2rem; box-shadow: var(--shadow); transition: transform .25s ease, box-shadow .25s ease; }
        .summary-card:hover { transform: translateY(-2px); box-shadow: 0 25px 45px rgba(15,23,42,.12); }
        .summary-card .icon { width: 46px; height: 46px; border-radius: 14px; display:grid; place-items:center; color:white; background: linear-gradient(135deg, var(--primary), var(--primary-strong)); margin-bottom: .8rem; }
        .summary-card .value { font-size: 1.6rem; font-weight: 800; }
        .summary-card .label { color: var(--text-muted); font-size: .95rem; }
        * { box-sizing: border-box; }
        body, .sidebar, .topbar, .content, .card, .profile-pill, .nav-link, .summary-card, .hierarchy-shell, .hierarchy-card, .hierarchy-toolbar .form-control, .hierarchy-toolbar .form-select, .hierarchy-toolbar .btn, .hierarchy-node .btn { transition: background-color 250ms ease, color 250ms ease, border-color 250ms ease, box-shadow 250ms ease, transform 250ms ease, opacity 250ms ease; }
        .hierarchy-shell { background: linear-gradient(135deg, var(--surface) 0%, rgba(15,157,88,.04) 100%); border: 1px solid var(--border); border-radius: 1.6rem; box-shadow: var(--shadow); overflow: hidden; }
        .hierarchy-page-header { padding: 1.3rem 1.35rem 0; }
        .hierarchy-page-header p { letter-spacing: .24em; font-size: .72rem; }
        .hierarchy-page-label { color: var(--text-muted); }
        .hierarchy-page-title { color: var(--text); }
        .hierarchy-page-subtitle { color: var(--text-muted); }
        .hierarchy-toolbar { padding: 1.15rem 1.35rem 1.35rem; display:grid; grid-template-columns: 1.25fr .85fr .55fr; gap: .9rem; align-items:end; }
        .hierarchy-toolbar .form-label { color: var(--text-muted); font-size: .78rem; text-transform: uppercase; letter-spacing: .16em; margin-bottom: .45rem; }
        .hierarchy-toolbar .form-control, .hierarchy-toolbar .form-select { background: var(--surface); color: var(--text); border: 1px solid var(--border); border-radius: 999px; padding: .72rem 1rem; box-shadow: inset 0 1px 2px rgba(0,0,0,.03); }
        .hierarchy-toolbar .form-control::placeholder, .hierarchy-toolbar .form-select option { color: var(--text-muted); }
        .hierarchy-toolbar .btn { border-radius: 999px; padding: .72rem 1rem; font-weight: 700; box-shadow: 0 12px 24px rgba(15,157,88,.16); }
        .hierarchy-toolbar .btn:hover { transform: translateY(-1px); }
        .hierarchy-tree { display:flex; flex-direction:column; gap:1rem; padding: 0 1.35rem 1.35rem; }
        .hierarchy-node { position:relative; padding-left: 1.5rem; }
        .hierarchy-node::before { content:''; position:absolute; top: 0; left: 0.7rem; bottom: 0; width: 1px; background: linear-gradient(180deg, var(--primary), transparent); }
        .hierarchy-card { background: var(--surface); border: 1px solid var(--border); border-radius: 1.2rem; padding: 1rem 1.1rem; box-shadow: 0 18px 40px rgba(15,23,42,.08); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
        .hierarchy-card:hover { transform: translateY(-2px); box-shadow: 0 24px 52px rgba(15,23,42,.15); border-color: rgba(15,157,88,.28); }
        .hierarchy-info { min-width: 0; }
        .hierarchy-name { font-weight: 700; color: var(--text); margin-bottom: .16rem; }
        .hierarchy-code, .hierarchy-meta { color: var(--text-muted); font-size: .9rem; }
        .hierarchy-avatar { width: 54px; height: 54px; object-fit: cover; border-radius: 50%; border: 2px solid rgba(15,157,88,.2); box-shadow: 0 10px 25px rgba(15,23,42,.12); }
        .hierarchy-actions { display:flex; align-items:center; gap:.6rem; flex-wrap:wrap; }
        .hierarchy-node .btn { min-width: 92px; border-radius: 999px; padding: .6rem .9rem; font-weight: 600; }
        .hierarchy-node .btn:hover { transform: translateY(-1px); }
        .hierarchy-children { display:flex; flex-direction:column; gap:1rem; margin-top: 1rem; padding-left: 1rem; }
        .hierarchy-empty-state { border: 1px dashed var(--border); border-radius: 1rem; color: var(--text-muted); padding: 1.1rem 1.2rem; text-align:center; background: rgba(148,163,184,.06); }
        .directory-shell { background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; box-shadow: var(--shadow); overflow: hidden; }
        .directory-shell .card-body { background: transparent; }
        .directory-shell .table { color: var(--text); --bs-table-color: var(--text); --bs-table-bg: transparent; --bs-table-border-color: var(--border); --bs-table-striped-bg: rgba(15,157,88,.04); --bs-table-hover-bg: rgba(15,157,88,.08); }
        .directory-shell .table thead th { color: var(--text); background: rgba(15,157,88,.06); border-color: var(--border); }
        .directory-shell .table tbody td { color: var(--text); border-color: var(--border); }
        .directory-shell .table tbody tr:hover td { color: var(--text); }
        .directory-shell .form-control, .directory-shell .form-select { background: var(--surface); color: var(--text); border: 1px solid var(--border); }
        .directory-shell .form-control::placeholder { color: var(--text-muted); }
        .directory-shell .btn-outline-secondary, .directory-shell .btn-outline-primary, .directory-shell .btn-primary, .directory-shell .page-link { color: var(--text); border-color: var(--border); background: var(--surface); }
        .directory-shell .page-item.active .page-link { background: var(--primary); color: white; border-color: var(--primary); }
        .directory-shell .text-muted, .directory-shell .small { color: var(--text-muted) !important; }
        .directory-page-title { color: var(--text); }
        .directory-page-subtitle { color: var(--text-muted); }
        .reports-page { display:flex; flex-direction:column; gap: 1rem; }
        .reports-shell { display:flex; flex-direction:column; gap: 1rem; }
        .reports-header { background: var(--surface); border: 1px solid var(--border); border-radius: 1.4rem; padding: 1.2rem 1.3rem; box-shadow: var(--shadow); }
        .reports-header-label { color: var(--primary-strong); letter-spacing: .24em; font-size: .7rem; }
        .reports-header-title { color: var(--text); }
        .reports-header-subtitle { color: var(--text-muted); }
        .reports-filters { background: var(--surface); border: 1px solid var(--border); border-radius: 1.25rem; padding: 1rem 1.1rem; box-shadow: var(--shadow); }
        .reports-filter-grid { display:grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .85rem; }
        .reports-form-group { display:flex; flex-direction:column; gap:.35rem; }
        .reports-form-group label { font-size: .8rem; text-transform: uppercase; letter-spacing: .15em; color: var(--text-muted); }
        .reports-form-group .form-control, .reports-form-group .form-select { background: var(--surface); color: var(--text); border: 1px solid var(--border); }
        .reports-actions { display:flex; flex-wrap:wrap; gap: .75rem; margin-top: 1rem; }
        .reports-kpis { display:grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: .95rem; }
        .reports-card { background: var(--surface); border: 1px solid var(--border); border-radius: 1.15rem; padding: 1rem 1.1rem; box-shadow: var(--shadow); }
        .reports-card-header { font-weight: 700; margin-bottom: .8rem; color: var(--text); }
        .reports-chart-grid { display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .95rem; }
        .chart-wrap { position: relative; height: 260px; }
        .full-width { grid-column: 1 / -1; }
        .reports-badge { color: var(--primary-strong); font-size: .85rem; font-weight: 600; }
        .reports-loader { display:flex; align-items:center; gap:.75rem; padding: .75rem 1rem; background: var(--surface); border: 1px solid var(--border); border-radius: 999px; width: fit-content; color: var(--text-muted); box-shadow: var(--shadow); }
        .reports-loader.is-hidden { display:none; }
        .reports-spinner { width: 18px; height: 18px; border: 3px solid rgba(15,157,88,.18); border-top-color: var(--primary); border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .fade-in-up { opacity:0; transform: translateY(18px); animation: fadeInUp .8s ease forwards; }
        @keyframes fadeInUp { to { opacity:1; transform: translateY(0); } }
        @media (max-width: 1100px) { .summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 768px) { .app-shell { flex-direction:column; } .sidebar { width:100%; border-right:0; border-bottom:1px solid var(--border); } .sidebar.collapsed { width:100%; } .content { padding: 1rem; } .topbar { flex-wrap:wrap; } .summary-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
