<?php
/** @var list<array<string, mixed>> $partidos */
?>
<section class="tarjeta">
    <h2>Listado de partidos del torneo</h2>
    <p class="subtitulo">Consulta los resultados registrados y accede al detalle de cada partido para ver los puntos otorgados (RF3).</p>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Local</th>
                    <th class="centro">Marcador</th>
                    <th>Visitante</th>
                    <th>Árbitro</th>
                    <th>Estado</th>
                    <th>Puntos (L / V)</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($partidos as $p): ?>
                    <?php
                    $finalizado = ($p['estado'] === 'Finalizado');
                    $pts = $p['puntos_info'];
                    ?>
                    <tr>
                        <td><strong><?= e($p['codigo']) ?></strong></td>
                        <td><?= e($p['local_nombre']) ?></td>
                        <td class="centro">
                            <?= $finalizado ? '<strong>' . (int) $p['goles_local'] . ' – ' . (int) $p['goles_visitante'] . '</strong>' : '—' ?>
                        </td>
                        <td><?= e($p['visitante_nombre']) ?></td>
                        <td><?= e($p['arbitro_nombre']) ?></td>
                        <td>
                            <span class="estado <?= $finalizado ? 'estado-finalizado' : 'estado-pendiente' ?>">
                                <?= e($p['estado']) ?>
                            </span>
                        </td>
                        <td class="centro">
                            <?= $finalizado ? (int) $pts['puntos_local'] . ' / ' . (int) $pts['puntos_visitante'] : '—' ?>
                        </td>
                        <td>
                            <a class="btn btn-secundario" href="index.php?accion=detalle&amp;id=<?= (int) $p['id'] ?>">Detalle</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
