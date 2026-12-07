<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class TiposEntrada extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // Obtener todos los tipos de entrada de un evento
    public function index($eventoId): ResponseInterface
    {
        // Comprobar que el evento existe
        $evento = $this->db->table('eventos')
            ->where('id', $eventoId)
            ->get()
            ->getRowArray();

        if (!$evento) {
            return $this->response->setStatusCode(404)->setJSON([
                'correcto' => false,
                'mensaje' => 'El evento no existe'
            ]);
        }

        // Obtener sus tipos de entrada
        $tiposEntrada = $this->db->table('tipos_entrada')
            ->select('id, evento_id, nombre, precio, aforo')
            ->where('evento_id', $eventoId)
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'correcto' => true,
            'tipos_entrada' => $tiposEntrada
        ]);
    }

    // Obtener un tipo de entrada por su ID
    public function show($id): ResponseInterface
    {
        $tipoEntrada = $this->db->table('tipos_entrada')
            ->select('id, evento_id, nombre, precio, aforo')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$tipoEntrada) {
            return $this->response->setStatusCode(404)->setJSON([
                'correcto' => false,
                'mensaje' => 'El tipo de entrada no existe'
            ]);
        }

        return $this->response->setJSON([
            'correcto' => true,
            'tipo_entrada' => $tipoEntrada
        ]);
    }
}
