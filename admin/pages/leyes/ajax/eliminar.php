<?php

if(isset($_GET['eliminarUsuario'])){

  include_once "../../../../coneccion/coneccion.php";

   
    $id= mysqli_real_escape_string($conection,$_GET['eliminarUsuario']);

    $sql2 = mysqli_query($conection, "DELETE FROM negocios  WHERE id = $id");

}
      if($sql2){
        echo "autorizada"; 
}else{
         echo "Error "; 
}




?>

