<?php
/**
 * @var array[]  $transactions
 * @var array    $summary       ['total_income', 'total_expense', 'net']
 * @var array[]  $expenseByCategory
 * @var array[]  $budgetComparison
 * @var string   $period
 */
?>

<div class="ft-page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
        <h1 class="ft-page-title">Laporan Keuangan</h1>
        <p class="ft-page-subtitle">Rekap periodik pemasukan, pengeluaran, dan realisasi anggaran</p>
    </div>
</div>

<!-- Period Filter Tabs -->
<div class="ft-card mb-4 ft-animate">
    <div class="ft-card-body py-3">
        <div class="row align-items-center g-3">
            <div class="col-12 col-md-8">
                <div class="ft-period-tabs">
                    <?php
                    $periods = [
                        'daily'   => 'Harian',
                        'weekly'  => 'Mingguan',
                        'monthly' => 'Bulanan',
                        'yearly'  => 'Tahunan',
                    ];
                    foreach ($periods as $key => $label): ?>
                    <a href="<?= BASE_URL ?>/reports?period=<?= $key ?>"
                       class="ft-period-tab <?= $period === $key ? 'active' : '' ?>">
                        <?= $label ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4 ft-animate">
        <div class="ft-stat-card">
            <div class="ft-stat-icon ft-stat-icon--green">
                <i class="bi bi-arrow-down-circle-fill"></i>
            </div>
            <div>
                <div class="ft-stat-label">Total Pemasukan</div>
                <div class="ft-stat-value text-income"><span class="ft-balance"><?= formatRupiah($summary['total_income']) ?></span></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4 ft-animate ft-animate-delay-1">
        <div class="ft-stat-card">
            <div class="ft-stat-icon ft-stat-icon--red">
                <i class="bi bi-arrow-up-circle-fill"></i>
            </div>
            <div>
                <div class="ft-stat-label">Total Pengeluaran</div>
                <div class="ft-stat-value text-expense"><span class="ft-balance"><?= formatRupiah($summary['total_expense']) ?></span></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4 ft-animate ft-animate-delay-2">
        <div class="ft-stat-card">
            <?php $net = $summary['net']; ?>
            <div class="ft-stat-icon <?= $net >= 0 ? 'ft-stat-icon--green' : 'ft-stat-icon--red' ?>">
                <i class="bi bi-calculator"></i>
            </div>
            <div>
                <div class="ft-stat-label">Selisih Bersih</div>
                <div class="ft-stat-value <?= $net >= 0 ? 'text-income' : 'text-expense' ?>">
                    <span class="ft-balance"><?= ($net >= 0 ? '+' : '') . formatRupiah($net) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Pengeluaran per Kategori -->
    <div class="col-12 col-lg-5 ft-animate">
        <div class="ft-card h-100">
            <div class="ft-card-header">
                <span><i class="bi bi-bar-chart-steps me-2 text-primary"></i>Pengeluaran per Kategori</span>
            </div>
            <div class="ft-card-body">
                <?php if (empty($expenseByCategory)): ?>
                    <div class="ft-empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Tidak ada pengeluaran di periode ini.</p>
                    </div>
                <?php else: ?>
                    <?php
                    $totalExp = array_sum(array_column($expenseByCategory, 'total_amount'));
                    foreach ($expenseByCategory as $i => $cat):
                        $pct = $totalExp > 0 ? round(($cat['total_amount'] / $totalExp) * 100, 1) : 0;
                    ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span style="font-size:.875rem;font-weight:600;"><?= e($cat['category_name']) ?></span>
                            <span style="font-size:.875rem;color:var(--ft-gray-600);">
                                <?= $pct ?>%
                            </span>
                        </div>
                        <div class="ft-progress mb-1">
                            <div class="ft-progress-bar ft-progress-bar--<?= $pct > 40 ? 'danger' : ($pct > 25 ? 'warning' : 'safe') ?>"
                                 style="width:<?= $pct ?>%"></div>
                        </div>
                        <div class="text-end" style="font-size:.8rem;color:var(--ft-gray-400);">
                            <?= formatRupiah($cat['total_amount']) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Budget vs Realisasi -->
    <div class="col-12 col-lg-7 ft-animate ft-animate-delay-1">
        <?php if (!empty($budgetComparison)): ?>
        <div class="ft-card mb-4">
            <div class="ft-card-header">
                <span><i class="bi bi-bullseye me-2 text-primary"></i>Realisasi vs Target Anggaran</span>
                <span class="ft-badge-income" style="font-size:.7rem;">Bulan Ini</span>
            </div>
            <div class="table-responsive">
                <table class="ft-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="text-end">Target</th>
                            <th class="text-end">Realisasi</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($budgetComparison as $b): ?>
                        <tr>
                            <td>
                                <div class="fw-500"><?= e($b['category_name']) ?></div>
                                <div class="ft-progress mt-1" style="width:100px;height:5px;">
                                    <div class="ft-progress-bar ft-progress-bar--<?= $b['status'] === 'aman' ? 'safe' : ($b['status'] === 'mendekati' ? 'warning' : 'danger') ?>"
                                         style="width:<?= min($b['usage_percentage'], 100) ?>%"></div>
                                </div>
                            </td>
                            <td class="text-end text-nowrap">
                                <small><?= formatRupiah($b['allocated_amount']) ?></small>
                            </td>
                            <td class="text-end text-nowrap">
                                <span class="<?= $b['actual_amount'] > $b['allocated_amount'] ? 'text-expense' : 'text-income' ?>">
                                    <?= formatRupiah($b['actual_amount']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if ($b['status'] === 'melebihi'): ?>
                                    <span class="ft-badge-expense">Melebihi</span>
                                <?php elseif ($b['status'] === 'mendekati'): ?>
                                    <span style="background:#fef3c7;color:#92400e;font-size:.75rem;font-weight:600;padding:.3rem .65rem;border-radius:999px;">Mendekati</span>
                                <?php else: ?>
                                    <span class="ft-badge-income">Aman</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php else: ?>
        <div class="ft-card mb-4">
            <div class="ft-card-body ft-empty-state">
                <i class="bi bi-bullseye"></i>
                <p>Belum ada target anggaran bulan ini.</p>
                <a href="<?= BASE_URL ?>/budget" class="ft-btn ft-btn-primary mt-2">
                    <i class="bi bi-plus-lg"></i> Buat Budget Plan
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Transaction List -->
        <div class="ft-card ft-animate ft-animate-delay-2">
            <div class="ft-card-header">
                <span><i class="bi bi-list-ul me-2 text-primary"></i>Detail Transaksi</span>
                <span class="text-muted" style="font-size:.8rem;"><?= count($transactions) ?> transaksi</span>
            </div>
            <?php if (empty($transactions)): ?>
                <div class="ft-empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Tidak ada transaksi untuk periode ini.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="ft-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th class="d-none-mobile">Dompet</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td class="text-nowrap"><?= date('d M Y', strtotime($t['transaction_date'])) ?></td>
                                <td>
                                    <span class="<?= $t['type'] === 'income' ? 'ft-badge-income' : 'ft-badge-expense' ?>">
                                        <?= $t['type'] === 'income' ? 'Masuk' : 'Keluar' ?>
                                    </span>
                                    <span class="ms-1 fw-500"><?= e($t['category_name']) ?></span>
                                </td>
                                <td class="d-none-mobile"><small class="text-muted"><?= e($t['wallet_name']) ?></small></td>
                                <td class="text-end text-nowrap">
                                    <span class="<?= $t['type'] === 'income' ? 'ft-amount-income' : 'ft-amount-expense' ?>">
                                        <?= $t['type'] === 'income' ? '+' : '-' ?><?= formatRupiah($t['amount']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
