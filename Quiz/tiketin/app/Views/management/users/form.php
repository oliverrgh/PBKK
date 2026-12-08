<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="mb-3">
    <a href="<?= site_url('admin/users') ?>" class="small text-decoration-none text-primary fw-medium d-inline-flex align-items-center gap-1">
        <i data-lucide="arrow-left" class="lucide-sm"></i><span>Kembali ke Daftar Pengguna</span>
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="tk-card p-4">
            <h5 class="fw-bold mb-1"><?= $mode === 'edit' ? 'Edit Data Pengguna' : 'Tambah Pengguna Baru' ?></h5>
            <p class="small text-muted mb-4">Tentukan identitas akun, role hak akses, dan status keaktifan.</p>

            <form action="<?= $mode === 'edit' ? site_url('admin/users/' . $user['id'] . '/update') : site_url('admin/users') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="<?= esc(old('name', $user['name'] ?? '')) ?>" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= esc(old('email', $user['email'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">No. HP / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" value="<?= esc(old('phone', $user['phone'] ?? '')) ?>">
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Role Hak Akses</label>
                        <select name="role_id" class="form-select" required>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= (int) $r['id'] ?>" <?= (int) old('role_id', $user['role_id'] ?? 0) === (int) $r['id'] ? 'selected' : '' ?>>
                                    <?= esc($r['display_name']) ?> (<?= esc($r['role_name']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Status Akun</label>
                        <select name="status" class="form-select" required>
                            <option value="active" <?= old('status', $user['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
                            <option value="inactive" <?= old('status', $user['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">
                        Password <?= $mode === 'edit' ? '<span class="text-muted fw-normal">(Kosongkan jika tidak ingin mengubah)</span>' : '' ?>
                    </label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" <?= $mode === 'create' ? 'required' : '' ?>>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-tk-accent px-4 py-2 d-inline-flex align-items-center gap-1">
                        <i data-lucide="save" class="lucide-sm"></i><span>Simpan Perubahan</span>
                    </button>
                    <a href="<?= site_url('admin/users') ?>" class="btn btn-tk-outline px-4 py-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
