<?php $pageHeading = 'Kelola Booking'; ?>
<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-cream mb-1">Daftar Reservasi Studio</h4>
        <p class="text-muted-ss small mb-0">Verifikasi bukti pembayaran dan perbarui status booking pelanggan.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('admin/bookings') ?>" class="ss-pill <?= $selectedStatus === null ? 'active' : '' ?>">
            Semua (<?= (int) ($stats['total_bookings'] ?? 0) ?>)
        </a>
        <?php foreach ($statuses as $st): ?>
            <?php $countKey = $st . '_bookings'; ?>
            <a href="<?= base_url('admin/bookings?status=' . urlencode($st)) ?>"
               class="ss-pill <?= $selectedStatus === $st ? 'active' : '' ?>">
                <?= esc(ucfirst($st)) ?> (<?= (int) ($stats[$countKey] ?? 0) ?>)
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="ss-card">
    <div class="table-responsive">
        <table class="table ss-table table-hover align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Studio &amp; Jadwal</th>
                    <th>Total</th>
                    <th>Bukti Bayar</th>
                    <th>Status</th>
                    <th>Ubah Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted-ss py-4">Tidak ada booking untuk filter ini.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td class="ss-mono small text-amber fw-semibold"><?= esc($b['booking_code']) ?></td>
                            <td>
                                <div class="fw-semibold text-cream"><?= esc($b['customer_name']) ?></div>
                                <small class="text-muted-ss d-block"><?= esc($b['customer_email']) ?></small>
                                <?php if (! empty($b['customer_phone'])): ?>
                                    <small class="text-muted-ss"><?= esc($b['customer_phone']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-cream"><?= esc($b['studio_name']) ?></div>
                                <div class="small text-muted-ss">
                                    <?= esc(date('d M Y', strtotime($b['booking_date']))) ?> &middot;
                                    <span class="ss-mono text-cream">
                                        <?= esc(substr($b['start_time'], 0, 5)) ?>&ndash;<?= esc(substr($b['end_time'], 0, 5)) ?>
                                    </span>
                                    (<?= (int) $b['duration'] ?> jam)
                                </div>
                                <?php if (! empty($b['notes'])): ?>
                                    <small class="text-muted-ss d-block mt-1">
                                        <i class="bi bi-chat-left-text me-1"></i><?= esc($b['notes']) ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                            <td class="ss-mono fw-semibold text-amber">
                                Rp <?= number_format((int) $b['total_price'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <?php if (! empty($b['payment_proof'])): ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-amber"
                                            data-bs-toggle="modal"
                                            data-bs-target="#adminProofModal<?= (int) $b['id'] ?>">
                                        <i class="bi bi-eye me-1"></i>Lihat
                                    </button>
                                <?php else: ?>
                                    <span class="small text-muted-ss">Belum diunggah</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill badge-booking-<?= esc($b['status']) ?>">
                                    <?= esc(ucfirst($b['status'])) ?>
                                </span>
                            </td>
                            <td style="min-width: 190px;">
                                <form action="<?= base_url('admin/bookings/status/' . $b['id']) ?>" method="post" class="d-flex gap-1">
                                    <?= csrf_field() ?>
                                    <select name="status" class="form-select form-select-sm">
                                        <?php foreach ($statuses as $st): ?>
                                            <option value="<?= esc($st) ?>" <?= $b['status'] === $st ? 'selected' : '' ?>>
                                                <?= esc(ucfirst($st)) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-amber">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php foreach ($bookings as $b): ?>
    <?php if (! empty($b['payment_proof'])): ?>
        <div class="modal fade" id="adminProofModal<?= (int) $b['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title fw-bold">
                            Bukti Pembayaran &mdash; <?= esc($b['booking_code']) ?>
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="<?= base_url('uploads/payments/' . $b['payment_proof']) ?>"
                             alt="Bukti Pembayaran"
                             class="img-fluid rounded-3 mb-3">
                        <div class="small text-muted-ss">
                            Pelanggan: <strong class="text-cream"><?= esc($b['customer_name']) ?></strong> &middot;
                            Total: <strong class="text-amber ss-mono">Rp <?= number_format((int) $b['total_price'], 0, ',', '.') ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>
<?= $this->endSection() ?>
