<?php 
session_start();

include "../../../conexion/coneccion.php";
if (!empty($_POST)) {
     
    if (empty($_POST['id_articulo'])) 
    {
        header("location:index.php");
        mysqli_close($conection);
     }

	$idarticulo =$_POST['id_articulo'];

	$query_delete = mysqli_query($conection," DELETE FROM  archivos WHERE id_archivo = $idarticulo ");

	if ($query_delete) {
		header("location:index.php");
	
	}else{
		echo "error al eliminar";
	}
}




if (empty($_REQUEST['id']) ){
	header("location: lista_clientes.php");
	mysqli_close($conection);
}else{
	
	$articulo = $_REQUEST['id'];

$query = mysqli_query($conection,"SELECT * FROM archivos  WHERE id_archivo = $articulo ");

mysqli_close($conection);
$result = mysqli_num_rows($query);

if ($result > 0) {
	while ($data = mysqli_fetch_array($query)) {
	$articulos = $data['nombre_archivo'];
	
	
	}
}else{

	header("location: index.php");
}

}

?>

<style>
    .data_delete h2{
    font-size: 12pt;
}
.data_delete span{
    font-weight:bold;
    color: #4f72d4;
    font-size: 12pt; 
}
.btn_cancel, .btn_ok{
    width: 124px;
    background:#478ba2;
    color: #fff;
    display: inline-block;
    padding: 5px;
    border-radius: 5px; 
    cursor: pointer;
    margin-left: 15px;
}
.data_delete form{
    background:#fff;
    margin: auto;
    padding: 20px 5px;
    border: 1px solid #d1d1d1; 
}
</style>

<!DOCTYPE html>
<html>
<head>

	<meta charset="utf-8"> 
 
	<title>Eliminar Articulo</title>
</head>
<body>
<section id="container">
<div class="data_delete">
	<h2>Esta seguro que desea eliminar el siguiente registro?</h2> 
	<p>Nombre del articulo: <span><?php echo $articulos;?></span></p>
	<form method="post" action="">
		<input type="hidden" name="id_articulo" value="<?php echo $articulo;?>">
		<a href="lista_clientes.php" class="btn_cancel">Cancelar</a>
		<input type="submit" name="" value="Aceptar" class="btn_ok">
	</form>
</div>
</section>
</body>
</html>