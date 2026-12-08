<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\ETicketModel;

class TicketService
{
    public function calculateAvailable(int $quota, int $reservedQty, int $soldQty): int
    {
        return max(0, $quota - $reservedQty - $soldQty);
    }

    public function calculatePricing(float $unitPrice, int $quantity, float $adminFee = 5000.0, float $discount = 0.0): array
    {
        $subtotal = round($unitPrice * $quantity, 2);
        $total    = max(0.0, round($subtotal + $adminFee - $discount, 2));

        return [
            'unit_price'   => $unitPrice,
            'quantity'     => $quantity,
            'subtotal'     => $subtotal,
            'admin_fee'    => $adminFee,
            'discount'     => $discount,
            'total_amount' => $total,
        ];
    }

    /**
     * Issue e-tickets idempotently for a paid booking.
     *
     * @return list<array<string, mixed>>
     */
    public function issueTicketsForBooking(int $bookingId): array
    {
        $eTicketModel = new ETicketModel();

        // Idempotency guard: if tickets already exist for this booking, return them
        $existing = $eTicketModel->where('booking_id', $bookingId)->findAll();
        if (! empty($existing)) {
            return $existing;
        }

        $booking = (new BookingModel())->find($bookingId);
        if (! $booking) {
            return [];
        }

        $items  = (new BookingItemModel())->getByBooking($bookingId);
        $now    = date('Y-m-d H:i:s');
        $issued = [];
        $seq    = 0;

        foreach ($items as $item) {
            $qty = (int) $item['quantity'];
            for ($i = 1; $i <= $qty; $i++) {
                $seq++;
                $ticketCode = sprintf(
                    'ETK-%d%02d-%s',
                    $bookingId,
                    $seq,
                    strtoupper(bin2hex(random_bytes(3)))
                );
                $qrToken = bin2hex(random_bytes(24));

                $attendeeName = $seq === 1
                    ? $booking['customer_name']
                    : $booking['customer_name'] . ' (Peserta #' . $seq . ')';

                $record = [
                    'booking_item_id' => (int) $item['id'],
                    'booking_id'      => $bookingId,
                    'event_id'        => (int) $booking['event_id'],
                    'ticket_code'     => $ticketCode,
                    'attendee_name'   => $attendeeName,
                    'attendee_email'  => $booking['customer_email'],
                    'qr_token'        => $qrToken,
                    'status'          => 'valid',
                    'issued_at'       => $now,
                ];

                $id           = $eTicketModel->insert($record, true);
                $record['id'] = $id;
                $issued[]     = $record;
            }
        }

        return $issued;
    }

    public function cancelTicketsForBooking(int $bookingId): void
    {
        (new ETicketModel())
            ->where('booking_id', $bookingId)
            ->set(['status' => 'cancelled'])
            ->update();
    }
}
