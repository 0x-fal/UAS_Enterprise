<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sleepy Panda</title>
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
        .form-control:disabled {
            background: #1e2d42;
            opacity: 0.6;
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
        .btn-primary:hover:not(:disabled) {
            background: #22a095;
        }
        .btn-primary:disabled {
            background: #1e4a44;
            cursor: not-allowed;
            opacity: 0.5;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #a0aec0;
            font-size: 14px;
        }
        .login-link a {
            color: #26b5a5;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            color: #22a095;
        }
        .error-message {
            color: #fc8181;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }
        .error-message.show {
            display: block;
        }
        .alert {
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="logo-container">
            <img src="{{ asset('images/sleepy-panda-logo.png') }}" alt="Sleepy Panda">
        </div>
        
        <p class="tagline">Mulai dengan masuk untuk membuat analisis tidur mu</p>

        @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-envelope"></i> Email
                </label>
                <input type="email" class="form-control" id="email"
                       name="email" placeholder="Masukkan email" value="{{ old('email') }}" required>
                <div class="error-message" id="emailError"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-lock"></i> Password
                </label>
                <input type="password" class="form-control" id="password"
                       name="password" placeholder="Masukkan password" required>
                <div class="error-message" id="passwordError"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-lock"></i> Konfirmasi Password
                </label>
                <input type="password" class="form-control" id="password_confirmation"
                       name="password_confirmation" placeholder="Konfirmasi password" required>
                <div class="error-message" id="confirmPasswordError"></div>
            </div>

            <button type="submit" class="btn btn-primary" id="registerBtn" disabled>Daftar</button>
        </form>

        <div class="login-link">
            Sudah memiliki akun? <a href="{{ route('login') }}">Masuk</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const passwordConfirmInput = document.getElementById('password_confirmation');
        const registerBtn = document.getElementById('registerBtn');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const confirmPasswordError = document.getElementById('confirmPasswordError');

        const allowedDomains = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'mercubuana.ac.id'];

        function validateEmail(email) {
            if (!email) {
                return { valid: false, message: 'Email tidak boleh kosong' };
            }
            
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                return { valid: false, message: 'Username/Password incorrect' };
            }

            const domain = email.split('@')[1];
            if (!allowedDomains.includes(domain)) {
                return { valid: false, message: 'Username/Password incorrect' };
            }

            return { valid: true, message: '' };
        }

        function validatePassword(password) {
            if (!password) {
                return { valid: false, message: 'Password tidak boleh kosong' };
            }
            
            if (password.length < 8) {
                return { valid: false, message: 'Password harus lebih dari 8 karakter' };
            }

            return { valid: true, message: '' };
        }

        function validateConfirmPassword(password, confirmPassword) {
            if (!confirmPassword) {
                return { valid: false, message: 'Konfirmasi password tidak boleh kosong' };
            }
            
            if (password !== confirmPassword) {
                return { valid: false, message: 'Password tidak sama' };
            }

            return { valid: true, message: '' };
        }

        function validateForm() {
            const email = emailInput.value;
            const password = passwordInput.value;
            const confirmPassword = passwordConfirmInput.value;

            const emailValidation = validateEmail(email);
            const passwordValidation = validatePassword(password);
            const confirmPasswordValidation = validateConfirmPassword(password, confirmPassword);

            // Show/hide email error
            if (!emailValidation.valid) {
                emailError.textContent = emailValidation.message;
                emailError.classList.add('show');
            } else {
                emailError.classList.remove('show');
            }

            // Show/hide password error
            if (!passwordValidation.valid) {
                passwordError.textContent = passwordValidation.message;
                passwordError.classList.add('show');
            } else {
                passwordError.classList.remove('show');
            }

            // Show/hide confirm password error
            if (!confirmPasswordValidation.valid && confirmPassword) {
                confirmPasswordError.textContent = confirmPasswordValidation.message;
                confirmPasswordError.classList.add('show');
            } else {
                confirmPasswordError.classList.remove('show');
            }

            // Enable/disable button
            const allValid = emailValidation.valid && 
                           passwordValidation.valid && 
                           confirmPasswordValidation.valid;
            
            registerBtn.disabled = !allValid;
        }

        emailInput.addEventListener('input', validateForm);
        passwordInput.addEventListener('input', validateForm);
        passwordConfirmInput.addEventListener('input', validateForm);
    </script>
</body>
</html>