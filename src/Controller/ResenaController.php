<?php

namespace PlantillaAW\Controller;

use PlantillaAW\Database\Database;
use PlantillaAW\Model\Resena;
use PlantillaAW\Model\Pelicula;
use PlantillaAW\Seguridad\Seguridad;
use PlantillaAW\View\View;

class ReviewController extends Controller {

    public function __construct() {
        parent::__construct(new Resena(), new View());
    }

    /**
     * Obtiene el ID del usuario autenticado a partir de su login en sesión.
     */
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
     * CU-05: Registrar película vista (Log) y escribir reseña.
     */
    public function store($datos = null) {
        Seguridad::segura(RUTA_APP . '/index.php?controller=AuthController&action=loginForm', 'user', 'registrado', 'admin');

        $datos = $datos ?? $_POST;
        $peliculaId = (int)($datos['movie_id'] ?? $datos['pelicula_id'] ?? 0);
        $puntuacion = $datos['rating'] ?? $datos['puntuacion'] ?? '';
        $fechaVista = trim((string)($datos['watched_date'] ?? $datos['fecha_vista'] ?? ''));
        if ($fechaVista === '') {
            $fechaVista = date('Y-m-d');
        }
        $comentario = trim((string)($datos['review_text'] ?? $datos['comentario'] ?? ''));
        $spoiler = (!empty($datos['has_spoilers']) || !empty($datos['spoiler'])) ? 1 : 0;

        $urlFicha = RUTA_APP . '/index.php?controller=MovieController&action=show&id=' . $peliculaId;

        if ($peliculaId <= 0) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $userId = $this->getUsuarioActualId();
        if ($userId <= 0) {
            $this->redirect(RUTA_APP . '/index.php?controller=AuthController&action=loginForm');
        }

        $payload = [
            'user_id'     => $userId,
            'pelicula_id' => $peliculaId,
            'puntuacion'  => $puntuacion,
            'fecha_vista' => $fechaVista,
            'comentario'  => $comentario,
            'spoiler'     => $spoiler
        ];

        $errores = $this->model->validar($payload);
        if (!empty($errores)) {
            $primerError = reset($errores);
            $this->redirect($urlFicha . '&error=' . urlencode($primerError));
        }

        // Evitar error de clave UNIQUE si el usuario ya reseñó esta película
        $existente = $this->model->getByUserAndPelicula($userId, $peliculaId);
        $datosLimpios = $this->model->sanearDatos($payload);

        if ($existente) {
            $this->model->updateById((int)$existente['id'], $datosLimpios);
            $this->redirect($urlFicha . '&msg=' . urlencode('Tu reseña anterior se ha actualizado.'));
        }

        $this->model->insert($datosLimpios);
        $this->redirect($urlFicha . '&msg=' . urlencode('Reseña registrada en tu diario.'));
    }

    /**
     * CU-06: Mostrar formulario de edición de reseña propia.
     */
    public function edit($id = null) {
        Seguridad::segura(RUTA_APP . '/index.php?controller=AuthController&action=loginForm', 'user', 'registrado', 'admin');

        $idResena = (int)($id ?? $_GET['id'] ?? 0);
        $resena = $this->model->getById($idResena);
        if (!$resena) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $userId = $this->getUsuarioActualId();
        if ((int)$resena['user_id'] !== $userId) {
            $this->redirect(RUTA_APP . '/index.php?controller=MovieController&action=show&id=' . (int)$resena['pelicula_id']);
        }

        $peliculaModel = new Pelicula();
        $pelicula = $peliculaModel->getById((int)$resena['pelicula_id']);
        $error = '';

        ob_start();
        include dirname(__DIR__, 2) . '/templates/reviews/edit.php';
        $contenidoVista = ob_get_clean();

        View::render($contenidoVista, [
            'titulo' => 'Editar Reseña - CineLog'
        ]);
    }

    /**
     * CU-06: Guardar cambios de una reseña propia.
     */
    public function update($id = null, $datos = null) {
        Seguridad::segura(RUTA_APP . '/index.php?controller=AuthController&action=loginForm', 'user', 'registrado', 'admin');

        $idResena = (int)($id ?? $_GET['id'] ?? 0);
        $datos = $datos ?? $_POST;

        $resena = $this->model->getById($idResena);
        if (!$resena) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $userId = $this->getUsuarioActualId();
        $urlFicha = RUTA_APP . '/index.php?controller=MovieController&action=show&id=' . (int)$resena['pelicula_id'];

        if ((int)$resena['user_id'] !== $userId) {
            $this->redirect($urlFicha);
        }

        $puntuacion = $datos['rating'] ?? $datos['puntuacion'] ?? $resena['puntuacion'];
        $fechaVista = trim((string)($datos['watched_date'] ?? $datos['fecha_vista'] ?? $resena['fecha_vista']));
        if ($fechaVista === '') {
            $fechaVista = $resena['fecha_vista'] ?: date('Y-m-d');
        }
        $comentario = trim((string)($datos['review_text'] ?? $datos['comentario'] ?? ''));
        $spoiler = (!empty($datos['has_spoilers']) || !empty($datos['spoiler'])) ? 1 : 0;

        $payload = [
            'puntuacion'  => $puntuacion,
            'fecha_vista' => $fechaVista,
            'comentario'  => $comentario,
            'spoiler'     => $spoiler
        ];

        $errores = $this->model->validar($payload);
        if (!empty($errores)) {
            $this->redirect(RUTA_APP . '/index.php?controller=ReviewController&action=edit&id=' . $idResena);
        }

        $datosLimpios = $this->model->sanearDatos($payload);
        $this->model->updateById($idResena, $datosLimpios);

        $this->redirect($urlFicha . '&msg=' . urlencode('Reseña actualizada.'));
    }

    /**
     * CU-06 / CU-10: Eliminar reseña propia (autor) o por moderación (admin).
     */
    public function destroy($id = null) {
        Seguridad::segura(RUTA_APP . '/index.php?controller=AuthController&action=loginForm', 'user', 'registrado', 'admin');

        $idResena = (int)($id ?? $_GET['id'] ?? 0);
        $resena = $this->model->getById($idResena);
        if (!$resena) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $userId = $this->getUsuarioActualId();
        $esAutor = ((int)$resena['user_id'] === $userId);
        $esAdmin = (Seguridad::getRol() === 'admin');

        $peliculaId = (int)$resena['pelicula_id'];
        $urlFicha = RUTA_APP . '/index.php?controller=MovieController&action=show&id=' . $peliculaId;

        if (!$esAutor && !$esAdmin) {
            $this->redirect($urlFicha);
        }

        $this->model->deleteById($idResena);

        $this->redirect($urlFicha . '&msg=' . urlencode('Reseña eliminada.'));
    }
}