<?php
/**
 * @var array[]  $wallets
 * @var array[]  $incomeCategories
 * @var array[]  $expenseCategories
 * @var string   $defaultType  'income' | 'expense'
 */
?>

<div class="ft-page-header">
    <a href="<?= BASE_URL ?>/transactions" class="text-decoration-none text-muted d-inline-flex align-items-center gap-1 mb-2" style="font-size:.875rem;">
        <i class="bi bi-arrow-left"></i> Kembali ke Transaksi
    </a>
    <h1 class="ft-page-title">Tambah Transaksi</h1>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-6">
        <div class="ft-card ft-animate">
            <div class="ft-card-body">
                <form method="POST" action="<?= BASE_URL ?>/transactions/store" id="transactionForm">

                    <!-- Type Toggle -->
                    <div class="mb-4">
                        <label class="ft-form-label">Tipe Transaksi</label>
                        <div class="ft-type-toggle">
                            <button type="button" id="btnIncome" class="ft-type-btn <?= $defaultType === 'income' ? 'active-income' : '' ?>"
                                    onclick="setType('income')">
                                <i class="bi bi-arrow-down-circle-fill me-1"></i> Pemasukan
                            </button>
                            <button type="button" id="btnExpense" class="ft-type-btn <?= $defaultType === 'expense' ? 'active-expense' : '' ?>"
                                    onclick="setType('expense')">
                                <i class="bi bi-arrow-up-circle-fill me-1"></i> Pengeluaran
                            </button>
                        </div>
                        <input type="hidden" name="type" id="inputType" value="<?= e($defaultType) ?>">
                    </div>

                    <!-- Amount -->
                    <div class="mb-3">
                        <label class="ft-form-label" for="amount">Jumlah (Rp) <span class="text-danger">*</span></label>
                        <input type="number" id="amount" name="amount" class="form-control ft-form-control"
                               placeholder="0" min="1" step="0.01"
                               value="<?= e($_POST['amount'] ?? '') ?>" required>
                    </div>

                    <!-- Wallet -->
                    <div class="mb-3">
                        <label class="ft-form-label" for="wallet_id">Dompet <span class="text-danger">*</span></label>
                        <select id="wallet_id" name="wallet_id" class="form-select ft-form-control" required>
                            <option value="">-- Pilih Dompet --</option>
                            <?php foreach ($wallets as $w): ?>
                            <option value="<?= $w['id'] ?>" <?= (isset($_POST['wallet_id']) && $_POST['wallet_id'] == $w['id']) ? 'selected' : '' ?>>
                                <?= e($w['name']) ?> (<?= formatRupiah($w['balance']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label class="ft-form-label" for="category_id">Kategori <span class="text-danger">*</span></label>
                        <select id="category_id" name="category_id" class="form-select ft-form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <optgroup label="📈 Pemasukan" id="incomeGroup">
                                <?php foreach ($incomeCategories as $c): ?>
                                <option value="<?= $c['id'] ?>" data-type="income"
                                    <?= (isset($_POST['category_id']) && $_POST['category_id'] == $c['id']) ? 'selected' : '' ?>>
                                    <?= e($c['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="📉 Pengeluaran" id="expenseGroup">
                                <?php foreach ($expenseCategories as $c): ?>
                                <option value="<?= $c['id'] ?>" data-type="expense"
                                    <?= (isset($_POST['category_id']) && $_POST['category_id'] == $c['id']) ? 'selected' : '' ?>>
                                    <?= e($c['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                    </div>

                    <!-- Date -->
                    <div class="mb-3">
                        <label class="ft-form-label" for="transaction_date">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" id="transaction_date" name="transaction_date"
                               class="form-control ft-form-control"
                               value="<?= e($_POST['transaction_date'] ?? date('Y-m-d')) ?>"
                               max="<?= date('Y-m-d') ?>" required>
                    </div>

                    <!-- Notes -->
                    <div class="mb-4">
                        <label class="ft-form-label" for="notes">Catatan (Opsional)</label>
                        <textarea id="notes" name="notes" rows="3"
                                  class="form-control ft-form-control"
                                  placeholder="Keterangan tambahan..."><?= e($_POST['notes'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="ft-btn ft-btn-primary flex-fill" id="btnSubmit">
                            <i class="bi bi-check-lg"></i> Simpan Transaksi
                        </button>
                        <a href="<?= BASE_URL ?>/transactions" class="ft-btn ft-btn-outline">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function setType(type) {
    document.getElementById('inputType').value = type;

    const btnIncome  = document.getElementById('btnIncome');
    const btnExpense = document.getElementById('btnExpense');
    const btnSubmit  = document.getElementById('btnSubmit');

    btnIncome.className  = 'ft-type-btn' + (type === 'income'  ? ' active-income'  : '');
    btnExpense.className = 'ft-type-btn' + (type === 'expense' ? ' active-expense' : '');

    // Ubah warna tombol simpan
    if (type === 'income') {
        btnSubmit.style.background = 'var(--ft-success)';
    } else {
        btnSubmit.style.background = 'var(--ft-primary)';
    }
}
// Init
setType(document.getElementById('inputType').value);
</script>
