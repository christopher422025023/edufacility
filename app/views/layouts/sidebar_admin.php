<?php
$menu = [
    ['Dashboard',          'dashboard',        ['dashboard']],
    ['Validasi Pengajuan', 'admin-borrowing',  ['admin-borrowing']],
    ['Data Fasilitas',     'admin-facility',   ['admin-facility']],
    ['Kategori',           'admin-category',   ['admin-category']],
    ['Pengembalian',       'admin-return',     ['admin-return']],
    ['Laporan',            'admin-report',     ['admin-report']],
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