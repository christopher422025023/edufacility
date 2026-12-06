<?php
$pageTitle = 'Register - EduFacility';
require APP_PATH . '/views/layouts/header.php';

$textFields = [
    ['name',            'Nama lengkap',              'text'],
    ['identity_number', 'NIM / NIP',                 'text'],
    ['email',           'Email',                     'email'],
    ['unit',            'Unit / Jurusan (opsional)', 'text'],
    ['phone',           'No. HP (opsional)',         'text'],
];
?>

<div class="card mt-4">
    <div class="card-header text-center">REGISTER</div>
    <div class="card-body">
        <form method="post" action="<?= BASE_URL ?>/auth/register" novalidate>
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

            <?php foreach ($textFields as [$key, $label, $type]): ?>
                <?php if ($key === 'identity_number'): ?>
                    <div class="mb-3">
                        <label class="form-label" for="user_type">Tipe pengguna</label>
                        <select class="form-select<?= inv($errors, 'user_type') ?>" id="user_type" name="user_type" required>
                            <option value="">Pilih tipe pengguna</option>
                            <?php foreach ($userTypes as $value => $text): ?>
                                <option value="<?= e($value) ?>" <?= ($old['user_type'] ?? '') === $value ? 'selected' : '' ?>><?= e($text) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= fb($errors, 'user_type') ?>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label" for="<?= $key ?>"><?= e($label) ?></label>
                    <input type="<?= $type ?>" class="form-control<?= inv($errors, $key) ?>" id="<?= $key ?>"
                           name="<?= $key ?>" value="<?= e($old[$key] ?? '') ?>">
                    <?= fb($errors, $key) ?>
                </div>
            <?php endforeach; ?>

            <div class="mb-3">
                <label class="form-label" for="password">Password <small class="text-muted">(minimal 8 karakter)</small></label>
                <input type="password" class="form-control<?= inv($errors, 'password') ?>" id="password" name="password">
                <?= fb($errors, 'password') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password_confirm">Konfirmasi password</label>
                <input type="password" class="form-control<?= inv($errors, 'password_confirm') ?>" id="password_confirm" name="password_confirm">
                <?= fb($errors, 'password_confirm') ?>
            </div>

            <button type="submit" class="btn btn-dark w-100">Daftar</button>
        </form>

        <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="<?= BASE_URL ?>/auth/login">Login</a></p>
    </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>