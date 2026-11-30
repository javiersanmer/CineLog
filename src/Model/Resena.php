<?php

namespace PlantillaAW\Model;

use PlantillaAW\Database\Database;

class Resena extends Model {
    protected $table = 'resenas';

    protected $fillable = [
        'user_id',
        'pelicula_id',
        'puntuacion',
        'comentario',
        'fecha_vista'
    ];

    protected $restrictions = [
        'puntuacion'  => '/^(?:[1-4](?:\.[05])?|5(?:\.0)?)$/',
        'fecha_vista' => '/^\d{4}-\d{2}-\d{2}$/'
    ];

    public $id;
    public $user_id;
    public $pelicula_id;
    public $puntuacion;
    public $comentario;
    public $fecha_vista;

    public function __construct($datos = []) {
        parent::__construct($this->table);

        if (!empty($datos)) {
            $this->id          = $datos['id'] ?? null;
            $this->user_id     = $datos['user_id'] ?? null;
            $this->pelicula_id = $datos['pelicula_id'] ?? null;
            $this->puntuacion  = $datos['puntuacion'] ?? null;
            $this->comentario  = $datos['comentario'] ?? null;
            $this->fecha_vista = $datos['fecha_vista'] ?? null;
        }
    }

    public function validar($datos) {
        $errores = [];

        if (!isset($datos['puntuacion']) || !preg_match($this->restrictions['puntuacion'], strval($datos['puntuacion']))) {
            $errores['puntuacion'] = "La puntuación debe estar entre 1 y 5 estrellas (permitiendo medias estrellas).";
        }

        if (!empty($datos['fecha_vista']) && !preg_match($this->restrictions['fecha_vista'], trim(strval($datos['fecha_vista'])))) {
            $errores['fecha_vista'] = "La fecha en la que se vio la película no tiene un formato válido (AAAA-MM-DD).";
        }

        return $errores;
    }

    public function sanearDatos($datos) {
        $limpios = [];

        if (isset($datos['user_id'])) {
            $limpios['user_id'] = intval($datos['user_id']);
        }
        if (isset($datos['pelicula_id'])) {
            $limpios['pelicula_id'] = intval($datos['pelicula_id']);
        }
        if (isset($datos['puntuacion'])) {
            $limpios['puntuacion'] = number_format(floatval($datos['puntuacion']), 1, '.', '');
        }
        if (array_key_exists('comentario', $datos)) {
            $limpios['comentario'] = ($datos['comentario'] !== null)
                ? trim(strval($datos['comentario']))
                : '';
        }
        if (!empty($datos['fecha_vista'])) {
            $limpios['fecha_vista'] = trim(strval($datos['fecha_vista']));
        }

        return $limpios;
    }

    public function getUltimasResenas($limite = 10) {
        $limite = intval($limite);
        $sql = "SELECT r.id, r.user_id, r.pelicula_id, r.puntuacion, r.comentario, r.fecha_vista,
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

    public function getAllAdmin() {
        $sql = "SELECT r.id, r.user_id, r.pelicula_id, r.puntuacion, r.comentario, r.fecha_vista,
                       u.login AS user_login,
                       p.titulo AS pelicula_titulo
                FROM {$this->table} r
                INNER JOIN users u ON r.user_id = u.id
                INNER JOIN peliculas p ON r.pelicula_id = p.id
                ORDER BY r.id DESC";

        $result = Database::query($sql);
        $resenas = [];
        while ($row = $result->fetch_assoc()) {
            $resenas[] = $row;
        }
        return $resenas;
    }

    public function getByPeliculaId($peliculaId) {
        $peliculaId = intval($peliculaId);
        $sql = "SELECT r.id, r.user_id, r.pelicula_id, r.puntuacion, r.comentario, r.fecha_vista,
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

    public function getByUserId($userId) {
        $userId = intval($userId);
        $sql = "SELECT r.id, r.user_id, r.pelicula_id, r.puntuacion, r.comentario, r.fecha_vista,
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

    public function getByUserAndPelicula($userId, $peliculaId) {
        $userId = intval($userId);
        $peliculaId = intval($peliculaId);
        $sql = "SELECT * FROM {$this->table}
                WHERE user_id = $userId AND pelicula_id = $peliculaId
                LIMIT 1";

        $result = Database::query($sql);
        return $result->fetch_assoc() ?: null;
    }
}