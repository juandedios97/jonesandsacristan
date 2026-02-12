
<?php 
$servidor ='localhost';
$usuario ='root';
$contraseña ='';
$nombre_db ='jonesdb';


$conection = @mysqli_connect($servidor,$usuario,$contraseña,$nombre_db);
if (!$conection) {
	echo "conexion no establecida";
}

// Configurar charset UTF-8
mysqli_set_charset($conection, charset: "utf8mb4");

 ?>

