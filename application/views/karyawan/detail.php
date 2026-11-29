
<?php $k = $detail; ?>

<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <h4 class="font-weight-bold mb-1">Detail Karyawan</h4>
            <p class="text-muted mb-0">
                Informasi lengkap karyawan SPPG.
            </p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white pt-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="font-weight-bold mb-0">
                            <i class="fas fa-user-circle text-primary mr-2"></i>
                            Informasi Karyawan
                        </h5>

                        <span class="badge <?= $k->status == 'aktif' ? 'badge-success' : 'badge-danger'; ?>">
                            <?= ucfirst(html_escape($k->status)); ?>
                        </span>
                    </div>
                </div>

                <div class="card-body">

                    <h6 class="font-weight-bold text-primary mb-3">
                        Informasi Pribadi
                    </h6>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted">NIP</small>
                            <div class="font-weight-bold">
                                <?= html_escape($k->nip); ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Nama Lengkap</small>
                            <div class="font-weight-bold">
                                <?= html_escape($k->nama); ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Jenis Kelamin</small>
                            <div class="font-weight-bold">
                                <?= $k->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Nomor HP</small>
                            <div class="font-weight-bold">
                                <?= !empty($k->no_hp) ? html_escape($k->no_hp) : '-'; ?>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <small class="text-muted">Alamat</small>
                            <div class="font-weight-bold">
                                <?= !empty($k->alamat) ? nl2br(html_escape($k->alamat)) : '-'; ?>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h6 class="font-weight-bold text-primary mb-3">
                        Informasi Pekerjaan
                    </h6>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Jabatan</small>
                            <div class="font-weight-bold">
                                <?= html_escape($k->jabatan); ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Bagian</small>
                            <div class="font-weight-bold">
                                <?= html_escape($k->bagian); ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Tanggal Masuk</small>
                            <div class="font-weight-bold">
                                <?= date('d-m-Y', strtotime($k->tanggal_masuk)); ?>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h6 class="font-weight-bold text-primary mb-3">
                        Informasi Akun Login
                    </h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Username</small>
                            <div class="font-weight-bold">
                                <?= !empty($k->username) ? html_escape($k->username) : 'Belum memiliki akun'; ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Role</small>
                            <div class="font-weight-bold">
                                <?= !empty($k->role)
                                    ? ucwords(str_replace('_', ' ', $k->role))
                                    : '-'; ?>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card-footer bg-white">
                    <a href="<?= site_url('karyawan'); ?>"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali
                    </a>
                </div>

            </div>

        </div>
    </section>
</div>
