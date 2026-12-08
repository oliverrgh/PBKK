<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_code',
        'user_id',
        'event_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'booking_date',
        'subtotal',
        'admin_fee',
        'discount',
        'total_amount',
        'status',
        'expired_at',
    ];

    public function findDetailByCode(string $bookingCode): ?array
    {
        $db  = \Config\Database::connect();
        $row = $db->table('bookings b')
            ->select('b.*, e.event_name, e.slug AS event_slug, e.event_date, e.start_time, e.end_time, e.venue, e.city, e.address, e.poster, e.organizer_id, ec.category_name, u.name AS user_name')
            ->join('events e', 'e.id = b.event_id')
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->join('users u', 'u.id = b.user_id')
            ->where('b.booking_code', $bookingCode)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function getCustomerBookings(int $userId, ?string $status = null): array
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('bookings b')
            ->select('b.*, e.event_name, e.slug AS event_slug, e.event_date, e.start_time, e.venue, e.city, e.poster, ec.category_name')
            ->select('(SELECT COALESCE(SUM(bi.quantity), 0) FROM booking_items bi WHERE bi.booking_id = b.id) AS total_tickets', false)
            ->join('events e', 'e.id = b.event_id')
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->where('b.user_id', $userId)
            ->orderBy('b.booking_date', 'DESC');

        if (! empty($status)) {
            $builder->where('b.status', $status);
        }

        return $builder->get()->getResultArray();
    }

    public function getManagedBookings(?int $organizerId = null, ?string $status = null, ?int $eventId = null): array
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('bookings b')
            ->select('b.*, e.event_name, e.event_date, e.organizer_id, u.name AS user_name, u.email AS user_email')
            ->select('(SELECT COALESCE(SUM(bi.quantity), 0) FROM booking_items bi WHERE bi.booking_id = b.id) AS total_tickets', false)
            ->join('events e', 'e.id = b.event_id')
            ->join('users u', 'u.id = b.user_id')
            ->orderBy('b.booking_date', 'DESC');

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        if (! empty($status)) {
            $builder->where('b.status', $status);
        }

        if ($eventId !== null && $eventId > 0) {
            $builder->where('b.event_id', $eventId);
        }

        return $builder->get()->getResultArray();
    }
}
