<?php
// Admin: laporan peminjaman (filter tanggal + status, cetak, ekspor CSV)
class AdminReportController extends Controller
{
    const STATUSES = ['pending', 'approved', 'rejected', 'returned', 'cancelled'];

    private Borrowing $borrowings;

    public function __construct()
    {
        Auth::requireRole('admin');
        $this->borrowings = new Borrowing();
    }

    // GET /admin-report  (?from=YYYY-MM-DD&to=YYYY-MM-DD&status=...)
    public function index()
    {
        [$from, $to, $status] = $this->filters();
        $list = $this->borrowings->report($from, $to, $status);

        $summary = array_fill_keys(self::STATUSES, 0);
        foreach ($list as $row) {
            if (isset($summary[$row['status']])) {
                $summary[$row['status']]++;
            }
        }

        $this->view('admin/reports/index', [
            'list'     => $list,
            'summary'  => $summary,
            'from'     => $from,
            'to'       => $to,
            'status'   => $status ?? '',
            'statuses' => self::STATUSES,
        ]);
    }

    // GET /admin-report/export  -> file CSV
    public function export()
    {
        [$from, $to, $status] = $this->filters();
        $list = $this->borrowings->report($from, $to, $status);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="laporan-peminjaman-' . $from . '_' . $to . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");   // BOM agar Excel membaca UTF-8
        fputcsv($out, ['No', 'Tanggal', 'Jam Mulai', 'Jam Selesai', 'Peminjam', 'NIM/NIP', 'Tipe', 'Fasilitas', 'Keperluan', 'Status']);
        foreach ($list as $i => $r) {
            fputcsv($out, [
                $i + 1, $r['borrow_date'], substr($r['start_time'], 0, 5), substr($r['end_time'], 0, 5),
                $this->safe($r['borrower_name']), $r['identity_number'], $r['user_type'],
                $this->safe($r['facilities']), $this->safe($r['purpose']), $r['status'],
            ]);
        }
        fclose($out);
        exit;
    }

    // Cegah formula injection di Excel (sel diawali = + - @)
    private function safe($v): string
    {
        $v = (string)$v;
        return ($v !== '' && strpos('=+-@', $v[0]) !== false) ? "'" . $v : $v;
    }

    // Default: 30 hari terakhir sampai 30 hari ke depan
    private function filters(): array
    {
        $valid = function ($d) {
            $x = DateTime::createFromFormat('Y-m-d', (string)$d);
            return $x && $x->format('Y-m-d') === $d;
        };
        $tz = new DateTimeZone('Asia/Jakarta');
        $from = $_GET['from'] ?? '';
        $to = $_GET['to'] ?? '';
        if (!$valid($from)) { $from = (new DateTime('-30 days', $tz))->format('Y-m-d'); }
        if (!$valid($to))   { $to = (new DateTime('+30 days', $tz))->format('Y-m-d'); }
        if ($to < $from)    { [$from, $to] = [$to, $from]; }

        $status = $_GET['status'] ?? '';
        $status = in_array($status, self::STATUSES, true) ? $status : null;
        return [$from, $to, $status];
    }
}
