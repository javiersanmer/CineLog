<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$estaAutenticado = \PlantillaAW\Seguridad\Seguridad::estaAutenticado();
$loginActual = $estaAutenticado ? \PlantillaAW\Seguridad\Seguridad::getLogin() : '';
$esAdmin = (\PlantillaAW\Seguridad\Seguridad::getRol() === 'admin');
?>

<?php if (empty($resenas)) { ?>
    <p>Nadie ha escrito una reseña para esta película todavía. ¡Sé el primero!</p>
<?php } else { ?>
    <div class="reviews-list">
        <?php foreach ($resenas as $rev) {
            $idResena = intval($rev['id']);
            $loginAutorRaw = $rev['user_login'] ?? $rev['login'] ?? '';
            $loginAutor = htmlspecialchars($loginAutorRaw);
            $avatarRaw = $rev['user_foto'] ?? $rev['avatar'] ?? 'genericUser.png';
            $avatarAutor = htmlspecialchars(!empty($avatarRaw) ? $avatarRaw : 'genericUser.png');
            $notaNumerica = number_format(floatval($rev['puntuacion']), 1);
            $fechaVista = !empty($rev['fecha_vista']) ? date('d/m/Y', strtotime($rev['fecha_vista'])) : 'Sin fecha';
            $textoResena = $rev['comentario'] ?? '';

            $esAutor = $estaAutenticado && ($loginActual === $loginAutorRaw);
            $puedeEliminar = ($esAutor || $esAdmin);
        ?>
            <article class="review-card">
                <div class="review-header">
                    <span class="author-link">
                        <img src="<?php echo $base; ?>/media/img/<?php echo $avatarAutor; ?>" alt="Avatar">
                        <strong>@<?php echo $loginAutor; ?></strong>
                    </span>
                    <span class="rating-stars">★ <?php echo $notaNumerica; ?> / 5</span>
                    <span class="review-date">Vista el <?php echo $fechaVista; ?></span>
                </div>

                <?php if ($textoResena !== '') { ?>
                    <p><?php echo nl2br(htmlspecialchars($textoResena)); ?></p>
                <?php } ?>

                <?php if ($puedeEliminar) { ?>
                    <div class="review-actions">
                        <?php if ($esAutor) { ?>
                            <a class="btn-small" href="<?php echo $base; ?>/index.php?controller=ResenaController&action=edit&id=<?php echo $idResena; ?>">
                                Editar
                            </a>
                        <?php } ?>
                        <form action="<?php echo $base; ?>/index.php?controller=ResenaController&action=destroy&id=<?php echo $idResena; ?>"
                              method="post"
                              class="inline-form"
                              onsubmit="return confirm('¿Eliminar esta reseña?');">
                            <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>
                            <button type="submit" class="btn-danger">Eliminar</button>
                        </form>
                    </div>
                <?php } ?>
            </article>
        <?php } ?>
    </div>
<?php } ?>