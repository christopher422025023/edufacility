<?php
// ---------- helper tampilan (dipakai semua view) ----------
if (!function_exists('e')) {
    function e($v): string
    {
        return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('fmt_date')) {
    function fmt_date($d): string
    {
        return $d ? date('d/m/Y', strtotime($d)) : '-';
    }
}
if (!function_exists('fmt_time')) {
    function fmt_time($t): string
    {
        return $t ? substr($t, 0, 5) : '-';
    }
}
if (!function_exists('status_badge')) {
    function status_badge($s): string
    {
        $labels = [
            'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected',
            'returned' => 'Returned', 'cancelled' => 'Cancelled',
            'tersedia' => 'Tersedia', 'tidak_tersedia' => 'Tidak tersedia',
        ];
        return '<span class="status status-' . e($s) . '">' . e($labels[$s] ?? $s) . '</span>';
    }
}
if (!function_exists('inv')) {
    function inv(array $errors, string $key): string
    {
        return isset($errors[$key]) ? ' is-invalid' : '';
    }
}
if (!function_exists('fb')) {
    function fb(array $errors, string $key): string
    {
        return isset($errors[$key]) ? '<div class="invalid-feedback">' . e($errors[$key]) . '</div>' : '';
    }
}

$authUser = Auth::check() ? Auth::user() : null;
$currentPath = trim($_GET['url'] ?? '', '/');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'EduFacility') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<header class="topbar">
    <a class="brand" href="<?= BASE_URL ?>/dashboard">EduFacility</a>
    <?php if ($authUser): ?>
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-dark dropdown-toggle" data-bs-toggle="dropdown">
                <?= e($authUser['name']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text small text-muted"><?= e(ucfirst($authUser['role'])) ?></span></li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>/auth/logout">Keluar</a></li>
            </ul>
        </div>
    <?php endif; ?>
</header>

<div class="app-shell">
    <?php
    if ($authUser) {
        require APP_PATH . '/views/layouts/sidebar_' . ($authUser['role'] === 'admin' ? 'admin' : 'peminjam') . '.php';
    }
    ?>
    <main class="app-content<?= $authUser ? '' : ' app-content-guest' ?>">
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show mt-3" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>