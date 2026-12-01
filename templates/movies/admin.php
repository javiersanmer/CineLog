<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$mensajeAlerta = !empty($mensaje) ? htmlspecialchars($mensaje) : '';
$errorAlerta = !empty($error) ? htmlspecialchars($error) : '';
?>

<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 16px;">
    <h2>Gestión del Catálogo de Películas</h2>
    <a class="btn-action" href="<?php echo $base; ?>/index.php?controller=PeliculaController&action=create">+ Nueva Película</a>
</div>

<?php if ($mensajeAlerta !== '') { ?>
    <div class="success"><?php echo $mensajeAlerta; ?></div>
<?php } ?>
<?php if ($errorAlerta !== '') { ?>
    <div class="error"><?php echo $errorAlerta; ?></div>
<?php } ?>

<?php if (empty($peliculas)) { ?>
    <p>No hay películas registradas en el catálogo.</p>
<?php } else { ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Director</th>
                <th>Año</th>
                <th>Género</th>
                <th>Media</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($peliculas as $p) {
                $idP = intval($p['id']);
            ?>
                <tr>
                    <td><?php echo $idP; ?></td>
                    <td>
                        <a href="<?php echo $base; ?>/index.php?controller=PeliculaController&action=show&id=<?php echo $idP; ?>">
                            <?php echo htmlspecialchars($p['titulo']); ?>
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($p['director']); ?></td>
                    <td><?php echo intval($p['anio']); ?></td>
                    <td><?php echo htmlspecialchars($p['genero']); ?></td>
                    <td>★ <?php echo number_format(floatval($p['media_puntuacion']), 1); ?></td>
                    <td>
                        <a class="btn-small" href="<?php echo $base; ?>/index.php?controller=PeliculaController&action=edit&id=<?php echo $idP; ?>">Editar</a>
                        <form action="<?php echo $base; ?>/index.php?controller=PeliculaController&action=destroy&id=<?php echo $idP; ?>"
                              method="post"
                              class="inline-form"
                              onsubmit="return confirm('¿Eliminar esta película y todas sus reseñas?');">
                            <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>
                            <button type="submit" class="btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php } ?>