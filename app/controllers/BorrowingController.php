<?php
// Peminjam: ajukan peminjaman, riwayat, detail, batalkan
class BorrowingController extends Controller
{
    private Borrowing $borrowings;
    private BorrowingDetail $details;
    private Approval $approvals;
    private Facility $facilities;

    public function __construct()
    {
        Auth::requireRole('peminjam');
        $this->borrowings = new Borrowing();
        $this->details = new BorrowingDetail();
        $this->approvals = new Approval();
        $this->facilities = new Facility();
    }

    // GET /borrowing/create/{facilityId?}  (facilityId opsional: dipilih otomatis dari katalog)
    public function create($facilityId = null)
    {
        $old = [];
        if ((int)$facilityId > 0) {
            $old['facility_ids'] = [(int)$facilityId];
        }
        $this->renderForm($old, []);
    }

    // POST /borrowing/store
    public function store()
    {
        $this->requirePost();
        $this->verifyCsrf('borrowing/create');

        $in = $this->input();
        [$errors, $selected] = $this->validate($in);
        if ($errors) {
            $this->renderForm($in, $errors, 422);
            return;
        }

        $db = Database::getConnection();
        try {
            $db->beginTransaction();

            // Cek bentrok di dalam transaksi, tepat sebelum menyimpan
            $conflicts = [];
            foreach ($selected as $f) {
                if ($this->borrowings->hasConflict((int)$f['id'], $in['borrow_date'], $in['start_time'], $in['end_time'])) {
                    $conflicts[] = $f['name'];
                }
            }
            if ($conflicts) {
                $db->rollBack();
                $this->renderForm($in, [
                    'conflict' => 'Jadwal bentrok: ' . implode(', ', $conflicts) . ' sudah dipinjam pada waktu tersebut. Pilih waktu lain.',
                ], 422);
                return;
            }

            $id = (int)$this->borrowings->create([
                'user_id'      => (int)Auth::user()['id'],   // selalu dari session, bukan dari form
                'borrow_date'  => $in['borrow_date'],
                'start_time'   => $in['start_time'] . ':00',
                'end_time'     => $in['end_time'] . ':00',
                'participants' => $in['participants'] !== '' ? (int)$in['participants'] : null,
                'purpose'      => $in['purpose'],
                'organization' => $in['organization'] !== '' ? $in['organization'] : null,
                'advisor_name' => $in['advisor_name'] !== '' ? $in['advisor_name'] : null,
                'attachment'   => $in['attachment'] !== '' ? $in['attachment'] : null,
            ]);
            foreach ($selected as $f) {
                $this->details->add($id, (int)$f['id'], 1);
            }

            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        $this->flash('success', 'Pengajuan berhasil dikirim dan menunggu validasi admin.');
        $this->redirect("borrowing/detail/$id");
    }

    // GET /borrowing/history
    public function history()
    {
        $status = $_GET['status'] ?? '';
        $sort = ($_GET['sort'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $list = $this->borrowings->byUser((int)Auth::user()['id']);
        if (in_array($status, ['pending', 'approved', 'rejected', 'returned', 'cancelled'], true)) {
            $list = array_values(array_filter($list, fn($r) => $r['status'] === $status));
        } else {
            $status = '';
        }
        usort($list, fn($a, $b) => $sort === 'asc'
            ? [$a['borrow_date'], $a['start_time']] <=> [$b['borrow_date'], $b['start_time']]
            : [$b['borrow_date'], $b['start_time']] <=> [$a['borrow_date'], $a['start_time']]);

        $this->view('borrowing/history', [
            'list'   => $list,
            'status' => $status,
            'sort'   => $sort,
            'csrf'  => $this->csrfToken(),
            'flash' => $this->pullFlash(),
        ]);
    }

    // GET /borrowing/detail/{id}
    public function detail($id = 0)
    {
        $id = (int)$id;
        $borrowing = $this->findOwned($id);

        $this->view('borrowing/detail', [
            'borrowing' => $borrowing,
            'items'     => $this->details->byBorrowing($id),
            'approval'  => $this->approvals->findByBorrowing($id),   // catatan admin (jika sudah diputuskan)
            'csrf'      => $this->csrfToken(),
            'flash'     => $this->pullFlash(),
        ]);
    }

    // POST /borrowing/cancel/{id}
    public function cancel($id = 0)
    {
        $this->requirePost();
        $this->verifyCsrf('borrowing/history');

        $id = (int)$id;
        $borrowing = $this->findOwned($id);

        // Aturan transisi status: hanya pending yang boleh dibatalkan
        if ($borrowing['status'] !== 'pending') {
            $this->flash('warning', 'Hanya pengajuan berstatus pending yang bisa dibatalkan.');
            $this->redirect('borrowing/history');
        }

        $this->borrowings->updateStatus($id, 'cancelled');
        $this->flash('success', 'Pengajuan berhasil dibatalkan.');
        $this->redirect('borrowing/history');
    }

    // ---------- helper ----------

    // Ambil pengajuan milik user yang login; 404 jika tidak ada atau milik orang lain
    private function findOwned(int $id): array
    {
        $borrowing = $this->borrowings->find($id);
        if (!$borrowing || (int)$borrowing['user_id'] !== (int)Auth::user()['id']) {
            http_response_code(404);
            exit('Pengajuan tidak ditemukan');
        }
        return $borrowing;
    }

    private function renderForm(array $old, array $errors, int $status = 200): void
    {
        $available = array_values(array_filter(
            $this->facilities->all(),
            fn($f) => $f['status'] === 'tersedia'
        ));

        // Mahasiswa mengisi peserta/organisasi/dosen pembina; staff & dosen memakai unit dari profil
        $profile = (new User())->findById((int)Auth::user()['id']) ?: [];

        http_response_code($status);
        $this->view('borrowing/form', [
            'isStudent'  => ($profile['user_type'] ?? 'mahasiswa') === 'mahasiswa',
            'unit'       => $profile['unit'] ?? '',
            'facilities' => $available,
            'old'        => $old,
            'errors'     => $errors,
            'csrf'       => $this->csrfToken(),
        ]);
    }

    private function input(): array
    {
        $ids = array_filter(array_map('intval', (array)($_POST['facility_ids'] ?? [])), fn($v) => $v > 0);

        // Hanya mahasiswa yang punya isian peserta, organisasi, dan dosen pembina
        $profile = (new User())->findById((int)Auth::user()['id']) ?: [];
        $student = ($profile['user_type'] ?? 'mahasiswa') === 'mahasiswa';

        return [
            'facility_ids' => array_values(array_unique($ids)),
            'borrow_date'  => trim($_POST['borrow_date'] ?? ''),
            'start_time'   => trim($_POST['start_time'] ?? ''),
            'end_time'     => trim($_POST['end_time'] ?? ''),
            'participants' => $student ? trim($_POST['participants'] ?? '') : '',
            'purpose'      => trim($_POST['purpose'] ?? ''),
            'organization' => $student ? trim($_POST['organization'] ?? '') : '',
            'advisor_name' => $student ? trim($_POST['advisor_name'] ?? '') : '',
            'attachment'   => trim($_POST['attachment'] ?? ''),
        ];
    }

    // Return [errors, fasilitas yang valid]
    private function validate(array $in): array
    {
        $e = [];
        $selected = [];

        // Fasilitas
        if (!$in['facility_ids']) {
            $e['facility_ids'] = 'Pilih minimal satu fasilitas.';
        } elseif (count($in['facility_ids']) > 10) {
            $e['facility_ids'] = 'Maksimal 10 fasilitas per pengajuan.';
        } else {
            foreach ($in['facility_ids'] as $fid) {
                $f = $this->facilities->find($fid);
                if (!$f || $f['status'] !== 'tersedia') {
                    $e['facility_ids'] = 'Ada fasilitas yang dipilih tidak tersedia.';
                    break;
                }
                $selected[] = $f;
            }
        }

        // Tanggal
        $tz = new DateTimeZone('Asia/Jakarta');
        $now = new DateTime('now', $tz);
        $today = $now->format('Y-m-d');

        $d = DateTime::createFromFormat('Y-m-d', $in['borrow_date'], $tz);
        if (!$d || $d->format('Y-m-d') !== $in['borrow_date']) {
            $e['borrow_date'] = 'Tanggal peminjaman tidak valid.';
        } elseif ($in['borrow_date'] < $today) {
            $e['borrow_date'] = 'Tanggal peminjaman tidak boleh sebelum hari ini.';
        }

        // Jam (format HH:MM, perbandingan string valid untuk format ini)
        $timeOk = '/^([01]\d|2[0-3]):[0-5]\d$/';
        $startOk = (bool)preg_match($timeOk, $in['start_time']);
        $endOk = (bool)preg_match($timeOk, $in['end_time']);
        if (!$startOk) {
            $e['start_time'] = 'Jam mulai tidak valid.';
        }
        if (!$endOk) {
            $e['end_time'] = 'Jam selesai tidak valid.';
        }
        if ($startOk && $endOk) {
            if ($in['end_time'] <= $in['start_time']) {
                $e['end_time'] = 'Jam selesai harus setelah jam mulai.';
            } elseif (!isset($e['borrow_date']) && $in['borrow_date'] === $today && $in['start_time'] < $now->format('H:i')) {
                $e['start_time'] = 'Jam mulai sudah lewat.';
            }
        }

        // Jumlah peserta (opsional)
        if ($in['participants'] !== '') {
            if (!ctype_digit($in['participants']) || (int)$in['participants'] < 1 || (int)$in['participants'] > 100000) {
                $e['participants'] = 'Jumlah peserta harus berupa angka positif.';
            }
        }

        // Keperluan
        if ($in['purpose'] === '') {
            $e['purpose'] = 'Keperluan wajib diisi.';
        } elseif (mb_strlen($in['purpose']) > 1000) {
            $e['purpose'] = 'Keperluan maksimal 1000 karakter.';
        }

        // Opsional
        if (mb_strlen($in['organization']) > 100) {
            $e['organization'] = 'Organisasi / UKM maksimal 100 karakter.';
        }
        if (mb_strlen($in['advisor_name']) > 100) {
            $e['advisor_name'] = 'Nama dosen pembina maksimal 100 karakter.';
        }
        if (mb_strlen($in['attachment']) > 255) {
            $e['attachment'] = 'Nomor surat / lampiran maksimal 255 karakter.';
        }

        return [$e, $selected];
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