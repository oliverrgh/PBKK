<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Riwayat Pemesanan</h3>
                <p class="small text-muted mb-0">Pantau status reservasi, selesaikan pembayaran, atau lihat E-Ticket Anda.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach (['' => 'Semua', 'pending' => 'Menunggu Bayar', 'paid' => 'Lunas', 'expired' => 'Kedaluwarsa', 'cancelled' => 'Dibatalkan'] as $st => $label): ?>
                    <a href="<?= site_url('customer/bookings' . ($st !== '' ? '?status=' . $st : '')) ?>"
                       class="btn btn-sm rounded-pill px-3 <?= $statusFilter === $st ? 'btn-tk-primary' : 'btn-tk-outline' ?>">
                        <?= esc($label) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (empty($bookings)): ?>
            <div class="tk-card p-5 text-center">
                <div class="tk-stat-icon tk-stat-icon-primary mx-auto mb-3" style="width:56px;height:56px;">
                    <i data-lucide="receipt" class="lucide-lg"></i>
                </div>
                <h5 class="fw-bold">Belum Ada Pemesanan</h5>
                <p class="small text-muted mb-3">Jelajahi acara menarik dan pesan tiket pertama Anda sekarang.</p>
                <a href="<?= site_url('events') ?>" class="btn btn-tk-primary btn-sm px-4 py-2">Jelajahi Acara</a>
            </div>
        <?php else: ?>
            <div class="d-grid gap-3">
                <?php foreach ($bookings as $b): ?>
                    <div class="tk-card p-3 p-md-4">
                        <div class="row align-items-center gy-3">
                            <div class="col-md-2">
                                <img src="<?= esc(poster_url($b['poster'])) ?>" alt="<?= esc($b['event_name']) ?>" class="rounded-3 w-100 object-fit-cover" style="aspect-ratio:16/10;">
                            </div>
                            <div class="col-md-5">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="fw-bold font-mono-tk text-primary small"><?= esc($b['booking_code']) ?></span>
                                    <span class="badge-soft <?= status_badge_class($b['status']) ?>"><?= status_label_id($b['status']) ?></span>
                                </div>
                                <h6 class="fw-bold mb-1"><?= esc($b['event_name']) ?></h6>
                                <div class="text-muted small d-flex flex-wrap align-items-center gap-3 tabular-nums">
                                    <span class="d-inline-flex align-items-center gap-1"><i data-lucide="calendar" class="lucide-sm"></i><?= format_date_id($b['event_date']) ?></span>
                                    <span class="d-inline-flex align-items-center gap-1"><i data-lucide="map-pin" class="lucide-sm"></i><?= esc($b['venue']) ?></span>
                                    <strong class="text-dark"><?= (int) $b['total_tickets'] ?> tiket</strong>
                                </div>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <div class="text-muted" style="font-size:0.75rem;">Total Pembayaran</div>
                                <div class="fw-bold fs-5 text-dark tk-price"><?= format_rupiah($b['total_amount']) ?></div>
                                <div class="text-muted tabular-nums" style="font-size:0.74rem;"><?= format_datetime_id($b['booking_date']) ?></div>
                            </div>
                            <div class="col-md-2 text-md-end">
                                <a href="<?= site_url('customer/bookings/' . $b['booking_code']) ?>" class="btn <?= $b['status'] === 'pending' ? 'btn-tk-accent' : 'btn-tk-outline' ?> btn-sm w-100 py-2">
                                    <?= $b['status'] === 'pending' ? 'Bayar Sekarang' : 'Lihat Detail' ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
