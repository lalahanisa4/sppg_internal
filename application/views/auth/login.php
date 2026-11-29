
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SPPG Uwung Jaya</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: #1e293b;
        }

        .login-container {
            width: 100%;
            max-width: 1050px;
            min-height: 600px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(15, 23, 42, .10);
        }

        .login-left {
            background: linear-gradient(145deg, #172554, #1e40af);
            color: #fff;
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-left::before,
        .login-left::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.10);
            border-radius: 50%;
            width: 350px;
            height: 350px;
        }

        .login-left::before {
            right: -180px;
            top: -130px;
        }

        .login-left::after {
            left: -200px;
            bottom: -220px;
            width: 450px;
            height: 450px;
        }

        .brand, .left-content, .left-footer {
            position: relative;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .left-content {
            margin: 65px 0;
        }

        .left-content .tagline {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 30px;
            background: rgba(255,255,255,.12);
            color: #bfdbfe;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .left-content h1 {
            font-size: 36px;
            line-height: 1.3;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .left-content p {
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.8;
        }

        .features {
            display: grid;
            gap: 17px;
            margin-top: 35px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #e2e8f0;
            font-size: 13px;
        }

        .feature i {
            width: 34px;
            height: 34px;
            background: rgba(255,255,255,.12);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #93c5fd;
        }

        .left-footer {
            font-size: 11px;
            color: #bfdbfe;
        }

        .login-right {
            padding: 65px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .welcome {
            margin-bottom: 35px;
        }

        .welcome h2 {
            color: #172554;
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper > i {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .input-wrapper input {
            width: 100%;
            height: 49px;
            padding: 0 45px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #334155;
            transition: .2s;
        }

        .input-wrapper input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,.10);
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
        }

        .login-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            margin-top: 5px;
        }

        .login-button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .error-message {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 12px 14px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .security-info {
            margin-top: 28px;
            padding: 14px;
            border-radius: 10px;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            line-height: 1.7;
            display: flex;
            gap: 10px;
        }

        .security-info i {
            color: #2563eb;
            margin-top: 2px;
        }

        .login-footer {
            margin-top: 30px;
            text-align: center;
            color: #94a3b8;
            font-size: 10px;
        }

        @media(max-width: 768px) {
            body {
                padding: 15px;
            }

            .login-container {
                grid-template-columns: 1fr;
                max-width: 440px;
                min-height: auto;
            }

            .login-left {
                padding: 30px;
            }

            .left-content {
                margin: 35px 0;
            }

            .left-content h1 {
                font-size: 27px;
            }

            .features {
                display: none;
            }

            .login-right {
                padding: 38px 28px;
            }

            .welcome h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- PANEL KIRI -->
    <div class="login-left">

        <div class="brand">
            <div class="brand-icon">
                <i class="fas fa-boxes-stacked"></i>
            </div>
            SPPG UWUNG JAYA
        </div>

        <div class="left-content">
            <span class="tagline">
                <i class="fas fa-circle-check"></i>
                INTERNAL MANAGEMENT SYSTEM
            </span>

            <h1>Satu Sistem,<br>Satu Koordinasi.</h1>

            <p>
                Kelola informasi operasional SPPG dengan lebih
                terstruktur, terintegrasi, dan mudah diakses
                oleh setiap bagian.
            </p>

            <div class="features">
                <div class="feature">
                    <i class="fas fa-users"></i>
                    <span>Pengelolaan Data Karyawan</span>
                </div>

                <div class="feature">
                    <i class="fas fa-box-open"></i>
                    <span>Monitoring Persediaan Barang</span>
                </div>

                <div class="feature">
                    <i class="fas fa-chart-line"></i>
                    <span>Informasi dan Laporan Operasional</span>
                </div>
            </div>
        </div>

        <div class="left-footer">
            © <?= date('Y'); ?> SPPG Internal Management System
        </div>

    </div>

    <!-- PANEL KANAN -->
    <div class="login-right">

        <div class="welcome">
            <h2>Selamat Datang!</h2>
            <p>
                Silakan masuk menggunakan akun yang telah
                terdaftar untuk mengakses sistem.
            </p>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="error-message">
                <i class="fas fa-circle-exclamation mr-2"></i>
                <?= html_escape($this->session->flashdata('error')); ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('auth/proses_login'); ?>" method="post">

            <div class="form-group">
                <label for="username">Username</label>

                <div class="input-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text"
                           id="username"
                           name="username"
                           placeholder="Masukkan username"
                           autocomplete="username"
                           required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Masukkan password"
                           autocomplete="current-password"
                           required>

                    <button type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Tampilkan password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="login-button">
                Masuk ke Sistem
                <i class="fas fa-arrow-right ml-2"></i>
            </button>

        </form>

        <div class="security-info">
            <i class="fas fa-shield-halved"></i>
            <span>
                Halaman ini hanya diperuntukkan bagi pengguna
                yang memiliki akun resmi SPPG Internal.
                Jaga kerahasiaan username dan password Anda.
            </span>
        </div>

        <div class="login-footer">
            SPPG Internal Uwung Jaya· Sistem Informasi Manajemen Operasional
        </div>

    </div>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const password = document.getElementById('password');
        const icon = this.querySelector('i');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
            this.setAttribute('aria-label', 'Sembunyikan password');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
            this.setAttribute('aria-label', 'Tampilkan password');
        }
    });
</script>

</body>
</html>
