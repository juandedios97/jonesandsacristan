<footer class="footer bg-img" style="background-color:#034076;">
        <div class="footer__top">
            <div class="container">
                <div class="row justify-content-center g-4">
                    <div class="col-lg-4 col-sm-6 col-12 wow fadeInUp mt-10" data-wow-delay=".5s">
                        <div class="footer__about">
                           <p>Nosotros</p>
                            <p>Ofrecemos a nuestros clientes asistencia profesional mediante un valor añadido de primera clase, combinado con la aplicación de un conocimiento profundo de las  áreas de práctica legal en las que destacamos por ser expertos.</p>
                            <h6>Síguenos</h6>
                            <ul>
                                <li>
                                    <a href="#"><i class="fa-brands fa-facebook-f"></i> <span>Facebook</span></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fa-brands fa-instagram"></i> <span>instagram</span></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fa-brands fa-linkedin-in"></i> <span>linkedin</span></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fa-brands fa-twitter"></i> <span>twitter</span></a>
                                </li>
                            </ul>
                        </div>
                       </div>
                    <div class="col-lg-4 col-sm-6 col-12 wow fadeInUp" data-wow-delay=".5s">
                        <div class="footer__post">
                            <div class="footer__title">
                                <h7 style="color:#fff">Noticias Recientes</h7>
                            </div>
                            <ul>
                            <?php

                            include "conexion/coneccion.php";

                             $consulta_publicacion = mysqli_query($conection, "SELECT * FROM  blog  ORDER BY id DESC LIMIT 2");

                          while ($registro_publicacion = mysqli_fetch_array($consulta_publicacion)) {

	
                           ?>
                                <li>
                                    <div class="footer__post--thumb">
                                        <a href="blog-single.html"><img src="assets/images/blog/<?= $registro_publicacion['img_principal'] ?>" alt="rajib raj"></a>
                                    </div>
                                    <div class="footer__post--content">
                                        <h6><a href="blog-single.html"><?= $registro_publicacion['titulo'] ?>.</a></h6>
                                        <span><?= $registro_publicacion['fecha'] ?></span>
                                    </div>
                                </li>
                                <?php  }  ?>
                             
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-12 wow fadeInUp" data-wow-delay=".5s">
                        <div class="footer__gallery">
                            <div class="footer__title">
                                <h7 style="color:#fff">Galería</h7>
                            </div>
                            <ul>
                                <li>
                                    <a href="assets/images/footer/gallery/portal.jpg" data-rel="lightcase"><img src="assets/images/footer/gallery/portal.jpg" alt="rajibraj"></a>
                                </li>
                                <li>
                                    <a href="assets/images/footer/gallery/despacho.jpg" data-rel="lightcase"><img src="assets/images/footer/gallery/despacho.jpg" alt="rajibraj"></a>
                                </li>
                                <li>
                                    <a href="assets/images/footer/gallery/about.jpg" data-rel="lightcase"><img src="assets/images/footer/gallery/about.jpg" alt="rajibraj"></a>
                                </li>
                                <li>
                                    <a href="assets/images/footer/gallery/pare.jpg" data-rel="lightcase"><img src="assets/images/footer/gallery/pare.jpg" alt="rajibraj"></a>
                                </li>
                                <li>
                                    <a href="assets/images/footer/gallery/_DSC4721.jpg" data-rel="lightcase"><img src="assets/images/footer/gallery/_DSC4721.jpg" alt="rajibraj"></a>
                                </li>
                                <li>
                                    <a href="assets/images/footer/gallery/todos.jpg" data-rel="lightcase"><img src="assets/images/footer/gallery/todos.jpg" alt="rajibraj"></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div id="translate-container">
        <div id="google_translate_element"></div>
    </div>

    <!-- Script de Google Translate -->
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement(
                { pageLanguage: 'es', includedLanguages: 'en,fr,pt', layout: google.translate.TranslateElement.InlineLayout.SIMPLE },
                'google_translate_element'
            );
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
                </div>
            </div>
        </div>
        <div class="footer__middile py-4">
            <div class="info">
                <div class="container">
                    <div class="row justify-content-center g-4">
                        <div class="col-lg-4 col-sm-6 col-12 wow fadeInUp" data-wow-delay=".5s">
                            <div class="info__item">
                                <div class="info__icon">
                                    <img src="assets/images/footer/info/icon/01.png" alt="rajib raj">
                                </div>
                                <div class="info__content">
                                    <p>	Lunes a Viernes de </p>
                                    <p>09:00 a 16:30</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-12 wow fadeInUp" data-wow-delay=".5s">
                            <div class="info__item">
                                <div class="info__icon">
                                    <img src="assets/images/footer/info/icon/02.png" alt="rajib raj">
                                </div>
                                <div class="info__content">
                                    <p>Email </p>
                                    <p>info@jonesandsacristan.es</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-12 wow fadeInUp" data-wow-delay=".5s">
                            <div class="info__item">
                                <div class="info__icon">
                                    <img src="assets/images/footer/info/icon/03.png" alt="rajib raj">
                                </div>
                                <div class="info__content">
                                    <p>Ubicación</p>
                                    <p>Avenida Hassan II s/n, Edificio DOM, tercer piso, puerta dos. Malabo, República de Guinea Ecuatorial</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer__bottom">
            <div class="container">
                <div class="text-center wow fadeInUp" data-wow-delay=".5s">
                    <p>&copy; Copyright & <a href="https://themeforest.net/user/pixenx">Jones and Sacristán</a> - 2024</p>
                </div>
            </div>
        </div>
    </footer>