<?php

include 'conf.php';

//Función para recibir la fecha actual
function fecha(){
    $fecha=getdate();
    return $fecha; 
}

//Función para habilitar o deshabilitar cookies
function cookies(){
    if(isset($_POST["habilitar_cookies"])){
        //Activamos las cookies para 24 horas
        setcookie ('cookies','Aceptaste las cookies a las ' . date("H:i:s"), time()+86400);
        return $cookies = "deshabilitar_cookies";
    
    }else if(isset($_POST["deshabilitar_cookies"])){
        //Desactivamos las cookies
        setcookie ('cookies',' ', time()-2000);
        return $cookies = "habilitar_cookies";
    }else if(isset($_COOKIE["cookies"])){
        return $cookies = "deshabilitar_cookies";
    }else{
        return $cookies = "habilitar_cookies";
    }
}

//Función para conectar al usuario invitado
function conectarUsuarioInvitado(){

    $dsn = 'mysql:host=' . HOST . ';dbname=' . DB . ';charset=utf8mb4';

    try {
        //Creamos una conexión pdo
        $pdo = new PDO($dsn, USER, PASS);
        //Asigno el atributo PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        //Retorno la conexión
        return $pdo;
    } catch (PDOException $e) {
        //Si hay un error
        header('Location: error.php');
    }
}

//Función para conectar al usuario 
function conectarUsuario(){
    $dsn = 'mysql:host=' . HOST . ';dbname=' . DB . ';charset=utf8mb4';

    try {
        //Creamos una conexión pdo
        $pdo = new PDO($dsn, USER, PASS);
        //Asigno el atributo PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        //Retorno la conexión
        return $pdo;
    } catch (PDOException $e) {
        //Si hay un error
        header('Location: error.php');
    }
}


//Función para conectar al usuario 
function obtenerUsuario($conexion, $email, $contrasenia){
    try {
       //consulta preparadas tipo SELECT
        $consulta = $conexion->prepare("SELECT * FROM `cliente` where email = :email and contrasenia = sha2(:contrasenia,256)"); 
        //Ejecutamos la consulta
        $consulta->execute([':email' => $email, ':contrasenia' => $contrasenia]);
        //Metemos todos los datos de la consulta en un array
        $results = $consulta->fetchAll(PDO::FETCH_ASSOC);
        return $results;
    } catch (Exception $ex) {
        //Si hay un error
        header('Location: error.php');
    }
    
}

//Función para modificar al usuario 
function modificarUsuario($nombre,$apellidos,$telefono,$sexo,$domicilio,$email,$contrasenia){
    //Llamamos a la función conectarUsuario como usuario 
    $conectarUsuario = conectarUsuario();
    
    if(!$conectarUsuario){
        //Si hay un error
        header('Location: error.php');
    }else{
       try{
            //Meto en una variable el UPDATE 
            $update = 'UPDATE cliente SET nombre=:nombre, apellidos=:apellidos, telefono=:telefono, sexo=:sexo, domicilio=:domicilio '
                    . 'WHERE email=:email';
            
            //consulta preparadas usando la variable $update
            $stmt = $conectarUsuario->prepare($update);
            
            //Ejecutamos la consulta con sus parametros correspondientes
            $stmt->execute([':nombre' => $nombre, 
                ':apellidos' => $apellidos, ':telefono' => $telefono,
                ':sexo' => $sexo, ':domicilio' => $domicilio,
                ':email' => $email]);
            
            //Si se ha podido actualizar filas
            if($stmt->rowCount() > 0){
                 //Devolvemos true
                 unset($conectarUsuario);
                 return true;

            }
       } catch (Exception $ex) {
                return false;
       } 
    }
}


//Función para obtener productos por categoría
function insertarUsuario($dni,$nombre,$apellidos,$telefono,$email,$fechaNac,$sexo,$domicilio,$contrasenia){
    
    //Llamamos a la función conectarUsuario como usuario admin
    $conectarAdmin = conectarUsuario();
    
    if(!$conectarAdmin){
        //Si hay un error
        header('Location: error.php');
    }else{
    
        try{
            //Meto en una variable el INSERT 
           $insert = 'INSERT INTO cliente (dni, nombre, apellidos, telefono, email, fechaNac, sexo, domicilio, contrasenia) '
                   . 'VALUES (:dni, :nombre, :apellidos, :telefono, :email, :fechaNac, :sexo, :domicilio, sha2(:contrasenia,256))';

           //consulta preparadas usando la variable $insert
           $stmt = $conectarAdmin->prepare($insert);

           //Ejecutamos la consulta con sus parametros correspondientes
           $stmt->execute([':dni' => $dni, ':nombre' => $nombre, 
               ':apellidos' => $apellidos, ':telefono' => $telefono,
               ':email' => $email, ':fechaNac' => $fechaNac,
               ':sexo' => $sexo, ':domicilio' => $domicilio,
               ':contrasenia' => $contrasenia]);

           //Si se ha podido insertar filas
           if($stmt->rowCount() > 0){
                //Devolvemos true
                unset($conectarAdmin);
                return true;

           }
        } catch (Exception $ex) {

            return false;
        }
    }
  
}
//Función obtenerProductosMasBaratos
function obtenerProductosMasBaratos(PDO $conexion){
    try {
        //consulta tipo SELECT para conseguir los cinco productos más baratos
        $consulta = $conexion->prepare("SELECT * from producto ORDER BY `producto`.`precio` ASC LIMIT 5");
        //Ejecutamos la consulta
        $consulta->execute();
        //Metemos todos los datos de la consulta en un array
        $results = $consulta->fetchAll(PDO::FETCH_ASSOC);
        return $results;
    } catch (Exception $ex) {
        //Si hay un error
        header('Location: error.php');
    }
}

//Función obtenerProductos para recibir los productos de una categoría
function obtenerProductos(PDO $conexion, $categoria){
    try {
        //consulta tipo SELECT
        $consulta = $conexion->prepare("SELECT producto.nombre,producto.precio,producto.descripcion,producto.unidades,categoria.nombre AS 'categoria' FROM producto, categoria WHERE categoria.id = producto.id_categoria and categoria.nombre=:categoria");
        //Ejecutamos la consulta
        $consulta->execute([':categoria' => $categoria]);
        //Metemos todos los datos de la consulta en un array
        $results = $consulta->fetchAll(PDO::FETCH_ASSOC);
        return $results;
    }catch (Exception $e) {
        //Si hay un error
        header('Location: error.php');
    }
}

//Función insertPedido para insertar un nuevo pedido
function insertPedido(PDO $conexion, $fecha, $precio, $estado, $dni_cliente){
    try {
        //consulta tipo INSERT
        $consulta = $conexion->prepare("INSERT INTO pedido (fecha, precio, estado, dni_cliente) "
                . "VALUES(:fecha, :precio, :estado, :dni_cliente)");
        //Ejecutamos la consulta
        $consulta->execute([':fecha' => $fecha,':precio' => $precio, ':estado' => $estado, ':dni_cliente' => $dni_cliente]);
        //Si se ha podido insertar filas
       if($consulta->rowCount() > 0){
            //Devolvemos true
            return $conexion->lastInsertId();

       }
    }catch (Exception $e) {
        //Si hay un error
        header('Location: error.php');
        
    }
}

//Función insertPago para insertar un nuevo pago
function insertPago(PDO $conexion, $metodo, $total, $dni_cliente){
    try {
        //consulta tipo INSERT
        $consulta = $conexion->prepare("INSERT INTO pago (metodo, total, dni_cliente) "
                . "VALUES(:metodo, :total, :dni_cliente)");
        //Ejecutamos la consulta
        $consulta->execute([':metodo' => $metodo,':total' => $total,':dni_cliente' => $dni_cliente]);
        //Si se ha podido insertar filas
       if($consulta->rowCount() > 0){
            //Devolvemos true
            return true;

       }
    }catch (Exception $e) {
        //Si hay un error
        header('Location: error.php');
        
    }
}

//Función insertPago para insertar un nuevo pago
function insertPedidoProducto(PDO $conexion, $pedidoId, $producto){
    try {
        
        //consulta tipo SELECT
        $consulta = $conexion->prepare("SELECT id FROM producto WHERE nombre=:nombre");
        //Ejecutamos la consulta
        $consulta->execute([':nombre' => $producto]);
        $id=$consulta->fetchColumn();
        
        //consulta tipo INSERT
        $consulta = $conexion->prepare("INSERT INTO pedidos_productos (id_pedido, id_producto) "
                . "VALUES(:id_pedido, :id_producto)");
        //Ejecutamos la consulta
        $consulta->execute([':id_pedido' => $pedidoId,':id_producto' => $id]);
        //Si se ha podido insertar filas
       if($consulta->rowCount() > 0){
            //Devolvemos true
           return true;

       }
    }catch (Exception $e) {
        //Si hay un error
        header('Location: error.php');
        
    }
}

//Función obtenerPedidos
function obtenerPedidos(PDO $conexion, $dni){
    
    try {
        //consulta tipo SELECT
        $consulta = $conexion->prepare("SELECT * FROM pedido where dni_cliente =:dni");
        //Ejecutamos la consulta
        $consulta->execute([':dni' => $dni]);
        //Metemos todos los datos de la consulta en un array
        $results = $consulta->fetchAll(PDO::FETCH_ASSOC);
        return $results;
    }catch (Exception $e) {
        //Si hay un error
        header('Location: error.php');
    }

}

//Función actualizarPedidos
function actualizarPedidos(PDO $conexion, $id){
    
    try {
        //consulta tipo UPDATE
        $consulta = $conexion->prepare("UPDATE pedido SET estado='Cancelado' where id =:id ");
        //Ejecutamos la consulta
        $consulta->execute([':id' => $id]);
        //Si se ha podido actualizar filas
        if($consulta->rowCount() > 0){
           unset($conexion);
           return true;

        }
    }catch (Exception $e) {
        //Si hay un error
        header('Location: error.php');
    }

}



