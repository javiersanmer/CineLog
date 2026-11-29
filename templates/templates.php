<?php
use PlantillaAW\Seguridad\Seguridad;

$base = defined('RUTA_APP') ? RUTA_APP : '';

$titulo = "CineLog - Diario Social de Cine";
$rutaScript = $base . "/js/script.js";
$cabecera = "CineLog";

$menu = "<li><a href='{$base}/index.php'>Catálogo</a></li>";

if (!Seguridad::estaAutenticado()) {
    // Invitado (Visitante)
    $menu .= "<li class='nav-right'><a href='{$base}/index.php?controller=AuthController&action=loginForm'>Iniciar Sesión</a></li>";
    $menu .= "<li class='nav-right'><a href='{$base}/index.php?controller=AuthController&action=registerForm'>Crear Cuenta</a></li>";
} else {
    // Usuario autenticado (Cinéfilo o Admin)
    $loginUsuario = htmlspecialchars(Seguridad::getLogin());
    $rolUsuario = Seguridad::getRol();
    $avatar = htmlspecialchars($_SESSION['avatar'] ?? 'genericUser.png');

    $menu .= "<li><a href='{$base}/index.php?controller=WatchlistController&action=index'>Mi Watchlist</a></li>";
    $menu .= "<li><a href='{$base}/index.php?controller=UserController&action=publicProfile&login={$loginUsuario}'>Mi Diario</a></li>";

    if ($rolUsuario === 'admin') {
        $menu .= "<li><a href='{$base}/index.php?controller=MovieController&action=create'>+ Nueva Película</a></li>";
        $menu .= "<li><a href='{$base}/index.php?controller=UserController&action=index'>Usuarios</a></li>";
    }

    $menu .= "<li class='user'>
                <a href='{$base}/index.php?controller=UserController&action=profile'>
                    <img src='{$base}/media/img/{$avatar}' alt='Avatar'> {$loginUsuario} ({$rolUsuario})
                </a>
              </li>";
    $menu .= "<li class='user'><a href='{$base}/index.php?controller=AuthController&action=logout'>Salir</a></li>";
}

$pie = "CineLog - DWES";
?>