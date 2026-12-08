<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\UserModel;
use App\Services\ActivityLogService;
use App\Services\BookingService;
use CodeIgniter\HTTP\RedirectResponse;

class CustomerController extends BaseController
{
    public function index(): string
    {
        (new BookingService())->releaseExpiredBookings();

        $userId   = $this->currentUserId();
        $bookings = (new BookingModel())->getCustomerBookings($userId);
        $tickets  = (new ETicketModel())->getCustomerTickets($userId);

        $paidCount    = 0;
        $pendingCount = 0;
        $totalSpent   = 0.0;
        foreach ($bookings as $b) {
            if ($b['status'] === 'paid') {
                $paidCount++;
                $totalSpent += (float) $b['total_amount'];
            } elseif ($b['status'] === 'pending') {
                $pendingCount++;
            }
        }

        $activeTickets = array_values(array_filter($tickets, static fn ($t) => $t['status'] === 'valid'));

        return view('customer/dashboard', [
            'title'         => 'Dashboard Customer — TIKETIN',
            'activeMenu'    => 'dashboard',
            'bookings'      => array_slice($bookings, 0, 5),
            'activeTickets' => array_slice($activeTickets, 0, 4),
            'stats'         => [
                'total_bookings' => count($bookings),
                'paid_bookings'  => $paidCount,
                'pending_count'  => $pendingCount,
                'active_tickets' => count($activeTickets),
                'total_tickets'  => count($tickets),
                'total_spent'    => $totalSpent,
            ],
        ]);
    }

    public function profile(): string
    {
        $userId = $this->currentUserId();
        $user   = (new UserModel())->findWithRole($userId);
        $logs   = (new ActivityLogModel())->getRecentLogs(20, $userId);

        return view('customer/profile', [
            'title'      => 'Profil Saya — TIKETIN',
            'activeMenu' => 'profile',
            'user'       => $user,
            'logs'       => $logs,
        ]);
    }

    public function updateProfile(): RedirectResponse
    {
        $userId = $this->currentUserId();
        $rules  = [
            'name'  => 'required|min_length[3]|max_length[120]',
            'phone' => 'required|min_length[8]|max_length[25]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name  = trim((string) $this->request->getPost('name'));
        $phone = trim((string) $this->request->getPost('phone'));

        (new UserModel())->update($userId, [
            'name'  => $name,
            'phone' => $phone,
        ]);

        session()->set(['name' => $name, 'phone' => $phone]);
        (new ActivityLogService())->log($userId, 'profile.updated', 'Memperbarui profil akun');

        return redirect()->to('/customer/profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(): RedirectResponse
    {
        $userId = $this->currentUserId();
        $rules  = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        if (! $user || ! password_verify((string) $this->request->getPost('current_password'), (string) $user['password'])) {
            return redirect()->back()->with('error', 'Password saat ini tidak sesuai.');
        }

        $userModel->update($userId, [
            'password' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);

        (new ActivityLogService())->log($userId, 'profile.password_changed', 'Mengubah password akun');

        return redirect()->to('/customer/profile')->with('success', 'Password berhasil diubah.');
    }
}
