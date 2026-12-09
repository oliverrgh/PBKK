<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <a href="<?= site_url('orders') ?>" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat Pesanan
        </a>
        <h1 class="h3 fw-bold mt-1 mb-0">Pesanan <?= esc($order['order_number']) ?></h1>
        <div class="small text-muted">Dibuat pada <?= esc(date('d M Y, H:i', strtotime($order['order_date']))) ?> WIB</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?= payment_status_badge((string) ($order['payment_status'] ?? 'unpaid')) ?>
        <?= order_status_badge((string) $order['order_status']) ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Items Snapshot Table (BR-004) -->
        <div class="card-clean overflow-hidden mb-4">
            <div class="p-3 border-bottom bg-light fw-bold">
                <i class="bi bi-box-seam me-2 text-primary"></i>Rincian Produk (Snapshot Harga Transaksi)
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="small text-muted">
                            <th>Nama Produk</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item) : ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($item['product_name']) ?></td>
                                <td class="text-end text-nowrap"><?= format_rupiah($item['price']) ?></td>
                                <td class="text-center"><?= (int) $item['quantity'] ?></td>
                                <td class="text-end fw-semibold text-nowrap"><?= format_rupiah($item['subtotal']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end text-muted">Subtotal</td>
                            <td class="text-end fw-semibold"><?= format_rupiah($order['subtotal']) ?></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end text-muted">Ongkos Kirim</td>
                            <td class="text-end fw-semibold">
                                <?= (float) $order['shipping_cost'] == 0.0 ? '<span class="text-success">Gratis</span>' : format_rupiah($order['shipping_cost']) ?>
                            </td>
                        </tr>
                        <tr class="fs-6">
                            <td colspan="3" class="text-end fw-bold">Total Pembayaran</td>
                            <td class="text-end fw-bold text-primary"><?= format_rupiah($order['total']) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Shipping & Tracking Info -->
        <div class="card-clean p-4 mb-4">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-truck me-2 text-primary"></i>Informasi Pengiriman</h2>
            <div class="row g-3 small">
                <div class="col-md-6">
                    <div class="text-muted mb-1">Alamat Penerima</div>
                    <div class="fw-bold"><?= esc($order['recipient_name']) ?> (<?= esc($order['recipient_phone']) ?>)</div>
                    <div><?= esc($order['shipping_address']) ?></div>
                    <div><?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?></div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted mb-1">Status Pengiriman</div>
                    <div class="mb-2"><?= shipment_status_badge((string) ($order['shipment_status'] ?? 'pending')) ?></div>
                    <div><strong>Kurir:</strong> <?= esc($order['courier'] ?: 'Belum ditentukan') ?></div>
                    <div><strong>No. Resi:</strong> <code><?= esc($order['tracking_number'] ?: '-') ?></code></div>
                    <?php if (! empty($order['shipped_at'])) : ?>
                        <div class="text-muted mt-1">Dikirim: <?= esc(date('d M Y, H:i', strtotime($order['shipped_at']))) ?></div>
                    <?php endif; ?>
                    <?php if (! empty($order['delivered_at'])) : ?>
                        <div class="text-success mt-1">Terkirim: <?= esc(date('d M Y, H:i', strtotime($order['delivered_at']))) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php if (! empty($order['notes'])) : ?>
                <div class="mt-3 pt-3 border-top small">
                    <strong>Catatan Pesanan:</strong> <?= esc($order['notes']) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Audit Timeline -->
        <div class="card-clean p-4">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Perubahan Status</h2>
            <?php if (empty($timeline)) : ?>
                <p class="small text-muted mb-0">Belum ada riwayat status.</p>
            <?php else : ?>
                <div class="ms-2">
                    <?php foreach ($timeline as $log) : ?>
                        <div class="timeline-item small">
                            <div class="fw-semibold text-dark text-capitalize">
                                [<?= esc($log['status_type']) ?>] <?= esc(str_replace('_', ' ', $log['new_status'])) ?>
                            </div>
                            <?php if (! empty($log['note'])) : ?>
                                <div class="text-secondary"><?= esc($log['note']) ?></div>
                            <?php endif; ?>
                            <div class="text-muted" style="font-size:0.78rem;">
                                <?= esc(date('d M Y, H:i', strtotime($log['created_at']))) ?>
                                <?php if (! empty($log['actor_name'])) : ?>
                                    &bull; oleh <?= esc($log['actor_name']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Payment & Actions Column -->
    <div class="col-lg-4">
        <div class="card-clean p-4 mb-4">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-credit-card me-2 text-primary"></i>Pembayaran Manual</h2>

            <div class="small mb-3">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Metode:</span>
                    <span class="fw-semibold"><?= esc($order['payment_method'] ?? 'Transfer Bank Manual') ?></span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Nominal Transfer:</span>
                    <span class="fw-bold text-primary"><?= format_rupiah($order['payment_amount'] ?? $order['total']) ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="text-muted">Status:</span>
                    <?= payment_status_badge((string) ($order['payment_status'] ?? 'unpaid')) ?>
                </div>
            </div>

            <?php if (($order['payment_status'] ?? 'unpaid') === 'rejected' && ! empty($order['verification_note'])) : ?>
                <div class="alert alert-danger small py-2">
                    <strong>Alasan Penolakan:</strong> <?= esc($order['verification_note']) ?>
                </div>
            <?php endif; ?>

            <?php if ($canUploadProof) : ?>
                <div class="bg-light rounded-3 p-3 small mb-3">
                    <div class="fw-semibold mb-1">Instruksi Pembayaran:</div>
                    <div>Silakan transfer tepat sebesar <strong><?= format_rupiah($order['total']) ?></strong> ke rekening <strong><?= esc($order['payment_method'] ?? 'Transfer Bank') ?></strong> a.n. PT ShopEase Indonesia, lalu unggah bukti transfer di bawah ini.</div>
                </div>

                <form action="<?= site_url('orders/' . (int) $order['id'] . '/payment') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="proof_file" class="form-label small fw-semibold">Unggah Bukti Pembayaran *</label>
                        <input type="file" id="proof_file" name="proof_file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf" required>
                        <div class="form-text">Format: JPG, PNG, atau PDF. Maksimal 2 MB.</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-sm fw-semibold">
                        <i class="bi bi-cloud-upload me-1"></i>Kirim Bukti Pembayaran
                    </button>
                </form>
            <?php elseif (! empty($order['proof_file'])) : ?>
                <div class="border rounded-3 p-3 text-center">
                    <div class="small text-muted mb-2">Bukti pembayaran terunggah</div>
                    <a href="<?= site_url('orders/' . (int) $order['id'] . '/payment-proof') ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-file-earmark-image me-1"></i>Lihat Bukti Transfer
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Customer Action Buttons -->
        <?php if ($order['order_status'] === 'shipped') : ?>
            <div class="card-clean p-4 mb-4 border-success border-opacity-50">
                <h3 class="h6 fw-bold mb-2">Pesanan Sudah Diterima?</h3>
                <p class="small text-muted mb-3">Konfirmasi apabila paket sudah sampai dengan baik untuk menyelesaikan pesanan.</p>
                <form action="<?= site_url('orders/' . (int) $order['id'] . '/complete') ?>" method="post" onsubmit="return confirm('Konfirmasi bahwa pesanan telah Anda terima?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-success w-100 fw-semibold">
                        <i class="bi bi-check2-all me-1"></i>Konfirmasi Pesanan Diterima
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($order['order_status'] === 'pending_payment' && ($order['payment_status'] ?? 'unpaid') !== 'verified') : ?>
            <div class="card-clean p-4">
                <h3 class="h6 fw-bold mb-2 text-danger">Batalkan Pesanan</h3>
                <p class="small text-muted mb-3">Anda dapat membatalkan pesanan sebelum pembayaran diverifikasi. Stok produk akan otomatis dikembalikan.</p>
                <form action="<?= site_url('orders/' . (int) $order['id'] . '/cancel') ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger w-100 btn-sm">
                        <i class="bi bi-x-circle me-1"></i>Batalkan Pesanan
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
