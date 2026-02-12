<?php

include_once "../../../../coneccion/coneccion.php";
$id= mysqli_real_escape_string($conection,$_POST['id']);
$nombre_establecimiento= mysqli_real_escape_string($conection,$_POST['nombre']);






if (!empty($nombre_establecimiento))

{


$sql2 = mysqli_query($conection, "UPDATE categoria SET categoria = '$nombre_establecimiento' WHERE id = '$id' ");
      if($sql2){
        echo "Negocio editado correctamente"; 
}else{
         echo "Error "; 
}

}else{
  echo "Todos los campos son requeridos";   
}


?>
