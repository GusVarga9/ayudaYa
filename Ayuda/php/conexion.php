<?php
$servername = "localhost";
$username = "root";   // cambia si tu mysql tiene otro usuario
$password = "";       // cambia si tienes clave
$database = "ayuda";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("❌ Conexión fallida: " . $conn->connect_error);
}
?>
