<?php

namespace App\Controllers\Erp;

use App\Controllers\BaseController;

class Tickets extends BaseController
{
    public function index(): string
    {
        $tickets = db_connect()->query(
            "SELECT en.*, e.nombre AS evento, u.correo, te.nombre AS tipo
             FROM entradas en
             JOIN tipos_entrada te ON te.id = en.tipo_entrada_id
             JOIN eventos e ON e.id = te.evento_id
             JOIN usuarios u ON u.id = en.usuario_id
             ORDER BY en.created_at DESC"
        )->getResultArray();

        return view('erp/tickets/index', ['tickets' => $tickets]);
    }
}
