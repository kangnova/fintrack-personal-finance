<?php /** Form tambah wallet */ ?>

<div class="ft-page-header">
    <a href="<?= BASE_URL ?>/wallets" class="text-decoration-none text-muted d-inline-flex align-items-center gap-1 mb-2" style="font-size:.875rem;">
        <i class="bi bi-arrow-left"></i> Kembali ke Dompet
    </a>
    <h1 class="ft-page-title">Tambah Dompet Baru</h1>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-5">
        <div class="ft-card ft-animate">
            <div class="ft-card-header">
                <span><i class="bi bi-wallet2 me-2 text-primary"></i>Detail Dompet</span>
            </div>
            <div class="ft-card-body">
                <form method="POST" action="<?= BASE_URL ?>/wallets/store">
                    <div class="mb-3">
                        <label class="ft-form-label" for="wallet-name">Nama Dompet <span class="text-danger">*</span></label>
                        <input type="text" id="wallet-name" name="name" class="form-control ft-form-control"
                               placeholder="cth: Dompet Tunai, Tabungan BCA..."
                               value="<?= e($_POST['name'] ?? '') ?>"
                               maxlength="100" required autofocus>
                        <small class="text-muted">Maksimal 100 karakter.</small>
                    </div>
                    <div class="mb-4">
                        <label class="ft-form-label" for="wallet-balance">Saldo Awal (Rp)</label>
                        <input type="number" id="wallet-balance" name="balance" class="form-control ft-form-control"
                               placeholder="0" min="0" step="0.01"
                               value="<?= e($_POST['balance'] ?? '0') ?>">
                        <small class="text-muted">Kosongkan atau isi 0 jika belum ada saldo awal.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="ft-btn ft-btn-primary flex-fill">
                            <i class="bi bi-check-lg"></i> Simpan Dompet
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
