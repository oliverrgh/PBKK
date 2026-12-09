<?php $pageHeading = 'Daftar Pelanggan'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <form action="<?= site_url('admin/customers') ?>" method="get" class="d-flex gap-2">
        <input type="search" name="q" class="form-control form-control-sm" placeholder="Cari nama atau email pelanggan..." value="<?= esc($search) ?>">
        <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
    </form>
</div>

<div class="card-clean overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Pelanggan</th>
                    <th>Telepon</th>
                    <th class="text-center">Jumlah Pesanan</th>
                    <th class="text-end">Total Belanja</th>
                    <th>Status Akun</th>
                    <th>Terdaftar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($customers)) : ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pelanggan terdaftar.</td></tr>
                <?php else : ?>
                    <?php foreach ($customers as $cust) : ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($cust['name']) ?></div>
                                <div class="text-muted"><?= esc($cust['email']) ?></div>
                            </td>
                            <td><?= esc($cust['phone'] ?: '-') ?></td>
                            <td class="text-center"><span class="badge bg-primary-subtle text-primary"><?= (int) $cust['total_orders'] ?></span></td>
                            <td class="text-end fw-semibold"><?= format_rupiah($cust['total_spent']) ?></td>
                            <td>
                                <?php if ((int) $cust['is_active'] === 1) : ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else : ?>
                                    <span class="badge bg-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted"><?= esc(date('d M Y', strtotime($cust['created_at']))) ?></td>
                            <td class="text-end">
                                <form action="<?= site_url('admin/customers/toggle/' . (int) $cust['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Ubah status aktif pelanggan ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm <?= (int) $cust['is_active'] === 1 ? 'btn-outline-danger' : 'btn-outline-success' ?>">
                                        <?= (int) $cust['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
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
    <?= $pager->links('customers', 'bootstrap_full') ?>
</div>
<?= $this->endSection() ?>
