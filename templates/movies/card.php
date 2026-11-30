<?php
use PlantillaAW\Seguridad\Seguridad;

$base = defined('RUTA_APP') ? RUTA_APP : '';
$idPelicula = (int)$pelicula['id'];
$tituloPelicula = htmlspecialchars($pelicula['title']);
$poster = htmlspecialchars(!empty($pelicula['poster']) ? $pelicula['poster'] : 'defaultPoster.png');
$notaMedia = (isset($pelicula['avg_rating']) && $pelicula['avg_rating'] !== null)
    ? number_format((float)$pelicula['avg_rating'], 1)
    : 'S/N';
$anio = (int)$pelicula['release_year'];
$genero = htmlspecialchars($pelicula['genre']);
$director = htmlspecialchars($pelicula['director']);
$enWatchlist = !empty($pelicula['in_watchlist']);
?>

<article class="movie-card">
    <a href="<?php echo $base; ?>/index.php?controller=MovieController&action=show&id=<?php echo $idPelicula; ?>" class="poster-wrapper">
        <img src="<?php echo $base; ?>/media/img/<?php echo $poster; ?>"
             alt="Póster de <?php echo $tituloPelicula; ?>">
        <span class="movie-rating-badge">
            ★ <?php echo $notaMedia; ?>
        </span>
    </a>

    <div class="movie-card-body">
        <h3>
            <a href="<?php echo $base; ?>/index.php?controller=MovieController&action=show&id=<?php echo $idPelicula; ?>">
                <?php echo $tituloPelicula; ?>
            </a>
        </h3>
        <p class="movie-meta"><?php echo $anio; ?> · <?php echo $genero; ?></p>
        <p class="movie-director">Dir. <?php echo $director; ?></p>

        <div class="movie-card-actions">
            <a class="btn-small" href="<?php echo $base; ?>/index.php?controller=MovieController&action=show&id=<?php echo $idPelicula; ?>">
                Ver ficha
            </a>

            <?php if (Seguridad::estaAutenticado()) { ?>
                <form action="<?php echo $base; ?>/index.php?controller=WatchlistController&action=toggle" method="post" class="inline-form">
                    <input type="hidden" name="movie_id" value="<?php echo $idPelicula; ?>">
                    <button type="submit" class="btn-watchlist <?php echo $enWatchlist ? 'in-list' : ''; ?>">
                        <?php echo $enWatchlist ? 'En Watchlist' : '+ Watchlist'; ?>
                    </button>
                </form>
            <?php } ?>
        </div>
    </div>
</article>