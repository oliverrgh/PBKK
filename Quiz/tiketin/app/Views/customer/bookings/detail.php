<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <a href="<?= site_url('customer/bookings') ?>" class="small text-decoration-none text-primary fw-medium d-inline-flex align-items-center gap-1">
                    <i data-lucide="arrow-left" class="lucide-sm"></i><span>Kembali ke Riwayat Booking</span>
                </a>
                <h3 class="fw-bold mt-1 mb-0">Booking <span class="font-mono-tk text-primary">#<?= esc($booking['booking_code']) ?></span></h3>
            </div>
            <span class="badge-soft <?= status_badge_class($booking['status']) ?> fs-6 px-3 py-2">
                <?= status_label_id($booking['status']) ?>
            </span>
        </div>

        <?php if ($booking['status'] === 'pending' && ! empty($booking['expired_at'])): ?>
            <div class="tk-countdown-box p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-3">
                    <i data-lucide="hourglass" class="lucide-lg"></i>
                    <div>
                        <div class="fw-bold small">Selesaikan Pembayaran Sebelum Reservasi Kedaluwarsa</div>
                        <div style="font-size:0.8rem;">Batas waktu: <strong class="tabular-nums"><?= format_datetime_id($booking['expired_at']) ?></strong> — stok otomatis dilepaskan jika melewati batas waktu.</div>
                    </div>
                </div>
                <div class="fw-bold font-mono-tk fs-4 px-3 py-1 bg-white rounded-3 border text-dark" id="bookingCountdown" data-expires="<?= strtotime($booking['expired_at']) * 1000 ?>">--:--</div>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Left: Summary + Payment Flow -->
            <div class="col-lg-7">
                <!-- Event & Ticket Summary -->
                <div class="tk-card p-4 mb-4">
                    <div class="d-flex gap-3 align-items-center mb-3 pb-3 border-bottom">
                        <img src="<?= esc(poster_url($booking['poster'])) ?>" alt="<?= esc($booking['event_name']) ?>" class="rounded-3 object-fit-cover flex-shrink-0" style="width:112px;height:72px;">
                        <div class="min-w-0">
                            <span class="badge-soft <?= category_badge_class($booking['category_name']) ?> mb-1"><?= esc($booking['category_name']) ?></span>
                            <h5 class="fw-bold mb-1"><?= esc($booking['event_name']) ?></h5>
                            <div class="small text-muted tabular-nums">
                                <i data-lucide="calendar" class="lucide-sm me-1"></i><?= format_date_id($booking['event_date'], true) ?> (<?= format_time_wib($booking['start_time']) ?>) &bull; <?= esc($booking['venue']) ?>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mb-3">
                        <table class="table tk-table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Kategori Tiket</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td class="fw-medium"><?= esc($item['ticket_name_snapshot']) ?></td>
                                        <td class="text-end tabular-nums"><?= (int) $item['quantity'] ?></td>
                                        <td class="text-end tabular-nums"><?= format_rupiah($item['unit_price']) ?></td>
                                        <td class="text-end fw-semibold tabular-nums"><?= format_rupiah($item['subtotal']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="rounded-3 p-3 small border" style="background: var(--tk-bg-customer);">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Subtotal</span>
                            <span class="tabular-nums"><?= format_rupiah($booking['subtotal']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Biaya Admin</span>
                            <span class="tabular-nums"><?= format_rupiah($booking['admin_fee']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Diskon</span>
                            <span class="tabular-nums">-<?= format_rupiah($booking['discount']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 border-top fw-bold fs-6 text-primary">
                            <span>Total Tagihan</span>
                            <span class="tk-price"><?= format_rupiah($booking['total_amount']) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Payment Section if Pending -->
                <?php if ($booking['status'] === 'pending'): ?>
                    <?php if ($activePayment): ?>
                        <div class="tk-card p-4 mb-4" style="border: 1.5px solid var(--tk-primary);">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                                    <i data-lucide="shield-check" class="lucide-md text-primary"></i>
                                    <span>Instruksi &amp; Simulator Payment Gateway</span>
                                </h6>
                                <span class="badge-soft badge-soft-warning">Menunggu Konfirmasi</span>
                            </div>

                            <div class="p-3 rounded-3 border mb-3 small" style="background: var(--tk-bg-customer);">
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <div class="text-muted">Referensi Pembayaran</div>
                                        <div class="fw-bold font-mono-tk"><?= esc($activePayment['payment_reference']) ?></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Metode / Channel</div>
                                        <div class="fw-bold"><?= payment_method_label($activePayment['payment_method']) ?> — <?= esc($activePayment['payment_channel']) ?></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Nominal Tagihan</div>
                                        <div class="fw-bold text-primary fs-6 tk-price"><?= format_rupiah($activePayment['amount']) ?></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted">Nomor VA / QR Code Ref</div>
                                        <div class="fw-bold font-mono-tk">8808 <?= esc(substr(preg_replace('/\D/', '', md5($activePayment['payment_reference'])), 0, 12)) ?></div>
                                    </div>
                                </div>
                            </div>

                            <?php if ($activePayment['payment_method'] === 'manual_transfer'): ?>
                                <div class="alert border-0 rounded-3 small mb-0" style="background: var(--tk-primary-soft); color: var(--tk-primary);">
                                    <i data-lucide="info" class="lucide-sm me-1"></i>
                                    Konfirmasi manual Anda telah dikirim. Silakan tunggu verifikasi dari Admin atau Event Organizer (atau uji melalui portal Admin &rarr; Pembayaran).
                                </div>
                            <?php else: ?>
                                <div class="p-3 rounded-3 border bg-white mb-0">
                                    <div class="fw-bold small text-primary mb-1 d-flex align-items-center gap-1">
                                        <i data-lucide="cpu" class="lucide-sm"></i>Payment Gateway Sandbox Webhook Simulator
                                    </div>
                                    <p class="text-muted mb-3" style="font-size:0.8rem;">
                                        Klik tombol di bawah untuk mengirim callback webhook terverifikasi HMAC-SHA256 secara otomatis (sama seperti notifikasi dari Midtrans/Xendit).
                                    </p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <form action="<?= site_url('customer/payments/' . $activePayment['id'] . '/simulate') ?>" method="POST" class="m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="outcome" value="paid">
                                            <button type="submit" class="btn btn-success btn-sm px-3 fw-semibold d-inline-flex align-items-center gap-1">
                                                <i data-lucide="check-circle-2" class="lucide-sm"></i><span>Simulasikan Pembayaran Sukses (Paid)</span>
                                            </button>
                                        </form>
                                        <form action="<?= site_url('customer/payments/' . $activePayment['id'] . '/simulate') ?>" method="POST" class="m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="outcome" value="failed">
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Simulasikan Gagal</button>
                                        </form>
                                        <form action="<?= site_url('customer/payments/' . $activePayment['id'] . '/simulate') ?>" method="POST" class="m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="outcome" value="expired">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm">Simulasikan Expired</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Choose / Retry Payment Method Form -->
                    <div class="tk-card p-4 mb-4">
                        <h6 class="fw-bold mb-1"><?= $activePayment ? 'Atau Buat Percobaan Pembayaran Baru' : 'Pilih Metode Pembayaran' ?></h6>
                        <p class="text-muted small mb-3">Satu booking mendukung beberapa percobaan pembayaran; hanya satu pembayaran sukses yang menyelesaikan transaksi.</p>

                        <form action="<?= site_url('customer/payments') ?>" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="hidden" name="booking_code" value="<?= esc($booking['booking_code']) ?>">
                            <input type="hidden" name="payment_channel" id="paymentChannelInput" value="QRIS Dynamic">

                            <div class="row g-2 mb-3">
                                <div class="col-sm-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pmQris" value="qris" data-channel="QRIS Dynamic" checked>
                                    <label class="tk-pay-option" for="pmQris">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="tk-stat-icon tk-stat-icon-primary" style="width:38px;height:38px;"><i data-lucide="qr-code" class="lucide-md"></i></span>
                                            <div>
                                                <div class="fw-bold small">QRIS Instan</div>
                                                <div class="text-muted" style="font-size:0.75rem;">Verifikasi otomatis sandbox</div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-sm-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pmVa" value="virtual_account" data-channel="BCA Virtual Account">
                                    <label class="tk-pay-option" for="pmVa">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="tk-stat-icon tk-stat-icon-primary" style="width:38px;height:38px;"><i data-lucide="landmark" class="lucide-md"></i></span>
                                            <div>
                                                <div class="fw-bold small">Virtual Account</div>
                                                <div class="text-muted" style="font-size:0.75rem;">BCA / Mandiri / BNI / BRI</div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-sm-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pmWallet" value="e_wallet" data-channel="GoPay / OVO / DANA">
                                    <label class="tk-pay-option" for="pmWallet">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="tk-stat-icon tk-stat-icon-teal" style="width:38px;height:38px;"><i data-lucide="wallet" class="lucide-md"></i></span>
                                            <div>
                                                <div class="fw-bold small">E-Wallet</div>
                                                <div class="text-muted" style="font-size:0.75rem;">GoPay, OVO, DANA, ShopeePay</div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-sm-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pmManual" value="manual_transfer" data-channel="Transfer Bank Manual">
                                    <label class="tk-pay-option" for="pmManual">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="tk-stat-icon tk-stat-icon-warning" style="width:38px;height:38px;"><i data-lucide="upload" class="lucide-md"></i></span>
                                            <div>
                                                <div class="fw-bold small">Konfirmasi Manual</div>
                                                <div class="text-muted" style="font-size:0.75rem;">Upload bukti transfer</div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div id="manualProofWrap" class="mb-3 d-none p-3 rounded-3 border" style="background: var(--tk-bg-customer);">
                                <label class="form-label small fw-semibold">Upload Bukti Transfer (Wajib — JPG/PNG/PDF, maks 2 MB)</label>
                                <input type="file" name="proof_file" id="proofFileInput" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.pdf">
                                <div class="text-muted mt-1" style="font-size:0.75rem;">Transfer ke Bank BCA 123-456-7890 a.n. PT Tiketin Nusantara.</div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-tk-accent px-4 py-2 d-inline-flex align-items-center gap-2">
                                    <i data-lucide="credit-card" class="lucide-sm"></i><span>Checkout &amp; Buat Pembayaran</span>
                                </button>
                            </div>
                        </form>
                    </div>
                <?php elseif ($booking['status'] === 'paid' && ! empty($tickets)): ?>
                    <div class="tk-card p-4 mb-4" style="border-color: var(--tk-success);">
                        <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
                            <div>
                                <h6 class="fw-bold mb-1 d-flex align-items-center gap-2" style="color: var(--tk-success);">
                                    <i data-lucide="badge-check" class="lucide-md"></i>
                                    <span>Pembayaran Terverifikasi — E-Ticket Tersedia!</span>
                                </h6>
                                <p class="small text-muted mb-0">Tunjukkan QR Code di bawah atau unduh PDF saat check-in di lokasi acara.</p>
                            </div>
                            <a href="<?= site_url('customer/tickets') ?>" class="btn btn-sm btn-tk-primary">Semua E-Ticket</a>
                        </div>
                        <div class="d-grid gap-2">
                            <?php foreach ($tickets as $t): ?>
                                <div class="p-3 rounded-3 border d-flex flex-wrap justify-content-between align-items-center gap-2" style="background: var(--tk-bg-customer);">
                                    <div>
                                        <div class="fw-bold small">
                                            <span class="font-mono-tk text-primary"><?= esc($t['ticket_code']) ?></span> &bull; <?= esc($t['attendee_name']) ?>
                                        </div>
                                        <span class="badge-soft <?= status_badge_class($t['status']) ?> mt-1"><?= status_label_id($t['status']) ?></span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="<?= site_url('customer/tickets/' . $t['ticket_code']) ?>" class="btn btn-sm btn-tk-primary d-inline-flex align-items-center gap-1">
                                            <i data-lucide="qr-code" class="lucide-sm"></i><span>Lihat QR</span>
                                        </a>
                                        <a href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn btn-sm btn-tk-outline d-inline-flex align-items-center gap-1">
                                            <i data-lucide="file-down" class="lucide-sm"></i><span>Unduh PDF</span>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right: Buyer Details & Payment History -->
            <div class="col-lg-5">
                <div class="tk-card p-4 mb-4">
                    <h6 class="fw-bold mb-3">Informasi Pemesan</h6>
                    <dl class="row small mb-0">
                        <dt class="col-5 text-muted fw-normal mb-2">Nama Pemesan</dt>
                        <dd class="col-7 fw-semibold mb-2"><?= esc($booking['customer_name']) ?></dd>
                        <dt class="col-5 text-muted fw-normal mb-2">Email</dt>
                        <dd class="col-7 mb-2"><?= esc($booking['customer_email']) ?></dd>
                        <dt class="col-5 text-muted fw-normal mb-2">No. HP / WA</dt>
                        <dd class="col-7 mb-2 tabular-nums"><?= esc($booking['customer_phone'] ?: '-') ?></dd>
                        <dt class="col-5 text-muted fw-normal mb-0">Tanggal Pesan</dt>
                        <dd class="col-7 mb-0 tabular-nums"><?= format_datetime_id($booking['booking_date']) ?></dd>
                    </dl>

                    <?php if ($booking['status'] === 'pending'): ?>
                        <hr class="my-3">
                        <form action="<?= site_url('customer/bookings/' . $booking['booking_code'] . '/cancel') ?>" method="POST" onsubmit="return confirm('Batalkan booking ini dan lepaskan kuota tiket?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-inline-flex align-items-center justify-content-center gap-1">
                                <i data-lucide="x-circle" class="lucide-sm"></i><span>Batalkan Booking</span>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

                <div class="tk-card p-4">
                    <h6 class="fw-bold mb-3">Histori Percobaan Pembayaran</h6>
                    <?php if (empty($payments)): ?>
                        <div class="small text-muted text-center py-3">Belum ada transaksi pembayaran dibuat.</div>
                    <?php else: ?>
                        <div class="d-grid gap-2">
                            <?php foreach ($payments as $p): ?>
                                <div class="p-3 rounded-3 border small" style="background: var(--tk-bg-customer);">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold font-mono-tk"><?= esc($p['payment_reference']) ?></span>
                                        <span class="badge-soft <?= status_badge_class($p['payment_status']) ?>"><?= status_label_id($p['payment_status']) ?></span>
                                    </div>
                                    <div class="text-muted tabular-nums"><?= payment_method_label($p['payment_method']) ?> &bull; <strong class="text-dark"><?= format_rupiah($p['amount']) ?></strong></div>
                                    <div class="text-muted tabular-nums" style="font-size:0.74rem;"><?= format_datetime_id($p['created_at']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
(() => {
    const radios = document.querySelectorAll('input[name="payment_method"]');
    const channelInp = document.getElementById('paymentChannelInput');
    const proofWrap = document.getElementById('manualProofWrap');
    const proofInput = document.getElementById('proofFileInput');
    radios.forEach(r => {
        r.addEventListener('change', () => {
            if (channelInp) channelInp.value = r.dataset.channel || '';
            const isManual = r.value === 'manual_transfer';
            if (proofWrap) proofWrap.classList.toggle('d-none', !isManual);
            if (proofInput) proofInput.required = isManual;
        });
    });

    const cd = document.getElementById('bookingCountdown');
    if (cd) {
        const exp = parseInt(cd.dataset.expires, 10);
        let reloaded = false;
        const tick = () => {
            const diff = Math.max(0, Math.floor((exp - Date.now()) / 1000));
            const m = String(Math.floor(diff / 60)).padStart(2, '0');
            const s = String(diff % 60).padStart(2, '0');
            cd.textContent = `${m}:${s}`;
            if (diff <= 0) {
                cd.textContent = '00:00';
                cd.classList.add('text-danger');
                if (!reloaded) {
                    reloaded = true;
                    setTimeout(() => window.location.reload(), 1500);
                }
            }
        };
        tick();
        setInterval(tick, 1000);
    }
})();
</script>
<?= $this->endSection() ?>
