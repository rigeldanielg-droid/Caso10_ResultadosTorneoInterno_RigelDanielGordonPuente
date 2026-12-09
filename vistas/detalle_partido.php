<?php
/** @var array<string, mixed> $partido */
/** @var array{puntos_local: ?int, puntos_visitante: ?int, resumen: string} $puntos */
/** @var bool $esSuJuego */
$finalizado = ($partido['estado'] === 'Finalizado');
?>
<section class="tarjeta">
    <h2>Detalle del partido <?= e($partido['codigo']) ?> (RF3)</h2>
    <p class="subtitulo">
        Árbitro asignado: <strong><?= e($partido['arbitro_nombre']) ?></strong> ·
        Programado: <strong><?= e($partido['fecha_programada']) ?></strong> ·
        Estado:
        <span class="estado <?= $finalizado ? 'estado-finalizado' : 'estado-pendiente' ?>">
            <?= e($partido['estado']) ?>
        </span>
    </p>

    <div class="grilla-marcador">
        <div class="marcador-caja">
            <div class="subtitulo" style="margin-bottom:0.2rem;">Local</div>
            <div style="font-size:1.2rem; font-weight:700;"><?= e($partido['local_nombre']) ?></div>
            <div class="marcador-grande">
                <?= $finalizado ? (int) $partido['goles_local'] : '—' ?>
            </div>
            <?php if ($finalizado): ?>
                <span class="puntos-badge"><?= (int) $puntos['puntos_local'] ?> puntos</span>
            <?php else: ?>
                <span class="estado estado-pendiente">Sin puntos aún</span>
            <?php endif; ?>
        </div>

        <div class="marcador-caja">
            <div class="subtitulo" style="margin-bottom:0.2rem;">Visitante</div>
            <div style="font-size:1.2rem; font-weight:700;"><?= e($partido['visitante_nombre']) ?></div>
            <div class="marcador-grande">
                <?= $finalizado ? (int) $partido['goles_visitante'] : '—' ?>
            </div>
            <?php if ($finalizado): ?>
                <span class="puntos-badge"><?= (int) $puntos['puntos_visitante'] ?> puntos</span>
            <?php else: ?>
                <span class="estado estado-pendiente">Sin puntos aún</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="alerta <?= $finalizado ? 'alerta-exito' : 'alerta-aviso' ?>">
        <?= e($puntos['resumen']) ?>
        <?php if ($finalizado && !empty($partido['registrado_en'])): ?>
            <br><small>Registrado el: <?= e($partido['registrado_en']) ?></small>
        <?php endif; ?>
    </div>

    <div class="acciones-fila">
        <?php if ($esSuJuego && !$finalizado): ?>
            <a class="btn btn-primario" href="index.php?accion=registrar&amp;id=<?= (int) $partido['id'] ?>">Registrar marcador</a>
        <?php elseif ($esSuJuego && $finalizado): ?>
            <a class="btn btn-secundario" href="index.php?accion=registrar&amp;id=<?= (int) $partido['id'] ?>">Probar reintento de registro (RNF2)</a>
        <?php endif; ?>
        <a class="btn btn-secundario" href="index.php?accion=tabla">Ver tabla de posiciones (RF4)</a>
        <a class="btn btn-secundario" href="index.php?accion=partidos">Ver todos los partidos</a>
    </div>
</section>
