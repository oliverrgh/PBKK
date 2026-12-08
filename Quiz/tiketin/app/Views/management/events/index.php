<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Manajemen Acara &amp; Kuota Tiket</h5>
        <p class="small text-muted mb-0">Buat acara baru, kelola kategori tiket, status publikasi, dan penugasan Ticket Officer.</p>
    </div>
    <a href="<?= site_url($portalPrefix . '/events/create') ?>" class="btn btn-tk-primary btn-sm px-3 py-2 d-inline-flex align-items-center gap-1">
        <i data-lucide="plus" class="lucide-sm"></i><span>Tambah Acara Baru</span>
    </a>
</div>

<div class="tk-card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small fw-semibold mb-1">Cari Acara / Venue / Kota</label>
            <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($search) ?>" placeholder="Cari nama acara...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Status Publikasi</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="published" <?= $statusFilter === 'published' ? 'selected' : '' ?>>Dipublikasikan</option>
                <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="archived" <?= $statusFilter === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-tk-primary btn-sm px-4">Filter</button>
            <a href="<?= site_url($portalPrefix . '/events') ?>" class="btn btn-tk-outline btn-sm px-3">Reset</a>
        </div>
    </form>
</div>

<div class="tk-card p-4">
    <div class="table-responsive">
        <table class="table tk-table js-datatable w-100">
            <thead>
                <tr>
                    <th>Acara</th>
                    <th>Jadwal &amp; Lokasi</th>
                    <th class="text-end">Kuota / Terjual</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $ev): ?>
                    <?php
                    $avail    = max(0, (int) $ev['total_quota'] - (int) $ev['total_reserved'] - (int) $ev['total_sold']);
                    $catClass = category_badge_class($ev['category_name']);
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= esc(poster_url($ev['poster'])) ?>" alt="" class="rounded-3 object-fit-cover flex-shrink-0" style="width:72px;height:46px;">
                                <div class="min-w-0">
                                    <div class="fw-bold small text-dark mb-1"><?= esc($ev['event_name']) ?></div>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="badge-soft <?= $catClass ?>" style="font-size:0.68rem;"><?= esc($ev['category_name']) ?></span>
                                        <span class="text-muted" style="font-size:0.74rem;"><?= esc($ev['organizer_name']) ?></span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="small">
                            <div class="fw-medium tabular-nums"><?= format_date_id($ev['event_date']) ?></div>
                            <div class="text-muted" style="font-size:0.76rem;"><?= esc($ev['venue']) ?>, <?= esc($ev['city']) ?></div>
                        </td>
                        <td class="small text-end tabular-nums">
                            <div><strong><?= number_format((int) $ev['total_sold'], 0, ',', '.') ?></strong> / <?= number_format((int) $ev['total_quota'], 0, ',', '.') ?></div>
                            <div class="text-muted" style="font-size:0.74rem;"><?= (int) $ev['ticket_type_count'] ?> jenis &bull; Sisa <?= number_format($avail, 0, ',', '.') ?></div>
                        </td>
                        <td>
                            <span class="badge-soft <?= status_badge_class($ev['status']) ?>"><?= status_label_id($ev['status']) ?></span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="<?= site_url($portalPrefix . '/events/' . $ev['id'] . '/tickets') ?>" class="btn btn-sm btn-tk-primary" title="Kelola Tiket & Petugas">
                                <i data-lucide="ticket" class="lucide-sm"></i> Tiket
                            </a>
                            <a href="<?= site_url($portalPrefix . '/events/' . $ev['id'] . '/edit') ?>" class="btn btn-sm btn-tk-outline" title="Edit Acara">
                                <i data-lucide="pencil" class="lucide-sm"></i>
                            </a>
                            <form action="<?= site_url($portalPrefix . '/events/' . $ev['id'] . '/status') ?>" method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <?php if ($ev['status'] === 'published'): ?>
                                    <input type="hidden" name="status" value="archived">
                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="Arsipkan Acara"><i data-lucide="archive" class="lucide-sm"></i></button>
                                <?php else: ?>
                                    <input type="hidden" name="status" value="published">
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Publikasikan Acara"><i data-lucide="send" class="lucide-sm"></i></button>
                                <?php endif; ?>
                            </form>
                            <a href="<?= site_url('events/' . $ev['slug']) ?>" target="_blank" class="btn btn-sm btn-tk-outline" title="Pratinjau">
                                <i data-lucide="external-link" class="lucide-sm"></i>
                            </a>
                            <form action="<?= site_url($portalPrefix . '/events/' . $ev['id'] . '/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus acara ini secara permanen dari daftar aktif?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Acara"><i data-lucide="trash-2" class="lucide-sm"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
