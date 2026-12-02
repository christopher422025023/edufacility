<?php
// Tabel: borrowings
class Borrowing
{
    // Aturan transisi status: status baru => status sebelumnya yang diizinkan
    // pending -> approved / rejected / cancelled, approved -> returned
    const TRANSITIONS = [
        'approved'  => ['pending'],
        'rejected'  => ['pending'],
        'cancelled' => ['pending'],
        'returned'  => ['approved'],
    ];

    // Dipakai bersama: data pengajuan + data peminjam + nama fasilitas (digabung koma)
    const BASE_SELECT = "SELECT b.*,
                u.name AS user_name, u.email AS user_email, u.identity_number AS user_identity,
                u.user_type, u.unit AS user_unit, u.phone AS user_phone,
                (SELECT GROUP_CONCAT(f.name ORDER BY f.name SEPARATOR ', ')
                   FROM borrowing_details d
                   JOIN facilities f ON f.id = d.facility_id
                  WHERE d.borrowing_id = b.id) AS facility_names
            FROM borrowings b
            JOIN users u ON u.id = b.user_id";

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Simpan header pengajuan, mengembalikan id baru (status awal: pending)
    public function create(array $data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO borrowings
                (user_id, borrow_date, start_time, end_time, participants, purpose, organization, advisor_name, attachment)
             VALUES
                (:user_id, :borrow_date, :start_time, :end_time, :participants, :purpose, :organization, :advisor_name, :attachment)"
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

    // Riwayat milik satu user, terbaru di atas
    public function byUser(int $userId)
    {
        $stmt = $this->db->prepare(self::BASE_SELECT . " WHERE b.user_id = :user_id ORDER BY b.created_at DESC, b.id DESC");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function find(int $id)
    {
        $stmt = $this->db->prepare(self::BASE_SELECT . " WHERE b.id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // Pengajuan menunggu validasi (yang paling lama masuk di atas)
    public function pending()
    {
        return $this->listByStatus('pending');
    }

    // Daftar untuk admin; $status null = semua status
    public function listByStatus(?string $status = null)
    {
        if ($status === null) {
            $stmt = $this->db->query(self::BASE_SELECT . " ORDER BY b.created_at DESC, b.id DESC");
            return $stmt->fetchAll();
        }

        $order = $status === 'pending' ? 'ASC' : 'DESC';
        $stmt = $this->db->prepare(
            self::BASE_SELECT . " WHERE b.status = :status ORDER BY b.created_at $order, b.id $order"
        );
        $stmt->execute([':status' => $status]);
        return $stmt->fetchAll();
    }

    // Ubah status sesuai aturan TRANSITIONS.
    // Return false jika transisi tidak diizinkan (mis. membatalkan yang sudah approved).
    public function updateStatus(int $id, string $status)
    {
        if (!isset(self::TRANSITIONS[$status])) {
            throw new InvalidArgumentException("Status tidak valid: $status");
        }
        $from = self::TRANSITIONS[$status];
        $marks = implode(',', array_fill(0, count($from), '?'));

        $stmt = $this->db->prepare("UPDATE borrowings SET status = ? WHERE id = ? AND status IN ($marks)");
        $stmt->execute(array_merge([$status, $id], $from));
        return $stmt->rowCount() > 0;
    }

    // true jika fasilitas sudah dipakai (pending/approved) dan jamnya beririsan.
    // $excludeId: abaikan pengajuan ini (dipakai admin saat memeriksa pengajuan yang sama).
    public function hasConflict(int $facilityId, string $date, string $start, string $end, ?int $excludeId = null)
    {
        $sql = "SELECT COUNT(*)
                  FROM borrowings b
                  JOIN borrowing_details d ON d.borrowing_id = b.id
                 WHERE d.facility_id = :facility_id
                   AND b.borrow_date = :borrow_date
                   AND b.status IN ('pending','approved')
                   AND b.start_time < :end_time
                   AND b.end_time > :start_time";
        $params = [
            ':facility_id' => $facilityId,
            ':borrow_date' => $date,
            ':end_time'    => $end,
            ':start_time'  => $start,
        ];
        if ($excludeId !== null) {
            $sql .= " AND b.id <> :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    // [['status' => 'pending', 'total' => 3], ...] (hanya status yang punya data)
    public function countByStatus()
    {
        return $this->db->query("SELECT status, COUNT(*) AS total FROM borrowings GROUP BY status")->fetchAll();
    }

    // Untuk kartu "Disetujui Hari Ini" di dashboard admin
    public function approvedToday()
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM approvals
              WHERE decision = 'approved'
                AND decided_at >= CURDATE() AND decided_at < CURDATE() + INTERVAL 1 DAY"
        );
        return (int)$stmt->fetchColumn();
    }
}
