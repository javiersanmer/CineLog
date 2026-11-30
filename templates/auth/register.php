<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$errores = $errores ?? [];
$valores = $valores ?? [];
?>

<div class="form-box">
    <h2>Crear Cuenta en CineLog</h2>

    <?php if (!empty($errores)) { ?>
        <div class="error">
            <?php foreach ($errores as $msgError) { ?>
                <div><?php echo htmlspecialchars($msgError); ?></div>
            <?php } ?>
        </div>
    <?php } ?>

    <form action="<?php echo $base; ?>/index.php?controller=AuthController&action=register"
          method="post"
          class="card-form"
          onsubmit="return validateForm(this, { login: '/^[a-zA-Z0-9_]{3,50}$/' });">
        <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>

        <label for="login">Nombre de usuario *</label>
        <input type="text" name="login" id="login" value="<?php echo htmlspecialchars($valores['login'] ?? ''); ?>" required>

        <label for="name">Nombre *</label>
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($valores['name'] ?? ''); ?>" required>

        <div class="form-row">
            <div>
                <label for="surname1">Primer Apellido *</label>
                <input type="text" name="surname1" id="surname1" value="<?php echo htmlspecialchars($valores['surname1'] ?? ''); ?>" required>
            </div>
            <div>
                <label for="surname2">Segundo Apellido</label>
                <input type="text" name="surname2" id="surname2" value="<?php echo htmlspecialchars($valores['surname2'] ?? ''); ?>">
            </div>
        </div>

        <label for="email">Correo Electrónico *</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($valores['email'] ?? ''); ?>" required>

        <label for="password">Contraseña (mínimo 4 caracteres) *</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Registrarme</button>
    </form>

    <p>¿Ya tienes una cuenta? <a href="<?php echo $base; ?>/index.php?controller=AuthController&action=loginForm">Inicia sesión aquí</a>.</p>
</div>