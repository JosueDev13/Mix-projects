<?=$this->extend('layout')?>

<?=$this->section('vista')?>

<center>
<h1>Bienvenido a la sección de registro de Rol</h1>
</center>
<br>
<br>
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#mdlFormulario"><i class="fa fa-plus"></i>Agregar rol</button>
<br>
<br>
<table class="table table-borderless table-striped table-earning mt-4">
<thead>
<tr>
<th>IdRol</th>
<th>Nombre</th>
<th>Descripcion</th>
<th class="text-right">Accesorios</th>
</tr>
</thead>
<tbody id="roles">
</tbody>
</table>
<div class="modal fade" id="mdlFormulario" tabindex="-1" role="dialog" aria-labelledby="largeModalLabel">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="largeModalLabel">Roles</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
</div>
<form action="<?=base_url()?>" method="POST" id="frmRoles">
<div class="modal-body">
IdRol:
<input type="number" name="txtId" id="txtId" value="" class="form-control">
Nombre:
<input type="text" name="txtNombre" id="txtNombre" class="form-control">
Descripción:
<input type="text" name="txtDescripcion" id="txtDescripcion" class="form-control">

</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
<button class="btn btn-primary" id="btnAgregar">Agregar</button>
<button class="btn btn-success" id="btnEditar">Editar</button>
<button class="btn btn-danger" id="btnEliminar">Eliminar</button>
</div>
</div>
</div>
</div>

<script src="<?=base_url()?>/js/roles.js"></script>

<?=$this->endSection()?>