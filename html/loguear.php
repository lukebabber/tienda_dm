<?php

include_once '../php/funciones.php';


if(isset($_POST["entrarDesdeIndex"])){

    //Vilido y saneo la categoría recibida
    $contrasenia = filter_input(INPUT_POST, 'contrasenia', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

    //La contraseña es obligatoria y debe tener 9 caracteres
    if(empty($contrasenia) || strlen($contrasenia) !== 9 || $contrasenia==false){
        $errores[] = "La contraseña es obligatorio y debe contener 9 caracteres";
    }

    //El email es obligatorio debe ser real
    if(empty($email) || !preg_match("/^[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ|0-9._%+-]+@[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ|0-9.-]+\.[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ]{2,}$/", $email)){
        $errores[] = "El email es obligatorio y debe ser real";
    }

    //Si hay algún error, muestro el index de nuevo
    if (!empty ($errores)){
        include ("index.php");
    //Si no hay errores
    }else{
        //Realizamos una conexion con dicho usuario
        $conexion = conectarUsuario();
        
        //Si no existe el usuario volvemos a index.php con un error
        if(!$conexion){
            $errores[] = 'Hay un error';
            include ("index.php");
        } else {
            
            //Obtenemos el usuario con dicho email y contrasenia
            $array = obtenerUsuario($conexion, $email, $contrasenia);
            
            if(empty($array)){
               $errores[] = 'Usuario no existe'; 
               include ("index.php");
            }else{
            	//Iniciamos la sesion
            	session_start();
                //Creamos la variable de usuario con el nombre del usuario y email con la variable email
                //y la contraseña con la contraseña y un carrito con un array vacío
                $_SESSION["usuario"] = $array[0]["nombre"];
                $_SESSION["email"] = $email;
                $_SESSION["contrasenia"] = $contrasenia;
                $_SESSION["carrito"] = array();
                //Cerramos la conexión
                unset($conexion);
                //Redireccionamos a la página index.php
                header("Location: index.php");

            }
            
        }
    }

}else if(isset($_POST["entrarDesdeIniciarSesion"])){
    
    //Vilido y saneo la categoría recibida
    $contrasenia = filter_input(INPUT_POST, 'contrasenia', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

    //La contraseña es obligatoria y debe tener 9 caracteres
    if(empty($contrasenia) || strlen($contrasenia) !== 9 || $contrasenia==false){
        $errores[] = "La contraseña es obligatorio y debe contener 9 caracteres";
    }

    //El email es obligatorio debe ser real
    if(empty($email) || !preg_match("/^[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ|0-9._%+-]+@[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ|0-9.-]+\.[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ]{2,}$/", $email)){
        $errores[] = "El email es obligatorio y debe ser real";
    }

    //Si hay algún error, muestro el index de nuevo
    if (!empty ($errores)){
        include ("iniciar_sesion.php");
    //Si no hay errores
    }else{
        //Realizamos una conexion con dicho usuario
        $conexion = conectarUsuario();
        
        //Si no existe el usuario volvemos a index.php con un error
        if(!$conexion){
            $errores[] = 'Hay un error';
            include ("iniciar_sesion.php");
        } else {
            
            //Obtenemos el usuario con dicho email y contrasenia
            $array = obtenerUsuario($conexion, $email, $contrasenia);
            if(empty($array)){
                $errores[] = 'Usuario no existe'; 
               	include ("index.php");
            }else{
                //Iniciamos la sesion
            	session_start();
                //Creamos la variable de usuario con el nombre del usuario y email con la variable email
                //y la contraseña con la contraseña y un carrito con un array vacío
                $_SESSION["usuario"] = $array[0]["nombre"];
                $_SESSION["email"] = $email;
                $_SESSION["contrasenia"] = $contrasenia;
                $_SESSION["carrito"] = array();
                //Cerramos la conexión
                unset($conexion);
                //Redireccionamos a la página index.php
                header("Location: index.php");

            }
        }
    }
}else if(isset($_POST["entrarDesdeCrearCuenta"])){
    
    //Array con el sexo esperada
    $sexo_esperada = array('Hombre', 'Mujer');
    
    //Valido y saneo la categoría recibida
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);
    $dni = filter_input(INPUT_POST, 'dni', FILTER_SANITIZE_SPECIAL_CHARS);
    $telefono = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_NUMBER_INT);
    $apellidos = filter_input(INPUT_POST, 'apellidos', FILTER_SANITIZE_SPECIAL_CHARS);
    $sexo = filter_input(INPUT_POST, 'sexo', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $email_confirmada = filter_input(INPUT_POST, 'email_confirmada', FILTER_SANITIZE_EMAIL);
    $contrasenia = filter_input(INPUT_POST, 'contrasenia', FILTER_SANITIZE_SPECIAL_CHARS);
    $contrasenia_confirmada = filter_input(INPUT_POST, 'contrasenia_confirmada', FILTER_SANITIZE_SPECIAL_CHARS);
    
    $direccion = filter_input(INPUT_POST, 'direccion', FILTER_SANITIZE_SPECIAL_CHARS);
    $localidad = filter_input(INPUT_POST, 'localidad', FILTER_SANITIZE_SPECIAL_CHARS);
    $cp = filter_input(INPUT_POST, 'cp', FILTER_SANITIZE_NUMBER_INT);
    
    $fecha_nacimiento = filter_input(INPUT_POST, 'fecha_nacimiento', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    
    //El nombre es obligatorio y solo debe contener letras alfabéticas y empezar por mayúscula y tener 20 o menos caracteres
    if(empty($nombre) || !preg_match("/^[A-ZÁÉÍÓÚÑ]{1}[a-zA-ZáéíóúÁÉÍÓÚñÑ\s_]{1,}$/", $nombre) || $nombre==false || strlen($nombre) > 20){
        $errores[] = "El nombre es obligatorio y solo debe contener letras alfabéticas y empezar por mayúscula y tener 20 o menos caracteres";
    }
    
    //El dni o nie debe ser real
    if(empty($dni) || !preg_match("/^([0-9]{8}[A-Z])|[XYZ][0-9]{7}[A-Z]$/", $dni) || $dni==false){
        $errores[] = "El dni o nie debe ser real";
    }
    
    //El telefono debe tener 9 caracteres
    if(empty($telefono) || !preg_match("/^[0-9]{9}$/", $telefono) || $telefono==false){
        $errores[] = "El telefono debe tener 9 caracteres";
    }
    
    //El apellidos es obligatorio y solo debe contener letras alfabéticas y tener 40 o menos caracteres
    if(empty($apellidos) || !preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s_]+$/", $apellidos) || $apellidos==false || strlen($apellidos) > 40){
        $errores[] = "El apellidos es obligatorio y solo debe contener letras alfabéticas y tener 40 o menos caracteres";
    }
    
    //El email es obligatorio debe ser real
    if(empty($email) || !preg_match("/^[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ|0-9._%+-]+@[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ|0-9.-]+\.[a-z|ñáéíóú|A-Z|ÑÁÉÍÓÚ]{2,}$/", $email) || strlen($email) > 30){
        $errores[] = "El email es obligatorio y debe ser real";
    }
    
    //La contraseña es obligatoria y debe tener 9 caracteres
    if(empty($contrasenia) || strlen($contrasenia) !== 9 || $contrasenia==false){
        $errores[] = "La contraseña es obligatorio y debe contener 9 caracteres";
    }
    
    //El sexo debe ser hombre o mujer
    if(!in_array($sexo, $sexo_esperada) || $sexo==false){
        $errores[] = "El sexo debe ser hombre o mujer"; 
    }
    
    //El email tiene que ser igual
    if($email !== $email_confirmada){
        $errores[] = "El email tiene que ser igual"; 
    }
    
    //La contraseña debe ser igual
    if($contrasenia !== $contrasenia_confirmada || $contrasenia_confirmada==false){
        $errores[] = "La contraseña debe ser igual"; 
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
    
    //El código postal debe ser real
    if(empty($fecha_nacimiento) || $fecha_nacimiento==false || $fecha_nacimiento > date('Y-m-d')){
        $errores3[] = "La fecha de nacimiento es obligatorio y no futura";
    }
    
    //Si hay algún error, muestro el index de nuevo
    if (!empty ($errores) || !empty ($errores2) || !empty ($errores3)){
        include ("crear_cuenta.php");
    //Si no hay errores
    }else{
        
       //Metemos en una variable la dirección, localidad y cp
       $domicilio=$direccion . "," . $localidad . "," . $cp; 
        
       //LLamamos a la función insertarUsuario
       $insertaUsuario = insertarUsuario($dni,$nombre,$apellidos,$telefono,$email,$fecha_nacimiento,$sexo,$domicilio,$contrasenia); 
       
       //Si retorna false volvemos a la página crear_cuenta con un error
       if(!$insertaUsuario){
           $errores3[] = "Ya existe dicho usuario con ese email y/o dni";
           include ("crear_cuenta.php");
       //En caso contrario conectamos con el usuario nuevo
       }else{
           //Iniciamos la sesion
            session_start();
            $conexion = conectarUsuario();
            //Obtenemos el usuario con dicho email y contrasenia
            $array = obtenerUsuario($conexion, $email, $contrasenia);
            //Creamos la variable de usuario con el nombre del usuario y email con la variable email
            //y la contraseña con la contraseña y un carrito con un array vacío
            $_SESSION["usuario"] = $array[0]["nombre"];
            $_SESSION["email"] = $email;
            $_SESSION["contrasenia"] = $contrasenia;
            $_SESSION["carrito"] = array();
            //Redireccionamos a la página index.php
            header("Location: index.php");
       }
    }
}