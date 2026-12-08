<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<?php
$eventCatClass = category_badge_class($event['category_slug'] ?? $event['category_name']);
?>

<!-- Event Header Band -->
<section class="tk-hero-editorial py-4 py-lg-5">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0" style="--bs-breadcrumb-divider-color: rgba(255,255,255,0.45);">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-decoration-none" style="color:rgba(255,255,255,0.82);">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('events') ?>" class="text-decoration-none" style="color:rgba(255,255,255,0.82);">Jelajahi Acara</a></li>
                <li class="breadcrumb-item active" style="color:#FDBA74;"><?= esc($event['category_name']) ?></li>
            </ol>
        </nav>

        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge-soft <?= $eventCatClass ?>"><?= esc($event['category_name']) ?></span>
                    <span class="badge-soft" style="background: rgba(255,255,255,0.16); color: #FFFFFF;">
                        <i data-lucide="map-pin" class="lucide-sm"></i><?= esc($event['city']) ?>
                    </span>
                </div>
                <h1 class="fw-bold mb-3" style="font-size: clamp(1.75rem, 3vw, 2.45rem); line-height:1.18;"><?= esc($event['event_name']) ?></h1>
                <div class="d-flex flex-wrap gap-4 small tabular-nums" style="color:rgba(255,255,255,0.88);">
                    <div class="d-inline-flex align-items-center gap-2">
                        <i data-lucide="calendar" class="lucide-sm" style="color:#FDBA74;"></i>
                        <span><?= format_date_id($event['event_date'], true) ?></span>
                    </div>
                    <div class="d-inline-flex align-items-center gap-2">
                        <i data-lucide="clock" class="lucide-sm" style="color:#FDBA74;"></i>
                        <span><?= format_time_wib($event['start_time']) ?> – <?= format_time_wib($event['end_time']) ?></span>
                    </div>
                    <div class="d-inline-flex align-items-center gap-2">
                        <i data-lucide="building-2" class="lucide-sm" style="color:#FDBA74;"></i>
                        <span><?= esc($event['venue']) ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="rounded-4 overflow-hidden shadow" style="aspect-ratio:16/9; border: 1px solid rgba(255,255,255,0.2);">
                    <img src="<?= esc(poster_url($event['poster'])) ?>" alt="<?= esc($event['event_name']) ?>" class="w-100 h-100 object-fit-cover d-block">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Left Column: Info & Description -->
            <div class="col-lg-7">
                <div class="tk-card p-4 p-lg-5 mb-4">
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border h-100" style="background:var(--tk-bg-customer);">
                                <div class="text-muted small fw-semibold mb-1 d-flex align-items-center gap-1">
                                    <i data-lucide="map-pin" class="lucide-sm text-primary"></i>Lokasi Venue
                                </div>
                                <div class="fw-bold text-dark small"><?= esc($event['venue']) ?></div>
                                <div class="text-muted small mt-1"><?= esc($event['address'] ?: $event['city']) ?></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border h-100" style="background:var(--tk-bg-customer);">
                                <div class="text-muted small fw-semibold mb-1 d-flex align-items-center gap-1">
                                    <i data-lucide="badge-check" class="lucide-sm text-primary"></i>Penyelenggara
                                </div>
                                <div class="fw-bold text-dark small"><?= esc($event['organizer_name']) ?></div>
                                <div class="text-muted small mt-1">Official Verified Organizer</div>
                            </div>
                        </div>
                    </div>

                    <div class="tk-kicker-dark mb-1">Tentang Acara</div>
                    <h4 class="fw-bold mb-3">Deskripsi &amp; Informasi</h4>
                    <div class="text-secondary" style="line-height: 1.85; white-space: pre-line; font-size:0.95rem;">
                        <?= esc($event['description']) ?>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Ticket Tier Selector & Order Summary -->
            <div class="col-lg-5">
                <div class="tk-card p-4 position-sticky" style="top: 84px;">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <div class="tk-kicker-dark" style="font-size:0.7rem;">Pemesanan Tiket</div>
                            <h5 class="fw-bold mb-0">Pilih Kategori Tiket</h5>
                        </div>
                        <span class="badge-soft badge-soft-warning">
                            <i data-lucide="clock" class="lucide-sm"></i>15 mnt
                        </span>
                    </div>

                    <form action="<?= site_url('customer/bookings') ?>" method="POST" id="bookingForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">

                        <div class="d-grid gap-3 mb-4">
                            <?php if (empty($ticketCategories)): ?>
                                <div class="alert alert-light border text-center small mb-0 rounded-3">Belum ada kategori tiket untuk acara ini.</div>
                            <?php endif; ?>

                            <?php foreach ($ticketCategories as $tc): ?>
                                <?php
                                $avail       = (int) $tc['available_qty'];
                                $purchasable = (bool) $tc['is_purchasable'];
                                $maxAllowed  = min($avail, (int) $tc['max_per_order']);
                                ?>
                                <div class="tk-tier-card <?= $purchasable ? '' : 'is-disabled' ?>" id="tier-card-<?= (int) $tc['id'] ?>">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                        <div>
                                            <div class="fw-bold text-dark"><?= esc($tc['ticket_name']) ?></div>
                                            <?php if (! empty($tc['description'])): ?>
                                                <div class="text-muted" style="font-size:0.8rem;"><?= esc($tc['description']) ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($tc['status'] !== 'active'): ?>
                                            <span class="badge-soft badge-soft-secondary">Nonaktif</span>
                                        <?php elseif ($avail <= 0): ?>
                                            <span class="badge-soft badge-soft-danger">Habis</span>
                                        <?php elseif (! $tc['within_sale_period']): ?>
                                            <span class="badge-soft badge-soft-warning">Tutup</span>
                                        <?php else: ?>
                                            <span class="badge-soft <?= quota_badge_class($avail) ?> tabular-nums"><?= quota_badge_label($avail) ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                                        <div>
                                            <div class="fw-bold fs-6 tk-price text-primary"><?= format_rupiah($tc['price']) ?></div>
                                            <div class="text-muted tabular-nums" style="font-size:0.72rem;">Maks. <?= (int) $tc['max_per_order'] ?> tiket/order</div>
                                        </div>

                                        <?php if ($purchasable): ?>
                                            <div class="tk-stepper">
                                                <button type="button" class="tk-stepper-btn js-qty-dec" data-target="qty-<?= (int) $tc['id'] ?>" aria-label="Kurangi tiket">−</button>
                                                <input type="number"
                                                       name="quantities[<?= (int) $tc['id'] ?>]"
                                                       id="qty-<?= (int) $tc['id'] ?>"
                                                       class="tk-stepper-input tabular-nums js-ticket-qty"
                                                       value="0" min="0" max="<?= $maxAllowed ?>"
                                                       data-card="tier-card-<?= (int) $tc['id'] ?>"
                                                       data-price="<?= (float) $tc['price'] ?>"
                                                       data-name="<?= esc($tc['ticket_name']) ?>">
                                                <button type="button" class="tk-stepper-btn js-qty-inc" data-target="qty-<?= (int) $tc['id'] ?>" aria-label="Tambah tiket">+</button>
                                            </div>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-sm btn-secondary" disabled>Tidak Tersedia</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="pt-3 mb-3 border-top">
                            <div class="text-muted fw-semibold text-uppercase mb-2" style="font-size:0.72rem; letter-spacing:0.06em;">Data Pemesan &amp; E-Ticket</div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Nama Lengkap</label>
                                <input type="text" name="customer_name" class="form-control form-control-sm" value="<?= esc(old('customer_name', session()->get('name') ?? '')) ?>" required>
                            </div>
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <label class="form-label small fw-semibold mb-1">Email E-Ticket</label>
                                    <input type="email" name="customer_email" class="form-control form-control-sm" value="<?= esc(old('customer_email', session()->get('email') ?? '')) ?>" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label small fw-semibold mb-1">Nomor HP / WA</label>
                                    <input type="text" name="customer_phone" class="form-control form-control-sm" value="<?= esc(old('customer_phone', session()->get('phone') ?? '')) ?>" required>
                                </div>
                            </div>
                        </div>

                        <!-- Sticky Price Summary -->
                        <div class="p-3 rounded-3 border mb-3 small" style="background:var(--tk-bg-customer);">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Subtotal (<span id="sumQty" class="fw-bold text-dark tabular-nums">0</span> tiket)</span>
                                <span class="fw-semibold tabular-nums" id="sumSubtotal">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Biaya Admin Platform</span>
                                <span class="fw-semibold tabular-nums" id="sumFee">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="fw-bold text-dark">Total Bayar</span>
                                <span class="fw-bold fs-5 tk-price text-primary" id="sumTotal">Rp 0</span>
                            </div>
                        </div>

                        <?php if (session()->get('isLoggedIn')): ?>
                            <button type="submit" id="submitBookingBtn" class="btn btn-tk-accent w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2" disabled>
                                <i data-lucide="ticket" class="lucide-md"></i>
                                <span>Beli Tiket &amp; Checkout</span>
                            </button>
                        <?php else: ?>
                            <a href="<?= site_url('login?next=' . urlencode(current_url())) ?>" class="btn btn-tk-accent w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="log-in" class="lucide-md"></i>
                                <span>Masuk untuk Beli Tiket</span>
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <?php if (! empty($relatedEvents)): ?>
            <div class="mt-5 pt-4 border-top" style="border-color: var(--tk-border) !important;">
                <div class="tk-kicker-dark mb-1">Rekomendasi</div>
                <h4 class="fw-bold mb-3">Acara Serupa Lainnya</h4>
                <div class="row g-4">
                    <?php foreach ($relatedEvents as $rel): ?>
                        <?php $relCatClass = category_badge_class($rel['category_slug'] ?? ($rel['category_name'] ?? '')); ?>
                        <div class="col-md-4">
                            <div class="tk-event-card">
                                <div class="tk-event-poster">
                                    <img src="<?= esc(poster_url($rel['poster'])) ?>" alt="<?= esc($rel['event_name']) ?>">
                                    <?php if (! empty($rel['category_name'])): ?>
                                        <div class="tk-poster-badge-tl">
                                            <span class="badge-soft <?= $relCatClass ?>"><?= esc($rel['category_name']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                                    <h6 class="tk-event-title mb-2" style="font-size:0.98rem;">
                                        <a href="<?= site_url('events/' . $rel['slug']) ?>" class="text-dark text-decoration-none stretched-link"><?= esc($rel['event_name']) ?></a>
                                    </h6>
                                    <div class="small text-muted mb-3 tabular-nums d-flex align-items-center gap-2">
                                        <i data-lucide="calendar" class="lucide-sm text-primary"></i>
                                        <span><?= format_date_id($rel['event_date']) ?> &bull; <?= esc($rel['city']) ?></span>
                                    </div>
                                    <div class="tk-stub-footer fw-bold small tk-price text-primary">
                                        <?= $rel['min_price'] !== null ? format_rupiah($rel['min_price']) : 'Segera Hadir' ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
(() => {
    const adminFeeValue = <?= (float) $adminFee ?>;
    const inputs = document.querySelectorAll('.js-ticket-qty');
    const sumQty = document.getElementById('sumQty');
    const sumSubtotal = document.getElementById('sumSubtotal');
    const sumFee = document.getElementById('sumFee');
    const sumTotal = document.getElementById('sumTotal');
    const submitBtn = document.getElementById('submitBookingBtn');

    function fmtIDR(val) {
        return 'Rp ' + Math.round(val).toLocaleString('id-ID');
    }

    function recalc() {
        let qty = 0;
        let subtotal = 0;
        inputs.forEach(inp => {
            const max = parseInt(inp.max || '0', 10);
            let v = parseInt(inp.value || '0', 10);
            if (isNaN(v) || v < 0) v = 0;
            if (v > max) v = max;
            inp.value = v;

            const card = document.getElementById(inp.dataset.card || '');
            if (card) {
                card.classList.toggle('is-selected', v > 0);
            }

            qty += v;
            subtotal += v * parseFloat(inp.dataset.price || '0');
        });
        const fee = subtotal > 0 ? adminFeeValue : 0;
        const total = subtotal + fee;

        sumQty.textContent = qty;
        sumSubtotal.textContent = fmtIDR(subtotal);
        sumFee.textContent = fmtIDR(fee);
        sumTotal.textContent = fmtIDR(total);
        if (submitBtn) submitBtn.disabled = qty <= 0;
    }

    document.querySelectorAll('.js-qty-inc').forEach(btn => {
        btn.addEventListener('click', () => {
            const inp = document.getElementById(btn.dataset.target);
            inp.value = Math.min(parseInt(inp.max, 10), parseInt(inp.value || '0', 10) + 1);
            recalc();
        });
    });

    document.querySelectorAll('.js-qty-dec').forEach(btn => {
        btn.addEventListener('click', () => {
            const inp = document.getElementById(btn.dataset.target);
            inp.value = Math.max(0, parseInt(inp.value || '0', 10) - 1);
            recalc();
        });
    });

    inputs.forEach(inp => inp.addEventListener('input', recalc));
    recalc();
})();
</script>
<?= $this->endSection() ?>
