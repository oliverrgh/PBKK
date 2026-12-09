<?php $pageHeading = 'Dashboard Operator Toko (RBAC: operator)'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="alert alert-info small mb-4">
    <i class="bi bi-shield-lock me-2"></i>
    Halaman ini hanya dapat diakses oleh peran <strong>operator</strong> (filter <code>auth:operator</code>). Jika operator mencoba mengakses <code>/admin</code>, sistem akan menolak dengan HTTP <strong>403 Forbidden</strong>.
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="small text-muted">Produk Aktif (DummyCatalog)</div>
            <div class="h3 fw-bold text-primary mb-0 mt-1"><?= (int) $catalogStats['activeProducts'] ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="small text-muted">Total Kategori</div>
            <div class="h3 fw-bold mb-0 mt-1"><?= (int) $catalogStats['totalCategories'] ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="small text-muted">Total Unit Stok Simulasi</div>
            <div class="h3 fw-bold text-success mb-0 mt-1"><?= (int) $catalogStats['totalStock'] ?></div>
        </div>
    </div>
</div>

<div class="card-clean overflow-hidden">
    <div class="p-3 border-bottom bg-light fw-bold small">
        <i class="bi bi-box-seam me-2 text-primary"></i>Pantauan Stok Katalog (<code>DummyCatalog</code> — Migrasi ke MySQL pada Pertemuan 12)
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $prod) : ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($prod['name']) ?></td>
                        <td><?= esc($prod['category_name']) ?></td>
                        <td class="text-end"><?= format_rupiah($prod['price']) ?></td>
                        <td class="text-center"><span class="badge bg-success-subtle text-success"><?= (int) $prod['stock'] ?> unit</span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
