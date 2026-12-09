<?php $pageHeading = $product ? 'Edit Produk' : 'Tambah Produk Baru'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-clean p-4">
            <form action="<?= esc($action) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="name" class="form-label fw-semibold">Nama Produk *</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?= old('name', $product['name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="category_id" class="form-label fw-semibold">Kategori *</label>
                        <?php $selectedCat = (int) old('category_id', $product['category_id'] ?? 0); ?>
                        <select id="category_id" name="category_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($categories as $cat) : ?>
                                <option value="<?= (int) $cat['id'] ?>" <?= $selectedCat === (int) $cat['id'] ? 'selected' : '' ?>>
                                    <?= esc($cat['name']) ?> <?= (int) $cat['is_active'] === 0 ? '(Nonaktif)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="price" class="form-label fw-semibold">Harga (IDR) *</label>
                        <input type="number" id="price" name="price" class="form-control" min="0" step="100" value="<?= old('price', isset($product['price']) ? (int) $product['price'] : '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="stock" class="form-label fw-semibold">Stok *</label>
                        <input type="number" id="stock" name="stock" class="form-control" min="0" step="1" value="<?= old('stock', $product['stock'] ?? 0) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="status" class="form-label fw-semibold">Status *</label>
                        <?php $statusVal = (string) old('status', $product['status'] ?? 'active'); ?>
                        <select id="status" name="status" class="form-select">
                            <option value="active" <?= $statusVal === 'active' ? 'selected' : '' ?>>Aktif (Tampil di Katalog)</option>
                            <option value="inactive" <?= $statusVal === 'inactive' ? 'selected' : '' ?>>Nonaktif (Tersembunyi)</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Deskripsi Produk</label>
                        <textarea id="description" name="description" rows="4" class="form-control"><?= old('description', $product['description'] ?? '') ?></textarea>
                    </div>

                    <div class="col-12">
                        <label for="image" class="form-label fw-semibold">Gambar Produk <?= $product ? '(Opsional jika tidak diganti)' : '' ?></label>
                        <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">Format diizinkan: JPG, PNG, WebP. Maksimal 2 MB.</div>
                        <?php if (! empty($product['image'])) : ?>
                            <div class="mt-2">
                                <img src="<?= product_image_url($product['image']) ?>" alt="Preview" class="rounded border" style="height: 110px; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i>Simpan Produk
                    </button>
                    <a href="<?= site_url('admin/products') ?>" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
