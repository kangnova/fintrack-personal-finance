<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FinTrack — Pencatatan keuangan pribadi & perencanaan anggaran yang mudah dan terorganisir.">
    <title><?= e($pageTitle ?? 'FinTrack') ?> — <?= APP_NAME ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts — Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FinTrack Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/app.css">
</head>
<body>

<!-- ══ TOP NAVBAR ════════════════════════════════════════════ -->
<nav class="navbar navbar-expand-lg ft-navbar sticky-top">
    <div class="container-fluid px-3 px-lg-4">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>/">
            <div class="ft-brand-icon">
                <i class="bi bi-bar-chart-fill"></i>
            </div>
            <span class="ft-brand-text"><?= APP_NAME ?></span>
        </a>

        <!-- Mobile: Balance Toggle + Sidebar Toggle -->
        <div class="d-flex align-items-center gap-2 d-lg-none">
            <button id="balanceToggleNavMobile" class="ft-balance-toggle-btn" title="Sembunyikan/tampilkan nominal">
                <i class="bi bi-eye-fill" id="balanceIconNavMobile"></i>
            </button>
            <button class="navbar-toggler border-0" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas">
                <i class="bi bi-list fs-4 text-white"></i>
            </button>
        </div>

        <!-- Desktop Nav Links -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link ft-nav-link <?= (str_contains($_SERVER['REQUEST_URI'], '/dashboard') || rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') === '/' . trim(dirname($_SERVER['SCRIPT_NAME']), '/')) ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/">
                        <i class="bi bi-house-fill me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link ft-nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/wallets') ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/wallets">
                        <i class="bi bi-wallet2 me-1"></i> Dompet
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link ft-nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/transactions') ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/transactions">
                        <i class="bi bi-arrow-left-right me-1"></i> Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link ft-nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/budget') ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/budget">
                        <i class="bi bi-pie-chart-fill me-1"></i> Budget
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link ft-nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/reports') ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/reports">
                        <i class="bi bi-graph-up-arrow me-1"></i> Laporan
                    </a>
                </li>
            </ul>

            <!-- Balance Toggle Button (Desktop) -->
            <button id="balanceToggleNav" class="ft-balance-toggle-btn ms-2" title="Sembunyikan/tampilkan nominal">
                <i class="bi bi-eye-fill" id="balanceIconNav"></i>
            </button>

            <!-- Quick Add Button -->
            <a href="<?= BASE_URL ?>/transactions/create" class="btn ft-btn-add ms-2">
                <i class="bi bi-plus-lg me-1"></i> Tambah
            </a>
        </div>
    </div>
</nav>

<!-- ══ MOBILE SIDEBAR OFFCANVAS ══════════════════════════════ -->
<div class="offcanvas offcanvas-start ft-offcanvas" tabindex="-1" id="sidebarOffcanvas">
    <div class="offcanvas-header">
        <div class="d-flex align-items-center gap-2">
            <div class="ft-brand-icon ft-brand-icon--sm">
                <i class="bi bi-bar-chart-fill"></i>
            </div>
            <span class="ft-brand-text"><?= APP_NAME ?></span>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="nav flex-column ft-sidebar-nav">
            <li class="nav-item">
                <a class="nav-link ft-sidebar-link" href="<?= BASE_URL ?>/">
                    <i class="bi bi-house-fill"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link ft-sidebar-link" href="<?= BASE_URL ?>/wallets">
                    <i class="bi bi-wallet2"></i> Manajemen Dompet
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link ft-sidebar-link" href="<?= BASE_URL ?>/transactions">
                    <i class="bi bi-arrow-left-right"></i> Riwayat Transaksi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link ft-sidebar-link" href="<?= BASE_URL ?>/budget">
                    <i class="bi bi-pie-chart-fill"></i> Budget Planner
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link ft-sidebar-link" href="<?= BASE_URL ?>/reports">
                    <i class="bi bi-graph-up-arrow"></i> Laporan Keuangan
                </a>
            </li>
        </ul>
        <div class="p-3 mt-2">
            <a href="<?= BASE_URL ?>/transactions/create" class="btn ft-btn-add w-100">
                <i class="bi bi-plus-lg me-1"></i> Tambah Transaksi
            </a>
        </div>
    </div>
</div>

<!-- ══ MAIN CONTENT ══════════════════════════════════════════ -->
<!-- Banner indikator: muncul saat balance disembunyikan -->
<div class="ft-hidden-banner" id="balanceHiddenBanner">
    <i class="bi bi-eye-slash me-1"></i>
    Nominal keuangan sedang disembunyikan &mdash;
    <button onclick="window.FinTrack.toggleBalance()" style="background:none;border:none;color:inherit;text-decoration:underline;cursor:pointer;padding:0;font-size:inherit;">
        Tampilkan kembali
    </button>
</div>

<main class="ft-main">
    <div class="container-fluid px-3 px-lg-4 py-4">

        <!-- Flash Message -->
        <?php $flash = getFlash(); if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show ft-alert" role="alert">
            <?php if ($flash['type'] === 'success'): ?>
                <i class="bi bi-check-circle-fill me-2"></i>
            <?php elseif ($flash['type'] === 'danger'): ?>
                <i class="bi bi-x-circle-fill me-2"></i>
            <?php elseif ($flash['type'] === 'warning'): ?>
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php endif; ?>
            <?= e($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Page Content — $viewFile di-set oleh controller sebelum include main.php -->
        <?php
        if (isset($viewFile) && file_exists(VIEWS_PATH . '/' . $viewFile)) {
            include VIEWS_PATH . '/' . $viewFile;
        } else {
            echo '<div class="text-center py-5"><h4>Halaman tidak ditemukan.</h4></div>';
        }
        ?>
    </div>
</main>

<!-- ══ MOBILE BOTTOM NAVIGATION ══════════════════════════════ -->
<nav class="ft-bottom-nav d-lg-none">
    <a href="<?= BASE_URL ?>/" class="ft-bottom-nav__item">
        <i class="bi bi-house-fill"></i>
        <span>Home</span>
    </a>
    <a href="<?= BASE_URL ?>/transactions" class="ft-bottom-nav__item">
        <i class="bi bi-arrow-left-right"></i>
        <span>Transaksi</span>
    </a>
    <a href="<?= BASE_URL ?>/transactions/create" class="ft-bottom-nav__item ft-bottom-nav__item--add">
        <i class="bi bi-plus-lg"></i>
    </a>
    <a href="<?= BASE_URL ?>/budget" class="ft-bottom-nav__item">
        <i class="bi bi-pie-chart-fill"></i>
        <span>Budget</span>
    </a>
    <a href="<?= BASE_URL ?>/reports" class="ft-bottom-nav__item">
        <i class="bi bi-graph-up-arrow"></i>
        <span>Laporan</span>
    </a>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmk0Q9VR6cJcmLi1YkUhKS1n0D4"
        crossorigin="anonymous"></script>

<!-- FinTrack Global JS -->
<script src="<?= BASE_URL ?>/public/js/app.js"></script>

</body>
</html>
