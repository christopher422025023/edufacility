<?php
$pageTitle = 'Kategori Fasilitas';
require APP_PATH . '/views/layouts/header.php';

$isEdit = !empty($editing);
$action = $isEdit
    ? BASE_URL . '/admin-category/update/' . (int)$editing['id']
    : BASE_URL . '/admin-category/store';
$nameVal = $old['name'] ?? ($editing['name'] ?? '');
$descVal = $old['description'] ?? ($editing['description'] ?? '');
?>

<h4 class="mt-3 mb-3">Kategori Fasilitas</h4>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><?= $isEdit ? 'Edit Kategori' : 'Tambah Kategori' ?></div>
            <div class="card-body">
                <form method="post" action="<?= $action ?>" novalidate>
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama kategori</label>
                        <input type="text" class="form-control<?= inv($errors, 'name') ?>" id="name" name="name" value="<?= e($nameVal) ?>" maxlength="100">
                        <?= fb($errors, 'name') ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="description">Deskripsi</label>
                        <textarea class="form-control<?= inv($errors, 'description') ?>" id="description" name="description" rows="3" maxlength="500"><?= e($descVal) ?></textarea>
                        <?= fb($errors, 'description') ?>
                    </div>
                    <button type="submit" class="btn btn-dark"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?></button>
                    <?php if ($isEdit): ?>
                        <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/admin-category">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr><th>No</th><th>Nama</th><th>Deskripsi</th><th>Fasilitas</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                        <tr><td colspan="5" class="text-center text-muted">Belum ada kategori.</td></tr>
                    <?php endif; ?>
                    <?php foreach (($categories ?? []) as $i => $c): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= e($c['name']) ?></td>
                            <td><?= e($c['description'] ?: '-') ?></td>
                            <td><?= e($c['facility_count'] ?? '-') ?></td>
                            <td class="d-flex gap-1">
                                <a class="btn btn-sm btn-outline-dark" href="<?= BASE_URL ?>/admin-category?edit=<?= (int)$c['id'] ?>">Edit</a>
                                <form method="post" action="<?= BASE_URL ?>/admin-category/delete/<?= (int)$c['id'] ?>" data-confirm="Hapus kategori ini?">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <button type="submit" class="btn btn-sm btn-dark">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>