<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
$errorAlerta = !empty($error) ? htmlspecialchars($error) : '';
$mensajeAlerta = !empty($mensaje) ? htmlspecialchars($mensaje) : '';
?>

<div class="form-box">
    <h2>Iniciar Sesión en CineLog</h2>

    <?php if ($mensajeAlerta !== '') { ?>
        <div class="success"><?php echo $mensajeAlerta; ?></div>
    <?php } ?>

    <?php if ($errorAlerta !== '') { ?>
        <div class="error"><?php echo $errorAlerta; ?></div>
    <?php } ?>

    <form action="<?php echo $base; ?>/index.php?controller=AuthController&action=login" method="post" class="card-form">
        <?php echo \PlantillaAW\Seguridad\Seguridad::csrfField(); ?>

        <label for="login">Usuario *</label>
        <input type="text" name="login" id="login" required>

        <label for="password">Contraseña *</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Entrar</button>
    </form>

    <p>¿No tienes cuenta todavía? <a href="<?php echo $base; ?>/index.php?controller=AuthController&action=registerForm">Regístrate aquí</a>.</p>
</div>