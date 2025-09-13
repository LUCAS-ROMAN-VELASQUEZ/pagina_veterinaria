<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "veterinaria";

$conexion = new mysqli($host, $user, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Configurar charset
$conexion->set_charset("utf8mb4");

// Función para sanitizar inputs
function limpiar_input($data) {
    global $conexion;
    return htmlspecialchars($conexion->real_escape_string(trim($data)));
}
?>