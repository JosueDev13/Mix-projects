// Uso de While & for

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.min.js"></script>
    <script src="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Iterativas</title>
</head>
<body>

    <h4>Tabla de multiplicar</h4>
    <div style="width :50%; margin: auto; ">
    <form action = "Iterativas.php" method="post">
    <input type="text" name="TxtNumero" placeholder="Ingresa un numero:"; value="" class="form-control">
    <br>
    <input type="submit" name="btnCalcular" value="Calcular" class="btn btn-outline-warning">
    </form>

    <?php
    

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        if(isset($_REQUEST ["btnCalcular"])){
            $numero = $_REQUEST["TxtNumero"];

            /* Para acortar el codigo, sirve para ver errores*/
            /*var_dump($numero);
            die();*/
            $mensaje = "Tablas de multiplicar \\n del numero \\n";
        /*
            for($i =1; $i <= 10; $i++){
               
                $mensaje.= $numero. "x" . $i . "=". $i * $numero  ."\\n";
                
            }*/

            $flag = 0;
            while($flag <=10){
                $mensaje .= $numero ."x" . $flag . "=" . $flag * $numero ."\\n";
                $flag ++;
            }
            echo "<script>swal('$mensaje')</script>";
        }
    }    
    ?>
</div>
  
</body>
</html>