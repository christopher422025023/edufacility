<?php
// Tabel: returns
class ReturnRecord
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(int $borrowingId, int $adminId, string $condition, ?string $note)
    {
        // TODO: query prepared statement
    }


    public function approvedList()
    {
        // TODO: query prepared statement
    }
}
