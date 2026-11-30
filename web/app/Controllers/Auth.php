<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    protected $helpers = ['form', 'url'];

    public function register(): string|ResponseInterface
    {
        if (! $this->request->is('post')) {
            if (session()->get('user_logged_in')) {
                return redirect()->route('home');
            }

            return $this->renderRegister();
        }

        $rules = [
            'first_name' => ['label' => 'nombre', 'rules' => 'required|max_length[100]'],
            'last_name'  => ['label' => 'apellidos', 'rules' => 'required|max_length[150]'],
            'email'      => ['label' => 'correo electrónico', 'rules' => 'required|valid_email|max_length[150]'],
            'password'   => ['label' => 'contraseña', 'rules' => 'required|min_length[8]|max_length[255]'],
            'password_confirmation' => ['label' => 'confirmación de contraseña', 'rules' => 'required|matches[password]'],
            'terms'      => ['label' => 'términos y condiciones', 'rules' => 'required'],
        ];

        if (! $this->validate($rules)) {
            return $this->renderRegister($this->validator->getErrors());
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $model = new UsuarioModel();

        try {
            if ($model->where('correo', $email)->first() !== null) {
                return $this->renderRegister(['email' => 'Ya existe una cuenta con ese correo electrónico.']);
            }

            $userId = $model->insert([
                'nombre'    => trim((string) $this->request->getPost('first_name')),
                'apellidos' => trim((string) $this->request->getPost('last_name')),
                'correo'    => $email,
                'password'  => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
                'rol'       => 'usuario',
            ], true);

            $user = $model->find($userId);
        } catch (DatabaseException) {
            return $this->renderRegister([
                'database' => 'No se pudo crear la cuenta. Comprueba la conexión con la base de datos y los datos introducidos.',
            ]);
        }

        if ($user === null) {
            return $this->renderRegister(['database' => 'La cuenta no pudo crearse. Inténtalo de nuevo.']);
        }

        $this->startSession($user);

        return redirect()->route('home');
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

        $this->startSession($user);

        return redirect()->route('home');
    }

    public function google(): ResponseInterface
    {
        $clientId = trim((string) env('google.clientId', ''));
        $credential = trim((string) $this->request->getPost('credential'));
        $accessToken = trim((string) $this->request->getPost('access_token'));
        $mode = (string) $this->request->getPost('mode');

        if ($clientId === '') {
            return $this->response->setStatusCode(503)->setJSON([
                'ok'      => false,
                'message' => 'El inicio de sesión con Google todavía no está configurado.',
            ]);
        }

        if ($credential === '' && $accessToken === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'      => false,
                'message' => 'Google no devolvió una credencial válida.',
            ]);
        }

        try {
            $response = service('curlrequest', [
                'timeout'         => 8,
                'connect_timeout' => 5,
                'http_errors'     => false,
            ])->get('https://oauth2.googleapis.com/tokeninfo', [
                'query' => $accessToken !== ''
                    ? ['access_token' => $accessToken]
                    : ['id_token' => $credential],
            ]);
        } catch (\Throwable) {
            return $this->response->setStatusCode(502)->setJSON([
                'ok'      => false,
                'message' => 'No se pudo verificar la cuenta de Google.',
            ]);
        }

        $claims = json_decode((string) $response->getBody(), true);

        if ($response->getStatusCode() !== 200 || ! is_array($claims)) {
            return $this->response->setStatusCode(401)->setJSON([
                'ok'      => false,
                'message' => 'La credencial de Google no es válida.',
            ]);
        }

        if ($accessToken !== '') {
            try {
                $profileResponse = service('curlrequest', [
                    'timeout'         => 8,
                    'connect_timeout' => 5,
                    'http_errors'     => false,
                ])->get('https://openidconnect.googleapis.com/v1/userinfo', [
                    'headers' => ['Authorization' => 'Bearer ' . $accessToken],
                ]);
            } catch (\Throwable) {
                return $this->response->setStatusCode(502)->setJSON([
                    'ok'      => false,
                    'message' => 'No se pudo cargar el perfil de Google.',
                ]);
            }

            $profileClaims = json_decode((string) $profileResponse->getBody(), true);

            if ($profileResponse->getStatusCode() !== 200 || ! is_array($profileClaims)) {
                return $this->response->setStatusCode(401)->setJSON([
                    'ok'      => false,
                    'message' => 'No se pudo verificar el perfil de Google.',
                ]);
            }

            $claims = array_merge($claims, $profileClaims);
        }

        $email = strtolower(trim((string) ($claims['email'] ?? '')));
        $audience = (string) ($claims['aud'] ?? '');
        $emailVerified = filter_var($claims['email_verified'] ?? $claims['verified_email'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || $audience !== $clientId || ! $emailVerified) {
            return $this->response->setStatusCode(401)->setJSON([
                'ok'      => false,
                'message' => 'La cuenta de Google no ha podido verificarse.',
            ]);
        }

        $model = new UsuarioModel();

        try {
            $user = $model->where('correo', $email)->first();

            $googleName = trim((string) ($claims['given_name'] ?? ''));
            $googleLastName = trim((string) ($claims['family_name'] ?? ''));

            if ($user !== null && $googleName !== '' && ($user['nombre'] === 'Usuario' || $user['nombre'] === '')) {
                $model->update((int) $user['id'], [
                    'nombre'    => mb_substr($googleName, 0, 100),
                    'apellidos' => mb_substr($googleLastName ?: $user['apellidos'], 0, 150),
                ]);
                $user = $model->find((int) $user['id']);
            }

            if ($user === null) {
                if ($mode !== 'register') {
                    return $this->response->setJSON([
                        'ok'       => false,
                        'redirect' => url_to('auth.register') . '?google=1',
                        'message'  => 'No existe una cuenta con ese correo. Completa el registro con Google.',
                    ]);
                }

                $name = trim((string) ($claims['given_name'] ?? $claims['name'] ?? 'Usuario'));
                $lastName = trim((string) ($claims['family_name'] ?? ''));

                if ($lastName === '' && str_contains($name, ' ')) {
                    $parts = preg_split('/\s+/', $name, 2);
                    $name = $parts[0];
                    $lastName = $parts[1] ?? '';
                }

                $userId = $model->insert([
                    'nombre'    => mb_substr($name ?: 'Usuario', 0, 100),
                    'apellidos' => mb_substr($lastName ?: 'Google', 0, 150),
                    'correo'    => $email,
                    'password'  => password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT),
                    'rol'       => 'usuario',
                ], true);

                $user = $model->find($userId);
            }
        } catch (DatabaseException) {
            return $this->response->setStatusCode(500)->setJSON([
                'ok'      => false,
                'message' => 'No se pudo guardar la cuenta de Google.',
            ]);
        }

        if ($user === null) {
            return $this->response->setStatusCode(500)->setJSON([
                'ok'      => false,
                'message' => 'No se pudo cargar la cuenta de Google.',
            ]);
        }

        $this->startSession($user);

        return $this->response->setJSON([
            'ok'       => true,
            'redirect' => url_to('home'),
        ]);
    }

    public function logout(): ResponseInterface
    {
        session()->destroy();

        return redirect()->route('home');
    }

    private function renderRegister(array $errors = []): string
    {
        $validation = $this->validator;
        $message = $errors['database'] ?? $errors['email'] ?? $errors['password_confirmation'] ?? null;

        return view('auth/register', [
            'validation'     => $validation,
            'registerErrors' => $errors,
            'registerError'  => $message,
            'googleRedirect' => $this->request->getGet('google') === '1',
        ]);
    }

    private function startSession(array $user): void
    {
        $role = strtolower((string) $user['rol']);
        $isAdmin = $role === 'coordinador';
        $canAccessErp = in_array($role, ['coordinador', 'empleado', 'acceso'], true);
        $fullName = trim($user['nombre'] . ' ' . $user['apellidos']);
        $session = session();
        $session->regenerate(true);
        $session->set([
            'user_logged_in'    => true,
            'user_id'           => (int) $user['id'],
            'user_name'         => $fullName,
            'user_email'        => $user['correo'],
            'user_role'         => $user['rol'],
            'erp_authenticated' => $canAccessErp,
            'erp_can_access'    => $canAccessErp,
            'erp_is_admin'      => $isAdmin,
            'erp_user_id'       => (int) $user['id'],
            'erp_user_name'     => $fullName,
            'erp_user_role'     => $user['rol'],
        ]);
    }
}
