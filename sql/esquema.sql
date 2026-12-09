-- ============================================================================
-- IESTP BENJAMIN FRANKLIN - TALLER DE PROGRAMACION WEB
-- Caso 10: Resultados de un torneo interno
-- Estudiante: Rigel | DNI: 73326278
-- RNF3: Instalacion del esquema de base de datos
-- ============================================================================

CREATE DATABASE IF NOT EXISTS torneo_interno_caso10
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE torneo_interno_caso10;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS partidos;
DROP TABLE IF EXISTS equipos;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- Tabla: usuarios (Actores: arbitro, delegado)
-- ----------------------------------------------------------------------------
CREATE TABLE usuarios (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    usuario     VARCHAR(50)  NOT NULL UNIQUE,
    clave_hash  VARCHAR(255) NOT NULL,
    rol         ENUM('arbitro', 'delegado') NOT NULL,
    creado_en   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabla: equipos
-- ----------------------------------------------------------------------------
CREATE TABLE equipos (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL UNIQUE,
    sigla       VARCHAR(10)  NOT NULL,
    creado_en   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabla: partidos
-- Relaciones del modelo:
--   Equipo 1 -> N Partido (local_id)
--   Equipo 1 -> N Partido (visitante_id)
--   Usuario 1 -> N Partido (arbitro_id)
-- ----------------------------------------------------------------------------
CREATE TABLE partidos (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo           VARCHAR(20) NOT NULL UNIQUE,
    local_id         INT UNSIGNED NOT NULL,
    visitante_id     INT UNSIGNED NOT NULL,
    arbitro_id       INT UNSIGNED NOT NULL,
    fecha_programada DATETIME NOT NULL,
    goles_local      INT NULL DEFAULT NULL,
    goles_visitante  INT NULL DEFAULT NULL,
    estado           ENUM('Pendiente', 'Finalizado') NOT NULL DEFAULT 'Pendiente',
    registrado_en    DATETIME NULL DEFAULT NULL,

    CONSTRAINT fk_partido_local
        FOREIGN KEY (local_id) REFERENCES equipos(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_partido_visitante
        FOREIGN KEY (visitante_id) REFERENCES equipos(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_partido_arbitro
        FOREIGN KEY (arbitro_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT chk_equipos_distintos CHECK (local_id <> visitante_id),
    CONSTRAINT chk_goles_local_no_negativo CHECK (goles_local IS NULL OR goles_local >= 0),
    CONSTRAINT chk_goles_visitante_no_negativo CHECK (goles_visitante IS NULL OR goles_visitante >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_partidos_arbitro_estado ON partidos (arbitro_id, estado);
CREATE INDEX idx_partidos_estado ON partidos (estado);
