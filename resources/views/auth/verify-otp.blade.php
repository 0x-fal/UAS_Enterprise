<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - Sleepy Panda</title>
    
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-outer);
            color: var(--text-white);
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mobile-frame {
            width: 100%;
            max-width: 410px;
            height: 90vh;
            max-height: 850px;
            background-color: var(--bg-inner);
            border: 2px solid var(--border-color);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px;
            position: relative;
            overflow-y: auto;
        }

        .content-container {
            width: 100%;
            max-width: 350px;
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .brand-logo img {
            width: 100px;
            height: auto;
            margin-bottom: 10px;
        }

        .header-text {
            text-align: center;
            margin-bottom: 30px;
        }

        .header-text h1 {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-white);
            margin-bottom: 10px;
        }

        .header-text p {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.5;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            text-align: center;
        }

        .alert-success {
            background: rgba(38, 181, 165, 0.2);
            color: var(--primary-teal);
            border: 1px solid var(--primary-teal);
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #ff6b6b;
            border: 1px solid #ff6b6b;
        }

        .otp-inputs {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 30px;
        }

        .otp-input {
            width: 50px;
            height: 55px;
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            background: var(--input-bg);
            color: var(--text-white);
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .otp-input:focus {
            outline: none;
            border-color: var(--primary-teal);
            background: #1f2d44;
        }

        .btn-primary {
            width: 100%;
            padding: 14px;
            background-color: var(--primary-teal);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(38, 181, 165, 0.2);
            margin-top: 10px;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(38, 181, 165, 0.3);
        }

        .resend-link {
            text-align: center;
            margin-top: 20px;
        }

        .resend-link a {
            color: var(--primary-teal);
            text-decoration: none;
            font-size: 13px;
            transition: all 0.3s;
        }

        .resend-link a:hover {
            color: var(--primary-hover);
        }

        @media (max-width: 420px) {
            .mobile-frame {
                height: 100vh;
                max-height: none;
                border: none;
                border-radius: 0;
                box-shadow: none;
            }

            .otp-input {
                width: 45px;
                height: 50px;
                font-size: 20px;
            }
        }

        .mobile-frame::-webkit-scrollbar {
            width: 6px;
        }

        .mobile-frame::-webkit-scrollbar-track {
            background: var(--bg-inner);
        }

        .mobile-frame::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 3px;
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
                <h1>Verifikasi OTP</h1>
                <p>Masukkan 6 digit kode OTP yang telah dikirim ke email Anda</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif

            <form action="{{ route('verify-otp.verify') }}" method="POST" id="otpForm">
                @csrf
                
                <div class="otp-inputs">
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" required inputmode="numeric">
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" required inputmode="numeric">
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" required inputmode="numeric">
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" required inputmode="numeric">
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" required inputmode="numeric">
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" required inputmode="numeric">
                </div>
                
                <input type="hidden" name="otp" id="otpValue">
                
                <button type="submit" class="btn-primary">Verifikasi OTP</button>
            </form>

            <div class="resend-link">
                <a href="{{ route('resend-otp') }}">Kirim ulang OTP</a>
            </div>
        </div>
    </div>

    <script>
        const inputs = document.querySelectorAll('.otp-input');
        const form = document.getElementById('otpForm');
        const otpValue = document.getElementById('otpValue');

        inputs.forEach((input, index) => {
            // Auto-focus ke input berikutnya
            input.addEventListener('input', (e) => {
                const value = e.target.value;
                
                // Hanya izinkan angka
                if (!/^\d$/.test(value)) {
                    e.target.value = '';
                    return;
                }

                if (value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            // Handle backspace
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace') {
                    if (!e.target.value && index > 0) {
                        inputs[index - 1].focus();
                        inputs[index - 1].value = '';
                    }
                }
            });

            // Handle paste
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pasteData = e.clipboardData.getData('text').slice(0, 6);
                
                if (/^\d{6}$/.test(pasteData)) {
                    pasteData.split('').forEach((char, i) => {
                        if (inputs[i]) {
                            inputs[i].value = char;
                        }
                    });
                    inputs[5].focus();
                }
            });
        });

        // Combine OTP values on submit
        form.addEventListener('submit', (e) => {
            let otp = '';
            inputs.forEach(input => otp += input.value);
            
            if (otp.length !== 6) {
                e.preventDefault();
                alert('Harap masukkan 6 digit OTP');
                return;
            }
            
            otpValue.value = otp;
        });

        // Auto-focus first input
        window.addEventListener('load', () => {
            inputs[0].focus();
        });
    </script>
</body>
</html>
