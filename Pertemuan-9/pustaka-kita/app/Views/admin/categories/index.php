<?php $pageHeading = 'Kelola Kategori Buku'; ?>
<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <!-- Add Category Form -->
    <div class="col-lg-4">
        <div class="card pk-card p-4">
            <h6 class="font-serif fw-bold mb-3">Tambah Kategori Baru</h6>
            <form action="<?= base_url('/admin/categories/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name')) ?>" placeholder="Contoh: Sejarah & Budaya" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label small fw-semibold">Deskripsi (Opsional)</label>
                    <textarea id="description" name="description" rows="3" class="form-control" placeholder="Deskripsi singkat kategori..."><?= esc(old('description')) ?></textarea>
                </div>
                <button type="submit" class="btn btn-pk-primary w-100">
                    <i class="bi bi-plus-lg me-1"></i> Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="col-lg-8">
        <div class="card pk-card overflow-hidden">
            <div class="card-header bg-white py-3">
                <h6 class="font-serif fw-bold mb-0">Daftar Kategori (<?= esc((string) count($categories)) ?>)</h6>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Nama &amp; Slug</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Jumlah Buku</th>
                            <th class="text-end" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= esc($cat['name']) ?></div>
                                    <div class="small text-muted font-monospace"><?= esc($cat['slug']) ?></div>
                                </td>
                                <td class="small text-muted"><?= esc($cat['description'] ?? '-') ?></td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border"><?= esc((string) ($cat['book_count'] ?? 0)) ?></span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                            data-bs-toggle="modal" data-bs-target="#editCatModal<?= esc((string) $cat['id']) ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="<?= base_url('/admin/categories/delete/' . $cat['id']) ?>" method="post" class="d-inline"
                                          onsubmit="return confirm('Hapus kategori <?= esc($cat['name'], 'js') ?>?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editCatModal<?= esc((string) $cat['id']) ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="<?= base_url('/admin/categories/update/' . $cat['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title font-serif fw-bold">Edit Kategori</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold">Nama Kategori</label>
                                                    <input type="text" name="name" class="form-control" value="<?= esc($cat['name']) ?>" required>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label small fw-semibold">Deskripsi</label>
                                                    <textarea name="description" rows="3" class="form-control"><?= esc($cat['description'] ?? '') ?></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-sm btn-pk-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
