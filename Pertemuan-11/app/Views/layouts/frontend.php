<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ShopEase — Online Store') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/shopease.css') ?>" rel="stylesheet">
</head>
<body>
<?php
$user = current_user();
$uri  = service('uri')->getPath();
?>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fs-4" href="<?= site_url('/') ?>">
            <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                <i class="bi bi-bag-check-fill fs-5"></i>
            </span>
            <span>ShopEase</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <form action="<?= site_url('catalog') ?>" method="get" class="d-flex my-2 my-lg-0 mx-lg-4 flex-grow-1" role="search">
                <div class="input-group">
                    <input type="search" name="q" class="form-control" placeholder="Cari produk, kategori..." value="<?= esc($search ?? '') ?>" aria-label="Cari produk">
                    <button class="btn btn-primary" type="submit" aria-label="Cari">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link <?= $uri === '' || $uri === '/' ? 'active fw-semibold text-primary' : '' ?>" href="<?= site_url('/') ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($uri, 'catalog') || str_starts_with($uri, 'products') ? 'active fw-semibold text-primary' : '' ?>" href="<?= site_url('catalog') ?>">Katalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($uri, 'about') ? 'active fw-semibold text-primary' : '' ?>" href="<?= site_url('about') ?>">Tentang</a>
                </li>

                <?php if ($user && $user['role'] === 'customer') : ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i><?= esc($user['name']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li><a class="dropdown-item" href="<?= site_url('profile') ?>"><i class="bi bi-person-badge me-2"></i>Profil Akun</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?= site_url('logout') ?>" method="post" class="px-2">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item text-danger rounded">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php elseif ($user && $user['role'] === 'admin') : ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary btn-sm" href="<?= site_url('admin') ?>">
                            <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm">Keluar</button>
                        </form>
                    </li>
                <?php elseif ($user && $user['role'] === 'operator') : ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary btn-sm" href="<?= site_url('operator') ?>">
                            <i class="bi bi-box-seam me-1"></i>Panel Operator
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm">Keluar</button>
                        </form>
                    </li>
                <?php else : ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary btn-sm px-3" href="<?= site_url('login') ?>">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm px-3" href="<?= site_url('register') ?>">Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="store-main-backdrop py-4">
    <div class="container">
        <?= view('partials/flash_messages') ?>
        <?= $this->renderSection('content') ?>
    </div>
</main>

<footer class="store-footer py-4 mt-5">
    <div class="container">
        <div class="row gy-3 align-items-center">
            <div class="col-md-6">
                <div class="fw-bold text-white fs-5 mb-1"><i class="bi bi-bag-check-fill me-2 text-info"></i>ShopEase Online Store</div>
                <p class="small mb-0 text-secondary">Tahap Pertemuan 11 — Authentication &amp; Role-Based Authorization (MySQL <code>users</code>) + Katalog <code>DummyCatalog</code>.</p>
            </div>
            <div class="col-md-6 text-md-end small text-secondary">
                <div>CodeIgniter 4 &bull; AuthFilter RBAC &bull; Password Hashing &bull; CSRF</div>
                <div class="mt-1">&copy; <?= date('Y') ?> ShopEase. All rights reserved.</div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
