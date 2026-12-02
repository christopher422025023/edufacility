<?php
// Tabel: borrowing_details
class BorrowingDetail
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Tambah satu fasilitas ke pengajuan (kolom di database: quantity)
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

    // Fasilitas pada satu pengajuan, lengkap dengan nama fasilitasnya
    public function byBorrowing(int $borrowingId)
    {
        $stmt = $this->db->prepare(
            "SELECT d.*, f.name AS facility_name, f.location AS facility_location
               FROM borrowing_details d
               JOIN facilities f ON f.id = d.facility_id
              WHERE d.borrowing_id = :borrowing_id
              ORDER BY f.name"
        );
        $stmt->execute([':borrowing_id' => $borrowingId]);
        return $stmt->fetchAll();
    }
}