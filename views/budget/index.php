<?php
/**
 * @var array[]  $expenseCategories
 * @var array[]  $currentBudgets
 * @var array    $budgetMap   [category_id => budget_row]
 * @var int      $month
 * @var int      $year
 */
?>

<div class="ft-page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
        <h1 class="ft-page-title">Budget Planner</h1>
        <p class="ft-page-subtitle">Alokasikan anggaran bulanan dengan persentase — total harus tepat 100%</p>
    </div>
    <!-- Period Selector -->
    <form method="GET" action="" class="d-flex gap-2 align-items-center">
        <select name="month" class="form-select ft-form-control" style="width:auto;">
            <?php for ($m = 1; $m <= 12; $m++): ?>
            <option value="<?= $m ?>" <?= $m == $month ? 'selected' : '' ?>>
                <?= indonesianMonth($m) ?>
            </option>
            <?php endfor; ?>
        </select>
        <input type="number" name="year" class="ft-form-control" style="width:90px;"
               value="<?= $year ?>" min="2020" max="2030">
        <button type="submit" class="ft-btn ft-btn-outline">
            <i class="bi bi-calendar3"></i>
        </button>
    </form>
</div>

<div class="row g-4">
    <!-- ── KIRI: Budget Form ─────────────────────────────────── -->
    <div class="col-12 col-lg-7">
        <form method="POST" action="<?= BASE_URL ?>/budget/store" id="budgetForm">
            <input type="hidden" name="period_month" value="<?= $month ?>">
            <input type="hidden" name="period_year"  value="<?= $year ?>">

            <!-- Nominal Income Input -->
            <div class="ft-card mb-4 ft-animate">
                <div class="ft-card-header">
                    <span><i class="bi bi-cash-coin me-2 text-primary"></i>Nominal Pendapatan Dasar</span>
                </div>
                <div class="ft-card-body">
                    <label class="ft-form-label" for="totalIncome">Total Pendapatan (Rp)</label>
                    <input type="number" id="totalIncome" name="total_income"
                           class="form-control ft-form-control"
                           placeholder="cth: 5000000" min="1" step="1000"
                           value="<?= e($_POST['total_income'] ?? '') ?>">
                    <small class="text-muted">Jumlah pendapatan ini digunakan untuk menghitung nominal alokasi.</small>
                </div>
            </div>

            <!-- Category Allocation Table -->
            <div class="ft-card mb-4 ft-animate ft-animate-delay-1">
                <div class="ft-card-header">
                    <span><i class="bi bi-sliders me-2 text-primary"></i>Alokasi Per Kategori</span>
                    <button type="button" id="btnReset" class="ft-btn ft-btn-outline ft-btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="ft-table">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th class="text-center" style="width:110px;">Persentase</th>
                                <th class="text-end">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($expenseCategories as $i => $cat): ?>
                            <?php $existing = $budgetMap[$cat['id']] ?? null; ?>
                            <tr>
                                <td>
                                    <div class="fw-500"><?= e($cat['name']) ?></div>
                                    <input type="hidden" name="category_id[]" value="<?= $cat['id'] ?>">
                                </td>
                                <td class="text-center">
                                    <input type="number"
                                           class="ft-pct-input pct-input"
                                           name="percentage[]"
                                           id="pct_<?= $cat['id'] ?>"
                                           data-cat-id="<?= $cat['id'] ?>"
                                           value="<?= $existing ? e($existing['allocated_percentage']) : '0' ?>"
                                           min="0" max="100" step="0.5">
                                    <small class="text-muted">%</small>
                                </td>
                                <td class="text-end">
                                    <span id="amount_<?= $cat['id'] ?>" style="font-weight:600;color:var(--ft-gray-600);">
                                        Rp 0
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Save Button -->
            <button type="submit" id="btnSaveBudget" class="ft-btn ft-btn-primary w-100" disabled>
                <i class="bi bi-save me-1"></i>
                Simpan sebagai Target Anggaran <?= indonesianMonth($month) . ' ' . $year ?>
            </button>
            <p class="text-center mt-2" style="font-size:.8rem;color:var(--ft-gray-400);">
                Tombol aktif hanya jika total alokasi tepat 100% dan nominal pendapatan diisi.
            </p>
        </form>
    </div>

    <!-- ── KANAN: Live Summary ───────────────────────────────── -->
    <div class="col-12 col-lg-5">
        <!-- Total Percentage Monitor -->
        <div class="ft-card mb-4 ft-animate" style="position:sticky;top:80px;">
            <div class="ft-card-header">
                <span><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Monitor Alokasi</span>
            </div>
            <div class="ft-card-body">
                <!-- Big Percentage Display -->
                <div class="text-center mb-3">
                    <div id="totalPctDisplay" class="ft-total-pct is-under">0%</div>
                    <div style="font-size:.875rem;color:var(--ft-gray-400);">dari total 100%</div>
                </div>

                <!-- Progress Bar -->
                <div class="ft-progress mb-3">
                    <div id="totalPctBar" class="ft-progress-bar ft-progress-bar--safe" style="width:0%"></div>
                </div>

                <!-- Status Message -->
                <div id="pctStatusMsg" class="text-center" style="font-size:.875rem;font-weight:500;">
                    ⚠️ Sisa alokasi: 100% belum dialokasikan.
                </div>

                <div class="ft-divider"></div>

                <!-- Tips -->
                <div style="font-size:.8rem;color:var(--ft-gray-400);">
                    <p class="mb-1"><strong>Tips Populer:</strong></p>
                    <ul class="mb-0 ps-3">
                        <li>50/30/20 Rule: Kebutuhan 50%, Keinginan 30%, Tabungan 20%</li>
                        <li>Metode Envelope: Bagi ke amplop kategori spesifik</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Existing Budget (if any) -->
        <?php if (!empty($currentBudgets)): ?>
        <div class="ft-card ft-animate ft-animate-delay-1">
            <div class="ft-card-header">
                <span><i class="bi bi-bookmark-check me-2 text-success"></i>
                    Target Tersimpan — <?= indonesianMonth($month) . ' ' . $year ?>
                </span>
            </div>
            <div class="ft-card-body p-0">
                <?php foreach ($currentBudgets as $b): ?>
                <div style="padding:.75rem 1.25rem;border-bottom:1px solid var(--ft-gray-100);">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span style="font-size:.875rem;font-weight:600;"><?= e($b['category_name']) ?></span>
                        <span style="font-size:.875rem;color:var(--ft-primary);font-weight:700;">
                            <?= $b['allocated_percentage'] ?>%
                        </span>
                    </div>
                    <div class="ft-progress" style="height:6px;">
                        <div class="ft-progress-bar ft-progress-bar--safe"
                             style="width:<?= min($b['allocated_percentage'], 100) ?>%"></div>
                    </div>
                    <div class="text-end" style="font-size:.75rem;color:var(--ft-gray-400);margin-top:.2rem;">
                        <?= formatRupiah($b['allocated_amount']) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Load budget-calculator.js HANYA di halaman ini -->
<script src="<?= BASE_URL ?>/public/js/budget-calculator.js"></script>
