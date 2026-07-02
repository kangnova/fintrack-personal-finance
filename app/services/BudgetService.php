<?php
/**
 * FinTrack — BudgetService
 *
 * Logika bisnis untuk modul Budget Planner:
 * - Validasi total persentase = 100% sebelum simpan (backend gate)
 * - Simpan/replace alokasi anggaran per periode
 * - Kalkulasi alokasi nominal dari persentase
 */

require_once APP_PATH . '/models/Budget.php';
require_once APP_PATH . '/models/Category.php';

class BudgetService
{
    private Budget   $budgetModel;
    private Category $categoryModel;

    public function __construct()
    {
        $this->budgetModel   = new Budget();
        $this->categoryModel = new Category();
    }

    /**
     * Simpan alokasi anggaran bulanan ke database.
     *
     * Catatan: Validasi utama Σ% = 100 dilakukan di frontend (Vanilla JS).
     * Backend tetap memvalidasi sebagai security gate.
     *
     * @param float  $totalIncome  Nominal pendapatan dasar (untuk kalkulasi amount)
     * @param int    $month        Bulan target (1-12)
     * @param int    $year         Tahun target
     * @param array  $allocations  [['category_id' => int, 'percentage' => float], ...]
     * @return array ['success' => bool, 'message' => string]
     */
    public function saveBudgetPlan(
        float $totalIncome,
        int   $month,
        int   $year,
        array $allocations
    ): array {
        // ── Validasi backend: total persentase harus tepat 100% ──
        $totalPercentage = array_sum(array_column($allocations, 'percentage'));

        if (abs($totalPercentage - 100.0) > 0.01) {
            return [
                'success' => false,
                'message' => 'Total alokasi harus tepat 100%. Saat ini: ' . $totalPercentage . '%',
            ];
        }

        // ── Validasi income dasar ─────────────────────────────
        if ($totalIncome <= 0) {
            return [
                'success' => false,
                'message' => 'Nominal pendapatan harus lebih dari 0.',
            ];
        }

        // ── Validasi setiap kategori ada di DB ───────────────
        foreach ($allocations as $alloc) {
            $category = $this->categoryModel->findById((int) $alloc['category_id']);
            if (!$category) {
                return [
                    'success' => false,
                    'message' => 'Kategori tidak valid: ID ' . $alloc['category_id'],
                ];
            }
            if ((float) $alloc['percentage'] < 0) {
                return [
                    'success' => false,
                    'message' => 'Persentase tidak boleh negatif.',
                ];
            }
        }

        // ── Simpan ke database (replace periode yang sama) ───
        try {
            $db = getDB();
            $db->beginTransaction();

            // Hapus alokasi lama untuk periode ini
            $this->budgetModel->deleteByPeriod($month, $year);

            // Simpan alokasi baru
            foreach ($allocations as $alloc) {
                $percentage = (float) $alloc['percentage'];
                $amount     = round(($percentage / 100) * $totalIncome, 2);

                $this->budgetModel->create(
                    (int) $alloc['category_id'],
                    $percentage,
                    $amount,
                    $month,
                    $year
                );
            }

            $db->commit();

            return [
                'success' => true,
                'message' => 'Alokasi anggaran berhasil disimpan untuk '
                             . indonesianMonth($month) . ' ' . $year . '.',
            ];

        } catch (PDOException $e) {
            $db->rollBack();
            return [
                'success' => false,
                'message' => 'Gagal menyimpan anggaran. Silakan coba lagi.',
            ];
        }
    }

    /**
     * Ambil data budget untuk periode tertentu.
     *
     * @return array[]
     */
    public function getBudgetForPeriod(int $month, int $year): array
    {
        return $this->budgetModel->getByPeriod($month, $year);
    }

    /**
     * Simulasi kalkulasi alokasi (tanpa simpan ke DB).
     * Digunakan untuk Mode Simulasi di frontend.
     *
     * @param float $totalIncome
     * @param array $percentages ['category_id' => percentage, ...]
     * @return array  ['category_id' => ['percentage' => float, 'amount' => float], ...]
     */
    public function simulate(float $totalIncome, array $percentages): array
    {
        $result = [];
        foreach ($percentages as $categoryId => $percentage) {
            $result[$categoryId] = [
                'percentage' => (float) $percentage,
                'amount'     => round(((float) $percentage / 100) * $totalIncome, 2),
            ];
        }
        return $result;
    }
}
