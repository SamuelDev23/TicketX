<?php

namespace App\Controllers\Erp;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function login(): ResponseInterface
    {
        if (! session()->get('user_logged_in')) {
            return redirect()->route('auth.login')->with('loginError', 'Inicia sesión para acceder al área privada.');
        }

        return session()->get('erp_is_admin')
            ? redirect()->route('erp-dashboard')
            : redirect()->route('erp-no-permission');
    }

    public function forbidden(): string
    {
        $this->response->setStatusCode(403);

        return view('erp/auth/forbidden', [
            'isLoggedIn' => (bool) session()->get('user_logged_in'),
        ]);
    }

    public function logout(): ResponseInterface
    {
        session()->destroy();

        return redirect()->route('home');
    }
}
