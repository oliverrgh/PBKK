<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin — PustakaKita') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/pustakakita.css') ?>" rel="stylesheet">
</head>
<body>
    <?php $currentPath = trim(uri_string(), '/'); ?>
    <div class="pk-admin-wrapper">
        <aside class="pk-admin-sidebar p-3 p-lg-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <a href="<?= base_url('/admin/dashboard') ?>" class="text-decoration-none text-white font-serif fs-4 fw-bold">
                    Pustaka<span style="color: #F4C0A9;">Kita</span>
                    <span class="d-block fs-6 fw-normal opacity-75" style="font-family: 'Plus Jakarta Sans', sans-serif;">Panel Administrator</span>
                </a>
            </div>

            <nav class="nav flex-column mb-auto">
                <a class="nav-link <?= $currentPath === 'admin/dashboard' ? 'active' : '' ?>" href="<?= base_url('/admin/dashboard') ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a class="nav-link <?= str_starts_with($currentPath, 'admin/categories') ? 'active' : '' ?>" href="<?= base_url('/admin/categories') ?>">
                    <i class="bi bi-tags me-2"></i> Kategori Buku
                </a>
                <a class="nav-link <?= str_starts_with($currentPath, 'admin/books') ? 'active' : '' ?>" href="<?= base_url('/admin/books') ?>">
                    <i class="bi bi-book me-2"></i> Katalog Buku
                </a>
                <a class="nav-link <?= str_starts_with($currentPath, 'admin/orders') ? 'active' : '' ?>" href="<?= base_url('/admin/orders') ?>">
                    <i class="bi bi-bag-check me-2"></i> Pesanan
                </a>
                <hr class="border-light opacity-25 my-3">
                <a class="nav-link" href="<?= base_url('/') ?>">
                    <i class="bi bi-shop me-2"></i> Lihat Toko
                </a>
            </nav>

            <div class="pt-3 border-top border-light border-opacity-25 mt-4">
                <div class="small text-white-50 mb-2">
                    Masuk sebagai <strong class="text-white"><?= esc(session()->get('user_name')) ?></strong>
                </div>
                <form action="<?= base_url('/logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-light w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="pk-admin-main">
            <header class="bg-white border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
                <h5 class="mb-0 font-serif fw-bold"><?= esc($pageHeading ?? 'Dashboard Admin') ?></h5>
                <a href="<?= base_url('/admin/books/create') ?>" class="btn btn-sm btn-pk-primary">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Buku
                </a>
            </header>

            <div class="p-4">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-x-circle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($errors = session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger border-0 shadow-sm">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $err): ?>
                                <li><?= esc($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
