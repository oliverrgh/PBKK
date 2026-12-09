<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function loginForm(): string
    {
        return view('auth/login', [
            'title'     => 'Masuk — ShopEase',
            'cartCount' => 0,
        ]);
    }

    public function login(): RedirectResponse
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByEmail($email);

        // Section 13: Generic login failure message (never reveal whether email exists)
        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()
                ->withInput(['email' => $email])
                ->with('error', 'Email atau password tidak valid.');
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->back()
                ->withInput(['email' => $email])
                ->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi administrator.');
        }

        session()->regenerate(true);
        session()->set([
            'is_logged_in' => true,
            'user_id'      => (int) $user['id'],
            'user_name'    => $user['name'],
            'user_email'   => $user['email'],
            'user_role'    => $user['role'],
        ]);

        $redirectUrl = session()->get('redirect_url');
        session()->remove('redirect_url');

        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
        }

        if ($user['role'] === 'operator') {
            return redirect()->to('/admin/orders')->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
        }

        if ($redirectUrl && str_starts_with($redirectUrl, base_url())) {
            return redirect()->to($redirectUrl)->with('success', 'Berhasil masuk ke akun Anda.');
        }

        return redirect()->to('/')->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function registerForm(): string
    {
        return view('auth/register', [
            'title'     => 'Daftar Akun — ShopEase',
            'cartCount' => 0,
        ]);
    }

    public function register(): RedirectResponse
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'phone'            => 'permit_empty|min_length[8]|max_length[30]',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'email' => [
                'is_unique' => 'Email sudah terdaftar. Silakan gunakan email lain atau login.',
            ],
            'password' => [
                'min_length' => 'Password minimal harus terdiri dari 8 karakter.',
            ],
            'password_confirm' => [
                'matches' => 'Konfirmasi password tidak cocok dengan password.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->insert([
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'         => trim((string) $this->request->getPost('phone')) ?: null,
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'customer',
            'is_active'     => 1,
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan masuk menggunakan email dan password Anda.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar dengan aman.');
    }
}
