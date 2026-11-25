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
        'categoria',
        'descripcion',
        'lineup',
        'preguntas_frecuentes',
        'lugar',
        'ciudad',
        'fecha_inicio',
        'fecha_fin',
        'aforo',
        'estado',
        'edad_minima',
    ];

    protected $useTimestamps = true;
}
