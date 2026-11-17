<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTelefonoToUsuarios extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('telefono', 'usuarios')) {
            $this->forge->addColumn('usuarios', [
                'telefono' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'null'       => true,
                    'after'      => 'correo',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('telefono', 'usuarios')) {
            $this->forge->dropColumn('usuarios', 'telefono');
        }
    }
}
