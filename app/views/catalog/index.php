<?php
$pageTitle = 'Katalog Fasilitas';
require APP_PATH . '/views/layouts/header.php';
$list = $facilities ?: [];
?>

<h4 class="mt-3 mb-3">Katalog Fasilitas</h4>

<form method="get" action="<?= BASE_URL ?>/catalog" class="row g-2 mb-4">
    <div class="col-md-4">
        <input type="text" name="q" class="form-control" placeholder="&#128269; Cari fasilitas..." value="<?= e($keyword) ?>">
    </div>
    <div class="col-md-3">
        <select name="category" class="form-select">
            <option value="">Semua kategori</option>
            <?php foreach (($categories ?: []) as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= (int)$categoryId === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            <option value="tersedia" <?= ($status ?? '') === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
            <option value="tidak_tersedia" <?= ($status ?? '') === 'tidak_tersedia' ? 'selected' : '' ?>>Tidak tersedia</option>
        </select>
    </div>
    <div class="col-md-2"><button type="submit" class="btn btn-dark w-100">Cari</button></div>
</form>

<?php if (!$list): ?>
    <p class="text-muted">Fasilitas tidak ditemukan.</p>
<?php endif; ?>

<div class="row g-3">
    <?php foreach ($list as $f): ?>
        <?php $available = $f['status'] === 'tersedia'; ?>
        <div class="col-md-4">
            <div class="card h-100">
                <?php if (!empty($f['photo'])): ?>
                    <img src="<?= BASE_URL ?>/uploads/<?= e($f['photo']) ?>" alt="<?= e($f['name']) ?>" style="height:160px;object-fit:cover">
                <?php else: ?>
                    <div class="placeholder-box" style="height:160px">Tanpa foto</div>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?= e($f['name']) ?></h5>
                    <p class="mb-1 text-muted"><?= e($f['category_name'] ?? '') ?> &middot; Kapasitas <?= (int)$f['capacity'] ?></p>
                    <p class="mb-0"><?= e($f['location'] ?? '-') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <?= status_badge($f['status']) ?>
                    <div>
                        <a class="btn btn-sm btn-outline-dark" href="<?= BASE_URL ?>/catalog/detail/<?= (int)$f['id'] ?>">Detail</a>
                        <?php if ($available): ?>
                            <a class="btn btn-sm btn-dark" href="<?= BASE_URL ?>/borrowing/create/<?= (int)$f['id'] ?>">Ajukan</a>
                        <?php else: ?>
                            <button type="button" class="btn btn-sm btn-dark" disabled>Ajukan</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>