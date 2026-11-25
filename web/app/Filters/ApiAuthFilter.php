<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\Response;
use CodeIgniter\HTTP\ResponseInterface;

class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {

        // Obtenemos una conexion a la db
        $db = db_connect();

        //Recuperamos el encabezado Authorization
        $autorizacion = $request->getHeaderLine('Authorization');

        if (!str_starts_with($autorizacion, 'Bearer ') || trim(substr($autorizacion, 7)) === '') {
            $res=  new Response(null);
            $res->setContentType('application/json')->setStatusCode(401)->setJSON(['mensaje' => 'Inicio de sesión incorrecto',]);
            return $res;
        }

    // Extraemos el token
        $token = trim(substr($autorizacion, 7));
        $tokenHash = hash('sha256', $token);

    // Buscamos un token que no haya caducado ni sido revocado
        $tokenEncontrado = $db->table('tokens_acceso')
            ->where('token_hash', $tokenHash)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->where('revoked_at', null)
            ->get()
            ->getRowArray();
        if ($tokenEncontrado == null){
            $res=  new Response(null);
            $res->setContentType('application/json')->setStatusCode(401)->setJSON(['mensaje' => 'Inicio de sesión incorrecto',]);
            return $res;
            
        }
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
