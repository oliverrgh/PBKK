<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\UserModel;
use App\Services\ActivityLogService;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function login(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(role_dashboard_url((string) session()->get('role')));
        }

        $next = trim((string) $this->request->getGet('next'));
        if ($next !== '' && str_starts_with($next, base_url())) {
            session()->set('redirect_url', $next);
        }

        return view('auth/login', [
            'title'      => 'Login — TIKETIN',
            'activeMenu' => 'login',
        ]);
    }

    public function processLogin(): RedirectResponse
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

        $user = (new UserModel())->findWithRoleByEmail($email);

        if (! $user || ! password_verify($password, (string) $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password yang Anda masukkan salah.');
        }

        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan oleh administrator.');
        }

        session()->regenerate(true);
        session()->set([
            'isLoggedIn'   => true,
            'user_id'      => (int) $user['id'],
            'name'         => $user['name'],
            'email'        => $user['email'],
            'phone'        => $user['phone'],
            'role_id'      => (int) $user['role_id'],
            'role'         => $user['role_name'],
            'role_display' => $user['role_display_name'],
        ]);

        (new ActivityLogService())->log((int) $user['id'], 'auth.login', 'Pengguna berhasil login (' . $user['role_display_name'] . ')');

        $redirectUrl = (string) session()->get('redirect_url');
        session()->remove('redirect_url');

        if ($redirectUrl !== '' && str_starts_with($redirectUrl, base_url())) {
            $path     = ltrim((string) parse_url($redirectUrl, PHP_URL_PATH), '/');
            $userRole = (string) $user['role_name'];
            $roleOk   = true;
            if (str_starts_with($path, 'admin/') && $userRole !== 'admin') {
                $roleOk = false;
            } elseif (str_starts_with($path, 'organizer/') && ! in_array($userRole, ['organizer', 'admin'], true)) {
                $roleOk = false;
            } elseif (str_starts_with($path, 'officer/') && ! in_array($userRole, ['officer', 'organizer', 'admin'], true)) {
                $roleOk = false;
            }

            if ($roleOk) {
                return redirect()->to($redirectUrl)->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
            }
        }

        return redirect()->to(role_dashboard_url((string) $user['role_name']))
            ->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    public function register(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(role_dashboard_url((string) session()->get('role')));
        }

        return view('auth/register', [
            'title'      => 'Daftar Akun — TIKETIN',
            'activeMenu' => 'register',
        ]);
    }

    public function processRegister(): RedirectResponse
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'required|min_length[8]|max_length[20]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'email'            => ['is_unique' => 'Email ini sudah terdaftar. Silakan login atau gunakan email lain.'],
            'password_confirm' => ['matches' => 'Konfirmasi password tidak cocok.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $customerRole = (new RoleModel())->findByName('customer');
        if (! $customerRole) {
            return redirect()->back()->withInput()->with('error', 'Konfigurasi role customer belum tersedia.');
        }

        $userModel = new UserModel();
        $userId    = $userModel->insert([
            'role_id'  => (int) $customerRole['id'],
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => trim((string) $this->request->getPost('phone')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'   => 'active',
        ], true);

        (new ActivityLogService())->log((int) $userId, 'auth.register', 'Registrasi akun customer baru');

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login dengan akun baru Anda.');
    }

    public function logout(): RedirectResponse
    {
        $userId = (int) session()->get('user_id');
        if ($userId > 0) {
            (new ActivityLogService())->log($userId, 'auth.logout', 'Pengguna logout dari sistem');
        }

        session()->destroy();

        return redirect()->to('/')->with('success', 'Anda telah berhasil keluar dari sesi.');
    }

    public function forgotPassword(): string
    {
        return view('auth/forgot_password', [
            'title'      => 'Lupa Password — TIKETIN',
            'activeMenu' => 'login',
        ]);
    }

    public function processForgotPassword(): RedirectResponse
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Masukkan alamat email yang valid.');
        }

        $userModel = new UserModel();
        $user      = $userModel->where('email', $email)->first();

        if (! $user) {
            return redirect()->back()->with('error', 'Akun dengan email tersebut tidak ditemukan.');
        }

        $token   = bin2hex(random_bytes(24));
        $expires = date('Y-m-d H:i:s', strtotime('+30 minutes'));

        $userModel->update((int) $user['id'], [
            'reset_token'      => $token,
            'reset_expires_at' => $expires,
        ]);

        (new ActivityLogService())->log((int) $user['id'], 'auth.forgot_password', 'Membuat tautan reset password');

        // Local dev/demo friendly: display reset link directly on page
        $resetUrl = site_url('reset-password/' . $token);

        return redirect()->to('/forgot-password')
            ->with('success', 'Tautan reset password berhasil dibuat (berlaku 30 menit).')
            ->with('reset_link', $resetUrl);
    }

    public function resetPassword(string $token): string|RedirectResponse
    {
        $user = (new UserModel())
            ->where('reset_token', $token)
            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
            ->first();

        if (! $user) {
            return redirect()->to('/forgot-password')->with('error', 'Token reset password tidak valid atau sudah kedaluwarsa.');
        }

        return view('auth/reset_password', [
            'title'      => 'Reset Password — TIKETIN',
            'activeMenu' => 'login',
            'token'      => $token,
            'email'      => $user['email'],
        ]);
    }

    public function processResetPassword(): RedirectResponse
    {
        $token = (string) $this->request->getPost('token');

        $rules = [
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user      = $userModel
            ->where('reset_token', $token)
            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
            ->first();

        if (! $user) {
            return redirect()->to('/forgot-password')->with('error', 'Token reset password tidak valid atau kedaluwarsa.');
        }

        $userModel->update((int) $user['id'], [
            'password'         => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'reset_token'      => null,
            'reset_expires_at' => null,
        ]);

        (new ActivityLogService())->log((int) $user['id'], 'auth.reset_password', 'Password berhasil direset');

        return redirect()->to('/login')->with('success', 'Password berhasil diperbarui. Silakan login dengan password baru Anda.');
    }
}
