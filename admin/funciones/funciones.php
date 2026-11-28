<?php

//Función para conectar al usuario 
function conectarUsuario($email, $contrasenia){
    $host = 'sql100.infinityfree.com'; //HOST
    $db = 'if0_41604361_tienda_dm';  //TABLA
    $user = $email;     //USUARIO
    $pass = $contrasenia; //CONTRASENIA
    
    $dsn = 'mysql:host=' . $host . ';dbname=' . $db . ';charset=utf8mb4';
    
    try {
        //Creamos una conexión pdo
        $pdo = new PDO($dsn, $user, $pass);
        //Asigno el atributo PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        //Retorno la conexión
        return $pdo;
    } catch (PDOException $e) {
        return false;
    }
}

//Función obtenerProductos
function obtenerProductos(PDO $conexion){
    try {
        //consulta tipo SELECT para conseguir los cinco productos más baratos
        $consulta = $conexion->prepare("SELECT producto.id, producto.nombre, producto.precio, producto.descripcion, producto.unidades, producto.id_categoria, categoria.nombre as 'categoria' FROM `producto`, `categoria` where producto.id_categoria = categoria.id ORDER BY producto.id");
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

//Función obtenerCategoria
function obtenerCategoria(PDO $conexion){
    try {
        //consulta tipo SELECT para conseguir los cinco productos más baratos
        $consulta = $conexion->prepare("SELECT * FROM `categoria` order by id;");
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

//Función obtenerCategoriaID
function obtenerCategoriaID(PDO $conexion){
    try {
        //consulta tipo SELECT para conseguir los cinco productos más baratos
        $consulta = $conexion->prepare("SELECT id FROM `categoria` order by id;");
        //Ejecutamos la consulta
        $consulta->execute();
        //Metemos todos los datos de la consulta en un array
        $results = $consulta->fetchAll(PDO::FETCH_COLUMN, 0);
        return $results;
    } catch (Exception $ex) {
        //Si hay un error
        header('Location: error.php');
    }
}

//Función insertarProducto
function insertarProducto(PDO $conexion, $nombre, $precio, $descripcion, $unidades, $id_categoria){
    try {
        
        //Meto en una variable el INSERT 
       $insert = 'INSERT INTO producto (nombre, precio, descripcion, unidades, id_categoria) '
               . 'VALUES (:nombre, :precio, :descripcion, :unidades, :id_categoria)';

        //consulta tipo INSERT para insertar el producto
        $consulta = $conexion->prepare($insert);
        //Ejecutamos la consulta con sus parametros correspondientes
        $consulta->execute([':nombre' => $nombre, 
           ':precio' => $precio, ':descripcion' => $descripcion,
           ':unidades' => $unidades, ':id_categoria' => $id_categoria]);
        //Si se ha podido insertar filas
        if($consulta->rowCount() > 0){
            //Devolvemos true
            return true;
       }
    } catch (Exception $ex) {
        //Si hay un error
        return false;
    }
}

//Función obtenerProducto
function obtenerProducto(PDO $conexion, $id){
    
    try {
        //consulta tipo SELECT para conseguir los cinco productos más baratos
        $consulta = $conexion->prepare("SELECT * FROM `producto` where producto.id = :id");
        //Ejecutamos la consulta
        $consulta->execute([':id' => $id]);
        //Metemos todos los datos de la consulta en un array
        $results = $consulta->fetchAll(PDO::FETCH_ASSOC);
        return $results;
    } catch (Exception $ex) {
        //Si hay un error
        header('Location: error.php');
    }
    
}

//Función modificarProducto
function modificarProducto(PDO $conexion, $nombre, $precio, $descripcion, $unidades, $id_categoria, $id){
    try {

       //Meto en una variable el UPDATE 
        $update = 'UPDATE producto SET nombre=:nombre, precio=:precio, descripcion=:descripcion, unidades=:unidades, id_categoria=:id_categoria '
                    . 'WHERE id=:id';

        //consulta tipo UPDATE para actualizar el producto
        $consulta = $conexion->prepare($update);
        //Ejecutamos la consulta con sus parametros correspondientes
        $consulta->execute([':nombre' => $nombre, 
           ':precio' => $precio, ':descripcion' => $descripcion,
           ':unidades' => $unidades, ':id_categoria' => $id_categoria, ':id' => $id]);
        //Si se ha podido insertar filas
        if($consulta->rowCount() > 0){
            //Devolvemos true
            return true;
       }
    } catch (Exception $ex) {
        //Si hay un error
        return false;
    }
}

//Función borrarProducto
function borrarProducto(PDO $conexion, $id){
    
    try {
        //consulta tipo DELETE para eliminar el producto
        $consulta = $conexion->prepare("DELETE FROM producto WHERE id=:id");
        //Ejecutamos la consulta
        $consulta->execute([':id' => $id]);
        //Si se ha podido eliminar filas
        if($consulta->rowCount() > 0){
            //Devolvemos true
            return true;
       }
    } catch (Exception $ex) {
        //Si hay un error
        return false;
    }
    
}

//Función obtenerPedidos
function obtenerPedidos(PDO $conexion){
    try {
        //consulta tipo SELECT para conseguir los pedidos
        $consulta = $conexion->prepare("SELECT * FROM `pedido`");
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

//Función modificarPedido
function modificarPedido(PDO $conexion,$estado, $id){
    try {

       //Meto en una variable el UPDATE 
        $update = 'UPDATE pedido SET estado=:estado '
                    . 'WHERE id=:id';

        //consulta tipo UPDATE para actualizar el producto
        $consulta = $conexion->prepare($update);
        //Ejecutamos la consulta con sus parametros correspondientes
        $consulta->execute([':estado' => $estado,':id' => $id]);
        //Si se ha podido modificar filas
        if($consulta->rowCount() > 0){
            //Devolvemos true
            return true;
       }
    } catch (Exception $ex) {
        //Si hay un error
        return false;
    }
}

//Función obtenerClientes
function obtenerClientes(PDO $conexion){
    try {
        //consulta tipo SELECT para conseguir los pedidos
        $consulta = $conexion->prepare("SELECT * FROM `cliente`");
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









