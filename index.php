<?php
/**
 * FinTrack — Entry Point & Router
 *
 * Semua request diarahkan ke sini via .htaccess.
 * Router sederhana berbasis URL segment.
 *
 * Pola URL: /{controller}/{action}/{id}
 * Contoh:
 *   /             → Dashboard
 *   /wallets      → WalletController@index
 *   /wallets/create → WalletController@create
 *   /wallets/1/edit → WalletController@edit(1)
 */

session_start();

// ── Autoload konfigurasi & konstanta ─────────────────────────
define('ROOT_PATH', __DIR__);
define('APP_PATH',  ROOT_PATH . '/app');
define('VIEWS_PATH', ROOT_PATH . '/views');

require_once ROOT_PATH . '/config/app.php';
require_once ROOT_PATH . '/config/database.php';

// ── Parse URL ─────────────────────────────────────────────────
$requestUri  = $_SERVER['REQUEST_URI'] ?? '/';
$scriptName  = dirname($_SERVER['SCRIPT_NAME']);
$path        = str_replace($scriptName, '', $requestUri);
$path        = parse_url($path, PHP_URL_PATH);
$path        = trim($path, '/');

// Hapus query string
$segments = explode('/', $path);
$segments = array_filter($segments, fn($s) => $s !== '');
$segments = array_values($segments);

// ── Routing Table ─────────────────────────────────────────────
$controller = $segments[0] ?? 'dashboard';
$action     = $segments[1] ?? 'index';
$id         = isset($segments[2]) ? (int) $segments[2] : null;

// Normalisasi: tangani pola /resource/{id}/action
// Misal: /wallets/1/edit  → controller=wallets, id=1, action=edit
if (is_numeric($action) && isset($segments[2])) {
    $id     = (int) $action;
    $action = $segments[2];
} elseif (is_numeric($action)) {
    $id     = (int) $action;
    $action = 'index';
}

// ── Method override untuk DELETE (via POST + _method) ─────────
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
}

// ── Dispatch ke Controller ────────────────────────────────────
try {
    switch ($controller) {

        case '':
        case 'dashboard':
            require_once APP_PATH . '/controllers/DashboardController.php';
            $ctrl = new DashboardController();
            $ctrl->index();
            break;

        case 'wallets':
            require_once APP_PATH . '/controllers/WalletController.php';
            $ctrl = new WalletController();
            if ($method === 'POST' && $action === 'store') {
                $ctrl->store();
            } elseif ($method === 'POST' && $action === 'update' && $id) {
                $ctrl->update($id);
            } elseif ($method === 'POST' && $action === 'delete' && $id) {
                $ctrl->delete($id);
            } elseif ($action === 'create') {
                $ctrl->create();
            } elseif ($action === 'edit' && $id) {
                $ctrl->edit($id);
            } else {
                $ctrl->index();
            }
            break;

        case 'transactions':
            require_once APP_PATH . '/controllers/TransactionController.php';
            $ctrl = new TransactionController();
            if ($method === 'POST' && $action === 'store') {
                $ctrl->store();
            } elseif ($method === 'POST' && $action === 'update' && $id) {
                $ctrl->update($id);
            } elseif ($method === 'POST' && $action === 'delete' && $id) {
                $ctrl->delete($id);
            } elseif ($action === 'create') {
                $ctrl->create();
            } elseif ($action === 'edit' && $id) {
                $ctrl->edit($id);
            } else {
                $ctrl->index();
            }
            break;

        case 'budget':
            require_once APP_PATH . '/controllers/BudgetController.php';
            $ctrl = new BudgetController();
            if ($method === 'POST' && $action === 'store') {
                $ctrl->store();
            } else {
                $ctrl->index();
            }
            break;

        case 'reports':
            require_once APP_PATH . '/controllers/ReportController.php';
            $ctrl = new ReportController();
            $ctrl->index();
            break;

        default:
            http_response_code(404);
            $pageTitle = '404 — Halaman Tidak Ditemukan';
            include VIEWS_PATH . '/layouts/main.php';
            break;
    }

} catch (PDOException $e) {
    // Database error — tampilkan pesan ramah di production
    http_response_code(500);
    echo '<div style="font-family:sans-serif;padding:2rem;color:#c0392b;">';
    echo '<h2>⚠️ Koneksi Database Bermasalah</h2>';
    echo '<p>Pastikan XAMPP MySQL berjalan dan database <code>fintrack_db</code> sudah dibuat.</p>';
    echo '<p><small>' . e($e->getMessage()) . '</small></p>';
    echo '</div>';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<div style="font-family:sans-serif;padding:2rem;">';
    echo '<h2>⚠️ Terjadi Kesalahan</h2>';
    echo '<p>' . e($e->getMessage()) . '</p>';
    echo '</div>';
}
