<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$conexion = new mysqli("localhost", "root", "", "login_db");

if ($conexion->connect_error) {
    die(json_encode(["error" => "Error de conexión: " . $conexion->connect_error]));
}

// Leer el JSON recibido
$inputJSON = file_get_contents("php://input");
$datos = json_decode($inputJSON, true);

$username = $datos['username'] ?? '';
$password = $datos['password'] ?? '';

$sql = "SELECT * FROM usuarios WHERE username = '$username'";
$result = $conexion->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if ($user["password"] === $password) {
        echo json_encode([
            "status" => "success",
            "message" => "Login exitoso",
            "user" => [
                "id" => $user["id"],
                "username" => $user["username"]
            ]
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Contraseña incorrecta"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Usuario no encontrado"
    ]);
}

?>