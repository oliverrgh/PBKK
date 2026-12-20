<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    protected $table            = 'bookings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'booking_code',
        'user_id',
        'studio_id',
        'booking_date',
        'start_time',
        'end_time',
        'duration',
        'total_price',
        'payment_proof',
        'status',
        'notes',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Check if a requested time slot overlaps with any existing non-cancelled booking.
     */
    public function isSlotBooked(
        int $studioId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $excludeBookingId = null
    ): bool {
        $builder = $this->where('studio_id', $studioId)
            ->where('booking_date', $date)
            ->where('status !=', 'cancelled')
            ->where('start_time <', $endTime)
            ->where('end_time >', $startTime);

        if ($excludeBookingId !== null) {
            $builder->where('id !=', $excludeBookingId);
        }

        return $builder->countAllResults() > 0;
    }

    /**
     * Get upcoming booked slots for a studio (for schedule display on booking page).
     */
    public function getUpcomingBookedSlots(int $studioId, int $limit = 10): array
    {
        return $this->select('booking_date, start_time, end_time, status')
            ->where('studio_id', $studioId)
            ->where('booking_date >=', date('Y-m-d'))
            ->where('status !=', 'cancelled')
            ->orderBy('booking_date', 'ASC')
            ->orderBy('start_time', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get all bookings for a specific customer with studio info.
     */
    public function getUserBookings(int $userId): array
    {
        return $this->select('bookings.*, studios.name AS studio_name, studios.room_type, studios.price_per_hour, studios.image AS studio_image')
            ->join('studios', 'studios.id = bookings.studio_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('bookings.created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get all bookings with customer and studio details (for admin).
     */
    public function getAllWithDetails(?string $status = null): array
    {
        $builder = $this->select('bookings.*, users.name AS customer_name, users.email AS customer_email, users.phone AS customer_phone, studios.name AS studio_name, studios.room_type')
            ->join('users', 'users.id = bookings.user_id')
            ->join('studios', 'studios.id = bookings.studio_id')
            ->orderBy('bookings.created_at', 'DESC');

        if ($status !== null && in_array($status, self::STATUSES, true)) {
            $builder->where('bookings.status', $status);
        }

        return $builder->findAll();
    }

    /**
     * Get recent bookings with details for dashboard overview.
     */
    public function getRecentWithDetails(int $limit = 6): array
    {
        return $this->select('bookings.*, users.name AS customer_name, studios.name AS studio_name, studios.room_type')
            ->join('users', 'users.id = bookings.user_id')
            ->join('studios', 'studios.id = bookings.studio_id')
            ->orderBy('bookings.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Calculate total revenue from confirmed and completed bookings.
     */
    public function getConfirmedRevenue(): int
    {
        $row = $this->selectSum('total_price')
            ->whereIn('status', ['confirmed', 'completed'])
            ->first();

        return (int) ($row['total_price'] ?? 0);
    }

    /**
     * Get summary counts and revenue statistics.
     */
    public function getStats(): array
    {
        return [
            'total_bookings'     => $this->countAllResults(true),
            'pending_bookings'   => $this->where('status', 'pending')->countAllResults(true),
            'confirmed_bookings' => $this->where('status', 'confirmed')->countAllResults(true),
            'completed_bookings' => $this->where('status', 'completed')->countAllResults(true),
            'cancelled_bookings' => $this->where('status', 'cancelled')->countAllResults(true),
            'total_revenue'      => $this->getConfirmedRevenue(),
        ];
    }

    /**
     * Generate a unique booking code in format SS-YYYYMMDD-XXXXX.
     */
    public function generateBookingCode(string $bookingDate): string
    {
        $datePart = date('Ymd', strtotime($bookingDate));

        do {
            $random = str_pad((string) random_int(10000, 99999), 5, '0', STR_PAD_LEFT);
            $code   = "SS-{$datePart}-{$random}";
            $exists = $this->where('booking_code', $code)->countAllResults() > 0;
        } while ($exists);

        return $code;
    }
}
