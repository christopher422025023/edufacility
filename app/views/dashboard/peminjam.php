<?php
$pageTitle = 'Dashboard';
require APP_PATH . '/views/layouts/header.php';
$cards = [['pending', 'Menunggu', 'amber'], ['approved', 'Disetujui', 'green'], ['rejected', 'Ditolak', 'red'], ['returned', 'Dikembalikan', 'blue']];
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 mb-3">
    <h4 class="mb-0">Selamat datang, <?= e(Auth::user()['name']) ?></h4>
    <a class="btn btn-dark" href="<?= BASE_URL ?>/borrowing/create">+ Ajukan Peminjaman</a>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($cards as [$key, $label, $color]): ?>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-<?= $color ?>">
                <div class="num"><?= (int)($counts[$key] ?? 0) ?></div>
                <div><?= e($label) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<h5>Pengajuan Terbaru</h5>
<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>No</th><th>Fasilitas</th><th>Tanggal</th><th>Jam</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php if (empty($recent)): ?>
                <tr><td colspan="6" class="text-center text-muted">Belum ada pengajuan.</td></tr>
            <?php endif; ?>
            <?php foreach (($recent ?? []) as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($row['facilities'] ?? '-') ?></td>
                    <td><?= e(fmt_date($row['borrow_date'])) ?></td>
                    <td><?= e(fmt_time($row['start_time'])) ?> - <?= e(fmt_time($row['end_time'])) ?></td>
                    <td><?= status_badge($row['status']) ?></td>
                    <td><a class="btn btn-sm btn-outline-dark" href="<?= BASE_URL ?>/borrowing/detail/<?= (int)$row['id'] ?>">Detail</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<a href="<?= BASE_URL ?>/borrowing/history">Lihat semua riwayat &rarr;</a>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>