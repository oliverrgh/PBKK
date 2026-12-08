<?php

namespace App\Models;

use CodeIgniter\Model;

class ETicketModel extends Model
{
    protected $table         = 'e_tickets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_item_id',
        'booking_id',
        'event_id',
        'ticket_code',
        'attendee_name',
        'attendee_email',
        'qr_token',
        'status',
        'issued_at',
    ];

    public function getCustomerTickets(int $userId): array
    {
        $db = \Config\Database::connect();

        return $db->table('e_tickets et')
            ->select('et.*, b.booking_code, b.status AS booking_status, bi.ticket_name_snapshot, bi.unit_price, e.event_name, e.slug AS event_slug, e.event_date, e.start_time, e.end_time, e.venue, e.city, e.address, e.poster, ec.category_name')
            ->select('(SELECT ci.checkin_time FROM check_ins ci WHERE ci.e_ticket_id = et.id AND ci.status = "success" ORDER BY ci.checkin_time DESC LIMIT 1) AS checked_in_at', false)
            ->join('bookings b', 'b.id = et.booking_id')
            ->join('booking_items bi', 'bi.id = et.booking_item_id')
            ->join('events e', 'e.id = et.event_id')
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->where('b.user_id', $userId)
            ->orderBy('et.issued_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function findDetailByCode(string $ticketCode): ?array
    {
        $db  = \Config\Database::connect();
        $row = $db->table('e_tickets et')
            ->select('et.*, b.booking_code, b.user_id, b.status AS booking_status, b.total_amount, bi.ticket_name_snapshot, bi.unit_price, e.event_name, e.slug AS event_slug, e.event_date, e.start_time, e.end_time, e.venue, e.city, e.address, e.poster, e.organizer_id, ec.category_name, u.name AS organizer_name')
            ->select('(SELECT ci.checkin_time FROM check_ins ci WHERE ci.e_ticket_id = et.id AND ci.status = "success" ORDER BY ci.checkin_time DESC LIMIT 1) AS checked_in_at', false)
            ->join('bookings b', 'b.id = et.booking_id')
            ->join('booking_items bi', 'bi.id = et.booking_item_id')
            ->join('events e', 'e.id = et.event_id')
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->join('users u', 'u.id = e.organizer_id')
            ->where('et.ticket_code', $ticketCode)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function getManagedTickets(?int $organizerId = null, ?int $eventId = null, ?string $status = null): array
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('e_tickets et')
            ->select('et.*, b.booking_code, bi.ticket_name_snapshot, e.event_name, e.event_date, e.organizer_id')
            ->select('(SELECT ci.checkin_time FROM check_ins ci WHERE ci.e_ticket_id = et.id AND ci.status = "success" ORDER BY ci.checkin_time DESC LIMIT 1) AS checked_in_at', false)
            ->join('bookings b', 'b.id = et.booking_id')
            ->join('booking_items bi', 'bi.id = et.booking_item_id')
            ->join('events e', 'e.id = et.event_id')
            ->orderBy('et.issued_at', 'DESC');

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        if ($eventId !== null && $eventId > 0) {
            $builder->where('et.event_id', $eventId);
        }

        if (! empty($status)) {
            $builder->where('et.status', $status);
        }

        return $builder->get()->getResultArray();
    }
}
