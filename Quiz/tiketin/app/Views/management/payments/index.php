<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Data &amp; Verifikasi Pembayaran</h5>
        <p class="small text-muted mb-0">Verifikasi bukti transfer manual maupun pantau transaksi Payment Gateway secara real-time.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach (['' => 'Semua', 'pending' => 'Pending', 'paid' => 'Lunas', 'failed' => 'Gagal', 'expired' => 'Expired', 'refunded' => 'Refund'] as $st => $lbl): ?>
            <a href="<?= site_url($portalPrefix . '/payments' . ($st !== '' ? '?status=' . $st : '')) ?>"
               class="btn btn-sm rounded-pill px-3 <?= $statusFilter === $st ? 'btn-tk-primary' : 'btn-tk-outline' ?>">
                <?= $lbl ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="tk-card p-4">
    <div class="table-responsive">
        <table class="table tk-table js-datatable w-100">
            <thead>
                <tr>
                    <th>Ref. Pembayaran</th>
                    <th>Booking &amp; Acara</th>
                    <th>Metode</th>
                    <th class="text-end">Nominal</th>
                    <th>Status</th>
                    <th class="text-end">Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                    <tr>
                        <td>
                            <div class="font-mono-tk fw-bold small"><?= esc($p['payment_reference']) ?></div>
                            <div class="text-muted tabular-nums" style="font-size:0.74rem;"><?= format_datetime_id($p['created_at']) ?></div>
                        </td>
                        <td class="small">
                            <a href="<?= site_url($portalPrefix . '/bookings/' . $p['booking_code']) ?>" class="fw-semibold text-decoration-none font-mono-tk text-primary"><?= esc($p['booking_code']) ?></a>
                            <div class="text-muted" style="font-size:0.74rem;"><?= esc($p['customer_name']) ?> &bull; <?= esc($p['event_name']) ?></div>
                        </td>
                        <td class="small">
                            <div class="fw-medium"><?= payment_method_label($p['payment_method']) ?></div>
                            <div class="text-muted" style="font-size:0.74rem;"><?= esc($p['payment_channel']) ?></div>
                        </td>
                        <td class="text-end fw-bold small text-nowrap tabular-nums"><?= format_rupiah($p['amount']) ?></td>
                        <td>
                            <span class="badge-soft <?= status_badge_class($p['payment_status']) ?>"><?= status_label_id($p['payment_status']) ?></span>
                            <?php if (! empty($p['proof_file'])): ?>
                                <div class="mt-1">
                                    <a href="<?= base_url('uploads/payments/' . $p['proof_file']) ?>" target="_blank" class="small text-decoration-none text-primary d-inline-flex align-items-center gap-1">
                                        <i data-lucide="paperclip" class="lucide-sm"></i><span>Bukti</span>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <?php if ($p['payment_status'] === 'pending' && $p['booking_status'] === 'pending'): ?>
                                <form action="<?= site_url($portalPrefix . '/payments/' . $p['id'] . '/verify') ?>" method="POST" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="decision" value="paid">
                                    <button type="submit" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1" title="Approve Paid">
                                        <i data-lucide="check" class="lucide-sm"></i><span>Approve</span>
                                    </button>
                                </form>
                                <form action="<?= site_url($portalPrefix . '/payments/' . $p['id'] . '/verify') ?>" method="POST" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="decision" value="failed">
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Tolak"><i data-lucide="x" class="lucide-sm"></i></button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted small"><?= $p['verifier_name'] ? esc($p['verifier_name']) : ($p['paid_at'] ? 'Auto Webhook' : '-') ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
