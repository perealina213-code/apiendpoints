<?php
header("Content-Type: application/json");

// Conexión
$conn = new mysqli("localhost", "root", "", "login_db");

$data = json_decode(file_get_contents("php://input"));

$username = $data->username;
$password = $data->password;
$correo = $data->correo;
$celular = $data->celular;

$sql = "INSERT INTO usuarios (username, password, correo, celular)
        VALUES ('$username', '$password', '$correo', '$celular')";

if ($conn->query($sql)) {
    echo json_encode(["status" => "success", "message" => "Registro exitoso"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error al registrar"]);
}
?>