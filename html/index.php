<?php
session_start();
    include_once '../php/funciones.php';

    //Llamamos a la función cookies
    $cookies = cookies();
    
    //Llamamos a la función conectarUsuarioInvitado()
    $conexion = conectarUsuarioInvitado();
    //Llamamos a la función obtenerProductosMasBaratos
    $consulta = obtenerProductosMasBaratos($conexion);
    
?>


<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="Tienda DM">
        <meta name="author" content="Luke Anthony Underwood">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../css/estilo1.css">
        <link rel="icon" type="image/png" sizes="96x96" href="../img/logo.png">
        <title>Tienda DM</title>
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
                <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){ ?>
                <a class="usuario" href="usuario.php"> <?= $_SESSION["usuario"] ?> </a>
                <?php }else{  ?>
                <a class="crear_cuenta" href="crear_cuenta.php">Crear Cuenta</a>
                <?php }  ?>
                <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){ ?>
                <a class="cerrar_sesion" href="cerrar_sesion.php">Cerrar Sesión</a>
                <?php }else{  ?>
                <a class="iniciar_sesion" href="iniciar_sesion.php">Iniciar Sesión</a>
                <?php }  ?>
                <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && isset($_SESSION["carrito"])){ ?>
                <a class="carrito" href="comprar/carro.php">Carrito: <?= count($_SESSION["carrito"]) . " productos" ?> </a>
                <?php }else{  ?>
                <a class="carrito" href="">No tienes carrito</a>
                <?php }  ?>
            </div>
        </header>

        <!-- BREADCRUMB -->
        <div id="breadcrumb">
            <a href="#tabla">Saltar...</a>
            <?php
                //Llamamos a la función fecha
                $fecha = fecha();
            ?>
            <p id="horaYdia"><span id="dia"><?=$fecha["mday"]?></span>/<span id="mes"><?=$fecha["mon"]?></span>/<span id="anio"><?=$fecha["year"]?></span>
            <span id="hora"><?=$fecha["hours"]?></span>:<span id="minutos"><?=$fecha["minutes"]?></span>:<span id="segundos"><?=$fecha["seconds"]?></span></p>
            <ul class="breadcrumb">
                <li>Index</li>
            </ul>
        </div>

        <!-- ZONA DE CONTENIDO -->
        <main>
            <!--ZONA DEL FORMULARIO-->
            <div id="formulario">
            <?php if(!isset($_SESSION["usuario"]) || !isset($_SESSION["email"]) || !isset($_SESSION["contrasenia"]) || !isset($_SESSION["carrito"])){ ?>
                
                <h1>Login</h1>
                <p>Intoduce tu email y tu contraseña para loguear</p>
                <form id="iniciarSesion" action="loguear.php" method="post">
                    
                    <?php if (!empty($errores)): ?>
                            <ul>
                                <?php foreach($errores as $error): ?>
                                    <li style="color: red"><?=$error?></li>
                                <?php endforeach;?>
                            </ul>
                    <?php endif; ?>
                    
                    <label for="email">Email</label><br>
                    <input type="text" id="email" name="email" placeholder="email"><br>
                    <label for="contrasenia">Contraseña</label><br>
                    <input type="password" id="contrasenia" name="contrasenia" placeholder="contraseña"><br>
                    <input type="submit" value="Entrar" name="entrarDesdeIndex">
                </form>
            <?php }else{  ?>
                <h1>Cerrar_Sesión</h1>
                <p>Pincha en el botón para cerrar sesión</p>
                
                <form action="cerrar_sesion.php" method="post">
                    <input type="submit" value="Cerrar_sesión" name="cerrarSesion">
                </form>
            <?php }  ?>
            </div>

            <!--ZONA DE LA TABLA-->
            <div id="tabla">
                <h1>DM</h1>
                <div class="tablecontainer">
                    <table>
                        <caption>Productos más baratos.</caption>
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Nombre</th>
                                <th>Precio</th>
                                <th>Descripción</th>
                                <th>Imagen</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($consulta as $key=>$fila) { ?>
                            <tr>
                                <td> <?= $key + 1 ?> </td>
                                <td> <?=htmlspecialchars($fila['nombre'])?> </td>
                                <td> <?=htmlspecialchars($fila['precio']) . "€"?> </td>
                                <td> <?=htmlspecialchars($fila['descripcion'])?> </td>
                                <td>
                                    <img src="alimentos/img/<?=htmlspecialchars($fila['nombre'])?>.jpg">
                                </td>
                            </tr>

                            <?php } ?>


                        </tbody>
                    </table>
                </div>
            </div>
            
            <div id="ofertaEspecial">
                <h1>OFERTA ESPECIAL!!!!!! SI GASTAS 10.00 EUROS O MÁS, EL ENVÍO A DOMICILIO SERÁ GRATIS !!!!!!!</h1>
            </div>

            <!--ZONA DE LA NOTICIA EN COLUMNA-->
            <div id="noticia">
                <h1>Fuente De Andalucía</h1>
                <p>Una pequeña noticia sobre nuestro pueblo</p>
                <p>Alegre, llena de vida y acogedora, así es la localidad sevillana 
                de Fuentes de Andalucía. Entre los ríos Genil y Corbones se erige 
                este encantador rincón de La Campiña, rodeado de campos de olivos 
                y cereales. Ven a descubrir un pueblo auténtico que aún conserva 
                muchas de sus tradiciones rurales. De gente sencilla y familiar, 
                su antiquísima historia se sella en el siglo XIX tras la unión de 
                dos importantes señoríos: el marquesado de Fuentes y el feudo de 
                la Monclova, perteneciente en su origen a Gil Bocanegra.
                En terrenos del término municipal de Fuentes podemos asegurar la 
                presencia humana desde tiempos muy remotos. Los testimonios de 
                fecha más antigua que se han encontrado en el término de Fuentes 
                se localizan en los Cerros de San Pedro. En ellos se hallan 
                vestigios de población antigua. Los restos arqueológicos que 
                cubren el suelo revelan la existencia en aquellos lugares de 
                pobladores turdetanos durante varios siglos.
                También en él se encuentra localizada, cerca de la Monclova, 
                la ciudad ibérica de Obúlcula, una de las ciudades béticas de la 
                región turdetana, según Ptolomeo.
                El legado patrimonial de esta villa, declarado Bien de Interés 
                Cultural, es de gran atractivo. Cuna de la producción 
                arquitectónica de los Ruiz Florindo, una estirpe familiar de 
                maestros de obras del siglo XVIII con edificaciones en distintas 
                localizaciones de Andalucía occidental,  cuenta con varias iglesias
                y edificios barrocos, además de dos castillos medievales. 
                Uno está integrado en el centro urbano y otro, el Castillo de la 
                Monclova, una auténtica joya arquitectónica, a las afueras del 
                pueblo.
                En tu visita tienes que probar su deliciosa gastronomía, a base de 
                guisos caseros y carnes a la brasa, en cualquiera de los 
                restaurantes de la localidad. Sobre todo, el dulce típico 
                fontaniego: ‘el entornao’. Pero lo que no debes perderte son sus 
                fiestas. La más esperada es el Carnaval, catalogada como Fiesta de 
                Interés Turístico de Andalucía, en la que participan todos los 
                vecinos. Vístete con el disfraz característico de aquí: 
                ‘la máscara’. Atuendo tradicional elaborado con telas y sábanas y 
                relleno de almohadones para evitar ser reconocido. 
                Ya sabes, en Fuentes de Andalucía vas a conocer un lugar en el que 
                la diversión, la buena mesa y la cultura están aseguradas. </p>

                <p><a href="fuentesDeAndalucia.php" target="_blank">Saber más...</a></p>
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
    
    <script src="../javascript/formulario.js"></script>
        
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="../jquery/AJAX.js"></script>
    
    
    <?php  
    
    //POR SEGURIDAD DESCONECTAMOS LA CONEXIÓN
    unset($conexion) 
    
    ?>
    
    </body>
</html>