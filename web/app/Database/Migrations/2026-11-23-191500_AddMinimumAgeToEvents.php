<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMinimumAgeToEvents extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('eventos') && ! $this->db->fieldExists('edad_minima', 'eventos')) {
            $this->forge->addColumn('eventos', [
                'edad_minima' => [
                    'type'       => 'TINYINT',
                    'constraint' => 3,
                    'unsigned'   => true,
                    'default'    => 0,
                    'after'      => 'estado',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->tableExists('eventos') && $this->db->fieldExists('edad_minima', 'eventos')) {
            $this->forge->dropColumn('eventos', 'edad_minima');
        }
    }
}
