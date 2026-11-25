<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAforoToEventos extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('aforo', 'eventos')) {
            $this->db->query('ALTER TABLE eventos ADD aforo INT UNSIGNED NOT NULL DEFAULT 1 AFTER fecha_fin');
            $this->db->query('UPDATE eventos e SET e.aforo = COALESCE((SELECT SUM(te.aforo) FROM tipos_entrada te WHERE te.evento_id = e.id), 1)');
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('aforo', 'eventos')) $this->forge->dropColumn('eventos', 'aforo');
    }
}
