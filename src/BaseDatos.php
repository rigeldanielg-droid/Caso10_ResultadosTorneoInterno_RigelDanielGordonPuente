<?php
declare(strict_types=1);

namespace TorneoInterno;

use PDO;
use RuntimeException;

/**
 * Conexion PDO centralizada con consultas parametrizadas reales (RNF1).
 * Estudiante: Rigel | DNI: 73326278
 */
final class BaseDatos
{
    private static ?PDO $instancia = null;

    /**
     * @param array<string, mixed> $configDb
     */
    public static function conectar(array $configDb): PDO
    {
        if (self::$instancia instanceof PDO) {
            return self::$instancia;
        }

        $host    = (string) ($configDb['host'] ?? '127.0.0.1');
        $port    = (int) ($configDb['port'] ?? 3306);
        $dbname  = (string) ($configDb['dbname'] ?? '');
        $charset = (string) ($configDb['charset'] ?? 'utf8mb4');
        $user    = (string) ($configDb['user'] ?? '');
        $pass    = (string) ($configDb['pass'] ?? '');

        if ($dbname === '') {
            throw new RuntimeException('Falta configurar el nombre de la base de datos.');
        }

        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $dbname, $charset);

        self::$instancia = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        return self::$instancia;
    }
}
