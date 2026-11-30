<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCategoryToEvents extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('eventos') && ! $this->db->fieldExists('categoria', 'eventos')) {
            $this->forge->addColumn('eventos', [
                'categoria' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'default'    => 'conciertos',
                    'after'      => 'nombre',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->tableExists('eventos') && $this->db->fieldExists('categoria', 'eventos')) {
            $this->forge->dropColumn('eventos', 'categoria');
        }
    }
}
