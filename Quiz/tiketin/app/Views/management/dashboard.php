<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<?php
$catColors = array_map(
    static fn(array $c): string => category_chart_color($c['category_name'] ?? ''),
    $stats['category_sales'] ?? []
);
?>

<!-- KPI Summary Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="tk-stat-card">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <span class="tk-stat-icon tk-stat-icon-primary"><i data-lucide="banknote" class="lucide-lg"></i></span>
                <span class="badge-soft badge-soft-success tabular-nums"><?= (int) $stats['paid_bookings'] ?> lunas</span>
            </div>
            <div class="tk-kpi-value-currency text-nowrap"><?= format_rupiah($stats['total_revenue']) ?></div>
            <div class="small text-muted mt-1">Total Pendapatan &bull; <span class="tabular-nums"><?= (int) $stats['pending_bookings'] ?></span> pending</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="tk-stat-card">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <span class="tk-stat-icon tk-stat-icon-teal"><i data-lucide="ticket" class="lucide-lg"></i></span>
                <span class="badge-soft badge-soft-primary tabular-nums">Sisa <?= number_format((int) $stats['total_available'], 0, ',', '.') ?></span>
            </div>
            <div class="tk-kpi-value"><?= number_format((int) $stats['total_sold'], 0, ',', '.') ?></div>
            <div class="small text-muted mt-1 tabular-nums">Tiket Terjual dari <?= number_format((int) $stats['total_quota'], 0, ',', '.') ?> kuota</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="tk-stat-card">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <span class="tk-stat-icon tk-stat-icon-accent"><i data-lucide="calendar-days" class="lucide-lg"></i></span>
                <span class="badge-soft badge-soft-warning tabular-nums"><?= (int) $stats['published_events'] ?> publik</span>
            </div>
            <div class="tk-kpi-value"><?= (int) $stats['total_events'] ?></div>
            <div class="small text-muted mt-1"><?= $isOrganizer ? 'Acara Dikelola' : 'Total Acara' ?><?= ! $isOrganizer ? ' &bull; ' . (int) $stats['total_users'] . ' user' : '' ?></div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="tk-stat-card">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <span class="tk-stat-icon tk-stat-icon-success"><i data-lucide="scan-line" class="lucide-lg"></i></span>
                <span class="badge-soft badge-soft-success tabular-nums"><?= (int) $stats['checked_in_count'] ?> hadir</span>
            </div>
            <div class="tk-kpi-value"><?= number_format((float) $stats['attendance_rate'], 1) ?>%</div>
            <div class="small text-muted mt-1 tabular-nums">Tingkat Kehadiran (<?= (int) $stats['checked_in_count'] ?> / <?= (int) $stats['issued_tickets'] ?> E-Ticket)</div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="tk-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-0">Grafik Pendapatan Harian (7 Hari Terakhir)</h6>
                    <div class="text-muted small">Transaksi lunas (IDR)</div>
                </div>
                <a href="<?= site_url($portalPrefix . '/reports') ?>" class="btn btn-tk-outline btn-sm d-inline-flex align-items-center gap-1">
                    <i data-lucide="bar-chart-3" class="lucide-sm"></i><span>Laporan</span>
                </a>
            </div>
            <div style="height: 270px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="tk-card p-4 h-100">
            <h6 class="fw-bold mb-1">Distribusi per Kategori Acara</h6>
            <div class="text-muted small mb-3">5 kategori acara utama</div>
            <div style="height: 230px;" class="d-flex align-items-center justify-content-center">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tables Row -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="tk-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Transaksi Pemesanan Terbaru</h6>
                <a href="<?= site_url($portalPrefix . '/bookings') ?>" class="small text-decoration-none fw-semibold text-primary">Semua Booking &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table tk-table mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pemesan &amp; Acara</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stats['recent_bookings'])): ?>
                            <tr><td colspan="4" class="text-center text-muted small py-3">Belum ada transaksi.</td></tr>
                        <?php else: ?>
                            <?php foreach ($stats['recent_bookings'] as $b): ?>
                                <tr>
                                    <td>
                                        <a href="<?= site_url($portalPrefix . '/bookings/' . $b['booking_code']) ?>" class="fw-semibold text-decoration-none font-mono-tk small text-primary">
                                            <?= esc($b['booking_code']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold small"><?= esc($b['customer_name']) ?></div>
                                        <div class="text-muted text-truncate" style="font-size:0.76rem;max-width:210px;"><?= esc($b['event_name']) ?></div>
                                    </td>
                                    <td class="text-end fw-semibold small text-nowrap tabular-nums"><?= format_rupiah($b['total_amount']) ?></td>
                                    <td><span class="badge-soft <?= status_badge_class($b['status']) ?>"><?= status_label_id($b['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="tk-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Acara Terpopuler</h6>
                <a href="<?= site_url($portalPrefix . '/events') ?>" class="small text-decoration-none fw-semibold text-primary">Kelola &rarr;</a>
            </div>
            <div class="d-grid gap-3">
                <?php foreach ($stats['popular_events'] as $pe): ?>
                    <?php
                    $q   = max(1, (int) $pe['total_quota']);
                    $pct = min(100, (int) round(((int) $pe['total_sold'] / $q) * 100));
                    ?>
                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold text-truncate pe-2"><?= esc($pe['event_name']) ?></span>
                            <span class="fw-bold text-nowrap tabular-nums text-primary"><?= (int) $pe['total_sold'] ?>/<?= (int) $pe['total_quota'] ?></span>
                        </div>
                        <div class="progress rounded-pill" style="height:7px; background:#E2E8F0;">
                            <div class="progress-bar rounded-pill" style="width:<?= $pct ?>%; background:var(--tk-primary);"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="tk-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Rekap Check-in Terbaru</h6>
                <a href="<?= site_url($portalPrefix . '/checkin') ?>" class="small text-decoration-none fw-semibold text-primary">Scanner &rarr;</a>
            </div>
            <?php if (empty($recentCheckIns)): ?>
                <div class="text-muted small text-center py-2">Belum ada riwayat check-in.</div>
            <?php else: ?>
                <div class="d-grid gap-2">
                    <?php foreach (array_slice($recentCheckIns, 0, 5) as $ci): ?>
                        <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded-3 border small" style="background:var(--tk-surface-subtle);">
                            <div class="min-w-0">
                                <div class="fw-semibold text-truncate"><?= esc($ci['attendee_name'] ?: ($ci['ticket_code'] ?: 'Tidak dikenal')) ?></div>
                                <div class="text-muted text-truncate tabular-nums" style="font-size:0.74rem;"><?= esc($ci['event_name']) ?> &bull; <?= format_datetime_id($ci['checkin_time']) ?></div>
                            </div>
                            <span class="badge-soft <?= status_badge_class($ci['status']) ?> ms-2"><?= $ci['status'] === 'success' ? 'Valid' : 'Ditolak' ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(() => {
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.color = '#64748B';

    const revCtx = document.getElementById('revenueChart');
    if (revCtx) {
        new Chart(revCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($stats['chart_labels']) ?>,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: <?= json_encode($stats['chart_revenue']) ?>,
                    backgroundColor: '#25388C',
                    hoverBackgroundColor: '#F97316',
                    borderRadius: 6,
                    maxBarThickness: 36
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#E2E8F0' },
                        ticks: { callback: v => 'Rp ' + Number(v).toLocaleString('id-ID') }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    const catCtx = document.getElementById('categoryChart');
    if (catCtx) {
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_column($stats['category_sales'], 'category_name')) ?>,
                datasets: [{
                    data: <?= json_encode(array_map('intval', array_column($stats['category_sales'], 'sold_tickets'))) ?>,
                    backgroundColor: <?= json_encode($catColors ?: ['#7C3AED', '#E11D48', '#0D9488', '#D97706', '#059669']) ?>,
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, pointStyle: 'circle', font: { size: 11 } } }
                }
            }
        });
    }
})();
</script>
<?= $this->endSection() ?>
