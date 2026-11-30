<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$mensajeAlerta = !empty($mensaje) ? htmlspecialchars($mensaje) : '';
$errorAlerta = !empty($error) ? htmlspecialchars($error) : '';
?>

<h2>Gestión de Usuarios</h2>

<?php if ($mensajeAlerta !== '') { ?>
    <div class="success"><?php echo $mensajeAlerta; ?></div>
<?php } ?>
<?php if ($errorAlerta !== '') { ?>
    <div class="error"><?php echo $errorAlerta; ?></div>
<?php } ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Login</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usuarios as $u) {
            $idU = intval($u['id']);
            $activo = !empty($u['active']);
        ?>
            <tr>
                <td><?php echo $idU; ?></td>
                <td>@<?php echo htmlspecialchars($u['login']); ?></td>
                <td><?php echo htmlspecialchars(trim($u['name'] . ' ' . $u['surname1'])); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td>
                    <form action="<?php echo $base; ?>/index.php?controller=UserController&action=changeRole&id=<?php echo $idU; ?>"
                          method="post"
                          class="inline-form">
                        <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>
                        <select name="rol" style="width: auto; margin: 0;" onchange="this.form.submit()">
                            <option value="user" <?php echo ($u['rol'] === 'user') ? 'selected' : ''; ?>>user</option>
                            <option value="admin" <?php echo ($u['rol'] === 'admin') ? 'selected' : ''; ?>>admin</option>
                        </select>
                    </form>
                </td>
                <td><?php echo $activo ? 'Activo' : 'Suspendido'; ?></td>
                <td>
                    <form action="<?php echo $base; ?>/index.php?controller=UserController&action=toggleActive&id=<?php echo $idU; ?>"
                          method="post"
                          class="inline-form">
                        <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>
                        <button type="submit" class="<?php echo $activo ? 'btn-danger' : 'btn-small'; ?>">
                            <?php echo $activo ? 'Suspender' : 'Activar'; ?>
                        </button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>