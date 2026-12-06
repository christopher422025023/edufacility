<?php
$menu = [
    ['Dashboard',          'dashboard',         ['dashboard']],
    ['Katalog Fasilitas',  'catalog',           ['catalog']],
    ['Ajukan Peminjaman',  'borrowing/create',  ['borrowing/create', 'borrowing/store']],
    ['Riwayat Peminjaman', 'borrowing/history', ['borrowing/history', 'borrowing/detail']],
];
?>
<nav class="sidebar">
    <ul>
        <?php foreach ($menu as [$label, $href, $prefixes]): ?>
            <?php
            $active = false;
            foreach ($prefixes as $p) {
                if (strpos($currentPath, $p) === 0) { $active = true; }
            }
            ?>
            <li><a class="<?= $active ? 'active' : '' ?>" href="<?= BASE_URL . '/' . $href ?>"><?= e($label) ?></a></li>
        <?php endforeach; ?>
        <li><a href="<?= BASE_URL ?>/auth/logout">Keluar</a></li>
    </ul>
</nav>
