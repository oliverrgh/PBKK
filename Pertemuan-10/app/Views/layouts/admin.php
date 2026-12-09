<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Admin Panel — ShopEase') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/shopease.css') ?>" rel="stylesheet">
</head>
<body>
<?php
$user    = current_user();
$isAdmin = ($user['role'] ?? '') === 'admin';
$uri     = service('uri')->getPath();

$sidebarLinks = [];
if ($isAdmin) {
    $sidebarLinks[] = ['url' => 'admin/dashboard',  'icon' => 'bi-speedometer2', 'label' => 'Dashboard',         'match' => 'admin/dashboard'];
    $sidebarLinks[] = ['url' => 'admin/categories', 'icon' => 'bi-tags',         'label' => 'Kategori',          'match' => 'admin/categories'];
    $sidebarLinks[] = ['url' => 'admin/products',   'icon' => 'bi-box-seam',     'label' => 'Produk & Stok',     'match' => 'admin/products'];
}
$sidebarLinks[] = ['url' => 'admin/orders', 'icon' => 'bi-receipt-cutoff', 'label' => 'Pesanan & Pengiriman', 'match' => 'admin/orders'];
if ($isAdmin) {
    $sidebarLinks[] = ['url' => 'admin/customers', 'icon' => 'bi-people',      'label' => 'Pelanggan',          'match' => 'admin/customers'];
    $sidebarLinks[] = ['url' => 'admin/reports',   'icon' => 'bi-bar-chart',   'label' => 'Laporan Penjualan',  'match' => 'admin/reports'];
}
?>
<div class="admin-wrapper">
    <!-- Desktop Sidebar -->
    <aside class="admin-sidebar d-none d-lg-flex flex-column p-3">
        <a href="<?= site_url($isAdmin ? 'admin/dashboard' : 'admin/orders') ?>" class="d-flex align-items-center gap-2 text-white text-decoration-none fw-bold fs-5 px-2 py-2 mb-3">
            <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width:34px;height:34px;">
                <i class="bi bi-bag-check-fill"></i>
            </span>
            <span>ShopEase</span>
            <span class="badge bg-info text-dark ms-auto text-uppercase" style="font-size:0.65rem;"><?= esc($user['role'] ?? '') ?></span>
        </a>

        <nav class="nav flex-column gap-1 flex-grow-1">
            <?php foreach ($sidebarLinks as $item) : ?>
                <a class="nav-link <?= str_starts_with($uri, $item['match']) ? 'active' : '' ?>" href="<?= site_url($item['url']) ?>">
                    <i class="bi <?= $item['icon'] ?>"></i>
                    <span><?= esc($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="border-top border-secondary pt-3 mt-3">
            <a href="<?= site_url('/') ?>" class="nav-link mb-1">
                <i class="bi bi-shop"></i><span>Lihat Toko</span>
            </a>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="nav-link w-100 text-start text-danger border-0 bg-transparent">
                    <i class="bi bi-box-arrow-right"></i><span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Admin Area -->
    <div class="admin-content d-flex flex-column">
        <header class="bg-white border-bottom px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between sticky-top">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileAdminMenu" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
                <span class="fw-bold text-dark"><?= esc($pageHeading ?? 'Panel Manajemen') ?></span>
            </div>
            <div class="d-flex align-items-center gap-3 small">
                <div class="text-end d-none sm-block d-sm-block">
                    <div class="fw-semibold text-dark"><?= esc($user['name'] ?? '') ?></div>
                    <div class="text-muted text-capitalize"><?= esc($user['role'] ?? '') ?></div>
                </div>
                <span class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center fw-bold" style="width:38px;height:38px;">
                    <?= esc(strtoupper(substr($user['name'] ?? 'U', 0, 1))) ?>
                </span>
            </div>
        </header>

        <main class="p-3 p-lg-4 flex-grow-1">
            <?= view('partials/flash_messages') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<!-- Mobile Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileAdminMenu" aria-labelledby="mobileAdminMenuLabel">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title fw-bold" id="mobileAdminMenuLabel">ShopEase <?= ucfirst($user['role'] ?? '') ?></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <nav class="nav flex-column gap-1 flex-grow-1">
            <?php foreach ($sidebarLinks as $item) : ?>
                <a class="nav-link text-white <?= str_starts_with($uri, $item['match']) ? 'bg-primary rounded' : '' ?>" href="<?= site_url($item['url']) ?>">
                    <i class="bi <?= $item['icon'] ?> me-2"></i><?= esc($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="border-top border-secondary pt-3">
            <a href="<?= site_url('/') ?>" class="btn btn-outline-light btn-sm w-100 mb-2">Lihat Toko</a>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-sm w-100">Keluar</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
