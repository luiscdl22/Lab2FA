<?php
session_start();
include("comunes/loginfunciones.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureAuth 2FA</title>
    <link rel="stylesheet" href="Estilos/estilo.css">
</head>
<body>

<div class="landing">

    <div class="landing-logo">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 
                     5.16-1.26 9-6.45 9-12V5l-9-4zm0 
                     4a3 3 0 1 1 0 6 3 3 0 0 1 0-6zm0 
                     14c-2.67 0-5.01-1.39-6.37-3.47A8.87 
                     8.87 0 0 1 12 13c2.37 0 4.53.94 
                     6.37 2.53C17.01 17.61 14.67 19 12 19z"/>
        </svg>
    </div>

    <h1>Autenticación Segura</h1>

    <p>
        Sistema de autenticación de dos factores desarrollado 
        para el curso Desarrollo de Software VII.<br>
        Accede de forma segura con verificación TOTP.
    </p>

    <div class="landing-actions">
        <a href="login.php" class="btn">Iniciar Sesión</a>
        <a href="registrese.php" class="btn btn-outline">Crear Cuenta</a>
    </div>

    <div class="landing-footer">
        Desarrollo de Software VII &mdash; I Semestre 2026
    </div>

</div>

</body>
</html>