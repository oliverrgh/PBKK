<?php

namespace App\Models;

use CodeIgniter\Model;

class CheckInModel extends Model
{
    protected $table         = 'check_ins';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'e_ticket_id',
        'officer_id',
        'event_id',
        'checkin_time',
        'status',
        'notes',
        'created_at',
    ];

    public function getRecentCheckIns(?int $eventId = null, ?int $organizerId = null, ?array $allowedEventIds = null, int $limit = 50): array
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('check_ins ci')
            ->select('ci.*, et.ticket_code, et.attendee_name, et.attendee_email, bi.ticket_name_snapshot, e.event_name, u.name AS officer_name')
            ->join('e_tickets et', 'et.id = ci.e_ticket_id', 'left')
            ->join('booking_items bi', 'bi.id = et.booking_item_id', 'left')
            ->join('events e', 'e.id = ci.event_id')
            ->join('users u', 'u.id = ci.officer_id')
            ->orderBy('ci.checkin_time', 'DESC')
            ->limit($limit);

        if ($eventId !== null && $eventId > 0) {
            $builder->where('ci.event_id', $eventId);
        }

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        if ($allowedEventIds !== null) {
            if ($allowedEventIds === []) {
                return [];
            }
            $builder->whereIn('ci.event_id', $allowedEventIds);
        }

        return $builder->get()->getResultArray();
    }
}
