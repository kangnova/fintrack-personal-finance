<?php
/**
 * FinTrack — Budget Model
 *
 * Operasi database tabel `budgets` (alokasi anggaran bulanan).
 */

require_once ROOT_PATH . '/config/database.php';

class Budget
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Ambil semua budget untuk bulan & tahun tertentu (dengan JOIN kategori).
     *
     * @return array[]
     */
    public function getByPeriod(int $month, int $year): array
    {
        $stmt = $this->db->prepare('
            SELECT
                b.*,
                c.name AS category_name,
                c.type AS category_type
            FROM budgets b
            JOIN categories c ON b.category_id = c.id
            WHERE b.period_month = :month AND b.period_year = :year
            ORDER BY b.allocated_percentage DESC
        ');
        $stmt->execute([':month' => $month, ':year' => $year]);
        return $stmt->fetchAll();
    }

    /**
     * Ambil satu budget by ID.
     *
     * @return array|false
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('
            SELECT b.*, c.name AS category_name
            FROM budgets b
            JOIN categories c ON b.category_id = c.id
            WHERE b.id = :id LIMIT 1
        ');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Cek apakah sudah ada budget untuk kategori di periode tertentu.
     *
     * @return array|false
     */
    public function findByCategory(int $categoryId, int $month, int $year): array|false
    {
        $stmt = $this->db->prepare('
            SELECT * FROM budgets
            WHERE category_id  = :category_id
              AND period_month  = :month
              AND period_year   = :year
            LIMIT 1
        ');
        $stmt->execute([
            ':category_id' => $categoryId,
            ':month'       => $month,
            ':year'        => $year,
        ]);
        return $stmt->fetch();
    }

    /**
     * Simpan satu baris budget baru.
     *
     * @return int ID budget baru
     */
    public function create(
        int   $categoryId,
        float $percentage,
        float $amount,
        int   $month,
        int   $year
    ): int {
        $stmt = $this->db->prepare('
            INSERT INTO budgets
                (category_id, allocated_percentage, allocated_amount, period_month, period_year)
            VALUES
                (:category_id, :percentage, :amount, :month, :year)
        ');
        $stmt->execute([
            ':category_id' => $categoryId,
            ':percentage'  => $percentage,
            ':amount'      => $amount,
            ':month'       => $month,
            ':year'        => $year,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update budget yang sudah ada.
     */
    public function update(
        int   $id,
        float $percentage,
        float $amount
    ): bool {
        $stmt = $this->db->prepare('
            UPDATE budgets
            SET allocated_percentage = :percentage,
                allocated_amount     = :amount
            WHERE id = :id
        ');
        return $stmt->execute([
            ':percentage' => $percentage,
            ':amount'     => $amount,
            ':id'         => $id,
        ]);
    }

    /**
     * Hapus semua budget untuk periode tertentu (sebelum replace dengan yang baru).
     */
    public function deleteByPeriod(int $month, int $year): bool
    {
        $stmt = $this->db->prepare('
            DELETE FROM budgets
            WHERE period_month = :month AND period_year = :year
        ');
        return $stmt->execute([':month' => $month, ':year' => $year]);
    }

    /**
     * Hapus satu budget by ID.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM budgets WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Hitung total persentase yang sudah dialokasikan pada periode tertentu.
     */
    public function getTotalPercentage(int $month, int $year): float
    {
        $stmt = $this->db->prepare('
            SELECT SUM(allocated_percentage) AS total
            FROM budgets
            WHERE period_month = :month AND period_year = :year
        ');
        $stmt->execute([':month' => $month, ':year' => $year]);
        $row = $stmt->fetch();
        return (float) ($row['total'] ?? 0);
    }
}
