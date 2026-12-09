# Caso 10 · Resultados de un torneo interno

- **Institución:** IESTP Benjamín Franklin — Taller de Programación Web
- **Docente:** Ing. Fernando Leandro Flores Coayla
- **Estudiante:** Rigel
- **DNI:** 73326278
- **Tecnologías:** PHP 8+ (PDO) · MySQL 8 / MariaDB

## Descripción
Aplicación web para gestionar los resultados de un torneo interno:
- **Árbitro:** visualiza sus partidos pendientes (RF1), registra el marcador final una sola vez con goles enteros mayores o iguales a cero (RF2) y consulta los puntos otorgados (RF3).
- **Delegado:** consulta los partidos, el detalle con los puntos otorgados (RF3) y la tabla acumulada de puntos por equipo a partir de los partidos finalizados (RF4).

## Estructura del proyecto
```
Rigel_Caso10/
├── composer.json
├── composer.lock
├── config/
│   └── ejemplo.php
├── public/
│   ├── index.php
│   └── estilos.css
├── sql/
│   ├── esquema.sql
│   └── datos.sql
├── src/
│   ├── Autenticacion.php
│   ├── BaseDatos.php
│   ├── ControladorTorneo.php
│   ├── RepositorioPartidos.php
│   ├── ServicioTorneo.php
│   └── ValidadorMarcador.php
├── vistas/
│   ├── layout.php
│   ├── login.php
│   ├── partidos_pendientes.php
│   ├── registrar_marcador.php
│   ├── detalle_partido.php
│   ├── lista_partidos.php
│   └── tabla_posiciones.php
├── LEEME.md
└── evidencias.md
```

## Instalación paso a paso (RNF3)

1. **Crear la base de datos e importar esquema y datos ficticios:**
   ```bash
   mysql -u root -p < sql/esquema.sql
   mysql -u root -p < sql/datos.sql
   ```
   *(También puedes importarlos desde phpMyAdmin ejecutando primero `sql/esquema.sql` y luego `sql/datos.sql`.)*

2. **Configurar la conexión a MySQL:**
   Copia `config/ejemplo.php` a `config/local.php` y ajusta `host`, `port`, `dbname`, `user` y `pass` según tu entorno local (XAMPP, Laragon o MySQL nativo).

3. **Instalar autoloader con Composer (opcional, incluye respaldo PSR-4 nativo):**
   ```bash
   composer install
   ```

4. **Ejecutar el servidor local de PHP:**
   ```bash
   php -S localhost:8000 -t public
   ```
   Luego abre `http://localhost:8000` en el navegador.

## Cuentas de prueba (`sql/datos.sql`)

| Usuario | Contraseña | Rol | Descripción |
| :--- | :--- | :--- | :--- |
| `pedro` | `arbitro123` | Árbitro | Asignado al partido `PT-21` (Halcones vs. Cóndores) y `PT-22` |
| `carlos` | `arbitro123` | Árbitro | Asignado al partido `PT-23` (para validar aislamiento de permisos) |
| `delegado` | `delegado123` | Delegado | Consulta resultados, detalles y tabla de posiciones |

## Regla de negocio y validaciones (RNF1 y RNF2)
- **Validación de enteros >= 0:** `src/ValidadorMarcador.php::validarGoles()` verifica mediante expresión regular `/^\d+$/` y `filter_var(..., FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]])`.
- **Validación de permisos:** `src/ServicioTorneo.php::registrarMarcador()` exige rol `arbitro` y `src/RepositorioPartidos.php::registrarMarcadorAtomico()` verifica que `partidos.arbitro_id === usuario.id`.
- **Registro único e integridad ante rechazo (RNF2):** `src/RepositorioPartidos.php::registrarMarcadorAtomico()` abre una transacción PDO con `SELECT ... FOR UPDATE`, rechaza con `rollBack()` si `estado !== 'Pendiente'`, y ejecuta un `UPDATE` condicionado a `WHERE id = :id AND arbitro_id = :arbitro_id AND estado = 'Pendiente'` con consultas parametrizadas (`PDO::ATTR_EMULATE_PREPARES => false`).
- **Cálculo de puntos (RF3 y RF4):** `src/ServicioTorneo.php::calcularPuntosPartido()` y `src/RepositorioPartidos.php::obtenerTablaPosiciones()` otorgan 3 puntos al ganador, 0 al perdedor y 1 a cada equipo en empate, considerando únicamente partidos `Finalizado`.
