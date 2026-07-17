<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem RT Terpadu') - RT 01 / RW 05</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ===== DARK THEME (Default) ===== */
        [data-theme="dark"] {
            --bg-body: #0f172a;
            --bg-sidebar: #1e293b;
            --bg-card: #1e293b;
            --bg-input: #0f172a;
            --border-color: #334155;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --text-heading: #ffffff;
            --text-table: #e2e8f0;
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --secondary: #0ea5e9;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --topbar-bg: rgba(30, 41, 59, 0.85);
            --table-header-bg: rgba(15, 23, 42, 0.6);
            --table-row-hover: rgba(51, 65, 85, 0.3);
            --sidebar-user-bg: rgba(15, 23, 42, 0.6);
            --badge-success-bg: rgba(16, 185, 129, 0.15);
            --badge-success-border: rgba(16, 185, 129, 0.3);
            --badge-pending-bg: rgba(245, 158, 11, 0.15);
            --badge-pending-border: rgba(245, 158, 11, 0.3);
            --badge-danger-bg: rgba(239, 68, 68, 0.15);
            --badge-danger-border: rgba(239, 68, 68, 0.3);
            --nav-active-bg: rgba(99, 102, 241, 0.15);
            --nav-active-color: #818cf8;
            --shadow-card: 0 10px 30px -10px rgba(0, 0, 0, 0.3);
            --modal-overlay: rgba(0,0,0,0.7);
        }

        /* ===== LIGHT THEME ===== */
        [data-theme="light"] {
            --bg-body: #f1f5f9;
            --bg-sidebar: #ffffff;
            --bg-card: #ffffff;
            --bg-input: #f8fafc;
            --border-color: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --text-heading: #0f172a;
            --text-table: #334155;
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --secondary: #0ea5e9;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --topbar-bg: rgba(255, 255, 255, 0.9);
            --table-header-bg: #f8fafc;
            --table-row-hover: rgba(241, 245, 249, 0.8);
            --sidebar-user-bg: #f8fafc;
            --badge-success-bg: rgba(16, 185, 129, 0.1);
            --badge-success-border: rgba(16, 185, 129, 0.25);
            --badge-pending-bg: rgba(245, 158, 11, 0.1);
            --badge-pending-border: rgba(245, 158, 11, 0.25);
            --badge-danger-bg: rgba(239, 68, 68, 0.1);
            --badge-danger-border: rgba(239, 68, 68, 0.25);
            --nav-active-bg: rgba(99, 102, 241, 0.08);
            --nav-active-color: #4f46e5;
            --shadow-card: 0 4px 20px -4px rgba(0, 0, 0, 0.08);
            --modal-overlay: rgba(0,0,0,0.4);
        }

        :root {
            --gradient-accent: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #ec4899 100%);
            --gradient-emerald: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --gradient-sky: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            --gradient-amber: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            transition: background-color 0.35s ease, color 0.35s ease;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            transition: background 0.35s ease, border-color 0.35s ease;
        }

        .sidebar-brand {
            padding: 20px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border-color);
        }

        .brand-icon {
            width: 40px; height: 40px; border-radius: 12px;
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #ec4899 100%);
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }

        .brand-text h2 { font-size: 16px; font-weight: 800; color: var(--text-heading); }
        .brand-text p { font-size: 11px; color: var(--text-muted); font-weight: 500; }

        .sidebar-nav {
            padding: 16px 12px; display: flex; flex-direction: column;
            gap: 4px; flex: 1; overflow-y: auto;
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
        .sidebar-nav::-webkit-scrollbar {
            display: none; /* Chrome, Safari, Opera */
        }

        .nav-label {
            font-size: 10px; text-transform: uppercase; letter-spacing: 1px;
            color: var(--text-muted); padding: 10px 12px 4px; font-weight: 800;
        }

        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 14px; color: var(--text-muted); text-decoration: none;
            border-radius: 8px; font-size: 13px; font-weight: 600;
            transition: all 0.2s ease;
        }
        .nav-item i { font-size: 15px; width: 18px; text-align: center; }
        .nav-item:hover, .nav-item.active { background: var(--nav-active-bg); color: var(--nav-active-color); }
        .nav-item.active { border-left: 3px solid var(--primary); }

        .sidebar-user {
            padding: 14px 16px; border-top: 1px solid var(--border-color);
            display: flex; align-items: center; justify-content: space-between;
            background: var(--sidebar-user-bg);
            transition: background 0.35s ease;
        }
        .user-info { display: flex; align-items: center; gap: 10px; }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%; background: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px; color: #fff;
        }
        .user-details h4 { font-size: 13px; font-weight: 600; color: var(--text-heading); }

        .user-role-badge {
            display: inline-block; padding: 2px 8px; border-radius: 20px;
            font-size: 9px; font-weight: 800; text-transform: uppercase;
        }
        .role-superadmin { background: rgba(239,68,68,0.2); color: #fca5a5; border: 1px solid rgba(239,68,68,0.3); }
        .role-bendahara { background: rgba(16,185,129,0.2); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.3); }
        .role-rt { background: rgba(14,165,233,0.2); color: #7dd3fc; border: 1px solid rgba(14,165,233,0.3); }
        .role-sekretaris { background: rgba(167,139,250,0.2); color: #c4b5fd; border: 1px solid rgba(167,139,250,0.3); }
        .role-warga { background: rgba(245,158,11,0.2); color: #fde047; border: 1px solid rgba(245,158,11,0.3); }

        [data-theme="light"] .role-superadmin { background: rgba(239,68,68,0.1); color: #dc2626; border-color: rgba(239,68,68,0.2); }
        [data-theme="light"] .role-bendahara { background: rgba(16,185,129,0.1); color: #059669; border-color: rgba(16,185,129,0.2); }
        [data-theme="light"] .role-rt { background: rgba(14,165,233,0.1); color: #0284c7; border-color: rgba(14,165,233,0.2); }
        [data-theme="light"] .role-sekretaris { background: rgba(167,139,250,0.1); color: #7c3aed; border-color: rgba(167,139,250,0.2); }
        [data-theme="light"] .role-warga { background: rgba(245,158,11,0.1); color: #d97706; border-color: rgba(245,158,11,0.2); }

        /* Main */
        .main-content {
            margin-left: 260px; flex: 1; display: flex;
            flex-direction: column; min-height: 100vh;
        }

        .topbar {
            height: 65px; background: var(--topbar-bg);
            backdrop-filter: blur(12px); border-bottom: 1px solid var(--border-color);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px; position: sticky; top: 0; z-index: 90;
            transition: background 0.35s ease, border-color 0.35s ease;
        }
        .page-title h1 { font-size: 18px; font-weight: 700; color: var(--text-heading); }

        .topbar-right { display: flex; align-items: center; gap: 14px; }

        /* Theme Toggle Button */
        .theme-toggle {
            width: 42px; height: 42px; border-radius: 12px;
            background: var(--bg-card); border: 1px solid var(--border-color);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 16px; color: var(--text-muted);
            transition: all 0.3s ease;
        }
        .theme-toggle:hover { color: var(--primary); border-color: var(--primary); transform: rotate(20deg); }
        [data-theme="dark"] .theme-toggle .fa-sun { display: inline; }
        [data-theme="dark"] .theme-toggle .fa-moon { display: none; }
        [data-theme="light"] .theme-toggle .fa-sun { display: none; }
        [data-theme="light"] .theme-toggle .fa-moon { display: inline; }

        .quick-role-bar {
            display: flex; align-items: center; gap: 6px;
            background: var(--bg-input); padding: 4px 10px; border-radius: 30px;
            border: 1px solid var(--border-color);
        }
        .quick-role-label { font-size: 10px; color: var(--text-muted); font-weight: 700; }
        .btn-role-chip {
            padding: 3px 8px; border-radius: 16px; font-size: 10px; font-weight: 700;
            color: var(--text-muted); text-decoration: none; transition: all 0.2s;
        }
        .btn-role-chip:hover { color: var(--text-heading); background: var(--nav-active-bg); }

        .content-body { padding: 24px; flex: 1; }

        .grid { display: grid; gap: 20px; }
        .grid-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }

        .card {
            background: var(--bg-card); border: 1px solid var(--border-color);
            border-radius: 14px; padding: 20px; box-shadow: var(--shadow-card);
            transition: background 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        }
        .card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
        .card-title { font-size: 15px; font-weight: 700; color: var(--text-heading); display: flex; align-items: center; gap: 8px; }

        .metric-card { position: relative; overflow: hidden; }
        .metric-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff;
        }
        .metric-value { font-size: 24px; font-weight: 800; color: var(--text-heading); margin: 10px 0 2px; }
        .metric-sub { font-size: 11px; color: var(--text-muted); font-weight: 500; }

        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th {
            background: var(--table-header-bg); color: var(--text-muted);
            font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;
            padding: 12px 14px; font-weight: 700; border-bottom: 1px solid var(--border-color);
        }
        td { padding: 14px; font-size: 13px; border-bottom: 1px solid var(--border-color); color: var(--text-table); }
        tr:hover td { background: var(--table-row-hover); }

        .badge { padding: 3px 10px; border-radius: 20px; font-size: 10px; font-weight: 800; display: inline-block; }
        .badge-success { background: var(--badge-success-bg); color: #34d399; border: 1px solid var(--badge-success-border); }
        .badge-pending { background: var(--badge-pending-bg); color: #fbbf24; border: 1px solid var(--badge-pending-border); }
        .badge-danger { background: var(--badge-danger-bg); color: #f87171; border: 1px solid var(--badge-danger-border); }

        [data-theme="light"] .badge-success { color: #059669; }
        [data-theme="light"] .badge-pending { color: #d97706; }
        [data-theme="light"] .badge-danger { color: #dc2626; }

        .btn {
            padding: 8px 14px; border-radius: 8px; font-size: 12px; font-weight: 600;
            cursor: pointer; border: none; display: inline-flex; align-items: center;
            gap: 6px; text-decoration: none; transition: all 0.2s ease;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-success { background: var(--success); color: #fff; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-secondary { background: #334155; color: #fff; }
        [data-theme="light"] .btn-secondary { background: #e2e8f0; color: #334155; }

        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 11px; font-weight: 700; color: var(--text-muted); margin-bottom: 4px; text-transform: uppercase; }
        .form-control {
            width: 100%; padding: 9px 12px; background: var(--bg-input);
            border: 1px solid var(--border-color); border-radius: 8px;
            color: var(--text-main); font-size: 13px;
            transition: background 0.35s ease, border-color 0.35s ease, color 0.35s ease;
        }
        .form-control:focus { outline: none; border-color: var(--primary); }
        select.form-control { appearance: auto; }

        .alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: var(--badge-success-bg); color: #34d399; border: 1px solid var(--badge-success-border); }
        .alert-error { background: var(--badge-danger-bg); color: #f87171; border: 1px solid var(--badge-danger-border); }
        [data-theme="light"] .alert-success { color: #059669; }
        [data-theme="light"] .alert-error { color: #dc2626; }

        @media (max-width: 1024px) {
            .grid-4, .grid-3 { grid-template-columns: repeat(2, 1fr); }
            .sidebar { width: 80px; }
            .brand-text, .nav-label, .sidebar-user .user-details { display: none; }
            .main-content { margin-left: 80px; }
        }
        @media (max-width: 768px) {
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
        }

        /* ===== LIGHT THEME CONTRAST & VISIBILITY OVERRIDES ===== */
        [data-theme="light"] h1[style*="color: #fff"], [data-theme="light"] h1[style*="color:#fff"], [data-theme="light"] h1[style*="color: #ffffff"], [data-theme="light"] h1[style*="color:#ffffff"],
        [data-theme="light"] h2[style*="color: #fff"], [data-theme="light"] h2[style*="color:#fff"], [data-theme="light"] h2[style*="color: #ffffff"], [data-theme="light"] h2[style*="color:#ffffff"],
        [data-theme="light"] h3[style*="color: #fff"], [data-theme="light"] h3[style*="color:#fff"], [data-theme="light"] h3[style*="color: #ffffff"], [data-theme="light"] h3[style*="color:#ffffff"],
        [data-theme="light"] h4[style*="color: #fff"], [data-theme="light"] h4[style*="color:#fff"], [data-theme="light"] h4[style*="color: #ffffff"], [data-theme="light"] h4[style*="color:#ffffff"],
        [data-theme="light"] p[style*="color: #fff"], [data-theme="light"] p[style*="color:#fff"], [data-theme="light"] p[style*="color: #ffffff"], [data-theme="light"] p[style*="color:#ffffff"],
        [data-theme="light"] span[style*="color: #fff"], [data-theme="light"] span[style*="color:#fff"], [data-theme="light"] span[style*="color: #ffffff"], [data-theme="light"] span[style*="color:#ffffff"],
        [data-theme="light"] label[style*="color: #fff"], [data-theme="light"] label[style*="color:#fff"], [data-theme="light"] label[style*="color: #ffffff"], [data-theme="light"] label[style*="color:#ffffff"],
        [data-theme="light"] td[style*="color: #fff"], [data-theme="light"] td[style*="color:#fff"], [data-theme="light"] td[style*="color: #ffffff"], [data-theme="light"] td[style*="color:#ffffff"],
        [data-theme="light"] th[style*="color: #fff"], [data-theme="light"] th[style*="color:#fff"], [data-theme="light"] th[style*="color: #ffffff"], [data-theme="light"] th[style*="color:#ffffff"],
        [data-theme="light"] strong[style*="color: #fff"], [data-theme="light"] strong[style*="color:#fff"], [data-theme="light"] strong[style*="color: #ffffff"], [data-theme="light"] strong[style*="color:#ffffff"],
        [data-theme="light"] div[style*="color: #fff"], [data-theme="light"] div[style*="color:#fff"], [data-theme="light"] div[style*="color: #ffffff"], [data-theme="light"] div[style*="color:#ffffff"] {
            color: var(--text-heading) !important;
        }

        /* Additional Light Mode Contrast Tweaks */
        [data-theme="light"] .card-title {
            color: var(--text-heading) !important;
        }
        [data-theme="light"] .metric-value {
            color: var(--text-heading) !important;
        }
        [data-theme="light"] th {
            color: var(--text-muted) !important;
            font-weight: 700;
        }
        [data-theme="light"] td {
            color: var(--text-main) !important;
        }

        /* ===== SAAS TOAST NOTIFICATION STYLING ===== */
        .toast-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 380px;
            width: calc(100% - 48px);
        }
        .toast-alert {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px 20px;
            border-radius: 16px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.25), 0 8px 10px -6px rgba(0, 0, 0, 0.25);
            color: var(--text-main);
            transform: translateX(120%);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s ease;
            opacity: 0;
        }
        .toast-alert.show {
            transform: translateX(0);
            opacity: 1;
        }
        .toast-icon {
            font-size: 20px;
            margin-top: 2px;
            flex-shrink: 0;
        }
        .toast-success {
            border-left: 4px solid var(--success);
        }
        .toast-success .toast-icon {
            color: var(--success);
        }
        .toast-error {
            border-left: 4px solid var(--danger);
        }
        .toast-error .toast-icon {
            color: var(--danger);
        }
        .toast-content {
            flex: 1;
        }
        .toast-title {
            font-weight: 700;
            font-size: 14px;
            color: var(--text-heading);
            margin-bottom: 2px;
        }
        .toast-message {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.4;
        }
        .toast-close {
            cursor: pointer;
            color: var(--text-muted);
            font-size: 16px;
            margin-top: 2px;
            transition: color 0.2s;
        }
        .toast-close:hover {
            color: var(--text-heading);
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="fa-solid fa-building-flag"></i></div>
            <div class="brand-text">
                <h2>Sistem RT 01</h2>
                <p>Graha Asri Perumahan</p>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-label">Utama</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i> <span>Dashboard</span>
            </a>

            <div class="nav-label">Keuangan & Ekonomi</div>
            <a href="{{ route('kas.index') }}" class="nav-item {{ request()->routeIs('kas.*') ? 'active' : '' }}">
                <i class="fa-solid fa-cash-register"></i> <span>Kas RT</span>
            </a>
            <a href="{{ route('iuran.index') }}" class="nav-item {{ request()->routeIs('iuran.*') ? 'active' : '' }}">
                <i class="fa-solid fa-receipt"></i> <span>Iuran Warga</span>
            </a>
            @if(in_array(auth()->user()->role, ['superadmin', 'bendahara', 'rt', 'sekretaris']))
            <a href="{{ route('tagihan.index') }}" class="nav-item {{ request()->routeIs('tagihan.*') && !request()->routeIs('tagihan.warga') && !request()->routeIs('tagihan.category.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-invoice-dollar"></i> <span>Tagihan Warga</span>
            </a>
            <a href="{{ route('tagihan.category.index') }}" class="nav-item {{ request()->routeIs('tagihan.category.*') ? 'active' : '' }}">
                <i class="fa-solid fa-tags"></i> <span>Nama Iuran</span>
            </a>
            @endif
            @if(auth()->user()->role === 'warga')
            <a href="{{ route('tagihan.warga') }}" class="nav-item {{ request()->routeIs('tagihan.warga') ? 'active' : '' }}">
                <i class="fa-solid fa-file-invoice-dollar"></i> <span>Tagihan Saya</span>
            </a>
            @endif
            <a href="{{ route('koperasi.index') }}" class="nav-item {{ request()->routeIs('koperasi.*') ? 'active' : '' }}">
                <i class="fa-solid fa-piggy-bank"></i> <span>Koperasi Warga</span>
            </a>
            <a href="{{ route('bank_sampah.index') }}" class="nav-item {{ request()->routeIs('bank_sampah.*') ? 'active' : '' }}">
                <i class="fa-solid fa-recycle"></i> <span>Bank Sampah</span>
            </a>
            <a href="{{ route('umkm.index') }}" class="nav-item {{ request()->routeIs('umkm.*') ? 'active' : '' }}">
                <i class="fa-solid fa-store"></i> <span>UMKM Warga</span>
            </a>
            <a href="{{ route('rukem.index') }}" class="nav-item {{ request()->routeIs('rukem.*') ? 'active' : '' }}">
                <i class="fa-solid fa-hand-holding-heart"></i> <span>Rukem (Sosial)</span>
            </a>

            <div class="nav-label">Layanan & Keamanan</div>
            <a href="{{ route('surat.index') }}" class="nav-item {{ request()->routeIs('surat.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-signature"></i> <span>Surat Menyurat</span>
            </a>
            <a href="{{ route('ronda.index') }}" class="nav-item {{ request()->routeIs('ronda.*') ? 'active' : '' }}">
                <i class="fa-solid fa-shield-halved"></i> <span>Keamanan & Ronda</span>
            </a>
            <a href="{{ route('posyandu.index') }}" class="nav-item {{ request()->routeIs('posyandu.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-nurse"></i> <span>Posyandu</span>
            </a>

            <div class="nav-label">Fasilitas & Komunitas</div>
            <a href="{{ route('kegiatan.index') }}" class="nav-item {{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-check"></i> <span>Kegiatan RT</span>
            </a>
            <a href="{{ route('aset.index') }}" class="nav-item {{ request()->routeIs('aset.*') ? 'active' : '' }}">
                <i class="fa-solid fa-boxes-stacked"></i> <span>Aset Inventaris</span>
            </a>
            <a href="{{ route('aspirasi.index') }}" class="nav-item {{ request()->routeIs('aspirasi.*') ? 'active' : '' }}">
                <i class="fa-solid fa-comments"></i> <span>Aspirasi & Aduan</span>
            </a>
            <a href="{{ route('announcements.index') }}" class="nav-item {{ request()->routeIs('announcements.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bullhorn"></i> <span>Pengumuman</span>
            </a>

            <div class="nav-label">Organisasi & Pengaturan</div>
            <a href="{{ route('pengurus.index') }}" class="nav-item {{ request()->routeIs('pengurus.*') ? 'active' : '' }}">
                <i class="fa-solid fa-sitemap"></i> <span>Pengurus RT</span>
            </a>
            @if(in_array(auth()->user()->role, ['superadmin', 'bendahara', 'rt', 'sekretaris']))
            <a href="{{ route('warga.index') }}" class="nav-item {{ request()->routeIs('warga.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> <span>Data Warga & User</span>
            </a>
            @endif
            @if(in_array(auth()->user()->role, ['superadmin', 'rt', 'sekretaris']))
            <a href="{{ route('aktivitas.index') }}" class="nav-item {{ request()->routeIs('aktivitas.*') ? 'active' : '' }}">
                <i class="fa-solid fa-clock-rotate-left"></i> <span>Log Aktivitas</span>
            </a>
            @endif
            <a href="{{ route('settings.index') }}" class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-gear"></i> <span>Pengaturan Profil</span>
            </a>
        </nav>

        <div class="sidebar-user">
            <div class="user-info">
                @if(auth()->user()->avatar)
                    <img src="{{ asset(auth()->user()->avatar) }}" alt="Avatar" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 2px solid var(--primary); margin-right: 4px;">
                @else
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                @endif
                <div class="user-details">
                    <h4>{{ Str::limit(auth()->user()->name, 13) }}</h4>
                    <span class="user-role-badge role-{{ auth()->user()->role }}">{{ auth()->user()->role }}</span>
                </div>
            </div>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: var(--text-muted);" title="Keluar">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header class="topbar">
            <div class="page-title">
                <h1>@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="topbar-right">
                <!-- Theme Toggle -->
                <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark / Light Mode">
                    <i class="fa-solid fa-sun"></i>
                    <i class="fa-solid fa-moon"></i>
                </button>

                <!-- Demo Quick Switcher -->
                <div class="quick-role-bar">
                    <span class="quick-role-label"><i class="fa-solid fa-bolt" style="color: #f59e0b;"></i> Demo:</span>
                    <a href="{{ route('quick-login', 'admin@kasrt.local') }}" class="btn-role-chip" style="{{ auth()->user()->role === 'superadmin' ? 'color:#818cf8; font-weight:800;' : '' }}">Superadmin</a>
                    <a href="{{ route('quick-login', 'bendahara@kasrt.local') }}" class="btn-role-chip" style="{{ auth()->user()->role === 'bendahara' ? 'color:#34d399; font-weight:800;' : '' }}">Bendahara</a>
                    <a href="{{ route('quick-login', 'rt@kasrt.local') }}" class="btn-role-chip" style="{{ auth()->user()->role === 'rt' ? 'color:#38bdf8; font-weight:800;' : '' }}">Ketua RT</a>
                    <a href="{{ route('quick-login', 'sekretaris@kasrt.local') }}" class="btn-role-chip" style="{{ auth()->user()->role === 'sekretaris' ? 'color:#a78bfa; font-weight:800;' : '' }}">Sekretaris</a>
                    <a href="{{ route('quick-login', 'budi@kasrt.local') }}" class="btn-role-chip" style="{{ auth()->user()->role === 'warga' ? 'color:#fbbf24; font-weight:800;' : '' }}">Warga</a>
                </div>
            </div>
        </header>

        <div class="content-body">
            @yield('content')
        </div>
    </main>

    <!-- Floating SAAS Alerts -->
    <div class="toast-container">
        @if(session('success'))
            <div class="toast-alert toast-success" id="toast-success">
                <i class="fa-solid fa-circle-check toast-icon"></i>
                <div class="toast-content">
                    <div class="toast-title">Sukses</div>
                    <div class="toast-message">{{ session('success') }}</div>
                </div>
                <i class="fa-solid fa-xmark toast-close" onclick="closeToast('toast-success')"></i>
            </div>
        @endif
        @if(session('error'))
            <div class="toast-alert toast-error" id="toast-error">
                <i class="fa-solid fa-circle-exclamation toast-icon"></i>
                <div class="toast-content">
                    <div class="toast-title">Gagal</div>
                    <div class="toast-message">{{ session('error') }}</div>
                </div>
                <i class="fa-solid fa-xmark toast-close" onclick="closeToast('toast-error')"></i>
            </div>
        @endif
        @if($errors->any())
            <div class="toast-alert toast-error" id="toast-error-validation">
                <i class="fa-solid fa-circle-exclamation toast-icon"></i>
                <div class="toast-content">
                    <div class="toast-title">Validasi Gagal</div>
                    <div class="toast-message">{{ $errors->first() }}</div>
                </div>
                <i class="fa-solid fa-xmark toast-close" onclick="closeToast('toast-error-validation')"></i>
            </div>
        @endif
    </div>

    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('kas_rt_theme', next);
        }

        // Restore saved theme on load
        (function() {
            const saved = localStorage.getItem('kas_rt_theme');
            if (saved) {
                document.documentElement.setAttribute('data-theme', saved);
            }
        })();

        // Toast alert automation
        document.addEventListener('DOMContentLoaded', function() {
            const toasts = document.querySelectorAll('.toast-alert');
            toasts.forEach(toast => {
                // Slide in toast
                setTimeout(() => {
                    toast.classList.add('show');
                }, 150);
                
                // Auto dismiss toast
                setTimeout(() => {
                    closeToast(toast.id);
                }, 5000); // 5 seconds
            });
        });

        function closeToast(id) {
            const toast = document.getElementById(id);
            if (toast) {
                toast.classList.remove('show');
                setTimeout(() => {
                    toast.remove();
                }, 400);
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
