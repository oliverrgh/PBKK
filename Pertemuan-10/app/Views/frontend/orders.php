<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1"><i class="bi bi-receipt me-2 text-primary"></i>Riwayat Pesanan Saya</h1>
        <p class="text-muted small mb-0">Pantau status pembayaran, pemrosesan, dan pengiriman pesanan Anda.</p>
    </div>
    <a href="<?= site_url('catalog') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-bag-plus me-1"></i>Belanja Lagi
    </a>
</div>

<?php if (empty($orders)) : ?>
    <div class="card-clean p-5 text-center">
        <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
        <h2 class="h5 fw-bold">Belum Ada Pesanan</h2>
        <p class="text-muted small mb-4">Riwayat transaksi Anda akan muncul di sini setelah Anda melakukan checkout.</p>
        <a href="<?= site_url('catalog') ?>" class="btn btn-primary px-4">Jelajahi Produk</a>
    </div>
<?php else : ?>
    <div class="card-clean overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Tanggal</th>
                        <th class="text-end">Total</th>
                        <th>Status Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th>Pengiriman</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order) : ?>
                        <tr>
                            <td class="fw-bold text-primary"><?= esc($order['order_number']) ?></td>
                            <td class="small text-muted"><?= esc(date('d M Y, H:i', strtotime($order['order_date']))) ?></td>
                            <td class="text-end fw-semibold text-nowrap"><?= format_rupiah($order['total']) ?></td>
                            <td><?= payment_status_badge((string) ($order['payment_status'] ?? 'unpaid')) ?></td>
                            <td><?= order_status_badge((string) $order['order_status']) ?></td>
                            <td class="small">
                                <?php if (! empty($order['courier'])) : ?>
                                    <div class="fw-semibold"><?= esc($order['courier']) ?></div>
                                    <div class="text-muted"><?= esc($order['tracking_number'] ?: 'Menunggu resi') ?></div>
                                <?php else : ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= site_url('orders/' . (int) $order['id']) ?>" class="btn btn-sm btn-outline-primary">
                                    Detail <i class="bi bi-chevron-right"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <?= $pager->links('orders', 'bootstrap_full') ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
