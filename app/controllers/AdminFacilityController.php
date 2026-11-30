<?php
// Admin: kelola fasilitas (CRUD + upload foto)
class AdminFacilityController extends Controller
{
    const STATUSES = ['tersedia' => 'Tersedia', 'tidak_tersedia' => 'Tidak tersedia'];
    const PHOTO_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    const PHOTO_MAX = 2097152;   // 2 MB

    private Facility $facilities;
    private Category $categories;

    public function __construct()
    {
        Auth::requireRole('admin');
        $this->facilities = new Facility();
        $this->categories = new Category();
    }

    // GET /admin-facility  (?q=kata kunci&category=id)
    public function index()
    {
        $keyword = trim($_GET['q'] ?? '');
        $categoryId = isset($_GET['category']) && ctype_digit($_GET['category']) ? (int)$_GET['category'] : null;

        $this->view('admin/facilities/index', [
            'facilities' => $this->facilities->all($keyword !== '' ? $keyword : null, $categoryId),
            'categories' => $this->categories->all(),
            'keyword'    => $keyword,
            'categoryId' => $categoryId,
            'csrf'       => $this->csrfToken(),
            'flash'      => $this->pullFlash(),
        ]);
    }

    // GET /admin-facility/create
    public function create()
    {
        $this->renderForm('admin/facilities/create', null, [], []);
    }

    // POST /admin-facility/store
    public function store()
    {
        $this->requirePost();
        $this->verifyCsrf();

        $in = $this->input();
        $errors = $this->validate($in);
        if ($err = $this->validatePhoto()) {
            $errors['photo'] = $err;
        }
        if ($errors) {
            $this->renderForm('admin/facilities/create', null, $errors, $in, 422);
            return;
        }

        $photo = $this->hasUpload() ? $this->savePhoto() : null;
        if ($this->hasUpload() && $photo === null) {
            $this->renderForm('admin/facilities/create', null, ['photo' => 'Foto gagal disimpan.'], $in, 500);
            return;
        }

        try {
            $this->facilities->create($in + ['photo' => $photo]);
        } catch (Throwable $e) {
            $this->deletePhoto($photo);   // jangan tinggalkan file yatim
            throw $e;
        }

        $this->flash('success', 'Fasilitas berhasil ditambahkan.');
        $this->redirect('admin-facility');
    }

    // GET /admin-facility/edit/{id}
    public function edit($id = 0)
    {
        $facility = $this->facilities->find((int)$id);
        if (!$facility) {
            $this->notFound();
            return;
        }
        $this->renderForm('admin/facilities/edit', $facility, [], $facility);
    }

    // POST /admin-facility/update/{id}
    public function update($id = 0)
    {
        $this->requirePost();
        $this->verifyCsrf();

        $id = (int)$id;
        $facility = $this->facilities->find($id);
        if (!$facility) {
            $this->notFound();
            return;
        }

        $in = $this->input();
        $errors = $this->validate($in);
        if ($err = $this->validatePhoto()) {
            $errors['photo'] = $err;
        }
        if ($errors) {
            $this->renderForm('admin/facilities/edit', $facility, $errors, $in + ['id' => $id], 422);
            return;
        }

        $photo = $facility['photo'];
        $newPhoto = null;
        if ($this->hasUpload()) {
            $newPhoto = $this->savePhoto();
            if ($newPhoto === null) {
                $this->renderForm('admin/facilities/edit', $facility, ['photo' => 'Foto gagal disimpan.'], $in + ['id' => $id], 500);
                return;
            }
            $photo = $newPhoto;
        }

        try {
            $this->facilities->update($id, $in + ['photo' => $photo]);
        } catch (Throwable $e) {
            $this->deletePhoto($newPhoto);
            throw $e;
        }
        if ($newPhoto !== null) {
            $this->deletePhoto($facility['photo']);   // hapus foto lama setelah berhasil
        }

        $this->flash('success', 'Fasilitas berhasil diperbarui.');
        $this->redirect('admin-facility');
    }

    // POST /admin-facility/delete/{id}
    public function delete($id = 0)
    {
        $this->requirePost();
        $this->verifyCsrf();

        $id = (int)$id;
        $facility = $this->facilities->find($id);
        if (!$facility) {
            $this->notFound();
            return;
        }

        try {
            $this->facilities->delete($id);
            $this->deletePhoto($facility['photo']);
            $this->flash('success', 'Fasilitas berhasil dihapus.');
        } catch (PDOException $e) {
            if ((string)$e->getCode() === '23000') {   // FK RESTRICT dari borrowing_details
                $this->flash('danger', 'Fasilitas tidak bisa dihapus karena sudah pernah dipinjam. Ubah statusnya menjadi "Tidak tersedia" sebagai gantinya.');
            } else {
                throw $e;
            }
        }
        $this->redirect('admin-facility');
    }

    // ---------- helper input & validasi ----------

    private function input(): array
    {
        return [
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'name'        => trim($_POST['name'] ?? ''),
            'location'    => trim($_POST['location'] ?? ''),
            'capacity'    => trim($_POST['capacity'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'status'      => $_POST['status'] ?? '',
        ];
    }

    private function validate(array $in): array
    {
        $e = [];
        if ($in['name'] === '') {
            $e['name'] = 'Nama fasilitas wajib diisi.';
        } elseif (strlen($in['name']) > 100) {
            $e['name'] = 'Nama fasilitas maksimal 100 karakter.';
        }

        if ($in['category_id'] <= 0 || !$this->categories->find($in['category_id'])) {
            $e['category_id'] = 'Pilih kategori yang valid.';
        }

        if (strlen($in['location']) > 100) {
            $e['location'] = 'Lokasi maksimal 100 karakter.';
        }

        if (!ctype_digit($in['capacity']) || (int)$in['capacity'] < 1 || (int)$in['capacity'] > 100000) {
            $e['capacity'] = 'Kapasitas harus angka antara 1 dan 100000.';
        }

        if (strlen($in['description']) > 1000) {
            $e['description'] = 'Deskripsi maksimal 1000 karakter.';
        }

        if (!isset(self::STATUSES[$in['status']])) {
            $e['status'] = 'Pilih status fasilitas.';
        }
        return $e;
    }

    // ---------- helper foto ----------

    private function hasUpload(): bool
    {
        return isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE;
    }

    // Mengembalikan pesan error, atau null jika foto valid / tidak diunggah
    private function validatePhoto(): ?string
    {
        if (!$this->hasUpload()) {
            return null;
        }
        $f = $_FILES['photo'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            return 'Upload foto gagal, silakan coba lagi.';
        }
        if ($f['size'] > self::PHOTO_MAX) {
            return 'Ukuran foto maksimal 2 MB.';
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);   // cek isi file, bukan ekstensi
        if (!isset(self::PHOTO_TYPES[$mime])) {
            return 'Format foto harus JPG, PNG, atau WEBP.';
        }
        return null;
    }

    private function uploadDir(): string
    {
        return dirname(APP_PATH) . '/public/uploads';
    }

    // Simpan dengan nama acak; hanya nama file yang disimpan di database
    private function savePhoto(): ?string
    {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['photo']['tmp_name']);
        $name = bin2hex(random_bytes(12)) . '.' . self::PHOTO_TYPES[$mime];
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $this->uploadDir() . '/' . $name)) {
            return null;
        }
        return $name;
    }

    private function deletePhoto(?string $name): void
    {
        if (!$name) {
            return;
        }
        $path = $this->uploadDir() . '/' . basename($name);
        if (is_file($path)) {
            unlink($path);
        }
    }

    // ---------- helper umum ----------

    private function renderForm(string $view, ?array $facility, array $errors, array $old, int $status = 200): void
    {
        http_response_code($status);
        $this->view($view, [
            'facility'   => $facility,
            'categories' => $this->categories->all(),
            'statuses'   => self::STATUSES,
            'errors'     => $errors,
            'old'        => $old,
            'csrf'       => $this->csrfToken(),
        ]);
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan');
        }
    }

    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    private function verifyCsrf(): void
    {
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
            $this->flash('danger', 'Sesi formulir tidak valid, silakan coba lagi.');
            $this->redirect('admin-facility');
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

    private function notFound(): void
    {
        http_response_code(404);
        exit('Fasilitas tidak ditemukan');
    }
}
