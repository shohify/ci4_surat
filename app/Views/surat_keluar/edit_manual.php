<?= $this->extend('layouts/master') ?>

<?= $this->section('main-content') ?>
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>Edit Surat</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url("/") ?>">
                            <svg class="stroke-icon">
                                <use href="<?= base_url() ?>/assets/svg/icon-sprite.svg#stroke-home"></use>
                            </svg></a></li>
                    <li class="breadcrumb-item">Surat</li>
                    <li class="breadcrumb-item active">Edit Surat</li>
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
                    <h5>Edit Surat</h5>
                </div>
                <?php foreach ($suratkeluars as $surat) : ?>
                    <form class="form theme-form" action="<?= base_url('suratkeluar/update-manual/' . $surat->id_surat_keluar . '/') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field(); ?>
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Klien</label>
                                        <div class="col-sm-9">
                                            <select class="js-example-basic-single col-sm-12" id="klien_id" name="klien_id">
                                                <option value="">-- Pilih Klien --</option>
                                                <?php foreach ($kliens as $klien): ?>
                                                    <option value="<?= $klien->id_klien ?>" <?= ($klien->id_klien == $surat->klien_id) ? 'selected' : '' ?> data-nama="<?= $klien->nama_klien ?>">
                                                        <?= $klien->no_klien . ' - ' . $klien->nama_klien ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <input type="hidden" name="nama_klien" id="nama_klien" value="<?= $surat->nama_klien ?>">
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Nomor Surat</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" id="no_surat" name="no_surat" placeholder="Nomor Surat" value="<?= $surat->no_surat ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Tanggal Surat</label>
                                        <div class="col-sm-9">
                                            <input class="form-control digits" type="date" id="tgl_surat" name="tgl_surat" value="<?= $surat->tgl_surat ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Perihal</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" id="perihal" name="perihal" placeholder="Perihal" value="<?= $surat->perihal ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Tanggal Kirim</label>
                                        <div class="col-sm-9">
                                            <input class="form-control digits" type="date" id="tgl_kirim" name="tgl_kirim" value="<?= $surat->tgl_kirim ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Metode Kirim</label>
                                        <div class="col-sm-9">
                                            <select name="metode_kirim" id="metode_kirim" class="form-control">
                                                <option value="">Pilih</option>
                                                <option value="Kurir" <?= ($surat->metode_kirim == 'Kurir') ? 'selected' : '' ?>>Kurir</option>
                                                <option value="Email" <?= ($surat->metode_kirim == 'Email') ? 'selected' : '' ?>>Email</option>
                                                <option value="Ekspedisi & Email" <?= ($surat->metode_kirim == 'Ekspedisi & Email') ? 'selected' : '' ?>>Ekspedisi & Email</option>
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
                                                <option value="biasa" <?= ($surat->prioritas == 'biasa') ? 'selected' : '' ?>>Biasa</option>
                                                <option value="segera" <?= ($surat->prioritas == 'segera') ? 'selected' : '' ?>>Segera</option>
                                                <option value="mendesak" <?= ($surat->prioritas == 'mendesak') ? 'selected' : '' ?>>Mendesak</option>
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
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    // get nama klien
    $('#klien_id').on('change', function() {
        var namaKlien = $(this).find(':selected').data('nama');
        $('#nama_klien').val(namaKlien);
    });
</script>

<?= $this->endSection() ?>