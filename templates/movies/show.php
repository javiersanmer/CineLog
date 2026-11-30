<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$mensajeAlerta = !empty($mensaje) ? htmlspecialchars($mensaje) : '';
$errorAlerta = !empty($error) ? htmlspecialchars($error) : '';

$idPelicula = intval($pelicula['id']);
$tituloPelicula = htmlspecialchars($pelicula['titulo']);
$poster = htmlspecialchars(!empty($pelicula['poster']) ? $pelicula['poster'] : 'defaultPoster.png');
$genero = htmlspecialchars($pelicula['genero']);
$anio = intval($pelicula['anio']);
$director = htmlspecialchars($pelicula['director']);
$sinopsis = nl2br(htmlspecialchars($pelicula['sinopsis'] ?? ''));

$puntuacionTexto = ($mediaPuntuacion !== null)
    ? number_format(floatval($mediaPuntuacion), 1)
    : 'Sin votos';
$totalResenas = count($resenas);

$estaAutenticado = \PlantillaAW\Seguridad\Seguridad::estaAutenticado();
$esAdmin = (\PlantillaAW\Seguridad\Seguridad::getRol() === 'admin');
$textoWatchlist = !empty($enWatchlist) ? '✓ Quitar de mi Watchlist' : '+ Añadir a mi Watchlist';
?>

<?php if ($mensajeAlerta !== '') { ?>
    <div class="success"><?php echo $mensajeAlerta; ?></div>
<?php } ?>

<?php if ($errorAlerta !== '') { ?>
    <div class="error"><?php echo $errorAlerta; ?></div>
<?php } ?>

<article class="movie-detail-card">
    <div class="movie-detail-poster">
        <img src="<?php echo $base; ?>/media/img/<?php echo $poster; ?>"
             alt="Póster de <?php echo $tituloPelicula; ?>">
    </div>

    <div class="movie-detail-info">
        <div class="detail-badges">
            <span class="badge"><?php echo $genero; ?></span>
            <span class="badge"><?php echo $anio; ?></span>
        </div>

        <h2><?php echo $tituloPelicula; ?></h2>
        <p class="director-line">Dirigida por <strong><?php echo $director; ?></strong></p>

        <div class="score-banner">
            <span class="big-score">★ <?php echo $puntuacionTexto; ?></span>
            <span>(<?php echo $totalResenas; ?> reseñas)</span>
        </div>

        <p class="synopsis"><?php echo $sinopsis; ?></p>

        <div class="detail-actions">
            <?php if ($estaAutenticado) { ?>
                <form action="<?php echo $base; ?>/index.php?controller=WatchlistController&action=toggle" method="post" class="inline-form">
                    <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>
                    <input type="hidden" name="pelicula_id" value="<?php echo $idPelicula; ?>">
                    <input type="hidden" name="origen" value="ficha">
                    <button type="submit" class="btn-action">
                        <?php echo $textoWatchlist; ?>
                    </button>
                </form>
            <?php } ?>

            <?php if ($esAdmin) { ?>
                <a class="btn-small" href="<?php echo $base; ?>/index.php?controller=PeliculaController&action=edit&id=<?php echo $idPelicula; ?>">
                    Editar película
                </a>
                <form action="<?php echo $base; ?>/index.php?controller=PeliculaController&action=destroy&id=<?php echo $idPelicula; ?>"
                      method="post"
                      class="inline-form"
                      onsubmit="return confirm('¿Eliminar esta película y todas sus reseñas?');">
                    <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>
                    <button type="submit" class="btn-danger">Eliminar</button>
                </form>
            <?php } ?>
        </div>
    </div>
</article>

<?php if ($estaAutenticado) { ?>
    <section class="review-form-section">
        <h3>Escribir una reseña</h3>
        <?php include dirname(__DIR__) . '/reviews/form.php'; ?>
    </section>
<?php } ?>

<section class="movie-reviews-section">
    <h3>Reseñas de la comunidad (<?php echo $totalResenas; ?>)</h3>
    <?php include dirname(__DIR__) . '/reviews/list.php'; ?>
</section>