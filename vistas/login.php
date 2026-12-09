<?php
/** @var string|null $errorLogin */
/** @var string $csrfToken */
?>
<section class="tarjeta login-caja">
    <h2>Iniciar sesión</h2>
    <p class="subtitulo">Ingresa como <strong>Árbitro</strong> para registrar marcadores o como <strong>Delegado</strong> para consultar resultados y puntos.</p>

    <?php if (!empty($errorLogin)): ?>
        <div class="alerta alerta-error" role="alert"><?= e($errorLogin) ?></div>
    <?php endif; ?>

    <form method="post" action="index.php?accion=login" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

        <div class="campo">
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" required placeholder="Ej. pedro o delegado">
        </div>

        <div class="campo">
            <label for="clave">Contraseña</label>
            <input type="password" id="clave" name="clave" required placeholder="Ingresa tu contraseña">
        </div>

        <button type="submit" class="btn btn-primario">Ingresar</button>
    </form>

    <hr style="border:none; border-top:1px solid #e2e8f0; margin:1.25rem 0;">
    <div style="font-size:0.86rem; color:#475569;">
        <strong>Cuentas de prueba (datos.sql):</strong>
        <ul style="margin:0.4rem 0 0; padding-left:1.2rem;">
            <li>Árbitro Pedro (asignado a PT-21): <code>pedro</code> / <code>arbitro123</code></li>
            <li>Árbitro Carlos: <code>carlos</code> / <code>arbitro123</code></li>
            <li>Delegado (consulta): <code>delegado</code> / <code>delegado123</code></li>
        </ul>
    </div>
</section>
