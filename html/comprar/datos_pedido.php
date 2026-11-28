<?php

session_start();

if(!isset($_SESSION["usuario"]) && !isset($_SESSION["email"]) && !isset($_SESSION["contrasenia"]) && !isset($_SESSION["carrito"])){
    header("Location: ../index.php");
}

include_once  '../../php/funciones.php';

//Conseguimos la fecha
$fecha = getdate();

//Variable precio del pedido
$precio = 0;
$IVA = 1.04;
$gastosDeEnvío = 2.99;
$precioTotal = 0;

//Recorremos todo el carrito para calcular el precio del pedido
foreach ($_SESSION["carrito"] as $key=>$fila) {
    $precio += $fila[1];
}

if($precio < 10.00){
    $precioTotal += $precio;
    $precioTotal += $gastosDeEnvío;
    $precioTotal = $precioTotal * $IVA;
    
}else{
    $precioTotal += $precio;
    $precioTotal = $precioTotal * $IVA;
    $gastosDeEnvío = "Gratis";
}

//Conectamos el usuario
$conexion = conectarUsuario();

//Si hay un error en la conexión
if(!$conexion){
    header("Location: error.php");
}
//Obtenemos el usuario
$datos_usuario = obtenerUsuario($conexion, $_SESSION["email"], $_SESSION["contrasenia"]);

?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="Datos_Pedido">
        <meta name="author" content="Luke Anthony Underwood">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../../css/estilo1.css">
        <link rel="stylesheet" type="text/css" href="../../css/productos.css">
        <link rel="icon" type="image/png" sizes="96x96" href="../../img/logo.png">
        <title>Datos_Pedido</title>
        
        <style>
            header{
                display: flex;
                justify-content: center;
                align-items: center;
                background-color: var(--oro);
            }
            
        </style>
    </head>
    
    <!-- Cuerpo del documento -->
    <body>
        <!-- Definimos la cabecera de nuestra página web -->
        <header>
            <h1>DM</h1>
        </header>
        
        <!-- BREADCRUMB -->
        <div id="breadcrumb">
            <ul class="breadcrumb">
                <li><a href="../index.php">Exit</a></li>
                <li><a href="carro.php">Carro</a></li>
                <li><a href="pago.php">Pago</a></li>
                <li><a href="datos_usuario.php">Datos_Usuario</a></li>
                <li>Datos_Pedido</li>
                <li><a href="datos_pago.php">Datos_Pago</a></li>
                
            </ul>
        </div>
        
        <!-- ZONA DE CONTENIDO -->
        <main>
            <h1>Datos del pedido</h1>
            
            <p>Fecha <?= $fecha["mday"] . "/" . sprintf("%02d", $fecha["mon"]) . "/" .  $fecha["year"]?></p>
            <p>Precio: <?= round($precioTotal,2) ?> €</p>
            <p>Estado: En Proceso</p>
            <p>DNI cliente: <?= $datos_usuario[0]["dni"] ?></p>
            
        </main>
        
        <!-- Definimos la zona de pie de página -->
        <footer>
            <!-- ZONA LISTA Y DATOS -->
            <div id="listaDatos">
                <!-- ZONA DATOS -->
                <div id="datos">
                    <h1>Tienda DM</h1>
                    <p> C. de Andalucía, 64, 41420 Fuentes de Andalucía,<br> Sevilla</p>
                </div>
            </div>
                      
            <!-- ZONA NOMCOOKIES -->
            <div id="nomCookies">
                <p><img src="../../img/copyright.png" alt="copyright"> Luke Anthony Underwood</p>
            </div>
        </footer>
        
        <?php  
        unset($conexion);
        ?>
    </body>
</html>





