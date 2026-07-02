<?php
/**
 * @var array[]  $transactions
 * @var array[]  $wallets
 * @var float    $totalIncome
 * @var float    $totalExpense
 * @var string   $period
 */
?>

<div class="ft-page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
        <h1 class="ft-page-title">Riwayat Transaksi</h1>
        <p class="ft-page-subtitle">Semua pemasukan dan pengeluaran Anda</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/transactions/create?type=income" class="ft-btn ft-btn-outline">
            <i class="bi bi-arrow-down-circle"></i> <span class="d-none d-sm-inline">Masuk</span>
        </a>
        <a href="<?= BASE_URL ?>/transactions/create?type=expense" class="ft-btn ft-btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah
        </a>
    </div>
</div>

<!-- Filter Bar -->
<div class="ft-card mb-4 ft-animate">
    <div class="ft-card-body py-3">
        <div class="row align-items-center g-3">
            <!-- Period Filter -->
            <div class="col-12 col-md-6">
                <div class="ft-period-tabs">
                    <?php
                    $periods = [
                        'daily'   => 'Hari Ini',
                        'weekly'  => 'Minggu Ini',
                        'monthly' => 'Bulan Ini',
                        'yearly'  => 'Tahun Ini',
                    ];
                    foreach ($periods as $key => $label):
                        $activeClass = ($period === $key) ? 'active' : '';
                    ?>
                    <a href="?period=<?= $key ?><?= !empty($walletId) ? '&wallet_id=' . $walletId : '' ?>"
                       class="ft-period-tab <?= $activeClass ?>">
                        <?= $label ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <!-- Wallet Filter -->
            <div class="col-12 col-md-6">
                <form method="GET" action="">
                    <input type="hidden" name="period" value="<?= e($period) ?>">
                    <div class="input-group">
                        <select name="wallet_id" class="form-select ft-form-control" style="border-radius:var(--ft-radius-sm) 0 0 var(--ft-radius-sm);">
                            <option value="">Semua Dompet</option>
                            <?php foreach ($wallets as $w): ?>
                            <option value="<?= $w['id'] ?>" <?= (isset($walletId) && $walletId == $w['id']) ? 'selected' : '' ?>>
                                <?= e($w['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="ft-btn ft-btn-primary" style="border-radius:0 var(--ft-radius-sm) var(--ft-radius-sm) 0;">
                            <i class="bi bi-funnel"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Summary Mini Cards -->
<div class="row g-3 mb-4 ft-animate ft-animate-delay-1">
    <div class="col-4">
        <div class="ft-stat-card py-3">
            <div class="ft-stat-icon ft-stat-icon--green" style="width:40px;height:40px;font-size:1rem;">
                <i class="bi bi-arrow-down-circle-fill"></i>
            </div>
            <div>
                <div class="ft-stat-label">Pemasukan</div>
                <div class="ft-stat-value text-income" style="font-size:1rem;"><span class="ft-balance"><?= formatRupiah($totalIncome) ?></span></div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="ft-stat-card py-3">
            <div class="ft-stat-icon ft-stat-icon--red" style="width:40px;height:40px;font-size:1rem;">
                <i class="bi bi-arrow-up-circle-fill"></i>
            </div>
            <div>
                <div class="ft-stat-label">Pengeluaran</div>
                <div class="ft-stat-value text-expense" style="font-size:1rem;"><span class="ft-balance"><?= formatRupiah($totalExpense) ?></span></div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="ft-stat-card py-3">
            <?php $net = $totalIncome - $totalExpense; ?>
            <div class="ft-stat-icon <?= $net >= 0 ? 'ft-stat-icon--green' : 'ft-stat-icon--red' ?>" style="width:40px;height:40px;font-size:1rem;">
                <i class="bi bi-<?= $net >= 0 ? 'plus' : 'dash' ?>-circle-fill"></i>
            </div>
            <div>
                <div class="ft-stat-label">Selisih</div>
                <div class="ft-stat-value <?= $net >= 0 ? 'text-income' : 'text-expense' ?>" style="font-size:1rem;">
                    <span class="ft-balance"><?= ($net >= 0 ? '+' : '') . formatRupiah($net) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaction Table -->
<div class="ft-card ft-animate ft-animate-delay-2">
    <?php if (empty($transactions)): ?>
        <div class="ft-empty-state">
            <i class="bi bi-inbox"></i>
            <p>Tidak ada transaksi untuk periode ini.</p>
            <a href="<?= BASE_URL ?>/transactions/create" class="ft-btn ft-btn-primary mt-2">
                <i class="bi bi-plus-lg"></i> Tambah Transaksi
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="ft-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th class="d-none-mobile">Dompet</th>
                        <th class="d-none-mobile">Catatan</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t): ?>
                    <tr>
                        <td class="text-nowrap">
                            <div class="fw-500"><?= date('d M', strtotime($t['transaction_date'])) ?></div>
                            <small class="text-muted"><?= date('Y', strtotime($t['transaction_date'])) ?></small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="<?= $t['type'] === 'income' ? 'ft-badge-income' : 'ft-badge-expense' ?>">
                                    <?= $t['type'] === 'income' ? 'Masuk' : 'Keluar' ?>
                                </span>
                                <span><?= e($t['category_name']) ?></span>
                            </div>
                        </td>
                        <td class="d-none-mobile">
                            <small class="text-muted"><?= e($t['wallet_name']) ?></small>
                        </td>
                        <td class="d-none-mobile">
                            <small class="text-muted">
                                <?= $t['notes'] ? e(mb_substr($t['notes'], 0, 35)) . (strlen($t['notes']) > 35 ? '…' : '') : '—' ?>
                            </small>
                        </td>
                        <td class="text-end text-nowrap">
                            <span class="<?= $t['type'] === 'income' ? 'ft-amount-income' : 'ft-amount-expense' ?>">
                                <span class="ft-balance"><?= $t['type'] === 'income' ? '+' : '-' ?><?= formatRupiah($t['amount']) ?></span>
                            </span>
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="<?= BASE_URL ?>/transactions/<?= $t['id'] ?>/edit"
                               class="ft-btn ft-btn-outline ft-btn-sm me-1" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="<?= BASE_URL ?>/transactions/<?= $t['id'] ?>/delete" class="d-inline">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="ft-btn ft-btn-danger ft-btn-sm" title="Hapus"
                                        data-confirm="Hapus transaksi ini? Saldo dompet akan dikembalikan.">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
