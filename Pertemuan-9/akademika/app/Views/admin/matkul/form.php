<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<?php $isEdit = ! empty($matkul); ?>
<div class="ak-card p-4" style="max-width: 720px;">
    <h2 class="h6 fw-bold mb-3"><?= $isEdit ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah Baru' ?></h2>

    <form action="<?= $isEdit ? base_url('/admin/matkul/update/' . $matkul['id']) : base_url('/admin/matkul/store') ?>" method="post">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-md-5">
                <label for="kode_mk" class="form-label fw-semibold small">Kode MK</label>
                <input type="text" id="kode_mk" name="kode_mk" class="form-control" value="<?= esc(old('kode_mk', $matkul['kode_mk'] ?? '')) ?>" placeholder="Contoh: IF234501" required>
            </div>
            <div class="col-md-7">
                <label for="prodi_id" class="form-label fw-semibold small">Program Studi</label>
                <select id="prodi_id" name="prodi_id" class="form-select" required>
                    <option value="">-- Pilih Program Studi --</option>
                    <?php $selectedProdi = (string) old('prodi_id', $matkul['prodi_id'] ?? ''); ?>
                    <?php foreach ($prodiList as $p): ?>
                        <option value="<?= esc($p['id']) ?>" <?= $selectedProdi === (string) $p['id'] ? 'selected' : '' ?>>
                            <?= esc($p['kode_prodi'] . ' — ' . $p['nama_prodi']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12">
                <label for="nama_mk" class="form-label fw-semibold small">Nama Mata Kuliah</label>
                <input type="text" id="nama_mk" name="nama_mk" class="form-control" value="<?= esc(old('nama_mk', $matkul['nama_mk'] ?? '')) ?>" required>
            </div>

            <div class="col-md-6">
                <label for="sks" class="form-label fw-semibold small">Jumlah SKS</label>
                <input type="number" id="sks" name="sks" class="form-control" value="<?= esc(old('sks', $matkul['sks'] ?? 3)) ?>" min="1" max="6" required>
            </div>
            <div class="col-md-6">
                <label for="semester" class="form-label fw-semibold small">Semester Kurikulum</label>
                <input type="number" id="semester" name="semester" class="form-control" value="<?= esc(old('semester', $matkul['semester'] ?? 1)) ?>" min="1" max="8" required>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-teal">
                <i class="bi bi-check-lg me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?>
            </button>
            <a href="<?= base_url('/admin/matkul') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
