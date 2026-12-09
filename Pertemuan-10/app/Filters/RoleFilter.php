<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('is_logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $allowedRoles = $arguments ?? [];
        $userRole     = session()->get('user_role');

        if (! empty($allowedRoles) && ! in_array($userRole, $allowedRoles, true)) {
            $response = service('response');
            return $response
                ->setStatusCode(403)
                ->setBody(view('errors/html/error_403', [
                    'title'   => 'Akses Ditolak (403)',
                    'message' => 'Anda tidak memiliki hak akses untuk membuka halaman atau menjalankan aksi ini.',
                ]));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
