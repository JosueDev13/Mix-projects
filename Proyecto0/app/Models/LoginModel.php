<?php 
    namespace App\Models;

    use CodeIgniter\Model;

    class LoginModel extends Model{
        protected $table = 'usuario';
        protected $primarykey = 'idUsuario';
        protected $allowedFields =['nombre','clave','idRol'];

        public function validarLogin($were){
            return $this->select()->where($were)->first();
        }
    }


