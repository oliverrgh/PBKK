<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<div class="ak-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="h6 fw-bold mb-0">Daftar Mahasiswa</h2>
            <small class="text-muted">Menambahkan mahasiswa otomatis membuat akun login dengan peran Mahasiswa</small>
        </div>
        <a href="<?= base_url('/admin/mahasiswa/create') ?>" class="btn btn-teal btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>NRP</th>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                    <th>Dosen Wali</th>
                    <th class="text-center">Angkatan</th>
                    <th class="text-center">Smt / Batas SKS</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mahasiswaList)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data mahasiswa.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mahasiswaList as $m): ?>
                        <tr>
                            <td class="font-monospace small"><?= esc($m['nrp']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($m['nama']) ?></div>
                                <small class="text-muted"><?= esc($m['email']) ?></small>
                            </td>
                            <td><span class="badge badge-teal"><?= esc($m['kode_prodi']) ?></span> <?= esc($m['nama_prodi']) ?></td>
                            <td><?= esc($m['nama_dosen_wali'] ?? '—') ?></td>
                            <td class="text-center"><?= esc($m['angkatan']) ?></td>
                            <td class="text-center">Smt <?= esc($m['semester_aktif']) ?> · <?= esc($m['batas_sks']) ?> SKS</td>
                            <td class="text-end">
                                <a href="<?= base_url('/admin/mahasiswa/edit/' . $m['id']) ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="<?= base_url('/admin/mahasiswa/delete/' . $m['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus mahasiswa beserta akun dan KRS-nya?');">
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
