<?php /** @var array $wallet */ ?>

<div class="ft-page-header">
    <a href="<?= BASE_URL ?>/wallets" class="text-decoration-none text-muted d-inline-flex align-items-center gap-1 mb-2" style="font-size:.875rem;">
        <i class="bi bi-arrow-left"></i> Kembali ke Dompet
    </a>
    <h1 class="ft-page-title">Edit Dompet</h1>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-5">
        <div class="ft-card ft-animate">
            <div class="ft-card-header">
                <span><i class="bi bi-pencil me-2 text-primary"></i>Edit Detail Dompet</span>
            </div>
            <div class="ft-card-body">
                <form method="POST" action="<?= BASE_URL ?>/wallets/<?= (int)$wallet['id'] ?>/update">
                    <div class="mb-4">
                        <label class="ft-form-label" for="wallet-name">Nama Dompet <span class="text-danger">*</span></label>
                        <input type="text" id="wallet-name" name="name" class="form-control ft-form-control"
                               value="<?= e($wallet['name']) ?>"
                               maxlength="100" required autofocus>
                    </div>
                    <!-- Saldo hanya tampil, tidak bisa diubah manual (dikontrol oleh transaksi) -->
                    <div class="mb-4">
                        <label class="ft-form-label">Saldo Saat Ini</label>
                        <div class="ft-form-control" style="background:var(--ft-gray-50);cursor:default;font-weight:700;color:var(--ft-primary);">
                            <?= formatRupiah($wallet['balance']) ?>
                        </div>
                        <small class="text-muted">Saldo diperbarui otomatis melalui transaksi.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="ft-btn ft-btn-primary flex-fill">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
                        </button>
                        <a href="<?= BASE_URL ?>/wallets" class="ft-btn ft-btn-outline">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
