
<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <h4 class="font-weight-bold mb-1">Edit Barang</h4>
            <p class="text-muted mb-0">
                Perbarui informasi barang yang terdaftar.
            </p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="font-weight-bold mb-0">
                        <i class="fas fa-edit text-warning mr-2"></i>
                        Form Edit Barang
                    </h5>
                </div>

                <form action="<?= site_url('barang/update/' . $barang->id_barang); ?>"
                      method="post">

                    <div class="card-body">

                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger">
                                <?= $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label>Kode Barang</label>
                            <input type="text" name="kode_barang"
                                   class="form-control" required
                                   value="<?= html_escape($barang->kode_barang); ?>">
                        </div>

                        <div class="form-group">
                            <label>Nama Barang</label>
                            <input type="text" name="nama_barang"
                                   class="form-control" required
                                   value="<?= html_escape($barang->nama_barang); ?>">
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="id_kategori" class="form-control" required>
                                <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= $kat->id_kategori; ?>"
                                        <?= $kat->id_kategori == $barang->id_kategori ? 'selected' : ''; ?>>
                                        <?= html_escape($kat->nama_kategori); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Satuan</label>
                            <input type="text" name="satuan"
                                   class="form-control" required
                                   value="<?= html_escape($barang->satuan); ?>">
                        </div>

                        <div class="form-group">
                            <label>Stok Saat Ini</label>
                            <input type="text" class="form-control"
                                   value="<?= number_format($barang->stok, 2, ',', '.'); ?> <?= html_escape($barang->satuan); ?>"
                                   readonly>
                            <small class="text-muted">
                                Stok hanya dapat berubah melalui transaksi stok.
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Stok Minimum</label>
                            <input type="number" name="stok_minimum"
                                   class="form-control" min="0" step="0.01"
                                   required
                                   value="<?= html_escape($barang->stok_minimum); ?>">
                        </div>

                    </div>

                    <div class="card-footer bg-white">
                        <a href="<?= site_url('barang'); ?>"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </section>
</div>
