<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h3>Form Pengajuan</h3>

<?php
$old = $old ?? [];
$errors = $errors ?? [];
$facilities = $facilities ?? [];
?>

<form method="POST" action="<?= BASE_URL ?>/borrowing/store">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf ?? '') ?>">

    <div class="mb-3">
        <label class="form-label">Fasilitas</label>
        <?php if (!empty($errors['facility_ids'])): ?>
            <div class="text-danger mb-2"><?= htmlspecialchars($errors['facility_ids']) ?></div>
        <?php endif; ?>
        <div class="border rounded p-3">
            <?php foreach ($facilities as $f): ?>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="facility_ids[]"
                           value="<?= (int)$f['id'] ?>" id="facility-<?= (int)$f['id'] ?>"
                           <?= in_array((int)$f['id'], (array)($old['facility_ids'] ?? []), true) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="facility-<?= (int)$f['id'] ?>">
                        <?= htmlspecialchars($f['name'] ?? '-') ?>
                        <?= !empty($f['location']) ? ' - ' . htmlspecialchars($f['location']) : '' ?>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="borrow_date" class="form-control"
               value="<?= htmlspecialchars($old['borrow_date'] ?? '') ?>"
               min="<?= date('Y-m-d') ?>" required>
        <?php if (!empty($errors['borrow_date'])): ?>
            <div class="text-danger"><?= htmlspecialchars($errors['borrow_date']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label>Jam Mulai</label>
        <input type="time" name="start_time" class="form-control"
               value="<?= htmlspecialchars($old['start_time'] ?? '') ?>" required>
        <?php if (!empty($errors['start_time'])): ?>
            <div class="text-danger"><?= htmlspecialchars($errors['start_time']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label>Jam Selesai</label>
        <input type="time" name="end_time" class="form-control"
               value="<?= htmlspecialchars($old['end_time'] ?? '') ?>" required>
        <?php if (!empty($errors['end_time'])): ?>
            <div class="text-danger"><?= htmlspecialchars($errors['end_time']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label>Keperluan</label>
        <textarea name="purpose" class="form-control" rows="3" required><?= htmlspecialchars($old['purpose'] ?? '') ?></textarea>
        <?php if (!empty($errors['purpose'])): ?>
            <div class="text-danger"><?= htmlspecialchars($errors['purpose']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label>Jumlah Peserta</label>
        <input type="number" name="participants" class="form-control" min="1" max="100000"
               value="<?= htmlspecialchars($old['participants'] ?? '') ?>">
        <?php if (!empty($errors['participants'])): ?>
            <div class="text-danger"><?= htmlspecialchars($errors['participants']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label>Organisasi / UKM</label>
        <input type="text" name="organization" class="form-control"
               value="<?= htmlspecialchars($old['organization'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label>Dosen Pembina</label>
        <input type="text" name="advisor_name" class="form-control"
               value="<?= htmlspecialchars($old['advisor_name'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label>Nomor Surat / Lampiran</label>
        <input type="text" name="attachment" class="form-control"
               value="<?= htmlspecialchars($old['attachment'] ?? '') ?>">
    </div>

    <button type="submit" class="btn btn-primary">Ajukan</button>
    <a href="<?= BASE_URL ?>/borrowing/history" class="btn btn-secondary">Batal</a>
</form>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
