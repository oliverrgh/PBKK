<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card pk-card p-4 p-md-5 shadow-sm">
                <div class="text-center mb-4">
                    <i class="bi bi-book-half fs-1" style="color: var(--pk-terracotta);"></i>
                    <h2 class="fw-bold mt-2 mb-1">Masuk ke PustakaKita</h2>
                    <p class="text-muted small mb-0">Akses keranjang, checkout, dan riwayat pesanan Anda.</p>
                </div>

                <form action="<?= base_url('/login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Alamat Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-pk-primary w-100 py-2 mb-3">Masuk</button>
                </form>

                <div class="text-center small text-muted">
                    Belum punya akun? <a href="<?= base_url('/register') ?>" class="fw-semibold" style="color: var(--pk-terracotta);">Daftar sekarang</a>
                </div>

                <hr class="my-4">
                <div class="p-3 rounded-3 small" style="background-color: var(--pk-cream-alt);">
                    <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1"></i>Akun Demo:</div>
                    <div><strong>Admin:</strong> admin@pustakakita.test / admin1234</div>
                    <div><strong>Customer:</strong> pembaca@pustakakita.test / pembaca1234</div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
