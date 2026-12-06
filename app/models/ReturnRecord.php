<?php
// Tabel: returns
class ReturnRecord
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Peminjaman approved / returned beserta data pengembaliannya. $status: 'approved' | 'returned' | null (keduanya)
    public function listForAdmin(?string $status = null, string $order = 'ASC'): array
    {
        $sql = "SELECT b.id, b.borrow_date, b.start_time, b.end_time, b.status,
                       u.name AS borrower_name, u.user_type,
                       GROUP_CONCAT(DISTINCT f.name ORDER BY f.name SEPARATOR ', ') AS facilities,
                       r.returned_at, r.condition_status, r.note AS return_note, a.name AS return_admin_name
                FROM borrowings b
                JOIN users u ON u.id = b.user_id
                JOIN borrowing_details d ON d.borrowing_id = b.id
                JOIN facilities f ON f.id = d.facility_id
                LEFT JOIN `returns` r ON r.borrowing_id = b.id
                LEFT JOIN users a ON a.id = r.admin_id
                WHERE b.status IN ('approved', 'returned')";
        $params = [];
        if ($status !== null) {
            $sql .= " AND b.status = :status";
            $params[':status'] = $status;
        }
        $sql .= " GROUP BY b.id, u.id, r.id, a.id ORDER BY b.borrow_date " . ($order === 'DESC' ? 'DESC' : 'ASC') . ", b.start_time ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Simpan pengembalian + ubah status approved -> returned dalam satu transaksi
    public function markReturned(int $borrowingId, int $adminId, string $condition, ?string $note): bool
    {
        try {
            Database::transaction(function (PDO $db) use ($borrowingId, $adminId, $condition, $note) {
                $ins = $db->prepare(
                    "INSERT INTO `returns` (borrowing_id, admin_id, condition_status, note)
                     VALUES (:bid, :aid, :cond, :note)"
                );
                $ins->execute([':bid' => $borrowingId, ':aid' => $adminId, ':cond' => $condition, ':note' => $note]);

                $upd = $db->prepare("UPDATE borrowings SET status = 'returned' WHERE id = :id AND status = 'approved'");
                $upd->execute([':id' => $borrowingId]);
                if ($upd->rowCount() !== 1) {
                    throw new RuntimeException('Status pengajuan sudah berubah');
                }
            });
            return true;
        } catch (Throwable $e) {
            return false;
        }
    }
}