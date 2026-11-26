<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - IT Support System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121417;
            color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            background-color: #1c1f24;
            border: 1px solid #2d3239;
            border-radius: 12px;
            width: 100%;
            max-width: 420px;
        }
    </style>
</head>
<body>

    <div class="card auth-card shadow-lg p-4">
        <div class="text-center mb-4">
            <h4 class="fw-bold text-white mb-1">Welcome Back</h4>
            <p class="text-secondary small mb-0">Silakan masuk ke akun Anda</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('sukses'))
            <div class="alert alert-success py-2 small">
                {{ session('sukses') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label text-light small">Email</label>
                <input type="email" name="email" id="email" class="form-control bg-light" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label text-light small">Password</label>
                <input type="password" name="password" id="password" class="form-control bg-light" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">Masuk</button>
        </form>

        <div class="text-center mt-3">
            <span class="text-secondary small">Belum punya akun?</span>
            <a href="{{ route('register') }}" class="text-info text-decoration-none small fw-semibold">Daftar di sini</a>
        </div>
    </div>

</body>
</html>