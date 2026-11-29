
<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <h4 class="font-weight-bold mb-1">Tambah Karyawan</h4>
            <p class="text-muted mb-0">
                Masukkan informasi karyawan baru ke dalam sistem.
            </p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <?php if (validation_errors()): ?>
                <div class="alert alert-danger">
                    <?= validation_errors(); ?>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white pt-3">
                    <h5 class="font-weight-bold mb-0">
                        <i class="fas fa-user-plus text-primary mr-2"></i>
                        Formulir Karyawan
                    </h5>
                </div>

                <form action="<?= site_url('karyawan/simpan'); ?>" method="post">

                    <div class="card-body">

                        <h6 class="font-weight-bold text-primary mb-3">
                            Informasi Pribadi
                        </h6>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>NIP <span class="text-danger">*</span></label>
                                <input type="text" name="nip"
                                       class="form-control"
                                       value="<?= set_value('nip'); ?>"
                                       placeholder="Masukkan NIP" required>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama"
                                       class="form-control"
                                       value="<?= set_value('nama'); ?>"
                                       placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="L" <?= set_select('jenis_kelamin', 'L'); ?>>
                                        Laki-laki
                                    </option>
                                    <option value="P" <?= set_select('jenis_kelamin', 'P'); ?>>
                                        Perempuan
                                    </option>
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Nomor HP</label>
                                <input type="text" name="no_hp"
                                       class="form-control"
                                       value="<?= set_value('no_hp'); ?>"
                                       placeholder="Masukkan nomor HP">
                            </div>

                            <div class="form-group col-md-12">
                                <label>Alamat</label>
                                <textarea name="alamat" class="form-control"
                                          rows="3"
                                          placeholder="Masukkan alamat"><?= set_value('alamat'); ?></textarea>
                            </div>
                        </div>

                        <hr>

                        <h6 class="font-weight-bold text-primary mb-3">
                            Informasi Pekerjaan
                        </h6>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Jabatan <span class="text-danger">*</span></label>
                                <input type="text" name="jabatan"
                                       class="form-control"
                                       value="<?= set_value('jabatan'); ?>"
                                       placeholder="Contoh: Kepala Gudang" required>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Bagian <span class="text-danger">*</span></label>
                                <select name="bagian" class="form-control" required>
                                    <option value="">Pilih bagian</option>
                                    <?php
                                    $bagian = [
                                        'Kepala SPPG',
                                        'Keuangan',
                                        'Gizi',
                                        'Gudang',
                                        'Persiapan',
                                        'Pengolahan',
                                        'Pemorsian',
                                        'Distribusi'
                                    ];
                                    foreach ($bagian as $item):
                                    ?>
                                        <option value="<?= $item; ?>"
                                            <?= set_select('bagian', $item); ?>>
                                            <?= $item; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Tanggal Masuk <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_masuk"
                                       class="form-control"
                                       value="<?= set_value('tanggal_masuk'); ?>"
                                       required>
                            </div>
                        </div>

                        <hr>

                        <h6 class="font-weight-bold text-primary mb-3">
                            Akun Login
                        </h6>

                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="buat_akun"
                                   name="buat_akun"
                                   value="1"
                                   <?= set_checkbox('buat_akun', '1'); ?>>

                            <label class="custom-control-label" for="buat_akun">
                                Buat akun login untuk karyawan ini
                            </label>
                        </div>

                        <div id="form-akun"
                             class="border rounded p-3"
                             style="display:none;">

                            <div class="alert alert-info">
                                Akun ini akan digunakan karyawan untuk masuk
                                ke aplikasi SPPG Internal.
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Username <span class="text-danger">*</span></label>
                                    <input type="text" name="username"
                                           class="form-control"
                                           value="<?= set_value('username'); ?>"
                                           placeholder="Buat username">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Password Awal <span class="text-danger">*</span></label>
                                    <input type="password" name="password"
                                           class="form-control"
                                           placeholder="Minimal 8 karakter">
                                    <small class="text-muted">
                                        Password akan disimpan dalam bentuk terenkripsi (hash).
                                    </small>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Role Pengguna <span class="text-danger">*</span></label>
                                    <select name="role" class="form-control">
                                        <option value="">Pilih role</option>
                                        <option value="kepala_sppg"
                                            <?= set_select('role', 'kepala_sppg'); ?>>
                                            Kepala SPPG
                                        </option>
                                        <option value="akuntan"
                                            <?= set_select('role', 'akuntan'); ?>>
                                            Akuntan
                                        </option>
                                        <option value="ahli_gizi"
                                            <?= set_select('role', 'ahli_gizi'); ?>>
                                            Ahli Gizi
                                        </option>
                                        <option value="kepala_gudang"
                                            <?= set_select('role', 'kepala_gudang'); ?>>
                                            Kepala Gudang
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card-footer bg-white d-flex justify-content-between">
                        <a href="<?= site_url('karyawan'); ?>"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i>
                            Simpan Karyawan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkbox = document.getElementById('buat_akun');
    const formAkun = document.getElementById('form-akun');

    function toggleFormAkun() {
        formAkun.style.display = checkbox.checked ? 'block' : 'none';
    }

    checkbox.addEventListener('change', toggleFormAkun);
    toggleFormAkun();
});
</script>
