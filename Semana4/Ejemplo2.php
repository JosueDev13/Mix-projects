<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <title>Clase 4</title>
</head>
<style>
h4 {
    text-align: center;
    color: purple;
    border-bottom: 2px solid #333;
    padding-bottom: 20px;
}
</style>
<script>

$(document).ready(function(){

    var Boton = $("#btnProcesar"); 
    Boton.click(function(){

        var nombre =  $("#txtNombre").val();
        var email =  $("#txtEmail").val();
        var dep =  $("#selDepartamento").val();
        var genero = $("#rdGenero").val();


        console.log("Datos empleados:")
        console.log("Nombre:"+ nombre)
        console.log("Email:"+ email)
        console.log("Departamento:"+ dep)
        console.log("Genero:"+ genero)
        //Seleciona los check que esten seleccionando
        console.log("Preferencia:")

        $("input[type='checkbox']:checked").each(function(){
            console.log($(this).val())
        });
        /*
        Otra forma de realizar la funcion de click u otra
        boton.on("click"),function(){

        };*/
    })
});


</script>
<body>
 
    <h4>FORMULARIO REGISTRO DE EMPLEADOS NUEVOS</h4>
 
    <div  style="width: 50%; margin:auto;"">
    <form id="frm1" name="frm1">
        <input type="text" id="txtNombre" placeholder="Nombre Completo" class="form-control">
        <input type="email" id="txtEmail" placeholder="Correo electrónico" class="form-control">
        <label class="badge bg-success">Preferencias</label>
        <br>
        <input type="checkbox" id="chMusica" value="Musica">Música
        <input type="checkbox" id="chDeporte" value="Deportes">Deporte
        <input type="checkbox" id="chOcio" value="Ocio">Ocio
        <br>
        <select id ="selDepartamento" class="form-select">
            Departamento de Residencia:
            <option value="Sonsonate">Sonsonate</option>
            <option value="San Salvador">San Salvador</option>
        </select>
        <label class="badge bg-success">Género:</label>
        <br>
        <input type="radio" id="rdGenero" name="rdGenero"value="Masculino">Masculino
        <input type="radio" id="rdGenero" name="rdGenero"value="Femenino">Femenino
        <br>
        <br>
        <input type="button" id="btnProcesar"value="Procesar" class="btn btn-outline-success">
    </form>
    </div>
</body>
</html>