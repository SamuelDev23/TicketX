<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearEstructuraInicial extends Migration
{
    public function up()
    {
        // 1. TABLA USUARIOS
        $this->db->query("
            CREATE TABLE IF NOT EXISTS usuarios (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                nombre VARCHAR(100) NOT NULL,
                apellidos VARCHAR(150) NOT NULL,
                correo VARCHAR(150) NOT NULL,
                telefono VARCHAR(30) NULL,
                dni VARCHAR(15) NULL,
                password VARCHAR(255) NOT NULL,
                rol ENUM('usuario', 'empleado', 'comprador', 'acceso', 'coordinador') NOT NULL DEFAULT 'usuario',
                created_at TIMESTAMP NULL DEFAULT NULL,
                updated_at TIMESTAMP NULL DEFAULT NULL,

                CONSTRAINT uq_usuarios_correo UNIQUE (correo),
                CONSTRAINT uq_usuarios_dni UNIQUE (dni)
            ) ENGINE=InnoDB
        ");

        // 2. TABLA EVENTOS
        $this->db->query("
            CREATE TABLE IF NOT EXISTS eventos (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                nombre VARCHAR(150) NOT NULL,
                descripcion TEXT NULL,
                lugar VARCHAR(200) NOT NULL,
                fecha_inicio DATETIME NOT NULL,
                fecha_fin DATETIME NOT NULL,
                estado ENUM('borrador', 'publicado') NOT NULL DEFAULT 'publicado',
                created_at TIMESTAMP NULL DEFAULT NULL,
                updated_at TIMESTAMP NULL DEFAULT NULL,

                INDEX idx_eventos_fecha_inicio (fecha_inicio)
            ) ENGINE=InnoDB
        ");

        // 3. TABLA TIPOS_ENTRADA
        $this->db->query("
            CREATE TABLE IF NOT EXISTS tipos_entrada (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                evento_id BIGINT UNSIGNED NOT NULL,
                nombre VARCHAR(100) NOT NULL,
                precio DECIMAL(10,2) UNSIGNED NOT NULL,
                aforo INT UNSIGNED NOT NULL,
                created_at TIMESTAMP NULL DEFAULT NULL,
                updated_at TIMESTAMP NULL DEFAULT NULL,

                CONSTRAINT fk_tipos_entrada_evento
                    FOREIGN KEY (evento_id)
                    REFERENCES eventos(id)
                    ON UPDATE CASCADE
                    ON DELETE RESTRICT,

                CONSTRAINT uq_tipo_entrada_evento_nombre
                    UNIQUE (evento_id, nombre)
            ) ENGINE=InnoDB
        ");

        // 4. TABLA ENTRADAS
        $this->db->query("
            CREATE TABLE IF NOT EXISTS entradas (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                usuario_id BIGINT UNSIGNED NOT NULL,
                tipo_entrada_id BIGINT UNSIGNED NOT NULL,
                codigo_qr VARCHAR(100) NOT NULL,
                utilizada_at DATETIME NULL DEFAULT NULL,
                validada_por BIGINT UNSIGNED NULL DEFAULT NULL,
                created_at TIMESTAMP NULL DEFAULT NULL,
                updated_at TIMESTAMP NULL DEFAULT NULL,

                CONSTRAINT uq_entradas_codigo_qr UNIQUE (codigo_qr),

                CONSTRAINT fk_entradas_comprador
                    FOREIGN KEY (usuario_id)
                    REFERENCES usuarios(id)
                    ON UPDATE CASCADE
                    ON DELETE RESTRICT,

                CONSTRAINT fk_entradas_tipo
                    FOREIGN KEY (tipo_entrada_id)
                    REFERENCES tipos_entrada(id)
                    ON UPDATE CASCADE
                    ON DELETE RESTRICT,

                CONSTRAINT fk_entradas_validador
                    FOREIGN KEY (validada_por)
                    REFERENCES usuarios(id)
                    ON UPDATE CASCADE
                    ON DELETE SET NULL,

                INDEX idx_entradas_tipo (tipo_entrada_id),
                INDEX idx_entradas_validacion (utilizada_at)
            ) ENGINE=InnoDB
        ");

        // 5. TABLA TOKENS_ACCESO
        $this->db->query("
            CREATE TABLE IF NOT EXISTS tokens_acceso (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                usuario_id BIGINT UNSIGNED NOT NULL,
                token_hash CHAR(64) NOT NULL,
                expires_at DATETIME NOT NULL,
                revoked_at DATETIME NULL DEFAULT NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

                CONSTRAINT uq_tokens_acceso_hash UNIQUE (token_hash),

                CONSTRAINT fk_tokens_acceso_usuario
                    FOREIGN KEY (usuario_id)
                    REFERENCES usuarios(id)
                    ON UPDATE CASCADE
                    ON DELETE CASCADE,

                INDEX idx_tokens_acceso_usuario (usuario_id),
                INDEX idx_tokens_acceso_caducidad (expires_at)
            ) ENGINE=InnoDB
        ");
    }

    public function down()
    {
        // Eliminamos primero las tablas que dependen de otras.
        $this->db->query("DROP TABLE IF EXISTS tokens_acceso");
        $this->db->query("DROP TABLE IF EXISTS entradas");
        $this->db->query("DROP TABLE IF EXISTS tipos_entrada");
        $this->db->query("DROP TABLE IF EXISTS eventos");
        $this->db->query("DROP TABLE IF EXISTS usuarios");
    }
}
