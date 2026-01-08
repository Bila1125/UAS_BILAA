<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | PSB SMK Jaya</title>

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

        .login-card {
            border-radius: 26px;
            overflow: hidden;
            background-color: #fffafa;
            box-shadow: 0 25px 45px rgba(0,0,0,0.08);
        }

        /* HEADER */
        .login-header {
            background: linear-gradient(135deg, #ffe6e6, #fff1ec);
            color: #c96b6b;
            text-align: center;
            padding: 28px;
        }

        .login-header h4 {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .login-header small {
            color: #8a6b6b;
            font-weight: 500;
        }

        /* BODY */
        .login-body {
            background-color: #fff;
        }

        .login-body label {
            color: #8a6b6b;
        }

        .login-body input {
            border-radius: 14px;
            padding: 12px;
            border: 1px solid #f1dcdc;
        }

        .login-body input:focus {
            border-color: #e4a6a6;
            box-shadow: 0 0 0 0.2rem rgba(228,166,166,0.25);
        }

        /* BUTTON */
        .btn-login {
            border-radius: 50px;
            font-weight: 600;
            background-color: #c96b6b;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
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
    <div class="card border-0 login-card">

        <!-- HEADER -->
        <div class="login-header">
            <h4>Login PSB</h4>
            <small>SMK Jaya</small>
        </div>

        <!-- BODY -->
        <div class="card-body p-4 login-body">
            <form method="POST" action="/login">
                @csrf
        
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
                           required>
                </div>

                <button class="btn btn-lg w-100 btn-login mt-3">
                    Masuk
                </button>
            </form>
        </div>

        <!-- FOOTER -->
        <div class="card-footer text-center">
            <small class="text-muted">
                Belum punya akun?
                <a href="/register" class="fw-semibold text-decoration-none">
                    Daftar Sekarang
                </a>
            </small>
        </div>

    </div>
</div>

</body>
</html>