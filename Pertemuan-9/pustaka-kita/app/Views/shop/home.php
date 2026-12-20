<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <!-- Hero Section -->
    <section class="pk-hero p-4 p-md-5 mb-5 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="pk-hero-eyebrow mb-2">Kurasi Editorial PustakaKita</div>
                <h1 class="display-5 fw-bold mb-3">Temukan Bacaan yang Menemani Gagasan &amp; Imajinasi Anda.</h1>
                <p class="lead opacity-75 mb-4">
                    Dari rekayasa perangkat lunak, sastra kontemporer, strategi bisnis, hingga sains populer — tersedia dalam edisi Hardcover, Paperback, dan E-Book.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= base_url('/catalog') ?>" class="btn btn-pk-primary btn-lg px-4">
                        <i class="bi bi-compass me-2"></i>Jelajahi Katalog
                    </a>
                    <a href="#featured-books" class="btn btn-outline-light btn-lg px-4">
                        Buku Pilihan Editor
                    </a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-end">
                <div class="p-4 rounded-4" style="background: rgba(253, 251, 247, 0.08); border: 1px solid rgba(253, 251, 247, 0.16);">
                    <i class="bi bi-journal-bookmark-fill display-3" style="color: #F4C0A9;"></i>
                    <p class="mt-3 mb-1 fw-semibold text-white">Pengiriman Aman &amp; Cepat</p>
                    <p class="small opacity-75 mb-0">Kemasan berlapis untuk menjaga setiap sudut buku tetap rapi sampai di rak Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <div>
                <h2 class="h3 fw-bold mb-1">Jelajahi Kategori</h2>
                <p class="text-muted small mb-0">Pilih rak sesuai minat bacaan Anda hari ini.</p>
            </div>
            <a href="<?= base_url('/catalog') ?>" class="small fw-semibold text-decoration-none">Lihat semua &rarr;</a>
        </div>

        <div class="row g-3">
            <?php foreach ($categories as $cat): ?>
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('/catalog?category=' . urlencode($cat['slug'])) ?>" class="pk-category-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge rounded-pill" style="background-color: var(--pk-cream-alt); color: var(--pk-ink);">
                                <?= esc((string) ($cat['book_count'] ?? 0)) ?> Buku
                            </span>
                            <i class="bi bi-arrow-up-right text-muted"></i>
                        </div>
                        <h6 class="font-serif fw-bold mb-1"><?= esc($cat['name']) ?></h6>
                        <p class="small text-muted mb-0 text-truncate"><?= esc($cat['description'] ?? '') ?></p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Featured Books -->
    <section id="featured-books" class="mb-5">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <div>
                <h2 class="h3 fw-bold mb-1">Pilihan Editor</h2>
                <p class="text-muted small mb-0">Judul-judul unggulan yang paling direkomendasikan bulan ini.</p>
            </div>
            <a href="<?= base_url('/catalog') ?>" class="small fw-semibold text-decoration-none">Lihat katalog &rarr;</a>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredBooks as $book): ?>
                <div class="col-sm-6 col-lg-3">
                    <?= view('shop/_book_card', ['book' => $book]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Latest Books -->
    <section class="mb-4">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <div>
                <h2 class="h3 fw-bold mb-1">Koleksi Terbaru</h2>
                <p class="text-muted small mb-0">Jelajahi seluruh judul buku yang tersedia di PustakaKita.</p>
            </div>
            <a href="<?= base_url('/catalog') ?>" class="btn btn-sm btn-pk-outline">Semua Buku</a>
        </div>

        <div class="row g-4">
            <?php foreach ($latestBooks as $book): ?>
                <div class="col-sm-6 col-lg-3">
                    <?= view('shop/_book_card', ['book' => $book]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
