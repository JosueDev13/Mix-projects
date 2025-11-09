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
    <title>Soporte usuario</title>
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
                    <h3>Soporte de usuarios</h3>
<hr> 
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
  Launch demo modal
</button>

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
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>
