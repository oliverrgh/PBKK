<?php $pageHeading = 'Manajemen Pesanan & Pengiriman'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card-clean p-3 mb-4">
    <form action="<?= site_url('admin/orders') ?>" method="get" class="row g-2 align-items-center">
        <div class="col-md-4">
            <input type="search" name="q" class="form-control form-control-sm" placeholder="Cari nomor pesanan, nama, email..." value="<?= esc($search) ?>">
        </div>
        <div class="col-md-3">
            <select name="order_status" class="form-select form-select-sm">
                <option value="">Semua Status Pesanan</option>
                <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $st) : ?>
                    <option value="<?= $st ?>" <?= $currentOrderStatus === $st ? 'selected' : '' ?>><?= esc(order_status_label($st)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="payment_status" class="form-select form-select-sm">
                <option value="">Semua Status Pembayaran</option>
                <?php foreach (['unpaid', 'submitted', 'verified', 'rejected'] as $ps) : ?>
                    <option value="<?= $ps ?>" <?= $currentPaymentStatus === $ps ? 'selected' : '' ?>><?= esc(payment_status_label($ps)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-primary flex-grow-1">Filter</button>
            <a href="<?= site_url('admin/orders') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card-clean overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th class="text-end">Total</th>
                    <th>Pembayaran</th>
                    <th>Pesanan</th>
                    <th>Pengiriman</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)) : ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada pesanan yang cocok.</td></tr>
                <?php else : ?>
                    <?php foreach ($orders as $order) : ?>
                        <tr>
                            <td class="fw-bold text-primary"><?= esc($order['order_number']) ?></td>
                            <td class="text-muted text-nowrap"><?= esc(date('d M Y H:i', strtotime($order['order_date']))) ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($order['customer_name']) ?></div>
                                <div class="text-muted" style="font-size:0.78rem;"><?= esc($order['customer_email']) ?></div>
                            </td>
                            <td class="text-end fw-semibold text-nowrap"><?= format_rupiah($order['total']) ?></td>
                            <td><?= payment_status_badge((string) ($order['payment_status'] ?? 'unpaid')) ?></td>
                            <td><?= order_status_badge((string) $order['order_status']) ?></td>
                            <td>
                                <?= shipment_status_badge((string) ($order['shipment_status'] ?? 'pending')) ?>
                                <?php if (! empty($order['courier'])) : ?>
                                    <div class="text-muted mt-1" style="font-size:0.75rem;"><?= esc($order['courier']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= site_url('admin/orders/' . (int) $order['id']) ?>" class="btn btn-sm btn-outline-primary">
                                    Kelola <i class="bi bi-chevron-right"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    <?= $pager->links('admin_orders', 'bootstrap_full') ?>
</div>
<?= $this->endSection() ?>
