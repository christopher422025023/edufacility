<?php
// Tabel: borrowings
class Borrowing
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Simpan pengajuan baru (status default: pending). Mengembalikan id baru.
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO borrowings (user_id, borrow_date, start_time, end_time, participants, purpose, organization, advisor_name, attachment)
             VALUES (:user_id, :borrow_date, :start_time, :end_time, :participants, :purpose, :organization, :advisor_name, :attachment)"
        );
        $stmt->execute([
            ':user_id'      => $data['user_id'],
            ':borrow_date'  => $data['borrow_date'],
            ':start_time'   => $data['start_time'],
            ':end_time'     => $data['end_time'],
            ':participants' => $data['participants'] ?? null,
            ':purpose'      => $data['purpose'],
            ':organization' => $data['organization'] ?? null,
            ':advisor_name' => $data['advisor_name'] ?? null,
            ':attachment'   => $data['attachment'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    // Riwayat milik satu peminjam (terbaru di atas)
    public function byUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT b.id, b.borrow_date, b.start_time, b.end_time, b.status, b.created_at,
                    GROUP_CONCAT(DISTINCT f.name ORDER BY f.name SEPARATOR ', ') AS facilities
             FROM borrowings b
             LEFT JOIN borrowing_details d ON d.borrowing_id = b.id
             LEFT JOIN facilities f ON f.id = d.facility_id
             WHERE b.user_id = :uid
             GROUP BY b.id
             ORDER BY b.created_at DESC, b.id DESC"
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    // Satu pengajuan lengkap dengan data peminjam
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT b.*, u.name AS borrower_name, u.email, u.identity_number, u.user_type, u.unit
             FROM borrowings b
             JOIN users u ON u.id = b.user_id
             WHERE b.id = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function pending(): array
    {
        return $this->listByStatus('pending');
    }

    // Daftar untuk admin. $status = null untuk semua status.
    public function listByStatus(?string $status): array
    {
        $sql = "SELECT b.id, b.borrow_date, b.start_time, b.end_time, b.status, b.created_at,
                       u.name AS borrower_name, u.user_type,
                       GROUP_CONCAT(DISTINCT f.name ORDER BY f.name SEPARATOR ', ') AS facilities
                FROM borrowings b
                JOIN users u ON u.id = b.user_id
                LEFT JOIN borrowing_details d ON d.borrowing_id = b.id
                LEFT JOIN facilities f ON f.id = d.facility_id";
        $params = [];
        if ($status !== null) {
            $sql .= " WHERE b.status = :status";
            $params[':status'] = $status;
        }
        $sql .= " GROUP BY b.id, u.id ORDER BY b.created_at " . ($status === 'pending' ? 'ASC' : 'DESC') . ", b.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status)
    {
        $stmt = $this->db->prepare("UPDATE borrowings SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    // true jika jadwal bentrok dengan pengajuan pending/approved lain pada fasilitas yang sama
    public function hasConflict(int $facilityId, string $date, string $start, string $end, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*)
                FROM borrowings b
                JOIN borrowing_details d ON d.borrowing_id = b.id
                WHERE d.facility_id = :fid
                  AND b.borrow_date = :date
                  AND b.status IN ('pending', 'approved')
                  AND b.start_time < :end_time
                  AND b.end_time > :start_time";
        $params = [':fid' => $facilityId, ':date' => $date, ':start_time' => $start, ':end_time' => $end];
        if ($excludeId !== null) {
            $sql .= " AND b.id <> :ex";
            $params[':ex'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    // [['status' => 'pending', 'total' => 3], ...]
    public function countByStatus(): array
    {
        $stmt = $this->db->prepare("SELECT status, COUNT(*) AS total FROM borrowings GROUP BY status");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Laporan peminjaman pada rentang tanggal (borrow_date). $status = null untuk semua status.
    public function report(string $from, string $to, ?string $status = null): array
    {
        $sql = "SELECT b.id, b.borrow_date, b.start_time, b.end_time, b.status, b.purpose,
                       u.name AS borrower_name, u.user_type, u.identity_number,
                       GROUP_CONCAT(DISTINCT f.name ORDER BY f.name SEPARATOR ', ') AS facilities
                FROM borrowings b
                JOIN users u ON u.id = b.user_id
                LEFT JOIN borrowing_details d ON d.borrowing_id = b.id
                LEFT JOIN facilities f ON f.id = d.facility_id
                WHERE b.borrow_date BETWEEN :from AND :to";
        $params = [':from' => $from, ':to' => $to];
        if ($status !== null) {
            $sql .= " AND b.status = :status";
            $params[':status'] = $status;
        }
        $sql .= " GROUP BY b.id, u.id ORDER BY b.borrow_date ASC, b.start_time ASC, b.id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
