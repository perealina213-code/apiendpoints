<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "login_db";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die(json_encode([
        "status" => "error",
        "message" => "Error de conexión: " . $conn->connect_error
    ]));
}
?>