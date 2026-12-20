<?php $pageHeading = 'Dashboard Admin'; ?>
<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="pk-stat-card d-flex align-items-center gap-3">
            <div class="pk-stat-icon" style="background-color: rgba(200, 90, 50, 0.12); color: var(--pk-terracotta);">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div>
                <div class="small text-muted">Total Pendapatan</div>
                <div class="fs-5 fw-bold"><?= esc(format_rupiah($totalRevenue)) ?></div>
                <div class="small text-muted" style="font-size: 0.72rem;">Tidak termasuk pesanan dibatalkan</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="pk-stat-card d-flex align-items-center gap-3">
            <div class="pk-stat-icon" style="background-color: rgba(27, 59, 54, 0.12); color: var(--pk-ink);">
                <i class="bi bi-bag-check"></i>
            </div>
            <div>
                <div class="small text-muted">Total Pesanan</div>
                <div class="fs-5 fw-bold"><?= esc((string) $totalOrders) ?></div>
                <div class="small text-muted" style="font-size: 0.72rem;"><?= esc((string) $pendingOrders) ?> menunggu pembayaran</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="pk-stat-card d-flex align-items-center gap-3">
            <div class="pk-stat-icon" style="background-color: rgba(25, 135, 84, 0.12); color: #198754;">
                <i class="bi bi-book"></i>
            </div>
            <div>
                <div class="small text-muted">Total Judul Buku</div>
                <div class="fs-5 fw-bold"><?= esc((string) $totalBooks) ?></div>
                <div class="small text-muted" style="font-size: 0.72rem;">Dalam <?= esc((string) $totalCategory) ?> kategori</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="pk-stat-card d-flex align-items-center gap-3">
            <div class="pk-stat-icon" style="background-color: rgba(220, 53, 69, 0.12); color: #dc3545;">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div>
                <div class="small text-muted">Stok Menipis (&le; 5)</div>
                <div class="fs-5 fw-bold text-danger"><?= esc((string) count($lowStockBooks)) ?></div>
                <div class="small text-muted" style="font-size: 0.72rem;">Perlu segera restok</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Low Stock Alert -->
    <div class="col-lg-5">
        <div class="card pk-card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold font-serif">
                    <i class="bi bi-exclamation-circle text-danger me-1"></i> Peringatan Stok Menipis
                </h6>
                <a href="<?= base_url('/admin/books') ?>" class="small text-decoration-none">Kelola Buku &rarr;</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($lowStockBooks)): ?>
                    <div class="p-4 text-center text-muted small">
                        <i class="bi bi-check-circle text-success fs-3 d-block mb-2"></i>
                        Semua stok buku dalam kondisi aman (&gt; 5).
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Judul Buku</th>
                                    <th class="text-center">Stok</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lowStockBooks as $b): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= esc($b['title']) ?></div>
                                            <div class="text-muted"><?= esc($b['category_name'] ?? '-') ?> &middot; <?= esc($b['format']) ?></div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge <?= (int) $b['stock'] === 0 ? 'bg-danger' : 'bg-warning text-dark' ?>">
                                                <?= esc((string) $b['stock']) ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="<?= base_url('/admin/books/edit/' . $b['id']) ?>" class="btn btn-xs btn-sm btn-outline-secondary">Edit</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="col-lg-7">
        <div class="card pk-card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold font-serif">
                    <i class="bi bi-receipt me-1"></i> Pesanan Terbaru
                </h6>
                <a href="<?= base_url('/admin/orders') ?>" class="small text-decoration-none">Semua Pesanan &rarr;</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentOrders)): ?>
                    <div class="p-4 text-center text-muted small">
                        Belum ada pesanan masuk.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Pembeli</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order): ?>
                                    <?php $badge = order_status_badge($order['status']); ?>
                                    <tr>
                                        <td class="font-monospace fw-semibold"><?= esc($order['order_code']) ?></td>
                                        <td>
                                            <div><?= esc($order['recipient_name']) ?></div>
                                            <div class="text-muted"><?= esc($order['customer_email'] ?? '-') ?></div>
                                        </td>
                                        <td class="text-end fw-semibold"><?= esc(format_rupiah($order['total_price'])) ?></td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill <?= esc($badge['class']) ?>"><?= esc($badge['label']) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
