<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h3>Form Pengajuan</h3>

<?php
$old        = $old ?? [];
$errors     = $errors ?? [];
$facilities = $facilities ?? [];
$selected   = $old['facility_ids'] ?? [];
?>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $msg): ?>
            <div><?= htmlspecialchars($msg) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="<?= BASE_URL ?>/borrowing/store">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf ?? '') ?>">

    <div class="mb-3">
        <label class="form-label">Fasilitas</label>
        <?php foreach ($facilities as $f): ?>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="facility_ids[]"
                       value="<?= (int)$f['id'] ?>" id="facility-<?= (int)$f['id'] ?>"
                       <?= in_array($f['id'], $selected) ? 'checked' : '' ?>>
                <label class="form-check-label" for="facility-<?= (int)$f['id'] ?>">
                    <?= htmlspecialchars($f['name']) ?> - <?= htmlspecialchars($f['location'] ?? '-') ?>
                </label>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="borrow_date" class="form-control"
               value="<?= htmlspecialchars($old['borrow_date'] ?? '') ?>"
               min="<?= date('Y-m-d') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Jam Mulai</label>
        <input type="time" name="start_time" class="form-control"
               value="<?= htmlspecialchars($old['start_time'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Jam Selesai</label>
        <input type="time" name="end_time" class="form-control"
               value="<?= htmlspecialchars($old['end_time'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Keperluan</label>
        <textarea name="purpose" class="form-control" rows="3" required><?= htmlspecialchars($old['purpose'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Jumlah Peserta</label>
        <input type="number" name="participants" class="form-control" min="1"
               value="<?= htmlspecialchars($old['participants'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Organisasi / UKM</label>
        <input type="text" name="organization" class="form-control"
               value="<?= htmlspecialchars($old['organization'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Dosen Pembina</label>
        <input type="text" name="advisor_name" class="form-control"
               value="<?= htmlspecialchars($old['advisor_name'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Nomor Surat / Lampiran</label>
        <input type="text" name="attachment" class="form-control"
               value="<?= htmlspecialchars($old['attachment'] ?? '') ?>">
    </div>

    <button type="submit" class="btn btn-primary">Ajukan</button>
    <a href="<?= BASE_URL ?>/borrowing/history" class="btn btn-secondary">Batal</a>
</form>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
