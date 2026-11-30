<form action="<?= RUTA_APP ?>/index.php?controller=ReviewController&action=store"
      method="post"
      class="card-form"
      onsubmit="return validateForm(this, { rating: '/^(1|1\\.5|2|2\\.5|3|3\\.5|4|4\\.5|5)$/' });">
    <input type="hidden" name="movie_id" value="<?= (int)$pelicula['id'] ?>">

    <div class="form-row">
        <div>
            <label for="rating">Puntuación (1 a 5 estrellas) *</label>
            <select name="rating" id="rating" required>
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
            <label for="watched_date">Fecha de visionado *</label>
            <input type="date" name="watched_date" id="watched_date" value="<?= date('Y-m-d') ?>" required>
        </div>
    </div>

    <label for="review_text">Crítica / Reseña (opcional)</label>
    <textarea name="review_text" id="review_text" rows="4" placeholder="Comparte tu opinión sobre la película..."></textarea>

    <label class="checkbox-label">
        <input type="checkbox" name="has_spoilers" value="1"> Esta reseña contiene spoilers
    </label>

    <button type="submit">Publicar en mi diario</button>
</form>