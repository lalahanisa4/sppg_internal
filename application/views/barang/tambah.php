
<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <h4 class="font-weight-bold mb-1">Tambah Barang</h4>
            <p class="text-muted mb-0">
                Tambahkan data barang baru ke dalam sistem persediaan SPPG.
            </p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= $this->session->flashdata('error'); ?>
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

            <form action="<?= site_url('barang/simpan'); ?>" method="POST">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white">
                        <h5 class="font-weight-bold mb-0">
                            <i class="fas fa-box text-primary mr-2"></i>
                            Informasi Barang
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Kode Barang <span class="text-danger">*</span></label>
                                    <input type="text"
                                           name="kode_barang"
                                           class="form-control"
                                           placeholder="Contoh: BRG-001"
                                           value="<?= set_value('kode_barang'); ?>"
                                           required>
                                    <small class="text-muted">
                                        Kode barang harus unik.
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Barang <span class="text-danger">*</span></label>
                                    <input type="text"
                                           name="nama_barang"
                                           class="form-control"
                                           placeholder="Masukkan nama barang"
                                           value="<?= set_value('nama_barang'); ?>"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Kategori <span class="text-danger">*</span></label>
                                    <select name="id_kategori" class="form-control" required>
                                        <option value="">Pilih Kategori</option>

                                        <?php foreach ($kategori as $kat): ?>
                                            <option value="<?= $kat->id_kategori; ?>"
                                                <?= set_select('id_kategori', $kat->id_kategori); ?>>
                                                <?= html_escape($kat->nama_kategori); ?>
                                            </option>
                                        <?php endforeach; ?>

                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Satuan <span class="text-danger">*</span></label>
                                    <select name="satuan" class="form-control" required>
                                        <option value="">Pilih Satuan</option>

                                        <?php
                                        $satuan = [
                                            'kg',
                                            'gram',
                                            'liter',
                                            'ml',
                                            'pcs',
                                            'pack',
                                            'dus',
                                            'botol',
                                            'karung',
                                            'ikat'
                                        ];
                                        ?>

                                        <?php foreach ($satuan as $s): ?>
                                            <option value="<?= $s; ?>"
                                                <?= set_select('satuan', $s); ?>>
                                                <?= strtoupper($s); ?>
                                            </option>
                                        <?php endforeach; ?>

                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Stok Minimum <span class="text-danger">*</span></label>
                                    <input type="number"
                                           name="stok_minimum"
                                           class="form-control"
                                           placeholder="Contoh: 10"
                                           min="0"
                                           step="0.01"
                                           value="<?= set_value('stok_minimum', '0'); ?>"
                                           required>
                                    <small class="text-muted">
                                        Batas minimum persediaan barang.
                                    </small>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card-footer bg-white d-flex justify-content-between">
                        <a href="<?= site_url('barang'); ?>"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i>
                            Simpan Barang
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </section>
</div>
