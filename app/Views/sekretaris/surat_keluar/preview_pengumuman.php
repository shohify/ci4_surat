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

<!-- Full-screen loading spinner -->
<div id="loadingSpinner" class="full-screen-spinner" style="display: none;">
    <div class="spinner-border" role="status">
        <span class="sr-only">Loading...</span>
    </div>
</div>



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
                <form class="form theme-form" action="<?= base_url('surat-keluar/simpan-draft') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <div class="card-body">
                        <input type="hidden" id="template" name="template" value="<?= $template ?>">
                        <input type="hidden" name="id_surat_keluar" id="id_surat_keluar" value="<?= $suratkeluar->id_surat_keluar; ?>">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Nomor Surat</label>
                                    <input class="form-control" type="text" id="no_surat" name="no_surat" placeholder="Nomor Surat" value="<?= $suratkeluar->no_surat; ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Surat</label>
                                    <input class="form-control digits" type="date" id="tgl_surat" name="tgl_surat" value="<?= $suratkeluar->tgl_surat; ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Lampiran</label>
                                    <input class="form-control" type="text" id="lampiran" name="lampiran" placeholder="Lampiran" value="<?= $suratkeluar->lampiran; ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <small class="ml-3" style="color:red; font-size:17px;">* File lampiran opotional, diisi jika ada lampiran*</small><br>
                                    <label class="form-label">File Lampiran</label>
                                    <input class="form-control" type="file" id="file_lampiran" name="file_lampiran">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Perihal</label>
                                    <input class="form-control" type="text" id="perihal" name="perihal" placeholder="Perihal" value="<?= $suratkeluar->perihal; ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Prioritas</label>
                                    <input class="form-control" type="text" id="prioritas" name="prioritas" placeholder="Perihal" value="<?= $suratkeluar->prioritas; ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Klien</label>
                                    <input class="form-control" type="text" id="nama_klien" name="nama_klien" placeholder="Perihal" value="<?= $suratkeluar->nama_klien; ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Tempat</label>
                                    <input class="form-control" type="text" id="tempat" name="tempat" placeholder="Tempat" value="<?= $suratkeluar->tempat; ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Konten Surat</label>
                                    <textarea name="konten" id="konten" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <div class="col-sm-9 offset-sm-3">
                            <button class="btn btn-primary" type="button" id="btn_simpan">Submit</button>
                            <button type="button" class="btn btn-info" id="btn_pdf">Preview</button>
                            <span id="autosave-status" class="ml-3 font-italic font-weight-bold" style="font-size: 14px;"></span>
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
<script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/super-build/ckeditor.js"></script>
<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>
<!-- <script>
    document.addEventListener("DOMContentLoaded", function() {
        let editorInstance = null; // Buat variabel global

        var konten = `
        <div class="body-container">
            <p>Dengan Hormat,</p>                                  
            <p>Demikian yang dapat kami sampaikan. Atas perhatian dan kerjasama yang baik, kami ucapkan terima kasih.</p>
        </div>
        <br>
    `;

        ClassicEditor
            .create(document.querySelector('#konten'), {
                toolbar: {
                    items: [
                        'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote',
                        'undo', 'redo',
                    ]
                },
                language: 'id',
                height: 300
            })
            .then(editor => {
                editorInstance = editor; // Simpan instance editor
                editor.setData(konten); // Set isi editor dengan template
            });
        // .catch(error => {
        //     console.error("CKEditor Error:", error);
        // });

        document.getElementById("btn_pdf").addEventListener("click", function() {
            if (!editorInstance) {
                console.error("CKEditor belum siap!");
                return;
            }

            let konten = editorInstance.getData();

            // ✅ Tampilkan animasi loading (Lottie)
            document.getElementById('lottie-loader-overlay').classList.remove('hidden');

            fetch('<?= base_url("preview-template/pengumuman"); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?= csrf_hash(); ?>'
                    },
                    body: JSON.stringify({
                        konten: konten
                    })
                })
                .then(response => response.blob())
                .then(blob => {
                    const pdfUrl = URL.createObjectURL(blob);
                    document.getElementById('pdfPreviewIframe').src = pdfUrl;

                    const myModal = new bootstrap.Modal(document.getElementById('previewModal'));
                    myModal.show();

                    // ⏳ Tunggu modal muncul, baru sembunyikan animasi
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


        $("#btn_simpan").click(function() {
            var formData = {
                id_surat_keluar: $("#id_surat_keluar").val(),
                no_surat: $("#no_surat").val(),
                tgl_surat: $("#tgl_surat").val(),
                lampiran: $("#lampiran").val(),
                perihal: $("#perihal").val(),
                // tags: $("#tags").val(),
                prioritas: $("#prioritas").val(),
                konten: editorInstance.getData(), // Ambil data dari CKEditor
                template: $("#template").val(),

            };

            // console.log(formData); // Debugging untuk cek ID yang dikirim

            $.ajax({
                url: "<?= base_url('surat-keluar/simpan-draft-final'); ?>",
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
                            window.location.href = "<?= site_url('/surat-keluar'); ?>"; // Arahkan setelah sukses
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
    });
</script> -->

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let editorInstance = null;
        let isChanged = false; // Penanda jika ada perubahan

        <?php
            $default_template = '
                <div class="body-container">
                    <p>Dengan Hormat,</p>
                    <p><br></p>
                    <p>Demikian yang dapat kami sampaikan. Atas perhatian dan kerjasama yang baik, kami ucapkan terima kasih.</p>
                </div>
                <br>
            ';
            // Cek apakah database sudah punya konten surat ini
            $isi_terakhir = !empty($suratkeluar->konten) ? $suratkeluar->konten : $default_template;
        ?>

        // Masukkan data dari PHP ke JavaScript
        var konten = <?= json_encode($isi_terakhir); ?>;
        // var konten = `
        //     <div class="body-container">
        //         <p>Dengan Hormat,</p>
        //         <p><br></p>
        //         <p>Demikian yang dapat kami sampaikan. Atas perhatian dan kerjasama yang baik, kami ucapkan terima kasih.</p>
        //     </div>
        //     <br>
        // `;

        CKEDITOR.ClassicEditor.create(document.getElementById("konten"), {
                toolbar: {
                    items: [
                        'findAndReplace', 'selectAll', '|',
                        'heading', '|',
                        'bold', 'italic', 'strikethrough', 'underline', '|',
                        'bulletedList', 'numberedList', 'todoList', '|',
                        'fontSize', 'fontFamily', '|',
                        'alignment', '|',
                        // Tambahkan 'uploadImage' ke toolbar
                        'uploadImage', 'insertTable', '|',
                        'outdent', 'indent', '|',
                        'undo', 'redo'
                    ],
                    shouldNotGroupWhenFull: true
                },
                list: {
                    properties: {
                        styles: true,
                        startIndex: true,
                        reversed: true
                    }
                },
                heading: {
                    options: [{
                        model: 'paragraph',
                        title: 'Paragraph',
                        class: 'ck-heading_paragraph'
                    }, {
                        model: 'heading1',
                        view: 'h1',
                        title: 'Heading 1',
                        class: 'ck-heading_heading1'
                    }, {
                        model: 'heading2',
                        view: 'h2',
                        title: 'Heading 2',
                        class: 'ck-heading_heading2'
                    }, {
                        model: 'heading3',
                        view: 'h3',
                        title: 'Heading 3',
                        class: 'ck-heading_heading3'
                    }]
                },
                placeholder: 'Ketik atau tempelkan isi surat Anda di sini...',
                fontFamily: {
                    options: [
                        'default', 'Arial, Helvetica, sans-serif', 'Courier New, Courier, monospace',
                        'Georgia, serif', 'Lucida Sans Unicode, Lucida Grande, sans-serif',
                        'Tahoma, Geneva, sans-serif', 'Times New Roman, Times, serif',
                        'Trebuchet MS, Helvetica, sans-serif', 'Verdana, Geneva, sans-serif'
                    ],
                    supportAllValues: true
                },
                fontSize: {
                    options: [10, 12, 14, 'default', 18, 20, 22],
                    supportAllValues: true
                },
                htmlSupport: {
                    allow: [{
                        name: /.*/,
                        attributes: true,
                        classes: true,
                        styles: true
                    }]
                },
                htmlEmbed: {
                    showPreviews: true
                },
                link: {
                    decorators: {
                        addTargetToExternalLinks: true,
                        defaultProtocol: 'https://',
                    }
                },
                // Hapus Base64UploadAdapter dari daftar plugin yang dihapus
                removePlugins: [
                    'AIAssistant', 'CKBox', 'CKFinder', 'EasyImage', 'MultiLevelList',
                    'RealTimeCollaborativeComments', 'RealTimeCollaborativeTrackChanges',
                    'RealTimeCollaborativeRevisionHistory', 'PresenceList', 'Comments',
                    'TrackChanges', 'TrackChangesData', 'RevisionHistory', 'Pagination',
                    'WProofreader', 'MathType', 'SlashCommand', 'Template', 'DocumentOutline',
                    'FormatPainter', 'TableOfContents', 'PasteFromOfficeEnhanced', 'CaseChange'
                ]
            })
            .then(editor => {
                editorInstance = editor;
                editor.setData(konten);
                console.log("CKEditor berhasil dimuat dan konten diatur.");

                // Deteksi jika user mengetik di dalam CKEditor
                editor.model.document.on('change:data', () => {
                    isChanged = true;
                });
            })
            .catch(error => {
                console.error("Terjadi kesalahan saat memuat CKEditor:", error);
            });

        // Deteksi jika user mengubah input form lainnya
        $('input, textarea').on('input change', function() {
            isChanged = true;
        });

        // autosave berjalan setiap 60 detik
        setInterval(function() {
            if (isChanged && editorInstance) {
                autoSaveDraft();
            }
        }, 60000); // 60000 ms = 60 detik

        function autoSaveDraft() {
            $('#autosave-status').text('Menyimpan perubahan...').css('color', '#f39c12'); // Warna kuning warning

            var formData = new FormData();
            formData.append('id_surat_keluar', $("#id_surat_keluar").val());
            formData.append('no_surat', $("#no_surat").val());
            formData.append('tgl_surat', $("#tgl_surat").val());
            formData.append('lampiran', $("#lampiran").val());
            formData.append('perihal', $("#perihal").val());
            formData.append('klien_id', $("#klien_id").val());
            formData.append('tempat', $("#tempat").val());
            formData.append('tags', $("#tags").val());
            formData.append('prioritas', $("#prioritas").val());
            formData.append('konten', editorInstance.getData());
            // Catatan: File lampiran TIDAK dikirim saat autosave untuk menghemat beban server

            $.ajax({
                url: "<?= site_url('surat-keluar/autosave'); ?>", 
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    let d = new Date();
                    let time = ("0" + d.getHours()).slice(-2) + ":" + ("0" + d.getMinutes()).slice(-2);
                    $('#autosave-status').text('Disimpan otomatis pada ' + time).css('color', '#28a745'); // Warna hijau sukses
                    
                    isChanged = false; // Reset flag agar tidak menyimpan terus-menerus jika tidak ada ketikan baru
                },
                error: function() {
                    $('#autosave-status').text('Koneksi terputus. Gagal autosave.').css('color', '#dc3545'); // Warna merah error
                }
            });
        }

        document.getElementById("btn_pdf").addEventListener("click", function() {
            if (!editorInstance) {
                console.error("CKEditor belum siap!");
                return;
            }

            let konten = editorInstance.getData();

            // Tampilkan animasi loading (Lottie)
            document.getElementById('lottie-loader-overlay').classList.remove('hidden');

            fetch('<?= base_url("preview-template/pengumuman"); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?= csrf_hash(); ?>'
                    },
                    body: JSON.stringify({
                        konten: konten
                    })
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

        $("#btn_simpan").click(function() {
            var formData = {
                id_surat_keluar: $("#id_surat_keluar").val(),
                no_surat: $("#no_surat").val(),
                tgl_surat: $("#tgl_surat").val(),
                lampiran: $("#lampiran").val(),
                perihal: $("#perihal").val(),
                // tags: $("#tags").val(),
                prioritas: $("#prioritas").val(),
                template: $('#template').val(),
                konten: editorInstance.getData(), // Ambil data dari CKEditor

            };

            // console.log(formData); // Debugging untuk cek ID yang dikirim

            $.ajax({
                url: "<?= base_url('surat-keluar/simpan-draft-final'); ?>",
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
                            window.location.href = "<?= site_url('/surat-keluar'); ?>"; // Arahkan setelah sukses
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