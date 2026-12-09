<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<!-- Hero Banner -->
<section class="hero-banner p-4 p-md-5 mb-5 shadow-sm">
    <div class="row align-items-center gy-4 position-relative" style="z-index:1;">
        <div class="col-lg-7">
            <span class="badge bg-info text-dark rounded-pill px-3 py-2 mb-3 fw-semibold">
                <i class="bi bi-stars me-1"></i>Katalog Digital Terpusat &amp; Transparan
            </span>
            <h1 class="display-5 fw-bold mb-3">Belanja Kebutuhan Harian Lebih Mudah di ShopEase</h1>
            <p class="lead opacity-75 mb-4">
                Jelajahi produk pilihan dengan tampilan responsif berbasis CodeIgniter 4 dan Bootstrap 5. Tahap ini menampilkan storefront frontend menggunakan <code>DummyCatalog</code>.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= site_url('catalog') ?>" class="btn btn-light text-primary fw-bold px-4 py-2">
                    <i class="bi bi-grid-fill me-2"></i>Jelajahi Katalog
                </a>
                <a href="<?= site_url('about') ?>" class="btn btn-outline-light fw-semibold px-4 py-2">
                    Tentang ShopEase
                </a>
            </div>
        </div>
        <div class="col-lg-5 d-none d-lg-block">
            <div class="bg-white bg-opacity-10 rounded-4 p-4 border border-white border-opacity-25">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-white text-primary rounded-3 p-2"><i class="bi bi-shield-check fs-4"></i></div>
                    <div>
                        <div class="fw-bold">Arsitektur MVC Rapi</div>
                        <div class="small opacity-75">Pemisahan Routing, Controller, Library, &amp; View Layout</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-white text-primary rounded-3 p-2"><i class="bi bi-truck fs-4"></i></div>
                    <div>
                        <div class="fw-bold">Gratis Ongkir</div>
                        <div class="small opacity-75">Minimal belanja Rp 500.000 (atau flat Rp 15.000)</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white text-primary rounded-3 p-2"><i class="bi bi-phone fs-4"></i></div>
                    <div>
                        <div class="fw-bold">Responsif Desktop &amp; Mobile</div>
                        <div class="small opacity-75">Dirancang dengan Bootstrap 5.3 &amp; corak modern</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 fw-bold mb-0">Kategori Populer</h2>
            <p class="text-muted small mb-0">Temukan produk berdasarkan kategori pilihan Anda</p>
        </div>
        <a href="<?= site_url('catalog') ?>" class="btn btn-sm btn-outline-primary">Semua Produk <i class="bi bi-arrow-right ms-1"></i></a>
    </div>

    <div class="row g-3">
        <?php foreach ($categories as $cat) : ?>
            <div class="col-6 col-md-4 col-lg">
                <a href="<?= site_url('catalog?category=' . urlencode($cat['slug'])) ?>" class="category-pill-card d-block p-3 h-100">
                    <div class="fw-bold mb-1"><?= esc($cat['name']) ?></div>
                    <div class="small text-muted"><?= (int) $cat['active_product_count'] ?> produk tersedia</div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Featured Products -->
<section>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 fw-bold mb-0">Produk Unggulan</h2>
            <p class="text-muted small mb-0">Pilihan terbaru dari katalog ShopEase (DummyCatalog)</p>
        </div>
        <a href="<?= site_url('catalog') ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
    </div>

    <div class="row g-4">
        <?php foreach ($featuredProducts as $product) : ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="product-card h-100 d-flex flex-column">
                    <a href="<?= site_url('products/' . urlencode($product['slug'])) ?>" class="text-decoration-none">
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
                                <a href="<?= site_url('products/' . urlencode($product['slug'])) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?= $this->endSection() ?>
