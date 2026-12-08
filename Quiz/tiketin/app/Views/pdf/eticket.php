<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket <?= esc($ticket['ticket_code']) ?></title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0F172A; margin: 0; padding: 24px; background: #F8FAFC; font-size: 12px; }
        .card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; overflow: hidden; }
        .accent-bar { height: 5px; background: #F97316; }
        .header { background: #25388C; color: #FFFFFF; padding: 22px 26px; }
        .brand { font-size: 10px; letter-spacing: 2px; color: #FDBA74; font-weight: bold; text-transform: uppercase; margin-bottom: 6px; }
        .event-title { font-size: 20px; font-weight: bold; margin: 0 0 4px 0; }
        .sub { font-size: 11px; color: #E2E8F0; }
        .body-table { width: 100%; border-collapse: collapse; }
        .left-col { width: 65%; padding: 22px 26px; vertical-align: top; }
        .right-col { width: 35%; padding: 22px; vertical-align: middle; text-align: center; background: #F8FAFC; border-left: 2px dashed #CBD5E1; }
        .label { font-size: 10px; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 3px; }
        .value { font-size: 13px; font-weight: bold; color: #0F172A; margin-bottom: 13px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 10px; font-weight: bold; background: #EEF2FF; color: #25388C; }
        .stamp { display: inline-block; padding: 4px 12px; border-radius: 6px; font-size: 11px; font-weight: bold; letter-spacing: 1.5px; border: 2px solid #16A34A; background: #DCFCE7; color: #16A34A; }
        .stamp-used { border-color: #D97706; background: #FEF3C7; color: #D97706; }
        .stamp-cancelled { border-color: #DC2626; background: #FEE2E2; color: #DC2626; }
        .qr-frame { background: #FFFFFF; border: 1px solid #E2E8F0; padding: 12px; display: inline-block; border-radius: 12px; margin-bottom: 10px; }
        .qr-frame img { width: 165px; height: 165px; }
        .code { font-family: DejaVu Sans Mono, monospace; font-size: 12px; font-weight: bold; color: #25388C; }
        .token { font-family: DejaVu Sans Mono, monospace; font-size: 7px; color: #64748B; word-break: break-all; margin-top: 6px; }
        .footer-note { border-top: 1px solid #E2E8F0; padding: 14px 26px; font-size: 10px; color: #64748B; background: #FFFFFF; }
    </style>
</head>
<body>
<?php
$stampLabel = $ticket['status'] === 'valid' ? 'ACTIVE' : ($ticket['status'] === 'used' ? 'USED' : 'VOID');
$stampClass = $ticket['status'] === 'valid' ? '' : ($ticket['status'] === 'used' ? 'stamp-used' : 'stamp-cancelled');
?>
<div class="card">
    <div class="accent-bar"></div>
    <div class="header">
        <div class="brand">TIKETIN &bull; OFFICIAL ELECTRONIC TICKET</div>
        <div class="event-title"><?= esc($ticket['event_name']) ?></div>
        <div class="sub"><?= esc($ticket['category_name']) ?> &bull; Penyelenggara: <?= esc($ticket['organizer_name']) ?></div>
    </div>

    <table class="body-table">
        <tr>
            <td class="left-col">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td width="55%" valign="top">
                            <div class="label">Nama Peserta</div>
                            <div class="value"><?= esc($ticket['attendee_name']) ?></div>
                        </td>
                        <td width="45%" valign="top">
                            <div class="label">Kategori Tiket</div>
                            <div class="value"><span class="badge"><?= esc($ticket['ticket_name_snapshot']) ?></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td valign="top">
                            <div class="label">Tanggal &amp; Waktu</div>
                            <div class="value">
                                <?= format_date_id($ticket['event_date'], true) ?><br>
                                <span style="font-size:11px;font-weight:normal;color:#64748B;"><?= format_time_wib($ticket['start_time']) ?> – <?= format_time_wib($ticket['end_time']) ?></span>
                            </div>
                        </td>
                        <td valign="top">
                            <div class="label">Status Tiket</div>
                            <div class="value">
                                <span class="stamp <?= $stampClass ?>"><?= $stampLabel ?></span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" valign="top">
                            <div class="label">Lokasi Venue</div>
                            <div class="value">
                                <?= esc($ticket['venue']) ?> — <?= esc($ticket['city']) ?><br>
                                <span style="font-size:11px;font-weight:normal;color:#64748B;"><?= esc($ticket['address']) ?></span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td valign="top">
                            <div class="label">Nomor Tiket</div>
                            <div class="code"><?= esc($ticket['ticket_code']) ?></div>
                        </td>
                        <td valign="top">
                            <div class="label">Nomor Booking</div>
                            <div class="code" style="color:#0F172A;"><?= esc($ticket['booking_code']) ?></div>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="right-col">
                <div class="label" style="color:#25388C;font-weight:bold;margin-bottom:8px;">SCAN QR CHECK-IN</div>
                <div class="qr-frame">
                    <img src="<?= $qrDataUri ?>" alt="QR Code">
                </div>
                <div class="code"><?= esc($ticket['ticket_code']) ?></div>
                <div class="token"><?= esc($ticket['qr_token']) ?></div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        <strong>Ketentuan:</strong> E-Ticket ini diterbitkan secara resmi oleh platform Tiketin pada <?= format_datetime_id($ticket['issued_at']) ?>.
        Berlaku untuk 1 (satu) peserta dan 1 (satu) kali check-in. QR Code terikat unik pada sistem server untuk mencegah penggandaan tiket.
    </div>
</div>
</body>
</html>
