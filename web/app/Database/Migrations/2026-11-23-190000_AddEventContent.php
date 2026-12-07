<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEventContent extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('eventos')) {
            return;
        }

        if (! $this->db->fieldExists('lineup', 'eventos')) {
            $this->forge->addColumn('eventos', [
                'lineup' => ['type' => 'TEXT', 'null' => true, 'after' => 'descripcion'],
            ]);
        }

        if (! $this->db->fieldExists('preguntas_frecuentes', 'eventos')) {
            $this->forge->addColumn('eventos', [
                'preguntas_frecuentes' => ['type' => 'TEXT', 'null' => true, 'after' => 'lineup'],
            ]);
        }
    }

    public function down(): void
    {
        if (! $this->db->tableExists('eventos')) {
            return;
        }

        foreach (['preguntas_frecuentes', 'lineup'] as $field) {
            if ($this->db->fieldExists($field, 'eventos')) {
                $this->forge->dropColumn('eventos', $field);
            }
        }
    }
}
