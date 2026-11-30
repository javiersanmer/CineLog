<?php 

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= RUTA_APP ?? '' ?>/css/styles.css">
    <title><?= htmlspecialchars($titulo ?? 'CineLog - Tu diario cinematográfico') ?></title>
    <script src="<?= htmlspecialchars($rutaScript ?? ((RUTA_APP ?? '') . '/js/script.js')) ?>"></script>
</head>
<body>
    <header class="main-header">
        <div class="header-brand">
            <h1><a href="<?= RUTA_APP ?? '' ?>/index.php"><?= htmlspecialchars($cabecera ?? 'CineLog') ?></a></h1>
        </div>
        <nav aria-label="Navegación principal">
            <ul>
                <?= $menu ?? '' ?>
            </ul>
        </nav>
    </header>

    <main class="container">
        <?= $contenidoPrincipalVista ?? '' ?>
    </main>

    <footer class="main-footer">
        <p>&copy; <?= htmlspecialchars($pie ?? 'CineLog - Arquitectura MVC en PHP') ?></p>
    </footer>
</body>
</html>