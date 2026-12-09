<?php $pageHeading = 'Laporan Penjualan'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card-clean p-3 mb-4">
    <form action="<?= site_url('admin/reports') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-sm-6 col-md-3">
            <label for="start_date" class="form-label small fw-semibold mb-1">Dari Tanggal</label>
            <input type="date" id="start_date" name="start_date" class="form-control form-control-sm" value="<?= esc($startDate) ?>">
        </div>
        <div class="col-sm-6 col-md-3">
            <label for="end_date" class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
            <input type="date" id="end_date" name="end_date" class="form-control form-control-sm" value="<?= esc($endDate) ?>">
        </div>
        <div class="col-sm-6 col-md-2">
            <label for="rep_order_status" class="form-label small fw-semibold mb-1">Status Pesanan</label>
            <select id="rep_order_status" name="order_status" class="form-select form-select-sm">
                <option value="">Semua</option>
                <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $st) : ?>
                    <option value="<?= $st ?>" <?= $orderStatus === $st ? 'selected' : '' ?>><?= esc(order_status_label($st)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-sm-6 col-md-2">
            <label for="rep_payment_status" class="form-label small fw-semibold mb-1">Pembayaran</label>
            <select id="rep_payment_status" name="payment_status" class="form-select form-select-sm">
                <option value="">Semua</option>
                <?php foreach (['unpaid', 'submitted', 'verified', 'rejected'] as $ps) : ?>
                    <option value="<?= $ps ?>" <?= $paymentStatus === $ps ? 'selected' : '' ?>><?= esc(payment_status_label($ps)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Tampilkan</button>
            <a href="<?= site_url('admin/reports/export?' . http_build_query([
                'start_date'     => $startDate,
                'end_date'       => $endDate,
                'order_status'   => $orderStatus,
                'payment_status' => $paymentStatus,
            ])) ?>" class="btn btn-outline-success btn-sm" title="Ekspor CSV">
                <i class="bi bi-download"></i>
            </a>
        </div>
    </form>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="small text-muted">Total Pesanan Periode Ini</div>
            <div class="h4 fw-bold mb-0 mt-1"><?= (int) $totalOrders ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="small text-muted">Pesanan Terverifikasi</div>
            <div class="h4 fw-bold text-success mb-0 mt-1"><?= (int) $verifiedCount ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="small text-muted">Total Omzet Terverifikasi</div>
            <div class="h4 fw-bold text-primary mb-0 mt-1"><?= format_rupiah($totalRevenue) ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="small text-muted">Rata-rata Nilai Pesanan</div>
            <div class="h4 fw-bold mb-0 mt-1"><?= format_rupiah($avgOrderValue) ?></div>
        </div>
    </div>
</div>

<!-- Report Table -->
<div class="card-clean overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Nomor Pesanan</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-end">Ongkir</th>
                    <th class="text-end">Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)) : ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada transaksi pada periode yang dipilih.</td></tr>
                <?php else : ?>
                    <?php foreach ($orders as $row) : ?>
                        <tr>
                            <td class="fw-bold"><a href="<?= site_url('admin/orders/' . (int) $row['id']) ?>"><?= esc($row['order_number']) ?></a></td>
                            <td class="text-muted text-nowrap"><?= esc(date('d M Y H:i', strtotime($row['order_date']))) ?></td>
                            <td><?= esc($row['customer_name']) ?></td>
                            <td class="text-end"><?= format_rupiah($row['subtotal']) ?></td>
                            <td class="text-end"><?= format_rupiah($row['shipping_cost']) ?></td>
                            <td class="text-end fw-semibold"><?= format_rupiah($row['total']) ?></td>
                            <td><?= payment_status_badge((string) ($row['payment_status'] ?? 'unpaid')) ?></td>
                            <td><?= order_status_badge((string) $row['order_status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
