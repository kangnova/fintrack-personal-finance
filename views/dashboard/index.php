<?php /** @var array $data — dari DashboardController */ ?>

<!-- Page Header -->
<div class="ft-page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
        <h1 class="ft-page-title">Dashboard</h1>
        <p class="ft-page-subtitle">
            <?= date('l, d F Y') ?> &mdash; Selamat datang di <?= APP_NAME ?>
        </p>
    </div>
    <a href="<?= BASE_URL ?>/transactions/create" class="ft-btn ft-btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Transaksi
    </a>
</div>

<!-- ── STAT CARDS ─────────────────────────────────────────────── -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3 ft-animate">
        <div class="ft-stat-card">
            <div class="ft-stat-icon ft-stat-icon--blue">
                <i class="bi bi-wallet2"></i>
            </div>
            <div>
                <div class="ft-stat-label">Total Saldo</div>
                <div class="ft-stat-value"><span class="ft-balance"><?= formatRupiah($data['total_balance']) ?></span></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3 ft-animate ft-animate-delay-1">
        <div class="ft-stat-card">
            <div class="ft-stat-icon ft-stat-icon--green">
                <i class="bi bi-arrow-down-circle-fill"></i>
            </div>
            <div>
                <div class="ft-stat-label">Pemasukan Bulan Ini</div>
                <div class="ft-stat-value text-income"><span class="ft-balance"><?= formatRupiah($data['monthly_income']) ?></span></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3 ft-animate ft-animate-delay-2">
        <div class="ft-stat-card">
            <div class="ft-stat-icon ft-stat-icon--red">
                <i class="bi bi-arrow-up-circle-fill"></i>
            </div>
            <div>
                <div class="ft-stat-label">Pengeluaran Bulan Ini</div>
                <div class="ft-stat-value text-expense"><span class="ft-balance"><?= formatRupiah($data['monthly_expense']) ?></span></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3 ft-animate ft-animate-delay-3">
        <div class="ft-stat-card">
            <div class="ft-stat-icon ft-stat-icon--<?= $data['net_monthly'] >= 0 ? 'green' : 'red' ?>">
                <i class="bi bi-<?= $data['net_monthly'] >= 0 ? 'trending-up' : 'trending-down' ?>"></i>
            </div>
            <div>
                <div class="ft-stat-label">Selisih Bersih</div>
                <div class="ft-stat-value <?= $data['net_monthly'] >= 0 ? 'text-income' : 'text-expense' ?>">
                    <span class="ft-balance"><?= ($data['net_monthly'] >= 0 ? '+' : '') . formatRupiah($data['net_monthly']) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── CONTENT GRID ───────────────────────────────────────────── -->
<div class="row g-4">

    <!-- Recent Transactions -->
    <div class="col-12 col-lg-7 ft-animate">
        <div class="ft-card h-100">
            <div class="ft-card-header">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Transaksi Terbaru</span>
                <a href="<?= BASE_URL ?>/transactions" class="ft-btn ft-btn-outline ft-btn-sm">
                    Lihat Semua
                </a>
            </div>
            <?php if (empty($data['recent_transactions'])): ?>
                <div class="ft-empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada transaksi. <a href="<?= BASE_URL ?>/transactions/create">Tambah sekarang</a>.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="ft-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th class="d-none-mobile">Dompet</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['recent_transactions'] as $t): ?>
                            <tr>
                                <td class="text-nowrap">
                                    <?= date('d M', strtotime($t['transaction_date'])) ?>
                                </td>
                                <td>
                                    <div class="fw-500"><?= e($t['category_name']) ?></div>
                                    <?php if ($t['notes']): ?>
                                        <small class="text-muted"><?= e(mb_substr($t['notes'], 0, 40)) ?><?= strlen($t['notes']) > 40 ? '…' : '' ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="d-none-mobile">
                                    <small class="text-muted"><?= e($t['wallet_name']) ?></small>
                                </td>
                                <td class="text-end text-nowrap">
                                    <span class="<?= $t['type'] === 'income' ? 'ft-amount-income' : 'ft-amount-expense' ?>">
                                        <span class="ft-balance"><?= $t['type'] === 'income' ? '+' : '-' ?>
                                        <?= formatRupiah($t['amount']) ?></span>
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

    <!-- Wallet List -->
    <div class="col-12 col-lg-5 ft-animate ft-animate-delay-1">
        <div class="ft-card h-100">
            <div class="ft-card-header">
                <span><i class="bi bi-wallet2 me-2 text-primary"></i>Dompet & Saldo</span>
                <a href="<?= BASE_URL ?>/wallets" class="ft-btn ft-btn-outline ft-btn-sm">
                    Kelola
                </a>
            </div>
            <div class="ft-card-body">
                <?php
                require_once APP_PATH . '/models/Wallet.php';
                $walletModel = new Wallet();
                $wallets = $walletModel->getAll();
                ?>
                <?php if (empty($wallets)): ?>
                    <div class="ft-empty-state">
                        <i class="bi bi-wallet2"></i>
                        <p>Belum ada dompet. <a href="<?= BASE_URL ?>/wallets/create">Tambah sekarang</a>.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($wallets as $wallet): ?>
                        <div class="ft-wallet-card">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <div style="font-size:.75rem;opacity:.75;text-transform:uppercase;letter-spacing:.05em;">Dompet</div>
                                    <div style="font-size:1rem;font-weight:700;"><?= e($wallet['name']) ?></div>
                                </div>
                                <i class="bi bi-credit-card" style="opacity:.5;font-size:1.4rem;"></i>
                            </div>
                            <div style="font-size:1.5rem;font-weight:800;margin-top:.5rem;">
                                <span class="ft-balance"><?= formatRupiah($wallet['balance']) ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>
