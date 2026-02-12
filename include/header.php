<header class="header header--one">
        <div class="header__top">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-xl-6 col-12">
                        <div class="info">
                            <ul>
                                <li>
                                    <img src="assets/images/header/icon/01.png" alt="rajib raj" >
                                    <span>info@jonesandsacristan.es</span>
                                </li>
                                <li>
                                    <img src="assets/images/header/icon/02.png" alt="rajib raj" >
                                    <span>Lunes a viernes de 09:00 a 16:30</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-6 col-12">
                        <div class="social text-xl-end">
                            <ul>
                                <li>
                                    <img src="assets/images/header/icon/03.png" alt="rajib raj" >
                                    <span>Avenida Hassan II s/n, Edificio DOM, tercer piso, puerta dos. Malabo, República de Guinea Ecuatorial</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header__bottom">
            <div class="container-fluid">
                <div class="area">
                    <div class="logo">
                        <a href="index.php"><img src="assets/images/logo.png" alt="logo" width="130px"></a>
                    </div>
                    <div class="main-menu">
                        <div class="menu">
                            <ul>
                                <li>
                                    <a href="index" class="active">Inicio</a>
                                  
                                </li>
                          
                            
                                <li>
                                            <a href="#0">Servicios</a>
                                            <ul>
                                            <?php

include "conexion/coneccion.php";

$consulta_publicacion = mysqli_query($conection, "SELECT * FROM servicios  ORDER BY id_servicio DESC ");

while ($registro_publicacion = mysqli_fetch_array($consulta_publicacion)) {

	
?>
                                                <li><a href="service-single?id=<?= $registro_publicacion['id_servicio'] ?>"><?= $registro_publicacion['nombre_servicio'] ?></a></li>
                                                <?php  }  ?>
                                              
                                            </ul>
                                        </li>
                                <li><a href="blog">Blog</a></li>
                                <li><a href="leyes">Leyes</a></li>
                                <li><a href="due.php">África due diligence</a></li>
                                <li><a href="contacto">Contacto</a></li>
                            </ul>
                           
                            <a href="https://wa.me/240222921177?text=Hola,%20me%20gustaría%20pedir%20una%20cita." class="lab-btn" target="_blank">Pide Cita</a>
                        </div>
                        <div class="header__bararea">
                            
                            <div class="header__bar d-xl-none">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <div class="header__ellepsis d-xl-none">
                                <i class="fa-solid fa-circle-info"></i>
                            </div>
                        </div>
                       
       <!-- Elfsight Website Translator | Untitled Website Translator -->

                    </div>
                </div>
            </div>
        </div>
    </header>
  
   
