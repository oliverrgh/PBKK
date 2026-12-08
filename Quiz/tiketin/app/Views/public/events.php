<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="tk-hero-editorial py-4">
    <div class="container position-relative py-2">
        <div class="tk-kicker mb-2">
            <i data-lucide="compass" class="lucide-sm" style="color:#FDBA74;"></i>
            <span>Katalog Acara Tiketin</span>
        </div>
        <h2 class="fw-bold mb-1">Jelajahi Semua Acara</h2>
        <p class="small mb-4" style="color:rgba(255,255,255,0.82);">Temukan seminar, konser, kegiatan pendidikan, festival, dan event komunitas sesuai minat Anda.</p>

        <form action="<?= site_url('events') ?>" method="GET" class="tk-search-bar">
            <div class="row g-2 align-items-center">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center px-2">
                        <i data-lucide="search" class="lucide-md text-muted me-2"></i>
                        <input type="text" name="q" class="form-control" placeholder="Cari judul acara, lokasi..." value="<?= esc($filters['q']) ?>">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 border-start-md">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= esc($cat['slug']) ?>" <?= $filters['category'] === $cat['slug'] ? 'selected' : '' ?>>
                                <?= esc($cat['category_name']) ?> (<?= (int) $cat['event_count'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-2 col-md-5 border-start-md">
                    <select name="city" class="form-select">
                        <option value="">Semua Kota</option>
                        <?php foreach ($cities as $c): ?>
                            <option value="<?= esc($c) ?>" <?= $filters['city'] === $c ? 'selected' : '' ?>><?= esc($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-2 col-md-5 border-start-md">
                    <select name="sort" class="form-select">
                        <option value="date_asc" <?= $filters['sort'] === 'date_asc' ? 'selected' : '' ?>>Tanggal Terdekat</option>
                        <option value="popular" <?= $filters['sort'] === 'popular' ? 'selected' : '' ?>>Paling Populer</option>
                        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                        <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                    </select>
                </div>
                <div class="col-lg-1 col-md-2">
                    <button type="submit" class="btn btn-tk-accent w-100 py-2" title="Terapkan Filter">
                        <i data-lucide="sliders-horizontal" class="lucide-md"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div class="small text-muted tabular-nums">
                Menampilkan <strong class="text-dark"><?= count($events) ?></strong> acara
                <?php if ($filters['q'] !== '' || $filters['category'] !== '' || $filters['city'] !== ''): ?>
                    &bull; <a href="<?= site_url('events') ?>" class="text-decoration-none fw-semibold text-primary">Reset Filter</a>
                <?php endif; ?>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?php
                $basePillParams = array_filter([
                    'q'    => $filters['q'] !== '' ? $filters['q'] : null,
                    'city' => $filters['city'] !== '' ? $filters['city'] : null,
                    'sort' => ($filters['sort'] !== '' && $filters['sort'] !== 'date_asc') ? $filters['sort'] : null,
                ]);
                $allUrl = site_url('events' . (! empty($basePillParams) ? '?' . http_build_query($basePillParams) : ''));
                ?>
                <a href="<?= $allUrl ?>" class="btn btn-sm rounded-pill px-3 <?= $filters['category'] === '' ? 'btn-tk-primary' : 'btn-tk-outline' ?>">Semua</a>
                <?php foreach ($categories as $cat): ?>
                    <?php $catUrl = site_url('events?' . http_build_query(array_merge($basePillParams, ['category' => $cat['slug']]))); ?>
                    <a href="<?= $catUrl ?>" class="btn btn-sm rounded-pill px-3 <?= $filters['category'] === $cat['slug'] ? 'btn-tk-primary' : 'btn-tk-outline' ?>">
                        <?= esc($cat['category_name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (empty($events)): ?>
            <div class="tk-card p-5 text-center">
                <div class="tk-stat-icon tk-stat-icon-primary mx-auto mb-3" style="width:56px;height:56px;">
                    <i data-lucide="calendar-x-2" class="lucide-lg"></i>
                </div>
                <h5 class="fw-bold">Acara Tidak Ditemukan</h5>
                <p class="small text-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="<?= site_url('events') ?>" class="btn btn-tk-primary btn-sm px-4 py-2">Tampilkan Semua Acara</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($events as $ev): ?>
                    <?php
                    $avail    = (int) ($ev['total_available'] ?? 0);
                    $catClass = category_badge_class($ev['category_slug'] ?? $ev['category_name']);
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="tk-event-card">
                            <div class="tk-event-poster">
                                <img src="<?= esc(poster_url($ev['poster'])) ?>" alt="<?= esc($ev['event_name']) ?>">
                                <div class="tk-poster-badge-tl">
                                    <span class="badge-soft <?= $catClass ?>"><?= esc($ev['category_name']) ?></span>
                                </div>
                                <?php if (! empty($ev['is_featured'])): ?>
                                    <div class="tk-poster-badge-tr">
                                        <span class="tk-featured-ribbon"><i data-lucide="star" class="lucide-sm"></i>Unggulan</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <h5 class="tk-event-title mb-2">
                                    <a href="<?= site_url('events/' . $ev['slug']) ?>" class="text-dark text-decoration-none stretched-link">
                                        <?= esc($ev['event_name']) ?>
                                    </a>
                                </h5>
                                <div class="d-grid gap-1 small text-muted mb-3">
                                    <div class="d-flex align-items-center gap-2 tabular-nums">
                                        <i data-lucide="calendar" class="lucide-sm text-primary"></i>
                                        <span><?= format_date_id($ev['event_date'], true) ?></span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 text-truncate">
                                        <i data-lucide="map-pin" class="lucide-sm text-primary"></i>
                                        <span class="text-truncate"><?= esc($ev['venue']) ?>, <?= esc($ev['city']) ?></span>
                                    </div>
                                </div>
                                <div class="tk-stub-footer d-flex justify-content-between align-items-end gap-2">
                                    <div>
                                        <div class="text-muted" style="font-size:0.72rem;">Mulai dari</div>
                                        <div class="fw-bold fs-6 tk-price text-dark">
                                            <?= $ev['min_price'] !== null ? format_rupiah($ev['min_price']) : 'Segera Hadir' ?>
                                        </div>
                                    </div>
                                    <span class="badge-soft <?= quota_badge_class($avail) ?> tabular-nums">
                                        <?= quota_badge_label($avail) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
