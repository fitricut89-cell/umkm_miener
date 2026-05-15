<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - MIENER</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            min-height:100vh;
            background:#f7f4f5;
            display:flex;
            justify-content:center;
            align-items:center;
            overflow:hidden;
            position:relative;
        }

        /* BACKGROUND BLUR */

        .bg-blur{
            position:absolute;
            border-radius:50%;
            filter:blur(120px);
            opacity:.4;
            z-index:1;
        }

        .bg1{
            width:300px;
            height:300px;
            background:#7c4dff;
            top:-50px;
            left:-50px;
        }

        .bg2{
            width:300px;
            height:300px;
            background:#ff4da6;
            bottom:-50px;
            right:-50px;
        }

        /* CARD */

        .register-card{
            width:100%;
            max-width:480px;
            background:rgba(255,255,255,.55);
            backdrop-filter:blur(20px);
            border-radius:30px;
            padding:45px;
            box-shadow:0 10px 40px rgba(0,0,0,.08);
            position:relative;
            z-index:10;
        }

        .register-title{
            text-align:center;
            font-size:42px;
            font-weight:800;
            color:#d62839;
            margin-bottom:10px;
        }

        .register-subtitle{
            text-align:center;
            color:#6b7280;
            margin-bottom:35px;
            font-size:16px;
        }

        /* FORM */

        .input-group{
            margin-bottom:22px;
        }

        .input-group label{
            display:block;
            margin-bottom:8px;
            font-weight:600;
            color:#374151;
        }

        .input-group input{
            width:100%;
            padding:16px;
            border:none;
            border-radius:14px;
            background:#eef2ff;
            outline:none;
            font-size:15px;
        }

        .register-button{
            width:100%;
            border:none;
            padding:16px;
            border-radius:16px;
            background:linear-gradient(135deg,#6c63ff,#ff4081);
            color:white;
            font-size:16px;
            font-weight:700;
            cursor:pointer;
            margin-top:10px;
            transition:.3s;
        }

        .register-button:hover{
            transform:translateY(-2px);
        }

        .login-link{
            margin-top:25px;
            text-align:center;
            color:#6b7280;
        }

        .login-link a{
            color:#d62839;
            font-weight:700;
            text-decoration:none;
        }

        @media(max-width:600px){

            .register-card{
                margin:20px;
                padding:30px;
            }

            .register-title{
                font-size:34px;
            }
        }

    </style>
</head>
<body>

    <!-- BACKGROUND -->
    <div class="bg-blur bg1"></div>
    <div class="bg-blur bg2"></div>

    <!-- REGISTER CARD -->
    <div class="register-card">

        <h1 class="register-title">
            Daftar Akun
        </h1>

        <p class="register-subtitle">
            Buat akun baru untuk mulai menggunakan MIENER
        </p>

        <form method="POST" action="/register">

            @csrf

            <div class="input-group">
                <label>Nama Lengkap</label>

                <input 
                    type="text" 
                    name="name"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="input-group">
                <label>Email</label>

                <input 
                    type="email" 
                    name="email"
                    placeholder="Masukkan email"
                    required
                >
            </div>

            <div class="input-group">
                <label>Password</label>

                <input 
                    type="password" 
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <div class="input-group">
                <label>Konfirmasi Password</label>

                <input 
                    type="password" 
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit" class="register-button">
                Daftar Sekarang
            </button>

        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="/login">Masuk</a>
        </div>

    </div>

</body>
</html>