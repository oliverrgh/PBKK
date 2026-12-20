<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Program Studi</div>
                <div class="fs-3 fw-bold"><?= esc($totalProdi) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-building"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Total Dosen</div>
                <div class="fs-3 fw-bold"><?= esc($totalDosen) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-person-badge"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Total Mahasiswa</div>
                <div class="fs-3 fw-bold"><?= esc($totalMhs) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-people"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Mata Kuliah</div>
                <div class="fs-3 fw-bold"><?= esc($totalMk) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-book"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Kelas Dibuka</div>
                <div class="fs-3 fw-bold"><?= esc($totalKelas) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-calendar3"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Total Pengambilan KRS</div>
                <div class="fs-3 fw-bold"><?= esc($totalKrs) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-card-checklist"></i></span>
        </div>
    </div>
</div>

<div class="ak-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="h6 fw-bold mb-0">Kelas Perkuliahan Terbaru</h2>
            <small class="text-muted">Ringkasan kelas aktif beserta kapasitas peserta</small>
        </div>
        <a href="<?= base_url('/admin/kelas') ?>" class="btn btn-sm btn-outline-teal">
            Kelola Kelas <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen Pengampu</th>
                    <th>Jadwal &amp; Ruang</th>
                    <th>Tahun Ajaran</th>
                    <th class="text-center">Kuota</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentKelas)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data kelas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentKelas as $kls): ?>
                        <tr>
                            <td><span class="badge badge-teal"><?= esc($kls['nama_kelas']) ?></span></td>
                            <td>
                                <div class="fw-semibold"><?= esc($kls['nama_mk']) ?></div>
                                <small class="text-muted"><?= esc($kls['kode_mk']) ?> · <?= esc($kls['sks']) ?> SKS</small>
                            </td>
                            <td><?= esc($kls['nama_dosen']) ?></td>
                            <td>
                                <div><?= esc($kls['jadwal']) ?></div>
                                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i><?= esc($kls['ruangan']) ?></small>
                            </td>
                            <td><?= esc($kls['tahun_ajaran']) ?></td>
                            <td class="text-center">
                                <span class="fw-semibold"><?= esc($kls['terisi']) ?></span> / <?= esc($kls['kuota']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
