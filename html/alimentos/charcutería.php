<?php
   
session_start();
include_once  '../../php/funciones.php';

    //Llamamos a la función cookies
    $cookies = cookies();
    
    //Llamamos a la función conectarUsuarioInvitado()
    $conexion = conectarUsuarioInvitado();
    $categoria ="Charcutería y quesos";
    //Llamamos a la función obtenerProductos
    $consulta = obtenerProductos($conexion, $categoria);
    
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="CharcuteriaYQuesos">
        <meta name="author" content="Luke Anthony Underwood">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../../css/estilo1.css">
        <link rel="stylesheet" type="text/css" href="../../css/productos.css">
        <link rel="icon" type="image/png" sizes="96x96" href="../../img/logo.png">
        <title>CharcuteriaYQuesos</title>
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
                    <li><a href="">Charcutería y quesos</a></li>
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
                <li>CharcuteriaYQuesos</li>
            </ul>
        </div>
        
        <!-- ZONA DE CONTENIDO -->
        <main>
            <h1><?= $categoria ?> : <?= count($consulta) ?></h1>
            <!-- ZONA DE PRODUCTOS -->
            <div id="productos">
                <?php foreach ($consulta as $fila) { ?>
                
                <form action="producto.php" method="get" class="producto">
                    <img src="img/<?=htmlspecialchars($fila['nombre'])?>.jpg">
                    <label for="nombre"> <?=htmlspecialchars($fila['nombre'])?> </label>
                    <input type="text" id="nombre" name="nombre" value="<?=htmlspecialchars($fila['nombre'])?>" hidden="true">
                    <label for="precio"> <?=htmlspecialchars($fila['precio']) . "€"?> </label>
                    <input type="text" id="precio" name="precio" value="<?=htmlspecialchars($fila['precio'])?>" hidden="true">

                    <input type="text" id="descripcion" name="descripcion" value="<?=htmlspecialchars($fila['descripcion'])?>" hidden="true">

                    <input type="text" id="unidades" name="unidades" value="<?=htmlspecialchars($fila['unidades'])?>" hidden="true">

                    <input type="text" id="categoria" name="categoria" value="<?=htmlspecialchars($fila['categoria'])?>" hidden="true">
                    <input type="submit" value="Ver">
                </form>
                <?php } ?>
                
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
        
        <?php  
            unset($conexion);
        ?>
    </body>
</html>

