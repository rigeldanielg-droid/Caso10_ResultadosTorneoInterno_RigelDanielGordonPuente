<?php
declare(strict_types=1);

namespace TorneoInterno;

use PDO;
use Throwable;

/**
 * Acceso a datos mediante consultas parametrizadas PDO (RNF1, RNF2).
 * Estudiante: Rigel | DNI: 73326278
 */
final class RepositorioPartidos
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * RF1: Lista los partidos pendientes asignados a un arbitro con ambos equipos.
     *
     * @return list<array<string, mixed>>
     */
    public function listarPendientesPorArbitro(int $arbitroId): array
    {
        $sql = 'SELECT
                    p.id,
                    p.codigo,
                    p.fecha_programada,
                    p.estado,
                    p.goles_local,
                    p.goles_visitante,
                    el.id     AS local_id,
                    el.nombre AS local_nombre,
                    el.sigla  AS local_sigla,
                    ev.id     AS visitante_id,
                    ev.nombre AS visitante_nombre,
                    ev.sigla  AS visitante_sigla,
                    u.nombre  AS arbitro_nombre
                FROM partidos p
                INNER JOIN equipos el  ON el.id = p.local_id
                INNER JOIN equipos ev  ON ev.id = p.visitante_id
                INNER JOIN usuarios u  ON u.id  = p.arbitro_id
                WHERE p.arbitro_id = :arbitro_id
                  AND p.estado = :estado
                ORDER BY p.fecha_programada ASC, p.id ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':arbitro_id' => $arbitroId,
            ':estado'     => 'Pendiente',
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Lista todos los partidos del torneo (para consulta de Delegado y Arbitro).
     *
     * @return list<array<string, mixed>>
     */
    public function listarTodos(): array
    {
        $sql = 'SELECT
                    p.id,
                    p.codigo,
                    p.fecha_programada,
                    p.estado,
                    p.goles_local,
                    p.goles_visitante,
                    p.registrado_en,
                    p.arbitro_id,
                    el.nombre AS local_nombre,
                    el.sigla  AS local_sigla,
                    ev.nombre AS visitante_nombre,
                    ev.sigla  AS visitante_sigla,
                    u.nombre  AS arbitro_nombre
                FROM partidos p
                INNER JOIN equipos el ON el.id = p.local_id
                INNER JOIN equipos ev ON ev.id = p.visitante_id
                INNER JOIN usuarios u ON u.id  = p.arbitro_id
                ORDER BY p.estado ASC, p.fecha_programada ASC, p.id ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene el detalle completo de un partido por su ID.
     *
     * @return array<string, mixed>|null
     */
    public function buscarPorId(int $partidoId): ?array
    {
        $sql = 'SELECT
                    p.id,
                    p.codigo,
                    p.local_id,
                    p.visitante_id,
                    p.arbitro_id,
                    p.fecha_programada,
                    p.goles_local,
                    p.goles_visitante,
                    p.estado,
                    p.registrado_en,
                    el.nombre AS local_nombre,
                    el.sigla  AS local_sigla,
                    ev.nombre AS visitante_nombre,
                    ev.sigla  AS visitante_sigla,
                    u.nombre  AS arbitro_nombre
                FROM partidos p
                INNER JOIN equipos el ON el.id = p.local_id
                INNER JOIN equipos ev ON ev.id = p.visitante_id
                INNER JOIN usuarios u ON u.id  = p.arbitro_id
                WHERE p.id = :id
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $partidoId]);
        $fila = $stmt->fetch();

        return $fila === false ? null : $fila;
    }

    /**
     * RF2 / RNF1 / RNF2: Registra el marcador final una sola vez dentro de una transaccion.
     * Si el partido no existe, no pertenece al arbitro o ya esta Finalizado, revierte y
     * conserva intacto el estado previo en la base de datos.
     *
     * @return array{ok: bool, codigo_error: ?string, mensaje: string}
     */
    public function registrarMarcadorAtomico(
        int $partidoId,
        int $arbitroId,
        int $golesLocal,
        int $golesVisitante
    ): array {
        $this->pdo->beginTransaction();

        try {
            // Bloqueo pesimista de la fila para evitar doble registro concurrente (RNF2)
            $stmtSelect = $this->pdo->prepare(
                'SELECT id, codigo, arbitro_id, estado, goles_local, goles_visitante
                 FROM partidos
                 WHERE id = :id
                 FOR UPDATE'
            );
            $stmtSelect->execute([':id' => $partidoId]);
            $partido = $stmtSelect->fetch();

            if ($partido === false) {
                $this->pdo->rollBack();
                return [
                    'ok'           => false,
                    'codigo_error' => 'NO_ENCONTRADO',
                    'mensaje'      => 'El partido solicitado no existe.',
                ];
            }

            if ((int) $partido['arbitro_id'] !== $arbitroId) {
                $this->pdo->rollBack();
                return [
                    'ok'           => false,
                    'codigo_error' => 'SIN_PERMISO',
                    'mensaje'      => sprintf(
                        'No tienes permiso para registrar el marcador del partido %s porque está asignado a otro árbitro.',
                        $partido['codigo']
                    ),
                ];
            }

            if ((string) $partido['estado'] !== 'Pendiente') {
                $this->pdo->rollBack();
                return [
                    'ok'           => false,
                    'codigo_error' => 'YA_FINALIZADO',
                    'mensaje'      => sprintf(
                        'El partido %s ya está finalizado con marcador %d–%d. No se permite registrar el resultado nuevamente.',
                        $partido['codigo'],
                        (int) $partido['goles_local'],
                        (int) $partido['goles_visitante']
                    ),
                ];
            }

            // Doble proteccion en WHERE (estado = Pendiente y arbitro_id)
            $stmtUpdate = $this->pdo->prepare(
                'UPDATE partidos
                 SET goles_local = :goles_local,
                     goles_visitante = :goles_visitante,
                     estado = :nuevo_estado,
                     registrado_en = NOW()
                 WHERE id = :id
                   AND arbitro_id = :arbitro_id
                   AND estado = :estado_esperado'
            );
            $stmtUpdate->execute([
                ':goles_local'     => $golesLocal,
                ':goles_visitante' => $golesVisitante,
                ':nuevo_estado'    => 'Finalizado',
                ':id'              => $partidoId,
                ':arbitro_id'      => $arbitroId,
                ':estado_esperado' => 'Pendiente',
            ]);

            if ($stmtUpdate->rowCount() !== 1) {
                $this->pdo->rollBack();
                return [
                    'ok'           => false,
                    'codigo_error' => 'CONFLICTO_ESTADO',
                    'mensaje'      => 'No se pudo actualizar el marcador porque el partido ya fue finalizado.',
                ];
            }

            $this->pdo->commit();

            return [
                'ok'           => true,
                'codigo_error' => null,
                'mensaje'      => sprintf(
                    'Marcador %d–%d registrado correctamente para el partido %s. El partido ahora figura como Finalizado.',
                    $golesLocal,
                    $golesVisitante,
                    $partido['codigo']
                ),
            ];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * RF4: Obtiene la tabla acumulada de puntos por equipo a partir de los partidos Finalizados.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerTablaPosiciones(): array
    {
        $sql = "SELECT
                    e.id,
                    e.nombre,
                    e.sigla,
                    COALESCE(COUNT(p.id), 0) AS pj,
                    COALESCE(SUM(
                        CASE
                            WHEN (p.local_id = e.id AND p.goles_local > p.goles_visitante)
                              OR (p.visitante_id = e.id AND p.goles_visitante > p.goles_local)
                            THEN 1 ELSE 0
                        END
                    ), 0) AS pg,
                    COALESCE(SUM(
                        CASE
                            WHEN p.id IS NOT NULL AND p.goles_local = p.goles_visitante
                            THEN 1 ELSE 0
                        END
                    ), 0) AS pe,
                    COALESCE(SUM(
                        CASE
                            WHEN (p.local_id = e.id AND p.goles_local < p.goles_visitante)
                              OR (p.visitante_id = e.id AND p.goles_visitante < p.goles_local)
                            THEN 1 ELSE 0
                        END
                    ), 0) AS pp,
                    COALESCE(SUM(
                        CASE
                            WHEN p.local_id = e.id THEN p.goles_local
                            WHEN p.visitante_id = e.id THEN p.goles_visitante
                            ELSE 0
                        END
                    ), 0) AS gf,
                    COALESCE(SUM(
                        CASE
                            WHEN p.local_id = e.id THEN p.goles_visitante
                            WHEN p.visitante_id = e.id THEN p.goles_local
                            ELSE 0
                        END
                    ), 0) AS gc,
                    COALESCE(SUM(
                        CASE
                            WHEN p.local_id = e.id AND p.goles_local > p.goles_visitante THEN 3
                            WHEN p.visitante_id = e.id AND p.goles_visitante > p.goles_local THEN 3
                            WHEN p.id IS NOT NULL AND p.goles_local = p.goles_visitante THEN 1
                            ELSE 0
                        END
                    ), 0) AS puntos
                FROM equipos e
                LEFT JOIN partidos p
                    ON (p.local_id = e.id OR p.visitante_id = e.id)
                   AND p.estado = :estado_finalizado
                GROUP BY e.id, e.nombre, e.sigla
                ORDER BY puntos DESC, (gf - gc) DESC, gf DESC, e.nombre ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':estado_finalizado' => 'Finalizado']);
        $filas = $stmt->fetchAll();

        foreach ($filas as &$fila) {
            $fila['pj']     = (int) $fila['pj'];
            $fila['pg']     = (int) $fila['pg'];
            $fila['pe']     = (int) $fila['pe'];
            $fila['pp']     = (int) $fila['pp'];
            $fila['gf']     = (int) $fila['gf'];
            $fila['gc']     = (int) $fila['gc'];
            $fila['dg']     = $fila['gf'] - $fila['gc'];
            $fila['puntos'] = (int) $fila['puntos'];
        }
        unset($fila);

        return $filas;
    }
}
