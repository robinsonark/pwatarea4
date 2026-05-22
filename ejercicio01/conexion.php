<?php
$host = "localhost";
$user = "root";      // Usuario por defecto en XAMPP
$password = "";      // Contraseña vacía por defecto en XAMPP
$database = "pwatarea4";

// Crear la conexión usando la extensión MySQLi
$conn = new mysqli($host, $user, $password, $database);

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>