<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'order_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_id',
        'book_id',
        'book_title',
        'book_format',
        'price',
        'quantity',
        'subtotal',
    ];

    public function getByOrderId(int $orderId): array
    {
        return $this->where('order_id', $orderId)->findAll();
    }

    public function getGroupedByOrderIds(array $orderIds): array
    {
        if (empty($orderIds)) {
            return [];
        }

        $items = $this->whereIn('order_id', $orderIds)->findAll();
        $grouped = [];
        foreach ($items as $item) {
            $grouped[$item['order_id']][] = $item;
        }
        return $grouped;
    }
}
