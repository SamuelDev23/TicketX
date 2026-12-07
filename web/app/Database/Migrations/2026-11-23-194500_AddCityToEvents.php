<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCityToEvents extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('eventos') && ! $this->db->fieldExists('ciudad', 'eventos')) {
            $this->forge->addColumn('eventos', [
                'ciudad' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'default'    => 'Madrid',
                    'after'      => 'lugar',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->tableExists('eventos') && $this->db->fieldExists('ciudad', 'eventos')) {
            $this->forge->dropColumn('eventos', 'ciudad');
        }
    }
}
