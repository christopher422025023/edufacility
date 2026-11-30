
<?php require APP_PATH . '/views/layouts/header.php'; ?>

<h3>Katalog Fasilitas</h3>

<form method="GET" action="">
    <input
        type="text"
        name="search"
        placeholder="Cari fasilitas..."
        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
    >

    <select name="category">
        <option value="">Semua Kategori</option>

        <?php foreach ($categories as $category): ?>
            <option
                value="<?= $category['id'] ?>"
                <?= (($_GET['category'] ?? '') == $category['id']) ? 'selected' : '' ?>
            >
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Cari</button>
</form>

<div class="catalog-list">
    <?php foreach ($facilities as $facility): ?>
        <div class="facility-card">

            <?php if (!empty($facility['photo'])): ?>
                <img
                    src="<?= BASE_URL ?>/public/uploads/<?= htmlspecialchars($facility['photo']) ?>"
                    alt="<?= htmlspecialchars($facility['name']) ?>"
                    width="200"
                >
            <?php endif; ?>

            <h4><?= htmlspecialchars($facility['name']) ?></h4>

            <p>Lokasi: <?= htmlspecialchars($facility['location'] ?? '-') ?></p>

            <p>Kapasitas: <?= htmlspecialchars((string) $facility['capacity']) ?></p>

            <p><?= htmlspecialchars($facility['description'] ?? '-') ?></p>

            <p>Status: <?= htmlspecialchars($facility['status']) ?></p>

        </div>
    <?php endforeach; ?>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
