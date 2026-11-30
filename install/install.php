<?php
$autoloadPath = dirname(__DIR__) . '/vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
}
$configFile = dirname(__DIR__) . '/config/config.php';

// Bloquear acceso si la aplicación ya está instalada
if (file_exists($configFile)) {
    header('Location: ../index.php');
    exit();
}

$mensajeInstalacion = '';
$errorInstalacion = '';
$instalacionOk = false;

if (isset($_POST['install'])) {
    $host = trim(strval($_POST['host'] ?? ''));
    $user = trim(strval($_POST['user'] ?? ''));
    $passDB = strval($_POST['passDB'] ?? '');
    $nameDB = trim(strval($_POST['nameDB'] ?? ''));
    $portDB = intval($_POST['portDB'] ?? 3306);

    try {
        $conexion = new mysqli($host, $user, $passDB, $nameDB, $portDB);
    } catch (Exception $e) {
        $conexion = false;
    }

    if ($conexion === false || $conexion->connect_errno) {
        $errorInstalacion = "Error al conectar con la base de datos. Verifica los datos de conexión.";
    } else {
        $conexion->set_charset("utf8mb4");

        $hostEsc = addslashes($host);
        $userEsc = addslashes($user);
        $passEsc = addslashes($passDB);
        $nameEsc = addslashes($nameDB);

        // Genera config.php con detección dinámica de RUTA_APP
        $contenidoArchivoConfig = "<?php\n"
            . "define('DB_HOST', '$hostEsc');\n"
            . "define('DB_USER', '$userEsc');\n"
            . "define('DB_PASS', '$passEsc');\n"
            . "define('DB_NAME', '$nameEsc');\n"
            . "define('DB_PORT', $portDB);\n\n"
            . "\$rutaDetectada = rtrim(str_replace('\\\\', '/', dirname(\$_SERVER['SCRIPT_NAME'] ?? '')), '/');\n"
            . "if (substr(\$rutaDetectada, -8) === '/install') {\n"
            . "    \$rutaDetectada = substr(\$rutaDetectada, 0, -8);\n"
            . "}\n"
            . "define('RUTA_APP', \$rutaDetectada);\n";

        $dirConfig = dirname($configFile);
        if (!is_dir($dirConfig)) {
            @mkdir($dirConfig, 0755, true);
        }

        $fp = @fopen($configFile, "w");
        if ($fp === false) {
            $errorInstalacion = "No se pudo crear config/config.php. Verifica los permisos de escritura en la carpeta config/.<br>"
                . "Puedes crearlo manualmente con:<pre>" . htmlspecialchars($contenidoArchivoConfig) . "</pre>";
        } else {
            fwrite($fp, $contenidoArchivoConfig);
            fclose($fp);
            $mensajeInstalacion .= "Archivo de configuración creado con éxito.<br>";

            // Datos del primer usuario administrador
            $loginAdmin = trim(strval($_POST['login'] ?? ''));
            $nameAdmin = trim(strval($_POST['name'] ?? ''));
            $surname1Admin = trim(strval($_POST['surname1'] ?? ''));
            $mailAdmin = trim(strval($_POST['mail'] ?? ''));
            $passAdmin = password_hash(strval($_POST['pass'] ?? ''), PASSWORD_DEFAULT);

            $consultas = [];
            include_once('consultas.php');

            $todoOk = true;
            foreach ($consultas as $consulta) {
                if ($conexion->query($consulta) === false) {
                    $errorInstalacion = "Error en la consulta: " . htmlspecialchars($conexion->error);
                    $todoOk = false;
                    break;
                }
            }

            if ($todoOk) {
                $stmt = $conexion->prepare(
                    "INSERT INTO `users` (`login`, `name`, `surname1`, `surname2`, `email`, `foto_perfil`, `password`, `rol`, `active`)
                     VALUES (?, ?, ?, NULL, ?, 'genericUser.png', ?, 'admin', 1)
                     ON DUPLICATE KEY UPDATE `password` = VALUES(`password`), `rol` = 'admin', `active` = 1"
                );
                $stmt->bind_param('sssss', $loginAdmin, $nameAdmin, $surname1Admin, $mailAdmin, $passAdmin);

                if ($stmt->execute()) {
                    $mensajeInstalacion .= "Tablas y administrador creados correctamente. Instalación finalizada con éxito.";
                    $instalacionOk = true;
                } else {
                    $errorInstalacion = "Error al crear el administrador: " . htmlspecialchars($stmt->error);
                }
                $stmt->close();
            }
            $conexion->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalación de CineLog</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <header class="main-header">
        <div class="header-brand">
            <h1>CineLog - Instalador</h1>
        </div>
    </header>
    <main class="container">
        <div class="form-box">
            <h2>Instalación de la aplicación CineLog</h2>

            <?php if ($errorInstalacion !== '') { ?>
                <div class="error"><?php echo $errorInstalacion; ?></div>
            <?php } ?>

            <?php if ($mensajeInstalacion !== '') { ?>
                <div class="success">
                    <?php echo $mensajeInstalacion; ?>
                    <?php if ($instalacionOk) { ?>
                        <p style="margin-top: 10px;"><a class="btn-action" href="../index.php">Ir a CineLog</a></p>
                    <?php } ?>
                </div>
            <?php } ?>

            <?php if (!$instalacionOk) { ?>
            <form action="install.php" method="post">
                <h3>Base de datos</h3>
                <label for="host">Servidor de base de datos</label>
                <input type="text" name="host" id="host" value="localhost" required>
                <label for="user">Usuario de la base de datos</label>
                <input type="text" name="user" id="user" required>
                <label for="passDB">Contraseña de la base de datos</label>
                <input type="password" name="passDB" id="passDB">
                <label for="nameDB">Nombre de la base de datos</label>
                <input type="text" name="nameDB" id="nameDB" value="cinelog" required>
                <label for="portDB">Puerto de la base de datos</label>
                <input type="number" name="portDB" id="portDB" value="3306" required>

                <h3>Administrador de la aplicación</h3>
                <label for="login">Login del administrador</label>
                <input type="text" name="login" id="login" required>
                <label for="name">Nombre del administrador</label>
                <input type="text" name="name" id="name" required>
                <label for="surname1">Primer apellido del administrador</label>
                <input type="text" name="surname1" id="surname1" required>
                <label for="mail">Correo electrónico del administrador</label>
                <input type="email" name="mail" id="mail" required>
                <label for="pass">Contraseña del administrador</label>
                <input type="password" name="pass" id="pass" required>
                <button type="submit" name="install" value="Instalar">Instalar</button>
            </form>
            <?php } ?>
        </div>
    </main>
</body>
</html>