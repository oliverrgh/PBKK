<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $role = (string) $session->get('user_role');

        if (! empty($arguments) && ! in_array($role, $arguments, true)) {
            $dashboardMap = [
                'admin'     => '/admin/dashboard',
                'dosen'     => '/dosen/dashboard',
                'mahasiswa' => '/mahasiswa/dashboard',
            ];

            $target = $dashboardMap[$role] ?? '/login';

            return redirect()->to($target)->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
