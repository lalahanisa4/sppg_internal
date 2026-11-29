
<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <h4 class="font-weight-bold mb-1">Edit Karyawan</h4>
            <p class="text-muted mb-0">
                Perbarui informasi data karyawan SPPG.
            </p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php $k = $karyawan; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

            <form action="<?= site_url('karyawan/update/' . $k->id_karyawan); ?>"
                  method="POST">

                <!-- Data Pribadi -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="font-weight-bold mb-0">
                            <i class="fas fa-user text-primary mr-2"></i>
                            Data Pribadi
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>NIP</label>
                                    <input type="text" name="nip"
                                           class="form-control"
                                           value="<?= html_escape(set_value('nip', $k->nip)); ?>"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="nama"
                                           class="form-control"
                                           value="<?= html_escape(set_value('nama', $k->nama)); ?>"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-control" required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L" <?= set_select('jenis_kelamin', 'L', $k->jenis_kelamin == 'L'); ?>>Laki-laki</option>
                                        <option value="P" <?= set_select('jenis_kelamin', 'P', $k->jenis_kelamin == 'P'); ?>>Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>No. HP</label>
                                    <input type="text" name="no_hp"
                                           class="form-control"
                                           value="<?= html_escape(set_value('no_hp', $k->no_hp)); ?>">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea name="alamat" class="form-control"
                                              rows="3"><?= html_escape(set_value('alamat', $k->alamat)); ?></textarea>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Data Pekerjaan -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="font-weight-bold mb-0">
                            <i class="fas fa-briefcase text-primary mr-2"></i>
                            Data Pekerjaan
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Jabatan</label>
                                    <input type="text" name="jabatan"
                                           class="form-control"
                                           value="<?= html_escape(set_value('jabatan', $k->jabatan)); ?>"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Bagian</label>
                                    <select name="bagian" class="form-control" required>
                                        <option value="">Pilih Bagian</option>
                                        <?php
                                        $bagian_list = [
                                            'Kepala SPPG',
                                            'Keuangan',
                                            'Gizi',
                                            'Gudang',
                                            'Persiapan',
                                            'Pengolahan',
                                            'Pemorsian',
                                            'Distribusi'
                                        ];
                                        ?>
                                        <?php foreach ($bagian_list as $bagian): ?>
                                            <option value="<?= $bagian; ?>"
                                                <?= set_select('bagian', $bagian, $k->bagian == $bagian); ?>>
                                                <?= $bagian; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Masuk</label>
                                    <input type="date" name="tanggal_masuk"
                                           class="form-control"
                                           value="<?= html_escape(set_value('tanggal_masuk', $k->tanggal_masuk)); ?>"
                                           required>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Akun Login -->
                <?php if (!empty($k->id_user)): ?>
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="font-weight-bold mb-0">
                                <i class="fas fa-lock text-primary mr-2"></i>
                                Pengaturan Akun Login
                            </h5>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Username</label>
                                        <input type="text" name="username"
                                               class="form-control"
                                               value="<?= html_escape(set_value('username', $k->username)); ?>"
                                               required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Role / Hak Akses</label>
                                        <select name="role" class="form-control" required>
                                            <?php
                                            $roles = [
                                                'kepala_sppg' => 'Kepala SPPG',
                                                'akuntan' => 'Akuntan',
                                                'ahli_gizi' => 'Ahli Gizi',
                                                'kepala_gudang' => 'Kepala Gudang'
                                            ];
                                            ?>
                                            <?php foreach ($roles as $value => $label): ?>
                                                <option value="<?= $value; ?>"
                                                    <?= set_select('role', $value, $k->role == $value); ?>>
                                                    <?= $label; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Password Baru</label>
                                        <input type="password" name="password"
                                               class="form-control"
                                               placeholder="Kosongkan jika tidak diubah">
                                        <small class="text-muted">
                                            Minimal 8 karakter jika ingin mengganti password.
                                        </small>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Tombol -->
                <div class="mb-4 d-flex justify-content-end">
                    <a href="<?= site_url('karyawan'); ?>"
                       class="btn btn-secondary mr-2">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </section>
</div>
