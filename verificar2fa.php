<?php
ini_set('display_errors', 1);
session_start();
include("comunes/loginfunciones.php");

if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== "SI") {
    redireccionar("login.php");
}

require 'vendor/autoload.php';
include("clases/mysqlInc.php");
include("clases/ClaseLogin.php");

use Sonata\GoogleAuthenticator\GoogleAuthenticator;

$mensaje = "";
$tipoMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarTokenCSRF($_POST['csrf_token'] ?? '');

    $codigo    = trim($_POST['codigo_2fa'] ?? '');
    $usuarioId = $_SESSION['UsuarioId'];

    $pdo    = new mod_db();
    $login  = new ValidacionLogin($pdo);
    $secret = $login->obtenerSecreto($usuarioId);

    $g = new GoogleAuthenticator();

    if ($g->checkCode($secret, $codigo)) {
        $_SESSION['2fa_verificado'] = true;
        redireccionar("dashboard.php");
    } else {
        $mensaje = "Codigo incorrecto. Verifica tu app e intenta de nuevo.";
        $tipoMsg = "alert-error";
    }
}

include_once("comunes/cabecera.php");
?>

<div class="page-center">
    <div class="card">

        <h1 class="card-title">Verificacion en dos pasos</h1>
        <p class="card-subtitle">
            Abre Google Authenticator e ingresa el codigo de 6 digitos
        </p>

        <?php if ($mensaje): ?>
            <div class="alert <?php echo $tipoMsg; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="verificar2fa.php">
            <input type="hidden" name="csrf_token"
                   value="<?php echo $_SESSION['csrf_token']; ?>">

            <div class="form-group">
                <label class="form-label">Codigo de verificacion</label>
                <input type="text" inputmode="numeric" pattern="[0-9]*" 
                       name="codigo_2fa" id="codigo_2fa"
                       class="form-control"
                       placeholder="000000"
                       maxlength="6" autofocus required
                       style="font-size:1.4rem; letter-spacing:8px; 
                              text-align:center;">
            </div>

            <button type="submit" class="btn">Verificar</button>

            <div class="link-area">
                <a href="login.php">Volver al inicio de sesion</a>
            </div>
        </form>

    </div>
</div>

</body>
</html>