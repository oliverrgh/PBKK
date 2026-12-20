<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">Pesanan Saya</h1>
            <p class="text-muted mb-0">Pantau status pesanan dan riwayat pembelian buku Anda.</p>
        </div>
        <a href="<?= base_url('/catalog') ?>" class="btn btn-sm btn-pk-primary">Belanja Lagi</a>
    </div>

    <?php if (empty($orders)): ?>
        <div class="card pk-card p-5 text-center">
            <i class="bi bi-receipt display-4 text-muted mb-3"></i>
            <h4 class="font-serif fw-bold">Belum Ada Pesanan</h4>
            <p class="text-muted mb-3">Anda belum pernah melakukan pemesanan buku di PustakaKita.</p>
            <div>
                <a href="<?= base_url('/catalog') ?>" class="btn btn-pk-primary">Mulai Belanja</a>
            </div>
        </div>
    <?php else: ?>
        <div class="d-grid gap-4">
            <?php foreach ($orders as $order): ?>
                <?php
                    $badge = order_status_badge($order['status']);
                    $orderItems = $itemsMap[$order['id']] ?? [];
                ?>
                <div class="card pk-card overflow-hidden">
                    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <span class="fw-bold font-monospace"><?= esc($order['order_code']) ?></span>
                            <span class="text-muted small ms-2">
                                <?= esc(date('d M Y, H:i', strtotime($order['created_at']))) ?>
                            </span>
                        </div>
                        <span class="badge rounded-pill px-3 py-2 <?= esc($badge['class']) ?>">
                            <?= esc($badge['label']) ?>
                        </span>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive mb-3">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Judul Buku</th>
                                        <th>Format</th>
                                        <th class="text-end">Harga Satuan</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orderItems as $item): ?>
                                        <tr>
                                            <td class="fw-semibold"><?= esc($item['book_title']) ?></td>
                                            <td><span class="pk-format-pill"><?= esc($item['book_format']) ?></span></td>
                                            <td class="text-end"><?= esc(format_rupiah($item['price'])) ?></td>
                                            <td class="text-center"><?= esc((string) $item['quantity']) ?></td>
                                            <td class="text-end fw-semibold"><?= esc(format_rupiah($item['subtotal'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="row g-3 small text-muted pt-2 border-top">
                            <div class="col-md-8">
                                <div><strong>Penerima:</strong> <?= esc($order['recipient_name']) ?> (<?= esc($order['phone']) ?>)</div>
                                <div><strong>Alamat:</strong> <?= esc($order['shipping_address']) ?></div>
                                <div><strong>Pembayaran:</strong> <?= esc($order['payment_method']) ?></div>
                                <?php if (! empty($order['notes'])): ?>
                                    <div><strong>Catatan:</strong> <?= esc($order['notes']) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 text-md-end align-self-end">
                                <div class="text-muted">Total Pesanan</div>
                                <div class="fs-5 fw-bold" style="color: var(--pk-terracotta);">
                                    <?= esc(format_rupiah($order['total_price'])) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
