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
    <title>Document</title>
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
                    <h3>Titulo</h3>
                    <p class="lead">Ejemplo de texto</p>
                    <hr />
                    <h3>Mas contenido</h3>

                   
                    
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

