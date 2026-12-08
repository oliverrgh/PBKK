<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <a href="<?= site_url($portalPrefix . '/events') ?>" class="small text-decoration-none text-primary fw-medium d-inline-flex align-items-center gap-1">
            <i data-lucide="arrow-left" class="lucide-sm"></i><span>Kembali ke Daftar Acara</span>
        </a>
        <h5 class="fw-bold mt-1 mb-0"><?= esc($event['event_name']) ?></h5>
        <div class="small text-muted tabular-nums"><?= format_date_id($event['event_date'], true) ?> &bull; <?= esc($event['venue']) ?>, <?= esc($event['city']) ?></div>
    </div>
    <a href="<?= site_url('events/' . $event['slug']) ?>" target="_blank" class="btn btn-tk-outline btn-sm px-3 d-inline-flex align-items-center gap-1">
        <i data-lucide="external-link" class="lucide-sm"></i><span>Lihat Halaman Publik</span>
    </a>
</div>

<div class="row g-4">
    <!-- Ticket Categories -->
    <div class="col-lg-8">
        <div class="tk-card p-4 mb-4">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i data-lucide="ticket" class="lucide-md text-primary"></i><span>Kategori Tiket &amp; Kuota</span>
            </h6>
            <div class="table-responsive">
                <table class="table tk-table mb-0">
                    <thead>
                        <tr>
                            <th>Kategori Tiket</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Kuota / Stok</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($tickets)): ?>
                            <tr><td colspan="5" class="text-center text-muted small py-3">Belum ada kategori tiket. Tambahkan di form sebelah kanan.</td></tr>
                        <?php else: ?>
                            <?php foreach ($tickets as $tc): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold small"><?= esc($tc['ticket_name']) ?></div>
                                        <div class="text-muted tabular-nums" style="font-size:0.74rem;">Maks <?= (int) $tc['max_per_order'] ?>/order</div>
                                    </td>
                                    <td class="text-end fw-semibold text-primary small text-nowrap tabular-nums"><?= format_rupiah($tc['price']) ?></td>
                                    <td class="small text-end tabular-nums">
                                        <div>Kuota: <strong><?= (int) $tc['quota'] ?></strong> &bull; Sisa: <strong class="<?= $tc['available_qty'] > 0 ? 'text-success' : 'text-danger' ?>"><?= (int) $tc['available_qty'] ?></strong></div>
                                        <div class="text-muted" style="font-size:0.74rem;">Terjual: <?= (int) $tc['sold_qty'] ?> &bull; Reservasi: <?= (int) $tc['reserved_qty'] ?></div>
                                    </td>
                                    <td><span class="badge-soft <?= status_badge_class($tc['status']) ?>"><?= status_label_id($tc['status']) ?></span></td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-tk-outline" data-bs-toggle="modal" data-bs-target="#editTicket<?= (int) $tc['id'] ?>" title="Edit">
                                            <i data-lucide="pencil" class="lucide-sm"></i>
                                        </button>
                                        <form action="<?= site_url($portalPrefix . '/tickets/' . $tc['id'] . '/toggle') ?>" method="POST" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-warning" title="Aktif/Nonaktifkan">
                                                <i data-lucide="power" class="lucide-sm"></i>
                                            </button>
                                        </form>
                                        <form action="<?= site_url($portalPrefix . '/tickets/' . $tc['id'] . '/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori tiket ini?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i data-lucide="trash-2" class="lucide-sm"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Assigned Ticket Officers -->
        <div class="tk-card p-4">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i data-lucide="user-check" class="lucide-md text-primary"></i><span>Penugasan Ticket Officer (Check-in Gate)</span>
            </h6>
            <form action="<?= site_url($portalPrefix . '/events/' . $event['id'] . '/officers') ?>" method="POST" class="row g-2 mb-3">
                <?= csrf_field() ?>
                <div class="col-sm-8">
                    <select name="officer_id" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Ticket Officer untuk ditugaskan --</option>
                        <?php foreach ($allOfficers as $off): ?>
                            <option value="<?= (int) $off['id'] ?>"><?= esc($off['name']) ?> (<?= esc($off['email']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-4">
                    <button type="submit" class="btn btn-tk-primary btn-sm w-100">Tugaskan Officer</button>
                </div>
            </form>

            <?php if (empty($assignedOfficers)): ?>
                <div class="small text-muted">Belum ada Ticket Officer yang ditugaskan.</div>
            <?php else: ?>
                <div class="d-grid gap-2">
                    <?php foreach ($assignedOfficers as $ao): ?>
                        <div class="p-2 px-3 rounded-3 border d-flex justify-content-between align-items-center small" style="background: var(--tk-surface-subtle);">
                            <div>
                                <strong><?= esc($ao['name']) ?></strong> &bull; <span class="text-muted"><?= esc($ao['email']) ?></span>
                            </div>
                            <form action="<?= site_url($portalPrefix . '/events/' . $event['id'] . '/officers/' . $ao['officer_id'] . '/remove') ?>" method="POST" class="m-0">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Cabut</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add New Ticket Category Form -->
    <div class="col-lg-4">
        <div class="tk-card p-4">
            <h6 class="fw-bold mb-1">Tambah Kategori Tiket</h6>
            <p class="small text-muted mb-3">Contoh: Early Bird, Regular, VIP, VVIP.</p>
            <form action="<?= site_url($portalPrefix . '/events/' . $event['id'] . '/tickets') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nama Kategori Tiket</label>
                    <input type="text" name="ticket_name" class="form-control form-control-sm" placeholder="Contoh: VIP Pass" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Deskripsi / Benefit</label>
                    <input type="text" name="description" class="form-control form-control-sm" placeholder="Baris depan + merchandise">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control form-control-sm tabular-nums" min="0" value="150000" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kuota Tiket</label>
                        <input type="number" name="quota" class="form-control form-control-sm tabular-nums" min="1" value="100" required>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Maks/Transaksi</label>
                        <input type="number" name="max_per_order" class="form-control form-control-sm tabular-nums" min="1" max="20" value="5" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Mulai Penjualan (Opsional)</label>
                    <input type="datetime-local" name="sale_start" class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Batas Penjualan (Opsional)</label>
                    <input type="datetime-local" name="sale_end" class="form-control form-control-sm">
                </div>
                <button type="submit" class="btn btn-tk-accent btn-sm w-100 py-2 d-inline-flex align-items-center justify-content-center gap-1">
                    <i data-lucide="plus-circle" class="lucide-sm"></i><span>Tambah Kategori Tiket</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Edit Ticket Modals (outside table for valid HTML5 DOM) -->
<?php foreach ($tickets as $tc): ?>
    <div class="modal fade" id="editTicket<?= (int) $tc['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <form action="<?= site_url($portalPrefix . '/tickets/' . $tc['id'] . '/update') ?>" method="POST" class="modal-content">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Kategori Tiket</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nama Tiket</label>
                        <input type="text" name="ticket_name" class="form-control form-control-sm" value="<?= esc($tc['ticket_name']) ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Deskripsi</label>
                        <input type="text" name="description" class="form-control form-control-sm" value="<?= esc($tc['description']) ?>">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Harga (Rp)</label>
                            <input type="number" name="price" class="form-control form-control-sm tabular-nums" value="<?= (float) $tc['price'] ?>" min="0" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Kuota</label>
                            <input type="number" name="quota" class="form-control form-control-sm tabular-nums" value="<?= (int) $tc['quota'] ?>" min="<?= (int) $tc['sold_qty'] + (int) $tc['reserved_qty'] ?>" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Maks/Order</label>
                            <input type="number" name="max_per_order" class="form-control form-control-sm tabular-nums" value="<?= (int) $tc['max_per_order'] ?>" min="1" max="20" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Mulai Penjualan</label>
                            <input type="datetime-local" name="sale_start" class="form-control form-control-sm" value="<?= ! empty($tc['sale_start']) ? date('Y-m-d\TH:i', strtotime($tc['sale_start'])) : '' ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Akhir Penjualan</label>
                            <input type="datetime-local" name="sale_end" class="form-control form-control-sm" value="<?= ! empty($tc['sale_end']) ? date('Y-m-d\TH:i', strtotime($tc['sale_end'])) : '' ?>">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="active" <?= $tc['status'] === 'active' ? 'selected' : '' ?>>Aktif</option>
                            <option value="inactive" <?= $tc['status'] === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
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
