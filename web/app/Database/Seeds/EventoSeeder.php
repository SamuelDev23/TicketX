<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EventoSeeder extends Seeder
{
    public function run(): void
    {
        $existing = $this->db->table('eventos')->where('nombre', 'Festival TicketX de Prueba')->get()->getRowArray();
        if ($existing !== null) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('eventos')->insert([
            'nombre'              => 'Festival TicketX de Prueba',
            'categoria'           => 'festivales',
            'descripcion'         => 'Evento de prueba creado desde el seeder para validar la conexión entre el ERP y la web pública.',
            'lineup'              => 'Artista de prueba · 20:00\nBanda TicketX · 22:00',
            'preguntas_frecuentes'=> '¿Las entradas son digitales? Sí, estarán disponibles en tu perfil.\n¿Hay acceso para menores? Consulta la edad mínima del evento.',
            'lugar'               => 'Recinto TicketX',
            'ciudad'              => 'Madrid',
            'fecha_inicio'        => '2027-07-12 20:00:00',
            'fecha_fin'           => '2027-07-14 23:00:00',
            'edad_minima'         => 16,
            'estado'              => 'publicado',
            'created_at'          => $now,
            'updated_at'          => $now,
        ]);

        $eventId = (int) $this->db->insertID();
        foreach ([
            ['General', 45, 500],
            ['VIP', 95, 0],
            ['Premium', 150, 0],
        ] as [$name, $price, $capacity]) {
            $this->db->table('tipos_entrada')->insert([
                'evento_id'  => $eventId,
                'nombre'     => $name,
                'precio'     => $price,
                'aforo'      => $capacity,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
