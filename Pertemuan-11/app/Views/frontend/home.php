<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<!-- Hero Banner -->
<section class="hero-banner p-4 p-md-5 mb-5 shadow-sm">
    <div class="row align-items-center gy-4 position-relative" style="z-index:1;">
        <div class="col-lg-7">
            <span class="badge bg-info text-dark rounded-pill px-3 py-2 mb-3 fw-semibold">
                <i class="bi bi-shield-lock me-1"></i>Tahap 2: Authentication &amp; Role-Based Authorization
            </span>
            <h1 class="display-5 fw-bold mb-3">Belanja Kebutuhan Harian Lebih Mudah di ShopEase</h1>
            <p class="lead opacity-75 mb-4">
                Dilengkapi autentikasi MySQL (<code>users</code>), password hashing, proteksi CSRF, serta <code>AuthFilter</code> untuk 3 peran (Admin, Operator, Customer). Katalog menggunakan <code>DummyCatalog</code>.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= site_url('catalog') ?>" class="btn btn-light text-primary fw-bold px-4 py-2">
                    <i class="bi bi-grid-fill me-2"></i>Jelajahi Katalog
                </a>
                <?php if (! is_logged_in()) : ?>
                    <a href="<?= site_url('register') ?>" class="btn btn-outline-light fw-semibold px-4 py-2">
                        Daftar Akun Customer
                    </a>
                <?php elseif (has_role('admin')) : ?>
                    <a href="<?= site_url('admin') ?>" class="btn btn-outline-light fw-semibold px-4 py-2">
                        Buka Panel Admin
                    </a>
                <?php elseif (has_role('operator')) : ?>
                    <a href="<?= site_url('operator') ?>" class="btn btn-outline-light fw-semibold px-4 py-2">
                        Buka Panel Operator
                    </a>
                <?php else : ?>
                    <a href="<?= site_url('profile') ?>" class="btn btn-outline-light fw-semibold px-4 py-2">
                        Profil Saya
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-5 d-none d-lg-block">
            <div class="bg-white bg-opacity-10 rounded-4 p-4 border border-white border-opacity-25">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-white text-primary rounded-3 p-2"><i class="bi bi-key fs-4"></i></div>
                    <div>
                        <div class="fw-bold">Password Hashing Aman</div>
                        <div class="small opacity-75">Bcrypt (<code>password_hash</code>) &amp; session regeneration</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-white text-primary rounded-3 p-2"><i class="bi bi-people fs-4"></i></div>
                    <div>
                        <div class="fw-bold">RBAC 3 Peran</div>
                        <div class="small opacity-75">Isolasi akses Admin, Operator, dan Customer via <code>AuthFilter</code></div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white text-primary rounded-3 p-2"><i class="bi bi-database fs-4"></i></div>
                    <div>
                        <div class="fw-bold">Migration &amp; Seeder MySQL</div>
                        <div class="small opacity-75">Skema tabel <code>users</code> di <code>db_shopease</code></div>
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
            <p class="text-muted small mb-0">Katalog sementara menggunakan <code>DummyCatalog</code> dari Pertemuan 10</p>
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
