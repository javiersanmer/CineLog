<?php

namespace PlantillaAW\Model;

use PlantillaAW\Database\Database;

class Watchlist extends Model {
    protected $table = 'watchlist';

    // Campos permitidos según la tabla watchlist del modelo E-R (CU-07)
    protected $fillable = [
        'user_id',
        'pelicula_id',
        'fecha_anadida'
    ];

    // Validación de formato de fecha (CU-07)
    protected $restrictions = [
        'fecha_anadida' => '/^\d{4}-\d{2}-\d{2}( \d{2}:\d{2}:\d{2})?$/'
    ];

    public $id;
    public $user_id;
    public $pelicula_id;
    public $fecha_anadida;

    public function __construct($datos = []) {
        parent::__construct($this->table);

        if (!empty($datos)) {
            $this->id            = $datos['id'] ?? null;
            $this->user_id       = $datos['user_id'] ?? null;
            $this->pelicula_id   = $datos['pelicula_id'] ?? null;
            $this->fecha_anadida = $datos['fecha_anadida'] ?? null;
        }
    }

    /**
     * CU-07: Comprueba si una película ya está en la Watchlist de un usuario
     */
    public function estaEnWatchlist($userId, $peliculaId) {
        $userId = intval($userId);
        $peliculaId = intval($peliculaId);
        $sql = "SELECT id FROM {$this->table}
                WHERE user_id = $userId AND pelicula_id = $peliculaId
                LIMIT 1";

        $result = Database::query($sql);
        return ($result && $result->num_rows > 0);
    }

    /**
     * CU-07: Añade una película a la lista de "Quiero ver" del usuario (evitando duplicados)
     */
    public function agregar($userId, $peliculaId, $fecha = null) {
        $userId = intval($userId);
        $peliculaId = intval($peliculaId);

        if ($this->estaEnWatchlist($userId, $peliculaId)) {
            return true;
        }

        $fechaValida = (!empty($fecha) && preg_match($this->restrictions['fecha_anadida'], trim(strval($fecha))))
            ? trim(strval($fecha))
            : date('Y-m-d H:i:s');

        return (bool)$this->insert([
            'user_id'       => $userId,
            'pelicula_id'   => $peliculaId,
            'fecha_anadida' => $fechaValida
        ]);
    }

    /**
     * CU-07: Quita una película de la Watchlist del usuario
     */
    public function eliminar($userId, $peliculaId) {
        $userId = intval($userId);
        $peliculaId = intval($peliculaId);
        $sql = "DELETE FROM {$this->table}
                WHERE user_id = $userId AND pelicula_id = $peliculaId";

        return (bool)Database::query($sql);
    }

    /**
     * CU-07: Obtiene todas las películas pendientes (Watchlist) de un usuario
     */
    public function getByUserId($userId) {
        $userId = intval($userId);
        $sql = "SELECT w.id AS watchlist_id, w.fecha_anadida,
                       p.id, p.titulo, p.director, p.anio, p.genero, p.poster, p.sinopsis,
                       COALESCE(ROUND(AVG(r.puntuacion), 1), 0) AS media_puntuacion
                FROM {$this->table} w
                INNER JOIN peliculas p ON w.pelicula_id = p.id
                LEFT JOIN resenas r ON p.id = r.pelicula_id
                WHERE w.user_id = $userId
                GROUP BY w.id, w.fecha_anadida, p.id, p.titulo, p.director, p.anio, p.genero, p.poster, p.sinopsis
                ORDER BY w.fecha_anadida DESC, w.id DESC";

        $result = Database::query($sql);
        $pendientes = [];
        while ($row = $result->fetch_assoc()) {
            $pendientes[] = $row;
        }
        return $pendientes;
    }

    /**
     * CU-07: Devuelve solo los IDs de películas en la Watchlist del usuario
     */
    public function getPeliculaIdsByUserId($userId) {
        $userId = intval($userId);
        $sql = "SELECT pelicula_id FROM {$this->table} WHERE user_id = $userId";
        $result = Database::query($sql);
        $ids = [];
        while ($row = $result->fetch_assoc()) {
            $ids[] = intval($row['pelicula_id']);
        }
        return $ids;
    }
}
