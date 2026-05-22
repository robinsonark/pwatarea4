<?php
session_start();
require 'conexion.php';

// Si no hay sesión iniciada, bloqueamos el acceso
if (!isset($_SESSION['rol'])) {
    die("Acceso denegado");
}

$rol = $_SESSION['rol'];
// Leemos los datos que nos envía el fetch (vienen en formato JSON)
$datos = json_decode(file_get_contents("php://input"), true);
$accion = $datos['accion'] ?? '';
// 1. Lógica para Agregar Tarea
if ($accion == 'agregar') {
    if ($rol !== 'admin') die("No tienes permiso");
    
    $descripcion = $conn->real_escape_string($datos['descripcion']);
    // Si el usuario no selecciona fecha, se guarda como NULL en la BD
    $fecha_limite = !empty($datos['fecha_limite']) ? "'" . $conn->real_escape_string($datos['fecha_limite']) . "'" : "NULL";
    
    $sql = "INSERT INTO tareas (descripcion, fecha_limite) VALUES ('$descripcion', $fecha_limite)";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "ok"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
}

// 3. Lógica para Eliminar Tarea
if ($accion == 'eliminar') {
    if ($rol !== 'admin') die("No tienes permiso");
    
    $id = intval($datos['id']);
    $sql = "DELETE FROM tareas WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "ok"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
}
?>