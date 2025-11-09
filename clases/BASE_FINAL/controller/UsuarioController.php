<?php 
include_once '../modelo/DAOUsuarios.php';
//include_once '../modelo/Usuarios.php';

//variables del controlador
$respuesta = null;
$data = array();  //lo que viene de las vistas
$dao = new DAOUsuarios();
$usuario = new Usuarios();

if($_SERVER["REQUEST_METHOD"]=="POST"){
    if(isset($_POST["key"])){
        $key = $_POST["key"];
        switch($key){
            case 'login':
                parse_str($_POST["data"], $data);
                $usuario = $data["txtUsuario"];
                $contra = $data["txtContraseña"];
                $respuesta = $dao->loguear($usuario, $contra);
                break;
            
            case 'get':
                $respuesta = $dao->get();
              break;

            case 'agregar':
                parse_str($_POST["data"], $data);
                $usuario->setUserName($data["txtUsername"]);
                $usuario->setPwd($data["txtPassword"]);
                $usuario->setLevel($data["txtLevel"]);
                $respuesta = $dao->agregar($usuario);
                break;
            case 'eliminar':
                $id = $_POST["variableID"];
                $respuesta = $dao->eliminar($id );
                break;
            case 'modificar':
                parse_str($_POST["data"], $data);
                $usuario->setIdUsuario($data["txtIdUsuario"]);
                $usuario->setUserName($data["txtUsername"]);
                $usuario->setPwd($data["txtPassword"]);
                $usuario->setLevel($data["txtLevel"]);
                $respuesta = $dao->modificar($usuario);
                break;
            
        }
    }
}
echo $respuesta; 


?>