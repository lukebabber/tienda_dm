<?php

include_once '../php/funciones.php';

if(isset($_POST["input"])){
   
   $conectar=conectarUsuario("if0_41604361", "waqfaSVoxVGFPV");
    
   $input = $_POST["input"];
   
   //consulta tipo SELECT
   $query = "SELECT producto.nombre,producto.precio,producto.descripcion,producto.unidades,categoria.nombre AS 'categoria' FROM producto, categoria WHERE categoria.id = producto.id_categoria and producto.nombre LIKE '%{$input}%' LIMIT 5";
   $consulta = $conectar->prepare($query);
   //Ejecutamos la consulta
   $consulta->execute();
   
   //Metemos todos los datos de la consulta en un array
   $results = $consulta->fetchAll(PDO::FETCH_ASSOC);
   
   if(empty($results)){
       echo "<p style='color:red;'>No hay datos</p>";
   }else{
       foreach ($results as $fila) { ?>
            <a href="../html/alimentos/producto.php?nombre=<?php echo $fila["nombre"]?>&precio=<?php echo $fila["precio"]?>&descripcion=<?php echo $fila["descripcion"]?>&unidades=<?php echo $fila["unidades"]?>&categoria=<?php echo $fila["categoria"]?>"><?=htmlspecialchars($fila['nombre'])?></a><br>
       <?php }
   }
   
   unset($conectar);
}

?>

