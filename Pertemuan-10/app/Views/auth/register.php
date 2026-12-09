<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center py-3">
    <div class="col-md-7 col-lg-5">
        <div class="card-clean p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:56px;height:56px;">
                    <i class="bi bi-person-plus-fill fs-3"></i>
                </div>
                <h1 class="h4 fw-bold mb-1">Buat Akun Customer</h1>
                <p class="text-muted small mb-0">Daftar gratis untuk mulai berbelanja di ShopEase.</p>
            </div>

            <form action="<?= site_url('register') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control" value="<?= old('name') ?>" placeholder="Contoh: Andi Wijaya" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="nama@email.com" required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">Nomor Telepon</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="<?= old('phone') ?>" placeholder="0812xxxxxxxx">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                    <div class="form-text">Gunakan kombinasi huruf dan angka minimal 8 karakter.</div>
                </div>

                <div class="mb-4">
                    <label for="password_confirm" class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                    <input type="password" id="password_confirm" name="password_confirm" class="form-control" placeholder="Ulangi password Anda" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i>Daftar Sekarang
                </button>
            </form>

            <div class="text-center mt-4 small">
                Sudah memiliki akun? <a href="<?= site_url('login') ?>" class="fw-semibold text-decoration-none">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
