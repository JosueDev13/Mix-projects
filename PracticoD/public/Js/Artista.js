$(document).ready(function(){
    alert('Actualizando...')
    var base_url = $('#frmArtistas').attr('action')
    cargarTabla()
    function cargarTabla(){
        $.ajax({
            type: 'GET',
            url: base_url+'/read_artista',
            success: function(res){
                var data= JSON.parse(res)
                $('#Artista').empty()
                for (let index = 0; index < data.length; index++) {
                    var fila = `<tr>
                    <th>${data[index].idArtista}</th>
                    <th>${data[index].nombre}</th>
                    <th>${data[index].canciones}</th>
                    <th>${data[index].enlaceFoto}</th>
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
                    $('#Artista').append(fila)
                }
                
            },
            error: function(){
                alert('Ha ocurrido un error')
            }
        })
    }
    function peticion(accion){
        $.ajax({
            type: $('#frmArtistas').attr('method') ,
            url: base_url+accion,
            data: $('#frmArtistas').serialize(),
            success: function(res){
                if (res!=0) {
                    $('#frmArtistas')[0].reset() 
                    $('#mdlFormulario').modal('hide')
                    cargarTabla()
                    alert('Operacion exitosa')
 
                }
            },
            error: function(){
                alert('Error en la peticion')
            }
        })
    }

    $('#btnAgregar').on('click', function(e){
        e.preventDefault()
        peticion('/create_artista')
    })

    function llenarFormulario(fila){
        var idArtista= fila.children('td:eq(0)').html()
        var nombre= fila.children('td:eq(1)').html()
        var canciones= fila.children('td:eq(2)').html()
        var enlaceFoto= fila.children('td:eq(3)').html()
    
        $('#txtIdArtista').val(idArtista)
        $('#txtNombre').val(nombre)
        $('#txtCanciones').val(canciones)
        $('#txtenlaceFoto').val(enlaceFoto)

        $('#btnAgregar').css('display','')
        $('#btnEditar').css('display','none')
        $('#btnEliminar').css('display','none')

    }

    $('body').on('click', '#editar', function(){
        var fila=$(this).closest('tr')
        llenarFormulario(fila)
        $('#btnAgregar').css('display','none')
        $('#btnEditar').css('display','')
        $('#btnEliminar').css('display','none')
    })

    $('#btnEditar').on('click', function(e){
        e.preventDefault()
        peticion('/update_artista')
    }) 

     $('body').on('click', '#eliminar', function(){
        var fila=$(this).closest('tr')
        llenarFormulario(fila)
        $('#btnAgregar').css('display','none')
        $('#btnEditar').css('display','none')
        $('#btnEliminar').css('display','')

    })
 
    $('#btnEliminar').on('click', function(e){
        e.preventDefault()
        peticion('/delete_artista')
        })

    cargarTabla()
 
})