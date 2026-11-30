<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$mensajeAlerta = !empty($mensaje) ? htmlspecialchars($mensaje) : '';
?>

<h2>Moderación de Reseñas de la Comunidad</h2>

<?php if ($mensajeAlerta !== '') { ?>
    <div class="success"><?php echo $mensajeAlerta; ?></div>
<?php } ?>

<?php if (empty($resenas)) { ?>
    <p>No hay reseñas publicadas actualmente.</p>
<?php } else { ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Película</th>
                <th>Nota</th>
                <th>Comentario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resenas as $rev) {
                $idR = intval($rev['id']);
                $idP = intval($rev['pelicula_id']);
            ?>
                <tr>
                    <td><?php echo $idR; ?></td>
                    <td>@<?php echo htmlspecialchars($rev['user_login']); ?></td>
                    <td>
                        <a href="<?php echo $base; ?>/index.php?controller=PeliculaController&action=show&id=<?php echo $idP; ?>">
                            <?php echo htmlspecialchars($rev['pelicula_titulo']); ?>
                        </a>
                    </td>
                    <td>★ <?php echo number_format(floatval($rev['puntuacion']), 1); ?></td>
                    <td><?php echo htmlspecialchars(mb_strimwidth($rev['comentario'] ?? '', 0, 120, '...')); ?></td>
                    <td>
                        <form action="<?php echo $base; ?>/index.php?controller=ResenaController&action=destroy&id=<?php echo $idR; ?>"
                              method="post"
                              class="inline-form"
                              onsubmit="return confirm('¿Eliminar esta reseña por moderación?');">
                            <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>
                            <input type="hidden" name="desde_admin" value="1">
                            <button type="submit" class="btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php } ?>