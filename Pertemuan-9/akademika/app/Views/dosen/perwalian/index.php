<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<div class="ak-card p-4">
    <div class="mb-3">
        <h2 class="h6 fw-bold mb-0">Daftar Mahasiswa Perwalian</h2>
        <small class="text-muted">Pantau beban SKS semester aktif dan capaian IPK mahasiswa bimbingan Anda</small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>NRP</th>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                    <th class="text-center">Angkatan</th>
                    <th class="text-center">Semester Aktif</th>
                    <th class="text-center">SKS Aktif / Batas</th>
                    <th class="text-center">SKS Lulus</th>
                    <th class="text-center">IPK</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($waliList)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada mahasiswa perwalian.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($waliList as $m): ?>
                        <tr>
                            <td class="font-monospace small"><?= esc($m['nrp']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($m['nama']) ?></div>
                                <small class="text-muted"><?= esc($m['email']) ?></small>
                            </td>
                            <td><span class="badge badge-teal"><?= esc($m['kode_prodi']) ?></span> <?= esc($m['nama_prodi']) ?></td>
                            <td class="text-center"><?= esc($m['angkatan']) ?></td>
                            <td class="text-center">Semester <?= esc($m['semester_aktif']) ?></td>
                            <td class="text-center">
                                <span class="fw-semibold"><?= esc($m['sks_aktif']) ?></span> / <?= esc($m['batas_sks']) ?> SKS
                            </td>
                            <td class="text-center"><?= esc($m['sks_lulus']) ?> SKS</td>
                            <td class="text-center">
                                <span class="badge badge-teal fs-6"><?= esc(number_format((float) $m['ipk'], 2)) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
