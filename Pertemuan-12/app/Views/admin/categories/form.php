<?php $pageHeading = $category ? 'Edit Kategori' : 'Tambah Kategori Baru'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-clean p-4">
            <form action="<?= esc($action) ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Kategori *</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?= old('name', $category['name'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Deskripsi</label>
                    <textarea id="description" name="description" rows="3" class="form-control"><?= old('description', $category['description'] ?? '') ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="is_active" class="form-label fw-semibold">Status *</label>
                    <?php $activeVal = (string) old('is_active', $category['is_active'] ?? '1'); ?>
                    <select id="is_active" name="is_active" class="form-select">
                        <option value="1" <?= $activeVal === '1' ? 'selected' : '' ?>>Aktif (Ditampilkan di katalog)</option>
                        <option value="0" <?= $activeVal === '0' ? 'selected' : '' ?>>Nonaktif (Disembunyikan)</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i>Simpan Kategori
                    </button>
                    <a href="<?= site_url('admin/categories') ?>" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
