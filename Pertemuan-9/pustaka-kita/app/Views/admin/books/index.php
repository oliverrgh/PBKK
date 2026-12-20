<?php $pageHeading = 'Kelola Katalog Buku'; ?>
<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="card pk-card overflow-hidden">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="font-serif fw-bold mb-0">Daftar Buku (<?= esc((string) count($books)) ?>)</h6>
        <a href="<?= base_url('/admin/books/create') ?>" class="btn btn-sm btn-pk-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Buku
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Buku</th>
                    <th>Kategori &amp; Format</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Unggulan</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($books)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data buku.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($books as $b): ?>
                        <?php $coverUrl = book_cover_url($b['cover_image'] ?? null); ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if ($coverUrl): ?>
                                        <img src="<?= esc($coverUrl) ?>" alt="" class="rounded" style="width: 40px; height: 54px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 54px; background-color: var(--pk-ink); flex-shrink: 0;">
                                            <i class="bi bi-book"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-semibold"><?= esc($b['title']) ?></div>
                                        <div class="text-muted"><?= esc($b['author']) ?> &middot; ISBN: <?= esc($b['isbn']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><?= esc($b['category_name'] ?? '-') ?></div>
                                <span class="pk-format-pill"><?= esc($b['format']) ?></span>
                            </td>
                            <td class="text-end fw-semibold text-nowrap"><?= esc(format_rupiah($b['price'])) ?></td>
                            <td class="text-center">
                                <?php if ((int) $b['stock'] === 0): ?>
                                    <span class="badge bg-danger">Habis</span>
                                <?php elseif ((int) $b['stock'] <= 5): ?>
                                    <span class="badge bg-warning text-dark"><?= esc((string) $b['stock']) ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success border"><?= esc((string) $b['stock']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (! empty($b['is_featured'])): ?>
                                    <i class="bi bi-star-fill text-warning" title="Pilihan Editor"></i>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= base_url('/admin/books/edit/' . $b['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?= base_url('/admin/books/delete/' . $b['id']) ?>" method="post" class="d-inline"
                                      onsubmit="return confirm('Hapus buku <?= esc($b['title'], 'js') ?>?');">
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
<?= $this->endSection() ?>
