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
    <title>Ejercicio practico</title>
</head>
<style>
        h3 {
            text-align: center;
            color: #333;
        }
    </style>
    <script>
      //Procesar la informacion del form con Js PURO
//Estarà pendiente del evento
      document.addEventListener("DOMContentLoaded", function(){
        //Acceder al boton

        var boton = document.getElementById("BtnProcesar");

        boton.addEventListener("click", function(){
 //Recuperar el formulario
        var nombre = document.getElementById("Txtname").value;
        var correo = document.getElementById("TxtCorreo").value; 
        var musica = document.getElementById("ChMusic").value;
        var deporte = document.getElementById("ChDeportes").value;
        var ocio = document.getElementById("ChOcio").value;
        var departamento = document.getElementById("SelDep").value;
        var genero = document.getElementById("rdGenero").value;
        });


        console.log("Datos ingresado:");
        console.log("Nombre:" + nombre);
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
        <input  class="form-check-input"  type="checkbox" id="ChMusic"> Videojuegos
        <input class="form-check-input text-left"  type="checkbox" id="ChDeportes"> Deportes
        <input class="form-check-input"  type="checkbox" id="ChOcio"> Ocio
        </div>
        </div>
        <br>
        <div class="form-group">
      <select id="SelDep" name="SelDep" class="form-select">
      <label class="btn btn-primary" >Departamentos</label>
        <div class="d-flex justify-content-center">
      <option value="La libertad">La Libertad</option>
      <option value="Antiguo Cuscatlan" >Antiguo Cuscatlan</option>
      </div>
      </select>
      </div>
        <button type="button" id="BtnProcesar" name="BtnProcesar" class="btn btn-success">Success</button>
</body>
</html>