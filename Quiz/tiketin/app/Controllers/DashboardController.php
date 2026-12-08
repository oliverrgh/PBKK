<?php

namespace App\Controllers;

use App\Models\CheckInModel;
use App\Models\EventOfficerModel;
use App\Services\BookingService;
use App\Services\ReportService;

class DashboardController extends BaseController
{
    public function admin(): string
    {
        (new BookingService())->releaseExpiredBookings();

        $reportService = new ReportService();
        $stats         = $reportService->getDashboardStats(null);
        $recentCheckIns = (new CheckInModel())->getRecentCheckIns(null, null, null, 8);

        return view('management/dashboard', [
            'title'          => 'Dashboard Super Admin — TIKETIN',
            'portalPrefix'   => 'admin',
            'activeNav'      => 'dashboard',
            'isOrganizer'    => false,
            'stats'          => $stats,
            'recentCheckIns' => $recentCheckIns,
        ]);
    }

    public function organizer(): string
    {
        (new BookingService())->releaseExpiredBookings();

        $organizerId   = $this->currentRole() === 'admin' ? null : $this->currentUserId();
        $reportService = new ReportService();
        $stats         = $reportService->getDashboardStats($organizerId);
        $recentCheckIns = (new CheckInModel())->getRecentCheckIns(null, $organizerId, null, 8);

        return view('management/dashboard', [
            'title'          => 'Dashboard Event Organizer — TIKETIN',
            'portalPrefix'   => 'organizer',
            'activeNav'      => 'dashboard',
            'isOrganizer'    => true,
            'stats'          => $stats,
            'recentCheckIns' => $recentCheckIns,
        ]);
    }

    public function officer(): string
    {
        $officerId      = $this->currentUserId();
        $eoModel        = new EventOfficerModel();
        $assignedEvents = $eoModel->getAssignedEvents($officerId);
        $eventIds       = array_map('intval', array_column($assignedEvents, 'id'));
        $recentCheckIns = (new CheckInModel())->getRecentCheckIns(null, null, $eventIds, 15);

        $totalTickets   = array_sum(array_map('intval', array_column($assignedEvents, 'total_tickets')));
        $checkedInTotal = array_sum(array_map('intval', array_column($assignedEvents, 'checked_in_tickets')));

        return view('management/officer_dashboard', [
            'title'          => 'Dashboard Ticket Officer — TIKETIN',
            'portalPrefix'   => 'officer',
            'activeNav'      => 'dashboard',
            'assignedEvents' => $assignedEvents,
            'recentCheckIns' => $recentCheckIns,
            'totalTickets'   => $totalTickets,
            'checkedInTotal' => $checkedInTotal,
        ]);
    }
}
