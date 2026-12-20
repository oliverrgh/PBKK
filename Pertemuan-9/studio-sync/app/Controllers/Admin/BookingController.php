<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use CodeIgniter\HTTP\RedirectResponse;

class BookingController extends BaseController
{
    public function index(): string
    {
        $bookingModel   = new BookingModel();
        $selectedStatus = $this->request->getGet('status');
        $selectedStatus = is_string($selectedStatus) && in_array($selectedStatus, BookingModel::STATUSES, true)
            ? $selectedStatus
            : null;

        $bookings = $bookingModel->getAllWithDetails($selectedStatus);
        $stats    = $bookingModel->getStats();

        return view('admin/bookings/index', [
            'title'          => 'Kelola Booking — StudioSync Admin',
            'activeMenu'     => 'bookings',
            'bookings'       => $bookings,
            'statuses'       => BookingModel::STATUSES,
            'selectedStatus' => $selectedStatus,
            'stats'          => $stats,
        ]);
    }

    public function updateStatus(int $id): RedirectResponse
    {
        $bookingModel = new BookingModel();
        $booking      = $bookingModel->find($id);

        if (! $booking) {
            return redirect()->to('/admin/bookings')->with('error', 'Data booking tidak ditemukan.');
        }

        $rules = [
            'status' => 'required|in_list[pending,confirmed,completed,cancelled]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/admin/bookings')->with('error', 'Status booking tidak valid.');
        }

        $newStatus = (string) $this->request->getPost('status');
        $bookingModel->update($id, ['status' => $newStatus]);

        return redirect()->back()->with('success', 'Status booking ' . $booking['booking_code'] . ' diubah menjadi ' . strtoupper($newStatus) . '.');
    }
}
