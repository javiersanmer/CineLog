<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$filtroBusqueda = htmlspecialchars($filtros['q'] ?? '');
$filtroGenero = $filtros['genero'] ?? '';
$filtroAnio = htmlspecialchars($filtros['anio'] ?? '');
$generos = ['Acción', 'Ciencia Ficción', 'Comedia', 'Drama', 'Suspense', 'Terror', 'Animación'];
$mensajeAlerta = !empty($mensaje) ? htmlspecialchars($mensaje) : '';
?>

<section class="hero-search">
    <h2>Explora el catálogo y descubre qué está viendo la comunidad</h2>
    <form action="<?php echo $base; ?>/index.php" method="get" class="filter-bar">
        <input type="hidden" name="ruta" value="catalogo">

        <input type="text" name="q" placeholder="Buscar por título o director..." value="<?php echo $filtroBusqueda; ?>">

        <select name="genero">
            <option value="">Todos los géneros</option>
            <?php foreach ($generos as $g) {
                $seleccionado = ($filtroGenero === $g) ? 'selected' : '';
                $generoEscapado = htmlspecialchars($g);
            ?>
                <option value="<?php echo $generoEscapado; ?>" <?php echo $seleccionado; ?>>
                    <?php echo $generoEscapado; ?>
                </option>
            <?php } ?>
        </select>

        <input type="number" name="anio" placeholder="Año (ej. 2024)" min="1900" max="2030" value="<?php echo $filtroAnio; ?>">

        <button type="submit">Filtrar</button>
    </form>
</section>

<?php if ($mensajeAlerta !== '') { ?>
    <div class="success"><?php echo $mensajeAlerta; ?></div>
<?php } ?>

<h2>Catálogo de Películas</h2>
<?php if (empty($peliculas)) { ?>
    <p>No se han encontrado películas con los filtros seleccionados.</p>
<?php } else { ?>
    <div class="movies-grid">
        <?php foreach ($peliculas as $pelicula) {
            include __DIR__ . '/card.php';
        } ?>
    </div>
<?php } ?>

<h2 style="margin-top: 35px;">Actividad Reciente de la Comunidad</h2>
<?php if (empty($ultimasResenas)) { ?>
    <p>Aún no hay reseñas publicadas.</p>
<?php } else { ?>
    <div class="reviews-feed">
        <?php foreach ($ultimasResenas as $rev) {
            $loginAutor = htmlspecialchars($rev['login']);
            $loginUrl = urlencode($rev['login']);
            $avatarAutor = htmlspecialchars(!empty($rev['avatar']) ? $rev['avatar'] : 'genericUser.png');
            $idPelicula = (int)$rev['pelicula_id'];
            $tituloPelicula = htmlspecialchars($rev['pelicula_titulo']);
            $estrellas = str_repeat('★', (int)round($rev['puntuacion']));
            $notaNumerica = number_format((float)$rev['puntuacion'], 1);
            $textoResena = $rev['comentario'] ?? '';
            $tieneSpoilers = !empty($rev['spoiler']);
        ?>
            <article class="review-card">
                <div class="review-header">
                    <a href="<?php echo $base; ?>/index.php?ruta=usuario/<?php echo $loginUrl; ?>" class="author-link">
                        <img src="<?php echo $base; ?>/media/img/<?php echo $avatarAutor; ?>" alt="Avatar">
                        <strong>@<?php echo $loginAutor; ?></strong>
                    </a>
                    <span>
                        vio <a href="<?php echo $base; ?>/index.php?ruta=pelicula/<?php echo $idPelicula; ?>"><strong><?php echo $tituloPelicula; ?></strong></a>
                    </span>
                    <span class="rating-stars"><?php echo $estrellas; ?> (<?php echo $notaNumerica; ?>/5)</span>
                </div>

                <?php if ($textoResena !== '') { ?>
                    <?php if ($tieneSpoilers) { ?>
                        <details class="spoiler-box">
                            <summary>Contiene spoilers (clic para leer)</summary>
                            <p><?php echo nl2br(htmlspecialchars($textoResena)); ?></p>
                        </details>
                    <?php } else {
                        $resumenTexto = mb_strimwidth($textoResena, 0, 220, '...');
                    ?>
                        <p><?php echo nl2br(htmlspecialchars($resumenTexto)); ?></p>
                    <?php } ?>
                <?php } ?>
            </article>
        <?php } ?>
    </div>
<?php } ?>