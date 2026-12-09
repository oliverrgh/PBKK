<?php

namespace App\Controllers;

use App\Models\UserModel;

class AccountController extends BaseController
{
    public function index(): string
    {
        $userModel = new UserModel();
        $user      = $userModel->find((int) session()->get('user_id'));

        return view('frontend/profile', [
            'title' => 'Profil Customer — ShopEase',
            'user'  => $user,
        ]);
    }
}
