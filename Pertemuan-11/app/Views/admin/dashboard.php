<?php $pageHeading = 'Dashboard Administrator (RBAC: admin)'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="small text-muted">Total Akun Terdaftar (MySQL)</div>
            <div class="h3 fw-bold text-primary mb-0 mt-1"><?= count($users) ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="small text-muted">Customer</div>
            <div class="h3 fw-bold text-success mb-0 mt-1"><?= (int) $roleCounts['customer'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="small text-muted">Admin / Operator</div>
            <div class="h3 fw-bold mb-0 mt-1"><?= (int) $roleCounts['admin'] ?> / <?= (int) $roleCounts['operator'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="small text-muted">Produk Aktif (DummyCatalog)</div>
            <div class="h3 fw-bold mb-0 mt-1"><?= (int) $catalogStats['activeProducts'] ?></div>
        </div>
    </div>
</div>

<div class="card-clean overflow-hidden">
    <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>Daftar Pengguna di Tabel <code>users</code> (<code>db_shopease</code>)</h2>
        <span class="badge bg-primary">Protected: auth:admin</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u) : ?>
                    <tr>
                        <td>#<?= (int) $u['id'] ?></td>
                        <td class="fw-semibold"><?= esc($u['name']) ?></td>
                        <td><code><?= esc($u['email']) ?></code></td>
                        <td>
                            <?php
                            $badge = match ($u['role']) {
                                'admin'    => 'bg-danger',
                                'operator' => 'bg-warning text-dark',
                                default    => 'bg-success',
                            };
                            ?>
                            <span class="badge <?= $badge ?> text-uppercase"><?= esc($u['role']) ?></span>
                        </td>
                        <td><?= (int) $u['is_active'] === 1 ? '<span class="badge bg-success-subtle text-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
                        <td class="text-muted"><?= ! empty($u['created_at']) ? esc(date('d M Y H:i', strtotime($u['created_at']))) : '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
