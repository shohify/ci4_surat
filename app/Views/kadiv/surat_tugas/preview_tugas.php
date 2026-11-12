<?= $this->extend('layouts/master'); ?>
<?= $this->section('css'); ?>
<style>
    #lottie-loader-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        /* Tambahkan backdrop blur */
        backdrop-filter: blur(5px);
        background-color: rgba(255, 255, 255, 0.3);
        /* bisa diubah ke hitam rgba(0,0,0,0.3) */

        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1060;
        transition: all 0.3s ease-in-out;
    }

    /* Class untuk menyembunyikan elemen */
    .hidden {
        display: none !important;
    }
</style>
<?= $this->endSection(); ?>
<?= $this->section('main-content'); ?>

<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>Preview</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url("/") ?>">
                            <svg class="stroke-icon">
                                <use href="<?= base_url() ?>/assets/svg/icon-sprite.svg#stroke-home"></use>
                            </svg></a></li>
                    <li class="breadcrumb-item">Surat</li>
                    <li class="breadcrumb-item active">Preview</li>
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
                    <h5>Preview</h5>
                </div>
                <form class="form theme-form" action="<?= base_url('suratkeluar/simpan-draft') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <input type="hidden" name="template">
                                <input type="hidden" name="id_surat_tugas" id="id_surat_tugas" value="<?= $surattugas->id_surat_tugas; ?>">
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Kategori</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="kategori" name="kategori" placeholder="Kategori" value="<?= $surattugas->kategori; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Nomor Surat</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="no_surat" name="no_surat" placeholder="Nomor Surat" value="<?= $surattugas->no_surat; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Nama</label>
                                    <div class="col-sm-9">
                                        <select class="js-example-basic-multiple col-sm-12" multiple="multiple" id="anggota" name="anggota[]" required>
                                            <?php
                                            // Pisahkan data anggota yang dipisahkan dengan koma
                                            $anggota_array = explode(',', $surattugas->anggota);

                                            // Hapus spasi jika ada
                                            $anggota_array = array_map('trim', $anggota_array);

                                            // Cek apakah anggota ada
                                            if (!empty($anggota_array)): ?>
                                                <?php foreach ($anggota_array as $anggota_item): ?>
                                                    <option value="<?= $anggota_item; ?>" selected><?= $anggota_item; ?></option>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <option disabled>No anggota available</option>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                                <h5> <b>Tujuan Perjalanan Dinas</b></h5>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Unit Kerja</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="unit_kerja" name="unit_kerja" placeholder="Unit Kerja" value="<?= $surattugas->unit_kerja; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Tempat dituju</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="tempat" name="tempat" placeholder="Tempat" value="<?= $surattugas->tempat; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Alamat</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="alamat" name="alamat" placeholder="Alamat" value="<?= $surattugas->alamat; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Maksud Penugasan</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="tugas" name="tugas" placeholder="Maksud penugasan" value="<?= $surattugas->tugas; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Tanggal Berangkat</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="date" id="tgl_berangkat" name="tgl_berangkat" value="<?= $surattugas->tgl_berangkat; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Jam Berangkat</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="time" id="jam_berangkat" name="jam_berangkat" value="<?= $surattugas->jam_berangkat; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Tanggal Kembali</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="date" id="tgl_kembali" name="tgl_kembali" value="<?= $surattugas->tgl_kembali; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Jam Kembali</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="time" id="jam_kembali" name="jam_kembali" value="<?= $surattugas->jam_kembali; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Lama Tugas</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="lama_bertugas" name="lama_bertugas" placeholder="Lama tugas" value="<?= $surattugas->lama_bertugas; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Tanggal Mulai Bertugas</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="date" id="tgl_tugas_mulai" name="tgl_tugas_mulai" value="<?= $surattugas->tgl_tugas_mulai; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Tanggal Selesai Bertugas</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="date" id="tgl_tugas_selesai" name="tgl_tugas_selesai" value="<?= $surattugas->tgl_tugas_selesai; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Jam tugas</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="jam_tugas" name="jam_tugas" placeholder="Jam tugas" value="<?= $surattugas->jam_tugas; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="" class="col-sm-3 col-form-label">Laporan Pertanggungjawaban</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="lpj" name="lpj" placeholder="Laporan Pertanggungjawaban" value="<?= $surattugas->lpj; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Laporan</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" id="laporan" name="laporan" placeholder="Laporan" value="<?= $surattugas->laporan; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Keterangan</label>
                                    <div class="col-sm-9">
                                        <textarea name="keterangan" id="keterangan" class="form-control" rows="10"> <?= $surattugas->keterangan; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <div class="col-sm-9 offset-sm-3">
                            <button class="btn btn-primary" type="button" id="btn_simpan">Submit</button>
                            <button type="button" class="btn btn-info" id="btn_pdf">Preview</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->
<!-- animasi lottie -->
<div id="lottie-loader-overlay" class="hidden">
    <dotlottie-player src="https://lottie.host/76b2e413-aa9e-4831-a747-ebf842fcf8c0/JtDR6u8OzR.lottie" background="transparent" speed="1" style="width: 300px; height: 300px" loop autoplay></dotlottie-player>
</div>

<!-- Modal untuk Preview PDF -->
<div class="modal fade bd-example-modal-lg" id="previewModal" tabindex=" -1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">Preview</h4>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <iframe id="pdfPreviewIframe" src="" width="100%" height="500px"></iframe>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
<?= $this->section('script'); ?>
<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>

<script>
    document.getElementById("btn_pdf").addEventListener("click", function() {

        // Tampilkan animasi loading (Lottie)
        document.getElementById('lottie-loader-overlay').classList.remove('hidden');

        fetch('<?= base_url("kadiv/surat-tugas/preview"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?= csrf_hash(); ?>'
                },
            })
            .then(response => response.blob())
            .then(blob => {
                const pdfUrl = URL.createObjectURL(blob);
                document.getElementById('pdfPreviewIframe').src = pdfUrl;

                const myModal = new bootstrap.Modal(document.getElementById('previewModal'));
                myModal.show();

                // Tunggu modal muncul, baru sembunyikan animasi
                const previewModal = document.getElementById('previewModal');
                previewModal.addEventListener('shown.bs.modal', function handler() {
                    document.getElementById('lottie-loader-overlay').classList.add('hidden');
                    previewModal.removeEventListener('shown.bs.modal', handler); // remove listener setelah jalan sekali
                });
            })
            .catch(error => {
                console.error('Error generating PDF:', error);
                document.getElementById('lottie-loader-overlay').classList.add('hidden');
            });
    });

    // btn simpan data
    $("#btn_simpan").click(function() {
        var formData = {
            id_surat_tugas: $("#id_surat_tugas").val(),
            no_surat: $("#no_surat").val(),
            kategori: $("#kategori").val(),
            anggota: $("#anggota").val(),
            unit_kerja: $("#unit_kerja").val(),
            tempat: $("#tempat").val(),
            alamat: $("#alamat").val(),
            tugas: $("#tugas").val(),
            tgl_berangkat: $("#tgl_berangkat").val(),
            jam_berangkat: $("#jam_berangkat").val(),
            jam_kembali: $("#jam_kembali").val(),
            tgl_kembali: $("#tgl_kembali").val(),
            lama_bertugas: $("#lama_bertugas").val(),
            jam_tugas: $("#jam_tugas").val(),
            tgl_tugas_mulai: $("#tgl_tugas_mulai").val(),
            tgl_tugas_selesai: $("#tgl_tugas_selesai").val(),
            lpj: $("#lpj").val(),
            laporan: $("#laporan").val(),
            keterangan: $("#keterangan").val()

        };


        $.ajax({
            url: "<?= site_url('kadiv/surat-tugas/simpan-draft-final'); ?>",
            type: "POST",
            data: formData,
            success: function(response) {
                if (response.status === "success") {
                    Swal.fire({
                        title: "Berhasil!",
                        text: response.message,
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = "<?= site_url('/kadiv/surat-tugas'); ?>"; // Arahkan setelah sukses
                    });
                } else {
                    Swal.fire({
                        title: "Gagal!",
                        text: response.message,
                        icon: "error",
                        timer: 3000,
                        showConfirmButton: true
                    });
                }
            },
            error: function() {
                Swal.fire({
                    title: "Error!",
                    text: "Terjadi kesalahan saat menyimpan data!",
                    icon: "error",
                    timer: 3000,
                    showConfirmButton: true
                });

            }
        });
    });
</script>

<!-- script edit data -->
<script>
    $(document).ready(function() {
        $("#btn_edit").click(function() {
            var formData = new FormData(); // Gunakan FormData untuk kirim data dan file

            // Ambil data form
            formData.append('id', $("#id").val());
            formData.append('nomor_surat', $("#nomor_surat").val());
            formData.append('tanggal_surat', $("#tanggal_surat").val());
            formData.append('lampiran', $("#lampiran").val());
            formData.append('perihal', $("#perihal").val());
            formData.append('tags', $("#tags").val());
            formData.append('prioritas_surat', $("#prioritas_surat").val());

            // Ambil file yang diunggah
            var file_surat = $("#file_surat")[0].files[0]; // Mengambil file yang diunggah
            if (file_surat) {
                formData.append('file_surat', file_surat); // Menambahkan file ke FormData
            }

            // Kirim data ke server menggunakan AJAX
            $.ajax({
                url: "<?= site_url('edit-draft/keluar'); ?>",
                type: "POST",
                data: formData,
                processData: false, // Jangan memproses data
                contentType: false, // Jangan set contentType karena FormData akan mengurus ini
                success: function(response) {
                    alert("Draft berhasil diedit!");
                    location.reload();
                },
                error: function() {
                    alert("Gagal mengedit draft!");
                }
            });
        });
    });
</script>

<?= $this->endSection('script'); ?>