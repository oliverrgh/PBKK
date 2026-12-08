<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="tk-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="tk-brand-mark mx-auto mb-3"><i data-lucide="shield-check"></i></span>
                        <h4 class="fw-bold mb-1">Buat Password Baru</h4>
                        <p class="text-muted small mb-0">Reset password untuk akun <strong><?= esc($email) ?></strong>.</p>
                    </div>

                    <form action="<?= site_url('auth/reset-password') ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="token" value="<?= esc($token) ?>">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirm" class="form-control" placeholder="Ulangi password baru" required>
                        </div>
                        <button type="submit" class="btn btn-tk-accent w-100 py-2">Simpan Password Baru</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
