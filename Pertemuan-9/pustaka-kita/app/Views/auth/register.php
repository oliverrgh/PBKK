<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card pk-card p-4 p-md-5 shadow-sm">
                <div class="text-center mb-4">
                    <h2 class="fw-bold mb-1">Buat Akun Pembaca</h2>
                    <p class="text-muted small mb-0">Daftar untuk mulai memesan buku favorit Anda di PustakaKita.</p>
                </div>

                <form action="<?= base_url('/register') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name')) ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label small fw-semibold">Nomor Telepon</label>
                            <input type="text" id="phone" name="phone" class="form-control" value="<?= esc(old('phone')) ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label small fw-semibold">Alamat Pengiriman (Opsional)</label>
                        <textarea id="address" name="address" rows="2" class="form-control"><?= esc(old('address')) ?></textarea>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirm" class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                            <input type="password" id="password_confirm" name="password_confirm" class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-pk-primary w-100 py-2 mb-3">Daftar Akun</button>
                </form>

                <div class="text-center small text-muted">
                    Sudah punya akun? <a href="<?= base_url('/login') ?>" class="fw-semibold" style="color: var(--pk-terracotta);">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
