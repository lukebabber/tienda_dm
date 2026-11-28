<?php
session_start();
if(!isset($_SESSION["usuario"]) && !isset($_SESSION["email"]) && !isset($_SESSION["contrasenia"]) && !isset($_SESSION["carrito"])){
    header("Location: index.php");
}

include_once '../php/funciones.php';

//Llamamos a la función cookies
$cookies = cookies();
    
//Llamamos a la función conectarUsuarioInvitado()
$conexion = conectarUsuario();

//Llamamos a la función obtenerUsuario
$consulta = obtenerUsuario($conexion, $_SESSION["email"], $_SESSION["contrasenia"]);

?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="usuario">
        <meta name="author" content="Luke Anthony Underwood">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../css/estilo1.css">
        
        <link rel="icon" type="image/png" sizes="96x96" href="../img/logo.png">
        <title>Contacto</title>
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
                <a class="usuario" href="usuario.php"> <?= $_SESSION["usuario"] ?> </a>
                <a class="cerrar_sesion" href="cerrar_sesion.php">Cerrar Sesión</a>
                <a class="carrito" href="comprar/carro.php">Carrito: <?= count($_SESSION["carrito"]) . " productos" ?> </a>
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
                <li>Contacto</li>
            </ul>
        </div>
        
        <!-- ZONA DE CONTENIDO -->
        <main>
            <p>Estamos aquí para ayudarte. Para ponerse en contacto nosotros, puede ponerse en 
                contacto con Luke Anthony Underwood llamando al número <b>604434898</b> o contactar con 
                el correo <b>anthonyunderwoodluke@gmail.com</b></p>
            
            <p>O puedes rellenar el siguiente formulario y lo trataremos con la disposición e importancia. </p>
            
            <form action="https://formsubmit.co/anthonyunderwoodluke@gmail.com" method="POST">
                    <label for="name">nombre:</label>
                    <br>
                    <input type="text" id="name" name="name" value=<?= htmlentities($consulta[0]["nombre"])?> readonly required>
                    <br>
                    <label for="apellidos">apellidos:</label>
                    <br>
                    <input type="text" id="apellidos" name="apellidos" value=<?= htmlentities($consulta[0]["apellidos"])?> readonly required>
                    <br>
                    <label for="comentario">comentario:</label>
                    <br>
                    <textarea id="comentario" name="comentario" rows="4" cols="50" required oninvalid="this.setCustomValidity('El comenterio es obligatorio')" oninput="setCustomValidity('')" ></textarea>
                    <br>
					
                    <label for="email">correo:</label>
                    <br>
                    <input type="email" name="email" value=<?= htmlentities($consulta[0]["email"])?> readonly required>
                    <br>
                    <button type="submit">Enviar</button>

            </form>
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
        
        <?php  
            unset($conexion);
        ?>
    </body>
</html>

