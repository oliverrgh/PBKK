<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-clean p-4 p-md-5">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center fw-bold fs-4" style="width:56px;height:56px;">
                        <?= esc(strtoupper(substr($user['name'] ?? 'C', 0, 1))) ?>
                    </div>
                    <div>
                        <h1 class="h4 fw-bold mb-0"><?= esc($user['name'] ?? '') ?></h1>
                        <div class="small text-muted"><?= esc($user['email'] ?? '') ?></div>
                    </div>
                </div>
                <span class="badge bg-success rounded-pill px-3 py-2 text-uppercase">Role: <?= esc($user['role'] ?? 'customer') ?></span>
            </div>

            <div class="row g-3 small mb-4">
                <div class="col-md-6">
                    <div class="border rounded-3 p-3">
                        <div class="text-muted">Nomor Telepon</div>
                        <div class="fw-semibold mt-1"><?= esc($user['phone'] ?: '-') ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border rounded-3 p-3">
                        <div class="text-muted">Tanggal Terdaftar</div>
                        <div class="fw-semibold mt-1"><?= ! empty($user['created_at']) ? esc(date('d M Y, H:i', strtotime($user['created_at']))) : '-' ?></div>
                    </div>
                </div>
            </div>

            <div class="alert alert-info small mb-4">
                <i class="bi bi-shield-check me-2"></i>
                Halaman ini dilindungi oleh <code>AuthFilter</code> (<code>auth:customer</code>). Akses ke <code>/admin</code> atau <code>/operator</code> dari akun customer akan ditolak dengan HTTP <strong>403 Forbidden</strong>.
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="<?= site_url('catalog') ?>" class="btn btn-primary btn-sm px-3">Jelajahi Katalog</a>
                <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm px-3">
                        <i class="bi bi-box-arrow-right me-1"></i>Keluar dari Sesi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
