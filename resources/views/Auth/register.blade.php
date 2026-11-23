<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Cuciin.Cuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 20% 30%, #e0c3fc 0%, transparent 45%),
                        radial-gradient(circle at 80% 30%, #8ec5fc 0%, transparent 45%),
                        #f8faff;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 12px 32px rgba(13, 110, 253, 0.1);
            padding: 2.25rem;
        }
        .brand-logo {
            font-weight: 800;
            font-size: 1.75rem;
            color: #0d6efd;
        }
        .brand-logo span {
            border-bottom: 3px solid #0d6efd;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="brand-logo"><span>Cu</span>ciin.Cuy</div>
            <p class="text-muted small mt-1 mb-0">Daftar akun member baru untuk pesan laundry & cek kuota</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Nayla Putri" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@email.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">No. WhatsApp / HP</label>
                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" placeholder="0812xxxxxxxx">
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-3 small text-muted">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Login di sini</a>
        </div>
    </div>
</body>
</html>