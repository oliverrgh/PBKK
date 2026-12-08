<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<?php
$stamp    = ticket_stamp_meta($ticket['status']);
$catClass = category_badge_class($ticket['category_name']);
?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
            <a href="<?= site_url('customer/tickets') ?>" class="small text-decoration-none text-primary fw-medium d-inline-flex align-items-center gap-1">
                <i data-lucide="arrow-left" class="lucide-sm"></i><span>Kembali ke Daftar E-Ticket</span>
            </a>
            <div class="d-flex gap-2">
                <button type="button" onclick="window.print()" class="btn btn-tk-outline btn-sm px-3 d-inline-flex align-items-center gap-1">
                    <i data-lucide="printer" class="lucide-sm"></i><span>Cetak</span>
                </button>
                <a href="<?= site_url('customer/tickets/' . $ticket['ticket_code'] . '/pdf') ?>" class="btn btn-tk-primary btn-sm px-3 d-inline-flex align-items-center gap-1">
                    <i data-lucide="file-down" class="lucide-sm"></i><span>Unduh PDF</span>
                </a>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="tk-ticket-stub tk-ticket-has-banner">
                    <div class="ticket-accent-bar"></div>
                    <div class="tk-ticket-banner p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <span class="small fw-bold text-uppercase" style="color:#FDBA74; font-size:0.72rem; letter-spacing:0.1em;">TIKETIN &bull; OFFICIAL E-TICKET</span>
                                    <span class="badge-soft <?= $catClass ?>"><?= esc($ticket['category_name']) ?></span>
                                </div>
                                <h3 class="fw-bold text-white mb-1"><?= esc($ticket['event_name']) ?></h3>
                                <div class="small" style="color: rgba(255, 255, 255, 0.82);">Diselenggarakan oleh <?= esc($ticket['organizer_name']) ?></div>
                            </div>
                            <span class="badge-soft px-3 py-2 fw-bold" style="background: var(--tk-accent); color: #FFFFFF; font-size:0.82rem;">
                                <?= esc($ticket['ticket_name_snapshot']) ?>
                            </span>
                        </div>
                    </div>

                    <div class="row g-0">
                        <div class="col-md-7 p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                <div>
                                    <div class="text-muted small">Status Tiket</div>
                                    <div class="small fw-medium text-dark"><?= status_label_id($ticket['status']) ?></div>
                                </div>
                                <span class="tk-stamp <?= esc($stamp['class']) ?> fs-6 px-3 py-1">
                                    <i data-lucide="<?= $ticket['status'] === 'valid' ? 'check-circle-2' : ($ticket['status'] === 'used' ? 'check-check' : 'x-circle') ?>" class="lucide-md"></i>
                                    <?= esc($stamp['label']) ?>
                                </span>
                            </div>

                            <div class="row g-3 small mb-4">
                                <div class="col-6">
                                    <div class="text-muted">Nama Peserta</div>
                                    <div class="fw-bold text-dark fs-6"><?= esc($ticket['attendee_name']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Harga Tiket</div>
                                    <div class="fw-bold text-primary fs-6 tk-price"><?= format_rupiah($ticket['unit_price']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Tanggal &amp; Waktu</div>
                                    <div class="fw-semibold tabular-nums"><?= format_date_id($ticket['event_date'], true) ?></div>
                                    <div class="text-muted tabular-nums"><?= format_time_wib($ticket['start_time']) ?> – <?= format_time_wib($ticket['end_time']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Lokasi Venue</div>
                                    <div class="fw-semibold"><?= esc($ticket['venue']) ?></div>
                                    <div class="text-muted"><?= esc($ticket['address'] ?: $ticket['city']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Kode Tiket</div>
                                    <div class="fw-bold font-mono-tk text-primary"><?= esc($ticket['ticket_code']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Kode Booking</div>
                                    <div class="fw-semibold font-mono-tk"><?= esc($ticket['booking_code']) ?></div>
                                </div>
                                <div class="col-12">
                                    <div class="text-muted">Diterbitkan Pada</div>
                                    <div class="fw-semibold tabular-nums"><?= format_datetime_id($ticket['issued_at']) ?></div>
                                </div>
                            </div>

                            <div class="p-3 rounded-3 border small text-muted" style="background: var(--tk-bg-customer);">
                                <strong class="text-dark d-block mb-1">Ketentuan Check-in:</strong>
                                1. Satu E-Ticket berlaku untuk satu peserta dan satu kali validasi masuk.<br>
                                2. Jangan bagikan QR Code atau kode tiket Anda kepada pihak lain.<br>
                                3. Tunjukkan E-Ticket ini (digital atau cetak PDF) kepada Ticket Officer di pintu masuk.
                            </div>
                        </div>

                        <div class="col-md-5 tk-ticket-qr-pane p-4 d-flex flex-column align-items-center justify-content-center text-center">
                            <div class="fw-bold text-primary small text-uppercase mb-2" style="letter-spacing:0.08em;">Kode Validasi QR</div>
                            <div class="tk-qr-box mb-3">
                                <img src="<?= $qrDataUri ?>" alt="QR Code" style="width:190px;height:190px;">
                            </div>
                            <div class="font-mono-tk fw-bold text-dark mb-1"><?= esc($ticket['ticket_code']) ?></div>
                            <div class="font-mono-tk text-muted text-break px-2" style="font-size:0.68rem;"><?= esc($ticket['qr_token']) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
