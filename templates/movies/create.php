<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$errores =$errores ?? [];
$valores =$valores ?? [];
$generosSugeridos = ['Acción', 'Animación', 'Ciencia Ficción', 'Comedia', 'Drama', 'Suspense', 'Terror'];
?>

<div class="form-box">
    <h2>Añadir Nueva Película</h2>

    <?php if (!empty($errores)) { ?>
        <div class="error">
            <?php foreach ($errores as$msgError) { ?>
                <div><?php echo htmlspecialchars($msgError); ?></div>
            <?php } ?>
        </div>
    <?php } ?>

    <form action="<?php echo $base; ?>/index.php?controller=PeliculaController&action=store"
          method="post"
          enctype="multipart/form-data"
          class="card-form"
          onsubmit="return validateForm(this, { anio: '/^(18|19|20)\\d{2}$/' });">
        <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>

        <label for="titulo">Título *</label>
        <input type="text" name="titulo" id="titulo" value="<?php echo htmlspecialchars($valores['titulo'] ?? ''); ?>" required>

        <label for="director">Director *</label>
        <input type="text" name="director" id="director" value="<?php echo htmlspecialchars($valores['director'] ?? ''); ?>" required>

        <div class="form-row">
            <div>
                <label for="anio">Año de estreno *</label>
                <input type="number" name="anio" id="anio" min="1888" max="2099" value="<?php echo htmlspecialchars($valores['anio'] ?? date('Y')); ?>" required>
            </div>

            <div>
                <label for="genero">Género *</label>
                <select name="genero" id="genero" required>
                    <?php foreach ($generosSugeridos as $g) {$sel = (($valores['genero'] ?? '') ===$g) ? 'selected' : '';
                    ?>
                        <option value="<?php echo htmlspecialchars($g); ?>" <?php echo $sel; ?>>
                            <?php echo htmlspecialchars($g); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <label for="poster">Póster (opcional, se redimensionará a 400x600 px)</label>
        <input type="file" name="poster" id="poster" accept="image/png,image/jpeg,image/webp">

        <label for="sinopsis">Sinopsis</label>
        <textarea name="sinopsis" id="sinopsis" rows="5"><?php echo htmlspecialchars($valores['sinopsis'] ?? ''); ?></textarea>

        <button type="submit">Guardar Película</button>
    </form>

    <p><a href="<?php echo $base; ?>/index.php?controller=PeliculaController&action=adminIndex">&larr; Volver a gestión de películas</a></p>
</div>