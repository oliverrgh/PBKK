<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="ss-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="ss-hero-badge mb-3">
                    <i class="bi bi-music-note-beamed"></i> Dark Acoustic Studio Experience
                </span>
                <h1 class="ss-hero-title text-cream mb-3">
                    Booking Studio Musik <span class="text-amber">Lebih Cepat</span>, Akustik Kelas Profesional.
                </h1>
                <p class="text-muted-ss fs-5 mb-4" style="max-width: 640px;">
                    Pilih ruang rehearsal, recording, mixing, hingga podcast dengan peralatan standar industri. Jadwal real-time tanpa bentrok, buka setiap hari 09:00 &ndash; 23:00 WIB.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#daftar-studio" class="btn btn-amber btn-lg px-4">
                        <i class="bi bi-calendar-plus me-2"></i>Pilih Studio
                    </a>
                    <?php if (! session()->get('isLoggedIn')): ?>
                        <a href="<?= base_url('register') ?>" class="btn btn-outline-amber btn-lg px-4">
                            Buat Akun Gratis
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('my-bookings') ?>" class="btn btn-outline-amber btn-lg px-4">
                            <i class="bi bi-clock-history me-2"></i>Lihat Booking Saya
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ss-card p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="ss-kpi-icon"><i class="bi bi-clock"></i></div>
                        <div>
                            <div class="small text-muted-ss">Jam Operasional</div>
                            <div class="fw-bold text-cream">09:00 &ndash; 23:00 WIB</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="ss-kpi-icon"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <div class="small text-muted-ss">Anti-Bentrok Otomatis</div>
                            <div class="fw-bold text-cream">Validasi Slot Real-Time</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="ss-kpi-icon"><i class="bi bi-mic"></i></div>
                        <div>
                            <div class="small text-muted-ss">Pilihan Ruangan</div>
                            <div class="fw-bold text-cream">Rehearsal, Recording, Mixing &amp; Podcast</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="daftar-studio" class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <h2 class="fw-bold text-cream mb-1">Katalog Studio Musik</h2>
                <p class="text-muted-ss mb-0">Filter berdasarkan tipe ruangan sesuai kebutuhan sesi musik Anda.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('/') ?>#daftar-studio" class="ss-pill <?= $selectedType === null ? 'active' : '' ?>">
                    <i class="bi bi-grid"></i>Semua
                </a>
                <?php
                $typeIcons = [
                    'Rehearsal' => 'bi-boombox',
                    'Recording' => 'bi-mic-fill',
                    'Mixing'    => 'bi-sliders',
                    'Podcast'   => 'bi-broadcast',
                ];
                ?>
                <?php foreach ($roomTypes as $type): ?>
                    <a href="<?= base_url('/?type=' . urlencode($type)) ?>#daftar-studio"
                       class="ss-pill <?= $selectedType === $type ? 'active' : '' ?>">
                        <i class="bi <?= $typeIcons[$type] ?? 'bi-music-note' ?>"></i><?= esc($type) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (empty($studios)): ?>
            <div class="ss-card p-5 text-center">
                <i class="bi bi-music-note-list text-amber fs-1 mb-3 d-block"></i>
                <h5 class="text-cream">Belum ada studio untuk kategori ini</h5>
                <p class="text-muted-ss mb-3">Silakan pilih kategori ruangan lainnya.</p>
                <a href="<?= base_url('/') ?>" class="btn btn-outline-amber">Tampilkan Semua Studio</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($studios as $studio): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="ss-card ss-card-hover h-100 d-flex flex-column">
                            <div class="ss-studio-thumb">
                                <?php if (! empty($studio['image'])): ?>
                                    <img src="<?= base_url('uploads/studios/' . $studio['image']) ?>" alt="<?= esc($studio['name']) ?>">
                                <?php else: ?>
                                    <div class="ss-studio-thumb-placeholder">
                                        <i class="bi <?= $typeIcons[$studio['room_type']] ?? 'bi-soundwave' ?>"></i>
                                        <span class="small fw-semibold"><?= esc($studio['room_type']) ?> Room</span>
                                    </div>
                                <?php endif; ?>

                                <div class="position-absolute top-0 start-0 p-3">
                                    <span class="badge-room"><?= esc($studio['room_type']) ?></span>
                                </div>
                                <div class="position-absolute top-0 end-0 p-3">
                                    <?php if ($studio['status'] === 'available'): ?>
                                        <span class="badge rounded-pill badge-status-available">Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill badge-status-maintenance">Maintenance</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <h5 class="fw-bold text-cream mb-2"><?= esc($studio['name']) ?></h5>

                                <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom border-secondary border-opacity-25">
                                    <div>
                                        <span class="fs-5 fw-bold text-amber ss-mono">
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
                                    <div class="mb-4">
                                        <div class="small fw-semibold text-cream mb-1">
                                            <i class="bi bi-speaker text-amber me-1"></i>Peralatan Utama:
                                        </div>
                                        <p class="small text-muted-ss mb-0" style="line-height: 1.5;">
                                            <?= esc($studio['equipment']) ?>
                                        </p>
                                    </div>
                                <?php endif; ?>

                                <div class="mt-auto">
                                    <?php if ($studio['status'] === 'available'): ?>
                                        <a href="<?= base_url('booking/' . $studio['id']) ?>" class="btn btn-amber w-100">
                                            <i class="bi bi-calendar2-plus me-1"></i>Booking Studio Ini
                                        </a>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-ghost w-100" disabled>
                                            <i class="bi bi-tools me-1"></i>Sedang Perawatan
                                        </button>
                                    <?php endif; ?>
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
