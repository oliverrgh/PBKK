<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="tk-stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="tk-stat-icon tk-stat-icon-primary"><i data-lucide="calendar-check-2" class="lucide-lg"></i></span>
            </div>
            <div class="tk-kpi-value"><?= count($assignedEvents) ?></div>
            <div class="small text-muted mt-1">Acara Ditugaskan</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="tk-stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="tk-stat-icon tk-stat-icon-teal"><i data-lucide="ticket" class="lucide-lg"></i></span>
            </div>
            <div class="tk-kpi-value"><?= number_format((int) $totalTickets, 0, ',', '.') ?></div>
            <div class="small text-muted mt-1">Total E-Ticket Terbit</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="tk-stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="tk-stat-icon tk-stat-icon-success"><i data-lucide="check-circle-2" class="lucide-lg"></i></span>
                <span class="badge-soft badge-soft-success tabular-nums"><?= $totalTickets > 0 ? round(($checkedInTotal / $totalTickets) * 100, 1) : 0 ?>% hadir</span>
            </div>
            <div class="tk-kpi-value"><?= number_format((int) $checkedInTotal, 0, ',', '.') ?></div>
            <div class="small text-muted mt-1">Sudah Check-in</div>
        </div>
    </div>
</div>

<div class="tk-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-bold mb-0">Daftar Acara yang Ditugaskan</h6>
        <a href="<?= site_url('officer/checkin') ?>" class="btn btn-tk-accent btn-sm px-3 py-2 d-inline-flex align-items-center gap-2">
            <i data-lucide="scan-line" class="lucide-sm"></i><span>Buka Pemindai QR</span>
        </a>
    </div>

    <?php if (empty($assignedEvents)): ?>
        <div class="text-center text-muted small py-4">Belum ada acara yang ditugaskan kepada akun Anda.</div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($assignedEvents as $ev): ?>
                <?php
                $tot = max(1, (int) $ev['total_tickets']);
                $pct = min(100, (int) round(((int) $ev['checked_in_tickets'] / $tot) * 100));
                ?>
                <div class="col-md-6">
                    <div class="p-3 p-lg-4 rounded-4 border h-100 d-flex flex-column justify-content-between" style="background: var(--tk-surface-subtle);">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge-soft <?= category_badge_class($ev['category_name']) ?>"><?= esc($ev['category_name']) ?></span>
                                <span class="small text-muted tabular-nums"><?= format_date_id($ev['event_date']) ?></span>
                            </div>
                            <h6 class="fw-bold mb-1"><?= esc($ev['event_name']) ?></h6>
                            <div class="small text-muted mb-3 d-flex align-items-center gap-1">
                                <i data-lucide="map-pin" class="lucide-sm"></i><span><?= esc($ev['venue']) ?>, <?= esc($ev['city']) ?></span>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Kehadiran</span>
                                <strong class="tabular-nums"><?= (int) $ev['checked_in_tickets'] ?> / <?= (int) $ev['total_tickets'] ?></strong>
                            </div>
                            <div class="progress rounded-pill mb-3" style="height:7px; background:#E2E8F0;">
                                <div class="progress-bar rounded-pill" style="width:<?= $pct ?>%; background: var(--tk-success);"></div>
                            </div>
                            <a href="<?= site_url('officer/checkin?event_id=' . $ev['id']) ?>" class="btn btn-tk-primary btn-sm w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="scan-line" class="lucide-sm"></i><span>Mulai Scan Check-in Acara Ini</span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="tk-card p-4">
    <h6 class="fw-bold mb-3">Riwayat Scan Terakhir</h6>
    <div class="table-responsive">
        <table class="table tk-table mb-0">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Kode Tiket</th>
                    <th>Peserta</th>
                    <th>Acara</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentCheckIns)): ?>
                    <tr><td colspan="5" class="text-center text-muted small py-3">Belum ada riwayat validasi.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentCheckIns as $ci): ?>
                        <tr>
                            <td class="small text-nowrap tabular-nums text-muted"><?= format_datetime_id($ci['checkin_time']) ?></td>
                            <td class="font-mono-tk small fw-semibold text-primary"><?= esc($ci['ticket_code'] ?: '-') ?></td>
                            <td class="small fw-medium"><?= esc($ci['attendee_name'] ?: '-') ?></td>
                            <td class="small"><?= esc($ci['event_name']) ?></td>
                            <td><span class="badge-soft <?= status_badge_class($ci['status']) ?>"><?= status_label_id($ci['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
