<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MIENER</title>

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
            background:#f7f4f5;
            overflow-x:hidden;
        }

        .bg-blur{
            position:absolute;
            border-radius:50%;
            filter:blur(120px);
            opacity:.4;
            z-index:1;
        }

        .bg1{
            width:320px;
            height:320px;
            background:#7c4dff;
            top:100px;
            left:60px;
        }

        .bg2{
            width:320px;
            height:320px;
            background:#ff4da6;
            bottom:-80px;
            left:120px;
        }

        .bg3{
            width:320px;
            height:320px;
            background:#ff8a80;
            right:80px;
            top:200px;
        }

        .modern-landing{
            min-height:100vh;
            position:relative;
            overflow:hidden;
        }

        .modern-navbar{
            width:100%;
            padding:25px 70px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            position:relative;
            z-index:10;
        }

        .brand{
            font-size:32px;
            font-weight:800;
            color:#d62839;
        }

        .nav-menu{
            display:flex;
            list-style:none;
            gap:40px;
        }

        .nav-menu a{
            text-decoration:none;
            color:#4b5563;
            font-weight:500;
            transition:.3s;
        }

        .nav-menu a:hover{
            color:#d62839;
        }

        .hero-section{
            min-height:85vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:0 70px;
            position:relative;
            z-index:5;
        }

        .hero-left{
            width:100%;
            text-align:center;
        }

        .hero-tag{
            color:#6c63ff;
            font-weight:700;
            letter-spacing:3px;
            margin-bottom:20px;
            font-size:18px;
        }

        .hero-left h1{
            font-size:88px;
            line-height:1.1;
            color:#111827;
            margin-bottom:30px;
            font-weight:800;
        }

        .hero-desc{
            font-size:22px;
            line-height:1.8;
            color:#6b7280;
            margin:auto;
            margin-bottom:50px;
            max-width:850px;
        }

        .hero-buttons{
            display:flex;
            gap:20px;
            justify-content:center;
        }

        .hero-primary-btn{
            text-decoration:none;
            background:linear-gradient(135deg,#6c63ff,#ff4081);
            color:white;
            padding:18px 45px;
            border-radius:40px;
            font-weight:600;
            font-size:18px;
            box-shadow:0 10px 25px rgba(0,0,0,.12);
        }

        .hero-secondary-btn{
            text-decoration:none;
            background:white;
            color:#111827;
            border:1px solid #ddd;
            padding:18px 45px;
            border-radius:40px;
            font-weight:600;
            font-size:18px;
        }

        @media(max-width:1000px){
            .hero-left h1{
                font-size:60px;
            }

            .hero-desc{
                font-size:18px;
            }

            .modern-navbar{
                padding:20px 30px;
            }

            .nav-menu{
                display:none;
            }
        }

        @media(max-width:600px){
            .hero-left h1{
                font-size:42px;
            }

            .hero-desc{
                font-size:16px;
            }

            .hero-buttons{
                flex-direction:column;
                align-items:center;
            }

            .modern-navbar{
                padding:20px;
            }

            .brand{
                font-size:24px;
            }
        }
    </style>
</head>
<body>

<div class="modern-landing">

    <!-- BACKGROUND -->
    <div class="bg-blur bg1"></div>
    <div class="bg-blur bg2"></div>
    <div class="bg-blur bg3"></div>

    <!-- NAVBAR -->
    <nav class="modern-navbar">

        <div class="brand">
            MIENER
        </div>

        <ul class="nav-menu">
            <li><a href="#"></a></li>
            <li><a href="#"></a></li>
            <li><a href="#"></a></li>
        </ul>

    </nav>

    <!-- HERO -->
    <section class="hero-section">

        <div class="hero-left">

            <p class="hero-tag">
                MURAH, CEPAT & ENAK
            </p>

            <h1>
                Beli Makanan ,
                <br>
                Langsung di MIENER.
            </h1>

            <p class="hero-desc">
                Temukan Makanan Mie dengan Rasa yang berbeda.HANYA DI MIENER.
            </p>

            <div class="hero-buttons">

                <a href="{{ route('register') }}" class="hero-primary-btn">
                    Register Akun
                </a>

              <a href="/login" class="hero-secondary-btn">
    Masuk
</a>

            </div>

        </div>

    </section>

</div>

</body>
</html>