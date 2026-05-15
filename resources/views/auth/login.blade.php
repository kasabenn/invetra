<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invetra Logistics - Login</title>
    <!-- Font Gothic Modern -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700&family=Inter:wght@400;700&display=swap" rel="stylesheet">

    <style>
        /* --- Styles Original Kamu --- */
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', Arial, sans-serif;
        }

        body{
            background: #171f4b;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .container{
            width: 900px;
            background: #d9d9d9;
            border-radius: 40px;
            padding: 50px;
            text-align: center;
            opacity: 0;
            transform: translateY(20px);
            transition: all 1.5s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .container.show {
            opacity: 1;
            transform: translateY(0);
        }

        .title{
            font-size: 70px;
            font-weight: bold;
            color: #171f4b;
            margin-bottom: 10px;
        }

        .subtitle{
            font-size: 24px;
            color: #171f4b;
            margin-bottom: 70px;
        }

        .form-group{
            width: 80%;
            margin: auto;
            text-align: left;
            margin-bottom: 35px;
        }

        .form-group label{
            font-size: 20px;
            font-weight: bold;
            color: #2f3562;
            display: block;
            margin-bottom: 10px;
        }

        .form-group input{
            width: 100%;
            padding: 22px;
            border-radius: 20px;
            border: 2px solid #c9a96a;
            font-size: 18px;
            background: transparent;
        }

        .btn-login{
            margin-top: 20px;
            background: #171f4b;
            color: white;
            border: none;
            padding: 18px 90px;
            border-radius: 12px;
            font-size: 28px;
            cursor: pointer;
        }

        .btn-login:hover{
            opacity: 0.9;
        }

        /* --- Modern Gothic Intro (Cinematic & Minimal) --- */
        #splash-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            transition: opacity 1.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .intro-content {
            text-align: center;
            position: relative;
        }

        .modern-gothic-text {
            font-family: 'Cinzel Decorative', serif;
            font-size: 72px;
            color: #fff;
            letter-spacing: 20px;
            text-transform: uppercase;
            opacity: 0;
            filter: blur(15px);
            animation: cinematicReveal 4s forwards cubic-bezier(0.1, 0, 0.1, 1);
            position: relative;
        }

        .modern-gothic-text::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #fff, transparent);
            animation: lineExpand 3s 1s forwards ease-out;
        }

        @keyframes cinematicReveal {
            0% {
                opacity: 0;
                filter: blur(15px);
                letter-spacing: 40px;
                transform: scale(1.1);
            }
            100% {
                opacity: 1;
                filter: blur(0px);
                letter-spacing: 15px;
                transform: scale(1);
            }
        }

        @keyframes lineExpand {
            to { width: 150%; }
        }

        .fade-out {
            opacity: 0;
            pointer-events: none;
        }

    </style>
</head>
<body>

    <!-- Intro Splash Screen -->
    <div id="splash-screen">
        <div class="intro-content">
            <div class="modern-gothic-text">Invetaris Barang</div>
        </div>
    </div>

    <!-- Container Login Original -->
    <div class="container" id="login-container">
        <div class="title">Invetra Logistics</div>
        <div class="subtitle">Inventory & Supply Chain Platform</div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label>USERNAME</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus>
            </div>

            <div class="form-group">
                <label>PASSWORD</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const splash = document.getElementById('splash-screen');
            const container = document.getElementById('login-container');
            
            // Intro cinematic selama 4 detik
            setTimeout(() => {
                splash.classList.add('fade-out');
                
                setTimeout(() => {
                    splash.style.display = 'none';
                    container.classList.add('show');
                }, 1500);
            }, 4200);
        });
    </script>
</body>
</html>