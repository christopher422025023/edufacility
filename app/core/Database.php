<?php
// Koneksi database (PDO) - satu koneksi dipakai bersama oleh semua model
// Pemakaian di model: $this->db = Database::getConnection();
class Database
{
    private static ?PDO $conn = null;

    // Class ini hanya dipakai secara static
    private function __construct() {}

    public static function getConnection(): PDO
    {
        if (self::$conn !== null) {
            return self::$conn;
        }

        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        try {
            self::$conn = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // error SQL menjadi exception
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,                     // prepared statement asli dari MySQL
            ]);
            self::$conn->exec("SET time_zone = '+07:00'");                 // WIB, agar created_at konsisten
        } catch (PDOException $e) {
            error_log('Koneksi database gagal: ' . $e->getMessage());
            http_response_code(500);
            // Jangan tampilkan detail koneksi (host, user) ke pengguna
            exit(defined('APP_DEBUG') && APP_DEBUG
                ? 'Koneksi database gagal: ' . $e->getMessage()
                : 'Terjadi kesalahan pada server. Silakan coba lagi nanti.');
        }

        return self::$conn;
    }

    // Menjalankan beberapa query sebagai satu transaksi.
    // Jika ada exception, semua perubahan dibatalkan (rollback) dan exception dilempar ulang.
    // Contoh: Database::transaction(function (PDO $db) { ...insert...; ...update...; });
    public static function transaction(callable $callback)
    {
        $db = self::getConnection();
        $db->beginTransaction();
        try {
            $result = $callback($db);
            $db->commit();
            return $result;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }
}
