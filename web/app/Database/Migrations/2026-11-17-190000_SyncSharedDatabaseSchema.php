<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adapta instalaciones existentes sin borrar tablas ni registros.
 *
 * Algunos desarrolladores crearon la base desde ddl.sql y otros mediante
 * migraciones antiguas, por lo que esta migración comprueba cada cambio antes
 * de aplicarlo.
 */
class SyncSharedDatabaseSchema extends Migration
{
    public function up(): void
    {
        $this->syncUsers();
        $this->syncEvents();
        $this->syncAccessTokens();
    }

    public function down(): void
    {
        // No se revierten columnas compartidas para no destruir datos de una
        // base que ya las tuviera antes de ejecutar esta migración.
    }

    private function syncUsers(): void
    {
        if (! $this->db->tableExists('usuarios')) {
            return;
        }

        if (! $this->db->fieldExists('telefono', 'usuarios')) {
            $this->forge->addColumn('usuarios', [
                'telefono' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'null'       => true,
                    'after'      => 'correo',
                ],
            ]);
        }

        $this->db->query(
            "ALTER TABLE usuarios MODIFY rol
             ENUM('usuario','empleado','comprador','acceso','coordinador')
             NOT NULL DEFAULT 'usuario'"
        );
    }

    private function syncEvents(): void
    {
        if (! $this->db->tableExists('eventos')) {
            return;
        }

        $renamedStartDate = false;

        if ($this->db->fieldExists('fecha', 'eventos') && ! $this->db->fieldExists('fecha_inicio', 'eventos')) {
            $this->db->query('ALTER TABLE eventos CHANGE fecha fecha_inicio DATETIME NOT NULL');
            $renamedStartDate = true;
        }

        // fieldExists() caches the table metadata during this request. After
        // renaming `fecha`, that cache may still report that `fecha_inicio`
        // does not exist and cause a duplicate-column error.
        if (! $renamedStartDate && ! $this->db->fieldExists('fecha_inicio', 'eventos')) {
            $this->forge->addColumn('eventos', [
                'fecha_inicio' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'lugar',
                ],
            ]);
            $this->db->query('UPDATE eventos SET fecha_inicio = NOW() WHERE fecha_inicio IS NULL');
            $this->db->query('ALTER TABLE eventos MODIFY fecha_inicio DATETIME NOT NULL');
        }

        if (! $this->db->fieldExists('fecha_fin', 'eventos')) {
            $this->forge->addColumn('eventos', [
                'fecha_fin' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'fecha_inicio',
                ],
            ]);
            $this->db->query('UPDATE eventos SET fecha_fin = DATE_ADD(fecha_inicio, INTERVAL 2 HOUR) WHERE fecha_fin IS NULL');
            $this->db->query('ALTER TABLE eventos MODIFY fecha_fin DATETIME NOT NULL');
        }

        if (! $this->db->fieldExists('estado', 'eventos')) {
            $this->forge->addColumn('eventos', [
                'estado' => [
                    'type'       => 'ENUM',
                    'constraint' => ['borrador', 'publicado'],
                    'default'    => 'publicado',
                    'null'       => false,
                    'after'      => 'fecha_fin',
                ],
            ]);
        }

        $this->db->query("UPDATE eventos SET lugar = '' WHERE lugar IS NULL");
        $this->db->query('ALTER TABLE eventos MODIFY lugar VARCHAR(200) NOT NULL');
    }

    private function syncAccessTokens(): void
    {
        if ($this->db->tableExists('tokens_acceso')) {
            return;
        }

        $this->db->query(
            "CREATE TABLE IF NOT EXISTS tokens_acceso (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                usuario_id BIGINT UNSIGNED NOT NULL,
                token_hash CHAR(64) NOT NULL,
                expires_at DATETIME NOT NULL,
                revoked_at DATETIME NULL DEFAULT NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT uq_tokens_acceso_hash UNIQUE (token_hash),
                CONSTRAINT fk_tokens_acceso_usuario FOREIGN KEY (usuario_id)
                    REFERENCES usuarios(id) ON UPDATE CASCADE ON DELETE CASCADE,
                INDEX idx_tokens_acceso_usuario (usuario_id),
                INDEX idx_tokens_acceso_caducidad (expires_at)
            ) ENGINE=InnoDB"
        );
    }
}
