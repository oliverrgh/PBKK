<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="mb-4">
            <a href="<?= base_url('/') ?>" class="text-muted-ss text-decoration-none small">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Studio
            </a>
            <h2 class="fw-bold text-cream mt-2 mb-1">Form Reservasi Studio</h2>
            <p class="text-muted-ss mb-0">Lengkapi jadwal sesi Anda. Jam operasional berlaku pukul 09:00 &ndash; 23:00 WIB.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="ss-card mb-4">
                    <div class="ss-studio-thumb">
                        <?php if (! empty($studio['image'])): ?>
                            <img src="<?= base_url('uploads/studios/' . $studio['image']) ?>" alt="<?= esc($studio['name']) ?>">
                        <?php else: ?>
                            <div class="ss-studio-thumb-placeholder">
                                <i class="bi bi-soundwave"></i>
                                <span class="small fw-semibold"><?= esc($studio['room_type']) ?> Room</span>
                            </div>
                        <?php endif; ?>
                        <div class="position-absolute top-0 start-0 p-3">
                            <span class="badge-room"><?= esc($studio['room_type']) ?></span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="fw-bold text-cream mb-2"><?= esc($studio['name']) ?></h4>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-secondary border-opacity-25">
                            <div>
                                <span class="fs-4 fw-bold text-amber ss-mono">
                                    Rp <?= number_format((int) $studio['price_per_hour'], 0, ',', '.') ?>
                                </span>
                                <span class="small text-muted-ss">/ jam</span>
                            </div>
                            <span class="small text-muted-ss">
                                <i class="bi bi-people-fill text-amber me-1"></i>Maks. <?= (int) $studio['capacity'] ?> orang
                            </span>
                        </div>
                        <?php if (! empty($studio['description'])): ?>
                            <p class="small text-muted-ss mb-3"><?= esc($studio['description']) ?></p>
                        <?php endif; ?>
                        <?php if (! empty($studio['equipment'])): ?>
                            <div class="small fw-semibold text-cream mb-1">Peralatan Termasuk:</div>
                            <p class="small text-muted-ss mb-0"><?= esc($studio['equipment']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="ss-card p-4">
                    <h6 class="fw-bold text-cream mb-3">
                        <i class="bi bi-calendar-x text-amber me-2"></i>Slot Terisi Mendatang
                    </h6>
                    <?php if (empty($upcomingSlots)): ?>
                        <p class="small text-muted-ss mb-0">Belum ada jadwal terisi untuk studio ini. Semua jam operasional tersedia.</p>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($upcomingSlots as $slot): ?>
                                <div class="d-flex justify-content-between align-items-center px-3 py-2 rounded-3" style="background: rgba(250,247,242,0.03); border: 1px solid var(--ss-border);">
                                    <span class="small fw-semibold text-cream">
                                        <?= esc(date('d M Y', strtotime($slot['booking_date']))) ?>
                                    </span>
                                    <span class="small ss-mono text-amber">
                                        <?= esc(substr($slot['start_time'], 0, 5)) ?> &ndash; <?= esc(substr($slot['end_time'], 0, 5)) ?> WIB
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="ss-card p-4 p-md-5">
                    <form action="<?= base_url('booking/store') ?>" method="post" enctype="multipart/form-data" id="bookingForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="studio_id" value="<?= (int) $studio['id'] ?>">

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="booking_date" class="form-label">Tanggal Booking</label>
                                <input type="date" name="booking_date" id="booking_date" class="form-control"
                                       min="<?= date('Y-m-d') ?>"
                                       value="<?= esc((string) (old('booking_date') ?: date('Y-m-d'))) ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="start_hour" class="form-label">Jam Mulai</label>
                                <select name="start_hour" id="start_hour" class="form-select" required>
                                    <?php $oldStart = (int) (old('start_hour') ?: 14); ?>
                                    <?php for ($h = 9; $h <= 22; $h++): ?>
                                        <option value="<?= $h ?>" <?= $oldStart === $h ? 'selected' : '' ?>>
                                            <?= sprintf('%02d:00', $h) ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="duration" class="form-label">Durasi (Jam)</label>
                                <select name="duration" id="duration" class="form-select" required>
                                    <?php $oldDur = (int) (old('duration') ?: 2); ?>
                                    <?php for ($d = 1; $d <= 6; $d++): ?>
                                        <option value="<?= $d ?>" <?= $oldDur === $d ? 'selected' : '' ?>>
                                            <?= $d ?> Jam
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <div id="operatingHoursAlert" class="alert alert-warning py-2 small d-none" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            Jam selesai melebihi jam tutup studio (23:00 WIB). Kurangi durasi atau pilih jam mulai lebih awal.
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan Tambahan <span class="text-muted-ss fw-normal">(Opsional)</span></label>
                            <textarea name="notes" id="notes" rows="3" class="form-control"
                                      placeholder="Contoh: Butuh tambahan 2 mic vokal atau stand keyboard..."><?= esc((string) old('notes')) ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="payment_proof" class="form-label">
                                Bukti Pembayaran / DP <span class="text-muted-ss fw-normal">(Opsional, bisa diunggah nanti)</span>
                            </label>
                            <input type="file" name="payment_proof" id="payment_proof" class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp">
                            <div class="form-text text-muted-ss">
                                Format JPG, JPEG, PNG, atau WEBP (maks. 2MB). Transfer BCA 1234-5678-90 a.n. StudioSync Indonesia.
                            </div>
                        </div>

                        <div class="ss-price-box mb-4">
                            <div class="d-flex justify-content-between small text-muted-ss mb-1">
                                <span>Jadwal Sesi</span>
                                <span class="ss-mono text-cream fw-semibold" id="summaryTime">14:00 &ndash; 16:00 WIB</span>
                            </div>
                            <div class="d-flex justify-content-between small text-muted-ss mb-2">
                                <span>Rincian Biaya</span>
                                <span class="ss-mono text-cream" id="summaryBreakdown">
                                    2 jam &times; Rp <?= number_format((int) $studio['price_per_hour'], 0, ',', '.') ?>
                                </span>
                            </div>
                            <hr class="border-secondary opacity-25 my-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-cream">Total Pembayaran</span>
                                <span class="fs-4 fw-bold text-amber ss-mono" id="summaryTotal">
                                    Rp <?= number_format((int) $studio['price_per_hour'] * 2, 0, ',', '.') ?>
                                </span>
                            </div>
                        </div>

                        <button type="submit" id="submitBookingBtn" class="btn btn-amber btn-lg w-100">
                            <i class="bi bi-check-circle me-2"></i>Konfirmasi Booking Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const pricePerHour = <?= (int) $studio['price_per_hour'] ?>;
    const startHourEl = document.getElementById('start_hour');
    const durationEl = document.getElementById('duration');
    const summaryTimeEl = document.getElementById('summaryTime');
    const summaryBreakdownEl = document.getElementById('summaryBreakdown');
    const summaryTotalEl = document.getElementById('summaryTotal');
    const alertEl = document.getElementById('operatingHoursAlert');
    const submitBtn = document.getElementById('submitBookingBtn');

    function formatRupiah(amount) {
        return 'Rp ' + amount.toLocaleString('id-ID');
    }

    function padHour(h) {
        return String(h).padStart(2, '0') + ':00';
    }

    function updateCalculator() {
        const startHour = parseInt(startHourEl.value, 10) || 9;
        const duration = parseInt(durationEl.value, 10) || 1;
        const endHour = startHour + duration;
        const total = duration * pricePerHour;

        summaryTimeEl.textContent = padHour(startHour) + ' \u2013 ' + padHour(endHour) + ' WIB';
        summaryBreakdownEl.textContent = duration + ' jam \u00d7 ' + formatRupiah(pricePerHour);
        summaryTotalEl.textContent = formatRupiah(total);

        if (endHour > 23) {
            alertEl.classList.remove('d-none');
            submitBtn.disabled = true;
        } else {
            alertEl.classList.add('d-none');
            submitBtn.disabled = false;
        }
    }

    startHourEl.addEventListener('change', updateCalculator);
    durationEl.addEventListener('change', updateCalculator);
    updateCalculator();
})();
</script>
<?= $this->endSection() ?>
