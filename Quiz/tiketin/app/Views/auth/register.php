<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="tk-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="tk-brand-mark mx-auto mb-3"><i data-lucide="user-plus"></i></span>
                        <h3 class="fw-bold mb-1">Buat Akun Tiketin</h3>
                        <p class="text-muted small mb-0">Daftar gratis untuk memesan tiket seminar, konser, festival, hingga event komunitas.</p>
                    </div>

                    <form action="<?= site_url('auth/register') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Rennard Filbert" value="<?= esc(old('name')) ?>" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="<?= esc(old('email')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nomor HP / WhatsApp</label>
                                <input type="text" name="phone" class="form-control" placeholder="0812xxxxxxxx" value="<?= esc(old('phone')) ?>" required>
                            </div>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Konfirmasi Password</label>
                                <input type="password" name="password_confirm" class="form-control" placeholder="Ulangi password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-tk-primary w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                            <i data-lucide="check-circle-2" class="lucide-sm"></i><span>Daftar Akun Sekarang</span>
                        </button>
                    </form>

                    <div class="text-center small text-muted mt-4">
                        Sudah punya akun? <a href="<?= site_url('login') ?>" class="fw-semibold text-decoration-none text-primary">Masuk di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
