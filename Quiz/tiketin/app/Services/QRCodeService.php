<?php

namespace App\Services;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QRCodeService
{
    public function generateSvgDataUri(string $payload, int $scale = 6): string
    {
        $options = new QROptions([
            'outputInterface'     => QRMarkupSVG::class,
            'eccLevel'            => EccLevel::M,
            'scale'               => $scale,
            'outputBase64'        => true,
            'svgAddXmlHeader'     => true,
            'addQuietzone'        => true,
            'quietzoneSize'       => 2,
            'drawLightModules'    => false,
            'connectPaths'        => true,
        ]);

        return (new QRCode($options))->render($payload);
    }

    /**
     * Atomically validate QR token (or ticket code) and record check-in.
     * Prevents concurrent duplicate check-in using SELECT ... FOR UPDATE.
     */
    public function validateAndCheckIn(string $tokenOrCode, int $eventId, int $officerId): array
    {
        $code = trim($tokenOrCode);
        if ($code === '') {
            return [
                'success' => false,
                'status'  => 'rejected_invalid',
                'message' => 'Kode QR atau nomor tiket tidak boleh kosong.',
                'ticket'  => null,
            ];
        }

        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();

        try {
            $sql = 'SELECT et.*, b.booking_code, b.status AS booking_status, bi.ticket_name_snapshot, e.event_name
                    FROM e_tickets et
                    INNER JOIN bookings b ON b.id = et.booking_id
                    INNER JOIN booking_items bi ON bi.id = et.booking_item_id
                    INNER JOIN events e ON e.id = et.event_id
                    WHERE et.qr_token = ? OR et.ticket_code = ?
                    LIMIT 1 FOR UPDATE';

            $ticket = $db->query($sql, [$code, $code])->getRowArray();

            if (! $ticket) {
                $db->table('check_ins')->insert([
                    'e_ticket_id'  => null,
                    'officer_id'   => $officerId,
                    'event_id'     => $eventId,
                    'checkin_time' => $now,
                    'status'       => 'rejected_invalid',
                    'notes'        => 'Token tidak ditemukan: ' . substr($code, 0, 40),
                    'created_at'   => $now,
                ]);
                $db->transCommit();

                return [
                    'success' => false,
                    'status'  => 'rejected_invalid',
                    'message' => 'Tiket tidak valid atau tidak terdaftar dalam sistem.',
                    'ticket'  => null,
                ];
            }

            if ((int) $ticket['event_id'] !== $eventId) {
                $db->table('check_ins')->insert([
                    'e_ticket_id'  => (int) $ticket['id'],
                    'officer_id'   => $officerId,
                    'event_id'     => $eventId,
                    'checkin_time' => $now,
                    'status'       => 'rejected_wrong_event',
                    'notes'        => 'Tiket milik acara: ' . $ticket['event_name'],
                    'created_at'   => $now,
                ]);
                $db->transCommit();

                return [
                    'success' => false,
                    'status'  => 'rejected_wrong_event',
                    'message' => 'Tiket ini terdaftar untuk acara lain (' . $ticket['event_name'] . ').',
                    'ticket'  => $ticket,
                ];
            }

            if ($ticket['booking_status'] !== 'paid') {
                $db->table('check_ins')->insert([
                    'e_ticket_id'  => (int) $ticket['id'],
                    'officer_id'   => $officerId,
                    'event_id'     => $eventId,
                    'checkin_time' => $now,
                    'status'       => 'rejected_unpaid',
                    'notes'        => 'Status booking: ' . $ticket['booking_status'],
                    'created_at'   => $now,
                ]);
                $db->transCommit();

                return [
                    'success' => false,
                    'status'  => 'rejected_unpaid',
                    'message' => 'Pembayaran tiket belum terverifikasi (Status: ' . status_label_id($ticket['booking_status']) . ').',
                    'ticket'  => $ticket,
                ];
            }

            if ($ticket['status'] === 'cancelled') {
                $db->table('check_ins')->insert([
                    'e_ticket_id'  => (int) $ticket['id'],
                    'officer_id'   => $officerId,
                    'event_id'     => $eventId,
                    'checkin_time' => $now,
                    'status'       => 'rejected_invalid',
                    'notes'        => 'Tiket telah dibatalkan/refund',
                    'created_at'   => $now,
                ]);
                $db->transCommit();

                return [
                    'success' => false,
                    'status'  => 'rejected_invalid',
                    'message' => 'Tiket ini sudah dibatalkan (Cancelled / Refunded).',
                    'ticket'  => $ticket,
                ];
            }

            if ($ticket['status'] === 'used') {
                $prev = $db->table('check_ins')
                    ->where('e_ticket_id', (int) $ticket['id'])
                    ->where('status', 'success')
                    ->orderBy('checkin_time', 'DESC')
                    ->get()
                    ->getRowArray();

                $prevTime = $prev ? format_datetime_id($prev['checkin_time']) : 'sebelumnya';

                $db->table('check_ins')->insert([
                    'e_ticket_id'  => (int) $ticket['id'],
                    'officer_id'   => $officerId,
                    'event_id'     => $eventId,
                    'checkin_time' => $now,
                    'status'       => 'rejected_used',
                    'notes'        => 'Percobaan scan ulang; sudah check-in pada ' . $prevTime,
                    'created_at'   => $now,
                ]);
                $db->transCommit();

                return [
                    'success' => false,
                    'status'  => 'rejected_used',
                    'message' => 'DITOLAK! Tiket sudah pernah digunakan untuk check-in pada ' . $prevTime . '.',
                    'ticket'  => $ticket,
                ];
            }

            // Valid ticket -> atomically mark as Used and log check-in
            $db->table('e_tickets')
                ->where('id', (int) $ticket['id'])
                ->update([
                    'status'     => 'used',
                    'updated_at' => $now,
                ]);

            $db->table('check_ins')->insert([
                'e_ticket_id'  => (int) $ticket['id'],
                'officer_id'   => $officerId,
                'event_id'     => $eventId,
                'checkin_time' => $now,
                'status'       => 'success',
                'notes'        => 'Check-in valid terverifikasi',
                'created_at'   => $now,
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan transaksi check-in.');
            }

            $db->transCommit();

            $ticket['status']       = 'used';
            $ticket['checkin_time'] = $now;

            (new ActivityLogService())->log(
                $officerId,
                'ticket.checkin',
                "Check-in berhasil tiket {$ticket['ticket_code']} ({$ticket['attendee_name']}) pada acara {$ticket['event_name']}"
            );

            return [
                'success' => true,
                'status'  => 'success',
                'message' => 'CHECK-IN BERHASIL! Tiket valid atas nama ' . $ticket['attendee_name'] . '.',
                'ticket'  => $ticket,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();

            return [
                'success' => false,
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat memvalidasi tiket: ' . $e->getMessage(),
                'ticket'  => null,
            ];
        }
    }
}
