<?php
session_start();
include_once "../conexion/coneccion.php";

// Verificamos que la solicitud se haya hecho por método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Capturamos y limpiamos los datos del formulario
    $id = mysqli_real_escape_string($conection, $_POST['articleId']);
    $nombre = mysqli_real_escape_string($conection, $_POST['name']);
    $email = mysqli_real_escape_string($conection, $_POST['email']);
    $mensaje = mysqli_real_escape_string($conection, $_POST['message']);
    
    // Verificamos que los campos requeridos no estén vacíos
    if (!empty($nombre) && !empty($email) && !empty($mensaje)) {
        
        // Insertamos el comentario en la base de datos
        $query_insert = mysqli_query($conection, "INSERT INTO cometarios (nombre, id_post, email, mensaje, fecha) 
                                                  VALUES ('$nombre', '$id', '$email',  '$mensaje', NOW())");
        
        if ($query_insert) {
            // Respuesta exitosa
            echo json_encode(['status' => 'success', 'message' => 'Comentario registrado correctamente']);
        } else {
            // Error en la inserción
            echo json_encode(['status' => 'error', 'message' => 'Error al registrar el comentario']);
        }
        
    } else {
        // Campos requeridos faltantes
        echo json_encode(['status' => 'error', 'message' => 'Todos los campos requeridos deben completarse']);
    }
    
} else {
    // Si no es una solicitud POST, mostramos un mensaje de error
    echo json_encode(['status' => 'error', 'message' => 'Método de solicitud no válido']);
}

?>
