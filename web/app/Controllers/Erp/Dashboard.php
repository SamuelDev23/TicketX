<?php

namespace App\Controllers\Erp;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $metrics = [
            'events'   => (int) $db->table('eventos')->countAllResults(),
            'tickets'  => (int) $db->table('entradas')->countAllResults(),
            'users'    => (int) $db->table('usuarios')->whereIn('rol', ['usuario', 'comprador'])->countAllResults(),
            'employees'=> (int) $db->table('usuarios')->whereIn('rol', ['empleado', 'acceso', 'coordinador'])->countAllResults(),
        ];

        $upcoming = $db->query(
            "SELECT e.*,
                COALESCE((SELECT SUM(te.aforo) FROM tipos_entrada te WHERE te.evento_id = e.id), 0) AS capacidad,
                COALESCE((SELECT COUNT(*) FROM entradas en JOIN tipos_entrada te2 ON te2.id = en.tipo_entrada_id WHERE te2.evento_id = e.id), 0) AS vendidos
             FROM eventos e
             WHERE e.fecha_fin >= NOW()
             ORDER BY e.fecha_inicio ASC
             LIMIT 3"
        )->getResultArray();

        $sales = array_fill(0, 7, 0);
        $salesRows = $db->query(
            "SELECT DATE(created_at) AS sale_date, COUNT(*) AS total
             FROM entradas
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
             GROUP BY DATE(created_at)"
        )->getResultArray();
        $start = new \DateTimeImmutable('-6 days');
        foreach ($salesRows as $row) {
            $offset = (int) $start->diff(new \DateTimeImmutable($row['sale_date']))->format('%a');
            if ($offset >= 0 && $offset < 7) {
                $sales[$offset] = (int) $row['total'];
            }
        }

        return view('erp/dashboard', [
            'userName' => (string) session()->get('user_name'),
            'metrics'  => $metrics,
            'upcoming' => $upcoming,
            'sales'    => $sales,
        ]);
    }
}
