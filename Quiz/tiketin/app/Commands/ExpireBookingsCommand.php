<?php

namespace App\Commands;

use App\Services\BookingService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ExpireBookingsCommand extends BaseCommand
{
    protected $group       = 'Tiketin';
    protected $name        = 'bookings:expire';
    protected $description = 'Membatalkan booking pending yang telah melewati batas waktu pembayaran dan melepaskan stok tiket.';

    public function run(array $params): void
    {
        $service = new BookingService();
        $count   = $service->releaseExpiredBookings();

        CLI::write("[TIKETIN] {$count} booking kedaluwarsa berhasil dilepaskan stoknya.", 'green');
    }
}
