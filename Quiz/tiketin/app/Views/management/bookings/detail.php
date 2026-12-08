<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <a href="<?= site_url($portalPrefix . '/bookings') ?>" class="small text-decoration-none text-primary fw-medium d-inline-flex align-items-center gap-1">
            <i data-lucide="arrow-left" class="lucide-sm"></i><span>Kembali ke Daftar Pemesanan</span>
        </a>
        <h5 class="fw-bold mt-1 mb-0">Detail Booking <span class="font-mono-tk text-primary">#<?= esc($booking['booking_code']) ?></span></h5>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <span class="badge-soft <?= status_badge_class($booking['status']) ?> fs-6 px-3 py-2"><?= status_label_id($booking['status']) ?></span>
        <?php if ($booking['status'] === 'pending'): ?>
            <form action="<?= site_url($portalPrefix . '/bookings/' . $booking['id'] . '/cancel') ?>" method="POST" onsubmit="return confirm('Batalkan booking ini dan lepaskan stok reservasi?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan Booking</button>
            </form>
        <?php elseif ($booking['status'] === 'paid'): ?>
            <form action="<?= site_url($portalPrefix . '/bookings/' . $booking['id'] . '/refund') ?>" method="POST" onsubmit="return confirm('Proses Refund? Semua E-Ticket akan dibatalkan dan kuota dikembalikan.');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-warning">Proses Refund</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="tk-card p-4 mb-4">
            <h6 class="fw-bold mb-3">Rincian Item Tiket</h6>
            <div class="mb-3 small">
                <div class="fw-bold text-dark fs-6"><?= esc($booking['event_name']) ?></div>
                <div class="text-muted tabular-nums"><?= format_date_id($booking['event_date'], true) ?> &bull; <?= esc($booking['venue']) ?></div>
            </div>
            <div class="table-responsive mb-3">
                <table class="table tk-table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Kategori Tiket (Snapshot)</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td class="fw-medium"><?= esc($it['ticket_name_snapshot']) ?></td>
                                <td class="text-end tabular-nums"><?= (int) $it['quantity'] ?></td>
                                <td class="text-end tabular-nums"><?= format_rupiah($it['unit_price']) ?></td>
                                <td class="text-end fw-semibold tabular-nums"><?= format_rupiah($it['subtotal']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-3 rounded-3 small border" style="background: var(--tk-surface-subtle);">
                <div class="d-flex justify-content-between mb-1"><span>Subtotal</span><span class="tabular-nums"><?= format_rupiah($booking['subtotal']) ?></span></div>
                <div class="d-flex justify-content-between mb-1"><span>Biaya Admin</span><span class="tabular-nums"><?= format_rupiah($booking['admin_fee']) ?></span></div>
                <div class="d-flex justify-content-between fw-bold text-primary pt-2 border-top"><span>Total Tagihan</span><span class="tk-price"><?= format_rupiah($booking['total_amount']) ?></span></div>
            </div>
        </div>

        <div class="tk-card p-4">
            <h6 class="fw-bold mb-3">E-Ticket Diterbitkan (<?= count($tickets) ?>)</h6>
            <?php if (empty($tickets)): ?>
                <div class="small text-muted">Belum ada E-Ticket diterbitkan untuk booking ini.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table tk-table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Kode Tiket</th>
                                <th>Peserta</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tickets as $t): ?>
                                <tr>
                                    <td class="font-mono-tk fw-semibold small text-primary"><?= esc($t['ticket_code']) ?></td>
                                    <td class="small"><?= esc($t['attendee_name']) ?></td>
                                    <td><span class="badge-soft <?= status_badge_class($t['status']) ?>"><?= status_label_id($t['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="tk-card p-4 mb-4">
            <h6 class="fw-bold mb-3">Data Pemesan</h6>
            <dl class="row small mb-0">
                <dt class="col-5 text-muted fw-normal mb-2">Nama</dt><dd class="col-7 fw-semibold mb-2"><?= esc($booking['customer_name']) ?></dd>
                <dt class="col-5 text-muted fw-normal mb-2">Email</dt><dd class="col-7 mb-2"><?= esc($booking['customer_email']) ?></dd>
                <dt class="col-5 text-muted fw-normal mb-2">Telepon</dt><dd class="col-7 mb-2 tabular-nums"><?= esc($booking['customer_phone'] ?: '-') ?></dd>
                <dt class="col-5 text-muted fw-normal mb-2">Waktu Booking</dt><dd class="col-7 mb-2 tabular-nums"><?= format_datetime_id($booking['booking_date']) ?></dd>
                <dt class="col-5 text-muted fw-normal mb-0">Batas Bayar</dt><dd class="col-7 mb-0 tabular-nums"><?= format_datetime_id($booking['expired_at']) ?></dd>
            </dl>
        </div>

        <div class="tk-card p-4">
            <h6 class="fw-bold mb-3">Riwayat &amp; Verifikasi Pembayaran</h6>
            <?php if (empty($payments)): ?>
                <div class="small text-muted">Belum ada percobaan pembayaran.</div>
            <?php else: ?>
                <div class="d-grid gap-3">
                    <?php foreach ($payments as $p): ?>
                        <div class="p-3 rounded-3 border small" style="background: var(--tk-surface-subtle);">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="font-mono-tk fw-bold"><?= esc($p['payment_reference']) ?></span>
                                <span class="badge-soft <?= status_badge_class($p['payment_status']) ?>"><?= status_label_id($p['payment_status']) ?></span>
                            </div>
                            <div class="text-muted mb-1 tabular-nums"><?= payment_method_label($p['payment_method']) ?> (<?= esc($p['payment_channel']) ?>) &bull; <strong class="text-dark"><?= format_rupiah($p['amount']) ?></strong></div>
                            <?php if (! empty($p['proof_file'])): ?>
                                <div class="mb-2">
                                    <a href="<?= base_url('uploads/payments/' . $p['proof_file']) ?>" target="_blank" class="btn btn-sm btn-tk-outline py-0 px-2" style="font-size:0.75rem;">
                                        <i data-lucide="paperclip" class="lucide-sm me-1"></i>Lihat Bukti Transfer
                                    </a>
                                </div>
                            <?php endif; ?>
                            <?php if ($p['payment_status'] === 'pending' && $booking['status'] === 'pending'): ?>
                                <div class="d-flex gap-2 mt-2 pt-2 border-top">
                                    <form action="<?= site_url($portalPrefix . '/payments/' . $p['id'] . '/verify') ?>" method="POST" class="m-0">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="decision" value="paid">
                                        <button type="submit" class="btn btn-success btn-sm py-1 px-3">Approve (Paid)</button>
                                    </form>
                                    <form action="<?= site_url($portalPrefix . '/payments/' . $p['id'] . '/verify') ?>" method="POST" class="m-0">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="decision" value="failed">
                                        <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-3">Reject</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
