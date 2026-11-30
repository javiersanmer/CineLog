<?php
use PlantillaAW\Seguridad\Seguridad;

$base = defined('RUTA_APP') ? RUTA_APP : '';
$mensajeAlerta = !empty($mensaje) ? htmlspecialchars($mensaje) : '';
$errorAlerta = !empty($error) ? htmlspecialchars($error) : '';

$idPelicula = (int)$pelicula['id'];
$tituloPelicula = htmlspecialchars($pelicula['titulo']);
$poster = htmlspecialchars(!empty($pelicula['poster']) ? $pelicula['poster'] : 'defaultPoster.png');
$genero = htmlspecialchars($pelicula['genero']);
$anio = (int)$pelicula['anio'];
$duracion = !empty($pelicula['duracion']) ? (int)$pelicula['duracion'] : 0;
$director = htmlspecialchars($pelicula['director']);
$sinopsis = nl2br(htmlspecialchars($pelicula['sinopsis']));

$puntuacionTexto = ($mediaPuntuacion !== null)
    ? number_format((float)$mediaPuntuacion, 1)
    : 'Sin votos';
$totalResenas = count($resenas);

$estaAutenticado = Seguridad::estaAutenticado();
$esAdmin = (Seguridad::getRol() === 'admin');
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
            <?php if ($duracion > 0) { ?>
                <span class="badge"><?php echo $duracion; ?> min</span>
            <?php } ?>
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
                <form action="<?php echo $base; ?>/index.php?ruta=watchlist/toggle" method="post" class="inline-form">
                    <input type="hidden" name="pelicula_id" value="<?php echo $idPelicula; ?>">
                    <button type="submit" class="btn-action">
                        <?php echo $textoWatchlist; ?>
                    </button>
                </form>
            <?php } ?>

            <?php if ($esAdmin) { ?>
                <a class="btn-small" href="<?php echo $base; ?>/index.php?ruta=admin/peliculas/editar/<?php echo $idPelicula; ?>">
                    Editar película
                </a>
                <form action="<?php echo $base; ?>/index.php?ruta=admin/peliculas/eliminar/<?php echo $idPelicula; ?>"
                      method="post"
                      class="inline-form"
                      onsubmit="return confirm('¿Eliminar esta película y todas sus reseñas?');">
                    <button type="submit" class="btn-danger">Eliminar</button>
                </form>
            <?php } ?>
        </div>
    </div>
</article>

<?php if ($estaAutenticado) { ?>
    <section class="review-form-section">
        <h3>Registrar película vista / Escribir reseña</h3>
        <?php include dirname(__DIR__) . '/reviews/form.php'; ?>
    </section>
<?php } ?>

<section class="movie-reviews-section">
    <h3>Reseñas de la comunidad (<?php echo $totalResenas; ?>)</h3>
    <?php include dirname(__DIR__) . '/reviews/list.php'; ?>
</section>