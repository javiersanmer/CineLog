<?php

namespace PlantillaAW\Controller;

use PlantillaAW\Model\Pelicula;
use PlantillaAW\Model\Resena;
use PlantillaAW\Seguridad\Seguridad;
use PlantillaAW\View\View;

class ResenaController extends Controller {

    public function __construct() {
        parent::__construct(new Resena(), new View());
    }

    public function store($datos = null) {
        $urlLogin = RUTA_APP . '/index.php?controller=AuthController&action=loginForm';
        Seguridad::segura($urlLogin, 'user', 'registrado', 'admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $datos = $datos ?? $_POST;
        $peliculaId = intval($datos['pelicula_id'] ?? $datos['movie_id'] ?? 0);
        if ($peliculaId <= 0) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $urlFicha = RUTA_APP . '/index.php?controller=PeliculaController&action=show&id=' . $peliculaId;
        Seguridad::verificarCsrf($urlFicha);

        $puntuacion = $datos['puntuacion'] ?? $datos['rating'] ?? '';
        $fechaVista = trim(strval($datos['fecha_vista'] ?? $datos['watched_date'] ?? ''));
        if ($fechaVista === '') {
            $fechaVista = date('Y-m-d');
        }
        $comentario = trim(strval($datos['comentario'] ?? $datos['review_text'] ?? ''));

        $userId = Seguridad::getUserId();
        if ($userId <= 0) {
            $this->redirect($urlLogin);
        }

        $payload = [
            'user_id'     => $userId,
            'pelicula_id' => $peliculaId,
            'puntuacion'  => $puntuacion,
            'fecha_vista' => $fechaVista,
            'comentario'  => $comentario
        ];

        $errores = $this->model->validar($payload);
        if (!empty($errores)) {
            $primerError = reset($errores);
            $this->redirect($urlFicha . '&error=' . urlencode($primerError));
        }

        $existente = $this->model->getByUserAndPelicula($userId, $peliculaId);
        $datosLimpios = $this->model->sanearDatos($payload);

        if ($existente) {
            $this->model->updateById(intval($existente['id']), $datosLimpios);
            $this->redirect($urlFicha . '&msg=' . urlencode('Tu reseña anterior se ha actualizado.'));
        }

        $this->model->insert($datosLimpios);
        $this->redirect($urlFicha . '&msg=' . urlencode('Reseña publicada.'));
    }

    public function edit($id = null) {
        $urlLogin = RUTA_APP . '/index.php?controller=AuthController&action=loginForm';
        Seguridad::segura($urlLogin, 'user', 'registrado', 'admin');

        $idResena = intval($id ?? $_REQUEST['id'] ?? 0);
        $resena = $this->model->getById($idResena);
        if (!$resena) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $userId = Seguridad::getUserId();
        if (intval($resena['user_id']) !== $userId) {
            $this->redirect(RUTA_APP . '/index.php?controller=PeliculaController&action=show&id=' . intval($resena['pelicula_id']));
        }

        $pelicula = (new Pelicula())->getById(intval($resena['pelicula_id']));

        View::render('reviews/edit', [
            'titulo'   => 'Editar Reseña - CineLog',
            'resena'   => $resena,
            'pelicula' => $pelicula,
            'error'    => $_GET['error'] ?? ''
        ]);
    }

    public function update($id = null, $datos = null) {
        $urlLogin = RUTA_APP . '/index.php?controller=AuthController&action=loginForm';
        Seguridad::segura($urlLogin, 'user', 'registrado', 'admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $idResena = intval($id ?? $_REQUEST['id'] ?? 0);
        Seguridad::verificarCsrf(RUTA_APP . '/index.php?controller=ResenaController&action=edit&id=' . $idResena);

        $datos = $datos ?? $_POST;
        $resena = $this->model->getById($idResena);
        if (!$resena) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $userId = Seguridad::getUserId();
        $urlFicha = RUTA_APP . '/index.php?controller=PeliculaController&action=show&id=' . intval($resena['pelicula_id']);

        if (intval($resena['user_id']) !== $userId) {
            $this->redirect($urlFicha);
        }

        $puntuacion = $datos['puntuacion'] ?? $datos['rating'] ?? $resena['puntuacion'];
        $fechaVista = trim(strval($datos['fecha_vista'] ?? $datos['watched_date'] ?? $resena['fecha_vista']));
        if ($fechaVista === '') {
            $fechaVista = $resena['fecha_vista'] ?: date('Y-m-d');
        }
        $comentario = trim(strval($datos['comentario'] ?? $datos['review_text'] ?? ''));

        $payload = [
            'puntuacion'  => $puntuacion,
            'fecha_vista' => $fechaVista,
            'comentario'  => $comentario
        ];

        $errores = $this->model->validar($payload);
        if (!empty($errores)) {
            $primerError = reset($errores);
            $this->redirect(RUTA_APP . '/index.php?controller=ResenaController&action=edit&id=' . $idResena . '&error=' . urlencode($primerError));
        }

        $datosLimpios = $this->model->sanearDatos($payload);
        $this->model->updateById($idResena, $datosLimpios);

        $this->redirect($urlFicha . '&msg=' . urlencode('Reseña actualizada.'));
    }

    public function destroy($id = null) {
        $urlLogin = RUTA_APP . '/index.php?controller=AuthController&action=loginForm';
        Seguridad::segura($urlLogin, 'user', 'registrado', 'admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $idResena = intval($id ?? $_REQUEST['id'] ?? 0);
        $resena = $this->model->getById($idResena);
        if (!$resena) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $peliculaId = intval($resena['pelicula_id']);
        $urlFicha = RUTA_APP . '/index.php?controller=PeliculaController&action=show&id=' . $peliculaId;
        Seguridad::verificarCsrf($urlFicha);

        $userId = Seguridad::getUserId();
        $esAutor = (intval($resena['user_id']) === $userId);
        $esAdmin = (Seguridad::getRol() === 'admin');

        if (!$esAutor && !$esAdmin) {
            $this->redirect($urlFicha);
        }

        $this->model->deleteById($idResena);

        if ($esAdmin && !empty($_POST['desde_admin'])) {
            $this->redirect(RUTA_APP . '/index.php?controller=ResenaController&action=adminIndex&msg=' . urlencode('Reseña eliminada por moderación.'));
        }

        $this->redirect($urlFicha . '&msg=' . urlencode('Reseña eliminada.'));
    }

    public function adminIndex() {
        Seguridad::segura(RUTA_APP . '/index.php', 'admin');

        View::render('reviews/admin', [
            'titulo'  => 'Moderación de Reseñas - CineLog',
            'resenas' => $this->model->getAllAdmin(),
            'mensaje' => $_GET['msg'] ?? ''
        ]);
    }
}