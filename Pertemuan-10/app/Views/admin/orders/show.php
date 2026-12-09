<?php $pageHeading = 'Detail Pesanan ' . $order['order_number']; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php $isAdmin = has_role('admin'); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <a href="<?= site_url('admin/orders') ?>" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pesanan
        </a>
        <h1 class="h4 fw-bold mt-1 mb-0"><?= esc($order['order_number']) ?></h1>
        <div class="small text-muted">Tanggal Order: <?= esc(date('d M Y, H:i', strtotime($order['order_date']))) ?> WIB</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?= payment_status_badge((string) ($order['payment_status'] ?? 'unpaid')) ?>
        <?= order_status_badge((string) $order['order_status']) ?>
        <?= shipment_status_badge((string) ($order['shipment_status'] ?? 'pending')) ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Customer & Shipping Info -->
        <div class="card-clean p-4 mb-4">
            <div class="row g-3 small">
                <div class="col-md-6">
                    <h2 class="h6 fw-bold mb-2">Informasi Pelanggan</h2>
                    <div class="fw-semibold"><?= esc($order['customer_name']) ?></div>
                    <div class="text-muted"><?= esc($order['customer_email']) ?></div>
                    <div class="text-muted"><?= esc($order['customer_phone'] ?: '-') ?></div>
                </div>
                <div class="col-md-6">
                    <h2 class="h6 fw-bold mb-2">Alamat Pengiriman</h2>
                    <div class="fw-semibold"><?= esc($order['recipient_name']) ?> (<?= esc($order['recipient_phone']) ?>)</div>
                    <div><?= esc($order['shipping_address']) ?></div>
                    <div><?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?></div>
                </div>
            </div>
            <?php if (! empty($order['notes'])) : ?>
                <div class="mt-3 pt-3 border-top small">
                    <strong>Catatan Pelanggan:</strong> <?= esc($order['notes']) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Order Items Snapshot -->
        <div class="card-clean overflow-hidden mb-4">
            <div class="p-3 border-bottom bg-light fw-bold small">Rincian Item Pesanan (Snapshot Harga)</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 small">
                    <thead>
                        <tr class="text-muted">
                            <th>Produk</th>
                            <th class="text-end">Harga Snapshot</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item) : ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($item['product_name']) ?></td>
                                <td class="text-end"><?= format_rupiah($item['price']) ?></td>
                                <td class="text-center"><?= (int) $item['quantity'] ?></td>
                                <td class="text-end fw-semibold"><?= format_rupiah($item['subtotal']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end">Subtotal</td>
                            <td class="text-end fw-semibold"><?= format_rupiah($order['subtotal']) ?></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end">Ongkos Kirim</td>
                            <td class="text-end fw-semibold"><?= format_rupiah($order['shipping_cost']) ?></td>
                        </tr>
                        <tr class="fs-6">
                            <td colspan="3" class="text-end fw-bold">Total</td>
                            <td class="text-end fw-bold text-primary"><?= format_rupiah($order['total']) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Audit Log (BR-012) -->
        <div class="card-clean p-4">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-clock-history me-1 text-primary"></i>Audit Trail Perubahan Status</h2>
            <?php if (empty($timeline)) : ?>
                <p class="small text-muted mb-0">Belum ada catatan perubahan.</p>
            <?php else : ?>
                <div class="ms-2">
                    <?php foreach ($timeline as $log) : ?>
                        <div class="timeline-item small">
                            <div class="fw-semibold text-capitalize">
                                [<?= esc($log['status_type']) ?>]
                                <?= $log['old_status'] ? esc($log['old_status']) . ' &rarr; ' : '' ?>
                                <span class="text-primary"><?= esc($log['new_status']) ?></span>
                            </div>
                            <?php if (! empty($log['note'])) : ?>
                                <div class="text-secondary"><?= esc($log['note']) ?></div>
                            <?php endif; ?>
                            <div class="text-muted" style="font-size:0.78rem;">
                                <?= esc(date('d M Y, H:i:s', strtotime($log['created_at']))) ?>
                                &bull; <?= esc($log['actor_name'] ?: 'Sistem') ?> (<?= esc($log['actor_role'] ?: '-') ?>)
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Action Controls Column -->
    <div class="col-lg-4">
        <!-- 1. Payment Verification Panel (Admin Only per BR-007) -->
        <div class="card-clean p-4 mb-4">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-shield-check me-1 text-primary"></i>Verifikasi Pembayaran</h2>
            <div class="small mb-3">
                <div><strong>Metode:</strong> <?= esc($order['payment_method'] ?? '-') ?></div>
                <div><strong>Nominal:</strong> <?= format_rupiah($order['payment_amount'] ?? $order['total']) ?></div>
                <div class="mt-1"><strong>Status:</strong> <?= payment_status_badge((string) ($order['payment_status'] ?? 'unpaid')) ?></div>
                <?php if (! empty($order['verified_at'])) : ?>
                    <div class="text-muted mt-1">
                        Diverifikasi: <?= esc(date('d M Y H:i', strtotime($order['verified_at']))) ?>
                        <?= ! empty($order['verified_by_name']) ? ' oleh ' . esc($order['verified_by_name']) : '' ?>
                    </div>
                <?php endif; ?>
                <?php if (! empty($order['verification_note'])) : ?>
                    <div class="alert alert-light border py-2 mt-2 mb-0"><?= esc($order['verification_note']) ?></div>
                <?php endif; ?>
            </div>

            <?php if (! empty($order['proof_file'])) : ?>
                <div class="mb-3">
                    <a href="<?= site_url('orders/' . (int) $order['id'] . '/payment-proof') ?>" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-file-earmark-check me-1"></i>Lihat Bukti Pembayaran
                    </a>
                </div>
            <?php else : ?>
                <div class="alert alert-secondary small py-2 mb-3">Customer belum mengunggah bukti transfer.</div>
            <?php endif; ?>

            <?php if ($canVerifyPayment) : ?>
                <form action="<?= site_url('admin/orders/' . (int) $order['id'] . '/verify-payment') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="verification_note" class="form-label small fw-semibold">Catatan Verifikasi</label>
                        <textarea id="verification_note" name="verification_note" rows="2" class="form-control form-control-sm" placeholder="Opsional (wajib jelas jika menolak)"></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="decision" value="verified" class="btn btn-success btn-sm fw-semibold" onclick="return confirm('Setujui pembayaran ini?')">
                            <i class="bi bi-check-circle me-1"></i>Setujui Pembayaran
                        </button>
                        <button type="submit" name="decision" value="rejected" class="btn btn-outline-danger btn-sm fw-semibold" onclick="return confirm('Tolak bukti pembayaran ini?')">
                            <i class="bi bi-x-circle me-1"></i>Tolak Bukti Pembayaran
                        </button>
                    </div>
                </form>
            <?php elseif (! $isAdmin) : ?>
                <div class="small text-muted fst-italic">Verifikasi pembayaran hanya dapat dilakukan oleh Administrator.</div>
            <?php endif; ?>
        </div>

        <!-- 2. Shipment & Tracking Panel (Admin & Operator per FR-016) -->
        <div class="card-clean p-4 mb-4">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-truck me-1 text-primary"></i>Pengiriman & Resi</h2>
            <?php if ($canUpdateShipment) : ?>
                <form action="<?= site_url('admin/orders/' . (int) $order['id'] . '/shipment') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="courier" class="form-label small fw-semibold">Kurir *</label>
                        <input type="text" id="courier" name="courier" class="form-control form-control-sm" value="<?= old('courier', $order['courier'] ?? '') ?>" placeholder="Contoh: JNE Reguler / SiCepat" required>
                    </div>
                    <div class="mb-2">
                        <label for="tracking_number" class="form-label small fw-semibold">Nomor Resi</label>
                        <input type="text" id="tracking_number" name="tracking_number" class="form-control form-control-sm" value="<?= old('tracking_number', $order['tracking_number'] ?? '') ?>" placeholder="Wajib jika status Dikirim/Terkirim">
                    </div>
                    <div class="mb-3">
                        <label for="shipment_status" class="form-label small fw-semibold">Status Pengiriman *</label>
                        <?php $shipVal = old('shipment_status', $order['shipment_status'] ?? 'pending'); ?>
                        <select id="shipment_status" name="shipment_status" class="form-select form-select-sm">
                            <option value="pending" <?= $shipVal === 'pending' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="packed" <?= $shipVal === 'packed' ? 'selected' : '' ?>>Dikemas</option>
                            <option value="shipped" <?= $shipVal === 'shipped' ? 'selected' : '' ?>>Dalam Pengiriman</option>
                            <option value="delivered" <?= $shipVal === 'delivered' ? 'selected' : '' ?>>Terkirim</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                        <i class="bi bi-save me-1"></i>Simpan Data Pengiriman
                    </button>
                </form>
            <?php else : ?>
                <div class="alert alert-light border small mb-0"><?= esc($shipmentReason) ?></div>
            <?php endif; ?>
        </div>

        <!-- 3. Order Status Transition Panel (No Physical Delete per BR-011) -->
        <?php if (! in_array($order['order_status'], ['completed', 'cancelled'], true)) : ?>
            <div class="card-clean p-4">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-arrow-repeat me-1 text-primary"></i>Perbarui Status Pesanan</h2>
                <form action="<?= site_url('admin/orders/' . (int) $order['id'] . '/status') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="order_status" class="form-label small fw-semibold">Status Baru</label>
                        <select id="order_status" name="order_status" class="form-select form-select-sm">
                            <?php if ($order['order_status'] === 'processing') : ?>
                                <option value="shipped">Dikirim (shipped)</option>
                            <?php endif; ?>
                            <?php if ($order['order_status'] === 'shipped') : ?>
                                <option value="completed">Selesai (completed)</option>
                            <?php endif; ?>
                            <?php if ($isAdmin && in_array($order['order_status'], ['pending_payment', 'waiting_verification', 'processing'], true)) : ?>
                                <option value="cancelled">Batalkan Pesanan & Kembalikan Stok (cancelled)</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="status_note" class="form-label small fw-semibold">Catatan</label>
                        <input type="text" id="status_note" name="note" class="form-control form-control-sm" placeholder="Alasan perubahan status">
                    </div>
                    <button type="submit" class="btn btn-outline-primary btn-sm w-100" onclick="return confirm('Perbarui status pesanan ini?')">
                        Perbarui Status
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
