<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<div class="ak-card p-4">
    <div class="mb-3">
        <h2 class="h6 fw-bold mb-0">Daftar Kelas Diampu</h2>
        <small class="text-muted">Pilih kelas untuk melihat daftar peserta dan menginput nilai akhir mahasiswa</small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Mata Kuliah</th>
                    <th>Jadwal &amp; Ruang</th>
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
                                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i><?= esc($k['ruangan']) ?></small>
                            </td>
                            <td><?= esc($k['tahun_ajaran']) ?></td>
                            <td class="text-center">
                                <span class="fw-semibold"><?= esc($k['terisi']) ?></span> / <?= esc($k['kuota']) ?>
                            </td>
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
