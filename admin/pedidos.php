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
        
        if(isset($_POST["modificar_estado"])){
            //Vilido y saneo los datos
            $estado = filter_input(INPUT_POST, 'estado', FILTER_SANITIZE_SPECIAL_CHARS);
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            //Estado esperada
            $estado_esperadas = array('En Proceso', 'Enviado', 'En Reparto', 'Entregado', 'Cancelado', 'Devuelto', 'Entrega Cancelada');
            
            //El sexo debe ser hombre o mujer
            if(!in_array($estado, $estado_esperadas) || $estado==false){
                $errores[] = "El estado no es correcto"; 
            }
            
            if(empty($errores)){
                $consulta = modificarPedido($conexion,$estado, $id);
                
                if($consulta){
                   
                    //Desconectamos la conexion
                    unset($conexion);
                    //Volvermos al admin
                    header("Location:pedidos.php");
                    
                }else{
                    $errores[] = "Error: Hay un error al modificar el producto";
                }
            }
        }
       
        //Obtenemos los pedidos en un array
        $pedidos = obtenerPedidos($conexion);
        
    ?>

    <!DOCTYPE html>
    <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="icon" type="" sizes="96x96" href="img/logo.png">
            <link rel="stylesheet" type="text/css" href="css/estilo.css">

            <title>Pedidos</title>

        </head>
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
                        <th>id</th>
                        <th>fecha</th>
                        <th>precio</th>
                        <th>estado</th>
                        <th>dni_cliente</th>
                    </tr>
                    
                    <?php
                        foreach ($pedidos as $fila){ ?>

                        <tr>
                            <td><?= htmlspecialchars($fila["id"]) ?></td>
                            <td><?= htmlspecialchars($fila["fecha"]) ?></td>
                            <td><?= htmlspecialchars($fila["precio"]) ?></td>
                            <td><?= htmlspecialchars($fila["estado"]) ?></td>
                            <td><?= htmlspecialchars($fila["dni_cliente"]) ?></td> 
                            <td>
                                <form action="" method="post">
                                    <select id="estado" name="estado">
                                        <option value="">Selecciona el estado</option>
                                        <option value="En Proceso">En Proceso</option>
                                        <option value="Enviado">Enviado</option>
                                        <option value="En Reparto">En Reparto</option>
                                        <option value="Entregado">Entregado</option>
                                        <option value="Cancelado">Cancelado</option>
                                        <option value="Devuelto">Devuelto</option>
                                        <option value="Entrega Cancelada">Entrega Cancelada</option>
                                    </select>
                                    <input type="hidden" id="id" name="id" value=<?= htmlspecialchars($fila["id"]) ?> <br>
                                    <input type="submit" value="Modificar_estado" name="modificar_estado">
                                </form>

                            </td>
                        </tr>
                        <?php } ?>
                </table>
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


