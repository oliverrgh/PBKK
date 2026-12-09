<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('catalog') ?>">Katalog</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('catalog?category=' . urlencode($product['category_slug'])) ?>"><?= esc($product['category_name']) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($product['name']) ?></li>
    </ol>
</nav>

<div class="card-clean p-3 p-md-4 mb-5">
    <div class="row g-4 align-items-start">
        <div class="col-md-5">
            <img src="<?= product_image_url($product['image']) ?>" alt="<?= esc($product['name']) ?>" class="img-fluid rounded-4 border w-100" style="max-height: 420px; object-fit: cover;">
        </div>
        <div class="col-md-7">
            <span class="badge bg-primary-subtle text-primary mb-2"><?= esc($product['category_name']) ?></span>
            <h1 class="h3 fw-bold mb-2"><?= esc($product['name']) ?></h1>
            <div class="display-6 fw-bold text-primary mb-3"><?= format_rupiah($product['price']) ?></div>

            <div class="mb-3">
                <?php if ((int) $product['stock'] > 0) : ?>
                    <span class="badge bg-success fs-6 px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>Tersedia (<?= (int) $product['stock'] ?> unit)
                    </span>
                <?php else : ?>
                    <span class="badge bg-danger fs-6 px-3 py-2">
                        <i class="bi bi-x-circle me-1"></i>Stok Habis
                    </span>
                <?php endif; ?>
            </div>

            <div class="border-top border-bottom py-3 mb-4">
                <h2 class="h6 fw-bold text-uppercase text-muted mb-2">Deskripsi Produk</h2>
                <p class="mb-0 text-secondary" style="white-space: pre-line;"><?= esc($product['description'] ?: 'Belum ada deskripsi rinci untuk produk ini.') ?></p>
            </div>

            <?php if ((int) $product['stock'] < 1) : ?>
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-exclamation-triangle me-1"></i>Stok produk ini sedang habis. Silakan cek kembali nanti.
                </div>
            <?php elseif (! is_logged_in()) : ?>
                <div class="alert alert-info d-flex flex-wrap align-items-center justify-content-between gap-2 mb-0">
                    <span><i class="bi bi-lock me-1"></i>Silakan masuk sebagai customer untuk menambahkan produk ke keranjang.</span>
                    <a href="<?= site_url('login') ?>" class="btn btn-primary btn-sm px-3">Masuk Sekarang</a>
                </div>
            <?php elseif (! has_role('customer')) : ?>
                <div class="alert alert-secondary mb-0">
                    <i class="bi bi-info-circle me-1"></i>Anda sedang login sebagai <strong><?= esc(ucfirst((string) session()->get('user_role'))) ?></strong>. Fitur belanja hanya tersedia untuk akun customer.
                </div>
            <?php else : ?>
                <form action="<?= site_url('cart/add') ?>" method="post" class="row g-2 align-items-end">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

                    <div class="col-5 col-sm-4 col-md-3">
                        <label for="quantity" class="form-label small fw-semibold">Jumlah</label>
                        <input type="number" id="quantity" name="quantity" class="form-control" value="1" min="1" max="<?= (int) $product['stock'] ?>" required>
                    </div>
                    <div class="col-7 col-sm-8 col-md-6">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="bi bi-cart-plus-fill me-2"></i>Tambah ke Keranjang
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (! empty($relatedProducts)) : ?>
    <section>
        <h2 class="h5 fw-bold mb-3">Produk Serupa</h2>
        <div class="row g-4">
            <?php foreach ($relatedProducts as $rel) : ?>
                <div class="col-6 col-lg-3">
                    <div class="product-card h-100 d-flex flex-column">
                        <a href="<?= site_url('products/' . urlencode($rel['slug'])) ?>">
                            <img src="<?= product_image_url($rel['image']) ?>" alt="<?= esc($rel['name']) ?>" class="product-card-img" style="height:170px;">
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <h3 class="h6 fw-bold mb-2">
                                <a href="<?= site_url('products/' . urlencode($rel['slug'])) ?>" class="text-dark text-decoration-none">
                                    <?= esc($rel['name']) ?>
                                </a>
                            </h3>
                            <div class="mt-auto fw-bold text-primary"><?= format_rupiah($rel['price']) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<?= $this->endSection() ?>
