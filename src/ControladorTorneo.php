<?php
declare(strict_types=1);

namespace TorneoInterno;

/**
 * Controlador web principal para todas las rutas del Caso 10.
 * Estudiante: Rigel | DNI: 73326278
 */
final class ControladorTorneo
{
    private Autenticacion $auth;
    private RepositorioPartidos $repositorio;
    private ServicioTorneo $servicio;
    /** @var array<string, mixed> */
    private array $appConfig;
    private string $rutaVistas;

    /**
     * @param array<string, mixed> $appConfig
     */
    public function __construct(
        Autenticacion $auth,
        RepositorioPartidos $repositorio,
        ServicioTorneo $servicio,
        array $appConfig,
        string $rutaVistas
    ) {
        $this->auth        = $auth;
        $this->repositorio = $repositorio;
        $this->servicio    = $servicio;
        $this->appConfig   = $appConfig;
        $this->rutaVistas  = rtrim($rutaVistas, '/');
    }

    public function despachar(): void
    {
        $accion = (string) ($_GET['accion'] ?? 'inicio');
        $metodo = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

        if ($accion === 'login') {
            if ($metodo === 'POST') {
                $this->procesarLogin();
                return;
            }
            $this->mostrarLogin();
            return;
        }

        if ($accion === 'logout') {
            $this->auth->cerrarSesion();
            $this->redirigir('index.php?accion=login', 'exito', 'Sesión cerrada correctamente.');
            return;
        }

        if (!$this->auth->estaAutenticado()) {
            $this->redirigir('index.php?accion=login', 'aviso', 'Inicia sesión para continuar.');
            return;
        }

        $usuario = $this->auth->usuarioActual();
        if ($usuario === null) {
            $this->redirigir('index.php?accion=login');
            return;
        }

        if ($accion === 'inicio') {
            $accion = $usuario['rol'] === 'arbitro' ? 'pendientes' : 'tabla';
        }

        switch ($accion) {
            case 'pendientes':
                $this->mostrarPendientesArbitro($usuario);
                break;

            case 'registrar':
                $this->mostrarFormularioMarcador($usuario);
                break;

            case 'guardar_marcador':
                if ($metodo !== 'POST') {
                    $this->redirigir('index.php?accion=pendientes', 'error', 'Método HTTP no permitido.');
                    return;
                }
                $this->procesarRegistroMarcador($usuario);
                break;

            case 'detalle':
                $this->mostrarDetallePartido($usuario);
                break;

            case 'partidos':
                $this->mostrarListaPartidos($usuario);
                break;

            case 'tabla':
                $this->mostrarTablaPosiciones($usuario);
                break;

            default:
                http_response_code(404);
                $this->redirigir('index.php?accion=inicio', 'error', 'La sección solicitada no existe.');
                break;
        }
    }

    private function mostrarLogin(?string $error = null): void
    {
        if ($this->auth->estaAutenticado()) {
            $this->redirigir('index.php?accion=inicio');
            return;
        }

        $this->renderizar('login', [
            'titulo'     => 'Iniciar sesión',
            'errorLogin' => $error,
            'csrfToken'  => $this->auth->obtenerTokenCsrf(),
        ]);
    }

    private function procesarLogin(): void
    {
        $token = $_POST['csrf_token'] ?? null;
        if (!$this->auth->verificarTokenCsrf(is_string($token) ? $token : null)) {
            $this->mostrarLogin('Token de seguridad inválido. Intenta nuevamente.');
            return;
        }

        $usuario = (string) ($_POST['usuario'] ?? '');
        $clave   = (string) ($_POST['clave'] ?? '');

        if (!$this->auth->iniciarSesion($usuario, $clave)) {
            $this->mostrarLogin('Usuario o contraseña incorrectos.');
            return;
        }

        $this->redirigir('index.php?accion=inicio', 'exito', 'Bienvenido al sistema del torneo interno.');
    }

    /**
     * RF1: Partidos pendientes asignados al arbitro.
     *
     * @param array{id: int, nombre: string, usuario: string, rol: string} $usuario
     */
    private function mostrarPendientesArbitro(array $usuario): void
    {
        if ($usuario['rol'] !== 'arbitro') {
            $this->redirigir(
                'index.php?accion=tabla',
                'error',
                'Solo los árbitros tienen partidos pendientes asignados.'
            );
            return;
        }

        $pendientes = $this->repositorio->listarPendientesPorArbitro($usuario['id']);
        $todos = $this->repositorio->listarTodos();
        $finalizadosArbitro = array_values(array_filter(
            $todos,
            static fn(array $p): bool => (int) $p['arbitro_id'] === $usuario['id'] && $p['estado'] === 'Finalizado'
        ));

        $this->renderizar('partidos_pendientes', [
            'titulo'             => 'Mis partidos pendientes (RF1)',
            'pendientes'         => $pendientes,
            'finalizadosArbitro' => $finalizadosArbitro,
        ]);
    }

    /**
     * RF2: Formulario para registrar el marcador de un partido asignado.
     *
     * @param array{id: int, nombre: string, usuario: string, rol: string} $usuario
     */
    private function mostrarFormularioMarcador(array $usuario): void
    {
        if ($usuario['rol'] !== 'arbitro') {
            http_response_code(403);
            $this->redirigir(
                'index.php?accion=tabla',
                'error',
                'Acceso denegado: el rol Delegado solo puede consultar resultados y puntos.'
            );
            return;
        }

        $partidoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$partidoId || $partidoId <= 0) {
            $this->redirigir('index.php?accion=pendientes', 'error', 'Identificador de partido inválido.');
            return;
        }

        $partido = $this->repositorio->buscarPorId($partidoId);
        if ($partido === null) {
            $this->redirigir('index.php?accion=pendientes', 'error', 'El partido solicitado no existe.');
            return;
        }

        if ((int) $partido['arbitro_id'] !== $usuario['id']) {
            http_response_code(403);
            $this->redirigir(
                'index.php?accion=pendientes',
                'error',
                'No puedes registrar el marcador de un partido asignado a otro árbitro.'
            );
            return;
        }

        $this->renderizar('registrar_marcador', [
            'titulo'    => 'Registrar marcador - ' . $partido['codigo'],
            'partido'   => $partido,
            'csrfToken' => $this->auth->obtenerTokenCsrf(),
            'errores'   => $this->consumirErroresFormulario(),
            'previos'   => $this->consumirPreviosFormulario(),
        ]);
    }

    /**
     * RF2 + RNF1 + RNF2: Procesa el registro del marcador en el servidor.
     *
     * @param array{id: int, nombre: string, usuario: string, rol: string} $usuario
     */
    private function procesarRegistroMarcador(array $usuario): void
    {
        $partidoId = filter_input(INPUT_POST, 'partido_id', FILTER_VALIDATE_INT);
        if (!$partidoId || $partidoId <= 0) {
            $this->redirigir('index.php?accion=pendientes', 'error', 'Partido inválido.');
            return;
        }

        $token = $_POST['csrf_token'] ?? null;
        if (!$this->auth->verificarTokenCsrf(is_string($token) ? $token : null)) {
            $this->redirigir(
                'index.php?accion=registrar&id=' . $partidoId,
                'error',
                'Token de seguridad inválido. Recarga el formulario e intenta de nuevo.'
            );
            return;
        }

        $rawLocal     = $_POST['goles_local'] ?? '';
        $rawVisitante = $_POST['goles_visitante'] ?? '';

        $resultado = $this->servicio->registrarMarcador($usuario, $partidoId, $rawLocal, $rawVisitante);

        if (!$resultado['ok']) {
            $_SESSION['form_errores'] = $resultado['errores'];
            $_SESSION['form_previos'] = [
                'goles_local'     => is_string($rawLocal) ? $rawLocal : '',
                'goles_visitante' => is_string($rawVisitante) ? $rawVisitante : '',
            ];
            $this->redirigir(
                'index.php?accion=registrar&id=' . $partidoId,
                'error',
                $resultado['mensaje']
            );
            return;
        }

        $this->redirigir(
            'index.php?accion=detalle&id=' . $partidoId,
            'exito',
            $resultado['mensaje']
        );
    }

    /**
     * RF3: Detalle del partido con los puntos otorgados a cada equipo.
     *
     * @param array{id: int, nombre: string, usuario: string, rol: string} $usuario
     */
    private function mostrarDetallePartido(array $usuario): void
    {
        $partidoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$partidoId || $partidoId <= 0) {
            $this->redirigir('index.php?accion=partidos', 'error', 'Identificador de partido inválido.');
            return;
        }

        $partido = $this->repositorio->buscarPorId($partidoId);
        if ($partido === null) {
            $this->redirigir('index.php?accion=partidos', 'error', 'No se encontró el partido solicitado.');
            return;
        }

        $puntos = ServicioTorneo::calcularPuntosPartido($partido);

        $this->renderizar('detalle_partido', [
            'titulo'    => 'Detalle del partido ' . $partido['codigo'] . ' (RF3)',
            'partido'   => $partido,
            'puntos'    => $puntos,
            'esSuJuego' => $usuario['rol'] === 'arbitro' && (int) $partido['arbitro_id'] === $usuario['id'],
        ]);
    }

    /**
     * Listado general de partidos (consulta de resultados).
     *
     * @param array{id: int, nombre: string, usuario: string, rol: string} $usuario
     */
    private function mostrarListaPartidos(array $usuario): void
    {
        $partidos = $this->repositorio->listarTodos();
        foreach ($partidos as &$p) {
            $p['puntos_info'] = ServicioTorneo::calcularPuntosPartido($p);
        }
        unset($p);

        $this->renderizar('lista_partidos', [
            'titulo'   => 'Todos los partidos',
            'partidos' => $partidos,
        ]);
    }

    /**
     * RF4: Tabla de posiciones con el total de puntos por equipo a partir de partidos finalizados.
     *
     * @param array{id: int, nombre: string, usuario: string, rol: string} $usuario
     */
    private function mostrarTablaPosiciones(array $usuario): void
    {
        $tabla = $this->repositorio->obtenerTablaPosiciones();

        $this->renderizar('tabla_posiciones', [
            'titulo' => 'Tabla de posiciones (RF4)',
            'tabla'  => $tabla,
        ]);
    }

    /**
     * @param array<string, mixed> $datos
     */
    private function renderizar(string $vista, array $datos = []): void
    {
        $datos['usuarioActual'] = $this->auth->usuarioActual();
        $datos['appConfig']     = $this->appConfig;
        $datos['flash']         = $this->consumirFlash();
        $datos['accionActual']  = (string) ($_GET['accion'] ?? 'inicio');
        $datos['vistaArchivo']  = $this->rutaVistas . '/' . $vista . '.php';

        extract($datos, EXTR_SKIP);
        require $this->rutaVistas . '/layout.php';
    }

    private function redirigir(string $url, ?string $tipoFlash = null, ?string $mensajeFlash = null): void
    {
        if ($tipoFlash !== null && $mensajeFlash !== null) {
            $_SESSION['flash'] = [
                'tipo'    => $tipoFlash,
                'mensaje' => $mensajeFlash,
            ];
        }
        header('Location: ' . $url);
        exit;
    }

    /**
     * @return array{tipo: string, mensaje: string}|null
     */
    private function consumirFlash(): ?array
    {
        if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    /**
     * @return list<string>
     */
    private function consumirErroresFormulario(): array
    {
        $errores = $_SESSION['form_errores'] ?? [];
        unset($_SESSION['form_errores']);
        return is_array($errores) ? $errores : [];
    }

    /**
     * @return array{goles_local: string, goles_visitante: string}
     */
    private function consumirPreviosFormulario(): array
    {
        $previos = $_SESSION['form_previos'] ?? ['goles_local' => '', 'goles_visitante' => ''];
        unset($_SESSION['form_previos']);
        return [
            'goles_local'     => (string) ($previos['goles_local'] ?? ''),
            'goles_visitante' => (string) ($previos['goles_visitante'] ?? ''),
        ];
    }
}
