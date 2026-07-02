<?php
/**
 * FinTrack — DashboardController
 */

require_once APP_PATH . '/services/ReportService.php';

class DashboardController
{
    private ReportService $reportService;

    public function __construct()
    {
        $this->reportService = new ReportService();
    }

    /**
     * Tampilkan halaman dashboard utama.
     */
    public function index(): void
    {
        $data      = $this->reportService->getDashboardSummary();
        $pageTitle = 'Dashboard';
        $viewFile  = 'dashboard/index.php';
        include VIEWS_PATH . '/layouts/main.php';
    }
}
