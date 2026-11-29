
<style>
    .dashboard-title {
        color: #172554;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .dashboard-subtitle {
        color: #64748b;
        font-size: 13px;
    }

    /* Statistik */
    .dashboard-stat {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 115px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
        transition: .2s ease;
    }

    .dashboard-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(15, 23, 42, .07);
    }

    .stat-info p {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .stat-info h3 {
        color: #172554;
        font-size: 27px;
        font-weight: 700;
        margin: 0;
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .stat-blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .stat-green {
        background: #ecfdf5;
        color: #059669;
    }

    .stat-purple {
        background: #f5f3ff;
        color: #7c3aed;
    }

    .stat-orange {
        background: #fff7ed;
        color: #ea580c;
    }

    /* Informasi sistem */
    .dashboard-card {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
        margin-bottom: 20px;
    }

    .dashboard-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .dashboard-card-header h6 {
        color: #172554;
        font-size: 14px;
        font-weight: 700;
        margin: 0;
    }

    .dashboard-card-body {
        padding: 22px 20px;
    }

    .system-heading {
        color: #172554;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .system-description {
        color: #64748b;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 20px;
    }

    .role-information {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        background: #f1f6ff;
        border: 1px solid #dbeafe;
        border-radius: 9px;
    }

    .role-information i {
        color: #2563eb;
        font-size: 18px;
    }

    .role-information span {
        color: #475569;
        font-size: 12px;
    }

    .role-information strong {
        color: #1d4ed8;
    }

    @media (max-width: 576px) {
        .dashboard-stat {
            padding: 15px;
            min-height: 100px;
        }

        .stat-info h3 {
            font-size: 23px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
        }
    }
</style>

<div class="content-wrapper">

    <!-- HEADER DASHBOARD -->
    <div class="content-header">
        <div class="container-fluid">
            <h4 class="dashboard-title">Dashboard</h4>

            <p class="dashboard-subtitle mb-0">
                Selamat datang, <?= html_escape($nama); ?>!
                Berikut ringkasan informasi SPPG.
            </p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <!-- STATISTIK -->
            <div class="row">

                <?php if ($role == 'kepala_sppg'): ?>
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="dashboard-stat">
                            <div class="stat-info">
                                <p>Karyawan Aktif</p>
                                <h3><?= $total_karyawan; ?></h3>
                            </div>
                            <div class="stat-icon stat-blue">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="col-lg-3 col-md-6 col-12">
                    <div class="dashboard-stat">
                        <div class="stat-info">
                            <p>Total Jenis Barang</p>
                            <h3><?= $total_barang; ?></h3>
                        </div>
                        <div class="stat-icon stat-purple">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                </div>

                <?php if (in_array($role, array(
                    'kepala_sppg',
                    'kepala_gudang'
                ))): ?>
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="dashboard-stat">
                            <div class="stat-info">
                                <p>Total Supplier</p>
                                <h3><?= $total_supplier; ?></h3>
                            </div>
                            <div class="stat-icon stat-green">
                                <i class="fas fa-truck"></i>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="col-lg-3 col-md-6 col-12">
                    <div class="dashboard-stat">
                        <div class="stat-info">
                            <p>Stok Menipis</p>
                            <h3><?= $stok_menipis; ?></h3>
                        </div>
                        <div class="stat-icon stat-orange">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- INFORMASI SISTEM -->
            <div class="dashboard-card">

                <div class="dashboard-card-header">
                    <h6>
                        <i class="fas fa-info-circle text-primary mr-2"></i>
                        Informasi Sistem
                    </h6>
                </div>

                <div class="dashboard-card-body">

                    <h5 class="system-heading">
                        SPPG Management System
                    </h5>

                    <p class="system-description">
                        Sistem informasi internal yang dirancang untuk
                        membantu pengelolaan data karyawan dan persediaan
                        barang SPPG secara lebih terstruktur.
                    </p>

                    <div class="role-information">
                        <i class="fas fa-user-shield"></i>

                        <span>
                            Anda sedang masuk sebagai:
                            <strong>
                                <?= ucwords(str_replace(
                                    '_', ' ', $role
                                )); ?>
                            </strong>
                        </span>
                    </div>

                </div>
            </div>

        </div>
    </section>

</div>
