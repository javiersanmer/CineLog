<?php

namespace PlantillaAW\Controller;

use PlantillaAW\Model\User;
use PlantillaAW\Model\Watchlist;
use PlantillaAW\Seguridad\Seguridad;
use PlantillaAW\View\View;

class WatchlistController extends Controller {

    public function __construct() {
        parent::__construct(new Watchlist(), new View());
    }

    private function getUsuarioActualId(): int {
        if (!empty($_SESSION['id'])) {
            return intval($_SESSION['id']);
        }

        $login = Seguridad::getLogin();
        if ($login === '') {
            return 0;
        }

        $userModel = new User();
        $usuario = $userModel->getByLogin($login);
        if (!empty($usuario['id'])) {
            $_SESSION['id'] = intval($usuario['id']);
            return intval($usuario['id']);
        }

        return 0;
    }

    /**
     * CU-07: Muestra el listado de películas pendientes (Watchlist) del usuario autenticado.
     */
    public function index() {
        $urlLogin = RUTA_APP . '/index.php?controller=AuthController&action=loginForm';
        Seguridad::segura($urlLogin, 'user', 'registrado', 'admin');

        $userId = $this->getUsuarioActualId();
        if ($userId <= 0) {
            $this->redirect($urlLogin);
        }

        $peliculas = $this->model->getByUserId($userId);

        View::render('watchlist/index', [
            'titulo'    => 'Mi Watchlist - CineLog',
            'peliculas' => $peliculas,
            'mensaje'   => $_GET['msg'] ?? ''
        ]);
    }

    /**
     * CU-07: Añade o elimina una película de la Watchlist del usuario con un solo clic.
     */
    public function toggle($datos = null) {
        $urlLogin = RUTA_APP . '/index.php?controller=AuthController&action=loginForm';
        Seguridad::segura($urlLogin, 'user', 'registrado', 'admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(RUTA_APP . '/index.php?controller=WatchlistController&action=index');
        }

        $datos = $datos ?? $_POST;
        $peliculaId = intval($datos['pelicula_id'] ?? $datos['movie_id'] ?? $_GET['pelicula_id'] ?? 0);
        if ($peliculaId <= 0) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $userId = $this->getUsuarioActualId();
        if ($userId <= 0) {
            $this->redirect($urlLogin);
        }

        if ($this->model->estaEnWatchlist($userId, $peliculaId)) {
            $this->model->eliminar($userId, $peliculaId);
            $msg = 'Película eliminada de tu Watchlist.';
        } else {
            $this->model->agregar($userId, $peliculaId);
            $msg = 'Película añadida a tu Watchlist.';
        }

        $origen = strval($datos['origen'] ?? '');
        if ($origen === 'watchlist') {
            $destino = RUTA_APP . '/index.php?controller=WatchlistController&action=index&msg=' . urlencode($msg);
        } else if ($origen === 'ficha') {
            $destino = RUTA_APP . '/index.php?controller=PeliculaController&action=show&id=' . $peliculaId . '&msg=' . urlencode($msg);
        } else {
            $destino = RUTA_APP . '/index.php?msg=' . urlencode($msg);
        }
        $this->redirect($destino);
    }
}
