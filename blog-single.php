<?php 
include "conexion/coneccion.php";

$id = $_GET['id'];

$consulta_publicacion = mysqli_query($conection, "SELECT * FROM blog WHERE id = $id  ");

while ($registro_publicacion = mysqli_fetch_array($consulta_publicacion)) {

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2609170291778653"
     crossorigin="anonymous"></script>
    <!-- x-icon -->
	 <title><?php echo $registro_publicacion['titulo'];?></title>
     <meta name="description" content="<?php echo $registro_publicacion['descrip_corta'];?>">
    <link rel="shortcut icon" href="img/favicon.ico" type="assets/images/blog/<?= $registro_publicacion['img_principal'] ?>">
    <link rel="apple-touch-icon" type="image/x-icon" href="assets/images/blog/<?= $registro_publicacion['img_principal'] ?>">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="assets/images/blog/<?= $registro_publicacion['img_principal'] ?>">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="assets/images/blog/<?= $registro_publicacion['img_principal'] ?>">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="assets/images/blog/<?= $registro_publicacion['img_principal'] ?>">
    <link href="assets/images/blog/<?= $registro_publicacion['img_principal'] ?>" rel="icon">
    <link href="assets/images/blog/<?= $registro_publicacion['img_principal'] ?>" rel="apple-touch-icon">
    <meta name="keywords" content="<?php echo $registro_publicacion['keywords']; ?>">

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

    <div class="pageheader padding-tb bg-img mt-5">

        <div class="container">

            <div class="pageheader__area text-center mt-4">

                <h2>Blog</h2>

            

            </div>

        </div>

    </div>

    <!-- ==========Banner Section Ends Here========== -->



    

    <!-- ==========Blog Section Start Here========== -->

    <div class="blog blog--classic ">

        <div class="container">

            <div class="section__wrapper">

                <div class="row g-4">

                    <div class="col-lg-8 col-12">

                        <div class="row g-4 justify-content-center">

                            <div class="col-12">

                            <?php

include "conexion/coneccion.php";

$consulta_publicacion = mysqli_query($conection, "SELECT * FROM blog WHERE id = $id  ");

while ($registro_publicacion = mysqli_fetch_array($consulta_publicacion)) {

?>

                                <div class="blog__item">

                                    <div class="blog__thumb">

                                        <img src="assets/images/blog/<?= $registro_publicacion['img_principal'] ?>" alt="rajibraj" class="w-100">

                                        <span class="date"><i class="fa-solid fa-calendar-days"></i> <?= $registro_publicacion['fecha'] ?></span>

                                    </div>

                                    <div class="blog__content">

                                        <h3><?= $registro_publicacion['titulo'] ?></h3>

                                        <div class="blog__meta">

                                            <ul>

                                                <li><a href="#"><i class="fa-solid fa-user"></i>Gemma Jones Ndjoli</a></li>

                                                <li><a href="#"><i class="fa-solid fa-message"></i></a><span>(0)</span></li>

                                            </ul>

                                        </div>

                                        <p><?= $registro_publicacion['descripcion'] ?></p>



                                

                                    </div>

                                </div>

                                <?php  }  ?>

                                <div class="tags-section bg-white">

                                  

                                    <ul class="social-link-list d-flex flex-wrap">

                                        <li><a href="#" class="facebook"><i class="fa-brands fa-facebook-f"></i></a></li>

                                        <li><a href="#" class="instagram"><i class="fa-brands fa-instagram"></i></a></li>

                                        <li><a href="#" class="twitter"><i class="fa-brands fa-twitter"></i></a></li>

                                        <li><a href="#" class="linkedin"><i class="fa-brands fa-linkedin-in"></i></a></li>

                                    </ul>

                                </div>

                            </div>

                            <div class="sidebar">

                                <div class="row g-4">

                                    <div class="col-12">

                                        <div class="sidebar__relatedpost">

                                            <div class="head">

                                                <h5>Otros Articulos</h5>

                                            </div>

                                            <div class="body">

                                                <ul>

                                                <?php



include "conexion/coneccion.php";



$consulta_publicacion = mysqli_query($conection, "SELECT * FROM  blog  ORDER BY id DESC LIMIT 2");



while ($registro_publicacion = mysqli_fetch_array($consulta_publicacion)) {



	

?>

                                                    <li>

                                                        <div class="thumb">

                                                            <a href="blog-single.php?id=<?= $registro_publicacion['id'] ?>"><img src="assets/images/blog/<?= $registro_publicacion['img_principal'] ?>" alt="rajibraj"></a>

                                                        </div>

                                                        <div class="content">

                                                            <h6><a href="blog-single.php?id=<?= $registro_publicacion['id'] ?>"><?= $registro_publicacion['titulo'] ?>.</a></h6>

                                                            <span><?= $registro_publicacion['fecha'] ?></span>

                                                        </div>

                                                    </li>

                                                    <?php  }  ?>

                                              

                                                </ul>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-12">

                                        <div class="sidebar__author">

                                            <div class="body">

                                                <div class="thumb">

                                                    <img src="assets/images/team/gema.jpg" alt="rajib raj">

                                                </div>

                                                <div class="content">

                                                    <h5>Gemma Jonnes Ndjoli</h5>

                                                    <span>Gerente de Jones & Sacristán </span>

                                                    <p>Abogada Nº 228 del Ilustre Colegio de Abogados de la República de Guinea Ecuatorial;

-Abogada del Ilustre Colegio de Abogados de Madrid 96.340

-Licenciada en Derecho por la Universidad Nacional de Educación a Distancia (UNED);

-Experta en Derecho Fiscal Tributario Internacional certificada por el Centro de Estudios Financieros de Madrid (CEF);

- Máster en Tributación y Asesoría Fiscal por el Centro  de Estudios Financieros de Madrid (CEF);

- Posgrado Experto Contable (Universidad de Valencia)

</p>

                                                    <ul>

                                                        <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>

                                                        <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>

                                                        <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>

                                                        <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>

                                                    </ul>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                  

                                    <div class="col-12">
    <div class="sidebar__comment">
        <div class="head">
            <h5 id="commentCount">0 Comentarios</h5>
        </div>
        <div class="body" id="commentsContainer">
            <!-- Los comentarios se cargarán aquí mediante AJAX -->
        </div>
    </div>
</div>

                                    <div class="col-12">
    <div class="sidebar__commentForm">
        <div class="head">
            <h5>Dejanos un comentario</h5>
        </div>
        <div class="body">
            <form id="commentForm">
                <input type="hidden"  id="articleId" name="articleId" value="<?php echo $id ?>"> <!-- Cambia esto por el ID real del artículo -->
                <input type="text"    id="name" name="name" placeholder="Nombre Completo">
                <input type="email"   id="email" name="email" placeholder="Email ">
              
                <textarea id="message" cols="30" rows="5" name="message" placeholder="Dejanos tu comentario"></textarea>
                <button type="submit" class="lab-btn">Comentar</button>
            </form>
        </div>
    </div>
</div>



                               

                                </div>

                            </div>

                        </div>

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

                                   <!-- ==========Blog Section Ends Here  ========== -->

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
                                                    <li>

                                                        <a href="categorias.php?id=<?= $registro_publicacion['id_servicio'] ?>"><i class="fa-solid fa-folder-closed"></i> <?= $registro_publicacion['nombre_servicio'] ?></a>

                                                        <span></span>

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
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
   $('#commentForm').on('submit', function(e) {
    e.preventDefault(); // Evitar el envío normal del formulario

    // Capturar los datos del formulario
    var formData = new FormData(this);

    $.ajax({
        url: 'php/comentario.php', // Cambia esto por la ruta correcta de tu archivo PHP
        method: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Comentario enviado',
                text: response // Mostrar la respuesta del servidor
            });

            // Limpiar el formulario
            $('#commentForm')[0].reset();
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Hubo un problema al enviar tu comentario. Intenta de nuevo.'
            });
        }
    });
});

</script>
<script>
    $(document).ready(function() {
    // Suponiendo que tienes el ID del artículo disponible en una variable o campo oculto
    var articleId = $('#articleId').val(); // Cambia esto según cómo obtengas el ID del artículo

    function loadComments() {
        $.ajax({
            url: 'php/ver-coment.php', // Cambia esto por la ruta correcta de tu archivo PHP
            method: 'GET',
            data: { articleId: articleId },
            success: function(response) {
                var commentsHtml = '';
                var commentCount = response.length;

                if (commentCount > 0) {
                    $('#commentCount').text(commentCount + ' Comentarios');

                    $.each(response, function(index, comment) {
                        commentsHtml += '<div class="comment">';
                        commentsHtml += '<div class="thumb">';
                        commentsHtml += '<img src="assets/images/logo.png">';
                        commentsHtml += '</div>';
                        commentsHtml += '<div class="content">';
                        commentsHtml += '<div class="content__top">';
                        commentsHtml += '<div class="name">';
                        commentsHtml += '<h6>' + comment.nombre + '</h6>';
                        commentsHtml += '<span>' + new Date(comment.fecha).toLocaleDateString() + ', at ' + new Date(comment.fecha).toLocaleTimeString() + '</span>';
                        commentsHtml += '</div>';
                        commentsHtml += '<div class="reply">';
                    
                        commentsHtml += '</div>';
                        commentsHtml += '</div>';
                        commentsHtml += '<div class="content__bottom">';
                        commentsHtml += '<p>' + comment.mensaje + '</p>';
                        commentsHtml += '</div>';
                        commentsHtml += '</div>';
                        commentsHtml += '</div>';
                    });
                } else {
                    commentsHtml = '<p>No hay comentarios.</p>';
                }

                $('#commentsContainer').html(commentsHtml);
            },
            error: function() {
                $('#commentsContainer').html('<p>Error al cargar los comentarios. Intenta de nuevo.</p>');
            }
        });
    }

    // Cargar los comentarios cuando la página esté lista
    loadComments();
});

</script>
</body>

</html>