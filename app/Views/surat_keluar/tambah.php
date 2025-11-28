<?= $this->extend('layouts/master') ?>

<?= $this->section('main-content') ?>
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>Tambah Surat</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url("/") ?>">
                            <svg class="stroke-icon">
                                <use href="<?= base_url() ?>/assets/svg/icon-sprite.svg#stroke-home"></use>
                            </svg></a></li>
                    <li class="breadcrumb-item">Surat</li>
                    <li class="breadcrumb-item active">Tambah Surat</li>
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
                    <h5>Tambah Surat</h5>
                </div>
                <form class="form theme-form" action="" method="post" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Pilih</label>
                                    <div class="col-sm-9">
                                        <select name="jenis_balas" id="jenis_balas" class="form-control">
                                            <option value="">-- Pilih Surat --</option>
                                            <option value="template">Template</option>
                                            <option value="manual">Manual</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card" id="form_template" style="display: none;">
                <div class="card-header">
                    <h5>Tambah Surat</h5>
                </div>
                <form class="form theme-form" action="<?= base_url('suratkeluar/simpan-draft') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Nomor Surat</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="no_surat" name="no_surat" placeholder="Nomor Surat" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Tanggal Surat</label>
                                    <div class="col-sm-9">
                                        <input class="form-control digits" type="date" id="tgl_surat" name="tgl_surat" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Lampiran</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="lampiran" name="lampiran" placeholder="Lampiran" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <small class="ml-3" style="color:red; font-size:17px;">* File lampiran opotional, diisi jika ada lampiran*</small>
                                    <label class="col-sm-3 col-form-label">File Lampiran</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="file" id="file_lampiran" name="file_lampiran">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Perihal</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="perihal" name="perihal" placeholder="Perihal" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Prioritas</label>
                                    <div class="col-sm-9">
                                        <select class="js-example-basic-single col-sm-12" id="prioritas" name="prioritas">
                                            <option value="">-- Pilih Prioritas --</option>
                                            <option value="biasa">Biasa</option>
                                            <option value="segera">Segera</option>
                                            <option value="mendesak">Mendesak</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Tujuan</label>
                                    <div class="col-sm-9">
                                        <select class="js-example-basic-single col-sm-12" id="tujuan" name="tujuan">
                                            <option value="">-- Pilih --</option>
                                            <option value="Klien MSO">Klien MSO</option>
                                            <option value="Non MSO">Non MSO</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row" style="display: none;" id="klien">
                                    <label class="col-sm-3 col-form-label">Klien</label>
                                    <div class="col-sm-9">
                                        <select class="js-example-basic-single col-sm-12" id="klien_id" name="klien_id">
                                            <option value="">-- Pilih Klien --</option>
                                            <?php foreach ($kliens as $klien): ?>
                                                <option value="<?= $klien->id_klien ?>" data-nama="<?= $klien->nama_klien ?>">
                                                    <?= $klien->no_klien . ' - ' . $klien->nama_klien ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" name="nama_klien_hidden" id="nama_klien_hidden">
                                <div class="mb-3 row" style="display: none;" id="non_klien">
                                    <label class="col-sm-3 col-form-label">Klien</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="nama_klien" name="nama_klien" placeholder="" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Tempat</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="tempat" name="tempat" placeholder="Tempat">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Penerbit</label>
                                    <div class="col-sm-9">
                                        <select class="js-example-basic-single col-sm-12" id="penerbit_id" name="penerbit_id" required>
                                            <option value="">-- Pilih Penerbit --</option>
                                            <?php foreach ($pejabats as $pejabat): ?>
                                                <option value="<?= $pejabat->id_karyawan ?>">
                                                    <?= $pejabat->nama_lengkap . ' (' . $pejabat->nama_jabatan . ')'; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <div class="col-sm-9 offset-sm-3">
                            <button class="btn btn-primary" type="submit">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- Untuk manual -->
            <div class="card" id="form_manual" style="display: none;">
                <div class="card-header">
                    <h5>Tambah Surat Manual</h5>
                </div>
                <form class="form theme-form" action="<?= base_url('suratkeluar/simpan-manual') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Tujuan</label>
                                    <div class="col-sm-9">
                                        <select class="js-example-basic-single col-sm-12" id="tujuan_manual" name="tujuan_manual">
                                            <option value="">-- Pilih --</option>
                                            <option value="Klien MSO">Klien MSO</option>
                                            <option value="Non MSO">Non MSO</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row" style="display: none;" id="klien_manual">
                                    <label class="col-sm-3 col-form-label">Klien</label>
                                    <div class="col-sm-9">
                                        <select class="js-example-basic-single col-sm-12" id="klien_id_manual" name="klien_id_manual">
                                            <option value="">-- Pilih Klien --</option>
                                            <?php foreach ($kliens as $klien): ?>
                                                <option value="<?= $klien->id_klien ?>" data-nama="<?= $klien->nama_klien ?>">
                                                    <?= $klien->no_klien . ' - ' . $klien->nama_klien ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" name="nama_klien_hidden_manual" id="nama_klien_hidden_manual">

                                <div class="mb-3 row" style="display: none;" id="non_klien_manual">
                                    <label class="col-sm-3 col-form-label">Klien</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="nama_klien_manual" name="nama_klien_manual" placeholder="" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Nomor Surat</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="no_surat_manual" name="no_surat" placeholder="Nomor Surat" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Tanggal Surat</label>
                                    <div class="col-sm-9">
                                        <input class="form-control digits" type="date" id="tgl_surat" name="tgl_surat" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Perihal</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="perihal" name="perihal" placeholder="Perihal" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Tanggal Kirim</label>
                                    <div class="col-sm-9">
                                        <input class="form-control digits" type="date" id="tgl_kirim" name="tgl_kirim" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Metode Kirim</label>
                                    <div class="col-sm-9">
                                        <select name="metode_kirim" id="metode_kirim" class="form-control">
                                            <option value="">Pilih</option>
                                            <option value="Kurir">Kurir</option>
                                            <option value="Email">Email</option>
                                            <option value="Ekspedisi & Email">Ekspedisi & Email</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">File Surat (Scan)</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="file" id="file_scan" name="file_scan">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Prioritas</label>
                                    <div class="col-sm-9">
                                        <select class="js-example-basic-single col-sm-12" id="prioritas" name="prioritas">
                                            <option value="">-- Pilih Prioritas --</option>
                                            <option value="biasa">Biasa</option>
                                            <option value="segera">Segera</option>
                                            <option value="mendesak">Mendesak</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <div class="col-sm-9 offset-sm-3">
                            <button class="btn btn-primary" type="submit">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- Untuk manual ends -->
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    document.getElementById('jenis_balas').addEventListener('change', function() {
        var selectedValue = this.value;
        var formTemplate = document.getElementById('form_template');
        var formManual = document.getElementById('form_manual');

        // Tampilkan form sesuai pilihan
        if (selectedValue === 'template') {
            formTemplate.style.display = 'block';
            formManual.style.display = 'none';
        } else if (selectedValue === 'manual') {
            formTemplate.style.display = 'none';
            formManual.style.display = 'block';
        } else {
            // Sembunyikan semua form jika tidak ada yang dipilih
            formTemplate.style.display = 'none';
            formManual.style.display = 'none';
        }
    });
</script>
<script>
    // get nama klien
    $('#klien_id').on('change', function() {
        var namaKlien = $(this).find(':selected').data('nama');
        $('#nama_klien').val(namaKlien);
    });
</script>
<script>
    // get nama klien
    $('#klien_id_manual').on('change', function() {
        var namaKlien = $(this).find(':selected').data('nama');
        $('#nama_klien_manual').val(namaKlien);
    });
</script>

<!-- generate nomor surat keluar otomatis -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nomorSuratKeluar = document.getElementById('no_surat');
        const nomorSuratKeluarManual = document.getElementById('no_surat_manual');
        // Request AJAX untuk mendapatkan nomor surat otomatis
        fetch('<?= site_url("kadiv/surat-keluar/generate-nomor-surat") ?>')
            .then(response => response.json())
            .then(data => {
                if (data.no_surat) {
                    // Isi input nomor_surat_tugas dengan nomor surat yang dihasilkan
                    nomorSuratKeluar.value = data.no_surat;
                    nomorSuratKeluarManual.value = data.no_surat;
                } else {
                    alert("Gagal mendapatkan nomor surat. Silakan coba lagi.");
                }
            })
            .catch(error => console.error('Error:', error));
    });
</script>
<script>
    $(document).ready(function() {
        $('#tujuan').on('change', function() {
            let selectedValue = $(this).val();
            let formKlien = $('#klien');
            let formNonKlien = $('#non_klien');

            if (selectedValue === 'Klien MSO') {
                formKlien.show();
                formNonKlien.hide();

                //Reset input manual (Non klien) agar tidak terkirim sampah
                $('#nama_klien').val('');

            } else if (selectedValue === 'Non MSO') {
                formKlien.hide();
                formNonKlien.show();

                //Reset pilihan dropdown klien & hidden input
                $('#klien_id').val('').trigger('change'); // trigger change penting jika pakai Select2
                $('#nama_klien_hidden').val('');

            } else {
                // Jika pilih "Pilih...", sembunyikan semua
                formKlien.hide();
                formNonKlien.hide();

                // Bersihkan semua input
                $('#nama_klien_hidden').val('');
                $('#klien_id').val('').trigger('change');
            }
        });

        // Ini berfungsi agar saat dropdown klien dipilih, namanya masuk ke input hidden
        $('#klien_id').on('change', function() {
            // Ambil data-nama dari option yang dipilih
            let namaKlien = $(this).find(':selected').data('nama');

            // Masukkan ke input hidden
            $('#nama_klien_hidden').val(namaKlien);
        });

        $('#tujuan_manual').on('change', function() {
            let selectedValue = $(this).val();
            let formKlien = $('#klien_manual');
            let formNonKlien = $('#non_klien_manual');

            if (selectedValue === 'Klien MSO') {
                formKlien.show();
                formNonKlien.hide();

                //Reset input manual (Non klien) agar tidak terkirim sampah
                $('#nama_klien_manual').val('');

            } else if (selectedValue === 'Non MSO') {
                formKlien.hide();
                formNonKlien.show();

                //Reset pilihan dropdown klien & hidden input
                $('#klien_id').val('').trigger('change'); // trigger change penting jika pakai Select2
                $('#nama_klien_hidden_manual').val('');

            } else {
                // Jika pilih "Pilih...", sembunyikan semua
                formKlien.hide();
                formNonKlien.hide();

                // Bersihkan semua input
                $('#nama_klien_hidden_manual').val('');
                $('#klien_id').val('').trigger('change');
            }
        });

        // Ini berfungsi agar saat dropdown klien dipilih, namanya masuk ke input hidden
        $('#klien_id_manual').on('change', function() {
            // Ambil data-nama dari option yang dipilih
            let namaKlien = $(this).find(':selected').data('nama');

            // Masukkan ke input hidden
            $('#nama_klien_hidden_manual').val(namaKlien);
        });


    });
</script>
<?= $this->endSection() ?>