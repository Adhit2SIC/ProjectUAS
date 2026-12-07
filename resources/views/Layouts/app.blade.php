<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Cuciin.Cuy</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230d6efd'/%3E%3Crect x='12' y='9' width='40' height='46' rx='7' fill='none' stroke='%23ffffff' stroke-width='4'/%3E%3Cline x1='12' y1='21' x2='52' y2='21' stroke='%23ffffff' stroke-width='3.5'/%3E%3Ccircle cx='19.5' cy='15' r='2.2' fill='%23ffffff'/%3E%3Ccircle cx='26.5' cy='15' r='2.2' fill='%23ffffff'/%3E%3Ccircle cx='32' cy='38' r='11' fill='none' stroke='%23ffffff' stroke-width='4'/%3E%3Cpath d='M26.5 38c2-2.5 3.5-2.5 5.5 0s3.5 2.5 5.5 0' fill='none' stroke='%23ffffff' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E">

    <!-- Local Third-Party Libraries (Template Spark Admin) -->
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/flatpickr/flatpickr.min.css') }}">

    <!-- Main Design System Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">

    <!-- Override Tema Warna Biru Cuciin.Cuy -->
    <style>
        :root {
            --cuy-blue: #0d6efd;
            --cuy-blue-hover: #0b5ed7;
            --cuy-blue-soft: #eff6ff;
            --cuy-blue-border: #bfdbfe;
            --cuy-ink: #111827;
            --cuy-muted: #4b5563;

            --bs-body-bg: #ffffff;
            --brand-forest-dark: #0d6efd;
            --brand-forest-medium: #0d6efd;
            --brand-forest-light: #eff6ff;
            --brand-lime: #ffffff;
            --brand-lime-hover: #e2e8f0;
            --brand-lime-translucent: rgba(13, 110, 253, 0.14);

            --text-main: #111827;
            --text-muted-green: #4b5563;
            --text-sidebar-muted: rgba(255, 255, 255, 0.88);
            --border-light: #e5e7eb;
            --border-dark-green: rgba(255, 255, 255, 0.2);
        }

        body {
            background-color: #ffffff;
            color: var(--cuy-ink);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            position: relative;
        }

        /* Ambient Blue Glow Lembut Kiri Atas */
        .ambient-glow-dashboard {
            position: fixed;
            top: -120px;
            left: 160px;
            width: 580px;
            height: 460px;
            background: radial-gradient(circle at 35% 35%, rgba(13, 110, 253, 0.12) 0%, rgba(56, 189, 248, 0.06) 45%, rgba(255, 255, 255, 0) 72%);
            pointer-events: none;
            z-index: 0;
        }

        /* Sidebar Biru Utama (#0d6efd - Bukan Biru Tua & Bukan Biru Muda) */
        .sidebar-wrapper {
            background-color: var(--cuy-blue);
            border-right: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 4px 0 24px rgba(13, 110, 253, 0.12);
        }

        .sidebar-brand {
            color: #ffffff !important;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .sidebar-brand:hover {
            color: #ffffff !important;
        }

        .brand-icon-box {
            width: 36px;
            height: 36px;
            background-color: #ffffff;
            color: var(--cuy-blue);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.10);
            flex-shrink: 0;
        }

        .sidebar-menu-title {
            color: rgba(255, 255, 255, 0.72);
            opacity: 1;
        }

        .sidebar-menu-link {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .sidebar-menu-link i {
            color: rgba(255, 255, 255, 0.88);
        }

        .sidebar-menu-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.14);
        }

        .sidebar-menu-link:hover i {
            color: #ffffff;
        }

        /* Item Menu Aktif: Pill Putih dengan Teks Biru */
        .sidebar-menu-link.active {
            background-color: #ffffff;
            color: var(--cuy-blue);
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .sidebar-menu-link.active::before {
            background-color: #ffffff;
        }

        .sidebar-menu-link.active i {
            color: var(--cuy-blue);
        }

        /* Kartu Profil Bawah Sidebar */
        .sidebar-profile {
            background-color: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #ffffff;
        }

        .sidebar-profile-img {
            background-color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .sidebar-profile-name {
            color: #ffffff;
        }

        .sidebar-profile-email {
            color: rgba(255, 255, 255, 0.82);
        }

        /* Top Navbar Putih Bersih */
        .main-wrapper {
            position: relative;
            z-index: 1;
            background-color: transparent;
        }

        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.9);
            border-bottom: 1px solid #e5e7eb;
        }

        .navbar-search-wrapper {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .navbar-search-wrapper:focus-within {
            border-color: var(--cuy-blue);
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
        }

        /* Semua Kartu Konten Putih Bersih */
        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
        }

        .card-stat:hover {
            border-color: var(--cuy-blue-border);
            box-shadow: 0 12px 24px -10px rgba(13, 110, 253, 0.14);
        }

        /* Tombol Utama & Sekunder */
        .btn-primary-cuy,
        .btn-quick-action {
            background-color: var(--cuy-blue) !important;
            border: 1px solid var(--cuy-blue) !important;
            color: #ffffff !important;
            font-weight: 600;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.22);
            transition: all 0.2s ease;
        }

        .btn-primary-cuy:hover,
        .btn-quick-action:hover {
            background-color: var(--cuy-blue-hover) !important;
            border-color: var(--cuy-blue-hover) !important;
            color: #ffffff !important;
        }

        .btn-secondary-cuy {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #1f2937;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-secondary-cuy:hover {
            background-color: var(--cuy-blue-soft);
            border-color: var(--cuy-blue-border);
            color: var(--cuy-blue);
        }

        /* Pill & Icon Box */
        .cuy-pill-blue {
            background-color: var(--cuy-blue-soft);
            border: 1px solid var(--cuy-blue-border);
            color: var(--cuy-blue);
            font-weight: 600;
        }

        .cuy-icon-box {
            width: 40px;
            height: 40px;
            background-color: var(--cuy-blue-soft);
            color: var(--cuy-blue);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .text-cuy-blue {
            color: var(--cuy-blue) !important;
        }

        .footer-custom {
            border-top: 1px solid #e5e7eb;
        }

        .navbar-custom form,
        .navbar-custom .input-group {
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
        }

        .navbar-custom input.rounded-pill:focus {
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12) !important;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Ambient Glow Biru Lembut -->
    <div class="ambient-glow-dashboard"></div>

    <!-- Partial View: Sidebar -->
    @include('Layouts.partials.sidebar')

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">

        <!-- Partial View: Top Navbar -->
        @include('Layouts.partials.navbar')

        <!-- Page Header Banner -->
        <div class="page-header">
            <div>
                <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                <p class="page-subtitle">@yield('page-subtitle', 'Ringkasan aktivitas tata kelola laundry Cuciin.Cuy.')</p>
            </div>
            @yield('page-actions')
        </div>

        <!-- Flash Alert Session -->
        @if (session('success'))
            <div class="alert cuy-pill-blue alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Konten Utama Halaman -->
        @yield('content')

        <!-- Partial View: Footer -->
        @include('Layouts.partials.footer')

    </div>

    <!-- Local Third-Party Libraries Scripts -->
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>

    <!-- Local Dashboard Core Interactions -->
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>

    @stack('scripts')
</body>

</html>
