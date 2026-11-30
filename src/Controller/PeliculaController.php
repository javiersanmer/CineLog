<?php

namespace PlantillaAW\Controller;

use PlantillaAW\Model\Pelicula;
use PlantillaAW\Model\Resena;
use PlantillaAW\Model\Watchlist;
use PlantillaAW\Seguridad\Seguridad;
use PlantillaAW\View\ImageHelper;
use PlantillaAW\View\View;

class PeliculaController extends Controller {

    public function __construct() {
        parent::__construct(new Pelicula(), new View());
    }

    public function index() {
        $q = trim(strval($_GET['q'] ?? ''));
        $genero = trim(strval($_GET['genero'] ?? ''));
        $anio = trim(strval($_GET['anio'] ?? ''));

        $hayFiltros = ($q !== '' || $genero !== '' || $anio !== '');

        if ($hayFiltros) {
            $peliculas = $this->model->filtrar($q, $genero, $anio);
            $mejorValoradas = [];
            $recientes = [];
        } else {
            $peliculas = $this->model->filtrar();
            $mejorValoradas = $this->model->getMejorValoradas(4);
            $recientes = $this->model->getRecientes(4);
        }

        $resenaModel = new Resena();
        $ultimasResenas = $resenaModel->getUltimasResenas(8);

        $watchlistIds = [];
        if (Seguridad::estaAutenticado()) {
            $userId = Seguridad::getUserId();
            if ($userId > 0) {
                $watchlistIds = (new Watchlist())->getPeliculaIdsByUserId($userId);
            }
        }

        $marcarListas = function ($lista) use ($watchlistIds) {
            foreach ($lista as $indice => $peli) {
                $idP = intval($peli['id']);
                $lista[$indice]['en_watchlist'] = in_array($idP, $watchlistIds, true);
            }
            return $lista;
        };

        $peliculas = $marcarListas($peliculas);
        $mejorValoradas = $marcarListas($mejorValoradas);
        $recientes = $marcarListas($recientes);

        $generosBase = ['Acción', 'Animación', 'Ciencia Ficción', 'Comedia', 'Drama', 'Suspense', 'Terror'];
        $generosBD = $this->model->getGenerosDisponibles();
        $generosDisponibles = array_values(array_unique(array_merge($generosBase, $generosBD)));
        sort($generosDisponibles);

        View::render('movies/index', [
            'titulo'             => 'CineLog - Catálogo de Películas',
            'peliculas'          => $peliculas,
            'mejorValoradas'     => $mejorValoradas,
            'recientes'          => $recientes,
            'ultimasResenas'     => $ultimasResenas,
            'generosDisponibles' => $generosDisponibles,
            'hayFiltros'         => $hayFiltros,
            'filtros'            => [
                'q'      => $q,
                'genero' => $genero,
                'anio'   => $anio
            ],
            'mensaje'            => $_GET['msg'] ?? '',
            'error'              => $_GET['error'] ?? ''
        ]);
    }

    public function show($id = null) {
        $peliculaId = intval($id ?? $_REQUEST['id'] ?? 0);
        if ($peliculaId <= 0) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $pelicula = $this->model->getFichaById($peliculaId);
        if (!$pelicula) {
            $this->redirect(RUTA_APP . '/index.php?error=' . urlencode('La película solicitada no existe.'));
        }

        $resenas = (new Resena())->getByPeliculaId($peliculaId);

        $enWatchlist = false;
        if (Seguridad::estaAutenticado()) {
            $userId = Seguridad::getUserId();
            if ($userId > 0) {
                $enWatchlist = (new Watchlist())->estaEnWatchlist($userId, $peliculaId);
            }
        }

        $mediaPuntuacion = (intval($pelicula['total_resenas']) > 0)
            ? floatval($pelicula['media_puntuacion'])
            : null;

        View::render('movies/show', [
            'titulo'          => $pelicula['titulo'] . ' - CineLog',
            'pelicula'        => $pelicula,
            'resenas'         => $resenas,
            'mediaPuntuacion' => $mediaPuntuacion,
            'enWatchlist'     => $enWatchlist,
            'mensaje'         => $_GET['msg'] ?? '',
            'error'           => $_GET['error'] ?? ''
        ]);
    }

    public function adminIndex() {
        Seguridad::segura(RUTA_APP . '/index.php', 'admin');

        View::render('movies/admin', [
            'titulo'    => 'Gestión de Películas - CineLog',
            'peliculas' => $this->model->filtrar(),
            'mensaje'   => $_GET['msg'] ?? '',
            'error'     => $_GET['error'] ?? ''
        ]);
    }

    public function create() {
        Seguridad::segura(RUTA_APP . '/index.php', 'admin');

        View::render('movies/create', [
            'titulo'  => 'Nueva Película - CineLog',
            'errores' => [],
            'valores' => []
        ]);
    }

    public function store($datos = null) {
        Seguridad::segura(RUTA_APP . '/index.php', 'admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(RUTA_APP . '/index.php?controller=PeliculaController&action=create');
        }

        Seguridad::verificarCsrf(RUTA_APP . '/index.php?controller=PeliculaController&action=create');

        $datos = $datos ?? $_POST;
        $errores = $this->model->validar($datos);
        if (!empty($errores)) {
            View::render('movies/create', [
                'titulo'  => 'Nueva Película - CineLog',
                'errores' => $errores,
                'valores' => $datos
            ]);
            return;
        }

        $datosLimpios = $this->model->sanearDatos($datos);

        if (isset($_FILES['poster']) && $_FILES['poster']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nombrePoster = ImageHelper::procesarYGuardar($_FILES['poster'], 'poster_', 400, 600);
            if ($nombrePoster === null) {
                View::render('movies/create', [
                    'titulo'  => 'Nueva Película - CineLog',
                    'errores' => ['poster' => 'El póster debe ser una imagen JPG, PNG o WEBP de máximo 3 MB.'],
                    'valores' => $datos
                ]);
                return;
            }
            $datosLimpios['poster'] = $nombrePoster;
        }

        $nuevoId = $this->model->insert($datosLimpios);
        $this->redirect(RUTA_APP . '/index.php?controller=PeliculaController&action=show&id=' . intval($nuevoId) . '&msg=' . urlencode('Película añadida al catálogo.'));
    }

    public function edit($id = null) {
        Seguridad::segura(RUTA_APP . '/index.php', 'admin');

        $peliculaId = intval($id ?? $_REQUEST['id'] ?? 0);
        $pelicula = $this->model->getById($peliculaId);
        if (!$pelicula) {
            $this->redirect(RUTA_APP . '/index.php?controller=PeliculaController&action=adminIndex');
        }

        View::render('movies/edit', [
            'titulo'   => 'Editar Película - CineLog',
            'pelicula' => $pelicula,
            'errores'  => []
        ]);
    }

    public function update($id = null, $datos = null) {
        Seguridad::segura(RUTA_APP . '/index.php', 'admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(RUTA_APP . '/index.php?controller=PeliculaController&action=adminIndex');
        }

        $peliculaId = intval($id ?? $_REQUEST['id'] ?? 0);
        Seguridad::verificarCsrf(RUTA_APP . '/index.php?controller=PeliculaController&action=edit&id=' . $peliculaId);

        $pelicula = $this->model->getById($peliculaId);
        if (!$pelicula) {
            $this->redirect(RUTA_APP . '/index.php?controller=PeliculaController&action=adminIndex');
        }

        $datos = $datos ?? $_POST;
        $errores = $this->model->validar($datos);
        if (!empty($errores)) {
            View::render('movies/edit', [
                'titulo'   => 'Editar Película - CineLog',
                'pelicula' => array_merge($pelicula, $datos),
                'errores'  => $errores
            ]);
            return;
        }

        $datosLimpios = $this->model->sanearDatos($datos);

        if (isset($_FILES['poster']) && $_FILES['poster']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nombrePoster = ImageHelper::procesarYGuardar($_FILES['poster'], 'poster_', 400, 600);
            if ($nombrePoster === null) {
                View::render('movies/edit', [
                    'titulo'   => 'Editar Película - CineLog',
                    'pelicula' => array_merge($pelicula, $datos),
                    'errores'  => ['poster' => 'El póster debe ser una imagen JPG, PNG o WEBP de máximo 3 MB.']
                ]);
                return;
            }
            ImageHelper::eliminarArchivo($pelicula['poster'] ?? null);
            $datosLimpios['poster'] = $nombrePoster;
        }

        $this->model->updateById($peliculaId, $datosLimpios);
        $this->redirect(RUTA_APP . '/index.php?controller=PeliculaController&action=show&id=' . $peliculaId . '&msg=' . urlencode('Película actualizada correctamente.'));
    }

    public function destroy($id = null) {
        Seguridad::segura(RUTA_APP . '/index.php', 'admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(RUTA_APP . '/index.php?controller=PeliculaController&action=adminIndex');
        }

        Seguridad::verificarCsrf(RUTA_APP . '/index.php?controller=PeliculaController&action=adminIndex');

        $peliculaId = intval($id ?? $_REQUEST['id'] ?? 0);
        if ($peliculaId > 0) {
            $pelicula = $this->model->getById($peliculaId);
            if ($pelicula) {
                ImageHelper::eliminarArchivo($pelicula['poster'] ?? null);
                $this->model->deleteById($peliculaId);
            }
        }

        $this->redirect(RUTA_APP . '/index.php?controller=PeliculaController&action=adminIndex&msg=' . urlencode('Película eliminada del catálogo.'));
    }
}