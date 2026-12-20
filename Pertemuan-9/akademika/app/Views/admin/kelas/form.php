<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<?php $isEdit = ! empty($kelas); ?>
<div class="ak-card p-4" style="max-width: 780px;">
    <h2 class="h6 fw-bold mb-3"><?= $isEdit ? 'Edit Kelas Perkuliahan' : 'Tambah Kelas Perkuliahan' ?></h2>

    <form action="<?= $isEdit ? base_url('/admin/kelas/update/' . $kelas['id']) : base_url('/admin/kelas/store') ?>" method="post">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-md-7">
                <label for="mata_kuliah_id" class="form-label fw-semibold small">Mata Kuliah</label>
                <select id="mata_kuliah_id" name="mata_kuliah_id" class="form-select" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    <?php $selectedMk = (string) old('mata_kuliah_id', $kelas['mata_kuliah_id'] ?? ''); ?>
                    <?php foreach ($matkulList as $mk): ?>
                        <option value="<?= esc($mk['id']) ?>" <?= $selectedMk === (string) $mk['id'] ? 'selected' : '' ?>>
                            <?= esc($mk['kode_mk'] . ' — ' . $mk['nama_mk'] . ' (' . $mk['sks'] . ' SKS)') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label for="dosen_id" class="form-label fw-semibold small">Dosen Pengampu</label>
                <select id="dosen_id" name="dosen_id" class="form-select" required>
                    <option value="">-- Pilih Dosen --</option>
                    <?php $selectedDosen = (string) old('dosen_id', $kelas['dosen_id'] ?? ''); ?>
                    <?php foreach ($dosenList as $d): ?>
                        <option value="<?= esc($d['id']) ?>" <?= $selectedDosen === (string) $d['id'] ? 'selected' : '' ?>>
                            <?= esc($d['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label for="nama_kelas" class="form-label fw-semibold small">Nama Kelas</label>
                <input type="text" id="nama_kelas" name="nama_kelas" class="form-control" value="<?= esc(old('nama_kelas', $kelas['nama_kelas'] ?? '')) ?>" placeholder="Contoh: PBKK-A" required>
            </div>
            <div class="col-md-5">
                <label for="tahun_ajaran" class="form-label fw-semibold small">Tahun Ajaran</label>
                <input type="text" id="tahun_ajaran" name="tahun_ajaran" class="form-control" value="<?= esc(old('tahun_ajaran', $kelas['tahun_ajaran'] ?? '2025/2026 Ganjil')) ?>" required>
            </div>
            <div class="col-md-3">
                <label for="kuota" class="form-label fw-semibold small">Kuota</label>
                <input type="number" id="kuota" name="kuota" class="form-control" value="<?= esc(old('kuota', $kelas['kuota'] ?? 40)) ?>" min="1" max="200" required>
            </div>

            <div class="col-md-7">
                <label for="jadwal" class="form-label fw-semibold small">Jadwal</label>
                <input type="text" id="jadwal" name="jadwal" class="form-control" value="<?= esc(old('jadwal', $kelas['jadwal'] ?? '')) ?>" placeholder="Contoh: Senin, 08:00 - 10:30" required>
            </div>
            <div class="col-md-5">
                <label for="ruangan" class="form-label fw-semibold small">Ruangan</label>
                <input type="text" id="ruangan" name="ruangan" class="form-control" value="<?= esc(old('ruangan', $kelas['ruangan'] ?? '')) ?>" placeholder="Contoh: IF-105" required>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-teal">
                <i class="bi bi-check-lg me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?>
            </button>
            <a href="<?= base_url('/admin/kelas') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
