<?php

session_start();

if(!isset($_SESSION["usuario"]) && !isset($_SESSION["email"]) && !isset($_SESSION["contrasenia"]) && !isset($_SESSION["carrito"])){
    header("Location: ../index.php");
}

include_once  '../php/funciones.php';

//Llamamos a la función conectarUsuarioInvitado()
$conexion = conectarUsuario();

//Llamamos a la función obtenerUsuario
$consulta = obtenerUsuario($conexion, $_SESSION["email"], $_SESSION["contrasenia"]);

?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="Cambiar_contraseña">
        <meta name="author" content="Luke Anthony Underwood">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../css/estilo1.css">
        <link rel="icon" type="image/png" sizes="96x96" href="../img/logo.png">
        <title>Cambiar_contraseña</title>
        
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
        
        <!-- ZONA DE CONTENIDO -->
        <main>
            <h1>Hola</h1>
            <p>Introduce contraseña antigua y nueva para cambiar de contraseña</p>
            
            <?php if (!empty($errores)): ?>
                <ul>
                    <?php foreach($errores as $error): ?>
                        <li style="color: red"><?=$error?></li>
                    <?php endforeach;?>
                </ul>
            <?php endif; ?>
            
            <form name="cambiar_contraseña" id="cambiar_contraseña" action="confirmar_contraseña_nueva.php" method="POST">
                <label for="contrasenia_vieja">contraseña_vieja:</label>
                <br>
                <input type="password" id="contrasenia_vieja" name="contrasenia_vieja" placeholder="contrasenia_vieja">
                <br>
                <label for="contrasenia_nueva">contraseña_nueva:</label>
                <br>
                <input type="password" id="contrasenia_nueva" name="contrasenia_nueva" placeholder="contrasenia_nueva">
                <br>
                <label for="contraseña_nueva_repetida">contraseña_nueva_repetida:</label>
                <br>
                <input type="password" id="contraseña_nueva_repetida" name="contraseña_nueva_repetida" placeholder="contraseña_nueva_repetida">
                <br>
                <input type="submit" value="Enviar" name="enviar">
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
                <p><img src="../img/copyright.png" alt="copyright"> Luke Anthony Underwood</p>
            </div>
        </footer>
        
        <script>
            // Formulario.
            const formulario = document.getElementById("cambiar_contraseña");

            formulario.addEventListener("submit", (eventoSubmit) => {


                if(validarContrasena() & validarContrasenaConfirmada()){

                }else{
                    //Evitar el comportamiento por defecto del evento
                    eventoSubmit.preventDefault();
                }
            });
            
            //CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID contrasenia_nueva
            const CampoConstrasenia = document.getElementById("contrasenia_nueva");
            const divContraseniaError = document.createElement("div");
            //Voy a añadir el atributo id al elemento div
            divContraseniaError.setAttribute("id", "contrasenia-error");
            //Voy a añadir la clase al elemento div
            divContraseniaError.classList.add("field-text-error");
            formulario.insertBefore(divContraseniaError,CampoConstrasenia);
            
            //CREAMOS UN DIV CON ID Y CLASE ANTES DEL CAMPO CON ID contraseniaConfrimada
            const CampoConstraseniaConfirmada = document.getElementById("contraseña_nueva_repetida");
            const divContraseniaConfirmadaError = document.createElement("div");
            //Voy a añadir el atributo id al elemento div
            divContraseniaConfirmadaError.setAttribute("id", "contraseniaConfirmada-error");
            //Voy a añadir la clase al elemento div
            divContraseniaConfirmadaError.classList.add("field-text-error");
            formulario.insertBefore(divContraseniaConfirmadaError,CampoConstraseniaConfirmada);
            
            //Funcion para validar el campo contrasenia
            function validarContrasena() {
                const contrasena = CampoConstrasenia.value;
                //La contraseña no puede estar vacío y debe contener 9 caracteres
                const validado = contrasena !=="" & contrasena.length === 9;


                //variable que contiene el mensaje de error
                const mensajeError = ` La contraseña es obligatorio y debe contener 9 caracteres`;

                //LLamamos a la función notificarValidación
                notificarValidacion(validado, divContraseniaError, mensajeError);

                return validado;
            }
            
            //Funcion para validar el campo contraseniaConfirmada.
            function validarContrasenaConfirmada() {
                const contrasenaConfirmada = CampoConstraseniaConfirmada.value;
                //La contraseña tiene que ser igual a la contraseña
                const validado = contrasenaConfirmada === document.getElementById("contrasenia_nueva").value;


                //variable que contiene el mensaje de error
                const mensajeError = ` La contraseña debe ser igual`;

                //LLamamos a la función notificarValidación
                notificarValidacion(validado, divContraseniaConfirmadaError, mensajeError);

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
