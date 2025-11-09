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
            /*
            case 'reset':
                //$contraVieja;
               // $contraNueva;
                //$respuesta = $dao->reset($contraVieja,$contraNueva);
                break;
                */

            case 'get':
                $respuesta = $dao->get();
            break;
            case 'Add';
            parse_str($_POST["data"],$data);
            $usuario ->setUsername($data["textUsername"]);
            $usuario ->setPwd($data["textPassword"]);
            $usuario ->setLevel($data["textLevel"]);
            $respuesta = $dao->Agregar($usuario);
            break;
        }
    }
}
echo $respuesta;
?>