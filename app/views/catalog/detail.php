<?php
$pageTitle = 'Detail Fasilitas';
require APP_PATH . '/views/layouts/header.php';
$available = $facility['status'] === 'tersedia';
?>

<a href="<?= BASE_URL ?>/catalog" class="btn btn-outline-dark btn-sm mt-3">&larr; Kembali ke katalog</a>

<div class="row g-4 mt-1">
    <div class="col-md-5">
        <?php if (!empty($facility['photo'])): ?>
            <img src="<?= BASE_URL ?>/uploads/<?= e($facility['photo']) ?>" class="img-fluid" alt="<?= e($facility['name']) ?>">
        <?php else: ?>
            <div class="placeholder-box" style="height:240px">Tanpa foto</div>
        <?php endif; ?>
    </div>
    <div class="col-md-7">
        <h4><?= e($facility['name']) ?> <?= status_badge($facility['status']) ?></h4>
        <table class="table mt-3">
            <tr><th style="width:30%">Kategori</th><td><?= e($facility['category_name'] ?? '-') ?></td></tr>
            <tr><th>Lokasi</th><td><?= e($facility['location'] ?: '-') ?></td></tr>
            <tr><th>Kapasitas</th><td><?= (int)$facility['capacity'] ?></td></tr>
            <tr><th>Deskripsi</th><td><?= nl2br(e($facility['description'] ?: '-')) ?></td></tr>
        </table>
        <?php if ($available): ?>
            <a class="btn btn-dark" href="<?= BASE_URL ?>/borrowing/create/<?= (int)$facility['id'] ?>">Ajukan Peminjaman</a>
        <?php else: ?>
            <button class="btn btn-secondary" disabled>Sedang tidak tersedia</button>
        <?php endif; ?>
    </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>