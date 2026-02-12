<?php
session_start();
include "../../../conexion/coneccion.php";

if (!empty($_POST)) {
    $alert = '';

    if (
        empty($_POST['titulo']) ||
        empty($_POST['descripcion']) ||
        empty($_POST['descripcion_corta'])
    ) {
        $alert = '<p class="msg_error">Todos los campos son obligatorios.</p>';
    } else {
        $id = $_REQUEST['id'];

        // Función para generar slug
        function generarSlug($titulo) {
            $slug = strtolower($titulo);
            $slug = iconv('UTF-8', 'ASCII//TRANSLIT', $slug);
            $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
            return trim($slug, '-');
        }

        // Escapar primero, luego generar slug
        $titulos = mysqli_real_escape_string($conection, $_POST['titulo']);
        $descripcion = mysqli_real_escape_string($conection, $_POST['descripcion']);
        $descripcion_corta = mysqli_real_escape_string($conection, $_POST['descripcion_corta']);
        
        $slug_generado = generarSlug($titulos);
        $slug = mysqli_real_escape_string($conection, $slug_generado);

        // Actualizar los datos
        $sql_update = mysqli_query($conection, "UPDATE blog SET 
            titulo = '$titulos',
            descripcion = '$descripcion',
            descrip_corta = '$descripcion_corta',
            slug = '$slug'
            WHERE id = $id");

        if ($sql_update) {
            $alert = '<p class="msg_save">Artículo actualizado correctamente.</p>';
        } else {
            $alert = '<p class="msg_error">Error al actualizar el artículo.</p>';
        }
    }
}

// Mostrar datos
if (empty($_REQUEST['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_REQUEST['id'];
$sql = mysqli_query($conection, "SELECT * FROM blog WHERE id = $id");
$result_sql = mysqli_num_rows($sql);

if ($result_sql == 0) {
    header('Location: index.php');
    exit;
} else {
    while ($data = mysqli_fetch_array($sql)) {
        $id = $data['id'];
        $titulo = $data['titulo'];
        $descripcion_corta = $data['descrip_corta'];
        $descripcion = $data['descripcion'];
        $slug = $data['slug']; // Nuevo campo
    }
}
?>

<script>
document.getElementById("titulo").addEventListener("input", function() {
    let titulo = this.value;
    let slug = titulo
        .toLowerCase()
        .normalize("NFD").replace(/[\u0300-\u036f]/g, "") // elimina acentos
        .replace(/[^a-z0-9\s-]/g, "") // elimina caracteres especiales
        .trim()
        .replace(/\s+/g, "-"); // reemplaza espacios por guiones

    document.getElementById("slug").value = slug;
});
</script>

<!DOCTYPE html>
 <html lang="en">
 <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Libro diario </title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
  <link rel="stylesheet" href="../../plugins/summernote/summernote-bs4.min.css">
  <!-- CodeMirror -->
  <link rel="stylesheet" href="../../plugins/codemirror/codemirror.css">
  <link rel="stylesheet" href="../../plugins/codemirror/theme/monokai.css">
  <!-- SimpleMDE -->
  <link rel="stylesheet" href="../../plugins/simplemde/simplemde.min.css">
  <!-- Toastr -->
  <link rel="stylesheet" href="../../plugins/toastr/toastr.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../../dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

  <!-- Navbar -->
<?php include "../include/nav.php"; ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
<?php include "../include/aside.php"; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Todos los negocios</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Inicio</a></li>
              <li class="breadcrumb-item active">Libro diario</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
 
   <hr>
   <div class="alert"><?php echo isset($alert) ? $alert :''; ?></div>
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
      <div class="card card-warning">
              <div class="card-header">
                <h3 class="card-title">Agregar Articulos </h3>
              </div>
              <!-- /.card-header -->
            
              <div class="card-body">

                <form method="post" enctype="multipart/form-data">
                  <div class="row">
                    <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Titulo </label>
                        <input type="text" class="form-control" id="titulo" placeholder="Escribe el titulo" name="titulo" value="<?php echo $titulo ; ?>">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <!-- select -->
                      <div class="form-group">
                        <label>Categoriá</label>
                        <select class="form-control" name="categorias">
                          <option>option 1</option>
                          <option>option 2</option>
                          <option>option 3</option>
                          <option>option 4</option>
                          <option>option 5</option>
                        </select>
                   
                    </div>
                    </div>
                  </div>
                    <div class="row">
                       <div class="col-sm-6">
                  <div class="form-group">
                        <label>Descripcion corta </label>
                        <input type="text" class="form-control" placeholder="Escribe dos parafos de la descripcion" name="descripcion_corta" value="<?php echo $descripcion_corta; ?>">
                      </div>
                      </div>

                        <div class="col-sm-6">
                  <div class="form-group">
                        <label>Slug </label>
                        <input type="text" class="form-control" id="slug" placeholder="Escribe dos parafos de la descripcion" name="slug" value="<?php echo $slug; ?>">
                      </div>
                      </div>
                      </div>
                  <div class="row">
                    <div class="col-sm-12">
                      <!-- Select multiple-->
                      <div class="form-group">
                        <label>Descripcion</label>
                        <textarea id="summernote" height="1000" name="descripcion" value="<?php echo $descripcion; ?>"> </textarea>
                      </div>
                    </div>
                
                  </div>
   
                  <div class="form-group">
                    <!-- <label for="customFile">Custom File</label> -->

                   
                  </div>


                  <input class="btn btn-primary col-md-12"  type="submit" value="subir articulo">
           
                </form>
              </div>
              <!-- /.card-body -->
            </div>
      </div>
      <!-- /.container-fluid -->
    </section>
       <!-- Main content -->


   
  </div>

  <footer class="main-footer">
    <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 3.2.0
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
  
<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="../../plugins/summernote/summernote-bs4.min.js"></script>
<!-- CodeMirror -->
<script src="../../plugins/codemirror/codemirror.js"></script>
<script src="../../plugins/codemirror/mode/css/css.js"></script>
<script src="../../plugins/codemirror/mode/xml/xml.js"></script>
<script src="../../plugins/codemirror/mode/htmlmixed/htmlmixed.js"></script>
<script src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../../plugins/jszip/jszip.min.js"></script>
<script src="../../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../../plugins/pdfmake/vfs_fonts.js"></script>
<script src="../../plugins/sweetalert2/sweetalert2.min.js"></script>
<!-- Toastr -->
<script src="../../plugins/toastr/toastr.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../../dist/js/demo.js"></script>
<script>
  $(function () {
    // Summernote
    $('#summernote').summernote()

    // CodeMirror
  
  })
</script>



</html>
