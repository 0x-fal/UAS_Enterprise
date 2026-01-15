<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sleepy Panda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .auth-container {
            background: #1a2942;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            border: 2px solid #2d4a6f;
        }
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-container img {
            width: 120px;
            margin-bottom: 10px;
        }
        .tagline {
            color: #a0aec0;
            font-size: 14px;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-label {
            color: #cbd5e0;
            font-size: 14px;
            margin-bottom: 8px;
        }
        .form-control {
            background: #2d4a6f;
            border: none;
            color: #fff;
            padding: 12px 15px;
            border-radius: 8px;
        }
        .form-control:focus {
            background: #3a5a8a;
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(45, 74, 111, 0.5);
        }
        .form-control::placeholder {
            color: #7a8ea0;
        }
        .btn-primary {
            background: #26b5a5;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .btn-primary:hover {
            background: #22a095;
        }
        .forgot-link {
            color: #26b5a5;
            text-decoration: none;
            font-size: 13px;
            float: right;
            margin-top: 5px;
        }
        .forgot-link:hover {
            color: #22a095;
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #a0aec0;
            font-size: 14px;
        }
        .register-link a {
            color: #26b5a5;
            text-decoration: none;
            font-weight: 600;
        }
        .register-link a:hover {
            color: #22a095;
        }
        .alert {
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .input-group-text {
            background: #2d4a6f;
            border: none;
            color: #a0aec0;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="logo-container">
            <img src="{{ asset('images/sleepy-panda-logo.png') }}" alt="Sleepy Panda">
        </div>
        
        <p class="tagline">Masuk menggunakan akun yang sudah kamu daftarkan</p>

        @if($errors->has('error'))
        <div class="alert alert-danger">
            {{ $errors->first('error') }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-envelope"></i> Email
                </label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       name="email" placeholder="Masukkan email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-lock"></i> Password
                </label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                       name="password" placeholder="Masukkan password" required>
                <a href="{{ route('forgot-password') }}" class="forgot-link">Lupa password?</a>
            </div>

            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>

        <div class="register-link">
            Belum memiliki akun? <a href="{{ route('register') }}">Daftar</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>