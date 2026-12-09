<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Katalog Produk</h1>
        <p class="text-muted small mb-0">Menampilkan <?= (int) $pagination['total'] ?> produk aktif dari <code>DummyCatalog</code>.</p>
    </div>
    <form action="<?= site_url('catalog') ?>" method="get" class="d-flex align-items-center gap-2">
        <?php if (! empty($search)) : ?>
            <input type="hidden" name="q" value="<?= esc($search) ?>">
        <?php endif; ?>
        <?php if (! empty($currentCategory)) : ?>
            <input type="hidden" name="category" value="<?= esc($currentCategory) ?>">
        <?php endif; ?>
        <label for="sortSelect" class="small text-muted text-nowrap">Urutkan:</label>
        <select id="sortSelect" name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="newest" <?= $currentSort === 'newest' ? 'selected' : '' ?>>Terbaru</option>
            <option value="price_asc" <?= $currentSort === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
            <option value="price_desc" <?= $currentSort === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
            <option value="name_asc" <?= $currentSort === 'name_asc' ? 'selected' : '' ?>>Nama (A - Z)</option>
        </select>
    </form>
</div>

<div class="row g-4">
    <!-- Filter Sidebar -->
    <div class="col-lg-3">
        <div class="card-clean p-3">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-funnel me-1 text-primary"></i>Filter Kategori</h2>
            <div class="list-group list-group-flush">
                <a href="<?= site_url('catalog' . ($search ? '?q=' . urlencode($search) : '')) ?>"
                   class="list-group-item list-group-item-action border-0 rounded px-2 py-2 d-flex justify-content-between align-items-center <?= empty($currentCategory) ? 'active' : '' ?>">
                    <span>Semua Kategori</span>
                </a>
                <?php foreach ($categories as $cat) : ?>
                    <?php
                    $params = ['category' => $cat['slug']];
                    if (! empty($search)) {
                        $params['q'] = $search;
                    }
                    if (! empty($currentSort) && $currentSort !== 'newest') {
                        $params['sort'] = $currentSort;
                    }
                    ?>
                    <a href="<?= site_url('catalog?' . http_build_query($params)) ?>"
                       class="list-group-item list-group-item-action border-0 rounded px-2 py-2 d-flex justify-content-between align-items-center <?= $currentCategory === $cat['slug'] ? 'active' : '' ?>">
                        <span><?= esc($cat['name']) ?></span>
                        <span class="badge <?= $currentCategory === $cat['slug'] ? 'bg-light text-primary' : 'bg-secondary-subtle text-secondary' ?> rounded-pill">
                            <?= (int) $cat['active_product_count'] ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if (! empty($search) || ! empty($currentCategory)) : ?>
                <div class="mt-3 pt-3 border-top">
                    <a href="<?= site_url('catalog') ?>" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filter
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="col-lg-9">
        <?php if (! empty($search)) : ?>
            <div class="alert alert-light border mb-3 py-2 small">
                Hasil pencarian untuk: <strong>"<?= esc($search) ?>"</strong>
            </div>
        <?php endif; ?>

        <?php if (empty($products)) : ?>
            <div class="card-clean p-5 text-center">
                <i class="bi bi-search fs-1 text-muted d-block mb-2"></i>
                <h3 class="h5 fw-bold">Produk Tidak Ditemukan</h3>
                <p class="text-muted small mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="<?= site_url('catalog') ?>" class="btn btn-primary btn-sm">Lihat Semua Produk</a>
            </div>
        <?php else : ?>
            <div class="row g-4">
                <?php foreach ($products as $product) : ?>
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="product-card h-100 d-flex flex-column">
                            <a href="<?= site_url('products/' . urlencode($product['slug'])) ?>">
                                <img src="<?= product_image_url($product['image']) ?>" alt="<?= esc($product['name']) ?>" class="product-card-img">
                            </a>
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="small text-primary fw-semibold mb-1"><?= esc($product['category_name']) ?></div>
                                <h3 class="h6 fw-bold mb-2">
                                    <a href="<?= site_url('products/' . urlencode($product['slug'])) ?>" class="text-dark text-decoration-none">
                                        <?= esc($product['name']) ?>
                                    </a>
                                </h3>
                                <div class="mt-auto">
                                    <div class="fs-5 fw-bold text-primary mb-2"><?= format_rupiah($product['price']) ?></div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-success-subtle text-success">Stok: <?= (int) $product['stock'] ?></span>
                                        <a href="<?= site_url('products/' . urlencode($product['slug'])) ?>" class="btn btn-sm btn-primary">Lihat Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($pagination['totalPages'] > 1) : ?>
                <nav aria-label="Navigasi halaman katalog" class="mt-4">
                    <ul class="pagination justify-content-center mb-0">
                        <?php for ($p = 1; $p <= $pagination['totalPages']; $p++) : ?>
                            <?php
                            $query = array_filter([
                                'q'        => $search ?: null,
                                'category' => $currentCategory ?: null,
                                'sort'     => $currentSort !== 'newest' ? $currentSort : null,
                                'page'     => $p,
                            ], static fn ($v) => $v !== null);
                            ?>
                            <li class="page-item <?= $p === $pagination['page'] ? 'active' : '' ?>">
                                <a class="page-link" href="<?= site_url('catalog?' . http_build_query($query)) ?>"><?= $p ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
