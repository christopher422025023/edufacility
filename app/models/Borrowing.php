<?php
// Tabel: borrowings
class Borrowing
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(array $data)
    {
        // TODO: query prepared statement
    }


    public function byUser(int $userId)
    {
        // TODO: query prepared statement
    }


    public function find(int $id)
    {
        // TODO: query prepared statement
    }


    public function pending()
    {
        // TODO: query prepared statement
    }


    public function updateStatus(int $id, string $status)
    {
        // TODO: query prepared statement
    }


    public function hasConflict(int $facilityId, string $date, string $start, string $end)
    {
        // TODO: query prepared statement
    }


    public function countByStatus()
    {
        // TODO: query prepared statement
    }
}
