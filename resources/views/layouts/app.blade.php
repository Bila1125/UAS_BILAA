<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | PSB SMK Jaya</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
        }

        body {
            background-color: #fdfaf7;
            display: flex;
            flex-direction: column;
            font-family: 'Poppins', sans-serif;
            color: #4a4a4a;
        }

        /* TOPBAR */
        .topbar {
            background: linear-gradient(135deg, #ffe6e6, #fff1ec);
            padding: 16px 0;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            border-bottom: 1px solid #f1dcdc;
        }

        .app-title {
            font-weight: 700;
            font-size: 20px;
            color: #c96b6b;
            letter-spacing: 0.5px;
        }

        /* LOGOUT BUTTON */
        .topbar .btn-danger {
            background-color: #c96b6b;
            border: none;
            border-radius: 50px;
            padding: 6px 18px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .topbar .btn-danger:hover {
            background-color: #b85b5b;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }

        /* CONTENT */
        .content-wrapper {
            flex: 1;
        }

        .content-wrapper .container {
            background-color: #ffffff;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }

        /* FOOTER */
        footer {
            background-color: #fff5f5;
            border-top: 1px solid #f1dcdc;
            color: #c96b6b;
            font-weight: 500;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .content-wrapper .container {
                padding: 20px;
                border-radius: 18px;
            }

            .app-title {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR / TOPBAR -->
<div class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="app-title">
            PSB SMK Jaya
        </div>

        <!-- LOGOUT -->
        <form action="/logout" method="POST" class="m-0">
            @csrf
            <button class="btn btn-danger btn-sm fw-semibold">
                Logout
            </button>
        </form>
    </div>
</div>

<!-- CONTENT -->
<div class="content-wrapper">
    <div class="container my-4">
        @yield('content')
    </div>
</div>

<!-- FOOTER -->
<footer class="text-center py-3">
    © 2026 PSB SMK Jaya
</footer>

</body>
</html>