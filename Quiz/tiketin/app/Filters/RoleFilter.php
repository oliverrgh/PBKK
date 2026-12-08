<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            if (strtoupper($request->getMethod()) === 'GET') {
                session()->set('redirect_url', current_url());
            }

            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = (new UserModel())->findWithRole((int) session()->get('user_id'));
        if (! $user || $user['status'] !== 'active') {
            session()->destroy();

            return redirect()->to('/login')->with('error', 'Akun Anda tidak aktif.');
        }

        $currentRole = (string) $user['role_name'];
        session()->set('role', $currentRole);
        session()->set('role_display', $user['role_display_name']);

        if (! empty($arguments) && ! in_array($currentRole, $arguments, true)) {
            return redirect()->to(role_dashboard_url($currentRole))
                ->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
