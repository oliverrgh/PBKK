<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<?php $isEdit = ! empty($mahasiswa); ?>
<div class="ak-card p-4" style="max-width: 780px;">
    <h2 class="h6 fw-bold mb-3"><?= $isEdit ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa Baru' ?></h2>

    <form action="<?= $isEdit ? base_url('/admin/mahasiswa/update/' . $mahasiswa['id']) : base_url('/admin/mahasiswa/store') ?>" method="post">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="nrp" class="form-label fw-semibold small">NRP / NIM</label>
                <input type="text" id="nrp" name="nrp" class="form-control" value="<?= esc(old('nrp', $mahasiswa['nrp'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="nama" class="form-label fw-semibold small">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" class="form-control" value="<?= esc(old('nama', $mahasiswa['nama'] ?? '')) ?>" required>
            </div>

            <div class="col-md-6">
                <label for="prodi_id" class="form-label fw-semibold small">Program Studi</label>
                <select id="prodi_id" name="prodi_id" class="form-select" required>
                    <option value="">-- Pilih Program Studi --</option>
                    <?php $selectedProdi = (string) old('prodi_id', $mahasiswa['prodi_id'] ?? ''); ?>
                    <?php foreach ($prodiList as $p): ?>
                        <option value="<?= esc($p['id']) ?>" <?= $selectedProdi === (string) $p['id'] ? 'selected' : '' ?>>
                            <?= esc($p['kode_prodi'] . ' — ' . $p['nama_prodi']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="dosen_wali_id" class="form-label fw-semibold small">Dosen Wali</label>
                <select id="dosen_wali_id" name="dosen_wali_id" class="form-select">
                    <option value="">-- Belum Ditentukan --</option>
                    <?php $selectedDosen = (string) old('dosen_wali_id', $mahasiswa['dosen_wali_id'] ?? ''); ?>
                    <?php foreach ($dosenList as $d): ?>
                        <option value="<?= esc($d['id']) ?>" <?= $selectedDosen === (string) $d['id'] ? 'selected' : '' ?>>
                            <?= esc($d['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label for="angkatan" class="form-label fw-semibold small">Angkatan</label>
                <input type="number" id="angkatan" name="angkatan" class="form-control" value="<?= esc(old('angkatan', $mahasiswa['angkatan'] ?? date('Y'))) ?>" min="2001" max="2099" required>
            </div>
            <div class="col-md-4">
                <label for="semester_aktif" class="form-label fw-semibold small">Semester Aktif</label>
                <input type="number" id="semester_aktif" name="semester_aktif" class="form-control" value="<?= esc(old('semester_aktif', $mahasiswa['semester_aktif'] ?? 1)) ?>" min="1" max="14" required>
            </div>
            <div class="col-md-4">
                <label for="batas_sks" class="form-label fw-semibold small">Batas SKS</label>
                <input type="number" id="batas_sks" name="batas_sks" class="form-control" value="<?= esc(old('batas_sks', $mahasiswa['batas_sks'] ?? 24)) ?>" min="1" max="24" required>
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label fw-semibold small">Email Akun Login</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email', $mahasiswa['email'] ?? '')) ?>" required>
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
            <a href="<?= base_url('/admin/mahasiswa') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
