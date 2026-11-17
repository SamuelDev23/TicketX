<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    protected $helpers = ['form', 'url'];

    public function register(): string
    {
        return view('auth/register');
    }

    public function login(): string|ResponseInterface
    {
        if (! $this->request->is('post')) {
            if (session()->get('user_logged_in')) {
                return redirect()->route('home');
            }

            return view('auth/login', [
                'validation' => null,
                'loginError' => session()->getFlashdata('loginError'),
            ]);
        }

        $rules = [
            'email' => 'required|valid_email|max_length[254]',
            'password' => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return view('auth/login', [
                'validation' => $this->validator,
                'loginError' => null,
            ]);
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        try {
            $user = (new UsuarioModel())->where('correo', $email)->first();
        } catch (DatabaseException) {
            return view('auth/login', [
                'validation' => null,
                'loginError' => 'No se puede conectar con la base de datos. Comprueba que MySQL esté iniciado.',
            ]);
        }

        if ($user === null || ! password_verify($password, $user['password'])) {
            return view('auth/login', [
                'validation' => null,
                'loginError' => 'El correo o la contraseña no son correctos.',
            ]);
        }

        $role = strtolower((string) $user['rol']);
        $isAdmin = $role === 'coordinador';
        $canAccessErp = in_array($role, ['coordinador', 'empleado', 'acceso'], true);
        $session = session();
        $session->regenerate(true);
        $session->set([
            'user_logged_in'    => true,
            'user_id'           => (int) $user['id'],
            'user_name'         => trim($user['nombre'] . ' ' . $user['apellidos']),
            'user_email'        => $user['correo'],
            'user_role'         => $user['rol'],
            'erp_authenticated' => $canAccessErp,
            'erp_can_access'    => $canAccessErp,
            'erp_is_admin'      => $isAdmin,
            'erp_user_id'       => (int) $user['id'],
            'erp_user_name'     => trim($user['nombre'] . ' ' . $user['apellidos']),
            'erp_user_role'     => $user['rol'],
        ]);

        return redirect()->route('home');
    }

    public function logout(): ResponseInterface
    {
        session()->destroy();

        return redirect()->route('home');
    }
}
