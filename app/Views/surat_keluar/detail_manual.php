<?= $this->extend('layouts/master') ?>

<?= $this->section('main-content') ?>
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>Detail Surat</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url("/") ?>">
                            <svg class="stroke-icon">
                                <use href="<?= base_url() ?>/assets/svg/icon-sprite.svg#stroke-home"></use>
                            </svg></a></li>
                    <li class="breadcrumb-item">Surat</li>
                    <li class="breadcrumb-item active">Detail Surat</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Detail Surat</h5>
                </div>
                <?php foreach ($suratkeluars as $suratkeluars) : ?>
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <table class="table table-bordered table-striped table hover">
                                    <tr>
                                        <td><strong>Balasan Dari</strong></td>
                                        <td>
                                            <?php if ($suratkeluars->nomor_surat_masuk == null) : ?>
                                                Surat Baru
                                            <?php else : ?> <?= $suratkeluars->nomor_surat_masuk; ?>
                                            <?php endif; ?> </td>
                                    </tr>
                                    <tr>
                                        <td><strong>No Surat</strong></td>
                                        <td> <?= $suratkeluars->no_surat; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal Surat</strong></td>
                                        <td> <?= tanggal_indo($suratkeluars->tgl_surat); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Perihal</strong></td>
                                        <td> <?= $suratkeluars->perihal; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kepada</strong></td>
                                        <td> <?= $suratkeluars->nama_klien; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal Kirim</strong></td>
                                        <td> <?= tanggal_indo($suratkeluars->tgl_kirim); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Metode Kirim</strong></td>
                                        <td> <?= $suratkeluars->metode_kirim; ?></td>
                                    </tr>
                                    <!-- <tr>
                                        <td><strong>Status</strong></td>
                                        <td>
                                            <?php if ($suratkeluars->progres == 'Finish') : ?>
                                                <span class="badge badge-success">Finish</span>
                                            <?php else : ?>
                                                <span class="badge badge-warning"><?= $suratkeluars->progres; ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr> -->
                                </table>
                                <hr>
                                <div class="col-12">
                                    <label><b>Preview Dokumen (PDF)</b></label>
                                    <div class="mb-2">
                                        <!-- <a href="<?= base_url('file/surat_keluar/manual/' . $suratkeluars->file_scan) ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                                            Buka di Tab Baru
                                        </a> -->
                                        <!-- <a href="<?= base_url('file/surat_keluar/manual/' . $suratkeluars->file_scan) ?>" class="btn btn-sm btn-outline-success" download>
                                            Download PDF -->
                                        </a>
                                    </div>
                                    <iframe src="<?= base_url('file/surat_keluar/manual/' . $suratkeluars->file_scan) ?>" width="100%" height="700px" style="border: 1px solid #ccc;"></iframe>
                                </div>

                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <!-- <div class="card-footer text-end">
                        <div class="col-sm-9 offset-sm-3">
                            <button class="btn btn-primary" type="submit">Submit</button>
                        </div>
                    </div> -->
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<?= $this->endSection() ?>