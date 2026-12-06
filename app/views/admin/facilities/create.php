<?php
$pageTitle = 'Tambah Fasilitas';
$formAction = BASE_URL . '/admin-facility/store';
$submitLabel = 'Simpan';
require APP_PATH . '/views/layouts/header.php';
?>

<h4 class="mt-3 mb-3">Tambah Fasilitas</h4>
<?php require APP_PATH . '/views/admin/facilities/_form.php'; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>