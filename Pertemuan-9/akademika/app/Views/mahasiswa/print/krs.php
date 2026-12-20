<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Roboto, Arial, sans-serif; color: #0F172A; background: #F8FAFC; }
        .print-sheet { max-width: 900px; margin: 24px auto; background: #FFFFFF; padding: 36px; border: 1px solid #E2E8F0; border-radius: 10px; }
        .kop { border-bottom: 3px double #0F172A; padding-bottom: 14px; margin-bottom: 20px; }
        @media print {
            body { background: #FFFFFF; }
            .print-sheet { border: none; margin: 0; padding: 0; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="print-sheet">
    <div class="d-flex justify-content-end gap-2 mb-3 no-print">
        <button onclick="window.print()" class="btn btn-sm btn-dark">Cetak / Simpan PDF</button>
        <a href="<?= base_url('/mahasiswa/krs') ?>" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>

    <div class="kop text-center">
        <div class="fw-bold fs-4 text-uppercase">Akademika University</div>
        <div class="small text-muted"><?= esc($mahasiswa['fakultas']) ?> — Program Studi <?= esc($mahasiswa['nama_prodi']) ?></div>
        <div class="fw-bold mt-2 fs-5">KARTU RENCANA STUDI (KRS)</div>
    </div>

    <table class="table table-borderless table-sm mb-4 small">
        <tr>
            <td style="width: 160px;">Nama Mahasiswa</td>
            <td style="width: 15px;">:</td>
            <td class="fw-semibold"><?= esc($mahasiswa['nama']) ?></td>
            <td style="width: 140px;">Semester Aktif</td>
            <td style="width: 15px;">:</td>
            <td class="fw-semibold">Semester <?= esc($mahasiswa['semester_aktif']) ?></td>
        </tr>
        <tr>
            <td>NRP</td>
            <td>:</td>
            <td class="font-monospace"><?= esc($mahasiswa['nrp']) ?></td>
            <td>Angkatan</td>
            <td>:</td>
            <td><?= esc($mahasiswa['angkatan']) ?></td>
        </tr>
        <tr>
            <td>Program Studi</td>
            <td>:</td>
            <td><?= esc($mahasiswa['nama_prodi']) ?></td>
            <td>Dosen Wali</td>
            <td>:</td>
            <td><?= esc($mahasiswa['nama_dosen_wali'] ?? '—') ?></td>
        </tr>
    </table>

    <table class="table table-bordered table-sm align-middle small">
        <thead class="table-light">
            <tr>
                <th class="text-center" style="width: 40px;">No</th>
                <th>Kode MK</th>
                <th>Mata Kuliah</th>
                <th>Kelas</th>
                <th class="text-center">SKS</th>
                <th>Dosen Pengampu</th>
                <th>Jadwal &amp; Ruangan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($krsList)): ?>
                <tr>
                    <td colspan="7" class="text-center py-3 text-muted">Belum ada mata kuliah diambil.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($krsList as $idx => $item): ?>
                    <tr>
                        <td class="text-center"><?= esc($idx + 1) ?></td>
                        <td class="font-monospace"><?= esc($item['kode_mk']) ?></td>
                        <td><?= esc($item['nama_mk']) ?></td>
                        <td><?= esc($item['nama_kelas']) ?></td>
                        <td class="text-center"><?= esc($item['sks']) ?></td>
                        <td><?= esc($item['nama_dosen']) ?></td>
                        <td><?= esc($item['jadwal'] . ' (' . $item['ruangan'] . ')') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="fw-bold table-light">
                <td colspan="4" class="text-end">Total SKS Diambil</td>
                <td class="text-center"><?= esc($totalSks) ?></td>
                <td colspan="2">Batas Maksimal: <?= esc($mahasiswa['batas_sks']) ?> SKS</td>
            </tr>
        </tfoot>
    </table>

    <div class="row mt-5 pt-3 small text-center">
        <div class="col-6">
            <div>Menyetujui,</div>
            <div class="fw-semibold">Dosen Wali</div>
            <div style="height: 68px;"></div>
            <div class="fw-semibold text-decoration-underline"><?= esc($mahasiswa['nama_dosen_wali'] ?? '____________________') ?></div>
            <div class="text-muted">NIP. <?= esc($mahasiswa['nip_dosen_wali'] ?? '—') ?></div>
        </div>
        <div class="col-6">
            <div>Surabaya, <?= esc(date('d M Y')) ?></div>
            <div class="fw-semibold">Mahasiswa</div>
            <div style="height: 68px;"></div>
            <div class="fw-semibold text-decoration-underline"><?= esc($mahasiswa['nama']) ?></div>
            <div class="text-muted">NRP. <?= esc($mahasiswa['nrp']) ?></div>
        </div>
    </div>
</div>
</body>
</html>
