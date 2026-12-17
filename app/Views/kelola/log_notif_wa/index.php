<?= $this->extend('layouts/master') ?>

<?= $this->section('css') ?>
<link rel="stylesheet" type="text/css" href="<?= base_url() ?>/assets/css/vendors/datatables.css">
<?= $this->endSection() ?>

<?= $this->section('main-content') ?>
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>Log Error Notif WA</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url("/") ?>">
                            <svg class="stroke-icon">
                                <use href="<?= base_url() ?>/assets/svg/icon-sprite.svg#stroke-home"></use>
                            </svg></a></li>
                    <li class="breadcrumb-item">Kelola Data</li>
                    <li class="breadcrumb-item active">Log Error Notif WA</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        <!-- Zero Configuration Starts-->
        <div class="col-sm-12">
            <!-- Sweetalert -->
            <!-- Untuk pesan sukses -->
            <?php if (session()->getFlashdata('pesan')): ?>
                <div class="login" data-login="<?= esc(session()->getFlashdata('pesan')) ?>"></div>
            <?php endif; ?>

            <!-- Untuk pesan error -->
            <?php if (session()->getFlashdata('alert') || session()->getFlashdata('error')): ?>
                <div class="error" data-error="<?= esc(session()->getFlashdata('alert') ?? session()->getFlashdata('error')) ?>"></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header pb-0 card-no-border">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h3 class="mb-1">
                                Log Error Notif WA
                                <?php if (!empty($total_gagal)): ?>
                                    <span class="badge rounded-pill badge-danger ms-1"><?= (int) $total_gagal ?> Gagal</span>
                                <?php endif; ?>
                            </h3>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <div class="btn-group" role="group">
                                <a href="<?= base_url('kelola/log-notif-wa') ?>" class="btn btn-sm <?= empty($status) ? 'btn-primary' : 'btn-outline-primary' ?>">Semua</a>
                                <a href="<?= base_url('kelola/log-notif-wa?status=gagal') ?>" class="btn btn-sm <?= ($status === 'gagal') ? 'btn-danger' : 'btn-outline-danger' ?>">Gagal</a>
                                <a href="<?= base_url('kelola/log-notif-wa?status=terkirim') ?>" class="btn btn-sm <?= ($status === 'terkirim') ? 'btn-success' : 'btn-outline-success' ?>">Terkirim</a>
                            </div>

                            <?php if (!empty($total_gagal)): ?>
                                <form action="<?= base_url('kelola/log-notif-wa/retry-semua') ?>" method="post" class="d-inline" onsubmit="return confirm('Kirim ulang semua notifikasi WA yang gagal?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-warning btn-sm">
                                        <i class="fa fa-refresh me-1"></i> Retry Semua (<?= (int) $total_gagal ?>)
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="basic-1">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Waktu</th>
                                    <th>Jenis Notif</th>
                                    <th>Penerima</th>
                                    <th>Pesan</th>
                                    <th>Error</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach ($logs as $log):
                                ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <?= tanggal_indo($log->created_at ?? '-') ?>
                                            <?php if (!empty($log->retried_at)): ?>
                                                <br><small class="text-muted">Retry: <?= esc($log->retried_at) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-light-info"><?= esc(str_replace('_', ' ', $log->jenis_notif)) ?></span>
                                            <?php if (!empty($log->id_surat)): ?>
                                                <br><small class="text-muted">ID Surat: #<?= (int) $log->id_surat ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?= esc($log->nama_tujuan ?? '-') ?></strong>
                                            <br><small class="text-muted"><?= esc($log->phone ?: 'No HP kosong') ?></small>
                                        </td>
                                        <td>
                                            <?php if (!empty($log->pesan)): ?>
                                                <button type="button"
                                                    class="btn btn-info btn-xs btn-lihat-pesan text-nowrap"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modal-pesan"
                                                    data-pesan="<?= esc($log->pesan, 'attr') ?>">
                                                    Lihat Pesan
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($log->error_message)): ?>
                                                <button type="button"
                                                    class="btn btn-danger btn-xs btn-lihat-error text-nowrap"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modal-error"
                                                    data-error="<?= esc($log->error_message, 'attr') ?>">
                                                    Lihat Error
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($log->status === 'terkirim'): ?>
                                                <span class="badge badge-success">Terkirim</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger">Gagal</span>
                                            <?php endif; ?>
                                            <?php if ((int) $log->retry_count > 0): ?>
                                                <br><small class="text-muted">
                                                    Retry <?= (int) $log->retry_count ?>x
                                                    <?= !empty($log->nama_retrier) ? 'oleh ' . esc($log->nama_retrier) : '' ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if ($log->status === 'gagal'): ?>
                                                    <form action="<?= base_url('kelola/log-notif-wa/retry/' . (int) $log->id) ?>" method="post" class="d-inline" onsubmit="return confirm('Kirim ulang notifikasi WA ini?');">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-warning btn-xs text-nowrap" title="Kirim Ulang">
                                                            <i class="fa fa-refresh"></i> Retry
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <a href="<?= base_url('kelola/log-notif-wa/hapus/' . (int) $log->id) ?>" class="tombol-hapus text-danger" title="Hapus">
                                                    <i class="icon-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Zero Configuration Ends-->
    </div>
</div>
<!-- Container-fluid Ends-->

<!-- Modal Detail Pesan -->
<div class="modal fade" id="modal-pesan" tabindex="-1" role="dialog" aria-labelledby="modalPesanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPesanLabel">Detail Pesan Notif WA</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div>
                    <label class="form-label fw-bold">Isi Pesan WA:</label>
                    <div id="detail-pesan" class="p-3 bg-light rounded border text-dark" style="white-space: pre-wrap; word-break: break-word;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Error -->
<div class="modal fade" id="modal-error" tabindex="-1" role="dialog" aria-labelledby="modalErrorLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger" id="modalErrorLabel">Detail Error Notif WA</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div>
                    <label class="form-label fw-bold text-danger">Alasan Error Terakhir:</label>
                    <div id="detail-error" class="p-3 bg-light rounded border text-danger" style="white-space: pre-wrap; word-break: break-word;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script src="<?= base_url() ?>/assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>/assets/js/datatable/datatables/datatable.custom.js"></script>
<script>
    $('#modal-pesan').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var pesan = button.data('pesan') || '-';

        $(this).find('#detail-pesan').text(pesan);
    });

    $('#modal-error').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var error = button.data('error') || '-';

        $(this).find('#detail-error').text(error);
    });
</script>
<?= $this->endSection() ?>
