<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - IT Support System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121417;
            color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .auth-card {
            background-color: #1c1f24;
            border: 1px solid #2d3239;
            border-radius: 12px;
            width: 100%;
            max-width: 440px;
        }
    </style>
</head>
<body>

    <div class="card auth-card shadow-lg p-4">
        <div class="text-center mb-4">
            <h4 class="fw-bold text-white mb-1">Buat Akun Baru</h4>
            <p class="text-secondary small mb-0">Daftar untuk mengakses sistem IT Support</p>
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

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label text-light small">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-control bg-light" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label text-light small">Email</label>
                <input type="email" name="email" id="email" class="form-control bg-light" value="{{ old('email') }}" placeholder="nama@email.com" required>
            </div>

            <div class="mb-3">
                <label for="role" class="form-label text-light small">Role / Bagian Modul</label>
                <select name="role" id="role" class="form-select bg-light" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="kategori" @selected(old('role') === 'kategori')>Kategori Masalah IT</option>
                    <option value="teknisi" @selected(old('role') === 'teknisi')>Teknisi / Support Staff</option>
                    <option value="kb" @selected(old('role') === 'kb')>Knowledge Base / FAQ</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label text-light small">Password</label>
                <input type="password" name="password" id="password" class="form-control bg-light" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label text-light small">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control bg-light" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">Daftar</button>
        </form>

        <div class="text-center mt-3">
            <span class="text-secondary small">Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="text-info text-decoration-none small fw-semibold">Masuk di sini</a>
        </div>
    </div>

</body>
</html>