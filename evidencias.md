# Evidencias de pruebas · Caso 10 (Resultados de un torneo interno)

- **Estudiante:** Rigel
- **DNI:** 73326278
- **Curso:** Taller de Programación Web — IESTP Benjamín Franklin
- **Docente:** Ing. Fernando Leandro Flores Coayla
- **Enlace al repositorio Git:** `[Pegar aquí la URL de tu repositorio GitHub/GitLab]`

---

## Prueba 1 · Prueba válida (RF1, RF2, RF3, RF4)

- **Requerimientos verificados:** RF1, RF2, RF3, RF4, RNF1
- **Cuenta utilizada:** `pedro` (Rol: Árbitro)
- **Estado inicial en BD (`sql/datos.sql`):**
  - Partido `PT-21`: **Halcones** (local) vs. **Cóndores** (visitante).
  - Estado: `Pendiente`, `goles_local = NULL`, `goles_visitante = NULL`, `arbitro_id = 1` (Pedro).
- **Pasos ejecutados en el navegador:**
  1. Iniciar sesión en `http://localhost:8000` con `pedro` / `arbitro123`.
  2. En **Mis partidos pendientes (RF1)**, ubicar `PT-21` (Halcones vs. Cóndores) y hacer clic en **Registrar marcador**.
  3. Ingresar `2` en goles de **Halcones** y `1` en goles de **Cóndores**, y presionar **Guardar marcador final**.
  4. Revisar la pantalla de **Detalle del partido PT-21 (RF3)** y luego abrir **Tabla de posiciones (RF4)**.
- **Resultado esperado:**
  - El partido `PT-21` cambia a estado `Finalizado` con marcador `2–1`.
  - El detalle muestra **3 puntos** para Halcones y **0 puntos** para Cóndores.
  - La tabla de posiciones suma 3 puntos a Halcones y 0 a Cóndores.
- **Resultado real:**
  - `[Confirmar al ejecutar en tu navegador: ej. Coincide con lo esperado — PT-21 quedó Finalizado 2–1, detalle mostró 3 pts Halcones / 0 pts Cóndores.]`
- **Estado posterior en BD:**
  ```sql
  SELECT codigo, goles_local, goles_visitante, estado, registrado_en
  FROM partidos WHERE codigo = 'PT-21';
  -- Esperado: PT-21 | 2 | 1 | Finalizado | <fecha_hora>
  ```
- **Commit asociado:** `[Pegar hash corto del commit tras hacer git commit, ej. a1b2c3d]`
- **Captura o salida:** `[Adjuntar captura de pantalla del detalle de PT-21 con 2–1 y 3 pts / 0 pts]`
- **Dónde se valida la regla:**
  - Validación de enteros mayores o iguales a cero: `src/ValidadorMarcador.php` (`validarGoles()` y `parsearEnteroNoNegativo()`).
  - Validación de rol y permiso del árbitro asignado: `src/ServicioTorneo.php` (`registrarMarcador()`) y `src/RepositorioPartidos.php` (`registrarMarcadorAtomico()`).
  - Cálculo de puntos (3 ganador, 0 perdedor, 1 empate): `src/ServicioTorneo.php` (`calcularPuntosPartido()`) para RF3 y `src/RepositorioPartidos.php` (`obtenerTablaPosiciones()`) para RF4.

---

## Prueba 2 · Prueba de rechazo (RF2, RNF1, RNF2)

- **Requerimientos verificados:** RF2, RNF1, RNF2
- **Cuenta utilizada:** `pedro` (Rol: Árbitro)
- **Estado inicial en BD (posterior a Prueba 1):**
  - Partido `PT-21`: estado `Finalizado`, `goles_local = 2`, `goles_visitante = 1`.
- **Pasos ejecutados en el navegador:**
  1. Desde el detalle de `PT-21` (o accediendo directamente a `index.php?accion=registrar&id=1`), abrir el formulario de registro del partido `PT-21`.
  2. Ingresar `0` para **Halcones** y `0` para **Cóndores**, y presionar **Guardar marcador final**.
  3. Observar el mensaje de rechazo en pantalla y volver a consultar el **Detalle del partido PT-21 (RF3)** y la base de datos.
- **Resultado esperado:**
  - La web muestra el error indicando que el partido `PT-21` ya está finalizado con marcador `2–1` y no permite registrar el resultado nuevamente.
  - La base de datos conserva `goles_local = 2`, `goles_visitante = 1` y `estado = 'Finalizado'`.
  - El detalle mantiene **3 puntos** para Halcones y **0 puntos** para Cóndores.
- **Resultado real:**
  - `[Confirmar al ejecutar en tu navegador: ej. Coincide con lo esperado — el sistema rechazó 0–0 y conservó 2–1 y 3/0 puntos.]`
- **Estado posterior en BD:**
  ```sql
  SELECT codigo, goles_local, goles_visitante, estado
  FROM partidos WHERE codigo = 'PT-21';
  -- Esperado: PT-21 | 2 | 1 | Finalizado (sin cambios respecto a la Prueba 1)
  ```
- **Commit asociado:** `[Pegar hash corto del commit tras hacer git commit]`
- **Captura o salida:** `[Adjuntar captura de la alerta de rechazo y del detalle conservando 2–1]`
- **Dónde se valida la regla:**
  - En `src/RepositorioPartidos.php::registrarMarcadorAtomico()` se inicia una transacción PDO, se bloquea el registro con `SELECT ... FOR UPDATE`, se verifica `$partido['estado'] !== 'Pendiente'` haciendo `rollBack()` inmediato y devolviendo `YA_FINALIZADO`, y adicionalmente el `UPDATE` exige `WHERE id = :id AND arbitro_id = :arbitro_id AND estado = 'Pendiente'`.

---

## Prueba 3 · Consulta como Delegado y control de permisos (RF3, RF4, RNF1)

- **Requerimientos verificados:** RF3, RF4, RNF1
- **Cuenta utilizada:** `delegado` (Rol: Delegado)
- **Pasos ejecutados en el navegador:**
  1. Cerrar sesión de Pedro e iniciar sesión con `delegado` / `delegado123`.
  2. Consultar la **Tabla de posiciones (RF4)** y abrir el **Detalle de PT-21 (RF3)**.
  3. Intentar acceder directamente a `index.php?accion=registrar&id=2`.
- **Resultado esperado:**
  - El delegado visualiza correctamente la tabla de posiciones actualizada y el detalle de `PT-21` (Halcones 3 pts, Cóndores 0 pts).
  - Al intentar entrar al formulario de registro, PHP deniega el acceso (HTTP 403 / redirección con alerta de permiso denegado).
- **Resultado real:**
  - `[Confirmar al ejecutar en tu navegador]`
- **Commit asociado:** `[Pegar hash corto del commit]`
- **Dónde se valida la regla:**
  - En `src/ControladorTorneo.php` (`mostrarFormularioMarcador()`) y en `src/ServicioTorneo.php` (`registrarMarcador()`), donde se exige `$usuario['rol'] === 'arbitro'`.

---

## Uso de Inteligencia Artificial (transparencia)

- **Sugerencia comprobada:** Se propuso validar el estado `Pendiente` únicamente mediante una consulta `SELECT` previa al `UPDATE` en PHP.
- **Ajuste realizado:** Al revisar el requisito **RNF2** (conservar el estado previo ante rechazos y evitar sobrescrituras por doble envío o dos pestañas abiertas), se envolvió la operación en una transacción PDO con bloqueo de fila (`SELECT ... FOR UPDATE`) y condición defensiva en el `UPDATE` (`WHERE id = :id AND arbitro_id = :arbitro_id AND estado = 'Pendiente'`), comprobando `rowCount() === 1` antes del `commit()`.
