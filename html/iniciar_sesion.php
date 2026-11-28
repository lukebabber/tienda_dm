<?php
session_start();
if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){
    header("Location: index.php");
}
include_once '../php/funciones.php';

    //Llamamos a la función cookies
    $cookies = cookies();
    
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="Iniciar sesión">
        <meta name="author" content="Luke Anthony Underwood">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../css/estilo1.css">
        <link rel="icon" type="image/png" sizes="96x96" href="../img/logo.png">
        <title>Iniciar</title>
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
			    <a class="crear_cuenta" href="crear_cuenta.php">Crear Cuenta</a>
                <a class="iniciar_sesion" href="iniciar_sesion.php">Iniciar Sesión</a>
                <a class="carrito" href="">No tienes carrito</a>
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
                <li>Iniciar_Sesión</li>
            </ul>
        </div>

        <!-- ZONA DE CONTENIDO -->
        <main>
            <div id="formulario">
               
                <!-- ZONA FORMULARIO -->
                <h1>Iniciar Sesión</h1>
                <p>Si no eres clientes accede al formulario para convertirse en cliente a través de este <a href="crear_cuenta.php">enlace</a></p>

                <form id="iniciarSesion" action="loguear.php" method="post">
                    
                        <?php if (!empty($errores)): ?>
                            <ul>
                                <?php foreach($errores as $error): ?>
                                    <li style="color: red"><?=$error?></li>
                                <?php endforeach;?>
                            </ul>
                        <?php endif; ?>
                    
                        <label for="email">Email</label>
                        <input type="text" id="email" name="email" placeholder="email">
                        <label for="contrasenia">Contraseña</label>
                        <input type="password" id="contrasenia" name="contrasenia" placeholder="contraseña">
                        <input type="submit" value="Entrar" name="entrarDesdeIniciarSesion">
                </form>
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

    <script src="../javascript/formulario.js"></script>
        
   	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<script src="../jquery/AJAX.js"></script>
    
    </body>
</html>