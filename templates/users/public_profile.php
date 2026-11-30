<?php
use PlantillaAW\Seguridad\Seguridad;

$base = defined('RUTA_APP') ? RUTA_APP : '';
$loginPerfil = htmlspecialchars($perfil['login']);
$avatarPerfil = htmlspecialchars(!empty($perfil['avatar']) ? $perfil['avatar'] : 'genericUser.png');
$nombreCompleto = htmlspecialchars(trim(($perfil['name'] ?? '') . ' ' . ($perfil['surname1'] ?? '')));
$bioRaw = $perfil['biografia'] ?? $perfil['bio'] ?? '';
$bioTexto = !empty($bioRaw) ? nl2br(htmlspecialchars($bioRaw)) : 'Este cinéfilo aún no ha escrito su biografía.';
$esPropio = Seguridad::estaAutenticado() && (Seguridad::getLogin() === $perfil['login']);
?>

<section class="profile-header-card">
    <img src="<?php echo $base; ?>/media/img/<?php echo $avatarPerfil; ?>"
         alt="Avatar de <?php echo $loginPerfil; ?>"
         class="profile-avatar-lg">

    <div class="profile-bio-info">
        <h2><?php echo $nombreCompleto; ?> <small>(@<?php echo $loginPerfil; ?>)</small></h2>
        <p class="bio-text"><?php echo $bioTexto; ?></p>

        <div class="profile-stats">
            <span><strong><?php echo count($resenasUsuario); ?></strong> películas registradas</span>
            <span><strong><?php echo count($watchlistUsuario); ?></strong> en Watchlist</span>
        </div>

        <?php if ($esPropio) { ?>
            <a class="btn-small" href="<?php echo $base; ?>/index.php?ruta=perfil/editar">Editar mi perfil y avatar</a>
        <?php } ?>
    </div>
</section>

<h3>Watchlist de @<?php echo $loginPerfil; ?></h3>
<?php if (empty($watchlistUsuario)) { ?>
    <p>No tiene películas pendientes en su lista.</p>
<?php } else { ?>
    <div class="movies-grid">
        <?php foreach ($watchlistUsuario as $pelicula) {
            include dirname(__DIR__) . '/movies/card.php';
        } ?>
    </div>
<?php } ?>

<h3 style="margin-top: 30px;">Diario de Visionado y Reseñas</h3>
<?php if (empty($resenasUsuario)) { ?>
    <p>Todavía no ha registrado ninguna película vista.</p>
<?php } else { ?>
    <div class="reviews-list">
        <?php foreach ($resenasUsuario as $rev) { ?>
            <article class="review-card">
                <div class="review-header">
                    <a href="<?php echo $base; ?>/index.php?ruta=pelicula/<?php echo (int)$rev['pelicula_id']; ?>">
                        <strong><?php echo htmlspecialchars($rev['pelicula_titulo']); ?></strong>
                    </a>
                    <span class="rating-stars">★ <?php echo number_format((float)$rev['puntuacion'], 1); ?> / 5</span>
                    <span class="review-date">Vista el <?php echo date('d/m/Y', strtotime($rev['fecha_vista'])); ?></span>
                </div>
                <?php if (!empty($rev['comentario'])) { ?>
                    <p><?php echo nl2br(htmlspecialchars($rev['comentario'])); ?></p>
                <?php } ?>
            </article>
        <?php } ?>
    </div>
<?php } ?>