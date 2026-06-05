<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 | Halaman Tidak Ditemukan</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">

    <style>
        body {
            background-color: #f4f6f9;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-family: 'Source Sans Pro', sans-serif;
            margin: 0;
        }

        .error-container {
            text-align: center;
            background: white;
            padding: 50px 80px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            width: 90%;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .error-code {
            font-size: clamp(80px, 15vw, 150px);
            font-weight: 900;
            color: #ffc107;
            line-height: 1;
            margin-bottom: 10px;
            letter-spacing: -5px;
        }

        .error-msg {
            font-size: clamp(24px, 5vw, 32px);
            font-weight: 700;
            color: #343a40;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .error-desc {
            font-size: 18px;
            color: #6c757d;
            margin-bottom: 40px;
        }

        .btn-home {
            background-color: #ffc107;
            color: #212529 !important;
            font-weight: 700;
            padding: 15px 40px;
            border-radius: 50px;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
            display: inline-block;
            text-decoration: none;
        }

        .btn-home:hover {
            background-color: #e0a800;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.6);
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="error-container">
        <div class="error-code">404</div>
        <div class="error-msg">Halaman Hilang!</div>
        <p class="error-desc">
            Maaf, halaman yang Anda cari tidak dapat kami temukan.<br>
            Silakan kembali ke dashboard atau hubungi administrator jika ini adalah sebuah kesalahan.
        </p>
        <a href="{{ url('/dashboard') }}" class="btn btn-home">
            <i class="fas fa-home mr-2"></i> Kembali Ke Dashboard
        </a>
    </div>

</body>

</html>
