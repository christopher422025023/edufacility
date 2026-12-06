<?php
$pageTitle = 'Detail Peminjaman';
require APP_PATH . '/views/layouts/header.php';
?>

<h4 class="mt-3 mb-3">Detail Peminjaman #<?= (int)$borrowing['id'] ?></h4>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">Data Pengajuan</div>
            <table class="table mb-0">
                <tr><th style="width:35%">Fasilitas</th><td>
                    <?php foreach (($items ?? []) as $it): ?>
                        <?= e($it['facility_name'] ?? ('Fasilitas #' . $it['facility_id'])) ?> (<?= (int)($it['quantity'] ?? 1) ?>)<br>
                    <?php endforeach; ?>
                </td></tr>
                <tr><th>Tanggal</th><td><?= e(fmt_date($borrowing['borrow_date'])) ?></td></tr>
                <tr><th>Jam</th><td><?= e(fmt_time($borrowing['start_time'])) ?> - <?= e(fmt_time($borrowing['end_time'])) ?></td></tr>
                <tr><th>Jumlah peserta</th><td><?= e($borrowing['participants'] ?: '-') ?></td></tr>
                <tr><th>Keperluan</th><td><?= nl2br(e($borrowing['purpose'])) ?></td></tr>
                <tr><th>Organisasi / UKM</th><td><?= e($borrowing['organization'] ?: '-') ?></td></tr>
                <tr><th>Dosen pembina</th><td><?= e($borrowing['advisor_name'] ?: '-') ?></td></tr>
                <tr><th>Lampiran</th><td><?= e($borrowing['attachment'] ?: '-') ?></td></tr>
                <tr><th>Status</th><td><?= status_badge($borrowing['status']) ?></td></tr>
            </table>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-header">Keputusan Admin</div>
            <div class="card-body">
                <?php if (!empty($approval)): ?>
                    <p class="mb-1">Keputusan: <strong><?= e($approval['decision']) ?></strong></p>
                    <p class="mb-1">Waktu: <?= e($approval['decided_at']) ?></p>
                    <p class="mb-0">Catatan: <?= e($approval['note'] ?: '-') ?></p>
                <?php else: ?>
                    <p class="mb-0 text-muted">Belum ada keputusan dari admin.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-3 d-flex gap-2">
            <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/borrowing/history">Kembali</a>
            <?php if ($borrowing['status'] === 'pending'): ?>
                <form method="post" action="<?= BASE_URL ?>/borrowing/cancel/<?= (int)$borrowing['id'] ?>" data-confirm="Batalkan pengajuan ini?">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <button type="submit" class="btn btn-dark">Batalkan Pengajuan</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>