<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Blog CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f5f5f5;">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card border-0 shadow-sm" style="max-width: 400px; width: 100%; border-radius: 12px;">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <h4 class="fw-bold text-dark">Login CMS</h4>
                    <p class="text-muted small">Silakan masuk menggunakan akun penulis Anda</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger" style="font-size: 13px;">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login.proses') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="user_name" class="form-label fw-semibold" style="font-size: 13px;">Username</label>
                        <input type="text" class="form-control" id="user_name" name="user_name" required autofocus placeholder="Masukkan username">
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold" style="font-size: 13px;">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password">
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-semibold">Login</button>
                    
                    <div class="text-center mt-4">
                        <a href="{{ route('home') }}" class="text-decoration-none text-muted" style="font-size: 13px;">
                            &larr; Kembali ke Beranda
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
