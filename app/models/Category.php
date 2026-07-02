<?php
/**
 * FinTrack — Category Model
 *
 * Operasi database tabel `categories`.
 */

require_once ROOT_PATH . '/config/database.php';

class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Ambil semua kategori, optional filter by type.
     *
     * @param string|null $type 'income' | 'expense' | null (semua)
     * @return array[]
     */
    public function getAll(?string $type = null): array
    {
        if ($type !== null) {
            $stmt = $this->db->prepare(
                'SELECT * FROM categories WHERE type = :type ORDER BY name ASC'
            );
            $stmt->execute([':type' => $type]);
        } else {
            $stmt = $this->db->query(
                'SELECT * FROM categories ORDER BY type ASC, name ASC'
            );
        }
        return $stmt->fetchAll();
    }

    /**
     * Ambil satu kategori by ID.
     *
     * @return array|false
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM categories WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Buat kategori baru.
     *
     * @return int ID kategori baru
     */
    public function create(string $name, string $type): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO categories (name, type) VALUES (:name, :type)'
        );
        $stmt->execute([
            ':name' => $name,
            ':type' => $type,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update kategori.
     */
    public function update(int $id, string $name, string $type): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE categories SET name = :name, type = :type WHERE id = :id'
        );
        return $stmt->execute([
            ':name' => $name,
            ':type' => $type,
            ':id'   => $id,
        ]);
    }

    /**
     * Hapus kategori.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Ambil kategori untuk Budget Planner (hanya expense).
     */
    public function getExpenseCategories(): array
    {
        return $this->getAll('expense');
    }

    /**
     * Ambil kategori income untuk form transaksi.
     */
    public function getIncomeCategories(): array
    {
        return $this->getAll('income');
    }
}
