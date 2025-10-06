<?php
$host = "localhost";        // O el servidor de tu hosting
$usuario = "root";          // Cambia esto si usas hosting (ej. byet_host123)
$contrasena = "";           // Tu contraseña
$basedatos = "encuesta";    // Nombre de tu base de datos

$conexion = mysqli_connect($host, $usuario, $contrasena, $basedatos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>