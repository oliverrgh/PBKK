<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Panel — ShopEase') ?></title>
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
?>
<div class="admin-wrapper">
    <aside class="admin-sidebar d-none d-lg-flex flex-column p-3">
        <a href="<?= site_url($isAdmin ? 'admin' : 'operator') ?>" class="d-flex align-items-center gap-2 text-white text-decoration-none fw-bold fs-5 px-2 py-2 mb-3">
            <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width:34px;height:34px;">
                <i class="bi bi-bag-check-fill"></i>
            </span>
            <span>ShopEase</span>
            <span class="badge bg-info text-dark ms-auto text-uppercase" style="font-size:0.65rem;"><?= esc($user['role'] ?? '') ?></span>
        </a>

        <nav class="nav flex-column gap-1 flex-grow-1">
            <?php if ($isAdmin) : ?>
                <a class="nav-link <?= str_starts_with($uri, 'admin') ? 'active' : '' ?>" href="<?= site_url('admin') ?>">
                    <i class="bi bi-speedometer2"></i><span>Dashboard Admin</span>
                </a>
            <?php else : ?>
                <a class="nav-link <?= str_starts_with($uri, 'operator') ? 'active' : '' ?>" href="<?= site_url('operator') ?>">
                    <i class="bi bi-box-seam"></i><span>Dashboard Operator</span>
                </a>
            <?php endif; ?>
            <a class="nav-link" href="<?= site_url('catalog') ?>">
                <i class="bi bi-grid"></i><span>Katalog Produk</span>
            </a>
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

    <div class="admin-content d-flex flex-column">
        <header class="bg-white border-bottom px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between sticky-top">
            <div class="fw-bold text-dark"><?= esc($pageHeading ?? 'Panel Manajemen') ?></div>
            <div class="d-flex align-items-center gap-3 small">
                <div class="text-end">
                    <div class="fw-semibold text-dark"><?= esc($user['name'] ?? '') ?></div>
                    <div class="text-muted text-capitalize"><?= esc($user['role'] ?? '') ?></div>
                </div>
                <form action="<?= site_url('logout') ?>" method="post" class="d-lg-none">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm">Keluar</button>
                </form>
            </div>
        </header>

        <main class="p-3 p-lg-4 flex-grow-1">
            <?= view('partials/flash_messages') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
