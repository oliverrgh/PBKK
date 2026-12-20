<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
        <div>
            <h1 class="h2 fw-bold mb-1">Katalog Buku</h1>
            <p class="text-muted mb-0">Menampilkan <?= esc((string) count($books)) ?> judul buku sesuai pencarian Anda.</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card pk-card p-3 p-md-4 mb-4">
        <form action="<?= base_url('/catalog') ?>" method="get" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label small fw-semibold">Cari Judul, Penulis, atau ISBN</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="q" name="q" class="form-control" placeholder="Contoh: PHP 8, Nadia, 978-602..." value="<?= esc($filters['q'] ?? '') ?>">
                </div>
            </div>

            <div class="col-md-3">
                <label for="category" class="form-label small fw-semibold">Kategori</label>
                <select id="category" name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= esc($cat['slug']) ?>" <?= ($filters['category'] ?? '') === $cat['slug'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?> (<?= esc((string) ($cat['book_count'] ?? 0)) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label for="format" class="form-label small fw-semibold">Format</label>
                <select id="format" name="format" class="form-select">
                    <option value="">Semua Format</option>
                    <?php foreach (['Hardcover', 'Paperback', 'E-Book'] as $fmt): ?>
                        <option value="<?= esc($fmt) ?>" <?= ($filters['format'] ?? '') === $fmt ? 'selected' : '' ?>>
                            <?= esc($fmt) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label for="sort" class="form-label small fw-semibold">Urutkan</label>
                <select id="sort" name="sort" class="form-select">
                    <option value="newest" <?= ($filters['sort'] ?? 'newest') === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                    <option value="price_asc" <?= ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                    <option value="price_desc" <?= ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                </select>
            </div>

            <div class="col-md-1 d-grid">
                <button type="submit" class="btn btn-pk-ink">Filter</button>
            </div>
        </form>

        <?php if (! empty($filters['q']) || ! empty($filters['category']) || ! empty($filters['format'])): ?>
            <div class="mt-3 pt-2 border-top d-flex align-items-center justify-content-between small">
                <span class="text-muted">Filter aktif diterapkan.</span>
                <a href="<?= base_url('/catalog') ?>" class="text-decoration-none fw-semibold" style="color: var(--pk-terracotta);">
                    <i class="bi bi-x-circle me-1"></i>Reset Filter
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if (empty($books)): ?>
        <div class="card pk-card p-5 text-center">
            <i class="bi bi-book display-4 text-muted mb-3"></i>
            <h4 class="font-serif fw-bold">Buku tidak ditemukan</h4>
            <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
            <div>
                <a href="<?= base_url('/catalog') ?>" class="btn btn-pk-primary">Lihat Semua Buku</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($books as $book): ?>
                <div class="col-sm-6 col-lg-3">
                    <?= view('shop/_book_card', ['book' => $book]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
