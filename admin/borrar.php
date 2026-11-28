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
        
        if(isset($_POST["borrarProducto"])){
            //Vilido y saneo los datos
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            
            if($id != $_GET["id"]){
               $errores[] = "Error: Error con el id"; 
            }

            if(empty($errores)){
                
                
                $consulta = borrarProducto($conexion,$id);
                
                if($consulta){
                    //Desconectamos la conexion
                    unset($conexion);
                    //Volvermos al admin
                    header("Location:admin.php");
                    
                }else{
                    $errores[] = "Error: No se pudo borrar el producto";
                }
            }
        }
        
        
        ?>

        <!DOCTYPE html>
        <html lang="es">
            <head>
                <meta charset="UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="description" content="crear_cuenta">
                <meta name="author" content="Luke Anthony Underwood">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" type="text/css" href="css/estilo.css">
                <link rel="stylesheet" type="text/css" href="css/formulario.css">
                <link rel="icon" type="image/png" sizes="96x96" href="../img/logo.png">
                <title>Borrar</title>
            </head>

            <!-- Cuerpo del documento -->
            <body>
                <!-- Definimos la cabecera de nuestra página web -->
                <header>
                    <h1> <?= $_SESSION["admin"]["admin"] ?> </h1>

                    <!--ZONA DE NAVEGACION-->
                        <div id="nav">
                            <a class="admin" href="admin.php">Admin</a>
                            <a class="cerrar_sesion" href="cerrar_sesion.php">Cerrar Sesión</a>
                        </div>
                </header>

                <!-- ZONA DE CONTENIDO -->
                <main>
                    <!-- ZONA FORMULARIO -->
                     <h1>¿Estás seguro que quieres borrar este producto?</h1>

                     <form id="crear_producto" action="" method="post">
                            <input type="hidden" id="id" name="id" value="<?= htmlspecialchars($_GET["id"]) ?>">
                            <input type="submit" value="Borrar" name="borrarProducto">
                     </form>
                </main>

                
                
                <?php if (!empty($errores)): ?>
                    <ul>
                        <?php foreach($errores as $error): ?>
                            <li style="color: red"><?=$error?></li>
                        <?php endforeach;?>
                    </ul>
                <?php endif; ?>
                
            </body>
        </html>
<?php } 
}
?>

