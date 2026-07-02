<?php
/**
 * @var array    $transaction
 * @var array[]  $wallets
 * @var array[]  $incomeCategories
 * @var array[]  $expenseCategories
 */
?>

<div class="ft-page-header">
    <a href="<?= BASE_URL ?>/transactions" class="text-decoration-none text-muted d-inline-flex align-items-center gap-1 mb-2" style="font-size:.875rem;">
        <i class="bi bi-arrow-left"></i> Kembali ke Transaksi
    </a>
    <h1 class="ft-page-title">Edit Transaksi</h1>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-6">
        <div class="ft-card ft-animate">
            <div class="ft-card-body">
                <form method="POST" action="<?= BASE_URL ?>/transactions/<?= (int)$transaction['id'] ?>/update">

                    <!-- Type Toggle -->
                    <div class="mb-4">
                        <label class="ft-form-label">Tipe Transaksi</label>
                        <div class="ft-type-toggle">
                            <button type="button" id="btnIncome"
                                    class="ft-type-btn <?= $transaction['type'] === 'income' ? 'active-income' : '' ?>"
                                    onclick="setType('income')">
                                <i class="bi bi-arrow-down-circle-fill me-1"></i> Pemasukan
                            </button>
                            <button type="button" id="btnExpense"
                                    class="ft-type-btn <?= $transaction['type'] === 'expense' ? 'active-expense' : '' ?>"
                                    onclick="setType('expense')">
                                <i class="bi bi-arrow-up-circle-fill me-1"></i> Pengeluaran
                            </button>
                        </div>
                        <input type="hidden" name="type" id="inputType" value="<?= e($transaction['type']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="ft-form-label" for="amount">Jumlah (Rp) <span class="text-danger">*</span></label>
                        <input type="number" id="amount" name="amount" class="form-control ft-form-control"
                               value="<?= e($transaction['amount']) ?>" min="1" step="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label class="ft-form-label" for="wallet_id">Dompet <span class="text-danger">*</span></label>
                        <select id="wallet_id" name="wallet_id" class="form-select ft-form-control" required>
                            <?php foreach ($wallets as $w): ?>
                            <option value="<?= $w['id'] ?>" <?= $transaction['wallet_id'] == $w['id'] ? 'selected' : '' ?>>
                                <?= e($w['name']) ?> (<?= formatRupiah($w['balance']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="ft-form-label" for="category_id">Kategori <span class="text-danger">*</span></label>
                        <select id="category_id" name="category_id" class="form-select ft-form-control" required>
                            <optgroup label="📈 Pemasukan">
                                <?php foreach ($incomeCategories as $c): ?>
                                <option value="<?= $c['id'] ?>" data-type="income"
                                    <?= $transaction['category_id'] == $c['id'] ? 'selected' : '' ?>>
                                    <?= e($c['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="📉 Pengeluaran">
                                <?php foreach ($expenseCategories as $c): ?>
                                <option value="<?= $c['id'] ?>" data-type="expense"
                                    <?= $transaction['category_id'] == $c['id'] ? 'selected' : '' ?>>
                                    <?= e($c['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="ft-form-label" for="transaction_date">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" id="transaction_date" name="transaction_date"
                               class="form-control ft-form-control"
                               value="<?= e($transaction['transaction_date']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="ft-form-label" for="notes">Catatan</label>
                        <textarea id="notes" name="notes" rows="3"
                                  class="form-control ft-form-control"><?= e($transaction['notes'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="ft-btn ft-btn-primary flex-fill" id="btnSubmit">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
                        </button>
                        <a href="<?= BASE_URL ?>/transactions" class="ft-btn ft-btn-outline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function setType(type) {
    document.getElementById('inputType').value = type;
    document.getElementById('btnIncome').className  = 'ft-type-btn' + (type === 'income' ? ' active-income' : '');
    document.getElementById('btnExpense').className = 'ft-type-btn' + (type === 'expense' ? ' active-expense' : '');
    document.getElementById('btnSubmit').style.background = type === 'income' ? 'var(--ft-success)' : 'var(--ft-primary)';
}
setType(document.getElementById('inputType').value);
</script>
