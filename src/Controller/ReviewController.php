<?php

namespace PlantillaAW\Controller;

use PlantillaAW\Model\Review;
use PlantillaAW\Model\Movie;
use PlantillaAW\Model\User;
use PlantillaAW\Seguridad\Seguridad;
use PlantillaAW\View\View;

class ReviewController extends Controller {

    public function __construct() {
        parent::__construct(new Review(), new View());
    }

    public function store($datos = null) {
        Seguridad::segura(RUTA_APP . '/index.php?controller=AuthController&action=loginForm', 'registrado', 'admin');

        $datos = $datos ?? $_POST;
        $movieId = (int)($datos['movie_id'] ?? 0);
        $rating = (float)($datos['rating'] ?? 0);
        $watchedDate = trim($datos['watched_date'] ?? date('Y-m-d'));
        $reviewText = trim($datos['review_text'] ?? '');
        $hasSpoilers = isset($datos['has_spoilers']) ? 1 : 0;

        if ($movieId <= 0 || $rating < 1.0 || $rating > 5.0) {
            $this->redirect(RUTA_APP . '/index.php?controller=MovieController&action=show&id=' . $movieId . '&error=' . urlencode('Puntuación no válida.'));
        }

        $userModel = new User();
        $usuario = $userModel->getByLogin(Seguridad::getLogin());

        $this->model->insert([
            'user_id' => (int)$usuario['id'],
            'movie_id' => $movieId,
            'rating' => $rating,
            'watched_date' => $watchedDate,
            'review_text' => ($reviewText !== '') ? $reviewText : null,
            'has_spoilers' => $hasSpoilers
        ]);

        $this->redirect(RUTA_APP . '/index.php?controller=MovieController&action=show&id=' . $movieId . '&msg=' . urlencode('Reseña registrada en tu diario.'));
    }

    public function edit($id = null) {
        Seguridad::segura(RUTA_APP . '/index.php?controller=AuthController&action=loginForm', 'registrado', 'admin');

        $idResena = (int)($id ?? $_GET['id'] ?? 0);
        $resena = $this->model->getById($idResena);
        if (!$resena) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $userModel = new User();
        $usuario = $userModel->getByLogin(Seguridad::getLogin());

        // Solo el autor puede editar su reseña
        if ((int)$resena['user_id'] !== (int)$usuario['id']) {
            $this->redirect(RUTA_APP . '/index.php?controller=MovieController&action=show&id=' . (int)$resena['movie_id']);
        }

        $movieModel = new Movie();
        $pelicula = $movieModel->getById((int)$resena['movie_id']);
        $error = '';

        ob_start();
        include dirname(__DIR__, 2) . '/templates/reviews/edit.php';
        $contenidoVista = ob_get_clean();

        View::render($contenidoVista, [
            'titulo' => 'Editar Reseña - CineLog'
        ]);
    }

    public function update($id = null, $datos = null) {
        Seguridad::segura(RUTA_APP . '/index.php?controller=AuthController&action=loginForm', 'registrado', 'admin');

        $idResena = (int)($id ?? $_GET['id'] ?? 0);
        $datos = $datos ?? $_POST;

        $resena = $this->model->getById($idResena);
        if (!$resena) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $userModel = new User();
        $usuario = $userModel->getByLogin(Seguridad::getLogin());

        if ((int)$resena['user_id'] !== (int)$usuario['id']) {
            $this->redirect(RUTA_APP . '/index.php?controller=MovieController&action=show&id=' . (int)$resena['movie_id']);
        }

        $rating = (float)($datos['rating'] ?? $resena['rating']);
        $watchedDate = trim($datos['watched_date'] ?? $resena['watched_date']);
        $reviewText = trim($datos['review_text'] ?? '');
        $hasSpoilers = isset($datos['has_spoilers']) ? 1 : 0;

        if ($rating < 1.0 || $rating > 5.0) {
            $this->redirect(RUTA_APP . '/index.php?controller=ReviewController&action=edit&id=' . $idResena);
        }

        $this->model->updateById($idResena, [
            'rating' => $rating,
            'watched_date' => $watchedDate,
            'review_text' => ($reviewText !== '') ? $reviewText : null,
            'has_spoilers' => $hasSpoilers
        ]);

        $this->redirect(RUTA_APP . '/index.php?controller=MovieController&action=show&id=' . (int)$resena['movie_id'] . '&msg=' . urlencode('Reseña actualizada.'));
    }

    public function destroy($id = null) {
        Seguridad::segura(RUTA_APP . '/index.php?controller=AuthController&action=loginForm', 'registrado', 'admin');

        $idResena = (int)($id ?? $_GET['id'] ?? 0);
        $resena = $this->model->getById($idResena);
        if (!$resena) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $userModel = new User();
        $usuario = $userModel->getByLogin(Seguridad::getLogin());
        $esAutor = ((int)$resena['user_id'] === (int)$usuario['id']);
        $esAdmin = (Seguridad::getRol() === 'admin');

        // Autor puede borrar la suya; Admin puede moderar/borrar cualquiera
        if (!$esAutor && !$esAdmin) {
            $this->redirect(RUTA_APP . '/index.php?controller=MovieController&action=show&id=' . (int)$resena['movie_id']);
        }

        $movieId = (int)$resena['movie_id'];
        $this->model->deleteById($idResena);

        $this->redirect(RUTA_APP . '/index.php?controller=MovieController&action=show&id=' . $movieId . '&msg=' . urlencode('Reseña eliminada.'));
    }
}