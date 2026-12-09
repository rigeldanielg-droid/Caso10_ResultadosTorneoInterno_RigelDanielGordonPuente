<?php
/** @var list<array<string, mixed>> $pendientes */
/** @var list<array<string, mixed>> $finalizadosArbitro */
?>
<section class="tarjeta">
    <h2>Mis partidos pendientes (RF1)</h2>
    <p class="subtitulo">Solo se muestran los partidos asignados a tu cuenta que aún están en estado <strong>Pendiente</strong>.</p>

    <?php if ($pendientes === []): ?>
        <div class="alerta alerta-aviso">No tienes partidos pendientes por registrar en este momento.</div>
    <?php else: ?>
        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Equipo Local</th>
                        <th>Equipo Visitante</th>
                        <th>Fecha programada</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendientes as $p): ?>
                        <tr>
                            <td><strong><?= e($p['codigo']) ?></strong></td>
                            <td><?= e($p['local_nombre']) ?> (<?= e($p['local_sigla']) ?>)</td>
                            <td><?= e($p['visitante_nombre']) ?> (<?= e($p['visitante_sigla']) ?>)</td>
                            <td><?= e($p['fecha_programada']) ?></td>
                            <td><span class="estado estado-pendiente"><?= e($p['estado']) ?></span></td>
                            <td class="acciones-fila">
                                <a class="btn btn-primario" href="index.php?accion=registrar&amp;id=<?= (int) $p['id'] ?>">Registrar marcador</a>
                                <a class="btn btn-secundario" href="index.php?accion=detalle&amp;id=<?= (int) $p['id'] ?>">Detalle</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="tarjeta">
    <h2>Mis partidos finalizados</h2>
    <p class="subtitulo">Partidos cuyo marcador ya fue registrado. Puedes consultar el detalle y los puntos otorgados (RF3).</p>

    <?php if ($finalizadosArbitro === []): ?>
        <p class="subtitulo">Aún no tienes partidos finalizados.</p>
    <?php else: ?>
        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Local</th>
                        <th class="centro">Marcador</th>
                        <th>Visitante</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($finalizadosArbitro as $p): ?>
                        <tr>
                            <td><strong><?= e($p['codigo']) ?></strong></td>
                            <td><?= e($p['local_nombre']) ?></td>
                            <td class="centro"><strong><?= (int) $p['goles_local'] ?> – <?= (int) $p['goles_visitante'] ?></strong></td>
                            <td><?= e($p['visitante_nombre']) ?></td>
                            <td><span class="estado estado-finalizado"><?= e($p['estado']) ?></span></td>
                            <td>
                                <a class="btn btn-secundario" href="index.php?accion=detalle&amp;id=<?= (int) $p['id'] ?>">Ver puntos (RF3)</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
