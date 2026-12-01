<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$mensajeAlerta = !empty($mensaje) ? htmlspecialchars($mensaje) : '';
$errorAlerta = !empty($error) ? htmlspecialchars($error) : '';
$avatarRaw = $usuario['foto_perfil'] ?? $usuario['avatar'] ?? 'genericUser.png';
$avatar = htmlspecialchars(!empty($avatarRaw) ? $avatarRaw : 'genericUser.png');
?>

<div class="form-box">
    <h2>Editar Mi Perfil</h2>

    <?php if ($mensajeAlerta !== '') { ?>
        <div class="success"><?php echo $mensajeAlerta; ?></div>
    <?php } ?>
    <?php if ($errorAlerta !== '') { ?>
        <div class="error"><?php echo $errorAlerta; ?></div>
    <?php } ?>

    <div class="profile-preview">
        <img src="<?php echo $base; ?>/media/img/<?php echo $avatar; ?>" alt="Avatar actual">
        <div>
            <p><strong>Usuario:</strong> @<?php echo htmlspecialchars($usuario['login']); ?></p>
            <p><strong>Rol:</strong> <?php echo htmlspecialchars($usuario['rol']); ?></p>
        </div>
    </div>

    <form action="<?php echo $base; ?>/index.php?controller=UserController&action=updateProfile"
          method="post"
          enctype="multipart/form-data"
          class="card-form">
        <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>

        <label for="name">Nombre *</label>
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($usuario['name']); ?>" required>

        <label for="surname1">Primer Apellido *</label>
        <input type="text" name="surname1" id="surname1" value="<?php echo htmlspecialchars($usuario['surname1']); ?>" required>

        <label for="surname2">Segundo Apellido</label>
        <input type="text" name="surname2" id="surname2" value="<?php echo htmlspecialchars($usuario['surname2'] ?? ''); ?>">

        <label for="email">Correo Electrónico *</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>

        <label for="biografia">Biografía cinematográfica</label>
        <textarea name="biografia" id="biografia" rows="3" placeholder="Tus directores favoritos, géneros preferidos..."><?php echo htmlspecialchars($usuario['biografia'] ?? $usuario['bio'] ?? ''); ?></textarea>

        <label for="avatar">Nueva foto de perfil (se recortará a 300x300 px)</label>
        <input type="file" name="avatar" id="avatar" accept="image/png,image/jpeg,image/webp">

        <label for="password">Nueva Contraseña (dejar en blanco para no cambiar)</label>
        <input type="password" name="password" id="password">

        <button type="submit">Guardar Perfil</button>
    </form>
</div>