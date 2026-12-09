<?php $pageHeading = 'Manajemen Produk & Stok'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card-clean p-3 mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-lg-9">
            <form action="<?= site_url('admin/products') ?>" method="get" class="row g-2">
                <div class="col-sm-4">
                    <input type="search" name="q" class="form-control form-control-sm" placeholder="Cari produk..." value="<?= esc($search) ?>">
                </div>
                <div class="col-sm-3">
                    <select name="category_id" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $cat) : ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= (int) $currentCategory === (int) $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="active" <?= $currentStatus === 'active' ? 'selected' : '' ?>>Aktif</option>
                        <option value="inactive" <?= $currentStatus === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <div class="col-sm-2 d-grid">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
                </div>
            </form>
        </div>
        <div class="col-lg-3 text-lg-end">
            <a href="<?= site_url('admin/products/create') ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Tambah Produk
            </a>
        </div>
    </div>
</div>

<div class="card-clean overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Stok</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)) : ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada produk yang cocok.</td></tr>
                <?php else : ?>
                    <?php foreach ($products as $prod) : ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= product_image_url($prod['image']) ?>" alt="<?= esc($prod['name']) ?>" class="rounded border" style="width:52px;height:52px;object-fit:cover;">
                                    <div>
                                        <div class="fw-semibold"><?= esc($prod['name']) ?></div>
                                        <div class="small text-muted"><code><?= esc($prod['slug']) ?></code></div>
                                    </div>
                                </div>
                            </td>
                            <td class="small"><?= esc($prod['category_name']) ?></td>
                            <td class="text-end fw-semibold text-nowrap"><?= format_rupiah($prod['price']) ?></td>
                            <td class="text-center">
                                <span class="badge <?= (int) $prod['stock'] <= 5 ? 'bg-danger' : 'bg-success-subtle text-success' ?>">
                                    <?= (int) $prod['stock'] ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($prod['status'] === 'active') : ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else : ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= site_url('admin/products/edit/' . (int) $prod['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?= site_url('admin/products/toggle/' . (int) $prod['id']) ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="<?= $prod['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                        <i class="bi bi-power"></i>
                                    </button>
                                </form>
                                <form action="<?= site_url('admin/products/delete/' . (int) $prod['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus atau nonaktifkan produk ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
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
    <?= $pager->links('products', 'bootstrap_full') ?>
</div>
<?= $this->endSection() ?>
