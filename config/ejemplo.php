<?php
declare(strict_types=1);

/**
 * Configuracion de conexion a MySQL.
 * Copiar este archivo como config/local.php y ajustar las credenciales.
 *
 * Proyecto: Caso 10 - Resultados de un torneo interno
 * Estudiante: Rigel | DNI: 73326278
 */
return [
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'dbname'  => 'torneo_interno_caso10',
        'charset' => 'utf8mb4',
        'user'    => 'root',
        'pass'    => '',
    ],
    'app' => [
        'nombre'     => 'Torneo Interno - Caso 10',
        'estudiante' => 'Rigel',
        'dni'        => '73326278',
    ],
];
