
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | SPPG Management</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #edf3fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-box {
            width: 400px;
            max-width: 92%;
        }

        .login-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }

        .logo {
            width: 65px;
            height: 65px;
            background: #1261ae;
            color: white;
            border-radius: 15px;
            font-size: 30px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
        }

        .btn-login {
            background: #1261ae;
            color: white;
            width: 100%;
            border-radius: 8px;
            padding: 11px;
        }

        .btn-login:hover {
            background: #0b4685;
            color: white;
        }

        .form-control {
            height: 45px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <div class="login-card">

        <div class="logo">S</div>

        <h4 class="text-center font-weight-bold mt-3">
            SPPG Management
        </h4>

        <p class="text-center text-muted">
            Sistem Informasi Internal SPPG
        </p>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= html_escape(
                    $this->session->flashdata('error')
                ); ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('auth/proses_login'); ?>"
              method="POST">

            <div class="form-group">
                <label>Username</label>
                <input type="text"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    required autofocus>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required>
            </div>

            <button type="submit"
                class="btn btn-login font-weight-bold">
                Login
            </button>

        </form>

        <hr>

        <p class="text-center text-muted small mb-0">
            SPPG Uwung Jaya
        </p>

    </div>

</div>

</body>
</html>
