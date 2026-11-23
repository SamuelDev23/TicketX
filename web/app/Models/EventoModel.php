<?php

namespace App\Models;

use CodeIgniter\Model;

class EventoModel extends Model
{
    protected $table = 'eventos';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'nombre',
        'descripcion',
        'lugar',
        'fecha_inicio',
        'fecha_fin',
        'estado',
    ];

    protected $useTimestamps = true;
}
