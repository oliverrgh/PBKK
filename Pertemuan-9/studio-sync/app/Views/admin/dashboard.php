<?php $pageHeading = 'Dashboard Overview'; ?>
<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="ss-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="small text-muted-ss">Total Studio</div>
                    <div class="fs-3 fw-bold text-cream ss-mono"><?= (int) $totalStudios ?></div>
                </div>
                <div class="ss-kpi-icon"><i class="bi bi-speaker"></i></div>
            </div>
            <div class="small text-muted-ss">
                <span class="text-success fw-semibold"><?= (int) $availableStudios ?> tersedia</span> siap dibooking
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="ss-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="small text-muted-ss">Total Booking</div>
                    <div class="fs-3 fw-bold text-cream ss-mono"><?= (int) ($stats['total_bookings'] ?? 0) ?></div>
                </div>
                <div class="ss-kpi-icon"><i class="bi bi-calendar2-check"></i></div>
            </div>
            <div class="small text-muted-ss">
                <?= (int) ($stats['confirmed_bookings'] ?? 0) ?> terkonfirmasi &middot; <?= (int) ($stats['completed_bookings'] ?? 0) ?> selesai
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="ss-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="small text-muted-ss">Menunggu Konfirmasi</div>
                    <div class="fs-3 fw-bold text-amber ss-mono"><?= (int) ($stats['pending_bookings'] ?? 0) ?></div>
                </div>
                <div class="ss-kpi-icon"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <div class="small text-muted-ss">
                <a href="<?= base_url('admin/bookings?status=pending') ?>" class="text-amber text-decoration-none">
                    Tinjau booking pending <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="ss-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="small text-muted-ss">Total Pendapatan</div>
                    <div class="fs-4 fw-bold text-cream ss-mono">
                        Rp <?= number_format((int) ($stats['total_revenue'] ?? 0), 0, ',', '.') ?>
                    </div>
                </div>
                <div class="ss-kpi-icon"><i class="bi bi-cash-stack"></i></div>
            </div>
            <div class="small text-muted-ss">Dari booking confirmed &amp; completed</div>
        </div>
    </div>
</div>

<div class="ss-card">
    <div class="p-4 border-bottom border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold text-cream mb-0">Booking Terbaru</h5>
            <small class="text-muted-ss">Daftar reservasi terbaru yang masuk ke sistem</small>
        </div>
        <a href="<?= base_url('admin/bookings') ?>" class="btn btn-sm btn-outline-amber">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table ss-table table-hover align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Studio</th>
                    <th>Jadwal</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentBookings)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted-ss py-4">Belum ada data booking.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentBookings as $b): ?>
                        <tr>
                            <td class="ss-mono small text-amber fw-semibold"><?= esc($b['booking_code']) ?></td>
                            <td><?= esc($b['customer_name']) ?></td>
                            <td>
                                <div class="fw-semibold text-cream"><?= esc($b['studio_name']) ?></div>
                                <small class="text-muted-ss"><?= esc($b['room_type']) ?></small>
                            </td>
                            <td class="small">
                                <div><?= esc(date('d M Y', strtotime($b['booking_date']))) ?></div>
                                <span class="ss-mono text-muted-ss">
                                    <?= esc(substr($b['start_time'], 0, 5)) ?>&ndash;<?= esc(substr($b['end_time'], 0, 5)) ?>
                                </span>
                            </td>
                            <td class="ss-mono fw-semibold">
                                Rp <?= number_format((int) $b['total_price'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill badge-booking-<?= esc($b['status']) ?>">
                                    <?= esc(ucfirst($b['status'])) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
