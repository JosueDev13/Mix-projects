<?php
session_start();

if($_SERVER["REQUEST_METHOD"]=='POST'){

    if($_REQUEST["op"]=="agregar"){
        $producto = $_REQUEST["prod"];
        $cantidad = $_REQUEST["cant"];
        $precio = $_REQUEST["pre"];
        if($precio<10){
            $precio = $precio - ($precio * 0.15);
        }
        if(!isset($_SESSION["carrito"])){
            $_SESSION["carrito"]=array();
        }
        $_SESSION["carrito"][]=array(
            'producto'=>$producto,
            'cantidad'=>$cantidad,
            'precio'=>$precio
        );
        echo crearTabla();

    }

    if($_REQUEST["op"]=="get"){
        echo crearTabla();
    }

    


}else{

    header("location:formulario.php");
}


function crearTabla(){

    $tabla = '<table class="table table-striped">
    <thead>
        <tr>
            <th>Producto</th><th>Cantidad</th><th>Precio</th>
        </tr>
    </thead>
    <tbody>
    ';
    if(isset($_SESSION["carrito"])){
        foreach($_SESSION["carrito"] as $produto){
            $tabla .= '<tr>';
            $tabla .= '<td>'. $produto["producto"].'</td>';
            $tabla .= '<td>'. $produto["cantidad"].'</td>';
            $tabla .= '<td>'. $produto["precio"].'</td>';
            $tabla .= '</tr>';
        }
    }else{
       $tabla .= "<tr><td colspan='3'>Tabla vacia </td></tr>"; 
    }

    $tabla .= "</tbody></table>";

    return $tabla;





}




?>