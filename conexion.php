<?php
$host = "localhost";
$user = "root";
$pass = ""; // En XAMPP suele estar vacío
$db   = "faze_escuela"; // Nombre de tu base de datos

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
echo "¡Conexión exitosa!";
?>