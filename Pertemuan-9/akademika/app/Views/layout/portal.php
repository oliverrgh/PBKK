<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Akademika') ?> — Akademika SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/akademika.css') ?>" rel="stylesheet">
</head>
<body>
<?php
$role       = (string) session('user_role');
$userName   = (string) session('user_name');
$userEmail  = (string) session('user_email');
$activeMenu = $activeMenu ?? '';

$menuItems = match ($role) {
    'admin' => [
        ['key' => 'dashboard', 'label' => 'Dashboard',     'icon' => 'bi-speedometer2', 'url' => '/admin/dashboard'],
        ['key' => 'prodi',     'label' => 'Program Studi', 'icon' => 'bi-building',     'url' => '/admin/prodi'],
        ['key' => 'dosen',     'label' => 'Data Dosen',    'icon' => 'bi-person-badge', 'url' => '/admin/dosen'],
        ['key' => 'mahasiswa', 'label' => 'Mahasiswa',     'icon' => 'bi-people',       'url' => '/admin/mahasiswa'],
        ['key' => 'matkul',    'label' => 'Mata Kuliah',   'icon' => 'bi-book',         'url' => '/admin/matkul'],
        ['key' => 'kelas',     'label' => 'Jadwal & Kelas','icon' => 'bi-calendar3',    'url' => '/admin/kelas'],
    ],
    'dosen' => [
        ['key' => 'dashboard', 'label' => 'Dashboard',           'icon' => 'bi-speedometer2', 'url' => '/dosen/dashboard'],
        ['key' => 'kelas',     'label' => 'Kelas & Input Nilai', 'icon' => 'bi-journal-check','url' => '/dosen/kelas'],
        ['key' => 'perwalian', 'label' => 'Mahasiswa Perwalian', 'icon' => 'bi-people',       'url' => '/dosen/perwalian'],
    ],
    'mahasiswa' => [
        ['key' => 'dashboard', 'label' => 'Dashboard',       'icon' => 'bi-speedometer2', 'url' => '/mahasiswa/dashboard'],
        ['key' => 'krs',       'label' => 'Pengisian KRS',   'icon' => 'bi-card-checklist','url' => '/mahasiswa/krs'],
        ['key' => 'nilai',     'label' => 'KHS & Transkrip', 'icon' => 'bi-award',        'url' => '/mahasiswa/nilai'],
    ],
    default => [],
};
?>
<div class="ak-wrapper">
    <!-- Sidebar Desktop -->
    <aside class="ak-sidebar">
        <a href="<?= base_url('/' . $role . '/dashboard') ?>" class="ak-brand">
            <span class="ak-brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
            <div>
                <div class="fw-bold fs-5 lh-1">Akademika</div>
                <small class="text-secondary">Portal SIAKAD</small>
            </div>
        </a>

        <nav class="ak-nav">
            <div class="ak-nav-label">Menu <?= esc(ucfirst($role)) ?></div>
            <ul class="nav flex-column">
                <?php foreach ($menuItems as $item): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activeMenu === $item['key'] ? 'active' : '' ?>" href="<?= base_url($item['url']) ?>">
                            <i class="bi <?= esc($item['icon']) ?>"></i>
                            <span><?= esc($item['label']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php if ($role === 'mahasiswa'): ?>
                <div class="ak-nav-label mt-3">Dokumen Cetak</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/mahasiswa/cetak-krs') ?>" target="_blank">
                            <i class="bi bi-printer"></i>
                            <span>Cetak KRS</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/mahasiswa/cetak-transkrip') ?>" target="_blank">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>Cetak Transkrip</span>
                        </a>
                    </li>
                </ul>
            <?php endif; ?>
        </nav>

        <div class="ak-sidebar-footer">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="badge-role"><?= esc($role) ?></span>
            </div>
            <div class="fw-semibold text-white text-truncate small"><?= esc($userName) ?></div>
            <div class="text-secondary text-truncate" style="font-size: 0.78rem;"><?= esc($userEmail) ?></div>
            <form action="<?= base_url('/logout') ?>" method="post" class="mt-3">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="ak-main">
        <header class="ak-topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="h5 fw-bold mb-0"><?= esc($title ?? 'Dashboard') ?></h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge badge-teal text-uppercase d-none d-sm-inline-block"><?= esc($role) ?></span>
                <span class="text-muted small d-none d-md-inline"><?= esc($userName) ?></span>
            </div>
        </header>

        <main class="ak-content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php $errors = session()->getFlashdata('errors'); ?>
            <?php if (is_array($errors) && count($errors) > 0): ?>
                <div class="alert alert-danger border-0 shadow-sm">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Periksa kembali input Anda:</div>
                    <ul class="mb-0 ps-3 small">
                        <?php foreach ($errors as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<!-- Offcanvas Mobile Sidebar -->
<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" style="background-color: #0F172A !important;">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title fw-bold"><i class="bi bi-mortarboard-fill text-info me-2"></i>Akademika</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <ul class="nav flex-column">
            <?php foreach ($menuItems as $item): ?>
                <li class="nav-item mb-1">
                    <a class="nav-link text-light <?= $activeMenu === $item['key'] ? 'bg-teal rounded' : '' ?>" href="<?= base_url($item['url']) ?>">
                        <i class="bi <?= esc($item['icon']) ?> me-2"></i><?= esc($item['label']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <form action="<?= base_url('/logout') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline-light w-100">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
