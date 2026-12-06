<?php
// Tabel: facilities
class Facility
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Daftar fasilitas (dengan nama kategori), bisa dicari dan difilter kategori
    public function all(?string $keyword = null, ?int $categoryId = null): array
    {
        $sql = "SELECT f.*, c.name AS category_name
                FROM facilities f
                JOIN categories c ON c.id = f.category_id
                WHERE 1 = 1";
        $params = [];

        if ($keyword !== null && $keyword !== '') {
            $like = '%' . addcslashes($keyword, '%_\\') . '%';
            $sql .= " AND (f.name LIKE :kw_name OR f.location LIKE :kw_loc OR f.description LIKE :kw_desc)";
            $params[':kw_name'] = $like;
            $params[':kw_loc']  = $like;
            $params[':kw_desc'] = $like;
        }
        if ($categoryId !== null) {
            $sql .= " AND f.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }
        $sql .= " ORDER BY f.name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT f.*, c.name AS category_name
             FROM facilities f
             JOIN categories c ON c.id = f.category_id
             WHERE f.id = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO facilities (category_id, name, location, capacity, description, photo, status)
             VALUES (:category_id, :name, :location, :capacity, :description, :photo, :status)"
        );
        $stmt->execute($this->params($data));
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data)
    {
        $stmt = $this->db->prepare(
            "UPDATE facilities
             SET category_id = :category_id, name = :name, location = :location, capacity = :capacity,
                 description = :description, photo = :photo, status = :status
             WHERE id = :id"
        );
        return $stmt->execute($this->params($data) + [':id' => $id]);
    }

    // Gagal (PDOException 23000) jika fasilitas sudah pernah dipinjam
    public function delete(int $id)
    {
        $stmt = $this->db->prepare("DELETE FROM facilities WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    private function params(array $d): array
    {
        return [
            ':category_id' => (int)$d['category_id'],
            ':name'        => $d['name'],
            ':location'    => ($d['location'] ?? '') !== '' ? $d['location'] : null,
            ':capacity'    => (int)$d['capacity'],
            ':description' => ($d['description'] ?? '') !== '' ? $d['description'] : null,
            ':photo'       => $d['photo'] ?? null,
            ':status'      => $d['status'],
        ];
    }
}