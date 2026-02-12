<?php 
session_start();

if (!empty($_POST)) 
{
    $alert='';
    if (empty($_POST['servicio']) ||  empty($_POST['descripcion']) )  {
        $alert= '<p class="msg_error">Todos los campos son obligatorios.</p>';
    }else{
  include "../../../conexion/coneccion.php";

        $servicio = mysqli_real_escape_string($conection,$_POST['servicio']);
        $descripcion =mysqli_real_escape_string($conection,$_POST['descripcion']);


        $nombre_imagen = $_FILES["imagen"]["name"];
         $nombre_temporal = $_FILES["imagen"]["tmp_name"];
          $tipo_archivo = $_FILES["imagen"]["type"];
         $destino = "../../../assets/images/service/".$nombre_imagen;


          if ($tipo_archivo == "image/jpg" || $tipo_archivo == "image/jpeg" || $tipo_archivo == "image/png" || $tipo_archivo == "image/gif" ) {
            move_uploaded_file($nombre_temporal, $destino);
             
          }
          

    
            $query_insert =mysqli_query($conection,"INSERT INTO servicios(nombre_servicio,imagen_servicio,descripcion_servicio)VALUES('$servicio','$nombre_imagen','$descripcion')");
          if ($query_insert) {
                
                $alert='<p class="msg_save">Servicio Subido Correctamente.</p>';
           
            }else{
                $alert='<p class="msg_error">Error al Subir Articulo .</p>';
            }
        }
}
 ?>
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
  <!-- Toastr -->
  <link rel="stylesheet" href="../../plugins/summernote/summernote-bs4.min.css">
  <!-- CodeMirror -->
  <link rel="stylesheet" href="../../plugins/codemirror/codemirror.css">
  <link rel="stylesheet" href="../../plugins/codemirror/theme/monokai.css">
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
            <h1>Servicios</h1>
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


    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
  
   

     
        <div class="row">
          <div class="col-12">
        
         
                    
            <div class="card">
              <div class="card-header">
  
              <button class="btn btn-primary mb-2 col-2 mb-4" type="button" onclick="frmServicio();">Nuevo Producto <i class="fas fa-plus"></i></button>
              </div>
             
              <!-- /.card-header -->
              <div class="card-body">
             
                <table id="example1" class="table table-bordered table-striped">
                  <thead class="bg-gradient-info">
                  <tr>
                     <th>Id</th>
                     <th>Nombre del servicio</th>
                     <th>Imagen</th>
                     <th>descripcion</th>
                 
                

                    <th>acciones</th>
                  </tr>
                  </thead>
                  <tbody>

              
                  <tr>
                  <td></td>
                  <td></td>
                  <td></td>  
                  <td></td> 
                   
             
                  
                    
                    <td class="project-actions text-left">
                          
                          <a class="btn btn-info btn-sm editbtn" href="" data-toggle="modal" data-target="#modal-xl">
                              <i class="fas fa-pencil-alt">
                              </i>
                              Editar
                          </a>
                          <a class="btn btn-danger btn-sm " href="#">
                              <i class="fas fa-trash">
                              </i>
                              Eliminar
                          </a>
                      </td>
                   
                  </tr>
        
                
                  </tbody>
                
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <div id="nuevo_producto" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="title">Nuevo servicio</h5>
                                                <button class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body" >
                                               
                                            <form action="" method="post" id="frmServicios" enctype="multipart/form-data">
                                                <div class="form-group">
                                           
                                                  <label for="codigo">Nombre del Servicio</label>
                                                  <input type="text" id="servicio" name="servicio" class="form-control" type="text">
                                                </div>
                                                <div class="form-group">
                                                  <label for="nombre">Descripción</label>
                                              
                                                  <textarea class="form-control" name="descripcion" id="summernote" ></textarea>
                                                </div>
                                                <div class="row" >
                                                 <div class="col-md-6">
                                                    <div class="form-group">
                                                      <label for="precio_compra">Imagen</label>
                                                       <input type="file" id="precio_compra" name="imagen" class="form-control" type="password">
                                                   </div>
                                                    </div>
                                               
                                                </div>
                                          
                                          
                                               
                                               
                                              <input type="submit" class="btn btn-primary col-md-12" value="registrar servoicio">
                                            </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
   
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
<script src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../../plugins/jszip/jszip.min.js"></script>
<script src="js/productos.js"></script>
<script src="../../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../../plugins/pdfmake/vfs_fonts.js"></script>
<script src="../../plugins/sweetalert2/sweetalert2.min.js"></script>
<!-- Toastr -->
<script src="../../plugins/toastr/toastr.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="../../plugins/summernote/summernote-bs4.min.js"></script>
<!-- CodeMirror -->
<script src="../../plugins/codemirror/codemirror.js"></script>
<script src="../../plugins/codemirror/mode/css/css.js"></script>
<script src="../../plugins/codemirror/mode/xml/xml.js"></script>
<script src="../../plugins/codemirror/mode/htmlmixed/htmlmixed.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../../dist/js/demo.js"></script>
<script src="js/debe.js"></script>




<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["excel", "pdf", "print"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
<script>
  $(function () {
    // Summernote
    $('#summernote').summernote()

    // CodeMirror
  
  })
</script>

</html>
