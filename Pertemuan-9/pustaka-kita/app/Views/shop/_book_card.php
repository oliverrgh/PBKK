<?php
/** @var array $book */
$coverUrl = book_cover_url($book['cover_image'] ?? null);
?>
<div class="card pk-card pk-book-card h-100 p-3">
    <a href="<?= base_url('/book/' . $book['slug']) ?>" class="text-decoration-none">
        <div class="pk-book-cover mb-3">
            <div class="pk-book-cover-spine"></div>
            <?php if ($coverUrl): ?>
                <img src="<?= esc($coverUrl) ?>" alt="<?= esc($book['title']) ?>">
            <?php else: ?>
                <div class="d-flex justify-content-between align-items-start position-relative z-1">
                    <span class="badge bg-light text-dark bg-opacity-75 small"><?= esc($book['format']) ?></span>
                    <?php if (! empty($book['is_featured'])): ?>
                        <span class="badge" style="background-color: var(--pk-terracotta);"><i class="bi bi-star-fill"></i></span>
                    <?php endif; ?>
                </div>
                <div class="position-relative z-1 my-auto">
                    <div class="pk-book-cover-placeholder-title"><?= esc($book['title']) ?></div>
                    <div class="small opacity-75 mt-2"><?= esc($book['author']) ?></div>
                </div>
                <div class="small opacity-75 position-relative z-1">
                    <?= esc($book['publisher']) ?>
                </div>
            <?php endif; ?>
        </div>
    </a>

    <div class="d-flex flex-column flex-grow-1">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
            <span class="small text-muted text-truncate"><?= esc($book['category_name'] ?? 'Umum') ?></span>
            <span class="pk-format-pill"><?= esc($book['format']) ?></span>
        </div>

        <h6 class="font-serif fw-bold mb-1">
            <a href="<?= base_url('/book/' . $book['slug']) ?>" class="text-decoration-none">
                <?= esc($book['title']) ?>
            </a>
        </h6>
        <p class="small text-muted mb-2"><?= esc($book['author']) ?></p>

        <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between">
            <div>
                <div class="pk-price"><?= esc(format_rupiah($book['price'])) ?></div>
                <?php if ((int) $book['stock'] <= 0): ?>
                    <span class="small text-danger fw-semibold">Stok habis</span>
                <?php elseif ((int) $book['stock'] <= 5): ?>
                    <span class="small text-warning-emphasis fw-semibold">Sisa <?= esc((string) $book['stock']) ?></span>
                <?php else: ?>
                    <span class="small text-muted">Stok: <?= esc((string) $book['stock']) ?></span>
                <?php endif; ?>
            </div>

            <?php if ((int) $book['stock'] > 0): ?>
                <form action="<?= base_url('/cart/add') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="book_id" value="<?= esc((string) $book['id']) ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-sm btn-pk-primary" title="Tambah ke Keranjang">
                        <i class="bi bi-bag-plus"></i>
                    </button>
                </form>
            <?php else: ?>
                <button type="button" class="btn btn-sm btn-secondary" disabled><i class="bi bi-x-circle"></i></button>
            <?php endif; ?>
        </div>
    </div>
</div>
