<?php
// Tabel: users
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findByEmail(string $email)
    {
        // TODO: query prepared statement
    }


    public function findById(int $id)
    {
        // TODO: query prepared statement
    }


    public function create(array $data)
    {
        // TODO: query prepared statement
    }
}
