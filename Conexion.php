<?php
$servername = "localhost";
$database = "alumnos";
$username = "root";
$password = "";

$conexion = mysqli_connect($servername, $username, $password, $database);

if (!$conexion) {
    die("❌ Conexión fallida: " . mysqli_connect_error());
}
?>