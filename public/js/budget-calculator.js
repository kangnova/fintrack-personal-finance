/**
 * FinTrack — Budget Calculator (Vanilla JavaScript)
 * Sesuai PRD Bab 4.3:
 * - Kalkulasi total persentase secara real-time
 * - Tombol Simpan HANYA aktif jika total tepat = 100%
 * - Input berubah merah jika melebihi batas
 * - Konversi nominal Rupiah secara langsung
 */

'use strict';

document.addEventListener('DOMContentLoaded', function () {

    // ── DOM References ────────────────────────────────────────
    const incomeInput    = document.getElementById('totalIncome');
    const pctInputs      = document.querySelectorAll('.pct-input');
    const totalPctDisplay= document.getElementById('totalPctDisplay');
    const totalPctBar    = document.getElementById('totalPctBar');
    const btnSave        = document.getElementById('btnSaveBudget');
    const statusMsg      = document.getElementById('pctStatusMsg');

    // ── Main Recalculate Function ─────────────────────────────
    function recalculate() {
        const income = parseFloat(incomeInput.value) || 0;
        let total = 0;

        pctInputs.forEach(function (input) {
            const pct   = parseFloat(input.value) || 0;
            total      += pct;

            // Update nominal amount display
            const amountDisplay = document.getElementById('amount_' + input.dataset.catId);
            if (amountDisplay) {
                const amount = (pct / 100) * income;
                amountDisplay.textContent = 'Rp ' + Math.round(amount).toLocaleString('id-ID');
            }

            // Warna input: merah jika total melebihi 100
            input.classList.toggle('is-over', total > 100);
        });

        // Update total display
        const totalRounded = Math.round(total * 100) / 100;
        totalPctDisplay.textContent = totalRounded + '%';

        // Progress bar
        const barPct = Math.min(totalRounded, 100);
        totalPctBar.style.width = barPct + '%';
        totalPctBar.className   = 'ft-progress-bar ';
        if (totalRounded > 100) {
            totalPctBar.classList.add('ft-progress-bar--danger');
        } else if (totalRounded >= 80) {
            totalPctBar.classList.add('ft-progress-bar--warning');
        } else {
            totalPctBar.classList.add('ft-progress-bar--safe');
        }

        // Total display color
        totalPctDisplay.className = 'ft-total-pct ';
        if (Math.abs(totalRounded - 100) < 0.01) {
            totalPctDisplay.classList.add('is-valid');
        } else if (totalRounded > 100) {
            totalPctDisplay.classList.add('is-over');
        } else {
            totalPctDisplay.classList.add('is-under');
        }

        // Status message
        const remaining = Math.round((100 - totalRounded) * 100) / 100;
        if (Math.abs(totalRounded - 100) < 0.01) {
            statusMsg.textContent = '✅ Sempurna! Total alokasi tepat 100%.';
            statusMsg.style.color = 'var(--ft-success)';
        } else if (totalRounded > 100) {
            statusMsg.textContent = '❌ Melebihi batas! Kurangi ' + Math.abs(remaining) + '% lagi.';
            statusMsg.style.color = 'var(--ft-danger)';
        } else {
            statusMsg.textContent = '⚠️ Sisa alokasi: ' + remaining + '% belum dialokasikan.';
            statusMsg.style.color = 'var(--ft-warning)';
        }

        // ── Tombol Simpan: HANYA aktif jika tepat 100% (PRD 4.3) ──
        const isValid = Math.abs(totalRounded - 100) < 0.01 && income > 0;
        btnSave.disabled = !isValid;
    }

    // ── Event Listeners ───────────────────────────────────────
    if (incomeInput) {
        incomeInput.addEventListener('input', recalculate);
    }

    pctInputs.forEach(function (input) {
        input.addEventListener('input', recalculate);
        input.addEventListener('change', recalculate);
    });

    // ── Reset Button ──────────────────────────────────────────
    const btnReset = document.getElementById('btnReset');
    if (btnReset) {
        btnReset.addEventListener('click', function () {
            pctInputs.forEach(input => { input.value = 0; });
            recalculate();
        });
    }

    // ── Init on load ──────────────────────────────────────────
    recalculate();
});
