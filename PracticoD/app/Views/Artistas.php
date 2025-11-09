<?= $this->extend('layout')?>

<?= $this->section('contenido')?>
<br>
<br>
<center>
<h1>¡Bienvenido!</h1>
<br>
</center>
<br>
<br>
<br>
<br>
<br>
<button type="button" class="btn btn-outline-dark" data-toggle="modal" data-target="#mdlFormulario"><i class="fa fa-plus"></i>Agregar artista</button>
<br>
<br>
<br><table class="table table-borderless table-striped table-earning">
<thead>
<tr>
<th>idArtista</th>
<th>Nombre</th>
<th>Canciones</th>
<th>Enlace de foto</th>
<th class="text-right">Acciones</th>
</tr>
</thead>
<tbody id="Artista">
</tbody>
</table>
<div class="modal fade" id="mdlFormulario" tabindex="-1" role="dialog" aria-labelledby="largeModalLabel">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="largeModalLabel">Artistas</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true"> &times;</span>
</button>
</div>
<form action="<?=base_url()?>" method="POST" id="frmArtistas">
<div class="modal-body">
Id Artista:
<input type="number" name="txtidArtista" id="txtidArtista" value="" class="form-control">
Nombre:
<input type="text" name="txtNombre" id="txtNombre" class="form-control">
Canciones:
<input type="text" name="txtCanciones" id="txtCanciones" class="form-control">
Enlace fotográfico:
<input type="text" name="txtenlaceFoto" id="txtenlaceFoto" class="form-control">
</div>
<div class="modal-footer">
<button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cerrar</button>
<button class="btn btn-outline-primary" id="btnAgregar">Agregar Artista</button>
<button class="btn btn-outline-success" id="btnEditar">Editar Artista</button>
<button class="btn btn-outline-danger" id="btnEliminar">Eliminar Artista</button>
</div>
</div>
</div>
</div>
<script src="<?=base_url()?>Js/Artista.js"></script>
<?= $this->endsection()?>