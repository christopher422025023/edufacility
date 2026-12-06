<?php
$pageTitle = 'Riwayat Peminjaman';
require APP_PATH . '/views/layouts/header.php';
$statuses = ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'returned' => 'Returned', 'cancelled' => 'Cancelled'];
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 mb-3">
    <h4 class="mb-0">Riwayat & Status Peminjaman</h4>
    <form method="get" action="<?= BASE_URL ?>/borrowing/history" class="d-flex gap-2">
        <select name="status" class="form-select w-auto" onchange="this.form.submit()">
            <option value="">Semua status</option>
            <?php foreach ($statuses as $key => $label): ?>
                <option value="<?= $key ?>" <?= ($status ?? '') === $key ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
        <select name="sort" class="form-select w-auto" onchange="this.form.submit()">
            <option value="desc" <?= ($sort ?? 'desc') === 'desc' ? 'selected' : '' ?>>Tanggal: terbaru</option>
            <option value="asc" <?= ($sort ?? '') === 'asc' ? 'selected' : '' ?>>Tanggal: terlama</option>
        </select>
        <noscript><button class="btn btn-dark">Terapkan</button></noscript>
    </form>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>No</th><th>Fasilitas</th><th>Tanggal</th><th>Jam</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php if (empty($list)): ?>
                <tr><td colspan="6" class="text-center text-muted">Belum ada pengajuan.</td></tr>
            <?php endif; ?>
            <?php foreach (($list ?? []) as $i => $row): ?>
                <tr data-status="<?= e($row['status']) ?>">
                    <td><?= $i + 1 ?></td>
                    <td><?= e($row['facilities'] ?? '-') ?></td>
                    <td><?= e(fmt_date($row['borrow_date'])) ?></td>
                    <td><?= e(fmt_time($row['start_time'])) ?> - <?= e(fmt_time($row['end_time'])) ?></td>
                    <td><?= status_badge($row['status']) ?></td>
                    <td class="d-flex gap-1">
                        <a class="btn btn-sm btn-outline-dark" href="<?= BASE_URL ?>/borrowing/detail/<?= (int)$row['id'] ?>">Detail</a>
                        <?php if ($row['status'] === 'pending'): ?>
                            <form method="post" action="<?= BASE_URL ?>/borrowing/cancel/<?= (int)$row['id'] ?>" data-confirm="Batalkan pengajuan ini?">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <button type="submit" class="btn btn-sm btn-dark">Batalkan</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<p class="text-muted small">Tombol Batalkan hanya muncul saat status Pending.</p>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>