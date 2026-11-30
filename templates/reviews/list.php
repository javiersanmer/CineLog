<?php
use PlantillaAW\Seguridad\Seguridad;

$base = defined('RUTA_APP') ? RUTA_APP : '';
$estaAutenticado = Seguridad::estaAutenticado();
$loginActual = $estaAutenticado ? Seguridad::getLogin() : '';
$esAdmin = (Seguridad::getRol() === 'admin');
?>

<?php if (empty($resenas)) { ?>
    <p>Nadie ha escrito una reseña para esta película todavía. ¡Sé el primero!</p>
<?php } else { ?>
    <div class="reviews-list">
        <?php foreach ($resenas as $rev) {
            $idResena = (int)$rev['id'];
            $loginAutor = htmlspecialchars($rev['login']);
            $loginUrl = urlencode($rev['login']);
            $avatarAutor = htmlspecialchars(!empty($rev['avatar']) ? $rev['avatar'] : 'genericUser.png');
            $notaNumerica = number_format((float)$rev['puntuacion'], 1);
            $fechaVista = date('d/m/Y', strtotime($rev['fecha_vista']));
            $textoResena = $rev['comentario'] ?? '';
            $tieneSpoilers = !empty($rev['spoiler']);

            $esAutor = $estaAutenticado && ($loginActual === $rev['login']);
            $puedeEliminar = ($esAutor || $esAdmin);
        ?>
            <article class="review-card">
                <div class="review-header">
                    <a href="<?php echo $base; ?>/index.php?ruta=usuario/<?php echo $loginUrl; ?>" class="author-link">
                        <img src="<?php echo $base; ?>/media/img/<?php echo $avatarAutor; ?>" alt="Avatar">
                        <strong>@<?php echo $loginAutor; ?></strong>
                    </a>
                    <span class="rating-stars">★ <?php echo $notaNumerica; ?> / 5</span>
                    <span class="review-date">Vista el <?php echo $fechaVista; ?></span>
                </div>

                <?php if ($textoResena !== '') { ?>
                    <?php if ($tieneSpoilers) { ?>
                        <details class="spoiler-box">
                            <summary>Contiene spoilers (clic para mostrar)</summary>
                            <p><?php echo nl2br(htmlspecialchars($textoResena)); ?></p>
                        </details>
                    <?php } else { ?>
                        <p><?php echo nl2br(htmlspecialchars($textoResena)); ?></p>
                    <?php } ?>
                <?php } ?>

                <?php if ($puedeEliminar) { ?>
                    <div class="review-actions">
                        <?php if ($esAutor) { ?>
                            <a class="btn-small" href="<?php echo $base; ?>/index.php?ruta=resena/editar/<?php echo $idResena; ?>">
                                Editar
                            </a>
                        <?php } ?>
                        <form action="<?php echo $base; ?>/index.php?ruta=resena/eliminar/<?php echo $idResena; ?>"
                              method="post"
                              class="inline-form"
                              onsubmit="return confirm('¿Eliminar esta reseña?');">
                            <button type="submit" class="btn-danger">Eliminar</button>
                        </form>
                    </div>
                <?php } ?>
            </article>
        <?php } ?>
    </div>
<?php } ?>