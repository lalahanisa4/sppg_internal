
<?php
$halaman = $this->uri->segment(1);
$role = $this->session->userdata('role');
$nama = $this->session->userdata('nama');
?>

<aside class="main-sidebar elevation-4">

    <!-- Brand -->
    <a href="<?= site_url('dashboard'); ?>" class="brand-link">
        <span class="brand-icon">
            <i class="fas fa-boxes-stacked"></i>
        </span>
        <span class="brand-text">SPPG INTERNAL</span>
    </a>

    <div class="sidebar">

        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <i class="fas fa-user-circle fa-2x text-light"></i>
            </div>
            <div class="info">
                <a href="#">
                    <?= html_escape($nama); ?>
                </a>
                <div class="text-light small">
                    <?= ucwords(str_replace('_', ' ', $role)); ?>
                </div>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview" role="menu">

                <li class="nav-header">MENU UTAMA</li>

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="<?= site_url('dashboard'); ?>"
                       class="nav-link <?= ($halaman == 'dashboard' || $halaman == '') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-chart-pie"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Manajemen -->
                <?php if ($role == 'kepala_sppg'): ?>
                    <li class="nav-header">MANAJEMEN</li>

                    <li class="nav-item">
                        <a href="<?= site_url('karyawan'); ?>"
                           class="nav-link <?= ($halaman == 'karyawan') ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Data Karyawan</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Persediaan -->
                <?php if (in_array($role, ['kepala_sppg', 'kepala_gudang'])): ?>
                    <li class="nav-header">PERSEDIAAN</li>

                    <li class="nav-item">
    <a href="<?= site_url('barang'); ?>"
       class="nav-link <?= ($halaman == 'barang') ? 'active' : ''; ?>">
        <i class="nav-icon fas fa-box"></i>
        <p>Data Barang</p>
    </a>
</li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-truck"></i>
                            <p>Data Supplier</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-arrow-right-arrow-left"></i>
                            <p>Transaksi Stok</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Informasi -->
                <?php if (in_array($role, ['kepala_sppg', 'akuntan', 'ahli_gizi', 'kepala_gudang'])): ?>
                    <li class="nav-header">INFORMASI</li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-chart-column"></i>
                            <p>Laporan</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Akun -->
                <li class="nav-header">AKUN</li>

                <li class="nav-item">
                    <a href="<?= site_url('auth/logout'); ?>" class="nav-link">
                        <i class="nav-icon fas fa-right-from-bracket"></i>
                        <p>Logout</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>
