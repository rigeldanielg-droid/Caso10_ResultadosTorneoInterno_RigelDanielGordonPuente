<?php
declare(strict_types=1);

namespace TorneoInterno;

/**
 * Validaciones de negocio en PHP para el registro de marcadores (RF2, RNF1).
 * Regla del caso:
 *   - Ambos goles deben ser enteros mayores o iguales a cero.
 *   - Cada marcador se registra una sola vez (el partido debe estar Pendiente).
 *   - Solo el arbitro asignado al partido tiene permiso para registrar su marcador.
 *
 * Estudiante: Rigel | DNI: 73326278
 */
final class ValidadorMarcador
{
    /**
     * Valida y convierte las entradas de goles recibidas por formulario.
     *
     * @return array{valido: bool, errores: list<string>, goles_local: ?int, goles_visitante: ?int}
     */
    public static function validarGoles(mixed $rawLocal, mixed $rawVisitante): array
    {
        $errores = [];
        $golesLocal = self::parsearEnteroNoNegativo($rawLocal);
        $golesVisitante = self::parsearEnteroNoNegativo($rawVisitante);

        if ($golesLocal === null) {
            $errores[] = 'Los goles del equipo local deben ser un número entero mayor o igual a 0.';
        }

        if ($golesVisitante === null) {
            $errores[] = 'Los goles del equipo visitante deben ser un número entero mayor o igual a 0.';
        }

        return [
            'valido'          => $errores === [],
            'errores'         => $errores,
            'goles_local'     => $golesLocal,
            'goles_visitante' => $golesVisitante,
        ];
    }

    /**
     * Verifica que una cadena o numero represente estrictamente un entero >= 0.
     */
    private static function parsearEnteroNoNegativo(mixed $valor): ?int
    {
        if (is_int($valor)) {
            return $valor >= 0 ? $valor : null;
        }

        if (!is_string($valor)) {
            return null;
        }

        $limpio = trim($valor);
        if ($limpio === '' || preg_match('/^\d+$/', $limpio) !== 1) {
            return null;
        }

        $entero = filter_var($limpio, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0],
        ]);

        return $entero === false ? null : (int) $entero;
    }
}
