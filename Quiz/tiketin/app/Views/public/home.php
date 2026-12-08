<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<?php
$spotlight = $featuredEvents[0] ?? ($popularEvents[0] ?? null);
?>

<!-- Energetic & Trustworthy Customer Hero -->
<section class="tk-hero-editorial py-5">
    <div class="container position-relative py-lg-4">
        <div class="row align-items-center g-5">
            <div class="<?= $spotlight ? 'col-lg-7' : 'col-lg-9' ?>">
                <div class="tk-kicker mb-3">
                    <i data-lucide="sparkles" class="lucide-sm" style="color: #FDBA74;"></i>
                    <span>Platform E-Ticket Resmi Indonesia</span>
                </div>
                <h1 class="display-5 fw-bold mb-3" style="line-height: 1.12;">
                    Temukan &amp; pesan tiket acara terbaik <span style="color: #FDBA74;">tanpa ribet.</span>
                </h1>
                <p class="mb-4" style="color: rgba(255, 255, 255, 0.82); max-width: 560px; font-size: 1rem; line-height: 1.65;">
                    Jelajahi seminar, konser, kegiatan pendidikan, festival, hingga acara komunitas pilihan. Stok terkunci real-time saat checkout, E-Ticket ber-QR Code langsung siap digunakan.
                </p>

                <!-- Floating Search Console -->
                <form action="<?= site_url('events') ?>" method="GET" class="tk-search-bar text-start mt-4">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="d-flex align-items-center px-2">
                                <i data-lucide="search" class="lucide-md text-muted me-2"></i>
                                <input type="text" name="q" class="form-control" placeholder="Cari judul acara atau venue...">
                            </div>
                        </div>
                        <div class="col-md-3 border-start-md">
                            <select name="category" class="form-select">
                                <option value="">Semua Kategori</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= esc($cat['slug']) ?>"><?= esc($cat['category_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 border-start-md">
                            <select name="city" class="form-select">
                                <option value="">Kota</option>
                                <?php foreach ($cities as $c): ?>
                                    <option value="<?= esc($c) ?>"><?= esc($c) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-tk-accent w-100 py-2 text-nowrap d-inline-flex align-items-center justify-content-center gap-1">
                                <span>Cari</span>
                                <i data-lucide="arrow-right" class="lucide-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Trust & Live Metrics Strip -->
                <div class="d-flex flex-wrap gap-4 mt-4 pt-2 tabular-nums" style="font-size:0.84rem; color:rgba(255,255,255,0.84);">
                    <div class="d-inline-flex align-items-center gap-2">
                        <strong class="text-white fs-6"><?= (int) $stats['events'] ?>+</strong>
                        <span>Acara Aktif</span>
                    </div>
                    <div class="d-inline-flex align-items-center gap-2">
                        <strong class="text-white fs-6"><?= (int) $stats['categories'] ?></strong>
                        <span>Kategori Acara</span>
                    </div>
                    <div class="d-inline-flex align-items-center gap-2">
                        <strong class="text-white fs-6"><?= number_format((int) $stats['tickets'], 0, ',', '.') ?>+</strong>
                        <span>Tiket Terjual</span>
                    </div>
                    <div class="d-inline-flex align-items-center gap-1">
                        <i data-lucide="shield-check" class="lucide-sm" style="color:#86EFAC;"></i>
                        <span>QR Anti-Duplikasi</span>
                    </div>
                </div>
            </div>

            <?php if ($spotlight): ?>
                <?php
                $spCatClass = category_badge_class($spotlight['category_slug'] ?? $spotlight['category_name']);
                $spAvail    = (int) ($spotlight['total_available'] ?? 0);
                ?>
                <div class="col-lg-5">
                    <div class="tk-hero-pass">
                        <div class="position-relative" style="aspect-ratio: 16/9; background:#1E293B;">
                            <img src="<?= esc(poster_url($spotlight['poster'])) ?>" alt="<?= esc($spotlight['event_name']) ?>" class="w-100 h-100 object-fit-cover d-block">
                            <div class="tk-poster-badge-tl">
                                <span class="badge-soft <?= $spCatClass ?>"><?= esc($spotlight['category_name']) ?></span>
                            </div>
                            <div class="tk-poster-badge-tr">
                                <span class="tk-featured-ribbon"><i data-lucide="flame" class="lucide-sm"></i>Unggulan</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h5 class="tk-event-title mb-2">
                                <a href="<?= site_url('events/' . $spotlight['slug']) ?>" class="text-dark text-decoration-none stretched-link">
                                    <?= esc($spotlight['event_name']) ?>
                                </a>
                            </h5>
                            <div class="d-grid gap-1 small text-muted">
                                <div class="d-flex align-items-center gap-2 tabular-nums">
                                    <i data-lucide="calendar" class="lucide-sm text-primary"></i>
                                    <span><?= format_date_id($spotlight['event_date'], true) ?> &bull; <?= format_time_wib($spotlight['start_time']) ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2 text-truncate">
                                    <i data-lucide="map-pin" class="lucide-sm text-primary"></i>
                                    <span class="text-truncate"><?= esc($spotlight['venue']) ?>, <?= esc($spotlight['city']) ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="tk-hero-pass-tear px-4 py-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted" style="font-size:0.72rem; font-weight:500;">Mulai dari</div>
                                <div class="fw-bold fs-5 tk-price text-primary">
                                    <?= $spotlight['min_price'] !== null ? format_rupiah($spotlight['min_price']) : 'Segera Hadir' ?>
                                </div>
                            </div>
                            <span class="btn btn-tk-accent btn-sm px-3 py-2 d-inline-flex align-items-center gap-1">
                                <span>Beli Tiket</span>
                                <i data-lucide="arrow-up-right" class="lucide-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 5-Category Event Directory -->
<section class="py-5 border-bottom" style="border-color: var(--tk-border) !important;">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <div class="tk-kicker-dark mb-1">Jelajahi Berdasarkan Minat</div>
                <h3 class="fw-bold mb-0">5 Kategori Acara Utama</h3>
            </div>
            <a href="<?= site_url('events') ?>" class="btn btn-tk-outline btn-sm px-3 d-inline-flex align-items-center gap-1">
                <span>Semua Katalog</span>
                <i data-lucide="arrow-right" class="lucide-sm"></i>
            </a>
        </div>

        <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-5">
            <?php foreach ($categories as $cat): ?>
                <?php
                $themeKey   = category_theme_key($cat['slug'] ?? $cat['category_name']);
                $lucideIcon = category_lucide_icon($cat['icon'] ?: $cat['slug']);
                ?>
                <div class="col">
                    <a href="<?= site_url('events?category=' . urlencode($cat['slug'])) ?>" class="tk-cat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="tk-cat-icon tk-cat-icon-<?= esc($themeKey) ?>">
                                <i data-lucide="<?= esc($lucideIcon) ?>" class="lucide-lg"></i>
                            </span>
                            <i data-lucide="arrow-up-right" class="lucide-sm text-muted"></i>
                        </div>
                        <div>
                            <div class="fw-bold mb-1" style="font-size:0.95rem; line-height:1.3;"><?= esc($cat['category_name']) ?></div>
                            <div class="text-muted tabular-nums" style="font-size:0.78rem;">
                                <?= (int) $cat['event_count'] ?> acara aktif
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Popular Events Grid -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <div class="tk-kicker-dark mb-1">Pilihan Terpopuler</div>
                <h3 class="fw-bold mb-0">Acara Paling Diminati</h3>
            </div>
            <a href="<?= site_url('events?sort=popular') ?>" class="text-decoration-none fw-semibold small text-primary d-inline-flex align-items-center gap-1">
                <span>Lihat Semua Populer</span>
                <i data-lucide="arrow-right" class="lucide-sm"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($popularEvents as $ev): ?>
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
                                    <span><?= format_date_id($ev['event_date'], true) ?> &bull; <?= format_time_wib($ev['start_time']) ?></span>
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
                                <div class="text-end">
                                    <span class="badge-soft <?= quota_badge_class($avail) ?> tabular-nums">
                                        <?= quota_badge_label($avail) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Upcoming Schedule (Agenda Mendatang) -->
<section class="py-5 border-top bg-white" style="border-color: var(--tk-border) !important;">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <div class="tk-kicker-dark mb-1">Jadwal Terdekat</div>
                <h3 class="fw-bold mb-3">Agenda Mendatang</h3>
                <p class="small text-muted mb-4" style="line-height: 1.7;">
                    Setiap pemesanan mengunci kuota secara otomatis selama 15 menit. Setelah pembayaran terverifikasi, E-Ticket ber-QR Code langsung tersedia di akun Anda.
                </p>
                <div class="p-3 rounded-4 border mb-4" style="background: var(--tk-bg-customer);">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="tk-stat-icon tk-stat-icon-primary" style="width:32px;height:32px;border-radius:8px;">
                            <i data-lucide="shield-check" class="lucide-sm"></i>
                        </span>
                        <span class="small fw-semibold">Stok real-time bebas overselling</span>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="tk-stat-icon tk-stat-icon-accent" style="width:32px;height:32px;border-radius:8px;">
                            <i data-lucide="credit-card" class="lucide-sm"></i>
                        </span>
                        <span class="small fw-semibold">QRIS, Virtual Account, E-Wallet &amp; Manual</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="tk-stat-icon tk-stat-icon-success" style="width:32px;height:32px;border-radius:8px;">
                            <i data-lucide="qr-code" class="lucide-sm"></i>
                        </span>
                        <span class="small fw-semibold">E-Ticket PDF &amp; validasi QR instan</span>
                    </div>
                </div>
                <a href="<?= site_url('events?sort=date_asc') ?>" class="btn btn-tk-primary btn-sm px-4 py-2 d-inline-flex align-items-center gap-2">
                    <span>Buka Kalender Lengkap</span>
                    <i data-lucide="arrow-right" class="lucide-sm"></i>
                </a>
            </div>

            <div class="col-lg-8">
                <div class="d-grid gap-3">
                    <?php foreach (array_slice($latestEvents, 0, 5) as $ev): ?>
                        <?php
                        $ts       = strtotime($ev['event_date']);
                        $catClass = category_badge_class($ev['category_slug'] ?? $ev['category_name']);
                        ?>
                        <div class="tk-agenda-row">
                            <div class="row align-items-center gy-2">
                                <div class="col-auto">
                                    <div class="text-center px-3 py-2 tk-date-pill-box tabular-nums">
                                        <div class="font-display fw-bold fs-5 lh-1"><?= date('d', $ts) ?></div>
                                        <div class="text-uppercase fw-semibold mt-1" style="font-size:0.68rem;"><?= date('M Y', $ts) ?></div>
                                    </div>
                                </div>
                                <div class="col min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="badge-soft <?= $catClass ?>"><?= esc($ev['category_name']) ?></span>
                                        <span class="text-muted small d-inline-flex align-items-center gap-1">
                                            <i data-lucide="map-pin" class="lucide-sm"></i><?= esc($ev['city']) ?>
                                        </span>
                                    </div>
                                    <h6 class="fw-bold mb-0 text-truncate">
                                        <a href="<?= site_url('events/' . $ev['slug']) ?>" class="text-dark text-decoration-none stretched-link">
                                            <?= esc($ev['event_name']) ?>
                                        </a>
                                    </h6>
                                    <div class="small text-muted text-truncate tabular-nums">
                                        <?= esc($ev['venue']) ?> &bull; <?= format_time_wib($ev['start_time']) ?>
                                    </div>
                                </div>
                                <div class="col-sm-auto text-sm-end">
                                    <div class="fw-bold tk-price text-dark">
                                        <?= $ev['min_price'] !== null ? format_rupiah($ev['min_price']) : 'Segera' ?>
                                    </div>
                                    <div class="text-primary fw-semibold small d-inline-flex align-items-center gap-1">
                                        <span>Lihat Tiket</span><i data-lucide="chevron-right" class="lucide-sm"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
