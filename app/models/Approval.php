<?php
// Tabel: approvals
class Approval
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(int $borrowingId, int $adminId, string $decision, ?string $note)
    {
        // TODO: query prepared statement
    }


    public function findByBorrowing(int $borrowingId)
    {
        // TODO: query prepared statement
    }
}
