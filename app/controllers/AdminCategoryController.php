<?php
// Admin: kelola kategori fasilitas (CRUD)
class AdminCategoryController extends Controller
{
    private Category $categories;

    public function __construct()
    {
        Auth::requireRole('admin');
        $this->categories = new Category();
    }

    // GET /admin-category  (?edit={id} untuk mengisi form edit)
    public function index()
    {
        $editing = null;
        if (isset($_GET['edit'])) {
            $editing = $this->categories->find((int)$_GET['edit']);
        }
        $this->render($editing, [], []);
    }

    // POST /admin-category/store
    public function store()
    {
        $this->requirePost();
        $this->verifyCsrf();

        $input = $this->input();
        $errors = $this->validate($input);
        if ($errors) {
            $this->render(null, $errors, $input, 422);
            return;
        }

        try {
            $this->categories->create($input);
        } catch (PDOException $e) {
            if ((string)$e->getCode() === '23000') {   // nama kategori unique
                $this->render(null, ['name' => 'Nama kategori sudah digunakan.'], $input, 422);
                return;
            }
            throw $e;
        }

        $this->flash('success', 'Kategori berhasil ditambahkan.');
        $this->redirect('admin-category');
    }

    // POST /admin-category/update/{id}
    public function update($id = 0)
    {
        $this->requirePost();
        $this->verifyCsrf();

        $id = (int)$id;
        $category = $this->categories->find($id);
        if (!$category) {
            $this->notFound();
            return;
        }

        $input = $this->input();
        $errors = $this->validate($input);
        if ($errors) {
            $this->render($category, $errors, $input, 422);
            return;
        }

        try {
            $this->categories->update($id, $input);
        } catch (PDOException $e) {
            if ((string)$e->getCode() === '23000') {
                $this->render($category, ['name' => 'Nama kategori sudah digunakan.'], $input, 422);
                return;
            }
            throw $e;
        }

        $this->flash('success', 'Kategori berhasil diperbarui.');
        $this->redirect('admin-category');
    }

    // POST /admin-category/delete/{id}
    public function delete($id = 0)
    {
        $this->requirePost();
        $this->verifyCsrf();

        $id = (int)$id;
        if (!$this->categories->find($id)) {
            $this->notFound();
            return;
        }

        try {
            $this->categories->delete($id);
            $this->flash('success', 'Kategori berhasil dihapus.');
        } catch (PDOException $e) {
            if ((string)$e->getCode() === '23000') {   // foreign key RESTRICT dari facilities
                $this->flash('danger', 'Kategori tidak bisa dihapus karena masih dipakai oleh fasilitas.');
            } else {
                throw $e;
            }
        }
        $this->redirect('admin-category');
    }

    private function render(?array $editing, array $errors, array $old, int $status = 200): void
    {
        http_response_code($status);
        $this->view('admin/categories/index', [
            'categories' => $this->categories->all(),
            'editing'    => $editing,
            'errors'     => $errors,
            'old'        => $old,
            'csrf'       => $this->csrfToken(),
            'flash'      => $this->pullFlash(),
        ]);
    }

    private function input(): array
    {
        return [
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
    }

    private function validate(array $input): array
    {
        $errors = [];
        if ($input['name'] === '') {
            $errors['name'] = 'Nama kategori wajib diisi.';
        } elseif (strlen($input['name']) > 100) {
            $errors['name'] = 'Nama kategori maksimal 100 karakter.';
        }
        if (strlen($input['description']) > 500) {
            $errors['description'] = 'Deskripsi maksimal 500 karakter.';
        }
        return $errors;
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
            $this->redirect('admin-category');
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
        exit('Kategori tidak ditemukan');
    }
}