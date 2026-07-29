<?php
$host     = "localhost";
$usuario  = "root";      // Usuario de XAMPP / WAMP
$password = "";          // Contraseña por defecto (vacía)
$db_name  = "exbook";

$conexion = new mysqli($host, $usuario, $password, $db_name);

if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>