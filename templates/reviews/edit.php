<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$idResena = intval($resena['id']);
$idPelicula = intval($resena['pelicula_id']);
$tituloPelicula = htmlspecialchars($pelicula['titulo'] ?? 'Película');
$errorAlerta = !empty($error) ? htmlspecialchars($error) : '';
$fechaVista = htmlspecialchars(!empty($resena['fecha_vista']) ? $resena['fecha_vista'] : date('Y-m-d'));
$textoResena = htmlspecialchars($resena['comentario'] ?? '');
?>

<div class="form-box">
    <h2>Editar Reseña de "<?php echo $tituloPelicula; ?>"</h2>

    <?php if ($errorAlerta !== '') { ?>
        <div class="error"><?php echo $errorAlerta; ?></div>
    <?php } ?>

    <form action="<?php echo $base; ?>/index.php?controller=ResenaController&action=update&id=<?php echo $idResena; ?>" method="post" class="card-form">
        <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>

        <label for="puntuacion">Puntuación (1 a 5 estrellas) *</label>
        <select name="puntuacion" id="puntuacion" required>
            <?php foreach ([5, 4.5, 4, 3.5, 3, 2.5, 2, 1.5, 1] as $val) {
                $selected = (floatval($resena['puntuacion']) === floatval($val)) ? 'selected' : '';
            ?>
                <option value="<?php echo $val; ?>" <?php echo $selected; ?>>
                    ★ <?php echo number_format($val, 1); ?>
                </option>
            <?php } ?>
        </select>

        <label for="fecha_vista">Fecha de visionado *</label>
        <input type="date" name="fecha_vista" id="fecha_vista" value="<?php echo $fechaVista; ?>" required>

        <label for="comentario">Crítica / Reseña</label>
        <textarea name="comentario" id="comentario" rows="5"><?php echo $textoResena; ?></textarea>

        <button type="submit">Guardar cambios</button>
    </form>

    <p><a href="<?php echo $base; ?>/index.php?controller=PeliculaController&action=show&id=<?php echo $idPelicula; ?>">&larr; Volver a la película</a></p>
</div>