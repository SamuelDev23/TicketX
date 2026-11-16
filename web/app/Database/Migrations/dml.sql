-- =========================================================
-- TicketX - DML
-- Datos de prueba para comprobar las relaciones.
-- Ejecutar DESPUES de 001_ddl.sql.
-- =========================================================

USE gestion_entradas;

-- Usuarios de prueba:
-- Comprador: comprador@ticketx.local
-- Personal de acceso: acceso@ticketx.local
-- Administrador ERP: admin@ticketx.local
-- Contraseña de comprador y acceso: TicketX123!
-- Contraseña de administrador: AdminTicketX2026!
-- IMPORTANTE: son cuentas ficticias para desarrollo local.
-- Cambia estas credenciales y hashes antes de cualquier uso real.

INSERT INTO usuarios
    (nombre, apellidos, correo, dni, password, rol, created_at, updated_at)
VALUES
    ('Ana', 'Compradora Demo', 'comprador@ticketx.local', '11111111A',
     '$2y$10$m/UeD7P9/7P6rc8W2Es.DexfLfS19XiLpxMRmRJHNCw2Fehdmxobe', 'comprador', NOW(), NOW()),
    ('Carlos', 'Acceso Demo', 'acceso@ticketx.local', '22222222B',
     '$2y$10$m/UeD7P9/7P6rc8W2Es.DexfLfS19XiLpxMRmRJHNCw2Fehdmxobe', 'acceso', NOW(), NOW()),
    ('Admin', 'TicketX', 'admin@ticketx.local', '99999999R',
     '$2y$10$TD9Zdhk4pC6YI9n.Vpc/Vev3QzmI483VoXlmC1OW7KtlRd55bPG4y', 'coordinador', NOW(), NOW());

-- Evento de prueba
INSERT INTO eventos
    (nombre, descripcion, lugar, fecha_inicio, fecha_fin, estado, created_at, updated_at)
VALUES
    ('Concierto TicketX', 'Evento de prueba para validar entradas QR.',
     'Zaragoza', '2027-06-20 20:00:00', '2027-06-20 23:30:00',
     'publicado', NOW(), NOW());

-- Tipos de entrada del evento (evento_id = 1 si la BD está recién creada)
INSERT INTO tipos_entrada
    (evento_id, nombre, precio, aforo, created_at, updated_at)
VALUES
    (1, 'General', 25.00, 500, NOW(), NOW()),
    (1, 'VIP', 50.00, 100, NOW(), NOW());

-- Entradas de prueba (usuario_id = 1 es comprador; tipo 1 General, tipo 2 VIP)
INSERT INTO entradas
    (usuario_id, tipo_entrada_id, codigo_qr, utilizada_at, validada_por,
     created_at, updated_at)
VALUES
    (1, 1, 'TICKETX-DEMO-GENERAL-001', NULL, NULL, NOW(), NOW()),
    (1, 2, 'TICKETX-DEMO-VIP-001', NULL, NULL, NOW(), NOW());

-- Ejemplo de cómo quedaría una entrada DESPUÉS de validarse:
-- No ejecutar este UPDATE si quieres conservar las dos entradas sin usar.
--
-- UPDATE entradas
-- SET utilizada_at = NOW(),
--     validada_por = 2,
--     updated_at = NOW()
-- WHERE codigo_qr = 'TICKETX-DEMO-GENERAL-001';
