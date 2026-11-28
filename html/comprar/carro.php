<?php
session_start();

if(!isset($_SESSION["usuario"]) && !isset($_SESSION["email"]) && !isset($_SESSION["contrasenia"]) && !isset($_SESSION["carrito"])){
    header("Location: ../index.php");
}

include_once  '../../php/funciones.php';

//Si se ha pinchado en el botón eliminar
if(isset($_POST["eliminar"])){
    //Vilido y saneo la categoría recibida
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);
    $precio = filter_input(INPUT_POST, 'precio', FILTER_SANITIZE_SPECIAL_CHARS);
    
    //Elimino ese producto
    unset($_SESSION["carrito"][$_POST["key"]]);
}

//Si se ha pinchado en el botón agregar
if(isset($_POST["agregar"])){
    //Vilido y saneo la categoría recibida
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);
    $precio = filter_input(INPUT_POST, 'precio', FILTER_SANITIZE_SPECIAL_CHARS);
    
    //Añado ese producto de nuevo
    array_push($_SESSION["carrito"],$_SESSION["carrito"][$_POST["key"]]);
}
    
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="Carro">
        <meta name="author" content="Luke Anthony Underwood">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../../css/estilo1.css">
        <link rel="stylesheet" type="text/css" href="../../css/productos.css">
        <link rel="icon" type="image/png" sizes="96x96" href="../../img/logo.png">
        <title>Carro</title>
        
        <style>
            header{
                display: flex;
                justify-content: center;
                align-items: center;
                background-color: var(--oro);
            }
            
            #modificar{
                width: 200px;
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
                <li>Carro</li>
                <?php if(count($_SESSION["carrito"]) > 0){  ?>
                <li><a href="pago.php">Pago</a></li>
                <?php } ?>
            </ul>
        </div>
        
        <!-- ZONA DE CONTENIDO -->
        <main>
            <h1>Productos: <?= count($_SESSION["carrito"]) ?></h1>
            
            <!-- ZONA DE PRODUCTOS -->
            <div id="productos">
                <?php foreach ($_SESSION["carrito"] as $key=>$fila) { ?>
                <form action="" method="post" class="producto">
                    <img src="../alimentos/img/<?=htmlspecialchars($fila[0])?>.jpg">
                    <label for="nombre"> <?=htmlspecialchars($fila[0])?> </label>
                    <input type="text" id="nombre" name="nombre" value="<?=htmlspecialchars($fila[0])?>" hidden="true">
                    <label for="precio"> <?=htmlspecialchars($fila[1]) . "€"?> </label>
                    <input type="text" id="precio" name="precio" value="<?=htmlspecialchars($fila[1])?>" hidden="true">
                    <input type="text" id="key" name="key" value="<?=htmlspecialchars($key)?>" hidden="true">
                    <input type="submit" value="Eliminar" name="eliminar">
                    <input type="submit" value="Modificar(agregar de nuevo)" name="agregar" id="modificar">
                </form>
                <?php } ?>
            </div>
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
    </body>
</html>