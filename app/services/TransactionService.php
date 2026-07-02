<?php
/**
 * FinTrack — TransactionService
 *
 * Logika bisnis untuk pencatatan transaksi:
 * - Validasi saldo mencukupi sebelum expense
 * - Update saldo wallet secara atomik setelah transaksi
 * - Rollback jika terjadi error
 */

require_once APP_PATH . '/models/Transaction.php';
require_once APP_PATH . '/models/Wallet.php';

class TransactionService
{
    private Transaction $transactionModel;
    private Wallet      $walletModel;

    public function __construct()
    {
        $this->transactionModel = new Transaction();
        $this->walletModel      = new Wallet();
    }

    /**
     * Proses pencatatan transaksi baru.
     *
     * Untuk expense: validasi saldo, lalu kurangi.
     * Untuk income: langsung tambah saldo.
     *
     * @param array $data ['wallet_id', 'category_id', 'type', 'amount',
     *                     'transaction_date', 'notes']
     * @return array ['success' => bool, 'message' => string, 'data' => array|null]
     */
    public function create(array $data): array
    {
        $walletId   = (int)   $data['wallet_id'];
        $categoryId = (int)   $data['category_id'];
        $type       = (string) $data['type'];
        $amount     = (float)  $data['amount'];
        $date       = (string) $data['transaction_date'];
        $notes      = (string) ($data['notes'] ?? '');

        // ── Validasi input dasar ──────────────────────────────
        if ($amount <= 0) {
            return ['success' => false, 'message' => 'Jumlah transaksi harus lebih dari 0.'];
        }

        if (!in_array($type, ['income', 'expense'])) {
            return ['success' => false, 'message' => 'Tipe transaksi tidak valid.'];
        }

        $wallet = $this->walletModel->findById($walletId);
        if (!$wallet) {
            return ['success' => false, 'message' => 'Dompet tidak ditemukan.'];
        }

        // ── Validasi saldo untuk pengeluaran (sesuai PRD 4.2) ─
        if ($type === 'expense') {
            if (!$this->walletModel->hasSufficientBalance($walletId, $amount)) {
                return [
                    'success'        => false,
                    'message'        => 'Saldo tidak mencukupi! Saldo ' . $wallet['name']
                                        . ' saat ini: Rp ' . number_format($wallet['balance'], 0, ',', '.'),
                    'insufficient'   => true,
                    'current_balance' => $wallet['balance'],
                ];
            }
        }

        // ── Proses dalam transaksi DB (atomik) ────────────────
        try {
            $db = getDB();
            $db->beginTransaction();

            // Simpan transaksi ke tabel
            $transactionId = $this->transactionModel->create(
                $walletId, $categoryId, $type, $amount, $date, $notes
            );

            // Update saldo wallet
            $adjustment = ($type === 'income') ? $amount : -$amount;
            $this->walletModel->adjustBalance($walletId, $adjustment);

            $db->commit();

            return [
                'success' => true,
                'message' => 'Transaksi berhasil disimpan.',
                'data'    => ['id' => $transactionId],
            ];

        } catch (PDOException $e) {
            $db->rollBack();
            return [
                'success' => false,
                'message' => 'Gagal menyimpan transaksi. Silakan coba lagi.',
            ];
        }
    }

    /**
     * Proses update transaksi yang sudah ada.
     * Melakukan reversal saldo lama dan aplikasi saldo baru.
     *
     * @return array ['success' => bool, 'message' => string]
     */
    public function update(int $id, array $data): array
    {
        $existing = $this->transactionModel->findById($id);
        if (!$existing) {
            return ['success' => false, 'message' => 'Transaksi tidak ditemukan.'];
        }

        $newWalletId   = (int)   $data['wallet_id'];
        $newCategoryId = (int)   $data['category_id'];
        $newType       = (string) $data['type'];
        $newAmount     = (float)  $data['amount'];
        $newDate       = (string) $data['transaction_date'];
        $newNotes      = (string) ($data['notes'] ?? '');

        if ($newAmount <= 0) {
            return ['success' => false, 'message' => 'Jumlah transaksi harus lebih dari 0.'];
        }

        try {
            $db = getDB();
            $db->beginTransaction();

            // 1. Balikkan efek transaksi lama ke wallet lama
            $oldAdjustment = ($existing['type'] === 'income')
                ? -$existing['amount']
                :  $existing['amount'];
            $this->walletModel->adjustBalance((int) $existing['wallet_id'], $oldAdjustment);

            // 2. Validasi saldo jika tipe baru adalah expense
            if ($newType === 'expense') {
                $newWallet = $this->walletModel->findById($newWalletId);
                if ($newWallet['balance'] < $newAmount) {
                    $db->rollBack();
                    return [
                        'success'      => false,
                        'message'      => 'Saldo tidak mencukupi untuk pembaruan transaksi ini.',
                        'insufficient' => true,
                    ];
                }
            }

            // 3. Update data transaksi
            $this->transactionModel->update(
                $id, $newWalletId, $newCategoryId,
                $newType, $newAmount, $newDate, $newNotes
            );

            // 4. Terapkan efek transaksi baru ke wallet baru
            $newAdjustment = ($newType === 'income') ? $newAmount : -$newAmount;
            $this->walletModel->adjustBalance($newWalletId, $newAdjustment);

            $db->commit();

            return ['success' => true, 'message' => 'Transaksi berhasil diperbarui.'];

        } catch (PDOException $e) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Gagal memperbarui transaksi.'];
        }
    }

    /**
     * Hapus transaksi dan balikkan efek saldo ke wallet.
     *
     * @return array ['success' => bool, 'message' => string]
     */
    public function delete(int $id): array
    {
        $existing = $this->transactionModel->findById($id);
        if (!$existing) {
            return ['success' => false, 'message' => 'Transaksi tidak ditemukan.'];
        }

        try {
            $db = getDB();
            $db->beginTransaction();

            // Balikkan efek ke wallet
            $reversal = ($existing['type'] === 'income')
                ? -(float) $existing['amount']
                :  (float) $existing['amount'];
            $this->walletModel->adjustBalance((int) $existing['wallet_id'], $reversal);

            // Hapus data transaksi
            $this->transactionModel->delete($id);

            $db->commit();

            return ['success' => true, 'message' => 'Transaksi berhasil dihapus.'];

        } catch (PDOException $e) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Gagal menghapus transaksi.'];
        }
    }
}
