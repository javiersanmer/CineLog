<?php

namespace PlantillaAW\Controller;

use PlantillaAW\Database\Database;
use PlantillaAW\Model\Watchlist;
use PlantillaAW\Seguridad\Seguridad;
use PlantillaAW\View\View;

class WatchlistController extends Controller {

    public function __construct() {
        parent::__construct(new Watchlist(), new View());
    }

    private function getUsuarioActualId(): int {
        if (!empty($_SESSION['id'])) {
            return (int)$_SESSION['id'];
        }

        $login = Seguridad::getLogin();
        if ($login === '') {
            return 0;
        }

        $con = Database::getCon();
        $loginEscapado = $con->real_escape_string($login);
        $resultado = Database::select('users', 'id', ['login'], [$loginEscapado]);

        if (!empty($resultado[0]['id'])) {
            $_SESSION['id'] = (int)$resultado[0]['id'];
            return (int)$resultado[0]['id'];
        }

        return 0;
    }

    /**
     * CU-07: Muestra el listado de películas pendientes (Watchlist) del usuario autenticado.
     */
    public function index() {
        $urlLogin = RUTA_APP . '/index.php?ruta=login';
        Seguridad::segura($urlLogin, 'user', 'registrado', 'admin');

        $userId = $this->getUsuarioActualId();
        if ($userId <= 0) {
            $this->redirect($urlLogin);
        }

        $peliculas = $this->model->getByUserId($userId);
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
        $urlLogin = RUTA_APP . '/index.php?ruta=login';
        Seguridad::segura($urlLogin, 'user', 'registrado', 'admin');

        $datos = $datos ?? $_POST;
        $peliculaId = (int)($datos['pelicula_id'] ?? $datos['movie_id'] ?? $_GET['pelicula_id'] ?? $_GET['movie_id'] ?? 0);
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

        $volver = $_SERVER['HTTP_REFERER'] ?? (RUTA_APP . '/index.php?ruta=watchlist');
        $separador = (strpos($volver, '?') !== false) ? '&' : '?';
        $this->redirect($volver . $separador . 'msg=' . urlencode($msg));
    }
}