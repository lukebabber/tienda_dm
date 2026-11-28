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
        <meta name="description" content="Conócenos">
        <meta name="author" content="Luke Anthony Underwood">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../css/estilo1.css">
        <link rel="stylesheet" type="text/css" href="../css/botones.css">
        <link rel="icon" type="image/png" sizes="96x96" href="../img/logo.png">
        <title>Conócenos</title>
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
                <li>Conócenos</li>
            </ul>
        </div>

        <!-- ZONA DE CONTENIDO -->
        <main>
            <!-- Animación con CANVAS -->
            <div id="canvas">
            	<canvas id="lienzo_texto"></canvas>
            </div>
            
            <!-- Animación con CSS -->
            <div id="botones">
                <a class="FuentesDeAndalucia" href="fuentesDeAndalucia.php">Fuentes de Andalucía</a>
                <a class="LaEmpresa" href="laEmpresa.php">La empresa</a>
            </div>
            
            <!--Animación con SVG-->
            <svg width="100%" height="100">
                <g transform="translate(0,0)">
                    <text id="contenido"  x="20" y="20" fill="none" stroke="green" stroke-width="2" style="font-size: 20px">CONÓCENOS
                        <animateMotion path="m0,0 h1190" dur="5s" repeatCount="indefinite"></animateMotion>  
                    </text>
                </g>
            </svg>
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

    <script type="module" src="../javascript/hora.js">

    </script>
        
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<script src="../jquery/AJAX.js"></script>
    
    <script>
    /*SCRIPT CANVAS*/
    function dibujarTexto(){
        let miCanvas=document.getElementById("lienzo_texto");
        //Este método devuelve un objeto con herramientas (métodos) para dibujar.
        let barra=miCanvas.getContext("2d");

	let x=10;
	let ancho=miCanvas.width;
	let alto=miCanvas.height;
	let miint;

        function dibuja_barra(barra,a){
            //Empezamos
            barra.beginPath();
            //Color del estilo
            barra.fillStyle = "#de9500";
            //Creamos un rectángulo (x, y, ancho, alto)
            barra.fillRect(0,0,a,alto);
            //Cerramos
            barra.closePath();
        }

        //Función anónima
        miint=setInterval(function(){
            x=x+10; 
            //Este método borra los píxeles especificados en el lienzo.
            barra.clearRect(0,0, ancho, alto);
            //Llamamos a la función dibuja_barra
            dibuja_barra(barra,x);
            //Cuando x es mayor o igual al ancho de la canvas
            if (x>=ancho){
                //Escribimos un mensaje con su estilo
                barra.textBaseline="ideographic";
                barra.textAlign="center";
                barra.font='bold 46px arial';
                barra.fillStyle="black";
                barra.fillText("CONÓCENOS",150,95);
                
                //Paramos a la función 
                clearInterval(miint);
            }
        },50);

    }
    //Llamamos a la función al abrir la ventana
   window.addEventListener('load',dibujarTexto);
    </script>
    </body>
</html>