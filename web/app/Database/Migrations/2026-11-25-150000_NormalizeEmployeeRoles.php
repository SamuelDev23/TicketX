<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class NormalizeEmployeeRoles extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('usuarios')) return;
        $this->db->query("UPDATE usuarios SET rol = 'administrador' WHERE rol = 'coordinador'");
        $this->db->query("UPDATE usuarios SET rol = 'empleado' WHERE rol = 'acceso'");
        $this->db->query("ALTER TABLE usuarios MODIFY rol ENUM('usuario','empleado','comprador','administrador') NOT NULL DEFAULT 'usuario'");
    }

    public function down()
    {
        if (! $this->db->tableExists('usuarios')) return;
        $this->db->query("ALTER TABLE usuarios MODIFY rol ENUM('usuario','empleado','comprador','acceso','coordinador') NOT NULL DEFAULT 'usuario'");
    }
}
