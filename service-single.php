<?php 

include "conexion/coneccion.php";

$id = $_GET['id'];

$consulta_publicacion = mysqli_query($conection, "SELECT * FROM servicios WHERE id_servicio = $id  ");

while ($registro_publicacion = mysqli_fetch_array($consulta_publicacion)) {

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- x-icon -->
    <link rel="shortcut icon" href="assets/css/favicon.png" type="image/x-icon">
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2609170291778653"
     crossorigin="anonymous"></script>
    <!-- Other css -->
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/icofont.min.css">
    <link rel="stylesheet" href="assets/css/swiper.min.css">
    <link rel="stylesheet" href="assets/css/odometer.css">
    <link rel="stylesheet" href="assets/css/lightcase.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <title>Jones & Sacristan - tus expertos internacionales en consultoria legal,fiscal y de negocios</title>
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-2F66DNZ9PW"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-2F66DNZ9PW');
</script>
</head>
<?php } ?>
<body>
    <!-- preloader start here -->
    <div class="preloader">
        <div class="preloader-inner">
            <div class="preloader-icon">
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
    <!-- preloader ending here -->


    <!-- Search Area start here-->
    <div class="search">
        <div class="search__close">
            <i class="fa-solid fa-circle-xmark"></i>
        </div>
        <div class="search__area">
            <form action="#">
                <input type="text" name="s" placeholder="Sarch Here...">
                <button type="submit"><img src="assets/images/header/icon/04.png" alt="rajib raj"></button>
            </form>
        </div>
    </div>
    <!-- Search Area ending here -->

    
    <!-- ==========Header Section Starts Here========== -->
    <?Php include "include/header.php" ?>
    <!-- ==========Header Section Ends Here========== -->


    <!-- ==========Banner Section Start Here========== -->
    <div class="pageheader padding-tb bg-img" >
        <div class="container">
            <div class="pageheader__area text-center">
             
              
            </div>
        </div>
    </div>
    <!-- ==========Banner Section Ends Here========== -->


    <!-- ==========Service Section Start Here========== -->
    <div class="service service--details padding-tb">
        <div class="container">
            <div class="row flex-row-reverse g-4">
            <?php

include "conexion/coneccion.php";

$consulta_publicacion = mysqli_query($conection, "SELECT * FROM servicios WHERE id_servicio = $id  ");

while ($registro_publicacion = mysqli_fetch_array($consulta_publicacion)) {

	
?>
                <div class="col-lg-8 col-12">
                    <div class="service__maincontent">
                        <img src="assets/images/service/<?= $registro_publicacion['imagen_servicio'] ?>" alt="rajib raj">
                        <h4 class="normal"><?= $registro_publicacion['nombre_servicio'] ?></h4>
                        <p class="texto-servicio"><?php echo ($registro_publicacion['descripcion_servicio']) ;?></p>
                     
                       
                        
                    
                    </div>
                </div>
            
                <div class="col-lg-4 col-12">
                    <div class="service__sidebar">
                        <div class="widget">
                            <div class="widget__service">
                                <div class="widget__head">
                                    <h5>Más sobre nosotros</h5>
                                </div>
                           
                            </div>
                            <?php  }  ?>
                            <div class="widget__brochure">
                                <div class="widget__head">
                                    <h5></h5>
                                </div>
                                <div class="widget__body">
                                    <img src="assets/images/logo.png" alt="rajib raj">
                                    <p>Para cualquier consulta no dudes en contactar con nosotros </p>
                                    <a href="#0" class="lab-btn" download> info@jonesandsacristan.es<i class="fa-solid fa-cloud-arrow-down"></i></a>
                                    <a href="#0" class="lab-btn bg-title mt-3" download>222 92 1177<i class="fa-solid fa-cloud-arrow-down"></i></a>
                                </div>
                            </div>
                       
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ==========Service Section Ends Here========== -->

    
    <!-- ==========Footer Section Ends Here========== -->
    <?Php include "include/footer.php" ?>
    <!-- ==========Footer Section Ends Here========== -->

    
    <!-- scrollToTop start here -->
    <a href="#" class="scrollToTop"><i class="fa-solid fa-arrow-turn-up"></i></a>
    <!-- scrollToTop ending here -->




    <!-- All Scripts -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/swiper.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/circularProgressBar.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/isotope.pkgd.min.js"></script>
    <script src="assets/js/viewport.jquery.js"></script>
    <script src="assets/js/odometer.min.js"></script>
    <script src="assets/js/lightcase.js"></script>
    <script src="assets/js/functions.js"></script>
</body>
</html>