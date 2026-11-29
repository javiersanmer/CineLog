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
        'fecha_anadida' => '/^\d{4}-\d{2}-\d{2}$/'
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
     *
     * @param int $userId
     * @param int $peliculaId
     * @return bool
     */
    public function estaEnWatchlist($userId, $peliculaId) {
        $userId = (int)$userId;
        $peliculaId = (int)$peliculaId;
        $sql = "SELECT id FROM {$this->table} 
                WHERE user_id = $userId AND pelicula_id = $peliculaId 
                LIMIT 1";

        $result = Database::query($sql);
        return ($result && $result->num_rows > 0);
    }

    /**
     * CU-07: Añade una película a la lista de "Quiero ver" del usuario (evitando duplicados)
     *
     * @param int $userId
     * @param int $peliculaId
     * @param string|null $fecha
     * @return bool
     */
    public function agregar($userId, $peliculaId, $fecha = null) {
        $userId = (int)$userId;
        $peliculaId = (int)$peliculaId;

        if ($this->estaEnWatchlist($userId, $peliculaId)) {
            return true;
        }

        $fechaValida = (!empty($fecha) && preg_match($this->restrictions['fecha_anadida'], trim((string)$fecha)))
            ? trim((string)$fecha)
            : date('Y-m-d');

        return (bool)$this->insert([
            'user_id'       => $userId,
            'pelicula_id'   => $peliculaId,
            'fecha_anadida' => $fechaValida
        ]);
    }

    /**
     * CU-07: Quita una película de la Watchlist del usuario
     *
     * @param int $userId
     * @param int $peliculaId
     * @return bool
     */
    public function eliminar($userId, $peliculaId) {
        $userId = (int)$userId;
        $peliculaId = (int)$peliculaId;
        $sql = "DELETE FROM {$this->table} 
                WHERE user_id = $userId AND pelicula_id = $peliculaId";

        return (bool)Database::query($sql);
    }

    /**
     * CU-07: Obtiene todas las películas pendientes (Watchlist) de un usuario
     *
     * @param int $userId
     * @return array
     */
    public function getByUserId($userId) {
        $userId = (int)$userId;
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
     * CU-07: Devuelve solo los IDs de películas en la Watchlist del usuario (útil para marcar botones en el catálogo)
     *
     * @param int $userId
     * @return array Lista plana de enteros [1, 4, 9...]
     */
    public function getPeliculaIdsByUserId($userId) {
        $userId = (int)$userId;
        $sql = "SELECT pelicula_id FROM {$this->table} WHERE user_id = $userId";
        $result = Database::query($sql);
        $ids = [];
        while ($row = $result->fetch_assoc()) {
            $ids[] = (int)$row['pelicula_id'];
        }
        return $ids;
    }
}