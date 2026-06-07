<?php

class SanitizarEntrada {

    // Método 1: Para nombres y apellidos (títulos)
    // Elimina etiquetas HTML, espacios extras y capitaliza
    public static function CadTitulo($valor) {
        $valor = strip_tags($valor);
        $valor = htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
        $valor = trim($valor);
        $valor = ucwords(strtolower($valor));
        return $valor;
    }

    // Método 2: Para correos electrónicos
    // Elimina caracteres no permitidos y valida formato
    public static function limpiarEspacios($valor) {
        $valor = filter_var($valor, FILTER_SANITIZE_EMAIL);
        $valor = trim($valor);
        return $valor;
    }

    // Método 3: Para usuario y campos de texto general
    // Solo permite letras, números, guiones y guiones bajos
    public static function limpiarCadena($valor) {
        $valor = strip_tags($valor);
        $valor = htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
        $valor = trim($valor);
        $valor = preg_replace('/[^a-zA-Z0-9_\-@.]/', '', $valor);
        return $valor;
    }

    // Método 4: Validar que el correo tenga formato correcto
    public static function validarEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    // Método 5: Sanitizar el secreto 2FA (base32)
    public static function sanitizarSecreto($secreto) {
        $secreto = trim($secreto);
        $secreto = preg_replace('/[^A-Z2-7=]/', '', strtoupper($secreto));
        return $secreto;
    }

} // fin clase SanitizarEntrada