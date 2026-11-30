<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$idPelicula = intval($pelicula['id']);
$tituloPelicula = htmlspecialchars($pelicula['titulo']);
$poster = htmlspecialchars(!empty($pelicula['poster']) ? $pelicula['poster'] : 'defaultPoster.png');
$notaMediaRaw = $pelicula['media_puntuacion'] ?? $pelicula['nota_media'] ?? 0;
$notaMedia = (floatval($notaMediaRaw) > 0)
    ? number_format(floatval($notaMediaRaw), 1)
    : 'S/N';
$anio = intval($pelicula['anio']);
$genero = htmlspecialchars($pelicula['genero']);
$director = htmlspecialchars($pelicula['director']);
$enWatchlist = !empty($pelicula['en_watchlist']);
$urlFicha = $base . "/index.php?controller=PeliculaController&action=show&id=" . $idPelicula;
?>

<article class="movie-card">
    <a href="<?php echo $urlFicha; ?>" class="poster-wrapper">
        <img src="<?php echo $base; ?>/media/img/<?php echo $poster; ?>"
             alt="Póster de <?php echo $tituloPelicula; ?>">
        <span class="movie-rating-badge">
            ★ <?php echo $notaMedia; ?>
        </span>
    </a>

    <div class="movie-card-body">
        <div>
            <h3>
                <a href="<?php echo $urlFicha; ?>">
                    <?php echo $tituloPelicula; ?>
                </a>
            </h3>
            <p class="movie-meta"><?php echo $anio; ?> · <?php echo $genero; ?></p>
            <p class="movie-director">Dir. <?php echo $director; ?></p>
        </div>

        <div class="movie-card-actions">
            <a class="btn-small" href="<?php echo $urlFicha; ?>">
                Ver ficha
            </a>

            <?php if (\PlantillaAW\Seguridad\Seguridad::estaAutenticado()) { ?>
                <form action="<?php echo $base; ?>/index.php?controller=WatchlistController&action=toggle" method="post" class="inline-form">
                    <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>
                    <input type="hidden" name="pelicula_id" value="<?php echo $idPelicula; ?>">
                    <button type="submit" class="btn-watchlist <?php echo $enWatchlist ? 'in-list' : ''; ?>">
                        <?php echo $enWatchlist ? '✓ Watchlist' : '+ Watchlist'; ?>
                    </button>
                </form>
            <?php } ?>
        </div>
    </div>
</article>