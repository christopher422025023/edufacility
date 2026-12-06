<?php
$pageTitle = 'Pengembalian Fasilitas';
require APP_PATH . '/views/layouts/header.php';
$tabs = ['approved' => 'Belum dikembalikan', 'returned' => 'Sudah dikembalikan', 'all' => 'Semua'];
?>

<h4 class="mt-3 mb-3">Pengembalian Fasilitas</h4>

<form method="get" action="<?= BASE_URL ?>/admin-return" class="d-flex gap-2 mb-3">
    <select name="status" class="form-select w-auto" onchange="this.form.submit()">
        <?php foreach ($tabs as $key => $label): ?>
            <option value="<?= $key ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="sort" class="form-select w-auto" onchange="this.form.submit()">
        <option value="asc" <?= ($sort ?? 'asc') === 'asc' ? 'selected' : '' ?>>Tanggal: terlama</option>
        <option value="desc" <?= ($sort ?? '') === 'desc' ? 'selected' : '' ?>>Tanggal: terbaru</option>
    </select>
    <noscript><button class="btn btn-dark">Terapkan</button></noscript>
</form>

<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>Peminjam</th><th>Fasilitas</th><th>Tanggal</th><th>Status</th><th>Aksi / Keterangan</th></tr>
        </thead>
        <tbody>
            <?php if (empty($list)): ?>
                <tr><td colspan="5" class="text-center text-muted">Tidak ada data.</td></tr>
            <?php endif; ?>
            <?php foreach (($list ?? []) as $row): ?>
                <tr>
                    <td><?= e($row['borrower_name'] ?? '-') ?> <small class="text-muted">(<?= e($row['user_type'] ?? '') ?>)</small></td>
                    <td><?= e($row['facilities'] ?? '-') ?></td>
                    <td>
                        <?= e(fmt_date($row['borrow_date'])) ?><br>
                        <small class="text-muted"><?= e(fmt_time($row['start_time'])) ?> - <?= e(fmt_time($row['end_time'])) ?></small>
                    </td>
                    <td><?= status_badge($row['status']) ?></td>
                    <td>
                        <?php if ($row['status'] === 'approved'): ?>
                            <details class="inline-action">
                                <summary class="btn btn-sm btn-dark">Tandai Dikembalikan</summary>
                                <form method="post" action="<?= BASE_URL ?>/admin-return/markReturned/<?= (int)$row['id'] ?>">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <select name="condition_status" class="form-select form-select-sm mb-2" required>
                                        <?php foreach ($conditions as $value => $label): ?>
                                            <option value="<?= e($value) ?>"><?= e($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <textarea name="note" class="form-control form-control-sm mb-2" rows="2" maxlength="500"
                                              placeholder="Catatan (wajib jika rusak)"></textarea>
                                    <button type="submit" class="btn btn-sm btn-outline-dark">Simpan</button>
                                </form>
                            </details>
                        <?php else: ?>
                            &mdash; Dikembalikan <?= e(fmt_date($row['returned_at'] ?? null)) ?><br>
                            Kondisi: <?= e($conditions[$row['condition_status'] ?? ''] ?? ($row['condition_status'] ?? '-')) ?>
                            <?php if (!empty($row['return_note'])): ?><br>Catatan: <?= e($row['return_note']) ?><?php endif; ?>
                            <?php if (!empty($row['return_admin_name'])): ?><br><small class="text-muted">Dicatat oleh <?= e($row['return_admin_name']) ?></small><?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>