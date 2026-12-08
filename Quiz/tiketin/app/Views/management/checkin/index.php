<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <!-- Left: Event Selector + Camera Scanner + Manual Input -->
    <div class="col-lg-6">
        <div class="tk-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                    <i data-lucide="scan-line" class="lucide-md text-primary"></i>
                    <span>Pemindai Validasi QR Check-in</span>
                </h6>
                <span class="badge-soft badge-soft-primary">Atomic Anti-Duplicate</span>
            </div>

            <form method="GET" class="mb-3">
                <label class="form-label small fw-semibold mb-1">Pilih Acara Aktif</label>
                <select name="event_id" class="form-select" onchange="this.form.submit()">
                    <?php if (empty($events)): ?>
                        <option value="0">Belum ada acara yang ditugaskan</option>
                    <?php else: ?>
                        <?php foreach ($events as $ev): ?>
                            <option value="<?= (int) $ev['id'] ?>" <?= (int) $selectedEventId === (int) $ev['id'] ? 'selected' : '' ?>>
                                <?= esc($ev['event_name']) ?> (<?= format_date_id($ev['event_date']) ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </form>

            <!-- High-Contrast Live Attendance Counter -->
            <div class="row g-2 mb-4 text-center">
                <div class="col-4">
                    <div class="p-3 rounded-3 border" style="background: var(--tk-surface-subtle);">
                        <div class="text-muted small fw-medium">Total Terbit</div>
                        <div class="fw-bold fs-4 text-dark tabular-nums"><?= (int) $eventStats['total'] ?></div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 rounded-3" style="background: var(--tk-success-bg); border: 1px solid rgba(22, 163, 74, 0.25);">
                        <div class="small fw-semibold" style="color: var(--tk-success);">Sudah Hadir</div>
                        <div class="fw-bold fs-4 tabular-nums" style="color: var(--tk-success);" id="statUsed"><?= (int) $eventStats['used'] ?></div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 rounded-3" style="background: var(--tk-primary-soft); border: 1px solid rgba(37, 56, 140, 0.2);">
                        <div class="small fw-semibold text-primary">Belum Hadir</div>
                        <div class="fw-bold fs-4 text-primary tabular-nums" id="statRemaining"><?= (int) $eventStats['remaining'] ?></div>
                    </div>
                </div>
            </div>

            <!-- Camera QR Scanner Controls -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold">Kamera QR Scanner</span>
                    <div class="d-flex gap-2">
                        <button type="button" id="startCamBtn" class="btn btn-sm btn-tk-primary d-inline-flex align-items-center gap-1">
                            <i data-lucide="camera" class="lucide-sm"></i><span>Aktifkan Kamera</span>
                        </button>
                        <button type="button" id="stopCamBtn" class="btn btn-sm btn-tk-outline d-none d-inline-flex align-items-center gap-1">
                            <i data-lucide="video-off" class="lucide-sm"></i><span>Matikan</span>
                        </button>
                    </div>
                </div>
                <div id="qr-reader" style="width:100%; min-height: 220px; color: rgba(255, 255, 255, 0.85);" class="d-flex align-items-center justify-content-center small p-3 text-center">
                    <span><i data-lucide="camera" class="lucide-md me-1"></i>Klik "Aktifkan Kamera" untuk memindai QR Code E-Ticket, atau masukkan kode tiket di bawah.</span>
                </div>
            </div>

            <!-- Manual Ticket Code / QR Token Entry -->
            <form id="manualCheckinForm" action="<?= site_url($portalPrefix . '/checkin/verify') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="event_id" id="checkinEventId" value="<?= (int) $selectedEventId ?>">
                <label class="form-label small fw-semibold">Input Manual Nomor Tiket / QR Token</label>
                <div class="input-group">
                    <input type="text" name="qr_code" id="qrCodeInput" class="form-control font-mono-tk" placeholder="Tempel QR token atau kode ETK-..." required>
                    <button type="submit" class="btn btn-tk-accent px-4 fw-semibold">Validasi</button>
                </div>
            </form>

            <?php if (! empty($sampleTickets)): ?>
                <div class="mt-3 pt-3 border-top">
                    <div class="text-muted mb-2 d-flex align-items-center gap-1" style="font-size:0.76rem;">
                        <i data-lucide="zap" class="lucide-sm" style="color:var(--tk-warning);"></i>
                        <span>Quick Test — Klik kode tiket acara ini untuk menguji validasi (valid / duplikat):</span>
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($sampleTickets as $st): ?>
                            <button type="button" class="btn btn-sm <?= $st['status'] === 'valid' ? 'btn-outline-success' : 'btn-outline-secondary' ?> font-mono-tk py-1 px-2" style="font-size:0.74rem;"
                                    onclick="document.getElementById('qrCodeInput').value='<?= esc($st['ticket_code']) ?>'">
                                <?= esc($st['ticket_code']) ?> (<?= esc($st['status']) ?>)
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right: High-Contrast Validation Feedback Card + Check-in Log -->
    <div class="col-lg-6">
        <div id="scanResultBox" class="tk-checkin-feedback mb-4 d-none" role="status" aria-live="assertive"></div>

        <?php if (session()->getFlashdata('last_scan')): ?>
            <?php
            $ls      = session()->getFlashdata('last_scan');
            $isValid = ! empty($ls['success']);
            ?>
            <div class="tk-checkin-feedback mb-4 <?= $isValid ? 'is-valid' : 'is-invalid' ?>" role="status" aria-live="assertive">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-4 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:58px;height:58px;background:rgba(255,255,255,0.2);">
                        <i data-lucide="<?= $isValid ? 'check-circle-2' : 'x-octagon' ?>" class="lucide-xl text-white"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="small fw-semibold text-uppercase opacity-75" style="letter-spacing:0.1em;">
                            <?= $isValid ? 'Status Validasi: Diterima' : 'Status Validasi: Ditolak' ?>
                        </div>
                        <h4 class="fw-bold mb-1">
                            <?= $isValid ? 'TIKET VALID — SILAKAN MASUK' : 'TIKET DITOLAK / TIDAK VALID' ?>
                        </h4>
                        <div class="small opacity-90 mb-2"><?= esc($ls['message']) ?></div>
                        <?php if (! empty($ls['ticket'])): ?>
                            <div class="tk-checkin-feedback-meta small mt-2">
                                <div class="fw-bold"><?= esc($ls['ticket']['attendee_name']) ?></div>
                                <div class="font-mono-tk mt-1">
                                    <?= esc($ls['ticket']['ticket_code']) ?> &bull; <?= esc($ls['ticket']['ticket_name_snapshot']) ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="tk-card p-4">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i data-lucide="history" class="lucide-md text-primary"></i>
                <span>Riwayat Check-in Acara</span>
            </h6>
            <div class="table-responsive">
                <table class="table tk-table mb-0" id="checkinHistoryTable">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Peserta / Tiket</th>
                            <th>Petugas</th>
                            <th>Hasil</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentCheckIns)): ?>
                            <tr><td colspan="4" class="text-center text-muted small py-3">Belum ada aktivitas scan pada acara ini.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentCheckIns as $ci): ?>
                                <tr>
                                    <td class="small text-nowrap text-muted tabular-nums"><?= format_datetime_id($ci['checkin_time']) ?></td>
                                    <td class="small">
                                        <div class="fw-semibold"><?= esc($ci['attendee_name'] ?: '-') ?></div>
                                        <div class="font-mono-tk text-muted" style="font-size:0.74rem;"><?= esc($ci['ticket_code'] ?: $ci['notes']) ?></div>
                                    </td>
                                    <td class="small"><?= esc($ci['officer_name']) ?></td>
                                    <td><span class="badge-soft <?= status_badge_class($ci['status']) ?>"><?= status_label_id($ci['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(() => {
    const verifyUrl = '<?= site_url($portalPrefix . '/checkin/verify') ?>';
    const csrfName  = '<?= csrf_token() ?>';
    let csrfHash    = '<?= csrf_hash() ?>';
    const form      = document.getElementById('manualCheckinForm');
    const resultBox = document.getElementById('scanResultBox');
    const codeInput = document.getElementById('qrCodeInput');
    const eventInp  = document.getElementById('checkinEventId');
    let html5Qr     = null;
    let scanningLock = false;

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function renderResult(data) {
        resultBox.classList.remove('d-none', 'is-valid', 'is-invalid');
        resultBox.classList.add(data.success ? 'is-valid' : 'is-invalid');

        const ticketHtml = data.ticket ? `
            <div class="tk-checkin-feedback-meta small mt-2">
                <div class="fw-bold">${escapeHtml(data.ticket.attendee_name || '-')}</div>
                <div class="font-mono-tk mt-1">
                    ${escapeHtml(data.ticket.ticket_code || '-')} &bull; ${escapeHtml(data.ticket.ticket_name_snapshot || '-')}
                </div>
            </div>` : '';

        resultBox.innerHTML = `
            <div class="d-flex align-items-start gap-3">
                <div class="rounded-4 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:58px;height:58px;background:rgba(255,255,255,0.2);">
                    <i data-lucide="${data.success ? 'check-circle-2' : 'x-octagon'}" class="lucide-xl text-white"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="small fw-semibold text-uppercase opacity-75" style="letter-spacing:0.1em;">
                        ${data.success ? 'Status Validasi: Diterima' : 'Status Validasi: Ditolak'}
                    </div>
                    <h4 class="fw-bold mb-1">${data.success ? 'TIKET VALID — SILAKAN MASUK' : 'TIKET DITOLAK / TIDAK VALID'}</h4>
                    <div class="small opacity-90">${escapeHtml(data.message)}</div>
                    ${ticketHtml}
                </div>
            </div>`;

        if (window.lucide) {
            lucide.createIcons();
        }

        if (data.success) {
            const u = document.getElementById('statUsed');
            const r = document.getElementById('statRemaining');
            if (u) u.textContent = parseInt(u.textContent || '0', 10) + 1;
            if (r) r.textContent = Math.max(0, parseInt(r.textContent || '0', 10) - 1);

            if (data.ticket && data.ticket.ticket_code) {
                document.querySelectorAll('button.font-mono-tk').forEach(btn => {
                    if (btn.textContent.includes(data.ticket.ticket_code)) {
                        btn.classList.remove('btn-outline-success');
                        btn.classList.add('btn-outline-secondary');
                        btn.textContent = data.ticket.ticket_code + ' (used)';
                    }
                });
            }
        }

        const tbody = document.querySelector('#checkinHistoryTable tbody');
        if (tbody) {
            const emptyRow = tbody.querySelector('td[colspan]');
            if (emptyRow) emptyRow.closest('tr').remove();
            const tr = document.createElement('tr');
            const badgeCls = data.success ? 'badge-soft-success' : 'badge-soft-danger';
            const statusLbl = data.status_label || (data.success ? 'Berhasil Check-in' : 'Ditolak');
            tr.innerHTML = `
                <td class="small text-nowrap text-muted tabular-nums">${escapeHtml(data.checked_at || 'Baru saja')}</td>
                <td class="small">
                    <div class="fw-semibold">${escapeHtml(data.ticket?.attendee_name || '-')}</div>
                    <div class="font-mono-tk text-muted" style="font-size:0.74rem;">${escapeHtml(data.ticket?.ticket_code || codeInput.value.trim())}</div>
                </td>
                <td class="small">${escapeHtml(data.officer_name || 'Anda')}</td>
                <td><span class="badge-soft ${badgeCls}">${escapeHtml(statusLbl)}</span></td>
            `;
            tbody.prepend(tr);
        }
    }

    async function submitCode(code) {
        if (!code || scanningLock) return;
        scanningLock = true;
        try {
            const fd = new FormData();
            fd.append(csrfName, csrfHash);
            fd.append('event_id', eventInp.value);
            fd.append('qr_code', code);

            const res = await fetch(verifyUrl, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            });
            const data = await res.json();
            if (data.csrf_hash) {
                csrfHash = data.csrf_hash;
                document.querySelectorAll(`input[name="${csrfName}"]`).forEach(inp => {
                    inp.value = csrfHash;
                });
            }
            renderResult(data);
        } catch (err) {
            renderResult({ success: false, message: 'Gagal menghubungi server validasi.' });
        } finally {
            setTimeout(() => { scanningLock = false; }, 1200);
        }
    }

    form.addEventListener('submit', e => {
        e.preventDefault();
        submitCode(codeInput.value.trim());
    });

    const startBtn = document.getElementById('startCamBtn');
    const stopBtn  = document.getElementById('stopCamBtn');

    startBtn?.addEventListener('click', async () => {
        if (typeof Html5Qrcode === 'undefined') {
            alert('Library kamera QR belum termuat. Gunakan input manual.');
            return;
        }
        document.getElementById('qr-reader').innerHTML = '';
        html5Qr = new Html5Qrcode('qr-reader');
        try {
            await html5Qr.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                decodedText => {
                    codeInput.value = decodedText;
                    submitCode(decodedText);
                }
            );
            startBtn.classList.add('d-none');
            stopBtn.classList.remove('d-none');
        } catch (err) {
            alert('Kamera tidak tersedia atau izin ditolak. Gunakan input manual kode tiket.');
        }
    });

    stopBtn?.addEventListener('click', async () => {
        if (html5Qr) {
            await html5Qr.stop();
            html5Qr.clear();
        }
        stopBtn.classList.add('d-none');
        startBtn.classList.remove('d-none');
    });
})();
</script>
<?= $this->endSection() ?>
