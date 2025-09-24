<?php
include("conexion.php");

if (isset($_GET["token"])) {
    $token = $_GET["token"];

    // Verificar token válido
    $sql = "SELECT id, token_expira FROM usuarios WHERE token_recuperacion=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $expira);
        $stmt->fetch();

        if (strtotime($expira) > time()) {
            // Mostrar formulario de nueva contraseña
            ?>
            <!DOCTYPE html>
            <html lang="es">
            <head>
              <meta charset="UTF-8">
              <title>Restablecer Contraseña</title>
              <link rel="stylesheet" href="../css/style.css">
            </head>
            <body>
              <h2>Restablecer Contraseña</h2>
              <form action="reset_password.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <label>Nueva contraseña:</label>
                <input type="password" name="nueva_contrasena" required minlength="6">
                <button type="submit">Cambiar Contraseña</button>
              </form>
            </body>
            </html>
            <?php
        } else {
            echo "❌ El enlace de recuperación ha expirado.";
        }
    } else {
        echo "❌ Token inválido.";
    }
}

// Procesar nueva contraseña
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $nueva = password_hash($_POST["nueva_contrasena"], PASSWORD_BCRYPT);

    $update = $conn->prepare("UPDATE usuarios SET contrasena=?, token_recuperacion=NULL, token_expira=NULL WHERE id=?");
    $update->bind_param("si", $nueva, $id);

    if ($update->execute()) {
        echo "✅ Contraseña cambiada con éxito. <a href='../login.html'>Inicia sesión</a>";
    } else {
        echo "❌ Error al cambiar contraseña.";
    }
}
?>
