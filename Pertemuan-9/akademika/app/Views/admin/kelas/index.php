<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<div class="ak-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="h6 fw-bold mb-0">Jadwal &amp; Kelas Perkuliahan</h2>
            <small class="text-muted">Atur kelas mata kuliah, dosen pengampu, jadwal, ruangan, dan kuota</small>
        </div>
        <a href="<?= base_url('/admin/kelas/create') ?>" class="btn btn-teal btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kelas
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
                    <th class="text-center">Peserta</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kelasList)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data kelas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($kelasList as $k): ?>
                        <tr>
                            <td><span class="badge badge-teal"><?= esc($k['nama_kelas']) ?></span></td>
                            <td>
                                <div class="fw-semibold"><?= esc($k['nama_mk']) ?></div>
                                <small class="text-muted"><?= esc($k['kode_mk']) ?> · <?= esc($k['sks']) ?> SKS</small>
                            </td>
                            <td><?= esc($k['nama_dosen']) ?></td>
                            <td>
                                <div><?= esc($k['jadwal']) ?></div>
                                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i><?= esc($k['ruangan']) ?></small>
                            </td>
                            <td><?= esc($k['tahun_ajaran']) ?></td>
                            <td class="text-center">
                                <span class="fw-semibold"><?= esc($k['terisi']) ?></span> / <?= esc($k['kuota']) ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= base_url('/admin/kelas/edit/' . $k['id']) ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="<?= base_url('/admin/kelas/delete/' . $k['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kelas ini beserta data KRS di dalamnya?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
