<?php

require_once __DIR__ . '/vendor/autoload.php';

if (!file_exists(__DIR__ . '/config/config.php')) {
    header('Location: install/install.php');
    exit();
}

require_once __DIR__ . '/config/config.php';

$base = defined('RUTA_APP') ? RUTA_APP : '';

$controladoresPermitidos = [
    'PeliculaController'  => \PlantillaAW\Controller\PeliculaController::class,
    'AuthController'      => \PlantillaAW\Controller\AuthController::class,
    'UserController'      => \PlantillaAW\Controller\UserController::class,
    'ResenaController'    => \PlantillaAW\Controller\ResenaController::class,
    'WatchlistController' => \PlantillaAW\Controller\WatchlistController::class
];

$action = (!isset($_REQUEST['action']) || $_REQUEST['action'] === '') ? "index" : strval($_REQUEST['action']);
$controllerName = (!isset($_REQUEST['controller']) || $_REQUEST['controller'] === '') ? "PeliculaController" : strval($_REQUEST['controller']);

if (!isset($controladoresPermitidos[$controllerName])) {
    header('Location: ' . $base . '/index.php?error=' . urlencode('La página solicitada no existe.'));
    exit();
}

$controllerClassName = $controladoresPermitidos[$controllerName];
$controller = new $controllerClassName();

$accionesBloqueadas = ['__construct', 'redirect'];
if (in_array($action, $accionesBloqueadas) || !method_exists($controller, $action)) {
    header('Location: ' . $base . '/index.php?error=' . urlencode('La acción solicitada no existe.'));
    exit();
}

$controller->$action();