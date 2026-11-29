
<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <h4 class="font-weight-bold mb-1">Detail Barang</h4>
            <p class="text-muted mb-0">
                Informasi lengkap barang yang terdaftar dalam sistem.
            </p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="font-weight-bold mb-0">
                        <i class="fas fa-box text-primary mr-2"></i>
                        Informasi Barang
                    </h5>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Kode Barang</small>
                            <h6 class="font-weight-bold">
                                <?= html_escape($barang->kode_barang); ?>
                            </h6>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Nama Barang</small>
                            <h6 class="font-weight-bold">
                                <?= html_escape($barang->nama_barang); ?>
                            </h6>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Kategori</small>
                            <h6 class="font-weight-bold">
                                <?= html_escape($barang->nama_kategori); ?>
                            </h6>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Satuan</small>
                            <h6 class="font-weight-bold">
                                <?= html_escape($barang->satuan); ?>
                            </h6>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Stok Saat Ini</small>
                            <h6 class="font-weight-bold">
                                <?= number_format($barang->stok, 2, ',', '.'); ?>
                                <?= html_escape($barang->satuan); ?>
                            </h6>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Stok Minimum</small>
                            <h6 class="font-weight-bold">
                                <?= number_format($barang->stok_minimum, 2, ',', '.'); ?>
                                <?= html_escape($barang->satuan); ?>
                            </h6>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Status Stok</small>
                            <h6>
                                <?php if ($barang->stok <= 0): ?>
                                    <span class="badge badge-danger">Habis</span>
                                <?php elseif ($barang->stok <= $barang->stok_minimum): ?>
                                    <span class="badge badge-warning">Menipis</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Aman</span>
                                <?php endif; ?>
                            </h6>
                        </div>

                    </div>

                    <hr>

                    <a href="<?= site_url('barang'); ?>"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali
                    </a>

                </div>
            </div>

        </div>
    </section>
</div>
