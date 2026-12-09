-- ============================================================================
-- IESTP BENJAMIN FRANKLIN - TALLER DE PROGRAMACION WEB
-- Caso 10: Resultados de un torneo interno
-- Estudiante: Rigel | DNI: 73326278
-- RNF3: Datos ficticios iniciales para pruebas desde el navegador
-- ============================================================================

USE torneo_interno_caso10;

-- Usuarios de prueba (claves encriptadas con bcrypt $2y$10$):
--   pedro    / arbitro123   (Arbitro asignado a PT-21)
--   carlos   / arbitro123   (Arbitro asignado a PT-23)
--   delegado / delegado123  (Delegado - solo consulta resultados y puntos)
INSERT INTO usuarios (id, nombre, usuario, clave_hash, rol) VALUES
    (1, 'Pedro',    'pedro',    '$2y$10$kNZQguvYHfWuz/cbUSobUOFi0Nsj/92mC9hPUn9o7gQA3CaRWN85u',  'arbitro'),
    (2, 'Carlos',   'carlos',   '$2y$10$kNZQguvYHfWuz/cbUSobUOFi0Nsj/92mC9hPUn9o7gQA3CaRWN85u',  'arbitro'),
    (3, 'Delegado', 'delegado', '$2y$10$Aq5KQd3vRz9VtBwAHXFBPelwW/DphLXafwNOQvuWrkJYjO9U5Zb8q', 'delegado');

-- Equipos participantes
INSERT INTO equipos (id, nombre, sigla) VALUES
    (1, 'Halcones', 'HAL'),
    (2, 'Cóndores', 'CON'),
    (3, 'Águilas',  'AGU'),
    (4, 'Pumas',    'PUM'),
    (5, 'Tigres',   'TIG'),
    (6, 'Lobos',    'LOB');

-- Partidos iniciales
-- Dato clave del caso:
--   PT-21: Halcones (local) vs Cóndores (visitante), Pendiente, sin goles, arbitro Pedro.
INSERT INTO partidos (id, codigo, local_id, visitante_id, arbitro_id, fecha_programada, goles_local, goles_visitante, estado, registrado_en) VALUES
    (1, 'PT-21', 1, 2, 1, '2026-12-10 15:00:00', NULL, NULL, 'Pendiente',  NULL),
    (2, 'PT-22', 3, 4, 1, '2026-12-11 16:30:00', NULL, NULL, 'Pendiente',  NULL),
    (3, 'PT-23', 5, 6, 2, '2026-12-11 18:00:00', NULL, NULL, 'Pendiente',  NULL),
    (4, 'PT-20', 3, 5, 2, '2026-12-07 14:00:00', 1,    1,    'Finalizado', '2026-12-07 16:05:00'),
    (5, 'PT-19', 4, 6, 1, '2026-12-06 11:00:00', 3,    0,    'Finalizado', '2026-12-06 13:02:00');
