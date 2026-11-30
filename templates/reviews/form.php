<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$idPelicula = (int)$pelicula['id'];
$fechaHoy = date('Y-m-d');
?>

<form action="<?php echo $base; ?>/index.php?ruta=resena/crear"
      method="post"
      class="card-form"
      onsubmit="return validateForm(this, { puntuacion: '/^(1|1\\.5|2|2\\.5|3|3\\.5|4|4\\.5|5)$/' });">
    <input type="hidden" name="pelicula_id" value="<?php echo $idPelicula; ?>">

    <div class="form-row">
        <div>
            <label for="puntuacion">Puntuación (1 a 5 estrellas) *</label>
            <select name="puntuacion" id="puntuacion" required>
                <option value="5">★★★★★ (5.0 - Obra maestra)</option>
                <option value="4.5">★★★★½ (4.5 - Excelente)</option>
                <option value="4">★★★★ (4.0 - Muy buena)</option>
                <option value="3.5">★★★½ (3.5 - Buena)</option>
                <option value="3">★★★ (3.0 - Entretenida)</option>
                <option value="2.5">★★½ (2.5 - Regular)</option>
                <option value="2">★★ (2.0 - Floja)</option>
                <option value="1.5">★½ (1.5 - Mala)</option>
                <option value="1">★ (1.0 - Muy mala)</option>
            </select>
        </div>

        <div>
            <label for="fecha_vista">Fecha de visionado *</label>
            <input type="date" name="fecha_vista" id="fecha_vista" value="<?php echo $fechaHoy; ?>" required>
        </div>
    </div>

    <label for="comentario">Crítica / Reseña (opcional)</label>
    <textarea name="comentario" id="comentario" rows="4" placeholder="Comparte tu opinión sobre la película..."></textarea>

    <label class="checkbox-label">
        <input type="checkbox" name="spoiler" value="1"> Esta reseña contiene spoilers
    </label>

    <button type="submit">Publicar en mi diario</button>
</form>