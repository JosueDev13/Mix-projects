<?php
session_start();

if(isset($_REQUEST["btnBorrar"])){
    session_destroy();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>

    <script src="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.css">
    
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    
    <title>Examen1</title>
</head>
<body>
    <h3>Carrito de compras</h3>
    <hr>
    <form id="formulario1" action="formulario.php" method="post">
        <input type="text" name="txtProducto" id="txtProducto" placeholder="Nombre del producto">
        <br>
        <input type="text" name="txtCantidad" id="txtCantidad" placeholder="Cantidad">
        <br>
        <input type="text" name="txtPrecio" id="txtPrecio" placeholder="Precio">
        <br>   
        <br>
        <input type="button" name="btnAgregar" id="btnAgregar" value="Agregar">

        <input type="submit" name="btnBorrar" id="btnBorrar" value="Borrar todo">
    </form><br>

    <pre>Los productos agregados, tendrán un 15% de descuento si el precio es menor a $10 
    </pre>

    <h4>Productos Agregados</h4>

    <script>

function cargarTabla(){
    $.ajax({
            url:'procesar.php',
            type:'post',
            data:{op:'get'}
        }).done(function(tabla){
            $("#contenido").empty();
            $("#contenido").append(tabla);
        }).fail();

    
}

   $(document).ready(function(){

    cargarTabla();

    $("#btnAgregar").click(function(){
        var producto= $("#txtProducto").val();
        var cantidad = $("#txtCantidad").val();
        var precio = $("#txtPrecio").val();

        $.ajax({
            url:'procesar.php',
            type:'post',
            data:{prod:producto, cant:cantidad, pre:precio, op:'agregar'}
        }).done(function(tabla){
            $("#contenido").empty();
            $("#contenido").append(tabla);
        }).fail();

    });

   



   });

    </script>


<div id="contenido">

</div>
    

<hr>

</body>
</html>