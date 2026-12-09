<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderStatusLogModel extends Model
{
    protected $table            = 'order_status_logs';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'order_id',
        'changed_by',
        'status_type',
        'old_status',
        'new_status',
        'note',
        'created_at',
    ];

    public function record(int $orderId, ?int $changedBy, string $type, ?string $oldStatus, string $newStatus, ?string $note = null): void
    {
        $this->insert([
            'order_id'    => $orderId,
            'changed_by'  => $changedBy,
            'status_type' => $type,
            'old_status'  => $oldStatus,
            'new_status'  => $newStatus,
            'note'        => $note,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    public function getTimeline(int $orderId): array
    {
        return $this->select('order_status_logs.*, users.name AS actor_name, users.role AS actor_role')
            ->join('users', 'users.id = order_status_logs.changed_by', 'left')
            ->where('order_status_logs.order_id', $orderId)
            ->orderBy('order_status_logs.created_at', 'DESC')
            ->orderBy('order_status_logs.id', 'DESC')
            ->findAll();
    }
}
