<?php
$pageTitle = 'Edit Fasilitas';
$formAction = BASE_URL . '/admin-facility/update/' . (int)$facility['id'];
$submitLabel = 'Simpan Perubahan';
require APP_PATH . '/views/layouts/header.php';
?>

<h4 class="mt-3 mb-3">Edit Fasilitas</h4>
<?php require APP_PATH . '/views/admin/facilities/_form.php'; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>