<?php
/**
 * FinTrack — Wallet Model
 *
 * Bertanggung jawab HANYA untuk operasi database tabel `wallets`.
 * Semua method mengembalikan array asosiatif PHP — siap diubah ke
 * json_encode() saat migrasi ke REST API (Fase 2).
 */

require_once ROOT_PATH . '/config/database.php';

class Wallet
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Ambil semua wallet, diurutkan by nama.
     *
     * @return array[]
     */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM wallets ORDER BY name ASC'
        );
        return $stmt->fetchAll();
    }

    /**
     * Ambil satu wallet berdasarkan ID.
     *
     * @return array|false
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM wallets WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Buat wallet baru.
     *
     * @return int ID wallet yang baru dibuat
     */
    public function create(string $name, float $balance = 0.00): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO wallets (name, balance) VALUES (:name, :balance)'
        );
        $stmt->execute([
            ':name'    => $name,
            ':balance' => $balance,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update nama dan/atau saldo wallet.
     */
    public function update(int $id, string $name, float $balance): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE wallets SET name = :name, balance = :balance WHERE id = :id'
        );
        return $stmt->execute([
            ':name'    => $name,
            ':balance' => $balance,
            ':id'      => $id,
        ]);
    }

    /**
     * Tambah atau kurangi saldo wallet secara atomik.
     * Positif = tambah, negatif = kurangi.
     */
    public function adjustBalance(int $id, float $amount): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE wallets SET balance = balance + :amount WHERE id = :id'
        );
        return $stmt->execute([
            ':amount' => $amount,
            ':id'     => $id,
        ]);
    }

    /**
     * Hapus wallet (CASCADE akan hapus transaksi terkait).
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM wallets WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Hitung total saldo dari semua wallet.
     */
    public function getTotalBalance(): float
    {
        $stmt = $this->db->query('SELECT SUM(balance) AS total FROM wallets');
        $row  = $stmt->fetch();
        return (float) ($row['total'] ?? 0.00);
    }

    /**
     * Cek apakah saldo wallet mencukupi untuk pengeluaran.
     */
    public function hasSufficientBalance(int $id, float $amount): bool
    {
        $wallet = $this->findById($id);
        if (!$wallet) {
            return false;
        }
        return $wallet['balance'] >= $amount;
    }
}
