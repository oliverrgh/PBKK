<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center py-3">
    <div class="col-md-6 col-lg-5">
        <div class="card-clean p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:56px;height:56px;">
                    <i class="bi bi-person-lock fs-3"></i>
                </div>
                <h1 class="h4 fw-bold mb-1">Masuk ke ShopEase</h1>
                <p class="text-muted small mb-0">Gunakan akun customer, administrator, atau operator Anda.</p>
            </div>

            <form action="<?= site_url('login') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="nama@email.com" required autofocus>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                </button>
            </form>

            <div class="text-center mt-4 small">
                Belum punya akun? <a href="<?= site_url('register') ?>" class="fw-semibold text-decoration-none">Daftar Customer Baru</a>
            </div>
        </div>

        <div class="card-clean p-3 mt-3 bg-light">
            <div class="fw-semibold small text-dark mb-2"><i class="bi bi-info-circle text-primary me-1"></i>Akun Demo (Seed Data)</div>
            <div class="small text-muted">
                <div><strong>Admin:</strong> <code>admin@shopease.test</code> / <code>Admin123!</code></div>
                <div><strong>Operator:</strong> <code>operator@shopease.test</code> / <code>Operator123!</code></div>
                <div><strong>Customer:</strong> <code>budi@shopease.test</code> / <code>Customer123!</code></div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
