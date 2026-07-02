<?php
/**
 * FinTrack — Application Constants & Global Config
 */

// ── Informasi Aplikasi ────────────────────────────────────────
define('APP_NAME',    'FinTrack');
define('APP_VERSION', '1.0.0');
define('APP_TAGLINE', 'Personal Finance Tracker & Budget Planner');

// ── Base URL (sesuaikan jika deployment berbeda) ──────────────
// Deteksi otomatis base URL dari server
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$script   = dirname($_SERVER['SCRIPT_NAME']);
$basePath = rtrim(str_replace('\\', '/', $script), '/');

define('BASE_URL', $protocol . '://' . $host . $basePath);

// ── Pengaturan Locale & Currency ─────────────────────────────
define('APP_LOCALE',   'id_ID');
define('APP_CURRENCY', 'IDR');
define('APP_TIMEZONE', 'Asia/Jakarta');

// Set timezone
date_default_timezone_set(APP_TIMEZONE);

// ── Path Helpers ──────────────────────────────────────────────
// Gunakan defined() guard agar tidak konflik jika sudah didefinisikan di index.php
defined('ROOT_PATH')   || define('ROOT_PATH',   dirname(__DIR__));
defined('APP_PATH')    || define('APP_PATH',    ROOT_PATH . '/app');
defined('VIEWS_PATH')  || define('VIEWS_PATH',  ROOT_PATH . '/views');
defined('PUBLIC_PATH') || define('PUBLIC_PATH', ROOT_PATH . '/public');

// ── Fungsi Helper Global ──────────────────────────────────────

/**
 * Format angka ke format Rupiah Indonesia.
 * Contoh: 1500000 → "Rp 1.500.000"
 */
function formatRupiah(float $amount, bool $showSymbol = true): string
{
    $formatted = number_format($amount, 0, ',', '.');
    return $showSymbol ? 'Rp ' . $formatted : $formatted;
}

/**
 * Redirect ke URL tertentu.
 */
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

/**
 * Escape output HTML untuk mencegah XSS.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Flash message: set dan get pesan satu kali tampil.
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Nama bulan Indonesia.
 */
function indonesianMonth(int $month): string
{
    $months = [
        1  => 'Januari', 2  => 'Februari', 3  => 'Maret',
        4  => 'April',   5  => 'Mei',       6  => 'Juni',
        7  => 'Juli',    8  => 'Agustus',   9  => 'September',
        10 => 'Oktober', 11 => 'November',  12 => 'Desember',
    ];
    return $months[$month] ?? '';
}
