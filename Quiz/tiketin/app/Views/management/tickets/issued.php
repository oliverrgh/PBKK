<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Daftar E-Ticket Terbit &amp; Peserta</h5>
        <p class="small text-muted mb-0">Pantau seluruh tiket elektronik, kode QR unik, dan status check-in peserta.</p>
    </div>
</div>

<div class="tk-card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small fw-semibold mb-1">Filter Acara</label>
            <select name="event_id" class="form-select form-select-sm">
                <option value="">Semua Acara</option>
                <?php foreach ($events as $ev): ?>
                    <option value="<?= (int) $ev['id'] ?>" <?= (int) $eventFilter === (int) $ev['id'] ? 'selected' : '' ?>><?= esc($ev['event_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Status Tiket</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="valid" <?= $statusFilter === 'valid' ? 'selected' : '' ?>>Valid (Belum Check-in)</option>
                <option value="used" <?= $statusFilter === 'used' ? 'selected' : '' ?>>Sudah Digunakan</option>
                <option value="cancelled" <?= $statusFilter === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-tk-primary btn-sm px-4">Filter</button>
            <a href="<?= site_url($portalPrefix . '/tickets') ?>" class="btn btn-tk-outline btn-sm px-3">Reset</a>
        </div>
    </form>
</div>

<div class="tk-card p-4">
    <div class="table-responsive">
        <table class="table tk-table js-datatable w-100">
            <thead>
                <tr>
                    <th>Kode Tiket</th>
                    <th>Peserta</th>
                    <th>Acara &amp; Kategori</th>
                    <th>Status</th>
                    <th>Check-in</th>
                    <th class="text-end">Pass</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td>
                            <div class="font-mono-tk fw-bold small text-primary"><?= esc($t['ticket_code']) ?></div>
                            <div class="font-mono-tk text-muted" style="font-size:0.74rem;"><?= esc($t['booking_code']) ?></div>
                        </td>
                        <td class="small">
                            <div class="fw-semibold"><?= esc($t['attendee_name']) ?></div>
                            <div class="text-muted" style="font-size:0.75rem;"><?= esc($t['attendee_email']) ?></div>
                        </td>
                        <td class="small">
                            <div class="fw-medium mb-1"><?= esc($t['event_name']) ?></div>
                            <span class="badge-soft badge-soft-primary" style="font-size:0.68rem;"><?= esc($t['ticket_name_snapshot']) ?></span>
                        </td>
                        <td><span class="badge-soft <?= status_badge_class($t['status']) ?>"><?= status_label_id($t['status']) ?></span></td>
                        <td class="small text-muted tabular-nums"><?= ! empty($t['checked_in_at']) ? format_datetime_id($t['checked_in_at']) : '-' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= site_url('customer/tickets/' . $t['ticket_code']) ?>" target="_blank" class="btn btn-sm btn-tk-outline" title="Lihat Pass">
                                <i data-lucide="qr-code" class="lucide-sm"></i>
                            </a>
                            <a href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn btn-sm btn-outline-danger" title="Unduh PDF">
                                <i data-lucide="file-down" class="lucide-sm"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
