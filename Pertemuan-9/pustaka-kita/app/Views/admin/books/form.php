<?php
$isEdit      = ! empty($book);
$pageHeading = $isEdit ? 'Edit Buku' : 'Tambah Buku Baru';
$actionUrl   = $isEdit ? base_url('/admin/books/update/' . $book['id']) : base_url('/admin/books/store');
?>
<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="card pk-card p-4">
    <form action="<?= $actionUrl ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-md-8">
                <label for="title" class="form-label small fw-semibold">Judul Buku</label>
                <input type="text" id="title" name="title" class="form-control" value="<?= esc(old('title', $book['title'] ?? '')) ?>" required>
            </div>

            <div class="col-md-4">
                <label for="isbn" class="form-label small fw-semibold">ISBN</label>
                <input type="text" id="isbn" name="isbn" class="form-control" value="<?= esc(old('isbn', $book['isbn'] ?? '')) ?>" placeholder="978-602-xxx-xxxx" required>
            </div>

            <div class="col-md-4">
                <label for="category_id" class="form-label small fw-semibold">Kategori</label>
                <select id="category_id" name="category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php $selectedCat = (string) old('category_id', $book['category_id'] ?? ''); ?>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= esc((string) $cat['id']) ?>" <?= $selectedCat === (string) $cat['id'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label for="author" class="form-label small fw-semibold">Penulis</label>
                <input type="text" id="author" name="author" class="form-control" value="<?= esc(old('author', $book['author'] ?? '')) ?>" required>
            </div>

            <div class="col-md-4">
                <label for="publisher" class="form-label small fw-semibold">Penerbit</label>
                <input type="text" id="publisher" name="publisher" class="form-control" value="<?= esc(old('publisher', $book['publisher'] ?? '')) ?>" required>
            </div>

            <div class="col-md-3">
                <label for="format" class="form-label small fw-semibold">Format</label>
                <select id="format" name="format" class="form-select" required>
                    <?php $selectedFmt = old('format', $book['format'] ?? 'Paperback'); ?>
                    <?php foreach (['Hardcover', 'Paperback', 'E-Book'] as $fmt): ?>
                        <option value="<?= esc($fmt) ?>" <?= $selectedFmt === $fmt ? 'selected' : '' ?>><?= esc($fmt) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label for="pages" class="form-label small fw-semibold">Jumlah Halaman</label>
                <input type="number" id="pages" name="pages" class="form-control" min="0" value="<?= esc((string) old('pages', $book['pages'] ?? '0')) ?>" required>
            </div>

            <div class="col-md-3">
                <label for="price" class="form-label small fw-semibold">Harga (IDR)</label>
                <input type="number" id="price" name="price" class="form-control" min="1000" value="<?= esc((string) old('price', $book['price'] ?? '')) ?>" required>
            </div>

            <div class="col-md-3">
                <label for="stock" class="form-label small fw-semibold">Stok</label>
                <input type="number" id="stock" name="stock" class="form-control" min="0" value="<?= esc((string) old('stock', $book['stock'] ?? '0')) ?>" required>
            </div>

            <div class="col-12">
                <label for="description" class="form-label small fw-semibold">Sinopsis / Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="form-control" required><?= esc(old('description', $book['description'] ?? '')) ?></textarea>
            </div>

            <div class="col-md-6">
                <label for="cover_image" class="form-label small fw-semibold">Gambar Sampul (JPG/PNG/WEBP, maks 2MB)</label>
                <input type="file" id="cover_image" name="cover_image" class="form-control" accept="image/jpeg,image/png,image/webp">
                <?php if ($isEdit && ! empty($book['cover_image'])): ?>
                    <div class="mt-2 d-flex align-items-center gap-2 small text-muted">
                        <img src="<?= esc(book_cover_url($book['cover_image'])) ?>" alt="" class="rounded" style="width: 36px; height: 48px; object-fit: cover;">
                        <span>Sampul saat ini terpasang. Biarkan kosong jika tidak ingin mengganti.</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md-6 d-flex align-items-center">
                <div class="form-check mt-3">
                    <?php $isFeatured = old('is_featured', $book['is_featured'] ?? 0); ?>
                    <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" <?= ! empty($isFeatured) ? 'checked' : '' ?>>
                    <label class="form-check-label small fw-semibold" for="is_featured">
                        Tampilkan sebagai Buku Pilihan Editor (Featured)
                    </label>
                </div>
            </div>
        </div>

        <hr class="my-4">
        <div class="d-flex justify-content-between">
            <a href="<?= base_url('/admin/books') ?>" class="btn btn-pk-outline">Kembali</a>
            <button type="submit" class="btn btn-pk-primary px-4">
                <i class="bi bi-check2 me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Buku' ?>
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
