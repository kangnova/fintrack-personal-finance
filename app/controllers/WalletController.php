<?php
/**
 * FinTrack — WalletController
 */

require_once APP_PATH . '/services/WalletService.php';

class WalletController
{
    private WalletService $walletService;

    public function __construct()
    {
        $this->walletService = new WalletService();
    }

    /** Daftar semua wallet */
    public function index(): void
    {
        $wallets      = $this->walletService->getAll();
        $totalBalance = $this->walletService->getTotalBalance();
        $pageTitle    = 'Manajemen Dompet';
        $viewFile     = 'wallets/index.php';
        include VIEWS_PATH . '/layouts/main.php';
    }

    /** Form tambah wallet */
    public function create(): void
    {
        $pageTitle = 'Tambah Dompet';
        $viewFile  = 'wallets/create.php';
        include VIEWS_PATH . '/layouts/main.php';
    }

    /** Proses simpan wallet baru */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('wallets');
            return;
        }

        $result = $this->walletService->create(
            $_POST['name']            ?? '',
            (float) ($_POST['balance'] ?? 0)
        );

        setFlash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('wallets');
    }

    /** Form edit wallet */
    public function edit(int $id): void
    {
        $wallet = $this->walletService->findById($id);
        if (!$wallet) {
            setFlash('danger', 'Dompet tidak ditemukan.');
            redirect('wallets');
            return;
        }
        $pageTitle = 'Edit Dompet';
        $viewFile  = 'wallets/edit.php';
        include VIEWS_PATH . '/layouts/main.php';
    }

    /** Proses update wallet */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('wallets');
            return;
        }

        $result = $this->walletService->update($id, $_POST['name'] ?? '');
        setFlash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('wallets');
    }

    /** Proses hapus wallet */
    public function delete(int $id): void
    {
        $result = $this->walletService->delete($id);
        setFlash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('wallets');
    }
}
