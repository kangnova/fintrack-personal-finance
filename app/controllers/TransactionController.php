<?php
/**
 * FinTrack — TransactionController
 */

require_once APP_PATH . '/services/TransactionService.php';
require_once APP_PATH . '/models/Transaction.php';
require_once APP_PATH . '/models/Wallet.php';
require_once APP_PATH . '/models/Category.php';

class TransactionController
{
    private TransactionService $transactionService;
    private Transaction        $transactionModel;
    private Wallet             $walletModel;
    private Category           $categoryModel;

    public function __construct()
    {
        $this->transactionService = new TransactionService();
        $this->transactionModel   = new Transaction();
        $this->walletModel        = new Wallet();
        $this->categoryModel      = new Category();
    }

    /** Daftar transaksi dengan filter periode */
    public function index(): void
    {
        $period   = $_GET['period']    ?? 'monthly';
        $walletId = isset($_GET['wallet_id']) ? (int) $_GET['wallet_id'] : null;

        $filters = ['period' => $period];
        if ($walletId) {
            $filters['wallet_id'] = $walletId;
        }

        $transactions = $this->transactionModel->getAll($filters);
        $wallets      = $this->walletModel->getAll();

        // Hitung summary dari list
        $totalIncome  = array_sum(array_column(
            array_filter($transactions, fn($t) => $t['type'] === 'income'), 'amount'
        ));
        $totalExpense = array_sum(array_column(
            array_filter($transactions, fn($t) => $t['type'] === 'expense'), 'amount'
        ));

        $pageTitle    = 'Riwayat Transaksi';
        $viewFile     = 'transactions/index.php';
        include VIEWS_PATH . '/layouts/main.php';
    }

    /** Form tambah transaksi */
    public function create(): void
    {
        $wallets          = $this->walletModel->getAll();
        $incomeCategories = $this->categoryModel->getIncomeCategories();
        $expenseCategories= $this->categoryModel->getExpenseCategories();
        $defaultType      = $_GET['type'] ?? 'expense';
        $pageTitle        = 'Tambah Transaksi';
        $viewFile         = 'transactions/create.php';
        include VIEWS_PATH . '/layouts/main.php';
    }

    /** Proses simpan transaksi baru */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('transactions');
            return;
        }

        $result = $this->transactionService->create([
            'wallet_id'        => $_POST['wallet_id']        ?? 0,
            'category_id'      => $_POST['category_id']      ?? 0,
            'type'             => $_POST['type']             ?? '',
            'amount'           => $_POST['amount']           ?? 0,
            'transaction_date' => $_POST['transaction_date'] ?? date('Y-m-d'),
            'notes'            => $_POST['notes']            ?? '',
        ]);

        // Jika saldo tidak cukup, kembalikan ke form dengan warning
        if (!$result['success'] && !empty($result['insufficient'])) {
            setFlash('warning', $result['message']);
            redirect('transactions/create');
            return;
        }

        setFlash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('transactions');
    }

    /** Form edit transaksi */
    public function edit(int $id): void
    {
        $transaction       = $this->transactionModel->findById($id);
        if (!$transaction) {
            setFlash('danger', 'Transaksi tidak ditemukan.');
            redirect('transactions');
            return;
        }
        $wallets           = $this->walletModel->getAll();
        $incomeCategories  = $this->categoryModel->getIncomeCategories();
        $expenseCategories = $this->categoryModel->getExpenseCategories();
        $pageTitle         = 'Edit Transaksi';
        $viewFile          = 'transactions/edit.php';
        include VIEWS_PATH . '/layouts/main.php';
    }

    /** Proses update transaksi */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('transactions');
            return;
        }

        $result = $this->transactionService->update($id, [
            'wallet_id'        => $_POST['wallet_id']        ?? 0,
            'category_id'      => $_POST['category_id']      ?? 0,
            'type'             => $_POST['type']             ?? '',
            'amount'           => $_POST['amount']           ?? 0,
            'transaction_date' => $_POST['transaction_date'] ?? date('Y-m-d'),
            'notes'            => $_POST['notes']            ?? '',
        ]);

        setFlash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('transactions');
    }

    /** Proses hapus transaksi */
    public function delete(int $id): void
    {
        $result = $this->transactionService->delete($id);
        setFlash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('transactions');
    }
}
