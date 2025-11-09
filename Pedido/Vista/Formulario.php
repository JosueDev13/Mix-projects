<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="Logo" href="https://cdn-icons-png.flaticon.com/512/4829/4829979.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../Css/Style.css">
    <title>Pedidos</title>
</head>
<body>
<div class="registration-form">
    <form action="../Controller/Procesar.php" method="post">
        <h3 class="text-center">Formulario de pedidos</h3>
        <div class="form-group">
            <p class="text-start" id="text1">Nombre completo</p>
            <input type="text" class="form-control item" id="Name" name="Name" placeholder="Ingresa su nombre completo">
        </div>
        <div class="form-group">
            <p class="text-start" id="text1">Correo electronico</p>
            <input type="Email" class="form-control item" id="Email" name="Email" placeholder="Ingresa tu correo ">
        </div>
        <p class="text-start" id="text1">Articulos</p>
        <div class="form-group">
            <select id="SelectArticulo" name="SelectArticulo" class="form-select" aria-label="Default select example">
                <option selected>Elige un articulo</option>
                <?php
                $accesorios = array("Monitor", "Teclado", "Auriculares", "Cargador","Control", "Cable", "HDMI", "Laptop");
                foreach ($accesorios as $opcion) {
                    echo "<option value='$opcion'>$opcion</option>";
                }
                ?>
            </select>
        </div>
        <p class="text-start" id="text1">Cantidad</p>
        <div class="form-group">
            <select  id="SelectCant" name="SelectCant" class="form-select" aria-label="Default select example">
                <option selected>Cantidad</option>
                <?php
                $accesorios = array("1","2","3","4","5","6","7","8","9","10");
                foreach ($accesorios as $opcion) {
                    echo "<option value='$opcion'>$opcion</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <input type="submit" name="BtnSend" id="BtnSend" class="btn btn-success" value="Enviar">
        </div>
    </form>
</div>
</body>
</html>