<?php
$pageTitle = 'Detail Validasi';
require APP_PATH . '/views/layouts/header.php';
$id = (int)$borrowing['id'];
?>

<h4 class="mt-3 mb-3">Detail Validasi Pengajuan #<?= $id ?></h4>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">Detail Pengajuan</div>
            <table class="table mb-0">
                <tr><th style="width:35%">Peminjam</th><td><?= e($borrowing['borrower_name']) ?> (<?= e($borrowing['user_type']) ?>)</td></tr>
                <tr><th>NIM / NIP</th><td><?= e($borrowing['identity_number']) ?></td></tr>
                <tr><th>Unit / Jurusan</th><td><?= e($borrowing['unit'] ?: '-') ?></td></tr>
                <tr><th>Fasilitas</th><td>
                    <?php foreach (($items ?? []) as $it): ?>
                        <?= e($it['facility_name'] ?? '-') ?> (<?= (int)($it['quantity'] ?? 1) ?>)<br>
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
        <?php if (!empty($conflicts)): ?>
            <div class="alert alert-danger"><strong>Cek jadwal bentrok:</strong> &#10006; Bentrok pada: <strong><?= e(implode(', ', $conflicts)) ?></strong></div>
        <?php else: ?>
            <div class="alert alert-success"><strong>Cek jadwal bentrok:</strong> &#10004; Tidak ada bentrok</div>
        <?php endif; ?>

        <?php if ($borrowing['status'] === 'pending'): ?>
            <form method="post">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <label class="form-label" for="note">Catatan admin <small class="text-muted">(wajib jika menolak)</small></label>
                <textarea class="form-control mb-3" id="note" name="note" rows="4" maxlength="500"></textarea>

                <button type="submit" class="btn btn-dark" formaction="<?= BASE_URL ?>/admin-borrowing/approve/<?= $id ?>"
                        <?= !empty($conflicts) ? 'disabled' : '' ?>>Setujui</button>
                <button type="submit" class="btn btn-outline-dark" formaction="<?= BASE_URL ?>/admin-borrowing/reject/<?= $id ?>"
                        onclick="return confirm('Tolak pengajuan ini?')">Tolak</button>
                <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/admin-borrowing">Kembali</a>
            </form>
        <?php else: ?>
            <div class="card">
                <div class="card-header">Keputusan</div>
                <div class="card-body">
                    <?php if (!empty($approval)): ?>
                        <p class="mb-1">Keputusan: <strong><?= e($approval['decision']) ?></strong></p>
                        <p class="mb-1">Oleh: <?= e($approval['admin_name'] ?? '-') ?></p>
                        <p class="mb-1">Waktu: <?= e($approval['decided_at']) ?></p>
                        <p class="mb-0">Catatan: <?= e($approval['note'] ?: '-') ?></p>
                    <?php else: ?>
                        <p class="mb-0 text-muted">Tidak ada data keputusan (status: <?= e($borrowing['status']) ?>).</p>
                    <?php endif; ?>
                </div>
            </div>
            <a class="btn btn-outline-dark mt-3" href="<?= BASE_URL ?>/admin-borrowing">Kembali</a>
        <?php endif; ?>
    </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>