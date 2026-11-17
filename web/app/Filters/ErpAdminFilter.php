<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ErpAdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = service('session');

        if (! $session->get('user_logged_in')) {
            return redirect()->route('auth.login')->with('loginError', 'Inicia sesión para acceder al área privada.');
        }

        if (! $session->get('erp_is_admin')) {
            return redirect()->route('erp-no-permission');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
