
<?php
$role = $this->session->userdata('role');
$nama = $this->session->userdata('nama');
?>

<aside class="main-sidebar elevation-4">

    <a href="<?= site_url('dashboard'); ?>"
       class="brand-link text-center">

        <span class="brand-text">
            <i class="fas fa-boxes mr-2"></i>
            SPPG MANAGEMENT
        </span>

    </a>

    <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="image">
                <i class="fas fa-user-circle fa-2x text-white"></i>
            </div>

            <div class="info">
                <a href="#" class="d-block">
                    <?= html_escape($nama); ?>
                </a>

                <small class="text-light">
                    <?= ucwords(str_replace(
                        '_', ' ', $role
                    )); ?>
                </small>
            </div>

        </div>

        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu">

                <li class="nav-item">
                    <a href="<?= site_url('dashboard'); ?>"
                       class="nav-link active">

                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>

                    </a>
                </li>

                <?php if ($role == 'kepala_sppg'): ?>

                    <li class="nav-header">MANAJEMEN</li>

                    <li class="nav-item">
                        <a href="<?= site_url('karyawan'); ?>"
                           class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Data Karyawan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= site_url('users'); ?>"
                           class="nav-link">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>Manajemen Akun</p>
                        </a>
                    </li>

                <?php endif; ?>

                <li class="nav-header">PERSEDIAAN</li>

                <li class="nav-item">
                    <a href="<?= site_url('barang'); ?>"
                       class="nav-link">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Data Barang</p>
                    </a>
                </li>

                <?php if (in_array($role, array(
                    'kepala_sppg',
                    'kepala_gudang'
                ))): ?>

                    <li class="nav-item">
                        <a href="<?= site_url('barang_masuk'); ?>"
                           class="nav-link">
                            <i class="nav-icon fas fa-arrow-down"></i>
                            <p>Barang Masuk</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= site_url('barang_keluar'); ?>"
                           class="nav-link">
                            <i class="nav-icon fas fa-arrow-up"></i>
                            <p>Barang Keluar</p>
                        </a>
                    </li>

                <?php endif; ?>

                <?php if (in_array($role, array(
                    'kepala_sppg',
                    'akuntan',
                    'kepala_gudang'
                ))): ?>

                    <li class="nav-item">
                        <a href="<?= site_url('supplier'); ?>"
                           class="nav-link">
                            <i class="nav-icon fas fa-truck"></i>
                            <p>Data Supplier</p>
                        </a>
                    </li>

                <?php endif; ?>

                <?php if (in_array($role, array(
                    'kepala_sppg',
                    'akuntan',
                    'kepala_gudang'
                ))): ?>

                    <li class="nav-item">
                        <a href="<?= site_url('laporan'); ?>"
                           class="nav-link">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>Laporan Persediaan</p>
                        </a>
                    </li>

                <?php endif; ?>

                <li class="nav-header">AKUN</li>

                <li class="nav-item">
                    <a href="<?= site_url('logout'); ?>"
                       class="nav-link"
                       onclick="return confirm('Yakin ingin keluar?')">

                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>

                    </a>
                </li>

            </ul>

        </nav>

    </div>

</aside>
