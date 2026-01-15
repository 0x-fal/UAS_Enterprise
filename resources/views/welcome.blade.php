<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleepy Panda - Welcome</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            /* Palette diambil dari Login Page */
            --bg-outer: #1e3a5f;      /* Background Luar */
            --bg-inner: #1a2942;      /* Background Frame HP */
            --primary-teal: #26b5a5;  /* Warna Utama Tombol */
            --primary-hover: #22a095; /* Warna Hover Tombol */
            --border-color: #2d4a6f;  /* Warna Garis Pinggir */
            --text-muted: #a0aec0;    /* Warna Teks Deskripsi */
            --text-white: #ffffff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-outer);
            color: var(--text-white);
            margin: 0;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* --- KOTAK SIMULASI HP --- */
        .mobile-frame {
            width: 100%;
            max-width: 410px; 
            height: 90vh; 
            max-height: 850px; 
            
            background-color: var(--bg-inner); /* Warna Auth Container */
            position: relative;
            
            /* Border disesuaikan dengan style Login Page */
            border: 2px solid var(--border-color);
            border-radius: 20px; /* Rounded corner seperti auth-container */
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3); /* Shadow sama */
            
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .content-container {
            width: 100%;
            text-align: center;
            padding: 0 20px;
            z-index: 10;
        }

        /* Logo Area */
        .brand-logo img {
            width: 120px; 
            height: auto;
            margin-bottom: 10px;
        }

        /* Judul */
        .brand-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 60px; 
            letter-spacing: 0.5px;
            color: var(--text-white);
        }

        /* Deskripsi (Warna disamakan dengan Tagline Login) */
        .description-text {
            font-size: 14px;
            color: var(--text-muted); /* #a0aec0 */
            margin-bottom: 40px;
            line-height: 1.6;
            font-weight: 400;
        }

        /* Tombol Styles */
        .btn-custom {
            display: block;
            width: 100%;
            padding: 12px 0;
            border-radius: 8px; /* Radius disamakan dengan login form */
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            font-size: 16px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        /* Tombol Masuk (Style Primary Login) */
        .btn-masuk {
            background-color: var(--primary-teal);
            color: white;
            box-shadow: 0 4px 6px rgba(38, 181, 165, 0.2);
        }
        .btn-masuk:hover {
            background-color: var(--primary-hover);
            color: white;
            transform: translateY(-2px);
        }

        /* Tombol Daftar (Style Secondary/Outline) */
        .btn-daftar {
            background-color: transparent;
            border: 2px solid var(--primary-teal);
            color: var(--primary-teal);
        }
        .btn-daftar:hover {
            background-color: var(--primary-teal);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Media Query untuk Mobile Device Asli */
        @media (max-width: 420px) {
            .mobile-frame {
                height: 100vh;
                max-height: none;
                border: none;
                border-radius: 0;
                box-shadow: none;
            }
        }

    </style>
</head>
<body>

    <div class="mobile-frame">
        
        <div class="content-container">
            <div class="brand-logo">
                <img src="{{ asset('images/sleepy-panda-logo.png') }}" alt="Sleepy Panda">
            </div>
            
            <div class="brand-title">Sleepy Panda</div>

            <div class="description-text">
                Mulai dengan masuk atau mendaftar untuk melihat analisa tidur mu.
            </div>

            <a href="{{ route('login') }}" class="btn-custom btn-masuk">
                Masuk
            </a>

            <a href="{{ route('register') }}" class="btn-custom btn-daftar">
                Daftar
            </a>
        </div>

    </div>

</body>
</html>