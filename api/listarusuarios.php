<?php
header("Content-Type: application/json");

// Conexión a MySQL con la base de datos correcta
$conn = new mysqli("localhost", "root", "", "login_db");

// Verificar conexión
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Error de conexión"]);
    exit();
}

// Consulta correcta a la tabla usuarios
$sql = "SELECT id, username, correo, celular, fecha_registro FROM usuarios";
$result = $conn->query($sql);

$usuarios = [];

while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row;
}

// Salida en JSON
echo json_encode($usuarios);
?>