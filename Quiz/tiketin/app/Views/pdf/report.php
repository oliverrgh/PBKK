<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($report['title']) ?> — Tiketin</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0F172A; font-size: 10px; margin: 0; padding: 16px; }
        .top { border-bottom: 2px solid #25388C; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 16px; font-weight: bold; color: #25388C; }
        .brand span { color: #F97316; }
        .title { font-size: 14px; font-weight: bold; margin-top: 4px; color: #0F172A; }
        .meta { font-size: 9px; color: #64748B; margin-top: 3px; }
        .summary-bar { margin-bottom: 12px; }
        .summary-item { display: inline-block; background: #EEF2FF; border: 1px solid #C7D2FE; padding: 6px 12px; border-radius: 8px; margin-right: 8px; }
        .summary-label { font-size: 8px; color: #64748B; text-transform: uppercase; }
        .summary-val { font-size: 12px; font-weight: bold; color: #25388C; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th { background: #F8FAFC; color: #64748B; text-align: left; padding: 8px; font-size: 9px; border-top: 1px solid #E2E8F0; border-bottom: 1px solid #CBD5E1; text-transform: uppercase; }
        td { padding: 7px 8px; border-bottom: 1px solid #E2E8F0; font-size: 9px; }
        tr:nth-child(even) td { background: #F8FAFC; }
        .footer { margin-top: 16px; font-size: 8px; color: #64748B; text-align: right; }
    </style>
</head>
<body>
    <div class="top">
        <div class="brand">Tiket<span>in</span> — Online Ticket Booking &amp; Management System</div>
        <div class="title"><?= esc($report['title']) ?></div>
        <div class="meta">
            Dicetak pada: <?= esc($generatedAt) ?>
            <?php if (! empty($filters['start_date']) || ! empty($filters['end_date'])): ?>
                &bull; Periode: <?= esc($filters['start_date'] ?: 'Awal') ?> s/d <?= esc($filters['end_date'] ?: 'Sekarang') ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if (! empty($report['summary'])): ?>
        <div class="summary-bar">
            <?php foreach ($report['summary'] as $lbl => $val): ?>
                <div class="summary-item">
                    <div class="summary-label"><?= esc($lbl) ?></div>
                    <div class="summary-val"><?= esc((string) $val) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <?php foreach ($report['columns'] as $col): ?>
                    <th><?= esc($col) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($report['rows'])): ?>
                <tr>
                    <td colspan="<?= count($report['columns']) + 1 ?>" style="text-align:center; padding: 16px; color: #64748B;">
                        Tidak ada data untuk filter yang dipilih.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($report['rows'] as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <?php foreach ($row as $cell): ?>
                            <td><?= esc((string) $cell) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">Dokumen digenerate otomatis oleh Tiketin Reporting Engine (Dompdf)</div>
</body>
</html>
