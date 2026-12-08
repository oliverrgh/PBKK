<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h3 class="fw-bold mb-1">E-Ticket Saya</h3>
                <p class="small text-muted mb-0">Tunjukkan QR Code atau unduh format PDF untuk validasi check-in di lokasi acara.</p>
            </div>
            <a href="<?= site_url('events') ?>" class="btn btn-tk-primary btn-sm px-3 py-2 d-inline-flex align-items-center gap-1">
                <i data-lucide="plus" class="lucide-sm"></i><span>Pesan Acara Lain</span>
            </a>
        </div>

        <?php if (empty($tickets)): ?>
            <div class="tk-card p-5 text-center">
                <div class="tk-stat-icon tk-stat-icon-primary mx-auto mb-3" style="width:56px;height:56px;">
                    <i data-lucide="ticket" class="lucide-lg"></i>
                </div>
                <h5 class="fw-bold">Belum Ada E-Ticket</h5>
                <p class="small text-muted mb-3">E-Ticket akan otomatis diterbitkan segera setelah pembayaran Anda terverifikasi.</p>
                <a href="<?= site_url('events') ?>" class="btn btn-tk-primary btn-sm px-4 py-2">Jelajahi Acara</a>
            </div>
        <?php else: ?>
            <div class="d-grid gap-4">
                <?php foreach ($tickets as $t): ?>
                    <?php
                    $stamp    = ticket_stamp_meta($t['status']);
                    $catClass = category_badge_class($t['category_name']);
                    ?>
                    <div class="tk-ticket-stub">
                        <div class="ticket-accent-bar"></div>
                        <div class="row g-0">
                            <div class="col-md-8 p-4 p-lg-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                    <div class="d-flex flex-wrap gap-2 align-items-center">
                                        <span class="badge-soft <?= $catClass ?>"><?= esc($t['category_name']) ?></span>
                                        <span class="badge-soft badge-soft-primary"><?= esc($t['ticket_name_snapshot']) ?></span>
                                    </div>
                                    <span class="tk-stamp <?= esc($stamp['class']) ?>">
                                        <i data-lucide="<?= $t['status'] === 'valid' ? 'check-circle-2' : ($t['status'] === 'used' ? 'check-check' : 'x-circle') ?>" class="lucide-sm"></i>
                                        <?= esc($stamp['label']) ?>
                                    </span>
                                </div>

                                <h4 class="fw-bold text-dark mb-3"><?= esc($t['event_name']) ?></h4>

                                <div class="row g-3 small mb-3">
                                    <div class="col-sm-6">
                                        <div class="text-muted">Peserta</div>
                                        <div class="fw-bold text-dark"><?= esc($t['attendee_name']) ?></div>
                                        <div class="text-muted" style="font-size:0.78rem;"><?= esc($t['attendee_email']) ?></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Jadwal Acara</div>
                                        <div class="fw-semibold text-dark tabular-nums"><?= format_date_id($t['event_date'], true) ?></div>
                                        <div class="text-muted tabular-nums" style="font-size:0.78rem;"><?= format_time_wib($t['start_time']) ?> – <?= format_time_wib($t['end_time']) ?></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Lokasi Venue</div>
                                        <div class="fw-semibold text-dark"><?= esc($t['venue']) ?></div>
                                        <div class="text-muted" style="font-size:0.78rem;"><?= esc($t['city']) ?></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Kode Tiket &amp; Booking</div>
                                        <div class="fw-bold font-mono-tk text-primary"><?= esc($t['ticket_code']) ?></div>
                                        <div class="text-muted font-mono-tk" style="font-size:0.76rem;">Ref: <?= esc($t['booking_code']) ?></div>
                                    </div>
                                </div>

                                <?php if (! empty($t['checked_in_at'])): ?>
                                    <div class="alert py-2 px-3 border-0 rounded-3 small mb-3" style="background: var(--tk-primary-soft); color: var(--tk-primary);">
                                        <i data-lucide="check-check" class="lucide-sm me-1"></i>Sudah check-in pada <strong class="tabular-nums"><?= format_datetime_id($t['checked_in_at']) ?></strong>
                                    </div>
                                <?php endif; ?>

                                <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                                    <a href="<?= site_url('customer/tickets/' . $t['ticket_code']) ?>" class="btn btn-tk-primary btn-sm px-3 d-inline-flex align-items-center gap-1">
                                        <i data-lucide="maximize-2" class="lucide-sm"></i><span>Buka Pass Lengkap</span>
                                    </a>
                                    <a href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn btn-tk-outline btn-sm px-3 d-inline-flex align-items-center gap-1">
                                        <i data-lucide="file-down" class="lucide-sm text-danger"></i><span>Unduh E-Ticket PDF</span>
                                    </a>
                                    <a href="<?= site_url('customer/bookings/' . $t['booking_code']) ?>" class="btn btn-link btn-sm text-decoration-none text-primary fw-medium">
                                        Detail Transaksi
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-4 tk-ticket-qr-pane p-4 d-flex flex-column align-items-center justify-content-center text-center">
                                <div class="small fw-bold text-uppercase text-primary mb-2" style="letter-spacing:0.08em;">Scan saat Check-in</div>
                                <div class="tk-qr-box mb-2">
                                    <img src="<?= $t['qr_data_uri'] ?>" alt="QR <?= esc($t['ticket_code']) ?>">
                                </div>
                                <div class="font-mono-tk fw-bold small text-dark"><?= esc($t['ticket_code']) ?></div>
                                <div class="text-muted mt-1" style="font-size:0.72rem;">Berlaku untuk 1 peserta &bull; 1x check-in</div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
