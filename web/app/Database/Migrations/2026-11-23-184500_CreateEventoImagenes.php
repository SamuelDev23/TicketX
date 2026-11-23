<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEventoImagenes extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('evento_imagenes')) {
            return;
        }

        $this->db->query(
            "CREATE TABLE evento_imagenes (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                evento_id BIGINT UNSIGNED NOT NULL,
                ruta VARCHAR(255) NOT NULL,
                orden TINYINT UNSIGNED NOT NULL DEFAULT 0,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_evento_imagenes_evento FOREIGN KEY (evento_id)
                    REFERENCES eventos(id) ON UPDATE CASCADE ON DELETE CASCADE,
                CONSTRAINT uq_evento_imagenes_orden UNIQUE (evento_id, orden),
                INDEX idx_evento_imagenes_evento (evento_id)
            ) ENGINE=InnoDB"
        );
    }

    public function down(): void
    {
        $this->forge->dropTable('evento_imagenes', true);
    }
}
