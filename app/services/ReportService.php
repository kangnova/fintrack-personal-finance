<?php
/**
 * FinTrack — ReportService
 *
 * Agregasi data untuk halaman laporan periodik.
 * Menggabungkan data transaksi aktual dengan target anggaran.
 */

require_once APP_PATH . '/models/Transaction.php';
require_once APP_PATH . '/models/Budget.php';
require_once APP_PATH . '/models/Wallet.php';

class ReportService
{
    private Transaction $transactionModel;
    private Budget      $budgetModel;
    private Wallet      $walletModel;

    public function __construct()
    {
        $this->transactionModel = new Transaction();
        $this->budgetModel      = new Budget();
        $this->walletModel      = new Wallet();
    }

    /**
     * Ambil ringkasan keuangan untuk dashboard.
     *
     * @return array [
     *   'total_balance'      => float,
     *   'monthly_income'     => float,
     *   'monthly_expense'    => float,
     *   'net_monthly'        => float,
     *   'recent_transactions'=> array[],
     *   'wallet_count'       => int,
     * ]
     */
    public function getDashboardSummary(): array
    {
        $summary = $this->transactionModel->getSummary(['period' => 'monthly']);

        return [
            'total_balance'       => $this->walletModel->getTotalBalance(),
            'monthly_income'      => $summary['total_income'],
            'monthly_expense'     => $summary['total_expense'],
            'net_monthly'         => $summary['total_income'] - $summary['total_expense'],
            'recent_transactions' => $this->transactionModel->getRecent(5),
            'wallet_count'        => count($this->walletModel->getAll()),
        ];
    }

    /**
     * Laporan periodik penuh: transaksi + rekap per kategori + perbandingan budget.
     *
     * @param string $period   'daily'|'weekly'|'monthly'|'yearly'
     * @param array  $extra    Parameter tambahan (date_from, date_to, wallet_id, dll)
     * @return array [
     *   'transactions'       => array[],
     *   'summary'            => ['total_income', 'total_expense', 'net'],
     *   'expense_by_category'=> array[],
     *   'budget_comparison'  => array[],  // hanya untuk monthly
     * ]
     */
    public function getPeriodReport(string $period, array $extra = []): array
    {
        $filters = array_merge(['period' => $period], $extra);

        $transactions      = $this->transactionModel->getAll($filters);
        $summary           = $this->calculateSummaryFromList($transactions);
        $expenseByCategory = $this->groupExpenseByCategory($transactions);

        // Perbandingan dengan budget (hanya untuk periode bulanan)
        $budgetComparison = [];
        if ($period === 'monthly') {
            $month  = (int) date('m');
            $year   = (int) date('Y');
            $budgets = $this->budgetModel->getByPeriod($month, $year);
            $budgetComparison = $this->buildBudgetComparison($budgets, $expenseByCategory);
        }

        return [
            'transactions'        => $transactions,
            'summary'             => $summary,
            'expense_by_category' => $expenseByCategory,
            'budget_comparison'   => $budgetComparison,
        ];
    }

    /**
     * Hitung total income, expense, dan net dari list transaksi.
     *
     * @param array[] $transactions
     * @return array ['total_income', 'total_expense', 'net']
     */
    private function calculateSummaryFromList(array $transactions): array
    {
        $income  = 0;
        $expense = 0;

        foreach ($transactions as $t) {
            if ($t['type'] === 'income') {
                $income += (float) $t['amount'];
            } else {
                $expense += (float) $t['amount'];
            }
        }

        return [
            'total_income'  => $income,
            'total_expense' => $expense,
            'net'           => $income - $expense,
        ];
    }

    /**
     * Kelompokkan pengeluaran berdasarkan kategori dari list transaksi.
     *
     * @param array[] $transactions
     * @return array[] [['category_name', 'total_amount'], ...]
     */
    private function groupExpenseByCategory(array $transactions): array
    {
        $groups = [];

        foreach ($transactions as $t) {
            if ($t['type'] !== 'expense') {
                continue;
            }
            $cat = $t['category_name'];
            if (!isset($groups[$cat])) {
                $groups[$cat] = ['category_name' => $cat, 'total_amount' => 0.0];
            }
            $groups[$cat]['total_amount'] += (float) $t['amount'];
        }

        // Urutkan dari terbesar
        usort($groups, fn($a, $b) => $b['total_amount'] <=> $a['total_amount']);
        return array_values($groups);
    }

    /**
     * Bangun perbandingan antara target anggaran dan realisasi aktual.
     *
     * @param array[] $budgets  Data dari tabel budgets
     * @param array[] $actuals  Data expense per kategori (dari groupExpenseByCategory)
     * @return array[] [
     *   ['category_name', 'allocated_amount', 'actual_amount',
     *    'allocated_percentage', 'usage_percentage', 'status'], ...
     * ]
     */
    private function buildBudgetComparison(array $budgets, array $actuals): array
    {
        // Index aktual by nama kategori untuk lookup cepat
        $actualMap = [];
        foreach ($actuals as $act) {
            $actualMap[$act['category_name']] = $act['total_amount'];
        }

        $comparison = [];
        foreach ($budgets as $budget) {
            $allocated  = (float) $budget['allocated_amount'];
            $actual     = $actualMap[$budget['category_name']] ?? 0.0;
            $usagePct   = $allocated > 0 ? round(($actual / $allocated) * 100, 1) : 0;

            $status = 'aman';
            if ($usagePct >= 100) {
                $status = 'melebihi';
            } elseif ($usagePct >= 80) {
                $status = 'mendekati';
            }

            $comparison[] = [
                'category_name'        => $budget['category_name'],
                'allocated_amount'     => $allocated,
                'actual_amount'        => $actual,
                'allocated_percentage' => (float) $budget['allocated_percentage'],
                'usage_percentage'     => $usagePct,
                'status'               => $status,
            ];
        }

        return $comparison;
    }
}
