<?php

namespace App\Services;

use Config\Tiketin;

class PaymentService
{
    private Tiketin $config;
    private TicketService $ticketService;
    private BookingService $bookingService;
    private ActivityLogService $logger;

    public function __construct()
    {
        $this->config         = config(Tiketin::class);
        $this->ticketService  = new TicketService();
        $this->bookingService = new BookingService();
        $this->logger         = new ActivityLogService();
    }

    public function computeSignature(string $rawPayload): string
    {
        return hash_hmac('sha256', $rawPayload, $this->config->webhookSecret);
    }

    public function verifySignature(string $rawPayload, string $providedSignature): bool
    {
        if ($providedSignature === '') {
            return false;
        }
        $expected = $this->computeSignature($rawPayload);

        return hash_equals($expected, $providedSignature);
    }

    /**
     * Create a new payment attempt for a pending booking.
     * Supports multiple payment attempts per booking (PRD Section 8.3).
     */
    public function createPayment(
        int $bookingId,
        int $actorUserId,
        string $method,
        string $channel,
        ?string $proofFile = null
    ): array {
        $this->bookingService->releaseExpiredBookings();

        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $booking = $db->table('bookings')->where('id', $bookingId)->get()->getRowArray();
        if (! $booking) {
            return ['success' => false, 'message' => 'Data booking tidak ditemukan.'];
        }

        if ($booking['status'] !== 'pending') {
            return ['success' => false, 'message' => 'Booking ini tidak lagi menunggu pembayaran (Status: ' . status_label_id($booking['status']) . ').'];
        }

        if (! empty($booking['expired_at']) && strtotime($booking['expired_at']) <= time()) {
            $this->bookingService->releaseExpiredBookings();

            return ['success' => false, 'message' => 'Batas waktu pembayaran booking telah habis (Kedaluwarsa).'];
        }

        $paymentReference = 'PAY-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $db->table('payments')->insert([
            'booking_id'        => $bookingId,
            'payment_reference' => $paymentReference,
            'payment_method'    => $method,
            'payment_channel'   => $channel,
            'amount'            => $booking['total_amount'],
            'payment_status'    => 'pending',
            'proof_file'        => $proofFile,
            'verified_by'       => null,
            'paid_at'           => null,
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);
        $paymentId = (int) $db->insertID();

        $this->logger->log(
            $actorUserId,
            'payment.created',
            "Membuat transaksi pembayaran {$paymentReference} ({$channel}) untuk booking {$booking['booking_code']}"
        );

        return [
            'success'           => true,
            'payment_id'        => $paymentId,
            'payment_reference' => $paymentReference,
            'amount'            => (float) $booking['total_amount'],
        ];
    }

    /**
     * Process an incoming Payment Gateway webhook callback.
     * Enforces HMAC signature verification, amount matching, idempotency, atomic stock move, and e-ticket issuance.
     */
    public function processWebhook(array $payload, string $rawBody, string $signatureHeader): array
    {
        $db             = \Config\Database::connect();
        $now            = date('Y-m-d H:i:s');
        $signatureValid = $this->verifySignature($rawBody, $signatureHeader);

        $paymentRef     = trim((string) ($payload['payment_reference'] ?? ''));
        $gatewayEventId = trim((string) ($payload['gateway_event_id'] ?? ''));
        $status         = strtolower(trim((string) ($payload['status'] ?? '')));
        $amount         = (float) ($payload['amount'] ?? 0);

        if ($paymentRef === '' || $gatewayEventId === '' || ! in_array($status, ['paid', 'failed', 'expired'], true)) {
            return ['http_code' => 422, 'success' => false, 'message' => 'Payload callback tidak lengkap atau status tidak valid.'];
        }

        $payment = $db->table('payments')->where('payment_reference', $paymentRef)->get()->getRowArray();
        if (! $payment) {
            return ['http_code' => 404, 'success' => false, 'message' => 'Referensi pembayaran tidak ditemukan.'];
        }

        // 1. Check signature validity & log attempt
        if (! $signatureValid) {
            $db->table('payment_logs')->insert([
                'payment_id'       => (int) $payment['id'],
                'gateway_event_id' => $gatewayEventId . '-INVALID-' . substr(bin2hex(random_bytes(3)), 0, 6),
                'payload'          => $rawBody,
                'signature_valid'  => 0,
                'processed_at'     => $now,
                'created_at'       => $now,
            ]);

            return ['http_code' => 401, 'success' => false, 'message' => 'Signature callback tidak valid.'];
        }

        // 2. Idempotency check by gateway_event_id
        $existingLog = $db->table('payment_logs')->where('gateway_event_id', $gatewayEventId)->get()->getRowArray();
        if ($existingLog) {
            return [
                'http_code'  => 200,
                'success'    => true,
                'idempotent' => true,
                'message'    => 'Callback sudah pernah diproses sebelumnya (idempotent).',
            ];
        }

        // 3. Match amount
        if (abs((float) $payment['amount'] - $amount) > 0.01) {
            $db->table('payment_logs')->insert([
                'payment_id'       => (int) $payment['id'],
                'gateway_event_id' => $gatewayEventId,
                'payload'          => $rawBody,
                'signature_valid'  => 1,
                'processed_at'     => $now,
                'created_at'       => $now,
            ]);

            return ['http_code' => 422, 'success' => false, 'message' => 'Nominal callback tidak cocok dengan tagihan booking.'];
        }

        return $this->applyPaymentOutcome(
            (int) $payment['id'],
            $status,
            null,
            $gatewayEventId,
            $rawBody,
            true
        );
    }

    /**
     * Manual verification by Admin or owning Event Organizer.
     */
    public function verifyManualPayment(int $paymentId, int $verifierUserId, string $decision): array
    {
        $decision = strtolower($decision);
        if (! in_array($decision, ['paid', 'failed'], true)) {
            return ['success' => false, 'message' => 'Keputusan verifikasi harus paid atau failed.'];
        }

        $rawPayload = json_encode([
            'source'      => 'manual_verification',
            'verified_by' => $verifierUserId,
            'decision'    => $decision,
            'timestamp'   => date('Y-m-d H:i:s'),
        ]);

        $res = $this->applyPaymentOutcome(
            $paymentId,
            $decision,
            $verifierUserId,
            'MANUAL-' . $paymentId . '-' . time(),
            $rawPayload ?: '{}',
            true
        );

        return [
            'success' => (bool) ($res['success'] ?? false),
            'message' => (string) ($res['message'] ?? ''),
        ];
    }

    /**
     * Refund a paid booking: cancel e-tickets, decrement sold_qty, update statuses.
     */
    public function refundBooking(int $bookingId, int $actorUserId): array
    {
        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();

        try {
            $booking = $db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$bookingId])->getRowArray();
            if (! $booking) {
                throw new \RuntimeException('Booking tidak ditemukan.');
            }
            if ($booking['status'] !== 'paid') {
                throw new \RuntimeException('Hanya booking berstatus Lunas yang dapat di-refund.');
            }

            // Ensure no ticket has already been checked in
            $usedCount = $db->table('e_tickets')
                ->where('booking_id', $bookingId)
                ->where('status', 'used')
                ->countAllResults();

            if ($usedCount > 0) {
                throw new \RuntimeException('Refund ditolak: sudah terdapat tiket yang digunakan untuk check-in.');
            }

            $items = $db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray();
            foreach ($items as $item) {
                $db->query(
                    'UPDATE ticket_categories
                     SET sold_qty = GREATEST(0, CAST(sold_qty AS SIGNED) - ?), updated_at = ?
                     WHERE id = ?',
                    [(int) $item['quantity'], $now, (int) $item['ticket_category_id']]
                );
            }

            $db->table('bookings')->where('id', $bookingId)->update(['status' => 'refunded', 'updated_at' => $now]);
            $db->table('payments')
                ->where('booking_id', $bookingId)
                ->where('payment_status', 'paid')
                ->update(['payment_status' => 'refunded', 'updated_at' => $now]);

            $this->ticketService->cancelTicketsForBooking($bookingId);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan status refund.');
            }

            $db->transCommit();

            $this->logger->log(
                $actorUserId,
                'booking.refunded',
                "Booking {$booking['booking_code']} di-refund, e-ticket dibatalkan, dan kuota tiket dikembalikan."
            );

            return ['success' => true, 'message' => 'Booking berhasil di-refund dan e-ticket telah dibatalkan.'];
        } catch (\Throwable $e) {
            $db->transRollback();

            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Core atomic state transition for payment verification (webhook or manual).
     */
    private function applyPaymentOutcome(
        int $paymentId,
        string $outcome,
        ?int $verifierUserId,
        string $gatewayEventId,
        string $rawPayload,
        bool $signatureValid
    ): array {
        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();

        try {
            $payment = $db->query('SELECT * FROM payments WHERE id = ? FOR UPDATE', [$paymentId])->getRowArray();
            if (! $payment) {
                throw new \RuntimeException('Data pembayaran tidak ditemukan.');
            }

            $booking = $db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [(int) $payment['booking_id']])->getRowArray();
            if (! $booking) {
                throw new \RuntimeException('Data booking terkait tidak ditemukan.');
            }

            // Record audit log of callback/verification
            $db->table('payment_logs')->insert([
                'payment_id'       => $paymentId,
                'gateway_event_id' => $gatewayEventId,
                'payload'          => $rawPayload,
                'signature_valid'  => $signatureValid ? 1 : 0,
                'processed_at'     => $now,
                'created_at'       => $now,
            ]);

            // Prevent double-completion: only ONE successful payment may settle a booking
            if ($booking['status'] === 'paid') {
                $db->transCommit();

                return [
                    'http_code'  => 200,
                    'success'    => true,
                    'idempotent' => true,
                    'message'    => 'Booking ini sudah berstatus Lunas sebelumnya.',
                ];
            }

            if ($booking['status'] !== 'pending') {
                throw new \RuntimeException('Transisi status tidak sah: booking saat ini berstatus ' . status_label_id($booking['status']) . '.');
            }

            if ($payment['payment_status'] !== 'pending') {
                throw new \RuntimeException('Percobaan pembayaran ini sudah selesai diproses (Status: ' . status_label_id($payment['payment_status']) . ').');
            }

            $items = $db->table('booking_items')->where('booking_id', (int) $booking['id'])->get()->getResultArray();

            if ($outcome === 'paid') {
                // Move stock atomically from reserved_qty -> sold_qty
                foreach ($items as $item) {
                    $qty = (int) $item['quantity'];
                    $db->query(
                        'UPDATE ticket_categories
                         SET reserved_qty = GREATEST(0, CAST(reserved_qty AS SIGNED) - ?),
                             sold_qty     = sold_qty + ?,
                             updated_at   = ?
                         WHERE id = ?',
                        [$qty, $qty, $now, (int) $item['ticket_category_id']]
                    );
                }

                // Mark this payment as paid
                $db->table('payments')->where('id', $paymentId)->update([
                    'payment_status' => 'paid',
                    'verified_by'    => $verifierUserId,
                    'paid_at'        => $now,
                    'updated_at'     => $now,
                ]);

                // Mark any other still-pending payment attempts on the same booking as expired
                $db->table('payments')
                    ->where('booking_id', (int) $booking['id'])
                    ->where('id !=', $paymentId)
                    ->where('payment_status', 'pending')
                    ->update(['payment_status' => 'expired', 'updated_at' => $now]);

                // Update booking to paid
                $db->table('bookings')->where('id', (int) $booking['id'])->update([
                    'status'     => 'paid',
                    'updated_at' => $now,
                ]);

                // Issue e-tickets with unique QR tokens
                $this->ticketService->issueTicketsForBooking((int) $booking['id']);

                if ($db->transStatus() === false) {
                    throw new \RuntimeException('Gagal menyelesaikan verifikasi pembayaran.');
                }

                $db->transCommit();

                $this->logger->log(
                    $verifierUserId ?? (int) $booking['user_id'],
                    'payment.paid',
                    "Pembayaran {$payment['payment_reference']} untuk booking {$booking['booking_code']} terverifikasi LUNAS dan E-Ticket diterbitkan."
                );

                return [
                    'http_code' => 200,
                    'success'   => true,
                    'message'   => 'Pembayaran terverifikasi LUNAS! E-Ticket dan QR Code telah diterbitkan.',
                ];
            }

            if ($outcome === 'failed') {
                $db->table('payments')->where('id', $paymentId)->update([
                    'payment_status' => 'failed',
                    'verified_by'    => $verifierUserId,
                    'updated_at'     => $now,
                ]);

                $db->transCommit();

                $this->logger->log(
                    $verifierUserId ?? (int) $booking['user_id'],
                    'payment.failed',
                    "Pembayaran {$payment['payment_reference']} ditolak / gagal. Booking {$booking['booking_code']} masih menunggu pembayaran ulang."
                );

                return [
                    'http_code' => 200,
                    'success'   => true,
                    'message'   => 'Pembayaran ditandai Gagal. Customer dapat mencoba metode pembayaran lain sebelum kedaluwarsa.',
                ];
            }

            // outcome === 'expired' -> release stock and expire booking
            foreach ($items as $item) {
                $db->query(
                    'UPDATE ticket_categories
                     SET reserved_qty = GREATEST(0, CAST(reserved_qty AS SIGNED) - ?), updated_at = ?
                     WHERE id = ?',
                    [(int) $item['quantity'], $now, (int) $item['ticket_category_id']]
                );
            }

            $db->table('payments')->where('id', $paymentId)->update([
                'payment_status' => 'expired',
                'updated_at'     => $now,
            ]);
            $db->table('bookings')->where('id', (int) $booking['id'])->update([
                'status'     => 'expired',
                'updated_at' => $now,
            ]);

            $db->transCommit();

            return [
                'http_code' => 200,
                'success'   => true,
                'message'   => 'Pembayaran kedaluwarsa. Booking ditutup dan stok tiket dilepaskan kembali.',
            ];
        } catch (\Throwable $e) {
            $db->transRollback();

            return [
                'http_code' => 422,
                'success'   => false,
                'message'   => $e->getMessage(),
            ];
        }
    }
}
