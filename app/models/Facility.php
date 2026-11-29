<?php
// Tabel: facilities
class Facility
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(?string $keyword = null, ?int $categoryId = null)
    {
        // TODO: query prepared statement
    }


    public function find(int $id)
    {
        // TODO: query prepared statement
    }


    public function create(array $data)
    {
        // TODO: query prepared statement
    }


    public function update(int $id, array $data)
    {
        // TODO: query prepared statement
    }


    public function delete(int $id)
    {
        // TODO: query prepared statement
    }
}
