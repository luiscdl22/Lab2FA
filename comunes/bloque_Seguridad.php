<?php

session_start();

// Verifica que el usuario esté autenticado
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== "SI") {
    unset($_SESSION['Usuario']);
    session_destroy();
    header("location:login.php");
    exit();
}

// Verifica que la fase 2FA fue completada
if (!isset($_SESSION['2fa_verificado']) || $_SESSION['2fa_verificado'] !== true) {
    session_destroy();
    header("location:login.php");
    exit();
}

function nvl(&$var, $default = "") {
    return isset($var) ? $var : $default;
}