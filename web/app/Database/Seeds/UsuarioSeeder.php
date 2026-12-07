<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nombre'    => 'Andres',
                'apellidos' => 'Dam',
                'correo'    => 'empleado@ticketx.com',
                'password'  => password_hash('123456', PASSWORD_DEFAULT),
                'rol'       => 'usuario',
            ],
            [
                'nombre'    => 'Maria',
                'apellidos' => 'Admin',
                'correo'    => 'admin@ticketx.com',
                'password'  => password_hash('123456', PASSWORD_DEFAULT),
                'rol'       => 'empleado',
            ],
        ];

        $users = $this->db->table('usuarios');

        foreach ($data as $user) {
            $existing = $users
                ->select('id')
                ->where('correo', $user['correo'])
                ->get()
                ->getRowArray();

            $user['updated_at'] = date('Y-m-d H:i:s');

            if ($existing !== null) {
                $users->where('id', $existing['id'])->update($user);
                continue;
            }

            $user['created_at'] = $user['updated_at'];
            $users->insert($user);
        }
    }
}
