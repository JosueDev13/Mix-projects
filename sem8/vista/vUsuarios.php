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

    <script>
        function cargar_tabla(){

          $.ajax({
            url: '../controller/UsuarioController.php',
            type: 'post',
            data:{key: 'get'}

          }).done(function(respuesta){
            $("#tablahtml").empty()
            $("#tablahtml").append(respuesta)
            $("#tabla").DataTable();//se extrae del metodo get
          
          }).fail(function(){
            consol.log("No funco salite de la carrera maje (Error en la conexion asincronica)")
        
          });

        }

        $(document).ready(function(){
          $("#btnModificar").hide(); 
          cargar_tabla();
            $("#btnGuardar").click(function (){
              var formulario = $("#FrmAdd").serialize()
                $.ajax({
                    url: '../controller/UsuarioController.php',
                    type: 'POST',
                    data: {key: 'Add', data:formulario}
                }).done(function (resp){
                    if(resp){
                        console.log(resp)
                        swal("Se guardo, todo correcto")
                        $("#btnCerrar").click();
                        cargar_tabla()
                    }else{
                        swal("no funco")
                        $("#btnCerrar").click();
                        cargar_tabla()
                    }
                }).fail(function (){
                    swal("No funco xd")
                })
            })
        })
    </script>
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

                <div  id= "tablahtml">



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
        <h1 class="modal-title fs-5" id="exampleModalLabel">Agregar usuarios</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form id="FrmAdd">
        <input type="text" id="textUsername" name="textUsername" 
        class="form-control" placeholder="Nombre de usuario">

        <input type="password" id="textPassword" name="textPassword"
        class="form-control" placeholder="Contraseña">

        <select class="form-select" name="textLevel" id="textLevel" >
          <option value="Admin">Admin</option>
          <option value="Usuario">Usuario</option>
          <option value="Normie">Normie</option>
          <option value="Papu de papulandia">Papu de papulandia
          </option>
        </select>

      </form>
      </div>
      <div class="modal-footer" value="Selecciona un nivel">
        <button type="button"   id="btnCerrar"   class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button"  id="btnGuardar"    class="btn btn-primary">Guardar</button>
        <button type="button"     id="btnModificar"  class="btn btn-success">Modificar</button>
      </div>
    </div>
  </div>
</div>
