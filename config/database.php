<?php
/**
 * FinTrack — Database Configuration
 * Menggunakan PDO untuk koneksi MySQL yang aman dan future-proof.
 *
 * Saat migrasi ke REST API (Fase 2):
 * File ini tidak berubah — hanya dipanggil dari service/model layer.
 */

define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'fintrack_db');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Membuat dan mengembalikan instance PDO tunggal (Singleton pattern).
 * Melempar exception jika koneksi gagal — tidak pernah diam-diam gagal.
 *
 * @return PDO
 * @throws PDOException
 */
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }

    return $pdo;
}
