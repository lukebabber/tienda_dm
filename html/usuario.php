<?php
session_start();
if(!isset($_SESSION["usuario"]) && !isset($_SESSION["email"]) && !isset($_SESSION["contrasenia"]) && !isset($_SESSION["carrito"])){
    header("Location: index.php");
}

include_once '../php/funciones.php';
//Si se ha pinchado en el botón modificarUsuario
if(isset($_POST["modificarUsuario"])){
    //Array con el sexo esperada
    $sexo_esperada = array('Hombre', 'Mujer');
        
    //Valido y saneo la categoría recibida
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);
    $telefono = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_NUMBER_INT);
    $apellidos = filter_input(INPUT_POST, 'apellidos', FILTER_SANITIZE_SPECIAL_CHARS);
    $sexo = filter_input(INPUT_POST, 'sexo', FILTER_SANITIZE_SPECIAL_CHARS);
        
    $direccion = filter_input(INPUT_POST, 'direccion', FILTER_SANITIZE_SPECIAL_CHARS);
    $localidad = filter_input(INPUT_POST, 'localidad', FILTER_SANITIZE_SPECIAL_CHARS);
    $cp = filter_input(INPUT_POST, 'cp', FILTER_SANITIZE_NUMBER_INT);
        
    //El nombre es obligatorio y solo debe contener letras alfabéticas y empezar por mayúscula y tener 20 o menos caracteres
    if(empty($nombre) || !preg_match("/^[A-ZÁÉÍÓÚÑ]{1}[a-zA-ZáéíóúÁÉÍÓÚñÑ\s_]{1,}$/", $nombre) || $nombre==false || strlen($nombre) > 20){
        $errores[] = "El nombre es obligatorio y solo debe contener letras alfabéticas y empezar por mayúscula y tener 20 o menos caracteres";
    }
        
    //El telefono debe tener 9 caracteres
    if(empty($telefono) || !preg_match("/^[0-9]{9}$/", $telefono) || $telefono==false){
        $errores[] = "El telefono debe tener 9 caracteres";
    }

    //El apellidos es obligatorio y solo debe contener letras alfabéticas y tener 40 o menos caracteres
    if(empty($apellidos) || !preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s_]+$/", $apellidos) || $apellidos==false || strlen($apellidos) > 40){
        $errores[] = "El apellidos es obligatorio y solo debe contener letras alfabéticas y tener 40 o menos caracteres";
    }
        
    //El sexo debe ser hombre o mujer
    if(!in_array($sexo, $sexo_esperada) || $sexo==false){
        $errores[] = "El sexo debe ser hombre o mujer"; 
    }
        
    //La dirección es obligatorio
    if(empty($direccion) || $direccion==false || strlen($direccion) > 75){
        $errores2[] = "La dirección es obligatorio";
    }

    //La localidad es obligatorio
    if(empty($localidad) || !preg_match("/^[a-zA-Z|á|é|í|ó|ú|Á|É|Í|Ó|Ú|ñ|Ñ ]{1,50}$/", $localidad) || $localidad==false){
        $errores2[] = "La localidad es obligatorio";
    }

    //El código postal debe ser real
    if(empty($cp) || !preg_match("/^[0-9]{5}$/", $cp) || $cp==false){
        $errores2[] = "El código postal debe ser real";
    }
        
    //Si no hay algún error
    if (empty ($errores) && empty ($errores2) && empty ($errores3)){
        //Metemos en una variable la dirección, localidad y cp
        $domicilio=$direccion . "," . $localidad . "," . $cp; 
            
        //LLamamos a la función modificarUsuario
        $modificarUsuario = modificarUsuario($nombre,$apellidos,$telefono,$sexo,$domicilio,$_SESSION["email"],$_SESSION["contrasenia"]); 
            
        
        if(!$modificarUsuario){
            $errores3[] = "Perdón:No se ha podido modificar el usuario";
        //En caso contrario conectamos con el usuario nuevo
        }else{
            //Actualizamos la variable usuario
            $_SESSION["usuario"] = $nombre;
        }
    }

}

//Si se ha pinchado en el botón cancelar
if(isset($_POST["cancelar"])){
    //Llamamos a la función conectarUsuarioUsuario
    $conexion = conectarUsuario();
    //Llamamos a la función actualizarUsuario
    actualizarPedidos($conexion, $_POST["id"]);
}

    //Llamamos a la función cookies
    $cookies = cookies();
    
    //Llamamos a la función conectarUsuarioUsuario
    $conexion = conectarUsuario();
    //Llamamos a la función obtenerUsuario
    $consulta = obtenerUsuario($conexion, $_SESSION["email"], $_SESSION["contrasenia"]);
    
    $pedidos = obtenerPedidos($conexion, $consulta[0]["dni"]);

    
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
        <link rel="stylesheet" type="text/css" href="../css/formulario.css">
        <link rel="icon" type="image/png" sizes="96x96" href="../img/logo.png">
        <title>Usuario</title>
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
                <a class="cambiar_contraseña" href="cambiar_contraseña.php" target="_blank">Cambirar Contraseña</a>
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
                <li><?= $_SESSION["usuario"] ?></li>
            </ul>
        </div>
        
        <!-- ZONA DE CONTENIDO -->
        <main>
            <!-- ZONA FORMULARIO -->
             <h1>Modificar Cuenta</h1>
             <form id="modificar_cuenta" action="" method="post">
                 <fieldset id="datos_usuario">
                    
                    <?php if (!empty($errores)): ?>
                        <ul>
                            <?php foreach($errores as $error): ?>
                                <li style="color: red"><?= "- " . $error?></li>
                            <?php endforeach;?>
                        </ul>
                    <?php endif; ?>
                    
                    <label for="nombre">nombre:</label>
                    <br>
                    <input type="text" id="nombre" name="nombre" value=<?= htmlentities($consulta[0]["nombre"])?>>
                    <br>
                    <label for="telefono">teléfono:</label>
                    <br>
                    <input type="text" id="telefono" name="telefono" value=<?= htmlentities($consulta[0]["telefono"])?>>
                    <br><br>
                    <label for="apellidos">apellidos:</label>
                    <br>
                    <input type="text" id="apellidos" name="apellidos" value=<?= htmlentities($consulta[0]["apellidos"])?>>
                    <br>
                    
                    <select id="sexo" name="sexo">
                        <option value="Hombre">Hombre</option>
                        <option value="Mujer">Mujer</option>
                    </select>
                    <label for="sexo">sexo:</label>
                </fieldset>
                 
                 <fieldset id="datos_domicilio">
                    
                    <?php if (!empty($errores2)): ?>
                        <ul>
                            <?php foreach($errores2 as $error): ?>
                                <li style="color: red"><?=$error?></li>
                            <?php endforeach;?>
                        </ul>
                    <?php endif; ?>
                    <p>Tu domicilio actual</p>
                    <h1><?= htmlentities($consulta[0]["domicilio"])?></h1>
                    <legend></legend>
                    <label for="direccion">dirección:</label>
                    <br>
                    <input type="text" id="direccion" name="direccion">
                    <br>
                    <label for="localidad">localidad:</label>
                    <br>
                    <input type="text" id="localidad" name="localidad">
                    <br>
                    <label for="cp">código postal:</label>
                    <br>
                    <input type="text" id="cp" name="cp">
                </fieldset>
                 
                 <fieldset id="Fecha_ResetSubmit">
                    
                    <?php if (!empty($errores3)): ?>
                        <ul>
                            <?php foreach($errores3 as $error): ?>
                                <li style="color: red"><?=$error?></li>
                            <?php endforeach;?>
                        </ul>
                    <?php endif; ?>

                    <div id="ResetSubmit">
                        <input type="reset" id="reset" value="Resetear">
                        <input type="submit" id="enviar" value="Enviar" name="modificarUsuario">
                    </div>
                </fieldset>
             </form>
             
             <!--ZONA DE LA TABLA-->
            <div id="tabla">
                <table>
                    <caption>Pedidos</caption>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Dni_cliente</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidos as $key=>$fila) { ?>
                        <tr>
                            <td> <?=htmlspecialchars($fila['fecha'])?>  </td>
                            <td> <?=htmlspecialchars($fila['precio'])?> </td>
                            <td> <?=htmlspecialchars($fila['estado'])?> </td>
                            <td> <?=htmlspecialchars($fila['dni_cliente'])?> </td>
                            
                            <td>
                                <?php if($fila['estado']=="En Proceso"){  ?>
                                <form method="post" action="">
                                    <input type="text" id="id" name="id" value="<?=htmlspecialchars($fila['id'])?>" hidden="true">
                                    <input type="submit" value="Cancelar" name="cancelar" id="cancelar">
                                </form>
                                <?php }else if($fila['estado']=="Entregado" && $fila['fecha']>=date("Y-m-d", strtotime(' -10 days'))){ ?> 
                                <form method="post" action="ayuda.php#protección_al_consumidor">
                                    <input type="submit" value="Devolver" name="devolver" id="devolver">
                                </form>    
                                <?php }?>
                            </td>
                           
                        </tr>
                        
                        <?php } ?>

                        
                    </tbody>
                </table>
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
        
        <script src="../javascript/formulario3.js"></script>
        
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
		<script src="../jquery/AJAX.js"></script>
        
        <?php  
            unset($conexion);
        ?>
    </body>
</html>