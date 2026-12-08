<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table          = 'events';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'organizer_id',
        'category_id',
        'event_name',
        'slug',
        'description',
        'poster',
        'event_date',
        'start_time',
        'end_time',
        'venue',
        'city',
        'address',
        'status',
        'is_featured',
    ];

    public function getPublishedEvents(array $filters = []): array
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('events e')
            ->select('e.*, ec.category_name, ec.slug AS category_slug, ec.icon AS category_icon, u.name AS organizer_name')
            ->select('(SELECT COALESCE(MIN(CASE WHEN (CAST(tc.quota AS SIGNED) - CAST(tc.reserved_qty AS SIGNED) - CAST(tc.sold_qty AS SIGNED)) > 0 THEN tc.price END), MIN(tc.price)) FROM ticket_categories tc WHERE tc.event_id = e.id AND tc.deleted_at IS NULL AND tc.status = "active") AS min_price', false)
            ->select('(SELECT COALESCE(SUM(tc.quota), 0) FROM ticket_categories tc WHERE tc.event_id = e.id AND tc.deleted_at IS NULL AND tc.status = "active") AS total_quota', false)
            ->select('(SELECT COALESCE(SUM(tc.sold_qty), 0) FROM ticket_categories tc WHERE tc.event_id = e.id AND tc.deleted_at IS NULL) AS total_sold', false)
            ->select('(SELECT COALESCE(SUM(GREATEST(0, CAST(tc.quota AS SIGNED) - CAST(tc.reserved_qty AS SIGNED) - CAST(tc.sold_qty AS SIGNED))), 0) FROM ticket_categories tc WHERE tc.event_id = e.id AND tc.deleted_at IS NULL AND tc.status = "active") AS total_available', false)
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->join('users u', 'u.id = e.organizer_id')
            ->where('e.deleted_at IS NULL')
            ->where('e.status', 'published');

        if (! empty($filters['category'])) {
            $builder->where('ec.slug', $filters['category']);
        }

        if (! empty($filters['city'])) {
            $builder->where('e.city', $filters['city']);
        }

        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('e.event_name', $q)
                ->orLike('e.venue', $q)
                ->orLike('e.city', $q)
                ->orLike('ec.category_name', $q)
                ->orLike('e.description', $q)
                ->groupEnd();
        }

        if (! empty($filters['featured'])) {
            $builder->where('e.is_featured', 1);
        }

        $sort = $filters['sort'] ?? 'date_asc';
        match ($sort) {
            'popular'    => $builder->orderBy('total_sold', 'DESC')->orderBy('e.event_date', 'ASC'),
            'price_asc'  => $builder->orderBy('min_price', 'ASC'),
            'price_desc' => $builder->orderBy('min_price', 'DESC'),
            'newest'     => $builder->orderBy('e.created_at', 'DESC'),
            default      => $builder->orderBy('e.event_date', 'ASC'),
        };

        if (! empty($filters['limit'])) {
            $builder->limit((int) $filters['limit']);
        }

        return $builder->get()->getResultArray();
    }

    public function findDetailBySlug(string $slug): ?array
    {
        $db  = \Config\Database::connect();
        $row = $db->table('events e')
            ->select('e.*, ec.category_name, ec.slug AS category_slug, ec.icon AS category_icon, u.name AS organizer_name, u.email AS organizer_email')
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->join('users u', 'u.id = e.organizer_id')
            ->where('e.slug', $slug)
            ->where('e.deleted_at IS NULL')
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function getManagedEvents(?int $organizerId = null, ?string $status = null, ?string $search = null): array
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('events e')
            ->select('e.*, ec.category_name, u.name AS organizer_name')
            ->select('(SELECT COALESCE(SUM(tc.quota), 0) FROM ticket_categories tc WHERE tc.event_id = e.id AND tc.deleted_at IS NULL) AS total_quota', false)
            ->select('(SELECT COALESCE(SUM(tc.sold_qty), 0) FROM ticket_categories tc WHERE tc.event_id = e.id AND tc.deleted_at IS NULL) AS total_sold', false)
            ->select('(SELECT COALESCE(SUM(tc.reserved_qty), 0) FROM ticket_categories tc WHERE tc.event_id = e.id AND tc.deleted_at IS NULL) AS total_reserved', false)
            ->select('(SELECT COUNT(*) FROM ticket_categories tc WHERE tc.event_id = e.id AND tc.deleted_at IS NULL) AS ticket_type_count', false)
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->join('users u', 'u.id = e.organizer_id')
            ->where('e.deleted_at IS NULL')
            ->orderBy('e.created_at', 'DESC');

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        if (! empty($status)) {
            $builder->where('e.status', $status);
        }

        if (! empty($search)) {
            $builder->groupStart()
                ->like('e.event_name', $search)
                ->orLike('e.venue', $search)
                ->orLike('e.city', $search)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }

    public function getDistinctCities(): array
    {
        $rows = $this->select('city')
            ->where('status', 'published')
            ->distinct()
            ->orderBy('city', 'ASC')
            ->findAll();

        return array_column($rows, 'city');
    }
}
