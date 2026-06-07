<?php
session_start();
include("comunes/loginfunciones.php");
include("clases/SanitizarEntrada.php");

$hashGenerado  = "";
$resultado     = "";
$textoValidar  = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Generar hash
    if (isset($_POST['generar'])) {
        $clave = SanitizarEntrada::limpiarCadena($_POST['clave'] ?? '');
        if (!empty($clave)) {
            $options      = ['cost' => 13];
            $hashGenerado = password_hash($clave, PASSWORD_BCRYPT, $options);
        }
    }

    // Validar hash
    if (isset($_POST['validar'])) {
        $textoValidar = $_POST['texto_validar'] ?? '';
        $hashValidar  = $_POST['hash_validar']  ?? '';
        if (password_verify($textoValidar, $hashValidar)) {
            $resultado = "La contraseña coincide con el hash.";
        } else {
            $resultado = "La contraseña NO coincide con el hash.";
        }
    }
}

include_once("comunes/cabecera.php");
?>

<div class="container" style="display:block; padding:30px;">
    <div class="dashboard-card">
        <h2 style="color:#e94560; margin-bottom:20px;">
            Generador y Validador de Hash
        </h2>

        <!-- SECCIÓN GENERAR -->
        <h3 style="margin-bottom:15px;">Generar Hash</h3>
        <form method="POST" action="generarHash.php">
            <fieldset>
                <legend>Texto a hashear</legend>
                <input type="text" name="clave" placeholder="Escribe una contraseña">
            </fieldset>
            <button type="submit" name="generar" class="btn" 
                    style="max-width:200px; margin-top:10px;">
                Generar Hash
            </button>
        </form>

        <?php if ($hashGenerado): ?>
        <div class="privilegios-box" style="margin-top:15px;">
            <strong>Hash generado (bcrypt cost 13):</strong><br><br>
            <?php echo htmlspecialchars($hashGenerado); ?>
        </div>
        <?php endif; ?>

        <hr style="border-color:rgba(255,255,255,0.1); margin:25px 0;">

        <!-- SECCIÓN VALIDAR -->
        <h3 style="margin-bottom:15px;">Validar Hash</h3>
        <form method="POST" action="generarHash.php">
            <fieldset>
                <legend>Contraseña en texto plano</legend>
                <input type="text" name="texto_validar" 
                       placeholder="Contraseña original"
                       value="<?php echo htmlspecialchars($textoValidar); ?>">
            </fieldset>
            <fieldset style="margin-top:10px;">
                <legend>Hash a comparar</legend>
                <input type="text" name="hash_validar" 
                       placeholder="Pega el hash aquí">
            </fieldset>
            <button type="submit" name="validar" class="btn btn-secondary" 
                    style="max-width:200px; margin-top:10px;">
                Validar Hash
            </button>
        </form>

        <?php if ($resultado): ?>
        <div class="privilegios-box" style="margin-top:15px;">
            <?php echo $resultado; ?>
        </div>
        <?php endif; ?>

        <hr style="border-color:rgba(255,255,255,0.1); margin:25px 0;">

        <div style="text-align:center;">
            <a href="login.php" class="btn btn-secondary" 
               style="display:inline-block; text-decoration:none; 
                      max-width:200px;">
                ← Volver al Login
            </a>
        </div>
    </div>
</div>

</body>
</html>