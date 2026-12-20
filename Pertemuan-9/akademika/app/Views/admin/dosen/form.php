<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<?php $isEdit = ! empty($dosen); ?>
<div class="ak-card p-4" style="max-width: 720px;">
    <h2 class="h6 fw-bold mb-3"><?= $isEdit ? 'Edit Data Dosen' : 'Tambah Dosen Baru' ?></h2>

    <form action="<?= $isEdit ? base_url('/admin/dosen/update/' . $dosen['id']) : base_url('/admin/dosen/store') ?>" method="post">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="nip" class="form-label fw-semibold small">NIP</label>
                <input type="text" id="nip" name="nip" class="form-control" value="<?= esc(old('nip', $dosen['nip'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="prodi_id" class="form-label fw-semibold small">Program Studi</label>
                <select id="prodi_id" name="prodi_id" class="form-select" required>
                    <option value="">-- Pilih Program Studi --</option>
                    <?php $selectedProdi = (string) old('prodi_id', $dosen['prodi_id'] ?? ''); ?>
                    <?php foreach ($prodiList as $p): ?>
                        <option value="<?= esc($p['id']) ?>" <?= $selectedProdi === (string) $p['id'] ? 'selected' : '' ?>>
                            <?= esc($p['kode_prodi'] . ' — ' . $p['nama_prodi']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12">
                <label for="nama" class="form-label fw-semibold small">Nama Lengkap &amp; Gelar</label>
                <input type="text" id="nama" name="nama" class="form-control" value="<?= esc(old('nama', $dosen['nama'] ?? '')) ?>" required>
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label fw-semibold small">Email Akun Login</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email', $dosen['email'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="password" class="form-label fw-semibold small">
                    Password <?= $isEdit ? '<span class="text-muted fw-normal">(kosongkan jika tidak diubah)</span>' : '' ?>
                </label>
                <input type="password" id="password" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?> minlength="6">
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-teal">
                <i class="bi bi-check-lg me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?>
            </button>
            <a href="<?= base_url('/admin/dosen') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
