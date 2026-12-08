<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="mb-3">
    <a href="<?= site_url($portalPrefix . '/events') ?>" class="small text-decoration-none text-primary fw-medium d-inline-flex align-items-center gap-1">
        <i data-lucide="arrow-left" class="lucide-sm"></i><span>Kembali ke Manajemen Acara</span>
    </a>
</div>

<div class="tk-card p-4">
    <h5 class="fw-bold mb-1"><?= $mode === 'edit' ? 'Edit Informasi Acara' : 'Tambah Acara Baru' ?></h5>
    <p class="small text-muted mb-4">Lengkapi informasi acara, unggah poster (JPG/PNG/WEBP maks 2 MB), dan tentukan jadwal serta lokasi.</p>

    <form action="<?= $mode === 'edit' ? site_url($portalPrefix . '/events/' . $event['id'] . '/update') : site_url($portalPrefix . '/events') ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Acara</label>
                    <input type="text" name="event_name" class="form-control" value="<?= esc(old('event_name', $event['event_name'] ?? '')) ?>" placeholder="Contoh: Tech Summit Surabaya 2026" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kategori Acara</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int) $cat['id'] ?>" <?= (int) old('category_id', $event['category_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>>
                                    <?= esc($cat['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if (! empty($organizers)): ?>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Event Organizer</label>
                            <select name="organizer_id" class="form-select">
                                <?php foreach ($organizers as $org): ?>
                                    <option value="<?= (int) $org['id'] ?>" <?= (int) old('organizer_id', $event['organizer_id'] ?? 0) === (int) $org['id'] ? 'selected' : '' ?>>
                                        <?= esc($org['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tanggal Acara</label>
                        <input type="date" name="event_date" class="form-control tabular-nums" value="<?= esc(old('event_date', $event['event_date'] ?? date('Y-m-d', strtotime('+14 days')))) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Jam Mulai</label>
                        <input type="time" name="start_time" class="form-control tabular-nums" value="<?= esc(old('start_time', isset($event['start_time']) ? substr($event['start_time'], 0, 5) : '09:00')) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Jam Selesai</label>
                        <input type="time" name="end_time" class="form-control tabular-nums" value="<?= esc(old('end_time', isset($event['end_time']) ? substr($event['end_time'], 0, 5) : '17:00')) ?>" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Nama Venue / Gedung</label>
                        <input type="text" name="venue" class="form-control" value="<?= esc(old('venue', $event['venue'] ?? '')) ?>" placeholder="Contoh: Dyandra Convention Center" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Kota</label>
                        <input type="text" name="city" class="form-control" value="<?= esc(old('city', $event['city'] ?? 'Surabaya')) ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Lengkap Venue</label>
                    <input type="text" name="address" class="form-control" value="<?= esc(old('address', $event['address'] ?? '')) ?>" placeholder="Jl. ...">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi Lengkap Acara</label>
                    <textarea name="description" class="form-control" rows="6" required><?= esc(old('description', $event['description'] ?? '')) ?></textarea>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="p-3 rounded-4 border mb-3" style="background: var(--tk-surface-subtle);">
                    <label class="form-label small fw-semibold">Poster Acara</label>
                    <?php if (! empty($event['poster'])): ?>
                        <img src="<?= esc(poster_url($event['poster'])) ?>" alt="Poster" class="w-100 rounded-3 mb-2 object-fit-cover" style="aspect-ratio:16/9;">
                    <?php endif; ?>
                    <input type="file" name="poster" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                    <div class="text-muted mt-1" style="font-size:0.75rem;">JPG, PNG, atau WEBP maks 2 MB. Nama file diacak otomatis untuk keamanan.</div>
                </div>

                <div class="p-3 rounded-4 border mb-3" style="background: var(--tk-surface-subtle);">
                    <label class="form-label small fw-semibold">Status Publikasi</label>
                    <select name="status" class="form-select mb-3">
                        <option value="published" <?= old('status', $event['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Dipublikasikan (Tampil Publik)</option>
                        <option value="draft" <?= old('status', $event['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft (Internal)</option>
                        <option value="archived" <?= old('status', $event['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
                    </select>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="featuredCheck" <?= old('is_featured', $event['is_featured'] ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold" for="featuredCheck">
                            Tandai sebagai Event Unggulan
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-tk-accent w-100 py-2 mb-2 d-inline-flex align-items-center justify-content-center gap-1">
                    <i data-lucide="save" class="lucide-sm"></i><span><?= $mode === 'edit' ? 'Simpan Perubahan Acara' : 'Simpan & Atur Kategori Tiket' ?></span>
                </button>
                <a href="<?= site_url($portalPrefix . '/events') ?>" class="btn btn-tk-outline w-100">Batal</a>
            </div>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
