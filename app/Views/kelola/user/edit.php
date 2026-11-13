<?= $this->extend('layouts/master') ?>

<?= $this->section('main-content') ?>
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>Edit User</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url("/") ?>">
                            <svg class="stroke-icon">
                                <use href="<?= base_url() ?>/assets/svg/icon-sprite.svg#stroke-home"></use>
                            </svg></a></li>
                    <li class="breadcrumb-item">Kelola</li>
                    <li class="breadcrumb-item active">Tambah User</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <?php if (session()->getFlashdata('swal_success')) : ?>
                <meta name="swal-success" content="<?= session()->getFlashdata('swal_success') ?>">
            <?php endif; ?>

            <?php if (session()->getFlashdata('swal_error')) : ?>
                <meta name="swal-error" content="<?= session()->getFlashdata('swal_error') ?>">
            <?php endif; ?>

            <?php if (session()->getFlashdata('validation_errors')) : ?>
                <meta name="swal-validation-errors" content='<?= json_encode(session()->getFlashdata('validation_errors')) ?>'>
            <?php endif; ?>

            <!-- Untuk pesan error -->
            <?php if (session()->getFlashdata('alert')): ?>
                <div class="error" data-error="<?= session()->getFlashdata('alert') ?>"></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h5>Edit User</h5>
                </div>
                <?php foreach ($users as $user) : ?>
                    <form class="form theme-form" action="/kelola/user/update/<?= $user->id_user ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field(); ?>
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Username</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" id="username" name="username" placeholder="Username" value="<?= $user->username ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <small class="ml-3" style="color:red; font-size:12px;">* Kosongkan password jika tidak ingin merubah *</small>
                                        <label class="col-sm-3 col-form-label">Password</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="password" id="password" name="password" placeholder="Password">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Nama User</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" id="nama_user" name="nama_user" placeholder="Nama User" value="<?= $user->nama_user ?>">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Email</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" id="email" name="email" placeholder="Email" value="<?= $user->email ?>">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">No HP</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="number" id="no_hp" name="no_hp" value="<?= $user->no_hp ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Role</label>
                                        <div class="col-sm-9">
                                            <select class="js-example-basic-single col-sm-12" id="role" name="role" required>
                                                <option value="">-- Pilih Role --</option>
                                                <?php foreach ($roles as $role): ?>
                                                    <option value="<?= $role->nama_role ?>" <?= ($user->role == $role->nama_role) ? 'selected' : '' ?>>
                                                        <?= $role->nama_role ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row" id="klien" style="display: none;">
                                        <label class="col-sm-3 col-form-label">Klien</label>
                                        <div class="col-sm-9">
                                            <select class="js-example-basic-single col-sm-12" id="klien_id" name="klien_id">
                                                <option value="">-- Pilih Klien --</option>
                                                <?php foreach ($kliens as $klien): ?>
                                                    <option value="<?= $klien->id_klien ?>" <?= ($user->klien_id == $klien->id_klien) ? 'selected' : '' ?>>
                                                        <?= $klien->no_klien . ' - ' . $klien->nama_klien ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row" id="jabatan_klien" style="display: none;">
                                        <label class="col-sm-3 col-form-label">Jabatan</label>
                                        <div class="col-sm-9">
                                            <select class="js-example-basic-single col-sm-12" id="jabatan" name="jabatan">
                                                <option value="">-- Pilih Jabatan --</option>
                                                <option value="dirut" <?= ($user->jabatan == 'dirut') ? 'selected' : '' ?>>Dirut</option>
                                                <option value="pic" <?= ($user->jabatan == 'pic') ? 'selected' : '' ?>>PIC</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-3 row" id="perusahaan" style="display: none;">
                                        <label class="col-sm-3 col-form-label">Perusahaan</label>
                                            <div class="col-sm-9">
                                                <select class="js-example-basic-single col-sm-12" id="perusahaan_id" name="perusahaan_id">
                                                    <option value="">-- Pilih Perusahaan --</option>
                                                    <?php foreach ($perusahaans as $perusahaan): ?>
                                                        <option value="<?= $perusahaan->id_perusahaan ?>" <?= ($user->perusahaan_id == $perusahaan->id_perusahaan) ? 'selected' : '' ?>><?= $perusahaan->nama_perusahaan ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                    </div>

                                    <div class="mb-3 row" id="divisi" style="display: none;">
                                        <label class="col-sm-3 col-form-label">Divisi</label>
                                            <div class="col-sm-9">
                                                <select class="js-example-basic-single col-sm-12" id="divisi_id" name="divisi_id" required>
                                                    <option value="">-- Pilih Divisi --</option>
                                                    <?php foreach ($divisi as $div): ?>
                                                        <option value="<?= $div->id ?>" <?= ($user->divisi_id == $div->id) ? 'selected' : '' ?>><?= $div->nama_divisi ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                    </div>

                                    <div class="mb-3 row" id="sub_divisi" style="display: none;">
                                        <label class="col-sm-3 col-form-label">Sub Divisi</label>
                                            <div class="col-sm-9">
                                                <select class="js-example-basic-single col-sm-12" id="sub_divisi_id" name="sub_divisi_id">
                                                    <option value="">-- Pilih Sub Divisi --</option>
                                                    <?php foreach ($subdivisi as $div): ?>
                                                        <option value="<?= $div->id ?>" <?= ($user->sub_divisi_id == $div->id) ? 'selected' : '' ?>><?= $div->nama_sub_divisi ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Tanggal Registrasi</label>
                                        <div class="col-sm-9">
                                            <input class="form-control digits" type="date" id="tgl_register" name="tgl_register" value="<?= $user->tgl_register ?>">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Foto</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="file" id="foto" name="foto">
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Current Foto</label>
                                        <div class="col-sm-9">
                                            <div>
                                                <?php if (!empty($user->foto)): ?>
                                                    <img src="<?= base_url('img/foto_user/' . $user->foto); ?>" alt="User Photo" width="100%">
                                                <?php else: ?>
                                                    <p>Tidak ada foto yang diunggah.</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Time</label>
                                    <div class="col-sm-9">
                                        <input class="form-control digits" type="time" value="21:45:00">
                                    </div>
                                </div> -->
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <div class="col-sm-9 offset-sm-3">
                                <button class="btn btn-primary" type="submit">Submit</button>
                                <!-- <input class="btn btn-light" type="reset" value="Cancel"> -->
                            </div>
                        </div>
                    </form>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    $(document).ready(function() {
        function toggleRoleField() {
            var roleVal = $('#role').val().toLowerCase();
            
            if (roleVal === 'klien') {
                $('#klien').show();
                $('#klien_id').prop('required', true);

                $('#jabatan_klien').show();
                $('#jabatan').prop('required', true);
            } else {
                $('#klien').hide();
                $('#klien_id').val('').trigger('change').prop('required', false);

                $('#jabatan_klien').hide();
                $('#jabatan').val('').trigger('change').prop('required', false);
            }

            // Tampilkan atau sembunyikan divisi dan sub divisi berdasarkan role
            if (roleVal === 'kadiv' || roleVal === 'sekretaris') {
                // Munculkan divisi saja
                $('#divisi').show();
                $('#divisi_id').prop('required', true);

                // Sembunyikan sub divisi
                $('#sub_divisi').hide();
                $('#sub_divisi_id').val('').trigger('change').prop('required', false);

            } else if (roleVal === 'kasubdiv' || roleVal === 'staf') {
                // Munculkan divisi dan sub divisi
                $('#divisi').show();
                $('#divisi_id').prop('required', true);

                $('#sub_divisi').show();
                $('#sub_divisi_id').prop('required', true);

            } else {
                // Sembunyikan keduanya untuk role lain
                $('#divisi').hide();
                $('#divisi_id').val('').trigger('change').prop('required', false);

                $('#sub_divisi').hide();
                $('#sub_divisi_id').val('').trigger('change').prop('required', false);
            }

            // tampilkan perusahaan selain role superadmin dan klien
            if (roleVal === 'superadmin' || roleVal === 'klien') {
                $('#perusahaan').hide();
                $('#perusahaan_id').val('').trigger('change').prop('required', false);
            } else {
                $('#perusahaan').show();
                $('#perusahaan_id').prop('required', true);
            }
        }

        // Jalankan saat halaman pertama kali dimuat (untuk membaca role user yang sedang diedit)
        toggleRoleField();

        // Jalankan setiap kali dropdown role diubah
        $('#role').on('change', toggleRoleField);
    });
</script>

<?= $this->endSection() ?>