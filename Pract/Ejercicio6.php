<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <title>Formulario Empleados</title>
</head>

<!--  1. Crea una clase de llamada "Empleado" en la cual se tiene que definir las propiedades:
a) Nombre, Apellido, Fecha de nacimiento & sexo.
b) Además, definir una clase abstracta para los métodos: agregar, modificar, eliminar, consultar.
c) Crear un formulario que permita ingresar la información de los empleados y permite calcular y mostrar.-->



<?php

abstract class Empleados {

    protected $Nombre;
    protected $Apellido;
    protected $Fecha_nacimiento;
    protected $Sexo;
    protected $Horas_trabajadas;

    public function __construct($Nombre, $Apellido, $Fecha_nacimiento, $Sexo, $Horas_trabajadas)
    {
        $this->Nombre = $Nombre;
        $this->Apellido = $Apellido;
        $this->Fecha_nacimiento = $Fecha_nacimiento;
        $this->Sexo = $Sexo;
        $this->Horas_trabajadas = $Horas_trabajadas;
    }
    abstract public function Add();
    abstract public function Update();
    abstract public function Delete();
    abstract public function Show();
}
class Empleado extends Empleados {
    public function Add() {
    }

    public function Update() {
    }

    public function Delete() {
    }

    public function Show() {
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["Nombre"];
    $apellido = $_POST["Apellido"];
    $fecha_nacimiento = $_POST["Fecha_nacimiento"];
    $sexo = $_POST["Sexo"];
    $horas_trabajadas = $_POST["Horas_trabajadas"];
    $empleado = new Empleado($nombre, $apellido, $fecha_nacimiento, $sexo, $horas_trabajadas);
    $empleado->Add(); 
}
?>

<style>
        body {
            background-color: #dee9ff;
        }
        .registration-form {
            padding: 50px 0;
        }
        .registration-form form {
            background-color: #fff;
            width: 580px;
            height: 598px;
            margin: auto;
            padding: 50px 70px;
            border-top-left-radius: 30px;
            border-top-right-radius: 30px;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.075);
        }
        .text-center {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
    </style>

<body>
<div class="registration-form" style="width: 50%; margin:auto">
    <form id="FormOne" name="FormOne">   
        <div class="form-group">
            <p class="text-start" id="text1">Nombre</p>
            <input type="text" class="form-control item" id="Nombre" name="Nombre" placeholder="Ingresa tu nombre:">
        </div>
        <div class="form-group">
            <p class="text-start" id="text1">Apellido</p>
            <input type="text" class="form-control item" id="Apellido" name="Apellido" placeholder="Ingresa tu Apellido:">
        </div>
        <div class="form-group">
            <p class="text-start" id="text1">Fecha de nacimiento</p>
            <input type="date" id="Fecha_na" name="Fecha_nacimiento" name="Fecha_nacimiento" class="form-control">
        </div>
        <div class="form-group">

            <p class="text-start" id="text1">Sexo</p>
            <select class="form-select" aria-label="Default select example">
            <option selected>¿Cuál es tu sexo?</option>
            <option value="Femenino">Femenino</option>
            <option value="Masculino">Masculino</option>
            </select>
        </div>
        <div class="form-group">
            <p class="text-start" id="text1">Horas trabajadas</p>
            <input type="text" class="form-control item" id="Horas_trabajadas" name="Horas_trabajadas" placeholder="Ingresa las horas trabajadas:">
        </div>
        <div class="form-group">
            <br>
            <button type="button" name="Add" id="Add" class="btn btn-success">Agregar</button>
            <button type="button" name="Delete" id="Delete" class="btn btn-danger">Eliminar</button>
            <button type="button" name="Update" id="Update"  class="btn btn-warning">Modificar</button>
            <button type="button" name="Show" id="Show"  class="btn btn-light">Mostrar</button>
            <br>
        </div>
    </form>
</div>
</body>
</html>

