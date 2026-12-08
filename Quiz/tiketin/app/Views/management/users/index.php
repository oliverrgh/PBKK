<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Manajemen Pengguna &amp; RBAC</h5>
        <p class="small text-muted mb-0">Kelola akun Super Admin, Event Organizer, Ticket Officer, dan Customer.</p>
    </div>
    <a href="<?= site_url('admin/users/create') ?>" class="btn btn-tk-primary btn-sm px-3 py-2 d-inline-flex align-items-center gap-1">
        <i data-lucide="user-plus" class="lucide-sm"></i><span>Tambah Pengguna</span>
    </a>
</div>

<div class="tk-card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Cari Nama / Email</label>
            <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($search) ?>" placeholder="Ketik nama atau email...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Filter Role</label>
            <select name="role" class="form-select form-select-sm">
                <option value="">Semua Role</option>
                <?php foreach ($roles as $r): ?>
                    <option value="<?= esc($r['role_name']) ?>" <?= $roleFilter === $r['role_name'] ? 'selected' : '' ?>><?= esc($r['display_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Status Akun</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Aktif</option>
                <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-tk-primary btn-sm flex-grow-1">Filter</button>
            <a href="<?= site_url('admin/users') ?>" class="btn btn-tk-outline btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="tk-card p-4">
    <div class="table-responsive">
        <table class="table tk-table js-datatable w-100">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Role</th>
                    <th>No. HP</th>
                    <th>Status</th>
                    <th>Terdaftar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold text-dark"><?= esc($u['name']) ?></div>
                            <div class="text-muted small"><?= esc($u['email']) ?></div>
                        </td>
                        <td><span class="badge-soft badge-soft-primary"><?= esc($u['role_display_name']) ?></span></td>
                        <td class="small tabular-nums"><?= esc($u['phone'] ?: '-') ?></td>
                        <td><span class="badge-soft <?= status_badge_class($u['status']) ?>"><?= status_label_id($u['status']) ?></span></td>
                        <td class="small text-muted tabular-nums"><?= format_date_id($u['created_at']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= site_url('admin/users/' . $u['id'] . '/edit') ?>" class="btn btn-sm btn-tk-outline" title="Edit">
                                <i data-lucide="pencil" class="lucide-sm"></i>
                            </a>
                            <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                                <form action="<?= site_url('admin/users/' . $u['id'] . '/toggle') ?>" method="POST" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm <?= $u['status'] === 'active' ? 'btn-outline-warning' : 'btn-outline-success' ?>" title="Aktif/Nonaktifkan">
                                        <i data-lucide="<?= $u['status'] === 'active' ? 'pause-circle' : 'play-circle' ?>" class="lucide-sm"></i>
                                    </button>
                                </form>
                                <form action="<?= site_url('admin/users/' . $u['id'] . '/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i data-lucide="trash-2" class="lucide-sm"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
