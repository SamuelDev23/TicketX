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

    //Crear una entrada nueva cuando se realiza la venta
    public function vender() :ResponseInterface
    {
        // 1. Recibimos los datos JSON enviados 
        $datos = $this->request->getJSON(true);
        
        if (!is_array($datos)) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'error' => 'Esperamos un array de datos en formato JSON'
                ]);
        }

        
        $entradas = [];
        $entradasJson = $datos['entradas'] ?? null;
        if (!$entradasJson || !is_array($entradasJson)) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'error' => 'Faltan datos de entradas o no es un array'
                ]);
        }

        $eventID=$datos['id_evento'] ?? null;
        if (!$eventID || !is_int($eventID)) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'error' => 'Falta el id del evento o no es un entero'
                ]);
        }

        foreach ($entradasJson as $entrada) {

            $tipoId = $entrada['tipo_id'] ?? null;
            $cantidad = $entrada['cantidad'] ?? null;

            if (!$tipoId || !$cantidad || !is_int($cantidad) || $cantidad <= 0) {
                return $this->response
                    ->setStatusCode(400)
                    ->setJSON([
                        'error' => 'Datos de entrada inválidos'
                    ]);
            }


            $entradas[] = [
                'tipo_id' => $tipoId,
                'cantidad' => $cantidad
            ];

        }

        // escribimos en la base de datos las entradas vendidas
        $db = db_connect();

        $totalSolicitadas = 0;
        foreach ($entradas as $entrada) {
            $totalSolicitadas += $entrada['cantidad'];
        }

        $client = $db->table('usuarios')->select('id')->where('nombre', 'TAQUILLA')->get()->getRowArray();
        $clientID = $client['id'] ?? null;

        $cont_respuesta = [
            'entradas' => []
        ];

        $db->transBegin();

        // Bloqueamos la fila del evento para evitar ventas concurrentes por encima del aforo.
        $evento = $db->query(
            'SELECT id, aforo FROM eventos WHERE id = ? FOR UPDATE',
            [$eventID]
        )->getRowArray();

        if (!$evento) {
            $db->transRollback();
            return $this->response->setStatusCode(404)->setJSON([
                'correcto' => false,
                'error'    => 'El evento no existe.',
                'mensaje'  => 'El evento no existe.',
            ]);
        }

        $vendidasRow = $db->query(
            'SELECT COUNT(e.id) AS total
             FROM entradas e
             INNER JOIN tipos_entrada te ON te.id = e.tipo_entrada_id
             WHERE te.evento_id = ?',
            [$eventID]
        )->getRowArray();

        $vendidas = (int) ($vendidasRow['total'] ?? 0);
        $aforo = (int) ($evento['aforo'] ?? 0);
        $disponibles = max(0, $aforo - $vendidas);

        if ($vendidas + $totalSolicitadas > $aforo) {
            $db->transRollback();
            $detalle = $disponibles === 0
                ? 'Aforo completo: no quedan entradas disponibles para este evento.'
                : "Aforo insuficiente: solo quedan {$disponibles} entrada(s) disponible(s).";

            return $this->response->setStatusCode(409)->setJSON([
                'correcto' => false,
                'error'    => $detalle,
                'mensaje'  => $detalle,
            ]);
        }

        foreach ($entradas as $entrada) {
            for ($i = 0; $i < $entrada['cantidad']; $i++) {
                
                $codigoQR = hash('sha256', 'TAQUILLA' . ':' . $clientID . ':' . $eventID . ':' . bin2hex(random_bytes(16)));
                $db->table('entradas')->insert([
                    'usuario_id'      => $clientID,    
                    'tipo_entrada_id' => $entrada['tipo_id'],
                    'codigo_qr' => $codigoQR,
                    'created_at'      => date('Y-m-d H:i:s'),
                    'updated_at'      => date('Y-m-d H:i:s'),
                ]);
                $cont_respuesta['entradas'][] = [
                    'tipo_id' => $entrada['tipo_id'],
                    'codigo_qr' => $codigoQR,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                
            }
        }

        if ($db->transStatus() === false) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'correcto' => false,
                'mensaje' => 'Error al procesar la venta de entradas, prueba otra vez'
            ]);
        }

        $db->transCommit();

        $cont_respuesta['id_evento'] = $eventID;
        $cont_respuesta['total_entradas'] = count($cont_respuesta['entradas']);


        return $this->response->setJSON([
            'correcto' => true,
            'mensaje' => 'Entradas procesadas correctamente',
            'entradas' => $cont_respuesta,
        ]);
    }

}
