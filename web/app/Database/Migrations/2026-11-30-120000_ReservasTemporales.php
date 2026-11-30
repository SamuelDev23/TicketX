<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ReservasTemporales extends Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS reservas (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                usuario_id BIGINT UNSIGNED NOT NULL,
                evento_id BIGINT UNSIGNED NOT NULL,
                proveedor_pago VARCHAR(20) NOT NULL,
                referencia_pago VARCHAR(100) NULL,
                estado ENUM('pendiente', 'confirmada', 'cancelada', 'caducada') NOT NULL DEFAULT 'pendiente',
                expires_at DATETIME NOT NULL,
                created_at TIMESTAMP NULL DEFAULT NULL,
                updated_at TIMESTAMP NULL DEFAULT NULL,

                CONSTRAINT fk_reservas_usuario
                    FOREIGN KEY (usuario_id)
                    REFERENCES usuarios(id)
                    ON UPDATE CASCADE
                    ON DELETE RESTRICT,

                CONSTRAINT fk_reservas_evento
                    FOREIGN KEY (evento_id)
                    REFERENCES eventos(id)
                    ON UPDATE CASCADE
                    ON DELETE RESTRICT,

                INDEX idx_reservas_evento_estado (evento_id, estado),
                INDEX idx_reservas_caducidad (estado, expires_at),
                INDEX idx_reservas_pago (proveedor_pago, referencia_pago)
            ) ENGINE=InnoDB
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS reservas_detalle (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                reserva_id BIGINT UNSIGNED NOT NULL,
                tipo_entrada_id BIGINT UNSIGNED NOT NULL,
                cantidad INT UNSIGNED NOT NULL,

                CONSTRAINT fk_reservas_detalle_reserva
                    FOREIGN KEY (reserva_id)
                    REFERENCES reservas(id)
                    ON UPDATE CASCADE
                    ON DELETE CASCADE,

                CONSTRAINT fk_reservas_detalle_tipo
                    FOREIGN KEY (tipo_entrada_id)
                    REFERENCES tipos_entrada(id)
                    ON UPDATE CASCADE
                    ON DELETE RESTRICT,

                CONSTRAINT uq_reserva_detalle_tipo UNIQUE (reserva_id, tipo_entrada_id),
                INDEX idx_reservas_detalle_tipo (tipo_entrada_id)
            ) ENGINE=InnoDB
        ");
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS reservas_detalle');
        $this->db->query('DROP TABLE IF EXISTS reservas');
    }
}
