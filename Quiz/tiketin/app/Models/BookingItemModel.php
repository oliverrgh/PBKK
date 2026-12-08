<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingItemModel extends Model
{
    protected $table         = 'booking_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_id',
        'ticket_category_id',
        'ticket_name_snapshot',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    public function getByBooking(int $bookingId): array
    {
        return $this->where('booking_id', $bookingId)->findAll();
    }
}
