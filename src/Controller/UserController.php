<?php

namespace PlantillaAW\Controller;

use PlantillaAW\Model\User;
use PlantillaAW\Seguridad\Seguridad;
use PlantillaAW\View\ImageHelper;
use PlantillaAW\View\View;

class UserController extends Controller {

    public function __construct() {
        parent::__construct(new User(), new View());
    }

    private function getUsuarioActual(): ?array {
        $login = Seguridad::getLogin();
        return ($login !== '') ? $this->model->getByLogin($login) : null;
    }

    public function profile() {
        $urlLogin = RUTA_APP . '/index.php?controller=AuthController&action=loginForm';
        Seguridad::segura($urlLogin, 'user', 'registrado', 'admin');

        $usuario = $this->getUsuarioActual();
        if (!$usuario) {
            $this->redirect($urlLogin);
        }

        View::render('users/profile', [
            'titulo'  => 'Editar Mi Perfil - CineLog',
            'usuario' => $usuario,
            'mensaje' => $_GET['msg'] ?? '',
            'errores' => isset($_GET['error']) && $_GET['error'] !== '' ? [$_GET['error']] : []
        ]);
    }

    public function updateProfile() {
        $urlLogin = RUTA_APP . '/index.php?controller=AuthController&action=loginForm';
        Seguridad::segura($urlLogin, 'user', 'registrado', 'admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(RUTA_APP . '/index.php?controller=UserController&action=profile');
        }

        Seguridad::verificarCsrf(RUTA_APP . '/index.php?controller=UserController&action=profile');

        $usuario = $this->getUsuarioActual();
        if (!$usuario) {
            $this->redirect($urlLogin);
        }

        $userId = intval($usuario['id']);
        $errores = $this->model->validarPerfil($_POST, $userId);
        if (!empty($errores)) {
            View::render('users/profile', [
                'titulo'  => 'Editar Mi Perfil - CineLog',
                'usuario' => array_merge($usuario, $_POST),
                'mensaje' => '',
                'errores' => $errores
            ]);
            return;
        }

        $datosActualizar = [
            'name'      => $_POST['name'] ?? $usuario['name'],
            'surname1'  => $_POST['surname1'] ?? $usuario['surname1'],
            'surname2'  => $_POST['surname2'] ?? '',
            'email'     => $_POST['email'] ?? $usuario['email'],
            'biografia' => $_POST['biografia'] ?? ''
        ];

        if (!empty($_POST['password'])) {
            $datosActualizar['password'] = $_POST['password'];
        }

        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nombreAvatar = ImageHelper::procesarYGuardar($_FILES['avatar'], 'avatar_', 300, 300);
            if ($nombreAvatar === null) {
                View::render('users/profile', [
                    'titulo'  => 'Editar Mi Perfil - CineLog',
                    'usuario' => array_merge($usuario, $_POST),
                    'mensaje' => '',
                    'errores' => ['avatar' => 'La foto de perfil debe ser JPG, PNG o WEBP de máximo 3 MB.']
                ]);
                return;
            }
            ImageHelper::eliminarArchivo($usuario['foto_perfil'] ?? null);
            $datosActualizar['foto_perfil'] = $nombreAvatar;
            $_SESSION['foto_perfil'] = $nombreAvatar;
        }

        $this->model->actualizarPerfil($userId, $datosActualizar);
        $this->redirect(RUTA_APP . '/index.php?controller=UserController&action=profile&msg=' . urlencode('Perfil actualizado correctamente.'));
    }

    public function index() {
        Seguridad::segura(RUTA_APP . '/index.php', 'admin');

        View::render('users/admin', [
            'titulo'   => 'Gestión de Usuarios - CineLog',
            'usuarios' => $this->model->getAllUsuarios(),
            'mensaje'  => $_GET['msg'] ?? '',
            'error'    => $_GET['error'] ?? ''
        ]);
    }

    public function changeRole() {
        Seguridad::segura(RUTA_APP . '/index.php', 'admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(RUTA_APP . '/index.php?controller=UserController&action=index');
        }

        Seguridad::verificarCsrf(RUTA_APP . '/index.php?controller=UserController&action=index');

        $usuarioId = intval($_REQUEST['id'] ?? 0);
        $nuevoRol = strval($_POST['rol'] ?? '');
        $actualId = Seguridad::getUserId();

        if ($usuarioId <= 0 || $actualId === $usuarioId) {
            $this->redirect(RUTA_APP . '/index.php?controller=UserController&action=index&error=' . urlencode('No puedes cambiar tu propio rol de administrador.'));
        }

        if ($this->model->cambiarRol($usuarioId, $nuevoRol)) {
            $this->redirect(RUTA_APP . '/index.php?controller=UserController&action=index&msg=' . urlencode('Rol actualizado correctamente.'));
        }

        $this->redirect(RUTA_APP . '/index.php?controller=UserController&action=index&error=' . urlencode('Rol no válido.'));
    }

    public function toggleActive() {
        Seguridad::segura(RUTA_APP . '/index.php', 'admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(RUTA_APP . '/index.php?controller=UserController&action=index');
        }

        Seguridad::verificarCsrf(RUTA_APP . '/index.php?controller=UserController&action=index');

        $usuarioId = intval($_REQUEST['id'] ?? 0);
        $actualId = Seguridad::getUserId();

        if ($usuarioId <= 0 || $actualId === $usuarioId) {
            $this->redirect(RUTA_APP . '/index.php?controller=UserController&action=index&error=' . urlencode('No puedes suspender tu propia cuenta.'));
        }

        $usuario = $this->model->getById($usuarioId);
        if (!$usuario) {
            $this->redirect(RUTA_APP . '/index.php?controller=UserController&action=index');
        }

        $nuevoEstado = !empty($usuario['active']) ? 0 : 1;
        $this->model->cambiarEstado($usuarioId, $nuevoEstado);

        $msg = ($nuevoEstado === 1) ? 'Usuario activado.' : 'Usuario suspendido.';
        $this->redirect(RUTA_APP . '/index.php?controller=UserController&action=index&msg=' . urlencode($msg));
    }
}