<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="ss-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="ss-brand-icon mb-3"><i class="bi bi-soundwave"></i></span>
                        <h3 class="fw-bold text-cream mb-1">Masuk ke StudioSync</h3>
                        <p class="text-muted-ss small mb-0">Kelola jadwal latihan &amp; rekaman musik Anda.</p>
                    </div>

                    <form action="<?= base_url('login') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control"
                                   value="<?= esc((string) old('email')) ?>" placeholder="nama@email.com" required autofocus>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control"
                                   placeholder="Masukkan password" required>
                        </div>

                        <button type="submit" class="btn btn-amber w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </button>
                    </form>

                    <div class="text-center mt-4 small text-muted-ss">
                        Belum punya akun?
                        <a href="<?= base_url('register') ?>" class="text-amber fw-semibold text-decoration-none">Daftar di sini</a>
                    </div>

                    <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 small">
                        <div class="text-muted-ss fw-semibold mb-2"><i class="bi bi-info-circle text-amber me-1"></i>Akun Demo:</div>
                        <div class="d-flex flex-column gap-1 ss-mono" style="font-size: 0.78rem;">
                            <div><span class="text-amber">Admin:</span> admin@studiosync.test / admin1234</div>
                            <div><span class="text-amber">User :</span> user@studiosync.test / user1234</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
