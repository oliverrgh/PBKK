<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin — StudioSync') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/studiosync.css') ?>" rel="stylesheet">
</head>
<body class="ss-body">
    <div class="ss-admin-wrapper">
        <aside class="ss-sidebar">
            <a class="ss-brand text-decoration-none mb-4 px-2" href="<?= base_url('admin/dashboard') ?>">
                <span class="ss-brand-icon"><i class="bi bi-soundwave"></i></span>
                <div>
                    <div class="lh-1">Studio<span class="text-amber">Sync</span></div>
                    <small class="text-muted-ss fw-normal" style="font-size: 0.72rem;">Admin Console</small>
                </div>
            </a>

            <div class="text-uppercase text-muted-ss fw-bold px-2 mb-2" style="font-size: 0.7rem; letter-spacing: 0.08em;">
                Menu Utama
            </div>
            <nav class="mb-auto">
                <a class="ss-sidebar-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                    <i class="bi bi-speedometer2"></i>Dashboard
                </a>
                <a class="ss-sidebar-link <?= ($activeMenu ?? '') === 'studios' ? 'active' : '' ?>" href="<?= base_url('admin/studios') ?>">
                    <i class="bi bi-speaker"></i>Kelola Studio
                </a>
                <a class="ss-sidebar-link <?= ($activeMenu ?? '') === 'bookings' ? 'active' : '' ?>" href="<?= base_url('admin/bookings') ?>">
                    <i class="bi bi-calendar2-week"></i>Kelola Booking
                </a>
                <hr class="border-secondary opacity-25 my-3">
                <a class="ss-sidebar-link" href="<?= base_url('/') ?>">
                    <i class="bi bi-globe2"></i>Lihat Situs Publik
                </a>
            </nav>

            <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
                <div class="px-2 mb-2 small">
                    <div class="fw-semibold text-cream"><?= esc((string) session()->get('name')) ?></div>
                    <div class="text-muted-ss" style="font-size: 0.78rem;"><?= esc((string) session()->get('email')) ?></div>
                </div>
                <form action="<?= base_url('logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-ghost w-100">
                        <i class="bi bi-box-arrow-right me-1"></i>Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="ss-admin-main">
            <header class="ss-admin-topbar d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-bold text-cream"><?= esc($pageHeading ?? 'Admin Panel') ?></h5>
                </div>
                <span class="badge rounded-pill badge-room">
                    <i class="bi bi-shield-lock me-1"></i>Administrator
                </span>
            </header>

            <div class="p-3 p-md-4 flex-grow-1">
                <?php if ($msg = session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i><?= esc((string) $msg) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($err = session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc((string) $err) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($errs = session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-2"></i>Validasi gagal:</div>
                        <ul class="mb-0 ps-3 small">
                            <?php foreach ((array) $errs as $e): ?>
                                <li><?= esc((string) $e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
