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
        <a href="<?= base_url('/mahasiswa/nilai') ?>" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>

    <div class="kop text-center">
        <div class="fw-bold fs-4 text-uppercase">Akademika University</div>
        <div class="small text-muted"><?= esc($mahasiswa['fakultas']) ?> — Program Studi <?= esc($mahasiswa['nama_prodi']) ?></div>
        <div class="fw-bold mt-2 fs-5">TRANSKRIP NILAI SEMENTARA</div>
    </div>

    <table class="table table-borderless table-sm mb-4 small">
        <tr>
            <td style="width: 160px;">Nama Mahasiswa</td>
            <td style="width: 15px;">:</td>
            <td class="fw-semibold"><?= esc($mahasiswa['nama']) ?></td>
            <td style="width: 140px;">Angkatan</td>
            <td style="width: 15px;">:</td>
            <td><?= esc($mahasiswa['angkatan']) ?></td>
        </tr>
        <tr>
            <td>NRP</td>
            <td>:</td>
            <td class="font-monospace"><?= esc($mahasiswa['nrp']) ?></td>
            <td>Semester Aktif</td>
            <td>:</td>
            <td>Semester <?= esc($mahasiswa['semester_aktif']) ?></td>
        </tr>
        <tr>
            <td>Program Studi</td>
            <td>:</td>
            <td><?= esc($mahasiswa['nama_prodi']) ?></td>
            <td>Tanggal Cetak</td>
            <td>:</td>
            <td><?= esc(date('d M Y')) ?></td>
        </tr>
    </table>

    <table class="table table-bordered table-sm align-middle small">
        <thead class="table-light">
            <tr>
                <th class="text-center" style="width: 40px;">No</th>
                <th class="text-center">Smt</th>
                <th>Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th class="text-center">SKS</th>
                <th class="text-center">Nilai Huruf</th>
                <th class="text-center">Bobot</th>
                <th class="text-center">Mutu (SKS x Bobot)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $totalSksNilai = 0;
            $totalMutu     = 0.0;
            ?>
            <?php if (empty($nilaiList)): ?>
                <tr>
                    <td colspan="8" class="text-center py-3 text-muted">Belum ada mata kuliah yang dinilai.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($nilaiList as $idx => $item): ?>
                    <?php
                    $sks  = (int) $item['sks'];
                    $mutu = $sks * (float) $item['bobot'];
                    $totalSksNilai += $sks;
                    $totalMutu     += $mutu;
                    ?>
                    <tr>
                        <td class="text-center"><?= esc($idx + 1) ?></td>
                        <td class="text-center"><?= esc($item['semester_ambil']) ?></td>
                        <td class="font-monospace"><?= esc($item['kode_mk']) ?></td>
                        <td><?= esc($item['nama_mk']) ?></td>
                        <td class="text-center"><?= esc($sks) ?></td>
                        <td class="text-center fw-semibold"><?= esc($item['nilai_huruf']) ?></td>
                        <td class="text-center"><?= esc(number_format((float) $item['bobot'], 2)) ?></td>
                        <td class="text-center"><?= esc(number_format($mutu, 2)) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="fw-bold table-light">
                <td colspan="4" class="text-end">Jumlah</td>
                <td class="text-center"><?= esc($totalSksNilai) ?></td>
                <td colspan="2" class="text-end">Total Mutu</td>
                <td class="text-center"><?= esc(number_format($totalMutu, 2)) ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="row mt-4 small">
        <div class="col-md-6">
            <div class="border rounded p-3 bg-light">
                <div class="d-flex justify-content-between mb-1">
                    <span>Total SKS Lulus:</span>
                    <strong><?= esc($sksLulus) ?> SKS</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Indeks Prestasi Kumulatif (IPK):</span>
                    <strong class="fs-6"><?= esc(number_format((float) $ipk, 2)) ?></strong>
                </div>
            </div>
        </div>
        <div class="col-md-6 text-center mt-4 mt-md-0">
            <div>Surabaya, <?= esc(date('d M Y')) ?></div>
            <div class="fw-semibold">Kepala Program Studi <?= esc($mahasiswa['nama_prodi']) ?></div>
            <div style="height: 64px;"></div>
            <div class="fw-semibold text-decoration-underline">______________________________</div>
        </div>
    </div>
</div>
</body>
</html>
