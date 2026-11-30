<?php

namespace PlantillaAW\Controller;

use PlantillaAW\Model\User;
use PlantillaAW\Seguridad\Seguridad;
use PlantillaAW\View\View;

class AuthController extends Controller {

    public function __construct() {
        parent::__construct(new User(), new View());
    }

    /**
     * CU-04: Muestra el formulario de inicio de sesión.
     */
    public function loginForm() {
        if (Seguridad::estaAutenticado()) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        $error = $_GET['error'] ?? '';
        $mensaje = $_GET['msg'] ?? '';

        View::render('auth/login', [
            'titulo'  => 'Iniciar Sesión - CineLog',
            'error'   => $error,
            'mensaje' => $mensaje
        ]);
    }

    /**
     * CU-04: Procesa el inicio de sesión mediante Seguridad::autentica().
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(RUTA_APP . '/index.php?controller=AuthController&action=loginForm');
        }

        $login = trim(strval($_POST['login'] ?? ''));
        $password = strval($_POST['password'] ?? '');

        if ($login === '' || $password === '') {
            View::render('auth/login', [
                'titulo' => 'Iniciar Sesión - CineLog',
                'error'  => 'Debes introducir usuario y contraseña.'
            ]);
            return;
        }

        if (Seguridad::autentica($login, $password)) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        View::render('auth/login', [
            'titulo' => 'Iniciar Sesión - CineLog',
            'error'  => 'Usuario o contraseña incorrectos, o cuenta suspendida.'
        ]);
    }

    /**
     * CU-04: Muestra el formulario de registro de nuevo usuario.
     */
    public function registerForm() {
        if (Seguridad::estaAutenticado()) {
            $this->redirect(RUTA_APP . '/index.php');
        }

        View::render('auth/register', [
            'titulo'  => 'Crear Cuenta - CineLog',
            'errores' => [],
            'valores' => []
        ]);
    }

    /**
     * CU-04: Procesa el registro de un nuevo cinéfilo.
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(RUTA_APP . '/index.php?controller=AuthController&action=registerForm');
        }

        $errores = $this->model->validarRegistro($_POST);
        if (!empty($errores)) {
            View::render('auth/register', [
                'titulo'  => 'Crear Cuenta - CineLog',
                'errores' => $errores,
                'valores' => $_POST
            ]);
            return;
        }

        if ($this->model->registrar($_POST)) {
            Seguridad::autentica(trim(strval($_POST['login'])), strval($_POST['password']));
            $this->redirect(RUTA_APP . '/index.php?msg=' . urlencode('¡Cuenta creada con éxito! Bienvenido a CineLog.'));
        }

        View::render('auth/register', [
            'titulo'  => 'Crear Cuenta - CineLog',
            'errores' => ['general' => 'No se pudo completar el registro. Inténtalo de nuevo.'],
            'valores' => $_POST
        ]);
    }

    /**
     * CU-04: Cierra la sesión actual usando Seguridad::cierraSesion().
     */
    public function logout() {
        Seguridad::cierraSesion(RUTA_APP . '/index.php');
    }
}
