<?php

//Iniciamos sesión
session_start();

include_once 'funciones/funciones.php';

//Si no existe la variable de sesión admin
if(!isset($_SESSION["admin"])){
    //Volvermos al index
    header("Location:index.php");
}else{

    //Realizamos una conexión
    $conexion = conectarUsuario($_SESSION["admin"]["usuario"], $_SESSION["admin"]["contrasenia"]);
    //Si la conexión falla
    if(!$conexion){
        //Redireccionamos a la página error.php
        header("Location: error.php");
    }else{
        
        if(isset($_POST["modificarProducto"])){
            //Vilido y saneo los datos
            $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);
            $precio = filter_input(INPUT_POST, 'precio', FILTER_SANITIZE_SPECIAL_CHARS);
            $descripcion = filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_SPECIAL_CHARS);
            $unidades = filter_input(INPUT_POST, 'unidades', FILTER_VALIDATE_INT);
            $id_categoria = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            
            if(empty($nombre) || strlen($nombre) > 30){
                $errores[] = "Error: El nombre es obligatorio y debe contener como máximo 30 caracteres";
            }
    
            if(!preg_match("/^\d+\.\d{1,2}$/", $precio) || $precio <=0.00 ){
               $errores[] = "Error: El precio es obligatorio y debe ser mayor que 0.00"; 
            }
    
            if(empty($descripcion)){
                $errores[] = "Error: Hay que dar una definición a tu producto";
            }
    
            if(!preg_match("/^[0-9]{1,}$/", $unidades)){
               $errores[] = "Error: Las unidades son obligatorios y deben ser mayor o igual a 0"; 
            }
            
            //Categoria esperada
            $categoria_esperadas = obtenerCategoriaID($conexion);
            if(empty($id_categoria) || !in_array($id_categoria, $categoria_esperadas)){
               $errores[] = "Error: Error con la categoria"; 
            }
            
            if($id != $_GET["id"]){
               $errores[] = "Error: Error con el id"; 
            }
            
            //VALIDO LA IMAGEN
            $allowed = array("image/jpeg");//Extensiones solo válidas
            if($_FILES["imagen"]["error"]){
                switch($_FILES["imagen"]["error"]){
                    case 1:
                        $errores[] = 'El archivo cargado excede la directiva upload_max_filesize en php.ini';
                        break;
                    case 2:
                        $errores[] = 'El archivo cargado excede la directiva MAX_FILE_SIZE que se especificó en el HTML';
                        break;
                    case 3:
                        $errores[] = 'El archivo cargado solo se cargó parcialmente';
                        break;
                    case 4:
                        $errores[] = 'No se cargó ningún archivo';
                        break;
                }
            //Si la imagen no es una imagen
            }else if(!getimagesize($_FILES["imagen"]["tmp_name"])){
                $errores[] = 'Esto no es una imagen';
            //Si la imagen es mayor que 2MB
            }else if($_FILES["imagen"]["size"] > 2000000){
                $errores[] = 'El archivo es demasiado grande!';
            //Si el nombre de la imagen no es igual al nombre del producto
            }else if(pathinfo($_FILES["imagen"]["name"], PATHINFO_FILENAME) !== $nombre){
                $errores[] = 'El nombre de la imagen tiene que ser igual al nombre del producto';
            }else if(!in_array($_FILES['imagen']['type'], $allowed)){
                $errores[] = 'El archivo tiene que ser jpg!!!!';
                
            }
            
            if(empty($errores)){
                
                $consulta = modificarProducto($conexion, $nombre, $precio, $descripcion, $unidades, $id_categoria, $id);
                
                if($consulta){
                    
                    //Movemos la imagen a su destino
                    $destinoImagen="../html/alimentos/img/";
                    move_uploaded_file($_FILES["imagen"]["tmp_name"], $destinoImagen . $_FILES["imagen"]["name"]);
                    
                    //Desconectamos la conexion
                    unset($conexion);
                    //Volvermos al admin
                    header("Location:admin.php");
                    
                }else{
                    $errores[] = "Error: Hay un error al modificar el producto";
                }
            }
        }
        
        
        $categoria = obtenerCategoria($conexion);
        $producto = obtenerProducto($conexion, $_GET["id"])


        ?>

        <!DOCTYPE html>
        <html lang="es">
            <head>
                <meta charset="UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="description" content="crear_cuenta">
                <meta name="author" content="Luke Anthony Underwood">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" type="text/css" href="css/estilo.css">
                <link rel="stylesheet" type="text/css" href="css/formulario.css">
                <link rel="icon" type="image/png" sizes="96x96" href="../img/logo.png">
                <title>Modificar</title>
            </head>

            <!-- Cuerpo del documento -->
            <body>
                <!-- Definimos la cabecera de nuestra página web -->
                <header>
                    <h1> <?= $_SESSION["admin"]["admin"] ?> </h1>

                    <!--ZONA DE NAVEGACION-->
                        <div id="nav">
                            <a class="admin" href="admin.php">Admin</a>
                            <a class="cerrar_sesion" href="cerrar_sesion.php">Cerrar Sesión</a>
                        </div>
                </header>

                <!-- ZONA DE CONTENIDO -->
                <main>
                    <!-- ZONA FORMULARIO -->
                     <h1>Modificar Producto</h1>

                     <form id="crear_producto" action="" method="post" enctype="multipart/form-data">
                            <label for="nombre">nombre:</label>
                            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($producto[0]["nombre"]) ?>">
                            <label for="precio">precio:</label>
                            <input type="text" id="precio" name="precio" value="<?= htmlspecialchars($producto[0]["precio"]) ?>"placeholder="precio(con . y dos decimales)">
                            <label for="descripcion">descripcion:</label>
                            <input type="text" id="descripcion" name="descripcion" value="<?= htmlspecialchars($producto[0]["descripcion"]) ?>">
                            <label for="unidades">unidades:</label>
                            <input type="text" id="unidades" name="unidades" value="<?= htmlspecialchars($producto[0]["unidades"]) ?>">
                            <label for="id_categoria">categoria:</label>
                            <select id="id_categoria" name="id_categoria">
                                <option value="">Selecciona la categoría</option>
                                <?php
                                foreach ($categoria as $fila){ ?>
                                <option value="<?=htmlspecialchars($fila["id"])?>"><?=htmlspecialchars($fila["nombre"])?></option>
                                <?php } ?>
                            </select>
                         
                         	<label for="imagen">Selecciona una imagen con tamaño inferior a 2MB</label><br>
                            <input type="file" id="imagen" name="imagen"><br>
                            <input type="hidden" id="id" name="id" value="<?= htmlspecialchars($producto[0]["id"]) ?>">
                            <input type="submit" value="Modificar" name="modificarProducto">
                     </form>
                </main>

                
                
                <?php if (!empty($errores)): ?>
                    <ul>
                        <?php foreach($errores as $error): ?>
                            <li style="color: red"><?=$error?></li>
                        <?php endforeach;?>
                    </ul>
                <?php endif; ?>
                
              	 <script src="javascript/formulario2.js"></script>
                
                <script>
                    const uploadField = document.getElementById("imagen");
                    
                    //Vemos si el archivo imagen es menor que 2MB
                    uploadField.onchange = function() {
                        if(this.files[0].size > 2000000) {
                           alert("El archivo es demasiado grande!");
                           this.value = "";
                        }
                    };
                </script>
            </body>
        </html>
<?php } 
}
?>

