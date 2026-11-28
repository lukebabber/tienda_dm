<?php
session_start();
include_once  '../php/funciones.php';

    //Llamamos a la función cookies
    $cookies = cookies();
    
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="La empresa">
        <meta name="author" content="Luke Anthony Underwood">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../css/estilo1.css">
        <link rel="stylesheet" type="text/css" href="../css/laEmpresa.css">
        <link rel="icon" type="image/png" sizes="96x96" href="../img/logo.png">
        <title>La empresa</title>
    </head>

    <!-- Cuerpo del documento -->
    <body>
        <!-- Definimos la cabecera de nuestra página web -->
        <header>
            <!--ZONA DE HAMBURGUESA-->
            <div id="hamburguesa">
                <input type="checkbox" id="checkbox">
                <label for="checkbox"> ☰ </label>
                <ul>
                    <li><a href="alimentos/frutas.php">Frutas</a></li>
                    <li><a href="alimentos/verduras.php">Verduras</a></li>
                    <li><a href="alimentos/carnicería.php">Carnicería</a></li>
                    <li><a href="alimentos/congelados.php">Congelados</a></li>
                    <li><a href="alimentos/pescados.php">Pescados y mariscos</a></li>
                    <li><a href="alimentos/charcutería.php">Charcutería y quesos</a></li>
                </ul>
            </div>  
            
            <!--ZONA DE LOGO-->
            <div id="logo">
                <a href="index.php"><img src="../img/logo.png" alt="logo"></a>
            </div>

            <!--ZONA DE BUSCAR-->
            <div id="lupa">
                <input type="submit" value="" disabled>
                <label for="buscar"></label>
                <input type="text" id="buscar" name="buscar"><br>
                <div id="resultados"></div>
            </div>

            <!--ZONA DE NAVEGACION-->
            <div id="nav">
                <a class="inicio" href="index.php">Inicio</a>
                <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){ ?>
                <a class="usuario" href="usuario.php"> <?= $_SESSION["usuario"] ?> </a>
                <?php }else{  ?>
                <a class="crear_cuenta" href="crear_cuenta.php">Crear Cuenta</a>
                <?php }  ?>
                <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){ ?>
                <a class="cerrar_sesion" href="cerrar_sesion.php">Cerrar Sesión</a>
                <?php }else{  ?>
                <a class="iniciar_sesion" href="iniciar_sesion.php">Iniciar Sesión</a>
                <?php }  ?>
                <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){ ?>
                <a class="carrito" href="comprar/carro.php">Carrito: <?= count($_SESSION["carrito"]) . " productos" ?> </a>
                <?php }else{  ?>
                <a class="carrito" href="">No tienes carrito</a>
                <?php }  ?>
            </div>
        </header>

        <!-- BREADCRUMB -->
        <div id="breadcrumb">
            <a href="#listaDatos">Saltar...</a>
            <?php
                //Llamamos a la función fecha
                $fecha = fecha();
            ?>
            <p id="horaYdia"><span id="dia"><?=$fecha["mday"]?></span>/<span id="mes"><?=$fecha["mon"]?></span>/<span id="anio"><?=$fecha["year"]?></span>
            <span id="hora"><?=$fecha["hours"]?></span>:<span id="minutos"><?=$fecha["minutes"]?></span>:<span id="segundos"><?=$fecha["seconds"]?></span></p>
            <ul class="breadcrumb">
                <li><a href="index.php">Index</a></li>
                <li><a href="conocenos.php">Conócenos</a></li>
                <li>La empresa</li>
            </ul>
        </div>
        
        <!-- ZONA DE CONTENIDO -->
         <main>
            <div id="LogoTexto">
                <a href="index.php"><img src="../img/logo.png" alt="logo"></a>
                <p>DM es una cadena de supermercados 100% Andaluza, nacida en el pueblo Fuentes de Andalucía desde 
                    hace más de 30 años. Vendemos productos de primeras marcas a precios mínimos.<br><br>
                    Nuestro objetivo primordial es satisfacer todas las necesidades de nuestros clientes con los productos de la más 
                    alta calidad, gracias a nuestras secciones de alimentación y productos frescos tales como carnicería, 
                    panadería, pescadería y frutería.<br><br>
                    Estamos presentes en la provincia de Sevilla, aportando trabajo a nuestros vecinos de Fuentes de Andalucía cuando podamos
                    para que se desarrollan como profesionales con un empleo estable y de calidad.
                </p>
            </div>

            <div id="DisplayHideTexto">
                <ul id="Texto">
                    <li>
                        <button type="button">-</button>
                        <span> Estamos comprometidos con cuidar nuestro entorno y nuestro negocio detalle a detalle, para seguir 
                        creciendo como empresa familiar.</span>
                    </li>

                    <li>
                        <button type="button">-</button>
                        <span>CLIENTES: nuestros clientes son la parte más importante de nuestra empresa, y nuestra mayor satisfacción es ver 
                        al cliente volver a nuestros supermercados.</span>
                    </li>

                    <li>
                        <button type="button">-</button>
                        <span>UBICACIÓN: En Funetes de Andalucía estamos y los clientes pueden acceder a nuestra tienda la mejor forma posible
                         ya sea en coche (hay un aparcamiento cerca) o a pie.</span>
                    </li>

                    <li>
                        <button type="button">-</button>
                        <span>PRODUCTOS Y PRECIOS: Nos regimos por tener una variedad muy amplia de productos de primerísima calidad a un 
                        precio inigualable y al alcance de todos los consumidores.</span>
                    </li>
                    <li>
                        <button type="button">-</button>
                        <span>EMPLEADOS: trabajamos dia a dia para que nuestros empleados se motiven fijándose sus propias metas y objetivos 
                        para atender de la mejor manera posible a nuestros consumidores.</span>
                    </li>
                </ul>
            </div>
         </main>

        <!-- Definimos la zona de pie de página -->
        <footer>
            <!-- ZONA LISTA Y DATOS -->
            <div id="listaDatos">
                <!-- ZONA LISTA -->
                <div id="lista">
                    <ul>
                        <li tabindex="0"><a href="index.php">INICIO</a></li>
                        <li tabindex="0"><a href="conocenos.php">CONÓCENOS</a>
                            <ul class="conocenos">
                                <li tabindex="0"><a href="fuentesDeAndalucia.php">Fuentes de Andalucía</a></li>
                                <li tabindex="0"><a href="laEmpresa.php">La empresa</a></li>
                            </ul>
                        </li>
                        <li tabindex="0"><a href="ayuda.php">Ayuda</a></li>
                        <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){ ?>
                        <li tabindex="0"><a href="contacto.php">Contacto</a></li>
                        <?php } ?>
                    </ul>
                </div>
                <!-- ZONA DATOS -->
                <div id="datos">
                    <h1>Tienda DM</h1>
                    <p> C. de Andalucía, 64, 41420 Fuentes de Andalucía,<br> Sevilla</p>
                </div>
            </div>
            
            <!-- ZONA NOMCOOKIES -->
            <div id="nomCookies">
                <p><img src="../img/copyright.png" alt="copyright"> Luke Anthony Underwood</p>
                <form method="post">
                    <input type="submit" value="<?=$cookies?>" name="<?=$cookies?>">
                </form>
            </div>
    </footer>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script type="module" src="../javascript/hora.js">

    </script>

    
    <script src="../jquery/displayTexto.js">

    </script>
        
   	<script src="../jquery/AJAX.js"></script>
    </body>
</html>