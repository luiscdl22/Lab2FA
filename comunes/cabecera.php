<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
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
<header class="site-header">
    <div class="brand">
        <div class="brand-dot"></div>
        <div>
            <div class="brand-name">SecureAuth 2FA</div>
            <div class="brand-sub">Universidad Tecnológica de Panamá</div>
        </div>
    </div>
</header>