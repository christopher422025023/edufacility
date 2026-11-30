
<?php

// Tabel: borrowing_details
class BorrowingDetail
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Menambahkan detail peminjaman
    public function add(int $borrowingId, int $facilityId, int $qty = 1)
    {
        $query = "INSERT INTO borrowing_details
                  (borrowing_id, facility_id, qty)
                  VALUES
                  (:borrowing_id, :facility_id, :qty)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':borrowing_id' => $borrowingId,
            ':facility_id' => $facilityId,
            ':qty' => $qty
        ]);
    }

    // Mengambil detail berdasarkan ID peminjaman
    public function byBorrowing(int $borrowingId)
    {
        $query = "SELECT * FROM borrowing_details
                  WHERE borrowing_id = :borrowing_id";

        $stmt = $this->db->prepare($query);

        $stmt->execute([
            ':borrowing_id' => $borrowingId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
