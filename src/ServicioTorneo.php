<?php
declare(strict_types=1);

namespace TorneoInterno;

/**
 * Logica de negocio del torneo interno (RF1, RF2, RF3, RF4).
 * Regla de puntuacion:
 *   - Ganador: 3 puntos, Perdedor: 0 puntos.
 *   - Empate: 1 punto para cada equipo.
 *
 * Estudiante: Rigel | DNI: 73326278
 */
final class ServicioTorneo
{
    private RepositorioPartidos $repositorio;

    public function __construct(RepositorioPartidos $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * RF3: Calcula los puntos otorgados a cada equipo en un partido finalizado.
     *
     * @return array{puntos_local: ?int, puntos_visitante: ?int, resumen: string}
     */
    public static function calcularPuntosPartido(array $partido): array
    {
        if (($partido['estado'] ?? '') !== 'Finalizado'
            || $partido['goles_local'] === null
            || $partido['goles_visitante'] === null
        ) {
            return [
                'puntos_local'     => null,
                'puntos_visitante' => null,
                'resumen'          => 'Partido pendiente: aún no se han otorgado puntos.',
            ];
        }

        $golesLocal = (int) $partido['goles_local'];
        $golesVisitante = (int) $partido['goles_visitante'];

        if ($golesLocal > $golesVisitante) {
            return [
                'puntos_local'     => 3,
                'puntos_visitante' => 0,
                'resumen'          => sprintf('Victoria de %s (local).', $partido['local_nombre']),
            ];
        }

        if ($golesVisitante > $golesLocal) {
            return [
                'puntos_local'     => 0,
                'puntos_visitante' => 3,
                'resumen'          => sprintf('Victoria de %s (visitante).', $partido['visitante_nombre']),
            ];
        }

        return [
            'puntos_local'     => 1,
            'puntos_visitante' => 1,
            'resumen'          => 'Empate: ambos equipos reciben 1 punto.',
        ];
    }

    /**
     * RF2 + RNF1 + RNF2: Valida rol, goles y delega el registro atomico en BD.
     *
     * @param array{id: int, nombre: string, usuario: string, rol: string} $usuario
     * @return array{ok: bool, errores: list<string>, mensaje: string}
     */
    public function registrarMarcador(
        array $usuario,
        int $partidoId,
        mixed $rawGolesLocal,
        mixed $rawGolesVisitante
    ): array {
        if ($usuario['rol'] !== 'arbitro') {
            return [
                'ok'      => false,
                'errores' => ['Solo los usuarios con rol Árbitro pueden registrar marcadores.'],
                'mensaje' => 'Permiso denegado.',
            ];
        }

        $validacion = ValidadorMarcador::validarGoles($rawGolesLocal, $rawGolesVisitante);
        if (!$validacion['valido']) {
            return [
                'ok'      => false,
                'errores' => $validacion['errores'],
                'mensaje' => 'Corrige los datos del marcador.',
            ];
        }

        $resultado = $this->repositorio->registrarMarcadorAtomico(
            $partidoId,
            (int) $usuario['id'],
            (int) $validacion['goles_local'],
            (int) $validacion['goles_visitante']
        );

        if (!$resultado['ok']) {
            return [
                'ok'      => false,
                'errores' => [$resultado['mensaje']],
                'mensaje' => $resultado['mensaje'],
            ];
        }

        return [
            'ok'      => true,
            'errores' => [],
            'mensaje' => $resultado['mensaje'],
        ];
    }
}
