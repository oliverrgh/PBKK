<?php $pageHeading = 'Manajemen Kategori'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <form action="<?= site_url('admin/categories') ?>" method="get" class="d-flex gap-2">
        <input type="search" name="q" class="form-control form-control-sm" placeholder="Cari nama kategori..." value="<?= esc($search) ?>">
        <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
    </form>
    <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
    </a>
</div>

<div class="card-clean overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th class="text-center">Jumlah Produk</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)) : ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada kategori ditemukan.</td></tr>
                <?php else : ?>
                    <?php foreach ($categories as $cat) : ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($cat['name']) ?></div>
                                <?php if (! empty($cat['description'])) : ?>
                                    <div class="small text-muted"><?= esc(character_limiter($cat['description'], 70)) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><code class="small"><?= esc($cat['slug']) ?></code></td>
                            <td class="text-center"><span class="badge bg-secondary-subtle text-secondary"><?= (int) $cat['product_count'] ?></span></td>
                            <td>
                                <?php if ((int) $cat['is_active'] === 1) : ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else : ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= site_url('admin/categories/edit/' . (int) $cat['id']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="<?= site_url('admin/categories/delete/' . (int) $cat['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus atau nonaktifkan kategori ini?')">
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

<div class="mt-4">
    <?= $pager->links('categories', 'bootstrap_full') ?>
</div>
<?= $this->endSection() ?>
