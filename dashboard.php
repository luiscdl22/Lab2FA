<?php
ini_set('display_errors', 1);
include("comunes/bloque_Seguridad.php");
include("comunes/loginfunciones.php");
include("clases/mysqlInc.php");

$pdo  = new mod_db();
$conn = $pdo->getConexion();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SecureAuth</title>
    <link rel="stylesheet" href="Estilos/estilo.css">
</head>
<body>

<header class="site-header">
    <div class="brand">
        <div class="brand-dot"></div>
        <div>
            <div class="brand-name">SecureAuth 2FA</div>
            <div class="brand-sub">Universidad Tecnologica de Panama</div>
        </div>
    </div>
    <a href="salir.php" class="btn btn-outline btn-sm">Cerrar Sesion</a>
</header>

<div class="page-content">

    <!-- Bienvenida -->
    <div class="dash-welcome" style="margin-bottom:20px;">
        <div>
            <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['Usuario']); ?></h2>
            <p>Sesion activa con autenticacion de dos factores verificada</p>
        </div>
        <span class="badge badge-success">Sesion Activa</span>
    </div>

    <div class="dash-grid">

        <!-- Privilegios BD -->
        <div class="dash-panel">
            <div class="dash-panel-title">Privilegios del Usuario de Base de Datos</div>
            <div class="code-box">
            <?php
                try {
                    $stmt   = $conn->query("SHOW GRANTS FOR 'comodinUser7'@'localhost'");
                    $grants = $stmt->fetchAll(PDO::FETCH_NUM);
                    echo "<strong>SHOW GRANTS FOR 'comodinUser7'@'localhost'</strong>";
                    foreach ($grants as $grant) {
                        echo htmlspecialchars($grant[0]) . "<br>";
                    }
                } catch (PDOException $e) {
                    echo "Error: " . $e->getMessage();
                }
            ?>
            </div>
        </div>

        <!-- Info sesion -->
        <div class="dash-panel">
            <div class="dash-panel-title">Informacion de Sesion</div>
            <table class="data-table">
                <tr>
                    <th>Campo</th>
                    <th>Valor</th>
                </tr>
                <tr>
                    <td>Usuario</td>
                    <td><?php echo htmlspecialchars($_SESSION['Usuario']); ?></td>
                </tr>
                <tr>
                    <td>Correo</td>
                    <td><?php echo htmlspecialchars($_SESSION['Correo']); ?></td>
                </tr>
                <tr>
                    <td>2FA</td>
                    <td><span class="badge badge-success">Verificado</span></td>
                </tr>
                <tr>
                    <td>CSRF</td>
                    <td><span class="badge badge-success">Activo</span></td>
                </tr>
            </table>
        </div>

        <!-- Intentos de login -->
        <div class="dash-panel full-width">
            <div class="dash-panel-title">Ultimos intentos de acceso</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>IP</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    try {
                        $stmt     = $conn->query(
                            "SELECT Usuario, ipRemoto, timestamp, 
                             deteccion_anomalia FROM intentos_login 
                             ORDER BY timestamp DESC LIMIT 10"
                        );
                        $intentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($intentos as $intento) {
                            $badge = $intento['deteccion_anomalia']
                                ? "<span class='badge badge-danger'>Anomalia</span>"
                                : "<span class='badge badge-success'>Normal</span>";
                            echo "<tr>
                                <td>" . htmlspecialchars($intento['Usuario'])  . "</td>
                                <td>" . htmlspecialchars($intento['ipRemoto']) . "</td>
                                <td>" . $intento['timestamp'] . "</td>
                                <td>" . $badge . "</td>
                            </tr>";
                        }
                    } catch (PDOException $e) {
                        echo "<tr><td colspan='4'>Error: " . $e->getMessage() . "</td></tr>";
                    }
                ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>