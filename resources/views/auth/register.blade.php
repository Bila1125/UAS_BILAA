<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi | PSB SMK Jaya</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #fff1ec, #ffe6e6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }

        .register-card {
            border-radius: 26px;
            overflow: hidden;
            background-color: #fffafa;
            box-shadow: 0 25px 45px rgba(0,0,0,0.08);
        }

        /* HEADER */
        .register-header {
            background: linear-gradient(135deg, #ffe6e6, #fff1ec);
            color: #c96b6b;
            text-align: center;
            padding: 28px;
        }

        .register-header h4 {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .register-header small {
            color: #8a6b6b;
            font-weight: 500;
        }

        /* BODY */
        .register-body {
            background-color: #fff;
        }

        .register-body label {
            color: #8a6b6b;
        }

        .register-body input {
            border-radius: 14px;
            padding: 12px;
            border: 1px solid #f1dcdc;
        }

        .register-body input:focus {
            border-color: #e4a6a6;
            box-shadow: 0 0 0 0.2rem rgba(228,166,166,0.25);
        }

        /* BUTTON */
        .btn-register {
            border-radius: 50px;
            font-weight: 600;
            background-color: #c96b6b;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            background-color: #b85b5b;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        /* FOOTER */
        .card-footer {
            background-color: #fff5f5;
            border-top: 1px solid #f1dcdc;
        }

        .card-footer a {
            color: #c96b6b;
        }

        .card-footer a:hover {
            color: #b85b5b;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="col-md-4 col-sm-10">
    <div class="card border-0 register-card">

        <!-- HEADER -->
        <div class="register-header">
            <h4>Registrasi Akun</h4>
            <small>Calon Siswa PSB SMK Jaya</small>
        </div>

        <!-- BODY -->
        <div class="card-body p-4 register-body">
            <form method="POST" action="/register">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text"
                           name="name"
                           class="form-control form-control-lg"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control form-control-lg"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control form-control-lg"
                           placeholder="Minimal 8 karakter"
                           required>
                </div>

                <button class="btn btn-lg w-100 btn-register mt-3">
                    Daftar
                </button>
            </form>
        </div>

        <!-- FOOTER -->
        <div class="card-footer text-center">
            <small class="text-muted">
                Sudah punya akun?
                <a href="/login" class="fw-semibold text-decoration-none">
                    Login di sini
                </a>
            </small>
        </div>

    </div>
</div>

</body>
</html>