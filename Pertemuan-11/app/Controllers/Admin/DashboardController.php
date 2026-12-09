<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\DummyCatalog;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $userModel = new UserModel();
        $allUsers  = $userModel->orderBy('id', 'ASC')->findAll();

        $roleCounts = ['admin' => 0, 'operator' => 0, 'customer' => 0];
        foreach ($allUsers as $u) {
            if (isset($roleCounts[$u['role']])) {
                $roleCounts[$u['role']]++;
            }
        }

        return view('admin/dashboard', [
            'title'        => 'Dashboard Administrator — ShopEase',
            'users'        => $allUsers,
            'roleCounts'   => $roleCounts,
            'catalogStats' => DummyCatalog::getSummaryStats(),
        ]);
    }
}
