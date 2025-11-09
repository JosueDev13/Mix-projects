<?php
session_start();

$encabezados=file_get_contents('headers.php');
//$menu = file_get_contents('menu1.php');


if($_SERVER["REQUEST_METHOD"]=='GET'){
    if(isset($_GET["cerrar"])){
        session_destroy();
        header("Location:login.php");
    }
}




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <?=$encabezados?>

    <script>
        $(document).ready(function(){


            //evento clic del boton btnLogin

            $("#btnLogin").click(function(){
                var formulario = $("#frmLogin").serialize();
                $.ajax({
                    url:'../controller/UsuarioController.php',
                    type:'post',
                    data:{key:'login', data:formulario}

                }).done(function(respuesta){
                    console.log(respuesta)
                        if(respuesta){
                            location.href = "index.php"; 
                        }else{
                            location.href = "login.php"; 
                        } 
                }).fail(function(){
                    swal("Error al iniciar sesion");
                });
            });



        });


    </script>



  </head>




<!--PAGINA COMPLETA -->
<div class="container-fluid overflow-hidden">
    <div class="row vh-100 overflow-auto">

            <!--CUERPO-->
            <div class="container-fluid d-flex justify-content-center align-items-center vh-100">
                <div class="card shadow-sm p-4 rounded-lg" style="max-width: 400px;">
                    <h3 class="text-center mb-4">Login</h3>
                    <form id="frmLogin">
                    <div class="form-group mb-3">
                        <label for="txtUsuario" class="form-label">Username</label>
                        <input type="text" class="form-control" id="txtUsuario" name="txtUsuario" placeholder="Enter Username" required>
                    </div>
                    <div class="form-group mb-4">
                        <label for="txtContraseña" class="form-label">Password</label>
                        <div class="input-group">
                        <input type="password" class="form-control" id="txtContraseña" name="txtContraseña" placeholder="Enter Password" required>
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="button" id="togglePasswordVisibility">
                            <i class="fas fa-eye-slash"></i>
                            </button>
                        </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" id="btnLogin">Iniciar sesión</button>
                    </form>
                </div>
                </div>
            </footer>
        </div>







    </div>
</div>
    
</body>
</html>

