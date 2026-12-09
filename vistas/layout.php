<?php
/** @var string $titulo */
/** @var string $vistaArchivo */
/** @var array<string, mixed>|null $usuarioActual */
/** @var array<string, mixed> $appConfig */
/** @var array{tipo: string, mensaje: string}|null $flash */
/** @var string $accionActual */
$nombreEstudiante = (string) ($appConfig['estudiante'] ?? 'Rigel');
$dniEstudiante    = (string) ($appConfig['dni'] ?? '73326278');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> · Torneo Interno (Caso 10)</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header class="encabezado">
        <div class="encabezado-interno">
            <div class="marca">
                <h1>Resultados de un torneo interno</h1>
                <small>IESTP Benjamín Franklin · Caso 10 · Estudiante: <?= e($nombreEstudiante) ?> (DNI: <?= e($dniEstudiante) ?>)</small>
            </div>
            <?php if ($usuarioActual !== null): ?>
                <nav class="navegacion" aria-label="Navegación principal">
                    <?php if ($usuarioActual['rol'] === 'arbitro'): ?>
                        <a href="index.php?accion=pendientes" class="<?= $accionActual === 'pendientes' ? 'activo' : '' ?>">Mis pendientes (RF1)</a>
                    <?php endif; ?>
                    <a href="index.php?accion=partidos" class="<?= $accionActual === 'partidos' ? 'activo' : '' ?>">Partidos</a>
                    <a href="index.php?accion=tabla" class="<?= $accionActual === 'tabla' ? 'activo' : '' ?>">Tabla de puntos (RF4)</a>
                    <span class="badge-usuario">
                        <?= e($usuarioActual['nombre']) ?> · <?= e(ucfirst($usuarioActual['rol'])) ?>
                    </span>
                    <a href="index.php?accion=logout">Salir</a>
                </nav>
            <?php endif; ?>
        </div>
    </header>

    <main class="contenedor">
        <?php if ($flash !== null): ?>
            <div class="alerta alerta-<?= e($flash['tipo']) ?>" role="alert">
                <?= e($flash['mensaje']) ?>
            </div>
        <?php endif; ?>

        <?php require $vistaArchivo; ?>
    </main>

    <footer class="pie">
        Taller de Programación Web · PHP &amp; MySQL · Caso 10 · Desarrollado por <strong><?= e($nombreEstudiante) ?></strong> · DNI: <strong><?= e($dniEstudiante) ?></strong>
    </footer>
</body>
</html>
