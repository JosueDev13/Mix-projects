<?php
session_start();

// if (!isset($_SESSION["usuario_autenticado"])) {
//     header("Location:login.php");
// }

$encabezados = file_get_contents('headers.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <?= $encabezados ?>
    <script>

        //FUNCIONES PROPIAS
        function cargarTabla() {
            $.ajax({
                url: '../controller/UsuarioController.php',
                type: 'post',
                data: { key: 'get' }
            }).done(function (resp) {
                $("#tablaHtml").empty();
                $("#tablaHtml").append(resp);
                $("#tabla").DataTable(); //este id se saca de dao->get

            }).fail(function () {
                console.log("Error en la conexion asincronica")
            });
        }

        function cargarColores() {
            $.ajax({
                url: '../controller/ColorController.php',
                type: 'post',
                data: { key: 'get' }
            }).done(function (resp) {
                var colores = JSON.parse(resp);
                var options = '';
                colores.forEach(color => {
                    options += `<option value="${color.idcolor}">${color.color_name}</option>`
                });

                $("#txtColor").html(options);

            }).fail(function () {
                console.log("Error en la conexion asincronica")
            });
        };

        function cargarUsuario(id) {
            $.ajax({
                url: '../controller/UsuarioController.php',
                type: 'post',
                data: { key: 'getUser', variableID: id }
            }).done(function (resp) {
                var data = JSON.parse(resp);
                $("#txtUserId").val(data.idusuario);
                $("#txtUsername").val(data.username);
                $("#txtPassword").val(data.pwd);
                $("#txtLevel").val(data.level);
                $("#txtColor").val(data.idcolor);

            }).fail(function () {
                console.log("Error en la conexion asincronica")
            });
        }

        function eliminar(id) {

            swal({
                title: "Estas seguro?",
                text: "Seguro segurito?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Si entiendo...",
                closeOnConfirm: false
            },
                function () {
                    $.ajax({
                        url: '../controller/UsuarioController.php',
                        type: 'post',
                        data: { key: 'eliminar', variableID: id }
                    }).done(function (respuesta) {
                        if (respuesta) {
                            swal("Eliminado!", "El registro se elimino por completo", "success");
                            cargarTabla();
                        } else {
                            swal("FAIL!", "No se pudo eliminar", "warning");
                        }


                    }).fail(function () {

                    });


                });
        }

        $(document).on('click', '.btnModificar', function (event) {
            var id = $(this).attr("id");
            cargarUsuario(id);
            $("#btnGuardarCambios").show();
            $("#btnGuardar").hide();
            $("#modalUsuarios").modal('show');
        });

        //DOCUMENT READY
        $(document).ready(function () {
            
            cargarColores();
            cargarTabla();

            $("#btnNuevo").click(function () {
                $("#btnGuardarCambios").hide();
                $("#btnGuardar").show();
                $("#modalUsuarios").modal('show');
            });

            $("#modalUsuarios").on('hidden.bs.modal', function () {
                $("#frmUsuarios")[0].reset();
            });

            $("#btnGuardar").click(function () {
                var fomrulario = $("#frmUsuarios").serialize();
                $.ajax({
                    url: '../controller/UsuarioController.php',
                    type: 'post',
                    data: { key: 'agregar', data: fomrulario }
                }).done(function (resp) {
                    console.log(resp)
                    if (resp) {
                        swal("Guardado", "Registro guardado con éxito", "success");
                        $("#btnCerrar").click();
                        cargarTabla();

                    } else {
                        swal("Error", "No se pudo guardar registro", "warning");
                        $("#btnCerrar").click();
                        cargarTabla();
                    }
                }).fail(function (respuesta) {
                    console.log("Error Fail: ")
                    console.log(respuesta)
                });
            });

            $("#btnGuardarCambios").click(function () {
                var fomrulario = $("#frmUsuarios").serialize();
                $.ajax({
                    url: '../controller/UsuarioController.php',
                    type: 'post',
                    data: { key: 'guardarCambios', data: fomrulario }
                }).done(function (resp) {
                    if (resp) {
                        swal("Actualizado", "Registro actualizado con éxito", "success");
                        $("#btnCerrar").click();


                    } else {
                        swal("Error", "No se pudo actualizar registro", "warning");
                        $("#btnCerrar").click();
                    }
                    cargarTabla();
                }).fail(function (respuesta) {
                    console.log("Error Fail: ")
                    console.log(respuesta)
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
                    <input type="button" id="btnNuevo" value="Nuevo Registro" class="btn btn-success">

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

<div class="modal fade" id="modalUsuarios" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Registro de Usuarios</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form id="frmUsuarios">
                    <input type="hidden" id="txtUserId" name="txtUserId" class="form-control">
                    <input type="text" id="txtUsername" name="txtUsername" class="form-control"
                        placeholder="Nombre de usuario ...">
                    <input type="text" id="txtPassword" name="txtPassword" class="form-control"
                        placeholder="Nueva contraseña">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnCerrar" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" id="btnGuardar" class="btn btn-primary">Guardar</button>
                <button type="button" id="btnGuardarCambios" class="btn btn-warning">Modificar</button>
            </div>
        </div>
    </div>
</div>