<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
</head>
 
    <style>
        h3 {
            text-align: center;
            color: #333;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
    </style>
    <style>
        pre {
            text-align: center;
            color: #333;
            padding-bottom: 20px;
        }
    </style>
 
<body>
    <h3>Ejercicio 1</h3>
    <pre>
        CREAR UN PROGRAMA QUE GREGUE UN NUEVO REGISTRO A UNA TABLA CONFORMATO BOOTSTRAP.
        PREVIAMENTE HABRA 4 REGISTROS DE DATOS DE EMPLEADOS.
    </pre>
 
    <?php
        $empleados = array(
            array("codigo"=>"0001", "nombre"=>"Juan Perez"),
            array("codigo"=>"0002", "nombre"=>"José Gonzales"),
            array("codigo"=>"0003", "nombre"=>"Pedro Hernández"),
            array("codigo"=>"0004", "nombre"=>"Francisco Jimenez"),
        );
 
        if($_SERVER["REQUEST_METHOD"]=="POST")
        {
            $codigo = $_REQUEST["txtCodigo"];
            $nombre = $_REQUEST["txtNombre"];
 
            $nuevo_registro= array("codigo" =>$codigo,
                                    "nombre" =>$nombre);
            $empleados[]= $nuevo_registro;
        }
    ?>
 
    <div style="width: 50%; margin: auto;">
       
        <form action ="ejercicio1.php" method="post">
            <input type="text" name= "txtCodigo"
            placeholder="Código" class ="form-control">
            <input type="text" name= "txtNombre"
            placeholder="Nombre" class ="form-control">
            <input type="submit" name="btnAgregar"
            value="Agregar" class="btn btn-success">
        </form>
 
        <hr>
        <table class="table table-striped table-dark">
            <thead>
                <tr><th>Código</th><th>Nombre</th></tr>
            </thead>
            <tbody>
                <?php
                    foreach($empleados as $emplea)
                    {
                        echo"<tr>";
                        echo"<td>" .$emplea["codigo"]."</td>";
                        echo"<td>" .$emplea["nombre"]."</td>";
                        echo "</tr>";
                    }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>