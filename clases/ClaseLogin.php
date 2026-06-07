<?php

class ValidacionLogin {

    private $conexion;

    public function __construct($pdo) {
        $this->conexion = $pdo->getConexion();
    }

    // Busca usuario por correo y retorna el objeto
    public function log($Usuario) {
        try {
            $sql  = "SELECT * FROM usuarios WHERE Correo = :User";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':User', $Usuario, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchObject();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return null;
        }
    }

    // Verifica contraseña con el hash guardado
    public function verificarPassword($inputPassword, $hashGuardado) {
        return password_verify($inputPassword, $hashGuardado);
    }

    // Obtiene el secret_2fa del usuario
    public function obtenerSecreto($usuarioId) {
        try {
            $sql  = "SELECT secret_2fa FROM usuarios WHERE id = :id";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':id', $usuarioId, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado['secret_2fa'] ?? null;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return null;
        }
    }

    // Registra intento de login en la tabla intentos_login
    public function registrarIntento($usuario, $ip, $anomalia = 0) {
        try {
            $sql  = "INSERT INTO intentos_login (Usuario, ipRemoto, deteccion_anomalia) 
                     VALUES (:usuario, :ip, :anomalia)";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':usuario',  $usuario,  PDO::PARAM_STR);
            $stmt->bindParam(':ip',       $ip,       PDO::PARAM_STR);
            $stmt->bindParam(':anomalia', $anomalia, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "Error al registrar intento: " . $e->getMessage();
        }
    }

    // Detecta si hay muchos intentos fallidos desde la misma IP
    public function detectarAnomalia($ip) {
        try {
            $sql  = "SELECT COUNT(*) as total FROM intentos_login 
                     WHERE ipRemoto = :ip 
                     AND deteccion_anomalia = 0 
                     AND timestamp >= NOW() - INTERVAL 10 MINUTE";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':ip', $ip, PDO::PARAM_STR);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado['total'] >= 5 ? 1 : 0;
        } catch (PDOException $e) {
            return 0;
        }
    }

} // fin clase ValidacionLogin