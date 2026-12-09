<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-4"><i class="bi bi-bag-check me-2 text-primary"></i>Checkout Pesanan</h1>

<div class="row g-4">
    <div class="col-lg-7">
        <!-- Address Selection & Checkout Form -->
        <form action="<?= site_url('checkout/process') ?>" method="post" id="checkoutForm">
            <?= csrf_field() ?>
            <input type="hidden" name="checkout_token" value="<?= esc($checkoutToken) ?>">

            <div class="card-clean p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">1. Alamat Pengiriman</h2>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#newAddressForm">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Alamat Baru
                    </button>
                </div>

                <?php if (empty($addresses)) : ?>
                    <div class="alert alert-warning small mb-0">
                        <i class="bi bi-geo-alt-fill me-1"></i>Anda belum memiliki alamat tersimpan. Silakan tambah alamat baru di bawah terlebih dahulu.
                    </div>
                <?php else : ?>
                    <div class="vstack gap-2">
                        <?php foreach ($addresses as $index => $addr) : ?>
                            <label class="border rounded-3 p-3 d-flex gap-3 align-items-start cursor-pointer bg-light bg-opacity-50">
                                <input class="form-check-input mt-1" type="radio" name="address_id" value="<?= (int) $addr['id'] ?>" <?= ($index === 0 || (int) $addr['is_default'] === 1) ? 'checked' : '' ?> required>
                                <div class="small">
                                    <div class="fw-bold text-dark">
                                        <?= esc($addr['recipient_name']) ?>
                                        <span class="text-muted fw-normal">(&#9742; <?= esc($addr['phone']) ?>)</span>
                                        <?php if ((int) $addr['is_default'] === 1) : ?>
                                            <span class="badge bg-primary-subtle text-primary ms-1">Utama</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-secondary mt-1">
                                        <?= esc($addr['address']) ?>, <?= esc($addr['city']) ?>, <?= esc($addr['province']) ?> <?= esc($addr['postal_code']) ?>
                                    </div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card-clean p-4 mb-4">
                <h2 class="h5 fw-bold mb-3">2. Metode Pembayaran (Transfer Manual)</h2>
                <div class="vstack gap-2">
                    <?php $firstMethod = true; ?>
                    <?php foreach ($paymentMethods as $methodName => $accountDetail) : ?>
                        <label class="border rounded-3 p-3 d-flex gap-3 align-items-start">
                            <input class="form-check-input mt-1" type="radio" name="payment_method" value="<?= esc($methodName) ?>" <?= $firstMethod ? 'checked' : '' ?> required>
                            <div>
                                <div class="fw-semibold text-dark"><?= esc($methodName) ?></div>
                                <div class="small text-muted"><?= esc($accountDetail) ?></div>
                            </div>
                        </label>
                        <?php $firstMethod = false; ?>
                    <?php endforeach; ?>
                </div>
                <div class="form-text mt-2">Setelah membuat pesanan, Anda dapat mengunggah bukti transfer pada halaman detail pesanan.</div>
            </div>

            <div class="card-clean p-4 mb-4">
                <h2 class="h5 fw-bold mb-3">3. Catatan Pesanan (Opsional)</h2>
                <label for="notes" class="form-label visually-hidden">Catatan Pesanan</label>
                <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Contoh: Warna pilihan, instruksi pengiriman, dll."><?= old('notes') ?></textarea>
            </div>
        </form>

        <!-- Collapsible Add Address Form -->
        <div class="collapse <?= empty($addresses) ? 'show' : '' ?>" id="newAddressForm">
            <div class="card-clean p-4 border-primary border-opacity-25">
                <h3 class="h6 fw-bold mb-3"><i class="bi bi-geo-alt me-1 text-primary"></i>Tambah Alamat Pengiriman Baru</h3>
                <form action="<?= site_url('checkout/address') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="recipient_name" class="form-label small fw-semibold">Nama Penerima *</label>
                            <input type="text" id="recipient_name" name="recipient_name" class="form-control" value="<?= old('recipient_name') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="addr_phone" class="form-label small fw-semibold">Nomor Telepon *</label>
                            <input type="text" id="addr_phone" name="phone" class="form-control" value="<?= old('phone') ?>" required>
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label small fw-semibold">Alamat Lengkap *</label>
                            <textarea id="address" name="address" rows="2" class="form-control" required><?= old('address') ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label for="city" class="form-label small fw-semibold">Kota / Kabupaten *</label>
                            <input type="text" id="city" name="city" class="form-control" value="<?= old('city') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="province" class="form-label small fw-semibold">Provinsi *</label>
                            <input type="text" id="province" name="province" class="form-control" value="<?= old('province') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="postal_code" class="form-label small fw-semibold">Kode Pos *</label>
                            <input type="text" id="postal_code" name="postal_code" class="form-control" value="<?= old('postal_code') ?>" required>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_default" name="is_default" value="1" checked>
                                <label class="form-check-label small" for="is_default">Jadikan alamat utama</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-outline-primary btn-sm px-4">Simpan Alamat</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Order Summary Column -->
    <div class="col-lg-5">
        <div class="card-clean p-4 sticky-top" style="top: 88px;">
            <h2 class="h5 fw-bold mb-3">Ringkasan Pesanan</h2>
            <div class="vstack gap-3 mb-3">
                <?php foreach ($summary['items'] as $snap) : ?>
                    <div class="d-flex justify-content-between align-items-start gap-2 small">
                        <div>
                            <div class="fw-semibold text-dark"><?= esc($snap['product_name']) ?></div>
                            <div class="text-muted"><?= (int) $snap['quantity'] ?> &times; <?= format_rupiah($snap['price']) ?></div>
                        </div>
                        <div class="fw-semibold text-nowrap"><?= format_rupiah($snap['subtotal']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-2 small">
                <span class="text-muted">Subtotal</span>
                <span class="fw-semibold"><?= format_rupiah($summary['subtotal']) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2 small">
                <span class="text-muted">Ongkos Kirim</span>
                <span class="fw-semibold">
                    <?= (float) $summary['shipping_cost'] == 0.0 ? '<span class="text-success">Gratis</span>' : format_rupiah($summary['shipping_cost']) ?>
                </span>
            </div>
            <hr>
            <div class="d-flex justify-content-between fs-5 fw-bold mb-4">
                <span>Total Pembayaran</span>
                <span class="text-primary"><?= format_rupiah($summary['total']) ?></span>
            </div>

            <button type="submit" form="checkoutForm" id="confirmOrderBtn" class="btn btn-primary w-100 py-2 fw-semibold" <?= empty($addresses) ? 'disabled' : '' ?>>
                <i class="bi bi-shield-lock-fill me-2"></i>Konfirmasi & Buat Pesanan
            </button>
            <a href="<?= site_url('cart') ?>" class="btn btn-outline-secondary btn-sm w-100 mt-2">Kembali ke Keranjang</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('checkoutForm')?.addEventListener('submit', function () {
    const btn = document.getElementById('confirmOrderBtn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses Pesanan...';
    }
});
</script>
<?= $this->endSection() ?>
