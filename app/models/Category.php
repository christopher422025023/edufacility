<?php
// Tabel: categories
class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Semua kategori + jumlah fasilitas di dalamnya
    public function all(): array
    {
        $stmt = $this->db->prepare(
            "SELECT c.id, c.name, c.description, COUNT(f.id) AS facility_count
             FROM categories c
             LEFT JOIN facilities f ON f.category_id = c.id
             GROUP BY c.id, c.name, c.description
             ORDER BY c.name ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // Jangan tangkap PDOException di sini; controller yang menanganinya (duplikat nama)
    public function create(array $data)
    {
        $stmt = $this->db->prepare("INSERT INTO categories (name, description) VALUES (:name, :description)");
        $stmt->execute([
            ':name'        => $data['name'],
            ':description' => ($data['description'] ?? '') !== '' ? $data['description'] : null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data)
    {
        $stmt = $this->db->prepare("UPDATE categories SET name = :name, description = :description WHERE id = :id");
        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => ($data['description'] ?? '') !== '' ? $data['description'] : null,
            ':id'          => $id,
        ]);
    }

    // Gagal (PDOException 23000) jika masih dipakai fasilitas
    public function delete(int $id)
    {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}