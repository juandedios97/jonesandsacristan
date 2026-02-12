<?php

if(isset($_GET['eliminarUsuario'])){


  include "../../../../conexion/coneccion.php";

   
    $id= mysqli_real_escape_string($conection,$_GET['eliminarUsuario']);

    $sql2 = mysqli_query($conection, "DELETE FROM blog  WHERE id = $id");

}
      if($sql2){
        echo "autorizada"; 
}else{
         echo "Error "; 
}




?>

