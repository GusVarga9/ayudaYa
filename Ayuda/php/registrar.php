<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexion.php"); // conexión a la BD

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $contrasena = password_hash($_POST["contrasena"], PASSWORD_BCRYPT);

    // Verificar si el correo ya existe
    $check = $conn->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $check->bind_param("s", $correo);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $mensaje = "❌ El correo ya está registrado. <a href='../login.html'>Inicia sesión aquí</a>";
    } else {
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, contrasena) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $correo, $contrasena);

        if ($stmt->execute()) {
            $mensaje = "✅ Registro exitoso. <a href='../login.html'>Inicia sesión aquí</a>";
        } else {
            $mensaje = "❌ Error al registrar: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - AyudaYA</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Registro de Usuario</h2>

    <?php if (isset($mensaje)) echo "<p>$mensaje</p>"; ?>

    <form action="registrar.php" method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" placeholder="Tu nombre" required><br><br>

        <label>Correo:</label>
        <input type="email" name="correo" placeholder="Tu correo" required><br><br>

        <label>Contraseña:</label>
        <input type="password" name="contrasena" placeholder="Contraseña" required><br><br>

        <button type="submit">Registrarme</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="../login.html">Inicia sesión</a></p>
</body>
</html>
