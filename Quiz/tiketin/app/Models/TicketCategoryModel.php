<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketCategoryModel extends Model
{
    protected $table          = 'ticket_categories';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'event_id',
        'ticket_name',
        'description',
        'price',
        'quota',
        'reserved_qty',
        'sold_qty',
        'max_per_order',
        'sale_start',
        'sale_end',
        'status',
    ];

    public function getByEvent(int $eventId, bool $activeOnly = false): array
    {
        $builder = $this->where('event_id', $eventId)->orderBy('price', 'ASC');
        if ($activeOnly) {
            $builder->where('status', 'active');
        }
        $rows = $builder->findAll();

        $now = time();
        foreach ($rows as &$row) {
            $available           = max(0, (int) $row['quota'] - (int) $row['reserved_qty'] - (int) $row['sold_qty']);
            $row['available_qty'] = $available;

            $withinPeriod = true;
            if (! empty($row['sale_start']) && strtotime($row['sale_start']) > $now) {
                $withinPeriod = false;
            }
            if (! empty($row['sale_end']) && strtotime($row['sale_end']) < $now) {
                $withinPeriod = false;
            }
            $row['within_sale_period'] = $withinPeriod;
            $row['is_purchasable']     = ($row['status'] === 'active') && $available > 0 && $withinPeriod;
        }
        unset($row);

        return $rows;
    }

    public static function availableQty(array $ticketCategory): int
    {
        return max(
            0,
            (int) ($ticketCategory['quota'] ?? 0)
            - (int) ($ticketCategory['reserved_qty'] ?? 0)
            - (int) ($ticketCategory['sold_qty'] ?? 0)
        );
    }
}
