<?php
/**
 * FinTrack — Transaction Model
 *
 * Operasi database tabel `transactions`.
 * Mendukung filter periodik (harian, mingguan, bulanan, tahunan).
 */

require_once ROOT_PATH . '/config/database.php';

class Transaction
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Ambil semua transaksi dengan JOIN ke wallet & category,
     * dengan filter opsional by period.
     *
     * @param array $filters ['period' => 'daily'|'weekly'|'monthly'|'yearly',
     *                        'wallet_id' => int, 'type' => 'income'|'expense']
     * @return array[]
     */
    public function getAll(array $filters = []): array
    {
        $where  = ['1=1'];
        $params = [];

        // Filter periode
        if (!empty($filters['period'])) {
            switch ($filters['period']) {
                case 'daily':
                    $where[] = 'DATE(t.transaction_date) = CURDATE()';
                    break;
                case 'weekly':
                    $where[] = 'YEARWEEK(t.transaction_date, 1) = YEARWEEK(CURDATE(), 1)';
                    break;
                case 'monthly':
                    $where[] = 'MONTH(t.transaction_date) = MONTH(CURDATE())
                                AND YEAR(t.transaction_date) = YEAR(CURDATE())';
                    break;
                case 'yearly':
                    $where[] = 'YEAR(t.transaction_date) = YEAR(CURDATE())';
                    break;
                case 'custom':
                    if (!empty($filters['date_from'])) {
                        $where[]              = 't.transaction_date >= :date_from';
                        $params[':date_from'] = $filters['date_from'];
                    }
                    if (!empty($filters['date_to'])) {
                        $where[]            = 't.transaction_date <= :date_to';
                        $params[':date_to'] = $filters['date_to'];
                    }
                    break;
            }
        }

        // Filter wallet
        if (!empty($filters['wallet_id'])) {
            $where[]             = 't.wallet_id = :wallet_id';
            $params[':wallet_id'] = (int) $filters['wallet_id'];
        }

        // Filter type
        if (!empty($filters['type']) && in_array($filters['type'], ['income', 'expense'])) {
            $where[]       = 't.type = :type';
            $params[':type'] = $filters['type'];
        }

        $sql = '
            SELECT
                t.*,
                w.name  AS wallet_name,
                c.name  AS category_name,
                c.type  AS category_type
            FROM transactions t
            JOIN wallets    w ON t.wallet_id    = w.id
            JOIN categories c ON t.category_id  = c.id
            WHERE ' . implode(' AND ', $where) . '
            ORDER BY t.transaction_date DESC, t.created_at DESC
        ';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Ambil satu transaksi by ID (dengan JOIN).
     *
     * @return array|false
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('
            SELECT
                t.*,
                w.name AS wallet_name,
                c.name AS category_name
            FROM transactions t
            JOIN wallets    w ON t.wallet_id   = w.id
            JOIN categories c ON t.category_id = c.id
            WHERE t.id = :id
            LIMIT 1
        ');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Simpan transaksi baru ke database.
     *
     * @return int ID transaksi baru
     */
    public function create(
        int    $walletId,
        int    $categoryId,
        string $type,
        float  $amount,
        string $transactionDate,
        string $notes = ''
    ): int {
        $stmt = $this->db->prepare('
            INSERT INTO transactions
                (wallet_id, category_id, type, amount, transaction_date, notes)
            VALUES
                (:wallet_id, :category_id, :type, :amount, :transaction_date, :notes)
        ');
        $stmt->execute([
            ':wallet_id'        => $walletId,
            ':category_id'      => $categoryId,
            ':type'             => $type,
            ':amount'           => $amount,
            ':transaction_date' => $transactionDate,
            ':notes'            => $notes,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update data transaksi.
     */
    public function update(
        int    $id,
        int    $walletId,
        int    $categoryId,
        string $type,
        float  $amount,
        string $transactionDate,
        string $notes = ''
    ): bool {
        $stmt = $this->db->prepare('
            UPDATE transactions SET
                wallet_id        = :wallet_id,
                category_id      = :category_id,
                type             = :type,
                amount           = :amount,
                transaction_date = :transaction_date,
                notes            = :notes
            WHERE id = :id
        ');
        return $stmt->execute([
            ':wallet_id'        => $walletId,
            ':category_id'      => $categoryId,
            ':type'             => $type,
            ':amount'           => $amount,
            ':transaction_date' => $transactionDate,
            ':notes'            => $notes,
            ':id'               => $id,
        ]);
    }

    /**
     * Hapus transaksi.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM transactions WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Hitung total income dan expense dalam periode tertentu.
     *
     * @return array ['total_income' => float, 'total_expense' => float]
     */
    public function getSummary(array $filters = []): array
    {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['period'])) {
            switch ($filters['period']) {
                case 'monthly':
                    $where[] = 'MONTH(transaction_date) = MONTH(CURDATE())
                                AND YEAR(transaction_date) = YEAR(CURDATE())';
                    break;
                case 'yearly':
                    $where[] = 'YEAR(transaction_date) = YEAR(CURDATE())';
                    break;
            }
        }

        $whereClause = implode(' AND ', $where);

        $stmt = $this->db->prepare("
            SELECT
                SUM(CASE WHEN type = 'income'  THEN amount ELSE 0 END) AS total_income,
                SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) AS total_expense
            FROM transactions
            WHERE {$whereClause}
        ");
        $stmt->execute($params);
        $row = $stmt->fetch();

        return [
            'total_income'  => (float) ($row['total_income']  ?? 0),
            'total_expense' => (float) ($row['total_expense'] ?? 0),
        ];
    }

    /**
     * Rekap pengeluaran per kategori (untuk laporan & budget comparison).
     *
     * @return array[] [['category_id', 'category_name', 'total_amount'], ...]
     */
    public function getExpenseByCategory(array $filters = []): array
    {
        $where  = ["t.type = 'expense'"];
        $params = [];

        if (!empty($filters['month'])) {
            $where[]        = 'MONTH(t.transaction_date) = :month';
            $params[':month'] = $filters['month'];
        }
        if (!empty($filters['year'])) {
            $where[]       = 'YEAR(t.transaction_date) = :year';
            $params[':year'] = $filters['year'];
        }

        $stmt = $this->db->prepare('
            SELECT
                c.id   AS category_id,
                c.name AS category_name,
                SUM(t.amount) AS total_amount
            FROM transactions t
            JOIN categories c ON t.category_id = c.id
            WHERE ' . implode(' AND ', $where) . '
            GROUP BY c.id, c.name
            ORDER BY total_amount DESC
        ');
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Ambil transaksi terbaru (untuk dashboard).
     */
    public function getRecent(int $limit = 5): array
    {
        $stmt = $this->db->prepare('
            SELECT
                t.*,
                w.name AS wallet_name,
                c.name AS category_name
            FROM transactions t
            JOIN wallets    w ON t.wallet_id   = w.id
            JOIN categories c ON t.category_id = c.id
            ORDER BY t.transaction_date DESC, t.created_at DESC
            LIMIT :limit
        ');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
