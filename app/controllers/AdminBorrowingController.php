
<?php

// Admin: mengelola dan memvalidasi pengajuan peminjaman fasilitas.
class AdminBorrowingController extends Controller
{
    private Borrowing $borrowings;
    private BorrowingDetail $details;
    private Approval $approvals;

    public function __construct()
    {
        Auth::requireRole('admin');

        $this->borrowings = new Borrowing();
        $this->details = new BorrowingDetail();
        $this->approvals = new Approval();
    }

    // GET /admin-borrowing
    // Menampilkan daftar pengajuan berdasarkan status.
    public function index(): void
    {
        $allowedStatuses = [
            'pending',
            'approved',
            'rejected',
            'returned',
            'cancelled',
            'all'
        ];

        $status = $_GET['status'] ?? 'pending';

        if (!in_array($status, $allowedStatuses, true)) {
            $status = 'pending';
        }

        $list = $this->borrowings->listByStatus(
            $status === 'all' ? null : $status
        );

        $this->view('admin/borrowings/index', [
            'list'   => $list,
            'status' => $status,
            'flash'  => $this->pullFlash()
        ]);
    }

    // GET /admin-borrowing/detail/{id}
    // Menampilkan detail pengajuan peminjaman.
    public function detail($id = 0): void
    {
        $id = (int) $id;

        if ($id <= 0) {
            $this->notFound();
            return;
        }

        $borrowing = $this->borrowings->find($id);

        if (!$borrowing) {
            $this->notFound();
            return;
        }

        $items = $this->details->byBorrowing($id);

        $this->view('admin/borrowings/detail', [
            'borrowing' => $borrowing,
            'items'     => $items,
            'approval'  => $this->approvals->findByBorrowing($id),
            'conflicts' => $this->findConflicts($borrowing, $items),
            'csrf'      => $this->csrfToken(),
            'flash'     => $this->pullFlash()
        ]);
    }

    // POST /admin-borrowing/approve/{id}
    public function approve($id = 0): void
    {
        $this->decide((int) $id, 'approved');
    }

    // POST /admin-borrowing/reject/{id}
    public function reject($id = 0): void
    {
        $this->decide((int) $id, 'rejected');
    }

    // Memproses keputusan admin terhadap pengajuan.
    private function decide(int $id, string $decision): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        $back = "admin-borrowing/detail/$id";

        if ($id <= 0) {
            $this->notFound();
            return;
        }

        // Pastikan keputusan hanya approve atau reject.
        if (!in_array($decision, ['approved', 'rejected'], true)) {
            http_response_code(400);
            exit('Keputusan tidak valid.');
        }

        // Validasi CSRF.
        if (!$this->checkCsrf()) {
            $this->flash(
                'danger',
                'Sesi formulir tidak valid. Silakan coba kembali.'
            );

            $this->redirect($back);
            return;
        }

        // Periksa keberadaan pengajuan.
        $borrowing = $this->borrowings->find($id);

        if (!$borrowing) {
            $this->notFound();
            return;
        }

        // Hanya pengajuan pending yang dapat diproses.
        if ($borrowing['status'] !== 'pending') {
            $this->flash(
                'warning',
                'Pengajuan ini sudah diproses sebelumnya.'
            );

            $this->redirect($back);
            return;
        }

        // Validasi catatan admin.
        $note = trim($_POST['note'] ?? '');

        if ($decision === 'rejected' && $note === '') {
            $this->flash(
                'danger',
                'Catatan wajib diisi saat menolak pengajuan.'
            );

            $this->redirect($back);
            return;
        }

        if (strlen($note) > 500) {
            $this->flash(
                'danger',
                'Catatan maksimal 500 karakter.'
            );

            $this->redirect($back);
            return;
        }

        // Periksa ulang bentrok jadwal sebelum menyetujui.
        if ($decision === 'approved') {
            $items = $this->details->byBorrowing($id);
            $conflicts = $this->findConflicts($borrowing, $items);

            if (!empty($conflicts)) {
                $this->flash(
                    'danger',
                    'Pengajuan tidak dapat disetujui karena jadwal bentrok: '
                    . implode(', ', $conflicts)
                );

                $this->redirect($back);
                return;
            }
        }

        // Simpan keputusan admin.
        $user = Auth::user();

        $ok = $this->approvals->decide(
            $id,
            (int) $user['id'],
            $decision,
            $note !== '' ? $note : null
        );

        if ($ok) {
            $message = $decision === 'approved'
                ? 'Pengajuan berhasil disetujui.'
                : 'Pengajuan berhasil ditolak.';

            $this->flash('success', $message);
        } else {
            $this->flash(
                'danger',
                'Gagal menyimpan keputusan. Silakan coba kembali.'
            );
        }

        $this->redirect('admin-borrowing');
    }

    // Mengambil nama fasilitas yang mengalami bentrok jadwal.
    private function findConflicts(array $borrowing, array $items): array
    {
        $conflicts = [];

        foreach ($items as $item) {
            $hasConflict = $this->borrowings->hasConflict(
                (int) $item['facility_id'],
                $borrowing['borrow_date'],
                $borrowing['start_time'],
                $borrowing['end_time'],
                (int) $borrowing['id']
            );

            if ($hasConflict) {
                $conflicts[] = $item['facility_name'];
            }
        }

        return array_unique($conflicts);
    }

    // Membuat token CSRF.
    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }

    // Memvalidasi token CSRF.
    private function checkCsrf(): bool
    {
        $sessionToken = $_SESSION['csrf'] ?? '';
        $submittedToken = $_POST['csrf'] ?? '';

        if (!is_string($sessionToken) || !is_string($submittedToken)) {
            return false;
        }

        if ($sessionToken === '' || $submittedToken === '') {
            return false;
        }

        return hash_equals($sessionToken, $submittedToken);
    }

    // Menyimpan notifikasi sementara.
    private function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    // Mengambil dan menghapus notifikasi.
    private function pullFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;

        unset($_SESSION['flash']);

        return $flash;
    }

    // Menghentikan proses jika pengajuan tidak ditemukan.
    private function notFound(): void
    {
        http_response_code(404);
        exit('Pengajuan tidak ditemukan.');
    }
}
