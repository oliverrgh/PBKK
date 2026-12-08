<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="tk-card p-4 mb-4">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i data-lucide="user-cog" class="lucide-md text-primary"></i><span>Profil Akun</span>
            </h6>
            <form action="<?= site_url($portalPrefix . '/settings/profile') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control form-control-sm" value="<?= esc($user['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" class="form-control form-control-sm bg-light" value="<?= esc($user['email']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nomor HP</label>
                    <input type="text" name="phone" class="form-control form-control-sm" value="<?= esc($user['phone']) ?>" required>
                </div>
                <button type="submit" class="btn btn-tk-accent btn-sm px-4 py-2">Simpan Perubahan</button>
            </form>
        </div>

        <div class="tk-card p-4 mb-4">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i data-lucide="shield-check" class="lucide-md text-primary"></i><span>Ganti Password</span>
            </h6>
            <form action="<?= site_url($portalPrefix . '/settings/password') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Password Saat Ini</label>
                    <input type="password" name="current_password" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Password Baru</label>
                    <input type="password" name="new_password" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="confirm_password" class="form-control form-control-sm" required>
                </div>
                <button type="submit" class="btn btn-tk-primary btn-sm px-4 py-2">Perbarui Password</button>
            </form>
        </div>

        <div class="tk-card p-4">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i data-lucide="settings-2" class="lucide-md text-primary"></i><span>Konfigurasi Aplikasi</span>
            </h6>
            <dl class="row small mb-0">
                <dt class="col-6 text-muted fw-normal mb-2">Nama Platform</dt><dd class="col-6 fw-semibold mb-2"><?= esc($config->appName) ?></dd>
                <dt class="col-6 text-muted fw-normal mb-2">Biaya Admin Default</dt><dd class="col-6 fw-semibold mb-2 tabular-nums"><?= format_rupiah($config->adminFee) ?></dd>
                <dt class="col-6 text-muted fw-normal mb-2">Batas Waktu Booking</dt><dd class="col-6 fw-semibold mb-2 tabular-nums"><?= (int) $config->bookingExpiryMinutes ?> menit</dd>
                <dt class="col-6 text-muted fw-normal mb-2">Mode Payment Gateway</dt><dd class="col-6 mb-2"><span class="badge-soft badge-soft-primary"><?= esc(strtoupper($config->gatewayMode)) ?></span></dd>
                <dt class="col-6 text-muted fw-normal mb-0">Webhook Endpoint</dt><dd class="col-6 font-mono-tk mb-0">/webhooks/payment</dd>
            </dl>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="tk-card p-4">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i data-lucide="scroll-text" class="lucide-md text-primary"></i><span>Audit Activity Logs (NFR-015)</span>
            </h6>
            <div class="table-responsive">
                <table class="table tk-table js-datatable w-100">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Aktivitas</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td class="small text-nowrap text-muted tabular-nums"><?= format_datetime_id($log['created_at']) ?></td>
                                <td class="small fw-medium"><?= esc($log['user_name'] ?: 'Sistem') ?></td>
                                <td><span class="badge-soft badge-soft-primary"><?= esc($log['activity']) ?></span></td>
                                <td class="small"><?= esc($log['description']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
