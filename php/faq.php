<?php
// Datos conexión
include_once "../conexion/coneccion.php";

// Leer datos JSON enviados desde frontend
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Aquí recogemos las respuestas que envía el frontend
// $data['respuestas'] es un array con las respuestas de usuario
$respuestas_json = json_encode($data['respuestas']); // Guardamos como JSON para conservar el orden y estructura

$ip = $_SERVER['REMOTE_ADDR'];

// Preparar y ejecutar consulta para evitar SQL Injection
$stmt = $conection->prepare("INSERT INTO respuestas_chat (ip, respuestas) VALUES (?, ?)");
$stmt->bind_param("ss", $ip, $respuestas_json);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $conection->error]);
}

$stmt->close();
$conection->close();
?>
