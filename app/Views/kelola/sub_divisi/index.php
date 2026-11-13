<?= $this->extend('layouts/master') ?>

<?= $this->section('css') ?>
<link rel="stylesheet" type="text/css" href="<?= base_url() ?>/assets/css/vendors/datatables.css">
<link rel="stylesheet" type="text/css" href="<?= base_url() ?>/assets/css/vendors/select2.css">
<?= $this->endSection() ?>

<?= $this->section('main-content') ?>
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>Data Sub Divisi</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url("/") ?>">
                            <svg class="stroke-icon">
                                <use href="<?= base_url() ?>/assets/svg/icon-sprite.svg#stroke-home"></use>
                            </svg></a></li>
                    <li class="breadcrumb-item">Kelola Data</li>
                    <li class="breadcrumb-item active">Data Sub Divisi</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        <!-- Zero Configuration  Starts-->
        <div class="col-sm-12">
            <!-- Untuk pesan sukses -->
            <?php if (session()->getFlashdata('pesan')): ?>
                <div class="login" data-login="<?= session()->getFlashdata('pesan') ?>"></div>
            <?php endif; ?>

            <!-- Untuk pesan error -->
            <?php if (session()->getFlashdata('alert')): ?>
                <div class="error" data-error="<?= session()->getFlashdata('alert') ?>"></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header pb-0 card-no-border">
                    <h3>Data Sub Divisi</h3>
                    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-original-title="test" data-bs-target="#modal-tambah">
                        <i class="icon-plus"></i>
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="basic-1">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Sub Divisi</th>
                                    <th>Divisi</th>
                                    <th>Perusahaan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach ($subdivisi as $div):
                                ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $div->nama_sub_divisi ?></td>
                                        <td><?= $div->nama_divisi ?></td>
                                        <td><?= $div->nama_perusahaan ?></td>
                                        <td>
                                            <ul class="action">
                                                <li class="edit"> <a><i class="icon-pencil-alt" data-bs-toggle="modal" data-original-title="test" data-bs-target="#modal-edit" data-id="<?= $div->id; ?>" data-nama_divisi="<?= $div->nama_sub_divisi; ?>" data-divisi_id="<?= $div->divisi_id; ?>"></i></a></li>
                                                <li class="delete"><a href="/kelola/hapus-sub-divisi/<?= $div->id; ?>" class="tombol-hapus"><i class="icon-trash"></i></a></li>
                                            </ul>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Zero Configuration  Ends-->
    </div>
</div>
<!-- Container-fluid Ends-->

<div class="modal fade" id="modal-tambah" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('kelola/tambah-sub-divisi') ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label" for="nama_sub_divisi">Nama Sub Divisi</label>
                                <input class="form-control" id="nama_sub_divisi" name="nama_sub_divisi" name="nama_divisi" type="text" placeholder="Masukkan Nama Sub Divisi" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label" for="divisi_id">Divisi</label>
                                <select class="js-example-basic-single col-sm-12" id="divisi_add" name="divisi_id" required>
                                    <option value="">Pilih Divisi</option>
                                    <?php foreach ($divisi as $div): ?>
                                        <option value="<?= $div->id ?>"><?= $div->nama_divisi ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-secondary" type="submit">Save changes</button> <!-- TYPE = submit -->
                </div>
            </div>
        </form>
    </div>
</div>

<!-- modal edit -->
<div class="modal fade" id="modal-edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('kelola/edit-sub-divisi') ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="id">
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label" for="nama_sub_divisi">Nama Sub Divisi</label>
                                <input class="form-control" id="nama_sub_divisi" name="nama_sub_divisi" type="text" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label" for="divisi_id">Divisi</label>
                                <select class="js-example-basic-single col-sm-12" id="divisi_edit"name="divisi_id" required>
                                    <option value="">Pilih divisi</option>
                                    <?php foreach ($divisi as $div): ?>
                                        <option value="<?= $div->id ?>"><?= $div->nama_divisi ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-secondary" type="submit">Save changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script src="<?= base_url() ?>/assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>/assets/js/datatable/datatables/datatable.custom.js"></script>

<!-- Script untuk modal edit -->
<script>
    $(document).ready(function() {
        // Inisialisasi Select2 untuk Modal dengan dropdownParent
        $('#modal-tambah').on('shown.bs.modal', function () {
            $('#divisi_add').select2({
                dropdownParent: $('#modal-tambah')
            });
        });

        $('#modal-edit').on('shown.bs.modal', function () {
            $('#divisi_edit').select2({
                dropdownParent: $('#modal-edit')
            });
        });
    });

    $('#modal-edit').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget)
        var id = button.data('id')
        var nama_sub_divisi = button.data('nama_divisi')
        var divisi_id = button.data('divisi_id')

        var modal = $(this)
        modal.find('.modal-body #id').val(id)
        modal.find('.modal-body #nama_sub_divisi').val(nama_sub_divisi)

        modal.find('.modal-body #divisi_edit').val(divisi_id).trigger('change');
    })

    $(document).on('select2:open', () => {
        let searchField = document.querySelector('.select2-container--open .select2-search__field');
        if (searchField) {
            searchField.focus();
        }
    });
</script>
<?= $this->endSection() ?>