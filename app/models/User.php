
<?php

// Tabel: users
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Mencari user berdasarkan email
    public function findByEmail(string $email)
    {
        $query = "SELECT * FROM users WHERE email = :email LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Mencari user berdasarkan ID
    public function findById(int $id)
    {
        $query = "SELECT * FROM users WHERE id = :id LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Menambahkan user baru
    public function create(array $data)
    {
        $query = "INSERT INTO users
                  (name, email, identity_number, password, role, user_type, unit, phone)
                  VALUES
                  (:name, :email, :identity_number, :password, :role, :user_type, :unit, :phone)";

        $stmt = $this->db->prepare($query);

        $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':identity_number' => $data['identity_number'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':role' => $data['role'],
            ':user_type' => $data['user_type'],
            ':unit' => $data['unit'] ?? null,
            ':phone' => $data['phone'] ?? null
        ]);

        return $this->db->lastInsertId();
    }
}
