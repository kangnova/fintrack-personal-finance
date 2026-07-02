<?php
/**
 * FinTrack — BudgetController
 */

require_once APP_PATH . '/services/BudgetService.php';
require_once APP_PATH . '/models/Category.php';

class BudgetController
{
    private BudgetService $budgetService;
    private Category      $categoryModel;

    public function __construct()
    {
        $this->budgetService = new BudgetService();
        $this->categoryModel = new Category();
    }

    /** Halaman Budget Planner */
    public function index(): void
    {
        $month = (int) ($_GET['month'] ?? date('m'));
        $year  = (int) ($_GET['year']  ?? date('Y'));

        $expenseCategories = $this->categoryModel->getExpenseCategories();
        $currentBudgets    = $this->budgetService->getBudgetForPeriod($month, $year);

        // Buat map budget by category_id untuk kemudahan di view
        $budgetMap = [];
        foreach ($currentBudgets as $b) {
            $budgetMap[$b['category_id']] = $b;
        }

        $pageTitle = 'Budget Planner';
        $viewFile  = 'budget/index.php';
        include VIEWS_PATH . '/layouts/main.php';
    }

    /** Simpan alokasi budget ke database */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('budget');
            return;
        }

        $month       = (int) ($_POST['period_month']  ?? date('m'));
        $year        = (int) ($_POST['period_year']   ?? date('Y'));
        $totalIncome = (float) ($_POST['total_income'] ?? 0);

        // Parse alokasi: category_id[] dan percentage[]
        $categoryIds = $_POST['category_id']  ?? [];
        $percentages = $_POST['percentage']   ?? [];

        $allocations = [];
        foreach ($categoryIds as $i => $catId) {
            if (!empty($catId) && isset($percentages[$i])) {
                $allocations[] = [
                    'category_id' => (int) $catId,
                    'percentage'  => (float) $percentages[$i],
                ];
            }
        }

        $result = $this->budgetService->saveBudgetPlan(
            $totalIncome, $month, $year, $allocations
        );

        setFlash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('budget?month=' . $month . '&year=' . $year);
    }
}
