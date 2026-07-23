<?= $this->extend('layouts/master') ?>
<?= $this->section('css') ?>
<style>
    .tracking-list {
        margin-left: 1.5rem;
        border-left: 2px solid #dee2e6;
        padding-left: 1rem;
    }

    .tracking-item {
        position: relative;
        padding: 1rem 0;
    }

    .tracking-icon {
        position: absolute;
        left: -1.7rem;
        top: 1.1rem;
        background-color: #6c757d;
        color: #fff;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .tracking-item.active .tracking-icon {
        background-color: #28a745;
        box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.2);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('main-content') ?>
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12">
                <h3>Riwayat Surat Keluar #<?= $riwayat[0]->no_surat ?? '' ?></h3>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header">Riwayat Surat</div>
        <div class="card-body">
            <ul class="tracking-list list-unstyled position-relative">
                <?php foreach ($riwayat as $index => $item): ?>
                    <?php
                    $next = $riwayat[$index + 1] ?? null;
                    $durationText = '';
                    if ($next) {
                        $start = new DateTime($item->created_at);
                        $end = new DateTime($next->created_at);
                        $interval = $start->diff($end);

                        if ($interval->d > 0) {
                            $durationText = "{$interval->d} hari";
                        }
                        if ($interval->h > 0) {
                            $durationText .= ($durationText ? ', ' : '') . "{$interval->h} jam";
                        }
                        if ($interval->i > 0) {
                            $durationText .= ($durationText ? ', ' : '') . "{$interval->i} menit";
                        }

                        if ($durationText) {
                            $durationText = "⏱ Waktu yang dibutuhkan dari proses sebelumnya: <strong>$durationText</strong>";
                        }
                    }
                    ?>
                    <li class="tracking-item <?= $index === 0 ? 'active' : '' ?> <?= $index > 2 ? 'd-none extra-tracking' : '' ?>">
                        <div class="tracking-icon"><i class="fa fa-check-circle"></i></div>
                        <div class="tracking-content">
                            <p class="mb-1"><?= $item->keterangan ?></p>
                            <small class="text-muted"><?= date('d M Y, H:i', strtotime($item->created_at)) ?></small><br>
                            <?php if ($durationText): ?>
                                <small class="text-muted"><?= $durationText ?></small>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>

                <?php if (count($riwayat) > 3): ?>
                    <div class="text-center mt-3">
                        <button id="toggleTrackingBtn" class="btn btn-outline-primary btn-sm">
                            Tampilkan Lebih Banyak
                        </button>
                    </div>
                <?php endif; ?>

                <?php if (empty($riwayat)): ?>
                    <p class="text-muted">Belum ada riwayat untuk surat ini.</p>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('toggleTrackingBtn');
        const extraItems = document.querySelectorAll('.extra-tracking');
        let expanded = false;

        btn?.addEventListener('click', function() {
            expanded = !expanded;
            extraItems.forEach(item => {
                item.classList.toggle('d-none');
            });
            btn.textContent = expanded ? 'Tampilkan Lebih Sedikit' : 'Tampilkan Lebih Banyak';
        });
    });
</script>
<?= $this->endSection() ?>