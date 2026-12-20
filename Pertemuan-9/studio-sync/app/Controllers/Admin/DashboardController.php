<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\StudioModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $studioModel  = new StudioModel();
        $bookingModel = new BookingModel();

        $totalStudios     = $studioModel->countAllResults(true);
        $availableStudios = $studioModel->where('status', 'available')->countAllResults(true);
        $bookingStats     = $bookingModel->getStats();
        $recentBookings   = $bookingModel->getRecentWithDetails(8);

        return view('admin/dashboard', [
            'title'            => 'Dashboard Admin — StudioSync',
            'activeMenu'       => 'dashboard',
            'totalStudios'     => $totalStudios,
            'availableStudios' => $availableStudios,
            'stats'            => $bookingStats,
            'recentBookings'   => $recentBookings,
        ]);
    }
}
