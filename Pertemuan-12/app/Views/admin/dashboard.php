<?php $pageHeading = 'Dashboard Administrator'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- KPI Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-semibold">Total Penjualan Terverifikasi</div>
                <div class="h4 fw-bold text-primary mb-0 mt-1"><?= format_rupiah($totalRevenue) ?></div>
            </div>
            <span class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-cash-coin"></i></span>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-semibold">Total Pesanan</div>
                <div class="h4 fw-bold mb-0 mt-1"><?= (int) $totalOrders ?></div>
                <?php if ($waitingVerification > 0) : ?>
                    <div class="small text-warning fw-semibold mt-1"><?= (int) $waitingVerification ?> menunggu verifikasi</div>
                <?php endif; ?>
            </div>
            <span class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-receipt-cutoff"></i></span>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-semibold">Produk (Aktif / Total)</div>
                <div class="h4 fw-bold mb-0 mt-1"><?= (int) $activeProducts ?> / <?= (int) $totalProducts ?></div>
                <div class="small text-muted mt-1"><?= (int) $totalCategories ?> kategori</div>
            </div>
            <span class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-box-seam"></i></span>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card h-100 d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-semibold">Total Pelanggan</div>
                <div class="h4 fw-bold mb-0 mt-1"><?= (int) $totalCustomers ?></div>
            </div>
            <span class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-people"></i></span>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Orders -->
    <div class="col-lg-8">
        <div class="card-clean overflow-hidden">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Pesanan Terbaru</h2>
                <a href="<?= site_url('admin/orders') ?>" class="btn btn-sm btn-outline-primary">Kelola Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Customer</th>
                            <th class="text-end">Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentOrders)) : ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesanan masuk.</td></tr>
                        <?php else : ?>
                            <?php foreach ($recentOrders as $order) : ?>
                                <tr>
                                    <td class="fw-bold"><?= esc($order['order_number']) ?></td>
                                    <td><?= esc($order['customer_name']) ?></td>
                                    <td class="text-end fw-semibold text-nowrap"><?= format_rupiah($order['total']) ?></td>
                                    <td><?= payment_status_badge((string) ($order['payment_status'] ?? 'unpaid')) ?></td>
                                    <td><?= order_status_badge((string) $order['order_status']) ?></td>
                                    <td class="text-end">
                                        <a href="<?= site_url('admin/orders/' . (int) $order['id']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Order Breakdown & Low Stock -->
    <div class="col-lg-4">
        <div class="card-clean p-3 mb-4">
            <h2 class="h6 fw-bold mb-3">Rekap Status Pesanan</h2>
            <?php if (empty($statusBreakdown)) : ?>
                <p class="small text-muted mb-0">Belum ada data transaksi.</p>
            <?php else : ?>
                <?php
                $maxCount = max(1, (int) $totalOrders);
                foreach ($statusBreakdown as $row) :
                    $pct = round(((int) $row['total_count'] / $maxCount) * 100);
                ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><?= order_status_label((string) $row['order_status']) ?></span>
                            <strong><?= (int) $row['total_count'] ?> (<?= $pct ?>%)</strong>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: <?= $pct ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="card-clean p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-exclamation-triangle text-warning me-1"></i>Stok Menipis (&le; 5)</h2>
                <a href="<?= site_url('admin/products') ?>" class="small text-decoration-none">Lihat Produk</a>
            </div>
            <?php if (empty($lowStockProducts)) : ?>
                <p class="small text-success mb-0"><i class="bi bi-check-circle me-1"></i>Semua produk aktif memiliki stok aman.</p>
            <?php else : ?>
                <ul class="list-group list-group-flush small">
                    <?php foreach ($lowStockProducts as $lp) : ?>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <a href="<?= site_url('admin/products/edit/' . (int) $lp['id']) ?>" class="text-dark text-decoration-none">
                                <?= esc($lp['name']) ?>
                            </a>
                            <span class="badge bg-danger rounded-pill"><?= (int) $lp['stock'] ?> unit</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
