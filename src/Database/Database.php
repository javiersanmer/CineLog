<?php

namespace PlantillaAW\Database;

class Database {
    private static $con;
    private static $lastResult = null;

    public function __construct() {
        if (!self::$con) {
            if (!defined('DB_HOST')) {
                $configPath = dirname(__DIR__, 2) . '/config/config.php';
                if (file_exists($configPath)) {
                    require_once $configPath;
                }
            }

            if (!defined('DB_HOST')) {
                die("Error: No se ha definido la configuración de conexión con la base de datos.");
            }

            self::$con = new \mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, intval(DB_PORT));
            if (self::$con->connect_errno) {
                die("Error al conectar con la base de datos: " . self::$con->connect_error);
            }
            self::$con->set_charset("utf8mb4");
        }
    }

    public static function getCon() {
        if (!self::$con) {
            new self();
        }
        return self::$con;
    }

    private static function validarIdentificador(string $identificador): string {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $identificador)) {
            die("Identificador SQL no válido.");
        }
        return "`$identificador`";
    }

    public static function query($sql) {
        $con = self::getCon();
        $result = $con->query($sql);
        if (!$result) {
            die("Error en la consulta: " . $con->error);
        }
        self::$lastResult = $result;
        return $result;
    }

    public static function getLastResult() {
        return self::$lastResult;
    }

    public static function getNumRows() {
        if (self::$lastResult instanceof \mysqli_result) {
            return self::$lastResult->num_rows;
        }
        return 0;
    }

    public static function getTables() {
        $con = self::getCon();
        $result = $con->query("SHOW TABLES");
        if (!$result) {
            die("Error al obtener las tablas: " . $con->error);
        }
        $tables = [];
        while ($row = $result->fetch_assoc()) {
            $tables[] = $row[array_keys($row)[0]];
        }
        return $tables;
    }

    public static function getFields($tabla) {
        $con = self::getCon();
        $tablaSegura = self::validarIdentificador(strval($tabla));
        $result = $con->query("SHOW COLUMNS FROM $tablaSegura");
        if (!$result) {
            die("Error al obtener los campos: " . $con->error);
        }
        $fields = [];
        while ($row = $result->fetch_assoc()) {
            $fields[] = $row['Field'];
        }
        return $fields;
    }

    public static function select($tabla, $campos = "*", $claves = [], $valores = []) {
        $con = self::getCon();
        $tablaSegura = self::validarIdentificador(strval($tabla));

        if ($campos === "*") {
            $camposSeguros = "*";
        } else {
            $listaCampos = array_map('trim', explode(',', strval($campos)));
            $camposSeguros = implode(', ', array_map([self::class, 'validarIdentificador'], $listaCampos));
        }

        $sql = "SELECT $camposSeguros FROM $tablaSegura";

        if (!empty($claves) && !empty($valores)) {
            $condiciones = [];
            foreach ($claves as $i => $k) {
                $col = self::validarIdentificador(strval($k));
                $val = $valores[$i] ?? null;
                if ($val === null) {
                    $condiciones[] = "$col IS NULL";
                } else {
                    $valEscapado = $con->real_escape_string(strval($val));
                    $condiciones[] = "$col = '$valEscapado'";
                }
            }
            $sql .= " WHERE " . implode(" AND ", $condiciones);
        }

        $result = $con->query($sql);
        if (!$result) {
            die("Error en la consulta: " . $con->error);
        }
        self::$lastResult = $result;

        $datos = [];
        while ($row = $result->fetch_assoc()) {
            $datos[] = $row;
        }
        return $datos;
    }

    public static function insert($tabla, $datos) {
        $con = self::getCon();
        $tablaSegura = self::validarIdentificador(strval($tabla));
        $camposTabla = self::getFields($tabla);
        $camposValidos = array_values(array_intersect($camposTabla, array_keys($datos)));

        $columnasSql = implode(', ', array_map([self::class, 'validarIdentificador'], $camposValidos));

        $valoresSql = array_map(function ($campo) use ($datos, $con) {
            if ($datos[$campo] === null) {
                return "NULL";
            }
            return "'" . $con->real_escape_string(strval($datos[$campo])) . "'";
        }, $camposValidos);

        $sql = "INSERT INTO $tablaSegura ($columnasSql) VALUES (" . implode(', ', $valoresSql) . ")";
        $result = $con->query($sql);
        if (!$result) {
            die("Error en la inserción: " . $con->error);
        }
        return $con->insert_id;
    }

    public static function update($tabla, $datos, $condicion) {
        $con = self::getCon();
        $tablaSegura = self::validarIdentificador(strval($tabla));
        $camposTabla = self::getFields($tabla);
        $camposValidos = array_values(array_intersect($camposTabla, array_keys($datos)));

        $setPartes = [];
        foreach ($camposValidos as $campo) {
            $col = self::validarIdentificador($campo);
            if ($datos[$campo] === null) {
                $setPartes[] = "$col = NULL";
            } else {
                $valEscapado = $con->real_escape_string(strval($datos[$campo]));
                $setPartes[] = "$col = '$valEscapado'";
            }
        }
        $setSql = implode(', ', $setPartes);

        if (is_array($condicion)) {
            $wherePartes = [];
            foreach ($condicion as $col => $val) {
                $colSegura = self::validarIdentificador(strval($col));
                $valEscapado = $con->real_escape_string(strval($val));
                $wherePartes[] = "$colSegura = '$valEscapado'";
            }
            $whereSql = implode(' AND ', $wherePartes);
        } elseif (preg_match('/^\s*([a-zA-Z0-9_]+)\s*=\s*\'?([^\']*)\'?\s*$/', strval($condicion), $m)) {
            $colSegura = self::validarIdentificador($m[1]);
            $valEscapado = $con->real_escape_string($m[2]);
            $whereSql = "$colSegura = '$valEscapado'";
        } else {
            die("Condición UPDATE no válida.");
        }

        $sql = "UPDATE $tablaSegura SET $setSql WHERE $whereSql";
        $result = $con->query($sql);
        if (!$result) {
            die("Error en la actualización: " . $con->error);
        }
        return $result;
    }

    public static function delete($tabla, ...$clave) {
        $con = self::getCon();
        $tablaSegura = self::validarIdentificador(strval($tabla));
        $result = $con->query("SHOW KEYS FROM $tablaSegura WHERE Key_name = 'PRIMARY'");
        if (!$result) {
            die("Error al obtener la clave primaria: " . $con->error);
        }

        $clavePrimaria = [];
        while ($row = $result->fetch_assoc()) {
            $clavePrimaria[] = $row['Column_name'];
        }

        $valoresClave = [];
        foreach ($clave as $val) {
            if (is_array($val)) {
                $valoresClave = array_merge($valoresClave, $val);
            } else {
                $valoresClave[] = $val;
            }
        }

        $condicion = implode(" AND ", array_map(function ($k, $v) use ($con) {
            $col = self::validarIdentificador($k);
            $valEscapado = $con->real_escape_string(strval($v));
            return "$col = '$valEscapado'";
        }, $clavePrimaria, $valoresClave));

        $sql = "DELETE FROM $tablaSegura WHERE $condicion";
        $result = $con->query($sql);
        if (!$result) {
            die("Error en la eliminación: " . $con->error);
        }
        return $result;
    }
}