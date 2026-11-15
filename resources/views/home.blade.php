<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuciin.Cuy - Laundry Kiloan & Saldo Kuota</title>

    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">

    <style>
        .hero-cuciin {
            background: linear-gradient(135deg, #0d6efd 0%, #084298 100%);
            color: #ffffff;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('home') }}">
                <i class="bi bi-box-seam me-2"></i> Cuciin.Cuy
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPublic">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#cek-resi">Cek Status Cucian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#daftar-layanan">Paket & Tarif</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#saldo-kuota">Saldo Kuota</a>
                    </li>
                    <li class="nav-item mt-2 mt-lg-0">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-light text-primary fw-semibold btn-sm px-3">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-light text-primary fw-semibold btn-sm px-3">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow-1">
        <!-- HERO SECTION & CEK RESI -->
        <section id="cek-resi" class="hero-cuciin py-5">
            <div class="container py-4">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <span class="badge bg-white text-primary mb-2 px-3 py-2 fw-semibold">
                            Cepat, Bersih & Terpantau
                        </span>
                        <h1 class="display-5 fw-bold mb-3">Cuci Pakaian Lebih Hemat dengan Saldo Kuota Kiloan</h1>
                        <p class="lead text-white-50 mb-4">
                            Pantau progres cucian Anda secara langsung cukup dengan memasukkan kode nota transaksi tanpa perlu antre.
                        </p>
                    </div>

                    <div class="col-lg-6">
                        <div class="card border-0 shadow-lg text-dark">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3">
                                    <i class="bi bi-search text-primary me-2"></i>Lacak Status Cucian
                                </h5>

                                <form action="{{ route('home') }}#cek-resi" method="GET">
                                    <div class="input-group mb-3">
                                        <input type="text"
                                               name="kode_transaksi"
                                               class="form-control form-control-lg"
                                               placeholder="Masukkan Kode Nota (cth: TRX-2026001)"
                                               value="{{ request('kode_transaksi') }}"
                                               required>
                                        <button class="btn btn-primary px-4 fw-semibold" type="submit">
                                            Cek Status
                                        </button>
                                    </div>
                                </form>

                                @if(request()->filled('kode_transaksi'))
                                    @if($hasilResi)
                                        <div class="alert alert-success mb-0">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <strong>Nota: {{ $hasilResi->kode_transaksi }}</strong>
                                                <span class="badge bg-primary">{{ $hasilResi->status_cucian ?? 'Diproses' }}</span>
                                            </div>
                                            <div class="small">
                                                Total Biaya: <strong>Rp {{ number_format($hasilResi->total_harga ?? 0, 0, ',', '.') }}</strong>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-warning mb-0 small">
                                            <i class="bi bi-exclamation-triangle me-1"></i>
                                            Kode nota <strong>{{ request('kode_transaksi') }}</strong> tidak ditemukan. Periksa kembali nomor nota Anda.
                                        </div>
                                    @endif
                                @else
                                    <div class="text-muted small">
                                        Masukkan kode nota yang tertera pada struk saat menyerahkan cucian.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- DAFTAR PAKET & TARIF LAYANAN -->
        <section id="daftar-layanan" class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Daftar Paket & Tarif Layanan</h2>
                    <p class="text-muted">Pilih paket layanan cuci sesuai kebutuhan harian Anda</p>
                </div>

                <div class="row g-4">
                    @foreach($layanan as $item)
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="fw-bold mb-0">{{ $item->nama_layanan }}</h5>
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            {{ $item->estimasi_hari }} Hari
                                        </span>
                                    </div>
                                    <p class="text-muted small flex-grow-1">
                                        {{ $item->deskripsi }}
                                    </p>
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted small">Tarif</span>
                                        <span class="fs-5 fw-bold text-primary">
                                            Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }} / Kg
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- INFO SALDO KUOTA KILOAN -->
        <section id="saldo-kuota" class="py-5 bg-white border-top">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-md-8">
                        <h3 class="fw-bold mb-2">Lebih Praktis dengan Saldo Kuota Member</h3>
                        <p class="text-muted mb-0">
                            Isi saldo kiloan di awal dan gunakan setiap kali mencuci tanpa perlu repot membayar tunai di setiap transaksi. Sisa kuota dan riwayat cucian dapat dipantau langsung melalui akun pelanggan.
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg px-4">
                                Lihat Saldo Saya
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4">
                                Masuk ke Akun Member
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-dark text-white-50 py-4 mt-auto">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                    <span class="text-white fw-bold">Cuciin.Cuy</span> &mdash; Sistem Informasi Tata Kelola Laundry & Saldo Kuota Kiloan.
                </div>
                <div class="col-md-6 text-center text-md-end small">
                    &copy; {{ date('Y') }} Cuciin.Cuy. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>