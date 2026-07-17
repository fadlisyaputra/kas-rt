<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $rtName }} - Sistem Manajemen Terpadu Lingkungan</title>
    <meta name="description" content="Portal digital warga {{ $rtName }} {{ $housingName }}. Akses informasi pengumuman, kegiatan RT, UMKM warga, layanan surat pengantar, dan laporan keuangan kas RT secara online.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ===== Theme Variables ===== */
        [data-theme="dark"] {
            --bg-body: #0a0e1a;
            --bg-card: rgba(30, 41, 59, 0.7);
            --bg-card-solid: #1e293b;
            --bg-nav: rgba(15, 23, 42, 0.8);
            --border-color: rgba(51, 65, 85, 0.6);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --text-heading: #ffffff;
            --hero-gradient: linear-gradient(180deg, #0a0e1a 0%, #0f172a 100%);
            --glass-bg: rgba(30, 41, 59, 0.5);
            --section-alt: #0f172a;
            --footer-bg: #020617;
        }
        [data-theme="light"] {
            --bg-body: #ffffff;
            --bg-card: rgba(255, 255, 255, 0.8);
            --bg-card-solid: #ffffff;
            --bg-nav: rgba(255, 255, 255, 0.85);
            --border-color: rgba(226, 232, 240, 0.8);
            --text-main: #1e293b;
            --text-muted: #64748b;
            --text-heading: #0f172a;
            --hero-gradient: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%);
            --glass-bg: rgba(255, 255, 255, 0.6);
            --section-alt: #f8fafc;
            --footer-bg: #0f172a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            overflow-x: hidden;
            transition: background 0.4s ease, color 0.4s ease;
        }

        /* ===== Navbar ===== */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            padding: 16px 0;
            background: var(--bg-nav);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            transition: background 0.4s ease;
        }
        .navbar .container {
            max-width: 1200px; margin: 0 auto; padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .nav-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .nav-brand-icon {
            width: 42px; height: 42px; border-radius: 12px;
            background: linear-gradient(135deg, #6366f1, #a855f7, #ec4899);
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff;
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4);
        }
        .nav-brand-text h1 { font-size: 18px; font-weight: 800; color: var(--text-heading); }
        .nav-brand-text p { font-size: 11px; color: var(--text-muted); font-weight: 500; }
        .nav-links { display: flex; align-items: center; gap: 8px; }
        .nav-links a {
            padding: 8px 16px; border-radius: 10px; font-size: 13px; font-weight: 600;
            color: var(--text-muted); text-decoration: none; transition: all 0.25s ease;
        }
        .nav-links a:hover { color: var(--text-heading); background: var(--glass-bg); }
        .nav-links .btn-login {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff; padding: 10px 22px; border-radius: 12px;
            font-weight: 700; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }
        .nav-links .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4); color: #fff; background: linear-gradient(135deg, #4f46e5, #7c3aed); }
        .nav-links .btn-register {
            background: var(--glass-bg);
            border: 1px solid var(--border-color);
            color: var(--text-heading); padding: 10px 20px; border-radius: 12px;
            font-weight: 700; transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .nav-links .btn-register:hover {
            border-color: #6366f1;
            color: #818cf8;
            transform: translateY(-2px);
            background: rgba(99, 102, 241, 0.05);
        }
        .nav-theme-toggle {
            width: 40px; height: 40px; border-radius: 10px;
            background: var(--glass-bg); border: 1px solid var(--border-color);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 16px; color: var(--text-muted);
            transition: all 0.3s ease;
        }
        .nav-theme-toggle:hover { color: #6366f1; border-color: #6366f1; transform: rotate(20deg); }
        [data-theme="dark"] .nav-theme-toggle .fa-sun { display: inline; }
        [data-theme="dark"] .nav-theme-toggle .fa-moon { display: none; }
        [data-theme="light"] .nav-theme-toggle .fa-sun { display: none; }
        [data-theme="light"] .nav-theme-toggle .fa-moon { display: inline; }

        /* ===== Hero Section ===== */
        .hero {
            padding: 160px 24px 100px; text-align: center;
            position: relative;
            background: var(--hero-gradient);
        }
        .hero::before {
            content: ''; position: absolute; inset: 0;
            background:
                radial-gradient(600px circle at 30% 40%, rgba(99, 102, 241, 0.12), transparent 50%),
                radial-gradient(500px circle at 70% 60%, rgba(168, 85, 247, 0.1), transparent 50%),
                radial-gradient(400px circle at 50% 80%, rgba(236, 72, 153, 0.08), transparent 50%);
            pointer-events: none;
        }
        .hero-content { position: relative; z-index: 2; max-width: 800px; margin: 0 auto; }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 8px 20px; border-radius: 50px; font-size: 12px; font-weight: 700;
            background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(168,85,247,0.15));
            border: 1px solid rgba(99,102,241,0.3);
            color: #a78bfa; margin-bottom: 28px; letter-spacing: 0.5px;
        }
        [data-theme="light"] .hero-badge { color: #6366f1; background: rgba(99,102,241,0.08); border-color: rgba(99,102,241,0.2); }
        .hero h1 {
            font-size: 52px; font-weight: 900; line-height: 1.15; margin-bottom: 20px;
            color: var(--text-heading);
        }
        .hero h1 span {
            background: linear-gradient(135deg, #6366f1, #a855f7, #ec4899);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero p { font-size: 18px; color: var(--text-muted); line-height: 1.7; max-width: 600px; margin: 0 auto 40px; }
        .hero-actions { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
        .hero-btn {
            padding: 14px 32px; border-radius: 14px; font-size: 15px; font-weight: 700;
            text-decoration: none; display: inline-flex; align-items: center; gap: 10px;
            transition: all 0.3s ease; border: none; cursor: pointer;
        }
        .hero-btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff; box-shadow: 0 8px 30px rgba(99,102,241,0.35);
        }
        .hero-btn-primary:hover { transform: translateY(-3px); box-shadow: 0 14px 40px rgba(99,102,241,0.4); }
        .hero-btn-outline {
            background: var(--glass-bg); color: var(--text-heading);
            border: 1px solid var(--border-color);
            backdrop-filter: blur(10px);
        }
        .hero-btn-outline:hover { border-color: #6366f1; color: #6366f1; }

        /* ===== Stats Bar ===== */
        .stats-bar {
            max-width: 900px; margin: -50px auto 0; position: relative; z-index: 10;
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 0;
            background: var(--bg-card-solid); border: 1px solid var(--border-color);
            border-radius: 20px; overflow: hidden;
            box-shadow: 0 20px 60px -15px rgba(0,0,0,0.25);
            transition: background 0.4s ease, border-color 0.4s ease;
        }
        .stat-item {
            padding: 28px 20px; text-align: center;
            border-right: 1px solid var(--border-color);
        }
        .stat-item:last-child { border-right: none; }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 14px; margin: 0 auto 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: #fff;
        }
        .stat-value { font-size: 28px; font-weight: 900; color: var(--text-heading); }
        .stat-label { font-size: 12px; color: var(--text-muted); font-weight: 600; margin-top: 4px; }

        /* ===== Section Containers ===== */
        .section { padding: 80px 24px; }
        .section-alt { background: var(--section-alt); transition: background 0.4s ease; }
        .container { max-width: 1200px; margin: 0 auto; }
        .section-header { text-align: center; margin-bottom: 48px; }
        .section-header h2 { font-size: 34px; font-weight: 900; color: var(--text-heading); margin-bottom: 12px; }
        .section-header p { font-size: 16px; color: var(--text-muted); max-width: 550px; margin: 0 auto; line-height: 1.6; }
        .section-header .accent-line {
            width: 60px; height: 4px; border-radius: 4px; margin: 16px auto 0;
            background: linear-gradient(90deg, #6366f1, #ec4899);
        }

        /* ===== Features Grid ===== */
        .features-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .feature-card {
            background: var(--bg-card-solid); border: 1px solid var(--border-color);
            border-radius: 16px; padding: 28px 20px; text-align: center;
            transition: all 0.35s ease; cursor: default;
        }
        .feature-card:hover { transform: translateY(-6px); border-color: rgba(99,102,241,0.4); box-shadow: 0 20px 40px -10px rgba(99,102,241,0.15); }
        .feature-icon {
            width: 56px; height: 56px; border-radius: 16px; margin: 0 auto 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: #fff;
        }
        .feature-card h3 { font-size: 15px; font-weight: 700; color: var(--text-heading); margin-bottom: 8px; }
        .feature-card p { font-size: 12px; color: var(--text-muted); line-height: 1.6; }

        /* ===== Announcement Cards ===== */
        .announcement-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .announce-card {
            background: var(--bg-card-solid); border: 1px solid var(--border-color);
            border-radius: 16px; padding: 24px; position: relative; overflow: hidden;
            transition: all 0.35s ease;
        }
        .announce-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px -10px rgba(0,0,0,0.2); }
        .announce-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, #6366f1, #a855f7, #ec4899);
        }
        .announce-card .date { font-size: 11px; color: var(--text-muted); font-weight: 600; margin-bottom: 10px; }
        .announce-card h3 { font-size: 16px; font-weight: 700; color: var(--text-heading); margin-bottom: 8px; line-height: 1.4; }
        .announce-card p { font-size: 13px; color: var(--text-muted); line-height: 1.6; }

        /* ===== Events Timeline ===== */
        .events-list { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .event-card {
            background: var(--bg-card-solid); border: 1px solid var(--border-color);
            border-radius: 16px; padding: 24px;
            transition: all 0.35s ease; border-left: 4px solid #6366f1;
        }
        .event-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px -10px rgba(0,0,0,0.2); }
        .event-card .event-badge {
            display: inline-block; padding: 4px 12px; border-radius: 8px;
            font-size: 10px; font-weight: 800; text-transform: uppercase;
            background: rgba(99,102,241,0.12); color: #818cf8;
            border: 1px solid rgba(99,102,241,0.2); margin-bottom: 12px;
        }
        [data-theme="light"] .event-card .event-badge { color: #4f46e5; }
        .event-card h3 { font-size: 16px; font-weight: 700; color: var(--text-heading); margin-bottom: 8px; }
        .event-card .event-meta { font-size: 12px; color: var(--text-muted); display: flex; flex-direction: column; gap: 6px; margin-top: 12px; }
        .event-card .event-meta span { display: flex; align-items: center; gap: 8px; }
        .event-card .event-meta i { width: 16px; color: #6366f1; }

        /* ===== UMKM Product Grid ===== */
        .product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .product-card {
            background: var(--bg-card-solid); border: 1px solid var(--border-color);
            border-radius: 16px; overflow: hidden;
            transition: all 0.35s ease;
        }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px -10px rgba(0,0,0,0.2); }
        .product-thumb {
            width: 100%; height: 140px;
            background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(168,85,247,0.1));
            display: flex; align-items: center; justify-content: center;
            font-size: 40px; color: var(--text-muted);
        }
        .product-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .product-body { padding: 18px; }
        .product-body .product-cat {
            display: inline-block; padding: 3px 10px; border-radius: 20px;
            font-size: 10px; font-weight: 700;
            background: rgba(245,158,11,0.12); color: #fbbf24;
            border: 1px solid rgba(245,158,11,0.2); margin-bottom: 8px;
        }
        [data-theme="light"] .product-body .product-cat { color: #d97706; }
        .product-body h3 { font-size: 15px; font-weight: 700; color: var(--text-heading); margin-bottom: 4px; }
        .product-body .shop-name { font-size: 12px; color: #38bdf8; font-weight: 600; margin-bottom: 8px; }
        .product-body .price { font-size: 20px; font-weight: 900; color: #34d399; margin-bottom: 14px; }
        [data-theme="light"] .product-body .price { color: #059669; }
        .product-body .btn-wa {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 10px; border-radius: 12px; width: 100%;
            background: #25D366; color: #fff; font-weight: 700; font-size: 13px;
            text-decoration: none; transition: all 0.25s ease; border: none; cursor: pointer;
        }
        .product-body .btn-wa:hover { background: #1da851; transform: translateY(-2px); }

        /* ===== Pengurus ===== */
        .pengurus-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .pengurus-card {
            background: var(--bg-card-solid); border: 1px solid var(--border-color);
            border-radius: 16px; padding: 28px 20px; text-align: center;
            transition: all 0.35s ease;
        }
        .pengurus-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px -10px rgba(0,0,0,0.15); }
        .pengurus-avatar {
            width: 64px; height: 64px; border-radius: 50%; margin: 0 auto 14px;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; font-weight: 800; color: #fff;
            box-shadow: 0 6px 20px rgba(99,102,241,0.3);
        }
        .pengurus-card h3 { font-size: 15px; font-weight: 700; color: var(--text-heading); margin-bottom: 4px; }
        .pengurus-card .jabatan { font-size: 12px; color: #818cf8; font-weight: 600; }
        [data-theme="light"] .pengurus-card .jabatan { color: #4f46e5; }

        /* ===== CTA Section ===== */
        .cta-section {
            padding: 80px 24px; text-align: center;
            background: linear-gradient(135deg, rgba(99,102,241,0.08), rgba(168,85,247,0.06), rgba(236,72,153,0.04));
        }
        [data-theme="light"] .cta-section { background: linear-gradient(135deg, rgba(99,102,241,0.05), rgba(168,85,247,0.03)); }
        .cta-section h2 { font-size: 32px; font-weight: 900; color: var(--text-heading); margin-bottom: 14px; }
        .cta-section p { font-size: 16px; color: var(--text-muted); margin-bottom: 32px; max-width: 500px; margin-left: auto; margin-right: auto; }

        /* ===== Footer ===== */
        .footer {
            background: var(--footer-bg); padding: 40px 24px; text-align: center;
            border-top: 1px solid rgba(51,65,85,0.5);
        }
        .footer p { font-size: 13px; color: #64748b; }
        .footer a { color: #818cf8; text-decoration: none; }
        .footer .heart { color: #ec4899; }

        /* ===== Responsive ===== */
        @media (max-width: 1024px) {
            .features-grid, .pengurus-grid { grid-template-columns: repeat(2, 1fr); }
            .hero h1 { font-size: 38px; }
        }
        @media (max-width: 768px) {
            .features-grid, .announcement-grid, .events-list, .product-grid, .pengurus-grid { grid-template-columns: 1fr; }
            .stats-bar { grid-template-columns: 1fr; }
            .stat-item { border-right: none; border-bottom: 1px solid var(--border-color); }
            .stat-item:last-child { border-bottom: none; }
            .hero h1 { font-size: 30px; }
            .hero p { font-size: 15px; }
            .nav-links a:not(.btn-login):not(.btn-register) { display: none; }
        }

        /* ===== Animations ===== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-in { animation: fadeInUp 0.6s ease-out forwards; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="/" class="nav-brand">
                <div class="nav-brand-icon"><i class="fa-solid fa-building-flag"></i></div>
                <div class="nav-brand-text">
                    <h1>{{ $rtName }}</h1>
                    <p>{{ $housingName }}</p>
                </div>
            </a>
            <div class="nav-links">
                <a href="#pengumuman">Pengumuman</a>
                <a href="#kegiatan">Kegiatan</a>
                <a href="#umkm">UMKM</a>
                <a href="#pengurus">Pengurus</a>
                <button class="nav-theme-toggle" onclick="toggleTheme()">
                    <i class="fa-solid fa-sun"></i>
                    <i class="fa-solid fa-moon"></i>
                </button>
                <a href="{{ route('register') }}" class="btn-register"><i class="fa-solid fa-user-plus"></i> Daftar Warga</a>
                <a href="{{ route('login') }}" class="btn-login"><i class="fa-solid fa-right-to-bracket"></i> Masuk Portal</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-content animate-in">
            <div class="hero-badge">
                <i class="fa-solid fa-shield-check"></i>
                Portal Resmi Warga {{ $rtName }}
            </div>
            <h1>Kelola Lingkungan <span>Lebih Modern</span> & Transparan</h1>
            <p>Sistem digital terpadu untuk administrasi RT — mulai dari keuangan kas, surat menyurat, kegiatan, hingga aspirasi warga. Semua dalam satu platform.</p>
            <div class="hero-actions">
                <a href="{{ route('login') }}" class="hero-btn hero-btn-primary">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk Ke Dashboard
                </a>
                <a href="{{ route('register') }}" class="hero-btn hero-btn-outline" style="border-color: #6366f1; color: #818cf8; background: rgba(99, 102, 241, 0.05);">
                    <i class="fa-solid fa-user-plus"></i> Pendaftaran Warga
                </a>
                <a href="#fitur" class="hero-btn hero-btn-outline">
                    <i class="fa-solid fa-compass"></i> Jelajahi Fitur
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <div class="stats-bar animate-in">
        <div class="stat-item">
            <div class="stat-icon" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="stat-value">{{ $totalWarga }}</div>
            <div class="stat-label">Total Warga Terdaftar</div>
        </div>
        <div class="stat-item">
            <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div class="stat-value">Rp {{ number_format($saldoKas, 0, ',', '.') }}</div>
            <div class="stat-label">Saldo Kas RT Saat Ini</div>
        </div>
        <div class="stat-item">
            <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <i class="fa-solid fa-cubes-stacked"></i>
            </div>
            <div class="stat-value">15</div>
            <div class="stat-label">Modul Layanan Aktif</div>
        </div>
    </div>

    <!-- Features Section -->
    <section class="section section-alt" id="fitur">
        <div class="container">
            <div class="section-header">
                <h2>Fitur Layanan Lengkap</h2>
                <p>Semua kebutuhan administrasi dan layanan RT tersedia dalam satu platform digital yang terintegrasi.</p>
                <div class="accent-line"></div>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);"><i class="fa-solid fa-cash-register"></i></div>
                    <h3>Kas & Keuangan</h3>
                    <p>Buku kas digital, pencatatan pemasukan & pengeluaran dengan laporan transparan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #10b981, #059669);"><i class="fa-solid fa-file-signature"></i></div>
                    <h3>Surat Menyurat</h3>
                    <p>Pengajuan surat pengantar online dan persetujuan digital oleh Ketua RT.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);"><i class="fa-solid fa-store"></i></div>
                    <h3>UMKM Warga</h3>
                    <p>Etalase promosi produk usaha warga dan pemesanan langsung via WhatsApp.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3>Keamanan & Ronda</h3>
                    <p>Jadwal ronda malam terorganisir lengkap dengan absensi kehadiran warga.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #ec4899, #db2777);"><i class="fa-solid fa-user-nurse"></i></div>
                    <h3>Posyandu</h3>
                    <p>Catatan pemeriksaan kesehatan balita dan lansia secara berkala.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #0ea5e9, #0284c7);"><i class="fa-solid fa-piggy-bank"></i></div>
                    <h3>Koperasi Warga</h3>
                    <p>Kelola simpanan pokok, wajib & sukarela serta pinjaman mikro antar warga.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #14b8a6, #0d9488);"><i class="fa-solid fa-recycle"></i></div>
                    <h3>Bank Sampah</h3>
                    <p>Pencatatan sampah daur ulang warga dan tabungan kredit lingkungan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);"><i class="fa-solid fa-comments"></i></div>
                    <h3>Aspirasi Warga</h3>
                    <p>Kotak aduan & masukan warga dengan tindak lanjut respon dari pengurus RT.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Transparansi Kas Section -->
    <section class="section" id="transparansi-kas">
        <div class="container">
            <div class="section-header">
                <h2>Transparansi Kas RT</h2>
                <p>Laporan 5 transaksi kas terbaru secara real-time demi menjaga keterbukaan dan kepercayaan warga.</p>
                <div class="accent-line"></div>
            </div>
            
            <div class="card" style="background: var(--bg-card-solid); border: 1px solid var(--border-color); border-radius: 20px; padding: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); max-width: 900px; margin: 0 auto;">
                <div class="table-responsive" style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <thead>
                            <tr style="border-bottom: 2px solid var(--border-color);">
                                <th style="padding: 14px 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted); border-bottom: 1px solid var(--border-color);">Tanggal</th>
                                <th style="padding: 14px 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted); border-bottom: 1px solid var(--border-color);">Kategori</th>
                                <th style="padding: 14px 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted); border-bottom: 1px solid var(--border-color);">Keterangan</th>
                                <th style="padding: 14px 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted); border-bottom: 1px solid var(--border-color); text-align: right;">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $tx)
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 14px 10px; font-size: 13px; border-bottom: 1px solid var(--border-color);">{{ \Carbon\Carbon::parse($tx->transaction_date)->format('d M Y') }}</td>
                                <td style="padding: 14px 10px; font-size: 13px; border-bottom: 1px solid var(--border-color);">
                                    <span style="font-weight: 700; color: var(--text-heading);">{{ $tx->category }}</span>
                                </td>
                                <td style="padding: 14px 10px; font-size: 13px; color: var(--text-muted); border-bottom: 1px solid var(--border-color);">{{ $tx->description }}</td>
                                <td style="padding: 14px 10px; font-size: 14px; font-weight: 800; border-bottom: 1px solid var(--border-color); text-align: right; color: {{ $tx->type === 'pemasukan' ? '#10b981' : '#ef4444' }};">
                                    {{ $tx->type === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 30px; color: var(--text-muted);">Belum ada data transaksi kas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Announcements Section -->
    @if($announcements->count())
    <section class="section" id="pengumuman">
        <div class="container">
            <div class="section-header">
                <h2>Pengumuman Terbaru</h2>
                <p>Informasi penting dan terkini dari pengurus RT untuk seluruh warga.</p>
                <div class="accent-line"></div>
            </div>
            <div class="announcement-grid">
                @foreach($announcements as $ann)
                <div class="announce-card">
                    <div class="date"><i class="fa-regular fa-calendar"></i> {{ $ann->created_at->format('d M Y') }}</div>
                    <h3>{{ $ann->title }}</h3>
                    <p>{{ Str::limit($ann->content, 120) }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Events Section -->
    @if($events->count())
    <section class="section section-alt" id="kegiatan">
        <div class="container">
            <div class="section-header">
                <h2>Agenda Kegiatan RT</h2>
                <p>Jadwal acara, kerja bakti, dan kegiatan warga yang akan datang.</p>
                <div class="accent-line"></div>
            </div>
            <div class="events-list">
                @foreach($events as $evt)
                <div class="event-card">
                    <span class="event-badge">{{ $evt->category }}</span>
                    <h3>{{ $evt->event_name }}</h3>
                    <p style="font-size: 13px; color: var(--text-muted);">{{ Str::limit($evt->description, 80) }}</p>
                    <div class="event-meta">
                        <span><i class="fa-regular fa-clock"></i> {{ \Carbon\Carbon::parse($evt->event_datetime)->format('d M Y, H:i') }} WIB</span>
                        <span><i class="fa-solid fa-location-dot"></i> {{ $evt->location }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- UMKM Section -->
    @if($products->count())
    <section class="section" id="umkm">
        <div class="container">
            <div class="section-header">
                <h2>Etalase UMKM Warga</h2>
                <p>Dukung ekonomi warga lokal — produk dan jasa dari tetangga Anda sendiri.</p>
                <div class="accent-line"></div>
            </div>
            <div class="product-grid">
                @foreach($products as $prod)
                <div class="product-card">
                    <div class="product-thumb">
                        @if($prod->image)
                            <img src="{{ asset($prod->image) }}" alt="{{ $prod->product_name }}">
                        @else
                            <i class="fa-solid fa-store"></i>
                        @endif
                    </div>
                    <div class="product-body">
                        <span class="product-cat">{{ $prod->category }}</span>
                        <h3>{{ $prod->product_name }}</h3>
                        <div class="shop-name"><i class="fa-solid fa-store"></i> {{ $prod->store_name }}</div>
                        <div class="price">Rp {{ number_format($prod->price, 0, ',', '.') }}</div>
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $prod->whatsapp_number) }}?text=Halo%20{{ urlencode($prod->store_name) }},%20saya%20tertarik%20dengan%20{{ urlencode($prod->product_name) }}" target="_blank" class="btn-wa">
                            <i class="fa-brands fa-whatsapp"></i> Hubungi Penjual
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Pengurus Section -->
    @if($pengurus->count())
    <section class="section section-alt" id="pengurus">
        <div class="container">
            <div class="section-header">
                <h2>Susunan Pengurus RT</h2>
                <p>Kenali pengurus RT 01 yang mengabdi untuk kenyamanan lingkungan kita.</p>
                <div class="accent-line"></div>
            </div>
            <div class="pengurus-grid">
                @foreach($pengurus as $prs)
                <div class="pengurus-card">
                    @if($prs->user && $prs->user->avatar)
                        <img src="{{ asset($prs->user->avatar) }}" alt="{{ $prs->user->name ?? $prs->name }}" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; margin: 0 auto 14px; box-shadow: 0 6px 20px rgba(99,102,241,0.3); border: 2px solid var(--primary); display: block;">
                    @else
                        <div class="pengurus-avatar">{{ strtoupper(substr($prs->user->name ?? $prs->name, 0, 2)) }}</div>
                    @endif
                    <h3>{{ $prs->user->name ?? $prs->name }}</h3>
                    <div class="jabatan">{{ $prs->jabatan }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- FAQ Section -->
    <section class="section section-alt" id="faq">
        <div class="container">
            <div class="section-header">
                <h2>Pertanyaan Umum (FAQ)</h2>
                <p>Temukan jawaban cepat atas pertanyaan yang sering diajukan mengenai portal dan administrasi RT.</p>
                <div class="accent-line"></div>
            </div>
            
            <div style="max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px;">
                <div class="faq-item" style="background: var(--bg-card-solid); border: 1px solid var(--border-color); border-radius: 14px; padding: 18px 24px; cursor: pointer; transition: all 0.3s;" onclick="toggleFaq(this)">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: var(--text-heading); text-align: left;">Bagaimana cara mendaftarkan akun di portal warga?</h3>
                        <i class="fa-solid fa-chevron-down" style="font-size: 12px; color: var(--text-muted); transition: transform 0.3s; flex-shrink: 0;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease, margin-top 0.3s ease;">
                        <p style="font-size: 13px; color: var(--text-muted); line-height: 1.6; margin-top: 12px; text-align: left;">Pendaftaran akun baru dilakukan oleh Ketua RT atau Administrator untuk menghindari data fiktif. Silakan hubungi Ketua RT dengan membawa Kartu Keluarga (KK) Anda untuk didaftarkan ke sistem.</p>
                    </div>
                </div>

                <div class="faq-item" style="background: var(--bg-card-solid); border: 1px solid var(--border-color); border-radius: 14px; padding: 18px 24px; cursor: pointer; transition: all 0.3s;" onclick="toggleFaq(this)">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: var(--text-heading); text-align: left;">Bagaimana cara mengajukan Surat Pengantar online?</h3>
                        <i class="fa-solid fa-chevron-down" style="font-size: 12px; color: var(--text-muted); transition: transform 0.3s; flex-shrink: 0;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease, margin-top 0.3s ease;">
                        <p style="font-size: 13px; color: var(--text-muted); line-height: 1.6; margin-top: 12px; text-align: left;">Silakan login ke portal warga, buka menu "Layanan Surat", kemudian isi jenis surat dan keperluannya pada form yang tersedia. Ketua RT akan langsung menerima notifikasi dan menyetujui surat Anda secara digital lengkap dengan nomor surat resmi.</p>
                    </div>
                </div>

                <div class="faq-item" style="background: var(--bg-card-solid); border: 1px solid var(--border-color); border-radius: 14px; padding: 18px 24px; cursor: pointer; transition: all 0.3s;" onclick="toggleFaq(this)">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: var(--text-heading); text-align: left;">Apakah laporan kas RT diperbarui secara otomatis?</h3>
                        <i class="fa-solid fa-chevron-down" style="font-size: 12px; color: var(--text-muted); transition: transform 0.3s; flex-shrink: 0;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease, margin-top 0.3s ease;">
                        <p style="font-size: 13px; color: var(--text-muted); line-height: 1.6; margin-top: 12px; text-align: left;">Ya, betul. Laporan saldo kas dan riwayat transaksi pada halaman publik diperbarui secara real-time setiap kali Bendahara RT mencatat pemasukan atau pengeluaran resmi di panel admin mereka.</p>
                    </div>
                </div>

                <div class="faq-item" style="background: var(--bg-card-solid); border: 1px solid var(--border-color); border-radius: 14px; padding: 18px 24px; cursor: pointer; transition: all 0.3s;" onclick="toggleFaq(this)">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: var(--text-heading); text-align: left;">Bagaimana cara mempromosikan usaha saya di etalase UMKM?</h3>
                        <i class="fa-solid fa-chevron-down" style="font-size: 12px; color: var(--text-muted); transition: transform 0.3s; flex-shrink: 0;"></i>
                    </div>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease, margin-top 0.3s ease;">
                        <p style="font-size: 13px; color: var(--text-muted); line-height: 1.6; margin-top: 12px; text-align: left;">Setelah login ke portal warga, buka menu "UMKM Saya" dan daftarkan nama toko, produk, harga, deskripsi, serta nomor WhatsApp Anda. Setelah disetujui, produk Anda akan otomatis tampil di halaman depan website ini agar bisa dipesan langsung oleh warga lain.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="section" id="hubungi-kami">
        <div class="container">
            <div class="section-header">
                <h2>Hubungi Pengurus RT</h2>
                <p>Kirimkan pesan, pertanyaan, atau masukan umum Anda kepada pengurus RT 01 secara langsung.</p>
                <div class="accent-line"></div>
            </div>
            
            <div class="grid grid-2" style="max-width: 900px; margin: 0 auto; gap: 30px; align-items: start; text-align: left;">
                <div class="card" style="padding: 24px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: var(--text-heading); margin-bottom: 16px;"><i class="fa-solid fa-paper-plane" style="color: var(--primary);"></i> Kirim Pesan Cepat</h3>
                    
                    <form id="contact-form" onsubmit="handleContactSubmit(event)">
                        <div class="form-group" style="margin-bottom: 14px;">
                            <label style="display: block; font-size: 11px; font-weight: 700; color: var(--text-muted); margin-bottom: 4px; text-transform: uppercase;">Nama Anda</label>
                            <input type="text" id="contact-name" class="form-control" placeholder="Contoh: Andi Wijaya" required style="width: 100%; padding: 9px 12px; background: var(--bg-card-solid); border: 1px solid var(--border-color); border-radius: 8px; color: var(--text-main); font-size: 13px;">
                        </div>
                        <div class="form-group" style="margin-bottom: 14px;">
                            <label style="display: block; font-size: 11px; font-weight: 700; color: var(--text-muted); margin-bottom: 4px; text-transform: uppercase;">Email / No. WhatsApp</label>
                            <input type="text" id="contact-identity" class="form-control" placeholder="Contoh: andi@gmail.com / 0812xxx" required style="width: 100%; padding: 9px 12px; background: var(--bg-card-solid); border: 1px solid var(--border-color); border-radius: 8px; color: var(--text-main); font-size: 13px;">
                        </div>
                        <div class="form-group" style="margin-bottom: 14px;">
                            <label style="display: block; font-size: 11px; font-weight: 700; color: var(--text-muted); margin-bottom: 4px; text-transform: uppercase;">Isi Pesan / Pertanyaan</label>
                            <textarea id="contact-message" class="form-control" rows="4" placeholder="Tuliskan pesan atau pertanyaan Anda di sini..." required style="width: 100%; padding: 9px 12px; background: var(--bg-card-solid); border: 1px solid var(--border-color); border-radius: 8px; color: var(--text-main); font-size: 13px; font-family: inherit;"></textarea>
                        </div>
                        <button type="submit" class="hero-btn hero-btn-primary" style="width: 100%; border: none; justify-content: center; font-size: 13px; font-weight: 700; padding: 12px; cursor: pointer;">
                            <i class="fa-solid fa-paper-plane"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 20px; padding: 10px;">
                    <div style="display: flex; gap: 16px; align-items: start;">
                        <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #6366f1, #8b5cf6); display: flex; align-items: center; justify-content: center; font-size: 18px; color: #fff; flex-shrink: 0; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h4 style="font-size: 14px; font-weight: 700; color: var(--text-heading); margin-bottom: 4px;">Alamat Sekretariat</h4>
                            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">Jl. Graha Utama No. 01, Perumahan Graha Asri, RT 01 / RW 05, Kel. Sukamaju</p>
                        </div>
                    </div>

                    <div style="display: flex; gap: 16px; align-items: start;">
                        <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #10b981, #059669); display: flex; align-items: center; justify-content: center; font-size: 18px; color: #fff; flex-shrink: 0; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h4 style="font-size: 14px; font-weight: 700; color: var(--text-heading); margin-bottom: 4px;">Email Resmi</h4>
                            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">kontak@rt01grahaasri.id</p>
                        </div>
                    </div>

                    <div style="display: flex; gap: 16px; align-items: start;">
                        <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #f59e0b, #d97706); display: flex; align-items: center; justify-content: center; font-size: 18px; color: #fff; flex-shrink: 0; box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h4 style="font-size: 14px; font-weight: 700; color: var(--text-heading); margin-bottom: 4px;">Layanan Telepon/WA</h4>
                            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">+62 813-1122-3344 (Ketua RT - Bpk. Bambang)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <h2>Siap Bergabung di Portal Warga?</h2>
        <p>Masuk ke dashboard untuk mengakses seluruh layanan administrasi RT secara digital.</p>
        <a href="{{ route('login') }}" class="hero-btn hero-btn-primary">
            <i class="fa-solid fa-right-to-bracket"></i> Login Sekarang
        </a>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; {{ date('Y') }} {{ $rtName }} &bull; {{ $housingName }} — Dibuat dengan <span class="heart">&hearts;</span> untuk Warga</p>
    </footer>

    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('kas_rt_theme', next);
        }
        (function() {
            const saved = localStorage.getItem('kas_rt_theme');
            if (saved) document.documentElement.setAttribute('data-theme', saved);
        })();

        // FAQ Toggle function
        function toggleFaq(el) {
            const faqAnswer = el.querySelector('.faq-answer');
            const icon = el.querySelector('i');
            
            // Close all other FAQs
            document.querySelectorAll('.faq-item').forEach(item => {
                if (item !== el) {
                    item.querySelector('.faq-answer').style.maxHeight = null;
                    item.querySelector('.faq-answer').style.marginTop = '0px';
                    item.querySelector('i').style.transform = 'rotate(0deg)';
                    item.style.borderColor = 'var(--border-color)';
                }
            });
            
            if (faqAnswer.style.maxHeight) {
                faqAnswer.style.maxHeight = null;
                faqAnswer.style.marginTop = '0px';
                icon.style.transform = 'rotate(0deg)';
                el.style.borderColor = 'var(--border-color)';
            } else {
                faqAnswer.style.maxHeight = faqAnswer.scrollHeight + "px";
                faqAnswer.style.marginTop = '12px';
                icon.style.transform = 'rotate(180deg)';
                el.style.borderColor = 'var(--primary)';
            }
        }

        // Contact form submit simulation
        function handleContactSubmit(e) {
            e.preventDefault();
            const name = document.getElementById('contact-name').value;
            alert('Halo ' + name + ', terima kasih! Pesan Anda telah terkirim kepada Pengurus RT.');
            document.getElementById('contact-form').reset();
        }

        // Intersection Observer for scroll animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.feature-card, .announce-card, .event-card, .product-card, .pengurus-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(el);
        });
    </script>
</body>
</html>
