<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CDN DE BOOTSTRAP CSS-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- CDN DE BOOTSTRAP EN JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <!-- CDN DE SWEET ALERT JS-->   
    <script src="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.min.js"></script>
    <!-- CDN DE SWEET ALERT CSS-->
    <link rel="stylesheet" type="text/css" href="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.css">
    <!-- CDN DE JQUERY-->
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <!-- Nombre -->
    <title>Ejercicio de formulario</title>
</head>
<style>
    /* Estilo de la letra utilizando "h3" */
        h3 {
            text-align: center;
            color: #333;
             font-size: 25px;
             font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }
    </style>

<script>
    // Esta función se ejecuta una vez que todo el DOM ha sido cargado
 $(document).ready(function(){
     // Define el comportamiento del botón cuando se hace click
    $("#BtnProcesar").click(function(){
        // Selecciona el formulario con el ID Form1 y serializa los datos del formulario
        var Form = $("#Form1").serialize();
        // Muestra en la consola el contenido serializado del formulario
        console.log(Form);
        
        $.ajax({
            type: "POST", // Método de envío (mayúsculas)
            url: "Proceso.php", // URL del archivo PHP al que se enviará la solicitud
            data: Form // Los datos a enviar deben ser sin comillas para que se tome la variable correctamente.
            //En caso de que todo salga correcto se ejecutará en el console
        }).done(function(Respuesta){
            console.log(Respuesta);
        //En caso de falla mostrará este mensaje
        }).fail(function(){
            console.log("Error en la conexión AJAX");
        });
    });
});
</script>
<body>
    <br>
    
<h3>Formulario de registro de empleados nuevos</h3>
<br>
<div style="width: 50%; margin: auto;" class="card">
<div class="card-body">
    <form id="Form1" name="Form1">
        <div class="form-group">
            <input type="text" name="Txtname" placeholder="Ingrese su nombre completo" class="form-control">
        </div>
        <br>
        <div class="form-group">
            <input type="email" name="TxtCorreo" placeholder="Ingrese tu correo" class="form-control">
        </div>
        <br>
        <div class="form-group">
        <label class="btn btn-primary" >Preferencias</label>
        <div class="d-flex justify-content-center">
        <br>
        <input  class="form-check-input"  type="checkbox" id="ChMusic" name="ChMusic"> Videojuegos
        <input class="form-check-input text-left"  type="checkbox" id="ChDeportes" name="ChDeportes"> Deportes
        <input class="form-check-input"  type="checkbox" id="ChOcio" name="ChOcio"> Ocio
        </div>
        </div>
        <br>
        <div class="form-group">
      <select id="SelDep" name="SelDep" class="form-select">
      <label class="btn btn-primary" >Departamentos</label>
        <div class="d-flex justify-content-center">
      <option value="La libertad" id="LaLibertad" name="LaLibertad">La Libertad</option>
      <option value="Antiguo Cuscatlan" id="AntiguoC" name="AntiguoC">Antiguo Cuscatlan</option>
      </div>
      </select>
      </div>
      <br>
      <div class="form-group">
        <label class="btn btn-primary" >Genero</label>
        <div class="d-flex justify-content-center">
        <input class="form-check-input" type="radio" id="rdGenero" name="rdGenero"value="Masculino">Masculino
        <input class="form-check-input" type="radio" id="rdGenero" name="rdGenero"value="Femenino">Femenino
        </div>
        </div>
        <button type="button" id="BtnProcesar" name="BtnProcesar" class="btn btn-success">Procesar</button>
</body>
</html>