<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<?php
$queryArr = array_filter([
    'type'       => $currentType,
    'start_date' => $filters['start_date'],
    'end_date'   => $filters['end_date'],
    'event_id'   => $filters['event_id'] ?: null,
]);
$qs = http_build_query($queryArr);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Laporan Penjualan, Pembayaran &amp; Kehadiran</h5>
        <p class="small text-muted mb-0">Filter laporan berdasarkan jenis, periode tanggal, dan acara lalu ekspor ke PDF atau Excel (.xlsx).</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= site_url($portalPrefix . '/reports/pdf?' . $qs) ?>" class="btn btn-danger btn-sm px-3 py-2 d-inline-flex align-items-center gap-1">
            <i data-lucide="file-text" class="lucide-sm"></i><span>Export PDF</span>
        </a>
        <a href="<?= site_url($portalPrefix . '/reports/excel?' . $qs) ?>" class="btn btn-success btn-sm px-3 py-2 d-inline-flex align-items-center gap-1">
            <i data-lucide="file-spreadsheet" class="lucide-sm"></i><span>Export Excel (.xlsx)</span>
        </a>
    </div>
</div>

<!-- Report Type Tabs -->
<div class="d-flex flex-wrap gap-2 mb-3">
    <?php foreach ($reportTypes as $key => $label): ?>
        <?php
        $tabQs = http_build_query(array_filter([
            'type'       => $key,
            'start_date' => $filters['start_date'] ?: null,
            'end_date'   => $filters['end_date'] ?: null,
            'event_id'   => $filters['event_id'] ?: null,
        ]));
        ?>
        <a href="<?= site_url($portalPrefix . '/reports?' . $tabQs) ?>"
           class="btn btn-sm rounded-pill px-3 <?= $currentType === $key ? 'btn-tk-primary' : 'btn-tk-outline' ?>">
            <?= esc($label) ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Filter Bar -->
<div class="tk-card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <input type="hidden" name="type" value="<?= esc($currentType) ?>">
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Acara</label>
            <select name="event_id" class="form-select form-select-sm">
                <option value="">Semua Acara</option>
                <?php foreach ($events as $ev): ?>
                    <option value="<?= (int) $ev['id'] ?>" <?= (int) $filters['event_id'] === (int) $ev['id'] ? 'selected' : '' ?>><?= esc($ev['event_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control form-control-sm tabular-nums" value="<?= esc($filters['start_date']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Tanggal Akhir</label>
            <input type="date" name="end_date" class="form-control form-control-sm tabular-nums" value="<?= esc($filters['end_date']) ?>">
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-tk-primary btn-sm flex-grow-1">Terapkan</button>
            <a href="<?= site_url($portalPrefix . '/reports?type=' . $currentType) ?>" class="btn btn-tk-outline btn-sm">Reset</a>
        </div>
    </form>
</div>

<?php if (! empty($report['summary'])): ?>
    <div class="row g-3 mb-4">
        <?php foreach ($report['summary'] as $lbl => $val): ?>
            <div class="col-sm-6 col-lg-4">
                <div class="tk-stat-card">
                    <div class="tk-kpi-value-currency text-primary"><?= esc((string) $val) ?></div>
                    <div class="text-muted small mt-1"><?= esc($lbl) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="tk-card p-4">
    <h6 class="fw-bold mb-3"><?= esc($report['title']) ?></h6>
    <div class="table-responsive">
        <table class="table tk-table js-datatable w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <?php foreach ($report['columns'] as $col): ?>
                        <th><?= esc($col) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($report['rows'] as $i => $row): ?>
                    <tr>
                        <td class="text-muted small tabular-nums"><?= $i + 1 ?></td>
                        <?php foreach ($row as $cell): ?>
                            <td class="small tabular-nums"><?= esc((string) $cell) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
