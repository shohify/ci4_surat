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
                <?php foreach ($suratmasuks as $suratmasuk): ?>
                    <form class="form theme-form" action="/suratmasuk/update/<?= $suratmasuk->id_surat_masuk ?>" method="post" enctype="multipart/form-data">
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
                                                    <option value="<?= $klien->id_klien ?>" <?= ($suratmasuk->klien_id == $klien->id_klien) ? 'selected' : '' ?>>
                                                        <?= $klien->no_klien . ' - ' . $klien->nama_klien ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Surat dari</label>
                                        <div class="col-sm-9">
                                            <select class="js-example-basic-single col-sm-12" id="surat_dari" name="surat_dari">
                                                <option value="">-- Pilih --</option>
                                                <option value="Klien MSO" <?= ($suratmasuk->surat_dari == 'Klien MSO') ? 'selected' : '' ?>>Klien MSO</option>
                                                <option value="Non MSO" <?= ($suratmasuk->surat_dari == 'Non MSO') ? 'selected' : '' ?>>Non MSO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Tanggal Terima</label>
                                        <div class="col-sm-9">
                                            <input class="form-control digits" type="date" id="tgl_terima" name="tgl_terima" value="<?= $suratmasuk->tgl_terima ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Tanggal Surat</label>
                                        <div class="col-sm-9">
                                            <input class="form-control digits" type="date" id="tgl_surat" name="tgl_surat" value="<?= $suratmasuk->tgl_surat ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Nomor Surat</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" id="no_surat" name="no_surat" placeholder="Nomor Surat" value="<?= $suratmasuk->no_surat ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Perihal</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" id="perihal" name="perihal" placeholder="Perihal" value="<?= $suratmasuk->perihal ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Prioritas</label>
                                        <div class="col-sm-9">
                                            <select class="js-example-basic-single col-sm-12" id="prioritas_surat" name="prioritas_surat">
                                                <option value="">-- Pilih --</option>
                                                <option value="mendesak" <?= ($suratmasuk->prioritas_surat == 'mendesak') ? 'selected' : '' ?>>Mendesak</option>
                                                <option value="segera" <?= ($suratmasuk->prioritas_surat == 'segera') ? 'selected' : '' ?>>Segera</option>
                                                <option value="biasa" <?= ($suratmasuk->prioritas_surat == 'biasa') ? 'selected' : '' ?>>Biasa</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Perlu dibalas</label>
                                        <div class="col-sm-9">
                                            <select class="js-example-basic-single col-sm-12" id="butuh_balas" name="butuh_balas">
                                                <option value="">-- Pilih --</option>
                                                <option value="Ya" <?= ($suratmasuk->butuh_balas == 'Ya') ? 'selected' : '' ?>>Ya</option>
                                                <option value="Tidak" <?= ($suratmasuk->butuh_balas == 'Tidak') ? 'selected' : '' ?>>Tidak</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Perusahaan</label>
                                        <div class="col-sm-9">
                                            <select class="form-select form-control-inverse-fill" id="perusahaan_id" name="perusahaan_id">
                                                <option value="">-- Pilih Perusahaan --</option>
                                                <?php foreach ($perusahaans as $perusahaan): ?>
                                                    <option value="<?= $perusahaan->id_perusahaan ?>" <?= ($suratmasuk->perusahaan_id == $perusahaan->id_perusahaan) ? 'selected' : '' ?>>
                                                        <?= $perusahaan->nama_perusahaan ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Produk</label>
                                        <div class="col-sm-9">
                                            <select id="produk" name="produk[]" class="js-example-basic-hide-search col-sm-12" multiple="multiple">
                                                <option value="">-- Pilih Produk --</option>
                                                <?php foreach ($produks as $produk): ?>
                                                    <option value="<?= $produk->nama_produk ?>">
                                                        <?= $produk->nama_produk ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div> -->
                                    <!-- <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Tujuan</label>
                                        <div class="col-sm-9">
                                            <select class="form-select form-control-inverse-fill" id="tujuan_surat" name="tujuan_surat">
                                                <option value="">-- Pilih --</option>
                                                <option value="cbs" <?= ($suratmasuk->tujuan_surat == 'cbs') ? 'selected' : '' ?>>Divisi Core Banking</option>
                                                <option value="support" <?= ($suratmasuk->tujuan_surat == 'support') ? 'selected' : '' ?>>Divisi Support</option>
                                                <option value="umum" <?= ($suratmasuk->tujuan_surat == 'umum') ? 'selected' : '' ?>>Divisi Umum</option>
                                                <option value="keuangan" <?= ($suratmasuk->tujuan_surat == 'keuangan') ? 'selected' : '' ?>>Divisi Keuangan</option>
                                                <option value="digital" <?= ($suratmasuk->tujuan_surat == 'digital') ? 'selected' : '' ?>>Digital Banking</option>
                                            </select>
                                        </div>
                                    </div> -->
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Tujuan</label>
                                        <div class="col-sm-9">
                                            <select class="form-select form-control-inverse-fill" id="divisi_id" name="divisi_id">
                                                <option value="">-- Pilih Tujuan --</option>
                                                <?php foreach ($divisi as $div): ?>
                                                    <option value="<?= $div->id ?>" <?= ($suratmasuk->divisi_id == $div->id) ? 'selected' : '' ?>>
                                                        <?= $div->nama_divisi ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">File</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="file" id="file" name="file">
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
    $(document).ready(function() {

        // Load produk berdasarkan perusahaan
        function loadProduk(perusahaanId, selectedProduk = []) {
            const produk = $('#produk');

            produk.empty();

            if (!perusahaanId) {
                produk.prop('disabled', true);
                produk.append(
                    '<option value="">-- Pilih Perusahaan Terlebih Dahulu --</option>'
                );
                produk.trigger('change');
                return;
            }

            produk.prop('disabled', true);
            produk.append('<option value="">Memuat produk...</option>');

            $.ajax({
                url: "<?= base_url('produk/get-produk-by-perusahaan') ?>",
                type: "POST",
                data: {
                    perusahaan_id: perusahaanId
                },
                dataType: "json",

                success: function(data) {
                    produk.empty();

                    if (data.length > 0) {
                        $.each(data, function(key, value) {
                            const option = new Option(
                                value.nama_produk,
                                value.nama_produk,
                                false,
                                selectedProduk.includes(value.nama_produk)
                            );

                            produk.append(option);
                        });

                        produk.prop('disabled', false);
                    } else {
                        produk.append(
                            '<option value="">Produk tidak ditemukan</option>'
                        );
                        produk.prop('disabled', true);
                    }

                    produk.trigger('change');
                },

                error: function(xhr) {
                    console.log(xhr.responseText);
                    produk.empty().append(
                        '<option value="">Gagal memuat produk</option>'
                    );
                    produk.prop('disabled', true);
                    produk.trigger('change');
                }
            });
        }


        // Load divisi berdasarkan perusahaan
        function loadDivisi(perusahaanId) {
            const divisi = $('#divisi_id');

            divisi.empty();

            if (!perusahaanId) {
                divisi.prop('disabled', true);
                divisi.append(
                    '<option value="">-- Pilih Perusahaan Terlebih Dahulu --</option>'
                );
                return;
            }

            divisi.prop('disabled', true);
            divisi.append('<option value="">Memuat divisi...</option>');

            $.ajax({
                url: "<?= base_url('divisi/get-divisi-by-perusahaan') ?>",
                type: "POST",
                data: {
                    perusahaan_id: perusahaanId
                },
                dataType: "json",

                success: function(data) {
                    divisi.empty();

                    divisi.append(
                        '<option value="">-- Pilih Tujuan --</option>'
                    );

                    if (data.length > 0) {
                        $.each(data, function(key, value) {
                            divisi.append(
                                new Option(
                                    value.nama_divisi,
                                    value.id
                                )
                            );
                        });

                        divisi.prop('disabled', false);
                    } else {
                        divisi.append(
                            '<option value="">Divisi tidak ditemukan</option>'
                        );
                        divisi.prop('disabled', true);
                    }
                },

                error: function(xhr) {
                    console.log(xhr.responseText);

                    divisi.empty().append(
                        '<option value="">Gagal memuat divisi</option>'
                    );

                    divisi.prop('disabled', true);
                }
            });
        }


            // Ketika perusahaan dipilih
            $('#perusahaan_id').on('change', function() {
                const perusahaanId = $(this).val();

                // Load ulang produk dan divisi
                loadProduk(perusahaanId);
                loadDivisi(perusahaanId);
            });

    });

</script>

<?= $this->endSection() ?>