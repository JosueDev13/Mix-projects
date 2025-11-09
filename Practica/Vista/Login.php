<?php
session_start();
$Header = file_get_contents("Headers.php");
if($_SERVER["REQUEST_METHOD"] == "GET"){
    if(isset($_GET["logout"])){
        session_destroy();
        header("Location:Login.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">
    <title>Login of bank Cheems</title>
    <?=$Header?>
</head>
<script>
    $(document).ready(function(){
        $("#BtnSign_in").click(function(){
            var Form = $("#FrmLogin").serialize();
            $.ajax({
                url:'../Controller/UsersController.php',
                type:'POST',
                data:{Key:'Login', data:Form}
            }).done(function(Answer){
                console.log(Answer)
                if(Answer){
                    location.href = "Index.php";
                }else{
                    location.href = "login.php";
                }
            }).fail(function(){
                swal("Error al iniciar sesion");
            });
        });
    });
</script>
<body>
<div class="registration-form">
    <form  id="FrmLogin" name="FrmLogin">
        <div class="login-logo">
                <img src="https://s2.coinmarketcap.com/static/img/coins/64x64/10269.png" alt="Logo de empresa">
            <p class="text-start" id="text1">Login</p>
        </div>
        <div class="form-group">
            <input type="text" class="form-control item" id="User" name="User" placeholder="Ingresa tu usuario">
        </div>
        <div class="form-group">
            <input type="password" class="form-control item" id="TxtPassword" name="TxtPassword" placeholder="Ingresa tu correo">
        </div>
            <div class="form-group">
                <button type="submit" class="btn btn-success" id="BtnSign_in" name="BtnSign_in">Iniciar sesión</button>
            </div>
    </form>
</div>
</body>
</html>



