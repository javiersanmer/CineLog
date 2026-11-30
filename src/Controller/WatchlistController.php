<?php

namespace PlantillaAW\Controller;

use PlantillaAW\Model\Watchlist;
use PlantillaAW\Model\User;
use PlantillaAW\Seguridad\Seguridad;
use PlantillaAW\View\View;

class WatchlistController extends Controller {

    public function __construct() {
        parent::__construct(new Watchlist(), new View());
    }

    /**
     * CU-07: Muestra el listado de películas pendientes (Watchlist) del usuario autenticado.
     */
    public function index() {
        Seguridad::segura(RUTA_APP . '/index.php?controller=AuthController&action=loginForm', 'user', 'registrado', 'admin');

        $userModel = new User();
        $usuario = $userModel->getByLogin(Seguridad::getLogin());
        if (!$usuario) {
            $this->redirect(RUTA_APP . '/index.php?controller=AuthController&action=loginForm');
        }

        $peliculas = $this->model->getByUserId((int)$usuario['id']);
        $mensaje = $_GET['msg'] ?? '';

        ob_start();
        include dirname(__DIR__, 2) . '/templates/watchlist/index.php';
        $contenidoVista = ob_get_clean();

        View::render($contenidoVista, [
            'titulo' => 'Mi Watchlist - CineLog'
        ]);
    }

    /**
     * CU-07: Añade o elimina una película de la Watchlist del usuario con un solo clic.
     */
    public function toggle($datos = null) {
        Seguridad::segura(RUTA_APP . '/index.php?controller=AuthController&action=loginForm', 'user', 'registrado', 'admin');

        $datos = $datos ?? $_POST;
        $peliculaId = (int)($datos['pelicula_id'] ?? $datos['movie_id'] ?? $_GET['pelicula_id'] ?? $_GET['movie_id'] ?? 0);
        if ($peliculaId <= 0) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $userModel = new User();
        $usuario = $userModel->getByLogin(Seguridad::getLogin());
        if (!$usuario) {
            $this->redirect(RUTA_APP . '/index.php?controller=AuthController&action=loginForm');
        }

        $userId = (int)$usuario['id'];

        if ($this->model->estaEnWatchlist($userId, $peliculaId)) {
            $this->model->eliminar($userId, $peliculaId);
            $msg = 'Película eliminada de tu Watchlist.';
        } else {
            $this->model->agregar($userId, $peliculaId);
            $msg = 'Película añadida a tu Watchlist.';
        }

        $volver = $_SERVER['HTTP_REFERER'] ?? (RUTA_APP . '/index.php?controller=WatchlistController&action=index');
        $separador = (strpos($volver, '?') !== false) ? '&' : '?';
        $this->redirect($volver . $separador . 'msg=' . urlencode($msg));
    }
}