<?= $this->extend('layout/portal') ?>

<?= $this->section('content') ?>
<div class="ak-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="h6 fw-bold mb-0">Daftar Dosen</h2>
            <small class="text-muted">Menambahkan dosen secara otomatis membuat akun login dengan peran Dosen</small>
        </div>
        <a href="<?= base_url('/admin/dosen/create') ?>" class="btn btn-teal btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Dosen
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama Dosen</th>
                    <th>Email Akun</th>
                    <th>Program Studi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($dosenList)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data dosen.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($dosenList as $d): ?>
                        <tr>
                            <td class="font-monospace small"><?= esc($d['nip']) ?></td>
                            <td class="fw-semibold"><?= esc($d['nama']) ?></td>
                            <td><?= esc($d['email']) ?></td>
                            <td><span class="badge badge-teal"><?= esc($d['kode_prodi']) ?></span> <?= esc($d['nama_prodi']) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('/admin/dosen/edit/' . $d['id']) ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="<?= base_url('/admin/dosen/delete/' . $d['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus dosen beserta akun loginnya?');">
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
