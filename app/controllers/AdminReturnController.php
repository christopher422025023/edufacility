<?php
// Admin: pencatatan pengembalian fasilitas
class AdminReturnController extends Controller
{
    const CONDITIONS = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak ringan', 'rusak_berat' => 'Rusak berat'];

    private Borrowing $borrowings;
    private ReturnRecord $returns;

    public function __construct()
    {
        Auth::requireRole('admin');
        $this->borrowings = new Borrowing();
        $this->returns = new ReturnRecord();
    }

    // GET /admin-return  (?status=approved|returned|all)
    public function index()
    {
        $allowed = ['approved', 'returned', 'all'];
        $status = $_GET['status'] ?? 'approved';   // default: yang belum dikembalikan
        if (!in_array($status, $allowed, true)) {
            $status = 'approved';
        }

        $sort = ($_GET['sort'] ?? 'asc') === 'desc' ? 'desc' : 'asc';

        $this->view('admin/returns/index', [
            'list'       => $this->returns->listForAdmin($status === 'all' ? null : $status, strtoupper($sort)),
            'status'     => $status,
            'sort'       => $sort,
            'conditions' => self::CONDITIONS,
            'csrf'       => $this->csrfToken(),
            'flash'      => $this->pullFlash(),
        ]);
    }

    // POST /admin-return/markReturned/{id}
    public function markReturned($id = 0)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan');
        }
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
            $this->flash('danger', 'Sesi formulir tidak valid, silakan coba lagi.');
            $this->redirect('admin-return');
        }

        $id = (int)$id;
        $borrowing = $this->borrowings->find($id);
        if (!$borrowing) {
            http_response_code(404);
            exit('Peminjaman tidak ditemukan');
        }

        // Aturan transisi status: hanya approved yang bisa menjadi returned
        if ($borrowing['status'] !== 'approved') {
            $this->flash('warning', 'Hanya peminjaman berstatus approved yang bisa ditandai dikembalikan.');
            $this->redirect('admin-return');
        }

        $condition = $_POST['condition_status'] ?? '';
        $note = trim($_POST['note'] ?? '');

        if (!isset(self::CONDITIONS[$condition])) {
            $this->flash('danger', 'Pilih kondisi fasilitas.');
            $this->redirect('admin-return');
        }
        if ($condition !== 'baik' && $note === '') {
            $this->flash('danger', 'Catatan wajib diisi jika fasilitas dikembalikan dalam kondisi rusak.');
            $this->redirect('admin-return');
        }
        if (strlen($note) > 500) {
            $this->flash('danger', 'Catatan maksimal 500 karakter.');
            $this->redirect('admin-return');
        }

        $ok = $this->returns->markReturned($id, (int)Auth::user()['id'], $condition, $note !== '' ? $note : null);
        if ($ok) {
            $this->flash('success', 'Pengembalian berhasil dicatat.');
        } else {
            $this->flash('danger', 'Gagal mencatat pengembalian, silakan coba lagi.');
        }
        $this->redirect('admin-return');
    }

    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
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
