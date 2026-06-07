<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include_once("comunes/cabecera.php");
?>

<div class="page-center">
    <div class="card">

        <h1 class="card-title">Iniciar Sesión</h1>
        <p class="card-subtitle">Ingresa tus credenciales para continuar</p>

        <?php if (isset($_SESSION['error_login'])): ?>
            <div class="alert alert-error">
                <?php echo $_SESSION['error_login']; unset($_SESSION['error_login']); ?>
            </div>
        <?php endif; ?>

        <div id="mensaje-estado"></div>

        <form id="form-login" method="POST" action="procesarLogin.php">
            <input type="hidden" name="csrf_token" 
                   value="<?php echo $_SESSION['csrf_token']; ?>">

            <div class="form-group">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="correo" id="correo"
                       class="form-control"
                       placeholder="correo@ejemplo.com" required>
            </div>

            <div class="form-group">
                <label class="form-label">Contraseña</label>
                <input type="password" name="clave" id="clave"
                       class="form-control"
                       placeholder="Ingresa tu contraseña" required>
            </div>

            <button type="submit" class="btn">Ingresar</button>

            <div class="link-area">
                No tienes cuenta. <a href="registrese.php">Registrate aqui</a>
            </div>
        </form>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script>
$(document).ready(function() {
    $("#form-login").validate({
        rules: {
            correo: { required: true, email: true },
            clave:  { required: true, minlength: 6 }
        },
        messages: {
            correo: {
                required: "El correo es obligatorio",
                email:    "Ingresa un correo valido"
            },
            clave: {
                required:  "La contrasena es obligatoria",
                minlength: "Minimo 6 caracteres"
            }
        },
        submitHandler: function(form) { form.submit(); }
    });
});
</script>
</body>
</html>