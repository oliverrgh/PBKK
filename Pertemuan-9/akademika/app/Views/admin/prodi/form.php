<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<?php $isEdit = ! empty($prodi); ?>
<div class="ak-card p-4" style="max-width: 680px;">
    <h2 class="h6 fw-bold mb-3"><?= $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi Baru' ?></h2>

    <form action="<?= $isEdit ? base_url('/admin/prodi/update/' . $prodi['id']) : base_url('/admin/prodi/store') ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="kode_prodi" class="form-label fw-semibold small">Kode Prodi</label>
            <input type="text" id="kode_prodi" name="kode_prodi" class="form-control" value="<?= esc(old('kode_prodi', $prodi['kode_prodi'] ?? '')) ?>" placeholder="Contoh: IF" required>
        </div>

        <div class="mb-3">
            <label for="nama_prodi" class="form-label fw-semibold small">Nama Program Studi</label>
            <input type="text" id="nama_prodi" name="nama_prodi" class="form-control" value="<?= esc(old('nama_prodi', $prodi['nama_prodi'] ?? '')) ?>" placeholder="Contoh: Teknik Informatika" required>
        </div>

        <div class="mb-4">
            <label for="fakultas" class="form-label fw-semibold small">Fakultas</label>
            <input type="text" id="fakultas" name="fakultas" class="form-control" value="<?= esc(old('fakultas', $prodi['fakultas'] ?? '')) ?>" placeholder="Contoh: Fakultas Teknologi Elektro dan Informatika Cerdas" required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-teal">
                <i class="bi bi-check-lg me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?>
            </button>
            <a href="<?= base_url('/admin/prodi') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
