<?php

namespace PlantillaAW\Model;

use PlantillaAW\Database\Database;

class Resena extends Model {
    protected $table = 'resenas';

    // Campos permitidos según la tabla resenas del modelo E-R (CU-05, CU-06)
    protected $fillable = [
        'user_id',
        'pelicula_id',
        'puntuacion',
        'comentario',
        'spoiler',
        'fecha_vista'
    ];

    // Validaciones: puntuación de 1 a 5 en incrementos de 0.5 (CU-05) y formato de fecha
    protected $restrictions = [
        'puntuacion'  => '/^(?:[1-4](?:\.[05])?|5(?:\.0)?)$/',
        'fecha_vista' => '/^\d{4}-\d{2}-\d{2}$/'
    ];

    public $id;
    public $user_id;
    public $pelicula_id;
    public $puntuacion;
    public $comentario;
    public $spoiler;
    public $fecha_vista;

    public function __construct($datos = []) {
        parent::__construct($this->table);

        if (!empty($datos)) {
            $this->id          = $datos['id'] ?? null;
            $this->user_id     = $datos['user_id'] ?? null;
            $this->pelicula_id = $datos['pelicula_id'] ?? null;
            $this->puntuacion  = $datos['puntuacion'] ?? null;
            $this->comentario  = $datos['comentario'] ?? null;
            $this->spoiler     = $datos['spoiler'] ?? 0;
            $this->fecha_vista = $datos['fecha_vista'] ?? null;
        }
    }

    /**
     * Valida los datos de la reseña/valoración (CU-05, CU-06)
     *
     * @param array $datos
     * @return array Lista de errores encontrados (vacío si todo es válido)
     */
    public function validar($datos) {
        $errores = [];

        if (!isset($datos['puntuacion']) || !preg_match($this->restrictions['puntuacion'], (string)$datos['puntuacion'])) {
            $errores['puntuacion'] = "La puntuación debe estar entre 1 y 5 estrellas (permitiendo medias estrellas).";
        }

        if (!empty($datos['fecha_vista']) && !preg_match($this->restrictions['fecha_vista'], trim((string)$datos['fecha_vista']))) {
            $errores['fecha_vista'] = "La fecha en la que se vio la película no tiene un formato válido (AAAA-MM-DD).";
        }

        return $errores;
    }

    /**
     * Sanea los datos antes de insert/update para evitar errores SQL con apóstrofes en Database.php (CU-05, CU-06)
     *
     * @param array $datos
     * @return array
     */
    public function sanearDatos($datos) {
        $con = Database::getCon();
        $limpios = [];

        if (isset($datos['user_id'])) {
            $limpios['user_id'] = (int)$datos['user_id'];
        }
        if (isset($datos['pelicula_id'])) {
            $limpios['pelicula_id'] = (int)$datos['pelicula_id'];
        }
        if (isset($datos['puntuacion'])) {
            $limpios['puntuacion'] = number_format((float)$datos['puntuacion'], 1, '.', '');
        }
        if (array_key_exists('comentario', $datos)) {
            $limpios['comentario'] = ($datos['comentario'] !== null)
                ? $con->real_escape_string(trim((string)$datos['comentario']))
                : '';
        }
        // Siempre asigna 1 o 0 para soportar correctamente checkboxes desmarcados al editar (CU-06)
        $limpios['spoiler'] = !empty($datos['spoiler']) ? 1 : 0;

        if (!empty($datos['fecha_vista'])) {
            $limpios['fecha_vista'] = $con->real_escape_string(trim((string)$datos['fecha_vista']));
        }

        return $limpios;
    }

    /**
     * CU-01: Obtiene las últimas reseñas publicadas por la comunidad para la portada
     *
     * @param int $limite
     * @return array
     */
    public function getUltimasResenas($limite = 10) {
        $limite = (int)$limite;
        $sql = "SELECT r.id, r.user_id, r.pelicula_id, r.puntuacion, r.comentario, r.spoiler, r.fecha_vista,
                       u.login AS user_login, u.foto_perfil AS user_foto,
                       p.titulo AS pelicula_titulo, p.anio AS pelicula_anio, p.poster AS pelicula_poster
                FROM {$this->table} r
                INNER JOIN users u ON r.user_id = u.id
                INNER JOIN peliculas p ON r.pelicula_id = p.id
                WHERE u.active = 1
                ORDER BY r.id DESC
                LIMIT $limite";

        $result = Database::query($sql);
        $resenas = [];
        while ($row = $result->fetch_assoc()) {
            $resenas[] = $row;
        }
        return $resenas;
    }

    /**
     * CU-02: Obtiene el listado completo de reseñas de una película concreta
     *
     * @param int $peliculaId
     * @return array
     */
    public function getByPeliculaId($peliculaId) {
        $peliculaId = (int)$peliculaId;
        $sql = "SELECT r.id, r.user_id, r.pelicula_id, r.puntuacion, r.comentario, r.spoiler, r.fecha_vista,
                       u.login AS user_login, u.foto_perfil AS user_foto
                FROM {$this->table} r
                INNER JOIN users u ON r.user_id = u.id
                WHERE r.pelicula_id = $peliculaId AND u.active = 1
                ORDER BY r.id DESC";

        $result = Database::query($sql);
        $resenas = [];
        while ($row = $result->fetch_assoc()) {
            $resenas[] = $row;
        }
        return $resenas;
    }

    /**
     * CU-03: Obtiene las reseñas y actividad reciente publicadas por un usuario en su perfil
     *
     * @param int $userId
     * @return array
     */
    public function getByUserId($userId) {
        $userId = (int)$userId;
        $sql = "SELECT r.id, r.user_id, r.pelicula_id, r.puntuacion, r.comentario, r.spoiler, r.fecha_vista,
                       p.titulo AS pelicula_titulo, p.anio AS pelicula_anio, p.poster AS pelicula_poster
                FROM {$this->table} r
                INNER JOIN peliculas p ON r.pelicula_id = p.id
                WHERE r.user_id = $userId
                ORDER BY r.fecha_vista DESC, r.id DESC";

        $result = Database::query($sql);
        $resenas = [];
        while ($row = $result->fetch_assoc()) {
            $resenas[] = $row;
        }
        return $resenas;
    }

    /**
     * CU-05 / CU-06: Busca si un usuario ya tiene una reseña registrada para una película concreta
     *
     * @param int $userId
     * @param int $peliculaId
     * @return array|null
     */
    public function getByUserAndPelicula($userId, $peliculaId) {
        $userId = (int)$userId;
        $peliculaId = (int)$peliculaId;
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = $userId AND pelicula_id = $peliculaId 
                LIMIT 1";

        $result = Database::query($sql);
        return $result->fetch_assoc() ?: null;
    }
}