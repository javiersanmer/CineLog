<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$mensajeAlerta = !empty($mensaje) ? htmlspecialchars($mensaje) : '';
?>

<h2>Mi Watchlist (Películas pendientes por ver)</h2>

<?php if ($mensajeAlerta !== '') { ?>
    <div class="success"><?php echo $mensajeAlerta; ?></div>
<?php } ?>

<?php if (empty($peliculas)) { ?>
    <p>Tu Watchlist está vacía. Explora el <a href="<?php echo $base; ?>/index.php">catálogo de películas</a> para añadir títulos pendientes.</p>
<?php } else { ?>
    <div class="movies-grid">
        <?php foreach ($peliculas as $pelicula) {
            $pelicula['en_watchlist'] = true;
            include dirname(__DIR__) . '/movies/card.php';
        } ?>
    </div>
<?php } ?>
