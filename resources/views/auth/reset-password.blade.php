<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Sleepy Panda</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --bg-outer: #1e3a5f;
            --bg-inner: #1a2942;
            --primary-teal: #26b5a5;
            --primary-hover: #22a095;
            --border-color: #2d4a6f;
            --text-muted: #a0aec0;
            --text-white: #ffffff;
            --input-bg: #1a2942;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-outer);
            color: var(--text-white);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mobile-frame {
            width: 100%; max-width: 410px; height: 90vh; max-height: 850px;
            background-color: var(--bg-inner); border: 2px solid var(--border-color);
            border-radius: 20px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; padding: 30px; overflow-y: auto;
        }

        .content-container { width: 100%; max-width: 350px; }
        .brand-logo { text-align: center; margin-bottom: 20px; }
        .brand-logo img { width: 100px; height: auto; margin-bottom: 10px; }
        .header-text { text-align: center; margin-bottom: 30px; }
        .header-text h1 { font-size: 18px; font-weight: 600; color: var(--text-white); margin-bottom: 10px; }
        .header-text p { font-size: 12px; color: var(--text-muted); line-height: 1.5; }

        .alert {
            padding: 12px; border-radius: 8px; margin-bottom: 20px;
            font-size: 13px; text-align: center;
        }
        .alert-success { background: rgba(38, 181, 165, 0.2); color: var(--primary-teal); border: 1px solid var(--primary-teal); }
        .alert-danger { background: rgba(220, 53, 69, 0.2); color: #ff6b6b; border: 1px solid #ff6b6b; }

        .form-group { margin-bottom: 20px; }
        .form-label { display: flex; align-items: center; gap: 8px; color: var(--text-muted); font-size: 13px; margin-bottom: 8px; font-weight: 500; }
        .form-label i { font-size: 14px; }

        .form-control {
            width: 100%; padding: 12px 15px; border: 2px solid var(--border-color);
            border-radius: 8px; font-size: 14px; background: var(--input-bg);
            color: var(--text-white); transition: all 0.3s; font-family: 'Poppins', sans-serif;
        }
        .form-control::placeholder { color: #4a5568; }
        .form-control:focus { outline: none; border-color: var(--primary-teal); background: #1f2d44; }

        .btn-primary {
            width: 100%; padding: 14px; background-color: var(--primary-teal);
            color: white; border: none; border-radius: 8px; font-size: 16px;
            font-weight: 600; cursor: pointer; transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(38, 181, 165, 0.2); margin-top: 10px;
        }
        .btn-primary:hover { background-color: var(--primary-hover); transform: translateY(-2px); }

        @media (max-width: 420px) {
            .mobile-frame { height: 100vh; max-height: none; border: none; border-radius: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="mobile-frame">
        <div class="content-container">
            <div class="brand-logo">
                <img src="{{ asset('images/sleepy-panda-logo.png') }}" alt="Sleepy Panda Logo">
            </div>

            <div class="header-text">
                <h1>Reset Password</h1>
                <p>Masukkan password baru untuk akun Anda</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('reset-password.update') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i>
                        <span>Password Baru</span>
                    </label>
                    <input type="password" name="password" class="form-control" 
                           placeholder="Minimal 8 karakter" required minlength="8">
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i>
                        <span>Konfirmasi Password</span>
                    </label>
                    <input type="password" name="password_confirmation" class="form-control" 
                           placeholder="Ulangi password baru" required minlength="8">
                </div>

                <button type="submit" class="btn-primary">Reset Password</button>
            </form>
        </div>
    </div>
</body>
</html>
