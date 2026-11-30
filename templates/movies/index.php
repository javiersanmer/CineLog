<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$filtroBusqueda = htmlspecialchars($filtros['q'] ?? '');
$filtroGenero = $filtros['genero'] ?? '';
$filtroAnio = htmlspecialchars($filtros['anio'] ?? '');
$generos = $generosDisponibles ?? ['Acción', 'Animación', 'Ciencia Ficción', 'Comedia', 'Drama', 'Suspense', 'Terror'];
$mensajeAlerta = !empty($mensaje) ? htmlspecialchars($mensaje) : '';
$errorAlerta = !empty($error) ? htmlspecialchars($error) : '';
$hayFiltros = !empty($hayFiltros);
?>

<section class="hero-search">
    <h2>Explora el catálogo y descubre qué está viendo la comunidad</h2>
    <form action="<?php echo $base; ?>/index.php" method="get" class="filter-bar">
        <input type="hidden" name="controller" value="PeliculaController">
        <input type="hidden" name="action" value="index">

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

        <input type="number" name="anio" placeholder="Año (ej. 2024)" min="1888" max="2099" value="<?php echo $filtroAnio; ?>">

        <button type="submit">Filtrar</button>
    </form>
</section>

<?php if ($mensajeAlerta !== '') { ?>
    <div class="success"><?php echo $mensajeAlerta; ?></div>
<?php } ?>

<?php if ($errorAlerta !== '') { ?>
    <div class="error"><?php echo $errorAlerta; ?></div>
<?php } ?>

<?php if (!$hayFiltros && !empty($mejorValoradas)) { ?>
    <h2>Mejor Valoradas</h2>
    <div class="movies-grid" style="margin-bottom: 30px;">
        <?php foreach ($mejorValoradas as $pelicula) {
            include __DIR__ . '/card.php';
        } ?>
    </div>
<?php } ?>

<?php if (!$hayFiltros && !empty($recientes)) { ?>
    <h2>Añadidas Recientemente</h2>
    <div class="movies-grid" style="margin-bottom: 30px;">
        <?php foreach ($recientes as $pelicula) {
            include __DIR__ . '/card.php';
        } ?>
    </div>
<?php } ?>

<h2><?php echo $hayFiltros ? 'Resultados de búsqueda' : 'Catálogo Completo de Películas'; ?></h2>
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
            $loginAutorRaw = $rev['user_login'] ?? $rev['login'] ?? '';
            $loginAutor = htmlspecialchars($loginAutorRaw);
            $avatarRaw = $rev['user_foto'] ?? $rev['avatar'] ?? 'genericUser.png';
            $avatarAutor = htmlspecialchars(!empty($avatarRaw) ? $avatarRaw : 'genericUser.png');
            $idPelicula = intval($rev['pelicula_id']);
            $tituloPelicula = htmlspecialchars($rev['pelicula_titulo']);
            $estrellas = str_repeat('★', intval(round(floatval($rev['puntuacion']))));
            $notaNumerica = number_format(floatval($rev['puntuacion']), 1);
            $textoResena = $rev['comentario'] ?? '';
        ?>
            <article class="review-card">
                <div class="review-header">
                    <span class="author-link">
                        <img src="<?php echo $base; ?>/media/img/<?php echo $avatarAutor; ?>" alt="Avatar">
                        <strong>@<?php echo $loginAutor; ?></strong>
                    </span>
                    <span>
                        vio <a href="<?php echo $base; ?>/index.php?controller=PeliculaController&action=show&id=<?php echo $idPelicula; ?>"><strong><?php echo $tituloPelicula; ?></strong></a>
                    </span>
                    <span class="rating-stars"><?php echo $estrellas; ?> (<?php echo $notaNumerica; ?>/5)</span>
                </div>

                <?php if ($textoResena !== '') {
                    $resumenTexto = mb_strimwidth($textoResena, 0, 220, '...');
                ?>
                    <p><?php echo nl2br(htmlspecialchars($resumenTexto)); ?></p>
                <?php } ?>
            </article>
        <?php } ?>
    </div>
<?php } ?>