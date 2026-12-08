<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_id',
        'payment_reference',
        'payment_method',
        'payment_channel',
        'amount',
        'payment_status',
        'proof_file',
        'verified_by',
        'paid_at',
    ];

    public function getByBooking(int $bookingId): array
    {
        return $this->where('booking_id', $bookingId)->orderBy('created_at', 'DESC')->findAll();
    }

    public function getManagedPayments(?int $organizerId = null, ?string $status = null): array
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('payments p')
            ->select('p.*, b.booking_code, b.customer_name, b.customer_email, b.status AS booking_status, e.event_name, e.organizer_id, v.name AS verifier_name')
            ->join('bookings b', 'b.id = p.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->join('users v', 'v.id = p.verified_by', 'left')
            ->orderBy('p.created_at', 'DESC');

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        if (! empty($status)) {
            $builder->where('p.payment_status', $status);
        }

        return $builder->get()->getResultArray();
    }
}
