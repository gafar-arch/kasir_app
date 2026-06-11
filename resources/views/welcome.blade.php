<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir App</title>

    <!-- Fontawesome -->
    <link href="{{ asset('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="{{ asset('sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body{
            overflow-x: hidden;
        }

        .hero{
            min-height: 100vh;
            display: flex;
            align-items: center;
            background:
                linear-gradient(
                    135deg,
                    #4e73df 0%,
                    #224abe 100%
                );
            color: white;
        }

        .hero-title{
            font-size: 52px;
            font-weight: 800;
            line-height: 1.2;
        }

        .hero-text{
            font-size: 18px;
            opacity: .9;
        }

        .hero-image{
            max-width: 100%;
            animation: float 3s ease-in-out infinite;
        }

        .feature-card{
            border: none;
            border-radius: 20px;
            transition: .3s;
        }

        .feature-card:hover{
            transform: translateY(-8px);
        }

        .feature-icon{
            width: 70px;
            height: 70px;
            border-radius: 20px;
            background: #eef4ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: #4e73df;
            margin: auto;
        }

        @keyframes float{
            0%{transform: translateY(0);}
            50%{transform: translateY(-10px);}
            100%{transform: translateY(0);}
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top py-3">
    <div class="container">

        <a class="navbar-brand font-weight-bold text-primary" href="/">
            <i class="fas fa-cash-register mr-2"></i>
            Kasir App
        </a>

        <div class="ml-auto">
            <a href="/login" class="btn btn-outline-primary mr-2">
                Login
            </a>

            <a href="/register" class="btn btn-primary">
                Register
            </a>
        </div>

    </div>
</nav>

<!-- HERO -->
<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <!-- KIRI -->
            <div class="col-lg-6 text-center text-lg-left">

                <h1 class="hero-title mb-4">
                    Sistem Kasir Modern
                    untuk Bisnis Anda
                </h1>

                <p class="hero-text mb-4">
                    Kelola produk, transaksi, laporan,
                    dan dashboard kasir dengan cepat,
                    mudah, dan profesional.
                </p>

                <a href="/login"
                   class="btn btn-light btn-lg px-5 py-3 shadow-sm">

                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Mulai Sekarang
                </a>

            </div>

            <!-- KANAN -->
            <div class="col-lg-6 text-center mt-5 mt-lg-0">

                <img
                    src="https://cdn-icons-png.flaticon.com/512/869/869636.png"
                    class="hero-image"
                    width="420"
                >

            </div>

        </div>

    </div>

</section>

<!-- FEATURES -->
<section class="py-5 bg-light">

    <div class="container text-center">

        <h2 class="font-weight-bold mb-2">
            Fitur Unggulan
        </h2>

        <p class="text-muted mb-5">
            Semua yang dibutuhkan untuk sistem kasir modern
        </p>

        <div class="row">

            <div class="col-md-3 mb-4">
                <div class="card feature-card shadow h-100 p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-box"></i>
                    </div>
                    <h5 class="font-weight-bold">
                        Produk
                    </h5>
                    <p class="text-muted small">
                        Kelola stok dan data produk dengan mudah.
                    </p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card feature-card shadow h-100 p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h5 class="font-weight-bold">
                        POS Kasir
                    </h5>
                    <p class="text-muted small">
                        Checkout cepat dan praktis.
                    </p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card feature-card shadow h-100 p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <h5 class="font-weight-bold">
                        Riwayat
                    </h5>
                    <p class="text-muted small">
                        Lihat seluruh histori transaksi.
                    </p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card feature-card shadow h-100 p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5 class="font-weight-bold">
                        Dashboard
                    </h5>
                    <p class="text-muted small">
                        Pantau performa bisnis realtime.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer class="bg-white py-4 border-top">
    <div class="container text-center text-muted small">
        © {{ date('Y') }} Kasir App — Dibuat dengan Laravel
    </div>
</footer>

</body>
</html>