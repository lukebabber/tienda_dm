<?php

session_start();

if(!isset($_SESSION["usuario"]) && !isset($_SESSION["email"]) && !isset($_SESSION["contrasenia"]) && !isset($_SESSION["carrito"])){
    header("Location: ../index.php");
}

include_once  '../php/funciones.php';

//Valido y saneo
$contrasenia_vieja = filter_input(INPUT_POST, 'contrasenia_vieja', FILTER_SANITIZE_SPECIAL_CHARS);
$contrasenia_nueva = filter_input(INPUT_POST, 'contrasenia_nueva', FILTER_SANITIZE_SPECIAL_CHARS);
$contraseña_nueva_repetida = filter_input(INPUT_POST, 'contraseña_nueva_repetida', FILTER_SANITIZE_SPECIAL_CHARS);

//La contraseña es obligatoria y debe tener 9 caracteres
if(empty($contrasenia_nueva) || strlen($contrasenia_nueva) !== 9 || $contrasenia_nueva==false){
    $errores[] = "La contraseña nueva es obligatorio y debe contener 9 caracteres";
}

//La contraseña debe ser igual
if($contrasenia_nueva !== $contraseña_nueva_repetida || $contraseña_nueva_repetida==false){
    $errores[] = "La contraseña repetida debe ser igual a la nueva"; 
}

//La contraseña es obligatoria y debe tener 9 caracteres
if($contrasenia_vieja!==$_SESSION["contrasenia"]){
    $errores[] = "La contraseña antigua está mal";
}

//Si hay algún error, muestro el formulario de nuevo
if (!empty ($errores)){
    include ("cambiar_contraseña.php");
//Si no hay errores
}else{
    //Llamamos a la función conectarUsuario como usuario 
    $conectarUsuario = conectarUsuario();
    
    if(!$conectarUsuario){
        //Si hay un error
        header('Location: error.php');
    }else{
        try{
            //Meto en una variable el UPDATE 
            $update = 'UPDATE cliente SET contrasenia=sha2(:contraseniaNueva,256) '
                    . 'WHERE email=:email';
            //consulta preparadas usando la variable $update
            $stmt = $conectarUsuario->prepare($update);
            
            //Ejecutamos la consulta con sus parametros correspondientes
            $stmt->execute([':contraseniaNueva' => $contrasenia_nueva,
                ':email' => $_SESSION["email"]]);
            
            //Si se ha podido actualizar filas
            if($stmt->rowCount() > 0){
                 //Devolvemos true
                 unset($conectarUsuario);
                 echo 'Contraseña cambiada ';
                 echo '<a href="cerrar_sesion.php">Volver</a>';

            }else{
                //Si hay un error
                header('Location: error.php');
            }
        } catch (Exception $ex) {
            //Si hay un error
            header('Location: error.php');
        }
    }
}

