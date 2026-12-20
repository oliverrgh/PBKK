<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<?php
$batasSks = (int) $mahasiswa['batas_sks'];
$persen   = $batasSks > 0 ? min(100, (int) round(($sksAktif / $batasSks) * 100)) : 0;
?>
<div class="ak-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-2">
        <div>
            <h2 class="h6 fw-bold mb-0">KRS Semester <?= esc($mahasiswa['semester_aktif']) ?></h2>
            <small class="text-muted">Beban SKS terambil: <strong><?= esc($sksAktif) ?></strong> dari maksimal <strong><?= esc($batasSks) ?> SKS</strong></small>
        </div>
        <a href="<?= base_url('/mahasiswa/cetak-krs') ?>" target="_blank" class="btn btn-outline-teal btn-sm">
            <i class="bi bi-printer me-1"></i> Cetak KRS
        </a>
    </div>

    <div class="progress mb-4" style="height: 10px;">
        <div class="progress-bar" role="progressbar" style="width: <?= esc($persen) ?>%; background-color: #0D9488;"></div>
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
                    <th class="text-center">Status Nilai</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($krsAktif)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada mata kuliah di KRS semester ini. Silakan pilih kelas di bawah.</td>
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
                            <td class="text-center fw-semibold"><?= esc($item['sks']) ?></td>
                            <td class="text-center">
                                <?php if ($item['nilai_huruf'] !== null): ?>
                                    <span class="badge badge-teal"><?= esc($item['nilai_huruf']) ?> (<?= esc(number_format((float) $item['bobot'], 2)) ?>)</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-secondary border">Belum Dinilai</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if ($item['nilai_angka'] === null && $item['nilai_huruf'] === null): ?>
                                    <form action="<?= base_url('/mahasiswa/krs/drop/' . $item['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Drop mata kuliah ini dari KRS?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-x-circle me-1"></i> Drop
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Sudah dinilai">Terkunci</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="ak-card p-4">
    <div class="mb-3">
        <h2 class="h6 fw-bold mb-0">Daftar Kelas Tersedia</h2>
        <small class="text-muted">Pilih kelas untuk ditambahkan ke KRS semester aktif Anda</small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen</th>
                    <th>Jadwal &amp; Ruang</th>
                    <th class="text-center">SKS</th>
                    <th class="text-center">Kuota</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kelasTersedia as $k): ?>
                    <?php
                    $isTaken = in_array((int) $k['id'], $takenKelasIds, true);
                    $isFull  = (int) $k['terisi'] >= (int) $k['kuota'];
                    $overSks = ($sksAktif + (int) $k['sks']) > $batasSks;
                    ?>
                    <tr>
                        <td><span class="badge badge-teal"><?= esc($k['nama_kelas']) ?></span></td>
                        <td>
                            <div class="fw-semibold"><?= esc($k['nama_mk']) ?></div>
                            <small class="text-muted"><?= esc($k['kode_mk']) ?> · <?= esc($k['kode_prodi']) ?> · <?= esc($k['tahun_ajaran']) ?></small>
                        </td>
                        <td><?= esc($k['nama_dosen']) ?></td>
                        <td>
                            <div><?= esc($k['jadwal']) ?></div>
                            <small class="text-muted"><?= esc($k['ruangan']) ?></small>
                        </td>
                        <td class="text-center fw-semibold"><?= esc($k['sks']) ?></td>
                        <td class="text-center">
                            <span class="<?= $isFull ? 'text-danger fw-bold' : '' ?>"><?= esc($k['terisi']) ?> / <?= esc($k['kuota']) ?></span>
                        </td>
                        <td class="text-end">
                            <?php if ($isTaken): ?>
                                <span class="badge bg-secondary-subtle text-secondary">Sudah Diambil</span>
                            <?php elseif ($isFull): ?>
                                <span class="badge bg-danger-subtle text-danger">Penuh</span>
                            <?php else: ?>
                                <form action="<?= base_url('/mahasiswa/krs/ambil') ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="kelas_id" value="<?= esc($k['id']) ?>">
                                    <button type="submit" class="btn btn-sm btn-teal" <?= $overSks ? 'disabled title="Melebihi batas SKS"' : '' ?>>
                                        <i class="bi bi-plus-circle me-1"></i> Ambil
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
