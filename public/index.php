<?php
declare(strict_types=1);

/**
 * Punto de entrada unico (Front Controller).
 * Caso 10: Resultados de un torneo interno
 * Estudiante: Rigel | DNI: 73326278
 */

session_start();

$raiz = dirname(__DIR__);

// Autoloader de Composer con respaldo PSR-4 nativo para ejecucion directa sin vendor/
$autoloadComposer = $raiz . '/vendor/autoload.php';
if (is_file($autoloadComposer)) {
    require_once $autoloadComposer;
} else {
    spl_autoload_register(static function (string $clase) use ($raiz): void {
        $prefijo = 'TorneoInterno\\';
        if (!str_starts_with($clase, $prefijo)) {
            return;
        }
        $relativa = substr($clase, strlen($prefijo));
        $archivo  = $raiz . '/src/' . str_replace('\\', '/', $relativa) . '.php';
        if (is_file($archivo)) {
            require_once $archivo;
        }
    });
}

// Cargar configuracion local o de ejemplo
$rutaConfigLocal   = $raiz . '/config/local.php';
$rutaConfigEjemplo = $raiz . '/config/ejemplo.php';
$config = require is_file($rutaConfigLocal) ? $rutaConfigLocal : $rutaConfigEjemplo;

/**
 * Escapa texto para salida HTML segura (prevencion XSS).
 */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
    $pdo         = TorneoInterno\BaseDatos::conectar($config['db']);
    $auth        = new TorneoInterno\Autenticacion($pdo);
    $repositorio = new TorneoInterno\RepositorioPartidos($pdo);
    $servicio    = new TorneoInterno\ServicioTorneo($repositorio);
    $controlador = new TorneoInterno\ControladorTorneo(
        $auth,
        $repositorio,
        $servicio,
        $config['app'] ?? [],
        $raiz . '/vistas'
    );

    $controlador->despachar();
} catch (Throwable $ex) {
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error de conexión</title>';
    echo '<link rel="stylesheet" href="estilos.css"></head><body><main class="contenedor">';
    echo '<section class="tarjeta alerta alerta-error">';
    echo '<h1>Error de conexión con la base de datos</h1>';
    echo '<p>Verifica que MySQL esté activo, que hayas importado <code>sql/esquema.sql</code> y <code>sql/datos.sql</code>, y que <code>config/local.php</code> tenga las credenciales correctas.</p>';
    echo '<p><small>Detalle técnico: ' . e($ex->getMessage()) . '</small></p>';
    echo '</section></main></body></html>';
}
