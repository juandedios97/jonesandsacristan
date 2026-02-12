<?php 
$alert= '';
 session_start();
if (!empty($_SESSION['active'])) {
   header('location:pages/inicio/');
}else{



if (!empty($_POST)) {
 if (empty($_POST['usuario']) || empty($_POST['clave']))
  {
   $alert = 'ingrese su usuario y su contraseña';
 }else{
  require_once "../conexion/coneccion.php";
  $user = mysqli_real_escape_string($conection,$_POST['usuario']);
  $pass =  md5(mysqli_real_escape_string($conection,$_POST['clave']));

  $query = mysqli_query($conection, "SELECT * FROM administradores WHERE usuario = '$user' AND contrasenia = '$pass'");
  $result = mysqli_num_rows($query);

  if ($result > 0) {
    $data = mysqli_fetch_array($query);
   
    $_SESSION['active']= true;
    $_SESSION['id_admin']= $data['id_admin'];
    $_SESSION['nombre']= $data['nombre'];
    $_SESSION['user']=   $data['usuario'];


    header('location:index.php');
  }else{
    $alert = 'datos no validos ';
    session_destroy();

  }
 }
}
}

 ?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Log in</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
  
<div class="login-box">
  <div class="login-logo">
    <a href="../../index2.html"><b>ADMINISTRACION </b>JONES AND SACRISTAN</a>
  </div>
   <div class="bg-danger"> <?php echo isset($alert)? $alert :''; ?> </div>
  <div class="card">
    <div class="card-body login-card-body" style="padding-top:30px  padding-bottom:30px">
      <p class="login-box-msg">Iniciar Sessión</p>

      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="usuario" placeholder="Usuario">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" name="clave" placeholder="contraseña">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <div class="icheck-primary">
              
          </div>
          <!-- /.col -->
      
        <div class="col-12" >
            <button type="submit" class="btn btn-primary btn-block">Entrar</button>
          </div>
        </div>
      </form>


    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>

<script>
  $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000
    });


    $('.toastrDefaultWarning').click(function() {
      toastr.warning('Lorem ipsum dolor sit amet, consetetur sadipscing elitr.')
    });
 
 
 
    $('.toastsDefaultDanger').click(function() {
      $(document).Toasts('create', {
        class: 'bg-danger',
        title: 'Toast Title',
        subtitle: 'Subtitle',
        body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
      })
    });
    $('.toastsDefaultMaroon').click(function() {
      $(document).Toasts('create', {
        class: 'bg-maroon',
        title: 'Toast Title',
        subtitle: 'Subtitle',
        body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
      })
    });
  });
</script>
</body>
</html>
