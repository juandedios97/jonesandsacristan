<?php
include_once "../conexion/coneccion.php";

// Recibir el ID del artículo desde la solicitud AJAX
$articleId = mysqli_real_escape_string($conection, $_GET['articleId']);

// Consultar los comentarios para el artículo específico
$query = "SELECT * FROM cometarios WHERE id_post = '$articleId' ORDER BY fecha DESC";
$result = mysqli_query($conection, $query);

$comments = array();

while ($row = mysqli_fetch_assoc($result)) {
    $comments[] = $row;
}

// Devolver los comentarios en formato JSON
header('Content-Type: application/json');
echo json_encode($comments);
?>
