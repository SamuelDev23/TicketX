<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    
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

    //Logout: revocamos el token de acceso del trabajador
    public function logout(): ResponseInterface
    {
    // 1. Recuperamos el encabezado Authorization
        $autorizacion = $this->request->getHeaderLine('Authorization');

    // 2. Comprobamos que contiene un Bearer Token
        if (!str_starts_with($autorizacion, 'Bearer ')) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'error' => 'Token no proporcionado'
                ]);
        }

    // 3. Extraemos el token
        $token = substr($autorizacion, 7);

    // 4. Calculamos su hash para buscarlo en la BD
        $tokenHash = hash('sha256', $token);

    // 5. Invalidamos el token
        $this->db->table('tokens_acceso')
            ->where('token_hash', $tokenHash)
            ->where('revoked_at', null)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->update([
               'revoked_at' => date('Y-m-d H:i:s')
            ]);

    // 6. Respondemos a Android
        return $this->response->setJSON([
             'correcto' => true,
            'mensaje' => 'Sesión cerrada correctamente'
        ]);
    }

    // Método para verificar si un token es válido
<<<<<<< HEAD
    public function validarToken(): ?int
=======
    public function validarToken(): bool
>>>>>>> web
    {
    // Recuperamos el encabezado Authorization
        $autorizacion = $this->request->getHeaderLine('Authorization');

        if (!str_starts_with($autorizacion, 'Bearer ')) {
            return false;
        }

    // Extraemos el token
        $token = substr($autorizacion, 7);

    // Calculamos el hash
        $tokenHash = hash('sha256', $token);

    // Buscamos un token que no haya caducado ni sido revocado
        $tokenEncontrado = $this->db->table('tokens_acceso')
            ->where('token_hash', $tokenHash)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->where('revoked_at', null)
            ->get()
            ->getRowArray();

<<<<<<< HEAD
        return $tokenEncontrado ? (int) $tokenEncontrado['usuario_id'] : null;
=======
        return $tokenEncontrado !== null;
>>>>>>> web
    }
}
