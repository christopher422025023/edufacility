<?php
$pageTitle = 'Validasi Pengajuan';
require APP_PATH . '/views/layouts/header.php';
$tabs = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'returned' => 'Dikembalikan', 'cancelled' => 'Dibatalkan', 'all' => 'Semua'];
?>

<h4 class="mt-3 mb-3">Validasi Pengajuan</h4>

<ul class="nav nav-tabs mb-3">
    <?php foreach ($tabs as $key => $label): ?>
        <li class="nav-item">
            <a class="nav-link text-dark <?= $status === $key ? 'active fw-bold' : '' ?>"
               href="<?= BASE_URL ?>/admin-borrowing?status=<?= $key ?>"><?= e($label) ?></a>
        </li>
    <?php endforeach; ?>
</ul>

<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>No</th><th>Peminjam</th><th>Fasilitas</th><th>Tanggal</th><th>Jam</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php if (empty($list)): ?>
                <tr><td colspan="7" class="text-center text-muted">Tidak ada data.</td></tr>
            <?php endif; ?>
            <?php foreach (($list ?? []) as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($row['borrower_name'] ?? '-') ?> <small class="text-muted">(<?= e($row['user_type'] ?? '') ?>)</small></td>
                    <td><?= e($row['facilities'] ?? '-') ?></td>
                    <td><?= e(fmt_date($row['borrow_date'])) ?></td>
                    <td><?= e(fmt_time($row['start_time'])) ?> - <?= e(fmt_time($row['end_time'])) ?></td>
                    <td><?= status_badge($row['status']) ?></td>
                    <td><a class="btn btn-sm btn-dark" href="<?= BASE_URL ?>/admin-borrowing/detail/<?= (int)$row['id'] ?>">Periksa</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>