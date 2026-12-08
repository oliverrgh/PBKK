<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="tk-auth-hero p-4 p-lg-5 mb-4">
            <div class="row align-items-center gy-3 position-relative">
                <div class="col-lg-8">
                    <div class="tk-kicker mb-2">
                        <i data-lucide="user-check" class="lucide-sm" style="color:#FDBA74;"></i>
                        <span>Dashboard Customer</span>
                    </div>
                    <h3 class="fw-bold mb-1">Halo, <?= esc(session()->get('name')) ?></h3>
                    <p class="small mb-0" style="color:rgba(255,255,255,0.82);">Kelola pemesanan tiket, pantau status pembayaran, dan akses E-Ticket ber-QR Code Anda.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="<?= site_url('events') ?>" class="btn btn-tk-accent px-4 py-2 d-inline-flex align-items-center gap-2">
                        <i data-lucide="search" class="lucide-sm"></i><span>Cari Acara Baru</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="tk-stat-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="tk-stat-icon tk-stat-icon-primary"><i data-lucide="receipt" class="lucide-lg"></i></span>
                        <?php if ((int) $stats['pending_count'] > 0): ?>
                            <span class="badge-soft badge-soft-warning tabular-nums"><?= (int) $stats['pending_count'] ?> pending</span>
                        <?php endif; ?>
                    </div>
                    <div class="tk-kpi-value"><?= (int) $stats['total_bookings'] ?></div>
                    <div class="small text-muted mt-1">Total Pemesanan</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="tk-stat-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="tk-stat-icon tk-stat-icon-success"><i data-lucide="qr-code" class="lucide-lg"></i></span>
                    </div>
                    <div class="tk-kpi-value"><?= (int) $stats['active_tickets'] ?></div>
                    <div class="small text-muted mt-1 tabular-nums">E-Ticket Aktif (dari <?= (int) $stats['total_tickets'] ?>)</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="tk-stat-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="tk-stat-icon tk-stat-icon-teal"><i data-lucide="badge-check" class="lucide-lg"></i></span>
                    </div>
                    <div class="tk-kpi-value"><?= (int) $stats['paid_bookings'] ?></div>
                    <div class="small text-muted mt-1">Transaksi Lunas</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="tk-stat-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="tk-stat-icon tk-stat-icon-accent"><i data-lucide="wallet" class="lucide-lg"></i></span>
                    </div>
                    <div class="tk-kpi-value-currency text-nowrap"><?= format_rupiah($stats['total_spent']) ?></div>
                    <div class="small text-muted mt-1">Total Belanja Lunas</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="tk-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Riwayat Pemesanan Terbaru</h6>
                        <a href="<?= site_url('customer/bookings') ?>" class="small text-decoration-none fw-semibold text-primary">Lihat Semua &rarr;</a>
                    </div>
                    <?php if (empty($bookings)): ?>
                        <div class="text-center py-4 text-muted small">Belum ada transaksi pemesanan.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table tk-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Kode Booking</th>
                                        <th>Acara</th>
                                        <th class="text-end">Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($bookings as $b): ?>
                                        <tr>
                                            <td>
                                                <a href="<?= site_url('customer/bookings/' . $b['booking_code']) ?>" class="fw-semibold font-mono-tk text-decoration-none text-primary">
                                                    <?= esc($b['booking_code']) ?>
                                                </a>
                                                <div class="text-muted tabular-nums" style="font-size:0.75rem;"><?= format_date_id($b['booking_date']) ?></div>
                                            </td>
                                            <td>
                                                <div class="fw-medium text-truncate" style="max-width:210px;"><?= esc($b['event_name']) ?></div>
                                                <div class="text-muted tabular-nums" style="font-size:0.75rem;"><?= (int) $b['total_tickets'] ?> tiket</div>
                                            </td>
                                            <td class="text-end fw-semibold tk-price text-nowrap"><?= format_rupiah($b['total_amount']) ?></td>
                                            <td><span class="badge-soft <?= status_badge_class($b['status']) ?>"><?= status_label_id($b['status']) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="tk-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">E-Ticket Aktif Anda</h6>
                        <a href="<?= site_url('customer/tickets') ?>" class="small text-decoration-none fw-semibold text-primary">Semua E-Ticket &rarr;</a>
                    </div>
                    <?php if (empty($activeTickets)): ?>
                        <div class="text-center py-4 text-muted small">Belum ada E-Ticket aktif.</div>
                    <?php else: ?>
                        <div class="d-grid gap-3">
                            <?php foreach ($activeTickets as $t): ?>
                                <div class="p-3 rounded-3 border d-flex justify-content-between align-items-center gap-2" style="background:var(--tk-bg-customer);">
                                    <div class="min-w-0">
                                        <span class="badge-soft badge-soft-success mb-1" style="font-size:0.7rem;"><?= esc($t['ticket_name_snapshot']) ?></span>
                                        <div class="fw-bold small text-truncate"><?= esc($t['event_name']) ?></div>
                                        <div class="text-muted" style="font-size:0.74rem;">
                                            <span class="tabular-nums"><?= format_date_id($t['event_date']) ?></span> &bull;
                                            <span class="font-mono-tk"><?= esc($t['ticket_code']) ?></span>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1 flex-shrink-0">
                                        <a href="<?= site_url('customer/tickets/' . $t['ticket_code']) ?>" class="btn btn-sm btn-tk-primary" title="Lihat QR">
                                            <i data-lucide="qr-code" class="lucide-sm"></i>
                                        </a>
                                        <a href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn btn-sm btn-tk-outline" title="Unduh PDF">
                                            <i data-lucide="file-down" class="lucide-sm"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
