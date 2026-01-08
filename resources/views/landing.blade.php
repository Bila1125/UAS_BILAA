<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PSB SMK Jaya</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #fdfaf7;
            font-family: 'Poppins', sans-serif;
            color: #4a4a4a;
        }

        /* NAVBAR */
        .navbar {
            background-color: #fffafa;
            border-bottom: 1px solid #f1dcdc;
        }

        .navbar-brand {
            color: #d17b7b !important;
            font-weight: 700;
        }

        .navbar .btn-outline-light {
            color: #d17b7b;
            border-color: #d17b7b;
        }

        .navbar .btn-outline-light:hover {
            background-color: #f3caca;
            color: #fff;
        }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #fff1ec, #ffe6e6);
            padding: 100px 0;
            border-radius: 30px;
            margin: 30px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }

        .hero h1 {
            font-weight: 800;
            font-size: 3.2rem;
            color: #c96b6b;
        }

        .hero h4 {
            font-weight: 500;
            color: #8a6b6b;
        }

        .hero p {
            font-size: 1.15rem;
            color: #6f5f5f;
        }

        .btn-light {
            background-color: #fff;
            color: #c96b6b;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
        }

        .btn-light:hover {
            background-color: #ffe6e6;
            color: #b85b5b;
        }

        .btn-outline-light {
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
        }

        /* FITUR */
        .card {
            border-radius: 25px;
            background-color: #fff7f7;
            padding: 35px 25px;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 35px rgba(0,0,0,0.08);
        }

        .feature-icon {
            font-size: 48px;
        }

        .card h5 {
            color: #c96b6b;
            font-weight: 600;
        }

        /* FOOTER */
        footer {
            background-color: #fff5f5;
            color: #c96b6b;
            font-weight: 500;
            padding: 18px 0;
            border-top: 1px solid #f1dcdc;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hero {
                margin: 15px;
                padding: 70px 20px;
            }

            .hero h1 {
                font-size: 2.3rem;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="/">PSB SMK Jaya</a>
        <div class="ms-auto">
            <a href="/login" class="btn btn-outline-light btn-sm me-2">Login</a>
            <a href="/register" class="btn btn-success btn-sm">Daftar</a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <h1>Penerimaan Siswa Baru</h1>
        <h4 class="mb-4">SMK Jaya Tahun Ajaran 2026</h4>
        <p class="lead mb-4">
            Daftar sekolah secara online dengan mudah, cepat, dan transparan
        </p>

        <a href="/register" class="btn btn-light btn-lg me-2">
            Daftar Sekarang
        </a>
        <a href="/login" class="btn btn-outline-light btn-lg">
            Login
        </a>
    </div>
</section>

<!-- FITUR -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <h3 class="fw-bold">Fitur Sistem PSB</h3>
            <p class="text-muted">Semua proses dilakukan secara online</p>
        </div>

        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card border-0">
                    <div class="feature-icon mb-3">📝</div>
                    <h5>Pendaftaran Online</h5>
                    <p class="text-muted">
                        Isi formulir pendaftaran kapan saja tanpa datang ke sekolah
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card border-0">
                    <div class="feature-icon mb-3">📁</div>
                    <h5>Upload Berkas</h5>
                    <p class="text-muted">
                        Upload ijazah, rapor, dan dokumen lainnya secara online
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card border-0">
                    <div class="feature-icon mb-3">✅</div>
                    <h5>Pengumuman</h5>
                    <p class="text-muted">
                        Pantau status pendaftaran dan hasil seleksi secara realtime
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    © 2026 PSB SMK Jaya | Sistem Penerimaan Siswa Baru
</footer>

</body>
</html>