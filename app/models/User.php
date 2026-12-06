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
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Email ATAU NIM/NIP (dipakai login dan cek duplikat register)
    public function findByLogin(string $identifier)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE email = :email OR identity_number = :identity LIMIT 1"
        );
        $stmt->execute([':email' => strtolower($identifier), ':identity' => $identifier]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findById(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // PENTING: $data['password'] harus sudah berupa hash (di-hash oleh AuthController)
    public function create(array $data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, identity_number, password, role, user_type, unit, phone)
             VALUES (:name, :email, :identity_number, :password, :role, :user_type, :unit, :phone)"
        );
        $stmt->execute([
            ':name'            => $data['name'],
            ':email'           => $data['email'],
            ':identity_number' => $data['identity_number'],
            ':password'        => $data['password'],
            ':role'            => $data['role'],
            ':user_type'       => $data['user_type'],
            ':unit'            => $data['unit'] ?? null,
            ':phone'           => $data['phone'] ?? null,
        ]);
        return $this->db->lastInsertId();
    }
}