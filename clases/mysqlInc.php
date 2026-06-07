<?php

class mod_db {

    private $total;
    private $pagecut_query;
    private $debug = false;
    private $conexion;

    public function __construct() {

        ##### Setting SQL Vars #####
        $sql_host = "localhost";
        $sql_name = "company_info";
        $sql_user = "comodinUser7";      // Usuario con privilegios mínimos
        $sql_pass = "mySecreto27";       // NO root
        $charset  = 'utf8mb4';

        $dsn = "mysql:host=$sql_host;dbname=$sql_name;charset=$charset";

        try {
            $this->conexion = new PDO($dsn, $sql_user, $sql_pass);
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            if ($this->debug) {
                echo "Conexión exitosa a la base de datos<br>";
            }
        } catch (PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
            exit;
        }
    }

    public function getConexion() {
        return $this->conexion;
    }

    public function insert_id() {
        return $this->conexion->lastInsertId();
    }

    public function insertSeguro($tabla, $data) {
        $keys   = implode(", ", array_keys($data));
        $params = ":" . implode(", :", array_keys($data));
        $sql    = "INSERT INTO $tabla ($keys) VALUES ($params)";

        try {
            $stmt = $this->conexion->prepare($sql);
            foreach ($data as $key => $value) {
                $stmt->bindValue(":$key", $value);
            }
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error en INSERT: " . $e->getMessage();
            return false;
        }
    }

    public function updateSeguro($tabla, $data, $condiciones) {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "$key = :$key";
        }
        $setSQL = implode(", ", $set);

        $where = [];
        foreach ($condiciones as $key => $value) {
            $where[] = "$key = :cond_$key";
        }
        $whereSQL = implode(" AND ", $where);

        $sql = "UPDATE $tabla SET $setSQL WHERE $whereSQL";

        try {
            $stmt = $this->conexion->prepare($sql);
            foreach ($data as $key => $value) {
                $stmt->bindValue(":$key", $value);
            }
            foreach ($condiciones as $key => $value) {
                $stmt->bindValue(":cond_$key", $value);
            }
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error en UPDATE: " . $e->getMessage();
            return false;
        }
    }

    public function ejecutarConsulta($sql, $params = []) {
        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error en consulta: " . $e->getMessage();
            return [];
        }
    }

} //fin clase mod_db