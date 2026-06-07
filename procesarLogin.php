<?php
ini_set('display_errors', 1);
ini_set('log_errors', 1);

session_start();
include("clases/mysqlInc.php");
include("clases/SanitizarEntrada.php");
include("clases/ClaseLogin.php");
include("comunes/loginfunciones.php");

// Validar CSRF
validarTokenCSRF($_POST['csrf_token'] ?? '');

$pdo   = new mod_db();
$login = new ValidacionLogin($pdo);

$correo = SanitizarEntrada::limpiarEspacios($_POST['correo'] ?? '');
$clave  = $_POST['clave'] ?? '';
$ip     = $_SERVER['REMOTE_ADDR'];

// Detectar anomalía (muchos intentos)
$anomalia = $login->detectarAnomalia($ip);

// Buscar usuario
$usuario = $login->log($correo);

if ($usuario && $login->verificarPassword($clave, $usuario->HashMagic)) {

    // Login exitoso — guardar sesión temporal (aún falta 2FA)
    $_SESSION['autenticado']    = "SI";
    $_SESSION['Usuario']        = $usuario->Usuario;
    $_SESSION['UsuarioId']      = $usuario->id;
    $_SESSION['Correo']         = $usuario->Correo;
    $_SESSION['2fa_verificado'] = false;

    // Registrar intento exitoso
    $login->registrarIntento($correo, $ip, $anomalia);

    // Ir a verificar 2FA
    redireccionar("verificar2fa.php");

} else {
    // Login fallido
    $login->registrarIntento($correo, $ip, 1);

    $_SESSION['error_login'] = "Correo o contraseña incorrectos.";
    redireccionar("login.php");
}
?>