<?php

    namespace App\Models;
    use CodeIgniter\Model;

    class RolesModel extends Model{
        //definiendo tabla
        protected $table = 'roles';

        // definiendo llave primaria
        protected $primaryKey = 'idRol';

        //Definiendo campos para CRUD
        protected $allowedFields = ['nombre','descripcion'];

        //funcion para insertar clientes
        public function createRol($datos){
            return $this->insert($datos);
        }

        //funcion para editar cliente
        public function updateRol($idRol, $datos){
            return $this->update($idRol, $datos);
        }

        //funcion para eliminar cliente
        public function deleteRol($idRol){
            return $this->delete($idRol);
        }

        //funcion para mostrar cliente
        public function showRol(){
            return $this->findAll();
        }
    }
?>