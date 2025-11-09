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
            <div class="col d-flex flex-column h-sm-100">
            <main class="row overflow-auto">
                <div class="col pt-4">
                    <h3>Login</h3>
                   
                    <hr />

                    <div style="width: 50%; margin: auto;">
                        <h3>Formulario de inicio de sesion</h3>
                        <form id="frmLogin">
                            <input type="text" name="txtUsuario" id="txtUsuario"
                            class="form-control" placeholder="Nombre de usuario">
                            <br>
                            <input type="password" name="txtContraseña" id="txtContraseña"
                            class="form-control" placeholder="Contraseña">
                            <br>
                            <!--input type="hidden" value="login" name="key"-->
                            <br>
                            <input type="button" id="btnLogin" value="Iniciar sesion"
                            class="btn btn-success ">
                        </form>


                    </div>




                    
                </div>
            </main>
            <footer class="row bg-light py-4 mt-auto">

<!-- mibew button --><a id="mibew-agent-button" href="/mibew/index.php/chat?locale=en&amp;group=1" target="_blank" onclick="Mibew.Objects.ChatPopups['662046a850217423'].open();return false;"><img src="/mibew/index.php/b?i=mibew&amp;lang=en&amp;group=1" border="0" alt="" /></a><script type="text/javascript" src="/mibew/js/compiled/chat_popup.js"></script><script type="text/javascript">Mibew.ChatPopup.init({"id":"662046a850217423","url":"\/mibew\/index.php\/chat?locale=en&group=1","preferIFrame":true,"modSecurity":false,"forceSecure":false,"style":"","width":640,"height":480,"resizable":true,"styleLoader":"\/mibew\/index.php\/chat\/style\/popup"});</script><!-- / mibew button -->
               
            <div class="col"> 
               
                  </div>
            </footer>
        </div>







    </div>
</div>
    
</body>
</html>

