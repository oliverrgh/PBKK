<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold text-cream mb-1">Booking Saya</h2>
                <p class="text-muted-ss mb-0">Pantau status reservasi, unggah bukti transfer, atau batalkan jadwal pending.</p>
            </div>
            <a href="<?= base_url('/') ?>#daftar-studio" class="btn btn-amber">
                <i class="bi bi-plus-circle me-1"></i>Booking Studio Baru
            </a>
        </div>

        <?php if (empty($bookings)): ?>
            <div class="ss-card p-5 text-center">
                <i class="bi bi-calendar2-music text-amber fs-1 mb-3 d-block"></i>
                <h5 class="text-cream">Anda belum memiliki reservasi studio</h5>
                <p class="text-muted-ss mb-4">Pilih studio musik favorit Anda dan jadwalkan sesi latihan atau rekaman sekarang.</p>
                <a href="<?= base_url('/') ?>#daftar-studio" class="btn btn-amber px-4">Jelajahi Studio</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($bookings as $booking): ?>
                    <?php
                    $statusClass = 'badge-booking-' . $booking['status'];
                    $statusLabel = match ($booking['status']) {
                        'pending'   => 'Menunggu Konfirmasi',
                        'confirmed' => 'Terkonfirmasi',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default     => ucfirst($booking['status']),
                    };
                    ?>
                    <div class="col-12">
                        <div class="ss-card p-4">
                            <div class="row g-3 align-items-center">
                                <div class="col-lg-5">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="ss-mono small text-amber fw-bold"><?= esc($booking['booking_code']) ?></span>
                                        <span class="badge rounded-pill <?= esc($statusClass) ?>"><?= esc($statusLabel) ?></span>
                                    </div>
                                    <h5 class="fw-bold text-cream mb-1"><?= esc($booking['studio_name']) ?></h5>
                                    <div class="small text-muted-ss">
                                        <span class="badge-room me-2"><?= esc($booking['room_type']) ?></span>
                                        <i class="bi bi-calendar3 text-amber me-1"></i><?= esc(date('d M Y', strtotime($booking['booking_date']))) ?>
                                        &middot;
                                        <span class="ss-mono text-cream">
                                            <?= esc(substr($booking['start_time'], 0, 5)) ?>&ndash;<?= esc(substr($booking['end_time'], 0, 5)) ?> WIB
                                        </span>
                                        (<?= (int) $booking['duration'] ?> jam)
                                    </div>
                                    <?php if (! empty($booking['notes'])): ?>
                                        <div class="small text-muted-ss mt-2">
                                            <i class="bi bi-chat-left-text me-1"></i><?= esc($booking['notes']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="col-lg-3">
                                    <div class="small text-muted-ss">Total Pembayaran</div>
                                    <div class="fs-5 fw-bold text-amber ss-mono">
                                        Rp <?= number_format((int) $booking['total_price'], 0, ',', '.') ?>
                                    </div>
                                    <div class="mt-2">
                                        <?php if (! empty($booking['payment_proof'])): ?>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-amber"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#proofModal<?= (int) $booking['id'] ?>">
                                                <i class="bi bi-image me-1"></i>Lihat Bukti Bayar
                                            </button>
                                        <?php else: ?>
                                            <span class="small text-muted-ss">
                                                <i class="bi bi-exclamation-circle me-1"></i>Belum ada bukti bayar
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <?php if ($booking['status'] !== 'cancelled'): ?>
                                        <form action="<?= base_url('my-bookings/upload/' . $booking['id']) ?>" method="post" enctype="multipart/form-data" class="mb-2">
                                            <?= csrf_field() ?>
                                            <div class="input-group input-group-sm">
                                                <input type="file" name="payment_proof" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
                                                <button type="submit" class="btn btn-amber">
                                                    <i class="bi bi-upload me-1"></i><?= ! empty($booking['payment_proof']) ? 'Ganti' : 'Unggah' ?>
                                                </button>
                                            </div>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($booking['status'] === 'pending'): ?>
                                        <form action="<?= base_url('my-bookings/cancel/' . $booking['id']) ?>" method="post"
                                              onsubmit="return confirm('Yakin ingin membatalkan booking <?= esc($booking['booking_code'], 'js') ?>?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                                <i class="bi bi-x-circle me-1"></i>Batalkan Booking
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (! empty($booking['payment_proof'])): ?>
                        <div class="modal fade" id="proofModal<?= (int) $booking['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold">Bukti Pembayaran &mdash; <?= esc($booking['booking_code']) ?></h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="<?= base_url('uploads/payments/' . $booking['payment_proof']) ?>"
                                             alt="Bukti Pembayaran"
                                             class="img-fluid rounded-3">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
