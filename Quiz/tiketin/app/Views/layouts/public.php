<?php
$isLoggedIn = (bool) session()->get('isLoggedIn');
$role       = (string) session()->get('role');
$userName   = (string) session()->get('name');
$roleDisp   = (string) session()->get('role_display');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Tiketin — Platform Pemesanan Tiket Acara') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/tiketin.css') ?>" rel="stylesheet">
</head>
<body class="tk-portal-customer d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-md tk-navbar sticky-top py-2 no-print">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="<?= site_url('/') ?>">
            <span class="tk-brand-mark"><i data-lucide="ticket"></i></span>
            <span class="tk-brand-text">Tiket<span>in</span></span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-label="Toggle navigation">
            <i data-lucide="menu" class="lucide-lg"></i>
        </button>

        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav me-auto ms-md-4 gap-md-1 my-2 my-md-0">
                <li class="nav-item">
                    <a class="nav-link tk-nav-link <?= ($activeMenu ?? '') === 'home' ? 'active' : '' ?>" href="<?= site_url('/') ?>">
                        Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link tk-nav-link <?= ($activeMenu ?? '') === 'events' ? 'active' : '' ?>" href="<?= site_url('events') ?>">
                        Jelajahi Acara
                    </a>
                </li>
                <?php if ($isLoggedIn): ?>
                    <li class="nav-item">
                        <a class="nav-link tk-nav-link <?= ($activeMenu ?? '') === 'bookings' ? 'active' : '' ?>" href="<?= site_url('customer/bookings') ?>">
                            Pemesanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link tk-nav-link <?= ($activeMenu ?? '') === 'tickets' ? 'active' : '' ?>" href="<?= site_url('customer/tickets') ?>">
                            E-Ticket Saya
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
                <?php if ($isLoggedIn): ?>
                    <?php if (in_array($role, ['admin', 'organizer', 'officer'], true)): ?>
                        <a href="<?= role_dashboard_url($role) ?>" class="btn btn-tk-primary btn-sm px-3 text-nowrap d-inline-flex align-items-center gap-1">
                            <i data-lucide="layout-dashboard" class="lucide-sm"></i>
                            <span>Portal <?= esc(ucfirst($role)) ?></span>
                        </a>
                    <?php endif; ?>

                    <div class="dropdown">
                        <button class="btn btn-tk-outline btn-sm dropdown-toggle d-inline-flex align-items-center gap-2 px-3" type="button" data-bs-toggle="dropdown">
                            <i data-lucide="user-circle" class="lucide-sm"></i>
                            <span class="d-none d-sm-inline"><?= esc($userName) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border rounded-4 p-2" style="min-width: 240px;">
                            <li class="px-3 py-2 border-bottom mb-1">
                                <div class="fw-bold small text-dark"><?= esc($userName) ?></div>
                                <div class="text-muted" style="font-size: 0.72rem;"><?= esc($roleDisp ?: ucfirst($role)) ?></div>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 small py-2 d-flex align-items-center gap-2" href="<?= site_url('customer/dashboard') ?>">
                                    <i data-lucide="layout-grid" class="lucide-sm text-primary"></i>Dashboard Customer
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 small py-2 d-flex align-items-center gap-2" href="<?= site_url('customer/bookings') ?>">
                                    <i data-lucide="receipt" class="lucide-sm text-primary"></i>Riwayat Booking
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 small py-2 d-flex align-items-center gap-2" href="<?= site_url('customer/tickets') ?>">
                                    <i data-lucide="qr-code" class="lucide-sm text-primary"></i>E-Ticket Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 small py-2 d-flex align-items-center gap-2" href="<?= site_url('customer/profile') ?>">
                                    <i data-lucide="user-cog" class="lucide-sm text-primary"></i>Profil &amp; Keamanan
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="<?= site_url('logout') ?>" method="POST" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item rounded-2 small py-2 text-danger fw-semibold d-flex align-items-center gap-2">
                                        <i data-lucide="log-out" class="lucide-sm"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-tk-outline btn-sm px-3">Masuk</a>
                    <a href="<?= site_url('register') ?>" class="btn btn-tk-primary btn-sm px-3">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <?php if (session()->getFlashdata('success') || session()->getFlashdata('error') || session()->getFlashdata('errors')): ?>
        <div class="container pt-3 no-print">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert border-0 shadow-sm rounded-3 alert-dismissible fade show d-flex align-items-center gap-2 mb-2" style="background: var(--tk-success-bg); color: var(--tk-success);" role="alert">
                    <i data-lucide="check-circle-2" class="lucide-md"></i>
                    <div class="small fw-semibold"><?= esc(session()->getFlashdata('success')) ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert border-0 shadow-sm rounded-3 alert-dismissible fade show d-flex align-items-center gap-2 mb-2" style="background: var(--tk-danger-bg); color: var(--tk-danger);" role="alert">
                    <i data-lucide="alert-triangle" class="lucide-md"></i>
                    <div class="small fw-semibold"><?= esc(session()->getFlashdata('error')) ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (is_array(session()->getFlashdata('errors'))): ?>
                <div class="alert border-0 shadow-sm rounded-3 alert-dismissible fade show mb-2" style="background: var(--tk-danger-bg); color: var(--tk-danger);" role="alert">
                    <div class="fw-semibold small mb-1 d-flex align-items-center gap-1">
                        <i data-lucide="shield-alert" class="lucide-sm"></i>Periksa kembali input Anda:
                    </div>
                    <ul class="small mb-0 ps-3">
                        <?php foreach (session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="tk-footer pt-5 pb-4 mt-5 no-print">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <a class="d-inline-flex align-items-center gap-2 text-decoration-none mb-3" href="<?= site_url('/') ?>">
                    <span class="tk-brand-mark"><i data-lucide="ticket"></i></span>
                    <span class="font-display fw-bold fs-4 text-white">Tiket<span style="color:var(--tk-accent);">in</span></span>
                </a>
                <p class="small mb-3" style="line-height: 1.7;">
                    Platform pemesanan tiket digital dan manajemen acara modern. Kuota terkunci atomik, pembayaran fleksibel, E-Ticket PDF, &amp; validasi QR anti-duplikasi.
                </p>
                <div class="small fw-semibold" style="color: var(--tk-accent); font-size:0.74rem; letter-spacing:0.06em;">
                    SURABAYA &bull; JAKARTA &bull; BANDUNG &bull; YOGYAKARTA &bull; BALI
                </div>
            </div>
            <div class="col-6 col-lg-2 offset-lg-1">
                <h6 class="text-white small text-uppercase fw-bold mb-3" style="letter-spacing:0.08em;">Kategori Acara</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="<?= site_url('events?category=seminar-workshop') ?>">Seminar &amp; Workshop</a></li>
                    <li><a href="<?= site_url('events?category=konser-pertunjukan') ?>">Konser &amp; Pertunjukan</a></li>
                    <li><a href="<?= site_url('events?category=kegiatan-pendidikan') ?>">Kegiatan Pendidikan</a></li>
                    <li><a href="<?= site_url('events?category=festival-pameran') ?>">Festival &amp; Pameran</a></li>
                    <li><a href="<?= site_url('events?category=kegiatan-komunitas') ?>">Kegiatan Komunitas</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="text-white small text-uppercase fw-bold mb-3" style="letter-spacing:0.08em;">Navigasi</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="<?= site_url('events') ?>">Semua Acara</a></li>
                    <li><a href="<?= site_url('customer/bookings') ?>">Riwayat Pemesanan</a></li>
                    <li><a href="<?= site_url('customer/tickets') ?>">E-Ticket Saya</a></li>
                    <li><a href="<?= $isLoggedIn && in_array($role, ['admin', 'organizer', 'officer'], true) ? role_dashboard_url($role) : site_url('login') ?>">Portal Pengelola</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white small text-uppercase fw-bold mb-3" style="letter-spacing:0.08em;">Layanan Bantuan</h6>
                <p class="small mb-2 d-flex align-items-center gap-2"><i data-lucide="map-pin" class="lucide-sm" style="color:var(--tk-accent);"></i>Surabaya, Jawa Timur, Indonesia</p>
                <p class="small mb-2 d-flex align-items-center gap-2"><i data-lucide="mail" class="lucide-sm" style="color:var(--tk-accent);"></i>support@tiketin.local</p>
                <p class="small mb-0 d-flex align-items-center gap-2"><i data-lucide="clock" class="lucide-sm" style="color:var(--tk-accent);"></i>Transaksi Online 24 Jam</p>
            </div>
        </div>
        <hr class="border-light opacity-10 my-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small opacity-75">
            <div>&copy; <?= date('Y') ?> <strong class="text-white">Tiketin</strong> — Online Ticket Booking &amp; Management System.</div>
            <div class="font-mono-tk" style="font-size:0.74rem;">CodeIgniter 4 &bull; MySQL &bull; PBKK Week 14</div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        lucide.createIcons();
    }
});
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
