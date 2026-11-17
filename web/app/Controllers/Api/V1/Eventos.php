<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Eventos extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // GET: Consultar todos los eventos
    public function index(): ResponseInterface
    {
        $eventos = $this->db->table('eventos')
                            ->orderBy('fecha', 'ASC')
                            ->get()
                            ->getResultArray();

        return $this->response->setJSON([
            'correcto' => true,
            'eventos' => $eventos
        ]);
    }

    // GET: Consultar un evento por su ID
    public function show($id): ResponseInterface
    {
        $evento = $this->db->table('eventos')
                           ->where('id', $id)
                           ->get()
                           ->getRowArray();

        if (!$evento) {
            return $this->response
                        ->setStatusCode(404)
                        ->setJSON([
                            'correcto' => false,
                            'mensaje' => 'El evento no existe'
                        ]);
        }

        return $this->response->setJSON([
            'correcto' => true,
            'evento' => $evento
        ]);
    }
}
