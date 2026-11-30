<?php

namespace PlantillaAW\Model;

use PlantillaAW\Database\Database;
use PlantillaAW\Seguridad\Seguridad;

class User extends Model {
    protected $table = 'users';

    // Campos exactos de la tabla users en consultas.php
    protected $fillable = [
        'login',
        'password',
        'name',
        'surname1',
        'surname2',
        'email',
        'foto_perfil',
        'rol',
        'active'
    ];

    protected $restrictions = [
        'login' => '/^[a-zA-Z0-9_]{3,50}$/',
        'rol'   => '/^(user|admin)$/'
    ];

    public $id;
    public $login;
    public $password;
    public $name;
    public $surname1;
    public $surname2;
    public $email;
    public $foto_perfil;
    public $rol;
    public $active;

    public function __construct($datos = []) {
        parent::__construct($this->table);

        if (!empty($datos)) {
            $this->id          = $datos['id'] ?? null;
            $this->login       = $datos['login'] ?? null;
            $this->password    = $datos['password'] ?? null;
            $this->name        = $datos['name'] ?? null;
            $this->surname1    = $datos['surname1'] ?? null;
            $this->surname2    = $datos['surname2'] ?? null;
            $this->email       = $datos['email'] ?? null;
            $this->foto_perfil = $datos['foto_perfil'] ?? null;
            $this->rol         = $datos['rol'] ?? 'user';
            $this->active      = $datos['active'] ?? 1;
        }
    }

    /**
     * CU-03 / CU-04: Obtiene un usuario por su login
     *
     * @param string $login
     * @return array|null
     */
    public function getByLogin($login) {
        $con = Database::getCon();
        $loginEscapado = $con->real_escape_string(trim((string)$login));
        $sql = "SELECT * FROM {$this->table} WHERE login = '$loginEscapado' LIMIT 1";

        $result = Database::query($sql);
        return $result->fetch_assoc() ?: null;
    }

    /**
     * CU-04: Comprueba si ya existe un usuario con ese login
     */
    public function existeLogin($login) {
        return $this->getByLogin($login) !== null;
    }

    /**
     * CU-04: Comprueba si ya existe un usuario con ese email
     */
    public function existeEmail($email, $excluirId = null) {
        $con = Database::getCon();
        $emailEscapado = $con->real_escape_string(trim((string)$email));
        $sql = "SELECT id FROM {$this->table} WHERE email = '$emailEscapado'";

        if ($excluirId !== null) {
            $excluirId = (int)$excluirId;
            $sql .= " AND id != $excluirId";
        }
        $sql .= " LIMIT 1";

        $result = Database::query($sql);
        return ($result && $result->num_rows > 0);
    }

    /**
     * CU-04: Valida los datos del formulario de registro
     *
     * @param array $datos
     * @return array Lista de errores (vacío si todo es válido)
     */
    public function validarRegistro($datos) {
        $errores = [];

        $login = trim((string)($datos['login'] ?? ''));
        $password = (string)($datos['password'] ?? '');
        $name = trim((string)($datos['name'] ?? ''));
        $surname1 = trim((string)($datos['surname1'] ?? ''));
        $email = trim((string)($datos['email'] ?? ''));

        if ($login === '' || !preg_match($this->restrictions['login'], $login)) {
            $errores['login'] = "El usuario debe tener entre 3 y 50 caracteres (letras, números o guion bajo).";
        } elseif ($this->existeLogin($login)) {
            $errores['login'] = "Ese nombre de usuario ya está en uso.";
        }

        if (strlen($password) < 4) {
            $errores['password'] = "La contraseña debe tener al menos 4 caracteres.";
        }

        if ($name === '' || mb_strlen($name) > 50) {
            $errores['name'] = "El nombre es obligatorio (máximo 50 caracteres).";
        }

        if ($surname1 === '' || mb_strlen($surname1) > 50) {
            $errores['surname1'] = "El primer apellido es obligatorio (máximo 50 caracteres).";
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
            $errores['email'] = "Introduce un correo electrónico válido.";
        } elseif ($this->existeEmail($email)) {
            $errores['email'] = "Ese correo electrónico ya está registrado.";
        }

        return $errores;
    }

    /**
     * CU-04: Registra un nuevo usuario en la base de datos con contraseña hasheada
     *
     * @param array $datos
     * @return bool
     */
    public function registrar($datos) {
        $con = Database::getCon();

        $nuevoUsuario = [
            'login'       => $con->real_escape_string(trim((string)$datos['login'])),
            'password'    => Seguridad::codificaPassword((string)$datos['password']),
            'name'        => $con->real_escape_string(trim((string)$datos['name'])),
            'surname1'    => $con->real_escape_string(trim((string)$datos['surname1'])),
            'surname2'    => !empty($datos['surname2'])
                ? $con->real_escape_string(trim((string)$datos['surname2']))
                : '',
            'email'       => $con->real_escape_string(trim((string)$datos['email'])),
            'foto_perfil' => 'genericUser.png',
            'rol'         => 'user',
            'active'      => 1
        ];

        return (bool)$this->insert($nuevoUsuario);
    }

    /**
     * CU-08: Valida los datos al editar el perfil propio
     */
    public function validarPerfil($datos, $userId) {
        $errores = [];

        $name = trim((string)($datos['name'] ?? ''));
        $surname1 = trim((string)($datos['surname1'] ?? ''));
        $email = trim((string)($datos['email'] ?? ''));
        $password = (string)($datos['password'] ?? '');

        if ($name === '' || mb_strlen($name) > 50) {
            $errores['name'] = "El nombre es obligatorio (máximo 50 caracteres).";
        }

        if ($surname1 === '' || mb_strlen($surname1) > 50) {
            $errores['surname1'] = "El primer apellido es obligatorio (máximo 50 caracteres).";
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
            $errores['email'] = "Introduce un correo electrónico válido.";
        } elseif ($this->existeEmail($email, $userId)) {
            $errores['email'] = "Ese correo electrónico ya pertenece a otro usuario.";
        }

        if ($password !== '' && strlen($password) < 4) {
            $errores['password'] = "La nueva contraseña debe tener al menos 4 caracteres.";
        }

        return $errores;
    }

    /**
     * CU-08: Actualiza los datos del perfil propio (datos personales, avatar y contraseña opcional)
     *
     * @param int $userId
     * @param array $datos
     * @return bool
     */
    public function actualizarPerfil($userId, $datos) {
        $con = Database::getCon();
        $userId = (int)$userId;
        $limpios = [];

        if (isset($datos['name'])) {
            $limpios['name'] = $con->real_escape_string(trim((string)$datos['name']));
        }
        if (isset($datos['surname1'])) {
            $limpios['surname1'] = $con->real_escape_string(trim((string)$datos['surname1']));
        }
        if (array_key_exists('surname2', $datos)) {
            $limpios['surname2'] = ($datos['surname2'] !== null)
                ? $con->real_escape_string(trim((string)$datos['surname2']))
                : '';
        }
        if (isset($datos['email'])) {
            $limpios['email'] = $con->real_escape_string(trim((string)$datos['email']));
        }
        if (!empty($datos['foto_perfil'])) {
            $limpios['foto_perfil'] = $con->real_escape_string(trim((string)$datos['foto_perfil']));
        }
        if (!empty($datos['password'])) {
            $limpios['password'] = Seguridad::codificaPassword((string)$datos['password']);
        }

        if (empty($limpios)) {
            return true;
        }

        return (bool)$this->updateById($userId, $limpios);
    }

    /**
     * CU-11: Obtiene el listado completo de usuarios para el panel de administración
     */
    public function getAllUsuarios() {
        $sql = "SELECT id, login, name, surname1, surname2, email, foto_perfil, rol, active 
                FROM {$this->table} 
                ORDER BY id ASC";
        $result = Database::query($sql);
        $usuarios = [];
        while ($row = $result->fetch_assoc()) {
            $usuarios[] = $row;
        }
        return $usuarios;
    }

    /**
     * CU-11: Cambia el rol de un usuario ('user' o 'admin')
     */
    public function cambiarRol($userId, $nuevoRol) {
        $userId = (int)$userId;
        if (!preg_match($this->restrictions['rol'], (string)$nuevoRol)) {
            return false;
        }
        return (bool)$this->updateById($userId, ['rol' => $nuevoRol]);
    }

    /**
     * CU-11: Activa (1) o suspende (0) la cuenta de un usuario
     */
    public function cambiarEstado($userId, $activo) {
        $userId = (int)$userId;
        $estado = !empty($activo) ? 1 : 0;
        return (bool)$this->updateById($userId, ['active' => $estado]);
    }
}