<?php
/** @var array<string, mixed> $partido */
/** @var string $csrfToken */
/** @var list<string> $errores */
/** @var array{goles_local: string, goles_visitante: string} $previos */
$estaFinalizado = ($partido['estado'] === 'Finalizado');
?>
<section class="tarjeta">
    <h2>Registrar marcador final · <?= e($partido['codigo']) ?> (RF2)</h2>
    <p class="subtitulo">
        Regla del caso: cada marcador se registra <strong>una sola vez</strong> y ambos goles deben ser enteros mayores o iguales a cero.
        Ganador: <strong>3 pts</strong> · Perdedor: <strong>0 pts</strong> · Empate: <strong>1 pt</strong> cada equipo.
    </p>

    <?php if ($estaFinalizado): ?>
        <div class="alerta alerta-aviso" role="alert">
            El partido <strong><?= e($partido['codigo']) ?></strong> ya está <strong>Finalizado</strong> con marcador
            <strong><?= (int) $partido['goles_local'] ?>–<?= (int) $partido['goles_visitante'] ?></strong>.
            Si intentas enviar un nuevo resultado, el servidor rechazará la operación y conservará el marcador previo (RNF2).
        </div>
    <?php endif; ?>

    <?php if ($errores !== []): ?>
        <div class="alerta alerta-error" role="alert">
            <strong>No se registró el marcador:</strong>
            <ul style="margin:0.4rem 0 0; padding-left:1.2rem;">
                <?php foreach ($errores as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?accion=guardar_marcador" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <input type="hidden" name="partido_id" value="<?= (int) $partido['id'] ?>">

        <div class="grilla-marcador">
            <div class="marcador-caja">
                <div class="subtitulo" style="margin-bottom:0.25rem;">Equipo Local</div>
                <div style="font-size:1.15rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e($partido['local_nombre']) ?> (<?= e($partido['local_sigla']) ?>)
                </div>
                <div class="campo" style="margin-bottom:0;">
                    <label for="goles_local">Goles <?= e($partido['local_nombre']) ?></label>
                    <input
                        type="number"
                        id="goles_local"
                        name="goles_local"
                        min="0"
                        step="1"
                        required
                        value="<?= e($previos['goles_local']) ?>"
                        placeholder="0"
                    >
                </div>
            </div>

            <div class="marcador-caja">
                <div class="subtitulo" style="margin-bottom:0.25rem;">Equipo Visitante</div>
                <div style="font-size:1.15rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e($partido['visitante_nombre']) ?> (<?= e($partido['visitante_sigla']) ?>)
                </div>
                <div class="campo" style="margin-bottom:0;">
                    <label for="goles_visitante">Goles <?= e($partido['visitante_nombre']) ?></label>
                    <input
                        type="number"
                        id="goles_visitante"
                        name="goles_visitante"
                        min="0"
                        step="1"
                        required
                        value="<?= e($previos['goles_visitante']) ?>"
                        placeholder="0"
                    >
                </div>
            </div>
        </div>

        <div class="acciones-fila">
            <button type="submit" class="btn btn-primario">Guardar marcador final</button>
            <a class="btn btn-secundario" href="index.php?accion=detalle&amp;id=<?= (int) $partido['id'] ?>">Ver detalle del partido</a>
            <a class="btn btn-secundario" href="index.php?accion=pendientes">Volver a mis pendientes</a>
        </div>
    </form>
</section>
