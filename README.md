# SecureAuth 2FA

Sistema de autenticación de dos factores (2FA) desarrollado en PHP utilizando Google Authenticator.

## Datos del Proyecto

* **Estudiante:** Luis Deleon
* **Profesora:** Irina Fong
* **Asignatura:** Desarrollo de Software VII
* **Universidad:** Universidad Tecnológica de Panamá

## Descripción

Este proyecto es una implementación de un sistema de login con verificación de dos pasos (TOTP). Incluye:
* Registro de usuarios con creación automática de secreto 2FA y generación de código QR.
* Login validando usuario/contraseña (cifrada con bcrypt).
* Validación del token 2FA usando la librería de Sonata Project.
* Panel de Dashboard que muestra el estado de la sesión, los intentos de acceso y los privilegios de base de datos.
* Protección contra vulnerabilidades web usando tokens CSRF y sentencias preparadas (PDO).

## Tecnologías Utilizadas

* WampServer (Entorno de servidor local)
* PHP
* MySQL (PDO) gestionado a través de phpMyAdmin
* HTML / CSS
* Composer (sonata-project/google-authenticator)
