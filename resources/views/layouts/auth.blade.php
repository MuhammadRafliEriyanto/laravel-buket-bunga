<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Rizqa Collection')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        /* === GLOBAL === */
        html, body {
            height: 100%;
            margin: 0;
            background-color: #fff;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        /* === WRAPPER === */
        .auth-wrapper {
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
        }

        /* === KIRI: GAMBAR === */
        .auth-image {
            flex: 1;
            background: url('https://media.istockphoto.com/id/951105418/id/foto/wanita-muda-yang-sangat-baik-memegang-buket-bunga-mekar-segar-berwarna-warni-dari-berbagai.jpg?s=612x612&w=0&k=20&c=8g3e2gFgOvBjHRPtcqy001Q9bkjvaRPwR_P4rCz4FlY=') center/cover no-repeat;
            min-height: 100vh;
            display: none; /* default: disembunyikan di mobile */
        }

        /* === KANAN: FORM === */
        .auth-form {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            min-height: 100vh;
        }

        .auth-container {
            width: 90%;
            max-width: 420px;
            padding: 2.5rem 2rem 3rem;
            background: #fff;
            border-radius: 16px;
            border: 2px solid #e83e8c;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .auth-container:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(232,62,140,0.15);
        }

        .auth-container h2 {
            color: #e83e8c;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.65rem 0.75rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #e83e8c;
            box-shadow: 0 0 10px rgba(232,62,140,0.2);
        }

        .btn-pink {
            background-color: #e83e8c;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 0.7rem;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-pink:hover {
            background-color: #d63384;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(232,62,140,0.3);
        }

        /* === FOOTER LINK === */
        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.95rem;
        }

        .auth-footer .text-dark {
            color: #333;
        }

        .auth-footer .text-pink {
            color: #e83e8c;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .auth-footer .text-pink:hover {
            color: #d63384;
            transform: translateY(-2px);
        }

        /* === RESPONSIVE === */
        @media (min-width: 768px) {
            .auth-image {
                display: block;
            }
            .auth-wrapper {
                align-items: stretch;
            }
        }

        @media (max-width: 767px) {
            .auth-wrapper {
                flex-direction: column;
            }

            .auth-container {
                max-width: 100%;
                padding: 2rem 1.5rem 2.5rem;
                border: 1.5px solid #e83e8c;
            }
        }

        @media (max-width: 480px) {
            .btn-pink {
                padding: 0.6rem;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-image" 
            style="background-image: url('@yield('auth-image', 'https://media.istockphoto.com/id/951105418/id/foto/wanita-muda-yang-sangat-baik-memegang-buket-bunga-mekar-segar-berwarna-warni-dari-berbagai.jpg?s=612x612&w=0&k=20&c=8g3e2gFgOvBjHRPtcqy001Q9bkjvaRPwR_P4rCz4FlY=')');">
        </div>

        <div class="auth-form">
            <div class="auth-container animate__animated animate__fadeInUp">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
