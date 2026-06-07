<?php
ini_set('display_errors', 1);
ini_set('log_errors', 1);

include("clases/mysqlInc.php");
include("clases/SanitizarEntrada.php");
include("clases/ClaseRegistrese.php");
include("comunes/loginfunciones.php");

require 'vendor/autoload.php';

use Sonata\GoogleAuthenticator\GoogleAuthenticator;
use Sonata\GoogleAuthenticator\GoogleQrUrl;

session_start();

$arrMensaje = array();

try {
    // Validar token CSRF
    validarTokenCSRF($_POST['csrf_token'] ?? '');

    $pdo = new mod_db();

    $MyRegistro = new RegistroUsuario($_POST, $pdo, $arrMensaje);

    if (count($arrMensaje) == 0) {
        $Accion = $_POST['Accion'];

        if ($Accion == "Guardar") {

            // Guardar datos personales
            $MyRegistro->Guardar_RegistroUsuario();

            // Generar secreto 2FA
            $g      = new GoogleAuthenticator();
            $secret = $g->generateSecret();

            // Guardar secreto en BD
            $MyRegistro->GuardarMySecreto($secret);

            // Generar QR
            $nombre_usuario   = $MyRegistro->getUsuario();
            $nombre_aplicacion = 'Lab2FA-UTP';
            $url = GoogleQrUrl::generate($MyRegistro->getCorreo(), $secret, $nombre_aplicacion);
            $qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . $url;

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Código QR - 2FA</title>
    <link rel="stylesheet" href="Estilos/estilo.css">
</head>
<body>
<?php include("comunes/cabecera.php"); ?>

<div class="page-center">
    <div class="card qr-wrapper">
        <h1 class="card-title">Registro Exitoso</h1>
        <p class="card-subtitle">
            Escanea este código QR con <strong>Google Authenticator</strong>
        </p>

        <img src="<?php echo $qr_url; ?>" 
             alt="Escanea este QR con Google Authenticator">

        <div class="qr-note">
            Debes escanear este código con la app 
            <strong>Google Authenticator</strong> para iniciar sesión.
        </div>

        <br>
        <a href="login.php" class="btn">Ir al Login</a>
    </div>
</div>

</body>
</html>
<?php
        } // fin if Guardar

    } else {
        foreach ($arrMensaje as $val) {
            echo $val . '<br />';
        }
    }

} catch (ErrorException $e) {
    echo "Ha ocurrido un error al procesar la solicitud. Intente más tarde.";
} finally {
    $pdo       = null;
    $MyRegistro = null;
}
?>