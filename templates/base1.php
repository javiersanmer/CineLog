<?php
$base = defined('RUTA_APP') ? RUTA_APP : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo $base; ?>/css/styles.css">
    <title><?php echo htmlspecialchars($titulo ?? 'CineLog - Tu diario cinematográfico'); ?></title>
    <script src="<?php echo htmlspecialchars($rutaScript ?? ($base . '/js/script.js')); ?>"></script>
</head>
<body>
    <header class="main-header">
        <div class="header-brand">
            <h1><a href="<?php echo $base; ?>/index.php"><?php echo htmlspecialchars($cabecera ?? 'CineLog'); ?></a></h1>
        </div>
        <nav aria-label="Navegación principal">
            <ul>
                <?php echo $menu ?? ''; ?>
            </ul>
        </nav>
    </header>

    <main class="container">
        <?php
        if (isset($rutaVista) && file_exists($rutaVista)) {
            include $rutaVista;
        } else {
            echo $contenidoPrincipalVista ?? '';
        }
        ?>
    </main>

    <footer class="main-footer">
        <p>&copy; <?php echo htmlspecialchars($pie ?? 'CineLog - Arquitectura MVC en PHP'); ?></p>
    </footer>
</body>
</html>