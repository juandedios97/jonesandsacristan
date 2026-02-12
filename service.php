<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- x-icon -->
    <link rel="shortcut icon" href="assets/css/favicon.png" type="image/x-icon">

    <!-- Other css -->
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/icofont.min.css">
    <link rel="stylesheet" href="assets/css/swiper.min.css">
    <link rel="stylesheet" href="assets/css/odometer.css">
    <link rel="stylesheet" href="assets/css/lightcase.css">
    <link rel="stylesheet" href="assets/css/style.css">
 <link href="assets/images/logo.png" rel="icon">
       <link href="assets/images/logo.png" rel="apple-touch-icon">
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
    <div class="pageheader padding-tb bg-img" style="">
        <div class="container">
            <div class="pageheader__area text-center">
                <h2>Servicios</h2>
            
            </div>
        </div>
    </div>
    <!-- ==========Banner Section Ends Here========== -->
    <style>
    h1,h2,h3,h4,h5,h6{
        text-transform: none !important;
    }
    a{
        text-transform: none !important;
    }
</style>
    
    <!-- ==========Service Section Start Here========== -->
    <div class="service service--one padding-tb">
        <div class="container">
            <div class="section__header text-center wow fadeInUp" data-wow-delay=".5s">
       
                <h2>Conoce nuestros Servicios</h2>
            </div>
            <div class="section__wrapper">
                <div class="row justify-content-center align-items-center g-4">
                <?php

include "conexion/coneccion.php";

$consulta_publicacion = mysqli_query($conection, "SELECT * FROM servicios  ORDER BY id_servicio DESC ");

while ($registro_publicacion = mysqli_fetch_array($consulta_publicacion)) {

	
?>

                    <div class="col-lg-4 col-sm-6 col-12 wow fadeInUp" data-wow-delay=".5s">
                        <div class="service__item">
                            <h5><a href="service-single.php?id=<?= $registro_publicacion['id_servicio'] ?>"><?= $registro_publicacion['nombre_servicio'] ?></a></h5>
                            <img src="assets/images/service/<?= $registro_publicacion['imagen_servicio'] ?>" alt="rajib raj">
                            <p></p>
                        </div>
                        
                    </div>
                    
                    <?php  }  ?>
                
                 
                </div>
                <div class="text-center mt-4 mt-lg-5 wow fadeInUp" data-wow-delay=".5s">
             
                </div>
            </div>
        </div>
    </div>
    <!-- ==========Service Section Ends Here========== -->

    
    <!-- ==========Consultancy Section Start Here========== -->
    <div class="consultancy padding-tb bg-img" style="background-image: url(assets/images/consultancy/bg/bg.jpg);">
        <div class="container">
            <div class="row justify-content-center align-items-center g-4">
                <div class="offset-lg-6 col-lg-6 col-12 wow fadeInUp" data-wow-delay=".5s">
                    <div class="consultancy__contact">
                        <h2>Cuentanos</h2>
            <p>No encontramos en Avenida HaSSan II s/n, Edificio DOM, tercer piso, puerta dos. Malabo, República de Guinea Ecuatorial</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ==========Consultancy Section Ends Here========== -->

    
    <!-- ==========Pricing Section Start Here========== -->

    <!-- ==========Pricing Section Ends Here========== -->

    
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