<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="card-clean p-4 p-md-5 mb-4">
    <span class="badge bg-primary-subtle text-primary mb-2">Tentang Aplikasi</span>
    <h1 class="h2 fw-bold mb-3">ShopEase — Aplikasi Toko Online Berbasis CodeIgniter 4</h1>
    <p class="text-secondary mb-4">
        ShopEase dikembangkan sebagai proyek bertahap pada mata kuliah <strong>Pemrograman Berbasis Kerangka Kerja (PBKK)</strong>.
        Pada <strong>Pertemuan 10</strong>, fokus pengembangan berada pada arsitektur <strong>Routing</strong>, <strong>Controller</strong>,
        <strong>View Layouts</strong>, serta perancangan antarmuka responsif menggunakan Bootstrap 5.3 dan <code>DummyCatalog</code> tanpa database.
    </p>

    <div class="row g-3">
        <div class="col-sm-4">
            <div class="stat-card text-center">
                <div class="h3 fw-bold text-primary mb-1"><?= (int) $stats['activeProducts'] ?></div>
                <div class="small text-muted">Produk Aktif di Katalog</div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="stat-card text-center">
                <div class="h3 fw-bold text-primary mb-1"><?= (int) $stats['totalCategories'] ?></div>
                <div class="small text-muted">Kategori Pilihan</div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="stat-card text-center">
                <div class="h3 fw-bold text-primary mb-1"><?= (int) $stats['totalStock'] ?></div>
                <div class="small text-muted">Total Stok Simulasi</div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
