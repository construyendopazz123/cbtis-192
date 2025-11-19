<?php
$host = "localhost";
$user = "root"; // cambia si usas otro usuario
$pass = ""; // cambia si tienes contraseña
$dbname = "mi_web";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
