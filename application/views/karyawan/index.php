
<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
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
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="font-weight-bold mb-1">Data Karyawan</h4>
                    <p class="text-muted mb-0">
                        Kelola informasi seluruh karyawan SPPG.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <!-- Ringkasan -->
            <div class="row">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="mr-3 bg-primary-light rounded p-3">
                                    <i class="fas fa-users text-primary fa-lg"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-1">
                                        Total Karyawan
                                    </p>
                                    <h3 class="font-weight-bold mb-0">
                                        <?= $total_karyawan; ?>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Karyawan -->
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0 pt-3">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h5 class="font-weight-bold mb-1">
                <i class="fas fa-address-book text-primary mr-2"></i>
                Daftar Karyawan
            </h5>
            <small class="text-muted">
                Informasi karyawan yang terdaftar dalam sistem.
            </small>
        </div>

        <a href="<?= site_url('karyawan/tambah'); ?>"
           class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i>
            Tambah Karyawan
        </a>
    </div>
</div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th>No.</th>
                                    <th>NIP</th>
                                    <th>Nama Karyawan</th>
                                    <th>Jabatan</th>
                                    <th>Bagian</th>
                                    <th>No. HP</th>
                                    <th>Akun Login</th>
                                    <th>Status</th>
                                    <th style="text-align: center !important;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($karyawan)): ?>

                                    <?php $no = 1; ?>
                                    <?php foreach ($karyawan as $row): ?>

                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= html_escape($row->nip); ?>
                                            </td>

                                            <td>
                                                <span class="font-weight-bold">
                                                    <?= html_escape($row->nama); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= html_escape($row->jabatan); ?>
                                            </td>

                                            <td>
                                                <?= html_escape($row->bagian); ?>
                                            </td>

                                            <td>
                                                <?= html_escape($row->no_hp); ?>
                                            </td>

                                            <td>
                                                <?php if (!empty($row->username)): ?>
                                                    <span class="badge badge-success">
                                                        Memiliki Akun
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">
                                                        Belum Ada
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            
                                            <td>
                                                <?php if ($row->status == 'aktif'): ?>
                                                    <span class="badge badge-success">
                                                        Aktif
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">
                                                        Nonaktif
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                           <td class="text-center">
    <div class="d-flex justify-content-center align-items-center" style="gap: 6px;">

        <!-- Detail -->
        <a href="<?= site_url('karyawan/detail/' . $row->id_karyawan); ?>"
           class="btn btn-sm btn-outline-primary">
            <i class="fas fa-eye mr-1"></i> Detail
        </a>

        <!-- Edit -->
        <a href="<?= site_url('karyawan/edit/' . $row->id_karyawan); ?>"
           class="btn btn-sm btn-outline-warning">
            <i class="fas fa-edit mr-1"></i> Edit
        </a>

        <!-- Aktifkan / Nonaktifkan -->
        <?php if ($row->status == 'aktif'): ?>

            <a href="<?= site_url('karyawan/nonaktifkan/' . $row->id_karyawan); ?>"
               class="btn btn-sm btn-outline-danger"
               onclick="return confirm('Yakin ingin menonaktifkan karyawan ini?')">
                <i class="fas fa-user-slash mr-1"></i> Nonaktifkan
            </a>

        <?php else: ?>

            <a href="<?= site_url('karyawan/aktifkan/' . $row->id_karyawan); ?>"
               class="btn btn-sm btn-outline-success"
               onclick="return confirm('Aktifkan kembali karyawan ini?')">
                <i class="fas fa-user-check mr-1"></i> Aktifkan
            </a>

        <?php endif; ?>

    </div>
</td>
                                

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <p class="text-muted mb-0">
                                                Belum ada data karyawan.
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
