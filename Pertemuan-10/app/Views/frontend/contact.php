<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-clean p-4 p-md-5">
            <span class="badge bg-primary-subtle text-primary mb-2">Kontak &amp; Informasi</span>
            <h1 class="h3 fw-bold mb-3">Hubungi Tim ShopEase</h1>
            <p class="text-muted small mb-4">Berikut informasi kontak simulasi untuk keperluan demonstrasi aplikasi pembelajaran ShopEase.</p>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="fw-bold mb-1"><i class="bi bi-envelope text-primary me-2"></i>Email Dukungan</div>
                        <div class="small text-muted">support@shopease.test</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="fw-bold mb-1"><i class="bi bi-telephone text-primary me-2"></i>Telepon / WhatsApp</div>
                        <div class="small text-muted">0812-0000-0001 (Simulasi)</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="border rounded-3 p-3">
                        <div class="fw-bold mb-1"><i class="bi bi-geo-alt text-primary me-2"></i>Alamat Toko</div>
                        <div class="small text-muted">Jl. Teknik Kimia, Kampus ITS Sukolilo, Surabaya, Jawa Timur 60111</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
