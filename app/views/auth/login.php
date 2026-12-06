<?php
$pageTitle = 'Login - EduFacility';
require APP_PATH . '/views/layouts/header.php';
?>

<div class="card mt-4">
    <div class="card-header text-center">LOGIN</div>
    <div class="card-body">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/auth/login" novalidate>
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

            <div class="mb-3">
                <label class="form-label" for="identifier">NIM / NIP / Email</label>
                <input type="text" class="form-control" id="identifier" name="identifier"
                       value="<?= e($identifier ?? '') ?>" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-dark w-100">Masuk</button>
        </form>

        <p class="text-center mt-3 mb-0">Belum punya akun? <a href="<?= BASE_URL ?>/auth/register">Daftar</a></p>
    </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>