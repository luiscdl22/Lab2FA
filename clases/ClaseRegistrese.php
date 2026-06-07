<?php

class RegistroUsuario {

    private $id;
    private $Nombre;
    private $Apellido;
    private $Usuario;
    private $Correo;
    private $Sexo;
    private $secret_2fa;
    private $contrasena;
    private $hastGenerado;
    private $pdo;
    private $tabla;
    private $FechaSistema;

    public function __construct($datos, $pdo, &$arrMensaje) {
        $this->pdo          = $pdo;
        $this->tabla        = "usuarios";
        $this->FechaSistema = date("Y-m-d H:i:s");

        if (isset($datos["nombre"])) {
            $this->Nombre = SanitizarEntrada::CadTitulo($datos["nombre"]);
        } else {
            $arrMensaje[1] = "No trajo datos la Columna Nombre";
        }

        if (isset($datos["apellido"])) {
            $this->Apellido = SanitizarEntrada::CadTitulo($datos["apellido"]);
        } else {
            $arrMensaje[2] = "No trajo datos la Columna Apellido";
        }

        if (isset($datos["usuario"])) {
            $this->Usuario = SanitizarEntrada::limpiarCadena($datos["usuario"]);
        } else {
            $arrMensaje[3] = "No trajo datos la Columna Usuario";
        }

        if (isset($datos["email1"])) {
            $this->Correo = SanitizarEntrada::limpiarEspacios($datos["email1"]);
        } else {
            $arrMensaje[4] = "No trajo datos la Columna Correo";
        }

        if (isset($datos["clave"])) {
            $this->contrasena = SanitizarEntrada::limpiarCadena($datos["clave"]);
        } else {
            $arrMensaje[5] = "No trajo datos la Columna clave";
        }

        if (isset($datos["sexo"])) {
            $sexo = strtoupper(trim($datos["sexo"]));
            $this->Sexo = in_array($sexo, ['M', 'F']) ? $sexo : null;
        } else {
            $arrMensaje[6] = "No trajo datos la Columna Sexo";
        }

    } // fin construct

    private function encriptarClave() {
        $options = ['cost' => 13];
        $this->hastGenerado = password_hash($this->contrasena, PASSWORD_BCRYPT, $options);
    }

    public function Guardar_RegistroUsuario() {
        $this->encriptarClave();

        $data = array(
            "Nombre"       => $this->Nombre,
            "Apellido"     => $this->Apellido,
            "Usuario"      => $this->Usuario,
            "Correo"       => $this->Correo,
            "HashMagic"    => $this->hastGenerado,
            "Sexo"         => $this->Sexo,
            "FechaSistema" => $this->FechaSistema
        );

        $this->pdo->insertSeguro("usuarios", $data);
        $this->id = $this->pdo->insert_id();

        // Registrar en trazabilidad
        $Accion = "INSERT";
        $dataTrazabilidad = array(
            "Tabla"          => $this->tabla,
            "Acciones"       => $Accion,
            "CodigoRegistro" => $this->id,
            "Usuario"        => $this->Usuario,
            "FechaSistema"   => $this->FechaSistema
        );
        $this->pdo->insertSeguro("trazabilidad_acciones", $dataTrazabilidad);
    }

    public function GuardarMySecreto($secreto) {
        $secreto = SanitizarEntrada::sanitizarSecreto($secreto);

        $datoSecreto = array("secret_2fa" => $secreto);
        $condicion   = array("id" => $this->id);

        if ($this->pdo->updateSeguro("usuarios", $datoSecreto, $condicion)) {
            return true;
        }
        return false;
    }

    public function getUsuario() {
        return $this->Usuario;
    }

    public function getId() {
        return $this->id;
    }

    public function getCorreo() {
        return $this->Correo;
    }

} // fin clase RegistroUsuario