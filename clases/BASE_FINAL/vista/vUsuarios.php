<?php
session_start();

if(!isset($_SESSION["usuario_autenticado"])){
    header("Location:login.php");
}

$encabezados=file_get_contents('headers.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <?=$encabezados?>
    <script>

        //FUNCIONES PROPIAS
        function cargarTabla(){
            $.ajax({
                url:'../controller/UsuarioController.php',
                type:'post',
                data: {key:'get'}
            }).done(function(resp){
                $("#tablaHtml").empty();
                $("#tablaHtml").append(resp);
                $("#tabla").DataTable(); //este id se saca de dao->get

            }).fail(function(){
                console.log("Error en la conexion asincronica")
            });
        }

        function eliminar(id){
 
           swal({
                title: "Estas seguro?",
                text: "Seguro segurito?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Si entiendo...",
                closeOnConfirm: false
                },
                function(){
                    $.ajax({
                        url:'../controller/UsuarioController.php',
                        type:'post',
                        data: {key:'eliminar',variableID:id}
                    }).done(function(respuesta){
                        if(respuesta){
                            swal("Eliminado!", "El registro se elimino por completo", "success");
                            cargarTabla();
                        }else{
                            swal("FAIL!", "No se pudo eliminar", "warning");
                  
                        }
                        
                        
                          }).fail(function(){

                    });


                });
        }


        function modificar(id,usuario,contra,nivel){
            $("#btnGuardar").hide();
            $("#txtUsername").val(usuario);
            $("#txtPassword").val(contra);
            $("#txtLevel").val(nivel);
            //se necesita que exista un hidden en el formulario modal para el id del usuario
            $("#txtIdUsuario").val(id);
            $("#btnModificar").show();
        }


        //DOCUMENT READY
        $(document).ready(function(){
            cargarTabla();

            $("#btnNuevo").click(function(){
                $("#btnModificar").hide();
                $("#btnGuardar").show();
            });
            
            $("#btnGuardar").click(function(){
                    var fomrulario = $("#frmUsuarios").serialize();
                    $.ajax({
                        url: '../controller/UsuarioController.php',
                        type: 'post',
                        data: {key:'agregar',data:fomrulario}
                    }).done(function(resp){
                        console.log(resp)
                        if(resp){
                              swal("Guardado","Registro guardado con éxito","success"); 
                               $("#btnCerrar").click();
                               cargarTabla();

                        }else{
                            swal("Error","No se pudo guardar registro","warning"); 
                               $("#btnCerrar").click();
                               cargarTabla();
                        }
                    }).fail(function(respuesta){
                        console.log("Error Fail: ")
                        console.log(respuesta)
                    });



            });

            $("#btnModificar").click(function(){
                //recuperando lo que esta en en formulario
                var formulario = $("#frmUsuarios").serialize();

                swal({
                title: "Estas seguro?",
                text: "Seguro segurito?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Si entiendo...",
                closeOnConfirm: false
                },
                function(){
                    $.ajax({
                        url:'../controller/UsuarioController.php',
                        type:'post',
                        data: {key:'modificar',data:formulario}
                    }).done(function(respuesta){
                        if(respuesta){
                            swal("Modificado!", "El registro se modificó con éxito", "success");
                            cargarTabla();
                            $("#btnCerrar").click();
                        }else{
                            swal("FAIL!", "No se pudo modificar", "warning");
                  
                        }                        
                          }).fail(function(){

                    });


                });
            });

        });

       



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
                   
                    <hr />
                        <input type="button" id="btnNuevo" value="Nuevo Registro"
                        class="btn btn-success" data-bs-toggle="modal" 
                        data-bs-target="#modalUsuarios">

                        <a href="../rptfiles/rptUsuariosPdf.php" target="_blank">
                        <input type="button" id="btnPDF" value="Reporte PDF"
                        class="btn btn-dark"></a>

                        <a href="../rptfiles/rptUsuariosExcel.php" target="_blank">
                        <input type="button" id="btnExcel" value="Reporte Excel"
                        class="btn btn-info"></a>
                        

                    <hr>

                    <h4>Registros</h4>
                    <div id="tablaHtml">

                    </div>
                 

                   
                    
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





<!-- Modal --> 
<div class="modal fade" id="modalUsuarios" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Registro de Usuarios</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form id="frmUsuarios">
        <input type="hidden" id="txtIdUsuario" name="txtIdUsuario">
            <input type="text" id="txtUsername" name="txtUsername"
            class="form-control" placeholder="Nombre de usuario ...">
            <input type="password" id="txtPassword" name="txtPassword"
            class="form-control" placeholder="Nueva contraseña">
            <select class="form-select" name="txtLevel" id= "txtLevel">
                <option value="Admin">Administrador</option>
                <option value="usuario">Usuario simple</option>
                <option value="cajero">Usuario cajero</option>
            </select>
        </form>


      </div>
      <div class="modal-footer">
        <button type="button" id="btnCerrar" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" id="btnGuardar" class="btn btn-primary">Guardar</button>
        <button type="button" id="btnModificar" class="btn btn-warning">Modificar</button>
      </div>
    </div>
  </div>
</div>

