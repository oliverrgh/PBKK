<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * AuthFilter melindungi halaman berdasarkan status login dan hak akses peran (RBAC).
 * Pemakaian pada Routes.php:
 *  - ['filter' => 'auth']                -> wajib login (semua peran)
 *  - ['filter' => 'auth:customer']       -> wajib login sebagai customer
 *  - ['filter' => 'auth:admin']          -> wajib login sebagai admin
 *  - ['filter' => 'auth:operator']       -> wajib login sebagai operator
 *  - ['filter' => 'auth:admin,operator'] -> wajib login sebagai admin atau operator
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('is_logged_in')) {
            if ($request->getMethod() === 'GET') {
                session()->set('redirect_url', current_url(true)->__toString());
            }

            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        $allowedRoles = $arguments ?? [];
        $userRole     = session()->get('user_role');

        if (! empty($allowedRoles) && ! in_array($userRole, $allowedRoles, true)) {
            $response = service('response');
            return $response
                ->setStatusCode(403)
                ->setBody(view('errors/html/error_403', [
                    'title'   => 'Akses Ditolak (403)',
                    'message' => 'Anda tidak memiliki hak akses peran untuk membuka halaman ini.',
                ]));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
