<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$errores = $errores ?? [];
$idPelicula = intval($pelicula['id']);
$posterActual = htmlspecialchars(!empty($pelicula['poster']) ? $pelicula['poster'] : 'defaultPoster.png');
$generosSugeridos = ['Acción', 'Animación', 'Ciencia Ficción', 'Comedia', 'Drama', 'Suspense', 'Terror'];
if (!empty($pelicula['genero']) && !in_array($pelicula['genero'], $generosSugeridos)) {
    $generosSugeridos[] = $pelicula['genero'];
}
?>

<div class="form-box">
    <h2>Editar Película</h2>

    <?php if (!empty($errores)) { ?>
        <div class="error">
            <?php foreach ($errores as $msgError) { ?>
                <div><?php echo htmlspecialchars($msgError); ?></div>
            <?php } ?>
        </div>
    <?php } ?>

    <form action="<?php echo $base; ?>/index.php?controller=PeliculaController&action=update&id=<?php echo $idPelicula; ?>"
          method="post"
          enctype="multipart/form-data"
          class="card-form"
          onsubmit="return validateForm(this, { anio: '/^(18|19|20)\\d{2}$/' });">
        <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>

        <label for="titulo">Título *</label>
        <input type="text" name="titulo" id="titulo" value="<?php echo htmlspecialchars($pelicula['titulo'] ?? ''); ?>" required>

        <label for="director">Director *</label>
        <input type="text" name="director" id="director" value="<?php echo htmlspecialchars($pelicula['director'] ?? ''); ?>" required>

        <div class="form-row">
            <div>
                <label for="anio">Año de estreno *</label>
                <input type="number" name="anio" id="anio" min="1888" max="2099" value="<?php echo htmlspecialchars($pelicula['anio'] ?? ''); ?>" required>
            </div>

            <div>
                <label for="genero">Género *</label>
                <select name="genero" id="genero" required>
                    <?php foreach ($generosSugeridos as $g) {
                        $sel = (($pelicula['genero'] ?? '') === $g) ? 'selected' : '';
                    ?>
                        <option value="<?php echo htmlspecialchars($g); ?>" <?php echo $sel; ?>>
                            <?php echo htmlspecialchars($g); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <p>Póster actual:</p>
        <img src="<?php echo $base; ?>/media/img/<?php echo $posterActual; ?>" alt="Póster actual" style="max-width: 140px; border-radius: 6px; margin-bottom: 10px;">

        <label for="poster">Cambiar póster (opcional, se redimensionará a 400x600 px)</label>
        <input type="file" name="poster" id="poster" accept="image/png,image/jpeg,image/webp">

        <label for="sinopsis">Sinopsis</label>
        <textarea name="sinopsis" id="sinopsis" rows="5"><?php echo htmlspecialchars($pelicula['sinopsis'] ?? ''); ?></textarea>

        <button type="submit">Actualizar Película</button>
    </form>

    <p><a href="<?php echo $base; ?>/index.php?controller=PeliculaController&action=show&id=<?php echo $idPelicula; ?>">&larr; Volver a la ficha</a></p>
</div>