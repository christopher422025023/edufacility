<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h3>Riwayat Peminjaman</h3>

<?php
$list = $list ?? [];
$flash = $flash ?? null;
$csrf = $csrf ?? '';
?>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>

<?php if (empty($list)): ?>
    <p>Belum ada peminjaman.</p>
<?php else: ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Fasilitas</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list as $i => $b): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($b['facility_names'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($b['borrow_date'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($b['start_time'] ?? '-') ?> - <?= htmlspecialchars($b['end_time'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($b['status'] ?? '-') ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/borrowing/detail/<?= (int)$b['id'] ?>" class="btn btn-sm btn-info">Detail</a>

                        <?php if ($b['status'] === 'pending'): ?>
                            <form method="POST" action="<?= BASE_URL ?>/borrowing/cancel/<?= (int)$b['id'] ?>"
                                  style="display:inline"
                                  onsubmit="return confirm('Batalkan peminjaman ini?')">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Batalkan</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
