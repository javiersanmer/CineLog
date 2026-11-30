<?php

require_once __DIR__ . '/vendor/autoload.php';

// Si la aplicación aún no está instalada, redirigir al instalador
if (!file_exists(__DIR__ . '/config/config.php')) {
    header('Location: install/install.php');
    exit();
}

require_once __DIR__ . '/config/config.php';

use PlantillaAW\Seguridad\Seguridad;
use PlantillaAW\View\View;

// 1. Obtener la ruta desde ?ruta=... (sin depender de .htaccess)
$ruta = isset($_GET['ruta']) ? trim((string)$_GET['ruta'], '/') : '';
$segmentos = ($ruta === '') ? [] : explode('/', $ruta);
$metodoHttp = $_SERVER['REQUEST_METHOD'];

// Helper interno para invocar controlador y método
$despachar = function (string $nombreControlador, string $metodo, array $params = []) {
    $clase = "PlantillaAW\\Controller\\{$nombreControlador}";
    if (!class_exists($clase) || !method_exists($clase, $metodo)) {
        http_response_code(404);
        View::render('404');
        exit();
    }
    $controller = new $clase();
    return call_user_func_array([$controller, $metodo], $params);
};

$urlLogin = RUTA_APP . '/index.php?ruta=login';
$urlInicio = RUTA_APP . '/index.php';

// 2. Tabla de enrutamiento estricta según los Casos de Uso (CU-01 a CU-11)
switch ($ruta) {
    // CU-01: Explorar catálogo y actividad reciente (Portada y filtros GET)
    case '':
    case 'catalogo':
        $despachar('PeliculaController', 'index');
        break;

    // CU-04: Registrarse e iniciar sesión
    case 'login':
        if ($metodoHttp === 'POST') {
            $despachar('AuthController', 'login', [$_POST]);
        } else {
            $despachar('AuthController', 'mostrarLogin');
        }
        break;

    case 'registro':
        if ($metodoHttp === 'POST') {
            $despachar('AuthController', 'registro', [$_POST]);
        } else {
            $despachar('AuthController', 'mostrarRegistro');
        }
        break;

    case 'logout':
        Seguridad::cierraSesion($urlInicio);
        break;

    // CU-05: Registrar película vista (Log) y escribir reseña
    case 'resena/crear':
        Seguridad::segura($urlLogin, 'user', 'admin');
        if ($metodoHttp === 'POST') {
            $despachar('ResenaController', 'store', [$_POST]);
        } else {
            header("Location: $urlInicio");
            exit();
        }
        break;

    // CU-07: Gestionar Watchlist (Películas pendientes)
    case 'watchlist':
        Seguridad::segura($urlLogin, 'user', 'admin');
        $despachar('WatchlistController', 'index');
        break;

    case 'watchlist/toggle':
        Seguridad::segura($urlLogin, 'user', 'admin');
        if ($metodoHttp === 'POST') {
            $despachar('WatchlistController', 'toggle', [$_POST]);
        } else {
            header("Location: $urlInicio");
            exit();
        }
        break;

    // CU-08: Personalizar perfil de usuario
    case 'perfil/editar':
        Seguridad::segura($urlLogin, 'user', 'admin');
        if ($metodoHttp === 'POST') {
            $despachar('UsuarioController', 'updatePerfil', [$_POST, $_FILES]);
        } else {
            $despachar('UsuarioController', 'editPerfil');
        }
        break;

    // CU-09: Gestión del catálogo de películas (CRUD Admin)
    case 'admin/peliculas':
        Seguridad::segura($urlInicio, 'admin');
        $despachar('PeliculaController', 'adminIndex');
        break;

    case 'admin/peliculas/crear':
        Seguridad::segura($urlInicio, 'admin');
        if ($metodoHttp === 'POST') {
            $despachar('PeliculaController', 'store', [$_POST, $_FILES]);
        } else {
            $despachar('PeliculaController', 'create');
        }
        break;

    // CU-10: Moderación de reseñas (Admin)
    case 'admin/resenas':
        Seguridad::segura($urlInicio, 'admin');
        $despachar('ResenaController', 'adminIndex');
        break;

    // CU-11: Gestión de usuarios (Admin)
    case 'admin/usuarios':
        Seguridad::segura($urlInicio, 'admin');
        $despachar('UsuarioController', 'adminIndex');
        break;

    // Rutas dinámicas con parámetros (ID o login)
    default:
        // CU-02: Consultar ficha de película y sus reseñas -> ?ruta=pelicula/{id}
        if (count($segmentos) === 2 && $segmentos[0] === 'pelicula' && ctype_digit($segmentos[1])) {
            $despachar('PeliculaController', 'show', [(int)$segmentos[1]]);
        }
        // CU-03: Consultar perfil público de un usuario -> ?ruta=usuario/{login}
        elseif (count($segmentos) === 2 && $segmentos[0] === 'usuario') {
            $despachar('UsuarioController', 'showPublico', [$segmentos[1]]);
        }
        // CU-06: Editar o eliminar reseña propia -> ?ruta=resena/editar/{id} | ?ruta=resena/eliminar/{id}
        elseif (count($segmentos) === 3 && $segmentos[0] === 'resena' && ctype_digit($segmentos[2])) {
            Seguridad::segura($urlLogin, 'user', 'admin');
            $resenaId = (int)$segmentos[2];

            if ($segmentos[1] === 'editar') {
                if ($metodoHttp === 'POST') {
                    $despachar('ResenaController', 'update', [$resenaId, $_POST]);
                } else {
                    $despachar('ResenaController', 'edit', [$resenaId]);
                }
            } elseif ($segmentos[1] === 'eliminar' && $metodoHttp === 'POST') {
                $despachar('ResenaController', 'destroy', [$resenaId]);
            } else {
                http_response_code(404);
                View::render('404');
            }
        }
        // CU-09: Editar o eliminar película del catálogo (Admin) -> ?ruta=admin/peliculas/editar/{id} | ?ruta=admin/peliculas/eliminar/{id}
        elseif (count($segmentos) === 4 && $segmentos[0] === 'admin' && $segmentos[1] === 'peliculas' && ctype_digit($segmentos[3])) {
            Seguridad::segura($urlInicio, 'admin');
            $peliculaId = (int)$segmentos[3];

            if ($segmentos[2] === 'editar') {
                if ($metodoHttp === 'POST') {
                    $despachar('PeliculaController', 'update', [$peliculaId, $_POST, $_FILES]);
                } else {
                    $despachar('PeliculaController', 'edit', [$peliculaId]);
                }
            } elseif ($segmentos[2] === 'eliminar' && $metodoHttp === 'POST') {
                $despachar('PeliculaController', 'destroy', [$peliculaId]);
            } else {
                http_response_code(404);
                View::render('404');
            }
        }
        // CU-10: Eliminar reseña por moderación (Admin) -> ?ruta=admin/resenas/eliminar/{id}
        elseif (count($segmentos) === 4 && $segmentos[0] === 'admin' && $segmentos[1] === 'resenas' && $segmentos[2] === 'eliminar' && ctype_digit($segmentos[3]) && $metodoHttp === 'POST') {
            Seguridad::segura($urlInicio, 'admin');
            $despachar('ResenaController', 'adminDestroy', [(int)$segmentos[3]]);
        }
        // CU-11: Cambiar rol o suspender usuario (Admin) -> ?ruta=admin/usuarios/rol/{id} | ?ruta=admin/usuarios/estado/{id}
        elseif (count($segmentos) === 4 && $segmentos[0] === 'admin' && $segmentos[1] === 'usuarios' && ctype_digit($segmentos[3]) && $metodoHttp === 'POST') {
            Seguridad::segura($urlInicio, 'admin');
            $usuarioId = (int)$segmentos[3];

            if ($segmentos[2] === 'rol') {
                $despachar('UsuarioController', 'cambiarRol', [$usuarioId, $_POST]);
            } elseif ($segmentos[2] === 'estado') {
                $despachar('UsuarioController', 'cambiarEstado', [$usuarioId]);
            } else {
                http_response_code(404);
                View::render('404');
            }
        }
        // Ruta no encontrada
        else {
            http_response_code(404);
            View::render('404');
        }
        break;
}