<?php

namespace PlantillaAW\Model;

use PlantillaAW\Database\Database;

class Pelicula extends Model {
    protected $table = 'peliculas';

    // Campos permitidos para Alta y Edición del catálogo (CU-09)
    protected $fillable = [
        'titulo',
        'director',
        'anio',
        'genero',
        'poster',
        'sinopsis'
    ];

    // Validaciones de los atributos del modelo E-R (CU-09)
    protected $restrictions = [
        'titulo'   => '/^.{1,150}$/u',
        'director' => '/^.{1,100}$/u',
        'anio'     => '/^(18|19|20)\d{2}$/',
        'genero'   => '/^.{1,50}$/u'
    ];

    public $id;
    public $titulo;
    public $director;
    public $anio;
    public $genero;
    public $poster;
    public $sinopsis;

    public function __construct($datos = []) {
        parent::__construct($this->table);

        if (!empty($datos)) {
            $this->id       = $datos['id'] ?? null;
            $this->titulo   = $datos['titulo'] ?? null;
            $this->director = $datos['director'] ?? null;
            $this->anio     = $datos['anio'] ?? null;
            $this->genero   = $datos['genero'] ?? null;
            $this->poster   = $datos['poster'] ?? null;
            $this->sinopsis = $datos['sinopsis'] ?? null;
        }
    }

    /**
     * Validación de metadatos de película (CU-09)
     */
    public function validar($datos) {
        $errores = [];
        foreach ($this->restrictions as $campo => $regex) {
            if (!isset($datos[$campo]) || !preg_match($regex, trim(strval($datos[$campo])))) {
                $errores[$campo] = "El campo '$campo' no tiene un formato válido.";
            }
        }
        return $errores;
    }

    /**
     * Prepara los datos permitidos antes de insert/update (CU-09)
     */
    public function sanearDatos($datos) {
        $limpios = [];
        foreach ($this->fillable as $campo) {
            if (array_key_exists($campo, $datos) && $datos[$campo] !== null && $datos[$campo] !== '') {
                $limpios[$campo] = trim(strval($datos[$campo]));
            }
        }
        if (isset($limpios['anio'])) {
            $limpios['anio'] = intval($limpios['anio']);
        }
        return $limpios;
    }

    /**
     * CU-01: Películas mejor valoradas en portada
     */
    public function getMejorValoradas($limite = 10) {
        $limite = intval($limite);
        $sql = "SELECT p.id, p.titulo, p.director, p.anio, p.genero, p.poster, p.sinopsis,
                       COALESCE(ROUND(AVG(r.puntuacion), 1), 0) AS media_puntuacion,
                       COUNT(r.id) AS total_resenas
                FROM {$this->table} p
                LEFT JOIN resenas r ON p.id = r.pelicula_id
                GROUP BY p.id, p.titulo, p.director, p.anio, p.genero, p.poster, p.sinopsis
                ORDER BY media_puntuacion DESC, total_resenas DESC, p.id DESC
                LIMIT $limite";

        $result = Database::query($sql);
        $peliculas = [];
        while ($row = $result->fetch_assoc()) {
            $peliculas[] = $row;
        }
        return $peliculas;
    }

    /**
     * CU-01: Estrenos añadidos recientemente en portada
     */
    public function getRecientes($limite = 10) {
        $limite = intval($limite);
        $sql = "SELECT p.id, p.titulo, p.director, p.anio, p.genero, p.poster, p.sinopsis,
                       COALESCE(ROUND(AVG(r.puntuacion), 1), 0) AS media_puntuacion,
                       COUNT(r.id) AS total_resenas
                FROM {$this->table} p
                LEFT JOIN resenas r ON p.id = r.pelicula_id
                GROUP BY p.id, p.titulo, p.director, p.anio, p.genero, p.poster, p.sinopsis
                ORDER BY p.id DESC, p.anio DESC
                LIMIT $limite";

        $result = Database::query($sql);
        $peliculas = [];
        while ($row = $result->fetch_assoc()) {
            $peliculas[] = $row;
        }
        return $peliculas;
    }

    /**
     * CU-01: Búsqueda por título/director y filtrado por género o año de estreno
     */
    public function filtrar($termino = null, $genero = null, $anio = null) {
        $con = Database::getCon();
        $condiciones = [];

        if (!empty(trim(strval($termino)))) {
            $terminoEscapado = $con->real_escape_string(trim(strval($termino)));
            $condiciones[] = "(p.titulo LIKE '%$terminoEscapado%' OR p.director LIKE '%$terminoEscapado%')";
        }

        if (!empty(trim(strval($genero)))) {
            $generoEscapado = $con->real_escape_string(trim(strval($genero)));
            $condiciones[] = "p.genero = '$generoEscapado'";
        }

        if (!empty($anio)) {
            $anioInt = intval($anio);
            $condiciones[] = "p.anio = $anioInt";
        }

        $where = !empty($condiciones) ? "WHERE " . implode(" AND ", $condiciones) : "";

        $sql = "SELECT p.id, p.titulo, p.director, p.anio, p.genero, p.poster, p.sinopsis,
                       COALESCE(ROUND(AVG(r.puntuacion), 1), 0) AS media_puntuacion,
                       COUNT(r.id) AS total_resenas
                FROM {$this->table} p
                LEFT JOIN resenas r ON p.id = r.pelicula_id
                $where
                GROUP BY p.id, p.titulo, p.director, p.anio, p.genero, p.poster, p.sinopsis
                ORDER BY p.anio DESC, p.titulo ASC";

        $result = Database::query($sql);
        $peliculas = [];
        while ($row = $result->fetch_assoc()) {
            $peliculas[] = $row;
        }
        return $peliculas;
    }

    /**
     * CU-01: Géneros existentes para el filtro del catálogo
     */
    public function getGenerosDisponibles() {
        $sql = "SELECT DISTINCT genero FROM {$this->table} ORDER BY genero ASC";
        $result = Database::query($sql);
        $generos = [];
        while ($row = $result->fetch_assoc()) {
            $generos[] = $row['genero'];
        }
        return $generos;
    }

    /**
     * CU-01: Años existentes para el filtro del catálogo
     */
    public function getAniosDisponibles() {
        $sql = "SELECT DISTINCT anio FROM {$this->table} ORDER BY anio DESC";
        $result = Database::query($sql);
        $anios = [];
        while ($row = $result->fetch_assoc()) {
            $anios[] = $row['anio'];
        }
        return $anios;
    }

    /**
     * CU-02: Consultar ficha técnica de película y puntuación media calculada
     */
    public function getFichaById($id) {
        $id = intval($id);
        $sql = "SELECT p.id, p.titulo, p.director, p.anio, p.genero, p.poster, p.sinopsis,
                       COALESCE(ROUND(AVG(r.puntuacion), 1), 0) AS media_puntuacion,
                       COUNT(r.id) AS total_resenas
                FROM {$this->table} p
                LEFT JOIN resenas r ON p.id = r.pelicula_id
                WHERE p.id = $id
                GROUP BY p.id, p.titulo, p.director, p.anio, p.genero, p.poster, p.sinopsis";

        $result = Database::query($sql);
        return $result->fetch_assoc() ?: null;
    }
}
