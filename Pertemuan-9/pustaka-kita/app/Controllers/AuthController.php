<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(session()->get('user_role') === 'admin' ? '/admin/dashboard' : '/');
        }

        return view('auth/login', [
            'title' => 'Masuk — PustakaKita',
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByEmail($email);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi tidak sesuai.');
        }

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
        ]);

        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang kembali, ' . $user['name'] . '.');
        }

        return redirect()->to('/')->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('auth/register', [
            'title' => 'Daftar Akun — PustakaKita',
        ]);
    }

    public function attemptRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'required|min_length[8]|max_length[30]',
            'address'          => 'permit_empty|max_length[500]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userId = $userModel->insert([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => trim((string) $this->request->getPost('phone')),
            'address'  => trim((string) $this->request->getPost('address')) ?: null,
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer',
        ]);

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $userId,
            'user_name'  => trim((string) $this->request->getPost('name')),
            'user_email' => strtolower(trim((string) $this->request->getPost('email'))),
            'user_role'  => 'customer',
        ]);

        return redirect()->to('/')->with('success', 'Pendaftaran berhasil! Selamat berbelanja di PustakaKita.');
    }

    public function logout()
    {
        session()->remove(['isLoggedIn', 'user_id', 'user_name', 'user_email', 'user_role']);
        return redirect()->to('/')->with('success', 'Anda telah keluar dari akun.');
    }
}
