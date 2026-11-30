<?php

namespace PlantillaAW\Seguridad;

use PlantillaAW\Database\Database;

class Seguridad {

    public static function iniciarSesion() {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
    }

    public static function autentica($l, $p) {
        self::iniciarSesion();
        $loginLimpio = trim(strval($l));
        $resultadoSelect = Database::select("users", "*", ["login"], [$loginLimpio]);

        if (count($resultadoSelect) !== 1) {
            return false;
        }

        $datosUser = $resultadoSelect[0];

        if (isset($datosUser['active']) && intval($datosUser['active']) !== 1) {
            return false;
        }

        if (!password_verify(strval($p), $datosUser['password'])) {
            return false;
        }

        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
            session_regenerate_id(true);
        }

        $_SESSION['id'] = intval($datosUser['id']);
        $_SESSION['login'] = $datosUser['login'];
        $_SESSION['rol'] = $datosUser['rol'];
        $_SESSION['foto_perfil'] = !empty($datosUser['foto_perfil']) ? $datosUser['foto_perfil'] : 'genericUser.png';

        return true;
    }

    public static function segura($urlNoPermitida, ...$roles) {
        self::iniciarSesion();
        if (!$roles) {
            if (!isset($_SESSION['rol'])) {
                header("Location: " . $urlNoPermitida);
                exit();
            }
        } else {
            $rolActual = $_SESSION['rol'] ?? null;
            if (!in_array($rolActual, $roles, true)) {
                header("Location: " . $urlNoPermitida);
                exit();
            }
        }
    }

    public static function estaAutenticado() {
        self::iniciarSesion();
        return isset($_SESSION['login']);
    }

    public static function getUserId(): int {
        self::iniciarSesion();
        if (!empty($_SESSION['id'])) {
            return intval($_SESSION['id']);
        }
        $login = self::getLogin();
        if ($login === '') {
            return 0;
        }
        $filas = Database::select("users", "id", ["login"], [$login]);
        if (!empty($filas[0]['id'])) {
            $_SESSION['id'] = intval($filas[0]['id']);
            return intval($filas[0]['id']);
        }
        return 0;
    }

    public static function getLogin() {
        self::iniciarSesion();
        return self::estaAutenticado() ? $_SESSION['login'] : "";
    }

    public static function getRol() {
        self::iniciarSesion();
        return self::estaAutenticado() ? $_SESSION['rol'] : "";
    }

    public static function cierraSesion($urlNoPermitida) {
        self::iniciarSesion();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
        header("Location: " . $urlNoPermitida);
        exit();
    }

    public static function codificaPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function csrfToken(): string {
        self::iniciarSesion();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string {
        $token = htmlspecialchars(self::csrfToken(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    public static function verificarCsrf(?string $redirectFallback = null): void {
        self::iniciarSesion();
        $tokenEnviado = strval($_POST['csrf_token'] ?? '');
        $tokenSesion = strval($_SESSION['csrf_token'] ?? '');

        if ($tokenEnviado === '' || $tokenSesion === '' || !hash_equals($tokenSesion, $tokenEnviado)) {
            if ($redirectFallback !== null) {
                $sep = (strpos($redirectFallback, '?') !== false) ? '&' : '?';
                header("Location: " . $redirectFallback . $sep . "error=" . urlencode("Sesión caducada o petición no válida. Inténtalo de nuevo."));
                exit();
            }
            http_response_code(403);
            exit("Error 403: Token CSRF no válido.");
        }
    }
}