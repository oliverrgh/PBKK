<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <h1 class="h2 fw-bold mb-1">Checkout Pesanan</h1>
    <p class="text-muted mb-4">Lengkapi informasi pengiriman dan metode pembayaran Anda.</p>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card pk-card p-4">
                <h5 class="font-serif fw-bold mb-3">Detail Pengiriman &amp; Pembayaran</h5>
                <form action="<?= base_url('/checkout/process') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="recipient_name" class="form-label small fw-semibold">Nama Penerima</label>
                        <input type="text" id="recipient_name" name="recipient_name" class="form-control"
                               value="<?= esc(old('recipient_name', $user['name'] ?? '')) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                        <input type="text" id="phone" name="phone" class="form-control"
                               value="<?= esc(old('phone', $user['phone'] ?? '')) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="shipping_address" class="form-label small fw-semibold">Alamat Pengiriman Lengkap</label>
                        <textarea id="shipping_address" name="shipping_address" rows="3" class="form-control" required><?= esc(old('shipping_address', $user['address'] ?? '')) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="payment_method" class="form-label small fw-semibold">Metode Pembayaran</label>
                        <select id="payment_method" name="payment_method" class="form-select" required>
                            <?php
                                $methods = ['Transfer Bank', 'E-Wallet (QRIS)', 'Virtual Account', 'COD'];
                                $selectedMethod = old('payment_method', 'Transfer Bank');
                            ?>
                            <?php foreach ($methods as $method): ?>
                                <option value="<?= esc($method) ?>" <?= $selectedMethod === $method ? 'selected' : '' ?>>
                                    <?= esc($method) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label small fw-semibold">Catatan Pesanan (Opsional)</label>
                        <textarea id="notes" name="notes" rows="2" class="form-control" placeholder="Contoh: Bungkus bubble wrap ekstra, kirim sore hari..."><?= esc(old('notes')) ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="<?= base_url('/cart') ?>" class="btn btn-pk-outline">&larr; Kembali ke Keranjang</a>
                        <button type="submit" class="btn btn-pk-primary btn-lg px-4">
                            <i class="bi bi-check2-circle me-1"></i> Buat Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card pk-card p-4">
                <h5 class="font-serif fw-bold mb-3">Ringkasan Pesanan</h5>
                <ul class="list-group list-group-flush mb-3">
                    <?php foreach ($items as $item): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-start">
                            <div class="me-3">
                                <div class="fw-semibold small"><?= esc($item['book']['title']) ?></div>
                                <div class="small text-muted">
                                    <?= esc($item['book']['format']) ?> &times; <?= esc((string) $item['quantity']) ?>
                                </div>
                            </div>
                            <span class="fw-semibold small text-nowrap"><?= esc(format_rupiah($item['subtotal'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                    <span class="fw-bold">Total Pembayaran</span>
                    <span class="fs-5 fw-bold" style="color: var(--pk-terracotta);"><?= esc(format_rupiah($total)) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
