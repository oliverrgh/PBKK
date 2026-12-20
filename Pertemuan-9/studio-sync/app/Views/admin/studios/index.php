<?php $pageHeading = 'Kelola Studio Musik'; ?>
<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-cream mb-1">Daftar Studio</h4>
        <p class="text-muted-ss small mb-0">Tambah, ubah detail peralatan, tarif per jam, foto, dan status ketersediaan ruangan.</p>
    </div>
    <button type="button" class="btn btn-amber" data-bs-toggle="modal" data-bs-target="#addStudioModal">
        <i class="bi bi-plus-lg me-1"></i>Tambah Studio
    </button>
</div>

<div class="ss-card">
    <div class="table-responsive">
        <table class="table ss-table table-hover align-middle">
            <thead>
                <tr>
                    <th>Studio</th>
                    <th>Tipe</th>
                    <th>Kapasitas</th>
                    <th>Tarif / Jam</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($studios)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted-ss py-4">Belum ada studio terdaftar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($studios as $studio): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if (! empty($studio['image'])): ?>
                                        <img src="<?= base_url('uploads/studios/' . $studio['image']) ?>"
                                             alt="<?= esc($studio['name']) ?>"
                                             class="rounded-3 object-fit-cover"
                                             style="width: 56px; height: 42px;">
                                    <?php else: ?>
                                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                                             style="width: 56px; height: 42px; background: var(--ss-amber-soft); color: var(--ss-amber);">
                                            <i class="bi bi-soundwave"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-semibold text-cream"><?= esc($studio['name']) ?></div>
                                        <small class="text-muted-ss d-block text-truncate" style="max-width: 300px;">
                                            <?= esc($studio['equipment'] ?: '-') ?>
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-room"><?= esc($studio['room_type']) ?></span></td>
                            <td><?= (int) $studio['capacity'] ?> orang</td>
                            <td class="ss-mono fw-semibold text-amber">
                                Rp <?= number_format((int) $studio['price_per_hour'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <?php if ($studio['status'] === 'available'): ?>
                                    <span class="badge rounded-pill badge-status-available">Available</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill badge-status-maintenance">Maintenance</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-amber"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editStudioModal<?= (int) $studio['id'] ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="<?= base_url('admin/studios/delete/' . $studio['id']) ?>" method="post"
                                          onsubmit="return confirm('Hapus studio <?= esc($studio['name'], 'js') ?>? Semua booking terkait juga akan terhapus.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Studio Modal -->
<div class="modal fade" id="addStudioModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('admin/studios/store') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Studio Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label">Nama Studio</label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Studio F — Acoustic Jam Room" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Tipe Ruangan</label>
                            <select name="room_type" class="form-select" required>
                                <?php foreach ($roomTypes as $type): ?>
                                    <option value="<?= esc($type) ?>"><?= esc($type) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kapasitas (Orang)</label>
                            <input type="number" name="capacity" class="form-control" min="1" max="50" value="5" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Harga per Jam (Rp)</label>
                            <input type="number" name="price_per_hour" class="form-control" min="10000" step="5000" value="100000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="available">Available</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Daftar Peralatan</label>
                            <textarea name="equipment" rows="2" class="form-control" placeholder="Drum kit, ampli gitar, mixer, mic..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" rows="2" class="form-control" placeholder="Deskripsi singkat karakter akustik dan fasilitas studio..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Foto Studio <span class="text-muted-ss fw-normal">(Opsional, maks. 2MB)</span></label>
                            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-amber">Simpan Studio</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Studio Modals -->
<?php foreach ($studios as $studio): ?>
    <div class="modal fade" id="editStudioModal<?= (int) $studio['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form action="<?= base_url('admin/studios/update/' . $studio['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Edit Studio &mdash; <?= esc($studio['name']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label">Nama Studio</label>
                                <input type="text" name="name" class="form-control" value="<?= esc($studio['name']) ?>" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Tipe Ruangan</label>
                                <select name="room_type" class="form-select" required>
                                    <?php foreach ($roomTypes as $type): ?>
                                        <option value="<?= esc($type) ?>" <?= $studio['room_type'] === $type ? 'selected' : '' ?>>
                                            <?= esc($type) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kapasitas (Orang)</label>
                                <input type="number" name="capacity" class="form-control" min="1" max="50" value="<?= (int) $studio['capacity'] ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Harga per Jam (Rp)</label>
                                <input type="number" name="price_per_hour" class="form-control" min="10000" step="5000" value="<?= (int) $studio['price_per_hour'] ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="available" <?= $studio['status'] === 'available' ? 'selected' : '' ?>>Available</option>
                                    <option value="maintenance" <?= $studio['status'] === 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Daftar Peralatan</label>
                                <textarea name="equipment" rows="2" class="form-control"><?= esc((string) $studio['equipment']) ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" rows="2" class="form-control"><?= esc((string) $studio['description']) ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Ganti Foto Studio <span class="text-muted-ss fw-normal">(Kosongkan jika tidak diganti)</span></label>
                                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-amber">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?= $this->endSection() ?>
