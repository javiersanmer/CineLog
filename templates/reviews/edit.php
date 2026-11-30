<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$tituloPelicula = htmlspecialchars($pelicula['title'] ?? 'Película');
$errorAlerta = !empty($error) ? htmlspecialchars($error) : '';

$idResena = (int)$resena['id'];
$idPelicula = (int)$resena['movie_id'];
$puntuacionActual = (float)$resena['rating'];
$fechaVisionado = htmlspecialchars($resena['watched_date']);
$textoResena = htmlspecialchars($resena['review_text'] ?? '');
$tieneSpoilers = !empty($resena['has_spoilers']) ? 'checked' : '';
$puntuaciones = [5, 4.5, 4, 3.5, 3, 2.5, 2, 1.5, 1];
?>

<div class="form-box">
    <h2>Editar Reseña de "<?php echo $tituloPelicula; ?>"</h2>

    <?php if ($errorAlerta !== '') { ?>
        <div class="error"><?php echo $errorAlerta; ?></div>
    <?php } ?>

    <form action="<?php echo $base; ?>/index.php?controller=ReviewController&action=update&id=<?php echo $idResena; ?>" method="post" class="card-form">
        <label for="rating">Puntuación (1 a 5 estrellas) *</label>
        <select name="rating" id="rating" required>
            <?php foreach ($puntuaciones as $val) {
                $seleccionado = ($puntuacionActual === (float)$val) ? 'selected' : '';
                $etiquetaNota = number_format($val, 1);
            ?>
                <option value="<?php echo $val; ?>" <?php echo $seleccionado; ?>>
                    ★ <?php echo $etiquetaNota; ?>
                </option>
            <?php } ?>
        </select>

        <label for="watched_date">Fecha de visionado *</label>
        <input type="date" name="watched_date" id="watched_date" value="<?php echo $fechaVisionado; ?>" required>

        <label for="review_text">Crítica / Reseña</label>
        <textarea name="review_text" id="review_text" rows="5"><?php echo $textoResena; ?></textarea>

        <label class="checkbox-label">
            <input type="checkbox" name="has_spoilers" value="1" <?php echo $tieneSpoilers; ?>>
            Contiene spoilers
        </label>

        <button type="submit">Guardar cambios</button>
    </form>

    <p>
        <a href="<?php echo $base; ?>/index.php?controller=MovieController&action=show&id=<?php echo $idPelicula; ?>">
            &larr; Volver a la película
        </a>
    </p>
</div>