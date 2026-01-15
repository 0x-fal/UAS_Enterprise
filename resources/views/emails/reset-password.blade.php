<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f7fafc;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);
            padding: 40px 20px;
            text-align: center;
        }
        .header img {
            width: 100px;
            margin-bottom: 10px;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 40px 30px;
        }
        .content h2 {
            color: #2d3748;
            margin-top: 0;
            font-size: 20px;
        }
        .content p {
            color: #4a5568;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .credential-box {
            background: #edf2f7;
            border-left: 4px solid #26b5a5;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .credential-item {
            margin: 10px 0;
        }
        .credential-label {
            color: #4a5568;
            font-size: 14px;
            font-weight: 600;
            display: block;
            margin-bottom: 5px;
        }
        .credential-value {
            color: #1a202c;
            font-size: 18px;
            font-weight: 700;
            font-family: 'Courier New', monospace;
            background: #ffffff;
            padding: 10px 15px;
            border-radius: 5px;
            display: inline-block;
        }
        .warning {
            background: #fff5f5;
            border: 1px solid #feb2b2;
            color: #742a2a;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            background: #edf2f7;
            padding: 20px;
            text-align: center;
            color: #718096;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            background: #26b5a5;
            color: #ffffff;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🐼 Sleepy Panda</h1>
        </div>
        
        <div class="content">
            <h2>Reset Password</h2>
            <p>Halo,</p>
            <p>Kami telah menerima permintaan reset password untuk akun Anda. Berikut adalah temporary password dan kode OTP Anda:</p>
            
            <div class="credential-box">
                <div class="credential-item">
                    <span class="credential-label">Temporary Password:</span><br>
                    <span class="credential-value">{{ $temporaryPassword }}</span>
                </div>
                
                <div class="credential-item" style="margin-top: 20px;">
                    <span class="credential-label">Kode OTP:</span><br>
                    <span class="credential-value">{{ $otp }}</span>
                </div>
            </div>

            <div class="warning">
                <strong>⚠️ Perhatian:</strong>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Temporary password dan OTP ini berlaku selama 15 menit</li>
                    <li>Jangan bagikan informasi ini kepada siapapun</li>
                    <li>Segera ganti password Anda setelah login</li>
                </ul>
            </div>

            <p>Jika Anda tidak melakukan permintaan reset password, mohon abaikan email ini atau hubungi tim support kami.</p>
            
            <p style="margin-top: 30px;">
                Salam hangat,<br>
                <strong>Tim Sleepy Panda</strong>
            </p>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
            <p>&copy; 2024 Sleepy Panda. All rights reserved.</p>
        </div>
    </div>
</body>
</html>