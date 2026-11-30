<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Entradas extends BaseController
{
    // Consultar las estadísticas de entradas de un evento
    public function index($eventoId): ResponseInterface
    {
        $db = db_connect();

        // Comprobar que el evento existe
        $evento = $db->table('eventos')
            ->select('id, nombre, fecha')
            ->where('id', $eventoId)
            ->get()
            ->getRowArray();

        if (!$evento) {
            return $this->response->setStatusCode(404)->setJSON([
                'correcto' => false,
                'mensaje' => 'El evento no existe'
            ]);
        }

        // Consultar el resumen general de entradas
        $resumen = $db->query(
            "SELECT
                COUNT(e.id) AS vendidas,
                SUM(CASE WHEN e.utilizada_at IS NOT NULL THEN 1 ELSE 0 END) AS utilizadas,
                SUM(CASE WHEN e.utilizada_at IS NULL THEN 1 ELSE 0 END) AS pendientes
            FROM entradas e
            INNER JOIN tipos_entrada te ON te.id = e.tipo_entrada_id
            WHERE te.evento_id = ?",
            [$eventoId]
        )->getRowArray();

        // Devolver las estadísticas
        return $this->response->setJSON([
            'correcto' => true,
            'evento' => $evento,
            'resumen' => [
                'vendidas' => (int) $resumen['vendidas'],
                'utilizadas' => (int) $resumen['utilizadas'],
                'pendientes' => (int) $resumen['pendientes']
            ],
        ]);
    }
}
