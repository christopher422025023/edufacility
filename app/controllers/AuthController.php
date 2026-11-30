<?php
// Autentikasi: login, register (khusus peminjam), logout
class AuthController extends Controller
{
    const USER_TYPES = ['mahasiswa' => 'Mahasiswa', 'staff' => 'Staff', 'dosen' => 'Dosen'];

    private User $users;

    public function __construct()
    {
        $this->users = new User();
    }

    // GET/POST /auth/login
    public function login()
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->renderLogin();
            return;
        }

        $this->verifyCsrf('auth/login');

        $identifier = trim($_POST['identifier'] ?? '');   // NIM / NIP / email
        $password = $_POST['password'] ?? '';

        if ($identifier === '' || $password === '') {
            $this->renderLogin($identifier, 'NIM / NIP / email dan password wajib diisi.', 422);
            return;
        }
        if (strlen($identifier) > 100 || strlen($password) > 72) {
            $this->renderLogin($identifier, 'Data login tidak valid.', 422);
            return;
        }

        // Pesan error sengaja sama agar tidak membocorkan akun mana yang ada
        $user = $this->users->findByLogin($identifier);
        if (!$user || !password_verify($password, $user['password'])) {
            $this->renderLogin($identifier, 'NIM / NIP / email atau password salah.', 401);
            return;
        }

        Auth::login($user);   // simpan session (id, name, role) + regenerate session id
        $this->redirect('dashboard');
    }

    // GET/POST /auth/register
    public function register()
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->renderRegister();
            return;
        }

        $this->verifyCsrf('auth/register');

        $in = [
            'name'             => trim($_POST['name'] ?? ''),
            'user_type'        => $_POST['user_type'] ?? '',
            'identity_number'  => trim($_POST['identity_number'] ?? ''),
            'email'            => strtolower(trim($_POST['email'] ?? '')),
            'unit'             => trim($_POST['unit'] ?? ''),
            'phone'            => trim($_POST['phone'] ?? ''),
            'password'         => $_POST['password'] ?? '',
            'password_confirm' => $_POST['password_confirm'] ?? '',
        ];

        $errors = $this->validateRegister($in);

        // Cek duplikat (pesan spesifik per field)
        if (!isset($errors['email']) && $this->users->findByLogin($in['email'])) {
            $errors['email'] = 'Email sudah terdaftar.';
        }
        if (!isset($errors['identity_number']) && $this->users->findByLogin($in['identity_number'])) {
            $errors['identity_number'] = 'NIM / NIP sudah terdaftar.';
        }
        if ($errors) {
            $this->renderRegister($in, $errors, 422);
            return;
        }

        try {
            $this->users->create([
                'name'            => $in['name'],
                'email'           => $in['email'],
                'identity_number' => $in['identity_number'],
                'password'        => password_hash($in['password'], PASSWORD_DEFAULT),
                'role'            => 'peminjam',          // role tidak pernah diambil dari form
                'user_type'       => $in['user_type'],
                'unit'            => $in['unit'] !== '' ? $in['unit'] : null,
                'phone'           => $in['phone'] !== '' ? $in['phone'] : null,
            ]);
        } catch (PDOException $e) {
            if ((string)$e->getCode() === '23000') {      // unique key (jaga-jaga race condition)
                $this->renderRegister($in, ['email' => 'Email atau NIM / NIP sudah terdaftar.'], 422);
                return;
            }
            throw $e;
        }

        $this->flash('success', 'Registrasi berhasil, silakan login.');
        $this->redirect('auth/login');
    }

    // GET /auth/logout
    public function logout()
    {
        Auth::logout();
        $this->redirect('auth/login');
    }

    private function validateRegister(array $in): array
    {
        $e = [];
        if ($in['name'] === '') {
            $e['name'] = 'Nama lengkap wajib diisi.';
        } elseif (strlen($in['name']) > 100) {
            $e['name'] = 'Nama maksimal 100 karakter.';
        }

        if (!isset(self::USER_TYPES[$in['user_type']])) {
            $e['user_type'] = 'Pilih tipe pengguna.';
        }

        if (!preg_match('/^[0-9]{5,30}$/', $in['identity_number'])) {
            $e['identity_number'] = 'NIM / NIP harus berupa angka (5-30 digit).';
        }

        if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)) {
            $e['email'] = 'Format email tidak valid.';
        } elseif (strlen($in['email']) > 100) {
            $e['email'] = 'Email maksimal 100 karakter.';
        }

        if (strlen($in['unit']) > 100) {
            $e['unit'] = 'Unit / jurusan maksimal 100 karakter.';
        }
        if ($in['phone'] !== '' && !preg_match('/^\+?[0-9]{8,15}$/', $in['phone'])) {
            $e['phone'] = 'Nomor HP tidak valid (8-15 digit).';
        }

        if (strlen($in['password']) < 8) {
            $e['password'] = 'Password minimal 8 karakter.';
        } elseif (strlen($in['password']) > 72) {
            $e['password'] = 'Password maksimal 72 karakter.';
        } elseif ($in['password'] !== $in['password_confirm']) {
            $e['password_confirm'] = 'Konfirmasi password tidak sama.';
        }
        return $e;
    }

    private function renderLogin(string $identifier = '', ?string $error = null, int $status = 200): void
    {
        http_response_code($status);
        $this->view('auth/login', [
            'csrf'       => $this->csrfToken(),
            'identifier' => $identifier,
            'error'      => $error,
            'flash'      => $this->pullFlash(),
        ]);
    }

    private function renderRegister(array $old = [], array $errors = [], int $status = 200): void
    {
        unset($old['password'], $old['password_confirm']);   // jangan kirim balik password
        http_response_code($status);
        $this->view('auth/register', [
            'csrf'      => $this->csrfToken(),
            'old'       => $old,
            'errors'    => $errors,
            'userTypes' => self::USER_TYPES,
        ]);
    }

    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    private function verifyCsrf(string $backRoute): void
    {
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
            $this->flash('danger', 'Sesi formulir tidak valid, silakan coba lagi.');
            $this->redirect($backRoute);
        }
    }

    private function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    private function pullFlash(): ?array
    {
        $f = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $f;
    }
}