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
        // TODO: query prepared statement
    }


    public function byBorrowing(int $borrowingId)
    {
        // TODO: query prepared statement
    }
}
