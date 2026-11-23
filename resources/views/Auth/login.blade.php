<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Cuciin.Cuy</title>

    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">

    <style>
        body {
            background: linear-gradient(135deg, #0645f3 0%, #e2e8f0 100%);
        }

        .login-card {
            max-width: 420px;
            width: 100%;
            border-radius: 1rem;
        }

        .brand-badge {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #0d6efd 0%, #084298 100%);
            color: #ffffff;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100 justify-content-center align-items-center p-3">

    <div class="card login-card border-0 shadow-lg">
        <div class="card-body p-4 p-md-5">
            <!-- HEADER BRAND -->
            <div class="text-center mb-4">
                <div class="brand-badge shadow-sm mb-3">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="2" width="18" height="20" rx="3"></rect>
                        <line x1="3" y1="7" x2="21" y2="7"></line>
                        <circle cx="7" cy="4.5" r="0.8" fill="currentColor"></circle>
                        <circle cx="10" cy="4.5" r="0.8" fill="currentColor"></circle>
                        <circle cx="12" cy="14.5" r="4.5"></circle>
                        <path d="M9.5 15c1-1.2 2.5 1 5-0.5"></path>
                    </svg>
                </div>
                <h4 class="fw-bold mb-1">Selamat Datang</h4>
                <p class="text-muted small mb-0">Masuk ke akun <strong>Cuciin.Cuy</strong> Anda</p>
            </div>

            <!-- PESAN STATUS / LOGOUT -->
            @if (session('status'))
                <div class="alert alert-success small py-2 mb-3">
                    {{ session('status') }}
                </div>
            @endif

            <!-- FORM LOGIN -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" id="email" name="email"
                            class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                            placeholder="nama@email.com" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan kata sandi" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                            title="Lihat kata sandi">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                </button>
                <div class="text-center mt-3 small text-muted">
    Belum punya akun? <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Daftar Pelanggan Baru</a>
</div>
            </form>

            <hr class="my-4">

            <div class="text-center">
                <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';
            eyeIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
</body>

</html>
