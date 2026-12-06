<?php
// Dashboard: tampilan berbeda untuk admin dan peminjam
class DashboardController extends Controller
{
    const STATUSES = ['pending', 'approved', 'rejected', 'returned', 'cancelled'];
    const RECENT_LIMIT = 5;

    public function __construct()
    {
        Auth::requireLogin();
    }

    // GET /dashboard
    public function index()
    {
        $user = Auth::user();

        if ($user['role'] === 'admin') {
            $this->admin();
        } else {
            $this->peminjam((int)$user['id']);
        }
    }

    private function admin(): void
    {
        $borrowings = new Borrowing();

        $this->view('dashboard/admin', [
            'counts'  => $this->normalizeCounts($borrowings->countByStatus()) + [
                'approved_today' => (new Approval())->countApprovedToday(),
                'facilities'     => count((new Facility())->all()),
            ],
            'pending' => array_slice($borrowings->pending(), 0, self::RECENT_LIMIT),
        ]);
    }

    private function peminjam(int $userId): void
    {
        $list = (new Borrowing())->byUser($userId);

        // Hitung ringkasan status dari daftar milik user ini
        $counts = array_fill_keys(self::STATUSES, 0);
        foreach ($list as $row) {
            if (isset($counts[$row['status']])) {
                $counts[$row['status']]++;
            }
        }

        $this->view('dashboard/peminjam', [
            'counts' => $counts,
            'recent' => array_slice($list, 0, self::RECENT_LIMIT),
        ]);
    }

    // Hasil GROUP BY [['status' => 'pending', 'total' => 3], ...] -> ['pending' => 3, ...]
    // Semua status selalu ada (0 jika kosong) supaya view tidak perlu cek isset.
    private function normalizeCounts(array $rows): array
    {
        $counts = array_fill_keys(self::STATUSES, 0);
        foreach ($rows as $row) {
            if (isset($counts[$row['status']])) {
                $counts[$row['status']] = (int)$row['total'];
            }
        }
        return $counts;
    }
}