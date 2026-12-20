<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<div class="ak-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge badge-teal mb-1"><?= esc($kelas['nama_kelas']) ?></span>
            <h2 class="h5 fw-bold mb-1"><?= esc($kelas['kode_mk'] . ' — ' . $kelas['nama_mk']) ?></h2>
            <div class="text-muted small">
                <?= esc($kelas['sks']) ?> SKS · <?= esc($kelas['tahun_ajaran']) ?> · <?= esc($kelas['jadwal']) ?> · Ruang <?= esc($kelas['ruangan']) ?>
            </div>
        </div>
        <a href="<?= base_url('/dosen/kelas') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelas
        </a>
    </div>
</div>

<div class="ak-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="h6 fw-bold mb-0">Daftar Peserta &amp; Input Nilai</h3>
            <small class="text-muted">Skala konversi otomatis: A (&ge;86), AB (&ge;76), B (&ge;66), BC (&ge;61), C (&ge;56), D (&ge;41), E (&lt;41)</small>
        </div>
    </div>

    <?php if (empty($pesertaList)): ?>
        <div class="text-center text-muted py-4">Belum ada mahasiswa yang mengambil kelas ini.</div>
    <?php else: ?>
        <form action="<?= base_url('/dosen/nilai/' . $kelas['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>NRP</th>
                            <th>Nama Mahasiswa</th>
                            <th>Prodi</th>
                            <th class="text-center">Smt Ambil</th>
                            <th style="width: 170px;">Nilai Angka (0-100)</th>
                            <th class="text-center">Nilai Huruf</th>
                            <th class="text-center">Bobot</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pesertaList as $p): ?>
                            <tr>
                                <td class="font-monospace small"><?= esc($p['nrp']) ?></td>
                                <td class="fw-semibold"><?= esc($p['nama_mahasiswa']) ?></td>
                                <td><?= esc($p['nama_prodi']) ?></td>
                                <td class="text-center">Smt <?= esc($p['semester_ambil']) ?></td>
                                <td>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        max="100"
                                        name="nilai[<?= esc($p['id']) ?>]"
                                        class="form-control form-control-sm"
                                        value="<?= esc($p['nilai_angka'] ?? '') ?>"
                                        placeholder="0 - 100"
                                    >
                                </td>
                                <td class="text-center">
                                    <?php if ($p['nilai_huruf'] !== null): ?>
                                        <span class="badge badge-teal px-2 py-1"><?= esc($p['nilai_huruf']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">Belum dinilai</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center fw-semibold">
                                    <?= $p['bobot'] !== null ? esc(number_format((float) $p['bobot'], 2)) : '—' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-teal">
                    <i class="bi bi-save me-1"></i> Simpan Semua Nilai
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
