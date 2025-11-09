<?php 
    namespace App\Models;
    use CodeIgniter\Model;

    class LoginModel extends Model{
        protected$table='usuario';
        protected $primaryKey='idUsuario';
        protected $allowedFields=['nombre','clave','idRol'];
            public function validarLogin($where){
                return $this->select()->where($where)->first();
            }
    }
?>