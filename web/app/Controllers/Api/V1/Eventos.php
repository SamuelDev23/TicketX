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
                            ->orderBy('fecha_inicio', 'ASC')
                            ->get()
                            ->getResultArray();

        $eventos = $this->appendImages($eventos);

        return $this->response->setJSON([
            'correcto' => true,
            'eventos' => $eventos,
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

        $evento = $this->appendImages([$evento])[0];

        return $this->response->setJSON([
            'correcto' => true,
            'evento' => $evento,
        ]);
    }

    private function appendImages(array $eventos): array
    {
        if ($eventos === []) {
            return [];
        }

        $imagesByEvent = [];
        $eventIds = array_column($eventos, 'id');
        $images = $this->db->table('evento_imagenes')
            ->select('id, evento_id, ruta, orden')
            ->whereIn('evento_id', $eventIds)
            ->orderBy('evento_id')
            ->orderBy('orden')
            ->get()
            ->getResultArray();

        $baseUrl = rtrim(trim((string) config('App')->baseURL), '/');
        foreach ($images as $image) {
            $image['url'] = $baseUrl . '/' . ltrim($image['ruta'], '/');
            $imagesByEvent[(int) $image['evento_id']][] = $image;
        }

        foreach ($eventos as &$evento) {
            $evento['imagenes'] = $imagesByEvent[(int) $evento['id']] ?? [];
        }
        unset($evento);

        return $eventos;
    }
}
