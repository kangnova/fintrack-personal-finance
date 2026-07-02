<?php
/**
 * FinTrack — WalletService
 *
 * Logika bisnis untuk manajemen dompet.
 */

require_once APP_PATH . '/models/Wallet.php';

class WalletService
{
    private Wallet $walletModel;

    public function __construct()
    {
        $this->walletModel = new Wallet();
    }

    /**
     * Buat wallet baru dengan validasi nama.
     *
     * @return array ['success' => bool, 'message' => string, 'data' => array|null]
     */
    public function create(string $name, float $initialBalance = 0.00): array
    {
        $name = trim($name);

        if (empty($name)) {
            return ['success' => false, 'message' => 'Nama dompet tidak boleh kosong.'];
        }

        if (strlen($name) > 100) {
            return ['success' => false, 'message' => 'Nama dompet maksimal 100 karakter.'];
        }

        if ($initialBalance < 0) {
            return ['success' => false, 'message' => 'Saldo awal tidak boleh negatif.'];
        }

        $id = $this->walletModel->create($name, $initialBalance);

        return [
            'success' => true,
            'message' => "Dompet \"{$name}\" berhasil dibuat.",
            'data'    => ['id' => $id],
        ];
    }

    /**
     * Update nama wallet.
     *
     * @return array ['success' => bool, 'message' => string]
     */
    public function update(int $id, string $name): array
    {
        $name = trim($name);

        if (empty($name)) {
            return ['success' => false, 'message' => 'Nama dompet tidak boleh kosong.'];
        }

        $wallet = $this->walletModel->findById($id);
        if (!$wallet) {
            return ['success' => false, 'message' => 'Dompet tidak ditemukan.'];
        }

        $this->walletModel->update($id, $name, (float) $wallet['balance']);

        return ['success' => true, 'message' => "Dompet berhasil diperbarui."];
    }

    /**
     * Hapus wallet (hanya jika tidak ada transaksi — atau biarkan CASCADE dari DB).
     *
     * @return array ['success' => bool, 'message' => string]
     */
    public function delete(int $id): array
    {
        $wallet = $this->walletModel->findById($id);
        if (!$wallet) {
            return ['success' => false, 'message' => 'Dompet tidak ditemukan.'];
        }

        $this->walletModel->delete($id);

        return [
            'success' => true,
            'message' => "Dompet \"{$wallet['name']}\" berhasil dihapus.",
        ];
    }

    /**
     * Ambil semua wallet.
     */
    public function getAll(): array
    {
        return $this->walletModel->getAll();
    }

    /**
     * Ambil satu wallet by ID.
     */
    public function findById(int $id): array|false
    {
        return $this->walletModel->findById($id);
    }

    /**
     * Ambil total saldo semua wallet.
     */
    public function getTotalBalance(): float
    {
        return $this->walletModel->getTotalBalance();
    }
}
