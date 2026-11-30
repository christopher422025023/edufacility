<?php
// Admin: validasi pengajuan peminjaman (daftar, detail, setujui, tolak)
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

    // GET /admin-borrowing  (?status=pending|approved|rejected|returned|cancelled|all)
    public function index()
    {
        $allowed = ['pending', 'approved', 'rejected', 'returned', 'cancelled', 'all'];
        $status = $_GET['status'] ?? 'pending';
        if (!in_array($status, $allowed, true)) {
            $status = 'pending';
        }

        $this->view('admin/borrowings/index', [
            'list'   => $this->borrowings->listByStatus($status === 'all' ? null : $status),
            'status' => $status,
            'flash'  => $this->pullFlash(),
        ]);
    }

    // GET /admin-borrowing/detail/{id}
    public function detail($id = 0)
    {
        $id = (int)$id;
        $borrowing = $this->borrowings->find($id);
        if (!$borrowing) {
            $this->notFound();
        }
        $items = $this->details->byBorrowing($id);

        $this->view('admin/borrowings/detail', [
            'borrowing' => $borrowing,
            'items'     => $items,
            'approval'  => $this->approvals->findByBorrowing($id),
            'conflicts' => $this->findConflicts($borrowing, $items),
            'csrf'      => $this->csrfToken(),
            'flash'     => $this->pullFlash(),
        ]);
    }

    // POST /admin-borrowing/approve/{id}
    public function approve($id = 0)
    {
        $this->decide((int)$id, 'approved');
    }

    // POST /admin-borrowing/reject/{id}
    public function reject($id = 0)
    {
        $this->decide((int)$id, 'rejected');
    }

    private function decide(int $id, string $decision): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan');
        }
        $back = "admin-borrowing/detail/$id";

        if (!$this->checkCsrf()) {
            $this->flash('danger', 'Sesi formulir tidak valid, silakan coba lagi.');
            $this->redirect($back);
        }

        $borrowing = $this->borrowings->find($id);
        if (!$borrowing) {
            $this->notFound();
        }
        // Aturan transisi status: hanya pending yang boleh diputuskan
        if ($borrowing['status'] !== 'pending') {
            $this->flash('warning', 'Pengajuan ini sudah diproses sebelumnya.');
            $this->redirect($back);
        }

        $note = trim($_POST['note'] ?? '');
        if ($decision === 'rejected' && $note === '') {
            $this->flash('danger', 'Catatan wajib diisi saat menolak pengajuan.');
            $this->redirect($back);
        }
        if (strlen($note) > 500) {
            $this->flash('danger', 'Catatan maksimal 500 karakter.');
            $this->redirect($back);
        }

        // Cek bentrok sekali lagi sebelum menyetujui
        if ($decision === 'approved') {
            $conflicts = $this->findConflicts($borrowing, $this->details->byBorrowing($id));
            if ($conflicts) {
                $this->flash('danger', 'Tidak bisa disetujui, jadwal bentrok pada: ' . implode(', ', $conflicts));
                $this->redirect($back);
            }
        }

        $ok = $this->approvals->decide($id, (int)Auth::user()['id'], $decision, $note !== '' ? $note : null);
        if ($ok) {
            $this->flash('success', $decision === 'approved' ? 'Pengajuan disetujui.' : 'Pengajuan ditolak.');
        } else {
            $this->flash('danger', 'Gagal menyimpan keputusan, silakan coba lagi.');
        }
        $this->redirect('admin-borrowing');
    }

    // Daftar nama fasilitas yang jadwalnya bentrok dengan pengajuan lain
    private function findConflicts(array $borrowing, array $items): array
    {
        $names = [];
        foreach ($items as $item) {
            if ($this->borrowings->hasConflict(
                (int)$item['facility_id'],
                $borrowing['borrow_date'],
                $borrowing['start_time'],
                $borrowing['end_time'],
                (int)$borrowing['id']
            )) {
                $names[] = $item['facility_name'];
            }
        }
        return $names;
    }

    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    private function checkCsrf(): bool
    {
        return hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '');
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
        exit('Pengajuan tidak ditemukan');
    }
}