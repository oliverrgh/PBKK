<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<div class="ak-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge badge-teal mb-2">Mahasiswa Aktif · Semester <?= esc($mahasiswa['semester_aktif']) ?></span>
            <h2 class="h5 fw-bold mb-1"><?= esc($mahasiswa['nama']) ?></h2>
            <div class="text-muted small">
                NRP: <span class="font-monospace"><?= esc($mahasiswa['nrp']) ?></span> ·
                <?= esc($mahasiswa['nama_prodi']) ?> · Angkatan <?= esc($mahasiswa['angkatan']) ?>
            </div>
            <div class="text-muted small mt-1">
                Dosen Wali: <strong><?= esc($mahasiswa['nama_dosen_wali'] ?? 'Belum ditentukan') ?></strong>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= base_url('/mahasiswa/krs') ?>" class="btn btn-teal btn-sm">
                <i class="bi bi-card-checklist me-1"></i> Isi KRS
            </a>
            <a href="<?= base_url('/mahasiswa/cetak-krs') ?>" target="_blank" class="btn btn-outline-teal btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak KRS
            </a>
            <a href="<?= base_url('/mahasiswa/cetak-transkrip') ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-file-earmark-text me-1"></i> Transkrip
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">IPK Kumulatif</div>
                <div class="fs-3 fw-bold"><?= esc(number_format((float) $ipk, 2)) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-award"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">IPS Semester <?= esc($mahasiswa['semester_aktif']) ?></div>
                <div class="fs-3 fw-bold"><?= esc(number_format((float) $ipsAktif, 2)) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-graph-up-arrow"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">SKS Semester Aktif</div>
                <div class="fs-3 fw-bold"><?= esc($sksAktif) ?> <span class="fs-6 text-muted fw-normal">/ <?= esc($mahasiswa['batas_sks']) ?></span></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-book"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Total SKS Lulus</div>
                <div class="fs-3 fw-bold"><?= esc($sksLulus) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-check2-circle"></i></span>
        </div>
    </div>
</div>

<div class="ak-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="h6 fw-bold mb-0">KRS Semester <?= esc($mahasiswa['semester_aktif']) ?></h3>
            <small class="text-muted">Daftar mata kuliah yang sedang ditempuh semester ini</small>
        </div>
        <a href="<?= base_url('/mahasiswa/krs') ?>" class="btn btn-sm btn-outline-teal">Kelola KRS</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Mata Kuliah</th>
                    <th>Kelas</th>
                    <th>Dosen</th>
                    <th>Jadwal &amp; Ruang</th>
                    <th class="text-center">SKS</th>
                    <th class="text-center">Nilai</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($krsAktif)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada mata kuliah diambil pada semester ini.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($krsAktif as $item): ?>
                        <tr>
                            <td class="font-monospace small"><?= esc($item['kode_mk']) ?></td>
                            <td class="fw-semibold"><?= esc($item['nama_mk']) ?></td>
                            <td><span class="badge badge-teal"><?= esc($item['nama_kelas']) ?></span></td>
                            <td><?= esc($item['nama_dosen']) ?></td>
                            <td>
                                <div><?= esc($item['jadwal']) ?></div>
                                <small class="text-muted"><?= esc($item['ruangan']) ?></small>
                            </td>
                            <td class="text-center"><?= esc($item['sks']) ?></td>
                            <td class="text-center">
                                <?php if ($item['nilai_huruf'] !== null): ?>
                                    <span class="badge badge-teal"><?= esc($item['nilai_huruf']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted small">Berjalan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
