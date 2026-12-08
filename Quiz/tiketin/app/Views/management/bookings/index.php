<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Manajemen Transaksi Pemesanan</h5>
        <p class="small text-muted mb-0">Kelola seluruh booking tiket, status reservasi, pembatalan, dan refund.</p>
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
            <label class="form-label small fw-semibold mb-1">Status Booking</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <?php foreach (['pending' => 'Menunggu Bayar', 'paid' => 'Lunas', 'expired' => 'Kedaluwarsa', 'cancelled' => 'Dibatalkan', 'refunded' => 'Refund'] as $k => $lbl): ?>
                    <option value="<?= $k ?>" <?= $statusFilter === $k ? 'selected' : '' ?>><?= $lbl ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-tk-primary btn-sm px-4">Filter</button>
            <a href="<?= site_url($portalPrefix . '/bookings') ?>" class="btn btn-tk-outline btn-sm px-3">Reset</a>
        </div>
    </form>
</div>

<div class="tk-card p-4">
    <div class="table-responsive">
        <table class="table tk-table js-datatable w-100">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Pemesan</th>
                    <th>Acara</th>
                    <th class="text-end">Tiket</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td>
                            <div class="font-mono-tk fw-bold small text-primary"><?= esc($b['booking_code']) ?></div>
                            <div class="text-muted tabular-nums" style="font-size:0.74rem;"><?= format_datetime_id($b['booking_date']) ?></div>
                        </td>
                        <td class="small">
                            <div class="fw-semibold"><?= esc($b['customer_name']) ?></div>
                            <div class="text-muted" style="font-size:0.75rem;"><?= esc($b['customer_email']) ?></div>
                        </td>
                        <td class="small"><?= esc($b['event_name']) ?></td>
                        <td class="text-end fw-semibold small tabular-nums"><?= (int) $b['total_tickets'] ?></td>
                        <td class="text-end fw-bold small text-nowrap tabular-nums"><?= format_rupiah($b['total_amount']) ?></td>
                        <td><span class="badge-soft <?= status_badge_class($b['status']) ?>"><?= status_label_id($b['status']) ?></span></td>
                        <td class="text-end">
                            <a href="<?= site_url($portalPrefix . '/bookings/' . $b['booking_code']) ?>" class="btn btn-sm btn-tk-outline">Detail</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
