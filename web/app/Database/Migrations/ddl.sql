-- =========================================================
-- TicketX - DDL
-- Base de datos y estructura inicial
-- Motor: MySQL / MariaDB (InnoDB)
-- =========================================================

CREATE DATABASE IF NOT EXISTS gestion_entradas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gestion_entradas;

-- ---------------------------------------------------------
-- 1. USUARIOS
-- Compradores y personal de acceso.
-- La contraseña debe almacenarse siempre como hash.
-- ---------------------------------------------------------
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
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 2. EVENTOS
-- ---------------------------------------------------------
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
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 3. TIPOS DE ENTRADA
-- Cada tipo pertenece a un evento.
-- Ejemplos: General, VIP, Infantil.
-- ---------------------------------------------------------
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
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 4. ENTRADAS
-- Una fila representa una entrada individual vendida.
-- utilizada_at = NULL significa que todavía no se ha usado.
-- validada_por identifica al trabajador que la validó.
-- ---------------------------------------------------------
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
) ENGINE=InnoDB;


-- ---------------------------------------------------------
-- 5. TOKENS DE ACCESO
-- Almacena los tokens de sesión de los empleados.
-- Se guarda el hash del token, nunca el token original.
-- ---------------------------------------------------------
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
) ENGINE=InnoDB;


-- NOTA:
-- Este archivo crea las cuatro tablas acordadas.
-- La validación del QR deberá actualizar utilizada_at y
-- validada_por desde el servidor, en una operación segura.
