<?php
/**
 * FinTrack — ReportController
 */

require_once APP_PATH . '/services/ReportService.php';

class ReportController
{
    private ReportService $reportService;

    public function __construct()
    {
        $this->reportService = new ReportService();
    }

    /** Halaman laporan periodik */
    public function index(): void
    {
        $period   = $_GET['period']    ?? 'monthly';
        $walletId = isset($_GET['wallet_id']) ? (int) $_GET['wallet_id'] : null;

        $extra = [];
        if ($walletId) {
            $extra['wallet_id'] = $walletId;
        }

        // Untuk custom range
        if ($period === 'custom') {
            $extra['date_from'] = $_GET['date_from'] ?? '';
            $extra['date_to']   = $_GET['date_to']   ?? '';
        }

        $reportData = $this->reportService->getPeriodReport($period, $extra);

        // Data untuk view
        $transactions       = $reportData['transactions'];
        $summary            = $reportData['summary'];
        $expenseByCategory  = $reportData['expense_by_category'];
        $budgetComparison   = $reportData['budget_comparison'];
        $pageTitle          = 'Laporan Keuangan';
        $viewFile           = 'reports/index.php';
        include VIEWS_PATH . '/layouts/main.php';
    }
}
