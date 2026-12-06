<?php
$pageTitle = 'Dashboard Admin';
require APP_PATH . '/views/layouts/header.php';
$cards = [['pending', 'Menunggu Validasi', 'amber'], ['approved_today', 'Disetujui Hari Ini', 'green'], ['approved', 'Sedang Dipinjam', 'blue'], ['facilities', 'Total Fasilitas', 'teal']];
?>

<h4 class="mt-3 mb-3">Dashboard Admin</h4>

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

<h5>Pengajuan Menunggu Validasi</h5>
<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>Peminjam</th><th>Fasilitas</th><th>Tanggal</th><th>Jam</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php if (empty($pending)): ?>
                <tr><td colspan="5" class="text-center text-muted">Tidak ada pengajuan yang menunggu.</td></tr>
            <?php endif; ?>
            <?php foreach (($pending ?? []) as $row): ?>
                <tr>
                    <td><?= e($row['borrower_name'] ?? '-') ?> <small class="text-muted">(<?= e($row['user_type'] ?? '') ?>)</small></td>
                    <td><?= e($row['facilities'] ?? '-') ?></td>
                    <td><?= e(fmt_date($row['borrow_date'])) ?></td>
                    <td><?= e(fmt_time($row['start_time'])) ?> - <?= e(fmt_time($row['end_time'])) ?></td>
                    <td><a class="btn btn-sm btn-dark" href="<?= BASE_URL ?>/admin-borrowing/detail/<?= (int)$row['id'] ?>">Periksa</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<a href="<?= BASE_URL ?>/admin-borrowing">Lihat semua pengajuan &rarr;</a>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>