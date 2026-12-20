<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'StudioSync — Booking Studio Musik') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/studiosync.css') ?>" rel="stylesheet">
</head>
<body class="ss-body">
    <nav class="navbar navbar-expand-lg ss-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand ss-brand" href="<?= base_url('/') ?>">
                <span class="ss-brand-icon"><i class="bi bi-soundwave"></i></span>
                <span>Studio<span class="text-amber">Sync</span></span>
            </a>
            <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto ms-lg-4 gap-1">
                    <li class="nav-item">
                        <a class="nav-link <?= uri_string() === '' ? 'active' : '' ?>" href="<?= base_url('/') ?>">
                            <i class="bi bi-vinyl me-1"></i>Daftar Studio
                        </a>
                    </li>
                    <?php if (session()->get('isLoggedIn')): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= uri_string() === 'my-bookings' ? 'active' : '' ?>" href="<?= base_url('my-bookings') ?>">
                                <i class="bi bi-calendar2-check me-1"></i>Booking Saya
                            </a>
                        </li>
                        <?php if (session()->get('role') === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link text-amber" href="<?= base_url('admin/dashboard') ?>">
                                    <i class="bi bi-speedometer2 me-1"></i>Admin Panel
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    <?php if (session()->get('isLoggedIn')): ?>
                        <div class="d-flex align-items-center gap-2 me-2">
                            <span class="badge rounded-pill text-bg-dark border border-secondary px-3 py-2">
                                <i class="bi bi-person-circle text-amber me-1"></i>
                                <?= esc((string) session()->get('name')) ?>
                            </span>
                        </div>
                        <form action="<?= base_url('logout') ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-ghost">
                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="btn btn-sm btn-ghost px-3">Masuk</a>
                        <a href="<?= base_url('register') ?>" class="btn btn-sm btn-amber px-3">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <?php if (session()->getFlashdata('success') || session()->getFlashdata('error') || session()->getFlashdata('errors')): ?>
        <div class="container mt-3">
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
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-2"></i>Periksa kembali input Anda:</div>
                    <ul class="mb-0 ps-3 small">
                        <?php foreach ((array) $errs as $e): ?>
                            <li><?= esc((string) $e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <main class="flex-grow-1">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="ss-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-soundwave text-amber"></i>
                <strong class="text-cream">StudioSync</strong>
                <span>&mdash; Sistem Reservasi Studio Musik Profesional</span>
            </div>
            <div>Jam Operasional: <span class="text-cream fw-semibold">09:00 &ndash; 23:00 WIB</span> &middot; &copy; <?= date('Y') ?></div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
