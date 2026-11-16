<?php

namespace App\Controllers\Erp;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    protected $helpers = ['form', 'url'];

    public function login(): string|ResponseInterface
    {
        $data = [
            'validation' => null,
            'loginError' => session()->getFlashdata('loginError'),
        ];

        if (! $this->request->is('post')) {
            if (session()->get('user_logged_in')) {
                return session()->get('erp_is_admin')
                    ? redirect()->route('erp-dashboard')
                    : redirect()->route('erp-no-permission');
            }

            return view('erp/auth/login', $data);
        }

        $rules = [
            'email' => [
                'label' => 'correo electrónico',
                'rules' => 'required|valid_email|max_length[254]',
            ],
            'password' => [
                'label' => 'contraseña',
                'rules' => 'required|min_length[8]|max_length[255]',
            ],
        ];

        if (! $this->validate($rules)) {
            $data['validation'] = $this->validator;

            return view('erp/auth/login', $data);
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        try {
            $user = (new UsuarioModel())
                ->where('correo', $email)
                ->first();
        } catch (DatabaseException) {
            $data['loginError'] = 'No se puede conectar con la base de datos. Comprueba que MySQL esté iniciado.';

            return view('erp/auth/login', $data);
        }

        if ($user === null || ! password_verify($password, $user['password'])) {
            $data['loginError'] = 'El correo o la contraseña no son correctos.';

            return view('erp/auth/login', $data);
        }

        $session = service('session');
        $session->regenerate(true);
        $isAdmin = $user['rol'] === 'coordinador';
        $session->set([
            'user_logged_in'    => true,
            'user_id'           => (int) $user['id'],
            'user_name'         => trim($user['nombre'] . ' ' . $user['apellidos']),
            'user_email'        => $user['correo'],
            'user_role'         => $user['rol'],
            'erp_authenticated' => true,
            'erp_is_admin'      => $isAdmin,
            'erp_user_id'       => (int) $user['id'],
            'erp_user_name'     => trim($user['nombre'] . ' ' . $user['apellidos']),
            'erp_user_role'     => $user['rol'],
        ]);

        return $isAdmin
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
        service('session')->destroy();

        return redirect()->route('erp');
    }
}
