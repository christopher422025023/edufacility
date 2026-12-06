<?php
// Tabel: approvals
class Approval
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findByBorrowing(int $borrowingId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT a.*, u.name AS admin_name
             FROM approvals a
             JOIN users u ON u.id = a.admin_id
             WHERE a.borrowing_id = :id"
        );
        $stmt->execute([':id' => $borrowingId]);
        return $stmt->fetch() ?: null;
    }

    // Simpan keputusan + ubah status pengajuan (pending -> approved/rejected) dalam satu transaksi
    public function decide(int $borrowingId, int $adminId, string $decision, ?string $note): bool
    {
        try {
            Database::transaction(function (PDO $db) use ($borrowingId, $adminId, $decision, $note) {
                $ins = $db->prepare(
                    "INSERT INTO approvals (borrowing_id, admin_id, decision, note)
                     VALUES (:bid, :aid, :decision, :note)"
                );
                $ins->execute([':bid' => $borrowingId, ':aid' => $adminId, ':decision' => $decision, ':note' => $note]);

                $upd = $db->prepare("UPDATE borrowings SET status = :status WHERE id = :id AND status = 'pending'");
                $upd->execute([':status' => $decision, ':id' => $borrowingId]);
                if ($upd->rowCount() !== 1) {
                    throw new RuntimeException('Status pengajuan sudah berubah');
                }
            });
            return true;
        } catch (Throwable $e) {
            return false;
        }
    }

    // Jumlah pengajuan yang disetujui hari ini (zona waktu WIB, diatur di Database)
    public function countApprovedToday(): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM approvals WHERE decision = 'approved' AND DATE(decided_at) = CURDATE()"
        );
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
