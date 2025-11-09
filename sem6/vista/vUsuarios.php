<?php
session_start();

if(!isset($_SESSION["usuario_autenticado"])){
    header("Location:login.php");
}




$encabezados=file_get_contents('headers.php');

//$menu = file_get_contents('menu1.php');


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios
    </title>
    <?=$encabezados?>

  
</head>




<!--PAGINA COMPLETA -->
<div class="container-fluid overflow-hidden">
    <div class="row vh-100 overflow-auto">
            <!-- menu -->
            <?php
            include_once 'menu1.php';
            
            ?>

            <!--CUERPO-->
            <div class="col d-flex flex-column h-sm-100">
            <main class="row overflow-auto">
                <div class="col pt-4">
                    <h3>Soporte Usuarios</h3>
                <hr>
                    <input type="button" id="btnNuevo" value="Nuevo Registro"
                    class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalUsuarios">
                <hr>    

                </div>
            </main>
            <footer class="row bg-light py-4 mt-auto">
                <div class="col"> 
                </div>
            </footer>
        </div>







    </div>
</div>
    
</body>
</html>
<div class="modal fade" id="modalUsuarios" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>
