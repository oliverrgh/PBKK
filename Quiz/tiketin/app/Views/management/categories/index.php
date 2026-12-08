<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="tk-card p-4">
            <h6 class="fw-bold mb-1">Tambah Kategori Acara</h6>
            <p class="small text-muted mb-3">Tambahkan jenis tiket / kategori acara baru.</p>
            <form action="<?= site_url('admin/categories') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="category_name" class="form-control form-control-sm" placeholder="Contoh: Olahraga & Turnamen" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ikon</label>
                    <input type="text" name="icon" class="form-control form-control-sm" value="bi-calendar-event" placeholder="bi-music-note-beamed">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="description" class="form-control form-control-sm" rows="3" placeholder="Penjelasan singkat kategori..."></textarea>
                </div>
                <button type="submit" class="btn btn-tk-accent btn-sm w-100 py-2">Simpan Kategori</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="tk-card p-4">
            <h6 class="fw-bold mb-3">Daftar Kategori Acara (<?= count($categories) ?>)</h6>
            <div class="table-responsive">
                <table class="table tk-table mb-0">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-end">Acara</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <?php
                            $themeKey   = category_theme_key($cat['slug'] ?? $cat['category_name']);
                            $lucideIcon = category_lucide_icon($cat['icon'] ?: $cat['slug']);
                            $badgeClass = category_badge_class($cat['slug'] ?? $cat['category_name']);
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="tk-cat-icon tk-cat-icon-<?= esc($themeKey) ?>" style="width:38px;height:38px;border-radius:10px;">
                                            <i data-lucide="<?= esc($lucideIcon) ?>" class="lucide-md"></i>
                                        </span>
                                        <div>
                                            <div class="mb-1"><span class="badge-soft <?= $badgeClass ?>"><?= esc($cat['category_name']) ?></span></div>
                                            <div class="text-muted font-mono-tk" style="font-size:0.72rem;"><?= esc($cat['slug']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small text-muted"><?= esc($cat['description']) ?></td>
                                <td class="text-end tabular-nums"><span class="badge-soft badge-soft-primary"><?= (int) $cat['total_events'] ?></span></td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-tk-outline" data-bs-toggle="modal" data-bs-target="#editCat<?= (int) $cat['id'] ?>" title="Edit">
                                        <i data-lucide="pencil" class="lucide-sm"></i>
                                    </button>
                                    <form action="<?= site_url('admin/categories/' . $cat['id'] . '/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i data-lucide="trash-2" class="lucide-sm"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modals (rendered outside table for valid HTML5 DOM) -->
<?php foreach ($categories as $cat): ?>
    <div class="modal fade" id="editCat<?= (int) $cat['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <form action="<?= site_url('admin/categories/' . $cat['id'] . '/update') ?>" method="POST" class="modal-content">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Kategori Acara</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kategori</label>
                        <input type="text" name="category_name" class="form-control" value="<?= esc($cat['category_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ikon</label>
                        <input type="text" name="icon" class="form-control" value="<?= esc($cat['icon']) ?>">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"><?= esc($cat['description']) ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-tk-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-tk-accent btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<?= $this->endSection() ?>
