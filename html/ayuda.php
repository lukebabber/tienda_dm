<?php
session_start();
    include_once '../php/funciones.php';

    //Llamamos a la función cookies
    $cookies = cookies();

    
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
        <title>Ayuda</title>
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
                <li><a href="index.php">Index</a></li>
                <li>Ayuda</li>
            </ul>
        </div>
        
        <!-- ZONA DE CONTENIDO -->
        <main>
            <div id="Política_de_privacidad">
                <h1>Responsable de los datos de los clientes</h1>
                <p>El responsable del tratamiento de tus datos personales es el administrador Luke Anthony Underwood con domicilio C. de Andalucía, 64, 41420 Fuentes de Andalucía,.</p>
                <p>Sobre cualquier duda sobre tus datos personales solo tienes que contactar con el correo
                    <b>anthonyunderwoodluke@gmail.com</b></p>
            </div>
            
            <div id="Datos_clientes">
                <h1>Datos de los clientes que guardamos en nuestra base de datos</h1>
                <p>Para poder registrarte como Cliente, es necesario que facilites tu nombre y apellidos, contraseña ,dni/nie, un correo electrónico, un número de teléfono, sexo, dirección, localidad, código postal, fecha de nacimiento en el formulario de registro a los que podrás acceder desde nuestra página web.</p>
                <p>Podrás verificar y modificar tus datos como nombre, teléfono, apellidos, sexo, dirección, localidad, código postal.</p>
                <p>Para modificar o recuperar los datos personales como la contraseña o correo, el cliente tendrá que ponerse en contacto con
                    Luke Anthony Underwood llamando al número <b>604434898</b> o contactar con el correo
                    <b>anthonyunderwoodluke@gmail.com</b> </p>
                <p>Guardamos todos los datos del cliente en nuestra base de datos, incluido la contraseña, pero
                la contraseña será guradada de forma cifrada, es decir, ni el administrador sabrá la contraseña
                del cliente.</p>
                <p>También guardaremos todos los pedidos del cliente en nuestra base de datos, donde lo
                único que podrá realizar el administrador será modificar el estado del pedido. Guardaremos
                la fecha del pedido, el precio, el estado y el dni del cliente.</p>
            </div>
            
            <div id="tiempo_de_vida">
                <h1>¿Cómo dar de baja como cliente?</h1>
                <p>Para dar de baja como cliente en nuestra tienda, el cliente solo tiene que
                ponerse en contacto con Luke Anthony Underwood llamando al número <b>604434898</b> o contactar con el correo
                <b>anthonyunderwoodluke@gmail.com</b></p>
            </div>
            <div id="derechos_cliente">
                <h1>Derechos del cliente</h1>
                <p><b>Derecho de acceso:</b> El cliente puede mirar y modificar sus datos excepto datos como la contraseña y correo donde tendrá que ponerse en contacto con
                    Luke Anthony Underwood llamando al número <b>604434898</b> o contactar con el correo
                    <b>anthonyunderwoodluke@gmail.com</b></p>
                <p><b>Derecho de rectificación:</b> El cliente puede solicitar una modificación es sus datos como la contraseña y correo donde tendrá que ponerse en contacto con
                    Luke Anthony Underwood llamando al número <b>604434898</b> o contactar con el correo
                    <b>anthonyunderwoodluke@gmail.com</b></p>
                <p><b>Derecho de supresión:</b> El cliente puede dar de baja en cualquier momento poniendo en contacto con Luke Anthony Underwood llamando al número <b>604434898</b> o contactar con el correo
                <b>anthonyunderwoodluke@gmail.com</b></p>
            </div>
            <div id="derechos_cookies">
                <h1>Cookies</h1>
                <p>Una cookie es un fichero que se descarga en tu terminal (ya sea un ordenador, Smartphone o tablet) cuando accedes a una página web y que permite al titular de dicha página almacenar o recuperar determinada información sobre múltiples variables, como por ejemplo: el número de veces que la página ha sido visitada por el usuario, identificar al usuario registrado, garantizar la sesión del usuario mientras navega por la página, permitir que se realicen operaciones de forma segura y estable, etc.</p>
                <h2>¿Qué tipo de cookies usamos?</h2>
                <p><b>Cookies propias:</b> Cuando el cliente picha sobre el botón habilitar
                cookies, lo único que se creará será una cookie con la hora actual y será guardada
                durante 24 horas.</p>
                <p><b>Cookies de sesión: </b> Cuando el cliente inicia sesión, guardaremos información
                como el nombre de usuario, correo, contraseña y el carrito.</p>
                <h3>Como habilitar o deshabilitar las cookies</h3>
                <p>Para habilitar una cookie propia, el cliente solo tiene que pinchar en el botón
                habilitar cookies y luego para deshabilitarlo, pinchar en deshabilitar cookies</p>
                <p>Para habilitar las cookies de sesión, el cliente solo tiene que iniciar sesión
                logueando o creando su cuenta y para deshabilitar las cookies de sesión, solo tiene
                que cerrar sesión.</p>
                
            </div>
            
            <div id="protección_al_consumidor">
                <h1>Obligaciones de protección al consumidor</h1>
                <p><b>Información clara:</b> Proporcionar información clara y completa sobre los precios
                finales, gastos de envío.</p>
                <p><b>Seguridad de los datos:</b> Garantizar la seguridad de los datos de los clientes.</p>
                <p><b>Confirmación del pedido:</b> Crear una factura del pedido.</p>
                <p><b>Gestión de incidencias:</b> Facilitar canales de contacto para resolver dudas o
                problemas, y gestionar devoluciones y quejas de forma clara. Solo hay que ponerse
                en contacto con Luke Anthony Underwood llamando al número <b>604434898</b> o contactar con el correo
                <b>anthonyunderwoodluke@gmail.com</b></p>
                <p><b>Plazo de devolución:</b> Realizar el reembolso en un plazo de 10 días si no se
                puede completar un pedido. También cuando el cliente finaliza el pedido, tiene
                hasta 10 días para realizar una cancelación o devolución. Para realizar una cancelación
                el pedido tiene que estar en estado En Proceso y para realizar una devolución, el pedido
                tiene que estar en estado Entregado. Ya después de esos 10 días el pedido pertenece al 
                cliente. Para realizar una devolución el cliente tiene que ponerse en contacto 
                con Luke Anthony Underwood llamando al número <b>604434898</b> o contactar con el correo
                <b>anthonyunderwoodluke@gmail.com</b></p>
                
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
                        <?php if(isset($_SESSION["usuario"]) && isset($_SESSION["email"]) && isset($_SESSION["contrasenia"]) && 						   isset($_SESSION["carrito"])){ ?>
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
        
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="../jquery/AJAX.js"></script>
    </body>
</html>
