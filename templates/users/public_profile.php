<?php
use PlantillaAW\Seguridad\Seguridad;

$base = defined('RUTA_APP') ? RUTA_APP : '';
$loginPerfil = htmlspecialchars($perfil['login']);
$avatarPerfil = htmlspecialchars(!empty($perfil['avatar']) ? $perfil['avatar'] : 'genericUser.png');
$nombreCompleto = htmlspecialchars(trim(($perfil['name'] ?? '') . ' ' . ($perfil['surname1'] ?? '')));
$biografia = !empty($perfil['bio'])
    ? nl2br(htmlspecialchars($perfil['bio']))
    : 'Este cinéfilo aún no ha escrito su biografía.';

$totalResenas = count($resenasUsuario);
$totalWatchlist = count($watchlistUsuario);
$esPropioPerfil = Seguridad::estaAutenticado() && (Seguridad::getLogin() === $perfil['login']);
?>

<section class="profile-header-card">
    <img src="<?php echo $base; ?>/media/img/<?php echo $avatarPerfil; ?>"
         alt="Avatar de <?php echo $loginPerfil; ?>"
         class="profile-avatar-lg">

    <div class="profile-bio-info">
        <h2><?php echo $nombreCompleto; ?> <small>(@<?php echo $loginPerfil; ?>)</small></h2>
        <p class="bio-text"><?php echo $biografia; ?></p>

        <div class="profile-stats">
            <span><strong><?php echo $totalResenas; ?></strong> películas registradas</span>
            <span><strong><?php echo $totalWatchlist; ?></strong> en Watchlist</span>
        </div>

        <?php if ($esPropioPerfil) { ?>
            <a class="btn-small" href="<?php echo $base; ?>/index.php?controller=UserController&action=profile">
                Editar mi perfil y avatar
            </a>
        <?php } ?>
    </div>
</section>

<h3>Watchlist de @<?php echo $loginPerfil; ?></h3>
<?php if (empty($watchlistUsuario)) { ?>
    <p>No tiene películas pendientes en su lista.</p>
<?php } else { ?>
    <div class="movies-grid">
        <?php foreach ($watchlistUsuario as $pelicula) {
            include dirname(__DIR__) . '/movies/_card.php';
        } ?>
    </div>
<?php } ?>

<h3 style="margin-top: 30px;">Diario de Visionado y Reseñas</h3>
<?php if (empty($resenasUsuario)) { ?>
    <p>Todavía no ha registrado ninguna película vista.</p>
<?php } else { ?>
    <div class="reviews-list">
        <?php foreach ($resenasUsuario as $rev) {
            $idPelicula = (int)$rev['movie_id'];
            $tituloPelicula = htmlspecialchars($rev['movie_title']);
            $notaNumerica = number_format((float)$rev['rating'], 1);
            $fechaVista = date('d/m/Y', strtotime($rev['watched_date']));
            $textoResena = $rev['review_text'] ?? '';
        ?>
            <article class="review-card">
                <div class="review-header">
                    <a href="<?php echo $base; ?>/index.php?controller=MovieController&action=show&id=<?php echo $idPelicula; ?>">
                        <strong><?php echo $tituloPelicula; ?></strong>
                    </a>
                    <span class="rating-stars">★ <?php echo $notaNumerica; ?> / 5</span>
                    <span class="review-date">Vista el <?php echo $fechaVista; ?></span>
                </div>
                <?php if ($textoResena !== '') { ?>
                    <p><?php echo nl2br(htmlspecialchars($textoResena)); ?></p>
                <?php } ?>
            </article>
        <?php } ?>
    </div>
<?php } ?>