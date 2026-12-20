<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <h1 class="h2 fw-bold mb-1">Keranjang Belanja</h1>
    <p class="text-muted mb-4">Harga dan ketersediaan stok divalidasi langsung dari katalog terbaru.</p>

    <?php if (! empty($warnings)): ?>
        <div class="alert alert-warning border-0 shadow-sm">
            <ul class="mb-0 ps-3">
                <?php foreach ($warnings as $w): ?>
                    <li><?= esc($w) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <div class="card pk-card p-5 text-center">
            <i class="bi bi-bag display-4 text-muted mb-3"></i>
            <h4 class="font-serif fw-bold">Keranjang Anda Masih Kosong</h4>
            <p class="text-muted mb-4">Yuk, temukan buku menarik di katalog PustakaKita.</p>
            <div>
                <a href="<?= base_url('/catalog') ?>" class="btn btn-pk-primary px-4">Jelajahi Katalog</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <form id="cartUpdateForm" action="<?= base_url('/cart/update') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="card pk-card overflow-hidden">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Buku</th>
                                        <th class="text-end">Harga</th>
                                        <th style="width: 120px;" class="text-center">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                        <th style="width: 60px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                        <?php $book = $item['book']; ?>
                                        <tr>
                                            <td>
                                                <a href="<?= base_url('/book/' . $book['slug']) ?>" class="fw-semibold text-decoration-none">
                                                    <?= esc($book['title']) ?>
                                                </a>
                                                <div class="small text-muted">
                                                    <?= esc($book['author']) ?> &middot; <span class="pk-format-pill"><?= esc($book['format']) ?></span>
                                                </div>
                                                <div class="small text-muted">Stok tersedia: <?= esc((string) $book['stock']) ?></div>
                                            </td>
                                            <td class="text-end text-nowrap"><?= esc(format_rupiah($item['price'])) ?></td>
                                            <td>
                                                <input type="number"
                                                       name="quantities[<?= esc((string) $book['id']) ?>]"
                                                       class="form-control form-control-sm text-center"
                                                       value="<?= esc((string) $item['quantity']) ?>"
                                                       min="1"
                                                       max="<?= esc((string) $book['stock']) ?>">
                                            </td>
                                            <td class="text-end fw-semibold text-nowrap"><?= esc(format_rupiah($item['subtotal'])) ?></td>
                                            <td class="text-end">
                                                <button type="submit" form="remove-item-<?= esc((string) $book['id']) ?>" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
                            <a href="<?= base_url('/catalog') ?>" class="btn btn-sm btn-pk-outline">
                                &larr; Lanjut Belanja
                            </a>
                            <button type="submit" class="btn btn-sm btn-pk-ink">
                                <i class="bi bi-arrow-repeat me-1"></i> Perbarui Keranjang
                            </button>
                        </div>
                    </div>
                </form>

                <?php foreach ($items as $item): ?>
                    <form id="remove-item-<?= esc((string) $item['book']['id']) ?>" action="<?= base_url('/cart/remove/' . $item['book']['id']) ?>" method="post" class="d-none">
                        <?= csrf_field() ?>
                    </form>
                <?php endforeach; ?>
            </div>

            <div class="col-lg-4">
                <div class="card pk-card p-4">
                    <h5 class="font-serif fw-bold mb-3">Ringkasan Belanja</h5>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Total Item</span>
                        <span class="fw-semibold"><?= esc((string) cart_item_count()) ?> buku</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 small">
                        <span class="text-muted">Pengiriman</span>
                        <span class="text-success fw-semibold">Gratis Ongkir</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold">Total Pembayaran</span>
                        <span class="fs-5 fw-bold" style="color: var(--pk-terracotta);"><?= esc(format_rupiah($total)) ?></span>
                    </div>

                    <?php if (session()->get('isLoggedIn')): ?>
                        <a href="<?= base_url('/checkout') ?>" class="btn btn-pk-primary w-100 py-2">
                            Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('/login') ?>" class="btn btn-pk-primary w-100 py-2">
                            Masuk untuk Checkout <i class="bi bi-box-arrow-in-right ms-1"></i>
                        </a>
                        <p class="small text-muted text-center mt-2 mb-0">
                            Anda perlu masuk akun sebelum menyelesaikan pesanan.
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
