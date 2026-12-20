<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function index(): RedirectResponse
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to($this->getDashboardPath((string) $this->session->get('user_role')));
        }

        return redirect()->to('/login');
    }

    public function login()
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to($this->getDashboardPath((string) $this->session->get('user_role')));
        }

        return view('auth/login', [
            'title' => 'Login - Akademika SIAKAD',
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

        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByEmail($email);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password tidak valid.');
        }

        $this->session->regenerate();
        $this->session->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
        ]);

        return redirect()
            ->to($this->getDashboardPath($user['role']))
            ->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function logout(): RedirectResponse
    {
        $this->session->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah berhasil keluar.');
    }

    private function getDashboardPath(string $role): string
    {
        return match ($role) {
            'admin'     => '/admin/dashboard',
            'dosen'     => '/dosen/dashboard',
            'mahasiswa' => '/mahasiswa/dashboard',
            default     => '/login',
        };
    }
}
