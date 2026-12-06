<?php
$pageTitle = 'Laporan Peminjaman';
require APP_PATH . '/views/layouts/header.php';
$qs = http_build_query(['from' => $from, 'to' => $to, 'status' => $status]);
?>

<h4 class="mt-3 mb-3">Laporan Peminjaman</h4>

<form method="get" action="<?= BASE_URL ?>/admin-report" class="row g-2 mb-3 no-print">
    <div class="col-6 col-md-3">
        <label class="form-label small mb-1" for="from">Dari tanggal</label>
        <input type="date" id="from" name="from" class="form-control" value="<?= e($from) ?>">
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label small mb-1" for="to">Sampai tanggal</label>
        <input type="date" id="to" name="to" class="form-control" value="<?= e($to) ?>">
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label small mb-1" for="status">Status</label>
        <select id="status" name="status" class="form-select">
            <option value="">Semua status</option>
            <?php foreach ($statuses as $s): ?>
                <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e(ucfirst($s)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-6 col-md-3 d-flex align-items-end gap-2">
        <button class="btn btn-dark" type="submit">Tampilkan</button>
        <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/admin-report/export?<?= e($qs) ?>">Ekspor CSV</a>
        <button class="btn btn-outline-dark" type="button" onclick="window.print()">Cetak</button>
    </div>
</form>

<p class="text-muted">
    Periode <?= e(fmt_date($from)) ?> s/d <?= e(fmt_date($to)) ?> &middot; Total <strong><?= count($list) ?></strong> pengajuan
    (<?php
    $parts = [];
    foreach ($summary as $k => $v) { $parts[] = e(ucfirst($k)) . ': ' . (int)$v; }
    echo implode(', ', $parts);
    ?>)
</p>

<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>No</th><th>Tanggal</th><th>Jam</th><th>Peminjam</th><th>Fasilitas</th><th>Keperluan</th><th>Status</th></tr>
        </thead>
        <tbody>
            <?php if (empty($list)): ?>
                <tr><td colspan="7" class="text-center text-muted">Tidak ada data pada periode ini.</td></tr>
            <?php endif; ?>
            <?php foreach ($list as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e(fmt_date($row['borrow_date'])) ?></td>
                    <td><?= e(fmt_time($row['start_time'])) ?> - <?= e(fmt_time($row['end_time'])) ?></td>
                    <td><?= e($row['borrower_name']) ?> <small class="text-muted">(<?= e($row['identity_number']) ?>)</small></td>
                    <td><?= e($row['facilities'] ?? '-') ?></td>
                    <td><?= e($row['purpose']) ?></td>
                    <td><?= status_badge($row['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
