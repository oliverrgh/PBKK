<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<div class="ak-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="h6 fw-bold mb-0">Daftar Mata Kuliah</h2>
            <small class="text-muted">Kurikulum mata kuliah per program studi</small>
        </div>
        <a href="<?= base_url('/admin/matkul/create') ?>" class="btn btn-teal btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mata Kuliah
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>Program Studi</th>
                    <th class="text-center">SKS</th>
                    <th class="text-center">Semester</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($matkulList)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data mata kuliah.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($matkulList as $mk): ?>
                        <tr>
                            <td class="font-monospace small fw-semibold"><?= esc($mk['kode_mk']) ?></td>
                            <td class="fw-semibold"><?= esc($mk['nama_mk']) ?></td>
                            <td><span class="badge badge-teal"><?= esc($mk['kode_prodi']) ?></span> <?= esc($mk['nama_prodi']) ?></td>
                            <td class="text-center"><?= esc($mk['sks']) ?></td>
                            <td class="text-center">Semester <?= esc($mk['semester']) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('/admin/matkul/edit/' . $mk['id']) ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="<?= base_url('/admin/matkul/delete/' . $mk['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus mata kuliah ini?');">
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
