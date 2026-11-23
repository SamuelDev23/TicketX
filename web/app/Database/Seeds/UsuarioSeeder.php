<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nombre'    => 'Andres',
                'apellidos' => 'Dam',
                'correo'    => 'empleado@ticketx.com',
                // Contraseña en claro: "123456" (cámbiala si prefieres otra)
                'password'  => password_hash('123456', PASSWORD_DEFAULT),
                'rol'       => 'usuario',
            ],
            [
                'nombre'    => 'Maria',
                'apellidos' => 'Admin',
                'correo'    => 'admin@ticketx.com',
                'password'  => password_hash('123456', PASSWORD_DEFAULT),
                'rol'       => 'empleado', // O el rol que maneje tu app
            ]
        ];

        // Usamos la tabla 'usuarios' para insertar los registros de golpe
        $this->db->table('usuarios')->insertBatch($data);
    }
}