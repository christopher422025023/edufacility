<?php
$pageTitle = 'Data Fasilitas';
require APP_PATH . '/views/layouts/header.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 mb-3">
    <h4 class="mb-0">Data Fasilitas</h4>
    <a class="btn btn-dark" href="<?= BASE_URL ?>/admin-facility/create">+ Tambah Fasilitas</a>
</div>

<form method="get" action="<?= BASE_URL ?>/admin-facility" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="q" class="form-control" placeholder="Cari fasilitas..." value="<?= e($keyword) ?>">
    </div>
    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">Semua kategori</option>
            <?php foreach (($categories ?? []) as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= (int)$categoryId === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3"><button type="submit" class="btn btn-outline-dark w-100">Cari</button></div>
</form>

<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>No</th><th>Foto</th><th>Nama</th><th>Kategori</th><th>Kapasitas</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php if (empty($facilities)): ?>
                <tr><td colspan="7" class="text-center text-muted">Fasilitas tidak ditemukan.</td></tr>
            <?php endif; ?>
            <?php foreach (($facilities ?? []) as $i => $f): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <?php if (!empty($f['photo'])): ?>
                            <img src="<?= BASE_URL ?>/uploads/<?= e($f['photo']) ?>" alt="" width="48" height="48" style="object-fit:cover">
                        <?php else: ?>
                            <div class="placeholder-box" style="width:48px;height:48px;font-size:10px">-</div>
                        <?php endif; ?>
                    </td>
                    <td><?= e($f['name']) ?><br><small class="text-muted"><?= e($f['location'] ?? '') ?></small></td>
                    <td><?= e($f['category_name'] ?? '-') ?></td>
                    <td><?= (int)$f['capacity'] ?></td>
                    <td><?= status_badge($f['status']) ?></td>
                    <td class="d-flex gap-1">
                        <a class="btn btn-sm btn-outline-dark" href="<?= BASE_URL ?>/admin-facility/edit/<?= (int)$f['id'] ?>">Edit</a>
                        <form method="post" action="<?= BASE_URL ?>/admin-facility/delete/<?= (int)$f['id'] ?>" data-confirm="Hapus fasilitas ini?">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <button type="submit" class="btn btn-sm btn-dark">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>