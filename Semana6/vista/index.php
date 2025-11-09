<?php
//Varibla encabezados 
//Para abrir y leer los archivos
//Se encuentra en encerrado en la variable
//Uso de contenido en HRML
$encabezados = file_get_contents('headers.php');


$menu = file_get_contents('menu1.php');


//File_get_content sive para obtener contenido html sin programacion
//inclue incorporar codigo fuente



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

        
            <?
            /*  Cuando no lleva tanto codigo fuente 
            =$menu*/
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
                <div class="col"> Contenido del Footer </div>
            </footer>
        </div>

    </div>
</div>
    
</body>
</html>