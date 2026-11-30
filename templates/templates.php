<?php
use PlantillaAW\Seguridad\Seguridad;

$base = defined('RUTA_APP') ? RUTA_APP : '';

$titulo = "CineLog - Catálogo y Reseñas de Cine";
$rutaScript = $base . "/js/script.js";
$cabecera = "CineLog";

$menu = "<li><a href='{$base}/index.php'>Catálogo</a></li>";

if (!Seguridad::estaAutenticado()) {
    $menu .= "<li class='nav-right'><a href='{$base}/index.php?controller=AuthController&action=loginForm'>Iniciar Sesión</a></li>";
    $menu .= "<li class='nav-right'><a href='{$base}/index.php?controller=AuthController&action=registerForm'>Crear Cuenta</a></li>";
} else {
    $loginUsuario = htmlspecialchars(Seguridad::getLogin());
    $rolUsuario = htmlspecialchars(Seguridad::getRol());
    $avatar = htmlspecialchars(!empty($_SESSION['foto_perfil']) ? $_SESSION['foto_perfil'] : 'genericUser.png');

    $menu .= "<li><a href='{$base}/index.php?controller=WatchlistController&action=index'>Mi Watchlist</a></li>";

    if (Seguridad::getRol() === 'admin') {
        $menu .= "<li><a href='{$base}/index.php?controller=PeliculaController&action=adminIndex'>Películas</a></li>";
        $menu .= "<li><a href='{$base}/index.php?controller=ResenaController&action=adminIndex'>Reseñas</a></li>";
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