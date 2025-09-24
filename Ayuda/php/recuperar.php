<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST["correo"]);

    $sql = "SELECT id FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $token = bin2hex(random_bytes(16));
        $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $update = $conn->prepare("UPDATE usuarios SET token_recuperacion=?, token_expira=? WHERE correo=?");
        $update->bind_param("sss", $token, $expira, $correo);
        $update->execute();

        // Aquí normalmente se enviaría un email, de momento mostramos el link:
        echo "✅ Se ha generado un enlace de recuperación:<br>";
        echo "<a href='reset_password.php?token=$token'>Restablecer contraseña</a>";
    } else {
        echo "❌ No existe ninguna cuenta registrada con ese correo.";
    }
}
?>
