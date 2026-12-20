<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function login(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectAfterAuth((string) session()->get('role'));
        }

        return view('auth/login', [
            'title' => 'Masuk — StudioSync',
        ]);
    }

    public function attemptLogin(): RedirectResponse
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
            return redirect()->back()->withInput()->with('error', 'Email atau password tidak sesuai.');
        }

        session()->set([
            'user_id'    => $user['id'],
            'name'       => $user['name'],
            'email'      => $user['email'],
            'phone'      => $user['phone'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
        ]);

        return $this->redirectAfterAuth($user['role'])
            ->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    public function register(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectAfterAuth((string) session()->get('role'));
        }

        return view('auth/register', [
            'title' => 'Daftar Akun — StudioSync',
        ]);
    }

    public function attemptRegister(): RedirectResponse
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'phone'            => 'required|min_length[8]|max_length[25]',
            'password'         => 'required|min_length[6]|max_length[100]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $email     = strtolower(trim((string) $this->request->getPost('email')));
        $name      = trim((string) $this->request->getPost('name'));
        $phone     = trim((string) $this->request->getPost('phone'));

        $userId = $userModel->insert([
            'name'     => $name,
            'email'    => $email,
            'phone'    => $phone,
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer',
        ]);

        session()->set([
            'user_id'    => $userId,
            'name'       => $name,
            'email'      => $email,
            'phone'      => $phone,
            'role'       => 'customer',
            'isLoggedIn' => true,
        ]);

        return redirect()->to('/')->with('success', 'Akun berhasil dibuat! Silakan pilih studio musik untuk mulai booking.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah keluar dari StudioSync.');
    }

    private function redirectAfterAuth(string $role): RedirectResponse
    {
        if ($role === 'admin') {
            return redirect()->to('/admin/dashboard');
        }

        return redirect()->to('/');
    }
}
