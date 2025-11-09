<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.2/css/fontawesome.min.css" integrity="sha384-BY+fdrpOd3gfeRvTSMT+VUZmA728cfF9Z2G42xpaRkUGu2i3DyzpTURDo5A6CaLK" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de tablas de multiplicar</title>
    <style>
        h1 {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
    </style>
</head>  
<body>
<div class="container mt-5">
    <h1 class="d-flex align-items-center justify-content-center" >Calculadora de tablas de multiplicar</h1>
</div>
    <div style="width: 50%; margin:auto">
        <form method="post" action="Multiplicacion.php">
        <div class="container mt-5">
        <label for="numero" class="d-flex align-items-center justify-content-center">
        <label for="numero"><i class="fas fa-calculator">  Tablas de Multiplicar</i></label>
    </div>
        <input type="text" name = "dato" placeholder="Ingrese un número:" class = "form-control" required>
        <input type="submit" name="btnMulti" value="Mostrar tabla " class="btn btn-success">
        <input type="submit" name="btnLimpiar" value="Limpiar tabla " class="btn btn-danger">
        </form>
    </div>
    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['dato'])) {
            $dato = $_POST["dato"];
            $tabla = "";
            for ($i = 1; $i <= 10; $i++) {
                $tabla .= "$dato x $i = " . ($dato * $i) . "\\n";
            }
            echo "<script> swal('Tabla de Multiplicar', '" . $tabla . "', 'success');
            </script>";
        }
    ?>
</body>
</html>