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
        //Obtenemos los clientes en un array
        $clientes = obtenerClientes($conexion);

        ?>

        <!DOCTYPE html>
        <html lang="es">
            <head>
                <meta charset="UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="icon" type="" sizes="96x96" href="img/logo.png">
                <link rel="stylesheet" type="text/css" href="css/estilo.css">

                <title>Clientes</title>

            </head>

            <!-- Cuerpo del documento -->
            <body>
                <!-- Encabezado del documento -->
                <header>
                    <h1> <?= $_SESSION["admin"]["admin"] ?> </h1>

                    <!--ZONA DE NAVEGACION-->
                    <div id="nav">
                        <a class="admin" href="admin.php">Admin</a>
                        <a class="cerrar_sesion" href="cerrar_sesion.php">Cerrar Sesión</a>
                    </div>
                </header>

                <main>
                    <table id="tabla">
                        <tr>
                            <th>dni</th>
                            <th>nombre</th>
                            <th>apellidos</th>
                            <th>telefono</th>
                            <th>email</th>
                            <th>fechaNac</th>
                            <th>sexo</th>
                            <th>domicilio</th>
                        </tr>

                        <?php
                        foreach ($clientes as $fila){ ?>

                        <tr>
                            <td><?= htmlspecialchars($fila["dni"]) ?></td>
                            <td><?= htmlspecialchars($fila["nombre"]) ?></td>
                            <td><?= htmlspecialchars($fila["apellidos"]) ?></td>
                            <td><?= htmlspecialchars($fila["telefono"]) ?></td>
                            <td><?= htmlspecialchars($fila["email"]) ?></td>
                            <td><?= htmlspecialchars($fila["fechaNac"]) ?></td>
                            <td><?= htmlspecialchars($fila["sexo"]) ?></td>
                            <td><?= htmlspecialchars($fila["domicilio"]) ?></td>
                        </tr>
                        <?php } ?>
                    </table>
                </main>
            </body>
        </html>
<?php }
}
?>

