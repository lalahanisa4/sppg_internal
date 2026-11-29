
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPPG Internal</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
            color: #26334d;
            font-size: 14px;
        }

        .main-sidebar {
            background: #172554 !important;
            box-shadow: 4px 0 20px rgba(15, 23, 42, .08);
        }

        .brand-link {
            border-bottom: 1px solid rgba(255,255,255,.1) !important;
            padding: 20px 18px;
        }

        .brand-text {
            color: #fff !important;
            font-weight: 700 !important;
            letter-spacing: .3px;
        }

        .brand-icon {
            background: #3b82f6;
            color: white;
            padding: 9px;
            border-radius: 10px;
            margin-right: 8px;
        }

        .main-header {
            border-bottom: 0;
            background: #fff;
            box-shadow: 0 2px 12px rgba(15,23,42,.04);
        }

        .content-wrapper {
            background: #f5f7fb;
        }

        .content-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: #172554;
        }

        .nav-sidebar .nav-link {
            color: #cbd5e1 !important;
            border-radius: 8px;
            margin: 3px 10px;
            padding: 11px 13px;
        }

        .nav-sidebar .nav-link.active {
            background: #3b82f6 !important;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(59,130,246,.25);
        }

        .nav-sidebar .nav-link:hover {
            background: rgba(255,255,255,.1);
            color: #fff !important;
        }

        .nav-sidebar .nav-icon {
            font-size: 15px !important;
            margin-right: 5px;
        }

        .nav-header {
            color: #8293b5 !important;
            font-size: 10px !important;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 18px 20px 8px !important;
        }

        .user-panel {
            border-bottom: 1px solid rgba(255,255,255,.1) !important;
        }

        .user-panel .info a {
            color: #fff !important;
            font-weight: 600;
        }

        .card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(15,23,42,.04);
        }

        .btn {
            border-radius: 8px;
            font-weight: 600;
        }

        .main-footer {
            background: #fff;
            border-top: 1px solid #edf0f5;
            color: #8490a5;
            font-size: 12px;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item mr-3">
                <span class="text-muted small">
                    <i class="far fa-calendar-alt mr-1"></i>
                    <?= date('d M Y'); ?>
                </span>
            </li>
            <li class="nav-item">
                <span class="nav-link text-dark">
                    <i class="fas fa-user-circle mr-1 text-primary"></i>
                    <?= $this->session->userdata('nama'); ?>
                </span>
            </li>
        </ul>
    </nav>
    <!-- End Navbar -->
</div>
</body>
</html>
