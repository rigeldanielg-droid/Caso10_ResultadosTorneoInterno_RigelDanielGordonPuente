<?php
/** @var list<array<string, mixed>> $tabla */
?>
<section class="tarjeta">
    <h2>Tabla de posiciones por equipo (RF4)</h2>
    <p class="subtitulo">Total de puntos acumulados calculados exclusivamente a partir de los partidos en estado <strong>Finalizado</strong> (Victoria = 3 pts, Empate = 1 pt, Derrota = 0 pts).</p>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th class="centro">#</th>
                    <th>Equipo</th>
                    <th class="num">PJ</th>
                    <th class="num">PG</th>
                    <th class="num">PE</th>
                    <th class="num">PP</th>
                    <th class="num">GF</th>
                    <th class="num">GC</th>
                    <th class="num">DG</th>
                    <th class="num">Puntos</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tabla as $indice => $fila): ?>
                    <tr>
                        <td class="centro"><strong><?= $indice + 1 ?></strong></td>
                        <td><strong><?= e($fila['nombre']) ?></strong> (<?= e($fila['sigla']) ?>)</td>
                        <td class="num"><?= (int) $fila['pj'] ?></td>
                        <td class="num"><?= (int) $fila['pg'] ?></td>
                        <td class="num"><?= (int) $fila['pe'] ?></td>
                        <td class="num"><?= (int) $fila['pp'] ?></td>
                        <td class="num"><?= (int) $fila['gf'] ?></td>
                        <td class="num"><?= (int) $fila['gc'] ?></td>
                        <td class="num"><?= (int) $fila['dg'] ?></td>
                        <td class="num"><strong><?= (int) $fila['puntos'] ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
