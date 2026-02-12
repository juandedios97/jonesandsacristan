<?php

include_once "../../../../coneccion/coneccion.php";

$id= mysqli_real_escape_string($conection,$_POST['id']);
$titulo= mysqli_real_escape_string($conection,$_POST['titulo']);
$desripcion= mysqli_real_escape_string($conection,$_POST['descripcion']);



if (!empty($titulo)  && !empty($descripcion))

{


$sql2 = mysqli_query($conection, "UPDATE publicaciones SET titulo_publicacion= '$titulo',email='$email',descripcion='$desripcion' WHERE id = '$id' ");
      if($sql2){
        echo "Negocio Editado correctamente"; 
}else{
         echo "Error "; 
}

}else{
  echo "Todos los campos son requeridos";   
}


?>
