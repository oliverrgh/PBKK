<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class CustomerController extends BaseController
{
    public function index(): string
    {
        $userModel = new UserModel();
        $search    = trim((string) $this->request->getGet('q'));

        $userModel
            ->select('users.*, COUNT(orders.id) AS total_orders, COALESCE(SUM(CASE WHEN orders.order_status != "cancelled" THEN orders.total ELSE 0 END), 0) AS total_spent')
            ->join('orders', 'orders.user_id = users.id', 'left')
            ->where('users.role', 'customer')
            ->groupBy('users.id')
            ->orderBy('users.created_at', 'DESC');

        if ($search !== '') {
            $userModel->groupStart()
                ->like('users.name', $search)
                ->orLike('users.email', $search)
                ->groupEnd();
        }

        return view('admin/customers/index', [
            'title'     => 'Daftar Pelanggan — ShopEase Admin',
            'customers' => $userModel->paginate(12, 'customers'),
            'pager'     => $userModel->pager,
            'search'    => $search,
        ]);
    }

    public function toggleActive(int $id): RedirectResponse
    {
        $userModel = new UserModel();
        $user      = $userModel->where('id', $id)->where('role', 'customer')->first();

        if (! $user) {
            return redirect()->to('/admin/customers')->with('error', 'Pelanggan tidak ditemukan.');
        }

        $newState = (int) $user['is_active'] === 1 ? 0 : 1;
        $userModel->update($id, ['is_active' => $newState]);

        $statusText = $newState === 1 ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->to('/admin/customers')->with('success', 'Akun pelanggan "' . $user['name'] . '" berhasil ' . $statusText . '.');
    }
}
