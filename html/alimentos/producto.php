<?php
session_start();
include_once  '../../php/funciones.php';

if(isset($_POST["subirCarrito"])){
    //Vilido y saneo la categoría recibida
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);
    $precio = filter_input(INPUT_POST, 'precio', FILTER_SANITIZE_SPECIAL_CHARS);
    $descripcion = filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_SPECIAL_CHARS);
    $unidades = filter_input(INPUT_POST, 'unidades', FILTER_SANITIZE_NUMBER_INT);
    $categoria = filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_SPECIAL_CHARS);
    
    //Si hay un error
    if($nombre!=$_GET["nombre"] || $precio!=$_GET["precio"] || $descripcion!=$_GET["descripcion"]
            || $unidades!=$_GET["unidades"] || $categoria!=$_GET["categoria"]){
        //Redireccionamos a la página index.php
        header("Location: error.php");
    //Sino metemos los datos en un array y actualizamos la variable carrito
    }else{
        $array = array($nombre, $precio, $descripcion, $unidades, $categoria);
        $_SESSION["carrito"][] = $array;
    }
        
}

    //Llamamos a la función cookies
    $cookies = cookies();
    
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="Producto">
        <meta name="author" content="Luke Anthony Underwood">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../../css/estilo1.css">
        <link rel="stylesheet" type="text/css" href="../../css/productos.css">
        <link rel="icon" type="image/png" sizes="96x96" href="../../img/logo.png">
        <title><?= htmlspecialchars($_GET["nombre"])  ?></title>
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
                    <li><a href="frutas.php">Frutas</a></li>
                    <li><a href="verduras.php">Verduras</a></li>
                    <li><a href="carnicería.php">Carnicería</a></li>
                    <li><a href="congelados.php">Congelados</a></li>
                    <li><a href="pescados.php">Pescados y mariscos</a></li>
                    <li><a href="charcutería.php">Charcutería y quesos</a></li>
                </ul>
            </div>  
            
            <!--ZONA DE LOGO-->
            <div id="logo">
                <a href="../index.php"><img src="../../img/logo.png" alt="logo"></a>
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
                <a class="inicio" href="../index.php">Inicio</a>
                <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){ ?>
                <a class="usuario" href="../usuario.php"> <?= $_SESSION["usuario"] ?> </a>
                <?php }else{  ?>
                <a class="crear_cuenta" href="../crear_cuenta.php">Crear Cuenta</a>
                <?php }  ?>
                <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){ ?>
                <a class="cerrar_sesion" href="../cerrar_sesion.php">Cerrar Sesión</a>
                <?php }else{  ?>
                <a class="iniciar_sesion" href="../iniciar_sesion.php">Iniciar Sesión</a>
                <?php }  ?>
                <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){ ?>
                <a class="carrito" href="../comprar/carro.php">Carrito: <?= count($_SESSION["carrito"]) . " productos" ?> </a>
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
                <li><a href="../index.php">Index</a></li>
                <li><a href="<?= strtolower(strtok($_GET["categoria"], " ")) ?>.php"> <?= $_GET["categoria"] ?> </a></li>
                <li></li>
            </ul>
        </div>
        
        <!-- ZONA DE CONTENIDO -->
        <main>
            <!-- ZONA DE PRODUCTOS -->
            <div id="productos">
                <img src="img/<?=htmlspecialchars($_GET['nombre'])?>.jpg">
                <form action="" method="post" class="producto">
                    <label for="nombre"> <?=htmlspecialchars($_GET['nombre'])?> </label>
                    <input type="text" id="nombre" name="nombre" value="<?=htmlspecialchars($_GET['nombre'])?>" hidden="true">
                    <label for="precio"> <?=htmlspecialchars($_GET['precio']) . "€"?> </label>
                    <input type="text" id="precio" name="precio" value="<?=htmlspecialchars($_GET['precio'])?>" hidden="true">
                    <label for="descripcion"> <?=htmlspecialchars($_GET['descripcion'])?> </label>
                    <input type="text" id="descripcion" name="descripcion" value="<?=htmlspecialchars($_GET['descripcion'])?>" hidden="true">
                    <label for="unidades"> <?=htmlspecialchars($_GET['unidades']) . " unidades en el almacén"?> </label>
                    <input type="text" id="unidades" name="unidades" value="<?=htmlspecialchars($_GET['unidades'])?>" hidden="true">
                    <label for="categoria"> <?=htmlspecialchars($_GET['categoria'])?> </label>
                    <input type="text" id="categoria" name="categoria" value="<?=htmlspecialchars($_GET['categoria'])?>" hidden="true">
                    <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){ ?>
                        <?php if(intval($_GET['unidades'])===0){ ?>
                            <input type="submit" value="Subir al carrito" name="subirCarrito" disabled="true">
                        <?php }else{ ?>
                            <input type="submit" value="Subir al carrito" name="subirCarrito">
                        <?php } ?>
                    <?php }else{  ?>
                            <input type="submit" value="No eres cliente" disabled="true">
                    <?php }  ?>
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
                        <li tabindex="0"><a href="../index.php">INICIO</a></li>
                        <li tabindex="0"><a href="../conocenos.php">CONÓCENOS</a>
                            <ul class="conocenos">
                                <li tabindex="0"><a href="../fuentesDeAndalucia.php">Fuentes de Andalucía</a></li>
                                <li tabindex="0"><a href="../laEmpresa.php">La empresa</a></li>
                            </ul>
                        </li>
                        <li tabindex="0"><a href="../ayuda.php">Ayuda</a></li>
                        <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){ ?>
                        <li tabindex="0"><a href="../contacto.php">Contacto</a></li>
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
                <p><img src="../../img/copyright.png" alt="copyright"> Luke Anthony Underwood</p>
                <form method="post">
                    <input type="submit" value="<?=$cookies?>" name="<?=$cookies?>"> 
                </form>
            </div>
        </footer>
        
        <script type="module" src="../../javascript/hora.js">

        </script>
        
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
		<script src="AJAX.js"></script>
    </body>
</html>

