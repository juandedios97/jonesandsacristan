<?php
include "conexion/coneccion.php";

if (isset($_POST['query'])) {
    $busqueda = $conection->real_escape_string($_POST['query']);
    $sql = "SELECT * FROM archivos WHERE nombre_archivo LIKE '%$busqueda%' ORDER BY id_archivo DESC";
    $resultado = mysqli_query($conection, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        while ($registro_pdf = mysqli_fetch_array($resultado)) {
            echo "<li><a href='assets/uploads/" . $registro_pdf['pdf'] . "' class='pdf-link'>" . $registro_pdf['nombre_archivo'] . "</a></li>";
        }
    } else {
        echo "<li>No se encontraron resultados</li>";
    }
}
?>
