<?php

session_start();

if(!isset($_SESSION["usuario"]) && !isset($_SESSION["email"]) && !isset($_SESSION["contrasenia"]) && !isset($_SESSION["carrito"])){
    header("Location: ../index.php");
}

//Array con el metodo esperada
$metodo_esperada = array('Tarjetas de Crédito/Débito', 'Paypal', 'Bizum');
$metodo = filter_input(INPUT_POST, 'metodo', FILTER_SANITIZE_SPECIAL_CHARS);
$cuenta = filter_input(INPUT_POST, 'numeroCuenta', FILTER_SANITIZE_SPECIAL_CHARS);

//Si el numero de cuenta esta vacia o incorrecta
if(empty($cuenta) || !preg_match("/^ES\d{2}[ ]\d{4}[ ]\d{4}[ ]\d{2}[ ]\d{10}$/", $cuenta)){
   $errores[] = "Error";
}

//El metodo debe ser Tarjetas de Crédito/Débito, Paypal o Bizum
if(!in_array($metodo, $metodo_esperada)){
    $errores[] = "Error";
}

//Si hay errores
if(!empty($errores)){
    header("Location: datos_pago.php");
    
}else{

    include_once  '../../php/funciones.php';

    //Conseguimos la fecha
    $fecha = getdate();
    $fechaConFormato= $fecha["year"] . "-" . sprintf("%02d", $fecha["mon"]) . "-" . sprintf("%02d", $fecha["mday"]); 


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
        $gastosDeEnvío = "0.00";
    }

    //Conectamos el usuario
    $conexion = conectarUsuario();

    //Si hay un error en la conexión
    if(!$conexion){
        header("Location: error.php");
    }
    //Obtenemos el usuario
    $datos_usuario = obtenerUsuario($conexion, $_SESSION["email"], $_SESSION["contrasenia"]);




    //PARTE DONDE MODIFICAMOS LA BASE DE DATOS(MUY IMPORTANTE!!!!!!)

    //Llamamos a las funciones insertPedido, insertPago e insertPedidoProducto
    $insertarPedido = insertPedido($conexion, $fechaConFormato, $precioTotal, "En Proceso", $datos_usuario[0]["dni"]);
    $insertarPago = insertPago($conexion, $metodo, $precioTotal, $datos_usuario[0]["dni"]);

    foreach ($_SESSION["carrito"] as $key=>$fila) {
         insertPedidoProducto($conexion, $insertarPedido ,$fila[0]);
    }
    ?>

    <!DOCTYPE html>
    <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="description" content="Factura">
            <meta name="author" content="Luke Anthony Underwood">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" type="text/css" href="../../css/estilo1.css">
            <link rel="stylesheet" type="text/css" href="../../css/productos.css">
            <link rel="icon" type="image/png" sizes="96x96" href="../../img/logo.png">
            <title>Factura</title>

            <style>
                header{
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    background-color: var(--oro);
                }

                div{
                    border: 1px solid black; 
                }

                button{
                    width: 25%;
                }

                @media print{
                    #generarPDF{
                        display: none;
                    }

                    @page{
                        margin:0;
                    }

                    form{
                        display: none;
                    }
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
                <h1>Factura</h1>

                <div id="pedido">
                    <h1>Pedido</h1>

                    <p>Fecha <?= $fecha["mday"] . "/" . sprintf("%02d", $fecha["mon"]) . "/" .  $fecha["year"]?></p>
                    <p>Precio: <?= htmlspecialchars(round($precioTotal,2)) ?> €</p>
                    <p>Estado: En Proceso</p>
                    <p>DNI cliente: <?= htmlspecialchars($datos_usuario[0]["dni"]) ?></p>
                    <br>

                    <p>Método de pago: <?= htmlspecialchars($metodo) ?></p>
                </div>

                <div id="carro">
                    <h1>Carro</h1>
                    <?php foreach ($_SESSION["carrito"] as $key=>$fila) { ?>
                        <p><?=htmlspecialchars($fila[0]) . " " . htmlspecialchars($fila[1])?> €</p>
                    <?php } ?>
                    <br>
                    <p>Total: <?=" " . htmlspecialchars($precio)?> €</p>
                    
                    <p>Gastos de envío</p>
                    <p>Total: <?= $gastosDeEnvío ?> €</p>

                    <p>Impuestos(IVA)</p>
                    <p>Total: <?= $IVA ?> €</p>

                    <p>Total del pedido</p>
                    <p>Total: <?= round($precioTotal,2) ?> €</p>
                </div>

                <div id="cliente">
                    <h1>Cliente</h1>

                    <p>DNI: <?= htmlspecialchars ($datos_usuario[0]["dni"]) ?></p>
                    <p>Nombre: <?= htmlspecialchars($datos_usuario[0]["nombre"]) ?></p>
                    <p>Apellidos: <?= htmlspecialchars($datos_usuario[0]["apellidos"]) ?></p>
                    <p>Teléfono: <?= htmlspecialchars($datos_usuario[0]["telefono"]) ?></p>
                    <p>Email: <?= htmlspecialchars($datos_usuario[0]["email"]) ?></p>
                    <p>Fecha_nacimiento: <?= htmlspecialchars($datos_usuario[0]["fechaNac"]) ?></p>
                    <p>Sexo: <?= htmlspecialchars($datos_usuario[0]["sexo"]) ?></p>
                    <p>Domicilio: <?= htmlspecialchars($datos_usuario[0]["domicilio"]) ?></p>
                </div>

                <div id="imprimir_salir">
                    <button id="generarPDF">Descargar Factura</button>

                    <form action="../index.php" method="post">
                        <input type="submit"ó value="Adiós" name="Adiós">
                    </form>
                </div>

            </main>

            <script>
                //Función para el botón imprimir
                document.getElementById("generarPDF").addEventListener("click", function(){
                    window.print();
                });
            </script>

        </body>
    </html>
    
<?php 
 
    // Y la eliminamos
    session_destroy();
    
} ?>



