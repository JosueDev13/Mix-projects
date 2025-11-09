<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
    <style>
        h3 {
            text-align: center;
            color: #333;
        }
    </style>
<body>
    <br>
    <h3>Formulario</h3>
<br>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Nombre = $_POST['Txtname'];
    $Salario = $_POST['TxtSalario'];
    $Seguro = $_POST['TxtSeguro'];

    // Así se convierte en mayúculas
    $Nombre = strtoupper($Nombre);

    // Devolver la respuesta como JSON
    $response = array(
        'Txtname' => $Nombre
    );
    echo json_encode($response);
}
?>

<div style="width: 50%; margin: auto;" class="card">
<div class="card-body">
    <form action="Formulario.php" method="POST">
        <div class="form-group">
            <input type="text" name="Txtname" placeholder="Ingrese su nombre completo" class="form-control">
        </div>
        <br>
        <div class="form-group">
            <input type="text" name="TxtSalario" placeholder="Ingrese su salario $" class="form-control">
        </div>
        <br>
        <div class="form-group">
            <input type="text" name="TxtSeguro" placeholder="Ingrese el porcentaje de su seguro de vida %" class="form-control">
        </div>
        <br>
        <button type="submit" name="btnProcesar" class="btn btn-outline-success">Procesar</button>
        <button type="reset" name="btnLimpiar" class="btn btn-outline-danger">Limpiar</button>
    </form>
</div>
</div>
</body>
</html>
