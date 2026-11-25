<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use App\Controllers\Api\V1\Auth;
use CodeIgniter\HTTP\ResponseInterface;

class ValidacionEntrada extends BaseController
{
    protected $db;


    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // Obtener todos los tipos de entrada de un evento
    public function validar(): ResponseInterface
    {

       $token = trim(substr($this->request->getHeaderLine('Authorization'), 7));
       $usuario = $this->db->table('tokens_acceso ta')
            ->select('u.id, u.nombre, u.apellidos, u.rol')
            ->join('usuarios u', 'u.id = ta.usuario_id')
            ->where('ta.token_hash', hash('sha256', $token))
            ->where('ta.expires_at >', date('Y-m-d H:i:s'))
            ->where('ta.revoked_at', null)
            ->get()->getRowArray();

        if ($usuario === null || ! in_array($usuario['rol'], ['empleado', 'administrador'], true)) {
            return $this->response->setStatusCode(403)->setJSON([
                'correcto' => false,
                'mensaje' => 'El usuario autenticado no puede validar entradas',
            ]);
        }

        $userId = (int) $usuario['id'];
        $datos = $this->request->getJSON(true);
        $codigoQR = $datos['codigo_qr'] ?? null;
        $idEvento = $datos['id_evento'] ?? null;


        if (!$codigoQR || !$idEvento) {
            return $this->response->setStatusCode(400)->setJSON([
                'correcto' => false,
                'mensaje' => 'Faltan datos para validar la entrada'
            ]);
        }

        $entrada = $this->db->table('entradas')
            ->select('entradas.id, entradas.utilizada_at, tipos_entrada.evento_id, tipos_entrada.nombre')
            ->join('tipos_entrada', 'tipos_entrada.id = entradas.tipo_entrada_id')
            ->where('entradas.codigo_qr', $codigoQR)
            ->get()
            ->getRowArray();

        $aforoTotal = $this->db->table('eventos')
            ->select('aforo AS aforo_total')
            ->where('id', $idEvento)
            ->get()
            ->getRowArray();
        $aforoTotal = (int) ($aforoTotal['aforo_total'] ?? 0);

        $entradasUtilizadas = $this->db->table('entradas')
            ->join('tipos_entrada', 'tipos_entrada.id = entradas.tipo_entrada_id')
            ->where('tipos_entrada.evento_id', $idEvento)
            ->where('entradas.utilizada_at IS NOT NULL', null, false)
            ->countAllResults();

        if (!$entrada) {
            return $this->response->setStatusCode(404)->setJSON([
                'correcto' => false,
                'mensaje' => 'La entrada no existe'
            ]);
        }


        if ($entrada['evento_id']!=$idEvento){
            return $this->response->setStatusCode(400)->setJSON([
                    'correcto' => false,
                    'mensaje' => 'La entrada no pertenece a este evento'
                ]);
        }

        if ($entrada['utilizada_at'] !== null) {
            return $this->response->setStatuscode(400)->setJSON([
                'correcto' => false,
                'mensaje'=> 'La entrada ya ha sido utilizada'
            ]);
        }


        $this->db->table('entradas')
            ->where('id', $entrada['id'])
            ->update([
                'utilizada_at' => date('Y-m-d H:i:s'),
                'validada_por' => $userId,
            ]);

        return $this->response->setStatuscode(200)->setJSON([
            'correcto'=>true,
            'tipo_entrada'=>$entrada['nombre'],
            'validada_por' => [
                'id' => $userId,
                'nombre' => trim($usuario['nombre'] . ' ' . $usuario['apellidos']),
                'rol' => $usuario['rol'],
            ],
            'entradas_utilizadas'=>$entradasUtilizadas+1,
            'aforo_total'=>$aforoTotal
        ]);


    }
}
