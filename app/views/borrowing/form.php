<?php
$pageTitle = 'Ajukan Peminjaman';
require APP_PATH . '/views/layouts/header.php';
$selected = array_map('intval', (array)($old['facility_ids'] ?? []));
$v = fn($k) => e($old[$k] ?? '');
?>

<h4 class="mt-3 mb-3">Form Pengajuan Peminjaman</h4>

<?php if (isset($errors['conflict'])): ?>
    <div class="conflict-box mb-3">&#9888; <?= e($errors['conflict']) ?></div>
<?php endif; ?>

<form method="post" action="<?= BASE_URL ?>/borrowing/store" id="borrowing-form" novalidate>
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Fasilitas <small class="text-muted">(boleh lebih dari satu)</small></label>
            <div class="border p-2 <?= isset($errors['facility_ids']) ? 'border-danger' : '' ?>" style="max-height:230px;overflow:auto">
                <?php if (empty($facilities)): ?>
                    <span class="text-muted">Tidak ada fasilitas yang tersedia.</span>
                <?php endif; ?>
                <?php foreach (($facilities ?? []) as $f): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="facility_ids[]"
                               id="f<?= (int)$f['id'] ?>" value="<?= (int)$f['id'] ?>"
                               <?= in_array((int)$f['id'], $selected, true) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="f<?= (int)$f['id'] ?>">
                            <?= e($f['name']) ?>
                            <small class="text-muted">(<?= e($f['location'] ?? '-') ?>, kapasitas <?= (int)$f['capacity'] ?>)</small>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (isset($errors['facility_ids'])): ?>
                <div class="text-danger small mt-1"><?= e($errors['facility_ids']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label" for="borrow_date">Tanggal peminjaman</label>
                <input type="date" class="form-control<?= inv($errors, 'borrow_date') ?>" id="borrow_date" name="borrow_date" value="<?= $v('borrow_date') ?>" data-min-today>
                <?= fb($errors, 'borrow_date') ?>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <label class="form-label" for="start_time">Jam mulai</label>
                    <input type="time" class="form-control<?= inv($errors, 'start_time') ?>" id="start_time" name="start_time" value="<?= $v('start_time') ?>">
                    <?= fb($errors, 'start_time') ?>
                </div>
                <div class="col-6">
                    <label class="form-label" for="end_time">Jam selesai</label>
                    <input type="time" class="form-control<?= inv($errors, 'end_time') ?>" id="end_time" name="end_time" value="<?= $v('end_time') ?>">
                    <?= fb($errors, 'end_time') ?>
                </div>
            </div>
            <?php if ($isStudent): ?>
            <div class="mb-3">
                <label class="form-label" for="participants">Jumlah peserta <small class="text-muted">(opsional)</small></label>
                <input type="number" min="1" class="form-control<?= inv($errors, 'participants') ?>" id="participants" name="participants" value="<?= $v('participants') ?>">
                <?= fb($errors, 'participants') ?>
            </div>
            <?php else: ?>
            <div class="mb-3">
                <label class="form-label" for="unit">Unit / Jurusan <small class="text-muted">(terisi otomatis dari profil)</small></label>
                <input type="text" class="form-control" id="unit" value="<?= e($unit ?: '-') ?>" readonly>
            </div>
            <?php endif; ?>
        </div>

        <div class="col-12">
            <label class="form-label" for="purpose">Keperluan</label>
            <textarea class="form-control<?= inv($errors, 'purpose') ?>" id="purpose" name="purpose" rows="3" maxlength="1000"><?= $v('purpose') ?></textarea>
            <?= fb($errors, 'purpose') ?>
        </div>

        <?php if ($isStudent): ?>
        <div class="col-md-4">
            <label class="form-label" for="organization">Organisasi / UKM <small class="text-muted">(opsional)</small></label>
            <input type="text" class="form-control<?= inv($errors, 'organization') ?>" id="organization" name="organization" value="<?= $v('organization') ?>">
            <?= fb($errors, 'organization') ?>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="advisor_name">Dosen pembina <small class="text-muted">(opsional)</small></label>
            <input type="text" class="form-control<?= inv($errors, 'advisor_name') ?>" id="advisor_name" name="advisor_name" value="<?= $v('advisor_name') ?>">
            <?= fb($errors, 'advisor_name') ?>
        </div>
        <?php endif; ?>
        <div class="col-md-4">
            <label class="form-label" for="attachment"><?= $isStudent ? 'Nomor surat / lampiran' : 'Nomor surat tugas' ?> <small class="text-muted">(opsional)</small></label>
            <input type="text" class="form-control<?= inv($errors, 'attachment') ?>" id="attachment" name="attachment" value="<?= $v('attachment') ?>">
            <?= fb($errors, 'attachment') ?>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-dark">Kirim Pengajuan</button>
        <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/catalog">Batal</a>
    </div>
</form>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>