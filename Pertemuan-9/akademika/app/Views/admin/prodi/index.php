<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<div class="ak-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="h6 fw-bold mb-0">Daftar Program Studi</h2>
            <small class="text-muted">Kelola data program studi dan fakultas</small>
        </div>
        <a href="<?= base_url('/admin/prodi/create') ?>" class="btn btn-teal btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Prodi
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Program Studi</th>
                    <th>Fakultas</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($prodiList)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada data program studi.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($prodiList as $p): ?>
                        <tr>
                            <td><span class="badge badge-teal"><?= esc($p['kode_prodi']) ?></span></td>
                            <td class="fw-semibold"><?= esc($p['nama_prodi']) ?></td>
                            <td><?= esc($p['fakultas']) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('/admin/prodi/edit/' . $p['id']) ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="<?= base_url('/admin/prodi/delete/' . $p['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus program studi ini?');">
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
