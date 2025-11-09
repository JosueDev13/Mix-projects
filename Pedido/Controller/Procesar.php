<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $Name = $_POST["Name"];
    $Email = $_POST["Email"];
    $Articulos = $_POST["SelectArticulo"];
    $Cantidad = $_POST["SelectCant"];

    $Pedidos = "Nombre: $Name, Email: $Email, Articulo: $Articulos, Cantidad: $Cantidad\n";

    file_put_contents("pedidos.txt", $Pedidos, FILE_APPEND | LOCK_EX);

    // Redirigir de vuelta al formulario con un mensaje de éxito
    header("Location: formulario_pedido.php?mensaje=Pedido%20enviado%20exitosamente");
    exit();
} else {
    // Si no se ha enviado el formulario, redirigir de vuelta al formulario con un mensaje de error
    header("Location: formulario_pedido.php?mensaje=Error:%20El%20formulario%20no%20se%20ha%20enviado");
    exit();
}
?>