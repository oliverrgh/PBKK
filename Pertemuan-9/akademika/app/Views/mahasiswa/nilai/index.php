<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">IPK Kumulatif</div>
                <div class="fs-3 fw-bold"><?= esc(number_format((float) $ipk, 2)) ?></div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-award-fill"></i></span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Total SKS Lulus</div>
                <div class="fs-3 fw-bold"><?= esc($sksLulus) ?> SKS</div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-check2-all"></i></span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="ak-stat-card">
            <div>
                <div class="text-muted small fw-semibold">Dokumen Resmi</div>
                <div class="mt-2 d-flex gap-2">
                    <a href="<?= base_url('/mahasiswa/cetak-transkrip') ?>" target="_blank" class="btn btn-teal btn-sm">
                        <i class="bi bi-printer me-1"></i> Cetak Transkrip
                    </a>
                </div>
            </div>
            <span class="ak-stat-icon"><i class="bi bi-file-earmark-text"></i></span>
        </div>
    </div>
</div>

<?php if (empty($perSemester)): ?>
    <div class="ak-card p-5 text-center text-muted">
        Belum ada riwayat pengambilan mata kuliah maupun nilai.
    </div>
<?php else: ?>
    <?php foreach ($perSemester as $smt => $group): ?>
        <div class="ak-card p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-0">Kartu Hasil Studi — Semester <?= esc($smt) ?></h2>
                    <small class="text-muted">Total SKS Diambil: <?= esc($group['total_sks']) ?> SKS</small>
                </div>
                <span class="badge badge-teal fs-6 px-3 py-2">IPS: <?= esc(number_format((float) $group['ips'], 2)) ?></span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode MK</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Kelas</th>
                            <th class="text-center">SKS</th>
                            <th class="text-center">Nilai Angka</th>
                            <th class="text-center">Nilai Huruf</th>
                            <th class="text-center">Bobot</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($group['items'] as $row): ?>
                            <tr>
                                <td class="font-monospace small"><?= esc($row['kode_mk']) ?></td>
                                <td class="fw-semibold"><?= esc($row['nama_mk']) ?></td>
                                <td><?= esc($row['nama_kelas']) ?></td>
                                <td class="text-center"><?= esc($row['sks']) ?></td>
                                <td class="text-center"><?= $row['nilai_angka'] !== null ? esc(number_format((float) $row['nilai_angka'], 2)) : '—' ?></td>
                                <td class="text-center">
                                    <?php if ($row['nilai_huruf'] !== null): ?>
                                        <span class="badge badge-teal"><?= esc($row['nilai_huruf']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">Belum Dinilai</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center fw-semibold"><?= $row['bobot'] !== null ? esc(number_format((float) $row['bobot'], 2)) : '—' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<?= $this->endSection() ?>
