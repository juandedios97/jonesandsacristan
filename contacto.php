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
    <style>
    h1,h2,h3,h4,h5,h6{
        text-transform: none !important;
    }
    a{
        text-transform: none !important;
    }
</style>

    <!-- ==========Header Section Starts Here========== -->
    <?Php include "include/header.php" ?>
    <!-- ==========Header Section Ends Here========== -->

    
    <!-- ==========Banner Section Start Here========== -->
    <div class="pageheader padding-tb bg-img" >
        <div class="container">
            <div class="pageheader__area text-center">
                <h2>Contacto</h2>
                <nav aria-label="breadcrumb">
                    
                </nav>
            </div>
        </div>
    </div>
    <!-- ==========Banner Section Ends Here========== -->

    <div class="contact padding-tb contact--three bg-img" style="background-image: url(assets/images/footer/gallery/portal.jpg);">
        <div class="container">
            <div class="section__header text-center transparente">
           
                <h2 class="blanco">¿Tienes alguna duda? Siéntete libre de contactarnos</h2>
            </div>
            <div class="section__wrapper">
                <form action="contact.php" id="contact-form" method="POST">
                    <div class="row g-4 justify-content-center">
                        <div class="col-md-6 col-12">
                            <input type="text" placeholder="Tu nombre*" name="name" id="name" required>
                        </div>
                        <div class="col-md-6 col-12">
                            <input type="email" placeholder="Tu email*" name="email" id="email" required>
                        </div>
                        <div class="col-md-6 col-12">
                            <input type="text" placeholder="¿Servicio que necesitas?" name="subject" id="subject">
                        </div>
                        <div class="col-md-6 col-12">
                            <input type="text" placeholder="Tu número de teléfono" name="number" id="number">
                        </div>
                        <div class="col-12">
                            <textarea name="message" id="message" rows="6" placeholder="Tu mensaje*" required></textarea>
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit" class="lab-btn border-0">Enviar mensaje</button>
                        </div>
                    </div>
                    <p class="form-message"></p>
                </form>
            </div>
        </div>
    </div>
    <!-- ==========Contact Section Start Here========== -->
    <div class="contact padding-tb">
        <div class="container">
            <div class="section__header text-center">
                <h5>¿Cómo contactar con nosotros?</h5>
                <h2></h2>
            </div>
            <div class="section__wrapper">
                <div class="row justify-content-center g-4">
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="contact__item">
                            <div class="contact__icon">
                                <img src="assets/images/contact/icon/01.png" alt="rajib raj">
                            </div>
                            <div class="contact__content">
                                <h5>Visítanos en:</h5>
                                <p> Avenida Hassan II s/n, Edificio DOM, tercer piso, puerta dos. Malabo, República de Guinea Ecuatorial</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="contact__item">
                            <div class="contact__icon">
                                <img src="assets/images/contact/icon/02.png" alt="rajib raj">
                            </div>
                            <div class="contact__content">
                                <h5>Visítanos en el siguiente horario:</h5>
                                <p>Lunes a viernes de 09:00 a 16:30 <span></span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="contact__item">
                            <div class="contact__icon">
                                <img src="assets/images/contact/icon/03.png" alt="rajib raj">
                            </div>
                            <div class="contact__content">
                                <h5>Contactos</h5>
                                <p>+00 240 222 92 1177  <b>info@jonesandsacristan.es</b></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ==========Contact Section Ends Here========== -->

    
    <!-- ==========Contact Section Start Here========== -->
   
    <!-- ==========Contact Section Ends Here========== -->

    
    <!-- ==========Google map Section Start Here========== -->
    <div class="map">
    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15925.270789759887!2d8.7734341!3d3.7407922!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x10669f0ca90a2f65%3A0xef420422f5a0adfa!2sJones%20%26%20Sacrist%C3%A1n%2C%20Despacho%20de%20Abogados!5e0!3m2!1ses-419!2s!4v1715086841924!5m2!1ses-419!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <!-- ==========Google map Section Ends Here========== -->

    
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