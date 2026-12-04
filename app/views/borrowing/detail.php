<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h3>Detail Peminjaman</h3>

<?php
$borrowing = $borrowing ?? [];
$items = $items ?? [];
$approval = $approval ?? null;
$flash = $flash ?? null;
$csrf = $csrf ?? '';
?>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>

<table class="table table-bordered">
    <tr>
        <th width="200">Fasilitas</th>
        <td>
            <?php foreach ($items as $item): ?>
                <div><?= htmlspecialchars($item['facility_name'] ?? '-') ?> - <?= htmlspecialchars($item['facility_location'] ?? '-') ?></div>
            <?php endforeach; ?>
            <?php if (!$items): ?>
                -
            <?php endif; ?>
        </td>
    </tr>
    <tr>
        <th>Tanggal</th>
        <td><?= htmlspecialchars($borrowing['borrow_date'] ?? '-') ?></td>
    </tr>
    <tr>
        <th>Jam</th>
        <td><?= htmlspecialchars($borrowing['start_time'] ?? '-') ?> - <?= htmlspecialchars($borrowing['end_time'] ?? '-') ?></td>
    </tr>
    <tr>
        <th>Keperluan</th>
        <td><?= htmlspecialchars($borrowing['purpose'] ?? '-') ?></td>
    </tr>
    <tr>
        <th>Dosen Pembina</th>
        <td><?= htmlspecialchars(!empty($borrowing['advisor_name']) ? $borrowing['advisor_name'] : '-') ?></td>
    </tr>
    <tr>
        <th>Status</th>
        <td><?= htmlspecialchars($borrowing['status'] ?? '-') ?></td>
    </tr>
    <tr>
        <th>Catatan Admin</th>
        <td><?= $approval && !empty($approval['note']) ? htmlspecialchars($approval['note']) : '-' ?></td>
    </tr>
</table>

<a href="<?= BASE_URL ?>/borrowing/history" class="btn btn-secondary">Kembali</a>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
