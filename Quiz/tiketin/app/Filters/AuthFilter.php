<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            if (strtoupper($request->getMethod()) === 'GET') {
                session()->set('redirect_url', current_url());
            }

            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        // Verify user account is still active in database
        $userId = (int) session()->get('user_id');
        $user   = (new UserModel())->findWithRole($userId);

        if (! $user || $user['status'] !== 'active') {
            session()->destroy();

            return redirect()->to('/login')->with('error', 'Akun Anda sedang dinonaktifkan atau tidak ditemukan.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
