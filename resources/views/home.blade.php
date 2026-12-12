<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuciin.Cuy - Sistem Informasi Tata Kelola Laundry</title>

    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230d6efd'/%3E%3Crect x='12' y='9' width='40' height='46' rx='7' fill='none' stroke='%23ffffff' stroke-width='4'/%3E%3Cline x1='12' y1='21' x2='52' y2='21' stroke='%23ffffff' stroke-width='3.5'/%3E%3Ccircle cx='19.5' cy='15' r='2.2' fill='%23ffffff'/%3E%3Ccircle cx='26.5' cy='15' r='2.2' fill='%23ffffff'/%3E%3Ccircle cx='32' cy='38' r='11' fill='none' stroke='%23ffffff' stroke-width='4'/%3E%3Cpath d='M26.5 38c2-2.5 3.5-2.5 5.5 0s3.5 2.5 5.5 0' fill='none' stroke='%23ffffff' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E">

    <style>
        :root {
            --cuy-blue: #0d6efd;
            --cuy-blue-dark: #084298;
            --cuy-blue-soft: #eff6ff;
            --cuy-blue-border: #bfdbfe;
            --cuy-ink: #111827;
            --cuy-muted: #4b5563;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: #ffffff;
            color: var(--cuy-ink);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            overflow-x: hidden;
            position: relative;
        }

        /* Ambient Blue Glow Kiri Atas */
        .ambient-glow {
            position: absolute;
            top: -110px;
            left: -130px;
            width: 620px;
            height: 520px;
            background: radial-gradient(circle at 35% 35%, rgba(13, 110, 253, 0.22) 0%, rgba(56, 189, 248, 0.11) 42%, rgba(255, 255, 255, 0) 72%);
            pointer-events: none;
            z-index: 0;
        }

        /* Elemen Dekorasi Gelembung Sabun & Kilau Bersih */
        .soap-bubble {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.9), rgba(13, 110, 253, 0.12));
            border: 1px solid rgba(13, 110, 253, 0.22);
            pointer-events: none;
            z-index: 1;
            animation: bubbleFloat 6s ease-in-out infinite;
        }

        .bubble-1 { width: 26px; height: 26px; top: 130px; left: 14%; animation-delay: 0s; }
        .bubble-2 { width: 14px; height: 14px; top: 165px; left: 16.5%; animation-delay: 1.2s; }
        .bubble-3 { width: 32px; height: 32px; top: 190px; right: 15%; animation-delay: 2s; }
        .bubble-4 { width: 16px; height: 16px; top: 235px; right: 13%; animation-delay: 0.6s; }
        .bubble-5 { width: 20px; height: 20px; top: 370px; left: 20%; animation-delay: 2.8s; }

        .clean-sparkle {
            position: absolute;
            color: var(--cuy-blue);
            opacity: 0.35;
            pointer-events: none;
            z-index: 1;
            animation: sparklePulse 4s ease-in-out infinite;
        }

        .sparkle-1 { top: 145px; right: 24%; animation-delay: 0.5s; }
        .sparkle-2 { top: 330px; left: 12%; animation-delay: 1.8s; }
        .sparkle-3 { top: 390px; right: 21%; animation-delay: 2.6s; }

        @keyframes bubbleFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        @keyframes sparklePulse {
            0%, 100% { transform: scale(1); opacity: 0.28; }
            50% { transform: scale(1.2); opacity: 0.55; }
        }

        /* Navbar Minimalis */
        .navbar-minimal {
            position: relative;
            z-index: 2;
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
        }

        .navbar-minimal > .container {
            width: 100%;
            max-width: 1100px;
            margin-inline: auto;
            padding-inline: 3rem;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--cuy-blue) 0%, var(--cuy-blue-dark) 100%);
            color: #fff;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.25);
        }

        .navbar-minimal .nav-link {
            color: #1f2937;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.4rem 0.95rem;
            transition: color 0.2s ease;
        }

        .navbar-minimal .nav-link:hover {
            color: var(--cuy-blue);
        }

        @media (min-width: 992px) {
            .navbar-minimal .navbar-brand {
                transform: translateX(2rem);
            }
        }

        /* Mobile: menu di kiri */
        @media (max-width: 991.98px) {
            .navbar-minimal .navbar-collapse {
                padding-top: 0.75rem;
            }

            .navbar-minimal .navbar-nav {
                width: 100%;
                margin-left: 0 !important;
                margin-right: auto !important;
                align-items: flex-start;
                padding-left: 0.25rem;
            }

            .navbar-minimal .nav-link {
                padding: 0.55rem 0.25rem;
            }
        }

        /* Pill Announcement Badge */
        .update-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background-color: rgba(255, 255, 255, 0.92);
            border: 1px solid #e5e7eb;
            border-radius: 999px;
            padding: 0.38rem 1.05rem;
            font-size: 0.82rem;
            color: #374151;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .update-pill:hover {
            border-color: var(--cuy-blue-border);
            transform: translateY(-1px);
            color: #111827;
        }

        .update-pill span {
            color: var(--cuy-blue);
            font-weight: 600;
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            z-index: 2;
            padding-top: 2.5rem;
            padding-bottom: 3.5rem;
            max-width: 1200px;
             margin-inline: auto;
        }

        .hero-title {
            font-size: clamp(2.35rem, 5vw, 3.65rem);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -0.035em;
            color: var(--cuy-ink);
        }

        .hero-subtitle {
            max-width: 560px;
            color: var(--cuy-muted);
            font-size: 1.02rem;
            line-height: 1.65;
        }

        /* Tombol Hero */
        .btn-cuy-primary {
            background-color: var(--cuy-blue);
            border: 1px solid var(--cuy-blue);
            color: #fff;
            font-size: 0.88rem;
            font-weight: 600;
            padding: 0.62rem 1.35rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.24);
            transition: all 0.2s ease;
        }

        .btn-cuy-primary:hover {
            background-color: var(--cuy-blue-dark);
            border-color: var(--cuy-blue-dark);
            color: #fff;
        }

        .btn-cuy-secondary {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #1f2937;
            font-size: 0.88rem;
            font-weight: 600;
            padding: 0.62rem 1.35rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-cuy-secondary:hover {
            background-color: var(--cuy-blue-soft);
            border-color: var(--cuy-blue-border);
            color: var(--cuy-blue);
        }

        .learn-more-link {
            display: inline-block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .learn-more-link:hover {
            color: var(--cuy-blue);
        }

        /* App Preview Frame */
        .app-frame-wrapper {
            position: relative;
            z-index: 2;
            max-width: 860px;
            margin: 0 auto;
        }

        .app-frame {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 22px 50px -15px rgba(15, 23, 42, 0.10), 0 0 0 6px rgba(248, 250, 252, 0.9);
            overflow: hidden;
        }

        .app-frame-topbar {
            padding: 1.15rem 1.75rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Status Bar Biru */
        .status-alert-blue {
            background-color: var(--cuy-blue-soft);
            border: 1px solid var(--cuy-blue-border);
            color: #1e40af;
            border-radius: 10px;
            padding: 0.9rem 1.2rem;
            font-size: 0.92rem;
            font-weight: 500;
        }

        /* Tahapan Proses Laundry */
        .laundry-step {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.85rem 0.6rem;
            text-align: center;
            color: #334155;
        }

        .laundry-step i {
            color: var(--cuy-blue);
        }

        .code-chip {
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #0f172a;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.83rem;
            padding: 0.15rem 0.45rem;
            border-radius: 5px;
        }

        /* Layanan & Kuota Clean Cards */
        .clean-service-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .clean-service-card:hover {
            transform: translateY(-3px);
            border-color: var(--cuy-blue-border);
            box-shadow: 0 12px 24px -10px rgba(13, 110, 253, 0.14);
        }

        .service-icon-box {
            width: 40px;
            height: 40px;
            background-color: var(--cuy-blue-soft);
            color: var(--cuy-blue);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 575.98px) {
            .ambient-glow {
                left: -6rem;
                width: 100vw;
                max-width: 26rem;
            }

            .navbar-minimal {
                padding-top: 1rem;
                padding-bottom: 1rem;
            }

            .navbar-minimal > .container {
                padding-inline: 1rem;
            }

            .hero-section {
                padding-top: 1.5rem;
                padding-bottom: 2.5rem;
            }

            .hero-title {
                font-size: clamp(2rem, 8vw, 2.35rem);
            }

            .hero-subtitle {
                padding-inline: 0.25rem;
                font-size: 0.95rem;
                line-height: 1.55;
            }

            .update-pill {
                max-width: 100%;
                flex-wrap: wrap;
                justify-content: center;
                padding: 0.45rem 0.75rem;
                font-size: 0.75rem;
                text-align: center;
            }

            .hero-actions {
                flex-direction: column;
            }

            .hero-actions .btn {
                width: min(100%, 20rem);
            }

            .app-frame-wrapper,
            .app-frame {
                width: 100%;
            }

            .app-frame-topbar {
                padding: 0.85rem 1rem;
            }

            .app-frame-content {
                padding: 1rem !important;
            }

            .status-alert-blue {
                align-items: flex-start !important;
                padding: 0.8rem;
                font-size: 0.85rem;
            }

            .status-alert-blue i {
                flex-shrink: 0;
                margin-top: 0.1rem;
            }
            .navbar-minimal .container {
            width: calc(100% - 2rem, 1200px);
            margin-inline: auto;
        }
        .navbar-minimal .container {
        width: calc(100% - 2rem);
        }
        }
    </style>
</head>
<body>

    <!-- Ambient Glow Biru Lembut Kiri Atas -->
    <div class="ambient-glow"></div>

    <!-- Elemen Dekoratif Gelembung Sabun & Kilau Bersih -->
    <div class="soap-bubble bubble-1 d-none d-md-block"></div>
    <div class="soap-bubble bubble-2 d-none d-md-block"></div>
    <div class="soap-bubble bubble-3 d-none d-md-block"></div>
    <div class="soap-bubble bubble-4 d-none d-md-block"></div>
    <div class="soap-bubble bubble-5 d-none d-md-block"></div>

    <svg class="clean-sparkle sparkle-1 d-none d-md-block" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
    </svg>
    <svg class="clean-sparkle sparkle-2 d-none d-md-block" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
    </svg>
    <svg class="clean-sparkle sparkle-3 d-none d-md-block" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
    </svg>

    <!-- Navbar Minimalis dengan Logo Mesin Cuci -->
    <nav class="navbar navbar-expand-lg navbar-minimal">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark fs-5" href="{{ route('home') }}">
                <span class="brand-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="2" width="18" height="20" rx="3"></rect>
                        <line x1="3" y1="7" x2="21" y2="7"></line>
                        <circle cx="7" cy="4.5" r="0.8" fill="currentColor"></circle>
                        <circle cx="10" cy="4.5" r="0.8" fill="currentColor"></circle>
                        <circle cx="12" cy="14.5" r="4.5"></circle>
                        <path d="M9.5 15c1-1.2 2.5 1 5-0.5"></path>
                    </svg>
                </span>
                <span>Cuciin<span class="text-primary">.Cuy</span></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#layanan">Layanan &amp; Tarif</a></li>
                    <li class="nav-item"><a class="nav-link" href="#paket-kuota">Saldo Kuota</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link text-primary" href="{{ url('/dashboard') }}">Dashboard</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link text-primary" href="{{ route('login') }}">Masuk Akun</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <!-- Pill Pengumuman -->
            <div class="mb-4">
                <a href="#paket-kuota" class="update-pill">
                    <i class="bi bi-droplet-fill text-primary"></i>
                    Paket Saldo Kuota Kiloan Lebih Hemat
                    <span>Lihat detail &rarr;</span>
                </a>
            </div>

            <!-- Judul Utama -->
            <h1 class="hero-title mb-3">
                Sistem laundry kiloan<br>
                bersih &amp; transparan
            </h1>

            <!-- Subjudul -->
            <p class="hero-subtitle mx-auto mb-4">
                Cuciin.Cuy memudahkan pemesanan laundry secara mandiri, pencatatan instruksi pencucian khusus, pembayaran fleksibel, serta pemantauan progres cucian langsung dari akun Anda.
            </p>

            <!-- Dua Tombol Aksi Sejajar -->
            <div class="hero-actions d-flex justify-content-center align-items-center gap-2 mb-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-cuy-primary">Buka Dashboard</a>
                    <a href="#layanan" class="btn btn-cuy-secondary">Lihat Paket Layanan</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-cuy-primary">Masuk Pelanggan</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-cuy-secondary">Daftar Akun Baru</a>
                    @else
                        <a href="#layanan" class="btn btn-cuy-secondary">Lihat Daftar Tarif</a>
                    @endif
                @endauth
            </div>

            <!-- Tautan Kecil di Bawah Tombol -->
            <div>
                <a href="#layanan" class="learn-more-link">Cek tarif &amp; estimasi waktu &rarr;</a>
            </div>
        </div>
    </section>

    <!-- Framed App Preview: Alur & Fitur Layanan -->
    <section id="tentang" class="pb-5 px-3">
        <div class="app-frame-wrapper">
            <div class="app-frame">
                <!-- Header Bingkai Aplikasi -->
                <div class="app-frame-topbar">
                    <div class="d-flex align-items-center gap-2 fw-bold text-dark">
                        <span class="brand-icon" style="width: 28px; height: 28px; border-radius: 7px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="2" width="18" height="20" rx="3"></rect>
                                <line x1="3" y1="7" x2="21" y2="7"></line>
                                <circle cx="12" cy="14.5" r="4.5"></circle>
                            </svg>
                        </span>
                        <span>Cuciin<span class="text-primary">.Cuy</span></span>
                    </div>
                    <a href="{{ route('login') }}" class="text-decoration-none small fw-semibold text-muted">
                        Dashboard
                    </a>
                </div>

                <!-- Isi Bingkai Aplikasi -->
                <div class="app-frame-content p-4 p-md-5">
                    <!-- Banner Status Operasional (Biru) -->
                    <div class="status-alert-blue d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-check-circle-fill text-primary fs-5"></i>
                        <span>Operasional aktif &bull; Mendukung pembayaran Tunai, Cashless (QRIS/Transfer), dan Potong Saldo Kuota Kiloan.</span>
                    </div>

                    <h4 class="fw-bold mb-2">Tentang Layanan Kami</h4>
                    <p class="text-muted small mb-4" style="line-height: 1.65;">
                        <strong>Cuciin.Cuy</strong> dirancang untuk mengatasi pencatatan manual dengan dokumentasi kondisi pakaian, catatan preferensi pewangi/bahan khusus, serta nota transaksi digital berformat PDF. Untuk memesan atau memantau status cucian, silakan masuk ke <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">dashboard akun</a>.
                    </p>

                    <!-- Tahapan Pengerjaan Sesuai Proposal (Diterima -> Dicuci -> Dikeringkan -> Selesai) -->
                    <div class="row g-2 mb-4">
                        <div class="col-6 col-sm-3">
                            <div class="laundry-step">
                                <i class="bi bi-basket2-fill d-block fs-5 mb-1"></i>
                                <small class="fw-semibold">1. Diterima</small>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="laundry-step">
                                <i class="bi bi-water d-block fs-5 mb-1"></i>
                                <small class="fw-semibold">2. Dicuci</small>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="laundry-step">
                                <i class="bi bi-wind d-block fs-5 mb-1"></i>
                                <small class="fw-semibold">3. Dikeringkan</small>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="laundry-step">
                                <i class="bi bi-stars d-block fs-5 mb-1"></i>
                                <small class="fw-semibold">4. Selesai</small>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Fitur Pelanggan -->
                    <ul class="list-unstyled mb-0 small text-muted d-flex flex-column gap-2">
                        <li>&bull; Pemesanan Mandiri: <span class="code-chip">Pilih Layanan &rarr; Tentukan Prioritas &rarr; Pesan</span></li>
                        <li>&bull; Opsi Pembayaran: <span class="code-chip">Tunai / Cashless (QRIS) / Saldo Kuota Kg</span></li>
                        <li>&bull; Bukti Transaksi: <span class="code-chip">Cetak &amp; Unduh Nota Otomatis (PDF)</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Layanan Laundry -->
    <section id="layanan" class="py-5 border-top bg-light bg-opacity-50">
        <div class="container py-3" style="max-width: 1080px;">
            <div class="text-center mb-5">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-droplet-half me-1"></i> Daftar Layanan
                </span>
                <h2 class="fw-bold">Tarif Kiloan &amp; Estimasi Waktu</h2>
                <p class="text-muted small mb-0">Informasi paket pencucian beserta estimasi lama pengerjaan.</p>
            </div>

            <div class="row g-4">
                @foreach(($layanan ?? collect()) as $index => $item)
                    <div class="col-sm-6 col-lg-3">
                        <div class="clean-service-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="service-icon-box">
                                        @if(str_contains(strtolower($item->nama_layanan), 'komplit'))
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="2" width="18" height="20" rx="3"></rect>
                                                <line x1="3" y1="7" x2="21" y2="7"></line>
                                                <circle cx="12" cy="14.5" r="4"></circle>
                                            </svg>
                                        @elseif(str_contains(strtolower($item->nama_layanan), 'kilat'))
                                            <i class="bi bi-lightning-charge-fill fs-5"></i>
                                        @elseif(str_contains(strtolower($item->nama_layanan), 'kering lipat'))
                                            <i class="bi bi-basket2-fill fs-5"></i>
                                        @else
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 7a2 2 0 1 0-2-2"></path>
                                                <path d="M12 7v2l8.5 5.5a1.5 1.5 0 0 1-.8 2.8H4.3a1.5 1.5 0 0 1-.8-2.8L12 9"></path>
                                            </svg>
                                        @endif
                                    </div>
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        <i class="bi bi-clock me-1"></i> Est. {{ $item->estimasi_hari }} Hari
                                    </span>
                                </div>
                                <h5 class="fw-bold mb-2">{{ $item->nama_layanan }}</h5>
                                <p class="text-muted small mb-4">
                                    {{ $item->deskripsi ?: 'Layanan laundry dengan proses rapi dan transparan.' }}
                                </p>
                            </div>
                            <div class="pt-3 border-top d-flex justify-content-between align-items-baseline">
                                <span class="text-muted small">Tarif</span>
                                <div>
                                    <span class="fs-4 fw-bold text-primary">Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}</span>
                                    <span class="text-muted small">/ kg</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Paket Saldo Kuota -->
    <section id="paket-kuota" class="py-5 border-top">
        <div class="container py-3" style="max-width: 960px;">
            <div class="row align-items-center g-4">
                <div class="col-lg-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                        <i class="bi bi-basket2 me-1"></i> Saldo Kuota Kiloan
                    </span>
                    <h3 class="fw-bold mb-3">Isi Kuota Sekali, Cuci Kapan Saja</h3>
                    <p class="text-muted small mb-4" style="line-height: 1.65;">
                        Lebih hemat untuk kebutuhan rutin. Saldo kuota otomatis terpotong sesuai berat cucian pada setiap transaksi Anda.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-cuy-primary">Cek Sisa Kuota di Dashboard</a>
                </div>

                <div class="col-lg-8">
                    <div class="row g-3">
                        @foreach(($paketKuota ?? []) as $index => $paket)
                            <div class="col-md-4">
                                <div class="clean-service-card p-4 h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold">
                                            <i class="{{ $index === 2 ? 'bi bi-stars' : 'bi bi-droplet-fill' }} text-primary me-1"></i>
                                            Paket {{ $index === 0 ? 'Hemat' : ($index === 1 ? 'Reguler' : 'Keluarga') }} {{ $paket['kg'] }} Kg
                                        </span>
                                        <span class="badge bg-primary">{{ $paket['kg'] }} Kg</span>
                                    </div>
                                    <p class="text-muted small mb-3">
                                        Rp {{ number_format($paket['harga'] / $paket['kg'], 0, ',', '.') }} per kilogram.
                                    </p>
                                    <div class="fs-4 fw-bold text-primary">Rp {{ number_format($paket['harga'], 0, ',', '.') }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-top py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2" style="max-width: 960px;">
            <span class="text-muted small">&copy; {{ date('Y') }} <strong class="text-dark">Cuciin<span class="text-primary">.Cuy</span></strong>. Bersih, Wangi, Tepat Waktu.</span>
            <div class="d-flex gap-3 small">
                <a href="#tentang" class="text-decoration-none text-muted">Tentang</a>
                <a href="#layanan" class="text-decoration-none text-muted">Layanan</a>
                <a href="{{ route('login') }}" class="text-decoration-none text-primary fw-semibold">Masuk</a>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
