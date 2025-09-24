<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST["correo"]);
    $contrasena = trim($_POST["contrasena"]);

    $sql = "SELECT id, nombre, contrasena, rol FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($contrasena, $row["contrasena"])) {
            $_SESSION["usuario_id"] = $row["id"];
            $_SESSION["usuario_nombre"] = $row["nombre"];
            $_SESSION["usuario_rol"] = $row["rol"];

            echo "✅ Bienvenido " . $row["nombre"];
            // aquí redirigirías a dashboard.php
            // header("Location: ../dashboard.php");
        } else {
            echo "❌ Contraseña incorrecta.";
        }
    } else {
        echo "❌ Correo no encontrado.";
    }
}
?>
