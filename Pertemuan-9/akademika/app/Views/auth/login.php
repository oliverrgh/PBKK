<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Login — Akademika') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/akademika.css') ?>" rel="stylesheet">
</head>
<body>
<div class="ak-login-wrapper">
    <!-- Left Hero -->
    <div class="ak-login-hero">
        <div class="d-flex align-items-center gap-3">
            <span class="ak-brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
            <div>
                <div class="fw-bold fs-4 lh-1">Akademika</div>
                <small class="text-white-50">Sistem Informasi Akademik Terpadu</small>
            </div>
        </div>

        <div class="my-auto py-4">
            <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(20, 184, 166, 0.2); color: #5EEAD4;">
                <i class="bi bi-shield-check me-1"></i> Portal 3 Peran: Admin · Dosen · Mahasiswa
            </span>
            <h1 class="display-6 fw-bold mb-3">Kelola Perkuliahan, KRS, dan Penilaian dalam Satu Portal.</h1>
            <p class="text-white-50 lead fs-6 mb-4">
                Akses data program studi, penjadwalan kelas, perwalian akademik, pengisian KRS berbasis batas SKS, serta transkrip nilai secara real-time.
            </p>
            <div class="row g-3 text-white-50 small">
                <div class="col-4">
                    <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.06);">
                        <i class="bi bi-gear-fill text-info fs-5 d-block mb-1"></i>
                        <strong class="text-white d-block">Admin</strong>
                        Master Prodi, Dosen, Mahasiswa, MK &amp; Kelas
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.06);">
                        <i class="bi bi-journal-check text-info fs-5 d-block mb-1"></i>
                        <strong class="text-white d-block">Dosen</strong>
                        Input Nilai Otomatis &amp; Pantau Perwalian
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.06);">
                        <i class="bi bi-award-fill text-info fs-5 d-block mb-1"></i>
                        <strong class="text-white d-block">Mahasiswa</strong>
                        KRS Online, IPS/IPK &amp; Cetak Transkrip
                    </div>
                </div>
            </div>
        </div>

        <div class="small text-white-50">
            &copy; <?= date('Y') ?> Akademika SIAKAD — Built with CodeIgniter 4
        </div>
    </div>

    <!-- Right Login Form -->
    <div class="ak-login-panel">
        <div class="ak-login-card">
            <div class="mb-4">
                <h2 class="h4 fw-bold mb-1">Masuk ke Portal Akademika</h2>
                <p class="text-muted small mb-0">Gunakan akun email institusi dan password Anda.</p>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success small py-2"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger small py-2"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <?php $errors = session()->getFlashdata('errors'); ?>
            <?php if (is_array($errors) && count($errors) > 0): ?>
                <div class="alert alert-danger small py-2">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" placeholder="nama@akademika.test" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-teal w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            <div class="ak-demo-box mt-4">
                <div class="fw-semibold text-dark mb-1"><i class="bi bi-info-circle text-teal me-1"></i> Akun Demo</div>
                <div class="text-muted"><strong>Admin:</strong> admin@akademika.test / admin1234</div>
                <div class="text-muted"><strong>Dosen:</strong> dosen1@akademika.test / dosen1234</div>
                <div class="text-muted"><strong>Mahasiswa:</strong> mhs1@akademika.test / mahasiswa1234</div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
