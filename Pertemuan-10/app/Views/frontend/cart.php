<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-4"><i class="bi bi-cart3 me-2 text-primary"></i>Keranjang Belanja</h1>

<?php if (! empty($warnings)) : ?>
    <div class="alert alert-warning">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Perhatian Ketersediaan Produk:</div>
        <ul class="mb-0 ps-3 small">
            <?php foreach ($warnings as $w) : ?>
                <li><?= esc($w) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if (empty($items)) : ?>
    <div class="card-clean p-5 text-center">
        <i class="bi bi-cart-x fs-1 text-muted d-block mb-3"></i>
        <h2 class="h5 fw-bold">Keranjang Anda Masih Kosong</h2>
        <p class="text-muted small mb-4">Yuk jelajahi katalog kami dan temukan produk yang Anda butuhkan.</p>
        <a href="<?= site_url('catalog') ?>" class="btn btn-primary px-4">Mulai Belanja</a>
    </div>
<?php else : ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-clean overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Harga</th>
                                <th style="width: 170px;">Kuantitas</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item) : ?>
                                <tr class="<?= $item['is_valid'] ? '' : 'table-warning' ?>">
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="<?= product_image_url($item['image']) ?>" alt="<?= esc($item['name']) ?>" class="rounded border" style="width:60px;height:60px;object-fit:cover;">
                                            <div>
                                                <a href="<?= site_url('products/' . urlencode($item['slug'])) ?>" class="fw-semibold text-dark text-decoration-none d-block">
                                                    <?= esc($item['name']) ?>
                                                </a>
                                                <div class="small text-muted">Stok tersedia: <?= (int) $item['stock'] ?></div>
                                                <?php if (! empty($item['issue'])) : ?>
                                                    <div class="small text-danger fw-semibold"><?= esc($item['issue']) ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end text-nowrap"><?= format_rupiah($item['price']) ?></td>
                                    <td>
                                        <form action="<?= site_url('cart/update/' . (int) $item['cart_item_id']) ?>" method="post" class="input-group input-group-sm">
                                            <?= csrf_field() ?>
                                            <input type="number" name="quantity" class="form-control text-center" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= max(1, (int) $item['stock']) ?>" aria-label="Kuantitas">
                                            <button type="submit" class="btn btn-outline-primary" title="Perbarui kuantitas">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-end fw-bold text-nowrap"><?= format_rupiah($item['subtotal']) ?></td>
                                    <td class="text-center">
                                        <form action="<?= site_url('cart/remove/' . (int) $item['cart_item_id']) ?>" method="post" onsubmit="return confirm('Hapus item ini dari keranjang?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-clean p-4">
                <h2 class="h5 fw-bold mb-3">Ringkasan Belanja</h2>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-semibold"><?= format_rupiah($subtotal) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Ongkos Kirim</span>
                    <span class="fw-semibold">
                        <?= (float) $shippingCost == 0.0 ? '<span class="text-success">Gratis</span>' : format_rupiah($shippingCost) ?>
                    </span>
                </div>
                <?php if ((float) $subtotal > 0 && (float) $subtotal < 500000) : ?>
                    <div class="small text-muted bg-light rounded p-2 mb-3">
                        <i class="bi bi-truck text-primary me-1"></i>Tambah belanja <strong><?= format_rupiah(500000 - (float) $subtotal) ?></strong> lagi untuk Gratis Ongkir!
                    </div>
                <?php endif; ?>
                <hr>
                <div class="d-flex justify-content-between fs-5 fw-bold mb-4">
                    <span>Total</span>
                    <span class="text-primary"><?= format_rupiah($total) ?></span>
                </div>

                <?php if (! empty($warnings)) : ?>
                    <button type="button" class="btn btn-secondary w-100 py-2" disabled>
                        Perbaiki Item Keranjang Terlebih Dahulu
                    </button>
                <?php else : ?>
                    <a href="<?= site_url('checkout') ?>" class="btn btn-primary w-100 py-2 fw-semibold">
                        Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
                <a href="<?= site_url('catalog') ?>" class="btn btn-outline-secondary w-100 mt-2 btn-sm">Lanjutkan Belanja</a>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
