<?php

namespace App\Models;

use CodeIgniter\Model;

class EventOfficerModel extends Model
{
    protected $table         = 'event_officers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['event_id', 'officer_id', 'assigned_at'];

    public function getAssignedEventIds(int $officerId): array
    {
        $rows = $this->where('officer_id', $officerId)->findAll();

        return array_map('intval', array_column($rows, 'event_id'));
    }

    public function getAssignedEvents(int $officerId): array
    {
        $db = \Config\Database::connect();

        return $db->table('event_officers eo')
            ->select('e.*, ec.category_name, eo.assigned_at')
            ->select('(SELECT COUNT(*) FROM e_tickets et WHERE et.event_id = e.id AND et.status != "cancelled") AS total_tickets', false)
            ->select('(SELECT COUNT(*) FROM e_tickets et WHERE et.event_id = e.id AND et.status = "used") AS checked_in_tickets', false)
            ->join('events e', 'e.id = eo.event_id')
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->where('eo.officer_id', $officerId)
            ->where('e.deleted_at IS NULL')
            ->orderBy('e.event_date', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getOfficersForEvent(int $eventId): array
    {
        $db = \Config\Database::connect();

        return $db->table('event_officers eo')
            ->select('eo.*, u.name, u.email, u.phone')
            ->join('users u', 'u.id = eo.officer_id')
            ->where('eo.event_id', $eventId)
            ->where('u.deleted_at IS NULL')
            ->orderBy('u.name', 'ASC')
            ->get()
            ->getResultArray();
    }
}
