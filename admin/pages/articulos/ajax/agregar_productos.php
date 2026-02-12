
<?php
session_start();
include_once "../../../../coneccion/coneccion.php";

$titulo = mysqli_real_escape_string($conection,$_POST['titulo']);
$categoria = mysqli_real_escape_string($conection,$_POST['id_categoria']);
$descripcion_corta = mysqli_real_escape_string($conection,$_POST['descripcion_corta']);
$descripcion = mysqli_real_escape_string($conection,$_POST['descripcion']);



$nombre_imagen = $_FILES["imagen"]["name"];
$nombre_temporal = $_FILES["imagen"]["tmp_name"];
 $tipo_archivo = $_FILES["imagen"]["type"];
 $destino = "../../../../img/".$nombre_imagen;


 if ($tipo_archivo == "image/jpg" || $tipo_archivo == "image/jpeg" || $tipo_archivo == "image/png" || $tipo_archivo == "image/gif" ) {
   move_uploaded_file($nombre_temporal, $destino);
    
 }



$usuario_id = $_SESSION['idUser']; 
$result = 0;


if (!empty($titulo || $categoria ||$descripcion || $descripcion_corta) )

{


	$query_insert = mysqli_query($conection,"INSERT INTO publicaciones (titulo_publicacion,id_categoria,fecha_registro,descripcion,descripcion_relevante,imagen_post) 
  VALUES('$titulo','$categoria',NOW(),'$descripcion','$descripcion_corta','$nombre_imagen')");
      if($query_insert)
      {
      
        echo "Articulo  registrado correctamente"; 
}else {
         echo "Error "; 
}

}else{
  echo "Todos los campos son requeridos";   
}

?>
