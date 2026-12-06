<?php
// Tabel: borrowing_details
class BorrowingDetail
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function add(int $borrowingId, int $facilityId, int $qty = 1)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO borrowing_details (borrowing_id, facility_id, quantity)
             VALUES (:borrowing_id, :facility_id, :quantity)"
        );
        return $stmt->execute([
            ':borrowing_id' => $borrowingId,
            ':facility_id'  => $facilityId,
            ':quantity'     => $qty,
        ]);
    }

    // Fasilitas pada sebuah pengajuan, sudah beserta nama fasilitas
    public function byBorrowing(int $borrowingId)
    {
        $stmt = $this->db->prepare(
            "SELECT d.id, d.facility_id, d.quantity, d.note, f.name AS facility_name, f.location
             FROM borrowing_details d
             JOIN facilities f ON f.id = d.facility_id
             WHERE d.borrowing_id = :borrowing_id"
        );
        $stmt->execute([':borrowing_id' => $borrowingId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}