<?php 
include_once '../modelo/DAOUsers.php';
//include_once '../modelo/Usuarios.php';

//variables del controlador
$respuesta = null;
$data = array();  //lo que viene de las vistas
$dao = new DAOUsuarios();
$usuario = new Users();

if($_SERVER["REQUEST_METHOD"]=="POST"){
    if(isset($_POST["key"])){
        $key = $_POST["key"];
        switch($key){
            case 'login':
                parse_str($_POST["data"], $data);
                $usuario = $data["txtUsuario"];
                $contra = $data["txtContraseña"];
                $respuesta = $dao->Log($Username, $Passwords);
                break;
            
            case 'get':
                $respuesta = $dao->get();
              break;
    }
}
echo $respuesta; 
}
?>