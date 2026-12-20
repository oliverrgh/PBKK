<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="ss-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="ss-brand-icon mb-3"><i class="bi bi-person-plus"></i></span>
                        <h3 class="fw-bold text-cream mb-1">Buat Akun StudioSync</h3>
                        <p class="text-muted-ss small mb-0">Daftar untuk mulai memesan ruang studio musik favorit Anda.</p>
                    </div>

                    <form action="<?= base_url('register') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="form-control"
                                   value="<?= esc((string) old('name')) ?>" placeholder="Contoh: Dimas Pratama" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control"
                                       value="<?= esc((string) old('email')) ?>" placeholder="nama@email.com" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Nomor HP / WhatsApp</label>
                                <input type="text" name="phone" id="phone" class="form-control"
                                       value="<?= esc((string) old('phone')) ?>" placeholder="0812xxxxxxxx" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control"
                                       placeholder="Minimal 6 karakter" required>
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                                <input type="password" name="password_confirm" id="password_confirm" class="form-control"
                                       placeholder="Ulangi password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-amber w-100 py-2">
                            <i class="bi bi-check2-circle me-1"></i>Daftar Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-4 small text-muted-ss">
                        Sudah punya akun?
                        <a href="<?= base_url('login') ?>" class="text-amber fw-semibold text-decoration-none">Masuk di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
