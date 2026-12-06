<?php
// Variabel dari view pemanggil: $formAction, $submitLabel
// Variabel dari controller: $facility (null saat tambah), $categories, $statuses, $errors, $old, $csrf
$v = fn($k) => e($old[$k] ?? '');
$currentPhoto = $facility['photo'] ?? null;
?>
<form method="post" action="<?= $formAction ?>" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <div class="row g-3">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label" for="name">Nama fasilitas</label>
                <input type="text" class="form-control<?= inv($errors, 'name') ?>" id="name" name="name" value="<?= $v('name') ?>" maxlength="100">
                <?= fb($errors, 'name') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="category_id">Kategori</label>
                <select class="form-select<?= inv($errors, 'category_id') ?>" id="category_id" name="category_id">
                    <option value="">Pilih kategori</option>
                    <?php foreach (($categories ?? []) as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= (int)($old['category_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= fb($errors, 'category_id') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="capacity">Kapasitas</label>
                <input type="number" min="1" class="form-control<?= inv($errors, 'capacity') ?>" id="capacity" name="capacity" value="<?= $v('capacity') ?>">
                <?= fb($errors, 'capacity') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="location">Lokasi</label>
                <input type="text" class="form-control<?= inv($errors, 'location') ?>" id="location" name="location" value="<?= $v('location') ?>" maxlength="100">
                <?= fb($errors, 'location') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select<?= inv($errors, 'status') ?>" id="status" name="status">
                    <option value="">Pilih status</option>
                    <?php foreach (($statuses ?? []) as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= ($old['status'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= fb($errors, 'status') ?>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea class="form-control<?= inv($errors, 'description') ?>" id="description" name="description" rows="5" maxlength="1000"><?= $v('description') ?></textarea>
                <?= fb($errors, 'description') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="photo-input">Foto <small class="text-muted">(JPG / PNG / WEBP, maksimal 2 MB)</small></label>
                <input type="file" class="form-control<?= inv($errors, 'photo') ?>" id="photo-input" name="photo" accept="image/jpeg,image/png,image/webp">
                <?= fb($errors, 'photo') ?>
                <?php if ($currentPhoto): ?>
                    <p class="small text-muted mt-2 mb-1">Foto saat ini (kosongkan jika tidak ingin mengganti):</p>
                    <img src="<?= BASE_URL ?>/uploads/<?= e($currentPhoto) ?>" alt="" class="img-thumbnail" style="max-height:140px">
                <?php endif; ?>
                <img id="photo-preview" class="img-thumbnail d-none mt-2" alt="Pratinjau" style="max-height:140px">
            </div>
        </div>
    </div>

    <div class="mt-3">
        <button type="submit" class="btn btn-dark"><?= e($submitLabel) ?></button>
        <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/admin-facility">Batal</a>
    </div>
</form>