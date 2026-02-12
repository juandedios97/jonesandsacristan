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
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-2F66DNZ9PW"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-2F66DNZ9PW');
</script>
    <title>Jones & Sacristan - tus expertos internacionales en consultoria legal,fiscal y de negocios</title>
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
    <div class="pageheader padding-tb bg-img mt-5" >
        <div class="container">
            <div class="pageheader__area text-center ">
                <h2 class="mt-5">Blog</h2>
           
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
    
    <!-- ==========Blog Section Start Here========== -->
    <div class="blog blog--one">
        <div class="container">
            <div class="section__wrapper">
                <div class="row g-5 g-lg-4">
                    <div class="col-lg-8 col-12">
                        <div class="row g-4 justify-content-center">
                        <?php

include "conexion/coneccion.php";
$id_categoria = $_GET['id'];

$consulta_publicacion = mysqli_query($conection, "SELECT * FROM  blog  WHERE categoria_id =   $id_categoria   ORDER BY id DESC LIMIT 10");

if (mysqli_num_rows($consulta_publicacion) >0 ) 
{
  ?>

 <?php 
  foreach($consulta_publicacion as $registro_publicacion){
    ?>
                            <div class="col-sm-6 col-12">
                                <div class="blog__item">
                                    <div class="blog__thumb">
                                        <a href="blog-single.php?id=<?= $registro_publicacion['id'] ?>"><img src="assets/images/blog/<?= $registro_publicacion['img_principal'] ?>" alt="rajib raj"></a>
                                        <div class="date"><?= $registro_publicacion['fecha'] ?></div>
                                    </div>
                                    <div class="blog__content">
                                        <div class="blog__meta">
                                            <ul>
                                                <li><a href="#"><i class="fa-solid fa-user"></i>Gemma Jones </a></li>
                                                <li><a href="#"><i class="fa-solid fa-message"></i></a></li>
                                            </ul>
                                        </div>
                                        <h5><a href="blog-single.php?id=<?= $registro_publicacion['id'] ?>"><?= $registro_publicacion['titulo'] ?></a></h5>
                                        <a href="blog-single.html" class="lab-btn">leer</a>
                                    </div>
                                </div>
                            </div>

                            <?php 
                          }
                         ?>
                     

                         <?php


                        }
                        else{
                          ?>
                          <h5>"Lo sentimos, todavía no tenemos artículos en esta categoría." </h5>
                          <?php
                        }
                        ?>
                             

                        
                        
                        </div>
                        <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-center mt-5">
                                <li class="page-item">
                                    <a class="page-link" href="#" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                <li class="page-item"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item">
                                    <a class="page-link" href="#" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                    <div class="col-lg-4 col-12">
                    <div class="sidebar">
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="sidebar__author">
                                        <div class="thumb">
                                            <img src="assets/images/logo.png" alt="rajib raj">
                                        </div>
                                        <div class="content">
                                            <h5>Jones & Sacristán</h5>
                                            <span></span>
                                            <p>Aprende e informate de la mano de profesionales en el sector legal de Guinea Ecuatorial.</p>
                                            <ul>
                                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                                <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                         
                                <div class="col-12">
                                    <div class="sidebar__recentpost">
                                        <div class="head">
                                            <h5>Lo más leido</h5>
                                        </div>
                                        <div class="body">
                                            <ul>
                                            <?php

include "conexion/coneccion.php";

$consulta_publicacion = mysqli_query($conection, "SELECT * FROM  blog  ORDER BY id DESC LIMIT 3");

while ($registro_publicacion = mysqli_fetch_array($consulta_publicacion)) {

	
?>

                                                <li>
                                                    <div class="thumb">
                                                        <a href="blog-single.php?id=<?= $registro_publicacion['id'] ?>"><img src="assets/images/blog/<?= $registro_publicacion['img_principal'] ?>" alt="rajibraj"></a>
                                                    </div>
                                                    <div class="content">
                                                        <h6><a href="blog-single.php?id=<?= $registro_publicacion['id'] ?>"><?= $registro_publicacion['titulo'] ?></a></h6>
                                                        <span><?= $registro_publicacion['fecha'] ?></span>
                                                    </div>
                                                </li>

                                                <?php  }  ?>

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">

<div class="sidebar__categorie">

    <div class="head">

        <h5>Categorias</h5>

    </div>

    <div class="body">

        <div class="content">

            <ul>
            <?php

include "conexion/coneccion.php";

$consulta_publicacion = mysqli_query($conection, "SELECT * FROM servicios  ORDER BY id_servicio DESC ");

while ($registro_publicacion = mysqli_fetch_array($consulta_publicacion)) {


?>
<li><a href="categorias.php?id=<?= $registro_publicacion['id_servicio'] ?>"><i class="fa-solid fa-folder-closed"></i> <?= $registro_publicacion['nombre_servicio'] ?></a><span></span>

                </li>

                <?php  }  ?>   

            </ul>

        </div>

    </div>

</div>

</div>
                            
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ==========Blog Section Ends Here========== -->

    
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