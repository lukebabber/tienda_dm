<?php

session_start();

if(!isset($_SESSION["usuario"]) && !isset($_SESSION["email"]) && !isset($_SESSION["contrasenia"]) && !isset($_SESSION["carrito"])){
    header("Location: ../index.php");
}

include_once  '../../php/funciones.php';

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
        <meta name="description" content="Datos_Pago">
        <meta name="author" content="Luke Anthony Underwood">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../../css/estilo1.css">
        <link rel="stylesheet" type="text/css" href="../../css/productos.css">
        <link rel="icon" type="image/png" sizes="96x96" href="../../img/logo.png">
        <title>Datos_Pago</title>
        
        <style>
            header{
                display: flex;
                justify-content: center;
                align-items: center;
                background-color: var(--oro);
            }
            
            #pago input{
                width: 400px;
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
                <li><a href="datos_pedido.php">Datos_Pedido</a></li>
                <li>Datos_Pago</li>
                
            </ul>
        </div>
        
        <!-- ZONA DE CONTENIDO -->
        <main>
            <h1>Datos del pago</h1>
            
            <form id="pago" action="factura.php" method="post">
                <select id="metodo" name="metodo">
                    <option value="Tarjetas de Crédito/Débito">Tarjetas de Crédito/Débito</option>
                    <option value="Paypal">Paypal</option>
                    <option value="Bizum">Bizum</option>
                </select><br>
                <input type="text" id="numeroCuenta" name="numeroCuenta" placeholder="Número Cuenta(Ejemplo: ES12 3456 7890 12 3456789012)"><br>
                <input type="text" id="precio" name="precio" value="<?= round($precioTotal,2) ?>€" disabled="true"><br>
                <input type="text" id="dni" name="dni" value="<?= $datos_usuario[0]["dni"] ?>" disabled="true"><br>
                <input type="submit" id="pagar" value="Pagar" name="Pagar">
            </form>
            
            
            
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
        
        <script>
           // Formulario.
            const formulario = document.getElementById("pago");

            formulario.addEventListener("submit", (eventoSubmit) => {


                if(validarNumeroCuenta()){

                }else{
                    //Evitar el comportamiento por defecto del evento
                    eventoSubmit.preventDefault();
                }
            }); 
            
            //CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID numeroCuenta
            const CampoCuenta = document.getElementById("numeroCuenta");
            const divCuentaError = document.createElement("div");
            //Voy a añadir el atributo id al elemento div
            divCuentaError.setAttribute("id", "cuenta-error");
            //Voy a añadir la clase al elemento div
            divCuentaError.classList.add("field-text-error");
            formulario.insertBefore(divCuentaError,CampoCuenta);
            
            //Funcion para validar el campo cuenta.
            function validarNumeroCuenta() {

                    //El email es obligatorio debe ser real
                    const expresionRegular = /^ES\d{2}[ ]\d{4}[ ]\d{4}[ ]\d{2}[ ]\d{10}$/;

                    //variable que contiene el valor del campo cuenta
                    const cuenta = CampoCuenta.value;

                    //variable que sirve para validar la variable cuenta
                    const validado = expresionRegular.test(cuenta);

                    //variable que contiene el mensaje de error
                    const mensajeError = ` La cuenta está mal (Ejemplo: ES12 3456 7890 12 3456789012)`;

                    //LLamamos a la función notificarValidación
                    notificarValidacion(validado, divCuentaError, mensajeError);

                    //Devolvemos el resultado de validado true o false
                    return validado;

            }
            
            /*Función para notificar la validación al usuario.
            validado para ver si la validación es verdad o no
            divError el campo error de la página html
            mensaje contiene el mensaje de error
            campos el campo del html
            */
            function notificarValidacion(validado, divError, mensaje) {
                //Si validado no es verdad añade el mensaje error a la página html
                if (!validado) {
                    divError.innerHTML = mensaje;
                //Si validado es verdad elimina el mensaje error a la página html
                }else {
                    divError.innerHTML = "";
                }
            }
        </script>
        
    </body>
</html>

