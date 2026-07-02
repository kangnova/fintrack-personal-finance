<?php /** @var array[] $wallets | float $totalBalance */ ?>

<div class="ft-page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
        <h1 class="ft-page-title">Manajemen Dompet</h1>
        <p class="ft-page-subtitle">Kelola sumber dana dan rekening Anda</p>
    </div>
    <a href="<?= BASE_URL ?>/wallets/create" class="ft-btn ft-btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Dompet
    </a>
</div>

<!-- Total Saldo Banner -->
<div class="ft-card mb-4 ft-animate" style="background:linear-gradient(135deg,var(--ft-blue-600),var(--ft-blue-800));color:white;border:none;">
    <div class="ft-card-body d-flex align-items-center gap-3">
        <div class="ft-stat-icon" style="background:rgba(255,255,255,.15);color:white;flex-shrink:0;">
            <i class="bi bi-bank"></i>
        </div>
        <div>
            <div style="font-size:.8rem;opacity:.75;text-transform:uppercase;letter-spacing:.05em;">Total Saldo Semua Dompet</div>
            <div style="font-size:2rem;font-weight:800;">
            <span class="ft-balance"><?= formatRupiah($totalBalance) ?></span>
        </div>
        </div>
    </div>
</div>

<!-- Wallet Grid -->
<?php if (empty($wallets)): ?>
    <div class="ft-card ft-animate">
        <div class="ft-empty-state">
            <i class="bi bi-wallet2"></i>
            <p>Belum ada dompet yang terdaftar.</p>
            <a href="<?= BASE_URL ?>/wallets/create" class="ft-btn ft-btn-primary mt-2">
                <i class="bi bi-plus-lg"></i> Tambah Dompet Pertama
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($wallets as $i => $wallet): ?>
        <div class="col-12 col-sm-6 col-xl-4 ft-animate" style="animation-delay:<?= $i * 0.05 ?>s">
            <div class="ft-card h-100">
                <div class="ft-card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="ft-stat-icon ft-stat-icon--blue">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-link text-muted p-0" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="<?= BASE_URL ?>/wallets/<?= $wallet['id'] ?>/edit">
                                        <i class="bi bi-pencil me-2"></i>Edit
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="<?= BASE_URL ?>/wallets/<?= $wallet['id'] ?>/delete">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="dropdown-item text-danger"
                                                data-confirm="Hapus dompet '<?= e($wallet['name']) ?>'? Semua transaksi terkait juga akan dihapus.">
                                            <i class="bi bi-trash me-2"></i>Hapus
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="fw-600 mb-1"><?= e($wallet['name']) ?></div>
                    <div style="font-size:1.35rem;font-weight:800;color:var(--ft-primary);">
                        <span class="ft-balance"><?= formatRupiah($wallet['balance']) ?></span>
                    </div>
                    <div style="font-size:.75rem;color:var(--ft-gray-400);margin-top:.25rem;">
                        Diperbarui: <?= date('d M Y', strtotime($wallet['updated_at'])) ?>
                    </div>
                </div>
                <div class="ft-card-header" style="border-top:1px solid var(--ft-gray-100);border-bottom:none;">
                    <a href="<?= BASE_URL ?>/transactions?wallet_id=<?= $wallet['id'] ?>" class="text-decoration-none" style="font-size:.8rem;color:var(--ft-gray-400);">
                        <i class="bi bi-arrow-left-right me-1"></i> Lihat Transaksi
                    </a>
                    <a href="<?= BASE_URL ?>/wallets/<?= $wallet['id'] ?>/edit" class="ft-btn ft-btn-outline ft-btn-sm">
                        Edit
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
