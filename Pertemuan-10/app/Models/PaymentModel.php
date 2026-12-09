<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_id',
        'method',
        'amount',
        'proof_file',
        'payment_status',
        'verification_note',
        'verified_by',
        'verified_at',
    ];

    public function findByOrderId(int $orderId): ?array
    {
        return $this->where('order_id', $orderId)->first();
    }
}
