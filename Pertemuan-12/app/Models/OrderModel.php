<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'user_id',
        'address_id',
        'order_number',
        'order_date',
        'subtotal',
        'shipping_cost',
        'total',
        'order_status',
        'notes',
        'status_updated_by',
        'status_updated_at',
    ];

    public function getFullOrder(int $orderId): ?array
    {
        return $this->select('orders.*, users.name AS customer_name, users.email AS customer_email, users.phone AS customer_phone, addresses.recipient_name, addresses.phone AS recipient_phone, addresses.address AS shipping_address, addresses.city, addresses.province, addresses.postal_code, payments.id AS payment_id, payments.method AS payment_method, payments.amount AS payment_amount, payments.proof_file, payments.payment_status, payments.verification_note, payments.verified_by, payments.verified_at, verifier.name AS verified_by_name, shipments.id AS shipment_id, shipments.courier, shipments.tracking_number, shipments.shipment_status, shipments.shipped_at, shipments.delivered_at')
            ->join('users', 'users.id = orders.user_id')
            ->join('addresses', 'addresses.id = orders.address_id')
            ->join('payments', 'payments.order_id = orders.id', 'left')
            ->join('users AS verifier', 'verifier.id = payments.verified_by', 'left')
            ->join('shipments', 'shipments.order_id = orders.id', 'left')
            ->where('orders.id', $orderId)
            ->first();
    }

    public function generateOrderNumber(): string
    {
        $prefix = 'SE-' . date('Ymd') . '-';
        $random = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $candidate = $prefix . $random;

        while ($this->where('order_number', $candidate)->first()) {
            $candidate = $prefix . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        }

        return $candidate;
    }

    public function buildAdminListQuery(?string $search = null, ?string $orderStatus = null, ?string $paymentStatus = null): self
    {
        $this->select('orders.*, users.name AS customer_name, users.email AS customer_email, payments.payment_status, payments.proof_file, shipments.courier, shipments.tracking_number, shipments.shipment_status')
            ->join('users', 'users.id = orders.user_id')
            ->join('payments', 'payments.order_id = orders.id', 'left')
            ->join('shipments', 'shipments.order_id = orders.id', 'left');

        if (! empty($search)) {
            $term = trim($search);
            $this->groupStart()
                ->like('orders.order_number', $term)
                ->orLike('users.name', $term)
                ->orLike('users.email', $term)
                ->groupEnd();
        }

        if (! empty($orderStatus)) {
            $this->where('orders.order_status', $orderStatus);
        }

        if (! empty($paymentStatus)) {
            $this->where('payments.payment_status', $paymentStatus);
        }

        $this->orderBy('orders.order_date', 'DESC');

        return $this;
    }
}
