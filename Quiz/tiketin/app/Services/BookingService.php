<?php

namespace App\Services;

use Config\Tiketin;

class BookingService
{
    private Tiketin $config;
    private ActivityLogService $logger;

    public function __construct()
    {
        $this->config = config(Tiketin::class);
        $this->logger = new ActivityLogService();
    }

    /**
     * Automatically expire overdue pending bookings and release reserved ticket stock.
     */
    public function releaseExpiredBookings(): int
    {
        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $expiredBookings = $db->table('bookings')
            ->select('id, booking_code')
            ->where('status', 'pending')
            ->where('expired_at <=', $now)
            ->get()
            ->getResultArray();

        $releasedCount = 0;

        foreach ($expiredBookings as $eb) {
            $db->transBegin();
            try {
                $booking = $db->query(
                    'SELECT * FROM bookings WHERE id = ? AND status = ? FOR UPDATE',
                    [(int) $eb['id'], 'pending']
                )->getRowArray();

                if (! $booking) {
                    $db->transRollback();
                    continue;
                }

                $items = $db->table('booking_items')
                    ->where('booking_id', (int) $booking['id'])
                    ->get()
                    ->getResultArray();

                foreach ($items as $item) {
                    $db->query(
                        'UPDATE ticket_categories
                         SET reserved_qty = GREATEST(0, CAST(reserved_qty AS SIGNED) - ?), updated_at = ?
                         WHERE id = ?',
                        [(int) $item['quantity'], $now, (int) $item['ticket_category_id']]
                    );
                }

                $db->table('bookings')
                    ->where('id', (int) $booking['id'])
                    ->update(['status' => 'expired', 'updated_at' => $now]);

                $db->table('payments')
                    ->where('booking_id', (int) $booking['id'])
                    ->where('payment_status', 'pending')
                    ->update(['payment_status' => 'expired', 'updated_at' => $now]);

                if ($db->transStatus() === false) {
                    throw new \RuntimeException('Failed to expire booking.');
                }

                $db->transCommit();
                $releasedCount++;
            } catch (\Throwable $e) {
                $db->transRollback();
                log_message('error', 'releaseExpiredBookings error: ' . $e->getMessage());
            }
        }

        return $releasedCount;
    }

    /**
     * Create booking and reserve stock atomically using row-level locking (FOR UPDATE).
     *
     * @param array<int, int> $requestedItems Map of [ticket_category_id => quantity]
     */
    public function createBooking(int $userId, int $eventId, array $requestedItems, array $customerData, float $discount = 0.0): array
    {
        // Release any expired reservations first so stock accuracy stays 100%
        $this->releaseExpiredBookings();

        // Filter valid positive quantities
        $itemsClean = [];
        foreach ($requestedItems as $ticketCatId => $qty) {
            $qty = (int) $qty;
            if ($qty > 0) {
                $itemsClean[(int) $ticketCatId] = $qty;
            }
        }

        if ($itemsClean === []) {
            return ['success' => false, 'message' => 'Pilih minimal 1 tiket untuk melakukan pemesanan.'];
        }

        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();

        try {
            $event = $db->table('events')
                ->where('id', $eventId)
                ->where('deleted_at IS NULL')
                ->get()
                ->getRowArray();

            if (! $event || $event['status'] !== 'published') {
                throw new \RuntimeException('Acara tidak ditemukan atau belum dipublikasikan.');
            }

            $subtotal         = 0.0;
            $preparedItems    = [];
            $nowTs            = time();

            // Sort category IDs to avoid deadlocks under concurrent bookings
            ksort($itemsClean);

            foreach ($itemsClean as $tcId => $qty) {
                $tc = $db->query(
                    'SELECT * FROM ticket_categories WHERE id = ? AND event_id = ? AND deleted_at IS NULL FOR UPDATE',
                    [$tcId, $eventId]
                )->getRowArray();

                if (! $tc) {
                    throw new \RuntimeException('Kategori tiket tidak ditemukan.');
                }

                if ($tc['status'] !== 'active') {
                    throw new \RuntimeException("Kategori tiket \"{$tc['ticket_name']}\" sedang tidak aktif.");
                }

                if (! empty($tc['sale_start']) && strtotime($tc['sale_start']) > $nowTs) {
                    throw new \RuntimeException("Penjualan tiket \"{$tc['ticket_name']}\" belum dibuka.");
                }

                if (! empty($tc['sale_end']) && strtotime($tc['sale_end']) < $nowTs) {
                    throw new \RuntimeException("Periode penjualan tiket \"{$tc['ticket_name']}\" telah berakhir.");
                }

                if ($qty > (int) $tc['max_per_order']) {
                    throw new \RuntimeException("Maksimal pembelian untuk \"{$tc['ticket_name']}\" adalah {$tc['max_per_order']} tiket per transaksi.");
                }

                $available = (int) $tc['quota'] - (int) $tc['reserved_qty'] - (int) $tc['sold_qty'];
                if ($available < $qty) {
                    throw new \RuntimeException("Stok tiket \"{$tc['ticket_name']}\" tidak mencukupi (tersisa {$available} tiket).");
                }

                // Atomically reserve stock
                $db->query(
                    'UPDATE ticket_categories SET reserved_qty = reserved_qty + ?, updated_at = ? WHERE id = ?',
                    [$qty, $now, $tcId]
                );

                $unitPrice    = (float) $tc['price'];
                $itemSubtotal = round($unitPrice * $qty, 2);
                $subtotal    += $itemSubtotal;

                $preparedItems[] = [
                    'ticket_category_id'   => $tcId,
                    'ticket_name_snapshot' => $tc['ticket_name'],
                    'quantity'             => $qty,
                    'unit_price'           => $unitPrice,
                    'subtotal'             => $itemSubtotal,
                ];
            }

            $adminFee    = $subtotal > 0 ? $this->config->adminFee : 0.0;
            $discount    = max(0.0, min($subtotal, $discount));
            $totalAmount = max(0.0, round($subtotal + $adminFee - $discount, 2));
            $bookingCode = 'TKT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $expiredAt   = date('Y-m-d H:i:s', strtotime("+{$this->config->bookingExpiryMinutes} minutes"));

            $db->table('bookings')->insert([
                'booking_code'   => $bookingCode,
                'user_id'        => $userId,
                'event_id'       => $eventId,
                'customer_name'  => trim((string) ($customerData['customer_name'] ?? '')),
                'customer_email' => trim((string) ($customerData['customer_email'] ?? '')),
                'customer_phone' => trim((string) ($customerData['customer_phone'] ?? '')),
                'booking_date'   => $now,
                'subtotal'       => $subtotal,
                'admin_fee'      => $adminFee,
                'discount'       => $discount,
                'total_amount'   => $totalAmount,
                'status'         => 'pending',
                'expired_at'     => $expiredAt,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
            $bookingId = (int) $db->insertID();

            foreach ($preparedItems as $pItem) {
                $pItem['booking_id'] = $bookingId;
                $pItem['created_at'] = $now;
                $pItem['updated_at'] = $now;
                $db->table('booking_items')->insert($pItem);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi booking gagal disimpan.');
            }

            $db->transCommit();

            $this->logger->log(
                $userId,
                'booking.created',
                "Membuat booking {$bookingCode} untuk acara {$event['event_name']} senilai " . format_rupiah($totalAmount)
            );

            return [
                'success'      => true,
                'booking_id'   => $bookingId,
                'booking_code' => $bookingCode,
                'total_amount' => $totalAmount,
                'expired_at'   => $expiredAt,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Cancel a pending booking and release its reserved stock atomically.
     */
    public function cancelBooking(int $bookingId, int $actorUserId, string $reason = 'Dibatalkan'): array
    {
        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();

        try {
            $booking = $db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$bookingId])->getRowArray();
            if (! $booking) {
                throw new \RuntimeException('Booking tidak ditemukan.');
            }

            if ($booking['status'] !== 'pending') {
                throw new \RuntimeException('Hanya booking berstatus Menunggu Bayar yang dapat dibatalkan.');
            }

            $items = $db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray();
            foreach ($items as $item) {
                $db->query(
                    'UPDATE ticket_categories
                     SET reserved_qty = GREATEST(0, CAST(reserved_qty AS SIGNED) - ?), updated_at = ?
                     WHERE id = ?',
                    [(int) $item['quantity'], $now, (int) $item['ticket_category_id']]
                );
            }

            $db->table('bookings')
                ->where('id', $bookingId)
                ->update(['status' => 'cancelled', 'updated_at' => $now]);

            $db->table('payments')
                ->where('booking_id', $bookingId)
                ->where('payment_status', 'pending')
                ->update(['payment_status' => 'expired', 'updated_at' => $now]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal membatalkan booking.');
            }

            $db->transCommit();

            $this->logger->log(
                $actorUserId,
                'booking.cancelled',
                "Booking {$booking['booking_code']} dibatalkan ({$reason}) dan stok dikembalikan."
            );

            return ['success' => true, 'message' => 'Booking berhasil dibatalkan dan kuota tiket telah dilepas kembali.'];
        } catch (\Throwable $e) {
            $db->transRollback();

            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
