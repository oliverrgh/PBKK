<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<div class="ak-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge badge-teal mb-2">Dosen Pengajar &amp; Wali</span>
            <h2 class="h5 fw-bold mb-1"><?= esc($dosen['nama']) ?></h2>
            <div class="text-muted small">
                NIP: <span class="font-monospace"><?= esc($dosen['nip']) ?></span> ·
                <?= esc($dosen['nama_prodi']) ?> (<?= esc($dosen['fakultas']) ?>)
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('/dosen/kelas') ?>" class="btn btn-teal btn-sm">
                <i class="bi bi-journal-check me-1"></i> Input Nilai
            </a>
            <a href="<?= base_url('/dosen/perwalian') ?>" class="btn btn-outline-teal btn-sm">
                <i class="bi bi-people me-1"></i> Lihat Perwalian
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Kelas Diampu</div>
                <div class="fs-3 fw-bold"><?= esc($totalKelas) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-calendar3"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Total Peserta Kelas</div>
                <div class="fs-3 fw-bold"><?= esc($totalPeserta) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-person-lines-fill"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Belum Dinilai</div>
                <div class="fs-3 fw-bold"><?= esc($belumDinilai) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-hourglass-split"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Mahasiswa Wali</div>
                <div class="fs-3 fw-bold"><?= esc($totalWali) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-people"></i></span>
        </div>
    </div>
</div>

<div class="ak-card p-4">
    <h3 class="h6 fw-bold mb-3">Jadwal Kelas Anda</h3>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Mata Kuliah</th>
                    <th>Jadwal &amp; Ruangan</th>
                    <th>Tahun Ajaran</th>
                    <th class="text-center">Peserta</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kelasList)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada kelas yang diampu.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($kelasList as $k): ?>
                        <tr>
                            <td><span class="badge badge-teal"><?= esc($k['nama_kelas']) ?></span></td>
                            <td>
                                <div class="fw-semibold"><?= esc($k['nama_mk']) ?></div>
                                <small class="text-muted"><?= esc($k['kode_mk']) ?> · <?= esc($k['sks']) ?> SKS</small>
                            </td>
                            <td>
                                <div><?= esc($k['jadwal']) ?></div>
                                <small class="text-muted"><?= esc($k['ruangan']) ?></small>
                            </td>
                            <td><?= esc($k['tahun_ajaran']) ?></td>
                            <td class="text-center"><?= esc($k['terisi']) ?> / <?= esc($k['kuota']) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('/dosen/nilai/' . $k['id']) ?>" class="btn btn-sm btn-teal">
                                    <i class="bi bi-pencil-square me-1"></i> Input Nilai
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
