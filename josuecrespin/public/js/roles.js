$(document).ready(function(){
    alert('Actualizado')
    var base_url = $('#frmRoles').attr('action')

    //Funcion para cargar la tabla
    cargarTabla()
    function cargarTabla(){
        $.ajax({
            type: 'GET',
            url: base_url+'/read_roles',
            success: function(res){
                var data= JSON.parse(res)
                //console.log(res)
                $('#roles').empty()
                for (let index = 0; index < data.length; index++) {
                    var fila = `<tr>
                    <td>${data[index].idRol}</td>
                    <td>${data[index].nombre}</td>
                    <td>${data[index].descripcion}</td>
                    <td class="text-right">
                    <div class="table-data-feature">
                    <button class="item btn btn-info"  title="" data-toggle="modal" data-target="#mdlFormulario" data-original-title="Edit" id="editar">
                    <i class="fa fa-pencil"></i>
                    </button>
                    <button class="item btn btn-danger" data-toggle="modal" data-target="#mdlFormulario"" data-placement="top" title="" data-original-title="Delete" id="eliminar">
                    <i class="fa fa-trash-o"></i>
                    </button>
                    </div>
                    </td>
                    </tr>`
                    $('#roles').append(fila)
                }
                
            },
            error: function(){
                alert('Ha ocurrido un error')
            }
        })
    }

    //funcion para peticiones
    function peticion(accion){
        $.ajax({
            type: $('#frmRoles').attr('method') ,
            url: base_url+accion,
            data: $('#frmRoles').serialize(),
            success: function(res){
                if (res!=0) {
                    $('#frmRoles')[0].reset() //limpiar el formulario
                    $('#mdlFormulario').modal('hide')//cerrar el modal
                    cargarTabla()//cargar los nuevos datos agregados
                    alert('Operacion exitosa')
 
                }
            },
            error: function(){
                alert('Error en la peticion')
            }
        })
    }

    //Funcion o peticion para agregar 
    $('#btnAgregar').on('click', function(e){
        e.preventDefault()
        peticion('/create_roles')
    })

    //Llenar formulario
    function llenarFormulario(fila){
        var idRol= fila.children('td:eq(0)').html()
        var nombre= fila.children('td:eq(1)').html()
        var descripcion= fila.children('td:eq(2)').html()

    
        $('#txtId').val(idRol)
        $('#txtNombre').val(nombre)
        $('#txtDescripcion').val(descripcion)

        $('#btnAgregar').css('display','')
        $('#btnEditar').css('display','none')
        $('#btnEliminar').css('display','none')


    }

    //Editar
    $('body').on('click', '#editar', function(){
        var fila=$(this).closest('tr')
        llenarFormulario(fila)
        $('#btnAgregar').css('display','none')
        $('#btnEditar').css('display','')
        $('#btnEliminar').css('display','none')
    })

    //Funcion o peticion para editar 
    $('#btnEditar').on('click', function(e){
        e.preventDefault()
        peticion('/update_roles')
    }) 

     //Eliminar
     $('body').on('click', '#eliminar', function(){
        var fila=$(this).closest('tr')
        llenarFormulario(fila)
        $('#btnAgregar').css('display','none')
        $('#btnEditar').css('display','none')
        $('#btnEliminar').css('display','')

    })

    //Funcion o peticion para eliminar 
    $('#btnEliminar').on('click', function(e){
        e.preventDefault()
        peticion('/delete_roles')
        })

    cargarTabla()
 
})