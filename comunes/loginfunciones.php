<?php

function redireccionar($pagina) {
    header("Location: " . $pagina);
    exit();
}

function generarTokenCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validarTokenCSRF($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        die("Error: Token CSRF inválido. Acceso denegado.");
    }
    return true;
}

function mostrarPrivilegios($conn) {
    try {
        $stmt = $conn->query("SHOW GRANTS FOR 'comodinUser7'@'localhost'");
        $grants = $stmt->fetchAll(PDO::FETCH_NUM);
        echo "<div style='background:#1e1e1e;color:#00ff00;padding:15px;
              border-radius:8px;font-family:monospace;margin:10px 0;'>";
        echo "<strong style='color:#fff;'>Privilegios del usuario comodinUser7:</strong><br><br>";
        foreach ($grants as $grant) {
            echo htmlspecialchars($grant[0]) . "<br>";
        }
        echo "</div>";
    } catch (PDOException $e) {
        echo "Error mostrando privilegios: " . $e->getMessage();
    }
}