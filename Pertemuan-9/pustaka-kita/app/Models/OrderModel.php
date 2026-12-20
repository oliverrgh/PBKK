<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_code',
        'user_id',
        'recipient_name',
        'phone',
        'shipping_address',
        'payment_method',
        'total_price',
        'status',
        'notes',
    ];

    public function getUserOrders(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    public function getAdminOrders(?string $status = null): array
    {
        $builder = $this->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = orders.user_id', 'left');

        if (! empty($status) && in_array($status, ['pending', 'paid', 'shipped', 'completed', 'cancelled'], true)) {
            $builder->where('orders.status', $status);
        }

        return $builder->orderBy('orders.created_at', 'DESC')
            ->orderBy('orders.id', 'DESC')
            ->findAll();
    }

    public function getRecentOrders(int $limit = 6): array
    {
        return $this->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->orderBy('orders.created_at', 'DESC')
            ->orderBy('orders.id', 'DESC')
            ->findAll($limit);
    }

    public function getRevenueStats(): array
    {
        $revenueRow = $this->selectSum('total_price', 'total_revenue')
            ->where('status !=', 'cancelled')
            ->get()
            ->getRowArray();

        $totalOrders = $this->countAllResults(false);
        $this->resetQuery();

        $pendingOrders = $this->where('status', 'pending')->countAllResults();

        return [
            'total_revenue'  => (int) ($revenueRow['total_revenue'] ?? 0),
            'total_orders'   => (int) $totalOrders,
            'pending_orders' => (int) $pendingOrders,
        ];
    }
}
