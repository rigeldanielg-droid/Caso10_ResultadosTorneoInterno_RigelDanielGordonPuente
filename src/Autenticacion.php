<?php
declare(strict_types=1);

namespace TorneoInterno;

use PDO;

/**
 * Gestion de sesiones, inicio de sesion, CSRF y control de permisos por rol (RNF1).
 * Estudiante: Rigel | DNI: 73326278
 */
final class Autenticacion
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function iniciarSesion(string $usuario, string $clave): bool
    {
        $usuario = trim($usuario);
        if ($usuario === '' || $clave === '') {
            return false;
        }

        $stmt = $this->pdo->prepare(
            'SELECT id, nombre, usuario, clave_hash, rol
             FROM usuarios
             WHERE usuario = :usuario
             LIMIT 1'
        );
        $stmt->execute([':usuario' => $usuario]);
        $fila = $stmt->fetch();

        if (!$fila || !password_verify($clave, (string) $fila['clave_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id'      => (int) $fila['id'],
            'nombre'  => (string) $fila['nombre'],
            'usuario' => (string) $fila['usuario'],
            'rol'     => (string) $fila['rol'],
        ];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        return true;
    }

    public function cerrarSesion(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }
        session_destroy();
    }

    /**
     * @return array{id: int, nombre: string, usuario: string, rol: string}|null
     */
    public function usuarioActual(): ?array
    {
        if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
            return null;
        }

        return $_SESSION['usuario'];
    }

    public function estaAutenticado(): bool
    {
        return $this->usuarioActual() !== null;
    }

    public function esArbitro(): bool
    {
        $u = $this->usuarioActual();
        return $u !== null && $u['rol'] === 'arbitro';
    }

    public function obtenerTokenCsrf(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public function verificarTokenCsrf(?string $token): bool
    {
        $actual = $_SESSION['csrf_token'] ?? '';
        return is_string($token) && is_string($actual) && $actual !== '' && hash_equals($actual, $token);
    }
}
