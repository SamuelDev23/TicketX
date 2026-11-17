<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function login(): ResponseInterface
    {
        // 1. Recibimos los datos JSON enviados por Android
        $datos = $this->request->getJSON(true);

        if (!is_array($datos)) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'error' => 'Debes enviar los datos en formato JSON'
                ]);
        }

        $correo = trim($datos['correo'] ?? '');
        $password = $datos['password'] ?? '';

        // 2. Comprobamos que se han enviado los dos campos
        if ($correo === '' || $password === '') {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'error' => 'Correo y contraseña son obligatorios'
                ]);
        }

        // 3. Buscamos al usuario por su correo
        $db = db_connect();

        $usuario = $db->table('usuarios')
            ->select('id, nombre, apellidos, correo, password, rol')
            ->where('correo', $correo)
            ->get()
            ->getRowArray();

        // 4. Comprobamos usuario, contraseña y rol
        if (
            !$usuario ||
            !password_verify($password, $usuario['password']) ||
            $usuario['rol'] !== 'empleado'
        ) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'error' => 'Credenciales incorrectas o usuario sin permisos'
                ]);
        }

        // 5. Generamos un token aleatorio
        $token = bin2hex(random_bytes(32));

        // Guardamos solamente el hash del token
        $tokenHash = hash('sha256', $token);

        // 6. Establecemos una duración de 8 horas
        $fechaCaducidad = date(
            'Y-m-d H:i:s',
            time() + (8 * 60 * 60)
        );

        // 7. Guardamos el token asociado al trabajador
        $db->table('tokens_acceso')->insert([
            'usuario_id' => $usuario['id'],
            'token_hash' => $tokenHash,
            'expires_at' => $fechaCaducidad
        ]);

        // 8. Devolvemos el token a Android
        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'mensaje' => 'Inicio de sesión correcto',
                'token' => $token,
                'expires_at' => $fechaCaducidad,
                'usuario' => [
                    'id' => $usuario['id'],
                    'nombre' => $usuario['nombre'],
                    'apellidos' => $usuario['apellidos'],
                    'correo' => $usuario['correo'],
                    'rol' => $usuario['rol']
                ]
            ]);
    }
}
