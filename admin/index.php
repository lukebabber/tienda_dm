<?php
    //Iniciamos sesión
    session_start();
    
    include_once 'funciones/funciones.php';
    
    //IMPORTANTE:CONTRASEÑA
    $password= password_hash("waqfaSVoxVGFPV", PASSWORD_DEFAULT);
    
    if(isset($_POST["Entrar"])){
        //Vilido y saneo los datos
        $contrasenia = filter_input(INPUT_POST, 'contrasenia', FILTER_SANITIZE_SPECIAL_CHARS);
        $usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_SPECIAL_CHARS);
        
        //Si la contraseña o usuario están vacíos saldrá un error
        if(empty($contrasenia) || empty($usuario)){
            $error = "<p style='color:red;'>Error: El usuario y contraseña son obligatorios </p>";
        
        //Si el usuario es incorrecto, saldrá un error    
        }else if($usuario !=="if0_41604361"){
            $error = "<p style='color:red;'>Error: El usuario no existe </p>";
        //Si la contraseña es incorrecta, saldrá un error
        }else if(!password_verify($_POST["contrasenia"],$password)){
            $error = "<p style='color:red;'>Error: Contraseña incorrecta </p>";
        
        //Si todo ha ido bien    
        }else{
            //Realizamos una conexion con dicho usuario
            $conexion = conectarUsuario($usuario, $contrasenia);
            
            //Si hay un error con la conexión
            if(!$conexion){
                //Redireccionamos a la página error.php
                header("Location: error.php");
            }else{
                $_SESSION["admin"]["admin"] = "Admin";
                $_SESSION["admin"]["usuario"] = $usuario;
                $_SESSION["admin"]["contrasenia"] = $contrasenia;
                //Cerramos la conexión
                unset($conexion);
                //Redireccionamos a la página admin.php
                header("Location: admin.php");
            }
        }
    }
?>


<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="" sizes="96x96" href="img/logo.png">
	<link rel="stylesheet" type="text/css" href="css/estilo.css">
        
        <title>Login</title>

    </head>
    
    <!-- Cuerpo del documento -->
    <body>
        
        <!-- Encabezado del documento -->
        <header>
            <h1>Login</h1>
        </header>
        
    <!-- Contenido del documento -->
    <main>
        
        <img src="img/logo.png" alt="Logo" width="150" height="150">
        <?php if(isset($error)){echo $error;} ?>
        <?php if(!isset($_SESSION["admin"])){ ?>
        <form action=''method="post" id="formulario">
            <input type="text" id="usuario" name="usuario" value="" placeholder="usuario">
            <input type="password" id="contrasenia" name="contrasenia" value="" placeholder="contraseña">
            <input type="submit" value="Entrar" name="Entrar">
        </form>
        
        <?php }else{
            echo '<p>Ya estás registrado...</p><a href="admin.php">admin</a>';
        } ?>
    </main>
    
    <script src="javascript/formulario.js"></script>
    </body>
</html>
