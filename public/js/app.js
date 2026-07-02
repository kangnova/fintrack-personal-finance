/**
 * FinTrack — Global JavaScript Utilities
 * app.js — Berjalan di semua halaman
 */

'use strict';

// ── Format Rupiah (JS version) ────────────────────────────────
function formatRupiah(amount) {
    return 'Rp ' + Math.abs(Number(amount)).toLocaleString('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

// ── FinTrack Global Namespace ─────────────────────────────────
window.FinTrack = (function () {

    const STORAGE_KEY = 'ft_balance_hidden';

    /**
     * Ambil semua tombol toggle mata di halaman.
     */
    function getAllToggleButtons() {
        return document.querySelectorAll('.ft-balance-toggle-btn');
    }

    /**
     * Sinkronkan tampilan ikon semua tombol dengan state saat ini.
     * @param {boolean} isHidden
     */
    function syncIcons(isHidden) {
        getAllToggleButtons().forEach(function (btn) {
            const icon = btn.querySelector('i');
            if (!icon) return;

            if (isHidden) {
                icon.className = 'bi bi-eye-slash-fill';
                btn.classList.add('is-hidden');
                btn.title = 'Tampilkan nominal';
            } else {
                icon.className = 'bi bi-eye-fill';
                btn.classList.remove('is-hidden');
                btn.title = 'Sembunyikan nominal';
            }
        });
    }

    /**
     * Terapkan state hidden/visible ke DOM.
     * @param {boolean} hidden
     */
    function applyState(hidden) {
        if (hidden) {
            document.body.classList.add('balance-hidden');
        } else {
            document.body.classList.remove('balance-hidden');
        }
        syncIcons(hidden);
    }

    /**
     * Toggle show/hide balance — dipanggil dari tombol atau banner.
     */
    function toggleBalance() {
        const isNowHidden = !document.body.classList.contains('balance-hidden');
        applyState(isNowHidden);
        // Simpan preferensi ke localStorage
        try {
            localStorage.setItem(STORAGE_KEY, isNowHidden ? '1' : '0');
        } catch (e) { /* localStorage mungkin disabled */ }
    }

    /**
     * Inisialisasi: terapkan state tersimpan saat halaman dimuat.
     */
    function init() {
        let savedHidden = false;
        try {
            savedHidden = localStorage.getItem(STORAGE_KEY) === '1';
        } catch (e) { /* ignore */ }

        // Terapkan state tanpa animasi reveal (langsung)
        if (savedHidden) {
            document.body.classList.add('balance-hidden');
            syncIcons(true);
        }

        // Pasang event listener ke semua tombol toggle
        getAllToggleButtons().forEach(function (btn) {
            btn.addEventListener('click', toggleBalance);
        });
    }

    return { toggleBalance, init };

})();

// ── Active Bottom Nav ─────────────────────────────────────────
(function markActiveBottomNav() {
    const path    = window.location.pathname;
    const navItems = document.querySelectorAll('.ft-bottom-nav__item');

    navItems.forEach(item => {
        const href = item.getAttribute('href') || '';
        const segment = href.split('/').filter(Boolean).pop() || '';

        if (segment && path.includes(segment)) {
            item.classList.add('active');
        } else if (!segment && (path === '/' || path.endsWith('fintrack-personal-finance/'))) {
            item.classList.add('active');
        }
    });
})();

// ── Konfirmasi Delete ─────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-confirm]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            const msg = this.getAttribute('data-confirm') || 'Apakah Anda yakin?';
            if (!confirm(msg)) {
                e.preventDefault();
            }
        });
    });
});

// ── Auto-dismiss Alert setelah 5 detik ───────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.ft-alert.alert-success');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });
});

// ── Animasi masuk untuk cards ─────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const animElements = document.querySelectorAll('.ft-animate');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        animElements.forEach(el => observer.observe(el));
    }
});

// ── Init BalanceToggle segera (sebelum DOMContentLoaded) ──────
// Supaya tidak ada "flash" nominal saat halaman load
(function () {
    try {
        if (localStorage.getItem('ft_balance_hidden') === '1') {
            document.documentElement.classList.add('balance-hidden-early');
        }
    } catch (e) {}
})();

document.addEventListener('DOMContentLoaded', function () {
    window.FinTrack.init();
});
