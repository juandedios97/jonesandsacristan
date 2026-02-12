
<?php
session_start();
include_once "../../../../coneccion/coneccion.php";

$nombre_establecimiento= mysqli_real_escape_string($conection,$_POST['nombre']);


$nombre_imagen = $_FILES["imagen"]["name"];
$nombre_temporal = $_FILES["imagen"]["tmp_name"];
 $tipo_archivo = $_FILES["imagen"]["type"];
$destino ="../../../../img/".$nombre_imagen;


 if ($tipo_archivo == "image/jpg" || $tipo_archivo == "image/jpeg" || $tipo_archivo == "image/png" || $tipo_archivo == "image/gif" ) {
   move_uploaded_file($nombre_temporal, $destino);
    
 }
     

$usuario_id = $_SESSION['idUser']; 
$result = 0;


if (!empty($nombre_establecimiento) )

{


	$query_insert = mysqli_query($conection,"INSERT INTO categoria(categoria,img) 
  VALUES('$nombre_establecimiento','$nombre_imagen')");
      if($query_insert)
      {
      
        echo "Categoria Agregada Correctamente"; 
}else {
         echo "Error al Agregar "; 
}

}else{
  echo "Todos los campos son requeridos";   
}

?>
