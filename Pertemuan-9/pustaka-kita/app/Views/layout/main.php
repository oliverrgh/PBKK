<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'PustakaKita — Toko Buku Online') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/pustakakita.css') ?>" rel="stylesheet">
</head>
<body>
    <?php
        $currentPath = trim(uri_string(), '/');
        $cartCount   = cart_item_count();
        $isLoggedIn  = (bool) session()->get('isLoggedIn');
        $userRole    = session()->get('user_role');
        $userName    = session()->get('user_name');
    ?>
    <nav class="navbar navbar-expand-lg pk-navbar sticky-top py-3">
        <div class="container">
            <a class="navbar-brand pk-brand d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
                <i class="bi bi-book-half" style="color: var(--pk-terracotta);"></i>
                Pustaka<span>Kita</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#pkMainNav" aria-controls="pkMainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="pkMainNav">
                <ul class="navbar-nav me-auto ms-lg-4 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link pk-nav-link <?= $currentPath === '' ? 'active' : '' ?>" href="<?= base_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link pk-nav-link <?= str_starts_with($currentPath, 'catalog') || str_starts_with($currentPath, 'book') ? 'active' : '' ?>" href="<?= base_url('/catalog') ?>">Katalog Buku</a>
                    </li>
                    <?php if ($isLoggedIn && $userRole === 'customer'): ?>
                        <li class="nav-item">
                            <a class="nav-link pk-nav-link <?= $currentPath === 'my-orders' ? 'active' : '' ?>" href="<?= base_url('/my-orders') ?>">Pesanan Saya</a>
                        </li>
                    <?php endif; ?>
                    <?php if ($isLoggedIn && $userRole === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link pk-nav-link" href="<?= base_url('/admin/dashboard') ?>">
                                <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <a href="<?= base_url('/cart') ?>" class="btn btn-sm btn-pk-outline position-relative px-3 py-2">
                        <i class="bi bi-bag me-1"></i> Keranjang
                        <?php if ($cartCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: var(--pk-terracotta);">
                                <?= esc((string) $cartCount) ?>
                            </span>
                        <?php endif; ?>
                    </a>

                    <?php if ($isLoggedIn): ?>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-pk-ink dropdown-toggle px-3 py-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i> <?= esc($userName) ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <?php if ($userRole === 'admin'): ?>
                                    <li><a class="dropdown-item" href="<?= base_url('/admin/dashboard') ?>"><i class="bi bi-grid me-2"></i>Dashboard Admin</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="<?= base_url('/my-orders') ?>"><i class="bi bi-receipt me-2"></i>Pesanan Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="<?= base_url('/logout') ?>" method="post" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= base_url('/login') ?>" class="btn btn-sm btn-pk-ink px-3 py-2">Masuk</a>
                        <a href="<?= base_url('/register') ?>" class="btn btn-sm btn-pk-primary px-3 py-2">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4 flex-grow-1">
        <div class="container">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('warning')): ?>
                <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('warning')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-x-circle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($errors = session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger border-0 shadow-sm">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-octagon me-1"></i>Mohon periksa kembali input Anda:</div>
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <?= $this->renderSection('content') ?>
    </main>

    <footer class="pk-footer py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <h4 class="text-white mb-2 font-serif">Pustaka<span style="color: #F4C0A9;">Kita</span></h4>
                    <p class="small mb-0">Toko buku online dengan kurasi hangat untuk pembaca Indonesia. Temukan bacaan teknologi, sastra, bisnis, dan sains populer dalam format cetak maupun digital.</p>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white text-uppercase small fw-bold mb-3">Navigasi</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="<?= base_url('/') ?>">Beranda</a></li>
                        <li><a href="<?= base_url('/catalog') ?>">Katalog Buku</a></li>
                        <li><a href="<?= base_url('/cart') ?>">Keranjang Belanja</a></li>
                        <li><a href="<?= base_url('/my-orders') ?>">Pesanan Saya</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h6 class="text-white text-uppercase small fw-bold mb-3">Layanan Pembaca</h6>
                    <p class="small mb-1"><i class="bi bi-geo-alt me-2"></i>Jl. Literasi No. 1, Surabaya</p>
                    <p class="small mb-1"><i class="bi bi-envelope me-2"></i>halo@pustakakita.test</p>
                    <p class="small mb-0"><i class="bi bi-clock me-2"></i>Senin – Sabtu, 08.00 – 20.00 WIB</p>
                </div>
            </div>
            <hr class="border-secondary my-4 opacity-25">
            <div class="d-flex flex-column flex-sm-row justify-content-between small opacity-75">
                <span>&copy; <?= date('Y') ?> PustakaKita. Seluruh hak cipta dilindungi.</span>
                <span>Dibangun dengan CodeIgniter 4</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
