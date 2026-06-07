<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include_once("comunes/cabecera.php");
?>

<div class="page-center" style="padding: 40px 20px;">
    <div class="card" style="max-width: 520px;">

        <h1 class="card-title">Crear Cuenta</h1>
        <p class="card-subtitle">Completa el formulario para registrarte</p>

        <div id="mensaje-estado"></div>

        <form id="form1" method="POST" action="procesarRegistro.php">
            <input type="hidden" name="csrf_token"
                   value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="Accion" value="Guardar">

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div class="form-group">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" id="nombre"
                           class="form-control" placeholder="Tu nombre">
                </div>
                <div class="form-group">
                    <label class="form-label">Apellido</label>
                    <input type="text" name="apellido" id="apellido"
                           class="form-control" placeholder="Tu apellido">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Usuario</label>
                <input type="text" name="usuario" id="usuario"
                       class="form-control" placeholder="Nombre de usuario">
            </div>

            <div class="form-group">
                <label class="form-label">Correo electronico</label>
                <input type="email" name="email1" id="email1"
                       class="form-control" placeholder="correo@ejemplo.com">
            </div>

            <div class="form-group">
                <label class="form-label">Sexo</label>
                <select name="sexo" id="sexo" class="form-control">
                    <option value="">Selecciona</option>
                    <option value="M">Masculino</option>
                    <option value="F">Femenino</option>
                </select>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div class="form-group">
                    <label class="form-label">Contrasena</label>
                    <input type="password" name="clave" id="clave"
                           class="form-control" placeholder="Minimo 6 caracteres">
                </div>
                <div class="form-group">
                    <label class="form-label">Repetir contrasena</label>
                    <input type="password" name="clave_again" id="clave_again"
                           class="form-control" placeholder="Repite la contrasena">
                </div>
            </div>

            <button type="submit" class="btn" style="margin-top:6px;">
                Crear Cuenta
            </button>

            <div class="link-area">
                Ya tienes cuenta. <a href="login.php">Inicia sesion</a>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script>
$(document).ready(function() {

    $("#email1").on("blur", function() {
        var email1 = $(this).val();
        if (email1 !== "") {
            $.ajax({
                type: "POST",
                url: "clases/EjemploSentenciaPreparada_Correo.php",
                data: { email: email1 },
                dataType: "html",
                beforeSend: function() {
                    $("#mensaje-estado").html(
                        "<div class='alert alert-info'>Verificando correo...</div>"
                    );
                },
                success: function(datos) {
                    datos = jQuery.trim(datos);
                    if (datos === "libre") {
                        $("#mensaje-estado").html(
                            "<div class='alert alert-success'>Correo disponible</div>"
                        );
                    } else {
                        $("#mensaje-estado").html(
                            "<div class='alert alert-error'>Este correo ya esta en uso</div>"
                        );
                    }
                },
                error: function() {
                    alert("Error al verificar el correo");
                }
            });
        }
    });

    $("#form1").validate({
        rules: {
            nombre:      { required: true, minlength: 2 },
            apellido:    { required: true, minlength: 2 },
            usuario:     { required: true, minlength: 3 },
            sexo:        { required: true },
            email1:      { required: true, email: true },
            clave:       { required: true, minlength: 6 },
            clave_again: { required: true, equalTo: "#clave" }
        },
        messages: {
            nombre:      { required: "El nombre es obligatorio" },
            apellido:    { required: "El apellido es obligatorio" },
            usuario:     { required: "El usuario es obligatorio" },
            sexo:        { required: "Selecciona un sexo" },
            email1:      { required: "El correo es obligatorio", email: "Correo invalido" },
            clave:       { required: "La contrasena es obligatoria", minlength: "Minimo 6 caracteres" },
            clave_again: { required: "Repite la contrasena", equalTo: "Las contrasenas no coinciden" }
        },
        submitHandler: function(form) { form.submit(); }
    });
});
</script>
</body>
</html>