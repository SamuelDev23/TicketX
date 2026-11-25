<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropAforoFromTiposEntrada extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('aforo', 'tipos_entrada')) $this->forge->dropColumn('tipos_entrada', 'aforo');
    }

    public function down()
    {
        if (! $this->db->fieldExists('aforo', 'tipos_entrada')) $this->db->query('ALTER TABLE tipos_entrada ADD aforo INT UNSIGNED NOT NULL DEFAULT 0');
    }
}
