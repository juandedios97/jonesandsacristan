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
    <link rel="stylesheet" href="assets/css/leyes.css">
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
<style>
   
</style>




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



    <style>

    h1,h2,h3,h4,h5,h6{

        text-transform: none !important;

    }

    a{

        text-transform: none !important;

    }

</style>  

    <!-- ==========Banner Section Start Here========== -->

    <div class="pageheader padding-tb bg-img" >

        <div class="container">

            <div class="pageheader__area text-center">

                <h2>Leyes</h2>

            

            </div>

        </div>

    </div>

    <!-- ==========Banner Section Ends Here========== -->



    

    <!-- ==========Project Section Start Here========== -->

    <div class="project project--three padding-tb">
    <div class="container">
        <h3 class="mb-50">Introduzca la palabra clave de la ley que estás buscando</h3>
        <div class="section__wrapper">
            <div class="form text-center">
                <form action="">
                    <div class="input">
                        <input type="search" class="form-control" id="buscar" placeholder="Buscar ley...">
                    </div>
                    <div class="input boton-ley">
                        <button type="button" class="form-control  center text-center">Buscar ley</button>
                    </div>
                </form>
            </div>
       
            <div class="project__grid grid">
                <div class="row justify-content-center g-4">
                    <div class="col-lg-6 col-12 business">
                        <ol id="resultado">
                            <!-- Los resultados de búsqueda se cargarán aquí -->
                        </ol>
                    </div>
                </div>
            </div>
            <!-- Contenedor para el visor PDF -->
            <div id="pdf-container" style="margin-top: 100px;">
                <!-- El PDF se mostrará aquí cuando el usuario haga clic en un enlace -->
            </div>
        </div>
    </div>
</div>



    <!-- ==========Project Section Ends Here========== -->



    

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

   
<script>
$(document).ready(function(){
    $("#buscar").on("keyup", function(){
        var query = $(this).val();
        if(query != ""){
            $.ajax({
                url: "buscar_ley.php",
                method: "POST",
                data: {query: query},
                success: function(data){
                    $("#resultado").html(data);
                }
            });
        } else {
            $("#resultado").html(""); // Restablece si el campo está vacío
        }
    });

    // Cargar el PDF en un iframe al hacer clic en un enlace
    $(document).on('click', '.pdf-link', function(e){
        e.preventDefault();
        var pdfUrl = $(this).attr('href');
        $("#pdf-container").html('<iframe src="' + pdfUrl +'#toolbar=0" width="100%" height="1000px"></iframe>');
    });
});
</script>




</body>

</html>