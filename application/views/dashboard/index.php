
<div class="content-wrapper">

    <div class="content-header">

        <div class="container-fluid">

            <h4 class="font-weight-bold">
                Dashboard
            </h4>

            <p class="text-muted">
                Selamat datang,
                <?= html_escape($nama); ?>!
                Berikut ringkasan informasi SPPG.
            </p>

        </div>

    </div>

    <section class="content">

        <div class="container-fluid">

            <div class="row">

                <?php if ($role == 'kepala_sppg'): ?>

                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-info">

                            <div class="inner">

                                <h3><?= $total_karyawan; ?></h3>

                                <p>Karyawan Aktif</p>

                            </div>

                            <div class="icon">
                                <i class="fas fa-users"></i>
                            </div>

                        </div>

                    </div>

                <?php endif; ?>

                <div class="col-lg-3 col-6">

                    <div class="small-box bg-primary">

                        <div class="inner">

                            <h3><?= $total_barang; ?></h3>

                            <p>Total Jenis Barang</p>

                        </div>

                        <div class="icon">
                            <i class="fas fa-boxes"></i>
                        </div>

                    </div>

                </div>

                <?php if (in_array($role, array(
                    'kepala_sppg',
                    'kepala_gudang'
                ))): ?>

                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-success">

                            <div class="inner">

                                <h3><?= $total_supplier; ?></h3>

                                <p>Total Supplier</p>

                            </div>

                            <div class="icon">
                                <i class="fas fa-truck"></i>
                            </div>

                        </div>

                    </div>

                <?php endif; ?>

                <div class="col-lg-3 col-6">

                    <div class="small-box bg-warning">

                        <div class="inner">

                            <h3><?= $stok_menipis; ?></h3>

                            <p>Stok Menipis</p>

                        </div>

                        <div class="icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>

                    </div>

                </div>

            </div>

            <div class="card">

                <div class="card-header">

                    <h3 class="card-title font-weight-bold">
                        Informasi Sistem
                    </h3>

                </div>

                <div class="card-body">

                    <h5>
                        SPPG Management System
                    </h5>

                    <p class="text-muted">
                        Sistem informasi internal untuk
                        membantu pengelolaan data karyawan
                        dan persediaan barang SPPG.
                    </p>

                    <div class="alert alert-info">

                        Anda login sebagai:

                        <strong>
                            <?= ucwords(str_replace(
                                '_', ' ', $role
                            )); ?>
                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>
