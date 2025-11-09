<?php 

include_once "config.php";
include_once "Usuarios.php";

class DAOUsuarios {

private $conexion;


private function conectar (){
    try{
        $this ->conexion = new mysqli(SERVER, USUARIO, DDBB);
    }
    catch(Exception $ex){

    }
}

}

?>