<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentLogModel extends Model
{
    protected $table         = 'payment_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'payment_id',
        'gateway_event_id',
        'payload',
        'signature_valid',
        'processed_at',
        'created_at',
    ];

    public function getByPayment(int $paymentId): array
    {
        return $this->where('payment_id', $paymentId)->orderBy('created_at', 'DESC')->findAll();
    }
}
