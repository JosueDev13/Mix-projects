<?php 
session_start();

if ($_SERVER["REQUEST_METHOD"]=='POST'){

    if($_REQUEST["op"]=="agregar"){
        $Porducto = $_REQUEST["prod"];
        $Cantidad = $_REQUEST["cant"];
        $Precio = $_REQUEST["pre"];
        if($Precio < 10){
            $Precio = $Precio - ($Precio * 0.15);
        }
        if(!isset($_SESSION["carrito"])){
            $_SESSION["carrito"] = array();
        }
        $_SESSION["carrito"][] = array(
            'Producto' => $Porducto,
            'Cantidad' => $Cantidad,
            'Precio' => $Precio

        );
    }
}else{
    header("location:Formulario.php");
}

function createtable(){
    $tabla = '<table class="table table-striped">
    <thead>
    <tr>
    <th>Producto</th><th>Cantidad</th><th>Precio</th>
    </tr>
    </thead>
    ';

if (isset($_SESSION["carrito"])){
    foreach($_SESSION["carrito"] as $Porducto){
        $tabla .= '<tr>';
        $tabla .= '<td>'.$Porducto["Producto"].'</tr>';
        $tabla .= '<td>'.$Porducto["Producto"].'</tr>';
    }
}
}



?>