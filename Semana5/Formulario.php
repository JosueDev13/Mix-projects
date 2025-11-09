<?php

//Para sesión, no se puede iniciar si no ocupas el "session start"
// Simepre es fundamental, para realizar el enlace del mismo
session_start();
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

<div>
    <h3 style="width:50%; margin:auto;">Carrito de compras</h3>
</div>
<br>
    <div style="width: 50%; margin: auto;" class="card">
    <div class="card-body">
    <form id="formulario1" >
        <input type="text" name="txtProducto" id="txtProducto" placeholder="Nombre del producto"class="form-control">
        <br>
        <input type="text" name="txtCantidad" id="txtCantidad" placeholder="Cantidad" class="form-control">
        <br>
        <input type="text" name="txtPrecio" id="txtPrecio" placeholder="Precio" class="form-control">
        <br>   
        <br>
        <input type="button" name="btnAgregar" id="btnAgregar" value="Agregar" class="btn btn-success">
    </form><br>

    <pre>Los productos agregados, tendrán un 15% de descuento si el precio es menor a $10 
    </pre>

    <h4>Productos Agregados</h4>
    </div>
    </div>
    <script>

function cargarTabla(){
    $.ajax({
        url: 'Procesar.php',
        type:'POST',
        data:{ op : 'get'}
       }).done(function)
    }

   $(document).ready(function(){
    $("#btnAgregar").click(function(){
       var  $Producto = $("#txtProducto").val();
       var  $Cantidad = $("#txtCantidad").val();
       var  $Precio = $("#txtPrecio").val();


       $.ajax({
        url: 'Procesar.php',
        type:'POST',
        data:{pord:Productom, cant:Cantidad, pre:$Precio, op : 'Agregar'}
       })
    })
   });

    </script>


<div id="contenido">

</div>

<hr>

</body>
</html>