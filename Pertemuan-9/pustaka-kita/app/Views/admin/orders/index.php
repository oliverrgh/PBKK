<?php $pageHeading = 'Kelola Pesanan'; ?>
<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<!-- Status Filter Pills -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <?php
        $statuses = [
            ''          => 'Semua',
            'pending'   => 'Menunggu Pembayaran',
            'paid'      => 'Dibayar',
            'shipped'   => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
    ?>
    <?php foreach ($statuses as $key => $label): ?>
        <?php $isActive = ((string) ($statusFilter ?? '')) === $key; ?>
        <a href="<?= $key === '' ? base_url('/admin/orders') : base_url('/admin/orders?status=' . urlencode($key)) ?>"
           class="btn btn-sm <?= $isActive ? 'btn-pk-ink' : 'btn-outline-secondary' ?>">
            <?= esc($label) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if (empty($orders)): ?>
    <div class="card pk-card p-5 text-center text-muted">
        <i class="bi bi-inbox display-5 mb-2"></i>
        <p class="mb-0">Tidak ada pesanan untuk filter yang dipilih.</p>
    </div>
<?php else: ?>
    <div class="d-grid gap-3">
        <?php foreach ($orders as $order): ?>
            <?php
                $badge      = order_status_badge($order['status']);
                $orderItems = $itemsMap[$order['id']] ?? [];
                $isCancelled = $order['status'] === 'cancelled';
            ?>
            <div class="card pk-card overflow-hidden">
                <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <span class="fw-bold font-monospace"><?= esc($order['order_code']) ?></span>
                        <span class="text-muted small ms-2"><?= esc(date('d M Y, H:i', strtotime($order['created_at']))) ?></span>
                        <span class="badge rounded-pill ms-2 <?= esc($badge['class']) ?>"><?= esc($badge['label']) ?></span>
                    </div>

                    <div>
                        <?php if ($isCancelled): ?>
                            <span class="small text-danger fw-semibold">
                                <i class="bi bi-lock-fill me-1"></i>Pesanan Dibatalkan (Final)
                            </span>
                        <?php else: ?>
                            <form action="<?= base_url('/admin/orders/status/' . $order['id']) ?>" method="post" class="d-flex align-items-center gap-2">
                                <?= csrf_field() ?>
                                <select name="status" class="form-select form-select-sm" style="width: auto;">
                                    <?php foreach (['pending' => 'Menunggu Pembayaran', 'paid' => 'Dibayar', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $stKey => $stLabel): ?>
                                        <option value="<?= esc($stKey) ?>" <?= $order['status'] === $stKey ? 'selected' : '' ?>>
                                            <?= esc($stLabel) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-sm btn-pk-primary">Perbarui</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-body small">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div><strong>Akun Customer:</strong> <?= esc($order['customer_name'] ?? '-') ?> (<?= esc($order['customer_email'] ?? '-') ?>)</div>
                            <div><strong>Penerima:</strong> <?= esc($order['recipient_name']) ?> &middot; <?= esc($order['phone']) ?></div>
                            <div><strong>Alamat:</strong> <?= esc($order['shipping_address']) ?></div>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <div><strong>Metode Pembayaran:</strong> <?= esc($order['payment_method']) ?></div>
                            <?php if (! empty($order['notes'])): ?>
                                <div><strong>Catatan:</strong> <?= esc($order['notes']) ?></div>
                            <?php endif; ?>
                            <div class="fs-6 fw-bold mt-1" style="color: var(--pk-terracotta);">
                                Total: <?= esc(format_rupiah($order['total_price'])) ?>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Judul Buku (Snapshot)</th>
                                    <th>Format</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderItems as $item): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= esc($item['book_title']) ?></td>
                                        <td><?= esc($item['book_format']) ?></td>
                                        <td class="text-end"><?= esc(format_rupiah($item['price'])) ?></td>
                                        <td class="text-center"><?= esc((string) $item['quantity']) ?></td>
                                        <td class="text-end fw-semibold"><?= esc(format_rupiah($item['subtotal'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
