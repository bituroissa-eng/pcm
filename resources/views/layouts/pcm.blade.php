<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PCM') – PCM Inventory System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        const storedTheme = localStorage.getItem('theme') || 'dark';
        if (storedTheme === 'light') {
            document.documentElement.setAttribute('data-theme', 'light');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }
    </script>
    <style>
        :root {
            --bg-primary: #0c111c;
            --bg-secondary: #111825;
            --bg-card: rgba(255,255,255,0.05);
            --bg-card-hover: rgba(255,255,255,0.08);
            --border: rgba(255,255,255,0.08);
            --border-light: rgba(255,255,255,0.06);
            --text-primary: #f8fbff;
            --text-secondary: #94a3b8;
            --text-muted: #7e95ad;
            --accent: #0ea5a4;
            --accent-soft: rgba(14,165,164,0.18);
            --accent-glow: rgba(14,165,164,0.35);
            --accent-gradient: linear-gradient(135deg,#0ea5a4,#06b6d4);
            --success: #22c55e;
            --success-soft: rgba(34,197,94,0.15);
            --warning: #f59e0b;
            --warning-soft: rgba(245,158,11,0.15);
            --danger: #ef4444;
            --danger-soft: rgba(239,68,68,0.15);
            --info: #38bdf8;
            --info-soft: rgba(56,189,248,0.15);
            --purple: #06b6d4;
            --sidebar-w: 260px;
            --topbar-h: 64px;
            --radius: 12px;
            --radius-lg: 16px;
            --shadow: 0 4px 24px rgba(0,0,0,0.35);
            --bg-input: rgba(255,255,255,0.05);
            --bg-btn-secondary: rgba(255,255,255,0.06);
        }

        :root[data-theme="light"] {
            --bg-primary: #e8eef7;
            --bg-secondary: #f7f9fc;
            --bg-card: #ffffff;
            --bg-card-hover: #f1f5f9;
            --border: #d1d9e4;
            --border-light: #e2e8f0;
            --text-primary: #102a43;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --accent: #0f9ea2;
            --accent-soft: rgba(14,165,164,0.14);
            --accent-glow: rgba(14,165,164,0.22);
            --accent-gradient: linear-gradient(135deg,#0ea5a4,#06b6d4);
            --success: #16a34a;
            --success-soft: rgba(22,163,74,0.12);
            --warning: #b45309;
            --warning-soft: rgba(245,158,11,0.12);
            --danger: #dc2626;
            --danger-soft: rgba(220,38,38,0.12);
            --info: #2563eb;
            --info-soft: rgba(37,99,235,0.12);
            --purple: #06b6d4;
            --shadow: 0 18px 48px rgba(15,23,42,0.12);
            --bg-input: #f1f5f9;
            --bg-btn-secondary: #f1f5f9;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:var(--bg-primary); color:var(--text-primary); min-height:100vh; display:flex; }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--bg-secondary);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            transition: transform .3s ease;
        }
        .sidebar-brand {
            padding: 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand-icon {
            width: 40px; height: 40px;
            background: var(--accent-gradient);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .brand-icon svg { color: #fff; }
        .brand-text h2 { font-size:18px; font-weight:800; color:var(--text-primary); }
        .brand-text p { font-size:11px; color:var(--text-muted); margin-top:1px; }

        .sidebar-nav { flex:1; padding:16px 12px; overflow-y:auto; }
        .nav-section-label {
            font-size:10px; font-weight:600; color:var(--text-muted);
            text-transform:uppercase; letter-spacing:1px;
            padding: 12px 8px 6px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 10px;
            color: var(--text-secondary); text-decoration: none;
            font-size: 14px; font-weight: 500;
            transition: all .2s; cursor:pointer;
            margin-bottom: 2px;
        }
        .nav-item:hover { background:var(--bg-card-hover); color:var(--text-primary); }
        .nav-item.active { background:var(--accent-soft); color:var(--accent); }
        .nav-item.active svg { color:var(--accent); }
        .nav-item svg { flex-shrink:0; color:var(--text-muted); transition:color .2s; }
        .nav-item:hover svg { color:var(--text-primary); }
        .nav-badge {
            margin-left:auto;
            background:var(--danger);
            color:#fff;
            font-size:10px; font-weight:700;
            padding:2px 7px; border-radius:20px;
            min-width:20px; text-align:center;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--border);
        }
        .user-card {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 10px;
            background:var(--bg-card);
        }
        .user-avatar {
            width:36px; height:36px; border-radius:9px;
            background: var(--accent-gradient);
            display:flex; align-items:center; justify-content:center;
            font-weight:700; font-size:14px; color:#fff; flex-shrink:0;
        }
        .user-info { flex:1; min-width:0; }
        .user-info strong { display:block; font-size:13px; font-weight:600; color:var(--text-primary); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .user-info span { font-size:11px; color:var(--text-muted); }
        .logout-btn {
            width:28px; height:28px; background:transparent;
            border:1px solid var(--border); border-radius:8px;
            color:var(--text-muted); cursor:pointer;
            display:flex; align-items:center; justify-content:center;
            transition:all .2s;
        }
        .logout-btn:hover { background:var(--danger-soft); border-color:var(--danger); color:var(--danger); }

        /* MAIN CONTENT */
        .main-wrap {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            height: var(--topbar-h);
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center;
            padding: 0 24px;
            gap: 16px;
            position: sticky; top:0; z-index:50;
        }
        .topbar-hamburger {
            display:none;
            width:36px; height:36px; background:transparent;
            border:1px solid var(--border); border-radius:8px;
            color:var(--text-secondary); cursor:pointer;
            align-items:center; justify-content:center;
        }
        .topbar-title { flex:1; }
        .topbar-title h1 { font-size:18px; font-weight:700; color:var(--text-primary); }
        .topbar-title p { font-size:12px; color:var(--text-muted); }

        .topbar-actions { display:flex; align-items:center; gap:10px; }

        /* Expiry Badge in topbar */
        .expiry-badge {
            display:flex; align-items:center; gap:6px;
            padding:6px 12px; border-radius:20px;
            font-size:12px; font-weight:600;
        }
        .expiry-ok { background:var(--success-soft); color:var(--success); border:1px solid rgba(34,197,94,.2); }
        .expiry-warn { background:var(--warning-soft); color:var(--warning); border:1px solid rgba(245,158,11,.2); }
        .expiry-critical { background:var(--danger-soft); color:var(--danger); border:1px solid rgba(239,68,68,.3); animation:pulseBorder 2s infinite; }
        @keyframes pulseBorder { 0%,100%{box-shadow:0 0 0 0 rgba(239,68,68,.4);} 50%{box-shadow:0 0 0 4px rgba(239,68,68,.0);} }

        /* Notification Bell */
        .notif-btn {
            position:relative; width:38px; height:38px;
            background:var(--bg-card); border:1px solid var(--border); border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            cursor:pointer; color:var(--text-secondary); transition:all .2s;
        }
        .notif-btn:hover { background:var(--bg-card-hover); color:var(--text-primary); }
        .notif-dot {
            position:absolute; top:6px; right:6px;
            width:8px; height:8px; background:var(--danger); border-radius:50%;
            border:2px solid var(--bg-secondary);
        }

        /* CONTENT AREA */
        .content-area { flex:1; padding:24px; }

        /* CARDS & COMPONENTS */
        .card {
            background:var(--bg-card);
            border:1px solid var(--border);
            border-radius:var(--radius-lg);
            padding:24px;
        }
        .card-title { font-size:16px; font-weight:700; color:var(--text-primary); margin-bottom:4px; }
        .card-subtitle { font-size:13px; color:var(--text-secondary); margin-bottom:20px; }

        /* Stats Grid */
        .stats-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:16px; margin-bottom:24px; }
        .stat-card {
            background:var(--bg-card);
            border:1px solid var(--border);
            border-radius:var(--radius-lg);
            padding:20px;
            display:flex; align-items:center; gap:16px;
            transition:all .2s; cursor:default;
        }
        .stat-card:hover { background:var(--bg-card-hover); border-color:rgba(255,255,255,.12); }
        .stat-icon {
            width:48px; height:48px; border-radius:12px;
            display:flex; align-items:center; justify-content:center;
            flex-shrink:0;
        }
        .stat-icon.purple { background:rgba(14,165,164,.18); color:var(--accent); }
        .stat-icon.green  { background:var(--success-soft); color:var(--success); }
        .stat-icon.amber  { background:var(--warning-soft); color:var(--warning); }
        .stat-icon.red    { background:var(--danger-soft); color:var(--danger); }
        .stat-icon.blue   { background:var(--info-soft); color:var(--info); }
        .stat-label { font-size:12px; color:var(--text-secondary); margin-bottom:4px; }
        .stat-value { font-size:28px; font-weight:800; color:var(--text-primary); line-height:1; }
        .stat-sub { font-size:11px; color:var(--text-muted); margin-top:4px; }

        /* Table scroll wrapper: limits height for long lists and keeps header sticky */
        .table-wrap { max-height: 520px; overflow:auto; border-radius:8px; }
        .table-wrap table { width:100%; border-collapse:collapse; }
        .table-wrap thead th { position: sticky; top: 0; background: var(--bg-secondary); z-index: 2; }
        @media (max-width: 1200px) { .table-wrap { max-height: 420px; } }
        @media (max-width: 768px) { .table-wrap { max-height: 360px; } }

        /* Tabs */
        .tabs { margin-bottom:24px; }
        .tab-nav {
            display:flex; gap:4px; border-bottom:2px solid var(--border);
            margin-bottom:24px; overflow-x:auto; scrollbar-width:none;
        }
        .tab-nav::-webkit-scrollbar { display:none; }
        .tab-btn {
            padding:10px 18px; border:none; background:transparent;
            font-size:13px; font-weight:500; color:var(--text-secondary);
            cursor:pointer; border-bottom:2px solid transparent;
            margin-bottom:-2px; transition:all .2s; white-space:nowrap;
            font-family:'Inter',sans-serif; border-radius:8px 8px 0 0;
            display:flex; align-items:center; gap:6px;
        }
        .tab-btn:hover { color:var(--text-primary); }
        .tab-btn.active { color:var(--accent); border-bottom-color:var(--accent); background:var(--accent-soft); }
        .tab-btn .badge { background:var(--danger); color:#fff; font-size:10px; padding:1px 6px; border-radius:10px; }
        .tab-pane { display:none; }
        .tab-pane.active { display:block; }

        /* Table */
        .table-wrap { overflow-x:auto; }
        table.pcm-table { width:100%; border-collapse:collapse; font-size:13px; }
        .pcm-table thead th {
            padding:10px 14px; text-align:left;
            font-size:11px; font-weight:600; color:var(--text-muted);
            text-transform:uppercase; letter-spacing:.5px;
            background:var(--border-light);
            border-bottom:1px solid var(--border);
        }
        .pcm-table tbody td {
            padding:12px 14px; border-bottom:1px solid var(--border-light);
            color:var(--text-primary); vertical-align:middle;
        }
        .pcm-table tbody tr:hover { background:var(--bg-card-hover); }
        .pcm-table tbody tr:last-child td { border-bottom:none; }

        /* Badges */
        .badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
        .badge-success { background:var(--success-soft); color:var(--success); }
        .badge-danger  { background:var(--danger-soft); color:var(--danger); }
        .badge-warning { background:var(--warning-soft); color:var(--warning); }
        .badge-info    { background:var(--info-soft); color:var(--info); }
        .badge-purple  { background:rgba(14,165,164,.18); color:var(--accent); }
        .badge-gray    { background:var(--border-light); color:var(--text-secondary); }

        /* Forms */
        .form-group { margin-bottom:16px; }
        .form-label { display:block; font-size:12px; font-weight:500; color:var(--text-secondary); margin-bottom:6px; }
        .form-control {
            width:100%;
            background:var(--bg-input);
            border:1px solid var(--border);
            border-radius:10px;
            padding:10px 14px;
            color:var(--text-primary);
            font-size:14px;
            font-family:'Inter',sans-serif;
            outline:none; transition:all .2s;
        }
        .form-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px var(--accent-glow); background:rgba(99,102,241,.05); }
        .form-control::placeholder { color:var(--text-muted); }
        select.form-control option { background:var(--bg-secondary); color:var(--text-primary); }
        textarea.form-control { resize:vertical; }

        /* Buttons */
        .btn { display:inline-flex; align-items:center; gap:6px; padding:9px 18px; border-radius:10px; font-size:13px; font-weight:600; font-family:'Inter',sans-serif; cursor:pointer; border:none; transition:all .2s; text-decoration:none; }
        .btn:disabled { opacity:.5; cursor:not-allowed; }
        .btn-primary { background: var(--accent-gradient); color:#fff; box-shadow:0 4px 15px var(--accent-glow); }
        .btn-primary:hover { box-shadow:0 6px 20px var(--accent-glow); transform:translateY(-1px); }
        .btn-success { background:var(--success-soft); color:var(--success); border:1px solid rgba(34,197,94,.2); }
        .btn-success:hover { background:rgba(34,197,94,.25); }
        .btn-danger  { background:var(--danger-soft); color:var(--danger); border:1px solid rgba(239,68,68,.2); }
        .btn-danger:hover  { background:rgba(239,68,68,.25); }
        .btn-secondary { background:var(--bg-btn-secondary); color:var(--text-secondary); border:1px solid var(--border); }
        .btn-secondary:hover { background:var(--bg-card-hover); color:var(--text-primary); }
        .btn-sm { padding:6px 12px; font-size:12px; border-radius:8px; }
        .btn-xs { padding:4px 9px; font-size:11px; border-radius:6px; }

        /* Alerts */
        .alert { padding:14px 16px; border-radius:12px; margin-bottom:16px; font-size:13px; display:flex; align-items:flex-start; gap:10px; }
        .alert svg { flex-shrink:0; margin-top:1px; }
        .alert-success { background:var(--success-soft); border:1px solid rgba(34,197,94,.25); color:#86efac; }
        .alert-error   { background:var(--danger-soft);  border:1px solid rgba(239,68,68,.25);  color:#fca5a5; }
        .alert-warning { background:var(--warning-soft); border:1px solid rgba(245,158,11,.25); color:#fde68a; }
        .alert-info    { background:var(--info-soft);    border:1px solid rgba(59,130,246,.25);  color:#bfdbfe; }

        /* Grid helpers */
        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
        .grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:20px; }
        .grid-auto { display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:20px; }
        .flex-between { display:flex; justify-content:space-between; align-items:center; }
        .flex-gap { display:flex; align-items:center; gap:10px; }
        .top-bar { display:flex; justify-content:space-between; align-items:center; gap:12px; }
        .top-bar .flex-gap { flex-wrap:wrap; }
        .mb-4 { margin-bottom:16px; }
        .mb-6 { margin-bottom:24px; }
        .mt-4 { margin-top:16px; }

        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            display:none;
            position:fixed; inset:0;
            background:rgba(0,0,0,.6);
            z-index:99;
        }

        /* Section expiry banner */
        .expiry-banner {
            background:linear-gradient(135deg,rgba(239,68,68,.12),rgba(220,38,38,.06));
            border:1px solid rgba(239,68,68,.3);
            border-radius:var(--radius-lg);
            padding:16px 20px;
            display:flex; justify-content:space-between; align-items:center;
            margin-bottom:20px;
        }
        .expiry-banner h3 { font-size:14px; font-weight:700; color:#fca5a5; }
        .expiry-banner p { font-size:12px; color:#fca5a5; opacity:.8; margin-top:2px; }

        /* Responsive */
        @media(max-width:900px){
            .sidebar { transform:translateX(-100%); }
            .sidebar.open { transform:translateX(0); }
            .sidebar-overlay.open { display:block; }
            .main-wrap { margin-left:0; }
            .topbar-hamburger { display:flex; }
            .grid-2 { grid-template-columns:1fr; }
            .grid-3 { grid-template-columns:1fr; }
            .stats-grid { grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); }
            .content-area { padding:16px; }
            .top-bar { flex-direction:column; align-items:stretch; }
            .top-bar .flex-gap { width:100%; justify-content:flex-start; }
        }

        @media(max-width:480px){
            .stats-grid { grid-template-columns:1fr 1fr; }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width:4px; height:4px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:var(--border); border-radius:4px; }
        /* Simple modal overlay/card used by product pages and others */
        .modal-overlay { display:none; position:fixed; inset:0; align-items:center; justify-content:center; background:rgba(0,0,0,0.45); z-index:60; padding:16px; }
        .modal-overlay.active { display:flex; }
        .modal-card { background:var(--bg-secondary); border:1px solid var(--border); border-radius:12px; max-width:760px; width:100%; box-shadow:var(--shadow); padding:18px; }
        .modal-card .product-form-header { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; }
        .modal-card .product-form-title { margin:0; }
        @media(max-width:900px){ .modal-card { max-width:720px; padding:14px; } }
        @media(max-width:480px){ .modal-card { max-width:100%; height:100%; overflow:auto; border-radius:8px; } }
    </style>
</head>
<body>

<!-- Sidebar Overlay (Mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
        </div>
        @php
            $sysName = \App\Models\SystemSetting::getValue('system_name', 'PCM');
            $sysLogo = \App\Models\SystemSetting::getValue('system_logo');
        @endphp
        <div class="brand-text">
            <h2>{{ $sysName }}</h2>
            <p>Inventory System</p>
        </div> 
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Dashboard
        </a>

        @if(in_array(Auth::user()->role, ['super-admin','manager','cashier','sales-man']))
        <div class="nav-section-label">Sales</div>
        <a href="{{ route('pos.index') }}" class="nav-item {{ request()->routeIs('pos.*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4m1.6 8L5 6M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            Point of Sale
        </a>
        @endif

        @if(in_array(Auth::user()->role, ['super-admin','manager','cashier']))
        <a href="{{ route('pos.reports') }}" class="nav-item {{ request()->routeIs('pos.reports') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            Sales Reports
        </a>
        
         @endif
        @if(in_array(Auth::user()->role, ['super-admin','manager']))
        <div class="nav-section-label">Inventory</div>
        <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
            Products
        </a>
        <a href="{{ route('product-categories.index') }}" class="nav-item {{ request()->routeIs('product-categories.*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
            Product Categories
        </a>
        <a href="{{ route('purchases.index') }}" class="nav-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            Purchases
        </a>
        @endif

        @if(Auth::user()->role === 'super-admin')
        <div class="nav-section-label">Administration</div>
        <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            User Management
        </a>
        <a href="{{ route('helpdesk.index') }}" class="nav-item {{ request()->routeIs('helpdesk.*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            Help Desk
            @php $openTickets = \App\Models\HelpDeskTicket::where('status','open')->count(); @endphp
            @if($openTickets > 0)<span class="nav-badge">{{ $openTickets }}</span>@endif
        </a>
        @endif
        @if(in_array(Auth::user()->role, ['super-admin','manager']))
        <a href="{{ route('settings.index') }}" class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
            System Settings
        </a>
        @endif

        @if(in_array(Auth::user()->role, ['cashier','sales-man','manager']))
        <div class="nav-section-label">Support</div>
        <a href="{{ route('helpdesk.create') }}" class="nav-item {{ request()->routeIs('helpdesk.create') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Help Desk
        </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
            <div class="user-info">
                <strong>{{ Auth::user()->name }}</strong>
                <span>{{ ucfirst(str_replace('-',' ',Auth::user()->role)) }}</span>
            </div>
            <div style="display:flex; gap:6px;">
                <a href="{{ route('profile.edit') }}" class="logout-btn" title="Profile & Credentials" style="flex:1; text-align:center; text-decoration:none; display:flex; align-items:center; justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="flex:1;">
                    @csrf
                    <button type="submit" class="logout-btn" title="Logout" style="width:100%;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="main-wrap">
    <!-- TOPBAR -->
    <header class="topbar">
        <button class="topbar-hamburger" id="hamburgerBtn" onclick="toggleSidebar()">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <div class="topbar-title">
            <h1>@yield('page_title', 'Dashboard')</h1>
            <p>@yield('page_subtitle', 'Welcome back, ' . Auth::user()->name)</p>
        </div>
        <div class="topbar-actions">
            @php
                use App\Models\SystemSetting;
                use Carbon\Carbon;
                $installedAt2  = Carbon::parse(SystemSetting::getValue('system_installed_at', now()->toDateString()));
                $expiryDays2   = (int) SystemSetting::getValue('system_expiry_days', 365);
                $expiryDate2   = $installedAt2->copy()->addDays($expiryDays2);
                $daysLeft2     = (int) now()->diffInDays($expiryDate2, false);
            @endphp
            @if($daysLeft2 <= 0)
                <div class="expiry-badge expiry-critical">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    LICENSE EXPIRED
                </div>
            @elseif($daysLeft2 <= 7)
                <div class="expiry-badge expiry-warn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $daysLeft2 }} Day{{ $daysLeft2 == 1 ? '' : 's' }} Left
                </div>
            @else
                <div class="expiry-badge expiry-ok">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $daysLeft2 }} Days Left
                </div>
            @endif

            @php $lowStock = \App\Models\Product::where('quantity','<',5)->count(); @endphp
            <button id="themeToggle" class="notif-btn" title="Toggle Theme" style="margin-right: 4px;">
                <svg id="themeIcon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.364 17.636l-.707.707M17.636 17.636l-.707-.707M6.364 6.364l-.707-.707M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </button>
            <div class="notif-btn" title="Low stock alerts">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                @if($lowStock > 0)<span class="notif-dot"></span>@endif
            </div>
        </div>
    </header>

    <!-- PAGE CONTENT -->
    <main class="content-area">
        @if(session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
}
function closeSidebar(){
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('open');
}
function switchTab(tabId){
    document.querySelectorAll('.tab-pane').forEach(p=>p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
    document.getElementById(tabId).classList.add('active');
    event.currentTarget.classList.add('active');
}

// Theme Toggle Script
const themeToggle = document.getElementById('themeToggle');
const themeIcon = document.getElementById('themeIcon');

function updateThemeIcon(theme) {
    if (theme === 'light') {
        themeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />`;
    } else {
        themeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.364 17.636l-.707.707M17.636 17.636l-.707-.707M6.364 6.364l-.707-.707M15 12a3 3 0 11-6 0 3 3 0 016 0z" />`;
    }
}

// Set initial icon state based on loaded class/attribute
updateThemeIcon(document.documentElement.getAttribute('data-theme') || 'dark');

themeToggle.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    if (currentTheme === 'light') {
        document.documentElement.removeAttribute('data-theme');
        localStorage.setItem('theme', 'dark');
        updateThemeIcon('dark');
    } else {
        document.documentElement.setAttribute('data-theme', 'light');
        localStorage.setItem('theme', 'light');
        updateThemeIcon('light');
    }
});
</script>
@yield('scripts')
</body>
</html>
