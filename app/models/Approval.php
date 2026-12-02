<?php
// Tabel: approvals
class Approval
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Simpan keputusan saja (tanpa mengubah status pengajuan). Pakai decide() untuk alur lengkap.
    public function create(int $borrowingId, int $adminId, string $decision, ?string $note)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO approvals (borrowing_id, admin_id, decision, note)
             VALUES (:borrowing_id, :admin_id, :decision, :note)"
        );
        return $stmt->execute([
            ':borrowing_id' => $borrowingId,
            ':admin_id'     => $adminId,
            ':decision'     => $decision,
            ':note'         => $note,
        ]);
    }

    // Keputusan admin dalam satu transaksi: status borrowings + baris approvals.
    // Return false jika pengajuan sudah tidak pending (mis. sudah diputuskan admin lain / dibatalkan).
    public function decide(int $borrowingId, int $adminId, string $decision, ?string $note)
    {
        if (!in_array($decision, ['approved', 'rejected'], true)) {
            throw new InvalidArgumentException("Keputusan tidak valid: $decision");
        }

        return Database::transaction(function (PDO $db) use ($borrowingId, $adminId, $decision, $note) {
            // UPDATE bersyarat sekaligus mengunci baris, jadi dua admin tidak bisa memutuskan bersamaan
            $upd = $db->prepare("UPDATE borrowings SET status = :status WHERE id = :id AND status = 'pending'");
            $upd->execute([':status' => $decision, ':id' => $borrowingId]);
            if ($upd->rowCount() === 0) {
                return false;
            }
            return $this->create($borrowingId, $adminId, $decision, $note);
        });
    }

    // Keputusan untuk satu pengajuan (null jika belum diputuskan), beserta nama admin
    public function findByBorrowing(int $borrowingId)
    {
        $stmt = $this->db->prepare(
            "SELECT a.*, u.name AS admin_name
               FROM approvals a
               JOIN users u ON u.id = a.admin_id
              WHERE a.borrowing_id = :borrowing_id
              LIMIT 1"
        );
        $stmt->execute([':borrowing_id' => $borrowingId]);
        return $stmt->fetch() ?: null;
    }
}