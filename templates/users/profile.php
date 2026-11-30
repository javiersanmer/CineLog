<div class="form-box">
    <h2>Editar Mi Perfil</h2>

    <?php if (!empty($mensaje)): ?>
        <div class="success"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="profile-preview">
        <img src="<?= RUTA_APP ?>/media/img/<?= htmlspecialchars($usuario['avatar'] ?: 'genericUser.png') ?>" alt="Avatar actual">
        <div>
            <p><strong>Usuario:</strong> @<?= htmlspecialchars($usuario['login']) ?></p>
            <p><strong>Rol:</strong> <?= htmlspecialchars($usuario['rol']) ?></p>
        </div>
    </div>

    <form action="<?= RUTA_APP ?>/index.php?controller=UserController&action=updateProfile"
          method="post"
          enctype="multipart/form-data"
          class="card-form">
        <label for="name">Nombre *</label>
        <input type="text" name="name" id="name" value="<?= htmlspecialchars($usuario['name']) ?>" required>

        <label for="surname1">Primer Apellido *</label>
        <input type="text" name="surname1" id="surname1" value="<?= htmlspecialchars($usuario['surname1']) ?>" required>

        <label for="surname2">Segundo Apellido</label>
        <input type="text" name="surname2" id="surname2" value="<?= htmlspecialchars($usuario['surname2'] ?? '') ?>">

        <label for="email">Correo Electrónico *</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>

        <label for="bio">Biografía cinematográfica</label>
        <textarea name="bio" id="bio" rows="3" placeholder="Tus directores favoritos, géneros preferidos..."><?= htmlspecialchars($usuario['bio'] ?? '') ?></textarea>

        <label for="avatar">Nueva foto de perfil (se recortará a 300x300 px)</label>
        <input type="file" name="avatar" id="avatar" accept="image/png,image/jpeg,image/webp">

        <label for="password">Nueva Contraseña (dejar en blanco para no cambiar)</label>
        <input type="password" name="password" id="password">

        <button type="submit">Guardar Perfil</button>
    </form>
</div>