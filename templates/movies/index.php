<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$filtroBusqueda = htmlspecialchars($filtros['q'] ?? '');
$filtroGenero = $filtros['genre'] ?? '';
$filtroAnio = htmlspecialchars($filtros['year'] ?? '');
$generos = ['Acción', 'Ciencia Ficción', 'Comedia', 'Drama', 'Suspense', 'Terror', 'Animación'];
$mensajeAlerta = !empty($mensaje) ? htmlspecialchars($mensaje) : '';
?>

<section class="hero-search">
    <h2>Explora el catálogo y descubre qué está viendo la comunidad</h2>
    <form action="<?php echo $base; ?>/index.php" method="get" class="filter-bar">
        <input type="hidden" name="controller" value="MovieController">
        <input type="hidden" name="action" value="index">

        <input type="text" name="q" placeholder="Buscar por título o director..." value="<?php echo $filtroBusqueda; ?>">

        <select name="genre">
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

        <input type="number" name="year" placeholder="Año (ej. 2024)" min="1900" max="2030" value="<?php echo $filtroAnio; ?>">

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
            $idPelicula = (int)$rev['movie_id'];
            $tituloPelicula = htmlspecialchars($rev['movie_title']);
            $estrellas = str_repeat('★', (int)round($rev['rating']));
            $notaNumerica = number_format((float)$rev['rating'], 1);
            $textoResena = $rev['review_text'] ?? '';
            $tieneSpoilers = !empty($rev['has_spoilers']);
        ?>
            <article class="review-card">
                <div class="review-header">
                    <a href="<?php echo $base; ?>/index.php?controller=UserController&action=publicProfile&login=<?php echo $loginUrl; ?>" class="author-link">
                        <img src="<?php echo $base; ?>/media/img/<?php echo $avatarAutor; ?>" alt="Avatar">
                        <strong>@<?php echo $loginAutor; ?></strong>
                    </a>
                    <span>
                        vio <a href="<?php echo $base; ?>/index.php?controller=MovieController&action=show&id=<?php echo $idPelicula; ?>"><strong><?php echo $tituloPelicula; ?></strong></a>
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