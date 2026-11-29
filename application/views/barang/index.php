
<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <h4 class="font-weight-bold mb-1">Data Barang</h4>
            <p class="text-muted mb-0">
                Kelola informasi dan persediaan barang SPPG.
            </p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <!-- Notifikasi -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= $this->session->flashdata('success'); ?>
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= $this->session->flashdata('error'); ?>
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <!-- Ringkasan -->
            <div class="row">

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="mr-3 bg-primary-light rounded p-3">
                                    <i class="fas fa-boxes text-primary fa-lg"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-1">Total Jenis Barang</p>
                                    <h3 class="font-weight-bold mb-0">
                                        <?= $total_barang; ?>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="mr-3 bg-warning-light rounded p-3">
                                    <i class="fas fa-exclamation-triangle text-warning fa-lg"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-1">Stok Menipis / Habis</p>
                                    <h3 class="font-weight-bold mb-0">
                                        <?= $stok_menipis; ?>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="mr-3 bg-success-light rounded p-3">
                                    <i class="fas fa-check-circle text-success fa-lg"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-1">Stok Aman</p>
                                    <h3 class="font-weight-bold mb-0">
                                        <?= $total_barang - $stok_menipis; ?>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tabel Barang -->
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0 pt-3">
                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h5 class="font-weight-bold mb-1">
                                <i class="fas fa-box text-primary mr-2"></i>
                                Daftar Barang
                            </h5>
                            <small class="text-muted">
                                Informasi barang dan jumlah persediaan.
                            </small>
                        </div>

                        <a href="<?= site_url('barang/tambah'); ?>"
                           class="btn btn-primary">
                            <i class="fas fa-plus mr-1"></i>
                            Tambah Barang
                        </a>

                    </div>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover">

                            <thead class="bg-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Satuan</th>
                                    <th>Stok Saat Ini</th>
                                    <th>Stok Minimum</th>
                                    <th>Status Stok</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (!empty($barang)): ?>

                                    <?php $no = 1; ?>
                                    <?php foreach ($barang as $row): ?>

                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <span class="font-weight-bold">
                                                    <?= html_escape($row->kode_barang); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= html_escape($row->nama_barang); ?>
                                            </td>

                                            <td>
                                                <?= html_escape($row->nama_kategori); ?>
                                            </td>

                                            <td>
                                                <?= html_escape($row->satuan); ?>
                                            </td>

                                            <td>
                                                <?= number_format((float) $row->stok, 2, ',', '.'); ?>
                                            </td>

                                            <td>
                                                <?= number_format((float) $row->stok_minimum, 2, ',', '.'); ?>
                                            </td>

                                            <td>
                                                <?php if ($row->stok <= 0): ?>
                                                    <span class="badge badge-danger">
                                                        Habis
                                                    </span>
                                                <?php elseif ($row->stok <= $row->stok_minimum): ?>
                                                    <span class="badge badge-warning">
                                                        Menipis
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-success">
                                                        Aman
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <td class="text-center">
    <div class="d-flex justify-content-center align-items-center" style="gap: 6px;">

        <a href="<?= site_url('barang/detail/' . $row->id_barang); ?>"
           class="btn btn-sm btn-outline-primary">
            <i class="fas fa-eye mr-1"></i> Detail
        </a>
<a href="<?= site_url('barang/edit/' . $row->id_barang); ?>"
   class="btn btn-sm btn-outline-warning">
    <i class="fas fa-edit mr-1"></i> Edit
</a>
    </div>
</td>
                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                            <p class="text-muted mb-0">
                                                Belum ada data barang.
                                            </p>
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>

<style>
    .bg-primary-light {
        background-color: #eff6ff;
    }

    .bg-warning-light {
        background-color: #fffbeb;
    }

    .bg-success-light {
        background-color: #f0fdf4;
    }

    .table thead th {
        border-top: none;
        border-bottom: 1px solid #e9ecef;
        color: #64748b;
        font-size: 13px;
        white-space: nowrap;
    }

    .table tbody td {
        vertical-align: middle;
        font-size: 13px;
    }

    .table-hover tbody tr:hover {
        background-color: #f8fafc;
    }
</style>
