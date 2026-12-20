<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $coverUrl = book_cover_url($book['cover_image'] ?? null); ?>
<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/catalog') ?>">Katalog</a></li>
            <?php if (! empty($book['category_slug'])): ?>
                <li class="breadcrumb-item">
                    <a href="<?= base_url('/catalog?category=' . urlencode($book['category_slug'])) ?>">
                        <?= esc($book['category_name']) ?>
                    </a>
                </li>
            <?php endif; ?>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($book['title']) ?></li>
        </ol>
    </nav>

    <div class="card pk-card p-4 p-lg-5 mb-5">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-md-4 col-lg-3">
                <div class="pk-book-cover shadow-sm">
                    <div class="pk-book-cover-spine"></div>
                    <?php if ($coverUrl): ?>
                        <img src="<?= esc($coverUrl) ?>" alt="<?= esc($book['title']) ?>">
                    <?php else: ?>
                        <div class="position-relative z-1">
                            <span class="badge bg-light text-dark bg-opacity-75"><?= esc($book['format']) ?></span>
                        </div>
                        <div class="position-relative z-1 my-auto">
                            <div class="pk-book-cover-placeholder-title fs-4"><?= esc($book['title']) ?></div>
                            <div class="small opacity-75 mt-2"><?= esc($book['author']) ?></div>
                        </div>
                        <div class="small opacity-75 position-relative z-1"><?= esc($book['publisher']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-8 col-lg-9">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="pk-format-pill"><?= esc($book['format']) ?></span>
                    <span class="badge bg-light text-dark border"><?= esc($book['category_name'] ?? 'Umum') ?></span>
                    <?php if (! empty($book['is_featured'])): ?>
                        <span class="badge" style="background-color: var(--pk-terracotta);"><i class="bi bi-star-fill me-1"></i>Pilihan Editor</span>
                    <?php endif; ?>
                </div>

                <h1 class="h2 fw-bold mb-1"><?= esc($book['title']) ?></h1>
                <p class="text-muted mb-3">oleh <strong class="text-dark"><?= esc($book['author']) ?></strong></p>

                <div class="fs-3 fw-bold mb-3" style="color: var(--pk-terracotta);">
                    <?= esc(format_rupiah($book['price'])) ?>
                </div>

                <p class="mb-4" style="line-height: 1.75;"><?= nl2br(esc($book['description'])) ?></p>

                <div class="row g-3 mb-4 p-3 rounded-3" style="background-color: var(--pk-cream-alt);">
                    <div class="col-6 col-sm-3">
                        <div class="small text-muted">ISBN</div>
                        <div class="fw-semibold small"><?= esc($book['isbn']) ?></div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="small text-muted">Penerbit</div>
                        <div class="fw-semibold small"><?= esc($book['publisher']) ?></div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="small text-muted">Halaman</div>
                        <div class="fw-semibold small"><?= esc((string) $book['pages']) ?> hal</div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="small text-muted">Ketersediaan</div>
                        <?php if ((int) $book['stock'] > 0): ?>
                            <div class="fw-semibold small text-success">Tersedia (<?= esc((string) $book['stock']) ?>)</div>
                        <?php else: ?>
                            <div class="fw-semibold small text-danger">Stok Habis</div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ((int) $book['stock'] > 0): ?>
                    <form action="<?= base_url('/cart/add') ?>" method="post" class="d-flex flex-wrap align-items-center gap-3">
                        <?= csrf_field() ?>
                        <input type="hidden" name="book_id" value="<?= esc((string) $book['id']) ?>">
                        <div style="width: 110px;">
                            <label for="quantity" class="visually-hidden">Jumlah</label>
                            <input type="number" id="quantity" name="quantity" class="form-control" value="1" min="1" max="<?= esc((string) $book['stock']) ?>">
                        </div>
                        <button type="submit" class="btn btn-pk-primary btn-lg px-4">
                            <i class="bi bi-bag-plus me-2"></i>Tambah ke Keranjang
                        </button>
                    </form>
                <?php else: ?>
                    <button type="button" class="btn btn-secondary btn-lg" disabled>Stok Sedang Habis</button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (! empty($relatedBooks)): ?>
        <section class="mb-4">
            <h3 class="fw-bold mb-3">Buku Terkait dalam <?= esc($book['category_name'] ?? 'Kategori Ini') ?></h3>
            <div class="row g-4">
                <?php foreach ($relatedBooks as $rel): ?>
                    <div class="col-sm-6 col-lg-3">
                        <?= view('shop/_book_card', ['book' => $rel]) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
