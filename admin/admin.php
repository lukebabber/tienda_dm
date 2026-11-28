<?php

//Iniciamos sesión
session_start();

include_once 'funciones/funciones.php';

//Si no existe la variable de sesión admin
if(!isset($_SESSION["admin"])){
    //Volvermos al index
    header("Location:index.php");
}else{ 
    //Realizamos una conexión
    $conexion = conectarUsuario($_SESSION["admin"]["usuario"], $_SESSION["admin"]["contrasenia"]);
    
    //Si la conexión falla
    if(!$conexion){
        //Redireccionamos a la página error.php
        header("Location: error.php");
    }else{
        //Obtenemos los productos en un array
        $productos = obtenerProductos($conexion);

        ?>

        <!DOCTYPE html>
        <html lang="es">
            <head>
                <meta charset="UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="icon" type="" sizes="96x96" href="img/logo.png">
                <link rel="stylesheet" type="text/css" href="css/estilo.css">

                <title>Admin</title>

            </head>

            <!-- Cuerpo del documento -->
            <body>
                <!-- Encabezado del documento -->
                <header>
                    <h1> <?= $_SESSION["admin"]["admin"] ?> </h1>

                    <!--ZONA DE NAVEGACION-->
                    <div id="nav">
                        <a class="insertar" href="insertar.php">Insertar</a>
                        <a class="pedidos" href="pedidos.php">Pedidos</a>
                        <a class="clientes" href="clientes.php">Clientes</a>
                        <a class="cerrar_sesion" href="cerrar_sesion.php">Cerrar Sesión</a>
                    </div>
                </header>

                <main>
                    <table id="tabla">
                        <tr>
                            <th>id</th>
                            <th>nombre</th>
                            <th>precio</th>
                            <th>descripcion</th>
                            <th>unidades</th>
                            <th>categoria</th>
                        </tr>

                        <?php
                        foreach ($productos as $fila){ ?>

                        <tr>
                            <td><?= htmlspecialchars($fila["id"]) ?></td>
                            <td><?= htmlspecialchars($fila["nombre"]) ?></td>
                            <td><?= htmlspecialchars($fila["precio"]) ?></td>
                            <td><?= htmlspecialchars($fila["descripcion"]) ?></td>
                            <td><?= htmlspecialchars($fila["unidades"]) ?></td>
                            <td><?= htmlspecialchars($fila["id_categoria"] . "(" . $fila["categoria"] . ")") ?></td> 
                            
                            <td>
                                <form action="modificar.php" method="get">
                                    <input type="hidden" id="id" name="id" value=<?= htmlspecialchars($fila["id"]) ?> <br>
                                    <input type="submit" value="Modificar">
                                </form>
                                
                                <form action="borrar.php" method="get">
                                    <input type="hidden" id="id" name="id" value=<?= htmlspecialchars($fila["id"]) ?> <br>
                                    <input type="submit" value="Borrar">
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                </main>
            </body>
        </html>
<?php }
}
?>

